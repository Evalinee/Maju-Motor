# 🏍️ Maju Motor — Web Aplikasi Jual Beli Motor Online

**Maju Motor** adalah aplikasi web berbasis **Laravel** yang dikembangkan untuk meningkatkan layanan showroom dengan menyediakan sistem **jual beli motor secara online**.  
Platform ini memudahkan pengguna dalam menelusuri, memilih, dan membeli motor tanpa harus datang langsung ke showroom.

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)

---

## 🚀 Fitur Utama

- 🏍️ **Katalog Motor Online** — Pengguna dapat melihat daftar motor lengkap dengan harga, deskripsi, dan stok.
- 🛒 **Keranjang Belanja Dinamis** — Tambah dan hapus motor secara real-time dengan tampilan drawer kanan modern.
- 💳 **Checkout & Pemesanan** — Fitur untuk melakukan pemesanan motor dengan ringkasan total harga.
- 🔐 **Autentikasi Pengguna** — Sistem login, register, dan lupa password berbasis Laravel Auth.
- ⚙️ **Dashboard Admin** — Kelola data motor, pesanan, dan pengguna.
- 📱 **Desain Responsif** — Tampilan modern dan responsif, nyaman diakses lewat smartphone maupun desktop.

---

## 🧰 Teknologi yang Digunakan

| Komponen | Teknologi |
|-----------|------------|
| **Framework** | Laravel 10 |
| **Bahasa Pemrograman** | PHP 8+ |
| **Database** | MySQL |
| **Frontend** | Blade, TailwindCSS, JavaScript |
| **Autentikasi** | Laravel Breeze / Jetstream |
| **Server Lokal** | XAMPP / Laravel Sail |

---

## ⚙️ Cara Instalasi

1. **Clone repositori ini**
   ```bash
   git clone https://github.com/username/MajuMotor.git
   cd MajuMotor
2. **Install dependensi**
   - composer install
   - npm install && npm run dev
3. **Konfigurasi environment**
   1. Duplikat file .env.example menjadi .env
   2. Atur koneksi database:
      - DB_DATABASE=majumotor
      - DB_USERNAME=root
      - DB_PASSWORD=
4. **Generate key aplikasi**
   php artisan key:generate
5. **Migrasi & seeding database**
   php artisan migrate --seed
6. **Jalankan server**
   php artisan serve

## 📸 Cuplikan Tampilan (Preview)

<img width="1894" height="869" alt="image" src="https://github.com/user-attachments/assets/db06b66c-6809-4c3e-96c4-ea0e93bbf05c" />


