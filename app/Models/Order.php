<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'address_id', 'total', 'status',
        'payment_method', 'delivery_date', 'instructions',
    ];

    public const STATUSES = [
        'order_confirmed' => 'Order Confirmed',
        'quality_check' => 'Plant Selection / Quality Check',
        'in_transit' => 'In Transit',
        'delivered' => 'Delivered',
    ];

    public const PAYMENT_METHODS = [
        'cod' => 'Cash on Delivery',
        'jazzcash' => 'JazzCash',
        'easypaisa' => 'EasyPaisa',
        'card' => 'Debit / Credit Card',
    ];

    public function paymentMethodLabel(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? ucfirst($this->payment_method);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
