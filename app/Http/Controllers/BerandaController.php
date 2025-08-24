<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Motor;

class BerandaController extends Controller
{
    public function index()
    {
        $motors = Motor::take(5)->get();
        return view('home', compact('motors'));
    }
}
