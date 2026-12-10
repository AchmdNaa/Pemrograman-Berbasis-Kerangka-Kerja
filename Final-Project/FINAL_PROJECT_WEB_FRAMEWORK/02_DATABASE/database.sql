-- =====================================================================
--  JobConnect — Sistem Informasi Lowongan Kerja Berbasis Skill
--  Final Project Pemrograman Berbasis Kerangka Kerja (Laravel 13) + RSBP (Neo4j)
--  Teknik Informatika ITS
--
--  Database : MySQL 8 / MariaDB 10.4+ (charset utf8mb4)
--  Isi      : 18 tabel inti sesuai PRD + 3 tabel pendukung (riwayat status,
--             lowongan tersimpan, notifikasi) + tabel sistem Laravel + data contoh
--             (20 perusahaan, 62 lowongan, 60 pencari kerja, 48 skill, 145 lamaran)
--  Akun     : semua password akun contoh = Password123
--             admin@jobconnect.test | hr@nusantaradigital.test | najwa@mail.test
--
--  Cara impor:
--    mysql -u root -p -e "CREATE DATABASE jobconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
--    mysql -u root -p jobconnect < database.sql
--    php artisan db:seed --class=SampleFilesSeeder   (membuat file CV contoh)
--    php artisan graph:sync                          (mengisi Neo4j untuk Modul B)
--
--  Alternatif (disarankan): php artisan migrate:fresh --seed && php artisan graph:sync
--  File ini dihasilkan dari migration + seeder Laravel (mariadb-dump).
-- =====================================================================

/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.14-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: jobconnect
-- ------------------------------------------------------
-- Server version	10.11.14-MariaDB-0ubuntu0.24.04.1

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
-- Table structure for table `application_status_histories`
--

DROP TABLE IF EXISTS `application_status_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `application_status_histories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint(20) unsigned NOT NULL,
  `status` enum('dikirim','diproses','wawancara','diterima','ditolak','dibatalkan') NOT NULL,
  `note` text DEFAULT NULL,
  `changed_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `application_status_histories_application_id_foreign` (`application_id`),
  KEY `application_status_histories_changed_by_foreign` (`changed_by`),
  CONSTRAINT `application_status_histories_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE,
  CONSTRAINT `application_status_histories_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=340 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `application_status_histories`
--

LOCK TABLES `application_status_histories` WRITE;
/*!40000 ALTER TABLE `application_status_histories` DISABLE KEYS */;
INSERT INTO `application_status_histories` VALUES
(1,1,'dikirim','Lamaran dikirim oleh pelamar.',22,'2026-11-26 04:28:00'),
(2,1,'diproses','Berkas sedang diproses oleh tim HR.',5,'2026-11-27 06:28:00'),
(3,1,'wawancara','Selamat, Anda lolos ke tahap wawancara.',5,'2026-11-27 17:28:00'),
(4,2,'dikirim','Lamaran dikirim oleh pelamar.',22,'2026-12-04 01:19:00'),
(5,2,'diproses','Berkas sedang diproses oleh tim HR.',11,'2026-12-04 21:19:00'),
(6,3,'dikirim','Lamaran dikirim oleh pelamar.',22,'2026-12-06 04:19:00'),
(7,4,'dikirim','Lamaran dikirim oleh pelamar.',22,'2026-11-28 07:41:00'),
(8,4,'diproses','Berkas sedang diproses oleh tim HR.',3,'2026-11-28 23:41:00'),
(9,4,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',3,'2026-11-29 16:41:00'),
(10,5,'dikirim','Lamaran dikirim oleh pelamar.',23,'2026-11-26 07:59:00'),
(11,5,'dibatalkan','Lamaran dibatalkan oleh pelamar.',23,'2026-11-27 05:59:00'),
(12,6,'dikirim','Lamaran dikirim oleh pelamar.',23,'2026-12-03 04:24:00'),
(13,6,'diproses','Berkas sedang diproses oleh tim HR.',5,'2026-12-04 19:24:00'),
(14,6,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',5,'2026-12-06 07:24:00'),
(15,7,'dikirim','Lamaran dikirim oleh pelamar.',24,'2026-11-24 04:43:00'),
(16,7,'diproses','Berkas sedang diproses oleh tim HR.',5,'2026-11-24 18:43:00'),
(17,7,'wawancara','Selamat, Anda lolos ke tahap wawancara.',5,'2026-11-25 09:43:00'),
(18,8,'dikirim','Lamaran dikirim oleh pelamar.',24,'2026-11-30 03:07:00'),
(19,8,'diproses','Berkas sedang diproses oleh tim HR.',8,'2026-12-01 06:07:00'),
(20,9,'dikirim','Lamaran dikirim oleh pelamar.',24,'2026-11-29 08:56:00'),
(21,9,'diproses','Berkas sedang diproses oleh tim HR.',7,'2026-11-29 20:56:00'),
(22,9,'wawancara','Selamat, Anda lolos ke tahap wawancara.',7,'2026-12-01 12:56:00'),
(23,10,'dikirim','Lamaran dikirim oleh pelamar.',25,'2026-12-03 13:02:00'),
(24,10,'diproses','Berkas sedang diproses oleh tim HR.',6,'2026-12-04 15:02:00'),
(25,10,'wawancara','Selamat, Anda lolos ke tahap wawancara.',6,'2026-12-06 00:02:00'),
(26,10,'diterima','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.',6,'2026-12-07 04:02:00'),
(27,11,'dikirim','Lamaran dikirim oleh pelamar.',25,'2026-11-22 13:09:00'),
(28,11,'diproses','Berkas sedang diproses oleh tim HR.',2,'2026-11-23 00:09:00'),
(29,12,'dikirim','Lamaran dikirim oleh pelamar.',25,'2026-12-04 02:23:00'),
(30,12,'diproses','Berkas sedang diproses oleh tim HR.',5,'2026-12-04 22:23:00'),
(31,13,'dikirim','Lamaran dikirim oleh pelamar.',26,'2026-11-24 10:05:00'),
(32,13,'diproses','Berkas sedang diproses oleh tim HR.',2,'2026-11-24 19:05:00'),
(33,13,'wawancara','Selamat, Anda lolos ke tahap wawancara.',2,'2026-11-26 10:05:00'),
(34,14,'dikirim','Lamaran dikirim oleh pelamar.',26,'2026-11-24 06:57:00'),
(35,14,'diproses','Berkas sedang diproses oleh tim HR.',7,'2026-11-24 13:57:00'),
(36,15,'dikirim','Lamaran dikirim oleh pelamar.',26,'2026-11-16 13:31:00'),
(37,15,'diproses','Berkas sedang diproses oleh tim HR.',8,'2026-11-16 23:31:00'),
(38,16,'dikirim','Lamaran dikirim oleh pelamar.',27,'2026-12-01 01:19:00'),
(39,16,'diproses','Berkas sedang diproses oleh tim HR.',6,'2026-12-02 02:19:00'),
(40,16,'wawancara','Selamat, Anda lolos ke tahap wawancara.',6,'2026-12-02 13:19:00'),
(41,16,'diterima','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.',6,'2026-12-03 17:19:00'),
(42,17,'dikirim','Lamaran dikirim oleh pelamar.',28,'2026-12-09 21:12:00'),
(43,17,'diproses','Berkas sedang diproses oleh tim HR.',4,'2026-12-10 00:57:00'),
(44,18,'dikirim','Lamaran dikirim oleh pelamar.',28,'2026-11-28 10:32:00'),
(45,19,'dikirim','Lamaran dikirim oleh pelamar.',28,'2026-11-20 07:25:00'),
(46,20,'dikirim','Lamaran dikirim oleh pelamar.',29,'2026-12-01 06:05:00'),
(47,21,'dikirim','Lamaran dikirim oleh pelamar.',29,'2026-11-29 01:29:00'),
(48,21,'diproses','Berkas sedang diproses oleh tim HR.',9,'2026-11-30 16:29:00'),
(49,21,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',9,'2026-12-02 08:29:00'),
(50,22,'dikirim','Lamaran dikirim oleh pelamar.',29,'2026-11-18 04:12:00'),
(51,22,'diproses','Berkas sedang diproses oleh tim HR.',7,'2026-11-18 11:12:00'),
(52,22,'wawancara','Selamat, Anda lolos ke tahap wawancara.',7,'2026-11-19 12:12:00'),
(53,23,'dikirim','Lamaran dikirim oleh pelamar.',29,'2026-11-21 13:55:00'),
(54,23,'diproses','Berkas sedang diproses oleh tim HR.',10,'2026-11-23 03:55:00'),
(55,24,'dikirim','Lamaran dikirim oleh pelamar.',30,'2026-11-21 02:48:00'),
(56,24,'diproses','Berkas sedang diproses oleh tim HR.',10,'2026-11-21 11:48:00'),
(57,24,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',10,'2026-11-21 21:48:00'),
(58,25,'dikirim','Lamaran dikirim oleh pelamar.',31,'2026-11-29 10:54:00'),
(59,26,'dikirim','Lamaran dikirim oleh pelamar.',31,'2026-11-27 01:36:00'),
(60,26,'diproses','Berkas sedang diproses oleh tim HR.',19,'2026-11-28 13:36:00'),
(61,26,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',19,'2026-11-30 03:36:00'),
(62,27,'dikirim','Lamaran dikirim oleh pelamar.',31,'2026-11-18 12:24:00'),
(63,27,'diproses','Berkas sedang diproses oleh tim HR.',3,'2026-11-20 02:24:00'),
(64,27,'wawancara','Selamat, Anda lolos ke tahap wawancara.',3,'2026-11-21 05:24:00'),
(65,28,'dikirim','Lamaran dikirim oleh pelamar.',32,'2026-11-14 12:10:00'),
(66,28,'diproses','Berkas sedang diproses oleh tim HR.',8,'2026-11-15 08:10:00'),
(67,28,'wawancara','Selamat, Anda lolos ke tahap wawancara.',8,'2026-11-16 01:10:00'),
(68,28,'diterima','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.',8,'2026-11-17 07:10:00'),
(69,29,'dikirim','Lamaran dikirim oleh pelamar.',32,'2026-12-06 13:07:00'),
(70,29,'diproses','Berkas sedang diproses oleh tim HR.',15,'2026-12-08 02:07:00'),
(71,30,'dikirim','Lamaran dikirim oleh pelamar.',33,'2026-12-02 12:04:00'),
(72,30,'diproses','Berkas sedang diproses oleh tim HR.',6,'2026-12-03 00:04:00'),
(73,30,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',6,'2026-12-03 14:04:00'),
(74,31,'dikirim','Lamaran dikirim oleh pelamar.',34,'2026-12-09 10:59:00'),
(75,31,'diproses','Berkas sedang diproses oleh tim HR.',15,'2026-12-10 00:42:00'),
(76,31,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',15,'2026-12-10 00:57:00'),
(77,32,'dikirim','Lamaran dikirim oleh pelamar.',34,'2026-11-27 03:43:00'),
(78,32,'diproses','Berkas sedang diproses oleh tim HR.',13,'2026-11-28 14:43:00'),
(79,32,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',13,'2026-11-29 03:43:00'),
(80,33,'dikirim','Lamaran dikirim oleh pelamar.',34,'2026-12-03 03:54:00'),
(81,34,'dikirim','Lamaran dikirim oleh pelamar.',35,'2026-12-04 05:13:00'),
(82,35,'dikirim','Lamaran dikirim oleh pelamar.',35,'2026-11-29 12:28:00'),
(83,35,'diproses','Berkas sedang diproses oleh tim HR.',3,'2026-11-30 03:28:00'),
(84,36,'dikirim','Lamaran dikirim oleh pelamar.',35,'2026-11-25 05:39:00'),
(85,37,'dikirim','Lamaran dikirim oleh pelamar.',36,'2026-11-28 10:25:00'),
(86,37,'diproses','Berkas sedang diproses oleh tim HR.',14,'2026-11-29 15:25:00'),
(87,37,'wawancara','Selamat, Anda lolos ke tahap wawancara.',14,'2026-11-30 19:25:00'),
(88,38,'dikirim','Lamaran dikirim oleh pelamar.',36,'2026-12-02 03:50:00'),
(89,38,'diproses','Berkas sedang diproses oleh tim HR.',8,'2026-12-02 18:50:00'),
(90,38,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',8,'2026-12-03 19:50:00'),
(91,39,'dikirim','Lamaran dikirim oleh pelamar.',36,'2026-12-02 04:31:00'),
(92,39,'diproses','Berkas sedang diproses oleh tim HR.',7,'2026-12-03 05:31:00'),
(93,39,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',7,'2026-12-03 15:31:00'),
(94,40,'dikirim','Lamaran dikirim oleh pelamar.',37,'2026-11-25 08:57:00'),
(95,40,'diproses','Berkas sedang diproses oleh tim HR.',2,'2026-11-26 00:57:00'),
(96,40,'wawancara','Selamat, Anda lolos ke tahap wawancara.',2,'2026-11-27 02:57:00'),
(97,41,'dikirim','Lamaran dikirim oleh pelamar.',37,'2026-12-09 13:58:00'),
(98,42,'dikirim','Lamaran dikirim oleh pelamar.',38,'2026-11-27 04:46:00'),
(99,42,'diproses','Berkas sedang diproses oleh tim HR.',9,'2026-11-27 16:46:00'),
(100,43,'dikirim','Lamaran dikirim oleh pelamar.',39,'2026-11-26 04:46:00'),
(101,43,'diproses','Berkas sedang diproses oleh tim HR.',7,'2026-11-26 22:46:00'),
(102,43,'wawancara','Selamat, Anda lolos ke tahap wawancara.',7,'2026-11-28 04:46:00'),
(103,44,'dikirim','Lamaran dikirim oleh pelamar.',39,'2026-11-22 09:18:00'),
(104,44,'diproses','Berkas sedang diproses oleh tim HR.',3,'2026-11-23 13:18:00'),
(105,44,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',3,'2026-11-25 05:18:00'),
(106,45,'dikirim','Lamaran dikirim oleh pelamar.',39,'2026-12-07 05:11:00'),
(107,46,'dikirim','Lamaran dikirim oleh pelamar.',39,'2026-12-04 04:52:00'),
(108,47,'dikirim','Lamaran dikirim oleh pelamar.',40,'2026-12-02 11:45:00'),
(109,48,'dikirim','Lamaran dikirim oleh pelamar.',40,'2026-12-04 13:46:00'),
(110,48,'diproses','Berkas sedang diproses oleh tim HR.',6,'2026-12-05 20:46:00'),
(111,48,'wawancara','Selamat, Anda lolos ke tahap wawancara.',6,'2026-12-07 12:46:00'),
(112,49,'dikirim','Lamaran dikirim oleh pelamar.',41,'2026-11-25 04:38:00'),
(113,49,'diproses','Berkas sedang diproses oleh tim HR.',14,'2026-11-26 19:38:00'),
(114,49,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',14,'2026-11-27 13:38:00'),
(115,50,'dikirim','Lamaran dikirim oleh pelamar.',41,'2026-11-22 05:46:00'),
(116,50,'diproses','Berkas sedang diproses oleh tim HR.',3,'2026-11-23 08:46:00'),
(117,50,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',3,'2026-11-24 10:46:00'),
(118,51,'dikirim','Lamaran dikirim oleh pelamar.',42,'2026-11-21 05:59:00'),
(119,52,'dikirim','Lamaran dikirim oleh pelamar.',43,'2026-12-09 07:56:00'),
(120,53,'dikirim','Lamaran dikirim oleh pelamar.',43,'2026-11-15 09:19:00'),
(121,54,'dikirim','Lamaran dikirim oleh pelamar.',43,'2026-11-28 07:59:00'),
(122,55,'dikirim','Lamaran dikirim oleh pelamar.',44,'2026-11-29 07:53:00'),
(123,55,'diproses','Berkas sedang diproses oleh tim HR.',9,'2026-11-29 19:53:00'),
(124,55,'wawancara','Selamat, Anda lolos ke tahap wawancara.',9,'2026-11-30 03:53:00'),
(125,55,'diterima','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.',9,'2026-12-01 11:53:00'),
(126,56,'dikirim','Lamaran dikirim oleh pelamar.',44,'2026-12-02 12:19:00'),
(127,56,'diproses','Berkas sedang diproses oleh tim HR.',5,'2026-12-04 03:19:00'),
(128,56,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',5,'2026-12-04 10:19:00'),
(129,57,'dikirim','Lamaran dikirim oleh pelamar.',45,'2026-12-04 07:15:00'),
(130,57,'diproses','Berkas sedang diproses oleh tim HR.',5,'2026-12-05 01:15:00'),
(131,57,'wawancara','Selamat, Anda lolos ke tahap wawancara.',5,'2026-12-06 10:15:00'),
(132,58,'dikirim','Lamaran dikirim oleh pelamar.',45,'2026-11-23 03:35:00'),
(133,58,'diproses','Berkas sedang diproses oleh tim HR.',2,'2026-11-23 22:35:00'),
(134,59,'dikirim','Lamaran dikirim oleh pelamar.',45,'2026-12-01 10:40:00'),
(135,59,'diproses','Berkas sedang diproses oleh tim HR.',6,'2026-12-01 17:40:00'),
(136,59,'wawancara','Selamat, Anda lolos ke tahap wawancara.',6,'2026-12-02 14:40:00'),
(137,60,'dikirim','Lamaran dikirim oleh pelamar.',46,'2026-11-23 01:48:00'),
(138,60,'diproses','Berkas sedang diproses oleh tim HR.',9,'2026-11-24 08:48:00'),
(139,61,'dikirim','Lamaran dikirim oleh pelamar.',46,'2026-12-03 02:50:00'),
(140,62,'dikirim','Lamaran dikirim oleh pelamar.',47,'2026-11-22 02:19:00'),
(141,62,'diproses','Berkas sedang diproses oleh tim HR.',2,'2026-11-23 08:19:00'),
(142,63,'dikirim','Lamaran dikirim oleh pelamar.',47,'2026-11-25 12:19:00'),
(143,63,'dibatalkan','Lamaran dibatalkan oleh pelamar.',47,'2026-11-26 20:19:00'),
(144,64,'dikirim','Lamaran dikirim oleh pelamar.',48,'2026-11-25 13:10:00'),
(145,64,'diproses','Berkas sedang diproses oleh tim HR.',5,'2026-11-26 01:10:00'),
(146,64,'wawancara','Selamat, Anda lolos ke tahap wawancara.',5,'2026-11-26 08:10:00'),
(147,64,'diterima','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.',5,'2026-11-27 02:10:00'),
(148,65,'dikirim','Lamaran dikirim oleh pelamar.',48,'2026-12-08 01:03:00'),
(149,65,'diproses','Berkas sedang diproses oleh tim HR.',10,'2026-12-08 10:03:00'),
(150,65,'wawancara','Selamat, Anda lolos ke tahap wawancara.',10,'2026-12-09 20:03:00'),
(151,66,'dikirim','Lamaran dikirim oleh pelamar.',49,'2026-11-27 06:37:00'),
(152,66,'diproses','Berkas sedang diproses oleh tim HR.',6,'2026-11-28 20:37:00'),
(153,67,'dikirim','Lamaran dikirim oleh pelamar.',50,'2026-11-29 12:55:00'),
(154,67,'diproses','Berkas sedang diproses oleh tim HR.',6,'2026-11-30 13:55:00'),
(155,68,'dikirim','Lamaran dikirim oleh pelamar.',50,'2026-12-06 04:02:00'),
(156,68,'diproses','Berkas sedang diproses oleh tim HR.',11,'2026-12-07 11:02:00'),
(157,69,'dikirim','Lamaran dikirim oleh pelamar.',50,'2026-11-27 11:57:00'),
(158,69,'diproses','Berkas sedang diproses oleh tim HR.',7,'2026-11-28 15:57:00'),
(159,69,'wawancara','Selamat, Anda lolos ke tahap wawancara.',7,'2026-11-29 04:57:00'),
(160,69,'diterima','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.',7,'2026-11-30 13:57:00'),
(161,70,'dikirim','Lamaran dikirim oleh pelamar.',50,'2026-11-21 02:42:00'),
(162,70,'diproses','Berkas sedang diproses oleh tim HR.',9,'2026-11-22 01:42:00'),
(163,70,'wawancara','Selamat, Anda lolos ke tahap wawancara.',9,'2026-11-23 09:42:00'),
(164,71,'dikirim','Lamaran dikirim oleh pelamar.',51,'2026-11-14 09:03:00'),
(165,71,'diproses','Berkas sedang diproses oleh tim HR.',17,'2026-11-14 19:03:00'),
(166,71,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',17,'2026-11-15 12:03:00'),
(167,72,'dikirim','Lamaran dikirim oleh pelamar.',51,'2026-12-09 13:12:00'),
(168,72,'diproses','Berkas sedang diproses oleh tim HR.',4,'2026-12-10 00:42:00'),
(169,72,'wawancara','Selamat, Anda lolos ke tahap wawancara.',4,'2026-12-10 00:57:00'),
(170,73,'dikirim','Lamaran dikirim oleh pelamar.',51,'2026-11-28 01:09:00'),
(171,73,'diproses','Berkas sedang diproses oleh tim HR.',9,'2026-11-28 22:09:00'),
(172,74,'dikirim','Lamaran dikirim oleh pelamar.',52,'2026-11-24 03:00:00'),
(173,74,'diproses','Berkas sedang diproses oleh tim HR.',14,'2026-11-25 13:00:00'),
(174,75,'dikirim','Lamaran dikirim oleh pelamar.',52,'2026-11-14 11:59:00'),
(175,76,'dikirim','Lamaran dikirim oleh pelamar.',52,'2026-12-04 12:52:00'),
(176,76,'diproses','Berkas sedang diproses oleh tim HR.',17,'2026-12-04 23:52:00'),
(177,76,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',17,'2026-12-05 08:52:00'),
(178,77,'dikirim','Lamaran dikirim oleh pelamar.',53,'2026-11-27 13:48:00'),
(179,78,'dikirim','Lamaran dikirim oleh pelamar.',53,'2026-11-15 11:45:00'),
(180,78,'diproses','Berkas sedang diproses oleh tim HR.',19,'2026-11-15 23:45:00'),
(181,78,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',19,'2026-11-17 11:45:00'),
(182,79,'dikirim','Lamaran dikirim oleh pelamar.',54,'2026-11-24 11:53:00'),
(183,80,'dikirim','Lamaran dikirim oleh pelamar.',54,'2026-11-19 12:04:00'),
(184,80,'diproses','Berkas sedang diproses oleh tim HR.',9,'2026-11-20 16:04:00'),
(185,80,'wawancara','Selamat, Anda lolos ke tahap wawancara.',9,'2026-11-20 22:04:00'),
(186,80,'diterima','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.',9,'2026-11-22 11:04:00'),
(187,81,'dikirim','Lamaran dikirim oleh pelamar.',54,'2026-11-15 12:40:00'),
(188,81,'diproses','Berkas sedang diproses oleh tim HR.',19,'2026-11-16 10:40:00'),
(189,81,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',19,'2026-11-16 22:40:00'),
(190,82,'dikirim','Lamaran dikirim oleh pelamar.',54,'2026-11-28 12:04:00'),
(191,82,'diproses','Berkas sedang diproses oleh tim HR.',19,'2026-11-29 06:04:00'),
(192,82,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',19,'2026-11-29 12:04:00'),
(193,83,'dikirim','Lamaran dikirim oleh pelamar.',55,'2026-12-03 02:10:00'),
(194,83,'dibatalkan','Lamaran dibatalkan oleh pelamar.',55,'2026-12-04 14:10:00'),
(195,84,'dikirim','Lamaran dikirim oleh pelamar.',55,'2026-12-02 08:04:00'),
(196,84,'diproses','Berkas sedang diproses oleh tim HR.',6,'2026-12-02 21:04:00'),
(197,84,'wawancara','Selamat, Anda lolos ke tahap wawancara.',6,'2026-12-04 13:04:00'),
(198,84,'diterima','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.',6,'2026-12-05 10:04:00'),
(199,85,'dikirim','Lamaran dikirim oleh pelamar.',56,'2026-12-01 09:59:00'),
(200,85,'diproses','Berkas sedang diproses oleh tim HR.',12,'2026-12-02 21:59:00'),
(201,85,'wawancara','Selamat, Anda lolos ke tahap wawancara.',12,'2026-12-03 18:59:00'),
(202,86,'dikirim','Lamaran dikirim oleh pelamar.',57,'2026-11-20 04:50:00'),
(203,87,'dikirim','Lamaran dikirim oleh pelamar.',57,'2026-11-27 11:29:00'),
(204,87,'diproses','Berkas sedang diproses oleh tim HR.',3,'2026-11-27 23:29:00'),
(205,87,'wawancara','Selamat, Anda lolos ke tahap wawancara.',3,'2026-11-28 21:29:00'),
(206,87,'diterima','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.',3,'2026-11-29 21:29:00'),
(207,88,'dikirim','Lamaran dikirim oleh pelamar.',57,'2026-12-07 09:56:00'),
(208,88,'diproses','Berkas sedang diproses oleh tim HR.',10,'2026-12-08 14:56:00'),
(209,88,'wawancara','Selamat, Anda lolos ke tahap wawancara.',10,'2026-12-10 00:57:00'),
(210,89,'dikirim','Lamaran dikirim oleh pelamar.',57,'2026-11-26 13:41:00'),
(211,89,'diproses','Berkas sedang diproses oleh tim HR.',5,'2026-11-27 16:41:00'),
(212,89,'wawancara','Selamat, Anda lolos ke tahap wawancara.',5,'2026-11-29 07:41:00'),
(213,90,'dikirim','Lamaran dikirim oleh pelamar.',58,'2026-11-27 06:10:00'),
(214,90,'diproses','Berkas sedang diproses oleh tim HR.',2,'2026-11-28 18:10:00'),
(215,90,'wawancara','Selamat, Anda lolos ke tahap wawancara.',2,'2026-11-29 16:10:00'),
(216,91,'dikirim','Lamaran dikirim oleh pelamar.',58,'2026-11-16 13:06:00'),
(217,91,'diproses','Berkas sedang diproses oleh tim HR.',11,'2026-11-17 22:06:00'),
(218,92,'dikirim','Lamaran dikirim oleh pelamar.',59,'2026-11-19 13:19:00'),
(219,92,'diproses','Berkas sedang diproses oleh tim HR.',3,'2026-11-21 02:19:00'),
(220,92,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',3,'2026-11-22 08:19:00'),
(221,93,'dikirim','Lamaran dikirim oleh pelamar.',60,'2026-12-02 01:42:00'),
(222,93,'diproses','Berkas sedang diproses oleh tim HR.',5,'2026-12-02 07:42:00'),
(223,94,'dikirim','Lamaran dikirim oleh pelamar.',60,'2026-12-05 12:12:00'),
(224,95,'dikirim','Lamaran dikirim oleh pelamar.',60,'2026-11-27 08:48:00'),
(225,95,'diproses','Berkas sedang diproses oleh tim HR.',9,'2026-11-27 14:48:00'),
(226,95,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',9,'2026-11-28 08:48:00'),
(227,96,'dikirim','Lamaran dikirim oleh pelamar.',61,'2026-11-29 06:50:00'),
(228,96,'diproses','Berkas sedang diproses oleh tim HR.',9,'2026-11-30 05:50:00'),
(229,96,'wawancara','Selamat, Anda lolos ke tahap wawancara.',9,'2026-12-01 05:50:00'),
(230,96,'diterima','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.',9,'2026-12-01 19:50:00'),
(231,97,'dikirim','Lamaran dikirim oleh pelamar.',61,'2026-12-02 07:24:00'),
(232,98,'dikirim','Lamaran dikirim oleh pelamar.',61,'2026-11-21 04:28:00'),
(233,98,'diproses','Berkas sedang diproses oleh tim HR.',10,'2026-11-21 11:28:00'),
(234,98,'wawancara','Selamat, Anda lolos ke tahap wawancara.',10,'2026-11-22 16:28:00'),
(235,98,'diterima','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.',10,'2026-11-23 07:28:00'),
(236,99,'dikirim','Lamaran dikirim oleh pelamar.',61,'2026-11-20 04:50:00'),
(237,100,'dikirim','Lamaran dikirim oleh pelamar.',62,'2026-12-02 13:16:00'),
(238,100,'diproses','Berkas sedang diproses oleh tim HR.',12,'2026-12-04 03:16:00'),
(239,101,'dikirim','Lamaran dikirim oleh pelamar.',63,'2026-11-16 12:17:00'),
(240,101,'dibatalkan','Lamaran dibatalkan oleh pelamar.',63,'2026-11-16 19:17:00'),
(241,102,'dikirim','Lamaran dikirim oleh pelamar.',63,'2026-11-27 07:11:00'),
(242,102,'diproses','Berkas sedang diproses oleh tim HR.',2,'2026-11-28 20:11:00'),
(243,102,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',2,'2026-11-30 00:11:00'),
(244,103,'dikirim','Lamaran dikirim oleh pelamar.',64,'2026-12-05 09:09:00'),
(245,104,'dikirim','Lamaran dikirim oleh pelamar.',64,'2026-11-23 02:13:00'),
(246,104,'diproses','Berkas sedang diproses oleh tim HR.',10,'2026-11-23 11:13:00'),
(247,105,'dikirim','Lamaran dikirim oleh pelamar.',65,'2026-11-19 03:07:00'),
(248,105,'dibatalkan','Lamaran dibatalkan oleh pelamar.',65,'2026-11-20 16:07:00'),
(249,106,'dikirim','Lamaran dikirim oleh pelamar.',65,'2026-12-02 09:48:00'),
(250,107,'dikirim','Lamaran dikirim oleh pelamar.',65,'2026-11-28 09:05:00'),
(251,108,'dikirim','Lamaran dikirim oleh pelamar.',65,'2026-11-18 06:58:00'),
(252,108,'dibatalkan','Lamaran dibatalkan oleh pelamar.',65,'2026-11-19 19:58:00'),
(253,109,'dikirim','Lamaran dikirim oleh pelamar.',66,'2026-12-06 07:04:00'),
(254,109,'dibatalkan','Lamaran dibatalkan oleh pelamar.',66,'2026-12-07 10:04:00'),
(255,110,'dikirim','Lamaran dikirim oleh pelamar.',66,'2026-12-09 17:12:00'),
(256,110,'diproses','Berkas sedang diproses oleh tim HR.',2,'2026-12-10 00:57:00'),
(257,111,'dikirim','Lamaran dikirim oleh pelamar.',67,'2026-11-26 06:31:00'),
(258,111,'diproses','Berkas sedang diproses oleh tim HR.',19,'2026-11-27 16:31:00'),
(259,111,'wawancara','Selamat, Anda lolos ke tahap wawancara.',19,'2026-11-28 14:31:00'),
(260,112,'dikirim','Lamaran dikirim oleh pelamar.',67,'2026-11-30 01:37:00'),
(261,113,'dikirim','Lamaran dikirim oleh pelamar.',68,'2026-12-05 10:58:00'),
(262,114,'dikirim','Lamaran dikirim oleh pelamar.',69,'2026-12-03 07:40:00'),
(263,115,'dikirim','Lamaran dikirim oleh pelamar.',69,'2026-11-29 13:18:00'),
(264,116,'dikirim','Lamaran dikirim oleh pelamar.',69,'2026-11-20 06:42:00'),
(265,116,'diproses','Berkas sedang diproses oleh tim HR.',8,'2026-11-21 17:42:00'),
(266,116,'wawancara','Selamat, Anda lolos ke tahap wawancara.',8,'2026-11-22 15:42:00'),
(267,116,'diterima','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.',8,'2026-11-23 03:42:00'),
(268,117,'dikirim','Lamaran dikirim oleh pelamar.',69,'2026-11-25 08:09:00'),
(269,118,'dikirim','Lamaran dikirim oleh pelamar.',70,'2026-11-27 12:53:00'),
(270,118,'diproses','Berkas sedang diproses oleh tim HR.',14,'2026-11-27 23:53:00'),
(271,118,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',14,'2026-11-28 20:53:00'),
(272,119,'dikirim','Lamaran dikirim oleh pelamar.',70,'2026-11-28 03:24:00'),
(273,119,'diproses','Berkas sedang diproses oleh tim HR.',14,'2026-11-28 23:24:00'),
(274,119,'wawancara','Selamat, Anda lolos ke tahap wawancara.',14,'2026-11-30 01:24:00'),
(275,120,'dikirim','Lamaran dikirim oleh pelamar.',71,'2026-12-09 04:33:00'),
(276,120,'diproses','Berkas sedang diproses oleh tim HR.',7,'2026-12-10 00:27:00'),
(277,120,'wawancara','Selamat, Anda lolos ke tahap wawancara.',7,'2026-12-10 00:42:00'),
(278,120,'diterima','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.',7,'2026-12-10 00:57:00'),
(279,121,'dikirim','Lamaran dikirim oleh pelamar.',71,'2026-11-18 12:14:00'),
(280,122,'dikirim','Lamaran dikirim oleh pelamar.',72,'2026-12-09 16:12:00'),
(281,123,'dikirim','Lamaran dikirim oleh pelamar.',72,'2026-12-05 12:59:00'),
(282,123,'diproses','Berkas sedang diproses oleh tim HR.',16,'2026-12-06 21:59:00'),
(283,124,'dikirim','Lamaran dikirim oleh pelamar.',72,'2026-11-28 13:46:00'),
(284,124,'diproses','Berkas sedang diproses oleh tim HR.',9,'2026-11-30 02:46:00'),
(285,124,'wawancara','Selamat, Anda lolos ke tahap wawancara.',9,'2026-12-01 02:46:00'),
(286,125,'dikirim','Lamaran dikirim oleh pelamar.',73,'2026-12-08 04:05:00'),
(287,125,'diproses','Berkas sedang diproses oleh tim HR.',15,'2026-12-08 14:05:00'),
(288,126,'dikirim','Lamaran dikirim oleh pelamar.',74,'2026-11-17 09:45:00'),
(289,126,'diproses','Berkas sedang diproses oleh tim HR.',8,'2026-11-18 03:45:00'),
(290,126,'wawancara','Selamat, Anda lolos ke tahap wawancara.',8,'2026-11-19 08:45:00'),
(291,127,'dikirim','Lamaran dikirim oleh pelamar.',75,'2026-11-25 01:39:00'),
(292,127,'diproses','Berkas sedang diproses oleh tim HR.',7,'2026-11-26 00:39:00'),
(293,127,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',7,'2026-11-26 23:39:00'),
(294,128,'dikirim','Lamaran dikirim oleh pelamar.',75,'2026-11-16 13:43:00'),
(295,128,'diproses','Berkas sedang diproses oleh tim HR.',19,'2026-11-18 01:43:00'),
(296,129,'dikirim','Lamaran dikirim oleh pelamar.',75,'2026-12-03 01:00:00'),
(297,130,'dikirim','Lamaran dikirim oleh pelamar.',76,'2026-12-09 13:54:00'),
(298,131,'dikirim','Lamaran dikirim oleh pelamar.',76,'2026-11-28 01:18:00'),
(299,131,'diproses','Berkas sedang diproses oleh tim HR.',2,'2026-11-29 08:18:00'),
(300,131,'wawancara','Selamat, Anda lolos ke tahap wawancara.',2,'2026-11-30 16:18:00'),
(301,132,'dikirim','Lamaran dikirim oleh pelamar.',76,'2026-11-22 04:15:00'),
(302,132,'diproses','Berkas sedang diproses oleh tim HR.',2,'2026-11-23 15:15:00'),
(303,132,'wawancara','Selamat, Anda lolos ke tahap wawancara.',2,'2026-11-24 19:15:00'),
(304,132,'diterima','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.',2,'2026-11-25 16:15:00'),
(305,133,'dikirim','Lamaran dikirim oleh pelamar.',76,'2026-11-23 11:49:00'),
(306,133,'diproses','Berkas sedang diproses oleh tim HR.',10,'2026-11-24 18:49:00'),
(307,134,'dikirim','Lamaran dikirim oleh pelamar.',77,'2026-11-19 01:11:00'),
(308,134,'diproses','Berkas sedang diproses oleh tim HR.',13,'2026-11-20 04:11:00'),
(309,134,'wawancara','Selamat, Anda lolos ke tahap wawancara.',13,'2026-11-20 11:11:00'),
(310,135,'dikirim','Lamaran dikirim oleh pelamar.',78,'2026-12-02 01:11:00'),
(311,135,'diproses','Berkas sedang diproses oleh tim HR.',8,'2026-12-03 01:11:00'),
(312,135,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',8,'2026-12-03 10:11:00'),
(313,136,'dikirim','Lamaran dikirim oleh pelamar.',78,'2026-12-07 05:21:00'),
(314,136,'diproses','Berkas sedang diproses oleh tim HR.',10,'2026-12-08 03:21:00'),
(315,136,'wawancara','Selamat, Anda lolos ke tahap wawancara.',10,'2026-12-09 09:21:00'),
(316,136,'diterima','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.',10,'2026-12-10 00:57:00'),
(317,137,'dikirim','Lamaran dikirim oleh pelamar.',78,'2026-11-25 12:59:00'),
(318,137,'diproses','Berkas sedang diproses oleh tim HR.',14,'2026-11-26 21:59:00'),
(319,137,'wawancara','Selamat, Anda lolos ke tahap wawancara.',14,'2026-11-27 11:59:00'),
(320,137,'diterima','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.',14,'2026-11-28 11:59:00'),
(321,138,'dikirim','Lamaran dikirim oleh pelamar.',79,'2026-12-05 12:01:00'),
(322,138,'diproses','Berkas sedang diproses oleh tim HR.',16,'2026-12-05 23:01:00'),
(323,138,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',16,'2026-12-06 16:01:00'),
(324,139,'dikirim','Lamaran dikirim oleh pelamar.',79,'2026-11-28 02:58:00'),
(325,139,'dibatalkan','Lamaran dibatalkan oleh pelamar.',79,'2026-11-28 15:58:00'),
(326,140,'dikirim','Lamaran dikirim oleh pelamar.',79,'2026-11-24 05:26:00'),
(327,140,'diproses','Berkas sedang diproses oleh tim HR.',7,'2026-11-24 13:26:00'),
(328,140,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',7,'2026-11-25 07:26:00'),
(329,141,'dikirim','Lamaran dikirim oleh pelamar.',80,'2026-11-22 09:11:00'),
(330,142,'dikirim','Lamaran dikirim oleh pelamar.',80,'2026-11-23 07:32:00'),
(331,142,'dibatalkan','Lamaran dibatalkan oleh pelamar.',80,'2026-11-24 17:32:00'),
(332,143,'dikirim','Lamaran dikirim oleh pelamar.',80,'2026-12-03 07:39:00'),
(333,143,'dibatalkan','Lamaran dibatalkan oleh pelamar.',80,'2026-12-03 13:39:00'),
(334,144,'dikirim','Lamaran dikirim oleh pelamar.',81,'2026-12-09 01:12:00'),
(335,144,'diproses','Berkas sedang diproses oleh tim HR.',2,'2026-12-10 00:42:00'),
(336,144,'ditolak','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.',2,'2026-12-10 00:57:00'),
(337,145,'dikirim','Lamaran dikirim oleh pelamar.',81,'2026-11-26 06:02:00'),
(338,145,'diproses','Berkas sedang diproses oleh tim HR.',2,'2026-11-26 15:02:00'),
(339,145,'wawancara','Selamat, Anda lolos ke tahap wawancara.',2,'2026-11-28 07:02:00');
/*!40000 ALTER TABLE `application_status_histories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `applications`
--

DROP TABLE IF EXISTS `applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `applications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `seeker_profile_id` bigint(20) unsigned NOT NULL,
  `job_posting_id` bigint(20) unsigned NOT NULL,
  `status` enum('dikirim','diproses','wawancara','diterima','ditolak','dibatalkan') NOT NULL DEFAULT 'dikirim',
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `cover_letter` text DEFAULT NULL,
  `note` text DEFAULT NULL,
  `cv_path` varchar(255) NOT NULL,
  `cv_original_name` varchar(255) DEFAULT NULL,
  `interview_at` datetime DEFAULT NULL,
  `interview_location` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `applications_seeker_profile_id_job_posting_id_unique` (`seeker_profile_id`,`job_posting_id`),
  UNIQUE KEY `applications_code_unique` (`code`),
  KEY `applications_job_posting_id_foreign` (`job_posting_id`),
  KEY `applications_status_index` (`status`),
  CONSTRAINT `applications_job_posting_id_foreign` FOREIGN KEY (`job_posting_id`) REFERENCES `job_postings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `applications_seeker_profile_id_foreign` FOREIGN KEY (`seeker_profile_id`) REFERENCES `seeker_profiles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=146 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `applications`
--

LOCK TABLES `applications` WRITE;
/*!40000 ALTER TABLE `applications` DISABLE KEYS */;
INSERT INTO `applications` VALUES
(1,'JC-261126-EA7DA',1,12,'wawancara','2026-11-26 04:28:00','Dengan hormat,\n\nSaya Achmad Najwa ingin melamar posisi Data Analyst di PT Kilat Logistik Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAchmad Najwa','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-achmad-najwa-1.pdf','CV_Achmad_Najwa.pdf','2026-12-16 13:00:00','Kantor PT Kilat Logistik Nusantara','2026-11-26 04:28:00','2026-11-27 17:28:00'),
(2,'JC-261204-5EEC2',1,36,'diproses','2026-12-04 01:19:00','Dengan hormat,\n\nSaya Achmad Najwa ingin melamar posisi Data Analyst di PT Ruang Belajar Kita. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAchmad Najwa','Berkas sedang diproses oleh tim HR.','cvs/contoh-achmad-najwa-1.pdf','CV_Achmad_Najwa.pdf',NULL,NULL,'2026-12-04 01:19:00','2026-12-04 21:19:00'),
(3,'JC-261206-AC43B',1,50,'dikirim','2026-12-06 04:19:00','Dengan hormat,\n\nSaya Achmad Najwa ingin melamar posisi Junior Data Analyst di PT Celebes Teknologi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAchmad Najwa',NULL,'cvs/contoh-achmad-najwa-1.pdf','CV_Achmad_Najwa.pdf',NULL,NULL,'2026-12-06 04:19:00','2026-12-06 04:19:00'),
(4,'JC-261128-B25A4',1,8,'ditolak','2026-11-28 07:41:00','Dengan hormat,\n\nSaya Achmad Najwa ingin melamar posisi Magang Junior Data Analyst di PT Data Insight Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAchmad Najwa','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-achmad-najwa-1.pdf','CV_Achmad_Najwa.pdf',NULL,NULL,'2026-11-28 07:41:00','2026-11-29 16:41:00'),
(5,'JC-261126-C5C24',2,12,'dibatalkan','2026-11-26 07:59:00','Dengan hormat,\n\nSaya Siti Saputra ingin melamar posisi Data Analyst di PT Kilat Logistik Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nSiti Saputra',NULL,'cvs/contoh-siti-saputra-2.pdf','CV_Siti_Saputra.pdf',NULL,NULL,'2026-11-26 07:59:00','2026-11-27 05:59:00'),
(6,'JC-261203-C96E2',2,14,'ditolak','2026-12-03 04:24:00','Dengan hormat,\n\nSaya Siti Saputra ingin melamar posisi Backend Developer di PT Kilat Logistik Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nSiti Saputra','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-siti-saputra-2.pdf','CV_Siti_Saputra.pdf',NULL,NULL,'2026-12-03 04:24:00','2026-12-06 07:24:00'),
(7,'JC-261124-A6C3B',3,12,'wawancara','2026-11-24 04:43:00','Dengan hormat,\n\nSaya Budi Wibowo ingin melamar posisi Data Analyst di PT Kilat Logistik Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nBudi Wibowo','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-budi-wibowo-3.pdf','CV_Budi_Wibowo.pdf','2026-12-11 14:00:00','Kantor PT Kilat Logistik Nusantara','2026-11-24 04:43:00','2026-11-25 09:43:00'),
(8,'JC-261130-51DE7',3,24,'diproses','2026-11-30 03:07:00','Dengan hormat,\n\nSaya Budi Wibowo ingin melamar posisi Data Scientist di PT Belanja Mudah Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nBudi Wibowo','Berkas sedang diproses oleh tim HR.','cvs/contoh-budi-wibowo-3.pdf','CV_Budi_Wibowo.pdf',NULL,NULL,'2026-11-30 03:07:00','2026-12-01 06:07:00'),
(9,'JC-261129-C7B0E',3,19,'wawancara','2026-11-29 08:56:00','Dengan hormat,\n\nSaya Budi Wibowo ingin melamar posisi Data Scientist di PT Bank Digital Sejahtera. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nBudi Wibowo','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-budi-wibowo-3.pdf','CV_Budi_Wibowo.pdf','2026-12-15 09:00:00','Kantor PT Bank Digital Sejahtera','2026-11-29 08:56:00','2026-12-01 12:56:00'),
(10,'JC-261203-37B6D',4,15,'diterima','2026-12-03 13:02:00','Dengan hormat,\n\nSaya Dewi Rahmawati ingin melamar posisi Backend Developer di PT Bayar Cepat Teknologi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nDewi Rahmawati','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.','cvs/contoh-dewi-rahmawati-4.pdf','CV_Dewi_Rahmawati.pdf',NULL,NULL,'2026-12-03 13:02:00','2026-12-07 04:02:00'),
(11,'JC-261122-C9E6E',4,1,'diproses','2026-11-22 13:09:00','Dengan hormat,\n\nSaya Dewi Rahmawati ingin melamar posisi Backend Developer di PT Nusantara Digital Solusi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nDewi Rahmawati','Berkas sedang diproses oleh tim HR.','cvs/contoh-dewi-rahmawati-4.pdf','CV_Dewi_Rahmawati.pdf',NULL,NULL,'2026-11-22 13:09:00','2026-11-23 00:09:00'),
(12,'JC-261204-87D0B',4,14,'diproses','2026-12-04 02:23:00','Dengan hormat,\n\nSaya Dewi Rahmawati ingin melamar posisi Backend Developer di PT Kilat Logistik Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nDewi Rahmawati','Berkas sedang diproses oleh tim HR.','cvs/contoh-dewi-rahmawati-4.pdf','CV_Dewi_Rahmawati.pdf',NULL,NULL,'2026-12-04 02:23:00','2026-12-04 22:23:00'),
(13,'JC-261124-74BDE',5,1,'wawancara','2026-11-24 10:05:00','Dengan hormat,\n\nSaya Rizky Wulandari ingin melamar posisi Backend Developer di PT Nusantara Digital Solusi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nRizky Wulandari','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-rizky-wulandari-5.pdf','CV_Rizky_Wulandari.pdf','2026-12-14 09:00:00','Kantor PT Nusantara Digital Solusi','2026-11-24 10:05:00','2026-11-26 10:05:00'),
(14,'JC-261124-C3586',5,21,'diproses','2026-11-24 06:57:00','Dengan hormat,\n\nSaya Rizky Wulandari ingin melamar posisi Senior Software Engineer di PT Bank Digital Sejahtera. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nRizky Wulandari','Berkas sedang diproses oleh tim HR.','cvs/contoh-rizky-wulandari-5.pdf','CV_Rizky_Wulandari.pdf',NULL,NULL,'2026-11-24 06:57:00','2026-11-24 13:57:00'),
(15,'JC-261116-B88F8',5,23,'diproses','2026-11-16 13:31:00','Dengan hormat,\n\nSaya Rizky Wulandari ingin melamar posisi Fullstack Developer di PT Belanja Mudah Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nRizky Wulandari','Berkas sedang diproses oleh tim HR.','cvs/contoh-rizky-wulandari-5.pdf','CV_Rizky_Wulandari.pdf',NULL,NULL,'2026-11-16 13:31:00','2026-11-16 23:31:00'),
(16,'JC-261201-A78A6',6,16,'diterima','2026-12-01 01:19:00','Dengan hormat,\n\nSaya Nur Utami ingin melamar posisi Mobile Developer di PT Bayar Cepat Teknologi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nNur Utami','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.','cvs/contoh-nur-utami-6.pdf','CV_Nur_Utami.pdf',NULL,NULL,'2026-12-01 01:19:00','2026-12-03 17:19:00'),
(17,'JC-261210-EFF32',7,11,'diproses','2026-12-09 21:12:00','Dengan hormat,\n\nSaya Fajar Santoso ingin melamar posisi Security Engineer di PT Garuda Siber Aman. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nFajar Santoso','Berkas sedang diproses oleh tim HR.','cvs/contoh-fajar-santoso-7.pdf','CV_Fajar_Santoso.pdf',NULL,NULL,'2026-12-09 21:12:00','2026-12-10 00:57:00'),
(18,'JC-261128-7D718',7,58,'dikirim','2026-11-28 10:32:00','Dengan hormat,\n\nSaya Fajar Santoso ingin melamar posisi Penetration Tester di PT Investasi Pintar Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nFajar Santoso',NULL,'cvs/contoh-fajar-santoso-7.pdf','CV_Fajar_Santoso.pdf',NULL,NULL,'2026-11-28 10:32:00','2026-11-28 10:32:00'),
(19,'JC-261120-FB957',7,5,'dikirim','2026-11-20 07:25:00','Dengan hormat,\n\nSaya Fajar Santoso ingin melamar posisi Magang Data Analyst di PT Data Insight Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nFajar Santoso',NULL,'cvs/contoh-fajar-santoso-7.pdf','CV_Fajar_Santoso.pdf',NULL,NULL,'2026-11-20 07:25:00','2026-11-20 07:25:00'),
(20,'JC-261201-F894E',8,58,'dikirim','2026-12-01 06:05:00','Dengan hormat,\n\nSaya Intan Kurniawan ingin melamar posisi Penetration Tester di PT Investasi Pintar Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nIntan Kurniawan',NULL,'cvs/contoh-intan-kurniawan-8.pdf','CV_Intan_Kurniawan.pdf',NULL,NULL,'2026-12-01 06:05:00','2026-12-01 06:05:00'),
(21,'JC-261129-79081',8,30,'ditolak','2026-11-29 01:29:00','Dengan hormat,\n\nSaya Intan Kurniawan ingin melamar posisi SOC Analyst di PT Telekomunikasi Andalas. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nIntan Kurniawan','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-intan-kurniawan-8.pdf','CV_Intan_Kurniawan.pdf',NULL,NULL,'2026-11-29 01:29:00','2026-12-02 08:29:00'),
(22,'JC-261118-232D1',8,22,'wawancara','2026-11-18 04:12:00','Dengan hormat,\n\nSaya Intan Kurniawan ingin melamar posisi SOC Analyst di PT Bank Digital Sejahtera. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nIntan Kurniawan','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-intan-kurniawan-8.pdf','CV_Intan_Kurniawan.pdf','2026-12-12 12:00:00','Google Meet (tautan dikirim via email)','2026-11-18 04:12:00','2026-11-19 12:12:00'),
(23,'JC-261121-B991D',8,32,'diproses','2026-11-21 13:55:00','Dengan hormat,\n\nSaya Intan Kurniawan ingin melamar posisi IT Support di PT Sehat Sentosa Medika. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nIntan Kurniawan','Berkas sedang diproses oleh tim HR.','cvs/contoh-intan-kurniawan-8.pdf','CV_Intan_Kurniawan.pdf',NULL,NULL,'2026-11-21 13:55:00','2026-11-23 03:55:00'),
(24,'JC-261121-925BF',9,31,'ditolak','2026-11-21 02:48:00','Dengan hormat,\n\nSaya Andi Firmansyah ingin melamar posisi Backend Developer di PT Sehat Sentosa Medika. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAndi Firmansyah','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-andi-firmansyah-9.pdf','CV_Andi_Firmansyah.pdf',NULL,NULL,'2026-11-21 02:48:00','2026-11-21 21:48:00'),
(25,'JC-261129-31F52',10,24,'dikirim','2026-11-29 10:54:00','Dengan hormat,\n\nSaya Putri Lestari ingin melamar posisi Data Scientist di PT Belanja Mudah Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nPutri Lestari',NULL,'cvs/contoh-putri-lestari-10.pdf','CV_Putri_Lestari.pdf',NULL,NULL,'2026-11-29 10:54:00','2026-11-29 10:54:00'),
(26,'JC-261127-D331C',10,57,'ditolak','2026-11-27 01:36:00','Dengan hormat,\n\nSaya Putri Lestari ingin melamar posisi Data Scientist di PT Investasi Pintar Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nPutri Lestari','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-putri-lestari-10.pdf','CV_Putri_Lestari.pdf',NULL,NULL,'2026-11-27 01:36:00','2026-11-30 03:36:00'),
(27,'JC-261118-D7FEC',10,5,'wawancara','2026-11-18 12:24:00','Dengan hormat,\n\nSaya Putri Lestari ingin melamar posisi Magang Data Analyst di PT Data Insight Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nPutri Lestari','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-putri-lestari-10.pdf','CV_Putri_Lestari.pdf','2026-12-14 10:00:00','Kantor PT Data Insight Indonesia','2026-11-18 12:24:00','2026-11-21 05:24:00'),
(28,'JC-261114-5D079',11,23,'diterima','2026-11-14 12:10:00','Dengan hormat,\n\nSaya Dimas Nugroho ingin melamar posisi Fullstack Developer di PT Belanja Mudah Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nDimas Nugroho','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.','cvs/contoh-dimas-nugroho-11.pdf','CV_Dimas_Nugroho.pdf',NULL,NULL,'2026-11-14 12:10:00','2026-11-17 07:10:00'),
(29,'JC-261206-411FD',11,46,'diproses','2026-12-06 13:07:00','Dengan hormat,\n\nSaya Dimas Nugroho ingin melamar posisi Magang Frontend Developer di PT Pulau Dewata Kreatif. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nDimas Nugroho','Berkas sedang diproses oleh tim HR.','cvs/contoh-dimas-nugroho-11.pdf','CV_Dimas_Nugroho.pdf',NULL,NULL,'2026-12-06 13:07:00','2026-12-08 02:07:00'),
(30,'JC-261202-B4029',12,15,'ditolak','2026-12-02 12:04:00','Dengan hormat,\n\nSaya Ayu Anggraini ingin melamar posisi Backend Developer di PT Bayar Cepat Teknologi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAyu Anggraini','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-ayu-anggraini-12.pdf','CV_Ayu_Anggraini.pdf',NULL,NULL,'2026-12-02 12:04:00','2026-12-03 14:04:00'),
(31,'JC-261209-032CA',13,47,'ditolak','2026-12-09 10:59:00','Dengan hormat,\n\nSaya Yoga Hidayat ingin melamar posisi Junior Web Developer di PT Pulau Dewata Kreatif. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nYoga Hidayat','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-yoga-hidayat-13.pdf','CV_Yoga_Hidayat.pdf',NULL,NULL,'2026-12-09 10:59:00','2026-12-10 00:57:00'),
(32,'JC-261127-30D4F',13,40,'ditolak','2026-11-27 03:43:00','Dengan hormat,\n\nSaya Yoga Hidayat ingin melamar posisi Magang Junior Web Developer di PT Inovasi Kode Bersama. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nYoga Hidayat','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-yoga-hidayat-13.pdf','CV_Yoga_Hidayat.pdf',NULL,NULL,'2026-11-27 03:43:00','2026-11-29 03:43:00'),
(33,'JC-261203-A898F',13,46,'dikirim','2026-12-03 03:54:00','Dengan hormat,\n\nSaya Yoga Hidayat ingin melamar posisi Magang Frontend Developer di PT Pulau Dewata Kreatif. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nYoga Hidayat',NULL,'cvs/contoh-yoga-hidayat-13.pdf','CV_Yoga_Hidayat.pdf',NULL,NULL,'2026-12-03 03:54:00','2026-12-03 03:54:00'),
(34,'JC-261204-49C67',14,14,'dikirim','2026-12-04 05:13:00','Dengan hormat,\n\nSaya Rina Maharani ingin melamar posisi Backend Developer di PT Kilat Logistik Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nRina Maharani',NULL,'cvs/contoh-rina-maharani-14.pdf','CV_Rina_Maharani.pdf',NULL,NULL,'2026-12-04 05:13:00','2026-12-04 05:13:00'),
(35,'JC-261129-31B8C',14,8,'diproses','2026-11-29 12:28:00','Dengan hormat,\n\nSaya Rina Maharani ingin melamar posisi Magang Junior Data Analyst di PT Data Insight Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nRina Maharani','Berkas sedang diproses oleh tim HR.','cvs/contoh-rina-maharani-14.pdf','CV_Rina_Maharani.pdf',NULL,NULL,'2026-11-29 12:28:00','2026-11-30 03:28:00'),
(36,'JC-261125-BC423',14,21,'dikirim','2026-11-25 05:39:00','Dengan hormat,\n\nSaya Rina Maharani ingin melamar posisi Senior Software Engineer di PT Bank Digital Sejahtera. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nRina Maharani',NULL,'cvs/contoh-rina-maharani-14.pdf','CV_Rina_Maharani.pdf',NULL,NULL,'2026-11-25 05:39:00','2026-11-25 05:39:00'),
(37,'JC-261128-3872B',15,43,'wawancara','2026-11-28 10:25:00','Dengan hormat,\n\nSaya Agus Ramadhan ingin melamar posisi Magang Data Scientist di PT Pintar Analitika. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAgus Ramadhan','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-agus-ramadhan-15.pdf','CV_Agus_Ramadhan.pdf','2026-12-11 11:00:00','Kantor PT Pintar Analitika','2026-11-28 10:25:00','2026-11-30 19:25:00'),
(38,'JC-261202-F34F0',15,24,'ditolak','2026-12-02 03:50:00','Dengan hormat,\n\nSaya Agus Ramadhan ingin melamar posisi Data Scientist di PT Belanja Mudah Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAgus Ramadhan','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-agus-ramadhan-15.pdf','CV_Agus_Ramadhan.pdf',NULL,NULL,'2026-12-02 03:50:00','2026-12-03 19:50:00'),
(39,'JC-261202-7998C',15,19,'ditolak','2026-12-02 04:31:00','Dengan hormat,\n\nSaya Agus Ramadhan ingin melamar posisi Data Scientist di PT Bank Digital Sejahtera. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAgus Ramadhan','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-agus-ramadhan-15.pdf','CV_Agus_Ramadhan.pdf',NULL,NULL,'2026-12-02 04:31:00','2026-12-03 15:31:00'),
(40,'JC-261125-1FEA0',16,3,'wawancara','2026-11-25 08:57:00','Dengan hormat,\n\nSaya Fitri Aini ingin melamar posisi Magang Junior Web Developer di PT Nusantara Digital Solusi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nFitri Aini','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-fitri-aini-16.pdf','CV_Fitri_Aini.pdf','2026-12-11 11:00:00','Google Meet (tautan dikirim via email)','2026-11-25 08:57:00','2026-11-27 02:57:00'),
(41,'JC-261209-5A44B',16,55,'dikirim','2026-12-09 13:58:00','Dengan hormat,\n\nSaya Fitri Aini ingin melamar posisi QA Engineer di PT Sriwijaya Sistem Informasi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nFitri Aini',NULL,'cvs/contoh-fitri-aini-16.pdf','CV_Fitri_Aini.pdf',NULL,NULL,'2026-12-09 13:58:00','2026-12-09 13:58:00'),
(42,'JC-261127-4B56A',17,29,'diproses','2026-11-27 04:46:00','Dengan hormat,\n\nSaya Hendra Setiawan ingin melamar posisi IT Support di PT Telekomunikasi Andalas. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nHendra Setiawan','Berkas sedang diproses oleh tim HR.','cvs/contoh-hendra-setiawan-17.pdf','CV_Hendra_Setiawan.pdf',NULL,NULL,'2026-11-27 04:46:00','2026-11-27 16:46:00'),
(43,'JC-261126-A0361',18,21,'wawancara','2026-11-26 04:46:00','Dengan hormat,\n\nSaya Lestari Safitri ingin melamar posisi Senior Software Engineer di PT Bank Digital Sejahtera. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nLestari Safitri','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-lestari-safitri-18.pdf','CV_Lestari_Safitri.pdf','2026-12-15 10:00:00','Google Meet (tautan dikirim via email)','2026-11-26 04:46:00','2026-11-28 04:46:00'),
(44,'JC-261122-5C15D',18,6,'ditolak','2026-11-22 09:18:00','Dengan hormat,\n\nSaya Lestari Safitri ingin melamar posisi Magang Data Engineer di PT Data Insight Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nLestari Safitri','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-lestari-safitri-18.pdf','CV_Lestari_Safitri.pdf',NULL,NULL,'2026-11-22 09:18:00','2026-11-25 05:18:00'),
(45,'JC-261207-2FE87',18,18,'dikirim','2026-12-07 05:11:00','Dengan hormat,\n\nSaya Lestari Safitri ingin melamar posisi DevOps Engineer di PT Bayar Cepat Teknologi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nLestari Safitri',NULL,'cvs/contoh-lestari-safitri-18.pdf','CV_Lestari_Safitri.pdf',NULL,NULL,'2026-12-07 05:11:00','2026-12-07 05:11:00'),
(46,'JC-261204-3D794',18,39,'dikirim','2026-12-04 04:52:00','Dengan hormat,\n\nSaya Lestari Safitri ingin melamar posisi System Administrator di PT Awan Komputasi Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nLestari Safitri',NULL,'cvs/contoh-lestari-safitri-18.pdf','CV_Lestari_Safitri.pdf',NULL,NULL,'2026-12-04 04:52:00','2026-12-04 04:52:00'),
(47,'JC-261202-6FD03',19,14,'dikirim','2026-12-02 11:45:00','Dengan hormat,\n\nSaya Bayu Permatasari ingin melamar posisi Backend Developer di PT Kilat Logistik Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nBayu Permatasari',NULL,'cvs/contoh-bayu-permatasari-19.pdf','CV_Bayu_Permatasari.pdf',NULL,NULL,'2026-12-02 11:45:00','2026-12-02 11:45:00'),
(48,'JC-261204-87FCE',19,15,'wawancara','2026-12-04 13:46:00','Dengan hormat,\n\nSaya Bayu Permatasari ingin melamar posisi Backend Developer di PT Bayar Cepat Teknologi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nBayu Permatasari','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-bayu-permatasari-19.pdf','CV_Bayu_Permatasari.pdf','2026-12-14 15:00:00','Kantor PT Bayar Cepat Teknologi','2026-12-04 13:46:00','2026-12-07 12:46:00'),
(49,'JC-261125-0DBB7',20,45,'ditolak','2026-11-25 04:38:00','Dengan hormat,\n\nSaya Mega Purnamasari ingin melamar posisi Data Engineer di PT Pintar Analitika. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nMega Purnamasari','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-mega-purnamasari-20.pdf','CV_Mega_Purnamasari.pdf',NULL,NULL,'2026-11-25 04:38:00','2026-11-27 13:38:00'),
(50,'JC-261122-ED94E',20,6,'ditolak','2026-11-22 05:46:00','Dengan hormat,\n\nSaya Mega Purnamasari ingin melamar posisi Magang Data Engineer di PT Data Insight Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nMega Purnamasari','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-mega-purnamasari-20.pdf','CV_Mega_Purnamasari.pdf',NULL,NULL,'2026-11-22 05:46:00','2026-11-24 10:46:00'),
(51,'JC-261121-B8AD4',21,54,'dikirim','2026-11-21 05:59:00','Dengan hormat,\n\nSaya Reza Pratama ingin melamar posisi Fullstack Developer di PT Sriwijaya Sistem Informasi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nReza Pratama',NULL,'cvs/contoh-reza-pratama-21.pdf','CV_Reza_Pratama.pdf',NULL,NULL,'2026-11-21 05:59:00','2026-11-21 05:59:00'),
(52,'JC-261209-9B471',22,47,'dikirim','2026-12-09 07:56:00','Dengan hormat,\n\nSaya Nadia Saputra ingin melamar posisi Junior Web Developer di PT Pulau Dewata Kreatif. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nNadia Saputra',NULL,'cvs/contoh-nadia-saputra-22.pdf','CV_Nadia_Saputra.pdf',NULL,NULL,'2026-12-09 07:56:00','2026-12-09 07:56:00'),
(53,'JC-261115-2EDCC',22,34,'dikirim','2026-11-15 09:19:00','Dengan hormat,\n\nSaya Nadia Saputra ingin melamar posisi Frontend Developer di PT Ruang Belajar Kita. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nNadia Saputra',NULL,'cvs/contoh-nadia-saputra-22.pdf','CV_Nadia_Saputra.pdf',NULL,NULL,'2026-11-15 09:19:00','2026-11-15 09:19:00'),
(54,'JC-261128-ADF47',22,40,'dikirim','2026-11-28 07:59:00','Dengan hormat,\n\nSaya Nadia Saputra ingin melamar posisi Magang Junior Web Developer di PT Inovasi Kode Bersama. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nNadia Saputra',NULL,'cvs/contoh-nadia-saputra-22.pdf','CV_Nadia_Saputra.pdf',NULL,NULL,'2026-11-28 07:59:00','2026-11-28 07:59:00'),
(55,'JC-261129-FDE7C',23,29,'diterima','2026-11-29 07:53:00','Dengan hormat,\n\nSaya Galih Wibowo ingin melamar posisi IT Support di PT Telekomunikasi Andalas. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nGalih Wibowo','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.','cvs/contoh-galih-wibowo-23.pdf','CV_Galih_Wibowo.pdf',NULL,NULL,'2026-11-29 07:53:00','2026-12-01 11:53:00'),
(56,'JC-261202-10282',23,13,'ditolak','2026-12-02 12:19:00','Dengan hormat,\n\nSaya Galih Wibowo ingin melamar posisi IT Support di PT Kilat Logistik Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nGalih Wibowo','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-galih-wibowo-23.pdf','CV_Galih_Wibowo.pdf',NULL,NULL,'2026-12-02 12:19:00','2026-12-04 10:19:00'),
(57,'JC-261204-168D9',24,14,'wawancara','2026-12-04 07:15:00','Dengan hormat,\n\nSaya Sari Rahmawati ingin melamar posisi Backend Developer di PT Kilat Logistik Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nSari Rahmawati','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-sari-rahmawati-24.pdf','CV_Sari_Rahmawati.pdf','2026-12-14 09:00:00','Kantor PT Kilat Logistik Nusantara','2026-12-04 07:15:00','2026-12-06 10:15:00'),
(58,'JC-261123-15DC5',24,1,'diproses','2026-11-23 03:35:00','Dengan hormat,\n\nSaya Sari Rahmawati ingin melamar posisi Backend Developer di PT Nusantara Digital Solusi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nSari Rahmawati','Berkas sedang diproses oleh tim HR.','cvs/contoh-sari-rahmawati-24.pdf','CV_Sari_Rahmawati.pdf',NULL,NULL,'2026-11-23 03:35:00','2026-11-23 22:35:00'),
(59,'JC-261201-1CA22',24,15,'wawancara','2026-12-01 10:40:00','Dengan hormat,\n\nSaya Sari Rahmawati ingin melamar posisi Backend Developer di PT Bayar Cepat Teknologi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nSari Rahmawati','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-sari-rahmawati-24.pdf','CV_Sari_Rahmawati.pdf','2026-12-16 14:00:00','Kantor PT Bayar Cepat Teknologi','2026-12-01 10:40:00','2026-12-02 14:40:00'),
(60,'JC-261123-42058',25,28,'diproses','2026-11-23 01:48:00','Dengan hormat,\n\nSaya Wahyu Wulandari ingin melamar posisi Cloud Engineer di PT Telekomunikasi Andalas. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nWahyu Wulandari','Berkas sedang diproses oleh tim HR.','cvs/contoh-wahyu-wulandari-25.pdf','CV_Wahyu_Wulandari.pdf',NULL,NULL,'2026-11-23 01:48:00','2026-11-24 08:48:00'),
(61,'JC-261203-F61A0',25,13,'dikirim','2026-12-03 02:50:00','Dengan hormat,\n\nSaya Wahyu Wulandari ingin melamar posisi IT Support di PT Kilat Logistik Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nWahyu Wulandari',NULL,'cvs/contoh-wahyu-wulandari-25.pdf','CV_Wahyu_Wulandari.pdf',NULL,NULL,'2026-12-03 02:50:00','2026-12-03 02:50:00'),
(62,'JC-261122-A4DB1',26,1,'diproses','2026-11-22 02:19:00','Dengan hormat,\n\nSaya Kartika Utami ingin melamar posisi Backend Developer di PT Nusantara Digital Solusi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nKartika Utami','Berkas sedang diproses oleh tim HR.','cvs/contoh-kartika-utami-26.pdf','CV_Kartika_Utami.pdf',NULL,NULL,'2026-11-22 02:19:00','2026-11-23 08:19:00'),
(63,'JC-261125-C5D63',26,48,'dibatalkan','2026-11-25 12:19:00','Dengan hormat,\n\nSaya Kartika Utami ingin melamar posisi Backend Developer di PT Celebes Teknologi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nKartika Utami',NULL,'cvs/contoh-kartika-utami-26.pdf','CV_Kartika_Utami.pdf',NULL,NULL,'2026-11-25 12:19:00','2026-11-26 20:19:00'),
(64,'JC-261125-1141D',27,12,'diterima','2026-11-25 13:10:00','Dengan hormat,\n\nSaya Ilham Santoso ingin melamar posisi Data Analyst di PT Kilat Logistik Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nIlham Santoso','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.','cvs/contoh-ilham-santoso-27.pdf','CV_Ilham_Santoso.pdf',NULL,NULL,'2026-11-25 13:10:00','2026-11-27 02:10:00'),
(65,'JC-261208-0EF66',27,33,'wawancara','2026-12-08 01:03:00','Dengan hormat,\n\nSaya Ilham Santoso ingin melamar posisi Data Analyst di PT Sehat Sentosa Medika. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nIlham Santoso','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-ilham-santoso-27.pdf','CV_Ilham_Santoso.pdf','2026-12-16 14:00:00','Kantor PT Sehat Sentosa Medika','2026-12-08 01:03:00','2026-12-09 20:03:00'),
(66,'JC-261127-77282',28,17,'diproses','2026-11-27 06:37:00','Dengan hormat,\n\nSaya Anisa Kurniawan ingin melamar posisi Security Engineer di PT Bayar Cepat Teknologi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAnisa Kurniawan','Berkas sedang diproses oleh tim HR.','cvs/contoh-anisa-kurniawan-28.pdf','CV_Anisa_Kurniawan.pdf',NULL,NULL,'2026-11-27 06:37:00','2026-11-28 20:37:00'),
(67,'JC-261129-C942D',29,16,'diproses','2026-11-29 12:55:00','Dengan hormat,\n\nSaya Rafi Firmansyah ingin melamar posisi Mobile Developer di PT Bayar Cepat Teknologi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nRafi Firmansyah','Berkas sedang diproses oleh tim HR.','cvs/contoh-rafi-firmansyah-29.pdf','CV_Rafi_Firmansyah.pdf',NULL,NULL,'2026-11-29 12:55:00','2026-11-30 13:55:00'),
(68,'JC-261206-AE6D9',29,35,'diproses','2026-12-06 04:02:00','Dengan hormat,\n\nSaya Rafi Firmansyah ingin melamar posisi Magang Mobile Developer di PT Ruang Belajar Kita. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nRafi Firmansyah','Berkas sedang diproses oleh tim HR.','cvs/contoh-rafi-firmansyah-29.pdf','CV_Rafi_Firmansyah.pdf',NULL,NULL,'2026-12-06 04:02:00','2026-12-07 11:02:00'),
(69,'JC-261127-C15E7',29,21,'diterima','2026-11-27 11:57:00','Dengan hormat,\n\nSaya Rafi Firmansyah ingin melamar posisi Senior Software Engineer di PT Bank Digital Sejahtera. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nRafi Firmansyah','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.','cvs/contoh-rafi-firmansyah-29.pdf','CV_Rafi_Firmansyah.pdf',NULL,NULL,'2026-11-27 11:57:00','2026-11-30 13:57:00'),
(70,'JC-261121-0B1E3',29,27,'wawancara','2026-11-21 02:42:00','Dengan hormat,\n\nSaya Rafi Firmansyah ingin melamar posisi System Administrator di PT Telekomunikasi Andalas. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nRafi Firmansyah','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-rafi-firmansyah-29.pdf','CV_Rafi_Firmansyah.pdf','2026-12-13 09:00:00','Google Meet (tautan dikirim via email)','2026-11-21 02:42:00','2026-11-23 09:42:00'),
(71,'JC-261114-1A599',30,51,'ditolak','2026-11-14 09:03:00','Dengan hormat,\n\nSaya Dinda Lestari ingin melamar posisi System Administrator di PT Borneo Energi Digital. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nDinda Lestari','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-dinda-lestari-30.pdf','CV_Dinda_Lestari.pdf',NULL,NULL,'2026-11-14 09:03:00','2026-11-15 12:03:00'),
(72,'JC-261209-C3A3F',30,9,'wawancara','2026-12-09 13:12:00','Dengan hormat,\n\nSaya Dinda Lestari ingin melamar posisi Magang SOC Analyst di PT Garuda Siber Aman. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nDinda Lestari','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-dinda-lestari-30.pdf','CV_Dinda_Lestari.pdf','2026-12-11 10:00:00','Google Meet (tautan dikirim via email)','2026-12-09 13:12:00','2026-12-10 00:57:00'),
(73,'JC-261128-1225E',30,29,'diproses','2026-11-28 01:09:00','Dengan hormat,\n\nSaya Dinda Lestari ingin melamar posisi IT Support di PT Telekomunikasi Andalas. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nDinda Lestari','Berkas sedang diproses oleh tim HR.','cvs/contoh-dinda-lestari-30.pdf','CV_Dinda_Lestari.pdf',NULL,NULL,'2026-11-28 01:09:00','2026-11-28 22:09:00'),
(74,'JC-261124-7EB68',31,45,'diproses','2026-11-24 03:00:00','Dengan hormat,\n\nSaya Achmad Nugroho ingin melamar posisi Data Engineer di PT Pintar Analitika. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAchmad Nugroho','Berkas sedang diproses oleh tim HR.','cvs/contoh-achmad-nugroho-31.pdf','CV_Achmad_Nugroho.pdf',NULL,NULL,'2026-11-24 03:00:00','2026-11-25 13:00:00'),
(75,'JC-261114-C17F9',31,51,'dikirim','2026-11-14 11:59:00','Dengan hormat,\n\nSaya Achmad Nugroho ingin melamar posisi System Administrator di PT Borneo Energi Digital. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAchmad Nugroho',NULL,'cvs/contoh-achmad-nugroho-31.pdf','CV_Achmad_Nugroho.pdf',NULL,NULL,'2026-11-14 11:59:00','2026-11-14 11:59:00'),
(76,'JC-261204-BB4A5',31,52,'ditolak','2026-12-04 12:52:00','Dengan hormat,\n\nSaya Achmad Nugroho ingin melamar posisi Data Engineer di PT Borneo Energi Digital. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAchmad Nugroho','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-achmad-nugroho-31.pdf','CV_Achmad_Nugroho.pdf',NULL,NULL,'2026-12-04 12:52:00','2026-12-05 08:52:00'),
(77,'JC-261127-DA523',32,29,'dikirim','2026-11-27 13:48:00','Dengan hormat,\n\nSaya Siti Anggraini ingin melamar posisi IT Support di PT Telekomunikasi Andalas. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nSiti Anggraini',NULL,'cvs/contoh-siti-anggraini-32.pdf','CV_Siti_Anggraini.pdf',NULL,NULL,'2026-11-27 13:48:00','2026-11-27 13:48:00'),
(78,'JC-261115-09877',32,59,'ditolak','2026-11-15 11:45:00','Dengan hormat,\n\nSaya Siti Anggraini ingin melamar posisi Magang Engineering Manager di PT Investasi Pintar Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nSiti Anggraini','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-siti-anggraini-32.pdf','CV_Siti_Anggraini.pdf',NULL,NULL,'2026-11-15 11:45:00','2026-11-17 11:45:00'),
(79,'JC-261124-5C6A9',33,21,'dikirim','2026-11-24 11:53:00','Dengan hormat,\n\nSaya Budi Hidayat ingin melamar posisi Senior Software Engineer di PT Bank Digital Sejahtera. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nBudi Hidayat',NULL,'cvs/contoh-budi-hidayat-33.pdf','CV_Budi_Hidayat.pdf',NULL,NULL,'2026-11-24 11:53:00','2026-11-24 11:53:00'),
(80,'JC-261119-C6514',33,27,'diterima','2026-11-19 12:04:00','Dengan hormat,\n\nSaya Budi Hidayat ingin melamar posisi System Administrator di PT Telekomunikasi Andalas. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nBudi Hidayat','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.','cvs/contoh-budi-hidayat-33.pdf','CV_Budi_Hidayat.pdf',NULL,NULL,'2026-11-19 12:04:00','2026-11-22 11:04:00'),
(81,'JC-261115-4E1EC',33,59,'ditolak','2026-11-15 12:40:00','Dengan hormat,\n\nSaya Budi Hidayat ingin melamar posisi Magang Engineering Manager di PT Investasi Pintar Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nBudi Hidayat','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-budi-hidayat-33.pdf','CV_Budi_Hidayat.pdf',NULL,NULL,'2026-11-15 12:40:00','2026-11-16 22:40:00'),
(82,'JC-261128-B9005',33,56,'ditolak','2026-11-28 12:04:00','Dengan hormat,\n\nSaya Budi Hidayat ingin melamar posisi Senior Software Engineer di PT Investasi Pintar Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nBudi Hidayat','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-budi-hidayat-33.pdf','CV_Budi_Hidayat.pdf',NULL,NULL,'2026-11-28 12:04:00','2026-11-29 12:04:00'),
(83,'JC-261203-4D722',34,14,'dibatalkan','2026-12-03 02:10:00','Dengan hormat,\n\nSaya Dewi Maharani ingin melamar posisi Backend Developer di PT Kilat Logistik Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nDewi Maharani',NULL,'cvs/contoh-dewi-maharani-34.pdf','CV_Dewi_Maharani.pdf',NULL,NULL,'2026-12-03 02:10:00','2026-12-04 14:10:00'),
(84,'JC-261202-236D1',34,15,'diterima','2026-12-02 08:04:00','Dengan hormat,\n\nSaya Dewi Maharani ingin melamar posisi Backend Developer di PT Bayar Cepat Teknologi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nDewi Maharani','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.','cvs/contoh-dewi-maharani-34.pdf','CV_Dewi_Maharani.pdf',NULL,NULL,'2026-12-02 08:04:00','2026-12-05 10:04:00'),
(85,'JC-261201-F395D',35,39,'wawancara','2026-12-01 09:59:00','Dengan hormat,\n\nSaya Rizky Ramadhan ingin melamar posisi System Administrator di PT Awan Komputasi Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nRizky Ramadhan','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-rizky-ramadhan-35.pdf','CV_Rizky_Ramadhan.pdf','2026-12-11 15:00:00','Kantor PT Awan Komputasi Indonesia','2026-12-01 09:59:00','2026-12-03 18:59:00'),
(86,'JC-261120-BB2BF',36,5,'dikirim','2026-11-20 04:50:00','Dengan hormat,\n\nSaya Nur Aini ingin melamar posisi Magang Data Analyst di PT Data Insight Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nNur Aini',NULL,'cvs/contoh-nur-aini-36.pdf','CV_Nur_Aini.pdf',NULL,NULL,'2026-11-20 04:50:00','2026-11-20 04:50:00'),
(87,'JC-261127-EBE94',36,8,'diterima','2026-11-27 11:29:00','Dengan hormat,\n\nSaya Nur Aini ingin melamar posisi Magang Junior Data Analyst di PT Data Insight Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nNur Aini','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.','cvs/contoh-nur-aini-36.pdf','CV_Nur_Aini.pdf',NULL,NULL,'2026-11-27 11:29:00','2026-11-29 21:29:00'),
(88,'JC-261207-800DC',36,33,'wawancara','2026-12-07 09:56:00','Dengan hormat,\n\nSaya Nur Aini ingin melamar posisi Data Analyst di PT Sehat Sentosa Medika. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nNur Aini','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-nur-aini-36.pdf','CV_Nur_Aini.pdf','2026-12-15 09:00:00','Kantor PT Sehat Sentosa Medika','2026-12-07 09:56:00','2026-12-10 00:57:00'),
(89,'JC-261126-83954',36,12,'wawancara','2026-11-26 13:41:00','Dengan hormat,\n\nSaya Nur Aini ingin melamar posisi Data Analyst di PT Kilat Logistik Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nNur Aini','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-nur-aini-36.pdf','CV_Nur_Aini.pdf','2026-12-12 15:00:00','Kantor PT Kilat Logistik Nusantara','2026-11-26 13:41:00','2026-11-29 07:41:00'),
(90,'JC-261127-D29D6',37,2,'wawancara','2026-11-27 06:10:00','Dengan hormat,\n\nSaya Fajar Setiawan ingin melamar posisi Frontend Developer di PT Nusantara Digital Solusi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nFajar Setiawan','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-fajar-setiawan-37.pdf','CV_Fajar_Setiawan.pdf','2026-12-13 15:00:00','Google Meet (tautan dikirim via email)','2026-11-27 06:10:00','2026-11-29 16:10:00'),
(91,'JC-261116-89437',37,34,'diproses','2026-11-16 13:06:00','Dengan hormat,\n\nSaya Fajar Setiawan ingin melamar posisi Frontend Developer di PT Ruang Belajar Kita. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nFajar Setiawan','Berkas sedang diproses oleh tim HR.','cvs/contoh-fajar-setiawan-37.pdf','CV_Fajar_Setiawan.pdf',NULL,NULL,'2026-11-16 13:06:00','2026-11-17 22:06:00'),
(92,'JC-261119-5E2DC',38,7,'ditolak','2026-11-19 13:19:00','Dengan hormat,\n\nSaya Intan Safitri ingin melamar posisi Business Intelligence Analyst di PT Data Insight Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nIntan Safitri','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-intan-safitri-38.pdf','CV_Intan_Safitri.pdf',NULL,NULL,'2026-11-19 13:19:00','2026-11-22 08:19:00'),
(93,'JC-261202-25DF7',39,13,'diproses','2026-12-02 01:42:00','Dengan hormat,\n\nSaya Andi Permatasari ingin melamar posisi IT Support di PT Kilat Logistik Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAndi Permatasari','Berkas sedang diproses oleh tim HR.','cvs/contoh-andi-permatasari-39.pdf','CV_Andi_Permatasari.pdf',NULL,NULL,'2026-12-02 01:42:00','2026-12-02 07:42:00'),
(94,'JC-261205-4D3E2',39,49,'dikirim','2026-12-05 12:12:00','Dengan hormat,\n\nSaya Andi Permatasari ingin melamar posisi Magang IT Support di PT Celebes Teknologi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAndi Permatasari',NULL,'cvs/contoh-andi-permatasari-39.pdf','CV_Andi_Permatasari.pdf',NULL,NULL,'2026-12-05 12:12:00','2026-12-05 12:12:00'),
(95,'JC-261127-8B71D',39,29,'ditolak','2026-11-27 08:48:00','Dengan hormat,\n\nSaya Andi Permatasari ingin melamar posisi IT Support di PT Telekomunikasi Andalas. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAndi Permatasari','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-andi-permatasari-39.pdf','CV_Andi_Permatasari.pdf',NULL,NULL,'2026-11-27 08:48:00','2026-11-28 08:48:00'),
(96,'JC-261129-E940D',40,30,'diterima','2026-11-29 06:50:00','Dengan hormat,\n\nSaya Putri Purnamasari ingin melamar posisi SOC Analyst di PT Telekomunikasi Andalas. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nPutri Purnamasari','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.','cvs/contoh-putri-purnamasari-40.pdf','CV_Putri_Purnamasari.pdf',NULL,NULL,'2026-11-29 06:50:00','2026-12-01 19:50:00'),
(97,'JC-261202-F1430',40,13,'dikirim','2026-12-02 07:24:00','Dengan hormat,\n\nSaya Putri Purnamasari ingin melamar posisi IT Support di PT Kilat Logistik Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nPutri Purnamasari',NULL,'cvs/contoh-putri-purnamasari-40.pdf','CV_Putri_Purnamasari.pdf',NULL,NULL,'2026-12-02 07:24:00','2026-12-02 07:24:00'),
(98,'JC-261121-21D14',40,32,'diterima','2026-11-21 04:28:00','Dengan hormat,\n\nSaya Putri Purnamasari ingin melamar posisi IT Support di PT Sehat Sentosa Medika. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nPutri Purnamasari','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.','cvs/contoh-putri-purnamasari-40.pdf','CV_Putri_Purnamasari.pdf',NULL,NULL,'2026-11-21 04:28:00','2026-11-23 07:28:00'),
(99,'JC-261120-A8AE0',40,22,'dikirim','2026-11-20 04:50:00','Dengan hormat,\n\nSaya Putri Purnamasari ingin melamar posisi SOC Analyst di PT Bank Digital Sejahtera. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nPutri Purnamasari',NULL,'cvs/contoh-putri-purnamasari-40.pdf','CV_Putri_Purnamasari.pdf',NULL,NULL,'2026-11-20 04:50:00','2026-11-20 04:50:00'),
(100,'JC-261202-FB6DE',41,39,'diproses','2026-12-02 13:16:00','Dengan hormat,\n\nSaya Dimas Pratama ingin melamar posisi System Administrator di PT Awan Komputasi Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nDimas Pratama','Berkas sedang diproses oleh tim HR.','cvs/contoh-dimas-pratama-41.pdf','CV_Dimas_Pratama.pdf',NULL,NULL,'2026-12-02 13:16:00','2026-12-04 03:16:00'),
(101,'JC-261116-82B16',42,34,'dibatalkan','2026-11-16 12:17:00','Dengan hormat,\n\nSaya Ayu Saputra ingin melamar posisi Frontend Developer di PT Ruang Belajar Kita. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAyu Saputra',NULL,'cvs/contoh-ayu-saputra-42.pdf','CV_Ayu_Saputra.pdf',NULL,NULL,'2026-11-16 12:17:00','2026-11-16 19:17:00'),
(102,'JC-261127-19C2F',42,3,'ditolak','2026-11-27 07:11:00','Dengan hormat,\n\nSaya Ayu Saputra ingin melamar posisi Magang Junior Web Developer di PT Nusantara Digital Solusi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAyu Saputra','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-ayu-saputra-42.pdf','CV_Ayu_Saputra.pdf',NULL,NULL,'2026-11-27 07:11:00','2026-11-30 00:11:00'),
(103,'JC-261205-C8F5A',43,49,'dikirim','2026-12-05 09:09:00','Dengan hormat,\n\nSaya Yoga Wibowo ingin melamar posisi Magang IT Support di PT Celebes Teknologi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nYoga Wibowo',NULL,'cvs/contoh-yoga-wibowo-43.pdf','CV_Yoga_Wibowo.pdf',NULL,NULL,'2026-12-05 09:09:00','2026-12-05 09:09:00'),
(104,'JC-261123-C0E29',43,32,'diproses','2026-11-23 02:13:00','Dengan hormat,\n\nSaya Yoga Wibowo ingin melamar posisi IT Support di PT Sehat Sentosa Medika. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nYoga Wibowo','Berkas sedang diproses oleh tim HR.','cvs/contoh-yoga-wibowo-43.pdf','CV_Yoga_Wibowo.pdf',NULL,NULL,'2026-11-23 02:13:00','2026-11-23 11:13:00'),
(105,'JC-261119-3B1FD',44,27,'dibatalkan','2026-11-19 03:07:00','Dengan hormat,\n\nSaya Rina Rahmawati ingin melamar posisi System Administrator di PT Telekomunikasi Andalas. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nRina Rahmawati',NULL,'cvs/contoh-rina-rahmawati-44.pdf','CV_Rina_Rahmawati.pdf',NULL,NULL,'2026-11-19 03:07:00','2026-11-20 16:07:00'),
(106,'JC-261202-C2F44',44,49,'dikirim','2026-12-02 09:48:00','Dengan hormat,\n\nSaya Rina Rahmawati ingin melamar posisi Magang IT Support di PT Celebes Teknologi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nRina Rahmawati',NULL,'cvs/contoh-rina-rahmawati-44.pdf','CV_Rina_Rahmawati.pdf',NULL,NULL,'2026-12-02 09:48:00','2026-12-02 09:48:00'),
(107,'JC-261128-1C532',44,29,'dikirim','2026-11-28 09:05:00','Dengan hormat,\n\nSaya Rina Rahmawati ingin melamar posisi IT Support di PT Telekomunikasi Andalas. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nRina Rahmawati',NULL,'cvs/contoh-rina-rahmawati-44.pdf','CV_Rina_Rahmawati.pdf',NULL,NULL,'2026-11-28 09:05:00','2026-11-28 09:05:00'),
(108,'JC-261118-6DED3',44,22,'dibatalkan','2026-11-18 06:58:00','Dengan hormat,\n\nSaya Rina Rahmawati ingin melamar posisi SOC Analyst di PT Bank Digital Sejahtera. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nRina Rahmawati',NULL,'cvs/contoh-rina-rahmawati-44.pdf','CV_Rina_Rahmawati.pdf',NULL,NULL,'2026-11-18 06:58:00','2026-11-19 19:58:00'),
(109,'JC-261206-02260',45,46,'dibatalkan','2026-12-06 07:04:00','Dengan hormat,\n\nSaya Agus Wulandari ingin melamar posisi Magang Frontend Developer di PT Pulau Dewata Kreatif. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAgus Wulandari',NULL,'cvs/contoh-agus-wulandari-45.pdf','CV_Agus_Wulandari.pdf',NULL,NULL,'2026-12-06 07:04:00','2026-12-07 10:04:00'),
(110,'JC-261210-BB95F',45,4,'diproses','2026-12-09 17:12:00','Dengan hormat,\n\nSaya Agus Wulandari ingin melamar posisi Magang QA Engineer di PT Nusantara Digital Solusi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAgus Wulandari','Berkas sedang diproses oleh tim HR.','cvs/contoh-agus-wulandari-45.pdf','CV_Agus_Wulandari.pdf',NULL,NULL,'2026-12-09 17:12:00','2026-12-10 00:57:00'),
(111,'JC-261126-63F9C',46,57,'wawancara','2026-11-26 06:31:00','Dengan hormat,\n\nSaya Fitri Utami ingin melamar posisi Data Scientist di PT Investasi Pintar Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nFitri Utami','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-fitri-utami-46.pdf','CV_Fitri_Utami.pdf','2026-12-16 12:00:00','Kantor PT Investasi Pintar Nusantara','2026-11-26 06:31:00','2026-11-28 14:31:00'),
(112,'JC-261130-E1B8A',46,24,'dikirim','2026-11-30 01:37:00','Dengan hormat,\n\nSaya Fitri Utami ingin melamar posisi Data Scientist di PT Belanja Mudah Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nFitri Utami',NULL,'cvs/contoh-fitri-utami-46.pdf','CV_Fitri_Utami.pdf',NULL,NULL,'2026-11-30 01:37:00','2026-11-30 01:37:00'),
(113,'JC-261205-636BC',47,36,'dikirim','2026-12-05 10:58:00','Dengan hormat,\n\nSaya Hendra Santoso ingin melamar posisi Data Analyst di PT Ruang Belajar Kita. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nHendra Santoso',NULL,'cvs/contoh-hendra-santoso-47.pdf','CV_Hendra_Santoso.pdf',NULL,NULL,'2026-12-05 10:58:00','2026-12-05 10:58:00'),
(114,'JC-261203-9AA08',48,52,'dikirim','2026-12-03 07:40:00','Dengan hormat,\n\nSaya Lestari Kurniawan ingin melamar posisi Data Engineer di PT Borneo Energi Digital. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nLestari Kurniawan',NULL,'cvs/contoh-lestari-kurniawan-48.pdf','CV_Lestari_Kurniawan.pdf',NULL,NULL,'2026-12-03 07:40:00','2026-12-03 07:40:00'),
(115,'JC-261129-AFE28',48,44,'dikirim','2026-11-29 13:18:00','Dengan hormat,\n\nSaya Lestari Kurniawan ingin melamar posisi Machine Learning Engineer di PT Pintar Analitika. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nLestari Kurniawan',NULL,'cvs/contoh-lestari-kurniawan-48.pdf','CV_Lestari_Kurniawan.pdf',NULL,NULL,'2026-11-29 13:18:00','2026-11-29 13:18:00'),
(116,'JC-261120-DE093',48,25,'diterima','2026-11-20 06:42:00','Dengan hormat,\n\nSaya Lestari Kurniawan ingin melamar posisi Machine Learning Engineer di PT Belanja Mudah Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nLestari Kurniawan','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.','cvs/contoh-lestari-kurniawan-48.pdf','CV_Lestari_Kurniawan.pdf',NULL,NULL,'2026-11-20 06:42:00','2026-11-23 03:42:00'),
(117,'JC-261125-F152A',48,45,'dikirim','2026-11-25 08:09:00','Dengan hormat,\n\nSaya Lestari Kurniawan ingin melamar posisi Data Engineer di PT Pintar Analitika. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nLestari Kurniawan',NULL,'cvs/contoh-lestari-kurniawan-48.pdf','CV_Lestari_Kurniawan.pdf',NULL,NULL,'2026-11-25 08:09:00','2026-11-25 08:09:00'),
(118,'JC-261127-71B74',49,43,'ditolak','2026-11-27 12:53:00','Dengan hormat,\n\nSaya Bayu Firmansyah ingin melamar posisi Magang Data Scientist di PT Pintar Analitika. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nBayu Firmansyah','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-bayu-firmansyah-49.pdf','CV_Bayu_Firmansyah.pdf',NULL,NULL,'2026-11-27 12:53:00','2026-11-28 20:53:00'),
(119,'JC-261128-4ACE6',49,44,'wawancara','2026-11-28 03:24:00','Dengan hormat,\n\nSaya Bayu Firmansyah ingin melamar posisi Machine Learning Engineer di PT Pintar Analitika. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nBayu Firmansyah','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-bayu-firmansyah-49.pdf','CV_Bayu_Firmansyah.pdf','2026-12-15 15:00:00','Google Meet (tautan dikirim via email)','2026-11-28 03:24:00','2026-11-30 01:24:00'),
(120,'JC-261209-88830',50,20,'diterima','2026-12-09 04:33:00','Dengan hormat,\n\nSaya Mega Lestari ingin melamar posisi Security Engineer di PT Bank Digital Sejahtera. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nMega Lestari','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.','cvs/contoh-mega-lestari-50.pdf','CV_Mega_Lestari.pdf',NULL,NULL,'2026-12-09 04:33:00','2026-12-10 00:57:00'),
(121,'JC-261118-738A6',50,22,'dikirim','2026-11-18 12:14:00','Dengan hormat,\n\nSaya Mega Lestari ingin melamar posisi SOC Analyst di PT Bank Digital Sejahtera. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nMega Lestari',NULL,'cvs/contoh-mega-lestari-50.pdf','CV_Mega_Lestari.pdf',NULL,NULL,'2026-11-18 12:14:00','2026-11-18 12:14:00'),
(122,'JC-261209-E1CF3',51,9,'dikirim','2026-12-09 16:12:00','Dengan hormat,\n\nSaya Reza Nugroho ingin melamar posisi Magang SOC Analyst di PT Garuda Siber Aman. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nReza Nugroho',NULL,'cvs/contoh-reza-nugroho-51.pdf','CV_Reza_Nugroho.pdf',NULL,NULL,'2026-12-09 16:12:00','2026-12-09 16:12:00'),
(123,'JC-261205-BA94D',51,49,'diproses','2026-12-05 12:59:00','Dengan hormat,\n\nSaya Reza Nugroho ingin melamar posisi Magang IT Support di PT Celebes Teknologi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nReza Nugroho','Berkas sedang diproses oleh tim HR.','cvs/contoh-reza-nugroho-51.pdf','CV_Reza_Nugroho.pdf',NULL,NULL,'2026-12-05 12:59:00','2026-12-06 21:59:00'),
(124,'JC-261128-7C5F3',51,29,'wawancara','2026-11-28 13:46:00','Dengan hormat,\n\nSaya Reza Nugroho ingin melamar posisi IT Support di PT Telekomunikasi Andalas. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nReza Nugroho','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-reza-nugroho-51.pdf','CV_Reza_Nugroho.pdf','2026-12-15 10:00:00','Kantor PT Telekomunikasi Andalas','2026-11-28 13:46:00','2026-12-01 02:46:00'),
(125,'JC-261208-373E3',52,47,'diproses','2026-12-08 04:05:00','Dengan hormat,\n\nSaya Nadia Anggraini ingin melamar posisi Junior Web Developer di PT Pulau Dewata Kreatif. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nNadia Anggraini','Berkas sedang diproses oleh tim HR.','cvs/contoh-nadia-anggraini-52.pdf','CV_Nadia_Anggraini.pdf',NULL,NULL,'2026-12-08 04:05:00','2026-12-08 14:05:00'),
(126,'JC-261117-6094D',53,23,'wawancara','2026-11-17 09:45:00','Dengan hormat,\n\nSaya Galih Hidayat ingin melamar posisi Fullstack Developer di PT Belanja Mudah Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nGalih Hidayat','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-galih-hidayat-53.pdf','CV_Galih_Hidayat.pdf','2026-12-12 10:00:00','Google Meet (tautan dikirim via email)','2026-11-17 09:45:00','2026-11-19 08:45:00'),
(127,'JC-261125-5102C',54,21,'ditolak','2026-11-25 01:39:00','Dengan hormat,\n\nSaya Sari Maharani ingin melamar posisi Senior Software Engineer di PT Bank Digital Sejahtera. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nSari Maharani','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-sari-maharani-54.pdf','CV_Sari_Maharani.pdf',NULL,NULL,'2026-11-25 01:39:00','2026-11-26 23:39:00'),
(128,'JC-261116-62084',54,59,'diproses','2026-11-16 13:43:00','Dengan hormat,\n\nSaya Sari Maharani ingin melamar posisi Magang Engineering Manager di PT Investasi Pintar Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nSari Maharani','Berkas sedang diproses oleh tim HR.','cvs/contoh-sari-maharani-54.pdf','CV_Sari_Maharani.pdf',NULL,NULL,'2026-11-16 13:43:00','2026-11-18 01:43:00'),
(129,'JC-261203-F8F5F',54,49,'dikirim','2026-12-03 01:00:00','Dengan hormat,\n\nSaya Sari Maharani ingin melamar posisi Magang IT Support di PT Celebes Teknologi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nSari Maharani',NULL,'cvs/contoh-sari-maharani-54.pdf','CV_Sari_Maharani.pdf',NULL,NULL,'2026-12-03 01:00:00','2026-12-03 01:00:00'),
(130,'JC-261209-13003',55,50,'dikirim','2026-12-09 13:54:00','Dengan hormat,\n\nSaya Wahyu Ramadhan ingin melamar posisi Junior Data Analyst di PT Celebes Teknologi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nWahyu Ramadhan',NULL,'cvs/contoh-wahyu-ramadhan-55.pdf','CV_Wahyu_Ramadhan.pdf',NULL,NULL,'2026-12-09 13:54:00','2026-12-09 13:54:00'),
(131,'JC-261128-3BF03',55,3,'wawancara','2026-11-28 01:18:00','Dengan hormat,\n\nSaya Wahyu Ramadhan ingin melamar posisi Magang Junior Web Developer di PT Nusantara Digital Solusi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nWahyu Ramadhan','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-wahyu-ramadhan-55.pdf','CV_Wahyu_Ramadhan.pdf','2026-12-15 12:00:00','Google Meet (tautan dikirim via email)','2026-11-28 01:18:00','2026-11-30 16:18:00'),
(132,'JC-261122-44E51',55,1,'diterima','2026-11-22 04:15:00','Dengan hormat,\n\nSaya Wahyu Ramadhan ingin melamar posisi Backend Developer di PT Nusantara Digital Solusi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nWahyu Ramadhan','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.','cvs/contoh-wahyu-ramadhan-55.pdf','CV_Wahyu_Ramadhan.pdf',NULL,NULL,'2026-11-22 04:15:00','2026-11-25 16:15:00'),
(133,'JC-261123-EE63B',55,31,'diproses','2026-11-23 11:49:00','Dengan hormat,\n\nSaya Wahyu Ramadhan ingin melamar posisi Backend Developer di PT Sehat Sentosa Medika. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nWahyu Ramadhan','Berkas sedang diproses oleh tim HR.','cvs/contoh-wahyu-ramadhan-55.pdf','CV_Wahyu_Ramadhan.pdf',NULL,NULL,'2026-11-23 11:49:00','2026-11-24 18:49:00'),
(134,'JC-261119-19E95',56,41,'wawancara','2026-11-19 01:11:00','Dengan hormat,\n\nSaya Kartika Aini ingin melamar posisi Mobile Developer di PT Inovasi Kode Bersama. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nKartika Aini','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-kartika-aini-56.pdf','CV_Kartika_Aini.pdf','2026-12-16 11:00:00','Kantor PT Inovasi Kode Bersama','2026-11-19 01:11:00','2026-11-20 11:11:00'),
(135,'JC-261202-A0E72',57,24,'ditolak','2026-12-02 01:11:00','Dengan hormat,\n\nSaya Ilham Setiawan ingin melamar posisi Data Scientist di PT Belanja Mudah Indonesia. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nIlham Setiawan','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-ilham-setiawan-57.pdf','CV_Ilham_Setiawan.pdf',NULL,NULL,'2026-12-02 01:11:00','2026-12-03 10:11:00'),
(136,'JC-261207-49485',57,33,'diterima','2026-12-07 05:21:00','Dengan hormat,\n\nSaya Ilham Setiawan ingin melamar posisi Data Analyst di PT Sehat Sentosa Medika. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nIlham Setiawan','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.','cvs/contoh-ilham-setiawan-57.pdf','CV_Ilham_Setiawan.pdf',NULL,NULL,'2026-12-07 05:21:00','2026-12-10 00:57:00'),
(137,'JC-261125-B103D',57,43,'diterima','2026-11-25 12:59:00','Dengan hormat,\n\nSaya Ilham Setiawan ingin melamar posisi Magang Data Scientist di PT Pintar Analitika. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nIlham Setiawan','Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.','cvs/contoh-ilham-setiawan-57.pdf','CV_Ilham_Setiawan.pdf',NULL,NULL,'2026-11-25 12:59:00','2026-11-28 11:59:00'),
(138,'JC-261205-611B4',58,49,'ditolak','2026-12-05 12:01:00','Dengan hormat,\n\nSaya Anisa Safitri ingin melamar posisi Magang IT Support di PT Celebes Teknologi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAnisa Safitri','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-anisa-safitri-58.pdf','CV_Anisa_Safitri.pdf',NULL,NULL,'2026-12-05 12:01:00','2026-12-06 16:01:00'),
(139,'JC-261128-AA0DB',58,16,'dibatalkan','2026-11-28 02:58:00','Dengan hormat,\n\nSaya Anisa Safitri ingin melamar posisi Mobile Developer di PT Bayar Cepat Teknologi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAnisa Safitri',NULL,'cvs/contoh-anisa-safitri-58.pdf','CV_Anisa_Safitri.pdf',NULL,NULL,'2026-11-28 02:58:00','2026-11-28 15:58:00'),
(140,'JC-261124-DA2D8',58,21,'ditolak','2026-11-24 05:26:00','Dengan hormat,\n\nSaya Anisa Safitri ingin melamar posisi Senior Software Engineer di PT Bank Digital Sejahtera. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nAnisa Safitri','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-anisa-safitri-58.pdf','CV_Anisa_Safitri.pdf',NULL,NULL,'2026-11-24 05:26:00','2026-11-25 07:26:00'),
(141,'JC-261122-C137F',59,1,'dikirim','2026-11-22 09:11:00','Dengan hormat,\n\nSaya Rafi Permatasari ingin melamar posisi Backend Developer di PT Nusantara Digital Solusi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nRafi Permatasari',NULL,'cvs/contoh-rafi-permatasari-59.pdf','CV_Rafi_Permatasari.pdf',NULL,NULL,'2026-11-22 09:11:00','2026-11-22 09:11:00'),
(142,'JC-261123-52582',59,12,'dibatalkan','2026-11-23 07:32:00','Dengan hormat,\n\nSaya Rafi Permatasari ingin melamar posisi Data Analyst di PT Kilat Logistik Nusantara. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nRafi Permatasari',NULL,'cvs/contoh-rafi-permatasari-59.pdf','CV_Rafi_Permatasari.pdf',NULL,NULL,'2026-11-23 07:32:00','2026-11-24 17:32:00'),
(143,'JC-261203-3F5E9',59,15,'dibatalkan','2026-12-03 07:39:00','Dengan hormat,\n\nSaya Rafi Permatasari ingin melamar posisi Backend Developer di PT Bayar Cepat Teknologi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nRafi Permatasari',NULL,'cvs/contoh-rafi-permatasari-59.pdf','CV_Rafi_Permatasari.pdf',NULL,NULL,'2026-12-03 07:39:00','2026-12-03 13:39:00'),
(144,'JC-261209-20D65',60,4,'ditolak','2026-12-09 01:12:00','Dengan hormat,\n\nSaya Dinda Purnamasari ingin melamar posisi Magang QA Engineer di PT Nusantara Digital Solusi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nDinda Purnamasari','Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.','cvs/contoh-dinda-purnamasari-60.pdf','CV_Dinda_Purnamasari.pdf',NULL,NULL,'2026-12-09 01:12:00','2026-12-10 00:57:00'),
(145,'JC-261126-3F71D',60,3,'wawancara','2026-11-26 06:02:00','Dengan hormat,\n\nSaya Dinda Purnamasari ingin melamar posisi Magang Junior Web Developer di PT Nusantara Digital Solusi. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\nDinda Purnamasari','Selamat, Anda lolos ke tahap wawancara.','cvs/contoh-dinda-purnamasari-60.pdf','CV_Dinda_Purnamasari.pdf','2026-12-13 13:00:00','Google Meet (tautan dikirim via email)','2026-11-26 06:02:00','2026-11-28 07:02:00');
/*!40000 ALTER TABLE `applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `certification_skill`
--

DROP TABLE IF EXISTS `certification_skill`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `certification_skill` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `certification_id` bigint(20) unsigned NOT NULL,
  `skill_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `certification_skill_certification_id_skill_id_unique` (`certification_id`,`skill_id`),
  KEY `certification_skill_skill_id_foreign` (`skill_id`),
  CONSTRAINT `certification_skill_certification_id_foreign` FOREIGN KEY (`certification_id`) REFERENCES `certifications` (`id`) ON DELETE CASCADE,
  CONSTRAINT `certification_skill_skill_id_foreign` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `certification_skill`
--

LOCK TABLES `certification_skill` WRITE;
/*!40000 ALTER TABLE `certification_skill` DISABLE KEYS */;
INSERT INTO `certification_skill` VALUES
(1,1,32,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(2,1,29,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(3,2,16,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(4,2,22,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(5,2,17,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(6,3,20,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(7,3,22,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(8,4,24,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(9,4,1,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(10,5,31,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(11,5,30,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(12,5,28,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(13,6,36,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(14,6,41,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(15,7,38,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(16,7,37,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(17,8,2,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(18,9,8,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(19,9,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(20,9,5,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(21,10,33,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(22,10,35,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(23,11,21,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(24,12,29,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(25,12,36,'2026-12-10 01:12:37','2026-12-10 01:12:37');
/*!40000 ALTER TABLE `certification_skill` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `certifications`
--

DROP TABLE IF EXISTS `certifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `certifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `issuer` varchar(100) NOT NULL,
  `validity_years` tinyint(3) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `certifications_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `certifications`
--

LOCK TABLES `certifications` WRITE;
/*!40000 ALTER TABLE `certifications` DISABLE KEYS */;
INSERT INTO `certifications` VALUES
(1,'AWS Certified Cloud Practitioner','Amazon Web Services',3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(2,'Google Data Analytics Professional Certificate','Google',NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(3,'Microsoft Certified: Power BI Data Analyst','Microsoft',1,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(4,'TensorFlow Developer Certificate','Google',3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(5,'Certified Kubernetes Administrator (CKA)','Cloud Native Computing Foundation',2,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(6,'CompTIA Security+','CompTIA',3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(7,'Certified Ethical Hacker (CEH)','EC-Council',3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(8,'Oracle Certified Professional: Java SE Developer','Oracle',NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(9,'Sertifikasi Kompetensi Junior Web Developer','BNSP',3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(10,'Google Professional Cloud Architect','Google Cloud',2,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(11,'Tableau Desktop Specialist','Tableau',NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(12,'Cisco Certified Network Associate (CCNA)','Cisco',3,'2026-12-10 01:12:37','2026-12-10 01:12:37');
/*!40000 ALTER TABLE `certifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cities`
--

DROP TABLE IF EXISTS `cities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `province` varchar(100) NOT NULL,
  `island` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cities_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cities`
--

LOCK TABLES `cities` WRITE;
/*!40000 ALTER TABLE `cities` DISABLE KEYS */;
INSERT INTO `cities` VALUES
(1,'Surabaya','Jawa Timur','Jawa','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(2,'Sidoarjo','Jawa Timur','Jawa','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(3,'Malang','Jawa Timur','Jawa','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(4,'Jakarta Selatan','DKI Jakarta','Jawa','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(5,'Jakarta Pusat','DKI Jakarta','Jawa','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(6,'Tangerang','Banten','Jawa','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(7,'Bekasi','Jawa Barat','Jawa','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(8,'Bandung','Jawa Barat','Jawa','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(9,'Semarang','Jawa Tengah','Jawa','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(10,'Yogyakarta','DI Yogyakarta','Jawa','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(11,'Denpasar','Bali','Bali','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(12,'Medan','Sumatera Utara','Sumatera','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(13,'Palembang','Sumatera Selatan','Sumatera','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(14,'Makassar','Sulawesi Selatan','Sulawesi','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(15,'Balikpapan','Kalimantan Timur','Kalimantan','2026-12-10 01:12:37','2026-12-10 01:12:37');
/*!40000 ALTER TABLE `cities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `companies`
--

DROP TABLE IF EXISTS `companies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `companies` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `industry_id` bigint(20) unsigned DEFAULT NULL,
  `city_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `slug` varchar(170) NOT NULL,
  `size` enum('startup','korporasi') NOT NULL DEFAULT 'startup',
  `employee_range` varchar(20) DEFAULT NULL,
  `founded_year` smallint(5) unsigned DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `verified` tinyint(1) NOT NULL DEFAULT 0,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `companies_user_id_unique` (`user_id`),
  UNIQUE KEY `companies_slug_unique` (`slug`),
  KEY `companies_industry_id_foreign` (`industry_id`),
  KEY `companies_city_id_foreign` (`city_id`),
  CONSTRAINT `companies_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE SET NULL,
  CONSTRAINT `companies_industry_id_foreign` FOREIGN KEY (`industry_id`) REFERENCES `industries` (`id`) ON DELETE SET NULL,
  CONSTRAINT `companies_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `companies`
--

LOCK TABLES `companies` WRITE;
/*!40000 ALTER TABLE `companies` DISABLE KEYS */;
INSERT INTO `companies` VALUES
(1,2,1,1,'PT Nusantara Digital Solusi','pt-nusantara-digital-solusi','korporasi','201-500',2012,'Jl. Contoh No. 10, Surabaya','https://nusantaradigital.test','Software house yang membantu instansi dan UMKM melakukan transformasi digital.','logos/nusantara.png',1,'2026-10-11 01:12:00','2026-12-10 01:12:37','2026-12-10 01:12:43'),
(2,3,8,4,'PT Data Insight Indonesia','pt-data-insight-indonesia','korporasi','201-500',2015,'Jl. Contoh No. 11, Jakarta Selatan','https://datainsight.test','Konsultan data dan business intelligence untuk ritel, perbankan, dan telekomunikasi.','logos/datainsight.png',1,'2026-10-12 01:12:00','2026-12-10 01:12:38','2026-12-10 01:12:43'),
(3,4,8,8,'PT Garuda Siber Aman','pt-garuda-siber-aman','startup','11-50',2019,'Jl. Contoh No. 12, Bandung','https://garudasiber.test','Penyedia layanan SOC, penetration testing, dan pelatihan keamanan siber.','logos/garuda.png',1,'2026-10-13 01:12:00','2026-12-10 01:12:38','2026-12-10 01:12:43'),
(4,5,6,2,'PT Kilat Logistik Nusantara','pt-kilat-logistik-nusantara','korporasi','1000+',2005,'Jl. Contoh No. 13, Sidoarjo','https://kilatlogistik.test','Perusahaan logistik dengan jaringan gudang di seluruh Jawa dan Bali.',NULL,1,'2026-10-14 01:12:00','2026-12-10 01:12:38','2026-12-10 01:12:38'),
(5,6,3,4,'PT Bayar Cepat Teknologi','pt-bayar-cepat-teknologi','startup','51-200',2018,'Jl. Contoh No. 14, Jakarta Selatan','https://bayarcepat.test','Startup pembayaran digital untuk merchant dan UMKM.',NULL,1,'2026-10-15 01:12:00','2026-12-10 01:12:39','2026-12-10 01:12:39'),
(6,7,4,5,'PT Bank Digital Sejahtera','pt-bank-digital-sejahtera','korporasi','1000+',1998,'Jl. Contoh No. 15, Jakarta Pusat','https://bankdigital.test','Bank dengan layanan perbankan digital end-to-end.',NULL,1,'2026-10-16 01:12:00','2026-12-10 01:12:39','2026-12-10 01:12:39'),
(7,8,5,4,'PT Belanja Mudah Indonesia','pt-belanja-mudah-indonesia','korporasi','501-1000',2014,'Jl. Contoh No. 16, Jakarta Selatan','https://belanjamudah.test','Marketplace dengan jutaan produk dari penjual lokal.',NULL,1,'2026-10-17 01:12:00','2026-12-10 01:12:39','2026-12-10 01:12:39'),
(8,9,2,12,'PT Telekomunikasi Andalas','pt-telekomunikasi-andalas','korporasi','1000+',2001,'Jl. Contoh No. 17, Medan','https://telandalas.test','Penyedia layanan internet dan jaringan untuk wilayah Sumatera.',NULL,1,'2026-10-18 01:12:00','2026-12-10 01:12:39','2026-12-10 01:12:39'),
(9,10,7,9,'PT Sehat Sentosa Medika','pt-sehat-sentosa-medika','korporasi','201-500',2010,'Jl. Contoh No. 18, Semarang','https://sehatsentosa.test','Jaringan klinik dan sistem rekam medis elektronik.',NULL,1,'2026-10-19 01:12:00','2026-12-10 01:12:40','2026-12-10 01:12:40'),
(10,11,9,10,'PT Ruang Belajar Kita','pt-ruang-belajar-kita','startup','51-200',2017,'Jl. Contoh No. 19, Yogyakarta','https://ruangbelajar.test','Platform belajar daring untuk pelajar dan mahasiswa.',NULL,1,'2026-10-20 01:12:00','2026-12-10 01:12:40','2026-12-10 01:12:40'),
(11,12,1,6,'PT Awan Komputasi Indonesia','pt-awan-komputasi-indonesia','startup','51-200',2016,'Jl. Contoh No. 20, Tangerang','https://awankomputasi.test','Penyedia layanan cloud lokal dan managed Kubernetes.',NULL,1,'2026-10-21 01:12:00','2026-12-10 01:12:40','2026-12-10 01:12:40'),
(12,13,1,3,'PT Inovasi Kode Bersama','pt-inovasi-kode-bersama','startup','11-50',2020,'Jl. Contoh No. 21, Malang','https://inovasikode.test','Software house kecil yang fokus pada aplikasi web dan mobile.',NULL,1,'2026-10-22 01:12:00','2026-12-10 01:12:41','2026-12-10 01:12:41'),
(13,14,8,1,'PT Pintar Analitika','pt-pintar-analitika','startup','11-50',2021,'Jl. Contoh No. 22, Surabaya','https://pintaranalitika.test','Startup analitik data dan AI untuk industri manufaktur.',NULL,1,'2026-10-23 01:12:00','2026-12-10 01:12:41','2026-12-10 01:12:41'),
(14,15,5,11,'PT Pulau Dewata Kreatif','pt-pulau-dewata-kreatif','startup','11-50',2019,'Jl. Contoh No. 23, Denpasar','https://dewatakreatif.test','Platform pemasaran digital untuk pelaku pariwisata Bali.',NULL,1,'2026-10-24 01:12:00','2026-12-10 01:12:41','2026-12-10 01:12:41'),
(15,16,1,14,'PT Celebes Teknologi','pt-celebes-teknologi','startup','11-50',2020,'Jl. Contoh No. 24, Makassar','https://celebestek.test','Pengembang solusi digital untuk pemerintah daerah di Sulawesi.',NULL,1,'2026-10-25 01:12:00','2026-12-10 01:12:41','2026-12-10 01:12:41'),
(16,17,1,15,'PT Borneo Energi Digital','pt-borneo-energi-digital','korporasi','501-1000',2008,'Jl. Contoh No. 25, Balikpapan','https://borneoenergi.test','Divisi TI grup energi yang mengelola sistem operasional lapangan.',NULL,1,'2026-10-26 01:12:00','2026-12-10 01:12:42','2026-12-10 01:12:42'),
(17,18,8,13,'PT Sriwijaya Sistem Informasi','pt-sriwijaya-sistem-informasi','startup','11-50',2018,'Jl. Contoh No. 26, Palembang','https://sriwijayasi.test','Konsultan sistem informasi untuk sektor perkebunan.',NULL,1,'2026-10-27 01:12:00','2026-12-10 01:12:42','2026-12-10 01:12:42'),
(18,19,3,8,'PT Investasi Pintar Nusantara','pt-investasi-pintar-nusantara','startup','51-200',2019,'Jl. Contoh No. 27, Bandung','https://investasipintar.test','Aplikasi investasi reksa dana dan saham untuk pemula.',NULL,1,'2026-10-28 01:12:00','2026-12-10 01:12:42','2026-12-10 01:12:42'),
(19,20,1,7,'PT Bekasi Smart Factory','pt-bekasi-smart-factory','korporasi','201-500',2011,'Jl. Contoh No. 28, Bekasi','https://smartfactory.test','Integrator sistem IoT untuk pabrik (menunggu verifikasi).',NULL,0,NULL,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(20,21,3,3,'PT Startup Baru Sejahtera','pt-startup-baru-sejahtera','startup','1-10',2026,'Jl. Contoh No. 29, Malang','https://startupbaru.test','Startup fintech tahap awal untuk pencatatan keuangan warung (menunggu verifikasi).',NULL,0,NULL,'2026-12-10 01:12:43','2026-12-10 01:12:43');
/*!40000 ALTER TABLE `companies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `course_skill`
--

DROP TABLE IF EXISTS `course_skill`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `course_skill` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint(20) unsigned NOT NULL,
  `skill_id` bigint(20) unsigned NOT NULL,
  `result_level` tinyint(3) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_skill_course_id_skill_id_unique` (`course_id`,`skill_id`),
  KEY `course_skill_skill_id_foreign` (`skill_id`),
  CONSTRAINT `course_skill_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `course_skill_skill_id_foreign` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `course_skill`
--

LOCK TABLES `course_skill` WRITE;
/*!40000 ALTER TABLE `course_skill` DISABLE KEYS */;
INSERT INTO `course_skill` VALUES
(1,1,1,2,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(2,2,1,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(3,2,19,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(4,3,16,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(5,4,17,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(6,5,18,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(7,6,20,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(8,6,22,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(9,7,21,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(10,7,22,2,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(11,8,1,4,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(12,8,19,4,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(13,8,23,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(14,8,18,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(15,9,16,4,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(16,9,20,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(17,9,17,4,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(18,9,22,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(19,10,23,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(20,11,24,4,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(21,11,23,4,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(22,12,26,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(23,12,25,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(24,13,8,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(25,13,3,2,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(26,14,3,4,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(27,14,10,4,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(28,14,11,4,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(29,14,13,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(30,15,9,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(31,15,5,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(32,16,6,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(33,17,12,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(34,18,30,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(35,18,31,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(36,19,30,4,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(37,19,34,4,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(38,19,31,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(39,19,28,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(40,20,32,2,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(41,21,28,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(42,21,29,2,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(43,22,36,2,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(44,22,29,2,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(45,23,37,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(46,23,38,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(47,24,36,4,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(48,24,39,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(49,24,40,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(50,24,38,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(51,25,43,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(52,25,44,3,'2026-12-10 01:12:37','2026-12-10 01:12:37');
/*!40000 ALTER TABLE `course_skill` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `courses`
--

DROP TABLE IF EXISTS `courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `courses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `provider` varchar(100) NOT NULL,
  `type` enum('online','bootcamp') NOT NULL,
  `price` int(10) unsigned NOT NULL,
  `duration_hours` smallint(5) unsigned NOT NULL,
  `rating` decimal(2,1) NOT NULL DEFAULT 0.0,
  `url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `courses_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courses`
--

LOCK TABLES `courses` WRITE;
/*!40000 ALTER TABLE `courses` DISABLE KEYS */;
INSERT INTO `courses` VALUES
(1,'Dasar Pemrograman Python','Dicoding','online',0,30,4.7,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(2,'Python untuk Analisis Data','MySkill','online',99000,20,4.6,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(3,'SQL dari Nol hingga Mahir','Udemy','online',149000,18,4.5,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(4,'Excel untuk Bisnis','MySkill','online',79000,12,4.4,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(5,'Statistika Terapan','Coursera','online',450000,40,4.6,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(6,'Visualisasi Data dengan Power BI','Udemy','online',169000,15,4.5,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(7,'Tableau untuk Pemula','Coursera','online',350000,16,4.4,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(8,'Bootcamp Data Science','Purwadhika','bootcamp',15000000,360,4.6,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(9,'Bootcamp Data Analytics','RevoU','bootcamp',9500000,240,4.7,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(10,'Machine Learning Terapan','Dicoding','online',0,60,4.8,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(11,'Deep Learning Specialization','Coursera','online',750000,80,4.8,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(12,'Data Engineering dengan Spark','Udemy','online',199000,25,4.3,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(13,'Membangun Web dengan HTML, CSS, dan JavaScript','Dicoding','online',0,45,4.7,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(14,'Bootcamp Fullstack JavaScript','Hacktiv8','bootcamp',20000000,480,4.6,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(15,'Laravel untuk Pemula','Udemy','online',129000,20,4.5,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(16,'Pengembangan Aplikasi Android dengan Kotlin','Dicoding','online',0,90,4.8,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(17,'Git dan GitHub untuk Kolaborasi','MySkill','online',49000,6,4.5,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(18,'Docker dan Kubernetes Praktis','Udemy','online',189000,22,4.6,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(19,'Bootcamp DevOps Engineer','Binar Academy','bootcamp',12000000,300,4.4,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(20,'AWS Cloud Practitioner Essentials','AWS Skill Builder','online',0,8,4.5,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(21,'Administrasi Sistem Linux','Coursera','online',300000,30,4.5,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(22,'Dasar Keamanan Siber','Cisco Networking Academy','online',0,30,4.6,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(23,'Ethical Hacking & Web Security','Udemy','online',219000,28,4.6,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(24,'Bootcamp Cyber Security','Hacktiv8','bootcamp',18000000,400,4.5,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(25,'Komunikasi Efektif di Tempat Kerja','Coursera','online',250000,10,4.3,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37');
/*!40000 ALTER TABLE `courses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `educations`
--

DROP TABLE IF EXISTS `educations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `educations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `level` enum('SMA/SMK','D3','D4','S1','S2','S3') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `educations_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `educations`
--

LOCK TABLES `educations` WRITE;
/*!40000 ALTER TABLE `educations` DISABLE KEYS */;
INSERT INTO `educations` VALUES
(1,'SMK Rekayasa Perangkat Lunak','SMA/SMK','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(2,'D3 Teknik Informatika','D3','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(3,'D4 Teknik Informatika','D4','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(4,'S1 Teknik Informatika','S1','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(5,'S1 Sistem Informasi','S1','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(6,'S1 Statistika','S1','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(7,'S1 Teknik Elektro','S1','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(8,'S1 Matematika','S1','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(9,'S2 Ilmu Komputer','S2','2026-12-10 01:12:37','2026-12-10 01:12:37');
/*!40000 ALTER TABLE `educations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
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
-- Table structure for table `industries`
--

DROP TABLE IF EXISTS `industries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `industries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `sector` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `industries_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `industries`
--

LOCK TABLES `industries` WRITE;
/*!40000 ALTER TABLE `industries` DISABLE KEYS */;
INSERT INTO `industries` VALUES
(1,'Teknologi Informasi','Teknologi','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(2,'Telekomunikasi','Teknologi','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(3,'Fintech','Keuangan','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(4,'Perbankan','Keuangan','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(5,'E-commerce','Perdagangan','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(6,'Logistik','Transportasi','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(7,'Kesehatan','Jasa','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(8,'Konsultan TI','Jasa','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(9,'Pendidikan (EdTech)','Jasa','2026-12-10 01:12:37','2026-12-10 01:12:37');
/*!40000 ALTER TABLE `industries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
-- Table structure for table `job_categories`
--

DROP TABLE IF EXISTS `job_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `career_level` enum('entry','junior','mid','senior','lead') NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(40) NOT NULL DEFAULT 'briefcase',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `job_categories_name_unique` (`name`),
  UNIQUE KEY `job_categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_categories`
--

LOCK TABLES `job_categories` WRITE;
/*!40000 ALTER TABLE `job_categories` DISABLE KEYS */;
INSERT INTO `job_categories` VALUES
(1,'Junior Web Developer','junior-web-developer','entry','Membangun dan memelihara halaman web sederhana.','code-slash','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(2,'Frontend Developer','frontend-developer','junior','Mengembangkan antarmuka web yang responsif.','window','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(3,'Backend Developer','backend-developer','junior','Membangun API dan logika bisnis di sisi server.','server','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(4,'Fullstack Developer','fullstack-developer','mid','Mengembangkan aplikasi web dari frontend hingga backend.','stack','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(5,'Mobile Developer','mobile-developer','junior','Mengembangkan aplikasi Android.','phone','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(6,'QA Engineer','qa-engineer','junior','Menjamin kualitas perangkat lunak melalui pengujian.','bug','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(7,'Senior Software Engineer','senior-software-engineer','senior','Merancang sistem backend skala besar dan membimbing engineer junior.','cpu','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(8,'Engineering Manager','engineering-manager','lead','Memimpin tim engineering dan proses pengembangan.','people','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(9,'Junior Data Analyst','junior-data-analyst','entry','Mengolah data dan membuat laporan rutin.','table','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(10,'Data Analyst','data-analyst','junior','Menganalisis data untuk menghasilkan insight bisnis.','bar-chart-line','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(11,'Business Intelligence Analyst','business-intelligence-analyst','mid','Membangun dashboard dan model data untuk manajemen.','graph-up','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(12,'Data Engineer','data-engineer','mid','Membangun pipeline dan infrastruktur data.','diagram-3','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(13,'Data Scientist','data-scientist','mid','Membangun model machine learning untuk masalah bisnis.','cpu-fill','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(14,'Machine Learning Engineer','machine-learning-engineer','senior','Membawa model machine learning ke produksi.','robot','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(15,'IT Support','it-support','entry','Menangani masalah perangkat dan jaringan pengguna.','headset','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(16,'System Administrator','system-administrator','junior','Mengelola server dan infrastruktur TI.','hdd-network','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(17,'DevOps Engineer','devops-engineer','mid','Mengotomasi build, deployment, dan operasional.','infinity','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(18,'Cloud Engineer','cloud-engineer','senior','Merancang arsitektur cloud yang andal dan efisien.','cloud','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(19,'SOC Analyst','soc-analyst','junior','Memantau dan menganalisis alert keamanan.','shield-check','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(20,'Penetration Tester','penetration-tester','mid','Menguji keamanan sistem dengan simulasi serangan.','shield-exclamation','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(21,'Security Engineer','security-engineer','senior','Merancang dan menerapkan kontrol keamanan organisasi.','shield-lock','2026-12-10 01:12:37','2026-12-10 01:12:37');
/*!40000 ALTER TABLE `job_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_category_skill`
--

DROP TABLE IF EXISTS `job_category_skill`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_category_skill` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `job_category_id` bigint(20) unsigned NOT NULL,
  `skill_id` bigint(20) unsigned NOT NULL,
  `type` enum('essential','optional') NOT NULL DEFAULT 'essential',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `job_category_skill_job_category_id_skill_id_unique` (`job_category_id`,`skill_id`),
  KEY `job_category_skill_skill_id_foreign` (`skill_id`),
  CONSTRAINT `job_category_skill_job_category_id_foreign` FOREIGN KEY (`job_category_id`) REFERENCES `job_categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `job_category_skill_skill_id_foreign` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=139 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_category_skill`
--

LOCK TABLES `job_category_skill` WRITE;
/*!40000 ALTER TABLE `job_category_skill` DISABLE KEYS */;
INSERT INTO `job_category_skill` VALUES
(1,1,8,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(2,1,3,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(3,1,5,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(4,1,12,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(5,1,16,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(6,1,44,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(7,2,8,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(8,2,3,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(9,2,10,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(10,2,12,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(11,2,4,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(12,2,13,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(13,3,5,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(14,3,9,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(15,3,16,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(16,3,13,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(17,3,12,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(18,3,30,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(19,3,28,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(20,4,3,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(21,4,10,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(22,4,11,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(23,4,16,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(24,4,13,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(25,4,12,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(26,4,4,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(27,4,30,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(28,5,6,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(29,5,2,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(30,5,13,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(31,5,12,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(32,5,14,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(33,5,44,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(34,6,15,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(35,6,3,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(36,6,12,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(37,6,46,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(38,6,13,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(39,6,34,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(40,7,7,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(41,7,13,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(42,7,16,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(43,7,30,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(44,7,34,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(45,7,45,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(46,7,31,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(47,7,48,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(48,8,48,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(49,8,43,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(50,8,45,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(51,8,47,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(52,8,34,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(53,8,31,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(54,8,7,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(55,9,17,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(56,9,16,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(57,9,18,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(58,9,20,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(59,9,43,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(60,10,16,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(61,10,1,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(62,10,19,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(63,10,18,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(64,10,22,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(65,10,20,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(66,10,21,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(67,11,16,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(68,11,20,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(69,11,21,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(70,11,22,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(71,11,43,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(72,11,25,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(73,11,17,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(74,12,1,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(75,12,16,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(76,12,25,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(77,12,26,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(78,12,30,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(79,12,32,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(80,12,33,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(81,13,1,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(82,13,19,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(83,13,18,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(84,13,23,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(85,13,16,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(86,13,24,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(87,13,27,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(88,14,1,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(89,14,23,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(90,14,24,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(91,14,30,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(92,14,33,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(93,14,31,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(94,14,27,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(95,15,28,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(96,15,29,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(97,15,43,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(98,15,45,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(99,15,44,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(100,16,28,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(101,16,29,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(102,16,30,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(103,16,45,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(104,16,32,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(105,16,36,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(106,17,28,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(107,17,30,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(108,17,31,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(109,17,34,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(110,17,32,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(111,17,35,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(112,17,7,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(113,18,32,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(114,18,33,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(115,18,35,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(116,18,31,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(117,18,29,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(118,18,36,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(119,18,48,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(120,19,29,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(121,19,36,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(122,19,39,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(123,19,28,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(124,19,40,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(125,19,43,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(126,20,37,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(127,20,38,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(128,20,36,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(129,20,28,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(130,20,1,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(131,20,41,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(132,21,36,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(133,21,40,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(134,21,41,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(135,21,32,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(136,21,39,'essential','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(137,21,42,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(138,21,48,'optional','2026-12-10 01:12:37','2026-12-10 01:12:37');
/*!40000 ALTER TABLE `job_category_skill` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_posting_skill`
--

DROP TABLE IF EXISTS `job_posting_skill`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_posting_skill` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `job_posting_id` bigint(20) unsigned NOT NULL,
  `skill_id` bigint(20) unsigned NOT NULL,
  `is_required` tinyint(1) NOT NULL DEFAULT 1,
  `min_level` tinyint(3) unsigned NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `job_posting_skill_job_posting_id_skill_id_unique` (`job_posting_id`,`skill_id`),
  KEY `job_posting_skill_skill_id_foreign` (`skill_id`),
  CONSTRAINT `job_posting_skill_job_posting_id_foreign` FOREIGN KEY (`job_posting_id`) REFERENCES `job_postings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `job_posting_skill_skill_id_foreign` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=460 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_posting_skill`
--

LOCK TABLES `job_posting_skill` WRITE;
/*!40000 ALTER TABLE `job_posting_skill` DISABLE KEYS */;
INSERT INTO `job_posting_skill` VALUES
(1,1,5,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(2,1,9,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(3,1,12,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(4,1,13,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(5,1,16,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(6,1,28,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(7,1,30,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(8,1,47,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(9,2,3,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(10,2,4,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(11,2,8,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(12,2,10,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(13,2,12,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(14,2,13,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(15,2,46,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(16,3,3,1,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(17,3,5,1,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(18,3,8,1,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(19,3,12,1,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(20,3,16,0,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(21,3,44,0,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(22,4,3,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(23,4,12,1,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(24,4,13,0,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(25,4,15,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(26,4,34,0,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(27,4,46,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(28,4,43,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(29,5,1,1,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(30,5,16,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(31,5,18,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(32,5,19,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(33,5,20,0,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(34,5,21,0,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(35,5,22,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(36,5,44,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(37,6,1,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(38,6,16,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(39,6,25,1,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(40,6,26,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(41,6,30,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(42,6,32,0,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(43,6,33,0,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(44,6,47,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(45,7,16,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(46,7,17,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(47,7,20,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(48,7,21,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(49,7,22,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(50,7,25,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(51,7,43,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(52,8,16,1,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(53,8,17,1,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(54,8,18,1,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(55,8,20,0,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(56,8,43,0,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(57,8,46,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(58,9,28,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(59,9,29,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(60,9,36,1,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(61,9,39,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(62,9,40,0,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(63,9,43,0,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(64,9,46,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(65,10,1,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(66,10,28,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(67,10,36,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(68,10,37,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(69,10,38,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(70,10,41,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(71,10,43,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(72,11,32,1,4,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(73,11,36,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(74,11,39,1,4,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(75,11,40,1,4,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(76,11,41,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(77,11,42,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(78,11,48,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(79,11,45,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(80,12,1,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(81,12,16,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(82,12,18,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(83,12,19,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(84,12,20,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(85,12,21,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(86,12,22,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(87,12,45,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(88,13,28,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(89,13,29,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(90,13,43,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(91,13,44,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(92,13,45,1,1,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(93,14,5,1,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(94,14,9,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(95,14,12,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(96,14,13,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(97,14,16,1,3,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(98,14,28,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(99,14,30,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(100,14,45,0,2,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(101,15,5,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(102,15,9,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(103,15,12,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(104,15,13,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(105,15,16,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(106,15,28,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(107,15,30,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(108,15,47,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(109,16,2,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(110,16,6,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(111,16,12,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(112,16,13,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(113,16,14,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(114,16,44,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(115,16,46,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(116,17,32,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(117,17,36,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(118,17,39,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(119,17,40,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(120,17,41,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(121,17,42,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(122,17,48,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(123,17,44,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(124,18,7,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(125,18,28,1,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(126,18,30,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(127,18,31,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(128,18,32,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(129,18,34,1,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(130,18,35,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(131,18,45,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(132,19,1,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(133,19,16,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(134,19,18,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(135,19,19,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(136,19,23,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(137,19,24,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(138,19,27,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(139,19,47,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(140,20,32,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(141,20,36,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(142,20,39,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(143,20,40,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(144,20,41,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(145,20,42,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(146,20,48,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(147,20,46,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(148,21,7,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(149,21,13,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(150,21,16,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(151,21,30,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(152,21,31,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(153,21,34,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(154,21,45,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(155,21,48,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(156,22,28,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(157,22,29,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(158,22,36,1,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(159,22,39,1,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(160,22,40,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(161,22,43,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(162,23,3,1,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(163,23,4,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(164,23,10,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(165,23,11,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(166,23,12,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(167,23,13,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(168,23,16,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(169,23,30,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(170,23,45,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(171,24,1,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(172,24,16,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(173,24,18,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(174,24,19,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(175,24,23,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(176,24,24,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(177,24,27,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(178,24,44,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(179,25,1,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(180,25,23,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(181,25,24,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(182,25,27,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(183,25,30,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(184,25,31,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(185,25,33,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(186,25,43,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(187,26,3,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(188,26,4,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(189,26,8,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(190,26,10,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(191,26,12,1,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(192,26,13,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(193,26,43,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(194,27,28,1,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(195,27,29,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(196,27,30,1,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(197,27,32,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(198,27,36,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(199,27,45,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(200,27,43,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(201,28,29,1,3,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(202,28,31,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(203,28,32,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(204,28,33,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(205,28,35,1,4,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(206,28,36,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(207,28,48,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(208,28,44,0,2,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(209,29,28,1,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(210,29,29,1,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(211,29,43,1,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(212,29,44,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(213,29,45,1,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(214,29,46,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(215,30,28,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(216,30,29,1,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(217,30,36,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(218,30,39,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(219,30,40,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(220,30,43,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(221,31,5,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(222,31,9,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(223,31,12,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(224,31,13,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(225,31,16,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(226,31,28,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(227,31,30,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(228,31,47,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(229,32,28,1,1,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(230,32,29,1,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(231,32,43,1,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(232,32,44,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(233,32,45,1,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(234,33,1,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(235,33,16,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(236,33,18,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(237,33,19,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(238,33,20,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(239,33,21,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(240,33,22,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(241,33,43,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(242,34,3,1,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(243,34,4,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(244,34,8,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(245,34,10,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(246,34,12,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(247,34,13,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(248,34,47,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(249,35,2,1,1,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(250,35,6,1,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(251,35,12,1,1,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(252,35,13,1,1,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(253,35,14,0,1,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(254,35,44,0,1,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(255,35,45,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(256,36,1,1,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(257,36,16,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(258,36,18,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(259,36,19,1,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(260,36,20,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(261,36,21,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(262,36,22,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(263,36,44,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(264,37,7,0,1,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(265,37,28,1,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(266,37,30,1,1,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(267,37,31,1,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(268,37,32,1,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(269,37,34,1,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(270,37,35,0,1,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(271,37,43,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(272,38,29,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(273,38,31,1,4,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(274,38,32,1,4,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(275,38,33,1,4,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(276,38,35,1,4,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(277,38,36,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(278,38,48,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(279,38,47,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(280,39,28,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(281,39,29,1,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(282,39,30,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(283,39,32,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(284,39,36,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(285,39,45,1,3,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(286,39,46,0,2,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(287,40,3,1,1,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(288,40,5,1,1,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(289,40,8,1,1,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(290,40,12,1,1,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(291,40,16,0,1,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(292,40,44,0,1,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(293,40,47,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(294,41,2,1,3,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(295,41,6,1,3,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(296,41,12,1,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(297,41,13,1,3,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(298,41,14,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(299,41,44,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(300,41,43,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(301,42,3,1,3,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(302,42,4,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(303,42,10,1,3,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(304,42,11,1,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(305,42,12,1,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(306,42,13,1,3,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(307,42,16,1,3,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(308,42,30,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(309,42,43,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(310,43,1,1,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(311,43,16,1,1,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(312,43,18,1,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(313,43,19,1,1,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(314,43,23,1,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(315,43,24,0,1,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(316,43,27,0,1,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(317,43,43,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(318,44,1,1,4,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(319,44,23,1,4,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(320,44,24,1,4,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(321,44,27,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(322,44,30,1,4,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(323,44,31,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(324,44,33,1,3,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(325,44,47,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(326,45,1,1,3,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(327,45,16,1,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(328,45,25,1,3,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(329,45,26,1,3,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(330,45,30,1,3,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(331,45,32,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(332,45,33,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(333,45,46,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(334,46,3,1,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(335,46,4,0,1,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(336,46,8,1,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(337,46,10,1,1,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(338,46,12,1,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(339,46,13,0,1,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(340,46,43,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(341,47,3,1,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(342,47,5,1,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(343,47,8,1,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(344,47,12,1,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(345,47,16,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(346,47,44,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(347,47,43,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(348,48,5,1,3,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(349,48,9,1,3,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(350,48,12,1,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(351,48,13,1,3,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(352,48,16,1,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(353,48,28,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(354,48,30,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(355,48,46,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(356,49,28,1,1,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(357,49,29,1,1,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(358,49,43,1,1,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(359,49,44,0,1,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(360,49,45,1,1,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(361,50,16,1,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(362,50,17,1,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(363,50,18,1,1,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(364,50,20,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(365,50,43,0,2,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(366,51,28,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(367,51,29,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(368,51,30,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(369,51,32,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(370,51,36,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(371,51,45,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(372,51,46,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(373,52,1,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(374,52,16,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(375,52,25,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(376,52,26,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(377,52,30,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(378,52,32,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(379,52,33,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(380,52,43,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(381,53,32,1,4,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(382,53,36,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(383,53,39,1,4,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(384,53,40,1,4,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(385,53,41,1,4,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(386,53,42,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(387,53,48,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(388,53,45,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(389,54,3,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(390,54,4,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(391,54,10,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(392,54,11,1,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(393,54,12,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(394,54,13,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(395,54,16,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(396,54,30,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(397,54,45,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(398,55,3,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(399,55,12,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(400,55,13,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(401,55,15,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(402,55,34,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(403,55,46,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(404,55,44,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(405,56,7,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(406,56,13,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(407,56,16,1,4,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(408,56,30,1,4,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(409,56,31,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(410,56,34,1,4,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(411,56,45,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(412,56,48,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(413,56,43,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(414,57,1,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(415,57,16,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(416,57,18,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(417,57,19,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(418,57,23,1,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(419,57,24,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(420,57,27,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(421,57,47,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(422,58,1,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(423,58,28,1,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(424,58,36,1,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(425,58,37,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(426,58,38,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(427,58,41,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(428,58,47,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(429,59,7,0,1,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(430,59,31,0,1,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(431,59,34,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(432,59,43,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(433,59,45,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(434,59,47,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(435,59,48,1,3,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(436,59,44,0,2,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(437,60,1,1,2,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(438,60,16,1,3,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(439,60,25,1,3,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(440,60,26,1,3,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(441,60,30,1,2,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(442,60,32,0,2,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(443,60,33,0,2,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(444,60,47,0,2,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(445,61,28,1,1,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(446,61,29,1,1,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(447,61,43,1,1,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(448,61,44,0,2,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(449,61,45,1,2,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(450,61,46,0,2,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(451,62,3,1,3,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(452,62,4,0,2,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(453,62,10,1,3,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(454,62,11,1,3,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(455,62,12,1,3,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(456,62,13,1,3,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(457,62,16,1,2,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(458,62,30,0,2,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(459,62,44,0,2,'2026-12-10 01:12:43','2026-12-10 01:12:43');
/*!40000 ALTER TABLE `job_posting_skill` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_postings`
--

DROP TABLE IF EXISTS `job_postings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_postings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company_id` bigint(20) unsigned NOT NULL,
  `job_category_id` bigint(20) unsigned NOT NULL,
  `city_id` bigint(20) unsigned NOT NULL,
  `title` varchar(150) NOT NULL,
  `slug` varchar(190) NOT NULL,
  `work_type` enum('full_time','part_time','contract','internship','freelance') NOT NULL,
  `work_mode` enum('onsite','remote','hybrid') NOT NULL DEFAULT 'onsite',
  `salary_min` int(10) unsigned DEFAULT NULL,
  `salary_max` int(10) unsigned DEFAULT NULL,
  `min_experience` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `quota` smallint(5) unsigned NOT NULL DEFAULT 1,
  `description` text NOT NULL,
  `requirements` text DEFAULT NULL,
  `posted_at` date DEFAULT NULL,
  `deadline` date NOT NULL,
  `status` enum('draft','open','closed') NOT NULL DEFAULT 'draft',
  `views` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `job_postings_slug_unique` (`slug`),
  KEY `job_postings_company_id_foreign` (`company_id`),
  KEY `job_postings_job_category_id_foreign` (`job_category_id`),
  KEY `job_postings_city_id_foreign` (`city_id`),
  KEY `job_postings_status_deadline_index` (`status`,`deadline`),
  CONSTRAINT `job_postings_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`),
  CONSTRAINT `job_postings_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `job_postings_job_category_id_foreign` FOREIGN KEY (`job_category_id`) REFERENCES `job_categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=63 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_postings`
--

LOCK TABLES `job_postings` WRITE;
/*!40000 ALTER TABLE `job_postings` DISABLE KEYS */;
INSERT INTO `job_postings` VALUES
(1,1,3,1,'Backend Developer','backend-developer-pt-nusantara-digital-solusi-1','full_time','onsite',6750000,11000000,1,2,'PT Nusantara Digital Solusi membuka posisi Backend Developer. Membangun API dan logika bisnis di sisi server.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-22','2027-01-03','open',125,'2026-11-21 01:12:00','2026-11-22 01:12:00'),
(2,1,2,1,'Frontend Developer','frontend-developer-pt-nusantara-digital-solusi-2','full_time','remote',7250000,12000000,1,4,'PT Nusantara Digital Solusi membuka posisi Frontend Developer. Mengembangkan antarmuka web yang responsif.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-25','2026-12-29','open',39,'2026-11-24 01:12:00','2026-11-25 01:12:00'),
(3,1,1,1,'Magang Junior Web Developer','magang-junior-web-developer-pt-nusantara-digital-solusi-3','internship','remote',3500000,4000000,0,2,'PT Nusantara Digital Solusi membuka posisi Magang Junior Web Developer. Membangun dan memelihara halaman web sederhana.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-25','2027-01-21','open',87,'2026-11-24 01:12:00','2026-11-25 01:12:00'),
(4,1,6,1,'Magang QA Engineer','magang-qa-engineer-pt-nusantara-digital-solusi-4','internship','hybrid',3250000,4000000,0,2,'PT Nusantara Digital Solusi membuka posisi Magang QA Engineer. Menjamin kualitas perangkat lunak melalui pengujian.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-09','2026-12-04','closed',43,'2026-12-08 01:12:00','2026-12-09 01:12:00'),
(5,2,10,4,'Magang Data Analyst','magang-data-analyst-pt-data-insight-indonesia-5','internship','onsite',2750000,4000000,0,3,'PT Data Insight Indonesia membuka posisi Magang Data Analyst. Menganalisis data untuk menghasilkan insight bisnis.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-18','2026-12-29','open',300,'2026-11-17 01:12:00','2026-11-18 01:12:00'),
(6,2,12,4,'Magang Data Engineer','magang-data-engineer-pt-data-insight-indonesia-6','internship','hybrid',3250000,6000000,0,4,'PT Data Insight Indonesia membuka posisi Magang Data Engineer. Membangun pipeline dan infrastruktur data.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-19','2027-01-02','open',132,'2026-11-18 01:12:00','2026-11-19 01:12:00'),
(7,2,11,4,'Business Intelligence Analyst','business-intelligence-analyst-pt-data-insight-indonesia-7','full_time','onsite',10000000,17500000,3,1,'PT Data Insight Indonesia membuka posisi Business Intelligence Analyst. Membangun dashboard dan model data untuk manajemen.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-19','2027-01-11','open',359,'2026-11-18 01:12:00','2026-11-19 01:12:00'),
(8,2,9,4,'Magang Junior Data Analyst','magang-junior-data-analyst-pt-data-insight-indonesia-8','internship','hybrid',3000000,4000000,0,4,'PT Data Insight Indonesia membuka posisi Magang Junior Data Analyst. Mengolah data dan membuat laporan rutin.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-26','2026-12-28','open',211,'2026-11-25 01:12:00','2026-11-26 01:12:00'),
(9,3,19,8,'Magang SOC Analyst','magang-soc-analyst-pt-garuda-siber-aman-9','internship','remote',2750000,5500000,0,4,'PT Garuda Siber Aman membuka posisi Magang SOC Analyst. Memantau dan menganalisis alert keamanan.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-07','2027-01-18','open',175,'2026-12-06 01:12:00','2026-12-07 01:12:00'),
(10,3,20,8,'Penetration Tester','penetration-tester-pt-garuda-siber-aman-10','full_time','hybrid',10000000,16000000,3,2,'PT Garuda Siber Aman membuka posisi Penetration Tester. Menguji keamanan sistem dengan simulasi serangan.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-14','2026-12-27','open',61,'2026-11-13 01:12:00','2026-11-14 01:12:00'),
(11,3,21,8,'Security Engineer','security-engineer-pt-garuda-siber-aman-11','full_time','onsite',16500000,27000000,5,3,'PT Garuda Siber Aman membuka posisi Security Engineer. Merancang dan menerapkan kontrol keamanan organisasi.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-08','2027-01-24','open',109,'2026-12-07 01:12:00','2026-12-08 01:12:00'),
(12,4,10,1,'Data Analyst','data-analyst-pt-kilat-logistik-nusantara-12','full_time','onsite',7250000,10500000,1,4,'PT Kilat Logistik Nusantara membuka posisi Data Analyst. Menganalisis data untuk menghasilkan insight bisnis.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-23','2027-01-13','open',314,'2026-11-22 01:12:00','2026-11-23 01:12:00'),
(13,4,15,2,'IT Support','it-support-pt-kilat-logistik-nusantara-13','full_time','onsite',5000000,7000000,0,4,'PT Kilat Logistik Nusantara membuka posisi IT Support. Menangani masalah perangkat dan jaringan pengguna.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-01','2027-01-19','open',216,'2026-11-30 01:12:00','2026-12-01 01:12:00'),
(14,4,3,2,'Backend Developer','backend-developer-pt-kilat-logistik-nusantara-14','contract','hybrid',7250000,11000000,1,2,'PT Kilat Logistik Nusantara membuka posisi Backend Developer. Membangun API dan logika bisnis di sisi server.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-01','2027-01-17','open',302,'2026-11-30 01:12:00','2026-12-01 01:12:00'),
(15,5,3,4,'Backend Developer','backend-developer-pt-bayar-cepat-teknologi-15','full_time','onsite',7250000,12000000,1,4,'PT Bayar Cepat Teknologi membuka posisi Backend Developer. Membangun API dan logika bisnis di sisi server.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-01','2026-12-20','open',126,'2026-11-30 01:12:00','2026-12-01 01:12:00'),
(16,5,5,4,'Mobile Developer','mobile-developer-pt-bayar-cepat-teknologi-16','full_time','hybrid',7000000,11500000,1,4,'PT Bayar Cepat Teknologi membuka posisi Mobile Developer. Mengembangkan aplikasi Android.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-28','2027-01-08','open',257,'2026-11-27 01:12:00','2026-11-28 01:12:00'),
(17,5,21,4,'Security Engineer','security-engineer-pt-bayar-cepat-teknologi-17','full_time','remote',16500000,28000000,5,1,'PT Bayar Cepat Teknologi membuka posisi Security Engineer. Merancang dan menerapkan kontrol keamanan organisasi.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-27','2027-01-17','open',287,'2026-11-26 01:12:00','2026-11-27 01:12:00'),
(18,5,17,4,'DevOps Engineer','devops-engineer-pt-bayar-cepat-teknologi-18','full_time','hybrid',10250000,17000000,3,3,'PT Bayar Cepat Teknologi membuka posisi DevOps Engineer. Mengotomasi build, deployment, dan operasional.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-05','2027-01-24','open',193,'2026-12-04 01:12:00','2026-12-05 01:12:00'),
(19,6,13,5,'Data Scientist','data-scientist-pt-bank-digital-sejahtera-19','full_time','hybrid',10000000,17000000,3,4,'PT Bank Digital Sejahtera membuka posisi Data Scientist. Membangun model machine learning untuk masalah bisnis.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-29','2026-12-24','open',227,'2026-11-28 01:12:00','2026-11-29 01:12:00'),
(20,6,21,5,'Security Engineer','security-engineer-pt-bank-digital-sejahtera-20','full_time','onsite',16250000,27500000,5,2,'PT Bank Digital Sejahtera membuka posisi Security Engineer. Merancang dan menerapkan kontrol keamanan organisasi.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-08','2027-01-03','open',274,'2026-12-07 01:12:00','2026-12-08 01:12:00'),
(21,6,7,5,'Senior Software Engineer','senior-software-engineer-pt-bank-digital-sejahtera-21','full_time','remote',16250000,27500000,5,4,'PT Bank Digital Sejahtera membuka posisi Senior Software Engineer. Merancang sistem backend skala besar dan membimbing engineer junior.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-24','2026-12-28','open',196,'2026-11-23 01:12:00','2026-11-24 01:12:00'),
(22,6,19,5,'SOC Analyst','soc-analyst-pt-bank-digital-sejahtera-22','full_time','remote',7250000,11000000,1,3,'PT Bank Digital Sejahtera membuka posisi SOC Analyst. Memantau dan menganalisis alert keamanan.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-18','2027-01-24','open',87,'2026-11-17 01:12:00','2026-11-18 01:12:00'),
(23,7,4,4,'Fullstack Developer','fullstack-developer-pt-belanja-mudah-indonesia-23','full_time','remote',10750000,16000000,3,2,'PT Belanja Mudah Indonesia membuka posisi Fullstack Developer. Mengembangkan aplikasi web dari frontend hingga backend.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-14','2027-01-13','open',172,'2026-11-13 01:12:00','2026-11-14 01:12:00'),
(24,7,13,4,'Data Scientist','data-scientist-pt-belanja-mudah-indonesia-24','full_time','hybrid',10500000,18000000,3,2,'PT Belanja Mudah Indonesia membuka posisi Data Scientist. Membangun model machine learning untuk masalah bisnis.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-29','2027-01-24','open',82,'2026-11-28 01:12:00','2026-11-29 01:12:00'),
(25,7,14,4,'Machine Learning Engineer','machine-learning-engineer-pt-belanja-mudah-indonesia-25','full_time','hybrid',17000000,28000000,5,3,'PT Belanja Mudah Indonesia membuka posisi Machine Learning Engineer. Membawa model machine learning ke produksi.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-18','2027-01-11','open',61,'2026-11-17 01:12:00','2026-11-18 01:12:00'),
(26,7,2,4,'Frontend Developer','frontend-developer-pt-belanja-mudah-indonesia-26','full_time','remote',6750000,10000000,1,3,'PT Belanja Mudah Indonesia membuka posisi Frontend Developer. Mengembangkan antarmuka web yang responsif.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-30','2026-12-03','closed',18,'2026-11-29 01:12:00','2026-11-30 01:12:00'),
(27,8,16,12,'System Administrator','system-administrator-pt-telekomunikasi-andalas-27','full_time','remote',6500000,11500000,1,1,'PT Telekomunikasi Andalas membuka posisi System Administrator. Mengelola server dan infrastruktur TI.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-18','2027-01-21','open',265,'2026-11-17 01:12:00','2026-11-18 01:12:00'),
(28,8,18,12,'Cloud Engineer','cloud-engineer-pt-telekomunikasi-andalas-28','full_time','hybrid',17000000,27500000,5,1,'PT Telekomunikasi Andalas membuka posisi Cloud Engineer. Merancang arsitektur cloud yang andal dan efisien.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-23','2027-01-05','open',184,'2026-11-22 01:12:00','2026-11-23 01:12:00'),
(29,8,15,12,'IT Support','it-support-pt-telekomunikasi-andalas-29','full_time','hybrid',5000000,8500000,0,1,'PT Telekomunikasi Andalas membuka posisi IT Support. Menangani masalah perangkat dan jaringan pengguna.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-27','2027-01-22','open',350,'2026-11-26 01:12:00','2026-11-27 01:12:00'),
(30,8,19,12,'SOC Analyst','soc-analyst-pt-telekomunikasi-andalas-30','contract','hybrid',7000000,10000000,1,2,'PT Telekomunikasi Andalas membuka posisi SOC Analyst. Memantau dan menganalisis alert keamanan.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-26','2026-12-20','open',207,'2026-11-25 01:12:00','2026-11-26 01:12:00'),
(31,9,3,9,'Backend Developer','backend-developer-pt-sehat-sentosa-medika-31','full_time','remote',6750000,10000000,1,4,'PT Sehat Sentosa Medika membuka posisi Backend Developer. Membangun API dan logika bisnis di sisi server.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-20','2026-12-30','open',141,'2026-11-19 01:12:00','2026-11-20 01:12:00'),
(32,9,15,9,'IT Support','it-support-pt-sehat-sentosa-medika-32','full_time','hybrid',4750000,7500000,0,4,'PT Sehat Sentosa Medika membuka posisi IT Support. Menangani masalah perangkat dan jaringan pengguna.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-21','2027-01-20','open',47,'2026-11-20 01:12:00','2026-11-21 01:12:00'),
(33,9,10,9,'Data Analyst','data-analyst-pt-sehat-sentosa-medika-33','contract','hybrid',7000000,10000000,1,1,'PT Sehat Sentosa Medika membuka posisi Data Analyst. Menganalisis data untuk menghasilkan insight bisnis.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-05','2026-12-23','open',316,'2026-12-04 01:12:00','2026-12-05 01:12:00'),
(34,10,2,10,'Frontend Developer','frontend-developer-pt-ruang-belajar-kita-34','contract','remote',6750000,10000000,1,3,'PT Ruang Belajar Kita membuka posisi Frontend Developer. Mengembangkan antarmuka web yang responsif.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-15','2026-12-31','open',122,'2026-11-14 01:12:00','2026-11-15 01:12:00'),
(35,10,5,10,'Magang Mobile Developer','magang-mobile-developer-pt-ruang-belajar-kita-35','internship','onsite',2500000,6000000,0,1,'PT Ruang Belajar Kita membuka posisi Magang Mobile Developer. Mengembangkan aplikasi Android.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-05','2027-01-01','open',178,'2026-12-04 01:12:00','2026-12-05 01:12:00'),
(36,10,10,10,'Data Analyst','data-analyst-pt-ruang-belajar-kita-36','full_time','onsite',7500000,10000000,1,2,'PT Ruang Belajar Kita membuka posisi Data Analyst. Menganalisis data untuk menghasilkan insight bisnis.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-03','2027-01-03','open',193,'2026-12-02 01:12:00','2026-12-03 01:12:00'),
(37,11,17,6,'Magang DevOps Engineer','magang-devops-engineer-pt-awan-komputasi-indonesia-37','internship','hybrid',3000000,5500000,0,3,'PT Awan Komputasi Indonesia membuka posisi Magang DevOps Engineer. Mengotomasi build, deployment, dan operasional.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-06','2027-01-16','open',248,'2026-12-05 01:12:00','2026-12-06 01:12:00'),
(38,11,18,6,'Cloud Engineer','cloud-engineer-pt-awan-komputasi-indonesia-38','full_time','onsite',16000000,26000000,5,4,'PT Awan Komputasi Indonesia membuka posisi Cloud Engineer. Merancang arsitektur cloud yang andal dan efisien.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-27','2026-12-24','open',279,'2026-11-26 01:12:00','2026-11-27 01:12:00'),
(39,11,16,6,'System Administrator','system-administrator-pt-awan-komputasi-indonesia-39','full_time','hybrid',6750000,10000000,1,2,'PT Awan Komputasi Indonesia membuka posisi System Administrator. Mengelola server dan infrastruktur TI.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-01','2026-12-26','open',322,'2026-11-30 01:12:00','2026-12-01 01:12:00'),
(40,12,1,3,'Magang Junior Web Developer','magang-junior-web-developer-pt-inovasi-kode-bersama-40','internship','hybrid',3500000,5000000,0,1,'PT Inovasi Kode Bersama membuka posisi Magang Junior Web Developer. Membangun dan memelihara halaman web sederhana.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-27','2026-12-29','open',57,'2026-11-26 01:12:00','2026-11-27 01:12:00'),
(41,12,5,3,'Mobile Developer','mobile-developer-pt-inovasi-kode-bersama-41','full_time','onsite',7000000,10500000,1,1,'PT Inovasi Kode Bersama membuka posisi Mobile Developer. Mengembangkan aplikasi Android.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-19','2027-01-03','open',207,'2026-11-18 01:12:00','2026-11-19 01:12:00'),
(42,12,4,3,'Fullstack Developer','fullstack-developer-pt-inovasi-kode-bersama-42','full_time','onsite',10500000,16500000,3,4,'PT Inovasi Kode Bersama membuka posisi Fullstack Developer. Mengembangkan aplikasi web dari frontend hingga backend.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-09','2026-12-20','open',385,'2026-12-08 01:12:00','2026-12-09 01:12:00'),
(43,13,13,1,'Magang Data Scientist','magang-data-scientist-pt-pintar-analitika-43','internship','hybrid',3000000,5500000,0,3,'PT Pintar Analitika membuka posisi Magang Data Scientist. Membangun model machine learning untuk masalah bisnis.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-25','2027-01-24','open',168,'2026-11-24 01:12:00','2026-11-25 01:12:00'),
(44,13,14,1,'Machine Learning Engineer','machine-learning-engineer-pt-pintar-analitika-44','full_time','remote',16000000,27500000,5,1,'PT Pintar Analitika membuka posisi Machine Learning Engineer. Membawa model machine learning ke produksi.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-27','2027-01-18','open',312,'2026-11-26 01:12:00','2026-11-27 01:12:00'),
(45,13,12,1,'Data Engineer','data-engineer-pt-pintar-analitika-45','full_time','remote',11000000,16500000,3,2,'PT Pintar Analitika membuka posisi Data Engineer. Membangun pipeline dan infrastruktur data.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-24','2027-01-10','open',160,'2026-11-23 01:12:00','2026-11-24 01:12:00'),
(46,14,2,11,'Magang Frontend Developer','magang-frontend-developer-pt-pulau-dewata-kreatif-46','internship','hybrid',2750000,5500000,0,4,'PT Pulau Dewata Kreatif membuka posisi Magang Frontend Developer. Mengembangkan antarmuka web yang responsif.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-03','2026-12-25','open',148,'2026-12-02 01:12:00','2026-12-03 01:12:00'),
(47,14,1,11,'Junior Web Developer','junior-web-developer-pt-pulau-dewata-kreatif-47','full_time','onsite',5250000,6500000,0,2,'PT Pulau Dewata Kreatif membuka posisi Junior Web Developer. Membangun dan memelihara halaman web sederhana.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-07','2027-01-17','open',125,'2026-12-06 01:12:00','2026-12-07 01:12:00'),
(48,15,3,14,'Backend Developer','backend-developer-pt-celebes-teknologi-48','full_time','remote',6750000,11500000,1,1,'PT Celebes Teknologi membuka posisi Backend Developer. Membangun API dan logika bisnis di sisi server.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-23','2027-01-06','open',366,'2026-11-22 01:12:00','2026-11-23 01:12:00'),
(49,15,15,14,'Magang IT Support','magang-it-support-pt-celebes-teknologi-49','internship','hybrid',3000000,5000000,0,2,'PT Celebes Teknologi membuka posisi Magang IT Support. Menangani masalah perangkat dan jaringan pengguna.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-02','2026-12-30','open',345,'2026-12-01 01:12:00','2026-12-02 01:12:00'),
(50,15,9,14,'Junior Data Analyst','junior-data-analyst-pt-celebes-teknologi-50','full_time','remote',4500000,8500000,0,4,'PT Celebes Teknologi membuka posisi Junior Data Analyst. Mengolah data dan membuat laporan rutin.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-06','2027-01-06','open',182,'2026-12-05 01:12:00','2026-12-06 01:12:00'),
(51,16,16,15,'System Administrator','system-administrator-pt-borneo-energi-digital-51','full_time','hybrid',7000000,12000000,1,3,'PT Borneo Energi Digital membuka posisi System Administrator. Mengelola server dan infrastruktur TI.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-13','2026-12-23','open',201,'2026-11-12 01:12:00','2026-11-13 01:12:00'),
(52,16,12,15,'Data Engineer','data-engineer-pt-borneo-energi-digital-52','full_time','hybrid',10500000,16500000,3,2,'PT Borneo Energi Digital membuka posisi Data Engineer. Membangun pipeline dan infrastruktur data.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-03','2026-12-29','open',152,'2026-12-02 01:12:00','2026-12-03 01:12:00'),
(53,16,21,15,'Security Engineer','security-engineer-pt-borneo-energi-digital-53','full_time','remote',16500000,26000000,5,4,'PT Borneo Energi Digital membuka posisi Security Engineer. Merancang dan menerapkan kontrol keamanan organisasi.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-09','2027-01-17','open',231,'2026-12-08 01:12:00','2026-12-09 01:12:00'),
(54,17,4,13,'Fullstack Developer','fullstack-developer-pt-sriwijaya-sistem-informasi-54','full_time','hybrid',10250000,17500000,3,2,'PT Sriwijaya Sistem Informasi membuka posisi Fullstack Developer. Mengembangkan aplikasi web dari frontend hingga backend.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-18','2027-01-03','open',188,'2026-11-17 01:12:00','2026-11-18 01:12:00'),
(55,17,6,13,'QA Engineer','qa-engineer-pt-sriwijaya-sistem-informasi-55','full_time','onsite',6750000,10500000,1,2,'PT Sriwijaya Sistem Informasi membuka posisi QA Engineer. Menjamin kualitas perangkat lunak melalui pengujian.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-12-06','2027-01-19','open',323,'2026-12-05 01:12:00','2026-12-06 01:12:00'),
(56,18,7,8,'Senior Software Engineer','senior-software-engineer-pt-investasi-pintar-nusantara-56','full_time','onsite',17000000,28000000,5,1,'PT Investasi Pintar Nusantara membuka posisi Senior Software Engineer. Merancang sistem backend skala besar dan membimbing engineer junior.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-27','2026-12-21','open',243,'2026-11-26 01:12:00','2026-11-27 01:12:00'),
(57,18,13,8,'Data Scientist','data-scientist-pt-investasi-pintar-nusantara-57','full_time','onsite',11000000,17000000,3,3,'PT Investasi Pintar Nusantara membuka posisi Data Scientist. Membangun model machine learning untuk masalah bisnis.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-26','2027-01-18','open',23,'2026-11-25 01:12:00','2026-11-26 01:12:00'),
(58,18,20,8,'Penetration Tester','penetration-tester-pt-investasi-pintar-nusantara-58','full_time','onsite',11000000,16000000,3,2,'PT Investasi Pintar Nusantara membuka posisi Penetration Tester. Menguji keamanan sistem dengan simulasi serangan.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-28','2027-01-05','open',207,'2026-11-27 01:12:00','2026-11-28 01:12:00'),
(59,18,8,8,'Magang Engineering Manager','magang-engineering-manager-pt-investasi-pintar-nusantara-59','internship','hybrid',3500000,4000000,0,2,'PT Investasi Pintar Nusantara membuka posisi Magang Engineering Manager. Memimpin tim engineering dan proses pengembangan.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik','2026-11-14','2027-01-23','open',221,'2026-11-13 01:12:00','2026-11-14 01:12:00'),
(60,19,12,7,'Data Engineer','data-engineer-pt-bekasi-smart-factory-60','full_time','remote',10500000,17000000,3,2,'PT Bekasi Smart Factory membuka posisi Data Engineer. Membangun pipeline dan infrastruktur data.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik',NULL,'2026-12-25','draft',51,'2026-11-21 01:12:00','2026-11-22 01:12:00'),
(61,19,15,7,'IT Support','it-support-pt-bekasi-smart-factory-61','contract','hybrid',5000000,8000000,0,1,'PT Bekasi Smart Factory membuka posisi IT Support. Menangani masalah perangkat dan jaringan pengguna.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik',NULL,'2027-01-06','draft',31,'2026-12-07 01:12:00','2026-12-08 01:12:00'),
(62,20,4,3,'Fullstack Developer','fullstack-developer-pt-startup-baru-sejahtera-62','full_time','remote',10250000,17500000,3,1,'PT Startup Baru Sejahtera membuka posisi Fullstack Developer. Mengembangkan aplikasi web dari frontend hingga backend.\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi','- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik',NULL,'2026-12-28','draft',90,'2026-11-11 01:12:00','2026-11-12 01:12:00');
/*!40000 ALTER TABLE `job_postings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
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
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_12_01_000001_create_master_tables',1),
(5,'2026_12_01_000002_create_companies_and_job_postings_tables',1),
(6,'2026_12_01_000003_create_seekers_and_applications_tables',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
-- Table structure for table `saved_jobs`
--

DROP TABLE IF EXISTS `saved_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `saved_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `job_posting_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `saved_jobs_user_id_job_posting_id_unique` (`user_id`,`job_posting_id`),
  KEY `saved_jobs_job_posting_id_foreign` (`job_posting_id`),
  CONSTRAINT `saved_jobs_job_posting_id_foreign` FOREIGN KEY (`job_posting_id`) REFERENCES `job_postings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `saved_jobs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=121 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `saved_jobs`
--

LOCK TABLES `saved_jobs` WRITE;
/*!40000 ALTER TABLE `saved_jobs` DISABLE KEYS */;
INSERT INTO `saved_jobs` VALUES
(1,22,43,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(2,22,57,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(3,23,24,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(4,23,31,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(5,24,33,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(6,24,36,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(7,25,31,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(8,25,48,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(9,26,15,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(10,26,31,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(11,27,29,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(12,27,32,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(13,28,17,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(14,28,18,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(15,29,49,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(16,29,2,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(17,30,23,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(18,30,42,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(19,31,1,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(20,31,6,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(21,32,14,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(22,32,15,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(23,33,21,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(24,33,56,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(25,34,55,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(26,34,23,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(27,35,56,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(28,35,3,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(29,36,8,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(30,36,50,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(31,37,2,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(32,37,13,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(33,38,49,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(34,38,51,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(35,39,28,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(36,39,38,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(37,40,31,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(38,40,33,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(39,41,50,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(40,41,56,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(41,42,16,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(42,42,29,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(43,43,35,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(44,43,41,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(45,44,9,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(46,44,22,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(47,45,21,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(48,45,23,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(49,46,51,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(50,46,18,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(51,47,41,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(52,47,56,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(53,48,7,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(54,48,25,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(55,49,9,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(56,49,22,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(57,50,29,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(58,50,32,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(59,51,22,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(60,51,30,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(61,52,8,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(62,52,21,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(63,53,9,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(64,53,22,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(65,54,1,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(66,54,5,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(67,55,23,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(68,55,35,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(69,56,32,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(70,56,49,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(71,57,24,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(72,57,43,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(73,58,47,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(74,58,6,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(75,59,31,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(76,59,48,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(77,60,9,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(78,60,22,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(79,61,49,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(80,61,51,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(81,62,49,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(82,62,51,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(83,63,40,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(84,63,46,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(85,64,1,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(86,64,5,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(87,65,39,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(88,65,51,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(89,66,47,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(90,66,23,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(91,67,56,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(92,67,9,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(93,68,8,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(94,68,50,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(95,69,24,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(96,69,33,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(97,70,57,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(98,70,8,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(99,71,3,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(100,71,4,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(101,72,22,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(102,72,30,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(103,73,55,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(104,73,1,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(105,74,54,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(106,74,3,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(107,75,5,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(108,75,12,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(109,76,4,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(110,76,16,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(111,77,4,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(112,77,9,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(113,78,8,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(114,78,50,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(115,79,27,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(116,79,35,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(117,80,19,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(118,80,24,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(119,81,47,'2026-12-10 01:13:00','2026-12-10 01:13:00'),
(120,81,59,'2026-12-10 01:13:00','2026-12-10 01:13:00');
/*!40000 ALTER TABLE `saved_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `seeker_profiles`
--

DROP TABLE IF EXISTS `seeker_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `seeker_profiles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `city_id` bigint(20) unsigned DEFAULT NULL,
  `education_id` bigint(20) unsigned DEFAULT NULL,
  `seeker_type` enum('fresh_graduate','profesional') NOT NULL DEFAULT 'fresh_graduate',
  `headline` varchar(150) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `gender` enum('L','P') DEFAULT NULL,
  `graduation_year` smallint(5) unsigned DEFAULT NULL,
  `gpa` decimal(3,2) DEFAULT NULL,
  `years_experience` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `expected_salary` int(10) unsigned DEFAULT NULL,
  `summary` text DEFAULT NULL,
  `cv_path` varchar(255) DEFAULT NULL,
  `cv_original_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `seeker_profiles_user_id_unique` (`user_id`),
  KEY `seeker_profiles_city_id_foreign` (`city_id`),
  KEY `seeker_profiles_education_id_foreign` (`education_id`),
  CONSTRAINT `seeker_profiles_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE SET NULL,
  CONSTRAINT `seeker_profiles_education_id_foreign` FOREIGN KEY (`education_id`) REFERENCES `educations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `seeker_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `seeker_profiles`
--

LOCK TABLES `seeker_profiles` WRITE;
/*!40000 ALTER TABLE `seeker_profiles` DISABLE KEYS */;
INSERT INTO `seeker_profiles` VALUES
(1,22,1,4,'fresh_graduate','Fresh graduate · calon Data Analyst','2004-06-14','L',2026,3.85,0,5750000,'Lulusan S1 Teknik Informatika yang berminat sebagai Data Analyst. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-achmad-najwa-1.pdf','CV_Achmad_Najwa.pdf','2026-12-10 01:12:43','2026-12-10 01:12:43'),
(2,23,6,9,'fresh_graduate','Fresh graduate · calon Junior Data Analyst','2004-12-09','P',2025,2.94,0,5750000,'Lulusan S2 Ilmu Komputer yang berminat sebagai Junior Data Analyst. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-siti-saputra-2.pdf','CV_Siti_Saputra.pdf','2026-12-10 01:12:43','2026-12-10 01:12:43'),
(3,24,8,4,'profesional','Data Scientist · 2 tahun pengalaman','2001-12-26','L',2024,3.51,2,9500000,'Lulusan S1 Teknik Informatika yang berminat sebagai Data Scientist. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-budi-wibowo-3.pdf','CV_Budi_Wibowo.pdf','2026-12-10 01:12:44','2026-12-10 01:12:44'),
(4,25,4,5,'fresh_graduate','Fresh graduate · calon Junior Web Developer','2004-02-12','P',2025,3.58,0,5250000,'Lulusan S1 Sistem Informasi yang berminat sebagai Junior Web Developer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-dewi-rahmawati-4.pdf','CV_Dewi_Rahmawati.pdf','2026-12-10 01:12:44','2026-12-10 01:12:44'),
(5,26,7,2,'profesional','Fullstack Developer · 2 tahun pengalaman','2001-12-16','L',2024,3.02,2,8250000,'Lulusan D3 Teknik Informatika yang berminat sebagai Fullstack Developer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-rizky-wulandari-5.pdf','CV_Rizky_Wulandari.pdf','2026-12-10 01:12:44','2026-12-10 01:12:44'),
(6,27,2,5,'fresh_graduate','Fresh graduate · calon QA Engineer','2004-10-13','P',2025,3.08,0,4500000,'Lulusan S1 Sistem Informasi yang berminat sebagai QA Engineer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-nur-utami-6.pdf','CV_Nur_Utami.pdf','2026-12-10 01:12:44','2026-12-10 01:12:44'),
(7,28,5,7,'profesional','Penetration Tester · 2 tahun pengalaman','2002-07-26','L',2024,3.25,2,9250000,'Lulusan S1 Teknik Elektro yang berminat sebagai Penetration Tester. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-fajar-santoso-7.pdf','CV_Fajar_Santoso.pdf','2026-12-10 01:12:45','2026-12-10 01:12:45'),
(8,29,4,7,'profesional','Penetration Tester · 4 tahun pengalaman','2000-01-13','P',2022,3.48,4,12250000,'Lulusan S1 Teknik Elektro yang berminat sebagai Penetration Tester. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-intan-kurniawan-8.pdf','CV_Intan_Kurniawan.pdf','2026-12-10 01:12:45','2026-12-10 01:12:45'),
(9,30,1,2,'profesional','Mobile Developer · 2 tahun pengalaman','2002-10-25','L',2024,3.82,2,8750000,'Lulusan D3 Teknik Informatika yang berminat sebagai Mobile Developer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-andi-firmansyah-9.pdf','CV_Andi_Firmansyah.pdf','2026-12-10 01:12:45','2026-12-10 01:12:45'),
(10,31,8,8,'profesional','Data Scientist · 2 tahun pengalaman','2002-02-28','P',2024,3.04,2,9000000,'Lulusan S1 Matematika yang berminat sebagai Data Scientist. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-putri-lestari-10.pdf','CV_Putri_Lestari.pdf','2026-12-10 01:12:46','2026-12-10 01:12:46'),
(11,32,5,1,'profesional','Fullstack Developer · 3 tahun pengalaman','2001-07-01','L',2022,3.37,3,10250000,'Lulusan SMK Rekayasa Perangkat Lunak yang berminat sebagai Fullstack Developer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-dimas-nugroho-11.pdf','CV_Dimas_Nugroho.pdf','2026-12-10 01:12:46','2026-12-10 01:12:46'),
(12,33,8,2,'profesional','Backend Developer · 2 tahun pengalaman','2002-07-15','P',2023,3.41,2,9500000,'Lulusan D3 Teknik Informatika yang berminat sebagai Backend Developer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-ayu-anggraini-12.pdf','CV_Ayu_Anggraini.pdf','2026-12-10 01:12:46','2026-12-10 01:12:46'),
(13,34,11,2,'profesional','Frontend Developer · 2 tahun pengalaman','2002-11-13','L',2024,3.43,2,9250000,'Lulusan D3 Teknik Informatika yang berminat sebagai Frontend Developer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-yoga-hidayat-13.pdf','CV_Yoga_Hidayat.pdf','2026-12-10 01:12:46','2026-12-10 01:12:46'),
(14,35,8,3,'fresh_graduate','Fresh graduate · calon Backend Developer','2004-09-28','P',2025,3.35,0,5500000,'Lulusan D4 Teknik Informatika yang berminat sebagai Backend Developer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-rina-maharani-14.pdf','CV_Rina_Maharani.pdf','2026-12-10 01:12:47','2026-12-10 01:12:47'),
(15,36,13,5,'fresh_graduate','Fresh graduate · calon Data Analyst','2003-08-30','L',2024,3.90,1,6500000,'Lulusan S1 Sistem Informasi yang berminat sebagai Data Analyst. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-agus-ramadhan-15.pdf','CV_Agus_Ramadhan.pdf','2026-12-10 01:12:47','2026-12-10 01:12:47'),
(16,37,8,4,'profesional','QA Engineer · 2 tahun pengalaman','2002-11-30','P',2024,3.87,2,9500000,'Lulusan S1 Teknik Informatika yang berminat sebagai QA Engineer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-fitri-aini-16.pdf','CV_Fitri_Aini.pdf','2026-12-10 01:12:47','2026-12-10 01:12:47'),
(17,38,9,4,'profesional','SOC Analyst · 2 tahun pengalaman','2002-03-02','L',2024,3.75,2,8250000,'Lulusan S1 Teknik Informatika yang berminat sebagai SOC Analyst. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-hendra-setiawan-17.pdf','CV_Hendra_Setiawan.pdf','2026-12-10 01:12:47','2026-12-10 01:12:47'),
(18,39,1,4,'profesional','DevOps Engineer · 3 tahun pengalaman','2001-08-24','P',2022,3.40,3,11000000,'Lulusan S1 Teknik Informatika yang berminat sebagai DevOps Engineer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-lestari-safitri-18.pdf','CV_Lestari_Safitri.pdf','2026-12-10 01:12:48','2026-12-10 01:12:48'),
(19,40,8,4,'profesional','Business Intelligence Analyst · 4 tahun pengalaman','2000-02-01','L',2021,3.89,4,12000000,'Lulusan S1 Teknik Informatika yang berminat sebagai Business Intelligence Analyst. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-bayu-permatasari-19.pdf','CV_Bayu_Permatasari.pdf','2026-12-10 01:12:48','2026-12-10 01:12:48'),
(20,41,8,8,'profesional','Data Engineer · 2 tahun pengalaman','2002-04-06','P',2024,3.87,2,8750000,'Lulusan S1 Matematika yang berminat sebagai Data Engineer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-mega-purnamasari-20.pdf','CV_Mega_Purnamasari.pdf','2026-12-10 01:12:48','2026-12-10 01:12:48'),
(21,42,7,4,'profesional','Business Intelligence Analyst · 3 tahun pengalaman','2001-02-13','L',2022,3.17,3,10250000,'Lulusan S1 Teknik Informatika yang berminat sebagai Business Intelligence Analyst. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-reza-pratama-21.pdf','CV_Reza_Pratama.pdf','2026-12-10 01:12:48','2026-12-10 01:12:48'),
(22,43,10,2,'fresh_graduate','Fresh graduate · calon Junior Web Developer','2002-12-24','P',2024,3.73,1,7500000,'Lulusan D3 Teknik Informatika yang berminat sebagai Junior Web Developer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-nadia-saputra-22.pdf','CV_Nadia_Saputra.pdf','2026-12-10 01:12:49','2026-12-10 01:12:49'),
(23,44,14,3,'fresh_graduate','Fresh graduate · calon IT Support','2004-09-11','L',2026,2.99,0,4500000,'Lulusan D4 Teknik Informatika yang berminat sebagai IT Support. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-galih-wibowo-23.pdf','CV_Galih_Wibowo.pdf','2026-12-10 01:12:49','2026-12-10 01:12:49'),
(24,45,13,5,'fresh_graduate','Fresh graduate · calon Backend Developer','2004-02-23','P',2026,3.95,0,5250000,'Lulusan S1 Sistem Informasi yang berminat sebagai Backend Developer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-sari-rahmawati-24.pdf','CV_Sari_Rahmawati.pdf','2026-12-10 01:12:49','2026-12-10 01:12:49'),
(25,46,8,3,'profesional','Cloud Engineer · 5 tahun pengalaman','1999-09-06','L',2020,3.17,5,13750000,'Lulusan D4 Teknik Informatika yang berminat sebagai Cloud Engineer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-wahyu-wulandari-25.pdf','CV_Wahyu_Wulandari.pdf','2026-12-10 01:12:50','2026-12-10 01:12:50'),
(26,47,3,1,'fresh_graduate','Fresh graduate · calon Backend Developer','2003-12-09','P',2025,3.76,1,6500000,'Lulusan SMK Rekayasa Perangkat Lunak yang berminat sebagai Backend Developer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-kartika-utami-26.pdf','CV_Kartika_Utami.pdf','2026-12-10 01:12:50','2026-12-10 01:12:50'),
(27,48,9,9,'fresh_graduate','Fresh graduate · calon Data Analyst','2004-08-22','L',2025,3.57,0,5500000,'Lulusan S2 Ilmu Komputer yang berminat sebagai Data Analyst. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-ilham-santoso-27.pdf','CV_Ilham_Santoso.pdf','2026-12-10 01:12:50','2026-12-10 01:12:50'),
(28,49,4,4,'profesional','Penetration Tester · 4 tahun pengalaman','2000-08-07','P',2022,3.58,4,12500000,'Lulusan S1 Teknik Informatika yang berminat sebagai Penetration Tester. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-anisa-kurniawan-28.pdf','CV_Anisa_Kurniawan.pdf','2026-12-10 01:12:50','2026-12-10 01:12:50'),
(29,50,8,5,'fresh_graduate','Fresh graduate · calon Mobile Developer','2004-08-29','L',2025,3.47,0,5750000,'Lulusan S1 Sistem Informasi yang berminat sebagai Mobile Developer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-rafi-firmansyah-29.pdf','CV_Rafi_Firmansyah.pdf','2026-12-10 01:12:51','2026-12-10 01:12:51'),
(30,51,1,4,'fresh_graduate','Fresh graduate · calon IT Support','2004-10-04','P',2025,3.94,0,6000000,'Lulusan S1 Teknik Informatika yang berminat sebagai IT Support. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-dinda-lestari-30.pdf','CV_Dinda_Lestari.pdf','2026-12-10 01:12:51','2026-12-10 01:12:51'),
(31,52,1,9,'profesional','Data Engineer · 4 tahun pengalaman','2000-05-29','L',2022,3.50,4,12750000,'Lulusan S2 Ilmu Komputer yang berminat sebagai Data Engineer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-achmad-nugroho-31.pdf','CV_Achmad_Nugroho.pdf','2026-12-10 01:12:51','2026-12-10 01:12:51'),
(32,53,12,3,'fresh_graduate','Fresh graduate · calon IT Support','2004-01-31','P',2026,3.64,0,4750000,'Lulusan D4 Teknik Informatika yang berminat sebagai IT Support. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-siti-anggraini-32.pdf','CV_Siti_Anggraini.pdf','2026-12-10 01:12:51','2026-12-10 01:12:51'),
(33,54,1,2,'profesional','Senior Software Engineer · 4 tahun pengalaman','2000-07-31','L',2022,3.21,4,12500000,'Lulusan D3 Teknik Informatika yang berminat sebagai Senior Software Engineer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-budi-hidayat-33.pdf','CV_Budi_Hidayat.pdf','2026-12-10 01:12:52','2026-12-10 01:12:52'),
(34,55,8,1,'profesional','Backend Developer · 2 tahun pengalaman','2002-03-22','P',2024,3.78,2,9000000,'Lulusan SMK Rekayasa Perangkat Lunak yang berminat sebagai Backend Developer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-dewi-maharani-34.pdf','CV_Dewi_Maharani.pdf','2026-12-10 01:12:52','2026-12-10 01:12:52'),
(35,56,5,3,'fresh_graduate','Fresh graduate · calon System Administrator','2004-12-02','L',2026,3.31,0,4500000,'Lulusan D4 Teknik Informatika yang berminat sebagai System Administrator. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-rizky-ramadhan-35.pdf','CV_Rizky_Ramadhan.pdf','2026-12-10 01:12:52','2026-12-10 01:12:52'),
(36,57,7,8,'fresh_graduate','Fresh graduate · calon Data Analyst','2003-06-25','P',2025,3.79,1,7250000,'Lulusan S1 Matematika yang berminat sebagai Data Analyst. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-nur-aini-36.pdf','CV_Nur_Aini.pdf','2026-12-10 01:12:52','2026-12-10 01:12:52'),
(37,58,1,2,'fresh_graduate','Fresh graduate · calon QA Engineer','2003-08-14','L',2025,3.10,1,6750000,'Lulusan D3 Teknik Informatika yang berminat sebagai QA Engineer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-fajar-setiawan-37.pdf','CV_Fajar_Setiawan.pdf','2026-12-10 01:12:53','2026-12-10 01:12:53'),
(38,59,4,9,'fresh_graduate','Fresh graduate · calon Data Analyst','2004-03-01','P',2026,3.63,0,4500000,'Lulusan S2 Ilmu Komputer yang berminat sebagai Data Analyst. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-intan-safitri-38.pdf','CV_Intan_Safitri.pdf','2026-12-10 01:12:53','2026-12-10 01:12:53'),
(39,60,4,4,'fresh_graduate','Fresh graduate · calon IT Support','2004-05-09','L',2026,3.63,0,5750000,'Lulusan S1 Teknik Informatika yang berminat sebagai IT Support. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-andi-permatasari-39.pdf','CV_Andi_Permatasari.pdf','2026-12-10 01:12:53','2026-12-10 01:12:53'),
(40,61,1,4,'profesional','SOC Analyst · 2 tahun pengalaman','2002-07-10','P',2023,2.93,2,9500000,'Lulusan S1 Teknik Informatika yang berminat sebagai SOC Analyst. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-putri-purnamasari-40.pdf','CV_Putri_Purnamasari.pdf','2026-12-10 01:12:54','2026-12-10 01:12:54'),
(41,62,8,2,'profesional','DevOps Engineer · 4 tahun pengalaman','2000-05-15','L',2021,3.14,4,12250000,'Lulusan D3 Teknik Informatika yang berminat sebagai DevOps Engineer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-dimas-pratama-41.pdf','CV_Dimas_Pratama.pdf','2026-12-10 01:12:54','2026-12-10 01:12:54'),
(42,63,6,2,'fresh_graduate','Fresh graduate · calon Mobile Developer','2004-12-02','P',2026,3.79,0,4750000,'Lulusan D3 Teknik Informatika yang berminat sebagai Mobile Developer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-ayu-saputra-42.pdf','CV_Ayu_Saputra.pdf','2026-12-10 01:12:54','2026-12-10 01:12:54'),
(43,64,4,9,'fresh_graduate','Fresh graduate · calon Junior Data Analyst','2004-02-01','L',2025,3.52,0,5000000,'Lulusan S2 Ilmu Komputer yang berminat sebagai Junior Data Analyst. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-yoga-wibowo-43.pdf','CV_Yoga_Wibowo.pdf','2026-12-10 01:12:54','2026-12-10 01:12:54'),
(44,65,13,9,'profesional','SOC Analyst · 2 tahun pengalaman','2002-03-17','P',2023,3.75,2,9500000,'Lulusan S2 Ilmu Komputer yang berminat sebagai SOC Analyst. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-rina-rahmawati-44.pdf','CV_Rina_Rahmawati.pdf','2026-12-10 01:12:55','2026-12-10 01:12:55'),
(45,66,3,3,'profesional','QA Engineer · 2 tahun pengalaman','2002-02-14','L',2024,3.87,2,9500000,'Lulusan D4 Teknik Informatika yang berminat sebagai QA Engineer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-agus-wulandari-45.pdf','CV_Agus_Wulandari.pdf','2026-12-10 01:12:55','2026-12-10 01:12:55'),
(46,67,4,8,'profesional','Machine Learning Engineer · 5 tahun pengalaman','1999-10-29','P',2020,3.85,5,15000000,'Lulusan S1 Matematika yang berminat sebagai Machine Learning Engineer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-fitri-utami-46.pdf','CV_Fitri_Utami.pdf','2026-12-10 01:12:55','2026-12-10 01:12:55'),
(47,68,7,9,'profesional','Data Scientist · 2 tahun pengalaman','2002-05-13','L',2024,3.29,2,9250000,'Lulusan S2 Ilmu Komputer yang berminat sebagai Data Scientist. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-hendra-santoso-47.pdf','CV_Hendra_Santoso.pdf','2026-12-10 01:12:55','2026-12-10 01:12:55'),
(48,69,5,9,'profesional','Data Engineer · 3 tahun pengalaman','2001-07-12','P',2023,3.24,3,11500000,'Lulusan S2 Ilmu Komputer yang berminat sebagai Data Engineer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-lestari-kurniawan-48.pdf','CV_Lestari_Kurniawan.pdf','2026-12-10 01:12:56','2026-12-10 01:12:56'),
(49,70,4,8,'profesional','Machine Learning Engineer · 7 tahun pengalaman','1997-11-23','L',2018,3.81,7,18250000,'Lulusan S1 Matematika yang berminat sebagai Machine Learning Engineer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-bayu-firmansyah-49.pdf','CV_Bayu_Firmansyah.pdf','2026-12-10 01:12:56','2026-12-10 01:12:56'),
(50,71,10,9,'profesional','Security Engineer · 8 tahun pengalaman','1995-12-26','P',2018,3.10,8,20500000,'Lulusan S2 Ilmu Komputer yang berminat sebagai Security Engineer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-mega-lestari-50.pdf','CV_Mega_Lestari.pdf','2026-12-10 01:12:56','2026-12-10 01:12:56'),
(51,72,9,4,'fresh_graduate','Fresh graduate · calon IT Support','2003-01-17','L',2024,3.73,1,7750000,'Lulusan S1 Teknik Informatika yang berminat sebagai IT Support. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-reza-nugroho-51.pdf','CV_Reza_Nugroho.pdf','2026-12-10 01:12:56','2026-12-10 01:12:56'),
(52,73,1,4,'fresh_graduate','Fresh graduate · calon Junior Web Developer','2004-10-24','P',2026,3.92,0,6000000,'Lulusan S1 Teknik Informatika yang berminat sebagai Junior Web Developer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-nadia-anggraini-52.pdf','CV_Nadia_Anggraini.pdf','2026-12-10 01:12:57','2026-12-10 01:12:57'),
(53,74,15,5,'profesional','Frontend Developer · 2 tahun pengalaman','2001-12-30','L',2024,3.36,2,9500000,'Lulusan S1 Sistem Informasi yang berminat sebagai Frontend Developer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-galih-hidayat-53.pdf','CV_Galih_Hidayat.pdf','2026-12-10 01:12:57','2026-12-10 01:12:57'),
(54,75,1,9,'profesional','Business Intelligence Analyst · 3 tahun pengalaman','2001-08-11','P',2022,3.74,3,11250000,'Lulusan S2 Ilmu Komputer yang berminat sebagai Business Intelligence Analyst. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-sari-maharani-54.pdf','CV_Sari_Maharani.pdf','2026-12-10 01:12:57','2026-12-10 01:12:57'),
(55,76,11,4,'fresh_graduate','Fresh graduate · calon Backend Developer','2003-01-05','L',2025,3.54,1,7000000,'Lulusan S1 Teknik Informatika yang berminat sebagai Backend Developer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-wahyu-ramadhan-55.pdf','CV_Wahyu_Ramadhan.pdf','2026-12-10 01:12:58','2026-12-10 01:12:58'),
(56,77,10,4,'profesional','Mobile Developer · 2 tahun pengalaman','2002-09-27','P',2023,3.87,2,8750000,'Lulusan S1 Teknik Informatika yang berminat sebagai Mobile Developer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-kartika-aini-56.pdf','CV_Kartika_Aini.pdf','2026-12-10 01:12:58','2026-12-10 01:12:58'),
(57,78,1,8,'profesional','Data Scientist · 4 tahun pengalaman','2000-03-29','L',2021,3.85,4,13000000,'Lulusan S1 Matematika yang berminat sebagai Data Scientist. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-ilham-setiawan-57.pdf','CV_Ilham_Setiawan.pdf','2026-12-10 01:12:58','2026-12-10 01:12:58'),
(58,79,6,2,'profesional','Senior Software Engineer · 5 tahun pengalaman','1999-04-12','P',2020,3.20,5,14000000,'Lulusan D3 Teknik Informatika yang berminat sebagai Senior Software Engineer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-anisa-safitri-58.pdf','CV_Anisa_Safitri.pdf','2026-12-10 01:12:58','2026-12-10 01:12:58'),
(59,80,9,4,'fresh_graduate','Fresh graduate · calon Data Analyst','2004-09-08','L',2025,3.45,0,4750000,'Lulusan S1 Teknik Informatika yang berminat sebagai Data Analyst. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-rafi-permatasari-59.pdf','CV_Rafi_Permatasari.pdf','2026-12-10 01:12:59','2026-12-10 01:12:59'),
(60,81,10,4,'fresh_graduate','Fresh graduate · calon QA Engineer','2003-08-30','P',2024,3.69,1,6750000,'Lulusan S1 Teknik Informatika yang berminat sebagai QA Engineer. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.','cvs/contoh-dinda-purnamasari-60.pdf','CV_Dinda_Purnamasari.pdf','2026-12-10 01:12:59','2026-12-10 01:12:59');
/*!40000 ALTER TABLE `seeker_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `seeker_skill`
--

DROP TABLE IF EXISTS `seeker_skill`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `seeker_skill` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `seeker_profile_id` bigint(20) unsigned NOT NULL,
  `skill_id` bigint(20) unsigned NOT NULL,
  `level` tinyint(3) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `seeker_skill_seeker_profile_id_skill_id_unique` (`seeker_profile_id`,`skill_id`),
  KEY `seeker_skill_skill_id_foreign` (`skill_id`),
  CONSTRAINT `seeker_skill_seeker_profile_id_foreign` FOREIGN KEY (`seeker_profile_id`) REFERENCES `seeker_profiles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `seeker_skill_skill_id_foreign` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=486 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `seeker_skill`
--

LOCK TABLES `seeker_skill` WRITE;
/*!40000 ALTER TABLE `seeker_skill` DISABLE KEYS */;
INSERT INTO `seeker_skill` VALUES
(1,1,1,4,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(2,1,16,4,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(3,1,19,3,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(4,1,18,3,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(5,1,17,3,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(6,1,22,2,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(7,1,12,3,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(8,1,28,2,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(9,1,36,2,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(10,1,43,3,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(11,1,45,4,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(12,2,16,2,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(13,2,17,3,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(14,2,18,1,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(15,2,12,2,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(16,2,29,2,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(17,2,47,3,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(18,2,48,3,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(19,3,1,2,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(20,3,16,4,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(21,3,18,4,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(22,3,23,2,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(23,3,27,2,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(24,3,32,1,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(25,3,43,2,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(26,3,48,3,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(27,4,5,2,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(28,4,12,2,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(29,4,16,3,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(30,4,17,2,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(31,4,44,3,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(32,4,46,4,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(33,5,3,2,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(34,5,11,2,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(35,5,12,2,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(36,5,13,3,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(37,5,16,2,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(38,5,30,2,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(39,5,26,3,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(40,5,44,2,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(41,5,45,4,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(42,6,3,2,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(43,6,12,3,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(44,6,15,3,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(45,6,34,4,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(46,6,46,4,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(47,6,2,1,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(48,6,22,2,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(49,6,43,2,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(50,6,45,3,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(51,7,1,3,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(52,7,28,2,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(53,7,36,4,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(54,7,37,4,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(55,7,38,3,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(56,7,19,2,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(57,7,32,1,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(58,7,44,2,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(59,7,46,4,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(60,8,1,4,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(61,8,28,2,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(62,8,36,2,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(63,8,37,4,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(64,8,38,3,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(65,8,3,2,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(66,8,35,3,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(67,8,43,4,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(68,8,44,2,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(69,9,2,4,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(70,9,6,2,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(71,9,12,2,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(72,9,14,2,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(73,9,44,4,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(74,9,13,1,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(75,9,47,3,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(76,10,1,3,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(77,10,16,4,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(78,10,19,2,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(79,10,23,3,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(80,10,8,2,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(81,10,9,2,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(82,10,44,3,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(83,10,46,4,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(84,11,4,3,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(85,11,10,4,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(86,11,11,3,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(87,11,12,3,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(88,11,13,4,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(89,11,16,4,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(90,11,3,1,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(91,11,28,3,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(92,11,45,2,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(93,11,47,2,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(94,12,5,4,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(95,12,9,2,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(96,12,12,2,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(97,12,13,2,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(98,12,16,4,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(99,12,30,4,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(100,12,2,2,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(101,12,24,3,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(102,12,44,3,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(103,12,45,4,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(104,13,3,3,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(105,13,8,2,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(106,13,10,2,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(107,13,12,3,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(108,13,40,3,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(109,13,46,3,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(110,13,47,3,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(111,14,5,2,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(112,14,9,3,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(113,14,12,2,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(114,14,13,3,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(115,14,16,2,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(116,14,30,2,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(117,14,17,2,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(118,14,38,3,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(119,14,43,3,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(120,14,45,3,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(121,15,1,3,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(122,15,16,2,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(123,15,18,3,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(124,15,19,3,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(125,15,5,3,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(126,15,32,1,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(127,15,45,3,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(128,15,46,3,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(129,16,3,3,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(130,16,15,4,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(131,16,34,4,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(132,16,46,4,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(133,16,5,3,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(134,16,41,3,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(135,16,45,3,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(136,17,28,2,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(137,17,29,2,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(138,17,36,2,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(139,17,40,4,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(140,17,7,3,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(141,17,27,1,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(142,17,45,4,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(143,17,47,3,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(144,18,30,3,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(145,18,32,2,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(146,18,34,4,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(147,18,35,3,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(148,18,16,2,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(149,18,28,1,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(150,18,46,4,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(151,18,47,4,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(152,19,16,3,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(153,19,17,3,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(154,19,20,2,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(155,19,21,4,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(156,19,22,3,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(157,19,43,4,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(158,19,9,2,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(159,19,34,3,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(160,19,44,3,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(161,19,46,2,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(162,20,16,4,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(163,20,25,2,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(164,20,30,2,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(165,20,33,3,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(166,20,20,2,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(167,20,42,2,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(168,20,43,3,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(169,20,44,4,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(170,21,16,2,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(171,21,17,3,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(172,21,20,4,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(173,21,21,4,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(174,21,43,4,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(175,21,2,1,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(176,21,11,3,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(177,21,48,3,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(178,22,3,2,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(179,22,5,2,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(180,22,12,1,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(181,22,6,3,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(182,22,37,2,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(183,22,44,4,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(184,22,47,4,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(185,23,28,3,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(186,23,29,2,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(187,23,43,3,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(188,23,45,3,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(189,23,27,3,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(190,23,40,1,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(191,23,47,3,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(192,23,48,3,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(193,24,9,4,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(194,24,12,2,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(195,24,13,3,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(196,24,16,2,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(197,24,28,2,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(198,24,8,2,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(199,24,30,2,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(200,24,44,3,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(201,24,47,2,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(202,25,29,3,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(203,25,31,3,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(204,25,32,4,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(205,25,33,5,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(206,25,35,5,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(207,25,10,2,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(208,25,43,2,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(209,25,45,3,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(210,26,5,3,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(211,26,9,4,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(212,26,13,3,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(213,26,16,2,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(214,26,30,4,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(215,26,6,1,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(216,26,46,4,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(217,26,48,4,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(218,27,1,4,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(219,27,18,3,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(220,27,19,4,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(221,27,22,2,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(222,27,24,1,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(223,27,43,4,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(224,27,46,3,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(225,28,1,4,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(226,28,36,4,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(227,28,37,2,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(228,28,41,4,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(229,28,7,1,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(230,28,15,2,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(231,28,47,3,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(232,28,48,2,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(233,29,2,4,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(234,29,13,2,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(235,29,44,4,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(236,29,19,1,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(237,29,42,1,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(238,29,45,4,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(239,29,47,2,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(240,30,28,3,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(241,30,29,1,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(242,30,43,2,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(243,30,45,3,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(244,30,1,2,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(245,30,31,3,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(246,30,46,4,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(247,31,1,3,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(248,31,26,4,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(249,31,30,3,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(250,31,6,2,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(251,31,17,2,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(252,31,44,2,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(253,31,45,2,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(254,32,28,3,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(255,32,29,2,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(256,32,43,3,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(257,32,45,1,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(258,32,23,3,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(259,32,46,3,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(260,32,48,2,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(261,33,7,3,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(262,33,13,5,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(263,33,16,5,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(264,33,30,5,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(265,33,31,4,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(266,33,34,4,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(267,33,45,4,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(268,33,19,3,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(269,33,33,1,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(270,33,47,2,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(271,33,48,2,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(272,34,5,4,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(273,34,9,3,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(274,34,12,4,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(275,34,13,4,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(276,34,16,4,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(277,34,38,2,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(278,34,41,1,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(279,34,46,2,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(280,34,48,2,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(281,35,28,4,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(282,35,29,3,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(283,35,30,4,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(284,35,36,3,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(285,35,45,2,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(286,35,21,3,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(287,35,27,3,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(288,35,47,3,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(289,35,48,2,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(290,36,1,2,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(291,36,16,2,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(292,36,18,3,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(293,36,20,2,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(294,36,22,3,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(295,36,2,2,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(296,36,34,1,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(297,36,47,4,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(298,36,48,2,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(299,37,3,2,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(300,37,12,3,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(301,37,46,2,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(302,37,1,1,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(303,37,30,3,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(304,37,47,3,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(305,38,1,2,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(306,38,16,3,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(307,38,20,2,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(308,38,22,4,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(309,38,9,2,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(310,38,12,1,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(311,38,44,3,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(312,38,47,4,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(313,39,29,2,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(314,39,43,2,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(315,39,45,1,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(316,39,1,1,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(317,39,40,3,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(318,39,47,2,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(319,40,28,4,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(320,40,29,3,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(321,40,36,4,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(322,40,40,2,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(323,40,26,1,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(324,40,34,2,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(325,40,44,2,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(326,40,48,4,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(327,41,28,2,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(328,41,30,3,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(329,41,31,3,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(330,41,32,3,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(331,41,34,4,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(332,41,11,1,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(333,41,43,2,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(334,41,47,4,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(335,42,2,2,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(336,42,12,3,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(337,42,13,2,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(338,42,8,1,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(339,42,37,2,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(340,42,45,3,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(341,42,46,3,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(342,43,16,2,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(343,43,18,1,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(344,43,13,1,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(345,43,40,1,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(346,43,43,2,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(347,43,45,4,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(348,44,28,4,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(349,44,29,4,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(350,44,36,4,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(351,44,43,2,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(352,44,27,1,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(353,44,32,2,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(354,44,45,3,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(355,44,47,4,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(356,45,3,3,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(357,45,12,3,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(358,45,15,2,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(359,45,46,2,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(360,45,14,3,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(361,45,38,2,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(362,45,45,2,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(363,46,1,5,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(364,46,23,5,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(365,46,24,5,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(366,46,33,4,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(367,46,34,3,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(368,46,39,3,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(369,46,45,2,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(370,46,47,3,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(371,47,1,4,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(372,47,16,2,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(373,47,18,3,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(374,47,19,4,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(375,47,23,3,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(376,47,24,3,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(377,47,4,1,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(378,47,5,3,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(379,47,47,3,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(380,47,48,4,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(381,48,1,3,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(382,48,16,2,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(383,48,25,2,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(384,48,26,4,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(385,48,30,3,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(386,48,33,4,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(387,48,4,1,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(388,48,47,2,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(389,48,48,2,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(390,49,1,4,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(391,49,23,4,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(392,49,24,4,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(393,49,27,4,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(394,49,30,5,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(395,49,33,3,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(396,49,17,3,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(397,49,44,4,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(398,49,47,4,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(399,50,32,4,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(400,50,36,3,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(401,50,39,4,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(402,50,40,3,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(403,50,41,5,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(404,50,8,3,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(405,50,22,3,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(406,50,46,2,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(407,50,47,3,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(408,51,28,2,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(409,51,29,3,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(410,51,43,1,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(411,51,44,2,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(412,51,9,2,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(413,51,45,3,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(414,52,3,3,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(415,52,5,2,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(416,52,8,3,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(417,52,12,2,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(418,52,38,1,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(419,52,39,2,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(420,52,46,2,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(421,52,48,2,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(422,53,4,3,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(423,53,10,2,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(424,53,12,2,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(425,53,13,3,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(426,53,3,2,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(427,53,15,1,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(428,53,44,4,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(429,53,48,3,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(430,54,16,4,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(431,54,20,3,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(432,54,21,4,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(433,54,22,4,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(434,54,43,2,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(435,54,4,3,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(436,54,34,1,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(437,54,45,4,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(438,54,46,2,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(439,55,5,3,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(440,55,9,4,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(441,55,12,2,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(442,55,13,2,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(443,55,16,2,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(444,55,17,3,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(445,55,43,4,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(446,55,46,3,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(447,56,6,3,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(448,56,13,2,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(449,56,14,4,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(450,56,29,2,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(451,56,30,2,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(452,56,46,4,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(453,56,48,3,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(454,57,18,3,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(455,57,19,3,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(456,57,23,2,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(457,57,2,3,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(458,57,36,3,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(459,57,43,2,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(460,57,44,2,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(461,58,7,5,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(462,58,13,5,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(463,58,16,5,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(464,58,34,4,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(465,58,45,4,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(466,58,6,1,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(467,58,28,1,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(468,58,43,3,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(469,58,47,3,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(470,59,16,4,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(471,59,19,3,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(472,59,20,3,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(473,59,21,4,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(474,59,22,4,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(475,59,8,1,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(476,59,13,2,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(477,59,46,2,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(478,59,48,4,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(479,60,3,2,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(480,60,12,2,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(481,60,46,2,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(482,60,19,2,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(483,60,39,2,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(484,60,45,2,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(485,60,47,4,'2026-12-10 01:12:59','2026-12-10 01:12:59');
/*!40000 ALTER TABLE `seeker_skill` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `skill_prerequisites`
--

DROP TABLE IF EXISTS `skill_prerequisites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `skill_prerequisites` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `skill_id` bigint(20) unsigned NOT NULL,
  `prerequisite_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `skill_prerequisites_skill_id_prerequisite_id_unique` (`skill_id`,`prerequisite_id`),
  KEY `skill_prerequisites_prerequisite_id_foreign` (`prerequisite_id`),
  CONSTRAINT `skill_prerequisites_prerequisite_id_foreign` FOREIGN KEY (`prerequisite_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE,
  CONSTRAINT `skill_prerequisites_skill_id_foreign` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `skill_prerequisites`
--

LOCK TABLES `skill_prerequisites` WRITE;
/*!40000 ALTER TABLE `skill_prerequisites` DISABLE KEYS */;
INSERT INTO `skill_prerequisites` VALUES
(1,4,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(2,10,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(3,10,8,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(4,11,3,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(5,9,5,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(6,6,2,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(7,13,8,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(8,14,12,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(9,19,1,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(10,23,1,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(11,23,18,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(12,24,23,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(13,27,23,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(14,26,1,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(15,26,16,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(16,20,17,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(17,21,22,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(18,22,17,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(19,25,16,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(20,30,28,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(21,31,30,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(22,32,28,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(23,32,29,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(24,33,28,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(25,34,12,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(26,35,32,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(27,36,29,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(28,39,36,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(29,40,39,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(30,38,36,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(31,38,37,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(32,37,8,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(33,42,28,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(34,15,12,'2026-12-10 01:12:37','2026-12-10 01:12:37');
/*!40000 ALTER TABLE `skill_prerequisites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `skills`
--

DROP TABLE IF EXISTS `skills`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `skills` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `type` enum('hard','soft') NOT NULL,
  `category` enum('programming','data_analytics','cloud','security','soft') NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `skills_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `skills`
--

LOCK TABLES `skills` WRITE;
/*!40000 ALTER TABLE `skills` DISABLE KEYS */;
INSERT INTO `skills` VALUES
(1,'Python','hard','programming','Bahasa pemrograman serbaguna untuk web, data, dan otomasi.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(2,'Java','hard','programming','Bahasa berorientasi objek untuk aplikasi enterprise dan Android.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(3,'JavaScript','hard','programming','Bahasa utama untuk interaktivitas web di sisi klien maupun server.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(4,'TypeScript','hard','programming','JavaScript dengan tipe statis untuk aplikasi skala besar.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(5,'PHP','hard','programming','Bahasa server-side yang banyak dipakai untuk aplikasi web.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(6,'Kotlin','hard','programming','Bahasa modern untuk pengembangan aplikasi Android.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(7,'Go','hard','programming','Bahasa compiled untuk layanan backend berperforma tinggi.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(8,'HTML & CSS','hard','programming','Dasar struktur dan tampilan halaman web.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(9,'Laravel','hard','programming','Framework PHP berbasis MVC.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(10,'React','hard','programming','Library JavaScript untuk membangun antarmuka pengguna.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(11,'Node.js','hard','programming','Runtime JavaScript untuk aplikasi server.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(12,'Git','hard','programming','Sistem kontrol versi untuk kolaborasi kode.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(13,'REST API','hard','programming','Perancangan dan integrasi layanan web berbasis HTTP.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(14,'Flutter','hard','programming','Framework lintas platform untuk aplikasi mobile.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(15,'Software Testing','hard','programming','Pengujian perangkat lunak manual dan otomatis.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(16,'SQL','hard','data_analytics','Bahasa kueri untuk basis data relasional.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(17,'Excel','hard','data_analytics','Pengolahan data dengan spreadsheet, rumus, dan pivot table.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(18,'Statistika','hard','data_analytics','Statistika deskriptif dan inferensial untuk analisis data.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(19,'Pandas','hard','data_analytics','Library Python untuk manipulasi data tabular.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(20,'Power BI','hard','data_analytics','Tool business intelligence untuk dashboard interaktif.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(21,'Tableau','hard','data_analytics','Tool visualisasi data dan dashboard.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(22,'Data Visualization','hard','data_analytics','Menyajikan data dalam grafik yang mudah dipahami.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(23,'Machine Learning','hard','data_analytics','Membangun model prediktif dari data.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(24,'Deep Learning','hard','data_analytics','Jaringan saraf tiruan untuk citra, teks, dan suara.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(25,'ETL','hard','data_analytics','Proses extract, transform, load data ke data warehouse.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(26,'Apache Spark','hard','data_analytics','Pemrosesan data besar secara terdistribusi.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(27,'NLP','hard','data_analytics','Pemrosesan bahasa alami.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(28,'Linux','hard','cloud','Administrasi sistem operasi Linux.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(29,'Networking','hard','cloud','Dasar jaringan komputer: TCP/IP, DNS, routing.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(30,'Docker','hard','cloud','Containerisasi aplikasi.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(31,'Kubernetes','hard','cloud','Orkestrasi container.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(32,'AWS','hard','cloud','Layanan cloud Amazon Web Services.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(33,'Google Cloud','hard','cloud','Layanan cloud Google Cloud Platform.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(34,'CI/CD','hard','cloud','Otomasi build, test, dan deployment.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(35,'Terraform','hard','cloud','Infrastructure as Code.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(36,'Network Security','hard','security','Keamanan jaringan: firewall, IDS/IPS, segmentasi.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(37,'Web Security','hard','security','Keamanan aplikasi web berdasarkan OWASP Top 10.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(38,'Penetration Testing','hard','security','Pengujian penetrasi untuk menemukan celah keamanan.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(39,'SIEM','hard','security','Pemantauan log dan korelasi event keamanan.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(40,'Incident Response','hard','security','Penanganan dan pemulihan insiden keamanan.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(41,'Cryptography','hard','security','Prinsip enkripsi, hashing, dan tanda tangan digital.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(42,'Digital Forensics','hard','security','Investigasi bukti digital.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(43,'Komunikasi','soft','soft','Menyampaikan ide secara jelas lisan maupun tulisan.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(44,'Kerja Tim','soft','soft','Berkolaborasi efektif dalam tim.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(45,'Problem Solving','soft','soft','Menganalisis masalah dan menemukan solusi.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(46,'Berpikir Kritis','soft','soft','Mengevaluasi informasi secara objektif.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(47,'Manajemen Waktu','soft','soft','Mengatur prioritas dan tenggat.','2026-12-10 01:12:37','2026-12-10 01:12:37'),
(48,'Kepemimpinan','soft','soft','Memimpin dan mengembangkan anggota tim.','2026-12-10 01:12:37','2026-12-10 01:12:37');
/*!40000 ALTER TABLE `skills` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_notifications`
--

DROP TABLE IF EXISTS `user_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `type` varchar(30) NOT NULL DEFAULT 'info',
  `title` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_notifications_user_id_read_at_index` (`user_id`,`read_at`),
  CONSTRAINT `user_notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=245 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_notifications`
--

LOCK TABLES `user_notifications` WRITE;
/*!40000 ALTER TABLE `user_notifications` DISABLE KEYS */;
INSERT INTO `user_notifications` VALUES
(1,5,'application','Lamaran baru masuk','Achmad Najwa melamar posisi Data Analyst.','/perusahaan/lamaran/1','2026-11-26 04:28:00','2026-11-26 04:28:00','2026-11-26 04:28:00'),
(2,22,'info','Status lamaran diperbarui','Status lamaran Anda untuk Data Analyst di PT Kilat Logistik Nusantara kini: Wawancara.','/pencari-kerja/lamaran/1',NULL,'2026-11-27 17:28:00','2026-11-27 17:28:00'),
(3,11,'application','Lamaran baru masuk','Achmad Najwa melamar posisi Data Analyst.','/perusahaan/lamaran/2','2026-12-04 01:19:00','2026-12-04 01:19:00','2026-12-04 01:19:00'),
(4,22,'info','Status lamaran diperbarui','Status lamaran Anda untuk Data Analyst di PT Ruang Belajar Kita kini: Diproses.','/pencari-kerja/lamaran/2','2026-12-04 21:19:00','2026-12-04 21:19:00','2026-12-04 21:19:00'),
(5,16,'application','Lamaran baru masuk','Achmad Najwa melamar posisi Junior Data Analyst.','/perusahaan/lamaran/3','2026-12-06 04:19:00','2026-12-06 04:19:00','2026-12-06 04:19:00'),
(6,3,'application','Lamaran baru masuk','Achmad Najwa melamar posisi Magang Junior Data Analyst.','/perusahaan/lamaran/4','2026-11-28 07:41:00','2026-11-28 07:41:00','2026-11-28 07:41:00'),
(7,22,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Magang Junior Data Analyst di PT Data Insight Indonesia kini: Ditolak.','/pencari-kerja/lamaran/4','2026-11-29 16:41:00','2026-11-29 16:41:00','2026-11-29 16:41:00'),
(8,5,'application','Lamaran baru masuk','Siti Saputra melamar posisi Data Analyst.','/perusahaan/lamaran/5','2026-11-26 07:59:00','2026-11-26 07:59:00','2026-11-26 07:59:00'),
(9,5,'application','Lamaran baru masuk','Siti Saputra melamar posisi Backend Developer.','/perusahaan/lamaran/6','2026-12-03 04:24:00','2026-12-03 04:24:00','2026-12-03 04:24:00'),
(10,23,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Backend Developer di PT Kilat Logistik Nusantara kini: Ditolak.','/pencari-kerja/lamaran/6','2026-12-06 07:24:00','2026-12-06 07:24:00','2026-12-06 07:24:00'),
(11,5,'application','Lamaran baru masuk','Budi Wibowo melamar posisi Data Analyst.','/perusahaan/lamaran/7','2026-11-24 04:43:00','2026-11-24 04:43:00','2026-11-24 04:43:00'),
(12,24,'info','Status lamaran diperbarui','Status lamaran Anda untuk Data Analyst di PT Kilat Logistik Nusantara kini: Wawancara.','/pencari-kerja/lamaran/7',NULL,'2026-11-25 09:43:00','2026-11-25 09:43:00'),
(13,8,'application','Lamaran baru masuk','Budi Wibowo melamar posisi Data Scientist.','/perusahaan/lamaran/8','2026-11-30 03:07:00','2026-11-30 03:07:00','2026-11-30 03:07:00'),
(14,24,'info','Status lamaran diperbarui','Status lamaran Anda untuk Data Scientist di PT Belanja Mudah Indonesia kini: Diproses.','/pencari-kerja/lamaran/8','2026-12-01 06:07:00','2026-12-01 06:07:00','2026-12-01 06:07:00'),
(15,7,'application','Lamaran baru masuk','Budi Wibowo melamar posisi Data Scientist.','/perusahaan/lamaran/9','2026-11-29 08:56:00','2026-11-29 08:56:00','2026-11-29 08:56:00'),
(16,24,'info','Status lamaran diperbarui','Status lamaran Anda untuk Data Scientist di PT Bank Digital Sejahtera kini: Wawancara.','/pencari-kerja/lamaran/9',NULL,'2026-12-01 12:56:00','2026-12-01 12:56:00'),
(17,6,'application','Lamaran baru masuk','Dewi Rahmawati melamar posisi Backend Developer.','/perusahaan/lamaran/10','2026-12-03 13:02:00','2026-12-03 13:02:00','2026-12-03 13:02:00'),
(18,25,'success','Status lamaran diperbarui','Status lamaran Anda untuk Backend Developer di PT Bayar Cepat Teknologi kini: Diterima.','/pencari-kerja/lamaran/10',NULL,'2026-12-07 04:02:00','2026-12-07 04:02:00'),
(19,2,'application','Lamaran baru masuk','Dewi Rahmawati melamar posisi Backend Developer.','/perusahaan/lamaran/11','2026-11-22 13:09:00','2026-11-22 13:09:00','2026-11-22 13:09:00'),
(20,25,'info','Status lamaran diperbarui','Status lamaran Anda untuk Backend Developer di PT Nusantara Digital Solusi kini: Diproses.','/pencari-kerja/lamaran/11','2026-11-23 00:09:00','2026-11-23 00:09:00','2026-11-23 00:09:00'),
(21,5,'application','Lamaran baru masuk','Dewi Rahmawati melamar posisi Backend Developer.','/perusahaan/lamaran/12','2026-12-04 02:23:00','2026-12-04 02:23:00','2026-12-04 02:23:00'),
(22,25,'info','Status lamaran diperbarui','Status lamaran Anda untuk Backend Developer di PT Kilat Logistik Nusantara kini: Diproses.','/pencari-kerja/lamaran/12',NULL,'2026-12-04 22:23:00','2026-12-04 22:23:00'),
(23,2,'application','Lamaran baru masuk','Rizky Wulandari melamar posisi Backend Developer.','/perusahaan/lamaran/13','2026-11-24 10:05:00','2026-11-24 10:05:00','2026-11-24 10:05:00'),
(24,26,'info','Status lamaran diperbarui','Status lamaran Anda untuk Backend Developer di PT Nusantara Digital Solusi kini: Wawancara.','/pencari-kerja/lamaran/13',NULL,'2026-11-26 10:05:00','2026-11-26 10:05:00'),
(25,7,'application','Lamaran baru masuk','Rizky Wulandari melamar posisi Senior Software Engineer.','/perusahaan/lamaran/14','2026-11-24 06:57:00','2026-11-24 06:57:00','2026-11-24 06:57:00'),
(26,26,'info','Status lamaran diperbarui','Status lamaran Anda untuk Senior Software Engineer di PT Bank Digital Sejahtera kini: Diproses.','/pencari-kerja/lamaran/14','2026-11-24 13:57:00','2026-11-24 13:57:00','2026-11-24 13:57:00'),
(27,8,'application','Lamaran baru masuk','Rizky Wulandari melamar posisi Fullstack Developer.','/perusahaan/lamaran/15','2026-11-16 13:31:00','2026-11-16 13:31:00','2026-11-16 13:31:00'),
(28,26,'info','Status lamaran diperbarui','Status lamaran Anda untuk Fullstack Developer di PT Belanja Mudah Indonesia kini: Diproses.','/pencari-kerja/lamaran/15',NULL,'2026-11-16 23:31:00','2026-11-16 23:31:00'),
(29,6,'application','Lamaran baru masuk','Nur Utami melamar posisi Mobile Developer.','/perusahaan/lamaran/16','2026-12-01 01:19:00','2026-12-01 01:19:00','2026-12-01 01:19:00'),
(30,27,'success','Status lamaran diperbarui','Status lamaran Anda untuk Mobile Developer di PT Bayar Cepat Teknologi kini: Diterima.','/pencari-kerja/lamaran/16',NULL,'2026-12-03 17:19:00','2026-12-03 17:19:00'),
(31,4,'application','Lamaran baru masuk','Fajar Santoso melamar posisi Security Engineer.','/perusahaan/lamaran/17',NULL,'2026-12-09 21:12:00','2026-12-09 21:12:00'),
(32,28,'info','Status lamaran diperbarui','Status lamaran Anda untuk Security Engineer di PT Garuda Siber Aman kini: Diproses.','/pencari-kerja/lamaran/17',NULL,'2026-12-10 00:57:00','2026-12-10 00:57:00'),
(33,19,'application','Lamaran baru masuk','Fajar Santoso melamar posisi Penetration Tester.','/perusahaan/lamaran/18','2026-11-28 10:32:00','2026-11-28 10:32:00','2026-11-28 10:32:00'),
(34,3,'application','Lamaran baru masuk','Fajar Santoso melamar posisi Magang Data Analyst.','/perusahaan/lamaran/19','2026-11-20 07:25:00','2026-11-20 07:25:00','2026-11-20 07:25:00'),
(35,19,'application','Lamaran baru masuk','Intan Kurniawan melamar posisi Penetration Tester.','/perusahaan/lamaran/20','2026-12-01 06:05:00','2026-12-01 06:05:00','2026-12-01 06:05:00'),
(36,9,'application','Lamaran baru masuk','Intan Kurniawan melamar posisi SOC Analyst.','/perusahaan/lamaran/21','2026-11-29 01:29:00','2026-11-29 01:29:00','2026-11-29 01:29:00'),
(37,29,'danger','Status lamaran diperbarui','Status lamaran Anda untuk SOC Analyst di PT Telekomunikasi Andalas kini: Ditolak.','/pencari-kerja/lamaran/21','2026-12-02 08:29:00','2026-12-02 08:29:00','2026-12-02 08:29:00'),
(38,7,'application','Lamaran baru masuk','Intan Kurniawan melamar posisi SOC Analyst.','/perusahaan/lamaran/22','2026-11-18 04:12:00','2026-11-18 04:12:00','2026-11-18 04:12:00'),
(39,29,'info','Status lamaran diperbarui','Status lamaran Anda untuk SOC Analyst di PT Bank Digital Sejahtera kini: Wawancara.','/pencari-kerja/lamaran/22',NULL,'2026-11-19 12:12:00','2026-11-19 12:12:00'),
(40,10,'application','Lamaran baru masuk','Intan Kurniawan melamar posisi IT Support.','/perusahaan/lamaran/23','2026-11-21 13:55:00','2026-11-21 13:55:00','2026-11-21 13:55:00'),
(41,29,'info','Status lamaran diperbarui','Status lamaran Anda untuk IT Support di PT Sehat Sentosa Medika kini: Diproses.','/pencari-kerja/lamaran/23','2026-11-23 03:55:00','2026-11-23 03:55:00','2026-11-23 03:55:00'),
(42,10,'application','Lamaran baru masuk','Andi Firmansyah melamar posisi Backend Developer.','/perusahaan/lamaran/24','2026-11-21 02:48:00','2026-11-21 02:48:00','2026-11-21 02:48:00'),
(43,30,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Backend Developer di PT Sehat Sentosa Medika kini: Ditolak.','/pencari-kerja/lamaran/24',NULL,'2026-11-21 21:48:00','2026-11-21 21:48:00'),
(44,8,'application','Lamaran baru masuk','Putri Lestari melamar posisi Data Scientist.','/perusahaan/lamaran/25','2026-11-29 10:54:00','2026-11-29 10:54:00','2026-11-29 10:54:00'),
(45,19,'application','Lamaran baru masuk','Putri Lestari melamar posisi Data Scientist.','/perusahaan/lamaran/26','2026-11-27 01:36:00','2026-11-27 01:36:00','2026-11-27 01:36:00'),
(46,31,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Data Scientist di PT Investasi Pintar Nusantara kini: Ditolak.','/pencari-kerja/lamaran/26','2026-11-30 03:36:00','2026-11-30 03:36:00','2026-11-30 03:36:00'),
(47,3,'application','Lamaran baru masuk','Putri Lestari melamar posisi Magang Data Analyst.','/perusahaan/lamaran/27','2026-11-18 12:24:00','2026-11-18 12:24:00','2026-11-18 12:24:00'),
(48,31,'info','Status lamaran diperbarui','Status lamaran Anda untuk Magang Data Analyst di PT Data Insight Indonesia kini: Wawancara.','/pencari-kerja/lamaran/27',NULL,'2026-11-21 05:24:00','2026-11-21 05:24:00'),
(49,8,'application','Lamaran baru masuk','Dimas Nugroho melamar posisi Fullstack Developer.','/perusahaan/lamaran/28','2026-11-14 12:10:00','2026-11-14 12:10:00','2026-11-14 12:10:00'),
(50,32,'success','Status lamaran diperbarui','Status lamaran Anda untuk Fullstack Developer di PT Belanja Mudah Indonesia kini: Diterima.','/pencari-kerja/lamaran/28',NULL,'2026-11-17 07:10:00','2026-11-17 07:10:00'),
(51,15,'application','Lamaran baru masuk','Dimas Nugroho melamar posisi Magang Frontend Developer.','/perusahaan/lamaran/29','2026-12-06 13:07:00','2026-12-06 13:07:00','2026-12-06 13:07:00'),
(52,32,'info','Status lamaran diperbarui','Status lamaran Anda untuk Magang Frontend Developer di PT Pulau Dewata Kreatif kini: Diproses.','/pencari-kerja/lamaran/29','2026-12-08 02:07:00','2026-12-08 02:07:00','2026-12-08 02:07:00'),
(53,6,'application','Lamaran baru masuk','Ayu Anggraini melamar posisi Backend Developer.','/perusahaan/lamaran/30','2026-12-02 12:04:00','2026-12-02 12:04:00','2026-12-02 12:04:00'),
(54,33,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Backend Developer di PT Bayar Cepat Teknologi kini: Ditolak.','/pencari-kerja/lamaran/30',NULL,'2026-12-03 14:04:00','2026-12-03 14:04:00'),
(55,15,'application','Lamaran baru masuk','Yoga Hidayat melamar posisi Junior Web Developer.','/perusahaan/lamaran/31',NULL,'2026-12-09 10:59:00','2026-12-09 10:59:00'),
(56,34,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Junior Web Developer di PT Pulau Dewata Kreatif kini: Ditolak.','/pencari-kerja/lamaran/31',NULL,'2026-12-10 00:57:00','2026-12-10 00:57:00'),
(57,13,'application','Lamaran baru masuk','Yoga Hidayat melamar posisi Magang Junior Web Developer.','/perusahaan/lamaran/32','2026-11-27 03:43:00','2026-11-27 03:43:00','2026-11-27 03:43:00'),
(58,34,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Magang Junior Web Developer di PT Inovasi Kode Bersama kini: Ditolak.','/pencari-kerja/lamaran/32','2026-11-29 03:43:00','2026-11-29 03:43:00','2026-11-29 03:43:00'),
(59,15,'application','Lamaran baru masuk','Yoga Hidayat melamar posisi Magang Frontend Developer.','/perusahaan/lamaran/33','2026-12-03 03:54:00','2026-12-03 03:54:00','2026-12-03 03:54:00'),
(60,5,'application','Lamaran baru masuk','Rina Maharani melamar posisi Backend Developer.','/perusahaan/lamaran/34','2026-12-04 05:13:00','2026-12-04 05:13:00','2026-12-04 05:13:00'),
(61,3,'application','Lamaran baru masuk','Rina Maharani melamar posisi Magang Junior Data Analyst.','/perusahaan/lamaran/35','2026-11-29 12:28:00','2026-11-29 12:28:00','2026-11-29 12:28:00'),
(62,35,'info','Status lamaran diperbarui','Status lamaran Anda untuk Magang Junior Data Analyst di PT Data Insight Indonesia kini: Diproses.','/pencari-kerja/lamaran/35','2026-11-30 03:28:00','2026-11-30 03:28:00','2026-11-30 03:28:00'),
(63,7,'application','Lamaran baru masuk','Rina Maharani melamar posisi Senior Software Engineer.','/perusahaan/lamaran/36','2026-11-25 05:39:00','2026-11-25 05:39:00','2026-11-25 05:39:00'),
(64,14,'application','Lamaran baru masuk','Agus Ramadhan melamar posisi Magang Data Scientist.','/perusahaan/lamaran/37','2026-11-28 10:25:00','2026-11-28 10:25:00','2026-11-28 10:25:00'),
(65,36,'info','Status lamaran diperbarui','Status lamaran Anda untuk Magang Data Scientist di PT Pintar Analitika kini: Wawancara.','/pencari-kerja/lamaran/37',NULL,'2026-11-30 19:25:00','2026-11-30 19:25:00'),
(66,8,'application','Lamaran baru masuk','Agus Ramadhan melamar posisi Data Scientist.','/perusahaan/lamaran/38','2026-12-02 03:50:00','2026-12-02 03:50:00','2026-12-02 03:50:00'),
(67,36,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Data Scientist di PT Belanja Mudah Indonesia kini: Ditolak.','/pencari-kerja/lamaran/38','2026-12-03 19:50:00','2026-12-03 19:50:00','2026-12-03 19:50:00'),
(68,7,'application','Lamaran baru masuk','Agus Ramadhan melamar posisi Data Scientist.','/perusahaan/lamaran/39','2026-12-02 04:31:00','2026-12-02 04:31:00','2026-12-02 04:31:00'),
(69,36,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Data Scientist di PT Bank Digital Sejahtera kini: Ditolak.','/pencari-kerja/lamaran/39',NULL,'2026-12-03 15:31:00','2026-12-03 15:31:00'),
(70,2,'application','Lamaran baru masuk','Fitri Aini melamar posisi Magang Junior Web Developer.','/perusahaan/lamaran/40','2026-11-25 08:57:00','2026-11-25 08:57:00','2026-11-25 08:57:00'),
(71,37,'info','Status lamaran diperbarui','Status lamaran Anda untuk Magang Junior Web Developer di PT Nusantara Digital Solusi kini: Wawancara.','/pencari-kerja/lamaran/40',NULL,'2026-11-27 02:57:00','2026-11-27 02:57:00'),
(72,18,'application','Lamaran baru masuk','Fitri Aini melamar posisi QA Engineer.','/perusahaan/lamaran/41',NULL,'2026-12-09 13:58:00','2026-12-09 13:58:00'),
(73,9,'application','Lamaran baru masuk','Hendra Setiawan melamar posisi IT Support.','/perusahaan/lamaran/42','2026-11-27 04:46:00','2026-11-27 04:46:00','2026-11-27 04:46:00'),
(74,38,'info','Status lamaran diperbarui','Status lamaran Anda untuk IT Support di PT Telekomunikasi Andalas kini: Diproses.','/pencari-kerja/lamaran/42',NULL,'2026-11-27 16:46:00','2026-11-27 16:46:00'),
(75,7,'application','Lamaran baru masuk','Lestari Safitri melamar posisi Senior Software Engineer.','/perusahaan/lamaran/43','2026-11-26 04:46:00','2026-11-26 04:46:00','2026-11-26 04:46:00'),
(76,39,'info','Status lamaran diperbarui','Status lamaran Anda untuk Senior Software Engineer di PT Bank Digital Sejahtera kini: Wawancara.','/pencari-kerja/lamaran/43',NULL,'2026-11-28 04:46:00','2026-11-28 04:46:00'),
(77,3,'application','Lamaran baru masuk','Lestari Safitri melamar posisi Magang Data Engineer.','/perusahaan/lamaran/44','2026-11-22 09:18:00','2026-11-22 09:18:00','2026-11-22 09:18:00'),
(78,39,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Magang Data Engineer di PT Data Insight Indonesia kini: Ditolak.','/pencari-kerja/lamaran/44','2026-11-25 05:18:00','2026-11-25 05:18:00','2026-11-25 05:18:00'),
(79,6,'application','Lamaran baru masuk','Lestari Safitri melamar posisi DevOps Engineer.','/perusahaan/lamaran/45','2026-12-07 05:11:00','2026-12-07 05:11:00','2026-12-07 05:11:00'),
(80,12,'application','Lamaran baru masuk','Lestari Safitri melamar posisi System Administrator.','/perusahaan/lamaran/46','2026-12-04 04:52:00','2026-12-04 04:52:00','2026-12-04 04:52:00'),
(81,5,'application','Lamaran baru masuk','Bayu Permatasari melamar posisi Backend Developer.','/perusahaan/lamaran/47','2026-12-02 11:45:00','2026-12-02 11:45:00','2026-12-02 11:45:00'),
(82,6,'application','Lamaran baru masuk','Bayu Permatasari melamar posisi Backend Developer.','/perusahaan/lamaran/48','2026-12-04 13:46:00','2026-12-04 13:46:00','2026-12-04 13:46:00'),
(83,40,'info','Status lamaran diperbarui','Status lamaran Anda untuk Backend Developer di PT Bayar Cepat Teknologi kini: Wawancara.','/pencari-kerja/lamaran/48','2026-12-07 12:46:00','2026-12-07 12:46:00','2026-12-07 12:46:00'),
(84,14,'application','Lamaran baru masuk','Mega Purnamasari melamar posisi Data Engineer.','/perusahaan/lamaran/49','2026-11-25 04:38:00','2026-11-25 04:38:00','2026-11-25 04:38:00'),
(85,41,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Data Engineer di PT Pintar Analitika kini: Ditolak.','/pencari-kerja/lamaran/49',NULL,'2026-11-27 13:38:00','2026-11-27 13:38:00'),
(86,3,'application','Lamaran baru masuk','Mega Purnamasari melamar posisi Magang Data Engineer.','/perusahaan/lamaran/50','2026-11-22 05:46:00','2026-11-22 05:46:00','2026-11-22 05:46:00'),
(87,41,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Magang Data Engineer di PT Data Insight Indonesia kini: Ditolak.','/pencari-kerja/lamaran/50','2026-11-24 10:46:00','2026-11-24 10:46:00','2026-11-24 10:46:00'),
(88,18,'application','Lamaran baru masuk','Reza Pratama melamar posisi Fullstack Developer.','/perusahaan/lamaran/51','2026-11-21 05:59:00','2026-11-21 05:59:00','2026-11-21 05:59:00'),
(89,15,'application','Lamaran baru masuk','Nadia Saputra melamar posisi Junior Web Developer.','/perusahaan/lamaran/52',NULL,'2026-12-09 07:56:00','2026-12-09 07:56:00'),
(90,11,'application','Lamaran baru masuk','Nadia Saputra melamar posisi Frontend Developer.','/perusahaan/lamaran/53','2026-11-15 09:19:00','2026-11-15 09:19:00','2026-11-15 09:19:00'),
(91,13,'application','Lamaran baru masuk','Nadia Saputra melamar posisi Magang Junior Web Developer.','/perusahaan/lamaran/54','2026-11-28 07:59:00','2026-11-28 07:59:00','2026-11-28 07:59:00'),
(92,9,'application','Lamaran baru masuk','Galih Wibowo melamar posisi IT Support.','/perusahaan/lamaran/55','2026-11-29 07:53:00','2026-11-29 07:53:00','2026-11-29 07:53:00'),
(93,44,'success','Status lamaran diperbarui','Status lamaran Anda untuk IT Support di PT Telekomunikasi Andalas kini: Diterima.','/pencari-kerja/lamaran/55',NULL,'2026-12-01 11:53:00','2026-12-01 11:53:00'),
(94,5,'application','Lamaran baru masuk','Galih Wibowo melamar posisi IT Support.','/perusahaan/lamaran/56','2026-12-02 12:19:00','2026-12-02 12:19:00','2026-12-02 12:19:00'),
(95,44,'danger','Status lamaran diperbarui','Status lamaran Anda untuk IT Support di PT Kilat Logistik Nusantara kini: Ditolak.','/pencari-kerja/lamaran/56','2026-12-04 10:19:00','2026-12-04 10:19:00','2026-12-04 10:19:00'),
(96,5,'application','Lamaran baru masuk','Sari Rahmawati melamar posisi Backend Developer.','/perusahaan/lamaran/57','2026-12-04 07:15:00','2026-12-04 07:15:00','2026-12-04 07:15:00'),
(97,45,'info','Status lamaran diperbarui','Status lamaran Anda untuk Backend Developer di PT Kilat Logistik Nusantara kini: Wawancara.','/pencari-kerja/lamaran/57',NULL,'2026-12-06 10:15:00','2026-12-06 10:15:00'),
(98,2,'application','Lamaran baru masuk','Sari Rahmawati melamar posisi Backend Developer.','/perusahaan/lamaran/58','2026-11-23 03:35:00','2026-11-23 03:35:00','2026-11-23 03:35:00'),
(99,45,'info','Status lamaran diperbarui','Status lamaran Anda untuk Backend Developer di PT Nusantara Digital Solusi kini: Diproses.','/pencari-kerja/lamaran/58','2026-11-23 22:35:00','2026-11-23 22:35:00','2026-11-23 22:35:00'),
(100,6,'application','Lamaran baru masuk','Sari Rahmawati melamar posisi Backend Developer.','/perusahaan/lamaran/59','2026-12-01 10:40:00','2026-12-01 10:40:00','2026-12-01 10:40:00'),
(101,45,'info','Status lamaran diperbarui','Status lamaran Anda untuk Backend Developer di PT Bayar Cepat Teknologi kini: Wawancara.','/pencari-kerja/lamaran/59',NULL,'2026-12-02 14:40:00','2026-12-02 14:40:00'),
(102,9,'application','Lamaran baru masuk','Wahyu Wulandari melamar posisi Cloud Engineer.','/perusahaan/lamaran/60','2026-11-23 01:48:00','2026-11-23 01:48:00','2026-11-23 01:48:00'),
(103,46,'info','Status lamaran diperbarui','Status lamaran Anda untuk Cloud Engineer di PT Telekomunikasi Andalas kini: Diproses.','/pencari-kerja/lamaran/60',NULL,'2026-11-24 08:48:00','2026-11-24 08:48:00'),
(104,5,'application','Lamaran baru masuk','Wahyu Wulandari melamar posisi IT Support.','/perusahaan/lamaran/61','2026-12-03 02:50:00','2026-12-03 02:50:00','2026-12-03 02:50:00'),
(105,2,'application','Lamaran baru masuk','Kartika Utami melamar posisi Backend Developer.','/perusahaan/lamaran/62','2026-11-22 02:19:00','2026-11-22 02:19:00','2026-11-22 02:19:00'),
(106,47,'info','Status lamaran diperbarui','Status lamaran Anda untuk Backend Developer di PT Nusantara Digital Solusi kini: Diproses.','/pencari-kerja/lamaran/62',NULL,'2026-11-23 08:19:00','2026-11-23 08:19:00'),
(107,16,'application','Lamaran baru masuk','Kartika Utami melamar posisi Backend Developer.','/perusahaan/lamaran/63','2026-11-25 12:19:00','2026-11-25 12:19:00','2026-11-25 12:19:00'),
(108,5,'application','Lamaran baru masuk','Ilham Santoso melamar posisi Data Analyst.','/perusahaan/lamaran/64','2026-11-25 13:10:00','2026-11-25 13:10:00','2026-11-25 13:10:00'),
(109,48,'success','Status lamaran diperbarui','Status lamaran Anda untuk Data Analyst di PT Kilat Logistik Nusantara kini: Diterima.','/pencari-kerja/lamaran/64',NULL,'2026-11-27 02:10:00','2026-11-27 02:10:00'),
(110,10,'application','Lamaran baru masuk','Ilham Santoso melamar posisi Data Analyst.','/perusahaan/lamaran/65','2026-12-08 01:03:00','2026-12-08 01:03:00','2026-12-08 01:03:00'),
(111,48,'info','Status lamaran diperbarui','Status lamaran Anda untuk Data Analyst di PT Sehat Sentosa Medika kini: Wawancara.','/pencari-kerja/lamaran/65','2026-12-09 20:03:00','2026-12-09 20:03:00','2026-12-09 20:03:00'),
(112,6,'application','Lamaran baru masuk','Anisa Kurniawan melamar posisi Security Engineer.','/perusahaan/lamaran/66','2026-11-27 06:37:00','2026-11-27 06:37:00','2026-11-27 06:37:00'),
(113,49,'info','Status lamaran diperbarui','Status lamaran Anda untuk Security Engineer di PT Bayar Cepat Teknologi kini: Diproses.','/pencari-kerja/lamaran/66',NULL,'2026-11-28 20:37:00','2026-11-28 20:37:00'),
(114,6,'application','Lamaran baru masuk','Rafi Firmansyah melamar posisi Mobile Developer.','/perusahaan/lamaran/67','2026-11-29 12:55:00','2026-11-29 12:55:00','2026-11-29 12:55:00'),
(115,50,'info','Status lamaran diperbarui','Status lamaran Anda untuk Mobile Developer di PT Bayar Cepat Teknologi kini: Diproses.','/pencari-kerja/lamaran/67',NULL,'2026-11-30 13:55:00','2026-11-30 13:55:00'),
(116,11,'application','Lamaran baru masuk','Rafi Firmansyah melamar posisi Magang Mobile Developer.','/perusahaan/lamaran/68','2026-12-06 04:02:00','2026-12-06 04:02:00','2026-12-06 04:02:00'),
(117,50,'info','Status lamaran diperbarui','Status lamaran Anda untuk Magang Mobile Developer di PT Ruang Belajar Kita kini: Diproses.','/pencari-kerja/lamaran/68','2026-12-07 11:02:00','2026-12-07 11:02:00','2026-12-07 11:02:00'),
(118,7,'application','Lamaran baru masuk','Rafi Firmansyah melamar posisi Senior Software Engineer.','/perusahaan/lamaran/69','2026-11-27 11:57:00','2026-11-27 11:57:00','2026-11-27 11:57:00'),
(119,50,'success','Status lamaran diperbarui','Status lamaran Anda untuk Senior Software Engineer di PT Bank Digital Sejahtera kini: Diterima.','/pencari-kerja/lamaran/69',NULL,'2026-11-30 13:57:00','2026-11-30 13:57:00'),
(120,9,'application','Lamaran baru masuk','Rafi Firmansyah melamar posisi System Administrator.','/perusahaan/lamaran/70','2026-11-21 02:42:00','2026-11-21 02:42:00','2026-11-21 02:42:00'),
(121,50,'info','Status lamaran diperbarui','Status lamaran Anda untuk System Administrator di PT Telekomunikasi Andalas kini: Wawancara.','/pencari-kerja/lamaran/70','2026-11-23 09:42:00','2026-11-23 09:42:00','2026-11-23 09:42:00'),
(122,17,'application','Lamaran baru masuk','Dinda Lestari melamar posisi System Administrator.','/perusahaan/lamaran/71','2026-11-14 09:03:00','2026-11-14 09:03:00','2026-11-14 09:03:00'),
(123,51,'danger','Status lamaran diperbarui','Status lamaran Anda untuk System Administrator di PT Borneo Energi Digital kini: Ditolak.','/pencari-kerja/lamaran/71',NULL,'2026-11-15 12:03:00','2026-11-15 12:03:00'),
(124,4,'application','Lamaran baru masuk','Dinda Lestari melamar posisi Magang SOC Analyst.','/perusahaan/lamaran/72',NULL,'2026-12-09 13:12:00','2026-12-09 13:12:00'),
(125,51,'info','Status lamaran diperbarui','Status lamaran Anda untuk Magang SOC Analyst di PT Garuda Siber Aman kini: Wawancara.','/pencari-kerja/lamaran/72','2026-12-10 00:57:00','2026-12-10 00:57:00','2026-12-10 00:57:00'),
(126,9,'application','Lamaran baru masuk','Dinda Lestari melamar posisi IT Support.','/perusahaan/lamaran/73','2026-11-28 01:09:00','2026-11-28 01:09:00','2026-11-28 01:09:00'),
(127,51,'info','Status lamaran diperbarui','Status lamaran Anda untuk IT Support di PT Telekomunikasi Andalas kini: Diproses.','/pencari-kerja/lamaran/73',NULL,'2026-11-28 22:09:00','2026-11-28 22:09:00'),
(128,14,'application','Lamaran baru masuk','Achmad Nugroho melamar posisi Data Engineer.','/perusahaan/lamaran/74','2026-11-24 03:00:00','2026-11-24 03:00:00','2026-11-24 03:00:00'),
(129,52,'info','Status lamaran diperbarui','Status lamaran Anda untuk Data Engineer di PT Pintar Analitika kini: Diproses.','/pencari-kerja/lamaran/74',NULL,'2026-11-25 13:00:00','2026-11-25 13:00:00'),
(130,17,'application','Lamaran baru masuk','Achmad Nugroho melamar posisi System Administrator.','/perusahaan/lamaran/75','2026-11-14 11:59:00','2026-11-14 11:59:00','2026-11-14 11:59:00'),
(131,17,'application','Lamaran baru masuk','Achmad Nugroho melamar posisi Data Engineer.','/perusahaan/lamaran/76','2026-12-04 12:52:00','2026-12-04 12:52:00','2026-12-04 12:52:00'),
(132,52,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Data Engineer di PT Borneo Energi Digital kini: Ditolak.','/pencari-kerja/lamaran/76',NULL,'2026-12-05 08:52:00','2026-12-05 08:52:00'),
(133,9,'application','Lamaran baru masuk','Siti Anggraini melamar posisi IT Support.','/perusahaan/lamaran/77','2026-11-27 13:48:00','2026-11-27 13:48:00','2026-11-27 13:48:00'),
(134,19,'application','Lamaran baru masuk','Siti Anggraini melamar posisi Magang Engineering Manager.','/perusahaan/lamaran/78','2026-11-15 11:45:00','2026-11-15 11:45:00','2026-11-15 11:45:00'),
(135,53,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Magang Engineering Manager di PT Investasi Pintar Nusantara kini: Ditolak.','/pencari-kerja/lamaran/78','2026-11-17 11:45:00','2026-11-17 11:45:00','2026-11-17 11:45:00'),
(136,7,'application','Lamaran baru masuk','Budi Hidayat melamar posisi Senior Software Engineer.','/perusahaan/lamaran/79','2026-11-24 11:53:00','2026-11-24 11:53:00','2026-11-24 11:53:00'),
(137,9,'application','Lamaran baru masuk','Budi Hidayat melamar posisi System Administrator.','/perusahaan/lamaran/80','2026-11-19 12:04:00','2026-11-19 12:04:00','2026-11-19 12:04:00'),
(138,54,'success','Status lamaran diperbarui','Status lamaran Anda untuk System Administrator di PT Telekomunikasi Andalas kini: Diterima.','/pencari-kerja/lamaran/80','2026-11-22 11:04:00','2026-11-22 11:04:00','2026-11-22 11:04:00'),
(139,19,'application','Lamaran baru masuk','Budi Hidayat melamar posisi Magang Engineering Manager.','/perusahaan/lamaran/81','2026-11-15 12:40:00','2026-11-15 12:40:00','2026-11-15 12:40:00'),
(140,54,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Magang Engineering Manager di PT Investasi Pintar Nusantara kini: Ditolak.','/pencari-kerja/lamaran/81',NULL,'2026-11-16 22:40:00','2026-11-16 22:40:00'),
(141,19,'application','Lamaran baru masuk','Budi Hidayat melamar posisi Senior Software Engineer.','/perusahaan/lamaran/82','2026-11-28 12:04:00','2026-11-28 12:04:00','2026-11-28 12:04:00'),
(142,54,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Senior Software Engineer di PT Investasi Pintar Nusantara kini: Ditolak.','/pencari-kerja/lamaran/82','2026-11-29 12:04:00','2026-11-29 12:04:00','2026-11-29 12:04:00'),
(143,5,'application','Lamaran baru masuk','Dewi Maharani melamar posisi Backend Developer.','/perusahaan/lamaran/83','2026-12-03 02:10:00','2026-12-03 02:10:00','2026-12-03 02:10:00'),
(144,6,'application','Lamaran baru masuk','Dewi Maharani melamar posisi Backend Developer.','/perusahaan/lamaran/84','2026-12-02 08:04:00','2026-12-02 08:04:00','2026-12-02 08:04:00'),
(145,55,'success','Status lamaran diperbarui','Status lamaran Anda untuk Backend Developer di PT Bayar Cepat Teknologi kini: Diterima.','/pencari-kerja/lamaran/84','2026-12-05 10:04:00','2026-12-05 10:04:00','2026-12-05 10:04:00'),
(146,12,'application','Lamaran baru masuk','Rizky Ramadhan melamar posisi System Administrator.','/perusahaan/lamaran/85','2026-12-01 09:59:00','2026-12-01 09:59:00','2026-12-01 09:59:00'),
(147,56,'info','Status lamaran diperbarui','Status lamaran Anda untuk System Administrator di PT Awan Komputasi Indonesia kini: Wawancara.','/pencari-kerja/lamaran/85',NULL,'2026-12-03 18:59:00','2026-12-03 18:59:00'),
(148,3,'application','Lamaran baru masuk','Nur Aini melamar posisi Magang Data Analyst.','/perusahaan/lamaran/86','2026-11-20 04:50:00','2026-11-20 04:50:00','2026-11-20 04:50:00'),
(149,3,'application','Lamaran baru masuk','Nur Aini melamar posisi Magang Junior Data Analyst.','/perusahaan/lamaran/87','2026-11-27 11:29:00','2026-11-27 11:29:00','2026-11-27 11:29:00'),
(150,57,'success','Status lamaran diperbarui','Status lamaran Anda untuk Magang Junior Data Analyst di PT Data Insight Indonesia kini: Diterima.','/pencari-kerja/lamaran/87','2026-11-29 21:29:00','2026-11-29 21:29:00','2026-11-29 21:29:00'),
(151,10,'application','Lamaran baru masuk','Nur Aini melamar posisi Data Analyst.','/perusahaan/lamaran/88','2026-12-07 09:56:00','2026-12-07 09:56:00','2026-12-07 09:56:00'),
(152,57,'info','Status lamaran diperbarui','Status lamaran Anda untuk Data Analyst di PT Sehat Sentosa Medika kini: Wawancara.','/pencari-kerja/lamaran/88',NULL,'2026-12-10 00:57:00','2026-12-10 00:57:00'),
(153,5,'application','Lamaran baru masuk','Nur Aini melamar posisi Data Analyst.','/perusahaan/lamaran/89','2026-11-26 13:41:00','2026-11-26 13:41:00','2026-11-26 13:41:00'),
(154,57,'info','Status lamaran diperbarui','Status lamaran Anda untuk Data Analyst di PT Kilat Logistik Nusantara kini: Wawancara.','/pencari-kerja/lamaran/89','2026-11-29 07:41:00','2026-11-29 07:41:00','2026-11-29 07:41:00'),
(155,2,'application','Lamaran baru masuk','Fajar Setiawan melamar posisi Frontend Developer.','/perusahaan/lamaran/90','2026-11-27 06:10:00','2026-11-27 06:10:00','2026-11-27 06:10:00'),
(156,58,'info','Status lamaran diperbarui','Status lamaran Anda untuk Frontend Developer di PT Nusantara Digital Solusi kini: Wawancara.','/pencari-kerja/lamaran/90',NULL,'2026-11-29 16:10:00','2026-11-29 16:10:00'),
(157,11,'application','Lamaran baru masuk','Fajar Setiawan melamar posisi Frontend Developer.','/perusahaan/lamaran/91','2026-11-16 13:06:00','2026-11-16 13:06:00','2026-11-16 13:06:00'),
(158,58,'info','Status lamaran diperbarui','Status lamaran Anda untuk Frontend Developer di PT Ruang Belajar Kita kini: Diproses.','/pencari-kerja/lamaran/91','2026-11-17 22:06:00','2026-11-17 22:06:00','2026-11-17 22:06:00'),
(159,3,'application','Lamaran baru masuk','Intan Safitri melamar posisi Business Intelligence Analyst.','/perusahaan/lamaran/92','2026-11-19 13:19:00','2026-11-19 13:19:00','2026-11-19 13:19:00'),
(160,59,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Business Intelligence Analyst di PT Data Insight Indonesia kini: Ditolak.','/pencari-kerja/lamaran/92',NULL,'2026-11-22 08:19:00','2026-11-22 08:19:00'),
(161,5,'application','Lamaran baru masuk','Andi Permatasari melamar posisi IT Support.','/perusahaan/lamaran/93','2026-12-02 01:42:00','2026-12-02 01:42:00','2026-12-02 01:42:00'),
(162,60,'info','Status lamaran diperbarui','Status lamaran Anda untuk IT Support di PT Kilat Logistik Nusantara kini: Diproses.','/pencari-kerja/lamaran/93',NULL,'2026-12-02 07:42:00','2026-12-02 07:42:00'),
(163,16,'application','Lamaran baru masuk','Andi Permatasari melamar posisi Magang IT Support.','/perusahaan/lamaran/94','2026-12-05 12:12:00','2026-12-05 12:12:00','2026-12-05 12:12:00'),
(164,9,'application','Lamaran baru masuk','Andi Permatasari melamar posisi IT Support.','/perusahaan/lamaran/95','2026-11-27 08:48:00','2026-11-27 08:48:00','2026-11-27 08:48:00'),
(165,60,'danger','Status lamaran diperbarui','Status lamaran Anda untuk IT Support di PT Telekomunikasi Andalas kini: Ditolak.','/pencari-kerja/lamaran/95',NULL,'2026-11-28 08:48:00','2026-11-28 08:48:00'),
(166,9,'application','Lamaran baru masuk','Putri Purnamasari melamar posisi SOC Analyst.','/perusahaan/lamaran/96','2026-11-29 06:50:00','2026-11-29 06:50:00','2026-11-29 06:50:00'),
(167,61,'success','Status lamaran diperbarui','Status lamaran Anda untuk SOC Analyst di PT Telekomunikasi Andalas kini: Diterima.','/pencari-kerja/lamaran/96',NULL,'2026-12-01 19:50:00','2026-12-01 19:50:00'),
(168,5,'application','Lamaran baru masuk','Putri Purnamasari melamar posisi IT Support.','/perusahaan/lamaran/97','2026-12-02 07:24:00','2026-12-02 07:24:00','2026-12-02 07:24:00'),
(169,10,'application','Lamaran baru masuk','Putri Purnamasari melamar posisi IT Support.','/perusahaan/lamaran/98','2026-11-21 04:28:00','2026-11-21 04:28:00','2026-11-21 04:28:00'),
(170,61,'success','Status lamaran diperbarui','Status lamaran Anda untuk IT Support di PT Sehat Sentosa Medika kini: Diterima.','/pencari-kerja/lamaran/98',NULL,'2026-11-23 07:28:00','2026-11-23 07:28:00'),
(171,7,'application','Lamaran baru masuk','Putri Purnamasari melamar posisi SOC Analyst.','/perusahaan/lamaran/99','2026-11-20 04:50:00','2026-11-20 04:50:00','2026-11-20 04:50:00'),
(172,12,'application','Lamaran baru masuk','Dimas Pratama melamar posisi System Administrator.','/perusahaan/lamaran/100','2026-12-02 13:16:00','2026-12-02 13:16:00','2026-12-02 13:16:00'),
(173,62,'info','Status lamaran diperbarui','Status lamaran Anda untuk System Administrator di PT Awan Komputasi Indonesia kini: Diproses.','/pencari-kerja/lamaran/100',NULL,'2026-12-04 03:16:00','2026-12-04 03:16:00'),
(174,11,'application','Lamaran baru masuk','Ayu Saputra melamar posisi Frontend Developer.','/perusahaan/lamaran/101','2026-11-16 12:17:00','2026-11-16 12:17:00','2026-11-16 12:17:00'),
(175,2,'application','Lamaran baru masuk','Ayu Saputra melamar posisi Magang Junior Web Developer.','/perusahaan/lamaran/102','2026-11-27 07:11:00','2026-11-27 07:11:00','2026-11-27 07:11:00'),
(176,63,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Magang Junior Web Developer di PT Nusantara Digital Solusi kini: Ditolak.','/pencari-kerja/lamaran/102','2026-11-30 00:11:00','2026-11-30 00:11:00','2026-11-30 00:11:00'),
(177,16,'application','Lamaran baru masuk','Yoga Wibowo melamar posisi Magang IT Support.','/perusahaan/lamaran/103','2026-12-05 09:09:00','2026-12-05 09:09:00','2026-12-05 09:09:00'),
(178,10,'application','Lamaran baru masuk','Yoga Wibowo melamar posisi IT Support.','/perusahaan/lamaran/104','2026-11-23 02:13:00','2026-11-23 02:13:00','2026-11-23 02:13:00'),
(179,64,'info','Status lamaran diperbarui','Status lamaran Anda untuk IT Support di PT Sehat Sentosa Medika kini: Diproses.','/pencari-kerja/lamaran/104','2026-11-23 11:13:00','2026-11-23 11:13:00','2026-11-23 11:13:00'),
(180,9,'application','Lamaran baru masuk','Rina Rahmawati melamar posisi System Administrator.','/perusahaan/lamaran/105','2026-11-19 03:07:00','2026-11-19 03:07:00','2026-11-19 03:07:00'),
(181,16,'application','Lamaran baru masuk','Rina Rahmawati melamar posisi Magang IT Support.','/perusahaan/lamaran/106','2026-12-02 09:48:00','2026-12-02 09:48:00','2026-12-02 09:48:00'),
(182,9,'application','Lamaran baru masuk','Rina Rahmawati melamar posisi IT Support.','/perusahaan/lamaran/107','2026-11-28 09:05:00','2026-11-28 09:05:00','2026-11-28 09:05:00'),
(183,7,'application','Lamaran baru masuk','Rina Rahmawati melamar posisi SOC Analyst.','/perusahaan/lamaran/108','2026-11-18 06:58:00','2026-11-18 06:58:00','2026-11-18 06:58:00'),
(184,15,'application','Lamaran baru masuk','Agus Wulandari melamar posisi Magang Frontend Developer.','/perusahaan/lamaran/109','2026-12-06 07:04:00','2026-12-06 07:04:00','2026-12-06 07:04:00'),
(185,2,'application','Lamaran baru masuk','Agus Wulandari melamar posisi Magang QA Engineer.','/perusahaan/lamaran/110',NULL,'2026-12-09 17:12:00','2026-12-09 17:12:00'),
(186,66,'info','Status lamaran diperbarui','Status lamaran Anda untuk Magang QA Engineer di PT Nusantara Digital Solusi kini: Diproses.','/pencari-kerja/lamaran/110','2026-12-10 00:57:00','2026-12-10 00:57:00','2026-12-10 00:57:00'),
(187,19,'application','Lamaran baru masuk','Fitri Utami melamar posisi Data Scientist.','/perusahaan/lamaran/111','2026-11-26 06:31:00','2026-11-26 06:31:00','2026-11-26 06:31:00'),
(188,67,'info','Status lamaran diperbarui','Status lamaran Anda untuk Data Scientist di PT Investasi Pintar Nusantara kini: Wawancara.','/pencari-kerja/lamaran/111',NULL,'2026-11-28 14:31:00','2026-11-28 14:31:00'),
(189,8,'application','Lamaran baru masuk','Fitri Utami melamar posisi Data Scientist.','/perusahaan/lamaran/112','2026-11-30 01:37:00','2026-11-30 01:37:00','2026-11-30 01:37:00'),
(190,11,'application','Lamaran baru masuk','Hendra Santoso melamar posisi Data Analyst.','/perusahaan/lamaran/113','2026-12-05 10:58:00','2026-12-05 10:58:00','2026-12-05 10:58:00'),
(191,17,'application','Lamaran baru masuk','Lestari Kurniawan melamar posisi Data Engineer.','/perusahaan/lamaran/114','2026-12-03 07:40:00','2026-12-03 07:40:00','2026-12-03 07:40:00'),
(192,14,'application','Lamaran baru masuk','Lestari Kurniawan melamar posisi Machine Learning Engineer.','/perusahaan/lamaran/115','2026-11-29 13:18:00','2026-11-29 13:18:00','2026-11-29 13:18:00'),
(193,8,'application','Lamaran baru masuk','Lestari Kurniawan melamar posisi Machine Learning Engineer.','/perusahaan/lamaran/116','2026-11-20 06:42:00','2026-11-20 06:42:00','2026-11-20 06:42:00'),
(194,69,'success','Status lamaran diperbarui','Status lamaran Anda untuk Machine Learning Engineer di PT Belanja Mudah Indonesia kini: Diterima.','/pencari-kerja/lamaran/116',NULL,'2026-11-23 03:42:00','2026-11-23 03:42:00'),
(195,14,'application','Lamaran baru masuk','Lestari Kurniawan melamar posisi Data Engineer.','/perusahaan/lamaran/117','2026-11-25 08:09:00','2026-11-25 08:09:00','2026-11-25 08:09:00'),
(196,14,'application','Lamaran baru masuk','Bayu Firmansyah melamar posisi Magang Data Scientist.','/perusahaan/lamaran/118','2026-11-27 12:53:00','2026-11-27 12:53:00','2026-11-27 12:53:00'),
(197,70,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Magang Data Scientist di PT Pintar Analitika kini: Ditolak.','/pencari-kerja/lamaran/118',NULL,'2026-11-28 20:53:00','2026-11-28 20:53:00'),
(198,14,'application','Lamaran baru masuk','Bayu Firmansyah melamar posisi Machine Learning Engineer.','/perusahaan/lamaran/119','2026-11-28 03:24:00','2026-11-28 03:24:00','2026-11-28 03:24:00'),
(199,70,'info','Status lamaran diperbarui','Status lamaran Anda untuk Machine Learning Engineer di PT Pintar Analitika kini: Wawancara.','/pencari-kerja/lamaran/119','2026-11-30 01:24:00','2026-11-30 01:24:00','2026-11-30 01:24:00'),
(200,7,'application','Lamaran baru masuk','Mega Lestari melamar posisi Security Engineer.','/perusahaan/lamaran/120',NULL,'2026-12-09 04:33:00','2026-12-09 04:33:00'),
(201,71,'success','Status lamaran diperbarui','Status lamaran Anda untuk Security Engineer di PT Bank Digital Sejahtera kini: Diterima.','/pencari-kerja/lamaran/120',NULL,'2026-12-10 00:57:00','2026-12-10 00:57:00'),
(202,7,'application','Lamaran baru masuk','Mega Lestari melamar posisi SOC Analyst.','/perusahaan/lamaran/121','2026-11-18 12:14:00','2026-11-18 12:14:00','2026-11-18 12:14:00'),
(203,4,'application','Lamaran baru masuk','Reza Nugroho melamar posisi Magang SOC Analyst.','/perusahaan/lamaran/122',NULL,'2026-12-09 16:12:00','2026-12-09 16:12:00'),
(204,16,'application','Lamaran baru masuk','Reza Nugroho melamar posisi Magang IT Support.','/perusahaan/lamaran/123','2026-12-05 12:59:00','2026-12-05 12:59:00','2026-12-05 12:59:00'),
(205,72,'info','Status lamaran diperbarui','Status lamaran Anda untuk Magang IT Support di PT Celebes Teknologi kini: Diproses.','/pencari-kerja/lamaran/123','2026-12-06 21:59:00','2026-12-06 21:59:00','2026-12-06 21:59:00'),
(206,9,'application','Lamaran baru masuk','Reza Nugroho melamar posisi IT Support.','/perusahaan/lamaran/124','2026-11-28 13:46:00','2026-11-28 13:46:00','2026-11-28 13:46:00'),
(207,72,'info','Status lamaran diperbarui','Status lamaran Anda untuk IT Support di PT Telekomunikasi Andalas kini: Wawancara.','/pencari-kerja/lamaran/124',NULL,'2026-12-01 02:46:00','2026-12-01 02:46:00'),
(208,15,'application','Lamaran baru masuk','Nadia Anggraini melamar posisi Junior Web Developer.','/perusahaan/lamaran/125',NULL,'2026-12-08 04:05:00','2026-12-08 04:05:00'),
(209,73,'info','Status lamaran diperbarui','Status lamaran Anda untuk Junior Web Developer di PT Pulau Dewata Kreatif kini: Diproses.','/pencari-kerja/lamaran/125',NULL,'2026-12-08 14:05:00','2026-12-08 14:05:00'),
(210,8,'application','Lamaran baru masuk','Galih Hidayat melamar posisi Fullstack Developer.','/perusahaan/lamaran/126','2026-11-17 09:45:00','2026-11-17 09:45:00','2026-11-17 09:45:00'),
(211,74,'info','Status lamaran diperbarui','Status lamaran Anda untuk Fullstack Developer di PT Belanja Mudah Indonesia kini: Wawancara.','/pencari-kerja/lamaran/126',NULL,'2026-11-19 08:45:00','2026-11-19 08:45:00'),
(212,7,'application','Lamaran baru masuk','Sari Maharani melamar posisi Senior Software Engineer.','/perusahaan/lamaran/127','2026-11-25 01:39:00','2026-11-25 01:39:00','2026-11-25 01:39:00'),
(213,75,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Senior Software Engineer di PT Bank Digital Sejahtera kini: Ditolak.','/pencari-kerja/lamaran/127',NULL,'2026-11-26 23:39:00','2026-11-26 23:39:00'),
(214,19,'application','Lamaran baru masuk','Sari Maharani melamar posisi Magang Engineering Manager.','/perusahaan/lamaran/128','2026-11-16 13:43:00','2026-11-16 13:43:00','2026-11-16 13:43:00'),
(215,75,'info','Status lamaran diperbarui','Status lamaran Anda untuk Magang Engineering Manager di PT Investasi Pintar Nusantara kini: Diproses.','/pencari-kerja/lamaran/128','2026-11-18 01:43:00','2026-11-18 01:43:00','2026-11-18 01:43:00'),
(216,16,'application','Lamaran baru masuk','Sari Maharani melamar posisi Magang IT Support.','/perusahaan/lamaran/129','2026-12-03 01:00:00','2026-12-03 01:00:00','2026-12-03 01:00:00'),
(217,16,'application','Lamaran baru masuk','Wahyu Ramadhan melamar posisi Junior Data Analyst.','/perusahaan/lamaran/130',NULL,'2026-12-09 13:54:00','2026-12-09 13:54:00'),
(218,2,'application','Lamaran baru masuk','Wahyu Ramadhan melamar posisi Magang Junior Web Developer.','/perusahaan/lamaran/131','2026-11-28 01:18:00','2026-11-28 01:18:00','2026-11-28 01:18:00'),
(219,76,'info','Status lamaran diperbarui','Status lamaran Anda untuk Magang Junior Web Developer di PT Nusantara Digital Solusi kini: Wawancara.','/pencari-kerja/lamaran/131','2026-11-30 16:18:00','2026-11-30 16:18:00','2026-11-30 16:18:00'),
(220,2,'application','Lamaran baru masuk','Wahyu Ramadhan melamar posisi Backend Developer.','/perusahaan/lamaran/132','2026-11-22 04:15:00','2026-11-22 04:15:00','2026-11-22 04:15:00'),
(221,76,'success','Status lamaran diperbarui','Status lamaran Anda untuk Backend Developer di PT Nusantara Digital Solusi kini: Diterima.','/pencari-kerja/lamaran/132',NULL,'2026-11-25 16:15:00','2026-11-25 16:15:00'),
(222,10,'application','Lamaran baru masuk','Wahyu Ramadhan melamar posisi Backend Developer.','/perusahaan/lamaran/133','2026-11-23 11:49:00','2026-11-23 11:49:00','2026-11-23 11:49:00'),
(223,76,'info','Status lamaran diperbarui','Status lamaran Anda untuk Backend Developer di PT Sehat Sentosa Medika kini: Diproses.','/pencari-kerja/lamaran/133','2026-11-24 18:49:00','2026-11-24 18:49:00','2026-11-24 18:49:00'),
(224,13,'application','Lamaran baru masuk','Kartika Aini melamar posisi Mobile Developer.','/perusahaan/lamaran/134','2026-11-19 01:11:00','2026-11-19 01:11:00','2026-11-19 01:11:00'),
(225,77,'info','Status lamaran diperbarui','Status lamaran Anda untuk Mobile Developer di PT Inovasi Kode Bersama kini: Wawancara.','/pencari-kerja/lamaran/134',NULL,'2026-11-20 11:11:00','2026-11-20 11:11:00'),
(226,8,'application','Lamaran baru masuk','Ilham Setiawan melamar posisi Data Scientist.','/perusahaan/lamaran/135','2026-12-02 01:11:00','2026-12-02 01:11:00','2026-12-02 01:11:00'),
(227,78,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Data Scientist di PT Belanja Mudah Indonesia kini: Ditolak.','/pencari-kerja/lamaran/135',NULL,'2026-12-03 10:11:00','2026-12-03 10:11:00'),
(228,10,'application','Lamaran baru masuk','Ilham Setiawan melamar posisi Data Analyst.','/perusahaan/lamaran/136','2026-12-07 05:21:00','2026-12-07 05:21:00','2026-12-07 05:21:00'),
(229,78,'success','Status lamaran diperbarui','Status lamaran Anda untuk Data Analyst di PT Sehat Sentosa Medika kini: Diterima.','/pencari-kerja/lamaran/136','2026-12-10 00:57:00','2026-12-10 00:57:00','2026-12-10 00:57:00'),
(230,14,'application','Lamaran baru masuk','Ilham Setiawan melamar posisi Magang Data Scientist.','/perusahaan/lamaran/137','2026-11-25 12:59:00','2026-11-25 12:59:00','2026-11-25 12:59:00'),
(231,78,'success','Status lamaran diperbarui','Status lamaran Anda untuk Magang Data Scientist di PT Pintar Analitika kini: Diterima.','/pencari-kerja/lamaran/137',NULL,'2026-11-28 11:59:00','2026-11-28 11:59:00'),
(232,16,'application','Lamaran baru masuk','Anisa Safitri melamar posisi Magang IT Support.','/perusahaan/lamaran/138','2026-12-05 12:01:00','2026-12-05 12:01:00','2026-12-05 12:01:00'),
(233,79,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Magang IT Support di PT Celebes Teknologi kini: Ditolak.','/pencari-kerja/lamaran/138',NULL,'2026-12-06 16:01:00','2026-12-06 16:01:00'),
(234,6,'application','Lamaran baru masuk','Anisa Safitri melamar posisi Mobile Developer.','/perusahaan/lamaran/139','2026-11-28 02:58:00','2026-11-28 02:58:00','2026-11-28 02:58:00'),
(235,7,'application','Lamaran baru masuk','Anisa Safitri melamar posisi Senior Software Engineer.','/perusahaan/lamaran/140','2026-11-24 05:26:00','2026-11-24 05:26:00','2026-11-24 05:26:00'),
(236,79,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Senior Software Engineer di PT Bank Digital Sejahtera kini: Ditolak.','/pencari-kerja/lamaran/140',NULL,'2026-11-25 07:26:00','2026-11-25 07:26:00'),
(237,2,'application','Lamaran baru masuk','Rafi Permatasari melamar posisi Backend Developer.','/perusahaan/lamaran/141','2026-11-22 09:11:00','2026-11-22 09:11:00','2026-11-22 09:11:00'),
(238,5,'application','Lamaran baru masuk','Rafi Permatasari melamar posisi Data Analyst.','/perusahaan/lamaran/142','2026-11-23 07:32:00','2026-11-23 07:32:00','2026-11-23 07:32:00'),
(239,6,'application','Lamaran baru masuk','Rafi Permatasari melamar posisi Backend Developer.','/perusahaan/lamaran/143','2026-12-03 07:39:00','2026-12-03 07:39:00','2026-12-03 07:39:00'),
(240,2,'application','Lamaran baru masuk','Dinda Purnamasari melamar posisi Magang QA Engineer.','/perusahaan/lamaran/144',NULL,'2026-12-09 01:12:00','2026-12-09 01:12:00'),
(241,81,'danger','Status lamaran diperbarui','Status lamaran Anda untuk Magang QA Engineer di PT Nusantara Digital Solusi kini: Ditolak.','/pencari-kerja/lamaran/144',NULL,'2026-12-10 00:57:00','2026-12-10 00:57:00'),
(242,2,'application','Lamaran baru masuk','Dinda Purnamasari melamar posisi Magang Junior Web Developer.','/perusahaan/lamaran/145','2026-11-26 06:02:00','2026-11-26 06:02:00','2026-11-26 06:02:00'),
(243,81,'info','Status lamaran diperbarui','Status lamaran Anda untuk Magang Junior Web Developer di PT Nusantara Digital Solusi kini: Wawancara.','/pencari-kerja/lamaran/145','2026-11-28 07:02:00','2026-11-28 07:02:00','2026-11-28 07:02:00'),
(244,1,'warning','Perusahaan menunggu verifikasi','2 perusahaan baru menunggu verifikasi.','/admin/perusahaan?status=pending',NULL,'2026-12-10 01:13:00','2026-12-10 01:13:00');
/*!40000 ALTER TABLE `user_notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','company','seeker') NOT NULL DEFAULT 'seeker',
  `phone` varchar(20) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Administrator JobConnect','admin@jobconnect.test',NULL,'$2y$12$bkbya2AQHvg.mLPOhJRNeeny6BbavqpdKfb9S46MF8OUENyRcWfCq','admin','081200000001',1,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(2,'HRD Nusantara Digital','hr@nusantaradigital.test',NULL,'$2y$12$IQmUnGrFRcn9GQuXH3C8GuovHFfPA0sO.ySBl4eUM0I3JCJAq4s1S','company','081203100000',1,NULL,'2026-12-10 01:12:37','2026-12-10 01:12:37'),
(3,'HRD Data Insight','karir@datainsight.test',NULL,'$2y$12$D.6UI3zWnAqoI2MOSXfqQ.6.H.ff/J.khOfqfXa6.lxai4MBU0P/K','company','081203100007',1,NULL,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(4,'HRD Garuda Siber','recruitment@garudasiber.test',NULL,'$2y$12$neimS2RTw85WebU//lcEFes5Jyp.H.Os28R/EyldBF.f3T3EHTxHa','company','081203100014',1,NULL,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(5,'HRD Kilat Logistik','hrd@kilatlogistik.test',NULL,'$2y$12$9GY8NQDJnOQX4JVYm8SrduzUEPuP1sB3tg2vFwL2lvYgrMySboadu','company','081203100021',1,NULL,'2026-12-10 01:12:38','2026-12-10 01:12:38'),
(6,'HRD Bayar Cepat','talent@bayarcepat.test',NULL,'$2y$12$NX6H0btNtBO.n26lkQW6L.tABgL900AAQzY91S8Xsf6CRgDPBWe3q','company','081203100028',1,NULL,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(7,'HRD Bank Digital','rekrutmen@bankdigital.test',NULL,'$2y$12$czSW87aJrdJWgKCY26G51uuHn5Qw7hxfhfd0RpkxVt/YUqMZgFicC','company','081203100035',1,NULL,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(8,'HRD Belanja Mudah','careers@belanjamudah.test',NULL,'$2y$12$Pt11q4dWEhieFW79XsEpnubsottuiRSiDE6FV8cXdhSoMW3t7JZZe','company','081203100042',1,NULL,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(9,'HRD Telekomunikasi Andalas','hc@telandalas.test',NULL,'$2y$12$TRtbx3ho.8hbOB5XMK.gXuZbfKwWTtULQZGAqpjFfMEjnIrlzvqTm','company','081203100049',1,NULL,'2026-12-10 01:12:39','2026-12-10 01:12:39'),
(10,'HRD Sehat Sentosa','hr@sehatsentosa.test',NULL,'$2y$12$L/S0j4Eidn15PtJES6gD7.zyc9U3n7oqwZASIQmVDBaGo726s/nXu','company','081203100056',1,NULL,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(11,'HRD Ruang Belajar','people@ruangbelajar.test',NULL,'$2y$12$inZ8F23FwwggLDQH5aBUOuALbduRtKVtc.gPbRkVKO09RGwdziP6C','company','081203100063',1,NULL,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(12,'HRD Awan Komputasi','jobs@awankomputasi.test',NULL,'$2y$12$/5ltz/ytsyu6Tq9RawJREeeZTWE22qiXPKs1AxassmSSmEs36YrgS','company','081203100070',1,NULL,'2026-12-10 01:12:40','2026-12-10 01:12:40'),
(13,'HRD Inovasi Kode','hello@inovasikode.test',NULL,'$2y$12$..Fo/nJToSKY7XNq2qCQ5ejXrpKEF.U0VVZ.YGAhGHXO9NH8OJv4O','company','081203100077',1,NULL,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(14,'HRD Pintar Analitika','recruit@pintaranalitika.test',NULL,'$2y$12$niGXo0kvidh36Esr40eRou50pmh4vOD84zDls62XyaLjLamI13KfG','company','081203100084',1,NULL,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(15,'HRD Pulau Dewata','karir@dewatakreatif.test',NULL,'$2y$12$jJMRH4JzWbyc.6yfAG4UiuzLSNyTwoIOF5n.Y8FEkaYk3I5QQBcHi','company','081203100091',1,NULL,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(16,'HRD Celebes Teknologi','hr@celebestek.test',NULL,'$2y$12$BDGi6ZevQlmRhhowVY5kz.KCSoH2AkLSiAn2QrZmWxHQudXxX0.zC','company','081203100098',1,NULL,'2026-12-10 01:12:41','2026-12-10 01:12:41'),
(17,'HRD Borneo Energi','hr@borneoenergi.test',NULL,'$2y$12$jMsoIPmDF5I4/eOfWjz7ge.jLW/IU6J7NViXvHrXxGYAqsRxYEVFi','company','081203100105',1,NULL,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(18,'HRD Sriwijaya Sistem','karir@sriwijayasi.test',NULL,'$2y$12$7tWOBuAp3vjlf.rUnpg2A.s8HWWx6fGCNsXiHOQWsf67hcVMcpyx.','company','081203100112',1,NULL,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(19,'HRD Investasi Pintar','talenta@investasipintar.test',NULL,'$2y$12$E2l9Dls8fdg4g3Xd5YAsUONEhDiBWS5d0FMlhiVaBTKpTCHO9QqH6','company','081203100119',1,NULL,'2026-12-10 01:12:42','2026-12-10 01:12:42'),
(20,'HRD Bekasi Smart','hrd@smartfactory.test',NULL,'$2y$12$8Y89WalNKDjEy2c3MVkyh.EGqEM6mIGmXt/jhmHkL6e1kBgIWa6Im','company','081203100126',1,NULL,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(21,'HRD Startup Baru','founder@startupbaru.test',NULL,'$2y$12$JCMzY3zpbQzb3yDtEeM0zelik6f5ltvLvTxAw47v.Jbc62i8U0qJa','company','081203100133',1,NULL,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(22,'Achmad Najwa','najwa@mail.test',NULL,'$2y$12$HLUe6JbZWjpzXpuCnvz7WOVG./EEOxXKo0LfPyPf6yL6wt1uQSqYe','seeker','085704200000',1,NULL,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(23,'Siti Saputra','siti.saputra@mail.test',NULL,'$2y$12$y9sKNU/frUVCckgTgvgSDeYtZSYao.Exu0FAbV..5iaUHeHXooDGK','seeker','085704200013',1,NULL,'2026-12-10 01:12:43','2026-12-10 01:12:43'),
(24,'Budi Wibowo','budi.wibowo@mail.test',NULL,'$2y$12$jG5f1G5ChUE7NtLRNJdpLOr7EDm9Y/ALyDgWT.pGH897XMmz6GQm6','seeker','085704200026',1,NULL,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(25,'Dewi Rahmawati','dewi.rahmawati@mail.test',NULL,'$2y$12$VhuSA9W0n.aMjdPz2RWlXO5AClwP0uQq6qtptNsfFFvVf4kyGAKaW','seeker','085704200039',1,NULL,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(26,'Rizky Wulandari','rizky.wulandari@mail.test',NULL,'$2y$12$QN97DQaXVkcUP4yo9TBGTeptvxDYiCHSrvqZWS8WDZEFaDZNrpOw.','seeker','085704200052',1,NULL,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(27,'Nur Utami','nur.utami@mail.test',NULL,'$2y$12$p8OIzXOA0Fyxj37VJYVPruy91Tyd9HZG7CU...8sm//xzt.X6CYMC','seeker','085704200065',1,NULL,'2026-12-10 01:12:44','2026-12-10 01:12:44'),
(28,'Fajar Santoso','fajar.santoso@mail.test',NULL,'$2y$12$eDsQqkz63HgDtu2YAObgROHRzisppqgNYskADlmOSiBalJLrv8eji','seeker','085704200078',1,NULL,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(29,'Intan Kurniawan','intan.kurniawan@mail.test',NULL,'$2y$12$MM691KnY0DZd7OIaRfSVNOLVwtQTkCYW220IUGUMf0Klf0nXKeupy','seeker','085704200091',1,NULL,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(30,'Andi Firmansyah','andi.firmansyah@mail.test',NULL,'$2y$12$zTBSU4wWMpi/Z7HeTn0n7OPtq/ulxlXalwDqO3QHTr87HCRhn/UwG','seeker','085704200104',1,NULL,'2026-12-10 01:12:45','2026-12-10 01:12:45'),
(31,'Putri Lestari','putri.lestari@mail.test',NULL,'$2y$12$4c.A2Q4cHQpfv2yuZwV6qens2qp39MpIfh//nr3x4KEVDduncE6mG','seeker','085704200117',1,NULL,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(32,'Dimas Nugroho','dimas.nugroho@mail.test',NULL,'$2y$12$ZpVSssmgmdq5Q9kxukQpPOZbdwPqtfj5OoZ1RXY1F4GbdP.YyZxUG','seeker','085704200130',1,NULL,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(33,'Ayu Anggraini','ayu.anggraini@mail.test',NULL,'$2y$12$Sb1.Cvmmtu/KEkMa/5a5IuLF05hiIyYvUIeDypAnMUBspbtG9HQXO','seeker','085704200143',1,NULL,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(34,'Yoga Hidayat','yoga.hidayat@mail.test',NULL,'$2y$12$.1prwKOeGG0pf.bJMge9Zebymb31TTzYcsVrNN6BDbJ/7uigucGzu','seeker','085704200156',1,NULL,'2026-12-10 01:12:46','2026-12-10 01:12:46'),
(35,'Rina Maharani','rina.maharani@mail.test',NULL,'$2y$12$7UUAAFOGTCHEtKaC2IwXXO2jHZuzj455Mk.F7vnOYDynM7cIz7ra2','seeker','085704200169',1,NULL,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(36,'Agus Ramadhan','agus.ramadhan@mail.test',NULL,'$2y$12$isIhNIx9X2HpP67Eyx2hguT9poUVsNHk/Wt24.FYMebWHhLvBSZTO','seeker','085704200182',1,NULL,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(37,'Fitri Aini','fitri.aini@mail.test',NULL,'$2y$12$iTC0bp/p9jHHr68V4SQDdOz1ECImaws5VPXhn8bbhhhP5Nx3quEA6','seeker','085704200195',1,NULL,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(38,'Hendra Setiawan','hendra.setiawan@mail.test',NULL,'$2y$12$G6KJ9o02PDrUPtFe5U6VsOJ9JtRUY0SKLcSgBOihj2/3Ic6N5aEGe','seeker','085704200208',1,NULL,'2026-12-10 01:12:47','2026-12-10 01:12:47'),
(39,'Lestari Safitri','lestari.safitri@mail.test',NULL,'$2y$12$cF1OHqqRPZfmqQYVH5xolu2Y2qoB.rI6mvP9WAiDs9BZEFZdTzxfu','seeker','085704200221',1,NULL,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(40,'Bayu Permatasari','bayu.permatasari@mail.test',NULL,'$2y$12$zilNoA8M.Ud5dqLmKx.F6e/bBuQ5QreiV8BQmYNBstuIMDLTJms.u','seeker','085704200234',1,NULL,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(41,'Mega Purnamasari','mega.purnamasari@mail.test',NULL,'$2y$12$4SQv8g09SB.WySKcUjrxtuEZQto1TVJGINh1cFhR3HRbPozKSjpw2','seeker','085704200247',1,NULL,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(42,'Reza Pratama','reza.pratama@mail.test',NULL,'$2y$12$6/aa5qJjPBzCYkm.RSDCMeJWfmxFNy1gm232qoqNRrzTDousHElMO','seeker','085704200260',1,NULL,'2026-12-10 01:12:48','2026-12-10 01:12:48'),
(43,'Nadia Saputra','nadia.saputra@mail.test',NULL,'$2y$12$LeT46dqyq8ocAnEZTbjjyuKx7.pgLo.x12bcUTpRTT85xC9m3f4ea','seeker','085704200273',1,NULL,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(44,'Galih Wibowo','galih.wibowo@mail.test',NULL,'$2y$12$BaA/l8dnxhw1RrshTWgWYOkcrsr6Qj6mMT7tdFZyGv3f8Du1kv1WS','seeker','085704200286',1,NULL,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(45,'Sari Rahmawati','sari.rahmawati@mail.test',NULL,'$2y$12$LSDFR6iVVf/EIAzx4BmNbet.eYull0.4LX9N3/okGcZhnWt1JMGV6','seeker','085704200299',1,NULL,'2026-12-10 01:12:49','2026-12-10 01:12:49'),
(46,'Wahyu Wulandari','wahyu.wulandari@mail.test',NULL,'$2y$12$Boztyl9u6bOf4CdUukf7d.F0RAnmmaiQFQjpBiIUSkdSE5YedOHCW','seeker','085704200312',1,NULL,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(47,'Kartika Utami','kartika.utami@mail.test',NULL,'$2y$12$g52d4knFUTRHqyNgywkq6.VjO/D5uyS/axMXsU44q73vtPfjSQ/RO','seeker','085704200325',1,NULL,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(48,'Ilham Santoso','ilham.santoso@mail.test',NULL,'$2y$12$q62UrLeu6opQBTttqw49IO1zrbLZ2mPhCqexmOmgGNqg5vrimdUh.','seeker','085704200338',1,NULL,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(49,'Anisa Kurniawan','anisa.kurniawan@mail.test',NULL,'$2y$12$CcAmqLMyU4E/Lksk.2s0meYJLvN5DRzX3EVZIUux/8kz7PaxjA6pe','seeker','085704200351',1,NULL,'2026-12-10 01:12:50','2026-12-10 01:12:50'),
(50,'Rafi Firmansyah','rafi.firmansyah@mail.test',NULL,'$2y$12$xUIprBVadLh2rqxkUddDCOciBPYvE/CIYLS9PKxwUsPiC3L7wnHDm','seeker','085704200364',1,NULL,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(51,'Dinda Lestari','dinda.lestari@mail.test',NULL,'$2y$12$bXveJ.szqdVDngi2rCsl7u0rvM/8Et/WFm1YKR4jA1j9QLbf09gGS','seeker','085704200377',1,NULL,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(52,'Achmad Nugroho','achmad.nugroho30@mail.test',NULL,'$2y$12$P1NAuZhdpoErI77ERMUaSuc.11Br0Yu09q.lhTACsQoSIQvSjc2xK','seeker','085704200390',1,NULL,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(53,'Siti Anggraini','siti.anggraini31@mail.test',NULL,'$2y$12$JMCXgY7uOXIqHbZtuyw2r.ZWqgIkicxZjw/aEABNQA2JvhBYEtFKS','seeker','085704200403',1,NULL,'2026-12-10 01:12:51','2026-12-10 01:12:51'),
(54,'Budi Hidayat','budi.hidayat32@mail.test',NULL,'$2y$12$o5oRcfvXoucWbUh5.6V0z.i548GAiKYu0Zc13SzL.8nqVfnSUWfOC','seeker','085704200416',1,NULL,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(55,'Dewi Maharani','dewi.maharani33@mail.test',NULL,'$2y$12$I6UCj3cGA.69y1EdtIR/iOKDmGDeu4riU7WrpSW.qJsBrkWZF1s1W','seeker','085704200429',1,NULL,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(56,'Rizky Ramadhan','rizky.ramadhan34@mail.test',NULL,'$2y$12$BHKpf8iHzCWRCZHNePvVS.x8M1GPgp7OgT78aAp704/MOR6JgtiN.','seeker','085704200442',1,NULL,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(57,'Nur Aini','nur.aini35@mail.test',NULL,'$2y$12$WxdRUP6GLpvMyhvxP12rf.Qd4uZmHHEFdHmtkDS9APQQBF9JnqZYO','seeker','085704200455',1,NULL,'2026-12-10 01:12:52','2026-12-10 01:12:52'),
(58,'Fajar Setiawan','fajar.setiawan36@mail.test',NULL,'$2y$12$TNEFUoy/SJ0ccPR0U6duC.QL3QJYPh1.DXfj7iVVlyCiPtInOZjlW','seeker','085704200468',1,NULL,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(59,'Intan Safitri','intan.safitri37@mail.test',NULL,'$2y$12$zbx/LgrYnhryPTa4XzBo3.dLIaynprMRTPrzTavKSubUgqslD9b1i','seeker','085704200481',1,NULL,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(60,'Andi Permatasari','andi.permatasari38@mail.test',NULL,'$2y$12$Foa76rUW5Z.TkmC8t8Mf0OoxpsBeAyiJXV/mNIX4OiMKyK8xxZmf.','seeker','085704200494',1,NULL,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(61,'Putri Purnamasari','putri.purnamasari39@mail.test',NULL,'$2y$12$5x05YwCsAESPxmi9SdgYoeOTs7FEIiTkgb6b3EkpvCDY4HW6.C3oG','seeker','085704200507',1,NULL,'2026-12-10 01:12:53','2026-12-10 01:12:53'),
(62,'Dimas Pratama','dimas.pratama40@mail.test',NULL,'$2y$12$ePI/wSRl41jYIgTOLqMGquoX0GMdeJ7QaBYQ3XN6fQzHrnr26YXjq','seeker','085704200520',1,NULL,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(63,'Ayu Saputra','ayu.saputra41@mail.test',NULL,'$2y$12$XzK5Bv9V9hqj.Mr1MRipbuOtg.ZqXtekQe07Dvi3PG42YqMd/isMS','seeker','085704200533',1,NULL,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(64,'Yoga Wibowo','yoga.wibowo42@mail.test',NULL,'$2y$12$2v9jxa.zVQBPOlDXBSc/cuoVt7F3DwR1z/sQ6ZsLJzWfVtw72PrXy','seeker','085704200546',1,NULL,'2026-12-10 01:12:54','2026-12-10 01:12:54'),
(65,'Rina Rahmawati','rina.rahmawati43@mail.test',NULL,'$2y$12$yAJyhLXkfVEiVMcW4ECGEO8Lt.0NvehMuI.O4qxNPkAedexYrh5m2','seeker','085704200559',1,NULL,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(66,'Agus Wulandari','agus.wulandari44@mail.test',NULL,'$2y$12$78UV6epaaopqBkJQ.L0rKe/7O73QHU9/Xy4BWJqJ.hslfPySp6SkG','seeker','085704200572',1,NULL,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(67,'Fitri Utami','fitri.utami45@mail.test',NULL,'$2y$12$8ODDHm98qmUEWeD30w5kOOMgPNrKEWXxdHKeak3ji8f8Mp8bZSywq','seeker','085704200585',1,NULL,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(68,'Hendra Santoso','hendra.santoso46@mail.test',NULL,'$2y$12$EJpQncRVNKh4xyBRIyfaCe6zdar9dOILKKrVzjckXJ.cpoO6JUf3G','seeker','085704200598',1,NULL,'2026-12-10 01:12:55','2026-12-10 01:12:55'),
(69,'Lestari Kurniawan','lestari.kurniawan47@mail.test',NULL,'$2y$12$j674yYUc2RHcv/xl8PuBFul6Lu698UAXHoSdtqjPkR1A2E9XDgbVe','seeker','085704200611',1,NULL,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(70,'Bayu Firmansyah','bayu.firmansyah48@mail.test',NULL,'$2y$12$UoIqGk1qTbM5KSBlGDsByOIY4uOxoauAzCS8ZJgkdDwO31wKKMik6','seeker','085704200624',1,NULL,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(71,'Mega Lestari','mega.lestari49@mail.test',NULL,'$2y$12$ijU.jIJTOckl/w0isNPlaOXF71UPUXsDEEbrH5Xl2kUKsiO0KmFju','seeker','085704200637',1,NULL,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(72,'Reza Nugroho','reza.nugroho50@mail.test',NULL,'$2y$12$AtXadpWseRS4pdZZLie4pOEb3HpzKdwdj/cjPsuEHU4eHTJFdMzLu','seeker','085704200650',1,NULL,'2026-12-10 01:12:56','2026-12-10 01:12:56'),
(73,'Nadia Anggraini','nadia.anggraini51@mail.test',NULL,'$2y$12$Ln51ZCdflnvLE.dM5eJ6EekBCjEOi9eSgar.C.Hz5Yt1NKJdsbB5W','seeker','085704200663',1,NULL,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(74,'Galih Hidayat','galih.hidayat52@mail.test',NULL,'$2y$12$YQMdBATFetLAvP94vxsJ0On5WFuRF8dmxr2UZW8z3ixNFbjqtj23W','seeker','085704200676',1,NULL,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(75,'Sari Maharani','sari.maharani53@mail.test',NULL,'$2y$12$GwDEoBrQvfHRadFh7bjyUe4GhIfYrb0u5u9tyUhI/TpDZoUMy5O6W','seeker','085704200689',1,NULL,'2026-12-10 01:12:57','2026-12-10 01:12:57'),
(76,'Wahyu Ramadhan','wahyu.ramadhan54@mail.test',NULL,'$2y$12$X80vqlBMVVfyJSz25B4REOsXI9PhOZVx6PPtsIBwLb.j0b42PVSgC','seeker','085704200702',1,NULL,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(77,'Kartika Aini','kartika.aini55@mail.test',NULL,'$2y$12$JRikDkV/5W.3Y5VV9pDXTeV3YD1jLkVEoyU73OIhwQ9ifiwHCl46a','seeker','085704200715',1,NULL,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(78,'Ilham Setiawan','ilham.setiawan56@mail.test',NULL,'$2y$12$49IyKj.rEDgDg1s..5goVOiyrUvt6Bly/s7Dx2XGg9lrycVQR3Ix.','seeker','085704200728',1,NULL,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(79,'Anisa Safitri','anisa.safitri57@mail.test',NULL,'$2y$12$zJ0Jpz75pkD0cALB5RWGVOnjUHnQ0dOdeyUXEexZD9Ou3bh9bUQyW','seeker','085704200741',1,NULL,'2026-12-10 01:12:58','2026-12-10 01:12:58'),
(80,'Rafi Permatasari','rafi.permatasari58@mail.test',NULL,'$2y$12$/w9q9BaWVSU9NXyO8y3tcesAlGdgJJidxd4BzlG9Ma9LEaZLiTIRq','seeker','085704200754',1,NULL,'2026-12-10 01:12:59','2026-12-10 01:12:59'),
(81,'Dinda Purnamasari','dinda.purnamasari59@mail.test',NULL,'$2y$12$nii8x1EPPf3s6018Iw5vieNuABJJkdPgMMXiRGMjfMkouhvUvqzUa','seeker','085704200767',1,NULL,'2026-12-10 01:12:59','2026-12-10 01:12:59');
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

-- Dump completed
/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.14-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: jobconnect
-- ------------------------------------------------------
-- Server version	10.11.14-MariaDB-0ubuntu0.24.04.1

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
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed
