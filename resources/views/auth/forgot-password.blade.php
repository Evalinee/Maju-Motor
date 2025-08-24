@extends('layouts.app')

@section('title', 'Lupa Password')

@section('content')
    <style>
        .forgot-wrapper {
            max-width: 500px;
            margin: 60px auto;
            background: linear-gradient(to bottom right, #f9fff5, #e4f9d9);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 0 18px rgba(0,0,0,0.1);
        }

        .forgot-wrapper h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .forgot-wrapper p {
            text-align: center;
            color: #555;
            margin-bottom: 30px;
        }

        .forgot-wrapper input[type="email"] {
            width: 100%;
            padding: 14px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            outline: none;
            font-size: 16px;
            border-radius: 8px;
            background-color: #fff;
            box-sizing: border-box;
        }

        .forgot-wrapper button {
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

        .forgot-wrapper button:hover {
            opacity: 0.9;
        }

        .forgot-wrapper .back-link {
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
        }

        .forgot-wrapper .back-link a {
            color: #27ae60;
            font-weight: bold;
            text-decoration: none;
        }

        .forgot-wrapper .back-link a:hover {
            text-decoration: underline;
        }
    </style>

    <div class="forgot-wrapper">
        <h2>Lupa Password</h2>
        <p>Masukkan email Anda, kami akan kirimkan tautan untuk reset password.</p>

        {{-- Status Berhasil --}}
        @if (session('status'))
            <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 6px; text-align: center; margin-bottom: 20px;">
                {{ session('status') }}
            </div>
        @endif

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

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <input type="email" name="email" placeholder="Email Anda" value="{{ old('email') }}" required>

            <button type="submit">Kirim Tautan Reset 🔐</button>
        </form>

        <div class="back-link">
            Kembali ke <a href="{{ route('login') }}">Login</a>
        </div>
    </div>
@endsection
