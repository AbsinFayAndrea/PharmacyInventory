<?php

namespace App\Domain\Payments;

use App\Models\Payment;
use DomainException;
use InvalidArgumentException;

class EWalletPayment implements PaymentMethodInterface
{
    private float $amountTendered;
    private string $reference;
    private float $changeAmount = 0.0;

    public function __construct(float $amountTendered, string $reference)
    {
        if ($amountTendered < 0) {
            throw new InvalidArgumentException('E-Wallet payment amount cannot be negative.');
        }

        $trimmed = trim($reference);
        if ($trimmed === '') {
            throw new InvalidArgumentException('E-Wallet transaction reference number is required.');
        }

        $this->amountTendered = round($amountTendered, 2);
        $this->reference = $trimmed;
    }

    public function processPayment(float $amount): bool
    {
        $amount = round($amount, 2);

        if ($amount <= 0) {
            throw new DomainException('Payable sale total must be greater than zero.');
        }

        if ($this->amountTendered < $amount) {
            throw new DomainException("Insufficient E-Wallet payment. Total is {$amount}, paid {$this->amountTendered}.");
        }

        $this->changeAmount = round($this->amountTendered - $amount, 2);

        return true;
    }

    public function getMethod(): string
    {
        return Payment::METHOD_EWALLET;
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
        return $this->reference;
    }
}
