/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.13-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: simpro
-- ------------------------------------------------------
-- Server version	10.11.13-MariaDB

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
-- Table structure for table `announcements`
--

DROP TABLE IF EXISTS `announcements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `announcements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `announcements_created_by_foreign` (`created_by`),
  CONSTRAINT `announcements_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `announcements`
--

LOCK TABLES `announcements` WRITE;
/*!40000 ALTER TABLE `announcements` DISABLE KEYS */;
INSERT INTO `announcements` VALUES
(1,'Dibuka Pendaftaran Kolaborasi Semester Gasal 2025','Dinkominfo Kabupaten Banyumas membuka kesempatan kolaborasi bagi mahasiswa semester 5 ke atas.\n\nPersyaratan:\n- Mahasiswa aktif PTN/PTS\n- IPK minimal 3.0\n- Bersedia berkolaborasi minimal 2 bulan\n\nSegera daftarkan diri Anda melalui portal SIMPRO!',1,1,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(2,'Pengumuman Libur Nasional','Sehubungan dengan libur nasional, kantor Dinkominfo akan tutup pada tanggal 25-26 Desember 2025. Kegiatan akan dilanjutkan pada tanggal 27 Desember 2025.',1,1,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(3,'Workshop Machine Learning','Akan diadakan workshop Machine Learning pada:\n\nTanggal: 5 Januari 2026\nWaktu: 09.00 - 15.00 WIB\nTempat: Ruang Rapat Lantai 2',0,1,'2025-12-17 18:52:43','2025-12-17 18:52:43');
/*!40000 ALTER TABLE `announcements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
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
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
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
-- Table structure for table `chatbot_nodes`
--

DROP TABLE IF EXISTS `chatbot_nodes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `chatbot_nodes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `label` varchar(255) NOT NULL,
  `response_text` text DEFAULT NULL,
  `type` enum('menu','answer') NOT NULL DEFAULT 'menu',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `parent_id` bigint(20) unsigned DEFAULT NULL,
  `order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `chatbot_nodes_parent_id_foreign` (`parent_id`),
  CONSTRAINT `chatbot_nodes_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `chatbot_nodes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chatbot_nodes`
--

LOCK TABLES `chatbot_nodes` WRITE;
/*!40000 ALTER TABLE `chatbot_nodes` DISABLE KEYS */;
INSERT INTO `chatbot_nodes` VALUES
(1,'📋 Informasi Umum',NULL,'menu',1,NULL,1,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(2,'Apa tujuan dari website ini?','Website ini digunakan untuk memfasilitasi proses pendaftaran dan pengelolaan project magang, penelitian, dan kolaborasi di Dinas Komunikasi dan Informatika Kabupaten Banyumas secara digital.','answer',1,1,1,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(3,'Siapa yang boleh mendaftar?','Sistem ini dapat digunakan oleh siswa SMA/SMK, mahasiswa diploma, maupun mahasiswa sarjana yang memerlukan kegiatan project atau magang di DINKOMINFO.','answer',1,1,2,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(4,'Perbedaan jenis project','Setiap jenis project memiliki tujuan berbeda:\n\n1. Magang: Kegiatan praktik kerja yang berhubungan dengan kebutuhan akademik.\n2. Penelitian: Kegiatan pengumpulan data untuk keperluan tugas akhir atau penelitian akademik.\n3. Kolaborasi: Kerja sama project tertentu antara mahasiswa dan DINKOMINFO dalam pengembangan atau inovasi tertentu.','answer',1,1,3,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(5,'👤 Akun & Profile',NULL,'menu',1,NULL,2,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(6,'Cara membuat akun','Pengguna dapat membuat akun dengan memilih menu Registrasi, kemudian pergi ke halaman profile guna mengisi data diri seperti nama lengkap, email aktif, no telepon, institusi asal, dan mengunggah dokumen Curriculum Vitae (CV).','answer',1,5,1,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(7,'Lupa password / tidak bisa login','Pastikan email dan kata sandi yang digunakan sudah benar. Jika masih tidak berhasil, silakan gunakan fitur Lupa Password untuk melakukan reset.','answer',1,5,2,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(8,'Cara mengganti data profil','Perubahan data diri hanya dapat dilakukan melalui menu Profile, atau dengan menghubungi admin apabila perubahan tidak dapat dilakukan secara mandiri.','answer',1,5,3,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(9,'📝 Pendaftaran Project',NULL,'menu',1,NULL,3,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(10,'Cara mendaftar project','Untuk mendaftar pada project tertentu, pilih project yang diinginkan dari daftar project yang tersedia, kemudian baca informasi detail terkait project tersebut. Setelah memastikan project sesuai, klik tombol \"Booking Project\" untuk melakukan pendaftaran. Pastikan juga seluruh data diri pada halaman Profile telah terisi lengkap.','answer',1,9,1,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(11,'Di mana lihat persyaratan project?','Persyaratan setiap project tercantum pada halaman detail project yang dapat dibuka sebelum melakukan booking.','answer',1,9,2,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(12,'Cara cek status pendaftaran','Status pendaftaran dapat dilihat melalui menu \"Status Booking\" setelah pengguna melakukan login. Perubahan status juga akan diinfokan via Notifikasi. Jika dalam 14 hari tidak ada kabar, silakan hubungi admin.','answer',1,9,3,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(13,'Kenapa pendaftaran ditolak?','Penolakan dapat terjadi karena kuota penuh, tidak memenuhi persyaratan, atau dokumen yang diunggah belum sesuai. Silakan periksa kembali syarat project atau memilih project lain.','answer',1,9,4,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(14,'Boleh daftar lebih dari 1 project?','Pengguna diperbolehkan mendaftar lebih dari satu project. Namun, apabila telah diterima pada salah satu project, maka pendaftaran pada project lainnya akan dibatalkan otomatis oleh admin.','answer',1,9,5,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(15,'Cara membatalkan pendaftaran','Terkait teknis pembatalan project diperkenankan untuk menghubungi admin secara langsung melalui kontak resmi yang tersedia.','answer',1,9,6,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(16,'📄 Dokumen & Upload',NULL,'menu',1,NULL,4,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(17,'Kenapa tidak bisa upload dokumen?','Periksa kembali format file (PDF atau DOCX), ukuran file, serta koneksi internet Anda. Pastikan file tidak melebihi batas ukuran yang ditentukan.','answer',1,16,1,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(18,'📞 Hubungi Admin',NULL,'menu',1,NULL,5,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(19,'Cara menghubungi admin','Pengguna dapat menghubungi admin melalui fasilitas Layanan Pengguna pada halaman Hubungi Kami, atau melalui kontak resmi yang disediakan dalam informasi kelembagaan pada website.','answer',1,18,1,'2025-12-17 18:52:43','2025-12-17 18:52:43');
/*!40000 ALTER TABLE `chatbot_nodes` ENABLE KEYS */;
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
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
(4,'2025_09_22_145432_add_two_factor_columns_to_users_table',1),
(5,'2025_12_12_101127_create_projects_table',1),
(6,'2025_12_12_101133_create_project_proposals_table',1),
(7,'2025_12_12_101139_create_project_registrations_table',1),
(8,'2025_12_12_101142_create_announcements_table',1),
(9,'2025_12_12_101146_create_chatbots_table',1),
(10,'2025_12_12_123831_add_profile_fields_to_users_table',1),
(11,'2025_12_12_123847_add_profile_fields_to_users_table',1),
(12,'2025_12_12_124022_add_feedback_to_project_proposals_table',1),
(13,'2025_12_12_125654_remove_nim_from_users_table',1),
(14,'2025_12_12_131726_update_projects_category_enum',1),
(15,'2025_12_13_090001_add_motivation_letter_file_to_project_registrations',1),
(16,'2025_12_13_090010_create_chatbot_nodes_table',1),
(17,'2025_12_18_000029_add_supporting_file_to_project_proposals_table',1),
(18,'2025_12_18_000030_add_document_to_projects_table',1),
(19,'2025_12_18_000031_remove_nim_from_users_table',1),
(20,'2025_12_18_080600_drop_unused_tables_and_columns',1);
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
-- Table structure for table `project_proposals`
--

DROP TABLE IF EXISTS `project_proposals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_proposals` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `category` enum('penelitian','kolaborasi') NOT NULL,
  `status` enum('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  `supporting_file` varchar(255) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `project_proposals_user_id_foreign` (`user_id`),
  CONSTRAINT `project_proposals_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_proposals`
--

LOCK TABLES `project_proposals` WRITE;
/*!40000 ALTER TABLE `project_proposals` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_proposals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_registrations`
--

DROP TABLE IF EXISTS `project_registrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_registrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `project_id` bigint(20) unsigned NOT NULL,
  `cv_file` varchar(255) DEFAULT NULL,
  `motivation_letter_file` varchar(255) DEFAULT NULL,
  `motivation_letter` text DEFAULT NULL,
  `current_stage` enum('submitted','document_review','interview','project_ongoing','completed','rejected') NOT NULL DEFAULT 'submitted',
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `doc_reviewed_at` timestamp NULL DEFAULT NULL,
  `interviewed_at` timestamp NULL DEFAULT NULL,
  `accepted_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `certificate_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `project_registrations_user_id_foreign` (`user_id`),
  KEY `project_registrations_project_id_foreign` (`project_id`),
  CONSTRAINT `project_registrations_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `project_registrations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_registrations`
--

LOCK TABLES `project_registrations` WRITE;
/*!40000 ALTER TABLE `project_registrations` DISABLE KEYS */;
INSERT INTO `project_registrations` VALUES
(1,2,1,NULL,NULL,NULL,'project_ongoing','2025-11-26 18:52:43','2025-12-03 18:52:43','2025-12-10 18:52:43','2025-12-14 18:52:43',NULL,NULL,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(2,3,2,NULL,NULL,NULL,'submitted','2025-12-15 18:52:43',NULL,NULL,NULL,NULL,NULL,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(3,4,3,NULL,NULL,NULL,'interview','2025-12-03 18:52:43','2025-12-10 18:52:43','2025-12-15 18:52:43',NULL,NULL,NULL,'2025-12-17 18:52:43','2025-12-17 18:52:43');
/*!40000 ALTER TABLE `project_registrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `projects` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `quota` int(11) NOT NULL DEFAULT 0,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `category` enum('penelitian','kolaborasi') NOT NULL,
  `mentor_name` varchar(255) DEFAULT NULL,
  `mentor_position` varchar(255) DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `external_link` varchar(255) DEFAULT NULL,
  `document_file` varchar(255) DEFAULT NULL,
  `status` enum('open','closed','archived') NOT NULL DEFAULT 'open',
  `created_by` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `projects_slug_unique` (`slug`),
  KEY `projects_created_by_foreign` (`created_by`),
  CONSTRAINT `projects_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `projects`
--

LOCK TABLES `projects` WRITE;
/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
INSERT INTO `projects` VALUES
(1,'Pengembangan Sistem Informasi Desa Digital','pengembangan-sistem-informasi-desa-digital','Project pengembangan sistem informasi untuk mendukung digitalisasi pelayanan desa di Kabupaten Banyumas. Meliputi pembuatan website desa, aplikasi mobile, dan integrasi data kependudukan.',5,'2026-01-01','2026-03-18','kolaborasi','Dr. Agus Prasetyo','Kepala Bidang Aplikasi Informatika','- Mahasiswa aktif semester 5 ke atas\n- Menguasai PHP/Laravel atau React\n- Memiliki laptop sendiri\n- Bersedia kerja full-time selama magang',NULL,NULL,'open',1,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(2,'Penelitian Implementasi Smart City di Kabupaten Banyumas','penelitian-implementasi-smart-city-di-kabupaten-banyumas','Penelitian tentang penerapan konsep smart city di Kabupaten Banyumas, khususnya dalam bidang smart governance dan smart living.',2,'2025-12-25','2026-06-18','penelitian','Dr. Tri Wulandari, M.Kom','Peneliti Senior','- Mahasiswa S1/S2 jurusan terkait\n- Memiliki kemampuan analisis data\n- Tertarik dengan topik smart city',NULL,NULL,'open',1,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(3,'Kolaborasi IT Support Dinkominfo','kolaborasi-it-support-dinkominfo','Program kolaborasi untuk mahasiswa yang ingin belajar tentang pengelolaan infrastruktur IT di instansi pemerintah.',3,'2026-01-08','2026-02-18','kolaborasi','Andi Kurniawan, S.Kom','Staff IT','- Mahasiswa semester 6-7\n- Jurusan Teknik Informatika/Sistem Informasi\n- Memahami dasar jaringan komputer',NULL,NULL,'open',1,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(4,'Penelitian Desain Grafis & Konten Media Sosial','penelitian-desain-grafis-konten-media-sosial','Penelitian untuk mahasiswa desain yang tertarik membuat konten visual untuk media sosial Dinkominfo Banyumas.',2,'2025-10-18','2025-12-04','penelitian','Ratna Dewi, S.Sn','Staf Humas','- Mahasiswa jurusan DKV/Desain\n- Menguasai Adobe Photoshop & Illustrator\n- Kreatif dan update tren desain',NULL,NULL,'closed',1,'2025-12-17 18:52:43','2025-12-17 18:52:43');
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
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
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `role` enum('admin','mahasiswa') NOT NULL DEFAULT 'mahasiswa',
  `institution` varchar(255) DEFAULT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `cv_path` varchar(255) DEFAULT NULL,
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
INSERT INTO `users` VALUES
(1,'Admin User','admin@simpro.test','2025-12-17 18:52:42','$2y$12$besMybxM0iYMI7PFaJE0We2u/QMKE0omowAhvpgUeMW0LJRgEMcrG',NULL,NULL,NULL,'admin',NULL,NULL,NULL,NULL,'2025-12-17 18:52:42','2025-12-17 18:52:42'),
(2,'Budi Santoso','budi@student.unsoed.ac.id','2025-12-17 18:52:42','$2y$12$OWuWHnP1tdndqSMAal3Jmes4iye8VFG2WoUCo/vEIjapFhEi8JCtm',NULL,NULL,NULL,'mahasiswa','Universitas Jenderal Soedirman','081234567890',NULL,NULL,'2025-12-17 18:52:42','2025-12-17 18:52:42'),
(3,'Siti Aminah','siti@student.uny.ac.id','2025-12-17 18:52:43','$2y$12$39YLVtV2bpuErenuKt8SAOM6r1VL.qlNGR4TUHszigFBOAXs3oQ0G',NULL,NULL,NULL,'mahasiswa','Universitas Negeri Yogyakarta','081234567891',NULL,NULL,'2025-12-17 18:52:43','2025-12-17 18:52:43'),
(4,'Ahmad Wijaya','ahmad@student.ugm.ac.id','2025-12-17 18:52:43','$2y$12$HEdl.yg3Nx8nkQi1WogTJOOO0C4Ixab6vc.hykSP2E3NjNXKZyf/q',NULL,NULL,NULL,'mahasiswa','Universitas Gadjah Mada','081234567892',NULL,NULL,'2025-12-17 18:52:43','2025-12-17 18:52:43');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'simpro'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-18  8:53:24
