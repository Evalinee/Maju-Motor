@extends('layouts.app')

@section('title', 'Pembayaran Berhasil')

@section('content')
<div style="padding: 40px; max-width: 600px; margin: 0 auto; text-align: center;">
    <h2>Pembayaran Berhasil</h2>
    <p>Terima kasih! Pembayaran Anda telah diproses.</p>
    <p>Total: <strong>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong></p>
    <a href="{{ route('akun.pesanan') }}" style="display: inline-block; margin-top: 20px;">Lihat Pesanan Saya</a>
</div>
@endsection