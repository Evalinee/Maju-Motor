<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Favorite;
use App\Models\Motor;

class FavoriteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function indexSuka()
    {
        $favorites = Favorite::where('user_id', Auth::id())->with('motor')->get();
        return view('akun.suka', compact('favorites'));
    }

    public function indexFavorit()
    {
        $favorites = Favorite::where('user_id', Auth::id())->with('motor')->get();
        return view('favorites', compact('favorites'));
    }


    public function add($id)
    {
        $motor = Motor::findOrFail($id);

        $exists = Favorite::where('user_id', Auth::id())
            ->where('motor_id', $motor->id)
            ->exists();

        if (!$exists) {
            Favorite::create([
                'user_id'  => Auth::id(),
                'motor_id' => $motor->id,
            ]);
        }

        return back()->with('status', 'Motor berhasil ditambahkan ke favorit!');
    }

    public function remove($id)
    {
        Favorite::where('user_id', Auth::id())
            ->where('motor_id', $id)
            ->delete();

        return back()->with('status', 'Motor dihapus dari favorit!');
    }
}
