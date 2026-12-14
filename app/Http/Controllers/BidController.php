<?php

namespace App\Http\Controllers;

use App\Domain\TaxCalculator;
use App\Exceptions\ProcurementException;
use App\Models\Bid;
use App\Models\Contract;
use App\Models\Procurement;
use App\Services\ProcurementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BidController extends Controller
{
    public function __construct(private ProcurementService $procurementService)
    {
    }

    public function store(Request $request, Procurement $procurement)
    {
        $request->validate([
            'offer_price' => 'required|numeric|min:1',
            'proposal'    => 'required|string',
        ]);

        try {
            $this->procurementService->submitBid(Auth::user(), $procurement, $request->all());
            return back()->with('success', 'Penawaran berhasil dikirim!');
        } catch (ProcurementException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function accept(Bid $bid)
    {
        $procurement = $bid->procurement;
        if ($procurement->user_id !== Auth::id()) {
            abort(403);
        }

        $bid->update(['status' => 'accepted']);
        Bid::where('procurement_id', $procurement->id)
            ->where('id', '!=', $bid->id)
            ->update(['status' => 'rejected']);

        $procurement->update(['status' => 'awarded']);

        $tax = TaxCalculator::calculatePPN($bid->offer_price);
        $grandTotal = TaxCalculator::calculateGrandTotal($bid->offer_price);

        Contract::updateOrCreate(
            ['procurement_id' => $procurement->id],
            [
                'bid_id'          => $bid->id,
                'contract_number' => 'SPK-' . date('Ymd') . '-' . str_pad($procurement->id, 4, '0', STR_PAD_LEFT),
                'total_amount'    => $bid->offer_price,
                'tax_amount'      => $tax,
                'grand_total'     => $grandTotal,
                'status'          => 'active',
            ]
        );

        return back()->with('success', 'Pemenang tender berhasil ditetapkan & Kontrak SPK diterbitkan!');
    }
}