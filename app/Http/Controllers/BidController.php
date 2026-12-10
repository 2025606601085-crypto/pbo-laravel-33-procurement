<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Procurement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BidController extends Controller
{
    public function store(Request $request, Procurement $procurement)
    {
        $vendor = Auth::user()->vendor;

        if (! $vendor || $vendor->status !== 'verified') {
            return back()->with('error', 'Akun vendor Anda belum diverifikasi Admin.');
        }

        $request->validate([
            'offer_price' => 'required|numeric|min:1|max:' . $procurement->budget,
            'proposal' => 'required|string',
        ]);

        Bid::create([
            'procurement_id' => $procurement->id,
            'vendor_id' => $vendor->id,
            'offer_price' => $request->offer_price,
            'proposal' => $request->proposal,
            'status' => 'submitted',
        ]);

        return back()->with('success', 'Penawaran harga berhasil diajukan.');
    }

    public function accept(Bid $bid)
    {
        $bid->update(['status' => 'accepted']);
        $bid->procurement->update(['status' => 'awarded']);

        Bid::where('procurement_id', $bid->procurement_id)
            ->where('id', '!=', $bid->id)
            ->update(['status' => 'rejected']);

        return back()->with('success', 'Pemenang tender berhasil ditetapkan.');
    }
}