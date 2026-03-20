-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 20 Mar 2026 pada 07.34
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
-- Database: `urbantorque`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `brand_mapping`
--

CREATE TABLE `brand_mapping` (
  `id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `brand` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `brand_mapping`
--

INSERT INTO `brand_mapping` (`id`, `product_name`, `brand`) VALUES
(1, 'Land Cruiser 300', 'Toyota'),
(2, 'Mercedes-Benz S 500', 'Mercedes-Benz'),
(3, 'Range Rover Evogue', 'Land Rover'),
(4, 'LEXUS RX350', 'Lexus'),
(5, 'TOYOTA GR86', 'Toyota'),
(6, 'Lamborgini Urus', 'Lamborghini');

-- --------------------------------------------------------

--
-- Struktur dari tabel `brand_sales`
--

CREATE TABLE `brand_sales` (
  `id` int(11) NOT NULL,
  `brand` varchar(50) NOT NULL,
  `sales_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `brand_sales`
--

INSERT INTO `brand_sales` (`id`, `brand`, `sales_count`) VALUES
(1, 'Toyota', 32),
(2, 'Mercedes-Benz', 25),
(3, 'Land Rover', 20),
(4, 'Lexus', 16),
(5, 'Lamborghini', 4);

-- --------------------------------------------------------

--
-- Struktur dari tabel `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `car_model` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL,
  `status` enum('new','read','replied') DEFAULT 'new'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `phone`, `car_model`, `message`, `created_at`, `status`) VALUES
(29, 'Kevin Surya', 'pratamakevinsurya@gmail.com', '082136089100', 'LEXUS RX350', 'hai', '2026-03-20 13:17:50', 'new');

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `category` varchar(50) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `sales_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image_url`, `category`, `is_active`, `created_at`, `sales_count`) VALUES
(1, 'Land Cruiser 300', 'SUV tangguh untuk segala medan dengan performa luar biasa.', 2100000000.00, 'img/LC 300.jpg', 'SUV', 1, '2025-11-12 15:18:41', 32),
(2, 'Mercedes-Benz S 500', 'Elegan dan performa tinggi dengan desain ikonik.', 3900000000.00, 'img/s500 png.jpg', 'Sedan', 1, '2025-11-12 15:18:41', 18),
(3, 'Range Rover Evogue', 'Mewah dan bertenaga dengan teknologi canggih.', 2300000000.00, 'img/evogue.jpg', 'SUV', 1, '2025-11-12 15:18:41', 22),
(4, 'LEXUS RX350', 'SUV mewah dengan teknologi canggih dan kenyamanan maksimal.', 1600000000.00, 'img/lexus RX 350 sport.jpg', 'SUV', 1, '2025-11-12 15:18:41', 16),
(5, 'TOYOTA GR86', 'Mobil dengan desain futuristik dan performa sporty.', 1200000000.00, 'img/gr 86.jpg', 'Sport', 1, '2025-11-12 15:18:41', 12),
(6, 'Lamborgini Urus', 'SUV sport dengan performa luar biasa dan handling presisi.', 9000000000.00, 'img/urus.jpg', 'SUV', 1, '2025-11-12 15:18:41', 4);

-- --------------------------------------------------------

--
-- Struktur dari tabel `sales_data`
--

CREATE TABLE `sales_data` (
  `id` int(11) NOT NULL,
  `month` varchar(10) NOT NULL,
  `sales_actual` int(11) NOT NULL,
  `sales_target` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sales_data`
--

INSERT INTO `sales_data` (`id`, `month`, `sales_actual`, `sales_target`, `created_at`) VALUES
(1, 'Jan', 45, 40, '2025-11-12 15:18:41'),
(2, 'Feb', 52, 45, '2025-11-12 15:18:41'),
(3, 'Mar', 48, 50, '2025-11-12 15:18:41'),
(4, 'Apr', 60, 55, '2025-11-12 15:18:41'),
(5, 'Mei', 75, 60, '2025-11-12 15:18:41'),
(6, 'Jun', 85, 70, '2025-11-12 15:18:41'),
(7, 'Jul', 92, 80, '2025-11-12 15:18:41'),
(8, 'Agu', 88, 85, '2025-11-12 15:18:41'),
(9, 'Sep', 78, 90, '2025-11-12 15:18:41'),
(10, 'Okt', 95, 95, '2025-11-12 15:18:41'),
(11, 'Nov', 110, 100, '2025-11-12 15:18:41'),
(12, 'Des', 126, 110, '2025-11-12 15:18:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `services`
--

INSERT INTO `services` (`id`, `title`, `description`, `icon`, `created_at`) VALUES
(1, 'Konsultasi Gratis', 'Tim profesional siap membantu Anda memilih mobil yang tepat', '✅', '2025-11-12 15:18:41'),
(2, 'Test Drive', 'Pengalaman mengemudi langsung dengan mobil pilihan', '✅', '2025-11-12 15:18:41'),
(3, 'After Sales', 'Layanan purna jual terbaik untuk kenyamanan Anda', '✅', '2025-11-12 15:18:41'),
(4, 'Financing Support', 'Bantuan pembiayaan dengan bunga kompetitif', '✅', '2025-11-12 15:18:41'),
(5, 'Delivery Service', 'Pengantaran mobil sampai ke lokasi Anda', '✅', '2025-11-12 15:18:41');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `brand_mapping`
--
ALTER TABLE `brand_mapping`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_name` (`product_name`);

--
-- Indeks untuk tabel `brand_sales`
--
ALTER TABLE `brand_sales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `brand` (`brand`);

--
-- Indeks untuk tabel `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sales_data`
--
ALTER TABLE `sales_data`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `brand_mapping`
--
ALTER TABLE `brand_mapping`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `brand_sales`
--
ALTER TABLE `brand_sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `sales_data`
--
ALTER TABLE `sales_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
