<?php

namespace App\Domain;

class TaxCalculator
{
    public const PPN_RATE = 0.11;

    public static function calculatePPN(float $amount): float
    {
        return round($amount * self::PPN_RATE, 2);
    }

    public static function calculateGrandTotal(float $amount): float
    {
        return round($amount + self::calculatePPN($amount), 2);
    }
}