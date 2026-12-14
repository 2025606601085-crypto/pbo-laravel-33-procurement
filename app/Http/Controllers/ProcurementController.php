<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Procurement;
use App\Services\ProcurementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProcurementController extends Controller
{
    public function __construct(private ProcurementService $procurementService)
    {
    }

    public function index(Request $request)
    {
        $query = Procurement::with('user')->latest();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $procurements = $query->get();
        return view('procurements.index', compact('procurements'));
    }

    public function create()
    {
        return view('procurements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'budget'      => 'required|numeric|min:1000',
            'deadline'    => 'required|date|after_or_equal:today',
        ]);

        Procurement::create([
            'user_id'     => Auth::id(),
            'title'       => $request->title,
            'description' => $request->description,
            'budget'      => $request->budget,
            'deadline'    => $request->deadline,
            'status'      => 'open',
        ]);

        return redirect()->route('procurements.index')->with('success', 'Paket pengadaan berhasil dibuat.');
    }

    public function show(Request $request, Procurement $procurement)
    {
        $procurement->load(['bids.vendor', 'user', 'contract']);
        $evalMode = $request->query('eval_mode', 'best_value');
        $evaluatedBids = $this->procurementService->evaluateBids($procurement, $evalMode);

        return view('procurements.show', compact('procurement', 'evaluatedBids', 'evalMode'));
    }

    public function contracts()
    {
        $contracts = Contract::with(['procurement', 'bid.vendor'])->latest()->get();
        return view('contracts.index', compact('contracts'));
    }
}