<?php

namespace App\Models;

use DomainException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use InvalidArgumentException;

class Sale extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'user_id',
        'sale_number',
        'status',
        'discount_type',
        'discount_value',
        'subtotal',
        'total',
        'prescription_number',
        'completed_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'total' => 'decimal:2',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function addItem(Batch $batch, int $qty, ?float $unitPrice = null): SaleItem
    {
        if ($this->status !== self::STATUS_PENDING) {
            throw new DomainException('Items can only be added to a pending sale.');
        }

        if ($qty <= 0) {
            throw new InvalidArgumentException('Item quantity must be at least 1.');
        }

        if (!$batch->isSellable()) {
            throw new DomainException("Batch {$batch->batch_number} is not sellable (expired or out of stock).");
        }

        if ($qty > $batch->quantity) {
            throw new DomainException("Batch {$batch->batch_number} only has {$batch->quantity} unit(s) available.");
        }

        $price = $unitPrice ?? (float) $batch->medicine->unit_price;
        $lineSubtotal = round($price * $qty, 2);

        return $this->items()->create([
            'batch_id' => $batch->id,
            'quantity' => $qty,
            'unit_price' => $price,
            'subtotal' => $lineSubtotal,
        ]);
    }

    public function complete(): void
    {
        if ($this->status !== self::STATUS_PENDING) {
            throw new DomainException("Cannot complete a sale with status '{$this->status}'.");
        }

        if ($this->items()->count() === 0) {
            throw new DomainException('Cannot complete a sale without line items.');
        }

        $this->status = self::STATUS_COMPLETED;
        $this->completed_at = now();
        $this->save();
    }

    public function cancel(): void
    {
        if ($this->status === self::STATUS_CANCELLED) {
            throw new DomainException("Sale {$this->sale_number} is already cancelled.");
        }

        $this->status = self::STATUS_CANCELLED;
        $this->cancelled_at = now();
        $this->save();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
