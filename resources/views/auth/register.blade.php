@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <style>
        .register-wrapper {
            max-width: 500px;
            margin: 60px auto;
            background: linear-gradient(to bottom right, #f9fff5, #e4f9d9);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 0 18px rgba(0,0,0,0.1);
        }

        .register-wrapper h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .register-wrapper p {
            text-align: center;
            color: #555;
            margin-bottom: 30px;
        }

        .register-wrapper input[type="text"],
        .register-wrapper input[type="email"],
        .register-wrapper input[type="password"] {
            width: 100%;
            padding: 14px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            background-color: #fff;
            box-sizing: border-box;
        }

        .register-wrapper button {
            background: linear-gradient(135deg, #9ede55, #c3fa37);
            color: #2c3e50;
            border: none;
            width: 100%;
            padding: 16px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .register-wrapper button:hover {
            opacity: 0.9;
        }

        .register-wrapper .login-link {
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
        }

        .register-wrapper .login-link a {
            color: #27ae60;
            font-weight: bold;
            text-decoration: none;
        }

        .register-wrapper .login-link a:hover {
            text-decoration: underline;
        }
    </style>

    <div class="register-wrapper">
        <h2>Daftar Akun</h2>
        <p>Silakan isi data berikut untuk membuat akun.</p>

        <form method="POST" action="{{ route('register.submit') }}">
            @csrf

            {{-- Validasi Error --}}
            @if ($errors->any())
                <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 6px; margin-bottom: 15px;">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <input type="text" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required>
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>

            <button type="submit">Daftar Sekarang</button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="{{ route('login') }}">Login ↩</a>
        </div>
    </div>
@endsection
