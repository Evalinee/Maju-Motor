<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $table = 'order_items'; // nama tabel item di database

    protected $fillable = [
        'order_id',
        'motor_id',
        'harga',
        'quantity',
    ];

    // Relasi ke order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi ke motor
    public function motor()
    {
        return $this->belongsTo(Motor::class);
    }
}
