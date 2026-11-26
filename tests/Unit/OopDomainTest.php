<?php

use App\Domain\Discounts\Discount;
use App\Domain\Discounts\FixedDiscount;
use App\Domain\Discounts\PercentageDiscount;
use App\Domain\Payments\CashPayment;
use App\Domain\Payments\EWalletPayment;
use App\Domain\Payments\PaymentMethodInterface;
use App\Models\Batch;
use Tests\TestCase;

uses(TestCase::class);

test('batch decreaseStock enforces non-negative and non-expired invariants', function () {
    $validBatch = new Batch([
        'batch_number' => 'B-VALID',
        'expiry_date' => now()->addDays(30)->toDateString(),
        'quantity' => 10,
    ]);

    expect(fn () => $validBatch->decreaseStock(0))->toThrow(InvalidArgumentException::class);
    expect(fn () => $validBatch->decreaseStock(-3))->toThrow(InvalidArgumentException::class);
    expect(fn () => $validBatch->decreaseStock(15))->toThrow(DomainException::class);
    expect($validBatch->quantity)->toBe(10);

    $expiredBatch = new Batch([
        'batch_number' => 'B-EXPIRED',
        'expiry_date' => now()->subDay()->toDateString(),
        'quantity' => 10,
    ]);

    expect($expiredBatch->isExpired())->toBeTrue();
    expect($expiredBatch->isSellable())->toBeFalse();
    expect(fn () => $expiredBatch->decreaseStock(2))->toThrow(DomainException::class);
});

test('percentage and fixed discounts extend Discount and compute totals accurately', function () {
    $percentage = new PercentageDiscount(15);
    $fixed = new FixedDiscount(50);

    expect($percentage)->toBeInstanceOf(Discount::class);
    expect($fixed)->toBeInstanceOf(Discount::class);
    expect($percentage->apply(200.00))->toBe(170.00);
    expect($fixed->apply(200.00))->toBe(150.00);
    expect($fixed->apply(30.00))->toBe(0.00);

    expect(fn () => new PercentageDiscount(120))->toThrow(InvalidArgumentException::class);
    expect(fn () => new FixedDiscount(-5))->toThrow(InvalidArgumentException::class);
});

test('cash and ewallet payments implement PaymentMethodInterface polymorphically', function () {
    $cash = new CashPayment(150.00);
    $ewallet = new EWalletPayment(120.00, 'GCASH-12345');

    expect($cash)->toBeInstanceOf(PaymentMethodInterface::class);
    expect($ewallet)->toBeInstanceOf(PaymentMethodInterface::class);

    expect($cash->processPayment(120.00))->toBeTrue();
    expect($cash->getChangeAmount())->toBe(30.00);

    expect($ewallet->processPayment(120.00))->toBeTrue();
    expect($ewallet->getReference())->toBe('GCASH-12345');

    expect(fn () => (new CashPayment(50.00))->processPayment(100.00))->toThrow(DomainException::class);
    expect(fn () => new EWalletPayment(100.00, ''))->toThrow(InvalidArgumentException::class);
});
