<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'razorpay_payment_id',
        'razorpay_order_id',
        'amount',
        'currency',
        'status',
        'razorpay_data'
    ];

    protected $casts = [
        'razorpay_data' => 'array'
    ];
}
