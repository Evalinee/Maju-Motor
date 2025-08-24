<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Motor;
use App\Models\Order;
use App\Models\OrderItem;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart', compact('cart'));
    }

    public function add($id)
    {
        $motor = Motor::findOrFail($id);

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'nama' => $motor->nama,
                'harga' => $motor->harga,
                'quantity' => 1,
                'gambar' => $motor->gambar,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('status', 'Motor berhasil ditambahkan ke keranjang!');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return back()->with('status', 'Motor dihapus dari keranjang!');
    }

    public function proses(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Keranjang kosong.');
        }

        $user = Auth::user();

        $order = Order::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'total_harga' => 0,
        ]);

        $totalHarga = 0;

        foreach ($cart as $id => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'motor_id' => $id,
                'harga' => $item['harga'],
                'quantity' => $item['quantity'],
            ]);

            $totalHarga += $item['harga'] * $item['quantity'];
        }

        $order->total_harga = $totalHarga;
        $order->save();

        // Kosongkan keranjang setelah checkout
        session()->forget('cart');

        return redirect()->route('akun.pesanan')->with('success', 'Checkout berhasil! Pesanan Anda sedang diproses.');
    }
}
