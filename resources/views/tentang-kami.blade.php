@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<div style="
    max-width: 1000px;
    margin: auto;
    background: linear-gradient(135deg, rgb(249, 249, 235), #e7f7cf);
    padding: 60px 40px;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
">

    <h1 style="
        text-align: center;
        font-size: 40px;
        color: #2c3e50;
        margin-bottom: 20px;
        font-weight: 700;
    ">
        Tentang <span style="color: #9ede55;">MajuMotor</span>
    </h1>

    <p style="font-size: 18px; line-height: 1.9; color: #4f4f4f; text-align: justify;">
        <strong>MajuMotor</strong> adalah solusi terpercaya untuk kebutuhan kendaraan roda dua Anda. Kami menyediakan beragam motor dari merek ternama seperti Yamaha, Honda, Suzuki, hingga Kawasaki. Sejak berdiri pada tahun <strong>2023</strong>, MajuMotor hadir dengan komitmen memberikan <span style="color: #27ae60; font-weight: 600;">harga terbaik</span>, <span style="color: #3498db; font-weight: 600;">pelayanan maksimal</span>, dan <span style="color: #8e44ad; font-weight: 600;">kemudahan berbelanja</span> kepada pelanggan di seluruh Indonesia.
    </p>

    <p style="font-size: 18px; line-height: 1.9; color: #4f4f4f; text-align: justify;">
        Dengan sistem <em>online showroom</em>, pelanggan dapat dengan mudah mencari, memilih, dan membeli motor impian langsung dari rumah. Kami menghadirkan tampilan yang ramah pengguna, sistem pencarian cepat, serta fitur-fitur seperti wishlist, keranjang belanja, dan promo spesial tiap minggu.
    </p>

    <p style="font-size: 18px; line-height: 1.9; color: #4f4f4f; text-align: justify;">
        Kami percaya bahwa kenyamanan dan kepercayaan pelanggan adalah kunci kesuksesan. Oleh karena itu, kami selalu terbuka untuk kritik, saran, dan masukan dari Anda.
    </p>

    <!-- <div style="margin: 50px 0; text-align: center;">
        <img src="{{ asset('images/about-us.jpg') }}" alt="Tentang Kami"
            style="max-width: 100%; border-radius: 12px; box-shadow: 0 8px 16px rgba(0,0,0,0.1);">
    </div> -->

    <div style="
        padding: 30px;
        background: #f8fff0;
        border: 2px dashed #9ede55;
        border-radius: 12px;
    ">
        <h2 style="color: #27ae60; font-size: 24px; margin-bottom: 15px; font-weight: 600;">Hubungi Kami</h2>
        <p style="font-size: 17px; color: #4f4f4f;">
            Anda bisa menghubungi tim kami melalui email berikut:
            <br>
            <a href="mailto:info@majumotor.com" style="
                color: #3498db;
                font-weight: bold;
                text-decoration: none;
            ">
                📧 info@majumotor.com
            </a>
        </p>
        <p style="font-size: 17px; color: #4f4f4f;">
            Atau kunjungi langsung kantor pusat kami:
            <br>
            <span style="font-weight: bold; color: #2c3e50;">
                🏢 Jl. Yos Sudarso, Desa Grenggeng, Kec. Karanganyar, Kab. Kebumen, Jawa Tengah 54364, Indonesia
            </span>
        </p>
    </div>

    <div style="text-align: center; margin-top: 40px; color: #888; font-size: 16px;">
        Kami senang bisa melayani Anda 💚 — Tim <strong style="color: #27ae60;">MajuMotor</strong>
    </div>

</div>
@endsection
