<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'service_id',
        'quantity',
        'price_per_unit',
        'subtotal',
    ];

    public function service()
    {
        return $this->belongsTo(LaundryService::class);
    }
}
