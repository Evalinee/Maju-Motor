@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

{{-- BANNER UTAMA --}}
<div style="
    background: linear-gradient(135deg, #9ede55, #c3fa37);
    color: #2c3e50;
    height: 400px;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    text-align: center;
    border-radius: 14px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
">
    <h1 style="font-size: 42px; margin-bottom: 15px; font-weight: 700;">
        Selamat Datang di <span style="color: #f39c12;">MajuMotor !</span>
    </h1>
    <p style="font-size: 18px; max-width: 600px; color: #4f4f4f;">
        Temukan pilihan motor terbaik & terbaru sesuai gaya dan kebutuhan Anda.
        Nikmati promo spesial setiap minggunya — motor impian kini di genggaman!
    </p>
</div>

{{-- PRODUK UNGGULAN --}}
<div style="margin-top: 60px;">
    <h2 style="text-align: center; font-size: 28px; color: #2c3e50; font-weight: 600;">
        Produk Unggulan
    </h2>

    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 30px; margin-top: 30px;">
        @foreach ($motors as $motor)
            <div style="
                width: 420px;
                height: 400px;
                background: #fff;
                border-radius: 20px;
                box-shadow: 0 8px 20px rgba(0,0,0,0.06);
                padding: 15px;
                text-align: center;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                position: relative;
            "
            onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 12px 30px rgba(0,0,0,0.12)'"
            onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.06)'"
            >

                {{-- Gambar Motor --}}
                <a href="{{ route('motor.detail', $motor->id) }}" style="display: block;">
                    <div style="
                        height: 280px;
                        border-radius: 12px;
                        margin-bottom: 15px;
                        overflow: hidden;
                        background: #f9f9f9;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                    ">
                        <img src="{{ asset('images/motor/' . $motor->gambar) }}"
                            alt="{{ $motor->nama }}"
                            style="height: 100%; width: 100%; object-fit: cover; object-position: center;">
                    </div>
                </a>

                {{-- Nama Motor --}}
                <a href="{{ route('motor.detail', $motor->id) }}" style="text-decoration: none;">
                    <strong style="
                        display: block;
                        margin-bottom: 8px;
                        font-size: 18px;
                        color: #2c3e50;
                        font-weight: 600;
                    ">
                        {{ $motor->nama }}
                    </strong>
                </a>

                {{-- Harga + ❤️ --}}
                <div style="display: flex; justify-content: center; align-items: center; gap: 10px; margin: 10px 0;">
                    <p style="color: #e74c3c; font-weight: bold; font-size: 16px; margin: 0;">
                        Rp {{ number_format($motor->harga, 0, ',', '.') }}
                    </p>
                    <form action="{{ route('favorites.add', $motor->id) }}" method="POST">
                        @csrf
                        <button type="submit" style="
                            background: none;
                            border: none;
                            cursor: pointer;
                            font-size: 20px;
                            color: #e74c3c;
                            transition: transform 0.2s ease;
                        "
                        onmouseover="this.style.transform='scale(1.3)'"
                        onmouseout="this.style.transform='scale(1)'">
                            ❤️
                        </button>
                    </form>
                </div>

                {{-- Tombol Add to Cart & Beli Sekarang --}}
                <div style="display: flex; justify-content: space-between; gap: 10px; margin-top: 10px;">

                    @auth
                        {{-- User sudah login --}}
                        <form action="{{ route('cart.add', $motor->id) }}" method="POST" style="flex: 1;">
                            @csrf
                            <button type="submit" style="
                                width: 100%;
                                padding: 10px 0;
                                background: linear-gradient(135deg, #9ede55, #c3fa37);
                                border: none;
                                border-radius: 8px;
                                color: #2c3e50;
                                font-weight: 600;
                                cursor: pointer;
                                font-size: 14px;
                                transition: opacity 0.3s ease;
                            "
                            onmouseover="this.style.opacity='0.9'"
                            onmouseout="this.style.opacity='1'">
                                Tambah ke Keranjang
                            </button>
                        </form>

                        <form action="{{ route('pesanan.beliLangsung') }}" method="POST" style="flex: 1;">
                            @csrf
                            <input type="hidden" name="motor_id" value="{{ $motor->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" style="
                                width: 100%;
                                padding: 10px 0;
                                background: linear-gradient(135deg, #c0de55, #fafb37);
                                border: none;
                                border-radius: 8px;
                                color: #2c3e50;
                                font-weight: 600;
                                cursor: pointer;
                                font-size: 14px;
                                transition: opacity 0.3s ease;
                            "
                            onmouseover="this.style.opacity='0.9'"
                            onmouseout="this.style.opacity='1'">
                                Beli Sekarang
                            </button>
                        </form>
                    @else
                        {{-- User belum login --}}
                        <button onclick="window.location.href='{{ route('login') }}'" style="
                            flex: 1;
                            width: 100%;
                            padding: 10px 0;
                            background: linear-gradient(135deg, #9ede55, #c3fa37);
                            border: none;
                            border-radius: 8px;
                            color: #2c3e50;
                            font-weight: 600;
                            cursor: pointer;
                            font-size: 14px;
                            transition: opacity 0.3s ease;
                        "
                        onmouseover="this.style.opacity='0.9'"
                        onmouseout="this.style.opacity='1'">
                            Tambah ke Keranjang
                        </button>

                        <button onclick="window.location.href='{{ route('login') }}'" style="
                            flex: 1;
                            width: 100%;
                            padding: 10px 0;
                            background: linear-gradient(135deg, #c0de55, #fafb37);
                            border: none;
                            border-radius: 8px;
                            color: #2c3e50;
                            font-weight: 600;
                            cursor: pointer;
                            font-size: 14px;
                            transition: opacity 0.3s ease;
                        "
                        onmouseover="this.style.opacity='0.9'"
                        onmouseout="this.style.opacity='1'">
                            Beli Sekarang
                        </button>
                    @endauth

                </div>

            </div>
        @endforeach
    </div>
</div>

@endsection
