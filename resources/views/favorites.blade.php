@extends('layouts.app')

@section('title', 'Favorit')

@section('content')
<style>
    .favorite-overlay {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.3);
        z-index: 9998;
    }

    .favorite-drawer {
        position: fixed;
        top: 0;
        right: 0;
        width: 400px;
        max-width: 100%;
        height: 100%;
        background: #fff;
        box-shadow: -2px 0 20px rgba(0,0,0,0.15);
        display: flex;
        flex-direction: column;
        z-index: 9999;
        border-top-left-radius: 12px;
        border-bottom-left-radius: 12px;
    }

    .favorite-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 25px;
        border-bottom: 1px solid #eee;
        font-size: 20px;
        font-weight: bold;
        color: #2c3e50;
        background: linear-gradient(135deg, #9ede55, #c3fa37);
    }

    .favorite-header .close-btn {
        font-size: 22px;
        cursor: pointer;
        color: #2c3e50;
        transition: color 0.2s;
    }

    .favorite-header .close-btn:hover {
        color: #155724;
    }

    .favorite-body {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        background: #f9f9f9;
    }

    .favorite-item {
        position: relative;
        display: flex;
        align-items: center;
        border-bottom: 1px solid #eee;
        padding: 12px 0;
    }

    .favorite-item img {
        width: 60px;
        height: 40px;
        object-fit: cover;
        border-radius: 6px;
        margin-right: 10px;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        transition: transform 0.2s ease;
    }

    .favorite-item img:hover {
        transform: scale(1.05);
    }

    .favorite-item-info {
        flex: 1;
    }

    .favorite-item-name {
        font-weight: bold;
        color: #2c3e50;
        font-size: 16px;
    }

    .favorite-item-price {
        font-size: 14px;
        color: #888;
    }

    .remove-favorite {
        position: absolute;
        top: 10px;
        right: 10px;
    }

    .remove-favorite button {
        background: none;
        border: none;
        color: #e74c3c;
        font-size: 18px;
        cursor: pointer;
        transition: color 0.2s;
    }

    .remove-favorite button:hover {
        color: #c0392b;
    }

    .empty-favorite {
        text-align: center;
        margin-top: 80px;
    }

    .empty-favorite img {
        max-width: 180px;
        margin-bottom: 20px;
    }

    .empty-favorite p {
        color: #777;
        margin-bottom: 20px;
    }

    .empty-favorite a {
        display: inline-block;
        background: linear-gradient(135deg, #9ede55, #c3fa37);
        color: #2c3e50;
        text-decoration: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: bold;
        transition: all 0.3s ease;
    }

    .empty-favorite a:hover {
        opacity: 0.9;
    }
</style>

{{-- Overlay --}}
<div class="favorite-overlay" onclick="window.location.href='{{ route('motor') }}'"></div>

{{-- Drawer --}}
<div class="favorite-drawer">
    <div class="favorite-header">
        <span>❤️ Favorit</span>
        <span class="close-btn" onclick="window.location.href='{{ route('motor') }}'">✖</span>
    </div>

    <div class="favorite-body">
        @if ($favorites->count() > 0)
            @foreach ($favorites as $favorite)
                <div class="favorite-item">
                    <a href="{{ route('motor.detail', $favorite->motor->id) }}">
                        <img src="{{ asset('images/motor/' . $favorite->motor->gambar) }}" alt="{{ $favorite->motor->nama }}">
                    </a>
                    <div class="favorite-item-info">
                        <a href="{{ route('motor.detail', $favorite->motor->id) }}" style="text-decoration: none; color: inherit;">
                            <div class="favorite-item-name">{{ $favorite->motor->nama }}</div>
                            <div class="favorite-item-price">Rp {{ number_format($favorite->motor->harga, 0, ',', '.') }}</div>
                        </a>
                    </div>
                    <div class="remove-favorite">
                        <form action="{{ route('favorites.remove', $favorite->motor_id) }}" method="POST" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">✖</button>
                        </form>
                    </div>
                </div>
            @endforeach
        @else
            <div class="empty-favorite">
                <img src="{{ asset('images/Keranjang.png') }}" alt="Tidak ada favorit">
                <p>Belum ada produk favorit.</p>
                <a href="{{ route('motor') }}">Lihat Produk</a>
            </div>
        @endif
    </div>
</div>
@endsection
