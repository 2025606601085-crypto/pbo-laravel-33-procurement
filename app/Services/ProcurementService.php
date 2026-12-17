<?php

namespace App\Services;

use App\Domain\AbstractProcurementEvaluator;
use App\Domain\BestValueEvaluator;
use App\Domain\LowestPriceEvaluator;
use App\Domain\TaxCalculator;
use App\Exceptions\ProcurementException;
use App\Models\Bid;
use App\Models\Procurement;
use App\Models\User;
use App\Traits\AuditLogTrait;

class ProcurementService
{
    use AuditLogTrait;

    public function submitBid(User $user, Procurement $procurement, array $data): Bid
    {
        if ($procurement->status !== 'open') {
            throw ProcurementException::closedTender();
        }

        if (!$user->vendor || $user->vendor->status !== 'verified') {
            throw ProcurementException::unverifiedVendor();
        }

        if ($data['offer_price'] > $procurement->budget) {
            throw ProcurementException::budgetExceeded($procurement->budget);
        }

        $bid = Bid::create([
            'procurement_id' => $procurement->id,
            'vendor_id'      => $user->vendor->id,
            'offer_price'    => $data['offer_price'],
            'proposal'       => $data['proposal'],
            'status'         => 'submitted',
        ]);

        $this->recordActivity('Penawaran baru diajukan', [
            'bid_id'      => $bid->id,
            'vendor'      => $user->vendor->company_name,
            'grand_total' => TaxCalculator::calculateGrandTotal($bid->offer_price),
        ]);

        return $bid;
    }

    public function evaluateBids(Procurement $procurement, string $mode = 'best_value'): array
    {
        $evaluator = $this->resolveEvaluator($mode);
        $results = [];

        foreach ($procurement->bids as $bid) {
            $results[] = [
                'bid'         => $bid,
                'score'       => $evaluator->calculateScore($bid, $procurement),
                'ppn'         => TaxCalculator::calculatePPN($bid->offer_price),
                'grand_total' => TaxCalculator::calculateGrandTotal($bid->offer_price),
                'method'      => $evaluator->getMethodName(),
                'code'        => $evaluator->getEvaluatorCode(),
            ];
        }

        usort($results, fn($a, $b) => $b['score'] <=> $a['score']);
        return $results;
    }

    private function resolveEvaluator(string $mode): AbstractProcurementEvaluator
    {
        return $mode === 'lowest_price'
            ? new LowestPriceEvaluator()
            : new BestValueEvaluator();
    }
}