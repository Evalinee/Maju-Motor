<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use Illuminate\Http\Request;

class MotorController extends Controller
{
    // Menampilkan semua motor
    public function index()
    {
        $motors = Motor::all();
        return view('motor.index', compact('motors'));
    }

    // Menangani pencarian motor
    public function search(Request $request)
    {
        $keyword = trim($request->input('keyword'));

        $motors = Motor::when($keyword, function ($query) use ($keyword) {
            $query->where('nama', 'LIKE', "%$keyword%")
                  ->orWhere('deskripsi', 'LIKE', "%$keyword%");
        })->get();

        return view('motor.search', compact('motors', 'keyword'));
    }

    public function show($id)
    {
        $motor = Motor::find($id);

        if (!$motor) {
            return redirect()->route('motor')->with('error', 'Motor tidak ditemukan.');
        }

        return view('motor.detail', compact('motor'));
    }
}
