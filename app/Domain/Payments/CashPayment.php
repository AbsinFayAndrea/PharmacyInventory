<?php

namespace App\Domain\Payments;

use App\Models\Payment;
use DomainException;
use InvalidArgumentException;

class CashPayment implements PaymentMethodInterface
{
    private float $amountTendered;
    private float $changeAmount = 0.0;

    public function __construct(float $amountTendered)
    {
        if ($amountTendered < 0) {
            throw new InvalidArgumentException('Amount tendered cannot be negative.');
        }

        $this->amountTendered = round($amountTendered, 2);
    }

    public function processPayment(float $amount): bool
    {
        $amount = round($amount, 2);

        if ($amount <= 0) {
            throw new DomainException('Payable sale total must be greater than zero.');
        }

        if ($this->amountTendered < $amount) {
            throw new DomainException("Insufficient cash tendered. Total is {$amount}, tendered {$this->amountTendered}.");
        }

        $this->changeAmount = round($this->amountTendered - $amount, 2);

        return true;
    }

    public function getMethod(): string
    {
        return Payment::METHOD_CASH;
    }

    public function getAmountTendered(): float
    {
        return $this->amountTendered;
    }

    public function getChangeAmount(): float
    {
        return $this->changeAmount;
    }

    public function getReference(): ?string
    {
        return null;
    }
}
