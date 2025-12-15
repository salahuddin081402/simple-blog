-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2025 at 01:58 PM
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
-- Database: `simple-blog`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Laravel', 'laravel', 'Articles about Laravel framework, tips, and best practices.', 'https://images.pexels.com/photos/2706379/pexels-photo-2706379.jpeg?auto=compress&cs=tinysrgb&w=800', '2025-12-15 06:42:24', '2025-12-15 06:42:24'),
(2, 'PHP', 'php', 'General PHP programming tutorials and deep dives.', 'https://images.pexels.com/photos/270404/pexels-photo-270404.jpeg?auto=compress&cs=tinysrgb&w=800', '2025-12-15 06:42:24', '2025-12-15 06:42:24'),
(3, 'Web Development', 'web-development', 'Frontend, backend, and full-stack web development topics.', 'https://images.pexels.com/photos/1181671/pexels-photo-1181671.jpeg?auto=compress&cs=tinysrgb&w=800', '2025-12-15 06:42:24', '2025-12-15 06:42:24'),
(4, 'DevOps', 'devops', 'Deployment, automation, CI/CD pipelines, and monitoring.', 'https://images.pexels.com/photos/3861964/pexels-photo-3861964.jpeg?auto=compress&cs=tinysrgb&w=800', '2025-12-15 06:42:24', '2025-12-15 06:42:24');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `content` longtext NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `slug`, `category_id`, `user_id`, `content`, `status`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 'Laravel Insights #1', 'laravel-insights-1', 1, 1, 'This is a demo article #1 in the Laravel category.\n\nReplace this with real content later. Right now it exists so you can test:\n- Landing page featured post\n- Category-wise listing\n- Blog detail page\n\nLorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus euismod nisl at odio tristique, at dapibus risus porttitor.', 'published', '2025-12-11 06:42:24', '2025-12-15 06:42:24', '2025-12-15 06:42:24'),
(2, 'Laravel Insights #2', 'laravel-insights-2', 1, 1, 'This is a demo article #2 in the Laravel category.\n\nReplace this with real content later. Right now it exists so you can test:\n- Landing page featured post\n- Category-wise listing\n- Blog detail page\n\nLorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus euismod nisl at odio tristique, at dapibus risus porttitor.', 'published', '2025-12-11 06:42:24', '2025-12-15 06:42:24', '2025-12-15 06:42:24'),
(3, 'Laravel Insights #3', 'laravel-insights-3', 1, 1, 'This is a demo article #3 in the Laravel category.\n\nReplace this with real content later. Right now it exists so you can test:\n- Landing page featured post\n- Category-wise listing\n- Blog detail page\n\nLorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus euismod nisl at odio tristique, at dapibus risus porttitor.', 'published', '2025-12-05 06:42:24', '2025-12-15 06:42:24', '2025-12-15 06:42:24'),
(4, 'PHP Insights #1', 'php-insights-1', 2, 1, 'This is a demo article #1 in the PHP category.\n\nReplace this with real content later. Right now it exists so you can test:\n- Landing page featured post\n- Category-wise listing\n- Blog detail page\n\nLorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus euismod nisl at odio tristique, at dapibus risus porttitor.', 'published', '2025-12-09 06:42:24', '2025-12-15 06:42:24', '2025-12-15 06:42:24'),
(5, 'PHP Insights #2', 'php-insights-2', 2, 1, 'This is a demo article #2 in the PHP category.\n\nReplace this with real content later. Right now it exists so you can test:\n- Landing page featured post\n- Category-wise listing\n- Blog detail page\n\nLorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus euismod nisl at odio tristique, at dapibus risus porttitor.', 'published', '2025-12-07 06:42:24', '2025-12-15 06:42:24', '2025-12-15 06:42:24'),
(6, 'PHP Insights #3', 'php-insights-3', 2, 1, 'This is a demo article #3 in the PHP category.\n\nReplace this with real content later. Right now it exists so you can test:\n- Landing page featured post\n- Category-wise listing\n- Blog detail page\n\nLorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus euismod nisl at odio tristique, at dapibus risus porttitor.', 'published', '2025-12-07 06:42:24', '2025-12-15 06:42:24', '2025-12-15 06:42:24'),
(7, 'Web Development Insights #1', 'web-development-insights-1', 3, 1, 'This is a demo article #1 in the Web Development category.\n\nReplace this with real content later. Right now it exists so you can test:\n- Landing page featured post\n- Category-wise listing\n- Blog detail page\n\nLorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus euismod nisl at odio tristique, at dapibus risus porttitor.', 'published', '2025-12-11 06:42:24', '2025-12-15 06:42:24', '2025-12-15 06:42:24'),
(8, 'Web Development Insights #2', 'web-development-insights-2', 3, 1, 'This is a demo article #2 in the Web Development category.\n\nReplace this with real content later. Right now it exists so you can test:\n- Landing page featured post\n- Category-wise listing\n- Blog detail page\n\nLorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus euismod nisl at odio tristique, at dapibus risus porttitor.', 'published', '2025-12-11 06:42:24', '2025-12-15 06:42:24', '2025-12-15 06:42:24'),
(9, 'Web Development Insights #3', 'web-development-insights-3', 3, 1, 'This is a demo article #3 in the Web Development category.\n\nReplace this with real content later. Right now it exists so you can test:\n- Landing page featured post\n- Category-wise listing\n- Blog detail page\n\nLorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus euismod nisl at odio tristique, at dapibus risus porttitor.', 'published', '2025-12-06 06:42:24', '2025-12-15 06:42:24', '2025-12-15 06:42:24'),
(10, 'DevOps Insights #1', 'devops-insights-1', 4, 1, 'This is a demo article #1 in the DevOps category.\n\nReplace this with real content later. Right now it exists so you can test:\n- Landing page featured post\n- Category-wise listing\n- Blog detail page\n\nLorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus euismod nisl at odio tristique, at dapibus risus porttitor.', 'published', '2025-12-07 06:42:24', '2025-12-15 06:42:24', '2025-12-15 06:42:24'),
(11, 'DevOps Insights #2', 'devops-insights-2', 4, 1, 'This is a demo article #2 in the DevOps category.\n\nReplace this with real content later. Right now it exists so you can test:\n- Landing page featured post\n- Category-wise listing\n- Blog detail page\n\nLorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus euismod nisl at odio tristique, at dapibus risus porttitor.', 'published', '2025-12-15 06:42:24', '2025-12-15 06:42:24', '2025-12-15 06:42:24'),
(12, 'DevOps Insights #3', 'devops-insights-3', 4, 1, 'This is a demo article #3 in the DevOps category.\n\nReplace this with real content later. Right now it exists so you can test:\n- Landing page featured post\n- Category-wise listing\n- Blog detail page\n\nLorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus euismod nisl at odio tristique, at dapibus risus porttitor.', 'published', '2025-12-05 06:42:24', '2025-12-15 06:42:24', '2025-12-15 06:42:24');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `is_admin`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@example.com', 1, NULL, '$2y$12$ynmf24gvHJrILt8HVaqm1.Ii.eSUgx7q8ybx62pl1RZxEoYaf8OBy', NULL, '2025-12-15 06:42:24', '2025-12-15 06:42:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `posts_slug_unique` (`slug`),
  ADD KEY `posts_category_id_foreign` (`category_id`),
  ADD KEY `posts_user_id_foreign` (`user_id`);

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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `posts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
