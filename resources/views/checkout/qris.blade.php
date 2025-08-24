@extends('layouts.app')

@section('title', 'Pembayaran QRIS')

@section('content')
<style>
    body {
        background: #f4f6f8;
        font-family: 'Segoe UI', sans-serif;
    }
    .qris-container {
        max-width: 600px;
        margin: 60px auto;
        background: #ffffff;
        border: 2px solid #9ede55;
        border-radius: 20px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .qris-header {
        background: linear-gradient(135deg, #9ede55, #c3fa37);
        padding: 20px 30px;
        color: #2c3e50;
        font-size: 24px;
        font-weight: bold;
        border-top-left-radius: 20px;
        border-top-right-radius: 20px;
    }
    .qris-body {
        padding: 40px 30px;
        text-align: center;
    }
    .qris-body p {
        font-size: 16px;
        color: #555;
        margin-bottom: 20px;
    }
    .qris-body img {
        max-width: 280px;
        border: 4px solid #9ede55;
        border-radius: 12px;
        padding: 8px;
        background: #f9f9f9;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .qris-body .total {
        margin-top: 30px;
        font-size: 20px;
        font-weight: bold;
        color: #2c3e50; /* Tetap warna default */
    }
    .qris-body .harga-merah {
        color: #ff0000; /* Hanya angka yang merah */
    }
    .qris-body .btn-pesanan {
        display: inline-block;
        margin-top: 30px;
        background: linear-gradient(135deg, #9ede55, #c3fa37);
        color: #2c3e50;
        padding: 12px 28px;
        border-radius: 8px;
        font-weight: bold;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .qris-body .btn-pesanan:hover {
        opacity: 0.9;
    }
</style>

<div class="qris-container">
    <div class="qris-header">
        Pembayaran via QRIS
    </div>
    <div class="qris-body">
        <p>Silakan scan QR code berikut untuk menyelesaikan pembayaran Anda.</p>
        <img src="{{ asset('images/qris.png') }}" alt="QRIS">
        <p class="total">Total: <span class="harga-merah">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span></p>
        <a href="{{ route('akun.pesanan') }}" class="btn-pesanan">Lihat Pesanan Saya</a>
    </div>
</div>
@endsection
