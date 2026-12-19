<?php

namespace App\Domain;

use App\Models\Bid;
use App\Models\Procurement;

class LowestPriceEvaluator extends AbstractProcurementEvaluator
{
    public function __construct()
    {
        parent::__construct('LOWEST_PRICE');
    }

    public function calculateScore(Bid $bid, Procurement $procurement): float
    {
        if ($procurement->budget <= 0 || $bid->offer_price <= 0) {
            return 0.0;
        }

        // Semakin rendah harga penawaran dibanding pagu, semakin tinggi skor
        $efficiencyRatio = $this->calculateEfficiencyRatio($bid, $procurement);
        $score = $efficiencyRatio * $this->maxWeight;

        return round(min($this->maxWeight, max(0.0, $score)), 2);
    }
    public function getMethodName(): string
    {
        return 'Lowest Price';
    }
}