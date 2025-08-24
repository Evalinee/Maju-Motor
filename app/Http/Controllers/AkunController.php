<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Address;
use App\Models\Order;
use App\Models\Favorite; // <-- Tambahkan ini

class AkunController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // === AMBIL DARI DATABASE ===
        $ordersCount = Order::where('user_id', Auth::id())->count();
        $favoritesCount = Favorite::where('user_id', Auth::id())->count();
        $addressesCount = Address::where('user_id', Auth::id())->count();

        return view('akun.akun', compact('ordersCount', 'favoritesCount', 'addressesCount'));
    }

    public function editProfile()
    {
        $user = Auth::user();
        return view('akun.editprofil', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
        ]);

        $user = Auth::user();
        $user->name  = $request->name;
        $user->email = $request->email;
        $user->save();

        return redirect()->route('akun.index')->with('status', 'Profil berhasil diperbarui.');
    }

    public function pesananSaya()
    {
        $orders = Order::with(['items.motor'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('akun.pesanan', compact('orders'));
    }

    public function favorites()
    {
        $favorites = Favorite::where('user_id', Auth::id())->with('motor')->get();
        return view('akun.favorites', compact('favorites'));
    }

    public function addresses()
    {
        $addresses = Address::where('user_id', Auth::id())->get();
        return view('akun.addresses', compact('addresses'));
    }

    public function showBuyNow($id)
    {
        $order = Order::with(['items.motor'])
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $addresses = Address::where('user_id', Auth::id())->get();

        return view('buy-now', compact('order', 'addresses'));
    }

    
}
