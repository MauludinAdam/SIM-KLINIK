-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 08, 2026 at 07:35 PM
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
-- Database: `apps_klinik`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clinics`
--

CREATE TABLE `clinics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clinics`
--

INSERT INTO `clinics` (`id`, `name`, `created_at`, `updated_at`) VALUES
(2, 'Meteorology', '2026-05-08 02:24:58', '2026-05-08 02:24:58'),
(3, 'Neurology', '2026-05-08 02:25:09', '2026-05-08 02:25:09'),
(4, 'Poli Kandung', '2026-05-17 12:45:41', '2026-05-17 12:45:41'),
(5, 'Poli Gigi', '2026-05-17 12:46:01', '2026-05-17 12:46:01');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `clinic_id` bigint(20) UNSIGNED NOT NULL,
  `phone` varchar(255) NOT NULL,
  `schedule_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `address`, `clinic_id`, `phone`, `schedule_id`, `created_at`, `updated_at`) VALUES
(1, 'Dr. Sulaiman', 'Sasak, Kab. Bekasi', 3, '08934345454', 1, '2026-05-08 02:27:22', '2026-05-08 02:33:44'),
(2, 'Dr. Putri', 'Jatikramat', 2, '087734343433', 2, '2026-05-08 05:27:46', '2026-05-08 05:28:53'),
(3, 'Dr. Zainab', 'Slipi, Jakarta Barat', 2, '08213435343', 4, '2026-05-17 12:44:28', '2026-05-17 12:44:28'),
(4, 'Dr. Adam', 'Bekasi Selatan', 3, '0893434342', 3, '2026-05-17 12:45:15', '2026-05-17 12:45:15');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employees_code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `religion` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `employees_code`, `name`, `address`, `gender`, `phone`, `religion`, `position`, `created_at`, `updated_at`) VALUES
(4, 'EMP202605120001', 'Nur Putir', 'Jatimakmur', 'Female', '083856564539', 'Islam', 'Nurse', '2026-05-12 10:48:40', '2026-05-12 10:50:55'),
(5, 'EMP202605120002', 'Sulaiman', 'Sasak, Bekasi', 'Male', '087868665554', 'Islam', 'Doctor', '2026-05-12 10:49:58', '2026-05-12 10:49:58');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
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
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `medical_records`
--

CREATE TABLE `medical_records` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED DEFAULT NULL,
  `queue_number` varchar(255) NOT NULL DEFAULT '0',
  `examination_date` date DEFAULT NULL,
  `service` enum('BPJS','Jamkesda','KIS','Jampersal','Prudential','AXA Mandiri','Allianz','Manulife','AIA','Sinarmas MSIG','Sequis Life','Jasa Raharja','BRI Life','Puskesmas','RSUD') NOT NULL DEFAULT 'BPJS',
  `complaint` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Waiting',
  `doctor_id` bigint(20) UNSIGNED NOT NULL,
  `diagnosis` varchar(255) DEFAULT NULL,
  `medication_id` bigint(20) UNSIGNED DEFAULT NULL,
  `medication_quantity` varchar(255) DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `treatment` varchar(255) DEFAULT NULL,
  `blood_type` varchar(255) DEFAULT NULL,
  `height` varchar(255) DEFAULT NULL,
  `weight` varchar(255) DEFAULT NULL,
  `waist` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medical_records`
--

INSERT INTO `medical_records` (`id`, `patient_id`, `queue_number`, `examination_date`, `service`, `complaint`, `status`, `doctor_id`, `diagnosis`, `medication_id`, `medication_quantity`, `notes`, `treatment`, `blood_type`, `height`, `weight`, `waist`, `created_at`, `updated_at`) VALUES
(14, 29, '001', NULL, 'BPJS', 'Sakit Perut', 'Completed', 4, 'Sakit Perut', 5, NULL, 'Jangan banyak begadang bos', 'outpatient', 'A', '164', '64', '55', '2026-05-20 14:45:27', '2026-05-20 18:49:37');

-- --------------------------------------------------------

--
-- Table structure for table `medications`
--

CREATE TABLE `medications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `medication_code` varchar(255) NOT NULL,
  `stock` int(11) NOT NULL,
  `type_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `dosage` int(11) NOT NULL,
  `price` varchar(255) NOT NULL,
  `expiration_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medications`
--

INSERT INTO `medications` (`id`, `medication_code`, `stock`, `type_id`, `name`, `dosage`, `price`, `expiration_date`, `created_at`, `updated_at`) VALUES
(5, 'MED202605100001', 10, 6, 'Mixagrip', 200, '5000', '2026-05-24', '2026-05-10 08:35:00', '2026-05-10 08:35:00'),
(6, 'MED202605100002', 25, 7, 'Panadol', 300, '2998', '2026-05-30', '2026-05-10 08:35:56', '2026-05-10 09:44:04');

-- --------------------------------------------------------

--
-- Table structure for table `medication_types`
--

CREATE TABLE `medication_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `medication_type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medication_types`
--

INSERT INTO `medication_types` (`id`, `medication_type`, `created_at`, `updated_at`) VALUES
(6, 'Bebas', '2026-05-10 05:41:47', '2026-05-10 05:41:47'),
(7, 'Keras', '2026-05-10 05:42:16', '2026-05-10 05:42:16'),
(8, 'Patent', '2026-05-10 05:42:29', '2026-05-10 05:42:29');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_05_04_152406_create_clinics_table', 1),
(5, '2026_05_04_152654_create_schedules_table', 1),
(6, '2026_05_04_152909_create_doctors_table', 1),
(7, '2026_05_04_162213_create_medications_type_table', 1),
(8, '2026_05_04_162423_create_medications_table', 1),
(9, '2026_05_04_163335_create_employees_table', 1),
(10, '2026_05_04_163845_create_patiens_table', 1),
(11, '2026_05_13_131532_add_role_to_users_table', 2),
(12, '2026_05_15_142944_create_medical_record_table', 3),
(13, '2026_05_17_191511_add_status_to_medical_record_table', 4),
(14, '2026_05_20_221457_create_settings_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `birth_date` date NOT NULL,
  `gender` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `religion` varchar(255) NOT NULL,
  `education` varchar(255) NOT NULL,
  `accupation` varchar(255) NOT NULL,
  `national_id` varchar(255) NOT NULL,
  `doctor_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `patient_code`, `name`, `address`, `birth_date`, `gender`, `phone`, `religion`, `education`, `accupation`, `national_id`, `doctor_id`, `created_at`, `updated_at`) VALUES
(23, 'PAT202605180001', 'Mustika Adi', 'Jl.Jatimakmur, Pondok Gede', '2026-05-12', 'Male', '089232343423', 'Islam', 'SMA', 'Employed', '00123434545545433', 1, '2026-05-18 16:44:28', '2026-05-18 16:44:28'),
(24, 'PAT202605180002', 'Mustika Adi', 'Jl.Jatimakmur, Pondok Gede', '2026-05-13', 'Male', '0892323434239', 'Islam', 'SMA', 'Employed', '0013434545456656656', 1, '2026-05-18 16:55:34', '2026-05-18 16:55:34'),
(26, 'PAT202605190002', 'M.Faruq', 'Jatikramat, Pondok Gede', '2026-05-12', 'Male', '089343432323', 'Islam', 'SMA', 'Employed', '0054554546665655', 3, '2026-05-18 18:29:36', '2026-05-18 18:29:36'),
(27, 'PAT202605200001', 'M. Sidiq', 'Jl.Jatimakmur, Pondok Gede', '1997-05-20', 'Male', '089535555353', 'Islam', 'SMA', 'Employed', '0003444356665655676', 4, '2026-05-20 14:33:41', '2026-05-20 14:33:41'),
(28, 'PAT202605200002', 'M. Sidiq', 'Jl.Jatimakmur, Pondok Gede', '1997-05-20', 'Male', '0893424434545', 'Islam', 'SMA', 'Employed', '001342343434344554', 4, '2026-05-20 14:40:18', '2026-05-20 14:40:18'),
(29, 'PAT202605200003', 'M. Sidiq', 'jl.jatimakmur, Pondok gede', '1999-05-20', 'Male', '0893435555454', 'Islam', 'SMA', 'Employed', '0098787667575654', 4, '2026-05-20 14:45:27', '2026-05-20 14:45:27');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `practice_schedule` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`id`, `practice_schedule`, `created_at`, `updated_at`) VALUES
(1, 'Senin', '2026-05-08 02:21:50', '2026-05-08 02:21:50'),
(2, 'Selasa', '2026-05-08 02:22:00', '2026-05-08 02:22:00'),
(3, 'Rabu', '2026-05-08 02:22:07', '2026-05-08 02:22:07'),
(4, 'Kamis', '2026-05-08 02:22:15', '2026-05-08 02:22:15'),
(5, 'Jum\'at', '2026-05-08 02:22:27', '2026-05-08 02:22:27'),
(6, 'Sabut', '2026-05-08 02:22:34', '2026-05-08 02:22:34'),
(7, 'Ahad', '2026-05-08 02:22:42', '2026-05-08 02:22:42');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('9LCm5XGQtuKjq9kWqUZ58hhPDtme7TeofG1ipSZ0', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiejdoUDB5RHZHdUhtd2hlNzZGbWRmajZVN0JlR0NjRWgyaDhPNkNqbyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zY2hlZHVsZSI7czo1OiJyb3V0ZSI7czoxNDoic2NoZWR1bGUuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1780922378),
('LI3s1CUzPAwULcxTVCf68VKNGCaPGp7WENuBgQby', 8, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVkQybkpNZ1NBeXMyc0I3TFFYSlJlSXFnRVFxcDd6TEFYTEZyRDlpWiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9xdWV1ZSI7czo1OiJyb3V0ZSI7czo1OiJxdWV1ZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjg7fQ==', 1779288131),
('onPJDW317obwjdkuM659C9lPBxOpnkfdnOxPdmGg', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVmEwbjZycnFIZVZMY3R5RTVwNlg0TXJSZFZCSE9mSFhiU082VER0YSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zZXR0aW5nIjtzOjU6InJvdXRlIjtzOjEyOiJzZXR0aW5nLmVkaXQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1779304980);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `logo` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `name`, `alamat`, `email`, `phone`, `logo`, `created_at`, `updated_at`) VALUES
(1, 'Klinik Sehat Fulanah', 'Jl.Jatimakmur, Pondok Gede, Kota Bekasi', 'kliniksehatfulanah@gmail.com', '082145345345', '', '2026-05-20 16:07:28', '2026-05-20 14:06:28');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) DEFAULT NULL,
  `is_admin` int(11) DEFAULT NULL,
  `is_super_admin` int(11) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `is_admin`, `is_super_admin`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Mauludin', 'din@gmail.com', '2026-05-14 10:46:05', '$2y$12$Hnd8iZnVYIO3/tnMTMduGe1Ut3EJsUYd9L.ob9g4VHtnG3TTTcYgu', 'Is Super Admin', 0, 1, NULL, '2026-05-08 02:11:52', '2026-05-14 11:42:16'),
(9, 'Muh. Adam', 'adam@gmail.com', NULL, '$2y$12$imlbskhvN.uf6LHzwzCE..GYvToHYvVb7DE3/p7PSEw8Ycv.eOrqm', 'Is Admin', 1, 0, NULL, '2026-05-20 14:46:22', '2026-05-20 14:46:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `clinics`
--
ALTER TABLE `clinics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctors_clinic_id_foreign` (`clinic_id`),
  ADD KEY `doctors_schedule_id_foreign` (`schedule_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medical_records_patient_id_foreign` (`patient_id`),
  ADD KEY `medical_records_doctor_id_foreign` (`doctor_id`),
  ADD KEY `medical_records_medication_id_foreign` (`medication_id`);

--
-- Indexes for table `medications`
--
ALTER TABLE `medications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medications_type_id_foreign` (`type_id`);

--
-- Indexes for table `medication_types`
--
ALTER TABLE `medication_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patiens_doctor_id_foreign` (`doctor_id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `clinics`
--
ALTER TABLE `clinics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `medical_records`
--
ALTER TABLE `medical_records`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `medications`
--
ALTER TABLE `medications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `medication_types`
--
ALTER TABLE `medication_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_clinic_id_foreign` FOREIGN KEY (`clinic_id`) REFERENCES `clinics` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `doctors_schedule_id_foreign` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD CONSTRAINT `medical_records_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medical_records_medication_id_foreign` FOREIGN KEY (`medication_id`) REFERENCES `medications` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medical_records_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `medications`
--
ALTER TABLE `medications`
  ADD CONSTRAINT `medications_type_id_foreign` FOREIGN KEY (`type_id`) REFERENCES `medication_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patiens_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
