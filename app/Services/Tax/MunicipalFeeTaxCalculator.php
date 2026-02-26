<?php

namespace App\Services\Tax;

class MunicipalFeeTaxCalculator implements TaxCalculatorInterface
{
    public function calculate(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}
