@extends('layouts.app')

@section('title', 'Alamat')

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

    .alamat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .alamat-header h2 {
        color: #2c3e50;
        font-size: 22px;
        margin: 0;
    }

    .btn-add {
        background: linear-gradient(135deg, rgb(158, 222, 85), rgb(195, 250, 55));
        color: #fff;
        padding: 10px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .btn-add:hover {
        background: linear-gradient(135deg, rgb(140, 200, 70), rgb(178, 230, 50));
    }

    .alamat-header-bar {
        border-top: 1px solid #ddd;
        margin-bottom: 30px;
    }

    .alamat-item {
        margin-bottom: 20px;
        padding: 20px;
        background-color: #fdfdfd;
        border-left: 5px solid rgb(158, 222, 85);
        border-radius: 10px;
        transition: box-shadow 0.2s ease;
    }

    .alamat-grid {
        display: grid;
        grid-template-columns: 70px auto;
        row-gap: 10px;
        font-size: 15px;
        color: #444;
        
    }

    .alamat-grid .label {
        font-weight: 600;
        color: #444;
        
    }

    .alamat-grid .value::before {
        content: ":";
        display: inline-block;
        width: 20px;
        text-align: right;
        margin-right: 30px;
        
    }

    .no-data {
        text-align: center;
        color: #999;
        margin-top: 60px;
        font-size: 16px;
    }

    .action-buttons {
        margin-top: 15px;
    }

    .action-buttons a,
    .action-buttons form button {
        display: inline-block;
        padding: 6px 12px;
        font-size: 14px;
        border-radius: 5px;
        margin-right: 10px;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-edit {
        background-color: #ffc107;
        color: #fff;
    }

    .btn-delete {
        background-color: #e74c3c;
        color: #fff;
    }

    .btn-edit:hover {
        background-color: #e0a800;
    }

    .btn-delete:hover {
        background-color: #c0392b;
    }

    /* Modal */
    .modal {
        display: none;
        position: fixed;
        z-index: 999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
    }

    .modal-content {
        background-color: #fff;
        margin: 200px auto;
        padding: 30px;
        padding-right:50px;
        border-radius: 10px;
        width: 400px;
        position: relative;
    }

    .modal-content input,
    .modal-content textarea {
        width: 100%;
        padding:10px;
        margin-bottom: 12px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    .modal-content button {
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .btn-simpan {
        background: linear-gradient(135deg, rgb(158, 222, 85), rgb(195, 250, 55));
        color: white;
        margin-right: 10px;
    }

    .btn-simpan:hover {
        background: linear-gradient(135deg, rgb(140, 200, 70), rgb(178, 230, 50));
    }

    .btn-batal {
        background-color: #ccc;
        color: #333;
    }
</style>

<div class="akun-wrapper">
    @include('akun.sidebar')

    <div class="akun-content">
        <div class="alamat-header">
            <h2>Alamat Saya</h2>
            <button class="btn-add" onclick="openModal()">+ Tambah Alamat</button>
        </div>

        <div class="alamat-header-bar"></div>

        @if (isset($addresses) && $addresses->isNotEmpty())
            @foreach ($addresses as $alamat)
                <div class="alamat-item">
                    <div class="alamat-grid">
                        <div class="label">Nama</div>
                        <div class="value">{{ $alamat->name }}</div>

                        <div class="label">No HP</div>
                        <div class="value">{{ $alamat->phone }}</div>

                        <div class="label">Alamat</div>
                        <div class="value">{{ $alamat->address }}</div>

                        <div class="label">Kota</div>
                        <div class="value">{{ $alamat->city }}</div>

                        <div class="label">Provinsi</div>
                        <div class="value">{{ $alamat->province }}</div>

                        <div class="label">Kode Pos</div>
                        <div class="value">{{ $alamat->postal_code }}</div>
                    </div>

                    <div class="action-buttons">
                        <a href="{{ route('addresses.edit', $alamat->id) }}" class="btn-edit">Edit</a>

                        <form action="{{ route('addresses.destroy', $alamat->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        @else
            <div class="no-data">Belum ada alamat yang ditambahkan.</div>
        @endif
    </div>
</div>

<!-- Modal Form Tambah Alamat -->
<div id="modal-alamat" class="modal">
    <div class="modal-content">
        <h3>Tambah Alamat</h3>
        <form action="{{ route('addresses.store') }}" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Nama" required>
            <input type="text" name="phone" placeholder="No HP" required>
            <textarea name="address" placeholder="Alamat Lengkap" required></textarea>
            <input type="text" name="city" placeholder="Kota" required>
            <input type="text" name="province" placeholder="Provinsi" required>
            <input type="text" name="postal_code" placeholder="Kode Pos" required>
            <button type="submit" class="btn-simpan">Simpan</button>
            <button type="button" class="btn-batal" onclick="closeModal()">Batal</button>
        </form>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('modal-alamat').style.display = 'block';
    }

    function closeModal() {
        document.getElementById('modal-alamat').style.display = 'none';
    }
</script>
@endsection
