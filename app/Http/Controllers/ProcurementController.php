<?php

namespace App\Http\Controllers;

use App\Models\Procurement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProcurementController extends Controller
{
    public function index()
    {
        $procurements = Procurement::with('user')->latest()->get();
        return view('procurements.index', compact('procurements'));
    }

    public function create()
    {
        return view('procurements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'budget' => 'required|numeric|min:1',
            'deadline' => 'required|date|after:today',
        ]);

        Procurement::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'budget' => $request->budget,
            'deadline' => $request->deadline,
            'status' => 'open',
        ]);

        return redirect()->route('procurements.index')->with('success', 'Paket pengadaan berhasil dibuat.');
    }

    public function show(Procurement $procurement)
    {
        $procurement->load(['bids.vendor', 'user']);
        return view('procurements.show', compact('procurement'));
    }
}