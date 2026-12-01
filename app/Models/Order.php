<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['order_number', 'cashier_id', 'subtotal', 'tax', 'total', 'payment_method', 'cash_given', 'change_given', 'status', 'notes'];

    protected $casts = ['subtotal' => 'decimal:2', 'tax' => 'decimal:2', 'total' => 'decimal:2'];

    public function cashier()
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function generateOrderNumber(): string
    {
        $last = static::latest()->first();
        $num  = $last ? (int) substr($last->order_number, 4) + 1 : 1001;
        return 'ORD-' . $num;
    }
}
