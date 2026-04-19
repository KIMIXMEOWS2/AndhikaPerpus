-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 19, 2026 at 03:58 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_perpus_xirpl1_19`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_anggota`
--

CREATE TABLE `tbl_anggota` (
  `id_anggota` varchar(15) NOT NULL,
  `nama_anggota` varchar(200) NOT NULL,
  `username` varchar(25) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('Admin','Anggota') NOT NULL,
  `alamat` varchar(300) NOT NULL,
  `notlp` varchar(18) NOT NULL,
  `email` varchar(200) NOT NULL,
  `foto` varchar(255) NOT NULL DEFAULT '''default.png'''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_anggota`
--

INSERT INTO `tbl_anggota` (`id_anggota`, `nama_anggota`, `username`, `password`, `level`, `alamat`, `notlp`, `email`, `foto`) VALUES
('AG001', 'Setsuna (せつな)', 'Setsuna', '$2y$10$RV5RKtH1XbBiAJol0GouH.s6m0fy..GKPRQf53BdRmCvVqs.Ezl6m', 'Admin', 'Ice tribe', '081239888595', 'Setsuna@gmail.com', '\'default.png\''),
('AG002', 'Budi Santoso', 'Budi', '$2y$10$/9dXRucZLfH8Hqi1uw5CMuMcsKNpgLBalXoDUYNn.B5rRnO.DGY5K', 'Anggota', 'jawa', '081239888595', 'Budi@gmail.com', '\'default.png\''),
('AG003', 'Mofulyen Aiko Tanaka', 'Mofulyen', '$2y$10$ERxr6B83YHKzRt9qnd0utu2L27GCwiIQGZjBzCBMxRWtZxcDnD8dK', 'Anggota', 'Tokyo', '0812398885956', 'Mofulyen@gmail.com', '\'default.png\''),
('AG004', 'Niel', 'Niel', '$2y$10$MAs0IYJ2kp7BfGngcoJW/O17D6etpnOB5IkF6462CFXJLKAjQ7mcW', 'Anggota', 'bali', '081239888595', 'Niel@gmail.com', '\'default.png\'');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_buku`
--

CREATE TABLE `tbl_buku` (
  `id_buku` varchar(10) NOT NULL,
  `judul_buku` varchar(200) NOT NULL,
  `sinopsis_buku` text NOT NULL,
  `foto` varchar(255) NOT NULL,
  `jumlah_halaman` int(11) NOT NULL,
  `jumlah_buku` int(11) NOT NULL,
  `id_kategori` varchar(10) NOT NULL,
  `id_penerbit` varchar(10) NOT NULL,
  `tahun_terbit` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_buku`
--

INSERT INTO `tbl_buku` (`id_buku`, `judul_buku`, `sinopsis_buku`, `foto`, `jumlah_halaman`, `jumlah_buku`, `id_kategori`, `id_penerbit`, `tahun_terbit`) VALUES
('BK001', 'Matematika', 'Buku Matematika Dasar dan Terapan disusun untuk membantu siswa memahami konsep matematika secara bertahap, mulai dari materi paling dasar hingga penerapannya dalam kehidupan sehari-hari.', 'BK001.jpg', 300, 6, 'KT03', 'PN01', 2017),
('BK002', 'Olahraga', 'Latihan Kebugaran tubuh', 'BK002.jpg', 170, 1, 'KT03', 'PN01', 2017),
('BK003', 'Timun Mas', 'Cerita rakyat Jawa tentang seorang janda, Mbok Srini, yang mendapatkan anak perempuan bernama Timun Mas dari raksasa, dengan janji akan menyerahkannya kembali untuk dimakan saat beranjak remaja.', 'BK003.jpg', 32, 2, 'KT01', 'PN02', 2013),
('BK004', 'Dunia Digital', 'Teknologi dan pentingnya literasi digital untuk masa depan.', 'BK004.jpg', 210, 1, 'KT03', 'PN02', 2014),
('BK005', 'Perang Dunia I', 'mengisahkan konflik global pertama yang dipicu oleh ketegangan aliansi Eropa, pembunuhan Franz Ferdinand, hingga berakhir dengan runtuhnya kekaisaran besar (Rusia, Ottoman) dan sanksi berat atas Jerman.', 'BK005.jpg', 450, 5, 'KT05', 'PN03', 1998),
('BK006', 'Jujutsu Kaisen', 'Jujutsu Kaisen (JJK) karya Gege Akutami berkisah tentang Yuji Itadori, siswa SMA berfisik luar biasa yang terlibat dunia sihir setelah menelan jari kutukan tingkat tinggi, Ryomen Sukuna. Menjadi wadah Sukuna, ia bergabung dengan sekolah Jujutsu Tokyo untuk melawan roh terkutuk, dibimbing oleh Gojo Satoru.', 'BK006.jpg', 200, 2, 'KT06', 'A001', 2012),
('BK007', 'Dilan 1991', 'Novel Dilan 1991 karya Pidi Baiq melanjutkan kisah asmara Milea dan Dilan yang resmi berpacaran pada 22 Desember 1990. Fokus cerita beralih pada konflik hubungan, di mana Milea merasa terancam oleh keterlibatan Dilan dalam geng motor dan perkelahian, memaksa mereka menghadapi keretakan, ketakutan akan masa depan, dan perpisahan, di tengah romansa SMA yang manis. \r\n', 'BK007.jpg', 344, 11, 'KT04', 'PN01', 2008),
('BK008', 'Perang Dunia II', 'Buku tentang Perang Dunia II (1939-1945) umumnya menyajikan narasi konflik global paling mematikan dalam sejarah antara Blok Sekutu (AS, Inggris, Uni Soviet) dan Poros (Jerman, Jepang, Italia). Sinopsisnya mencakup invasi Polandia, kampanye militer di Eropa/Pasifik, peran tokoh kunci seperti Hitler, hingga dampak bom atom.', 'BK008.jpg', 238, 5, 'KT05', 'PN03', 1982);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kategori`
--

CREATE TABLE `tbl_kategori` (
  `id_kategori` varchar(10) NOT NULL,
  `kategori` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_kategori`
--

INSERT INTO `tbl_kategori` (`id_kategori`, `kategori`) VALUES
('KT01', 'Fiksi'),
('KT02', 'Nonfiksi'),
('KT03', 'Pendidikan'),
('KT04', 'Romansa'),
('KT05', 'Sejarah'),
('KT06', 'Anime');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_peminjaman`
--

CREATE TABLE `tbl_peminjaman` (
  `id_peminjam` int(15) NOT NULL,
  `id_anggota` varchar(11) NOT NULL,
  `id_buku` varchar(18) NOT NULL,
  `tgl_pinjam` date NOT NULL,
  `tgl_kembali` date NOT NULL,
  `status` enum('Pending','Dipinjam','Ditolak','Kembali') NOT NULL DEFAULT 'Pending',
  `denda` varchar(18) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_peminjaman`
--

INSERT INTO `tbl_peminjaman` (`id_peminjam`, `id_anggota`, `id_buku`, `tgl_pinjam`, `tgl_kembali`, `status`, `denda`) VALUES
(41, 'AG003', 'BK002', '2026-02-19', '2026-02-26', 'Kembali', ''),
(42, 'AG001', 'BK001', '2026-02-19', '2026-02-26', 'Kembali', '0'),
(43, 'AG003', 'BK002', '2026-02-19', '2026-02-26', 'Kembali', ''),
(44, 'AG003', 'BK001', '2026-02-19', '2026-02-26', 'Kembali', ''),
(45, 'AG003', 'BK001', '2026-02-19', '2026-02-26', 'Kembali', ''),
(46, 'AG001', 'BK006', '2026-03-04', '2026-03-11', 'Kembali', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_penerbit`
--

CREATE TABLE `tbl_penerbit` (
  `id_penerbit` varchar(11) NOT NULL,
  `nama_penerbit` varchar(200) NOT NULL,
  `notlp_penerbit` varchar(18) NOT NULL,
  `nama_sales` varchar(200) NOT NULL,
  `notlp_sales` varchar(18) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_penerbit`
--

INSERT INTO `tbl_penerbit` (`id_penerbit`, `nama_penerbit`, `notlp_penerbit`, `nama_sales`, `notlp_sales`) VALUES
('A001', 'Gege Akutami', '081239888595', 'Mappa Studio', '081239888595'),
('PN01', 'Erlangga', '081239888595', 'Andre', '081239888595'),
('PN02', 'Gramedia Pustaka Utama', '081239888595', 'Niel', '081239888595'),
('PN03', 'Alexander Books', '081239888595', 'Andre', '081239888595');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `notlp` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `notlp`, `email`, `username`, `password`, `level`) VALUES
(1, 'Kadek Andhika Pradhasan', '000000', 'Pradhasanandhika@gmail.com', 'Andhika', '$2y$10$8W3n2kK6X/mH7e1F8W3n2uG9kK6X/mH7e1F8W3n2kK6X/mH7e1F8W', 'Admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_anggota`
--
ALTER TABLE `tbl_anggota`
  ADD PRIMARY KEY (`id_anggota`);

--
-- Indexes for table `tbl_buku`
--
ALTER TABLE `tbl_buku`
  ADD PRIMARY KEY (`id_buku`);

--
-- Indexes for table `tbl_kategori`
--
ALTER TABLE `tbl_kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `tbl_peminjaman`
--
ALTER TABLE `tbl_peminjaman`
  ADD PRIMARY KEY (`id_peminjam`);

--
-- Indexes for table `tbl_penerbit`
--
ALTER TABLE `tbl_penerbit`
  ADD PRIMARY KEY (`id_penerbit`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_peminjaman`
--
ALTER TABLE `tbl_peminjaman`
  MODIFY `id_peminjam` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
