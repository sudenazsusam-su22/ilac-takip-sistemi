-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Anamakine: localhost
-- Üretim Zamanı: 04 Oca 2026, 21:46:30
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `ilac_takip_sistemi`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `ilaclar`
--

CREATE TABLE `ilaclar` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ilac_adi` varchar(100) NOT NULL,
  `dozaj` varchar(50) NOT NULL,
  `kullanim_saati` time NOT NULL,
  `ac_tok` varchar(50) NOT NULL,
  `durum` enum('bekliyor','alindi') DEFAULT 'bekliyor',
  `notlar` text DEFAULT NULL,
  `son_alim_tarihi` date DEFAULT NULL,
  `tur` varchar(20) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `ilaclar`
--

INSERT INTO `ilaclar` (`id`, `user_id`, `ilac_adi`, `dozaj`, `kullanim_saati`, `ac_tok`, `durum`, `notlar`, `son_alim_tarihi`, `tur`) VALUES
(6, 3, 'vermidon', '', '10:00:00', 'Aç Karnına', 'bekliyor', NULL, '2025-12-25', ''),
(7, 4, 'devit-3', '', '12:00:00', 'Aç Karnına', 'bekliyor', NULL, '2025-12-26', ''),
(9, 4, 'arrveles ', '', '10:50:00', 'Aç Karnına', 'bekliyor', NULL, '2025-12-26', ''),
(10, 4, 'parol', '', '10:49:00', 'Tok Karnına', 'bekliyor', NULL, '2025-12-26', ''),
(11, 4, 'novartis', '', '12:30:00', 'Aç Karnına', 'bekliyor', NULL, '2025-12-26', ''),
(12, 4, 'vermidon', '', '13:30:00', 'Aç Karnına', 'bekliyor', NULL, '2025-12-26', ''),
(13, 5, 'parol', '', '11:00:00', 'Aç Karnına', 'bekliyor', NULL, '2025-12-26', ''),
(14, 5, 'vermidon', '', '10:00:00', 'Aç Karnına', 'bekliyor', NULL, '2025-12-26', ''),
(15, 6, 'vermidon', '', '11:10:00', 'Aç Karnına', 'bekliyor', NULL, '2025-12-26', ''),
(16, 6, 'novartis', '', '10:00:00', 'Aç Karnına', 'bekliyor', NULL, '2025-12-26', ''),
(17, 8, 'parol', '', '00:30:00', 'Aç Karnına', 'bekliyor', NULL, '2025-12-28', ''),
(19, 1, 'vermidon', '', '20:58:00', 'Aç Karnına', 'bekliyor', NULL, '2026-01-04', ''),
(20, 1, 'devit-3', '', '21:18:00', 'Aç Karnına', 'bekliyor', NULL, '2026-01-04', 'hap'),
(21, 1, 'B-12', '', '21:20:00', 'Aç Karnına', 'bekliyor', NULL, '2026-01-04', 'hap'),
(22, 1, 'B-12', '', '20:21:00', 'Aç Karnına', 'bekliyor', NULL, '2026-01-04', 'igne'),
(23, 1, 'parol', '1', '22:50:00', 'Tok Karnına', 'bekliyor', NULL, '2026-01-04', 'hap');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `mesajlar`
--

CREATE TABLE `mesajlar` (
  `id` int(11) NOT NULL,
  `ad_soyad` varchar(100) NOT NULL,
  `eposta` varchar(100) NOT NULL,
  `konu` varchar(200) NOT NULL,
  `mesaj` text NOT NULL,
  `tarih` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `mesajlar`
--

INSERT INTO `mesajlar` (`id`, `ad_soyad`, `eposta`, `konu`, `mesaj`, `tarih`) VALUES
(1, 'duru', 'duru@erkan2003', 'ilaç', 'zamanında alamadım ', '2025-12-25 22:17:05');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `ad_soyad` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `sifre` varchar(255) NOT NULL,
  `kayit_tarihi` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `users`
--

INSERT INTO `users` (`id`, `ad_soyad`, `email`, `sifre`, `kayit_tarihi`) VALUES
(1, 'duru', NULL, '$2y$10$RgxQ0dApcVv3EW.WE9T.ku8.Yl2fU26ovgCUnuN3zIy22H2oL5k7.', '2025-12-25 05:41:16'),
(2, 'duru', NULL, '$2y$10$PF5nNAa/ejHazQpyIDj1D.kIK5E6/kG0if/LsBAyUUFWY0pKQsmdO', '2025-12-25 06:06:26'),
(3, 'emine', NULL, '$2y$10$xb/1XHfGJN0Uliew5bwL..r3rhB8fsrDuLzVNWD1FNq.0BecxAJYO', '2025-12-25 22:18:07'),
(4, 'ecren', NULL, '$2y$10$yPEG1g6cNvKNkCPdOae89eYL8z5R4MjlMKi/I7RdodaPiMr1v65se', '2025-12-25 22:49:58'),
(5, 'selen', NULL, '$2y$10$3BNItWuCnOgpm5P.ZKDSbuJv2R52GOeQQfqhvR0UZWV13AbCAQiL6', '2025-12-26 07:54:53'),
(6, 'beytullah', NULL, '$2y$10$VxnPO.ihzagpQdknwyf9jeyTE5dgXt/qiPiRzifkEYEHVpQImy2r6', '2025-12-26 08:06:16'),
(7, 'furkan', NULL, '$2y$10$dwSsTPX78eAqUv054AzUYugY7QzDfDDf/0QNpZxIJJV08mpmdfZvK', '2025-12-28 21:26:55'),
(8, 'ferhat', NULL, '$2y$10$8LlR4WUEDPhdbYdBTOCdAOXwb1jbppNsHF6wwx1mIyRq04PBl3TaW', '2025-12-28 21:28:50');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `ilaclar`
--
ALTER TABLE `ilaclar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `mesajlar`
--
ALTER TABLE `mesajlar`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `ilaclar`
--
ALTER TABLE `ilaclar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Tablo için AUTO_INCREMENT değeri `mesajlar`
--
ALTER TABLE `mesajlar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `ilaclar`
--
ALTER TABLE `ilaclar`
  ADD CONSTRAINT `ilaclar_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
