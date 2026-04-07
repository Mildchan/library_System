-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 25, 2025 at 06:53 PM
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
-- Database: `library_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `isbn` varchar(255) DEFAULT NULL,
  `author` varchar(255) DEFAULT NULL,
  `publisher` varchar(255) DEFAULT NULL,
  `year_published` int(11) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `language` varchar(255) NOT NULL DEFAULT 'th',
  `summary` text DEFAULT NULL,
  `cover_path` varchar(255) DEFAULT NULL,
  `total_copies` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `available_copies` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `location` varchar(255) DEFAULT NULL,
  `status` enum('available','borrowed','reserved','lost','damaged') NOT NULL DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `subtitle`, `isbn`, `author`, `publisher`, `year_published`, `category`, `language`, `summary`, `cover_path`, `total_copies`, `available_copies`, `location`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Database System', NULL, '9780262033848', 'Elmasri', NULL, 2020, 'IT', 'en', NULL, NULL, 5, 3, NULL, 'available', '2025-10-21 06:54:14', '2025-10-25 14:08:11'),
(2, 'Clean Code', NULL, '9791234567896', 'Robert C. Martin', NULL, 2010, 'IT', 'en', NULL, NULL, 3, 2, NULL, 'available', '2025-10-21 06:54:14', '2025-10-25 14:07:13'),
(3, 'The Pragmatic Programmer', NULL, '9780131103627', 'Andrew Hunt', NULL, 2019, 'IT', 'en', NULL, NULL, 4, 3, NULL, 'available', '2025-10-21 06:54:14', '2025-10-25 14:06:41'),
(4, 'Introduction to Algorithms', NULL, '9780306406157', 'CLRS', NULL, 2022, 'IT', 'en', NULL, NULL, 2, 0, NULL, 'available', '2025-10-21 06:54:14', '2025-10-25 15:08:21');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-admin@eaxample.com|127.0.0.1', 'i:1;', 1761167774),
('laravel-cache-admin@eaxample.com|127.0.0.1:timer', 'i:1761167774;', 1761167774),
('laravel-cache-student@gmail.com|127.0.0.1', 'i:1;', 1761390044),
('laravel-cache-student@gmail.com|127.0.0.1:timer', 'i:1761390044;', 1761390044);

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
-- Table structure for table `fines`
--

CREATE TABLE `fines` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `loan_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `status` enum('unpaid','paid') NOT NULL DEFAULT 'unpaid',
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `copy_no` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `borrowed_at` datetime NOT NULL,
  `due_at` datetime NOT NULL,
  `returned_at` datetime DEFAULT NULL,
  `status` enum('borrowed','returned','overdue') NOT NULL DEFAULT 'borrowed',
  `fine_amount` decimal(8,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loans`
--

INSERT INTO `loans` (`id`, `user_id`, `book_id`, `copy_no`, `borrowed_at`, `due_at`, `returned_at`, `status`, `fine_amount`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '2025-10-22 12:40:20', '2025-10-29 12:40:20', '2025-10-22 12:44:10', 'returned', 0.00, '2025-10-22 05:40:20', '2025-10-22 05:44:10'),
(2, 1, 2, 1, '2025-10-22 12:40:48', '2025-10-29 12:40:48', '2025-10-22 12:44:06', 'returned', 0.00, '2025-10-22 05:40:48', '2025-10-22 05:44:06'),
(3, 3, 1, 1, '2025-10-22 12:44:57', '2025-10-29 12:44:57', '2025-10-22 13:01:07', 'returned', 0.00, '2025-10-22 05:44:57', '2025-10-22 06:01:07'),
(4, 2, 1, 1, '2025-10-22 14:34:22', '2025-10-29 14:34:22', NULL, 'borrowed', 0.00, '2025-10-22 07:34:22', '2025-10-22 07:34:22'),
(5, 2, 2, 1, '2025-10-22 14:39:45', '2025-10-29 14:39:45', NULL, 'borrowed', 0.00, '2025-10-22 07:39:45', '2025-10-22 07:39:45'),
(6, 3, 1, 1, '2025-10-22 14:40:57', '2025-10-29 14:40:57', '2025-10-22 14:41:17', 'returned', 0.00, '2025-10-22 07:40:57', '2025-10-22 07:41:17'),
(7, 3, 4, 1, '2025-10-22 14:41:52', '2025-10-29 14:41:52', '2025-10-22 16:23:41', 'returned', 0.00, '2025-10-22 07:41:52', '2025-10-22 09:23:41'),
(8, 2, 4, 1, '2025-10-22 14:42:21', '2025-10-29 14:42:21', NULL, 'borrowed', 0.00, '2025-10-22 07:42:21', '2025-10-22 07:42:21'),
(9, 3, 1, 1, '2025-10-22 15:41:28', '2025-10-29 15:41:28', NULL, 'returned', 0.00, '2025-10-22 08:41:28', '2025-10-25 10:07:40'),
(10, 3, 3, 1, '2025-10-22 15:41:42', '2025-10-29 15:41:42', '2025-10-22 15:41:55', 'returned', 0.00, '2025-10-22 08:41:42', '2025-10-22 08:41:55'),
(11, 3, 3, 1, '2025-10-22 16:23:32', '2025-10-29 16:23:32', NULL, 'returned', 0.00, '2025-10-22 09:23:32', '2025-10-25 10:07:37'),
(13, 3, 4, 1, '2025-10-25 17:24:07', '2025-11-01 17:24:07', '2025-10-25 17:34:36', 'returned', 0.00, '2025-10-25 10:24:07', '2025-10-25 10:34:36'),
(14, 3, 3, 1, '2025-10-25 17:34:49', '2025-11-01 17:34:49', '2025-10-25 17:35:17', 'returned', 0.00, '2025-10-25 10:34:49', '2025-10-25 10:35:17'),
(15, 3, 3, 1, '2025-10-25 17:34:53', '2025-11-01 17:34:53', '2025-10-25 17:35:18', 'returned', 0.00, '2025-10-25 10:34:53', '2025-10-25 10:35:18'),
(16, 3, 4, 1, '2025-10-25 17:49:06', '2025-11-01 17:49:06', '2025-10-25 17:56:12', 'returned', 0.00, '2025-10-25 10:49:06', '2025-10-25 10:56:12'),
(17, 3, 4, 1, '2025-10-25 20:13:39', '2025-11-01 20:13:39', '2025-10-25 20:26:42', 'returned', 0.00, '2025-10-25 13:13:39', '2025-10-25 13:26:42'),
(18, 3, 4, 1, '2025-10-25 22:08:21', '2025-11-01 22:08:21', NULL, 'borrowed', 0.00, '2025-10-25 15:08:21', '2025-10-25 15:08:21');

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
(4, '2025_10_21_000100_create_books_table', 1),
(5, '2025_10_21_000200_create_loans_table', 1),
(6, '2025_10_21_000300_create_reservations_table', 1),
(7, '2025_10_21_000400_create_fines_table', 1),
(8, '2025_10_21_000500_create_payments_table', 1),
(9, '2025_10_21_000600_create_notifies_table', 1),
(10, '2025_10_21_133952_add_role_and_student_code_to_users_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifies`
--

CREATE TABLE `notifies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('librarian1@gmail.com', '$2y$12$36liOTvyT4xnnLVYbDz0YutqWjM8ti2RpItF6j2miHjJj4yItqSyO', '2025-10-25 16:51:51');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fine_id` bigint(20) UNSIGNED NOT NULL,
  `method` enum('qr','counter') NOT NULL DEFAULT 'counter',
  `ref_no` varchar(255) DEFAULT NULL,
  `slip_path` varchar(255) DEFAULT NULL,
  `status` enum('success','failed') DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `queue_no` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `status` enum('pending','ready','cancelled','completed') NOT NULL DEFAULT 'pending',
  `reserved_at` timestamp NULL DEFAULT NULL,
  `ready_at` timestamp NULL DEFAULT NULL,
  `expired_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `user_id`, `book_id`, `queue_no`, `status`, `reserved_at`, `ready_at`, `expired_at`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 1, 'cancelled', '2025-10-22 05:40:58', NULL, NULL, '2025-10-22 05:40:58', '2025-10-22 07:26:35'),
(2, 3, 2, 2, 'cancelled', '2025-10-22 07:03:40', NULL, NULL, '2025-10-22 07:03:40', '2025-10-22 07:40:39'),
(3, 1, 4, 1, 'cancelled', '2025-10-22 07:42:46', NULL, NULL, '2025-10-22 07:42:46', '2025-10-22 08:26:13'),
(4, 3, 4, 1, 'cancelled', '2025-10-25 10:24:18', NULL, NULL, '2025-10-25 10:24:18', '2025-10-25 10:53:14'),
(5, 3, 4, 1, 'cancelled', '2025-10-25 10:53:43', NULL, NULL, '2025-10-25 10:53:43', '2025-10-25 10:56:04'),
(6, 3, 4, 1, 'cancelled', '2025-10-25 13:13:43', '2025-10-25 14:48:53', '2025-10-28 14:48:53', '2025-10-25 13:13:43', '2025-10-25 15:07:57'),
(7, 3, 4, 1, 'cancelled', '2025-10-25 15:08:33', NULL, NULL, '2025-10-25 15:08:33', '2025-10-25 15:08:52'),
(8, 3, 4, 1, 'cancelled', '2025-10-25 15:11:58', NULL, NULL, '2025-10-25 15:11:58', '2025-10-25 15:12:01'),
(9, 3, 4, 1, 'cancelled', '2025-10-25 15:12:12', NULL, NULL, '2025-10-25 15:12:12', '2025-10-25 15:13:32'),
(10, 3, 4, 1, 'pending', '2025-10-25 15:18:12', NULL, NULL, '2025-10-25 15:18:12', '2025-10-25 15:18:12');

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
('EMHfyjm86BdYF6hef8PEx62jiX74q89Xn4GdwFqa', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoielRnTEczbW5IeGwxRHppZGFaOHhHUzhtUk5kWnFGeHZmc082TkdaaCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9saWJyYXJpYW4vZmluZXMiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo2O30=', 1761411186);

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
  `role` varchar(255) NOT NULL DEFAULT 'student',
  `student_code` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `student_code`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@example.com', NULL, '$2y$12$5czWEhTjMlkeQNw9clDPF.cTpHJfSSMLhJJohZk2ek0bEThcSbfEK', 'admin', NULL, '5KKqJwtbSx8HHwO0qTpAyiWbecqGus8CDFI1PxuTtqu9v2H5XAFOp7CI5TL1', '2025-10-21 06:54:14', '2025-10-21 06:54:14'),
(2, 'Librarian', 'librarian@example.com', NULL, '$2y$12$Bd0FpuSLpSZIi5noxVoFkex8d991b1qfDuXaQzpJf4DqLcg24mDV2', 'librarian', NULL, 'nZ35uHcuCIuAdYK4PNahczPcwTH1UYO35sQqw0tUL3V5GMGoan4litqbaNbM', '2025-10-21 06:54:14', '2025-10-21 06:54:14'),
(3, 'Student', 'student@example.com', NULL, '$2y$12$HVLbGezePMJ.lLlxNU2K3.Tv9QqThMApLnSIBeDzlkudrCPt3FIDm', 'student', '66000001', NULL, '2025-10-21 06:54:14', '2025-10-21 06:54:14'),
(6, 'Librarian1', 'librarian1@gmail.com', NULL, '$2y$12$AMCppPfMJb9Wv5guxNL4VuknSX9TKuoLxWk0rj68Ah6Zk/75n.qly', 'librarian', NULL, NULL, '2025-10-25 16:51:00', '2025-10-25 16:51:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `books_isbn_unique` (`isbn`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `fines`
--
ALTER TABLE `fines`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fines_user_id_foreign` (`user_id`),
  ADD KEY `fines_loan_id_foreign` (`loan_id`);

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
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loans_user_id_foreign` (`user_id`),
  ADD KEY `loans_book_id_foreign` (`book_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifies`
--
ALTER TABLE `notifies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifies_user_id_foreign` (`user_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_fine_id_foreign` (`fine_id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reservations_user_id_foreign` (`user_id`),
  ADD KEY `reservations_book_id_foreign` (`book_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fines`
--
ALTER TABLE `fines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `notifies`
--
ALTER TABLE `notifies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `fines`
--
ALTER TABLE `fines`
  ADD CONSTRAINT `fines_loan_id_foreign` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fines_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `loans_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `loans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifies`
--
ALTER TABLE `notifies`
  ADD CONSTRAINT `notifies_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_fine_id_foreign` FOREIGN KEY (`fine_id`) REFERENCES `fines` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
