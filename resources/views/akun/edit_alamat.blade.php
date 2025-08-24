@extends('layouts.app')

@section('title', 'Edit Alamat')

@section('content')
<style>
    body {
        background: #ffffff;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .form-wrapper {
        max-width: 600px;
        margin: 40px auto;
        background: #fff;
        padding: 40px 50px;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }

    h2 {
        margin-bottom: 25px;
        font-size: 24px;
        color: #2c3e50;
        text-align: center;
    }

    input, textarea {
        width: 100%;
        padding: 12px 15px;
        margin-bottom: 20px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 15px;
    }

    button, .btn-kembali {
        padding: 12px 24px;
        font-size: 15px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.3s, transform 0.2s;
        text-decoration: none;
        display: inline-block;
    }

    .btn-simpan {
        background: linear-gradient(135deg,rgb(158, 222, 85),rgb(195, 250, 55));
        color: #fff;
    }

    .btn-simpan:hover {
        transform: translateY(-2px);
    }

    .btn-kembali {
        background-color: #f1f1f1;
        color: #333;
        margin-left: 10px;
    }

    .btn-kembali:hover {
        background-color: #ddd;
        transform: translateY(-2px);
    }

    .form-actions {
        display: flex;
        justify-content: flex-start;
        gap: 15px;
    }
</style>

<div class="form-wrapper">
    <h2>Edit Alamat</h2>

    <form action="{{ route('addresses.update', $address->id) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ old('name', $address->name) }}" placeholder="Nama" required>
        <input type="text" name="phone" value="{{ old('phone', $address->phone) }}" placeholder="No HP" required>
        <textarea name="address" placeholder="Alamat Lengkap" required>{{ old('address', $address->address) }}</textarea>
        <input type="text" name="city" value="{{ old('city', $address->city) }}" placeholder="Kota" required>
        <input type="text" name="province" value="{{ old('province', $address->province) }}" placeholder="Provinsi" required>
        <input type="text" name="postal_code" value="{{ old('postal_code', $address->postal_code) }}" placeholder="Kode Pos" required>

        <div class="form-actions">
            <button type="submit" class="btn-simpan">Simpan Perubahan</button>
            <a href="{{ route('akun.addresses') }}" class="btn-kembali">Kembali</a>
        </div>
    </form>
</div>
@endsection
