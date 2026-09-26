-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: kuala_seafood
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Makanan Utama','Menu hidangan seafood utama yang segar dan lezat','active','2026-08-26 08:03:59','2026-08-26 08:03:59'),(2,'Makanan Ringan','Camilan renyah pelengkap obrolan santai Anda','active','2026-08-26 08:03:59','2026-08-26 08:03:59'),(3,'Minuman','Minuman dingin segar pelepas dahaga','active','2026-08-26 08:03:59','2026-08-26 08:03:59'),(4,'Paket Hemat','Paket lengkap makan beramai-ramai lebih hemat','active','2026-08-26 08:03:59','2026-08-26 08:03:59');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menus`
--

DROP TABLE IF EXISTS `menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `menus` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `menus_category_id_foreign` (`category_id`),
  CONSTRAINT `menus_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menus`
--

LOCK TABLES `menus` WRITE;
/*!40000 ALTER TABLE `menus` DISABLE KEYS */;
INSERT INTO `menus` VALUES (1,1,'Kepiting Saus Padang','Kepiting bakau segar dimasak dengan saus padang pedas manis yang kental dan gurih.',125000.00,'menus/kepiting_saus_padang.jpg','active','2026-08-26 08:03:59','2026-08-26 09:34:41'),(2,1,'Udang Goreng Mentega','Udang windu renyah ditumis dengan saus mentega harum dan bawang bombay.',85000.00,'menus/udang_goreng_mentega.jpg','active','2026-08-26 08:03:59','2026-08-26 09:34:41'),(3,1,'Cumi Goreng Tepung','Cumi-cumi segar digoreng krispi dengan balutan tepung bumbu khas Kuala Seafood.',65000.00,'menus/cumi_goreng_tepung.jpg','active','2026-08-26 08:03:59','2026-08-26 09:34:41'),(4,1,'Ikan Gurame Asam Manis','Ikan gurame digoreng garing lalu disiram saus asam manis nanas yang segar.',95000.00,'menus/ikan_gurame_asam_manis.jpg','active','2026-08-26 08:03:59','2026-08-26 09:34:41'),(5,1,'Kerang Dara Rebus','Kerang dara segar direbus dengan rempah serai, disajikan dengan saus cocol nanas pedas.',45000.00,'menus/kerang_dara_rebus.jpg','active','2026-08-26 08:03:59','2026-08-26 09:34:41'),(6,1,'Kepiting Soka Telur Asin','Kepiting cangkang lunak yang digoreng krispi dibalur saus krim telur asin gurih.',110000.00,'menus/kepiting_soka_telur_asin.jpg','active','2026-08-26 08:03:59','2026-08-26 09:34:41'),(7,1,'Lobster Bakar Madu','Lobster laut segar dibakar dengan olesan madu murni dan bumbu rempah pilihan.',180000.00,'menus/lobster_bakar_madu.jpg','active','2026-08-26 08:03:59','2026-08-26 09:34:41'),(8,2,'Kentang Goreng Krispi','Kentang goreng renyah gurih disajikan dengan saus sambal.',25000.00,'menus/kentang_goreng_krispi.jpg','active','2026-08-26 08:03:59','2026-08-26 09:34:41'),(9,2,'Otak-Otak Bakar','Otak-otak ikan tenggiri dibakar daun pisang, disajikan dengan saus kacang pedas.',30000.00,'menus/otak_otak_bakar.jpg','active','2026-08-26 08:03:59','2026-08-26 09:34:41'),(10,2,'Cumi Ring Krispi','Cincin cumi berbalut tepung roti krispi dengan saus tartar gurih.',35000.00,'menus/cumi_ring_krispi.jpg','active','2026-08-26 08:03:59','2026-08-26 09:34:41'),(11,3,'Es Kelapa Muda Batok','Air dan daging kelapa muda segar disajikan langsung di dalam kelapa utuh.',22000.00,'menus/es_kelapa_muda_batok.jpg','active','2026-08-26 08:03:59','2026-08-26 09:34:41'),(12,3,'Es Jeruk Peras','Perasan jeruk manis asli disajikan dingin segar.',15000.00,'menus/es_jeruk_peras.jpg','active','2026-08-26 08:03:59','2026-08-26 09:34:41'),(13,3,'Es Teh Manis','Teh wangi melati diseduh dengan gula asli dan es batu.',6000.00,'menus/es_teh_manis.jpg','active','2026-08-26 08:03:59','2026-08-26 09:34:41'),(14,4,'Paket Berdua Hemat','1 Porsi Udang Mentega, 1 Porsi Cumi Goreng, 2 Nasi Putih, dan 2 Es Teh Manis.',140000.00,'menus/paket_berdua_hemat.jpg','active','2026-08-26 08:03:59','2026-08-26 09:36:54'),(15,4,'Paket Kepiting Heboh','1 Porsi Kepiting Saus Padang, 1 Porsi Cah Kangkung, 2 Nasi Putih, dan 2 Es Jeruk.',165000.00,'menus/paket_kepiting_heboh.jpg','active','2026-08-26 08:03:59','2026-08-26 09:36:54');
/*!40000 ALTER TABLE `menus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_08_24_154336_create_categories_table',1),(5,'2026_08_24_154337_create_menus_table',1),(6,'2026_08_24_154338_create_tables_table',1),(7,'2026_08_24_154339_create_orders_table',1),(8,'2026_08_24_154340_create_order_items_table',1),(9,'2026_08_24_154342_create_reservations_table',1),(10,'2026_08_24_154343_create_qr_codes_table',1),(11,'2026_08_24_154344_create_payments_table',1),(12,'2026_08_25_175829_add_guest_fields_to_orders_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `menu_id` bigint(20) unsigned NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_menu_id_foreign` (`menu_id`),
  CONSTRAINT `order_items_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,1,1,125000.00,125000.00,NULL,'2026-08-26 08:03:59','2026-08-26 08:03:59'),(2,1,2,1,85000.00,85000.00,NULL,'2026-08-26 08:03:59','2026-08-26 08:03:59'),(3,2,14,1,140000.00,140000.00,NULL,'2026-08-26 08:03:59','2026-08-26 08:03:59'),(4,3,1,1,125000.00,125000.00,NULL,'2026-08-26 08:18:10','2026-08-26 08:18:10'),(5,4,2,1,85000.00,85000.00,NULL,'2026-08-26 08:22:01','2026-08-26 08:22:01'),(6,5,1,1,125000.00,125000.00,NULL,'2026-08-26 08:31:16','2026-08-26 08:31:16'),(7,6,8,1,25000.00,25000.00,NULL,'2026-08-28 06:32:26','2026-08-28 06:32:26'),(8,7,3,1,65000.00,65000.00,NULL,'2026-08-28 08:07:34','2026-08-28 08:07:34'),(9,8,3,1,65000.00,65000.00,NULL,'2026-08-28 08:19:53','2026-08-28 08:19:53'),(10,8,8,1,25000.00,25000.00,NULL,'2026-08-28 08:19:53','2026-08-28 08:19:53'),(11,8,12,1,15000.00,15000.00,NULL,'2026-08-28 08:19:53','2026-08-28 08:19:53'),(12,9,9,2,30000.00,60000.00,NULL,'2026-08-28 09:15:28','2026-08-28 09:15:28'),(13,9,10,1,35000.00,35000.00,NULL,'2026-08-28 09:15:28','2026-08-28 09:15:28'),(14,9,1,1,125000.00,125000.00,NULL,'2026-08-28 09:15:28','2026-08-28 09:15:28');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `guest_name` varchar(255) DEFAULT NULL,
  `guest_phone` varchar(255) DEFAULT NULL,
  `table_id` bigint(20) unsigned DEFAULT NULL,
  `order_number` varchar(255) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `tax` decimal(10,2) NOT NULL DEFAULT 0.00,
  `service_charge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `order_status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_status` varchar(255) NOT NULL DEFAULT 'unpaid',
  `notes` text DEFAULT NULL,
  `ordered_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_table_id_foreign` (`table_id`),
  CONSTRAINT `orders_table_id_foreign` FOREIGN KEY (`table_id`) REFERENCES `tables` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,3,NULL,NULL,3,'ORD-20260825-DUM1',205000.00,20500.00,10250.00,0.00,235750.00,'completed','paid',NULL,'2026-08-25 08:03:59','2026-08-26 08:03:59','2026-08-26 08:03:59'),(2,1,NULL,NULL,4,'ORD-20260826-DUM2',140000.00,14000.00,7000.00,0.00,161000.00,'completed','paid',NULL,'2026-08-26 08:03:59','2026-08-26 08:03:59','2026-08-26 08:16:16'),(3,1,'budi','08583',1,'ORD-20260826-07FE0F',125000.00,12500.00,6250.00,0.00,143750.00,'completed','paid','jangan terlalu lama','2026-08-26 08:18:10','2026-08-26 08:18:10','2026-08-26 08:34:36'),(4,3,'budi','08583',1,'ORD-20260826-8D5A05',85000.00,8500.00,4250.00,0.00,97750.00,'completed','paid',NULL,'2026-08-26 08:22:01','2026-08-26 08:22:01','2026-08-26 08:34:43'),(5,1,'usup','098877',3,'ORD-20260826-C2582E',125000.00,12500.00,6250.00,0.00,143750.00,'completed','paid',NULL,'2026-08-26 08:31:16','2026-08-26 08:31:16','2026-08-26 08:32:54'),(6,1,'budi','085837318588',11,'ORD-20260828-9E436E',25000.00,2500.00,1250.00,0.00,28750.00,'pending','unpaid',NULL,'2026-08-28 06:32:26','2026-08-28 06:32:26','2026-08-28 06:32:26'),(7,NULL,'x','x',11,'ORD-20260828-D2D8B2',65000.00,6500.00,3250.00,0.00,74750.00,'ready','unpaid',NULL,'2026-08-28 08:07:34','2026-08-28 08:07:34','2026-08-28 10:56:18'),(8,NULL,'usup','085858',1,'ORD-20260828-D6A8A1',105000.00,10500.00,5250.00,0.00,120750.00,'completed','paid',NULL,'2026-08-28 08:19:53','2026-08-28 08:19:53','2026-08-28 08:26:33'),(9,4,NULL,NULL,5,'ORD-20260828-D3C000',220000.00,22000.00,11000.00,0.00,253000.00,'pending','unpaid',NULL,'2026-08-28 09:15:28','2026-08-28 09:15:28','2026-08-28 09:15:28');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `payment_code` varchar(255) NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_payment_code_unique` (`payment_code`),
  KEY `payments_order_id_foreign` (`order_id`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,1,'PAY-20260825-001','cash',235750.00,'2026-08-25 08:03:59','paid',NULL,'2026-08-26 08:03:59','2026-08-26 08:03:59'),(2,2,'PAY-20260826-48D829','cash',161000.00,'2026-08-26 08:16:16','paid',NULL,'2026-08-26 08:16:16','2026-08-26 08:16:16'),(3,5,'PAY-20260826-F4257B','cash',143750.00,'2026-08-26 08:32:54','paid',NULL,'2026-08-26 08:32:54','2026-08-26 08:32:54'),(4,3,'PAY-20260826-9C164B','cash',143750.00,'2026-08-26 08:34:36','paid',NULL,'2026-08-26 08:34:36','2026-08-26 08:34:36'),(5,4,'PAY-20260826-3C9821','cash',97750.00,'2026-08-26 08:34:43','paid',NULL,'2026-08-26 08:34:43','2026-08-26 08:34:43'),(6,8,'PAY-20260828-05D4C6','cash',120750.00,'2026-08-28 08:26:33','paid',NULL,'2026-08-28 08:26:33','2026-08-28 08:26:33');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qr_codes`
--

DROP TABLE IF EXISTS `qr_codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qr_codes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `table_id` bigint(20) unsigned NOT NULL,
  `token` varchar(255) NOT NULL,
  `qr_image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `qr_codes_token_unique` (`token`),
  KEY `qr_codes_table_id_foreign` (`table_id`),
  CONSTRAINT `qr_codes_table_id_foreign` FOREIGN KEY (`table_id`) REFERENCES `tables` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qr_codes`
--

LOCK TABLES `qr_codes` WRITE;
/*!40000 ALTER TABLE `qr_codes` DISABLE KEYS */;
INSERT INTO `qr_codes` VALUES (1,1,'token-meja-01-3d3602e8',NULL,'active','2026-08-26 08:03:59','2026-08-26 08:03:59'),(2,2,'token-meja-02-76cf9d71',NULL,'active','2026-08-26 08:03:59','2026-08-26 08:03:59'),(3,3,'token-meja-03-aafd353a',NULL,'active','2026-08-26 08:03:59','2026-08-26 08:03:59'),(4,4,'token-meja-04-1736bdb1',NULL,'active','2026-08-26 08:03:59','2026-08-26 08:03:59'),(5,5,'token-meja-05-f1524839',NULL,'active','2026-08-26 08:03:59','2026-08-26 08:03:59'),(6,6,'token-meja-06-f65a3828',NULL,'active','2026-08-26 08:03:59','2026-08-26 08:03:59'),(7,7,'token-meja-07-5f428f52',NULL,'active','2026-08-26 08:03:59','2026-08-26 08:03:59'),(8,8,'token-meja-08-9afa1373',NULL,'active','2026-08-26 08:03:59','2026-08-26 08:03:59'),(9,9,'token-meja-09-00c00724',NULL,'active','2026-08-26 08:03:59','2026-08-26 08:03:59'),(10,10,'token-meja-10-a339e673',NULL,'active','2026-08-26 08:03:59','2026-08-26 08:03:59'),(11,11,'2a95c1a2d09ae874ded2b158027f2933',NULL,'active','2026-08-28 06:31:29','2026-08-28 06:31:29');
/*!40000 ALTER TABLE `qr_codes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reservations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `table_id` bigint(20) unsigned NOT NULL,
  `reservation_code` varchar(255) NOT NULL,
  `reservation_date` date NOT NULL,
  `reservation_time` time NOT NULL,
  `guest_count` int(11) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reservations_reservation_code_unique` (`reservation_code`),
  KEY `reservations_user_id_foreign` (`user_id`),
  KEY `reservations_table_id_foreign` (`table_id`),
  CONSTRAINT `reservations_table_id_foreign` FOREIGN KEY (`table_id`) REFERENCES `tables` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservations`
--

LOCK TABLES `reservations` WRITE;
/*!40000 ALTER TABLE `reservations` DISABLE KEYS */;
INSERT INTO `reservations` VALUES (1,1,1,'RESV-20260826-001','2026-08-27','19:00:00',2,'confirmed','Acara makan malam anniversary pernikahan, tolong siapkan lilin.','2026-08-26 08:03:59','2026-08-26 08:03:59'),(2,2,2,'RESV-20260826-002','2026-08-29','12:00:00',4,'pending','Makan siang keluarga besar.','2026-08-26 08:03:59','2026-08-26 08:03:59'),(3,4,9,'RESV-20260828-8731F5','2026-08-29','02:32:00',1,'pending',NULL,'2026-08-28 08:33:18','2026-08-28 08:33:18'),(4,4,7,'RESV-20260828-D0D064','2026-08-29','02:32:00',1,'pending',NULL,'2026-08-28 08:35:00','2026-08-28 08:35:00'),(5,4,2,'RESV-20260828-6CABC7','2026-08-29','02:32:00',1,'cancelled',NULL,'2026-08-28 08:35:09','2026-08-28 08:35:20');
/*!40000 ALTER TABLE `reservations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('vP2LfNMZwqqi9AQVlvBspGgWBifxwXabNu1oAf5L',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiUElJVjlWdHd6ZjYxTWFOMWZBQ0JGMkxnOUNUcXZ2YU1FemFEZWJWZCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=',1787934705),('VZNGo1t1p1skhUewhdyERLA4WWYcme83zfUu6q8T',3,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUk03MnIydnliZEs5eGloTTJHSExsaHRxV2t2Z0xFMUE5YnRpYU9LVSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXB1ci9kYXNoYm9hcmQiO3M6NToicm91dGUiO047fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7fQ==',1787941421);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tables`
--

DROP TABLE IF EXISTS `tables`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tables` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `table_number` varchar(255) NOT NULL,
  `capacity` int(11) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tables_table_number_unique` (`table_number`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tables`
--

LOCK TABLES `tables` WRITE;
/*!40000 ALTER TABLE `tables` DISABLE KEYS */;
INSERT INTO `tables` VALUES (1,'Meja 01',2,'Lantai 1 Utama','available','2026-08-26 08:03:59','2026-08-28 08:26:33'),(2,'Meja 02',4,'Lantai 1 Utama','available','2026-08-26 08:03:59','2026-08-26 08:03:59'),(3,'Meja 03',6,'Lantai 1 Utama','available','2026-08-26 08:03:59','2026-08-26 08:32:54'),(4,'Meja 04',4,'Lantai 1 Utama','available','2026-08-26 08:03:59','2026-08-26 08:16:16'),(5,'Meja 05',2,'Lantai 1 Utama','occupied','2026-08-26 08:03:59','2026-08-28 09:15:28'),(6,'Meja 06',6,'Lantai 2 Outdoor','available','2026-08-26 08:03:59','2026-08-26 08:03:59'),(7,'Meja 07',2,'Lantai 2 Outdoor','available','2026-08-26 08:03:59','2026-08-26 08:03:59'),(8,'Meja 08',4,'Lantai 2 Outdoor','available','2026-08-26 08:03:59','2026-08-26 08:03:59'),(9,'Meja 09',6,'Ruang VIP','available','2026-08-26 08:03:59','2026-08-26 08:03:59'),(10,'Meja 10',4,'Ruang VIP','available','2026-08-26 08:03:59','2026-08-26 08:03:59'),(11,'Meja 11',4,NULL,'occupied','2026-08-28 06:31:29','2026-08-28 06:32:26');
/*!40000 ALTER TABLE `tables` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'customer',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator Resto','admin@kualaseafood.com','081234567890','$2y$12$BjyooEvZIuagYrcD55YUU.fbPtgejtEKP7.1w/7emLSlwP2OScZcu','admin',NULL,'2026-08-26 08:03:58','2026-08-26 08:03:58'),(2,'Staf Kasir Kuala','kasir@kualaseafood.com','081234567891','$2y$12$4yzHyGMUzXzpokMEQHiveuxEJK6lLdVfOnUPf0lJYIcGDSwwF74Va','kasir',NULL,'2026-08-26 08:03:59','2026-08-26 08:03:59'),(3,'Chef Dapur Kuala','dapur@kualaseafood.com','081234567892','$2y$12$poLOO9zbzS7HxvTPyGxOEu9ikNvW3zA/xwfL1p2cokJuxUXmS82Am','dapur',NULL,'2026-08-26 08:03:59','2026-08-26 08:03:59'),(4,'usup','usup@gmail.com','0858585858585','$2y$12$EWQvdpC1N0GLLhLv5qYbluENOH3q2kHV.0bMoBrXBUKN3sTTz/oBy','customer',NULL,'2026-08-28 08:31:29','2026-08-28 08:31:29');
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

-- Dump completed on 2026-08-29 14:04:07
