<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    protected $fillable = [
        'procurement_id',
        'bid_id',
        'contract_number',
        'total_amount',
        'tax_amount',
        'grand_total',
        'status',
    ];

    public function procurement()
    {
        return $this->belongsTo(Procurement::class);
    }

    public function bid()
    {
        return $this->belongsTo(Bid::class);
    }
}