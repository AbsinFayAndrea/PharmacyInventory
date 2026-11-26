<?php

namespace App\Domain\Payments;

interface PaymentMethodInterface
{
    public function processPayment(float $amount): bool;

    public function getMethod(): string;

    public function getAmountTendered(): float;

    public function getChangeAmount(): float;

    public function getReference(): ?string;
}
