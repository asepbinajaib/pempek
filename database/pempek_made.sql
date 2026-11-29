
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `faqs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `faqs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `question` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `faqs` WRITE;
/*!40000 ALTER TABLE `faqs` DISABLE KEYS */;
INSERT INTO `faqs` VALUES (1,'Bagaimana cara memesan pempek dari Pempek MADE?','Paling mudah lewat website ini: pilih menu, klik tombol keranjang, atur jumlah pesanan, lalu klik \"Checkout via WhatsApp\". Pesanan beserta totalnya otomatis tersusun, kamu tinggal kirim ke nomor kami. Bisa juga langsung chat ke 0853-1145-1127.',1,1,'2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `faqs` VALUES (2,'Apakah tersedia layanan pesan antar?','Ya, layanan pesan antar tersedia untuk area Talang Belido, Sungai Gelam, dan sekitarnya. Pesanan diproses dan diantar maksimal 30 menit. Untuk luar area, bisa menggunakan ojek online dengan catatan diambil di alamat kami.',2,1,'2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `faqs` VALUES (3,'Apakah ada minimum pembelian?','Tidak ada minimum pembelian untuk pesanan reguler. Untuk pesanan acara seperti arisan, rapat kantor, atau hajatan dengan jumlah besar, sebaiknya konfirmasi via WhatsApp minimal sehari sebelumnya agar porsi dan waktu antar bisa diatur.',3,1,'2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `faqs` VALUES (4,'Bagaimana cara menyimpan pempek agar tetap awet?','Pempek mentah bisa disimpan di freezer hingga 1 minggu. Kuah cuko sebaiknya disimpan terpisah dalam wadah tertutup dan disuhukan kembali sebelum disajikan agar rasa asam-pedasnya tetap maksimal.',4,1,'2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `faqs` VALUES (5,'Apakah bisa pesan untuk acara atau porsi besar?','Bisa. Kami rutin melayani pesanan catering untuk arisan, syukuran, dan acara kantor di sekitar Jambi. Hubungi kami via WhatsApp untuk penawaran harga porsi besar dan paket khusus acara.',5,1,'2026-11-29 06:13:01','2026-11-29 06:13:01');
/*!40000 ALTER TABLE `faqs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `menu_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menu_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int unsigned NOT NULL,
  `old_price` int unsigned DEFAULT NULL,
  `unit` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'porsi',
  `category` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Rebus',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `badge` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `menu_items` WRITE;
/*!40000 ALTER TABLE `menu_items` DISABLE KEYS */;
INSERT INTO `menu_items` VALUES (1,'Pempek Selam','Pempek tanpa isi, tekstur kenyal sempurna dengan rasa ikan yang sangat kuat. Disajikan dengan cuko khas MADE.',10000,NULL,'porsi','Rebus','https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/d421141970d8.jpg','Best Seller',1,1,'2026-11-29 06:13:01','2026-11-29 12:44:10');
INSERT INTO `menu_items` VALUES (2,'Pempek Lenggang','Pempek bulat goreng renyah dengan bumbu bawang putih dan santan pilihan. Gigitan pertama langsung terasa beda.',10000,12000,'porsi','Goreng','https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/a5aface770da.jpeg','Promo',1,2,'2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `menu_items` VALUES (3,'Pempek Sambal','Menghadirkan perpaduan unik antara pempek gurih dengan sambal pilihan yang kaya rasa. Cocok jadi teman ngopi sore.',1000,NULL,'pcs','Rebus','https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/299e584b4bb2.jpeg',NULL,1,3,'2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `menu_items` VALUES (4,'Pempek Kapal Selam','Pempek tebal berisi telur utuh, padat dan kenyal. Menu paling mengenyangkan untuk makan siang atau makan malam.',15000,18000,'porsi','Rebus','https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/2acdef2d1ceb.jpeg','Promo',1,4,'2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `menu_items` VALUES (5,'Pempek Adaan','Adaan bulat berbumbu, digoreng garing di luar dan lembut di dalam. Aroma bumbunya bikin nagih sejak gigitan pertama.',8000,NULL,'5 pcs','Goreng','https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/9143a144f93b.jpg','Baru',1,5,'2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `menu_items` VALUES (6,'Pempek Kulit','Terbuat dari kulit ikan asli, tekstur paling kenyal di antara semua varian. Favorit para pecinta pempek sejati.',5000,NULL,'5 pcs','Goreng','https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/2eff22aefadb.jpeg',NULL,1,6,'2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `menu_items` VALUES (7,'Pempek Model','Pempek berisi isian ikan giling, digoreng setengah matang lalu direbus. Sensasi dua tekstur dalam satu suapan.',10000,NULL,'porsi','Rebus','https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/503572e25514.jpg',NULL,1,7,'2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `menu_items` VALUES (8,'Tekwan','Sup bening berisi bakso ikan kecil, jamur, soun, dan jicama. Kaldu ikan segar yang menghangatkan perut.',15000,NULL,'porsi','Rebus','https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/73499c41bbfe.jpg',NULL,1,8,'2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `menu_items` VALUES (12,'Sambal Cuko Extra','Cuko (kuah cuka) pedas asam khas Pempek MADE, dibuat dari gula aren dan bawang. Cadangan wajib di rumah!',2000,NULL,'pcs','Pelengkap','https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/c34789e0e4eb.jpg',NULL,1,9,'2026-11-29 08:48:02','2026-11-29 08:48:02');
INSERT INTO `menu_items` VALUES (15,'Pempek Panggang','Pempek Panggang khas wong palembang lemak nian oy\r\ndi panggang bukan di goreng',16000,20000,'porsi','Pelengkap','menu/eQJ2zR5hps3AAC6gyhjO7CSa3oIfZWUcyBm70alb.jpg','Baru',1,10,'2026-11-29 12:51:53','2026-11-29 13:02:06');
/*!40000 ALTER TABLE `menu_items` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1);
INSERT INTO `migrations` VALUES (2,'2024_01_01_000001_create_menu_items_table',1);
INSERT INTO `migrations` VALUES (3,'2024_01_01_000002_create_testimonials_table',1);
INSERT INTO `migrations` VALUES (4,'2024_01_01_000003_create_faqs_table',1);
INSERT INTO `migrations` VALUES (5,'2024_01_01_000004_create_settings_table',1);
INSERT INTO `migrations` VALUES (6,'2024_01_01_000005_create_orders_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `items` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `total` int unsigned NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baru',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'site_name','Pempek MADE','2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `settings` VALUES (2,'hero_tagline','Asli Pempek dari Talang Belido','2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `settings` VALUES (3,'wa_number','6285311451127','2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `settings` VALUES (4,'phone_display','0853-1145-1127','2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `settings` VALUES (5,'address','Sungai Gelam, Desa Talang Belido, Jambi','2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `settings` VALUES (6,'hours','Setiap Hari, 08.00 - 20.00 WIB','2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `settings` VALUES (7,'maps_url','https://maps.app.goo.gl/R4rcDbb8kbSLEr7s7','2026-11-29 06:13:01','2026-11-29 06:41:41');
INSERT INTO `settings` VALUES (8,'promo_title','Gratis Ongkir untuk Pesanan di Sekitar Talang Belido','2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `settings` VALUES (9,'promo_text','Plus, beli 5 pcs Pempek Sambal gratis 1 pcs. Berlaku untuk semua pesanan via WhatsApp selama bulan ini.','2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `settings` VALUES (10,'instagram_url','https://instagram.com/pempekmade','2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `settings` VALUES (11,'facebook_url','https://facebook.com/pempekmade','2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `settings` VALUES (12,'tiktok_url','https://tiktok.com/@pempekmade','2026-11-29 06:13:01','2026-11-29 06:13:01');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `testimonials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `place` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` tinyint unsigned NOT NULL DEFAULT '5',
  `text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (1,'Sari Wulandari','Talang Belido',5,'Pempek Selam-nya paling juara! Kenyal dan cuko-nya pas antara asam dan pedas. Setiap minggu pasti pesan lewat WhatsApp, datangnya cepat.',1,'2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `testimonials` VALUES (2,'Pak Joko','Sungai Gelam',5,'Sudah jadi langganan keluarga sejak buka. Anak-anak suka adaan, saya suka kulitnya. Harga bersahabat, rasa tetap konsisten.',1,'2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `testimonials` VALUES (3,'Dewi Anggraini','Jambi Kota',4,'Pesan kapal selam buat arisan, semua tamu nanyain belinya di mana. Porsinya besar dan cuko-nya terpisah jadi tetap enak sampai di rumah.',1,'2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `testimonials` VALUES (4,'Rian Saputra','Talang Belido',5,'Tekwan-nya juara, kaldunya fresh banget. Sering jadi menu sarapan sebelum kerja. Recommended untuk yang pengen cita rasa asli.',1,'2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `testimonials` VALUES (5,'Bu Mega','Sungai Gelam',4,'Pempek lenggangnya renyah, bumbu santannya wangi. Kadang habis kalau sore, jadi sebaiknya pesan pagi biar dapat.',1,'2026-11-29 06:13:01','2026-11-29 06:13:01');
INSERT INTO `testimonials` VALUES (6,'Andi Pratama','Jambi Kota',5,'Order 50 pcs pempek sambal untuk acara kantor, semua porsi rapi dan tepat waktu. Pelayanan via WhatsApp juga ramah dan cepat.',1,'2026-11-29 06:13:01','2026-11-29 06:13:01');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin Pempek MADE','admin@pempekmade.test',NULL,'$2y$12$lmViSfsrqRvoHJwcMfstp.i/cP3Nx7msN9BAeo7NRb97NhOqnZtUq',1,NULL,'2026-11-29 06:13:01','2026-11-29 06:13:01');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

