@extends('layouts.app')

@section('title', $motor->nama)

@section('content')
<style>
    .motor-detail {
        max-width: 800px;
        margin: 40px auto;
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        padding: 30px;
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
    }

    .motor-image {
        flex: 1 1 300px;
        text-align: center;
    }

    .motor-image img {
        max-width: 100%;
        border-radius: 10px;
        border: 1px solid #ddd;
    }

    .motor-info {
        flex: 1 1 300px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .motor-info h1 {
        font-size: 30px;
        margin-bottom: 15px;
        color: #2c3e50;
        font-weight: 700;
    }

    .motor-info p {
        font-size: 16px;
        margin-bottom: 10px;
        color: #555;
    }

    .motor-price-fav {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .motor-price {
        font-size: 24px;
        font-weight: bold;
        color: #e74c3c;
    }

    .btn-group {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-primary {
        background: linear-gradient(135deg, #9ede55, #c3fa37);
        border: none;
        padding: 12px 24px;
        color: #2c3e50;
        font-weight: 600;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        opacity: 0.9;
    }

    .btn-secondary {
        background: linear-gradient(135deg, #c0de55, #fafb37);
        border: none;
        padding: 12px 24px;
        color: #2c3e50;
        font-weight: 600;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-secondary:hover {
        opacity: 0.9;
    }

    .fav-button {
        background: none;
        border: none;
        cursor: pointer;
        font-size: 24px;
        color: #e74c3c;
        transition: transform 0.2s ease;
    }

    .fav-button:hover {
        transform: scale(1.3);
    }
</style>

<div class="motor-detail">
    <div class="motor-image">
        <img src="{{ asset('images/motor/' . $motor->gambar) }}" alt="{{ $motor->nama }}">
    </div>
    <div class="motor-info">
        <h1>{{ $motor->nama }}</h1>

        {{-- Harga + ❤️ --}}
        <div class="motor-price-fav">
            <div class="motor-price">Rp {{ number_format($motor->harga, 0, ',', '.') }}</div>
            <form action="{{ route('favorites.add', $motor->id) }}" method="POST">
                @csrf
                <button type="submit" class="fav-button">❤️</button>
            </form>
        </div>

        <p><strong>Deskripsi:</strong> {{ $motor->deskripsi }}</p>

        <div class="btn-group mt-3">
            @auth
                {{-- Sudah login --}}
                <a href="{{ route('cart.add', $motor->id) }}" class="btn-primary"
                   onclick="event.preventDefault(); document.getElementById('add-to-cart-form').submit();">
                   Tambah ke Keranjang
                </a>
                <form id="add-to-cart-form" action="{{ route('cart.add', $motor->id) }}" method="POST" style="display: none;">
                    @csrf
                </form>

                <a href="{{ route('pesanan.beliLangsung') }}" class="btn-secondary"
                   onclick="event.preventDefault(); document.getElementById('buy-now-form').submit();">
                   Beli Sekarang
                </a>
                <form id="buy-now-form" action="{{ route('pesanan.beliLangsung') }}" method="POST" style="display: none;">
                    @csrf
                    <input type="hidden" name="motor_id" value="{{ $motor->id }}">
                    <input type="hidden" name="quantity" value="1">
                </form>
            @else
                {{-- Belum login --}}
                <a href="{{ route('login') }}" class="btn-primary">Tambah ke Keranjang</a>
                <a href="{{ route('login') }}" class="btn-secondary">Beli Sekarang</a>
            @endauth
        </div>
    </div>
</div>
@endsection
