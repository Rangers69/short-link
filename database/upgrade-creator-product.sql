-- Untuk database yang sudah ada. Jalankan SEKALI saja.
ALTER TABLE `links`
  ADD `product_name` varchar(150) DEFAULT NULL,
  ADD `product_url` text,
  ADD `product_note` varchar(200) DEFAULT NULL,
  ADD `product_image` text,
  ADD `product_shown` int NOT NULL DEFAULT 0,
  ADD `product_clicks` int NOT NULL DEFAULT 0;
