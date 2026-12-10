<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::with('user')->latest()->get();
        return view('admin.vendors.index', compact('vendors'));
    }

    public function verify(Vendor $vendor)
    {
        $vendor->update(['status' => 'verified']);
        return back()->with('success', 'Vendor berhasil diverifikasi.');
    }

    public function reject(Vendor $vendor)
    {
        $vendor->update(['status' => 'rejected']);
        return back()->with('success', 'Vendor ditolak.');
    }
}