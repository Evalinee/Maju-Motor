@extends('layouts.app')

@section('title', 'Hasil Pencarian')

@section('content')
    <h2 style="text-align: center; font-size: 26px; color: #2c3e50; font-weight: 700; letter-spacing: 0.5px;">
        Hasil Pencarian: <em>{{ $keyword }}</em>
    </h2>

    @if ($motors->isEmpty())
        <p style="
            text-align: center;
            margin-top: 40px;
            font-size: 22px;
            font-weight: bold;
            color: #e74c3c;
        ">
            🚫 Maaf, motor yang Anda cari tidak ditemukan 😢
        </p>
    @else
        <div style="
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            margin-top: 40px;
        ">
            @foreach ($motors as $motor)
                <div style="
                    width: 420px;
                    background: #fff;
                    border-radius: 20px;
                    box-shadow: 0 8px 20px rgba(0,0,0,0.06);
                    padding: 20px;
                    text-align: center;
                    transition: transform 0.3s ease, box-shadow 0.3s ease;
                "
                onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 12px 30px rgba(0,0,0,0.12)'"
                onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.06)'"
                >
                    {{-- Gambar --}}
                    <a href="{{ route('motor.detail', $motor->id) }}" style="text-decoration: none; color: inherit;">
                        @if ($motor->gambar)
                            <img src="{{ asset('images/motor/' . $motor->gambar) }}"
                                alt="{{ $motor->nama }}"
                                style="width:100%; height:300px; object-fit:cover; border-radius: 12px; margin-bottom:15px;">
                        @else
                            <div style="
                                width:100%; height:150px; background:#ccc; margin-bottom:15px;
                                display:flex; align-items:center; justify-content:center; border-radius: 12px;
                            ">
                                [ Gambar ]
                            </div>
                        @endif
                    </a>

                    {{-- Nama & Merek --}}
                    <h3 style="color: #2c3e50; font-size: 20px; margin-bottom: 6px; font-weight: 700;">
                        {{ $motor->nama }}
                    </h3>
                    <p style="font-size: 14px; color: #777;">{{ $motor->deskripsi }}</p>

                    {{-- Harga & Favorit --}}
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

                    {{-- Tombol --}}
                    <div style="display: flex; justify-content: space-between; gap: 10px; margin-top: 10px;">

                        @auth
                            {{-- Jika user sudah login --}}
                            {{-- Tambah ke Keranjang --}}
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

                            {{-- Beli Sekarang --}}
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
                            {{-- Jika user belum login --}}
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
    @endif
@endsection
