-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Mar 2026 pada 20.33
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
-- Database: `db_gigatekno`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_barang`
--

CREATE TABLE `tbl_barang` (
  `barang_id` int(11) NOT NULL,
  `barang_kode` varchar(20) NOT NULL,
  `barang_nama` varchar(225) NOT NULL,
  `barang_kategori` varchar(125) NOT NULL,
  `barang_subkategori` varchar(125) NOT NULL,
  `barang_satuan` varchar(50) NOT NULL,
  `barang_harga` varchar(125) NOT NULL,
  `barang_jumlah` int(50) NOT NULL,
  `barang_foto` varchar(125) NOT NULL,
  `barang_tanggal` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `barang_author` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_barang`
--

INSERT INTO `tbl_barang` (`barang_id`, `barang_kode`, `barang_nama`, `barang_kategori`, `barang_subkategori`, `barang_satuan`, `barang_harga`, `barang_jumlah`, `barang_foto`, `barang_tanggal`, `barang_author`) VALUES
(21, 'BRG001', 'KULKAS AQUA AQRD205 / AQRD 205 / AQR D205 MDS / MLS , 1 PINTU 165 L -', '2', '4', '2', '1.305.000', 38, '8d03bc8ed3fc38946f9bbf2acd9d77a3.jpg', '2026-03-12 18:48:10', 'Joanda Fernando'),
(22, 'BRG002', 'Aqua Elektronik QW-850XT Mesin Cuci Twin Tube - 8 Kg - With Hijab Mode', '5', '5', '2', '1.506.500', 10, 'bd3ca87e9568be4ae8288bbb286400ca.jpg', '2026-03-12 19:25:53', 'Joanda Fernando'),
(23, 'BRG003', 'LG Air Conditioner / AC 1 PK DUALCOOL - Watt Control- Auto Cleaning - Inverter Compressor - T09EV5', '6', '6', '2', '1.696.530', 31, 'a467d07f73beb839c97bd462acf99adb.jpeg', '2026-03-12 18:49:32', 'Joanda Fernando');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_barang_keluar`
--

CREATE TABLE `tbl_barang_keluar` (
  `barangkeluar_id` int(11) NOT NULL,
  `barangkeluar_code` varchar(125) NOT NULL,
  `barangkeluar_barang_id` int(11) NOT NULL,
  `barangkeluar_satuan` int(11) NOT NULL,
  `barangkeluar_jumlah` int(100) NOT NULL,
  `barangkeluar_tanggal` date NOT NULL,
  `barangkeluar_author` varchar(124) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_barang_keluar`
--

INSERT INTO `tbl_barang_keluar` (`barangkeluar_id`, `barangkeluar_code`, `barangkeluar_barang_id`, `barangkeluar_satuan`, `barangkeluar_jumlah`, `barangkeluar_tanggal`, `barangkeluar_author`) VALUES
(30, 'TK-00001', 23, 0, 9, '2026-03-14', 'Joanda Fernando'),
(31, 'TK-00002', 22, 0, 10, '2026-03-14', 'Joanda Fernando');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_barang_masuk`
--

CREATE TABLE `tbl_barang_masuk` (
  `barangmasuk_id` int(11) NOT NULL,
  `barangmasuk_code` varchar(125) NOT NULL,
  `barangmasuk_barang_id` int(11) NOT NULL,
  `barangmasuk_supplier_id` int(11) NOT NULL,
  `barangmasuk_jumlah` int(100) NOT NULL,
  `barangmasuk_tanggal` date NOT NULL,
  `barangmasuk_author` varchar(124) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_barang_masuk`
--

INSERT INTO `tbl_barang_masuk` (`barangmasuk_id`, `barangmasuk_code`, `barangmasuk_barang_id`, `barangmasuk_supplier_id`, `barangmasuk_jumlah`, `barangmasuk_tanggal`, `barangmasuk_author`) VALUES
(58, 'TM-00002', 21, 5, 20, '2026-03-12', 'Joanda Fernando'),
(60, 'TM-00003', 21, 6, 10, '2026-03-13', 'Joanda Fernando'),
(61, 'TM-00004', 22, 5, 20, '2026-03-12', 'Joanda Fernando'),
(62, 'TM-00005', 23, 5, 40, '2026-03-12', 'Joanda Fernando');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_kategori`
--

CREATE TABLE `tbl_kategori` (
  `kategori_id` int(11) NOT NULL,
  `kategori_nama` varchar(125) NOT NULL,
  `kategori_tanggal` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `kategori_author` varchar(112) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_kategori`
--

INSERT INTO `tbl_kategori` (`kategori_id`, `kategori_nama`, `kategori_tanggal`, `kategori_author`) VALUES
(1, 'TV & Aksesoris', '2026-02-03 17:00:00', 'kurotama21'),
(2, 'Perangkat Dapur', '0000-00-00 00:00:00', 'kurotama21'),
(3, 'Setrika & Mesin Uap', '0000-00-00 00:00:00', 'kurotama21'),
(4, 'Penyedot Debu & Peralatan Perawatan Lantai', '0000-00-00 00:00:00', 'kurotama21'),
(5, 'Mesin Cuci & Pengering', '0000-00-00 00:00:00', 'kurotama21'),
(6, 'Pendingin Ruangan', '0000-00-00 00:00:00', 'kurotama21'),
(7, 'Kamera Keamanan', '0000-00-00 00:00:00', 'kurotama21'),
(8, 'Kelistrikan', '0000-00-00 00:00:00', 'kurotama21'),
(9, 'Baterai', '0000-00-00 00:00:00', 'kurotama21'),
(10, 'Remot Kontrol', '0000-00-00 00:00:00', 'kurotama21'),
(11, 'Penghangat Ruangan', '0000-00-00 00:00:00', 'kurotama21'),
(12, 'Perangkat Audio & Speaker', '0000-00-00 00:00:00', 'kurotama21'),
(13, 'Elektronik Lainnya', '0000-00-00 00:00:00', 'kurotama21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_pengguna`
--

CREATE TABLE `tbl_pengguna` (
  `pengguna_id` int(11) NOT NULL,
  `pengguna_nama` varchar(50) DEFAULT NULL,
  `pengguna_moto` varchar(100) DEFAULT NULL,
  `pengguna_jenkel` varchar(2) DEFAULT NULL,
  `pengguna_username` varchar(30) DEFAULT NULL,
  `pengguna_password` varchar(35) DEFAULT NULL,
  `pengguna_tentang` text DEFAULT NULL,
  `pengguna_email` varchar(50) DEFAULT NULL,
  `pengguna_nohp` varchar(20) DEFAULT NULL,
  `pengguna_facebook` varchar(35) DEFAULT NULL,
  `pengguna_twitter` varchar(35) DEFAULT NULL,
  `pengguna_linkdin` varchar(35) DEFAULT NULL,
  `pengguna_google_plus` varchar(35) DEFAULT NULL,
  `pengguna_status` int(2) DEFAULT 1,
  `pengguna_level` varchar(3) DEFAULT NULL,
  `pengguna_register` timestamp NULL DEFAULT current_timestamp(),
  `pengguna_photo` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_pengguna`
--

INSERT INTO `tbl_pengguna` (`pengguna_id`, `pengguna_nama`, `pengguna_moto`, `pengguna_jenkel`, `pengguna_username`, `pengguna_password`, `pengguna_tentang`, `pengguna_email`, `pengguna_nohp`, `pengguna_facebook`, `pengguna_twitter`, `pengguna_linkdin`, `pengguna_google_plus`, `pengguna_status`, `pengguna_level`, `pengguna_register`, `pengguna_photo`) VALUES
(4, 'Joanda Fernando', NULL, 'P', 'admin', 'e10adc3949ba59abbe56e057f20f883e', NULL, 'joandafernando19@gmail.com', '-', NULL, NULL, NULL, NULL, 1, '1', '2026-02-28 11:21:42', '5a33056066d72525f024dcc2044df878.png'),
(5, 'Kurotama', NULL, 'L', 'kurotama', '697af36f8726f317b3806438ce48b060', NULL, 'kurotama888@gmail.com', '-', NULL, NULL, NULL, NULL, 1, '1', '2026-02-28 14:31:18', '156656b082ab3d27cc3ea26e1ec4f31e.jpg'),
(7, 'Zionathan Joel  Sitepu', NULL, 'L', 'zio', '827ccb0eea8a706c4c34a16891f84e7b', NULL, 'zionathanjoel@gmail.com', '-', NULL, NULL, NULL, NULL, 1, '2', '2026-03-06 14:12:07', '28d752af96f4dea36c05eb436f4c3578.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_satuan`
--

CREATE TABLE `tbl_satuan` (
  `satuan_id` int(11) NOT NULL,
  `satuan_nama` varchar(125) NOT NULL,
  `satuan_author` varchar(125) NOT NULL,
  `satuan_tanggal` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_satuan`
--

INSERT INTO `tbl_satuan` (`satuan_id`, `satuan_nama`, `satuan_author`, `satuan_tanggal`) VALUES
(2, 'Pcs', 'kurotama21', '2026-02-15 16:38:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_subkategori`
--

CREATE TABLE `tbl_subkategori` (
  `subkategori_id` int(11) NOT NULL,
  `subkategori_kategori_id` int(11) NOT NULL,
  `subkategori_nama` varchar(125) NOT NULL,
  `subkategori_author` varchar(100) NOT NULL,
  `subkategori_tanggal` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_subkategori`
--

INSERT INTO `tbl_subkategori` (`subkategori_id`, `subkategori_kategori_id`, `subkategori_nama`, `subkategori_author`, `subkategori_tanggal`) VALUES
(1, 1, 'TVs', 'kurotama21', '2026-02-15 16:50:39'),
(2, 1, 'Remot TV', 'kurotama21', '2026-02-15 16:51:00'),
(4, 2, 'Kulkas', 'kurotama21', '2026-02-16 05:26:06'),
(5, 5, 'Mesin Cuci', 'kurotama21', '2026-02-17 13:02:36'),
(6, 6, 'AC Split', 'kurotama21', '2026-02-17 13:16:10'),
(7, 9, 'Baterai Mobil', 'Joanda Fernando', '2026-03-12 18:12:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_supplier`
--

CREATE TABLE `tbl_supplier` (
  `supplier_id` int(11) NOT NULL,
  `supplier_nama` varchar(125) NOT NULL,
  `supplier_no_identitas` varchar(100) NOT NULL,
  `supplier_alamat` text NOT NULL,
  `supplier_kota` varchar(125) NOT NULL,
  `supplier_kodepos` int(11) NOT NULL,
  `supplier_negara` varchar(125) NOT NULL,
  `supplier_notelp` varchar(125) NOT NULL,
  `supplier_email` varchar(125) NOT NULL,
  `supplier_nofax` varchar(125) NOT NULL,
  `supplier_NPWP` varchar(125) NOT NULL,
  `supplier_situs` varchar(125) NOT NULL,
  `supplier_tanggal` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `supplier_auhtor` varchar(125) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_supplier`
--

INSERT INTO `tbl_supplier` (`supplier_id`, `supplier_nama`, `supplier_no_identitas`, `supplier_alamat`, `supplier_kota`, `supplier_kodepos`, `supplier_negara`, `supplier_notelp`, `supplier_email`, `supplier_nofax`, `supplier_NPWP`, `supplier_situs`, `supplier_tanggal`, `supplier_auhtor`) VALUES
(5, 'PT Adaro Andalan Indonesia Tbk', 'AADI', 'Cyber 2 Tower Lantai 26 Jl. H.R. Rasuna Said Blok X-5, No.13 ', 'Jakarta ', 12950, 'Indonesia', '(021) 2553 3065', 'corsec@adaroindonesia.com', '(021) 2553 3066', '02.433.115.9-091.000', 'www.adaroindonesia.com', '2026-03-12 18:05:02', '0'),
(6, 'PT. ASTRA', '003', 'Jl. SINGGASANA No.11', 'Jakarta', 12950, 'Indonesia', '(021) 2553 3065', 'joandafernando19@gmail.com', '(021) 2553 3066', '02.433.115.9-091.102', 'www.ptastra.com', '2026-03-12 18:14:23', 'Joanda Fernando');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tbl_barang`
--
ALTER TABLE `tbl_barang`
  ADD PRIMARY KEY (`barang_id`);

--
-- Indeks untuk tabel `tbl_barang_keluar`
--
ALTER TABLE `tbl_barang_keluar`
  ADD PRIMARY KEY (`barangkeluar_id`);

--
-- Indeks untuk tabel `tbl_barang_masuk`
--
ALTER TABLE `tbl_barang_masuk`
  ADD PRIMARY KEY (`barangmasuk_id`);

--
-- Indeks untuk tabel `tbl_kategori`
--
ALTER TABLE `tbl_kategori`
  ADD PRIMARY KEY (`kategori_id`);

--
-- Indeks untuk tabel `tbl_pengguna`
--
ALTER TABLE `tbl_pengguna`
  ADD PRIMARY KEY (`pengguna_id`);

--
-- Indeks untuk tabel `tbl_satuan`
--
ALTER TABLE `tbl_satuan`
  ADD PRIMARY KEY (`satuan_id`);

--
-- Indeks untuk tabel `tbl_subkategori`
--
ALTER TABLE `tbl_subkategori`
  ADD PRIMARY KEY (`subkategori_id`);

--
-- Indeks untuk tabel `tbl_supplier`
--
ALTER TABLE `tbl_supplier`
  ADD PRIMARY KEY (`supplier_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tbl_barang`
--
ALTER TABLE `tbl_barang`
  MODIFY `barang_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `tbl_barang_keluar`
--
ALTER TABLE `tbl_barang_keluar`
  MODIFY `barangkeluar_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT untuk tabel `tbl_barang_masuk`
--
ALTER TABLE `tbl_barang_masuk`
  MODIFY `barangmasuk_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT untuk tabel `tbl_kategori`
--
ALTER TABLE `tbl_kategori`
  MODIFY `kategori_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `tbl_pengguna`
--
ALTER TABLE `tbl_pengguna`
  MODIFY `pengguna_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `tbl_satuan`
--
ALTER TABLE `tbl_satuan`
  MODIFY `satuan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `tbl_subkategori`
--
ALTER TABLE `tbl_subkategori`
  MODIFY `subkategori_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `tbl_supplier`
--
ALTER TABLE `tbl_supplier`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
