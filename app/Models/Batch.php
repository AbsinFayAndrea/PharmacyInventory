<?php

namespace App\Models;

use DomainException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use InvalidArgumentException;

class Batch extends Model
{
    use HasFactory;

    protected $fillable = [
        'medicine_id',
        'supplier_id',
        'batch_number',
        'expiry_date',
        'quantity',
        'cost_price',
        'received_date',
    ];

    protected function casts(): array
    {
        return [
            'expiry_date' => 'date',
            'received_date' => 'date',
            'cost_price' => 'decimal:2',
            'quantity' => 'integer',
        ];
    }

    public function isExpired(): bool
    {
        return $this->expiry_date->lt(now()->startOfDay());
    }

    public function isExpiringSoon(int $days = 30): bool
    {
        return !$this->isExpired() && $this->expiry_date->lte(now()->addDays($days)->endOfDay());
    }

    public function isSellable(): bool
    {
        return !$this->isExpired() && $this->quantity > 0;
    }

    /**
     * Encapsulated stock deduction enforcing non-negative & non-expired invariants.
     */
    public function decreaseStock(int $qty, bool $allowExpiredAdjustment = false): void
    {
        if ($qty <= 0) {
            throw new InvalidArgumentException('Quantity to decrease must be greater than zero.');
        }

        if (!$allowExpiredAdjustment && $this->isExpired()) {
            throw new DomainException("Batch {$this->batch_number} is expired and cannot be dispensed.");
        }

        if ($qty > $this->quantity) {
            throw new DomainException("Insufficient stock in batch {$this->batch_number}. Available: {$this->quantity}, requested: {$qty}.");
        }

        $this->quantity -= $qty;
        $this->save();
    }

    /**
     * Encapsulated stock addition enforcing positive quantity.
     */
    public function increaseStock(int $qty): void
    {
        if ($qty <= 0) {
            throw new InvalidArgumentException('Quantity to increase must be greater than zero.');
        }

        $this->quantity += $qty;
        $this->save();
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
}
