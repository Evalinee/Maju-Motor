@extends('layouts.app')

@section('title', 'Pembayaran Bank')

@section('content')
<style>
    .bank-wrapper {
        background: #fff;
        border-radius: 12px;
        max-width: 700px;
        margin: 60px auto;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .bank-header {
        background: linear-gradient(135deg, #9ede55, #c3fa37);
        padding: 30px;
        text-align: center;
        font-size: 24px;
        font-weight: bold;
        color: #2c3e50;
    }

    .bank-body {
        padding: 40px;
        text-align: center;
    }

    .bank-body p {
        font-size: 16px;
        color: #2c3e50;
        margin-bottom: 20px;
    }

    .bank-body ul {
        list-style: none;
        padding: 0;
        margin: 20px 0;
        font-size: 16px;
        text-align: left;
        display: inline-block;
    }

    .bank-body li {
        margin-bottom: 12px;
    }

    .bank-body strong {
        color: #9ede55;
    }

    .bank-total {
        font-size: 18px;
        font-weight: bold;
        color: #2c3e50;
        margin-top: 30px;
        background: #f1f9ec;
        padding: 15px 25px;
        border-left: 5px solid #9ede55;
        border-radius: 8px;
        display: inline-block;
    }

    .bank-total span {
        color: #e74c3c;
    }

    .bank-body a.btn-pesanan {
        display: inline-block;
        background: linear-gradient(135deg, #9ede55, #c3fa37);
        color: #2c3e50;
        padding: 12px 28px;
        border-radius: 8px;
        font-weight: bold;
        text-decoration: none;
        margin-top: 30px;
        transition: all 0.3s ease;
    }

    .bank-body a.btn-pesanan:hover {
        opacity: 0.9;
    }
</style>

<div class="bank-wrapper">
    <div class="bank-header">
        Pembayaran via Transfer Bank
    </div>
    <div class="bank-body">
        <p>Silakan transfer ke rekening berikut:</p>
        <ul>
            <li>🏦 <strong>Bank:</strong> <span style="color: #2c3e50;">BCA</span></li>
            <li>💳 <strong>Nomor Rekening:</strong> <span style="color: #2c3e50;">7675326100</span></li>
            <li>👤 <strong>Nama:</strong> <span style="color: #2c3e50;">PT Maju Motor Indonesia</span></li>
        </ul>

        <p class="bank-total">
            💰 Total yang harus dibayar: <span>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
        </p>

        <p style="margin-top: 20px; color: #555;">Setelah melakukan transfer, pesanan Anda akan segera diproses.</p>

        <a href="{{ route('akun.pesanan') }}" class="btn-pesanan">Lihat Pesanan Saya</a>
    </div>
</div>
@endsection
