@extends('layouts.app')

@section('title', 'Pesanan Saya')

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
    .orders-wrapper {
        flex: 1;
        background: #fff;
        padding: 40px 30px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        min-height: 600px;
    }
    .orders-title {
        font-size: 24px;
        font-weight: bold;
        color: #2c3e50;
        text-align: center;
        margin-bottom: 10px;
    }
    .orders-header-bar {
        width: 100%;
        height: 1px;
        background: #ddd;
        margin-bottom: 30px;
    }
    .orders-content {
        flex: 1;
    }
    .orders-empty {
        text-align: center;
        margin-top: 60px;
    }
    .orders-empty img {
        max-width: 280px;
        margin-bottom: 20px;
    }
    .orders-empty p {
        color: #777;
        margin-bottom: 20px;
        font-size: 16px;
    }
    .orders-empty a {
        background: linear-gradient(135deg, #9ede55, #c3fa37);
        color: #2c3e50;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: bold;
        text-decoration: none;
    }
    .order-box {
        background: #fdfdfd;
        border-left: 5px solid #9ede55;
        border-radius: 10px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        padding: 20px;
        margin-bottom: 20px;
    }
    .motor-item {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }
    .motor-item img {
        width: 100px;
        height: 70px;
        object-fit: cover;
        border-radius: 6px;
        margin-right: 20px;
    }
    .motor-info {
        flex: 1;
    }
    .motor-info h4 {
        margin: 0 0 5px;
        font-size: 18px;
        color: #2c3e50;
    }
    .motor-info p {
        margin: 0;
        font-size: 15px;
        color: #555;
    }
    .order-summary {
        border-top: 1px solid #ddd;
        margin-top: 15px;
        padding-top: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    .order-status {
        font-size: 14px;
        font-weight: bold;
        color: #e74c3c; /* Merah untuk semua status */
    }
    .btn-group {
        display: flex;
        gap: 10px;
    }
    .buy-now-btn, .delete-btn {
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: bold;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
    }
    .buy-now-btn {
        background: linear-gradient(135deg, #ffc107, #c3fa37);
        color: #2c3e50;
    }
    .buy-now-btn:hover {
        opacity: 0.9;
    }
    .delete-btn {
        background: #ff6b6b;
        color: #fff;
    }
    .delete-btn:hover {
        background: #e55050;
    }
</style>

<div class="akun-container">
    @include('akun.sidebar')

    <div class="orders-wrapper">
        <div class="orders-title">Pesanan Saya</div>
        <div class="orders-header-bar"></div>

        <div class="orders-content">
            @forelse ($orders as $order)
                <div class="order-box">
                    @foreach ($order->items as $item)
                        <div class="motor-item">
                            @if ($item->motor)
                                <img src="{{ asset('images/motor/' . $item->motor->gambar) }}" alt="{{ $item->motor->nama }}">
                                <div class="motor-info">
                                    <h4>{{ $item->motor->nama }}</h4>
                                    <p>Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                                    <p>Jumlah: {{ $item->quantity }}</p>
                                </div>
                            @else
                                <div class="motor-info">
                                    <h4>Data motor tidak ditemukan</h4>
                                    <p>Jumlah: {{ $item->quantity }}</p>
                                </div>
                            @endif
                        </div>
                    @endforeach

                    <div class="order-summary">
                        <p class="order-status">
                            <span style="color: #ffc107;">Status:</span>
                            <span style="color: {{ strtolower($order->status) === 'pending' ? '#e74c3c' : '#2c3e50' }};">
                                {{ ucfirst($order->status) }}
                            </span>
                        </p>
                        <p><strong>Total:</strong> Rp {{ number_format($order->total_harga, 0, ',', '.') }}</p>
                        <div class="btn-group">
                            <a href="{{ route('pesanan.detail', $order->id) }}" class="buy-now-btn">Lihat Detail</a>
                            <form action="{{ route('pesanan.hapus', $order->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="orders-empty">
                    <img src="{{ asset('images/gambar1.png') }}" alt="Belum ada pesanan">
                    <p>Anda belum memiliki pesanan apapun.</p>
                    <a href="{{ route('motor') }}">Belanja Sekarang</a>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
