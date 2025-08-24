<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Motor; 

class PesananController extends Controller
{
    public function index()
    {
        // Ambil SEMUA pesanan user yang login + relasi item + motor
        $orders = Order::with(['items.motor'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('akun.pesanan', compact('orders'));
    }

    public function destroy($id)
    {
        $pesanan = \App\Models\Order::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $pesanan->delete();

        return redirect()->route('akun.pesanan')->with('success', 'Pesanan berhasil dihapus.');
    }

    public function beliLangsung(Request $request)
    {
        $request->validate([
            'motor_id' => 'required|exists:motors,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $motor = Motor::findOrFail($request->motor_id);
        $user = auth()->user();

        $order = Order::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'total_harga' => $motor->harga * $request->quantity,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'motor_id' => $motor->id,
            'harga' => $motor->harga,
            'quantity' => $request->quantity,
        ]);

        return redirect()->route('akun.pesanan')->with('success', 'Pesanan berhasil dibuat.');
    }

        public function lihatDetail(Order $order)
        {
            // Load semua items + relasi motor
            $order->load('items.motor');

            if ($order->items->isEmpty()) {
                return redirect()->back()->with('error', 'Data motor tidak ditemukan.');
            }

            $addresses = auth()->user()->addresses;

            return view('buy-now', [
                'order' => $order,
                'addresses' => $addresses,
            ]);
        }



}
