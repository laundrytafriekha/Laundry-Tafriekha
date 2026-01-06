<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaundryService extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'unit_type',
        'price',
        'is_express_available',
        'express_surcharge_percent',
        'description',
    ];
}
