<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'variety',
        'category_id',
        'unit',
        'description',
    ];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class);
    }

    public function marketPrices()
    {
        return $this->hasMany(MarketPrice::class);
    }

    public function priceAlerts()
    {
        return $this->hasMany(PriceAlert::class);
    }
}