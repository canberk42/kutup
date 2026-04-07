-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 07 Nis 2026, 19:55:43
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `kutuphane`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'canberk', '1234'),
(2, 'canberk42', '233c67K46');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kitaplar`
--

CREATE TABLE `kitaplar` (
  `id` int(11) NOT NULL,
  `kitap_adi` varchar(100) DEFAULT NULL,
  `yazar` varchar(100) DEFAULT NULL,
  `resim` varchar(255) DEFAULT NULL,
  `tur` varchar(50) DEFAULT NULL,
  `metin` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `kitaplar`
--

INSERT INTO `kitaplar` (`id`, `kitap_adi`, `yazar`, `resim`, `tur`, `metin`) VALUES
(7, 'Sefiller', 'victor hugo', '1775582012_1771954240_sefiller.jpg', 'Roman', NULL),
(8, 'Aşk-ı Memnu', 'Halit Ziya Uşaklıgil', '1775582654_aşkımemnun.jpg', 'Hikaye', NULL),
(10, 'Alaaddin ve Sihirli Lamba', 'Anonim', '1775583218_alaaddin.jpg', 'Masal', 'Konu ve Temalar\r\nKülkedisi, kötü üvey annesi ve iki zalim üvey kız kardeşiyle yaşayan iyi kalpli bir genç kızdır. Evdeki tüm işleri üstlenmesine rağmen nezaketini yitirmez. Sihirli bir peri annenin yardımıyla katıldığı kraliyet balosunda prensin kalbini kazanır. Hikâye, gece yarısında sihrin bozulması ve cam terliğin sırrıyla tanınır. Masal, iyiliğin ödüllendirileceği, adaletin sonunda sağlanacağı mesajını taşır.\r\n\r\nUyarlamalar ve Yayınlar\r\nTürkiye’de Parıltı Yayıncılık (Marta Lucia Ghiglioni), Arkadaş Yayınları (Susanna Davidson) ve İş Bankası Kültür Yayınları gibi birçok yayınevi, farklı yaş gruplarına göre resimli ve sadeleştirilmiş versiyonlar yayımlamıştır. Bazı baskılar iki dilli (örneğin Rusça–Türkçe) olarak hazırlanmıştır.\r\n\r\nKültürel Önemi\r\nKülkedisi motifi, dünya folklorunda “mazlumun ödüllendirildiği” anlatı türünün en tanınmış örneğidir. Sinema, tiyatro, bale ve animasyon dâhil birçok sanat alanında yeniden yorumlanmıştır. Türkçedeki uyarlamalar, hem dil gelişimini destekleyen sade anlatımı hem de evrensel ahlaki değerleriyle eğitimde ve çocuk edebiyatında kalıcı bir yer edinmiştir.');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `kitaplar`
--
ALTER TABLE `kitaplar`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `kitaplar`
--
ALTER TABLE `kitaplar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
