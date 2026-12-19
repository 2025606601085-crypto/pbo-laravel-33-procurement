<?php

namespace App\Domain;

use App\Models\Bid;
use App\Models\Procurement;

class BestValueEvaluator extends AbstractProcurementEvaluator
{
    public function __construct()
    {
        parent::__construct('BEST_VALUE');
    }

    public function calculateScore(Bid $bid, Procurement $procurement): float
    {
        $efficiencyRatio = $this->calculateEfficiencyRatio($bid, $procurement);
        $priceScore = $efficiencyRatio * 60.0;

        // Skor tambahan berdasarkan efisiensi dan kelayakan penawaran (bobot 40%)
        $technicalScore = ($bid->offer_price <= $procurement->budget) ? 40.0 : 15.0;

        $totalScore = $priceScore + $technicalScore;

        return round(min($this->maxWeight, max(0.0, $totalScore)), 2);
    }
    public function getMethodName(): string
    {
        return 'Best Value';
    }
}