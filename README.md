<div align="center">

<img src="public/assets/landing/img/logo-ruang-rona.png" alt="Ruang Rona Logo" width="120" />

# Ruang Rona

**Aplikasi web booking jasa fotografi studio** — dibangun ulang dari PHP native ke Laravel 13.

Platform untuk memesan paket foto, mengunggah bukti pembayaran, memantau status pesanan, dan mengelolanya lewat panel admin.

<br />

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3-38BDF8?logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Filament](https://img.shields.io/badge/Filament-5-F59E0B?logo=laravel&logoColor=white)](https://filamentphp.com)
[![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com)
[![Tests](https://img.shields.io/badge/tests-46%20passing-brightgreen)](.github/workflows/tests.yml)
[![License](https://img.shields.io/badge/license-MIT-green)](#-lisensi)

<a href="https://github.com/dmsfauzan/ruangrona">Repository</a> ·
<a href="https://github.com/dmsfauzan/ruangrona/issues">Laporkan Masalah</a>

</div>

---

## Daftar Isi

- [Tentang Proyek](#tentang-proyek)
- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Mulai Cepat](#mulai-cepat)
- [Akun Admin Default](#akun-admin-default)
- [Import Data Lama](#import-data-lama)
- [Testing](#testing)
- [Struktur Proyek](#struktur-proyek)
- [Tema & UI](#tema--ui)
- [Catatan Migrasi](#catatan-migrasi)
- [Lisensi](#lisensi)

---

## Tentang Proyek

Ruang Rona adalah studio foto profesional di Jakarta Timur. Aplikasi ini sebelumnya berupa kode PHP native yang ditulis prosedural dan kini telah dimigrasikan sepenuhnya ke **Laravel 13** dengan arsitektur yang rapi, keamanan yang lebih baik, serta tampilan modern berbasis **Tailwind CSS**.

> **Tujuan migrasi:** menghilangkan celah keamanan (SQL injection, upload tidak aman, password plaintext), merapikan struktur kode, dan menyatukan seluruh tampilan dalam satu design system.

---

## Fitur

<table>
<tr>
<td width="33%" valign="top">

### Publik

- Landing page bergaya SaaS
- Hero, statistik, cara kerja
- Paket unggulan & testimoni
- FAQ + CTA
- Tentang Kami & Kontak
- Katalog & detail paket
- Form booking + upload bukti
- Form kontak ke WhatsApp

</td>
<td width="33%" valign="top">

### Pelanggan

- Registrasi & login
- Lupa / reset password
- Verifikasi email
- Dashboard ringkasan order
- Status order + timeline
- Profil, foto, ganti password
- Hapus akun

</td>
<td width="33%" valign="top">

### Admin

- Panel terpisah di `/admin`
- Login khusus admin
- CRUD Paket Foto
- Manajemen Pesanan
- Ubah status order
- Review bukti pembayaran
- Tema selaras area user

</td>
</tr>
</table>

---

## Teknologi

| Kategori | Teknologi | Keterangan |
| --- | --- | --- |
| Framework | Laravel 13 | Backend, routing, ORM |
| Bahasa | PHP 8.3 | Runtime aplikasi |
| Database | MySQL / MariaDB | Penyimpanan data |
| Autentikasi | Laravel Breeze | Auth pelanggan |
| Admin Panel | Filament v5 | CRUD & manajemen |
| Frontend | Tailwind CSS 3 | Seluruh tampilan |
| Interaktivitas | Alpine.js | Dropdown, sidebar, FAQ |
| Build Tool | Vite | Bundling asset |
| Testing | PHPUnit | Feature & unit test |

---

## Mulai Cepat

### Kebutuhan

- PHP **>= 8.3** (ekstensi `pdo_mysql`)
- Composer
- MySQL / MariaDB
- Node.js & NPM

### Instalasi

```bash
# 1. Clone repository
git clone https://github.com/dmsfauzan/ruangrona.git
cd ruangrona

# 2. Install dependency
composer install
npm install

# 3. Siapkan environment
cp .env.example .env
php artisan key:generate

# 4. Atur koneksi database di .env, lalu:
php artisan migrate --seed
php artisan storage:link

# 5. Build asset & jalankan
npm run build
php artisan serve
```

Aplikasi berjalan di `http://127.0.0.1:8000`. Saat pengembangan gunakan `npm run dev` untuk hot reload.

> **Laragon:** akses melalui `http://localhost/ruangrona/public`.

---

## Akun Admin Default

Dibuat otomatis oleh seeder dengan **password acak**. Kredensial dicetak sekali di terminal saat seeding:

```bash
php artisan db:seed
```

```text
Email    : admin@ruangrona.test
Password : <password acak 20 karakter>
```

> **Penting:** login admin memakai **email**, bukan username. Catat password dari output seeder dan segera ubah setelah login pertama.

---

## Import Data Lama

Dump database lama tersimpan di `database/legacy/`.

```bash
# 1. Buat & import database legacy
mysql -uroot -e "CREATE DATABASE ruangrona_legacy CHARACTER SET utf8mb4"
mysql -uroot ruangrona_legacy < database/legacy/ruangrona.sql

# 2. Sesuaikan LEGACY_DB_* di .env bila perlu, lalu jalankan
php artisan legacy:import --force
```

Perintah ini memindahkan `users`, `produk`, dan `order` dari skema lama ke skema baru, sekaligus memetakan file upload lama di `storage/app/public`.

---

## Testing

Test berjalan di atas database MySQL `ruangrona_test`.

```bash
mysql -uroot -e "CREATE DATABASE ruangrona_test CHARACTER SET utf8mb4"
php artisan test
```

> `pdo_sqlite` tidak dipakai; `phpunit.xml` diarahkan langsung ke MySQL.

GitHub Actions menjalankan `vendor/bin/pint --test` dan `php artisan test` pada setiap push & pull request (`.github/workflows/tests.yml`).

---

## Struktur Proyek

```text
app/
├── Console/Commands/ImportLegacyData.php   # Import data dari DB lama
├── Filament/Resources/{Products,Orders}     # Resource panel admin
├── Http/
│   ├── Controllers/Frontend/                # Home, Page, Product, Dashboard
│   ├── Controllers/OrderController.php      # Booking & status order
│   └── Requests/StoreOrderRequest.php       # Validasi form booking
├── Models/{User,Product,Order}.php
└── Policies/OrderPolicy.php

resources/views/
├── layouts/{public,user,guest}.blade.php    # 3 layout utama
├── frontend/                                # Landing & area pelanggan
├── auth/                                    # Login, register, reset password
├── profile/edit.blade.php
└── components/                              # sidebar-link, status-badge, dll

public/
├── assets/landing/img/                      # Logo & gambar
└── css/filament-admin.css                   # Override tema admin
```

---

## Panel Admin

Dashboard admin bergaya vertical-menu bordered dengan navigasi berkelompok:

| Grup | Menu |
| --- | --- |
| Manajemen Katalog | Paket Foto |
| Manajemen Transaksi | Pesanan |
| Manajemen Pelanggan | Pelanggan (read-only) |

Widget dashboard: statistik pesanan, grafik pesanan 6 bulan, distribusi status, pesanan terbaru, dan paket terlaris.

Alur status pesanan dijaga konsisten: `pending → confirmed → completed`, dan `pending/confirmed → cancelled`. Transisi lain ditolak.

---

## Tema & UI

Seluruh antarmuka memakai **Tailwind CSS** dengan satu design system:

- **Warna primary** `#5c7a45` dan font **Inter**
- Kartu `rounded-2xl`, border lembut, dan shadow halus
- Tiga layout: `public` (landing), `user` (dashboard), `guest` (auth)
- Panel admin Filament diselaraskan lewat `AdminPanelProvider` + `public/css/filament-admin.css`

---

## Catatan Migrasi

- Laravel **13.x** dipakai (bukan 11.x) karena rilis stabil terbaru dan bebas security advisory.
- Kolom user: `name` (konvensi Laravel) + `username`, `foto_profile`, `is_admin`.
- Status order: `pending`, `confirmed`, `completed`, `cancelled`.
- Order lama tanpa produk valid tetap diimport dengan `product_id` kosong.
- Aset template Bootstrap lama telah dihapus; UI kini sepenuhnya Tailwind.

---

## Lisensi

Dirilis di bawah [MIT License](https://opensource.org/licenses/MIT).

<div align="center">
<sub>Dibuat oleh <a href="https://github.com/dmsfauzan">Dimas Fauzan</a> · Ruang Rona</sub>
</div>
