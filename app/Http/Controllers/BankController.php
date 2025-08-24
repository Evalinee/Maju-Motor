<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order; // <- WAJIB, karena pakai Order

class BankController extends Controller
{
    public function show($order_id)
    {
        // Ambil data pesanan
        $order = Order::findOrFail($order_id);

        // Tampilkan view checkout/bank.blade.php
        return view('checkout.bank', [
            'order' => $order,
        ]);
    }
}
