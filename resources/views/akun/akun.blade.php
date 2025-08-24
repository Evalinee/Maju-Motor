@extends('layouts.app')

@section('title', 'Akun Saya')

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

    .akun-content h2 {
        color: #2c3e50;
        margin-bottom: 10px;
    }

    .akun-content p {
        color: #555;
        margin-bottom: 20px;
    }

    .akun-header-bar {
        border-top: 1px solid #ddd;
        margin-bottom: 30px;
    }

    .akun-stats {
        display: flex;
        gap: 40px;
        justify-content: space-around;
        text-align: center;
    }

    .akun-stats .item {
        flex: 1;
    }

    .akun-stats .item .number {
        font-size: 40px;
        font-weight: bold;
        color: #2c3e50;
    }

    .akun-stats .item .label {
        color: #888;
        margin-top: 5px;
    }
</style>

<div class="akun-wrapper">
    @include('akun.sidebar')

    <div class="akun-content">
        <h2>Selamat Datang, {{ Auth::user()->name }} 👋</h2>
        <p>Kelola pesanan, favorit, alamat, dan informasi akun Anda di sini. Terima kasih sudah berbelanja di <strong>MajuMotor</strong>!</p>

        <div class="akun-header-bar"></div> {{-- Garis pemisah di bawah paragraf --}}

        <div class="akun-stats">
            <div class="item">
                <div class="number">{{ $ordersCount }}</div>
                <div class="label">Orders</div>
            </div>
            <div class="item">
                <div class="number">{{ $favoritesCount }}</div>
                <div class="label">Favorites</div>
            </div>
            <div class="item">
                <div class="number">{{ $addressesCount }}</div>
                <div class="label">Addresses</div>
            </div>
        </div>
    </div>
</div>
@endsection
