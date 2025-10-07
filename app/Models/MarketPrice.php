<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketPrice extends Model
{
    protected $fillable = [
        'product_id',
        'market_id',
        'price',
        'change_percentage',
        'last_updated',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'change_percentage' => 'decimal:2',
        'last_updated' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function market()
    {
        return $this->belongsTo(Market::class);
    }
}