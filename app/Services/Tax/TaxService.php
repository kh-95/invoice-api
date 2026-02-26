<?php

namespace App\Services\Tax;

class TaxService
{
    public function __construct(
        private iterable $calculators
    ) {}

    public function calculateTotalTax(float $subtotal): float
    {
        $total = 0;

        foreach ($this->calculators as $calculator) {
            $total += $calculator->calculate($subtotal);
        }

        return round($total, 2);
    }
}
