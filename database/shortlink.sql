-- Struktur database + data DEMO (semua data palsu).
-- Login demo hanya untuk lokal. Ganti sebelum dipakai di server.

SET NAMES utf8mb4;

CREATE TABLE `admins` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE `clicks` (
  `id` int NOT NULL,
  `link_id` int NOT NULL,
  `country_code` char(2) DEFAULT NULL,
  `user_agent` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `clicked_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `links` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `original_url` text NOT NULL,
  `short_code` varchar(50) NOT NULL,
  `custom_title` varchar(100) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `clicks` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `master_affiliate` (
  `id` int NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT 'General',
  `affiliate_url` text NOT NULL,
  `total_clicks` int DEFAULT '0',
  `unique_visitors` int DEFAULT '0',
  `last_used_at` datetime DEFAULT NULL,
  `top_referrer` varchar(255) DEFAULT 'Direct',
  `top_device` varchar(50) DEFAULT 'Unknown',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE `users` (
  `id` int NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE IF NOT EXISTS `affiliate_clicks` (
  `id` int NOT NULL AUTO_INCREMENT,
  `affiliate_id` int NOT NULL,
  `device` varchar(50) NOT NULL,
  `clicked_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `links`
  ADD `product_name` varchar(150) DEFAULT NULL,
  ADD `product_url` text,
  ADD `product_note` varchar(200) DEFAULT NULL,
  ADD `product_image` text,
  ADD `product_shown` int NOT NULL DEFAULT 0,
  ADD `product_clicks` int NOT NULL DEFAULT 0;

CREATE TABLE `ci_sessions` (
  `id` varchar(128) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `timestamp` int unsigned NOT NULL DEFAULT 0,
  `data` blob NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ci_sessions_timestamp` (`timestamp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clicks`
--
ALTER TABLE `clicks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `link_id` (`link_id`);

--
-- Indexes for table `links`
--
ALTER TABLE `links`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `short_code` (`short_code`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `master_affiliate`
--
ALTER TABLE `master_affiliate`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `clicks`
--
ALTER TABLE `clicks`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `links`
--
ALTER TABLE `links`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `master_affiliate`
--
ALTER TABLE `master_affiliate`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `clicks`
--
ALTER TABLE `clicks`
  ADD CONSTRAINT `clicks_ibfk_1` FOREIGN KEY (`link_id`) REFERENCES `links` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `links`
--
ALTER TABLE `links`
  ADD CONSTRAINT `links_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

INSERT INTO `admins` (`id`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'admin', '$2y$10$1rFyc6ROLWmYeeeFXP9/mOtbuuoX4n2UCNRuolkma/cGaLvRjR2EG', 'Admin Demo');

INSERT INTO `users` (`id`, `nama_lengkap`, `username`, `email`, `password`) VALUES
(1, 'User Demo', 'demo', 'demo@example.com', '$2y$10$BEYsqgCcpwx/gaHPRdr1QeUeEBjd8svzBoNybTV4lBcvTPsf/9Z1q');

INSERT INTO `links` (`user_id`, `original_url`, `short_code`, `custom_title`, `status`) VALUES
(1, 'https://github.com/Rangers69/short-link', 'mygithub', 'Repo Project', 'aktif'),
(1, 'https://codeigniter.com/userguide3/', 'docs-ci', 'Dokumentasi CodeIgniter', 'aktif'),
(1, 'https://example.com', 'contoh', 'Link nonaktif', 'nonaktif');

INSERT INTO `master_affiliate` (`product_name`, `category`, `affiliate_url`) VALUES
('Rak Sabun Kamar Mandi', 'Rumah Tangga', 'https://shopee.co.id/'),
('Headset Bluetooth', 'Elektronik', 'https://shopee.co.id/');
