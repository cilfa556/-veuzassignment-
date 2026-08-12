-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Aug 12, 2026 at 09:36 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `veuzassignment`
--

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

DROP TABLE IF EXISTS `companies`;
CREATE TABLE IF NOT EXISTS `companies` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `annual_turnover` decimal(15,2) NOT NULL,
  `created_by` bigint UNSIGNED NOT NULL,
  `updated_by` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `companies_created_by_foreign` (`created_by`),
  KEY `companies_updated_by_foreign` (`updated_by`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `name`, `description`, `logo`, `contact_number`, `annual_turnover`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'MTech', 'Leading software development company specializing in web and mobile applications.', 'companies/1786526504_6a7c3b280afab.webp', '9876543210', 5000000.00, 1, 1, '2026-08-12 03:50:11', '2026-08-12 03:52:53'),
(2, 'TechSolutions India', 'Innovative technology solutions provider for businesses of all sizes.', 'companies/1786526514_6a7c3b3271a8d.webp', '8765432109', 2500000.00, 1, 1, '2026-08-12 03:50:11', '2026-08-12 03:51:54'),
(3, 'Digital Dreamworks', 'Creative digital agency delivering exceptional user experiences.', 'companies/1786526526_6a7c3b3e3baaa.webp', '7654321098', 3000000.00, 1, 1, '2026-08-12 03:50:11', '2026-08-12 03:52:06'),
(4, 'Innovative Minds', 'Cutting-edge software development firm with global clientele.', 'companies/1786526536_6a7c3b4837e51.webp', '6543210987', 15000000.00, 1, 1, '2026-08-12 03:50:11', '2026-08-12 03:52:16'),
(5, 'CodeCraft Studios', 'Professional coding and design studio for modern businesses.', 'companies/1786526546_6a7c3b52d58fe.webp', '9876543211', 4500000.00, 1, 1, '2026-08-12 03:50:11', '2026-08-12 03:52:26');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

DROP TABLE IF EXISTS `employees`;
CREATE TABLE IF NOT EXISTS `employees` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_id` bigint UNSIGNED NOT NULL,
  `mobile_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `join_date` date NOT NULL,
  `created_by` bigint UNSIGNED NOT NULL,
  `updated_by` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `employees_email_unique` (`email`),
  KEY `employees_company_id_foreign` (`company_id`),
  KEY `employees_created_by_foreign` (`created_by`),
  KEY `employees_updated_by_foreign` (`updated_by`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `name`, `email`, `company_id`, `mobile_number`, `image`, `join_date`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Arjun Kumar', 'arjun.kumar@veuz.com', 1, '9876543210', 'employees/1786526614_6a7c3b96b2ca0.webp', '2024-01-15', 1, 1, '2026-08-12 03:50:11', '2026-08-12 03:53:34'),
(2, 'Priya Sharma', 'priya.sharma@veuz.com', 1, '8765432109', 'employees/1786526624_6a7c3ba02df98.webp', '2024-02-01', 1, 1, '2026-08-12 03:50:11', '2026-08-12 03:53:44'),
(3, 'Amit Khanna', 'amit.khanna@veuz.com', 1, '7654321100', 'employees/1786526633_6a7c3ba939f65.webp', '2024-11-15', 1, 1, '2026-08-12 03:50:11', '2026-08-12 03:53:53'),
(4, 'Rahul Verma', 'rahul.verma@techsolutions.com', 2, '7654321098', 'employees/1786526642_6a7c3bb2b2dbc.webp', '2024-03-10', 1, 1, '2026-08-12 03:50:11', '2026-08-12 03:54:02'),
(5, 'Sneha Reddy', 'sneha.reddy@techsolutions.com', 2, '6543210987', 'employees/1786526651_6a7c3bbbb5243.webp', '2024-04-20', 1, 1, '2026-08-12 03:50:11', '2026-08-12 03:54:11'),
(6, 'Vikram Singh', 'vikram.singh@digitaldreamworks.com', 3, '9876543211', 'employees/1786526661_6a7c3bc56c4f5.webp', '2024-05-05', 1, 1, '2026-08-12 03:50:11', '2026-08-12 03:54:21'),
(7, 'Ananya Patel', 'ananya.patel@digitaldreamworks.com', 3, '8765432110', 'employees/1786526673_6a7c3bd17c537.webp', '2024-06-15', 1, 1, '2026-08-12 03:50:11', '2026-08-12 03:54:33'),
(8, 'Sara Khan', 'sara.khan@digitaldreamworks.com', 3, '6543210989', 'employees/1786526683_6a7c3bdb223c9.webp', '2024-12-01', 1, 1, '2026-08-12 03:50:11', '2026-08-12 03:54:43'),
(9, 'Karan Joshi', 'karan.joshi@innovativeminds.com', 4, '7654321099', 'employees/1786526692_6a7c3be46049c.webp', '2024-07-01', 1, 1, '2026-08-12 03:50:11', '2026-08-12 03:54:52'),
(10, 'Meera Nair', 'meera.nair@innovativeminds.com', 4, '6543210988', 'employees/1786526701_6a7c3bedda134.webp', '2024-08-12', 1, 1, '2026-08-12 03:50:11', '2026-08-12 03:55:01'),
(11, 'Ravi Desai', 'ravi.desai@codecraft.com', 5, '9876543212', 'employees/1786526713_6a7c3bf9b5e7d.webp', '2024-09-20', 1, 1, '2026-08-12 03:50:11', '2026-08-12 03:55:13'),
(12, 'Neha Gupta', 'neha.gupta@codecraft.com', 5, '8765432111', 'employees/1786526725_6a7c3c05b14ba.webp', '2024-10-01', 1, 1, '2026-08-12 03:50:11', '2026-08-12 03:55:25');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_08_11_141751_add_admin_fields_to_users_table', 1),
(6, '2026_08_12_030436_create_companies_table', 1),
(7, '2026_08_12_031752_create_employees_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `timezone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Asia/Kolkata',
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `timezone`, `is_admin`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@admin.com', NULL, '$2y$12$wr1sDlx2l2WbkJ9c13krzOtDwhEWBmw4gm/d.uEhwFVc3B4qKYQwe', NULL, 'Asia/Kolkata', 1, '2026-08-12 03:50:11', '2026-08-12 03:50:11');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
