<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    public const METHOD_CASH = 'cash';
    public const METHOD_EWALLET = 'ewallet';

    protected $fillable = [
        'sale_id',
        'method',
        'amount_tendered',
        'change_amount',
        'reference',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount_tendered' => 'decimal:2',
            'change_amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }
}
