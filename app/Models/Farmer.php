<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Farmer extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'district',
        'sector',
        'cell',
        'village',
        'farm_size',
        'primary_crop',
        'secondary_crops',
        'farming_since',
        'national_id',
        'date_of_birth',
        'gender',
        'verified'
    ];

    protected $casts = [
        'farm_size' => 'decimal:2',
        'farming_since' => 'integer',
        'date_of_birth' => 'date',
        'verified' => 'boolean'
    ];
}