SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

USE `if0_42208386_MynetTest`;

CREATE TABLE `kategoriler` (
  `kategori_id` int(11) NOT NULL,
  `kategori_ad` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `kategoriler` (`kategori_id`, `kategori_ad`) VALUES
(1, 'Gündem'),
(2, 'Spor'),
(3, 'Finans'),
(4, 'Teknoloji'),
(5, 'Magazin');

CREATE TABLE `haberler` (
  `haber_id` int(11) NOT NULL,
  `haber_baslik` varchar(200) NOT NULL,
  `haber_icerik` text NOT NULL,
  `okunma_sayisi` int(11) NOT NULL DEFAULT 0,
  `kategori_id` int(11) NOT NULL,
  `haber_kaynagi` varchar(50) NOT NULL,
  `haber_tarih` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `haberler` (`haber_id`, `haber_baslik`, `haber_icerik`, `okunma_sayisi`, `kategori_id`, `haber_kaynagi`, `haber_tarih`) VALUES
(1, 'Büyük Deprem Sonrası Yeni Önlemler Açıklandı', 'Deprem uzmanları ve yetkililer bir araya gelerek yapı denetimleri ve kentsel dönüşüm süreçlerinde atılacak yeni radikal adımları kamuoyu ile paylaştı. Yeni yönetmelikle binaların dayanıklılık standartları artırılıyor.', 245000, 1, 'AA - Ankara', '2026-06-15'),
(2, 'A Milli Takım Son Dakika Golüyle Kazandı', 'Gruptaki kritik maçta milli takımımız deplasmanda zorlu rakibini uzatma dakikalarında bulduğu şık kafa golüyle 2-1 mağlup etti. Bu sonuçla gruptan çıkma şansımız oldukça yükseldi.', 185000, 2, 'DHA - Spor', '2026-06-14'),
(3, 'Merkez Bankası Faiz Kararını Açıkladı', 'Para Politikası Kurulu, enflasyon beklentilerini kontrol altına almak amacıyla politika faizini piyasa beklentileri doğrultusunda sabit tutma kararı aldı. Döviz kurlarında stabil seyir devam ediyor.', 312000, 3, 'Finans Servisi', '2026-06-13'),
(4, 'Yapay Zeka Teknolojisinde Devrim Niteliğinde Gelişme', 'Yeni nesil dil modelleri ve otonom yazılım ajanları artık günlük iş süreçlerinde insan hatasını sıfıra indirmeyi hedefliyor. Birçok teknoloji devi yeni entegrasyonlarını duyurdu.', 95000, 4, 'Teknoloji Dergisi', '2026-06-12'),
(5, 'Ünlü Oyuncunun Yeni Filmi Vizyona Giriyor', 'Ödüllü yönetmenin merakla beklenen dram türündeki yeni sinema filmi bu cuma vizyona giriyor. Gala gecesinde şıklık yarışı yaşandı ve başrol oyuncularının açıklamaları geceye damga vurdu.', 150000, 5, 'Magazin Hattı', '2026-06-10'),
(6, 'Altın Fiyatlarında Yeni Rekor Seviye', 'Küresel jeopolitik risklerin artmasıyla güvenli liman altına talep patladı. Ons ve gram altın fiyatları tarihi zirvesini yeniledi. Yatırım uzmanları piyasa hareketlerini değerlendirdi.', 418000, 3, 'AA - Finans', '2026-06-16'),
(7, 'Yeni Elektrikli Otomobiller Türkiye Pazarında', 'Yüksek menzilli ve hızlı şarj desteğiyle dikkat çeken yeni nesil elektrikli araç modelleri bu aydan itibaren resmi distribütör garantisiyle satışa sunuluyor.', 120000, 4, 'OtoHaber', '2026-06-11'),
(8, 'Devler Ligi Eşleşmeleri Belli Oldu', 'Şampiyonlar Ligi çeyrek final kura çekimi İsviçre\'nin Nyon kentinde yapıldı. Erken final niteliğindeki eşleşmeler futbolseverleri şimdiden heyecanlandırmaya yetti.', 220000, 2, 'Mynet Spor', '2026-06-09');

ALTER TABLE `kategoriler`
  ADD PRIMARY KEY (`kategori_id`);

ALTER TABLE `haberler`
  ADD PRIMARY KEY (`haber_id`);

ALTER TABLE `kategoriler`
  MODIFY `kategori_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

ALTER TABLE `haberler`
  MODIFY `haber_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

CREATE TABLE `yorumlar` (
  `yorum_id` int(11) NOT NULL,
  `haber_id` int(11) NOT NULL,
  `yazar_ad` varchar(100) NOT NULL,
  `yazar_email` varchar(100) NOT NULL,
  `yorum_icerik` text NOT NULL,
  `yorum_tarih` varchar(20) NOT NULL,
  `cevap` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `yorumlar`
  ADD PRIMARY KEY (`yorum_id`);

ALTER TABLE `yorumlar`
  MODIFY `yorum_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
