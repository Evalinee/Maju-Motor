<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Motor;

class MotorSeeder extends Seeder
{
    public function run(): void
    {
        $motors = [
            [
                'nama' => 'Yamaha NMAX 2017',
                'harga' => 27000000,
                'gambar' => 'Motor1.jpg',
                'deskripsi' => 'Dijual motor bekas Yamaha NMAX 2017 dengan kondisi masih sangat bagus dan siap pakai. Warna silver doff tampil elegan dan modern. Surat-surat lengkap: STNK aktif dan BPKB asli tersedia.'
            ],
            [
                'nama' => 'Honda Vario 150',
                'harga' => 12000000,
                'gambar' => 'Motor2.jpg',
                'deskripsi' => 'Dijual motor bekas Honda Vario 150 tahun 2019, kondisi normal pemakaian harian. Warna hitam elegan, STNK aktif dan BPKB asli tersedia. Cocok untuk Anda yang cari motor irit dan nyaman, siap pakai!'
            ],
            [
                'nama' => 'Honda PCX 160',
                'harga' => 21000000,
                'gambar' => 'Motor3.jpg',
                'deskripsi' => 'Dijual motor bekas Honda PCX 150 tahun 2019 dengan kondisi masih sangat terawat. Warna putih elegan, cocok untuk penggunaan harian maupun jarak jauh. STNK aktif dan BPKB asli, siap balik nama.'
            ],
            [
                'nama' => 'Kawasaki Ninja R',
                'harga' => 27000000,
                'gambar' => 'Motor4.jpg',
                'deskripsi' => 'Dijual motor bekas Kawasaki Ninja R tahun 2014 dengan kondisi terawat dan siap pakai. Warna hijau khas Kawasaki, cocok untuk pecinta motor 2-tak. STNK aktif dan BPKB asli tersedia.'
            ],
            [
                'nama' => 'Honda Vario 125',
                'harga' => 16500000,
                'gambar' => 'Motor5.jpg',
                'deskripsi' => 'Dijual motor bekas Honda Vario 125 warna putih dengan kondisi sangat baik. Cocok untuk harian, tampilan elegan dan nyaman dikendarai. STNK aktif dan BPKB asli tersedia.'
            ],
            [
                'nama' => 'Honda BeAT 2020',
                'harga' => 14500000,
                'gambar' => 'Motor6.jpg',
                'deskripsi' => 'Dijual motor bekas Honda BeAT tahun 2020 warna hijau doff. Kondisi sangat terawat, mesin halus dan siap pakai. STNK aktif sampai 07/29 dan BPKB asli tersedia.'
            ],
            [
                'nama' => 'Honda Revo X 2023',
                'harga' => 14500000,
                'gambar' => 'Motor7.jpg',
                'deskripsi' => 'Dijual motor bekas Honda Revo X tahun 2023 warna hitam. Kondisi masih sangat terawat dan irit bahan bakar. STNK aktif dan BPKB asli tersedia, siap pakai tanpa kendala.'
            ],
            [
                'nama' => 'Honda Scoopy 2018',
                'harga' => 13500000,
                'gambar' => 'Motor8.jpg',
                'deskripsi' => 'Dijual motor bekas Honda Scoopy tahun 2018 warna merah hitam. Kondisi baik, siap pakai, cocok untuk penggunaan harian. STNK aktif sampai 10/24 dan BPKB asli tersedia.'
            ],
            [
                'nama' => 'Yamaha Mio GT 2014',
                'harga' => 5800000,
                'gambar' => 'Motor9.jpg',
                'deskripsi' => 'Dijual motor bekas Yamaha Mio GT tahun 2014 warna hitam. Kondisi mesin normal, bodi mulus, siap jalan. STNK aktif dan BPKB asli tersedia.'
            ],
            [
                'nama' => 'Honda Vario 160 2023',
                'harga' => 23500000,
                'gambar' => 'Motor10.jpg',
                'deskripsi' => 'Dijual motor bekas Honda Vario 160 tahun 2023 warna hitam doff. Kondisi masih sangat mulus dan terawat, mesin halus dan bertenaga. STNK aktif dan BPKB asli tersedia.'
            ],
        ];

        foreach ($motors as $motor) {
            Motor::create($motor);
        }
    }
}
