@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div style="display: flex; justify-content: center; align-items: center; min-height: 70vh;">
    <div style="
        background: linear-gradient(to bottom right, #f9fff5, #e4f9d9);
        padding: 40px;
        width: 100%;
        max-width: 420px;
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    ">
        <h2 style="text-align: center; margin-bottom: 10px; color: #2c3e50;">🔐 Login</h2>
        <p style="text-align: center; color: #555; margin-bottom: 25px;">
            Masuk dengan akun yang sudah terdaftar
        </p>

        {{-- ✅ Pesan sukses --}}
        @if (session('status'))
            <div style="background: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px 15px; border-radius: 6px; margin-bottom: 20px; text-align: center;">
                {{ session('status') }}
            </div>
        @endif

        {{-- ❌ Pesan error --}}
        @if ($errors->any())
            <div style="background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px 15px; border-radius: 6px; margin-bottom: 20px; text-align: center;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <input type="email" name="email" placeholder="📧 Email" required
                style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ccc; margin-bottom: 16px; font-size: 15px;">

            <input type="password" name="password" placeholder="🔒 Password" required
                style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ccc; margin-bottom: 16px; font-size: 15px;">

            <div style="text-align: right; margin-bottom: 20px;">
                <a href="{{ route('password.request') }}" style="font-size: 14px; color: #27ae60; text-decoration: none; font-weight: 500;">
                    Lupa Password?
                </a>
            </div>

            <button type="submit"
                style="
                    width: 100%; 
                    padding: 14px; 
                    background: linear-gradient(135deg, #9ede55, #c3fa37);
                    color: #2c3e50; 
                    font-size: 16px; 
                    font-weight: bold; 
                    border: none; 
                    border-radius: 8px; 
                    cursor: pointer;
                    transition: all 0.3s;
                "
                onmouseover="this.style.opacity='0.9'"
                onmouseout="this.style.opacity='1'">
                Masuk
            </button>
        </form>

        <div style="text-align: center; margin-top: 25px; font-size: 14px;">
            Belum punya akun?
            <a href="{{ route('register') }}" style="color: #27ae60; font-weight: bold; text-decoration: none;">
                Daftar Sekarang →
            </a>
        </div>
    </div>
</div>
@endsection
