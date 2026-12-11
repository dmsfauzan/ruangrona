-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 06 Feb 2026 pada 03.32
-- Versi server: 10.4.25-MariaDB
-- Versi PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ruangrona`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `nama_lengkap` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'admin', 'admin', 'adminadmin');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order`
--

CREATE TABLE `order` (
  `id_order` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telepon_pelanggan` varchar(13) NOT NULL,
  `tanggal_wisata` datetime NOT NULL DEFAULT current_timestamp(),
  `tanggal_order` datetime NOT NULL DEFAULT current_timestamp(),
  `bukti_pembayaran` varchar(100) NOT NULL,
  `status` varchar(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `order`
--

INSERT INTO `order` (`id_order`, `id_produk`, `nama`, `email`, `telepon_pelanggan`, `tanggal_wisata`, `tanggal_order`, `bukti_pembayaran`, `status`) VALUES
(1, 21, 'Dimas Fauzan Dwiputra', 'cobaini@gmail.com', '082111053731', '2025-06-14 00:00:00', '2025-07-08 16:36:13', '', 'pending'),
(2, 21, 'Amalia Latifa Handayani', 'amal@gmail.com', '085959670734', '2025-07-12 00:00:00', '2025-07-08 16:36:13', '', 'success'),
(3, 21, 'Amalia Latifa Handayani', 'amal@gmail.com', '20', '0000-00-00 00:00:00', '2025-07-08 16:36:13', '', 'pending'),
(4, 22, 'Amalia Latifa Handayani', 'amal@gmail.com', '20', '0000-00-00 00:00:00', '2025-07-08 16:45:49', '', 'pending'),
(5, 23, 'Amalia Latifa Handayani', 'amal@gmail.com', '25', '0000-00-00 00:00:00', '2025-07-08 16:49:42', '', 'pending'),
(6, 22, 'Amalia Latifa Handayani', 'amal@gmail.com', '25', '0000-00-00 00:00:00', '2025-07-09 22:22:08', '', 'pending'),
(7, 21, 'Amalia Latifa Handayani', 'amal@gmail.com', '25', '2025-07-30 00:00:00', '2025-07-09 22:31:58', '', 'pending'),
(8, 22, 'Amalia Latifa Handayani', 'amal@gmail.com', '26', '2025-07-26 00:00:00', '2025-07-09 22:35:55', '', 'pending'),
(9, 21, 'Amalia Latifa Handayani', 'amal@gmail.com', '25', '2025-07-09 22:45:02', '2025-08-01 00:00:00', 'CONTOH.pdf', ''),
(10, 22, 'Amalia Latifa Handayani', 'amal@gmail.com', '50', '2025-07-09 22:57:44', '2025-08-20 00:00:00', 'CONTOH.pdf', 'pending'),
(11, 23, 'Amalia Latifa Handayani', 'amal@gmail.com', '40', '2025-07-09 23:02:06', '2025-07-31 00:00:00', 'CONTOH.pdf', ''),
(12, 22, 'Amalia Latifa Handayani', 'amal@gmail.com', '60', '2025-07-09 23:15:19', '2025-08-07 00:00:00', 'CONTOH.pdf', ''),
(13, 22, 'Cobao', 'Cobao@gmail.com', '088811112222', '2026-02-05 21:01:13', '2026-02-28 00:00:00', '1770300073_logo.jpg', 'success');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(50) NOT NULL,
  `qty` int(11) NOT NULL,
  `harga_produk` int(11) NOT NULL,
  `deskripsi_produk` text NOT NULL,
  `foto_produk` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `qty`, `harga_produk`, `deskripsi_produk`, `foto_produk`) VALUES
(22, 'PAKET Foto 1', 0, 990000000, 'Paket foto wisuda adalah layanan fotografi untuk mengabadikan momen kelulusan. Layanan ini biasanya mencakup sesi foto individu maupun grup, baik di studio maupun outdoor, dengan menggunakan toga atau outfit santai. Selain foto, paket juga dapat dilengkapi dengan hasil cetak, file digital, hingga video dokumentasi acara wisuda.\r\nHarga paket bervariasi tergantung durasi pemotretan, jumlah orang, lokasi, serta kelengkapan layanan yang dipilih.\r\nKomponen Umum Paket Foto Wisuda\r\n1. Sesi Foto\r\n- Studio\r\n  Menggunakan latar polos, abstrak, atau dekorasi tema wisuda (toga dan aksesoris).\r\n- Outdoor\r\n  Dilakukan di kampus, taman, aula wisuda, atau lokasi ikonik yang memiliki nilai kenangan.\r\n- Variasi Pemotretan\r\n  Foto individu, keluarga, grup teman, atau angkatan.\r\n\r\n2. Hasil Foto\r\n- Cetak\r\n  Tersedia dalam berbagai ukuran (5R, 10R, 20R, dan lainnya), baik cetak tunggal maupun kolase.\r\n- Digital (Softcopy)\r\n  File resolusi tinggi yang dikirim melalui Google Drive, USB, atau CD/DVD.\r\n\r\n3. Produk Tambahan\r\n- Bingkai (frame) foto dan laminasi\r\n- Video dokumentasi prosesi wisuda\r\n- Jasa rias wajah (makeup) profesional\r\n- Foto grup kolektif lengkap dengan nama dan gelar\r\n\r\nJenis Paket Foto Wisuda\r\n📸 Paket Studio Hemat\r\n      Harga lebih terjangkau, durasi sesi singkat, 1–2 latar belakang, dan beberapa lembar cetak.\r\n👨‍👩‍👧 Paket Keluarga\r\n     Mencakup wisudawan bersama keluarga, dengan biaya tambahan jika melebihi kuota peserta.\r\n⭐ Paket Komprehensif / Premium\r\n      Meliputi sesi studio dan outdoor, lebih banyak hasil cetak dengan berbagai ukuran, produk lengkap (frame, video, softcopy), serta durasi pemotretan lebih panjang.\r\n🎓 Paket Kolektif Angkatan\r\n      Khusus untuk dokumentasi seluruh peserta wisuda sekolah atau kampus.', 'Studio1.jpg'),
(23, 'PAKET Foto 2', 1, 990000000, 'Paket foto wisuda adalah layanan fotografi untuk mengabadikan momen kelulusan. Layanan ini biasanya mencakup sesi foto individu maupun grup, baik di studio maupun outdoor, dengan menggunakan toga atau outfit santai. Selain foto, paket juga dapat dilengkapi dengan hasil cetak, file digital, hingga video dokumentasi acara wisuda.\r\nHarga paket bervariasi tergantung durasi pemotretan, jumlah orang, lokasi, serta kelengkapan layanan yang dipilih.\r\nKomponen Umum Paket Foto Wisuda\r\n1. Sesi Foto\r\n- Studio\r\n  Menggunakan latar polos, abstrak, atau dekorasi tema wisuda (toga dan aksesoris).\r\n- Outdoor\r\n  Dilakukan di kampus, taman, aula wisuda, atau lokasi ikonik yang memiliki nilai kenangan.\r\n- Variasi Pemotretan\r\n  Foto individu, keluarga, grup teman, atau angkatan.\r\n\r\n2. Hasil Foto\r\n- Cetak\r\n  Tersedia dalam berbagai ukuran (5R, 10R, 20R, dan lainnya), baik cetak tunggal maupun kolase.\r\n- Digital (Softcopy)\r\n  File resolusi tinggi yang dikirim melalui Google Drive, USB, atau CD/DVD.\r\n\r\n3. Produk Tambahan\r\n- Bingkai (frame) foto dan laminasi\r\n- Video dokumentasi prosesi wisuda\r\n- Jasa rias wajah (makeup) profesional\r\n- Foto grup kolektif lengkap dengan nama dan gelar\r\n\r\nJenis Paket Foto Wisuda\r\n📸 Paket Studio Hemat\r\n      Harga lebih terjangkau, durasi sesi singkat, 1–2 latar belakang, dan beberapa lembar cetak.\r\n👨‍👩‍👧 Paket Keluarga\r\n     Mencakup wisudawan bersama keluarga, dengan biaya tambahan jika melebihi kuota peserta.\r\n⭐ Paket Komprehensif / Premium\r\n      Meliputi sesi studio dan outdoor, lebih banyak hasil cetak dengan berbagai ukuran, produk lengkap (frame, video, softcopy), serta durasi pemotretan lebih panjang.\r\n🎓 Paket Kolektif Angkatan\r\n      Khusus untuk dokumentasi seluruh peserta wisuda sekolah atau kampus.', 'Studio2.jpg'),
(25, 'PAKET Foto 3', 1, 2147483647, 'Paket foto wisuda adalah layanan fotografi untuk mengabadikan momen kelulusan. Layanan ini biasanya mencakup sesi foto individu maupun grup, baik di studio maupun outdoor, dengan menggunakan toga atau outfit santai. Selain foto, paket juga dapat dilengkapi dengan hasil cetak, file digital, hingga video dokumentasi acara wisuda.\r\nHarga paket bervariasi tergantung durasi pemotretan, jumlah orang, lokasi, serta kelengkapan layanan yang dipilih.\r\nKomponen Umum Paket Foto Wisuda\r\n1. Sesi Foto\r\n- Studio\r\n  Menggunakan latar polos, abstrak, atau dekorasi tema wisuda (toga dan aksesoris).\r\n- Outdoor\r\n  Dilakukan di kampus, taman, aula wisuda, atau lokasi ikonik yang memiliki nilai kenangan.\r\n- Variasi Pemotretan\r\n  Foto individu, keluarga, grup teman, atau angkatan.\r\n\r\n2. Hasil Foto\r\n- Cetak\r\n  Tersedia dalam berbagai ukuran (5R, 10R, 20R, dan lainnya), baik cetak tunggal maupun kolase.\r\n- Digital (Softcopy)\r\n  File resolusi tinggi yang dikirim melalui Google Drive, USB, atau CD/DVD.\r\n\r\n3. Produk Tambahan\r\n- Bingkai (frame) foto dan laminasi\r\n- Video dokumentasi prosesi wisuda\r\n- Jasa rias wajah (makeup) profesional\r\n- Foto grup kolektif lengkap dengan nama dan gelar\r\n\r\nJenis Paket Foto Wisuda\r\n📸 Paket Studio Hemat\r\n      Harga lebih terjangkau, durasi sesi singkat, 1–2 latar belakang, dan beberapa lembar cetak.\r\n👨‍👩‍👧 Paket Keluarga\r\n     Mencakup wisudawan bersama keluarga, dengan biaya tambahan jika melebihi kuota peserta.\r\n⭐ Paket Komprehensif / Premium\r\n      Meliputi sesi studio dan outdoor, lebih banyak hasil cetak dengan berbagai ukuran, produk lengkap (frame, video, softcopy), serta durasi pemotretan lebih panjang.\r\n🎓 Paket Kolektif Angkatan\r\n      Khusus untuk dokumentasi seluruh peserta wisuda sekolah atau kampus.', 'Studio1.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `foto` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `email`, `password`, `foto`) VALUES
(1, 'Dimas Fauzan Dwiputra', 'dmsfauzann', 'dimasfauzan234@gmail.com', '$2y$10$AADTYFQOX.PKH3Mhpck6Uu8O/h9sdWgfa0Y.hvqq0h5rVh4y1tdJq', ''),
(2, 'Amalia Latifa Handayani', 'amalialtfh', 'amal@gmail.com', '$2y$10$1yps7C4dtXWhqcd4Vuq.gOzLUdsmBSRkvUIVmIPDEGTu1vIeT9lwO', 'uploads/user_686cc7813c1f86.72980735.jpg'),
(3, 'dimas', 'dms', 'dms12@gmail.com', '$2y$10$1v2x54zu6MrH1C3voRgGduOKejRvdoHdDzOLeXVwRheL.aDkp0KN6', 'uploads/user_6877b1beddfc68.50481438.jpg'),
(4, 'aku', 'akuaku', 'akuaku@gmail.com', '$2y$10$M4FrPyLN7U.hUGcTQRsGv.tggAQlIfMiEZaNGckMDgm5iwKhwLom.', 'uploads/user_6958b7abde2f77.95976060.jpeg'),
(5, 'Cobao', 'Cobao', 'Cobao@gmail.com', '$2y$10$jTkIQehiCvQNHJ.2KF3a6uKnJ2aHA5kiDM20aK8Ul75gePjzZyrBm', 'uploads/user_69849814199f09.39572243.jpg');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indeks untuk tabel `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`id_order`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `order`
--
ALTER TABLE `order`
  MODIFY `id_order` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
