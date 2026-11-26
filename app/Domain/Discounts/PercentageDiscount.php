<?php

namespace App\Domain\Discounts;

use InvalidArgumentException;

class PercentageDiscount extends Discount
{
    public function __construct(float $value)
    {
        parent::__construct($value);

        if ($value > 100) {
            throw new InvalidArgumentException('Percentage discount cannot exceed 100%.');
        }
    }

    public function getType(): string
    {
        return 'percentage';
    }

    public function calculateDiscount(float $amount): float
    {
        if ($amount <= 0) {
            return 0.0;
        }

        $discount = $amount * ($this->value / 100);

        return round(min($amount, $discount), 2);
    }

    public function apply(float $amount): float
    {
        return round(max(0.0, $amount - $this->calculateDiscount($amount)), 2);
    }
}
