<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            [
                'nama_produk' => 'Paket Pas Foto Profesional',
                'deskripsi_produk' => "Cocok untuk kebutuhan lamaran kerja, wisuda, visa, dan dokumen resmi.\n\nFasilitas:\n• 6 lembar cetak foto 4R\n• File digital resolusi tinggi\n• Pilihan background merah, biru, putih, atau abu-abu\n• Maksimal 2 kali ganti outfit",
                'harga_produk' => 75000,
                'foto_produk' => 'assets/landing/img/paket/pas-foto.jpg',
            ],
            [
                'nama_produk' => 'Paket Wisuda Signature',
                'deskripsi_produk' => "Abadikan momen kelulusan bersama keluarga dan sahabat di studio yang nyaman.\n\nFasilitas:\n• Durasi sesi hingga 60 menit\n• Maksimal 5 orang\n• 10 foto edit pilihan\n• Semua file digital\n• 1 cetak foto 10R",
                'harga_produk' => 350000,
                'foto_produk' => 'assets/landing/img/paket/wisuda.jpg',
            ],
            [
                'nama_produk' => 'Paket Keluarga Harmoni',
                'deskripsi_produk' => "Sesi foto keluarga hangat dengan arahan pose dari fotografer profesional.\n\nFasilitas:\n• Durasi sesi hingga 90 menit\n• Maksimal 8 orang\n• 15 foto edit pilihan\n• Semua file digital\n• 1 cetak foto 12R",
                'harga_produk' => 650000,
                'foto_produk' => 'assets/landing/img/paket/keluarga.jpg',
            ],
            [
                'nama_produk' => 'Paket Couple & Prewedding',
                'deskripsi_produk' => "Cerita cinta kalian dalam visual elegan untuk prewedding atau perayaan spesial.\n\nFasilitas:\n• Durasi sesi hingga 120 menit\n• Maksimal 3 konsep background\n• 25 foto edit pilihan\n• Semua file digital\n• 2 cetak foto 12R",
                'harga_produk' => 1200000,
                'foto_produk' => 'assets/landing/img/paket/prewedding.jpg',
            ],
            [
                'nama_produk' => 'Paket Personal Branding',
                'deskripsi_produk' => "Tampilkan citra profesional untuk profil bisnis, LinkedIn, portofolio, atau media sosial.\n\nFasilitas:\n• Durasi sesi hingga 60 menit\n• Maksimal 3 outfit\n• 12 foto edit pilihan\n• Semua file digital\n• Arahan pose dan pencahayaan profesional",
                'harga_produk' => 500000,
                'foto_produk' => 'assets/landing/img/paket/personal-branding.jpg',
            ],
            [
                'nama_produk' => 'Paket Foto Produk UMKM',
                'deskripsi_produk' => "Foto produk yang bersih dan menarik untuk katalog, marketplace, dan promosi digital.\n\nFasilitas:\n• Hingga 10 produk sederhana\n• Background polos atau styling dasar\n• 2 sudut pengambilan per produk\n• 20 foto edit pilihan\n• File siap unggah ke marketplace",
                'harga_produk' => 850000,
                'foto_produk' => 'assets/landing/img/paket/produk.jpg',
            ],
        ] as $package) {
            Product::updateOrCreate(
                ['nama_produk' => $package['nama_produk']],
                [...$package, 'is_active' => true],
            );
        }
    }
}
