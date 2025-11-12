<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'total_price',
        'payment_method',
        'payment_status',
        'order_status',
        'address'
    ];

    // Relasi ke user (pembeli)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke item pesanan (OrderItem)
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
