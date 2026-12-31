<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServicePackage extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'monthly_price',
        'quarterly_price',
        'annual_price',
        'features',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'monthly_price' => 'decimal:2',
        'quarterly_price' => 'decimal:2',
        'annual_price' => 'decimal:2',
        'features' => 'array',
        'is_active' => 'boolean',
    ];

    public const BILLING_CYCLES = ['monthly', 'quarterly', 'annual'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function priceForCycle(string $cycle): float
    {
        return match ($cycle) {
            'quarterly' => (float) ($this->quarterly_price ?? $this->monthly_price),
            'annual' => (float) ($this->annual_price ?? $this->monthly_price),
            default => (float) $this->monthly_price,
        };
    }

    public function hasCycle(string $cycle): bool
    {
        return match ($cycle) {
            'quarterly' => $this->quarterly_price !== null,
            'annual' => $this->annual_price !== null,
            default => $this->monthly_price !== null,
        };
    }
}
