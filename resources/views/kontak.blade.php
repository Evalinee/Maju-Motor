@extends('layouts.app')

@section('title', 'Kontak Kami')

@section('content')
<div style="
    max-width: 1100px; 
    margin: auto; 
    background: linear-gradient(to bottom right, #ffffff, #f2f6f9); 
    padding: 60px 40px; 
    border-radius: 16px; 
    box-shadow: 0 8px 24px rgba(0,0,0,0.1);
">

    <h1 style="text-align: center; font-size: 36px; color: #2c3e50; margin-bottom: 30px;">
        Hubungi <span style="color: #27ae60;">Kami</span>
    </h1>

    <p style="text-align: center; font-size: 18px; color: #555;">
        Kami siap membantu Anda. Silakan isi formulir di bawah atau hubungi kami langsung melalui kontak yang tersedia.
    </p>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div style="
            background: #d4edda; 
            color: #155724; 
            padding: 12px 20px; 
            border-radius: 8px; 
            margin-top: 20px; 
            text-align: center;">
            {{ session('success') }}
        </div>
    @endif

    <div style="display: flex; flex-wrap: wrap; gap: 40px; margin-top: 50px; justify-content: center;">

        {{-- Formulir Kontak --}}
        <div style="flex: 1; min-width: 300px;">
            <form method="POST" action="{{ route('kontak.kirim') }}" style="display: flex; flex-direction: column; gap: 20px;">
                @csrf
                <input type="text" name="nama" placeholder="Nama Anda" required style="padding: 12px; border-radius: 8px; border: 1px solid #ccc;">
                <input type="email" name="email" placeholder="Email Anda" required style="padding: 12px; border-radius: 8px; border: 1px solid #ccc;">
                <textarea name="pesan" placeholder="Tulis pesan Anda..." rows="6" required style="padding: 12px; border-radius: 8px; border: 1px solid #ccc;"></textarea>
                <button type="submit" style="
                    padding: 12px; 
                    background: linear-gradient(135deg, #9ede55, #c3fa37);
                    color: #2c3e50; 
                    border: none; 
                    border-radius: 8px; 
                    font-size: 16px; 
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.3s;
                " 
                onmouseover="this.style.opacity='0.9'" 
                onmouseout="this.style.opacity='1'">
                    Kirim Pesan 📩
                </button>
            </form>
        </div>

        {{-- Info Kontak --}}
        <div style="
            flex: 1; 
            min-width: 300px; 
            background: linear-gradient(135deg, #e7fdd5, #f9ffea); 
            border: 2px solid #9ede55; 
            padding: 25px; 
            border-radius: 12px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        ">
            <h3 style="color: #27ae60; margin-bottom: 20px; font-weight: 600;">Informasi Kontak</h3>
            <p><strong>📍 Alamat:</strong><br> Jl. Yos Sudarso, Desa Grenggeng, Kec. Karanganyar, Kab. Kebumen, Jawa Tengah 54364, Indonesia</p>
            <p><strong>📞 Telepon:</strong><br> 
                <a href="tel:+6287837536448" style="color: #27ae60; text-decoration: none; font-weight: 500;">+62 878-3753-6448</a>
            </p>
            <p><strong>✉️ Email:</strong><br> 
                <a href="mailto:info@majumotor.com" style="color: #27ae60; text-decoration: none; font-weight: 500;">info@majumotor.com</a>
            </p>

            <div style="margin-top: 20px;">
                <strong>🌐 Sosial Media:</strong><br>
                <a href="#" style="color: #27ae60; margin-right: 10px; font-weight: 500;">Facebook</a> |
                <a href="#" style="color: #27ae60; margin: 0 10px; font-weight: 500;">Twitter</a> |
                <a href="#" style="color: #27ae60; font-weight: 500;">Instagram</a>
            </div>
        </div>
    </div>
</div>
@endsection
