@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<style>
    body {
        background: #f4f6f8;
        font-family: 'Segoe UI', sans-serif;
    }

    .akun-wrapper {
        display: flex;
        gap: 40px;
        margin: 40px;
    }

    .akun-content {
        flex: 1;
        background: #fff;
        padding: 40px 30px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .edit-header h2 {
        color: #2c3e50;
        font-size: 22px;
        margin-bottom: 30px;
    }

    .form-group {
        margin-bottom: 20px;
        padding-right:26px;
    }

    .form-group label {
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
    }

    .form-group input[type="text"],
    .form-group input[type="email"] {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }

    .btn-submit {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        background: linear-gradient(135deg, rgb(158, 222, 85), rgb(195, 250, 55));
        color: #fff;
        transition: background 0.3s ease;
    }

    .btn-submit:hover {
        background: linear-gradient(135deg, rgb(140, 200, 70), rgb(178, 230, 50));
    }

    .avatar-upload {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
        position: relative;
    }

    .avatar-preview {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #ddd;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: #aaa;
        background: #eee;
    }

    .avatar-upload input[type="file"] {
        display: none;
    }
</style>

<div class="akun-wrapper">
    @include('akun.sidebar')

    <div class="akun-content">
        <div class="edit-header">
            <h2>Edit Profil</h2>
        </div>

        <form id="profile-form" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="avatar-upload">
                <label for="avatarInput">
                    @if($user && $user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="avatar-preview">
                    @else
                        <div class="avatar-preview">+</div>
                    @endif
                </label>
                <input id="avatarInput" type="file" name="avatar" accept="image/*">
            </div>

            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
            </div>

            <button type="submit" class="btn-submit">Simpan Perubahan</button>
        </form>
    </div>
</div>

<script>
    const avatarInput = document.getElementById('avatarInput');
    const form = document.getElementById('profile-form');

    avatarInput.addEventListener('change', () => {
        if (avatarInput.files.length > 0) {
            form.submit();
        }
    });
</script>
@endsection
