<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Market extends Model
{
    protected $fillable = [
        'name',
        'region_id',
        'location',
        'contact_info',
    ];

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function marketPrices()
    {
        return $this->hasMany(MarketPrice::class);
    }
}