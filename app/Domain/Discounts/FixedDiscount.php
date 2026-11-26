<?php

namespace App\Domain\Discounts;

class FixedDiscount extends Discount
{
    public function getType(): string
    {
        return 'fixed';
    }

    public function calculateDiscount(float $amount): float
    {
        if ($amount <= 0) {
            return 0.0;
        }

        return round(min($amount, $this->value), 2);
    }

    public function apply(float $amount): float
    {
        return round(max(0.0, $amount - $this->calculateDiscount($amount)), 2);
    }
}
