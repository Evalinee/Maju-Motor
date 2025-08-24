<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'MajuMotor')</title>
    <style>
        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
            height: 100%;
        }

        .wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background-color: #222;
            color: white;
            padding: 25px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo img {
            height: 90px;
            margin-right: 20px;
        }

        .logo strong {
            font-size: 30px;
            color: #f39c12;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        nav a {
            color: #eee;
            text-decoration: none;
            font-weight: bold;
            font-size: 18px;
            position: relative;
        }

        nav a::after {
            content: '';
            display: block;
            height: 2px;
            background: #f39c12;
            width: 0;
            transition: width 0.3s;
            margin-top: 4px;
        }

        nav a:hover::after {
            width: 100%;
        }

        .search-icon-group {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .search-box input {
            padding: 10px 40px 10px 15px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            width: 200px;
        }

        .icon-with-badge {
            font-size: 24px;
            position: relative;
            cursor: pointer;
            color: #f39c12;
        }

        .icon-with-badge span {
            position: absolute;
            top: -10px;
            right: -14px;
            background: crimson;
            color: white;
            font-size: 11px;
            padding: 3px 6px;
            border-radius: 50%;
        }

        #account-dropdown {
            display: none;
            position: absolute;
            right: 0;
            background: white;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            margin-top: 10px;
            z-index: 99;
            min-width: 160px;
        }

        #account-dropdown a, #account-dropdown form button {
            display: block;
            padding: 10px 15px;
            color: #333;
            text-decoration: none;
            border: none;
            background: none;
            text-align: left;
            width: 100%;
            cursor: pointer;
        }

        #account-dropdown a:hover,
        #account-dropdown form button:hover {
            background-color: #f4f4f4;
        }

        .content {
            flex: 1;
            padding: 60px 80px;
        }

        .footer {
            background-color: #333;
            color: #ccc;
            text-align: center;
            padding: 35px 20px;
            font-size: 16px;
        }

        .footer span {
            font-weight: normal;
        }
    </style>
</head>
<body>
<div class="wrapper">

    {{-- HEADER --}}
    <header>
        <div class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
            <strong>MajuMotor</strong>
        </div>

        <nav>
            <a href="{{ url('/home') }}">Beranda</a>
            <a href="{{ route('motor') }}">Motor</a>
            <a href="{{ route('tentang') }}">Tentang Kami</a>
            <a href="{{ route('kontak') }}">Kontak</a>
        </nav>

        <div class="search-icon-group">
            <div class="search-box">
                <form action="{{ route('motor.search') }}" method="GET">
                    <input type="text" name="keyword" placeholder="🔍 Cari motor..." value="{{ request('keyword') }}">
                </form>
            </div>

            {{-- 👤 Dropdown Akun --}}
            <div style="position: relative;">
                <div onclick="toggleDropdown()" title="Akun" style="font-size: 26px; color: #f39c12; cursor: pointer;">👤</div>
                <div id="account-dropdown">
                    @auth
                        <a href="{{ route('akun.index') }}">👤 Akun</a>
                        <a href="{{ route('akun.pesanan') }}">🗂️ Pesanan</a>
                        <a href="{{ route('akun.suka') }}">❤️ Favorit</a> {{-- ✔️ dropdown: ke suka.blade.php --}}
                        <form method="POST" action="{{ route('logout') }}" style="margin: 0; padding: 0;">
                            @csrf
                            <button type="submit">🚪 Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}">🔐 Login</a>
                        <a href="{{ route('register') }}">📝 Daftar</a>
                    @endauth
                </div>
            </div>

            {{-- ❤️ Ikon Favorit (header kanan, ke favorit.blade.php) --}}
            @php
                $favoritesCount = \App\Models\Favorite::where('user_id', Auth::id())->count();
                $cart = session('cart', []);
                $cartCount = count($cart);
            @endphp

            <div class="icon-with-badge" title="Favorit" onclick="window.location.href='{{ route('akun.favorit') }}'">
                ❤️<span>{{ $favoritesCount }}</span>
            </div>

            {{-- 🛒 Keranjang --}}
            <div class="icon-with-badge" title="Keranjang" onclick="window.location.href='{{ route('cart') }}'">
                🛒<span>{{ $cartCount }}</span>
            </div>
        </div>
    </header>

    {{-- CONTENT --}}
    <div class="content">
        @yield('content')
    </div>

    {{-- FOOTER --}}
    <footer class="footer">
        <div style="font-size: 18px;">
            &copy; {{ date('Y') }}
            <span style="color: #f39c12; font-weight: bold;">MajuMotor</span> — 
            <span style="color: #aaa; font-size: 16px;">All rights reserved 🔒</span>
        </div>
    </footer>
</div>

<script>
    function toggleDropdown() {
        const dropdown = document.getElementById('account-dropdown');
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    }

    document.addEventListener('click', function(event) {
        const target = event.target;
        const dropdown = document.getElementById('account-dropdown');
        const trigger = document.querySelector('[onclick="toggleDropdown()"]');

        if (!dropdown.contains(target) && !trigger.contains(target)) {
            dropdown.style.display = 'none';
        }
    });
</script>

</body>
</html>
