<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order; // ← Tambah ini!

class QrisController extends Controller
{
    public function show($order_id)
    {
        // Ambil pesanan dari database
        $order = Order::findOrFail($order_id);

        // Tampilkan view checkout/qris.blade.php
        return view('checkout.qris', [
            'order' => $order,
        ]);
    }
}
