@extends('layouts.app')

@section('title', 'Favorit Saya')

@section('content')
<style>
    body {
        background: #f4f6f8;
        font-family: 'Segoe UI', sans-serif;
    }

    .akun-container {
        display: flex;
        gap: 40px;
        margin: 40px;
    }

    .favorites-wrapper {
        flex: 1;
        background: #fff;
        padding: 40px 30px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        min-height: 600px;
    }

    .favorites-title {
        font-size: 24px;
        font-weight: bold;
        color: #2c3e50;
        text-align: center;
        margin-bottom: 10px;
    }

    .favorites-header-bar {
        width: 100%;
        height: 1px;
        background: #ddd;
        margin-bottom: 30px;
    }

    .favorites-content {
        flex: 1;
    }

    .favorites-empty {
        text-align: center;
        margin-top: 60px;
    }

    .favorites-empty img {
        max-width: 280px;
        margin-bottom: 20px;
    }

    .favorites-empty p {
        color: #777;
        margin-bottom: 20px;
        font-size: 16px;
    }

    .favorites-empty a {
        background: linear-gradient(135deg, #9ede55, #c3fa37);
        color: #2c3e50;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: bold;
        text-decoration: none;
    }

    .favorites-empty a:hover {
        opacity: 0.9;
    }

    .favorite-card {
        background: #fdfdfd;
        border-left: 5px solid #9ede55;
        border-radius: 10px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        padding: 20px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
    }

    .favorite-card img {
        width: 120px;
        height: 80px;
        object-fit: cover;
        border-radius: 6px;
        margin-right: 20px;
    }

    .favorite-info {
        flex: 1;
    }

    .favorite-info h4 {
        margin: 0 0 5px;
        font-size: 18px;
        color: #2c3e50;
    }

    .favorite-info p {
        margin: 0;
        font-size: 15px;
        color: #555;
    }

    .remove-btn {
        background: crimson;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        color: #fff;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .remove-btn:hover {
        background: #c0392b;
    }
</style>

<div class="akun-container">
    @include('akun.sidebar')

    <div class="favorites-wrapper">
        <div class="favorites-title">Favorit Saya</div>
        <div class="favorites-header-bar"></div>

        <div class="favorites-content">
            @if ($favorites->count() > 0)
                @foreach ($favorites as $favorite)
                    <div class="favorite-card">
                        <a href="{{ route('motor.detail', $favorite->motor->id) }}">
                            <img src="{{ asset('images/motor/' . $favorite->motor->gambar) }}" alt="{{ $favorite->motor->nama }}">
                        </a>
                        <div class="favorite-info">
                            <h4>{{ $favorite->motor->nama }}</h4>
                            <p>Rp {{ number_format($favorite->motor->harga, 0, ',', '.') }}</p>
                        </div>
                        <form action="{{ route('favorites.remove', $favorite->motor_id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="remove-btn">Hapus</button>
                        </form>
                    </div>
                @endforeach
            @else
                <div class="favorites-empty">
                    <img src="{{ asset('images/gambar1.png') }}" alt="Belum ada favorit">
                    <p>Anda belum menambahkan motor ke daftar favorit.</p>
                    <a href="{{ route('motor') }}">Lihat Produk Motor</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
