<?php

namespace App\Interfaces;

use App\Models\Bid;
use App\Models\Procurement;

interface BidEvaluatorInterface
{
    public function calculateScore(Bid $bid, Procurement $procurement): float;
    public function getMethodName(): string;
}