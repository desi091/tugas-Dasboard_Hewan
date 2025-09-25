-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 21 Sep 2025 pada 12.56
-- Versi server: 5.6.38
-- Versi PHP: 7.4.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `Hewan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `db_hewan`
--

CREATE TABLE `db_hewan` (
  `Id` int(11) NOT NULL,
  `Nama_hewan` varchar(50) NOT NULL,
  `Jenis_hewan` varchar(20) NOT NULL,
  `Asal` varchar(50) NOT NULL,
  `Jumlah` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data untuk tabel `db_hewan`
--

INSERT INTO `db_hewan` (`Id`, `Nama_hewan`, `Jenis_hewan`, `Asal`, `Jumlah`) VALUES
(1, 'Sapi', 'Herbivora', 'Asia ', 20),
(2, 'Harimau', 'Karnivora', 'Asia', 30),
(3, 'Ayam', 'Omnivora', 'Indonesia ', 58),
(4, 'Kelinci', 'Herbivora', 'Eropa', 20),
(5, 'Beruang', 'Omnivora', 'Amerika ', 38);

-- --------------------------------------------------------

--
-- Struktur dari tabel `surat`
--

CREATE TABLE `surat` (
  `id` int(11) NOT NULL,
  `nomor_surat` varchar(50) NOT NULL,
  `tanggal_surat` date NOT NULL,
  `pengirim` varchar(100) NOT NULL,
  `perihal` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Struktur dari tabel `suratt`
--

CREATE TABLE `suratt` (
  `id` int(11) NOT NULL,
  `nomor_surat` varchar(50) NOT NULL,
  `tanggal_surat` date NOT NULL,
  `pengirim` varchar(100) NOT NULL,
  `perihal` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data untuk tabel `suratt`
--

INSERT INTO `suratt` (`id`, `nomor_surat`, `tanggal_surat`, `pengirim`, `perihal`) VALUES
(1, '001/SMK/IX/2025', '2025-09-01', 'Kepala Sekolah', 'Undangan rapat koordinasi guru'),
(2, '002/SMK/IX/2025', '2025-09-05', 'Dinas Pendidikan', 'Pemberitahuan lomba inovasi digital'),
(3, '003/SMK/IX/2025', '2025-09-10', 'Komite Sekolah', 'Permohonan sumbangan kegiatan sekolah'),
(4, '004/SMK/IX/2025', '2025-09-15', 'Perusahaan XYZ', 'Kerja sama magang siswa kelas XII'),
(5, '005/SMK/IX/2025', '2025-09-20', 'Alumni 2022', 'Undangan reuni akbar');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('admin','operator','user') NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `level`) VALUES
(1, 'admin123', 'admin123', 'admin'),
(2, 'operator1', 'operator1', 'operator'),
(3, 'user1', 'user1', 'user');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `db_hewan`
--
ALTER TABLE `db_hewan`
  ADD PRIMARY KEY (`Id`);

--
-- Indeks untuk tabel `surat`
--
ALTER TABLE `surat`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `suratt`
--
ALTER TABLE `suratt`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `surat`
--
ALTER TABLE `surat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `suratt`
--
ALTER TABLE `suratt`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
