@extends('layouts.app')

@section('title', 'Ganti Kata Sandi')

@section('content')
<style>
    body {
        background: #f4f6f8;
        font-family: 'Segoe UI', sans-serif;
    }

    .akun-wrapper {
        display: flex;
        gap: 40px;
        margin: 40px;
    }

    .akun-content {
        flex: 1;
        background: #fff;
        padding: 40px 30px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .password-header h2 {
        color: #2c3e50;
        font-size: 22px;
        margin-bottom: 30px;
    }

    .form-group {
        margin-bottom: 20px;
        padding-right:25px;
    }

    .form-group label {
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
    }

    .form-group input[type="password"] {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }

    .btn-submit {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        background: linear-gradient(135deg, rgb(158, 222, 85), rgb(195, 250, 55));
        color: #fff;
        transition: background 0.3s ease;
    }

    .btn-submit:hover {
        background: linear-gradient(135deg, rgb(140, 200, 70), rgb(178, 230, 50));
    }
</style>

<div class="akun-wrapper">
    @include('akun.sidebar')

    <div class="akun-content">
        <div class="password-header">
            <h2>Password</h2>
        </div>

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="current_password">Old Password</label>
                <input type="password" name="current_password" required placeholder="Old Password">
            </div>

            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" name="new_password" required placeholder="New Password">
            </div>

            <div class="form-group">
                <label for="new_password_confirmation">Confirm Password</label>
                <input type="password" name="new_password_confirmation" required placeholder="Confirm Password">
            </div>

            <button type="submit" class="btn-submit">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
