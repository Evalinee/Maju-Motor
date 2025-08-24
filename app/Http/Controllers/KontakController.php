<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesan; 

class KontakController extends Controller
{
    public function index()
    {
        return view('kontak');
    }

    public function kirim(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email',
            'pesan' => 'required|string',
        ]);

        Pesan::create($request->all());

        return back()->with('success', 'Pesan Anda telah berhasil dikirim!');
    }
}

