<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicine extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'generic_name',
        'category',
        'unit_price',
        'reorder_level',
        'requires_prescription',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'reorder_level' => 'integer',
            'requires_prescription' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function isPrescriptionRequired(): bool
    {
        return (bool) $this->requires_prescription;
    }

    public function totalSellableStock(): int
    {
        return (int) $this->batches()
            ->whereDate('expiry_date', '>=', now()->toDateString())
            ->where('quantity', '>', 0)
            ->sum('quantity');
    }

    public function isLowStock(): bool
    {
        return $this->totalSellableStock() <= $this->reorder_level;
    }

    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class);
    }
}
