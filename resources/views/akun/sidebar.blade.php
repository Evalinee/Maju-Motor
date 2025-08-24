<style>
    .akun-sidebar {
        width: 260px;
        background: #fff;
        padding: 30px 20px;
        padding-right:40px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .akun-sidebar .profile {
        text-align: center;
        margin-bottom: 30px;
    }

    .akun-sidebar .profile .avatar {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        overflow: hidden;
        background: #eee;
        color: #2c3e50;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin: 0 auto 10px;
        font-weight: bold;
    }

    .akun-sidebar .profile .avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .akun-sidebar .profile strong {
        display: block;
        margin-bottom: 5px;
        font-size: 16px;
        color: #2c3e50;
    }

    .akun-sidebar .profile small {
        color: #666;
        font-size: 13px;
    }

    .akun-sidebar hr {
        border: none;
        border-top: 1px solid #eee;
        margin: 20px 0;
    }

    .akun-sidebar ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .akun-sidebar li {
        margin-bottom: 18px;
    }

    .akun-sidebar a,
    .akun-sidebar button {
        text-decoration: none;
        color: #34495e;
        background: none;
        border: none;
        cursor: pointer;
        padding: 10px 12px;
        font: inherit;
        display: flex;
        align-items: center;
        gap: 12px;
        border-radius: 6px;
        transition: background 0.2s, color 0.2s;
        width: 100%;
        text-align: left;
    }

    .akun-sidebar a:hover,
    .akun-sidebar button:hover {
        background: linear-gradient(135deg, rgb(158, 222, 85), rgb(195, 250, 55));
        color: #fff;
    }

    .akun-sidebar form {
        margin: 0;
    }
</style>

<div class="akun-sidebar">
    <div class="profile">
        <div class="avatar">
            @if(Auth::user()->avatar)
                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Avatar">
            @else
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            @endif
        </div>
        <strong>Hi, {{ Auth::user()->name }}</strong>
        <small>{{ Auth::user()->email }}</small>
    </div>
    <hr>
    <ul>
        <li><a href="{{ route('akun.index') }}">👤 Akun</a></li>
        <li><a href="{{ route('akun.pesanan') }}">🗂️ Pesanan</a></li>
        <li><a href="{{ route('akun.suka') }}">❤️ Favorit</a></li>
        <li><a href="{{ route('akun.addresses') }}">📍 Alamat</a></li>
        <li><a href="{{ route('profile.edit') }}">✏️ Edit Profil</a></li>
        <li><a href="{{ route('password.edit') }}">🔑 Kata Sandi</a></li>
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">🚪 Keluar</button>
            </form>
        </li>
    </ul>
</div>
