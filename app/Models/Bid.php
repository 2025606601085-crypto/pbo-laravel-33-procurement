<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bid extends Model
{
protected $fillable = ['procurement_id', 'vendor_id', 'offer_price', 'proposal', 'status'];

    public function procurement()
    {
        return $this->belongsTo(Procurement::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
