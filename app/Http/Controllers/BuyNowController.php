<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Motor;
use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class BuyNowController extends Controller
{
    /**
     * Tampilkan halaman Buy Now untuk 1 motor.
     */
    public function show($motorId)
    {
        $motor = Motor::findOrFail($motorId);
        $addresses = Address::where('user_id', Auth::id())->get();

        // Buat order sementara dengan status pending kalau belum ada
        $order = Order::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->whereDoesntHave('items', function ($q) use ($motorId) {
                $q->where('motor_id', $motorId);
            })
            ->latest()
            ->first();

        if (!$order) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'total_harga' => $motor->harga,
                'status' => 'pending',
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'motor_id' => $motor->id,
                'quantity' => 1,
                'harga' => $motor->harga,
            ]);
        }

        return view('buy-now', compact('motor', 'addresses', 'order'));
    }

    /**
     * Jika pakai Buy Now pakai saldo, buat order baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'motor_id' => 'required|exists:motors,id',
            'alamat_id' => 'required|exists:addresses,id',
            'metode_pembayaran' => 'required|in:qris,bank,saldo',
        ]);

        $user = Auth::user();
        $motor = Motor::findOrFail($request->motor_id);

        // Cek saldo
        if ($request->metode_pembayaran === 'saldo' && $user->saldo < $motor->harga) {
            return back()->with('error', 'Saldo Anda tidak mencukupi.');
        }

        $order = Order::create([
            'user_id' => $user->id,
            'address_id' => $request->alamat_id,
            'total_harga' => $motor->harga,
            'payment_method' => $request->metode_pembayaran,
            'status' => $request->metode_pembayaran === 'saldo' ? 'paid' : 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'motor_id' => $motor->id,
            'quantity' => 1,
            'harga' => $motor->harga,
        ]);

        if ($request->metode_pembayaran === 'saldo') {
            $user->saldo -= $motor->harga;
            $user->save();
        }

        return redirect()->route('akun.pesanan')->with('success', 'Pesanan berhasil dibuat!');
    }

    /**
     * PROSES CHECKOUT: update order existing.
     */
    public function process(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'alamat_id' => 'required|exists:addresses,id',
            'metode_pembayaran' => 'required|in:qris,bank',
        ]);

        $order = Order::where('id', $request->order_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Hitung ulang total harga
        $totalHarga = $order->items->sum(function ($item) {
            return $item->harga * $item->quantity;
        });

        $order->update([
            'address_id' => $request->alamat_id,
            'payment_method' => $request->metode_pembayaran,
            'total_harga' => $totalHarga,
            'status' => 'pending',
        ]);

        if ($request->metode_pembayaran === 'qris') {
            return redirect()->route('qris.show', ['order_id' => $order->id]);
        } elseif ($request->metode_pembayaran === 'bank') {
            return redirect()->route('bank.show', ['order_id' => $order->id]);
        }

        return back()->with('error', 'Metode pembayaran tidak valid.');
    }
}
