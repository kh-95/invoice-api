<?php

namespace App\Services\Tax;

class VatTaxCalculator implements TaxCalculatorInterface
{
    public function calculate(float $amount): float
    {
        return round($amount * 0.15, 2);
    }
}
