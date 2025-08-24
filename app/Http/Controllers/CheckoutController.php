<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function process(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('motor')->with('error', 'Keranjang kosong.');
        }

        if (!$request->has('items')) {
            return back()->with('error', 'Tidak ada item yang dipilih.');
        }

        $selectedItems = collect($request->items)->filter(fn($id) => isset($cart[$id]));

        if ($selectedItems->isEmpty()) {
            return back()->with('error', 'Item yang dipilih tidak valid.');
        }

        DB::beginTransaction();

        try {
            $user = Auth::user();
            $total = $selectedItems->sum(fn($id) => $cart[$id]['harga'] * $cart[$id]['quantity']);

            $order = Order::create([
                'user_id' => $user->id,
                'total_harga' => $total,
                'status' => 'pending',
            ]);

            foreach ($selectedItems as $id) {
                $item = $cart[$id];
                OrderItem::create([
                    'order_id' => $order->id,
                    'motor_id' => $id,
                    'quantity' => $item['quantity'],
                    'harga' => $item['harga'],
                ]);
            }

            foreach ($selectedItems as $id) {
                unset($cart[$id]);
            }
            session()->put('cart', $cart);

            DB::commit();

            return redirect()->route('akun.pesanan')->with('success', 'Pesanan berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pesanan: ' . $e->getMessage());
        }
    }
}
