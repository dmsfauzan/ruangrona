-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 09 Jul 2025 pada 18.22
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `travelhalim`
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `izin_sekolah` varchar(100) NOT NULL,
  `status` varchar(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `order`
--

INSERT INTO `order` (`id_order`, `id_produk`, `nama`, `email`, `telepon_pelanggan`, `tanggal_wisata`, `tanggal_order`, `izin_sekolah`, `status`) VALUES
(1, 21, 'Dimas Fauzan Dwiputra', 'cobaini@gmail.com', '082111053731', '2025-06-14 00:00:00', '2025-07-08 16:36:13', '', 'pending'),
(2, 21, 'Amalia Latifa Handayani', 'amal@gmail.com', '085959670734', '2025-07-12 00:00:00', '2025-07-08 16:36:13', '', 'success'),
(3, 21, 'Amalia Latifa Handayani', 'amal@gmail.com', '20', '0000-00-00 00:00:00', '2025-07-08 16:36:13', '', 'pending'),
(4, 22, 'Amalia Latifa Handayani', 'amal@gmail.com', '20', '0000-00-00 00:00:00', '2025-07-08 16:45:49', '', 'pending'),
(5, 23, 'Amalia Latifa Handayani', 'amal@gmail.com', '25', '0000-00-00 00:00:00', '2025-07-08 16:49:42', '', 'pending'),
(6, 22, 'Amalia Latifa Handayani', 'amal@gmail.com', '25', '0000-00-00 00:00:00', '2025-07-09 22:22:08', '', 'pending'),
(7, 21, 'Amalia Latifa Handayani', 'amal@gmail.com', '25', '2025-07-30 00:00:00', '2025-07-09 22:31:58', '', 'pending'),
(8, 22, 'Amalia Latifa Handayani', 'amal@gmail.com', '26', '2025-07-26 00:00:00', '2025-07-09 22:35:55', '', 'pending'),
(9, 21, 'Amalia Latifa Handayani', 'amal@gmail.com', '25', '2025-07-09 22:45:02', '2025-08-01 00:00:00', 'CONTOH.pdf', ''),
(10, 22, 'Amalia Latifa Handayani', 'amal@gmail.com', '50', '2025-07-09 22:57:44', '2025-08-20 00:00:00', 'CONTOH.pdf', 'success'),
(11, 23, 'Amalia Latifa Handayani', 'amal@gmail.com', '40', '2025-07-09 23:02:06', '2025-07-31 00:00:00', 'CONTOH.pdf', ''),
(12, 22, 'Amalia Latifa Handayani', 'amal@gmail.com', '60', '2025-07-09 23:15:19', '2025-08-07 00:00:00', 'CONTOH.pdf', '');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `qty`, `harga_produk`, `deskripsi_produk`, `foto_produk`) VALUES
(21, 'PAKET DESTINASI 1', 5, 45000, 'Museum Pusat TNI AU “Dirgantara Mandala” adalah museum yang digagas oleh TNI Angkatan Udara untuk mengabadikan peristiwa bersejarah dalam lingkungan TNI AU, bermarkas di kompleks Pangkalan Udara Adi Sutjipto, Yogyakarta. Museum ini sebelumnya berada berada di Jalan Tanah Abang Bukit, Jakarta dan diresmikan pada 4 April 1969 oleh Panglima AU Laksamana Roesmin Noerjadin lalu dipindahkan ke Yogyakarta pada 29 Juli 1978.', 'Museum Dirgantara Jogja - Sejarah, Koleksi, Tiket & Ragam Aktivitas - Java Travel.jpeg'),
(22, 'PAKET DESTINASI 2', 0, 34000, 'Museum Pusat TNI AU “Dirgantara Mandala” adalah museum yang digagas oleh TNI Angkatan Udara untuk mengabadikan peristiwa bersejarah dalam lingkungan TNI AU, bermarkas di kompleks Pangkalan Udara Adi Sutjipto, Yogyakarta. Museum ini sebelumnya berada berada di Jalan Tanah Abang Bukit, Jakarta dan diresmikan pada 4 April 1969 oleh Panglima AU Laksamana Roesmin Noerjadin lalu dipindahkan ke Yogyakarta pada 29 Juli 1978.', 'Museum Dirgantara Jogja - Sejarah, Koleksi, Tiket & Ragam Aktivitas - Java Travel.jpeg'),
(23, 'PAKET DESTINASI 3', 1, 218000, 'Museum Pusat TNI AU “Dirgantara Mandala” adalah museum yang digagas oleh TNI Angkatan Udara untuk mengabadikan peristiwa bersejarah dalam lingkungan TNI AU, bermarkas di kompleks Pangkalan Udara Adi Sutjipto, Yogyakarta. Museum ini sebelumnya berada berada di Jalan Tanah Abang Bukit, Jakarta dan diresmikan pada 4 April 1969 oleh Panglima AU Laksamana Roesmin Noerjadin lalu dipindahkan ke Yogyakarta pada 29 Juli 1978.', 'Museum Dirgantara Jogja - Sejarah, Koleksi, Tiket & Ragam Aktivitas - Java Travel.jpeg');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `email`, `password`, `foto`) VALUES
(1, 'Dimas Fauzan Dwiputra', 'dmsfauzann', 'dimasfauzan234@gmail.com', '$2y$10$AADTYFQOX.PKH3Mhpck6Uu8O/h9sdWgfa0Y.hvqq0h5rVh4y1tdJq', ''),
(2, 'Amalia Latifa Handayani', 'amalialtfh', 'amal@gmail.com', '$2y$10$1yps7C4dtXWhqcd4Vuq.gOzLUdsmBSRkvUIVmIPDEGTu1vIeT9lwO', 'uploads/user_686cc7813c1f86.72980735.jpg');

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
  MODIFY `id_order` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
