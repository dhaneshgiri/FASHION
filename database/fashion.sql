-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2025 at 06:37 AM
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
-- Database: `fashion`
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

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-admin@gmai.com|127.0.0.1', 'i:1;', 1758692852),
('laravel-cache-admin@gmai.com|127.0.0.1:timer', 'i:1758692852;', 1758692852),
('laravel-cache-super@admin.com|127.0.0.1', 'i:1;', 1758881180),
('laravel-cache-super@admin.com|127.0.0.1:timer', 'i:1758881180;', 1758881180),
('laravel-cache-super@admin|127.0.0.1', 'i:3;', 1758713790),
('laravel-cache-super@admin|127.0.0.1:timer', 'i:1758713790;', 1758713790),
('laravel-cache-superadmin@example.com|127.0.0.1', 'i:1;', 1760253963),
('laravel-cache-superadmin@example.com|127.0.0.1:timer', 'i:1760253963;', 1760253963);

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
-- Table structure for table `institution`
--

CREATE TABLE `institution` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `institution_type` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `welcome_note` text DEFAULT NULL,
  `founder` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `college` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `show_website` tinyint(1) NOT NULL DEFAULT 1,
  `map` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `about_text` text DEFAULT NULL,
  `about_image` varchar(255) DEFAULT NULL,
  `principal_image` varchar(255) DEFAULT NULL,
  `leadership_message_type` varchar(255) DEFAULT NULL,
  `leadership_message` text DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `show_facebook` tinyint(1) NOT NULL DEFAULT 1,
  `instagram_url` varchar(255) DEFAULT NULL,
  `show_instagram` tinyint(1) NOT NULL DEFAULT 1,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `x_url` varchar(255) DEFAULT NULL,
  `show_x` tinyint(1) NOT NULL DEFAULT 1,
  `threads_url` varchar(255) DEFAULT NULL,
  `show_threads` tinyint(1) NOT NULL DEFAULT 1,
  `tiktok_url` varchar(255) DEFAULT NULL,
  `show_tiktok` tinyint(1) NOT NULL DEFAULT 1,
  `show_linkedin` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `institution`
--

INSERT INTO `institution` (`id`, `institution_type`, `name`, `slug`, `welcome_note`, `founder`, `address`, `phone`, `college`, `website`, `show_website`, `map`, `image`, `logo`, `about_text`, `about_image`, `principal_image`, `leadership_message_type`, `leadership_message`, `email`, `facebook_url`, `show_facebook`, `instagram_url`, `show_instagram`, `linkedin_url`, `x_url`, `show_x`, `threads_url`, `show_threads`, `tiktok_url`, `show_tiktok`, `show_linkedin`, `created_at`, `updated_at`) VALUES
(1, 'college', 'Namuna College of Fashion Technology', 'namuna-college-of-fashion-technology', 'Nepal’s renowned fashion design school offering cutting-edge curriculums and facilities for fashion business and creative specializations.', NULL, 'Hattiban/Lalitpur, Satdobato, Kathmandu', '9872536273', '1', 'https://www.namunacollege.np', 1, 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.123456789!2d85.3245!3d27.7172!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb198a307baabf%3A0x894b8a3e8b3c4d5e!2sHattiban%2FLalitpur%2C%20Satdobato%2C%20Kathmandu!5e0!3m2!1sen!2snp!4v1234567890123!5m2!1sen!2snp', '/storage/institutions/6KjXeHnDH0PVPWjgNIafRU4BAFPbWVHoQD4oXZAJ.jpg', '/storage/logos/DAE5kpBZ2m3DPIUQCClGe6Dw4CnPwGi4UvgfxLUz.png', 'Welcome to our prestigious Fashion College, where creativity meets excellence. For over two decades, we have been nurturing the next generation of fashion designers, stylists, and industry leaders. Our comprehensive programs combine traditional craftsmanship with cutting-edge technology, preparing students for successful careers in the dynamic world of fashion.', '/storage/about-images/hqqiXmt7BlNJkHgvzBMBch2MuM5ceCmosSovttAk.png', '/storage/principal-images/ynb2obFH8ZCN2wnmsXNCJRPDOIypTtIg77S1wPF1.png', 'principal', 'As the Principal of this esteemed institution, I am proud to welcome you to a place where fashion dreams become reality. Our commitment to excellence in education and industry partnerships ensures that every graduate leaves prepared to make their mark in the fashion world.', 'info@fashioncollege.edu', 'https://www.facebook.com/dhanesh.giri.461313/', 1, 'https://instagram.com/fashioncollege', 1, 'https://linkedin.com/company/fashioncollege', NULL, 1, NULL, 1, NULL, 1, 1, '2025-09-25 05:18:12', '2025-11-03 21:24:29'),
(2, 'college', 'IEC College of Art & Fashion', 'iec-college-of-art-fashion', 'Internationally benchmarked curricula with modern studios and job-oriented programs in fashion and interior design.', NULL, 'Minbhawan, near Mitrapark, Kathmandu', '9823456574', '0', 'https://www.fashioncollege.edu', 1, 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.234567890!2d85.3456!3d27.7283!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb1a2b4c5d6e7f%3A0x8a9b0c1d2e3f4g5h!2sMinbhawan%2C%20near%20Mitrapark%2C%20Kathmandu!5e0!3m2!1sen!2snp!4v1234567890124!5m2!1sen!2snp', '/storage/institutions/oJi291CC5hMfS6HyceQgQVYTSqk9GcYluKZCcBan.jpg', '/storage/logos/76doEOctBzxIBJXaOv6ReZTridKPgTFATC73QYBQ.png', 'Welcome to our prestigious Fashion College, where creativity meets excellence. For over two decades, we have been nurturing the next generation of fashion designers, stylists, and industry leaders. Our comprehensive programs combine traditional craftsmanship with cutting-edge technology, preparing students for successful careers in the dynamic world of fashion.', '/storage/about-images/0IL5cRyrTzUrO0R5YRo117zNZcDDZd78N1iBqLar.jpg', '/storage/principal-images/4j5GVaoPtGu1V87LOtukxd3SuUkq1ItyTqkVQjw4.jpg', 'director', 'As the Director of this esteemed institution, I am proud to welcome you to a place where fashion dreams become reality. Our commitment to excellence in education and industry partnerships ensures that every graduate leaves prepared to make their mark in the fashion world.', 'info@fashioncollege.edu', 'https://facebook.com/fashioncollege', 1, 'https://instagram.com/fashioncollege', 0, 'https://linkedin.com/company/fashioncollege', NULL, 1, NULL, 0, NULL, 0, 1, '2025-09-25 05:18:12', '2025-11-14 14:19:42'),
(3, 'college', 'WLC College Nepal', 'wlc-college-nepal', 'Comprehensive fashion education blending creativity, strategy, and entrepreneurship for future leaders. Programs combine traditional craftsmanship.', NULL, 'Bagmati, Kathmandu', '9841232728', '1', 'https://www.fashioncollege.edu', 1, 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.345678901!2d85.3567!3d27.7394!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb2b3c4d5e6f7g%3A0x9a0b1c2d3e4f5g6h!2sBagmati%2C%20Kathmandu!5e0!3m2!1sen!2snp!4v1234567890125!5m2!1sen!2snp', '/storage/institutions/z032UH8un5ZnAQSyyf5r02Mctr4cvWbxCT7tQfyC.jpg', '/storage/logos/pT8pBruFCkmYagJfJcRimBzmLgIVbGiwO7bXpZ2a.jpg', 'Welcome to our prestigious Fashion College, where creativity meets excellence. For over two decades, we have been nurturing the next generation of fashion designers, stylists, and industry leaders. Our comprehensive programs combine traditional craftsmanship with cutting-edge technology, preparing students for successful careers in the dynamic world of fashion.', '/storage/about-images/Z5U2iAz7lAK8q1xxLe5b9OpTHa6Q7PP9BsPViX9r.jpg', '/storage/principal-images/AcjAOpK3BA2uP7bi60IZlJvBy4tIaGQYvLrT65DV.jpg', 'principal', 'As the Principal of this esteemed institution, I am proud to welcome you to a place where fashion dreams become reality. Our commitment to excellence in education and industry partnerships ensures that every graduate leaves prepared to make their mark in the fashion world.', 'info@fashioncollege.edu', 'https://facebook.com/fashioncollege', 1, 'https://instagram.com/fashioncollege', 0, 'https://linkedin.com/company/fashioncollege', NULL, 1, NULL, 1, NULL, 0, 1, '2025-09-25 05:18:12', '2025-11-05 01:46:06'),
(4, 'academy', 'Fashion Institute of Nepal', 'fashion-institute-of-nepal', 'Professional training programs, short courses and workshops for aspiring designers and stylists.', NULL, 'Putalisadak, Kathmandu', '9852738292', '0', NULL, 1, 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.456789012!2d85.3678!3d27.7505!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb3c4d5e6f7g8h%3A0x0a1b2c3d4e5f6g7h!2sPutalisadak%2C%20Kathmandu!5e0!3m2!1sen!2snp!4v1234567890126!5m2!1sen!2snp', '/storage/institutions/gpl6FlvYYDCaKw2n0RzM3AwctH3ae2yvW4crrp7S.jpg', '/storage/logos/VKVj2pJMJwnEqM9nstuE8nNK2LAObnMvnfSTmgAt.webp', 'Welcome to our prestigious Fashion College, where creativity meets excellence. For over two decades, we have been nurturing the next generation of fashion designers, stylists, and industry leaders. Our comprehensive programs combine traditional craftsmanship with cutting-edge technology, preparing students for successful careers in the dynamic world of fashion.', '/storage/about-images/2jBbPuLkn93jklB4XKOQadATVvXeLyjcW6P5R6X4.jpg', '/storage/principal-images/1FvBd19U0PQVcWBRo4hiApaBLp7wcYOjadkhEP4P.jpg', 'principal', 'As the Principal of this esteemed institution, I am proud to welcome you to a place where fashion dreams become reality. Our commitment to excellence in education and industry partnerships ensures that every graduate leaves prepared to make their mark in the fashion world.', 'info@fashioncollege.edu', NULL, 1, NULL, 0, NULL, NULL, 1, NULL, 0, NULL, 0, 1, '2025-09-25 05:43:25', '2025-11-21 07:43:33'),
(5, 'academy', 'Kathmandu Fashion Academy', 'kathmandu-fashion-academy', 'Hands-on courses in pattern making, draping, and fashion illustration with industry mentors.', NULL, 'Thapathali, Kathmandu', '9872536273', '0', NULL, 1, 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.567890123!2d85.3789!3d27.7616!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb4d5e6f7g8h9i%3A0x1a2b3c4d5e6f7g8h!2sThapathali%2C%20Kathmandu!5e0!3m2!1sen!2snp!4v1234567890127!5m2!1sen!2snp', '/storage/institutions/qyRmUZulf7T5PLAnxOJDips5U4dN8pfjg2k99Lxf.jpg', NULL, 'Welcome to our prestigious Fashion College, where creativity meets excellence. For over two decades, we have been nurturing the next generation of fashion designers, stylists, and industry leaders. Our comprehensive programs combine traditional craftsmanship with cutting-edge technology, preparing students for successful careers in the dynamic world of fashion.', NULL, NULL, 'principal', 'As the Principal of this esteemed institution, I am proud to welcome you to a place where fashion dreams become reality. Our commitment to excellence in education and industry partnerships ensures that every graduate leaves prepared to make their mark in the fashion world.', 'info@fashioncollege.edu', NULL, 1, NULL, 1, NULL, NULL, 1, NULL, 1, NULL, 1, 1, '2025-09-25 05:43:25', '2025-11-10 05:55:41'),
(6, 'training_center', 'Nepal Textile & Apparel Center', 'nepal-textile-apparel-center', 'Technical skill development in textile production, quality, and merchandising.', NULL, 'Lalitpur, Nepal', NULL, '0', NULL, 1, 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.678901234!2d85.3900!3d27.7727!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb5e6f7g8h9i0j%3A0x2a3b4c5d6e7f8g9h!2sLalitpur%2C%20Nepal!5e0!3m2!1sen!2snp!4v1234567890128!5m2!1sen!2snp', '/images/institute.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 1, NULL, NULL, 1, NULL, 1, NULL, 1, 1, '2025-09-25 05:43:25', '2025-10-12 04:08:23');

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
(1, '2025_09_23_023652_create_users_table', 1),
(2, '2025_09_23_023710_create_institution_table', 1),
(3, '2025_09_23_023737_create_programs_table', 1),
(4, '2025_09_23_023749_create_testimonials_table', 1),
(5, '2025_09_23_023810_create_social_media_masters_table', 1),
(6, '2025_09_23_023826_create_social_media_table', 1),
(7, '2025_09_24_022335_create_cache_table', 1),
(8, '2025_09_26_025152_add_image_to_institution_table', 2),
(10, '2025_10_11_131909_add_image_to_testimonials_table', 3),
(11, '2025_10_11_133610_add_slug_to_institution_table', 4),
(12, '2025_10_26_024529_add_program_details_to_programs_table', 4),
(13, '2025_10_26_024536_add_admin_fields_to_institution_table', 4),
(14, '2025_10_26_132837_add_principal_image_to_institution_table', 5),
(15, '2025_11_04_025603_add_social_media_visibility_to_institution_table', 6),
(16, '2025_11_04_030705_add_x_threads_tiktok_to_institution_table', 7);

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `institution_id` bigint(20) UNSIGNED NOT NULL,
  `program_name` varchar(255) NOT NULL,
  `program_detail` text DEFAULT NULL,
  `duration` varchar(255) DEFAULT NULL,
  `investment` varchar(255) DEFAULT NULL,
  `annual_fee` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `programs`
--

INSERT INTO `programs` (`id`, `institution_id`, `program_name`, `program_detail`, `duration`, `investment`, `annual_fee`, `created_at`, `updated_at`) VALUES
(1, 1, 'Bachelor in Fashion Design', 'Comprehensive 4-year program covering fashion design principles, pattern making, textile science, and industry practices.', '2 Years', '$15,000', '$7,500', '2025-10-11 06:53:40', '2025-10-26 07:36:29'),
(2, 1, 'Diploma in Fashion Design', '2-year intensive program focusing on practical skills in fashion design, garment construction, and styling.', '2 Years', '$15,000', '$7,500', '2025-10-11 06:53:40', '2025-10-26 07:36:29'),
(3, 1, 'Certificate in Textile Design', '6-month specialized course in textile design, fabric manipulation, and surface decoration techniques.', '2 Years', '$15,000', '$7,500', '2025-10-11 06:53:40', '2025-10-26 07:36:29'),
(4, 1, 'Master in Fashion Technology', 'Advanced 2-year program covering fashion technology, sustainable fashion, and digital design tools.', '2 Years', '$15,000', '$7,500', '2025-10-11 06:53:40', '2025-10-26 07:36:29'),
(5, 1, 'Fashion Styling & Merchandising', '1-year program focusing on fashion styling, visual merchandising, and retail management.', '2 Years', '$15,000', '$7,500', '2025-10-11 06:53:40', '2025-10-26 07:36:29'),
(6, 2, 'Bachelor in Fashion Design', 'Comprehensive 4-year program covering fashion design principles, pattern making, textile science, and industry practices.', '2 Years', '$15,000', '$7,500', '2025-10-11 06:53:40', '2025-10-25 21:43:40'),
(7, 2, 'Diploma in Fashion Design', '2-year intensive program focusing on practical skills in fashion design, garment construction, and styling.', '2 Years', '$15,000', '$7,500', '2025-10-11 06:53:40', '2025-10-25 21:43:40'),
(8, 2, 'Certificate in Textile Design', '6-month specialized course in textile design, fabric manipulation, and surface decoration techniques.', '2 Years', '$15,000', '$7,500', '2025-10-11 06:53:40', '2025-10-25 21:43:40'),
(9, 2, 'Master in Fashion Technology', 'Advanced 2-year program covering fashion technology, sustainable fashion, and digital design tools.', '2 Years', '$15,000', '$7,500', '2025-10-11 06:53:40', '2025-10-25 21:43:40'),
(11, 3, 'Bachelor in Fashion Design', 'Comprehensive 4-year program covering fashion design principles, pattern making, textile science, and industry practices.', '2 Years', '$15,000', '$7,500', '2025-10-11 06:53:40', '2025-10-28 01:07:23'),
(12, 3, 'Diploma in Fashion Design', '2-year intensive program focusing on practical skills in fashion design, garment construction, and styling.', '2 Years', '$15,000', '$7,500', '2025-10-11 06:53:40', '2025-10-28 01:07:23'),
(16, 4, 'Bachelor in Fashion Design', 'Comprehensive 4-year program covering fashion design principles, pattern making, textile science, and industry practices.', '2 Years', '$15,000', '$7,500', '2025-10-11 06:53:40', '2025-11-04 20:46:56'),
(17, 4, 'Diploma in Fashion Design', '2-year intensive program focusing on practical skills in fashion design, garment construction, and styling.', '2 Years', '$15,000', '$7,500', '2025-10-11 06:53:40', '2025-11-04 20:46:56'),
(18, 4, 'Certificate in Textile Design', '6-month specialized course in textile design, fabric manipulation, and surface decoration techniques.', '2 Years', '$15,000', '$7,500', '2025-10-11 06:53:40', '2025-11-04 20:46:56'),
(19, 4, 'Master in Fashion Technology', 'Advanced 2-year program covering fashion technology, sustainable fashion, and digital design tools.', '2 Years', '$15,000', '$7,500', '2025-10-11 06:53:40', '2025-11-04 20:46:56'),
(20, 4, 'Fashion Styling & Merchandising', '1-year program focusing on fashion styling, visual merchandising, and retail management.', '2 Years', '$15,000', '$7,500', '2025-10-11 06:53:40', '2025-11-04 20:46:56'),
(21, 5, 'Bachelor in Fashion Design', 'Comprehensive 4-year program covering fashion design principles, pattern making, textile science, and industry practices.', '2 Years', NULL, '$7,500', '2025-10-11 06:53:40', '2025-11-10 05:54:29'),
(22, 5, 'Diploma in Fashion Design', '2-year intensive program focusing on practical skills in fashion design, garment construction, and styling.', '2 Years', NULL, '$7,500', '2025-10-11 06:53:40', '2025-11-10 05:54:29'),
(23, 5, 'Certificate in Textile Design', '6-month specialized course in textile design, fabric manipulation, and surface decoration techniques.', '2 Years', NULL, '$7,500', '2025-10-11 06:53:40', '2025-11-10 05:54:29'),
(24, 5, 'Master in Fashion Technology', 'Advanced 2-year program covering fashion technology, sustainable fashion, and digital design tools.', '2 Years', NULL, '$7,500', '2025-10-11 06:53:40', '2025-11-10 05:54:29'),
(25, 5, 'Fashion Styling & Merchandising', '1-year program focusing on fashion styling, visual merchandising, and retail management.', '2 Years', NULL, '$7,500', '2025-10-11 06:53:40', '2025-11-10 05:54:29'),
(26, 6, 'Bachelor in Fashion Design', 'Comprehensive 4-year program covering fashion design principles, pattern making, textile science, and industry practices.', NULL, NULL, NULL, '2025-10-11 06:53:40', '2025-10-11 06:53:40'),
(27, 6, 'Diploma in Fashion Design', '2-year intensive program focusing on practical skills in fashion design, garment construction, and styling.', NULL, NULL, NULL, '2025-10-11 06:53:40', '2025-10-11 06:53:40'),
(28, 6, 'Certificate in Textile Design', '6-month specialized course in textile design, fabric manipulation, and surface decoration techniques.', NULL, NULL, NULL, '2025-10-11 06:53:40', '2025-10-11 06:53:40'),
(29, 6, 'Master in Fashion Technology', 'Advanced 2-year program covering fashion technology, sustainable fashion, and digital design tools.', NULL, NULL, NULL, '2025-10-11 06:53:40', '2025-10-11 06:53:40'),
(30, 6, 'Fashion Styling & Merchandising', '1-year program focusing on fashion styling, visual merchandising, and retail management.', NULL, NULL, NULL, '2025-10-11 06:53:40', '2025-10-11 06:53:40'),
(31, 1, 'Bachelor in Fashion Design', 'Comprehensive 4-year program covering fashion design principles, pattern making, textile science, and industry practices.', '2 Years', '$15,000', '$7,500', '2025-10-31 05:46:00', '2025-10-31 05:56:25'),
(32, 1, 'Diploma in Fashion Design', '2-year intensive program focusing on practical skills in fashion design, garment construction, and styling.', '2 Years', '$15,000', '$7,500', '2025-10-31 05:46:00', '2025-10-31 05:56:25'),
(33, 1, 'Certificate in Textile Design', '6-month specialized course in textile design, fabric manipulation, and surface decoration techniques.', '2 Years', '$15,000', '$7,500', '2025-10-31 05:46:00', '2025-10-31 05:56:25'),
(34, 1, 'Master in Fashion Technology', 'Advanced 2-year program covering fashion technology, sustainable fashion, and digital design tools.', '2 Years', '$15,000', '$7,500', '2025-10-31 05:46:00', '2025-10-31 05:56:25'),
(35, 1, 'Fashion Styling & Merchandising', '1-year program focusing on fashion styling, visual merchandising, and retail management.', '2 Years', '$15,000', '$7,500', '2025-10-31 05:46:00', '2025-10-31 05:56:25'),
(36, 2, 'Bachelor in Fashion Design', 'Comprehensive 4-year program covering fashion design principles, pattern making, textile science, and industry practices.', '2 Years', '$15,000', '$7,500', '2025-10-31 05:46:00', '2025-11-04 20:42:45'),
(40, 2, 'Fashion Styling & Merchandising', '1-year program focusing on fashion styling, visual merchandising, and retail management.', '2 Years', '$15,000', '$7,500', '2025-10-31 05:46:00', '2025-11-04 20:42:45'),
(41, 3, 'Bachelor in Fashion Design', 'Comprehensive 4-year program covering fashion design principles, pattern making, textile science, and industry practices.', '2 Years', '$15,000', '$7,500', '2025-10-31 05:46:00', '2025-11-04 02:18:13'),
(42, 3, 'Diploma in Fashion Design', '2-year intensive program focusing on practical skills in fashion design, garment construction, and styling.', '2 Years', '$15,000', '$7,500', '2025-10-31 05:46:00', '2025-11-04 02:18:13'),
(46, 4, 'Bachelor in Fashion Design', 'Comprehensive 4-year program covering fashion design principles, pattern making, textile science, and industry practices.', '2 Years', '$15,000', '$7,500', '2025-10-31 05:46:00', '2025-11-04 20:46:56'),
(47, 4, 'Diploma in Fashion Design', '2-year intensive program focusing on practical skills in fashion design, garment construction, and styling.', '2 Years', '$15,000', '$7,500', '2025-10-31 05:46:00', '2025-11-04 20:46:56'),
(49, 4, 'Master in Fashion Technology', 'Advanced 2-year program covering fashion technology, sustainable fashion, and digital design tools.', '2 Years', '$15,000', '$7,500', '2025-10-31 05:46:00', '2025-11-04 20:46:56'),
(51, 5, 'Bachelor in Fashion Design', 'Comprehensive 4-year program covering fashion design principles, pattern making, textile science, and industry practices.', '2 Years', NULL, '$7,500', '2025-10-31 05:46:00', '2025-11-10 05:54:29'),
(52, 5, 'Diploma in Fashion Design', '2-year intensive program focusing on practical skills in fashion design, garment construction, and styling.', '2 Years', NULL, '$7,500', '2025-10-31 05:46:00', '2025-11-10 05:54:29'),
(53, 5, 'Certificate in Textile Design', '6-month specialized course in textile design, fabric manipulation, and surface decoration techniques.', '2 Years', NULL, '$7,500', '2025-10-31 05:46:00', '2025-11-10 05:54:29'),
(54, 5, 'Master in Fashion Technology', 'Advanced 2-year program covering fashion technology, sustainable fashion, and digital design tools.', '2 Years', NULL, '$7,500', '2025-10-31 05:46:00', '2025-11-10 05:54:29'),
(55, 5, 'Fashion Styling & Merchandising', '1-year program focusing on fashion styling, visual merchandising, and retail management.', '2 Years', NULL, '$7,500', '2025-10-31 05:46:00', '2025-11-10 05:54:29'),
(56, 6, 'Bachelor in Fashion Design', 'Comprehensive 4-year program covering fashion design principles, pattern making, textile science, and industry practices.', NULL, NULL, NULL, '2025-10-31 05:46:00', '2025-10-31 05:46:00'),
(57, 6, 'Diploma in Fashion Design', '2-year intensive program focusing on practical skills in fashion design, garment construction, and styling.', NULL, NULL, NULL, '2025-10-31 05:46:00', '2025-10-31 05:46:00'),
(58, 6, 'Certificate in Textile Design', '6-month specialized course in textile design, fabric manipulation, and surface decoration techniques.', NULL, NULL, NULL, '2025-10-31 05:46:00', '2025-10-31 05:46:00'),
(59, 6, 'Master in Fashion Technology', 'Advanced 2-year program covering fashion technology, sustainable fashion, and digital design tools.', NULL, NULL, NULL, '2025-10-31 05:46:00', '2025-10-31 05:46:00'),
(60, 6, 'Fashion Styling & Merchandising', '1-year program focusing on fashion styling, visual merchandising, and retail management.', NULL, NULL, NULL, '2025-10-31 05:46:00', '2025-10-31 05:46:00');

-- --------------------------------------------------------

--
-- Table structure for table `social_media_masters`
--

CREATE TABLE `social_media_masters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `social_media_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `social_media_table`
--

CREATE TABLE `social_media_table` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `institution_id` bigint(20) UNSIGNED NOT NULL,
  `social_media_name_id` bigint(20) UNSIGNED NOT NULL,
  `social_media_link` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `institution_id` bigint(20) UNSIGNED NOT NULL,
  `testimonial_by` varchar(255) NOT NULL,
  `testimonial` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `institution_id`, `testimonial_by`, `testimonial`, `image`, `created_at`, `updated_at`) VALUES
(1, 1, 'Sarah Maharjan', 'The fashion design program here transformed my creative vision into professional skills. The faculty is exceptional and the hands-on approach really prepared me for the industry.', 'testimonials/FmT3MQO2ICz0twDbpeiDYQ6tXEqNVtiRpMm6pQKy.jpg', '2025-10-11 07:15:42', '2025-10-26 07:30:24'),
(2, 1, 'Kiran Bhatta', 'Outstanding curriculum and state-of-the-art facilities. I learned everything from basic sketching to advanced pattern making. Highly recommend this institution!', 'testimonials/Wy8js45cZARb9hwVzlJMkLYbirvlF7wkffwIpy6U.jpg', '2025-10-11 07:15:42', '2025-10-26 07:28:56'),
(4, 2, 'Sarah Maharjan', 'The fashion design program here transformed my creative vision into professional skills. The faculty is exceptional and the hands-on approach really prepared me for the industry.', NULL, '2025-10-11 07:15:42', '2025-10-11 07:15:42'),
(5, 2, 'Kiran Bhatta', 'Outstanding curriculum and state-of-the-art facilities. I learned everything from basic sketching to advanced pattern making. Highly recommend this institution!', NULL, '2025-10-11 07:15:42', '2025-10-11 07:15:42'),
(6, 2, 'Hari Khadka', 'The internship opportunities and industry connections provided here are invaluable. I landed my dream job right after graduation!', NULL, '2025-10-11 07:15:42', '2025-10-11 07:15:42'),
(7, 3, 'Sarah Maharjan', 'The fashion design program here transformed my creative vision into professional skills. The faculty is exceptional and the hands-on approach really prepared me for the industry.', NULL, '2025-10-11 07:15:42', '2025-10-11 07:15:42'),
(8, 3, 'Kiran Bhatta', 'Outstanding curriculum and state-of-the-art facilities. I learned everything from basic sketching to advanced pattern making. Highly recommend this institution!', NULL, '2025-10-11 07:15:42', '2025-10-11 07:15:42'),
(9, 3, 'Hari Khadka', 'The internship opportunities and industry connections provided here are invaluable. I landed my dream job right after graduation!', NULL, '2025-10-11 07:15:42', '2025-10-11 07:15:42'),
(10, 4, 'Sarah Maharjan', 'The fashion design program here transformed my creative vision into professional skills. The faculty is exceptional and the hands-on approach really prepared me for the industry.', NULL, '2025-10-11 07:15:42', '2025-10-11 07:15:42'),
(11, 4, 'Kiran Bhatta', 'Outstanding curriculum and state-of-the-art facilities. I learned everything from basic sketching to advanced pattern making. Highly recommend this institution!', NULL, '2025-10-11 07:15:42', '2025-10-11 07:15:42'),
(12, 4, 'Hari Khadka', 'The internship opportunities and industry connections provided here are invaluable. I landed my dream job right after graduation!', NULL, '2025-10-11 07:15:42', '2025-10-11 07:15:42'),
(13, 5, 'Sarah Maharjan', 'The fashion design program here transformed my creative vision into professional skills. The faculty is exceptional and the hands-on approach really prepared me for the industry.', NULL, '2025-10-11 07:15:42', '2025-10-11 07:15:42'),
(14, 5, 'Kiran Bhatta', 'Outstanding curriculum and state-of-the-art facilities. I learned everything from basic sketching to advanced pattern making. Highly recommend this institution!', NULL, '2025-10-11 07:15:42', '2025-10-11 07:15:42'),
(15, 5, 'Hari Khadka', 'The internship opportunities and industry connections provided here are invaluable. I landed my dream job right after graduation!', NULL, '2025-10-11 07:15:42', '2025-10-11 07:15:42'),
(16, 6, 'Sarah Maharjan', 'The fashion design program here transformed my creative vision into professional skills. The faculty is exceptional and the hands-on approach really prepared me for the industry.', NULL, '2025-10-11 07:15:42', '2025-10-11 07:15:42'),
(17, 6, 'Kiran Bhatta', 'Outstanding curriculum and state-of-the-art facilities. I learned everything from basic sketching to advanced pattern making. Highly recommend this institution!', NULL, '2025-10-11 07:15:42', '2025-10-11 07:15:42'),
(18, 6, 'Hari Khadka', 'The internship opportunities and industry connections provided here are invaluable. I landed my dream job right after graduation!', NULL, '2025-10-11 07:15:42', '2025-10-11 07:15:42'),
(19, 1, 'Sargam Simkhada', 'The internship opportunities and industry connections provided here are invaluable. I landed my dream job right after graduation!\"', 'testimonials/XvMmjJEUKp3IYId5TJV5J3gDzTNRCj54hh4s2oMI.jpg', '2025-10-26 07:24:50', '2025-10-26 07:26:57');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','institution_admin') NOT NULL DEFAULT 'institution_admin',
  `institution_id` bigint(20) UNSIGNED DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `institution_id`, `remember_token`, `created_at`, `updated_at`) VALUES
(4, 'Super Admin', 'superadmin@example.com', '$2y$12$mQvZE2vZamQJb2DYgMJm8.AolamfpJdMwxvNCRFvP93UBP27KvTuC', 'super_admin', NULL, NULL, '2025-09-25 21:00:32', '2025-10-31 05:45:58'),
(11, 'Namuna College of Fashion Technology Admin', 'namuna.admin@namuna.edu.np', '$2y$12$DK7jV9AtCPxobLkcE6eaguNWlDy7hDPFKc6SiOkleLcVLfSIibzIy', 'institution_admin', 1, '3o4mztWvQNJCY5sEpFJR77z5JgrT2U8fBY4UpveBSMyweiC21KIz45aVa1t7', '2025-09-25 21:07:17', '2025-10-31 05:45:58'),
(12, 'IEC College of Art & Fashion Admin', 'iec.admin@iec.edu.np', '$2y$12$bIdKV2hDC2PIid0zv.CPYO34Wb6mdH5uliZ4mPbQsRUDV7y3IdpjW', 'institution_admin', 2, 'bkcCJHdMuBpHKHtRWLqeE4UbmuIQXQU6mzNUUGgJFJAIhzbdCwySi92sSGSj', '2025-09-25 21:07:17', '2025-10-31 05:45:59'),
(13, 'WLC College Nepal Admin', 'wlc.admin@wlc.edu.np', '$2y$12$vmbTIVgKJ/dpWImv8I9kfO2V5Q359zCo47pRTey2B0K7Wq70PGDuC', 'institution_admin', 3, NULL, '2025-09-25 21:07:17', '2025-10-31 05:45:59'),
(14, 'Fashion Institute of Nepal Admin', 'fin.admin@fin.edu.np', '$2y$12$WhbG0aWW7um460ONxapweOg4cz7z3ZedFNnUX1n9IMGjqvIaJr.kO', 'institution_admin', 4, NULL, '2025-09-25 21:07:18', '2025-10-31 05:45:59'),
(15, 'Kathmandu Fashion Academy Admin', 'kfa.admin@kfa.edu.np', '$2y$12$sTCBpJ38ZwZUQTdYhFehAOljjbxOrEapPJ86nJbpeN/8fjMvsQBIC', 'institution_admin', 5, NULL, '2025-09-25 21:07:18', '2025-10-31 05:46:00'),
(16, 'Nepal Textile & Apparel Center Admin', 'ntac.admin@ntac.edu.np', '$2y$12$u1yOWh0kqOLTM/4357bRGuHGa01Y9zX4.MONhKdbQ9pkQTS0FyJhC', 'institution_admin', 6, NULL, '2025-09-25 21:07:18', '2025-10-31 05:46:00'),
(28, 'Fashion Institute', 'phyegan797@gmail.com', '$2y$12$Bxp7ls883q633PBI3N4Ip.jWvDfwthnbvqnxfvg0LSM.bA69ab.dK', 'institution_admin', 11, NULL, '2025-12-06 21:25:07', '2025-12-06 21:25:07');

--
-- Indexes for dumped tables
--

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
-- Indexes for table `institution`
--
ALTER TABLE `institution`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `programs_institution_id_foreign` (`institution_id`);

--
-- Indexes for table `social_media_masters`
--
ALTER TABLE `social_media_masters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `social_media_table`
--
ALTER TABLE `social_media_table`
  ADD PRIMARY KEY (`id`),
  ADD KEY `social_media_table_institution_id_foreign` (`institution_id`),
  ADD KEY `social_media_table_social_media_name_id_foreign` (`social_media_name_id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `testimonials_institution_id_foreign` (`institution_id`);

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
-- AUTO_INCREMENT for table `institution`
--
ALTER TABLE `institution`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `social_media_masters`
--
ALTER TABLE `social_media_masters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `social_media_table`
--
ALTER TABLE `social_media_table`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `programs`
--
ALTER TABLE `programs`
  ADD CONSTRAINT `programs_institution_id_foreign` FOREIGN KEY (`institution_id`) REFERENCES `institution` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `social_media_table`
--
ALTER TABLE `social_media_table`
  ADD CONSTRAINT `social_media_table_institution_id_foreign` FOREIGN KEY (`institution_id`) REFERENCES `institution` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `social_media_table_social_media_name_id_foreign` FOREIGN KEY (`social_media_name_id`) REFERENCES `social_media_masters` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD CONSTRAINT `testimonials_institution_id_foreign` FOREIGN KEY (`institution_id`) REFERENCES `institution` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
