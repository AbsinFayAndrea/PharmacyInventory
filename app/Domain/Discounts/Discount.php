<?php

namespace App\Domain\Discounts;

use InvalidArgumentException;

abstract class Discount
{
    protected float $value;

    public function __construct(float $value)
    {
        if ($value < 0) {
            throw new InvalidArgumentException('Discount value cannot be negative.');
        }

        $this->value = $value;
    }

    public function getValue(): float
    {
        return $this->value;
    }

    abstract public function getType(): string;

    abstract public function calculateDiscount(float $amount): float;

    abstract public function apply(float $amount): float;
}
