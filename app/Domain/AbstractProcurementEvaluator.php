<?php

namespace App\Domain;

use App\Interfaces\BidEvaluatorInterface;
use App\Models\Bid;
use App\Models\Procurement;

abstract class AbstractProcurementEvaluator implements BidEvaluatorInterface
{
    protected float $maxWeight = 100.0;
    private string $evaluatorCode;

    public function __construct(string $evaluatorCode)
    {
        $this->evaluatorCode = $evaluatorCode;
    }

    public function getEvaluatorCode(): string
    {
        return $this->evaluatorCode;
    }

    public function setEvaluatorCode(string $code): void
    {
        $this->evaluatorCode = $code;
    }

    protected function calculateEfficiencyRatio(Bid $bid, Procurement $procurement): float
    {
        if ($procurement->budget <= 0) {
            return 0.0;
        }
        $saving = $procurement->budget - $bid->offer_price;
        return max(0.0, ($saving / $procurement->budget));
    }

    abstract public function calculateScore(Bid $bid, Procurement $procurement): float;
}