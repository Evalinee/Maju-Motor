@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div style="padding: 40px; max-width: 1200px; margin: 0 auto;">
    <h2 style="font-size: 28px; font-weight: 700; color: #2c3e50; margin-bottom: 10px; text-align: center;">
        Detail Pesanan
    </h2>
    <div style="height: 4px; width: 100%; background: linear-gradient(to right, #9ede55, #c3fa37); margin-bottom: 30px; border-radius: 2px;"></div>

    <form id="checkoutForm" action="{{ route('checkout.process') }}" method="POST">
        @csrf
        {{-- 👉 Tambah input hidden order_id --}}
        <input type="hidden" name="order_id" value="{{ $order->id }}">

        <div style="display: flex; flex-wrap: wrap; gap: 30px; justify-content: center; padding: 30px; background: #f9f9f9; border-radius: 20px; box-shadow: 0 10px 30px rgba(157, 222, 85, 0.2);">

            {{-- ALAMAT --}}
            <div style="flex: 1; min-width: 320px; max-width: 500px;">
                <div style="background-color: #ffffff; border-radius: 14px; padding: 24px; box-shadow: 0 6px 15px rgba(0, 0, 0, 0.06); border: 2px solid #9ede55;">
                    <h4 style="font-size: 20px; font-weight: bold; margin-bottom: 16px; color: #2c3e50;">Alamat Pengiriman</h4>

                    @if ($addresses->count())
                        <select name="alamat_id" id="alamatSelect" onchange="tampilkanDetailAlamat()" required style="width: 100%; padding: 12px; font-size: 16px; border-radius: 8px; border: 2px solid #9ede55; margin-bottom: 20px; background: #f8fff3;">
                            <option value="">-- Pilih Alamat --</option>
                            @foreach ($addresses as $address)
                                <option value="{{ $address->id }}"
                                    data-nama="{{ $address->name }}"
                                    data-phone="{{ $address->phone }}"
                                    data-alamat="{{ $address->address }}"
                                    data-kota="{{ $address->city }}"
                                    data-provinsi="{{ $address->province }}"
                                    data-kodepos="{{ $address->postal_code }}">
                                    {{ $address->name }} - {{ $address->city }}
                                </option>
                            @endforeach
                        </select>

                        <div id="detailAlamat" style="border-left: 6px solid #c3fa37; background: #f9f9f9; border-radius: 8px; padding: 16px 20px; font-size: 16px; line-height: 1.7;">
                            <div><strong>Nama</strong> : <span id="namaUser">-</span></div>
                            <div><strong>No HP</strong> : <span id="noHpUser">-</span></div>
                            <div><strong>Alamat</strong> : <span id="alamatUser">-</span></div>
                            <div><strong>Kota</strong> : <span id="kotaUser">-</span></div>
                            <div><strong>Provinsi</strong> : <span id="provinsiUser">-</span></div>
                            <div><strong>Kode Pos</strong> : <span id="kodeposUser">-</span></div>
                        </div>

                        {{-- TOMBOL WHATSAPP --}}
                        <a id="waBtn"
                           href="#"
                           target="_blank"
                           style="display: inline-block; margin-top: 20px; background:linear-gradient(to right, #9ede55, #c3fa37); color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: bold;">
                           📞 Tanya via WhatsApp
                        </a>

                    @else
                        <p style="color: red;">Belum ada alamat. Tambahkan di akun Anda.</p>
                    @endif
                </div>
            </div>

            {{-- MOTOR LIST --}}
            <div style="flex: 1; min-width: 320px; max-width: 500px;">
                <div style="background-color: #ffffff; border-radius: 14px; padding: 24px; box-shadow: 0 6px 15px rgba(0, 0, 0, 0.06); border: 2px solid #9ede55;">
                    <h4 style="font-size: 20px; font-weight: bold; margin-bottom: 16px; color: #2c3e50;">Motor yang Dipesan</h4>

                    @php
                        $totalHarga = 0;
                    @endphp

                    @foreach ($order->items as $item)
                        @if ($item->motor)
                            @php
                                $totalHarga += $item->harga * $item->quantity;
                            @endphp
                            <div style="margin-bottom: 30px;"
                                 data-motor
                                 data-nama="{{ $item->motor->nama }}"
                                 data-qty="{{ $item->quantity }}"
                                 data-harga="{{ number_format($item->harga, 0, ',', '.') }}">
                                <img src="{{ asset('images/motor/' . $item->motor->gambar) }}"
                                    alt="{{ $item->motor->nama }}"
                                    style="width: 100%; height: 240px; object-fit: cover; border-radius: 10px; margin-bottom: 10px;">

                                <div style="font-size: 16px; line-height: 1.6; color: #2c3e50;">
                                    <strong style="font-size: 18px;">{{ $item->motor->nama }}</strong><br>
                                    Harga: <strong style="color: #27ae60;">Rp {{ number_format($item->harga, 0, ',', '.') }}</strong><br>
                                    Jumlah: {{ $item->quantity }}<br>
                                    Status: <span style="color: #ffc107; font-weight: bold;">Pending</span>
                                </div>
                            </div>
                        @else
                            <p style="color:red;">Data motor tidak ditemukan.</p>
                        @endif
                    @endforeach

                    {{-- TOTAL HARGA --}}
                    <h4 style="font-size: 18px; margin: 10px 0;">Total Harga: <strong style="color: #e74c3c;">Rp {{ number_format($totalHarga, 0, ',', '.') }}</strong></h4>

                    {{-- METODE PEMBAYARAN --}}
                    <h4 style="font-size: 18px; margin-bottom: 10px;">Metode Pembayaran:</h4>
                    <!-- <label><input type="radio" name="metode_pembayaran" value="qris" required> QRIS</label><br> -->
                    <label><input type="radio" name="metode_pembayaran" value="bank"> Transfer Bank</label><br><br>

                    <button id="bayarSekarangBtn" type="submit"
                        style="background: linear-gradient(to right, #9ede55, #c3fa37);
                            color: #2c3e50;
                            padding: 14px 20px;
                            border-radius: 8px;
                            font-weight: 600;
                            font-size: 16px;
                            text-align: center;
                            border: none;
                            width: 100%;"
                        disabled>
                        🛒 Bayar Sekarang
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function tampilkanDetailAlamat() {
    const select = document.getElementById('alamatSelect');
    const selected = select.options[select.selectedIndex];

    if (selected.value === "") {
        document.getElementById('namaUser').innerText = "-";
        document.getElementById('noHpUser').innerText = "-";
        document.getElementById('alamatUser').innerText = "-";
        document.getElementById('kotaUser').innerText = "-";
        document.getElementById('provinsiUser').innerText = "-";
        document.getElementById('kodeposUser').innerText = "-";
        document.getElementById('bayarSekarangBtn').disabled = true;
    } else {
        document.getElementById('namaUser').innerText = selected.dataset.nama;
        document.getElementById('noHpUser').innerText = selected.dataset.phone;
        document.getElementById('alamatUser').innerText = selected.dataset.alamat;
        document.getElementById('kotaUser').innerText = selected.dataset.kota;
        document.getElementById('provinsiUser').innerText = selected.dataset.provinsi;
        document.getElementById('kodeposUser').innerText = selected.dataset.kodepos;
        document.getElementById('bayarSekarangBtn').disabled = false;

        generateWaMessage();
    }
}

function generateWaMessage() {
    const nama = document.getElementById('namaUser').innerText;
    const noHp = document.getElementById('noHpUser').innerText;
    const alamat = document.getElementById('alamatUser').innerText;
    const kota = document.getElementById('kotaUser').innerText;
    const provinsi = document.getElementById('provinsiUser').innerText;
    const kodepos = document.getElementById('kodeposUser').innerText;

    let motorInfo = "";
    const motors = document.querySelectorAll('[data-motor]');
    motors.forEach(motor => {
        const namaMotor = motor.dataset.nama;
        const qty = motor.dataset.qty;
        const harga = motor.dataset.harga;
        motorInfo += `\n• Nama Motor : ${namaMotor}\n  Jumlah : ${qty}\n  Harga : Rp ${harga}\n`;
    });

    const pesan = `Halo Admin,\n\nSaya mau tanya dulu tentang pesanan saya:\n\n==== ALAMAT ====\nNama : ${nama}\nNo HP : ${noHp}\nAlamat : ${alamat}\nKota : ${kota}\nProvinsi : ${provinsi}\nKode Pos : ${kodepos}\n\n==== DETAIL MOTOR ====\n${motorInfo}`;

    const waNumber = '6289685523765'; // Ganti nomor admin
    const link = `https://wa.me/${waNumber}?text=${encodeURIComponent(pesan)}`;

    document.getElementById('waBtn').href = link;
}

window.onload = tampilkanDetailAlamat;
</script>
@endsection
