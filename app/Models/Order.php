<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'address_id',
        'total_harga',
        'payment_method',
        'status',
        'shipping_cost',
        'notes',
    ];

    /**
     * Relasi: Order dimiliki oleh User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Order memiliki banyak OrderItem
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Relasi: Order punya satu alamat pengiriman
     */
    public function address()
    {
        return $this->belongsTo(Address::class);
    }
}
