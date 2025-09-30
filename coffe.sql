-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Waktu pembuatan: 16 Agu 2024 pada 09.16
-- Versi server: 10.11.4-MariaDB
-- Versi PHP: 8.0.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `coffe`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `antrian`
--

CREATE TABLE `antrian` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_order` bigint(20) UNSIGNED NOT NULL,
  `waktu_datang` timestamp NULL DEFAULT NULL,
  `waktu_layanan` timestamp NULL DEFAULT NULL,
  `level_antrian` int(11) DEFAULT NULL,
  `prioritas` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `service_time` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `antrian`
--

INSERT INTO `antrian` (`id`, `id_order`, `waktu_datang`, `waktu_layanan`, `level_antrian`, `prioritas`, `created_at`, `updated_at`, `service_time`) VALUES
(7, 7, '2024-08-09 19:30:35', '2024-08-11 23:09:16', 4, NULL, '2024-08-09 19:30:35', '2024-08-11 23:09:16', 2),
(8, 8, '2024-08-09 19:37:22', '2024-08-11 23:09:11', 4, NULL, '2024-08-09 19:37:22', '2024-08-11 23:09:11', 2),
(9, 9, '2024-08-09 19:37:22', '2024-08-11 23:09:06', 4, NULL, '2024-08-09 19:37:22', '2024-08-11 23:09:06', 2),
(10, 10, '2024-08-09 19:37:56', '2024-08-11 23:09:01', 3, NULL, '2024-08-09 19:37:56', '2024-08-11 23:09:01', 2),
(11, 11, '2024-08-09 19:37:56', '2024-08-11 23:08:56', 3, NULL, '2024-08-09 19:37:56', '2024-08-11 23:08:56', 2),
(12, 12, '2024-08-09 19:37:56', '2024-08-11 23:08:51', 3, NULL, '2024-08-09 19:37:56', '2024-08-11 23:08:51', 2),
(13, 13, '2024-08-09 19:37:56', '2024-08-11 23:08:46', 3, NULL, '2024-08-09 19:37:56', '2024-08-11 23:08:46', 2),
(14, 14, '2024-08-11 21:44:04', '2024-08-11 23:08:41', 3, NULL, '2024-08-11 21:44:04', '2024-08-11 23:08:41', 2),
(15, 15, '2024-08-11 21:44:04', '2024-08-11 23:08:36', 3, NULL, '2024-08-11 21:44:04', '2024-08-11 23:08:36', 2),
(16, 16, '2024-08-11 22:48:48', '2024-08-11 23:08:31', 1, 1, '2024-08-11 22:48:48', '2024-08-11 23:08:31', NULL),
(17, 17, '2024-08-11 22:48:48', '2024-08-11 23:08:30', 1, 1, '2024-08-11 22:48:48', '2024-08-11 23:08:30', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Makanan', 'Kategori Makanan', NULL, NULL),
(2, 'Minuman', 'Kategori Minuman', NULL, NULL),
(3, 'Cemilan', 'Kategori Cemilan', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu`
--

CREATE TABLE `menu` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_menu` varchar(255) NOT NULL,
  `id_kategori` bigint(20) UNSIGNED NOT NULL,
  `harga` int(11) NOT NULL,
  `deskripsi` text NOT NULL,
  `waktu_proses` int(11) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `menu`
--

INSERT INTO `menu` (`id`, `nama_menu`, `id_kategori`, `harga`, `deskripsi`, `waktu_proses`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 'Nasi Goreng', 1, 15000, 'Nasi Goreng Spesial', 5, 'nasi_goreng.jpg', NULL, NULL),
(2, 'Mie Goreng', 1, 15000, 'Mie Goreng Spesial', 5, 'mie_goreng.jpg', NULL, NULL),
(3, 'Ayam Goreng', 1, 15000, 'Ayam Goreng Spesial', 5, 'ayam_goreng.jpg', NULL, NULL),
(4, 'Nasi Goreng', 1, 15000, 'Nasi Goreng Spesial', 5, 'nasi_goreng.jpg', NULL, NULL),
(5, 'Mie Goreng', 1, 15000, 'Mie Goreng Spesial', 5, 'mie_goreng.jpg', NULL, NULL),
(6, 'Ayam Goreng', 1, 15000, 'Ayam Goreng Spesial', 5, 'ayam_goreng.jpg', NULL, NULL),
(7, 'Nasi Goreng', 1, 15000, 'Nasi Goreng Spesial', 5, 'nasi_goreng.jpg', NULL, NULL),
(11, 'ayam goreng', 3, 5000, 'ayam goreng', 5, '1722582430.jpg', '2024-08-02 00:06:54', '2024-08-02 00:07:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2024_07_29_015706_create_permission_tables', 1),
(6, '2014_10_12_000000_create_users_table', 2),
(10, '2024_07_31_081514_create_kategoris_table', 3),
(12, '2024_07_31_082713_menu', 4),
(20, '2024_08_02_021127_order', 7),
(24, '2024_08_02_041449_create_multi_level_feedback_queueing_controllers_table', 9),
(25, '2024_08_02_042029_create_prioritas_table', 10),
(26, '2024_08_02_085748_create_transaksis_table', 11),
(29, '2024_08_02_033452_antrian', 12),
(36, '2024_08_12_063515_create_queues_table', 13),
(37, '2024_08_12_063544_create_processes_table', 13);

-- --------------------------------------------------------

--
-- Struktur dari tabel `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `multi_level_feedback_queueing`
--

CREATE TABLE `multi_level_feedback_queueing` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `id_antrian` bigint(20) UNSIGNED NOT NULL,
  `prioritas` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `order`
--

CREATE TABLE `order` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_menu` bigint(20) UNSIGNED NOT NULL,
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `jumlah` int(11) NOT NULL,
  `total_harga` varchar(255) NOT NULL,
  `total_bayar` int(11) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `level_antrian` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `order`
--

INSERT INTO `order` (`id`, `id_menu`, `id_user`, `jumlah`, `total_harga`, `total_bayar`, `status`, `created_at`, `updated_at`, `level_antrian`) VALUES
(3, 7, 3, 3, '45000', 65000, 'Selesai', '2024-08-16 00:23:55', '2024-08-16 00:24:05', 1),
(4, 11, 3, 4, '20000', 65000, 'Selesai', '2024-08-16 00:23:55', '2024-08-16 00:24:07', 1),
(5, 2, 3, 7, '105000', 195000, 'Selesai', '2024-08-16 00:27:06', '2024-08-16 00:27:15', 2),
(6, 3, 3, 6, '90000', 195000, 'Selesai', '2024-08-16 00:27:06', '2024-08-16 00:27:16', 2),
(7, 6, 3, 12, '180000', 225000, 'Dalam Proses', '2024-08-16 02:16:11', '2024-08-16 02:16:11', 1),
(8, 7, 3, 2, '30000', 225000, 'Dalam Proses', '2024-08-16 02:16:11', '2024-08-16 02:16:11', 1),
(9, 11, 3, 3, '15000', 225000, 'Dalam Proses', '2024-08-16 02:16:11', '2024-08-16 02:16:11', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Menu-Index', 'web', '2024-07-28 19:07:27', '2024-07-28 19:07:27'),
(2, 'Menu-Create', 'web', '2024-07-28 19:07:27', '2024-07-28 19:07:27'),
(3, 'Menu-Edit', 'web', '2024-07-28 19:07:27', '2024-07-28 19:07:27'),
(4, 'Menu-Delete', 'web', '2024-07-28 19:07:27', '2024-07-28 19:07:27'),
(5, 'Role-Index', 'web', '2024-07-28 19:07:27', '2024-07-28 19:07:27'),
(6, 'Role-Create', 'web', '2024-07-28 19:07:27', '2024-07-28 19:07:27'),
(7, 'Role-Edit', 'web', '2024-07-28 19:07:27', '2024-07-28 19:07:27'),
(8, 'Role-Delete', 'web', '2024-07-28 19:07:27', '2024-07-28 19:07:27'),
(9, 'User-Index', 'web', '2024-07-28 19:07:27', '2024-07-28 19:07:27'),
(10, 'User-Create', 'web', '2024-07-28 19:07:27', '2024-07-28 19:07:27'),
(11, 'User-Edit', 'web', '2024-07-28 19:07:27', '2024-07-28 19:07:27'),
(12, 'User-Delete', 'web', '2024-07-28 19:07:27', '2024-07-28 19:07:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `prioritas`
--

CREATE TABLE `prioritas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_prioritas` varchar(255) NOT NULL,
  `waktu_tunggu` int(11) NOT NULL,
  `waktu_proses` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `prioritas`
--

INSERT INTO `prioritas` (`id`, `nama_prioritas`, `waktu_tunggu`, `waktu_proses`, `created_at`, `updated_at`) VALUES
(1, 'Vip', 5, 10, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `process`
--

CREATE TABLE `process` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(15) NOT NULL,
  `execution_time` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `queue`
--

CREATE TABLE `queue` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `level` int(11) NOT NULL,
  `priority` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `queue`
--

INSERT INTO `queue` (`id`, `order_id`, `level`, `priority`, `created_at`, `updated_at`) VALUES
(1, 3, 3, 5, '2024-08-16 00:23:55', '2024-08-16 00:27:19'),
(2, 4, 3, 5, '2024-08-16 00:23:55', '2024-08-16 00:27:22'),
(3, 5, 2, 3, '2024-08-16 00:27:06', '2024-08-16 00:27:15'),
(4, 6, 2, 3, '2024-08-16 00:27:06', '2024-08-16 00:27:16'),
(5, 7, 1, 1, '2024-08-16 02:16:11', '2024-08-16 02:16:11'),
(6, 8, 1, 1, '2024-08-16 02:16:11', '2024-08-16 02:16:11'),
(7, 9, 1, 1, '2024-08-16 02:16:11', '2024-08-16 02:16:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'web', '2024-07-28 19:07:27', '2024-07-28 19:07:27'),
(2, 'User', 'web', '2024-07-28 19:07:27', '2024-07-28 19:07:27'),
(3, 'aaaaaaa', 'web', '2024-07-31 02:22:19', '2024-07-31 02:23:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(1, 2),
(2, 1),
(2, 2),
(3, 1),
(3, 2),
(4, 1),
(4, 2),
(5, 1),
(5, 2),
(6, 1),
(6, 2),
(7, 1),
(7, 2),
(8, 1),
(8, 2),
(9, 1),
(9, 2),
(10, 1),
(10, 2),
(11, 1),
(11, 2),
(12, 1),
(12, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_order` bigint(20) UNSIGNED NOT NULL,
  `tgl_transaksi` date NOT NULL,
  `bayar` int(11) NOT NULL,
  `status` enum('pending','success','cancel') NOT NULL,
  `bukti_transaksi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id`, `id_order`, `tgl_transaksi`, `bayar`, `status`, `bukti_transaksi`, `created_at`, `updated_at`) VALUES
(6, 7, '2024-08-16', 225000, 'success', 'gambar/1723799800.jpeg', '2024-08-16 02:16:40', '2024-08-16 02:16:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role_id`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@gmail.com', NULL, '$2y$10$8q4QDpFBgTWQ30bxdm3aO.Il5ILlRLZuDhoFFg.X5LZTXvJiP.H42', 1, NULL, '2024-07-28 19:09:13', '2024-07-28 19:09:13'),
(2, 'haris handiyana', 'haris@gmail.com', NULL, '$2y$10$oqeWMJniUpYZZxH7FZtlTOeuAYgz5o4KoVdZ4WhJ7keW0VcEW2.ru', 2, NULL, '2024-07-28 19:20:13', '2024-07-28 20:05:09'),
(3, 'costumer', 'c@c.com', NULL, '$2y$10$eZX7n.myAtauATg2Ktcp2.Z6EVbCqus6p5X72wWj6/JGGRvj3Km0y', 2, NULL, '2024-08-15 19:43:19', '2024-08-15 19:43:19');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `antrian`
--
ALTER TABLE `antrian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `antrian_id_order_foreign` (`id_order`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menu_id_kategori_foreign` (`id_kategori`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indeks untuk tabel `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indeks untuk tabel `multi_level_feedback_queueing`
--
ALTER TABLE `multi_level_feedback_queueing`
  ADD PRIMARY KEY (`id`),
  ADD KEY `multi_level_feedback_queueing_id_user_foreign` (`id_user`),
  ADD KEY `multi_level_feedback_queueing_id_antrian_foreign` (`id_antrian`);

--
-- Indeks untuk tabel `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id_menu_foreign` (`id_menu`),
  ADD KEY `order_id_user_foreign` (`id_user`);

--
-- Indeks untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `prioritas`
--
ALTER TABLE `prioritas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `process`
--
ALTER TABLE `process`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `queue`
--
ALTER TABLE `queue`
  ADD PRIMARY KEY (`id`),
  ADD KEY `queue_order_id_foreign` (`order_id`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indeks untuk tabel `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_id_order_foreign` (`id_order`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `antrian`
--
ALTER TABLE `antrian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `menu`
--
ALTER TABLE `menu`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT untuk tabel `multi_level_feedback_queueing`
--
ALTER TABLE `multi_level_feedback_queueing`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `order`
--
ALTER TABLE `order`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `prioritas`
--
ALTER TABLE `prioritas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `process`
--
ALTER TABLE `process`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `queue`
--
ALTER TABLE `queue`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `antrian`
--
ALTER TABLE `antrian`
  ADD CONSTRAINT `antrian_id_order_foreign` FOREIGN KEY (`id_order`) REFERENCES `order` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD CONSTRAINT `menu_id_kategori_foreign` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `multi_level_feedback_queueing`
--
ALTER TABLE `multi_level_feedback_queueing`
  ADD CONSTRAINT `multi_level_feedback_queueing_id_antrian_foreign` FOREIGN KEY (`id_antrian`) REFERENCES `antrian` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `multi_level_feedback_queueing_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `order`
--
ALTER TABLE `order`
  ADD CONSTRAINT `order_id_menu_foreign` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `queue`
--
ALTER TABLE `queue`
  ADD CONSTRAINT `queue_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `order` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_id_order_foreign` FOREIGN KEY (`id_order`) REFERENCES `order` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
