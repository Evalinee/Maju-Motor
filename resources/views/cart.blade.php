@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
<style>
    .cart-overlay {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.3);
        z-index: 9998;
    }

    .cart-drawer {
        position: fixed;
        top: 0;
        right: 0;
        width: 400px;
        max-width: 100%;
        height: 100%;
        background: #fff;
        box-shadow: -2px 0 20px rgba(0,0,0,0.15);
        display: flex;
        flex-direction: column;
        z-index: 9999;
        border-top-left-radius: 12px;
        border-bottom-left-radius: 12px;
    }

    .cart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 25px;
        border-bottom: 1px solid #eee;
        font-size: 20px;
        font-weight: bold;
        color: #2c3e50;
        background: linear-gradient(135deg, #9ede55, #c3fa37);
    }

    .cart-header .close-btn {
        font-size: 22px;
        cursor: pointer;
        color: #2c3e50;
        transition: color 0.2s;
    }

    .cart-header .close-btn:hover {
        color: #155724;
    }

    .cart-body {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        background: #f9f9f9;
    }

    .cart-item {
        position: relative;
        display: flex;
        align-items: center;
        border-bottom: 1px solid #eee;
        padding: 12px 0;
    }

    .cart-item img {
        width: 60px;
        height: 40px;
        object-fit: cover;
        border-radius: 6px;
        margin: 0 10px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        transition: transform 0.2s ease;
    }

    .cart-item img:hover {
        transform: scale(1.05);
    }

    .cart-item-info {
        flex: 1;
    }

    .cart-item-name a {
        color: #2c3e50;
        font-weight: bold;
        font-size: 16px;
        text-decoration: none;
    }

    .cart-item-price {
        font-size: 14px;
        color: #888;
    }

    .cart-item-qty {
        font-size: 13px;
        color: #555;
    }

    .remove-form {
        position: absolute;
        top: 10px;
        right: 10px;
    }

    .remove-btn {
        background: none;
        border: none;
        color: #e74c3c;
        font-size: 18px;
        cursor: pointer;
        transition: color 0.2s;
    }

    .remove-btn:hover {
        color: #c0392b;
    }

    .select-all {
        display: flex;
        align-items: center;
        font-size: 14px;
        margin-bottom: 10px;
        color: #2c3e50;
    }

    .cart-footer {
        padding: 20px;
        border-top: 1px solid #eee;
        background: #fff;
    }

    .cart-total-row {
        display: flex;
        justify-content: space-between;
        font-weight: bold;
        font-size: 15px;
        margin-bottom: 12px;
        color: #2c3e50;
    }

    .cart-footer button {
        display: block;
        width: 100%;
        background: linear-gradient(135deg, #9ede55, #c3fa37);
        color: #2c3e50;
        text-align: center;
        padding: 12px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
    }

    .cart-footer button:disabled {
        background: #ccc;
        cursor: not-allowed;
    }

    .empty-cart {
        text-align: center;
        margin-top: 80px;
    }

    .empty-cart img {
        max-width: 180px;
        margin-bottom: 20px;
    }

    .empty-cart p {
        color: #777;
        margin-bottom: 20px;
    }

    .empty-cart a {
        display: inline-block;
        background: linear-gradient(135deg, #9ede55, #c3fa37);
        color: #2c3e50;
        text-decoration: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: bold;
        transition: all 0.3s ease;
    }

    .empty-cart a:hover {
        opacity: 0.9;
    }
</style>

<div class="cart-overlay" onclick="window.location.href='{{ route('motor') }}'"></div>

<div class="cart-drawer">
    <div class="cart-header">
        <span>🛒 Keranjang</span>
        <span class="close-btn" onclick="window.location.href='{{ route('motor') }}'">✖</span>
    </div>

    @if (count($cart) > 0)
        <form action="{{ route('cart.checkout') }}" method="POST" id="checkoutForm" style="display: flex; flex-direction: column; flex: 1;">
            @csrf

            <div class="cart-body">
                <div class="select-all">
                    <input type="checkbox" id="selectAll" style="margin-right: 6px;"> Pilih Semua
                </div>

                @foreach ($cart as $id => $item)
                    <div class="cart-item">
                        <input type="checkbox" name="items[]" value="{{ $id }}" class="item-checkbox"
                            data-total="{{ $item['harga'] * $item['quantity'] }}">

                        <a href="{{ route('motor.detail', $id) }}">
                            <img src="{{ asset('images/motor/' . $item['gambar']) }}" alt="{{ $item['nama'] }}">
                        </a>

                        <div class="cart-item-info">
                            <div class="cart-item-name">
                                <a href="{{ route('motor.detail', $id) }}">{{ $item['nama'] }}</a>
                            </div>
                            <div class="cart-item-price">Rp {{ number_format($item['harga'], 0, ',', '.') }}</div>
                            <div class="cart-item-qty">Qty: {{ $item['quantity'] }}</div>
                        </div>

                        <!-- Tombol X hanya DIV kosong, posisi absolute -->
                        <div class="remove-form">
                            <!-- FORM HAPUS DI LUAR! -->
                            <button type="button" class="remove-btn" onclick="document.getElementById('remove-form-{{ $id }}').submit()">✖</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="cart-footer">
                <div class="cart-total-row">
                    <span>Total</span>
                    <span id="totalPrice">Rp 0</span>
                </div>
                <button type="submit" id="checkoutBtn" disabled>Beli Sekarang</button>
            </div>
        </form>

        <!-- SEMUA FORM HAPUS DILUAR FORM CHECKOUT -->
        @foreach ($cart as $id => $item)
            <form id="remove-form-{{ $id }}" action="{{ route('cart.remove', $id) }}" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        @endforeach

    @else
        <div class="cart-body">
            <div class="empty-cart">
                <img src="{{ asset('images/Keranjang.png') }}" alt="Keranjang Kosong">
                <p>Keranjang masih kosong.</p>
                <a href="{{ route('motor') }}">Lanjut Belanja</a>
            </div>
        </div>
    @endif
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const selectAll = document.getElementById("selectAll");
        const itemCheckboxes = document.querySelectorAll(".item-checkbox");
        const totalPriceElement = document.getElementById("totalPrice");
        const checkoutBtn = document.getElementById("checkoutBtn");

        function updateTotal() {
            let total = 0;
            let checked = 0;
            itemCheckboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    total += parseInt(checkbox.dataset.total);
                    checked++;
                }
            });
            totalPriceElement.textContent = formatRupiah(total);
            checkoutBtn.disabled = checked === 0;
        }

        function formatRupiah(angka) {
            return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        selectAll.addEventListener("change", function () {
            itemCheckboxes.forEach(cb => cb.checked = selectAll.checked);
            updateTotal();
        });

        itemCheckboxes.forEach(cb => {
            cb.addEventListener("change", updateTotal);
        });

        updateTotal();
    });
</script>
@endsection