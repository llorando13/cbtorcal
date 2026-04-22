<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'address', 'city', 'postal_code', 
        'dorsal', 'nombre_personalizado', 'cart', 
        'stripe_payment_id', 'amount', 'status'
    ];

    protected $casts = [
        'cart' => 'array',
    ];
}
