<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MotorController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\BuyNowController;
use App\Http\Controllers\QrisController;
use App\Http\Controllers\BankController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// === ROOT ===
Route::get('/', [BerandaController::class, 'index'])->name('home');
Route::get('/home', [BerandaController::class, 'index'])->name('beranda');

// === LOGIN ===
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($request->only('email', 'password'))) {
        $request->session()->regenerate();
        return redirect()->route('akun.index');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->onlyInput('email');
})->name('login.submit');

// === REGISTER ===
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
    ]);

    return redirect()->route('login')->with('status', 'Akun berhasil dibuat. Silakan login.');
})->name('register.submit');

// === LUPA PASSWORD ===
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

Route::post('/forgot-password', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
    ]);

    $user = User::where('email', $request->email)->first();

    if ($user) {
        return back()->with('status', 'Link reset sudah dikirim ke email Anda.');
    }

    return back()->withErrors(['email' => 'Email tidak ditemukan.']);
})->name('password.email');

// === MOTOR ===
Route::get('/motor', [MotorController::class, 'index'])->name('motor');
Route::get('/motor/search', [MotorController::class, 'search'])->name('motor.search');
Route::get('/motor/{id}', [MotorController::class, 'show'])->name('motor.detail');

// === TENTANG KAMI ===
Route::get('/tentang-kami', function () {
    return view('tentang-kami');
})->name('tentang');

// === KONTAK ===
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::post('/kontak', [KontakController::class, 'kirim'])->name('kontak.kirim');

// === AKUN ===
Route::middleware(['auth'])->group(function () {
    Route::get('/akun', [AkunController::class, 'index'])->name('akun.index');
    Route::get('/akun/pesanan', [AkunController::class, 'pesananSaya'])->name('akun.pesanan');
    Route::get('/akun/favorites', [AkunController::class, 'favorites'])->name('akun.favorites');
    Route::get('/akun/addresses', [AkunController::class, 'addresses'])->name('akun.addresses');
    Route::get('/akun/edit', [AkunController::class, 'editProfile'])->name('profile.edit');
    Route::post('/akun/update', [AkunController::class, 'updateProfile'])->name('profile.update');
});

// === LOGOUT ===
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

// === KERANJANG ===
Route::middleware(['auth'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/checkout', [CartController::class, 'proses'])->name('cart.checkout');
    //Route::post('/cart/buynow/{id}', [CartController::class, 'buyNow'])->name('buy.now');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/pesanan/{id}/detail', [AkunController::class, 'showBuyNow'])->name('pesanan.detail');
    //Route::post('/checkout/proses', [CartController::class, 'proses'])->name('checkout.proses');
});

// === FAVORIT ===
Route::middleware(['auth'])->group(function () {
    Route::get('/akun/suka', [FavoriteController::class, 'indexSuka'])->name('akun.suka');
    Route::get('/akun/favorit', [FavoriteController::class, 'indexFavorit'])->name('akun.favorit');
    Route::post('/favorites/add/{id}', [FavoriteController::class, 'add'])->name('favorites.add');
    Route::delete('/favorites/remove/{id}', [FavoriteController::class, 'remove'])->name('favorites.remove');
});

// === ALAMAT ===
Route::middleware(['auth'])->group(function () {
    Route::get('/akun/addresses', [AddressController::class, 'index'])->name('akun.addresses');
    Route::get('/akun/alamat/tambah', [AddressController::class, 'create'])->name('addresses.create');
    Route::post('/akun/alamat', [AddressController::class, 'store'])->name('addresses.store');
    Route::get('/akun/alamat/{id}/edit', [AddressController::class, 'edit'])->name('addresses.edit');
    Route::put('/akun/alamat/{id}', [AddressController::class, 'update'])->name('addresses.update');
    Route::delete('/akun/alamat/{id}', [AddressController::class, 'destroy'])->name('addresses.destroy');
});

// === PROFIL ===
Route::middleware(['auth'])->group(function () {
    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/akun/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    Route::get('/akun/password', [ProfileController::class, 'editPassword'])->name('password.edit');
});

// === PESANAN ===
Route::middleware(['auth'])->group(function () {
    Route::get('/akun/pesanan', [AkunController::class, 'pesananSaya'])->name('akun.pesanan');
    Route::delete('/pesanan/{id}', [PesananController::class, 'destroy'])->name('pesanan.hapus');
    Route::post('/pesanan/beli-langsung', [PesananController::class, 'beliLangsung'])->name('pesanan.beliLangsung');
    Route::get('/pesanan/{order}', [PesananController::class, 'lihatDetail'])->name('pesanan.detail');
});

Route::post('/checkout/process', [BuyNowController::class, 'process'])->name('checkout.process');
Route::get('/qris/{order_id}', [QrisController::class, 'show'])->name('qris.show');
Route::get('/bank/{order_id}', [BankController::class, 'show'])->name('bank.show');

