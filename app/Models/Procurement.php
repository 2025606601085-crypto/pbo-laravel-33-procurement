<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Procurement extends Model
{
protected $fillable = ['user_id', 'title', 'description', 'budget', 'deadline', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bids()
    {
        return $this->hasMany(Bid::class);
    }
    public function contract()
{
    return $this->hasOne(Contract::class);
}
}
