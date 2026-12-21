<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarketPrice extends Model
{
    protected $fillable = [
        'asset_id',
        'price',
        'variation',
        'variation_percent',
        'volume',
        'captured_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:8',
            'variation' => 'decimal:8',
            'variation_percent' => 'decimal:6',
            'volume' => 'decimal:8',
            'captured_at' => 'datetime',
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }
}
