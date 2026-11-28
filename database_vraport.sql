-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: vraport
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
-- Table structure for table `academic_years`
--

DROP TABLE IF EXISTS `academic_years`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `academic_years` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(50) NOT NULL,
  `semester` enum('Ganjil','Genap') NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `report_date` date DEFAULT NULL COMMENT 'Tanggal titimangsa resmi pembagian rapor dinas',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `academic_years_school_id_foreign` (`school_id`),
  CONSTRAINT `academic_years_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `academic_years`
--

LOCK TABLES `academic_years` WRITE;
/*!40000 ALTER TABLE `academic_years` DISABLE KEYS */;
INSERT INTO `academic_years` VALUES (1,1,'2026/2027','Ganjil',1,'2026-06-20','2026-10-16 09:34:51','2026-10-17 05:17:27',NULL),(2,1,'2025/2026','Genap',0,NULL,'2026-10-16 09:34:51','2026-10-17 07:33:03','2026-10-17 07:33:03');
/*!40000 ALTER TABLE `academic_years` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `school_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  KEY `activity_logs_school_id_foreign` (`school_id`),
  CONSTRAINT `activity_logs_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE SET NULL,
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES (1,1,1,'update_school','Profil dan status lisensi lembaga \'SMKS AL-FATA\' berhasil diperbarui.','::1','2026-10-17 02:19:41','2026-10-17 02:19:41');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `announcements`
--

DROP TABLE IF EXISTS `announcements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `announcements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint(20) unsigned NOT NULL,
  `author_id` bigint(20) unsigned NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `category` enum('akademik','ujian','rapor','libur','umum') NOT NULL DEFAULT 'umum',
  `target_role` enum('all','teacher','student') NOT NULL DEFAULT 'all',
  `event_date` date DEFAULT NULL COMMENT 'Tanggal agenda/deadline terkait',
  `is_pinned` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `announcements_author_id_foreign` (`author_id`),
  KEY `announcements_school_id_is_pinned_created_at_index` (`school_id`,`is_pinned`,`created_at`),
  CONSTRAINT `announcements_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `announcements_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `announcements`
--

LOCK TABLES `announcements` WRITE;
/*!40000 ALTER TABLE `announcements` DISABLE KEYS */;
INSERT INTO `announcements` VALUES (1,1,2,'Jadwal Penilaian Akhir Semester (PAS) & Pembagian Rapor','Diberitahukan kepada seluruh bapak/ibu guru dan peserta didik bahwa pelaksanaan PAS akan berlangsung mulai tanggal 01 Juni 2026. Pembagian lembar rapor hasil belajar dilaksanakan pada 20 Juni 2026.','rapor','all','2026-06-20',1,'2026-10-17 05:14:16','2026-10-17 05:14:16'),(2,1,2,'Pengumuman Kelulusan & Pengambilan Berkas SKL Angkatan 2026','Bagi siswa-siswi tingkat akhir, Surat Keterangan Lulus (SKL) resmi dan transkrip nilai sementara dapat diunduh langsung melalui Portal Siswa atau diambil di ruang Tata Usaha mulai tanggal 15 Juni 2026.','akademik','student','2026-06-15',1,'2026-10-17 05:14:16','2026-10-17 05:14:16');
/*!40000 ALTER TABLE `announcements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `assessments`
--

DROP TABLE IF EXISTS `assessments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `assessments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `teacher_subject_class_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `type` enum('formative','sumative','uts','uas') NOT NULL,
  `weight` decimal(5,2) NOT NULL DEFAULT 100.00 COMMENT 'Bobot persentase',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `assessments_teacher_subject_class_id_index` (`teacher_subject_class_id`),
  KEY `assessments_type_index` (`type`),
  CONSTRAINT `assessments_teacher_subject_class_id_foreign` FOREIGN KEY (`teacher_subject_class_id`) REFERENCES `teacher_subject_classes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `assessments`
--

LOCK TABLES `assessments` WRITE;
/*!40000 ALTER TABLE `assessments` DISABLE KEYS */;
INSERT INTO `assessments` VALUES (1,1,'Formative 1','formative',20.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(2,1,'Sumatif Bab 2','sumative',30.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(3,1,'UTS Matematika','uts',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(4,1,'UAS Matematika','uas',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(5,2,'Formative 1','formative',20.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(6,2,'Sumatif Bab 2','sumative',30.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(7,2,'UTS Bahasa Indonesia','uts',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(8,2,'UAS Bahasa Indonesia','uas',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(9,3,'Formative 1','formative',20.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(10,3,'Sumatif Bab 2','sumative',30.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(11,3,'UTS Bahasa Inggris','uts',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(12,3,'UAS Bahasa Inggris','uas',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(13,4,'Formative 1','formative',20.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(14,4,'Sumatif Bab 2','sumative',30.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(15,4,'UTS Matematika','uts',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(16,4,'UAS Matematika','uas',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(17,5,'Formative 1','formative',20.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(18,5,'Sumatif Bab 2','sumative',30.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(19,5,'UTS Ilmu Pengetahuan Alam','uts',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(20,5,'UAS Ilmu Pengetahuan Alam','uas',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(21,6,'Formative 1','formative',20.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(22,6,'Sumatif Bab 2','sumative',30.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(23,6,'UTS Matematika','uts',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(24,6,'UAS Matematika','uas',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(25,7,'Formative 1','formative',20.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(26,7,'Sumatif Bab 2','sumative',30.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(27,7,'UTS Ilmu Pengetahuan Sosial','uts',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(28,7,'UAS Ilmu Pengetahuan Sosial','uas',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(29,8,'Formative 1','formative',20.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(30,8,'Sumatif Bab 2','sumative',30.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(31,8,'UTS Bahasa Indonesia','uts',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(32,8,'UAS Bahasa Indonesia','uas',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(33,9,'Formative 1','formative',20.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(34,9,'Sumatif Bab 2','sumative',30.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(35,9,'UTS Bahasa Inggris','uts',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(36,9,'UAS Bahasa Inggris','uas',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(37,10,'Formative 1','formative',20.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(38,10,'Sumatif Bab 2','sumative',30.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(39,10,'UTS Ilmu Pengetahuan Alam','uts',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(40,10,'UAS Ilmu Pengetahuan Alam','uas',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(41,11,'Formative 1','formative',20.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(42,11,'Sumatif Bab 2','sumative',30.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(43,11,'UTS Ilmu Pengetahuan Sosial','uts',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(44,11,'UAS Ilmu Pengetahuan Sosial','uas',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(45,12,'Formative 1','formative',20.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(46,12,'Sumatif Bab 2','sumative',30.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(47,12,'UTS PPKn','uts',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(48,12,'UAS PPKn','uas',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(49,13,'Formative 1','formative',20.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(50,13,'Sumatif Bab 2','sumative',30.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(51,13,'UTS Agama Islam','uts',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(52,13,'UAS Agama Islam','uas',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(53,14,'Formative 1','formative',20.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(54,14,'Sumatif Bab 2','sumative',30.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(55,14,'UTS PJOK','uts',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(56,14,'UAS PJOK','uas',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(57,15,'Formative 1','formative',20.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(58,15,'Sumatif Bab 2','sumative',30.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(59,15,'UTS Bahasa Sunda','uts',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL),(60,15,'UAS Bahasa Sunda','uas',25.00,'2026-10-16 09:35:03','2026-10-16 09:35:03',NULL);
/*!40000 ALTER TABLE `assessments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attendances`
--

DROP TABLE IF EXISTS `attendances`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `attendances` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint(20) unsigned NOT NULL,
  `academic_year_id` bigint(20) unsigned NOT NULL,
  `sick` tinyint(3) unsigned NOT NULL DEFAULT 0 COMMENT 'Jumlah hari sakit',
  `permission` tinyint(3) unsigned NOT NULL DEFAULT 0 COMMENT 'Jumlah hari izin',
  `alpha` tinyint(3) unsigned NOT NULL DEFAULT 0 COMMENT 'Jumlah hari alpha',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attendance_student_year_unique` (`student_id`,`academic_year_id`),
  KEY `attendances_student_id_index` (`student_id`),
  KEY `attendances_academic_year_id_index` (`academic_year_id`),
  CONSTRAINT `attendances_academic_year_id_foreign` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendances_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendances`
--

LOCK TABLES `attendances` WRITE;
/*!40000 ALTER TABLE `attendances` DISABLE KEYS */;
/*!40000 ALTER TABLE `attendances` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `classes`
--

DROP TABLE IF EXISTS `classes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `classes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(20) NOT NULL,
  `grade_level` tinyint(4) NOT NULL COMMENT '10, 11, or 12',
  `academic_year_id` bigint(20) unsigned NOT NULL,
  `homeroom_teacher_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `classes_homeroom_teacher_id_foreign` (`homeroom_teacher_id`),
  KEY `classes_academic_year_id_grade_level_index` (`academic_year_id`,`grade_level`),
  KEY `classes_name_index` (`name`),
  KEY `classes_school_id_foreign` (`school_id`),
  CONSTRAINT `classes_academic_year_id_foreign` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`),
  CONSTRAINT `classes_homeroom_teacher_id_foreign` FOREIGN KEY (`homeroom_teacher_id`) REFERENCES `users` (`id`),
  CONSTRAINT `classes_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `classes`
--

LOCK TABLES `classes` WRITE;
/*!40000 ALTER TABLE `classes` DISABLE KEYS */;
INSERT INTO `classes` VALUES (1,1,'X IPA-1',10,1,7,'2026-10-16 09:35:03','2026-10-16 10:37:55','2026-10-16 10:37:55'),(2,1,'X IPA-2',10,1,5,'2026-10-16 09:35:03','2026-10-16 10:37:55','2026-10-16 10:37:55'),(3,1,'X IPS-1',10,1,6,'2026-10-16 09:35:03','2026-10-16 10:37:55','2026-10-16 10:37:55'),(4,1,'XI IPA-1',11,1,6,'2026-10-16 09:35:03','2026-10-16 10:37:55','2026-10-16 10:37:55'),(5,1,'XI IPS-1',11,1,7,'2026-10-16 09:35:03','2026-10-16 10:37:55','2026-10-16 10:37:55'),(6,1,'XII IPA-1',12,1,3,'2026-10-16 09:35:03','2026-10-16 10:37:55','2026-10-16 10:37:55'),(7,1,'XII IPS-1',12,1,7,'2026-10-16 09:35:03','2026-10-16 10:37:55','2026-10-16 10:37:55'),(8,1,'X TKJ',10,1,19,'2026-10-17 07:10:39','2026-10-17 07:10:39',NULL),(9,1,'XI',11,1,19,'2026-10-17 07:10:54','2026-10-17 07:10:54',NULL),(10,1,'XII TKJ',12,1,19,'2026-10-17 07:11:11','2026-10-17 07:11:11',NULL);
/*!40000 ALTER TABLE `classes` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2024_01_01_000001_create_academic_years_table',1),(2,'2024_01_01_000002_create_users_table',1),(3,'2024_01_01_000003_create_classes_table',1),(4,'2024_01_01_000004_create_students_table',1),(5,'2024_01_01_000005_create_subjects_table',1),(6,'2024_01_01_000006_create_teacher_subject_classes_table',1),(7,'2024_01_01_000007_create_assessments_table',1),(8,'2024_01_01_000008_create_student_scores_table',1),(9,'2024_01_01_000009_create_report_cards_table',1),(10,'2024_01_01_000010_create_attendances_table',1),(11,'2026_09_28_082636_create_personal_access_tokens_table',1),(12,'2026_10_16_000001_create_schools_table',1),(13,'2026_10_16_000002_add_school_id_to_tenant_tables',1),(14,'2026_10_16_000003_assign_default_school_to_existing_data',1),(15,'2026_10_16_000004_add_principal_signature_to_schools_table',1),(16,'2026_10_17_000001_add_subscription_expires_at_to_schools_table',2),(17,'2026_10_17_000002_create_activity_logs_table',2),(18,'2026_10_17_000003_create_platform_settings_table',2),(19,'2026_10_17_000004_add_extracurriculars_and_achievements_to_report_cards_table',3),(20,'2026_10_17_000005_add_promotion_status_to_report_cards_table',4),(21,'2026_10_17_000006_create_p5_module_tables',5),(22,'2026_10_17_000007_add_titimangsa_signatures_skl_and_announcements',6),(23,'2026_10_17_000008_add_clearance_to_students_table',7);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `p5_project_targets`
--

DROP TABLE IF EXISTS `p5_project_targets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `p5_project_targets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `p5_project_id` bigint(20) unsigned NOT NULL,
  `dimension` varchar(150) NOT NULL COMMENT 'Dimensi Profil Pelajar Pancasila',
  `element` varchar(200) DEFAULT NULL COMMENT 'Elemen',
  `sub_element` text NOT NULL COMMENT 'Sub-elemen capaian fase',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `p5_project_targets_p5_project_id_index` (`p5_project_id`),
  CONSTRAINT `p5_project_targets_p5_project_id_foreign` FOREIGN KEY (`p5_project_id`) REFERENCES `p5_projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `p5_project_targets`
--

LOCK TABLES `p5_project_targets` WRITE;
/*!40000 ALTER TABLE `p5_project_targets` DISABLE KEYS */;
/*!40000 ALTER TABLE `p5_project_targets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `p5_projects`
--

DROP TABLE IF EXISTS `p5_projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `p5_projects` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint(20) unsigned NOT NULL,
  `academic_year_id` bigint(20) unsigned NOT NULL,
  `class_id` bigint(20) unsigned NOT NULL,
  `theme` varchar(150) NOT NULL COMMENT 'Tema Projek Kemendikbud',
  `title` varchar(255) NOT NULL COMMENT 'Judul / Nama Projek P5',
  `description` text DEFAULT NULL COMMENT 'Deskripsi / Gambaran Umum Projek',
  `facilitator_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `p5_projects_academic_year_id_foreign` (`academic_year_id`),
  KEY `p5_projects_class_id_foreign` (`class_id`),
  KEY `p5_projects_facilitator_id_foreign` (`facilitator_id`),
  KEY `p5_projects_school_id_class_id_academic_year_id_index` (`school_id`,`class_id`,`academic_year_id`),
  CONSTRAINT `p5_projects_academic_year_id_foreign` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE,
  CONSTRAINT `p5_projects_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `p5_projects_facilitator_id_foreign` FOREIGN KEY (`facilitator_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `p5_projects_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `p5_projects`
--

LOCK TABLES `p5_projects` WRITE;
/*!40000 ALTER TABLE `p5_projects` DISABLE KEYS */;
/*!40000 ALTER TABLE `p5_projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `p5_scores`
--

DROP TABLE IF EXISTS `p5_scores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `p5_scores` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `p5_project_target_id` bigint(20) unsigned NOT NULL,
  `student_id` bigint(20) unsigned NOT NULL,
  `predicate` enum('MB','SB','BSH','SAB') DEFAULT NULL COMMENT 'MB=Mulai Berkembang, SB=Sedang Berkembang, BSH=Berkembang Sesuai Harapan, SAB=Sangat Berkembang',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `p5_scores_target_student_unique` (`p5_project_target_id`,`student_id`),
  KEY `p5_scores_student_id_foreign` (`student_id`),
  CONSTRAINT `p5_scores_p5_project_target_id_foreign` FOREIGN KEY (`p5_project_target_id`) REFERENCES `p5_project_targets` (`id`) ON DELETE CASCADE,
  CONSTRAINT `p5_scores_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `p5_scores`
--

LOCK TABLES `p5_scores` WRITE;
/*!40000 ALTER TABLE `p5_scores` DISABLE KEYS */;
/*!40000 ALTER TABLE `p5_scores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `p5_student_notes`
--

DROP TABLE IF EXISTS `p5_student_notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `p5_student_notes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `p5_project_id` bigint(20) unsigned NOT NULL,
  `student_id` bigint(20) unsigned NOT NULL,
  `process_notes` text DEFAULT NULL COMMENT 'Catatan deskripsi perkembangan proses projek',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `p5_notes_project_student_unique` (`p5_project_id`,`student_id`),
  KEY `p5_student_notes_student_id_foreign` (`student_id`),
  CONSTRAINT `p5_student_notes_p5_project_id_foreign` FOREIGN KEY (`p5_project_id`) REFERENCES `p5_projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `p5_student_notes_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `p5_student_notes`
--

LOCK TABLES `p5_student_notes` WRITE;
/*!40000 ALTER TABLE `p5_student_notes` DISABLE KEYS */;
/*!40000 ALTER TABLE `p5_student_notes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `platform_settings`
--

DROP TABLE IF EXISTS `platform_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `platform_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `platform_settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `platform_settings`
--

LOCK TABLES `platform_settings` WRITE;
/*!40000 ALTER TABLE `platform_settings` DISABLE KEYS */;
/*!40000 ALTER TABLE `platform_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `report_cards`
--

DROP TABLE IF EXISTS `report_cards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `report_cards` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint(20) unsigned DEFAULT NULL,
  `student_id` bigint(20) unsigned NOT NULL,
  `academic_year_id` bigint(20) unsigned NOT NULL,
  `class_id` bigint(20) unsigned NOT NULL,
  `final_attendance_sick` tinyint(3) unsigned NOT NULL DEFAULT 0 COMMENT 'Total hari sakit',
  `final_attendance_permission` tinyint(3) unsigned NOT NULL DEFAULT 0 COMMENT 'Total hari izin',
  `final_attendance_alpha` tinyint(3) unsigned NOT NULL DEFAULT 0 COMMENT 'Total hari alpha',
  `notes_homeroom` text DEFAULT NULL COMMENT 'Catatan wali kelas',
  `promotion_status` varchar(50) DEFAULT 'auto' COMMENT 'Status kenaikan: auto, naik, tinggal, lulus, tidak_lulus, custom',
  `promotion_target_class` varchar(100) DEFAULT NULL,
  `promotion_notes` text DEFAULT NULL,
  `extracurriculars` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`extracurriculars`)),
  `achievements` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`achievements`)),
  `qr_hash_token` varchar(64) NOT NULL COMMENT 'Token hash untuk verifikasi digital rapor',
  `is_locked` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Rapor sudah dikunci/tidak',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `report_cards_qr_hash_token_unique` (`qr_hash_token`),
  KEY `report_cards_class_id_foreign` (`class_id`),
  KEY `report_cards_student_id_index` (`student_id`),
  KEY `report_cards_academic_year_id_class_id_index` (`academic_year_id`,`class_id`),
  KEY `report_cards_qr_hash_token_index` (`qr_hash_token`),
  KEY `report_cards_school_id_foreign` (`school_id`),
  CONSTRAINT `report_cards_academic_year_id_foreign` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`),
  CONSTRAINT `report_cards_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`),
  CONSTRAINT `report_cards_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE,
  CONSTRAINT `report_cards_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `report_cards`
--

LOCK TABLES `report_cards` WRITE;
/*!40000 ALTER TABLE `report_cards` DISABLE KEYS */;
INSERT INTO `report_cards` VALUES (1,1,1,1,1,8,4,1,'Perlu bimbingan lebih lanjut di rumah untuk mata pelajaran tertentu.','auto',NULL,NULL,NULL,NULL,'177c856f3977ea09dbae1fc40c314bbb95ec64e5',1,'2026-10-16 09:35:06','2026-10-16 09:35:06',NULL),(2,1,8,1,1,0,0,0,'Potensi akademik baik, tingkatkan fokus saat mengikuti pembelajaran.','auto',NULL,NULL,NULL,NULL,'5c6573b069601237144480a211d15ec9a6fea95b',0,'2026-10-16 09:35:06','2026-10-16 09:35:06',NULL),(3,1,2,1,2,2,0,0,'Terus tingkatkan semangat belajar dan jangan mudah menyerah.','auto',NULL,NULL,NULL,NULL,'38139c76f3dcaf38b4e566862bfcba88607b8779',1,'2026-10-16 09:35:06','2026-10-16 09:35:06',NULL),(4,1,9,1,2,0,4,0,'Perlu bimbingan lebih lanjut di rumah untuk mata pelajaran tertentu.','auto',NULL,NULL,NULL,NULL,'1be27fdafd90c461858ac88ad51af1e5968c5886',1,'2026-10-16 09:35:06','2026-10-16 09:35:06',NULL),(5,1,3,1,3,3,1,3,'Terus tingkatkan semangat belajar dan jangan mudah menyerah.','auto',NULL,NULL,NULL,NULL,'b2c37fe9ccb16edc1010b6a8d0f03f3fccd1748a',1,'2026-10-16 09:35:06','2026-10-16 09:35:06',NULL),(6,1,10,1,3,4,2,3,'Terus tingkatkan semangat belajar dan jangan mudah menyerah.','auto',NULL,NULL,NULL,NULL,'a15921b820e958fa15e7629c53863bc929abe7a5',1,'2026-10-16 09:35:06','2026-10-16 09:35:06',NULL),(7,1,4,1,4,2,0,3,'Potensi akademik baik, tingkatkan fokus saat mengikuti pembelajaran.','auto',NULL,NULL,NULL,NULL,'3b59bb0cefb4e0f786c48b70a0c40c05323e2d4e',0,'2026-10-16 09:35:06','2026-10-16 09:35:06',NULL),(8,1,5,1,5,6,3,0,'Sudah menunjukkan perkembangan yang cukup baik, pertahankan!','auto',NULL,NULL,NULL,NULL,'7f68d78d0f7bdf8adf570fd98d48cdbf86340130',1,'2026-10-16 09:35:06','2026-10-16 09:35:06',NULL),(9,1,6,1,6,8,5,2,'Aktif dalam kegiatan kelas namun perlu lebih disiplin waktu.','auto',NULL,NULL,NULL,NULL,'0aa4d391ca5339a8458bd77e9385307f0cab4e47',0,'2026-10-16 09:35:06','2026-10-16 09:35:06',NULL),(10,1,7,1,7,0,2,1,'Sudah menunjukkan perkembangan yang cukup baik, pertahankan!','auto',NULL,NULL,NULL,NULL,'dc3df0243feb659ad59ecbeb9cd1fa72006d1d1e',1,'2026-10-16 09:35:06','2026-10-16 09:35:06',NULL);
/*!40000 ALTER TABLE `report_cards` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `schools`
--

DROP TABLE IF EXISTS `schools`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `schools` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(50) NOT NULL COMMENT 'Slug / kode unik lembaga',
  `npsn` varchar(20) DEFAULT NULL,
  `level` enum('SD','SMP','SMA','SMK','Madrasah','Lainnya') NOT NULL DEFAULT 'SMA',
  `address` text DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `letterhead` varchar(255) DEFAULT NULL COMMENT 'Kop surat lembaga',
  `principal_name` varchar(255) DEFAULT NULL,
  `principal_nip` varchar(50) DEFAULT NULL,
  `principal_signature` varchar(255) DEFAULT NULL COMMENT 'Scan tanda tangan dan stempel digital kepala sekolah',
  `graduation_date` date DEFAULT NULL COMMENT 'Tanggal resmi penetapan kelulusan',
  `skl_letter_number_format` varchar(150) DEFAULT NULL COMMENT 'Format penomoran surat SKL',
  `status` enum('active','inactive','trial') NOT NULL DEFAULT 'active',
  `subscription_expires_at` date DEFAULT NULL COMMENT 'Tanggal berakhir lisensi / masa aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `schools_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `schools`
--

LOCK TABLES `schools` WRITE;
/*!40000 ALTER TABLE `schools` DISABLE KEYS */;
INSERT INTO `schools` VALUES (1,'SMKS AL-FATA','Teknik_Komputer_Jaringan','69769391','SMK','Jl. Pesantren No.03 Billapora Rebba','021-12345678','smkalfata03@gmail.com','https://smkn1demo.sch.id','schools/logos/dxLB1HPyQPOcFQdEIGRi6coMmC5jQP7tSvj8CMvU.png',NULL,'SAMSUL ARIFIN','-',NULL,'2026-06-15','421.5/{NO}/{SCHOOL_CODE}/SKL/{YEAR}','active',NULL,'2026-10-16 09:34:51','2026-10-17 07:09:55',NULL);
/*!40000 ALTER TABLE `schools` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `skl_records`
--

DROP TABLE IF EXISTS `skl_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `skl_records` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint(20) unsigned NOT NULL,
  `student_id` bigint(20) unsigned NOT NULL,
  `academic_year_id` bigint(20) unsigned NOT NULL,
  `letter_number` varchar(100) NOT NULL COMMENT 'Nomor surat dinas SKL',
  `status` enum('LULUS','TIDAK LULUS') NOT NULL DEFAULT 'LULUS',
  `average_score` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'Rata-rata nilai rapor',
  `exam_score` decimal(5,2) DEFAULT NULL COMMENT 'Nilai ujian sekolah (jika ada)',
  `notes` text DEFAULT NULL,
  `qr_hash_token` varchar(64) NOT NULL COMMENT 'Token verifikasi keaslian SKL',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `skl_student_year_unique` (`school_id`,`student_id`,`academic_year_id`),
  UNIQUE KEY `skl_records_qr_hash_token_unique` (`qr_hash_token`),
  KEY `skl_records_student_id_foreign` (`student_id`),
  KEY `skl_records_academic_year_id_foreign` (`academic_year_id`),
  CONSTRAINT `skl_records_academic_year_id_foreign` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE,
  CONSTRAINT `skl_records_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE,
  CONSTRAINT `skl_records_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `skl_records`
--

LOCK TABLES `skl_records` WRITE;
/*!40000 ALTER TABLE `skl_records` DISABLE KEYS */;
INSERT INTO `skl_records` VALUES (1,1,1,1,'421.5/001/ALFATA/SKL/2026','LULUS',88.75,NULL,'Lulus dengan predikat Sangat Memuaskan','de10e2fbf4a301f9a65a9577ce36b021f6049db1','2026-10-17 05:18:04','2026-10-17 05:18:04');
/*!40000 ALTER TABLE `skl_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `student_scores`
--

DROP TABLE IF EXISTS `student_scores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `student_scores` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `assessment_id` bigint(20) unsigned NOT NULL,
  `student_id` bigint(20) unsigned NOT NULL,
  `score` decimal(5,2) DEFAULT NULL COMMENT 'Nilai 0-100',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `student_scores_assessment_id_student_id_unique` (`assessment_id`,`student_id`),
  KEY `student_scores_assessment_id_index` (`assessment_id`),
  KEY `student_scores_student_id_index` (`student_id`),
  CONSTRAINT `student_scores_assessment_id_foreign` FOREIGN KEY (`assessment_id`) REFERENCES `assessments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `student_scores_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=601 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_scores`
--

LOCK TABLES `student_scores` WRITE;
/*!40000 ALTER TABLE `student_scores` DISABLE KEYS */;
INSERT INTO `student_scores` VALUES (1,1,1,87.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(2,2,1,72.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(3,3,1,90.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(4,4,1,75.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(5,5,1,72.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(6,6,1,58.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(7,7,1,87.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(8,8,1,87.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(9,9,1,75.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(10,10,1,52.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(11,11,1,65.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(12,12,1,61.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(13,13,1,58.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(14,14,1,82.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(15,15,1,68.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(16,16,1,65.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(17,17,1,95.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(18,18,1,87.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(19,19,1,70.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(20,20,1,70.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(21,21,1,68.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(22,22,1,58.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(23,23,1,90.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(24,24,1,85.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(25,25,1,58.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(26,26,1,92.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(27,27,1,92.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(28,28,1,65.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(29,29,1,80.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(30,30,1,100.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(31,31,1,72.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(32,32,1,70.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(33,33,1,92.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(34,34,1,68.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(35,35,1,72.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(36,36,1,61.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(37,37,1,58.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(38,38,1,90.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(39,39,1,72.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(40,40,1,87.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(41,41,1,92.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(42,42,1,65.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(43,43,1,82.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(44,44,1,92.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(45,45,1,68.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(46,46,1,98.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(47,47,1,68.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(48,48,1,58.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(49,49,1,85.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(50,50,1,58.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(51,51,1,52.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(52,52,1,45.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(53,53,1,87.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(54,54,1,82.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(55,55,1,98.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(56,56,1,82.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(57,57,1,68.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(58,58,1,65.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(59,59,1,52.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(60,60,1,65.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(61,1,2,45.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(62,2,2,82.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(63,3,2,72.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(64,4,2,85.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(65,5,2,45.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(66,6,2,65.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(67,7,2,90.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(68,8,2,90.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(69,9,2,70.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(70,10,2,85.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(71,11,2,75.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(72,12,2,45.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(73,13,2,90.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(74,14,2,95.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(75,15,2,77.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(76,16,2,61.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(77,17,2,100.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(78,18,2,45.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(79,19,2,82.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(80,20,2,58.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(81,21,2,82.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(82,22,2,65.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(83,23,2,72.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(84,24,2,82.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(85,25,2,61.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(86,26,2,92.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(87,27,2,90.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(88,28,2,87.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(89,29,2,58.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(90,30,2,68.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(91,31,2,85.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(92,32,2,85.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(93,33,2,58.00,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(94,34,2,52.50,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(95,35,2,58.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(96,36,2,90.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(97,37,2,75.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(98,38,2,45.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(99,39,2,85.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(100,40,2,45.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(101,41,2,61.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(102,42,2,87.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(103,43,2,70.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(104,44,2,58.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(105,45,2,85.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(106,46,2,82.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(107,47,2,82.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(108,48,2,98.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(109,49,2,68.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(110,50,2,85.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(111,51,2,61.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(112,52,2,61.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(113,53,2,61.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(114,54,2,75.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(115,55,2,80.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(116,56,2,77.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(117,57,2,77.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(118,58,2,45.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(119,59,2,72.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(120,60,2,65.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(121,1,3,82.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(122,2,3,80.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(123,3,3,87.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(124,4,3,100.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(125,5,3,61.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(126,6,3,58.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(127,7,3,77.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(128,8,3,90.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(129,9,3,68.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(130,10,3,100.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(131,11,3,77.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(132,12,3,72.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(133,13,3,80.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(134,14,3,77.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(135,15,3,92.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(136,16,3,100.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(137,17,3,61.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(138,18,3,90.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(139,19,3,87.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(140,20,3,85.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(141,21,3,80.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(142,22,3,85.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(143,23,3,77.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(144,24,3,90.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(145,25,3,68.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(146,26,3,82.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(147,27,3,95.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(148,28,3,98.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(149,29,3,77.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(150,30,3,72.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(151,31,3,90.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(152,32,3,98.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(153,33,3,98.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(154,34,3,77.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(155,35,3,61.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(156,36,3,58.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(157,37,3,90.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(158,38,3,58.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(159,39,3,80.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(160,40,3,82.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(161,41,3,58.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(162,42,3,70.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(163,43,3,45.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(164,44,3,90.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(165,45,3,77.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(166,46,3,90.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(167,47,3,72.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(168,48,3,85.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(169,49,3,100.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(170,50,3,75.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(171,51,3,52.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(172,52,3,68.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(173,53,3,90.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(174,54,3,68.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(175,55,3,61.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(176,56,3,90.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(177,57,3,45.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(178,58,3,75.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(179,59,3,82.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(180,60,3,92.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(181,1,4,95.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(182,2,4,82.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(183,3,4,77.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(184,4,4,90.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(185,5,4,87.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(186,6,4,75.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(187,7,4,45.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(188,8,4,92.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(189,9,4,75.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(190,10,4,70.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(191,11,4,72.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(192,12,4,61.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(193,13,4,68.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(194,14,4,65.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(195,15,4,75.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(196,16,4,45.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(197,17,4,58.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(198,18,4,72.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(199,19,4,87.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(200,20,4,87.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(201,21,4,61.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(202,22,4,61.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(203,23,4,52.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(204,24,4,95.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(205,25,4,92.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(206,26,4,61.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(207,27,4,92.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(208,28,4,75.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(209,29,4,82.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(210,30,4,92.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(211,31,4,68.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(212,32,4,45.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(213,33,4,70.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(214,34,4,92.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(215,35,4,85.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(216,36,4,100.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(217,37,4,87.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(218,38,4,100.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(219,39,4,98.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(220,40,4,45.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(221,41,4,98.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(222,42,4,75.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(223,43,4,61.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(224,44,4,95.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(225,45,4,100.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(226,46,4,72.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(227,47,4,68.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(228,48,4,85.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(229,49,4,90.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(230,50,4,52.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(231,51,4,85.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(232,52,4,45.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(233,53,4,90.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(234,54,4,92.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(235,55,4,52.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(236,56,4,65.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(237,57,4,95.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(238,58,4,92.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(239,59,4,87.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(240,60,4,85.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(241,1,5,90.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(242,2,5,100.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(243,3,5,85.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(244,4,5,95.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(245,5,5,85.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(246,6,5,80.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(247,7,5,65.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(248,8,5,65.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(249,9,5,72.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(250,10,5,72.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(251,11,5,52.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(252,12,5,82.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(253,13,5,61.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(254,14,5,100.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(255,15,5,92.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(256,16,5,77.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(257,17,5,80.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(258,18,5,92.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(259,19,5,45.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(260,20,5,85.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(261,21,5,85.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(262,22,5,75.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(263,23,5,65.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(264,24,5,82.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(265,25,5,70.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(266,26,5,87.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(267,27,5,52.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(268,28,5,68.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(269,29,5,58.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(270,30,5,77.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(271,31,5,85.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(272,32,5,58.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(273,33,5,77.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(274,34,5,68.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(275,35,5,90.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(276,36,5,92.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(277,37,5,52.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(278,38,5,80.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(279,39,5,58.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(280,40,5,80.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(281,41,5,95.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(282,42,5,87.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(283,43,5,61.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(284,44,5,77.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(285,45,5,65.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(286,46,5,75.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(287,47,5,70.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(288,48,5,85.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(289,49,5,100.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(290,50,5,70.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(291,51,5,45.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(292,52,5,75.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(293,53,5,52.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(294,54,5,98.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(295,55,5,75.00,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(296,56,5,87.50,'2026-10-16 09:35:04','2026-10-16 09:35:04'),(297,57,5,45.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(298,58,5,45.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(299,59,5,85.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(300,60,5,90.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(301,1,6,45.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(302,2,6,92.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(303,3,6,98.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(304,4,6,80.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(305,5,6,92.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(306,6,6,82.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(307,7,6,45.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(308,8,6,52.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(309,9,6,77.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(310,10,6,92.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(311,11,6,92.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(312,12,6,98.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(313,13,6,77.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(314,14,6,75.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(315,15,6,68.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(316,16,6,72.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(317,17,6,95.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(318,18,6,100.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(319,19,6,68.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(320,20,6,82.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(321,21,6,98.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(322,22,6,100.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(323,23,6,100.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(324,24,6,70.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(325,25,6,65.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(326,26,6,52.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(327,27,6,92.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(328,28,6,100.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(329,29,6,58.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(330,30,6,85.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(331,31,6,87.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(332,32,6,58.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(333,33,6,72.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(334,34,6,87.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(335,35,6,87.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(336,36,6,85.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(337,37,6,85.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(338,38,6,80.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(339,39,6,65.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(340,40,6,85.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(341,41,6,98.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(342,42,6,70.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(343,43,6,52.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(344,44,6,98.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(345,45,6,82.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(346,46,6,100.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(347,47,6,77.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(348,48,6,45.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(349,49,6,92.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(350,50,6,92.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(351,51,6,87.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(352,52,6,85.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(353,53,6,61.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(354,54,6,58.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(355,55,6,58.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(356,56,6,92.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(357,57,6,61.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(358,58,6,80.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(359,59,6,65.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(360,60,6,70.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(361,1,7,82.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(362,2,7,72.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(363,3,7,77.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(364,4,7,45.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(365,5,7,72.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(366,6,7,52.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(367,7,7,70.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(368,8,7,75.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(369,9,7,100.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(370,10,7,61.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(371,11,7,72.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(372,12,7,92.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(373,13,7,87.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(374,14,7,68.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(375,15,7,77.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(376,16,7,90.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(377,17,7,92.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(378,18,7,80.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(379,19,7,58.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(380,20,7,58.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(381,21,7,85.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(382,22,7,92.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(383,23,7,65.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(384,24,7,58.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(385,25,7,61.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(386,26,7,100.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(387,27,7,61.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(388,28,7,90.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(389,29,7,80.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(390,30,7,65.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(391,31,7,45.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(392,32,7,70.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(393,33,7,45.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(394,34,7,58.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(395,35,7,85.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(396,36,7,68.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(397,37,7,92.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(398,38,7,82.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(399,39,7,85.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(400,40,7,95.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(401,41,7,70.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(402,42,7,61.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(403,43,7,87.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(404,44,7,85.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(405,45,7,87.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(406,46,7,72.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(407,47,7,68.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(408,48,7,85.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(409,49,7,72.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(410,50,7,68.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(411,51,7,87.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(412,52,7,100.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(413,53,7,87.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(414,54,7,85.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(415,55,7,65.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(416,56,7,82.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(417,57,7,52.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(418,58,7,58.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(419,59,7,95.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(420,60,7,65.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(421,1,8,100.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(422,2,8,61.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(423,3,8,82.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(424,4,8,82.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(425,5,8,85.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(426,6,8,85.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(427,7,8,92.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(428,8,8,98.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(429,9,8,52.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(430,10,8,65.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(431,11,8,77.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(432,12,8,52.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(433,13,8,100.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(434,14,8,92.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(435,15,8,65.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(436,16,8,72.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(437,17,8,98.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(438,18,8,92.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(439,19,8,58.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(440,20,8,65.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(441,21,8,61.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(442,22,8,95.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(443,23,8,80.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(444,24,8,98.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(445,25,8,75.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(446,26,8,95.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(447,27,8,58.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(448,28,8,52.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(449,29,8,70.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(450,30,8,98.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(451,31,8,98.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(452,32,8,65.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(453,33,8,61.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(454,34,8,52.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(455,35,8,100.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(456,36,8,92.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(457,37,8,75.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(458,38,8,92.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(459,39,8,75.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(460,40,8,45.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(461,41,8,61.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(462,42,8,95.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(463,43,8,72.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(464,44,8,61.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(465,45,8,82.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(466,46,8,90.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(467,47,8,52.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(468,48,8,61.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(469,49,8,87.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(470,50,8,82.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(471,51,8,68.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(472,52,8,52.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(473,53,8,75.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(474,54,8,68.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(475,55,8,95.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(476,56,8,95.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(477,57,8,87.50,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(478,58,8,85.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(479,59,8,95.00,'2026-10-16 09:35:05','2026-10-16 09:35:05'),(480,60,8,82.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(481,1,9,77.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(482,2,9,52.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(483,3,9,92.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(484,4,9,85.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(485,5,9,75.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(486,6,9,58.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(487,7,9,92.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(488,8,9,87.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(489,9,9,70.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(490,10,9,100.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(491,11,9,90.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(492,12,9,80.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(493,13,9,68.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(494,14,9,52.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(495,15,9,77.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(496,16,9,52.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(497,17,9,61.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(498,18,9,45.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(499,19,9,90.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(500,20,9,61.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(501,21,9,95.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(502,22,9,52.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(503,23,9,58.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(504,24,9,77.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(505,25,9,58.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(506,26,9,95.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(507,27,9,85.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(508,28,9,61.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(509,29,9,75.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(510,30,9,75.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(511,31,9,85.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(512,32,9,92.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(513,33,9,95.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(514,34,9,80.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(515,35,9,65.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(516,36,9,70.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(517,37,9,72.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(518,38,9,82.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(519,39,9,95.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(520,40,9,92.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(521,41,9,82.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(522,42,9,82.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(523,43,9,75.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(524,44,9,80.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(525,45,9,87.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(526,46,9,58.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(527,47,9,77.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(528,48,9,52.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(529,49,9,61.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(530,50,9,92.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(531,51,9,72.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(532,52,9,90.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(533,53,9,92.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(534,54,9,90.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(535,55,9,100.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(536,56,9,80.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(537,57,9,95.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(538,58,9,70.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(539,59,9,72.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(540,60,9,72.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(541,1,10,65.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(542,2,10,90.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(543,3,10,70.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(544,4,10,95.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(545,5,10,61.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(546,6,10,75.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(547,7,10,70.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(548,8,10,72.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(549,9,10,77.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(550,10,10,95.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(551,11,10,77.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(552,12,10,82.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(553,13,10,75.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(554,14,10,87.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(555,15,10,90.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(556,16,10,61.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(557,17,10,45.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(558,18,10,92.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(559,19,10,77.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(560,20,10,72.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(561,21,10,95.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(562,22,10,98.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(563,23,10,45.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(564,24,10,80.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(565,25,10,92.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(566,26,10,92.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(567,27,10,82.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(568,28,10,75.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(569,29,10,100.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(570,30,10,85.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(571,31,10,68.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(572,32,10,77.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(573,33,10,58.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(574,34,10,75.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(575,35,10,98.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(576,36,10,100.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(577,37,10,95.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(578,38,10,95.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(579,39,10,85.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(580,40,10,98.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(581,41,10,77.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(582,42,10,65.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(583,43,10,61.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(584,44,10,98.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(585,45,10,70.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(586,46,10,61.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(587,47,10,72.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(588,48,10,87.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(589,49,10,61.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(590,50,10,52.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(591,51,10,75.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(592,52,10,52.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(593,53,10,52.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(594,54,10,65.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(595,55,10,100.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(596,56,10,90.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(597,57,10,72.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(598,58,10,65.50,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(599,59,10,70.00,'2026-10-16 09:35:06','2026-10-16 09:35:06'),(600,60,10,100.00,'2026-10-16 09:35:06','2026-10-16 09:35:06');
/*!40000 ALTER TABLE `student_scores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `students` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint(20) unsigned DEFAULT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `nis` varchar(30) NOT NULL,
  `nisn` varchar(30) NOT NULL,
  `gender` enum('L','P') NOT NULL,
  `birth_date` date NOT NULL,
  `class_id` bigint(20) unsigned NOT NULL,
  `is_cleared` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Status bebas tanggungan (administrasi/perpustakaan) untuk unduh rapor/SKL',
  `clearance_notes` varchar(255) DEFAULT NULL COMMENT 'Catatan tanggungan jika belum bebas tanggungan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `students_nis_unique` (`nis`),
  UNIQUE KEY `students_nisn_unique` (`nisn`),
  KEY `students_user_id_foreign` (`user_id`),
  KEY `students_nis_index` (`nis`),
  KEY `students_nisn_index` (`nisn`),
  KEY `students_class_id_index` (`class_id`),
  KEY `students_school_id_foreign` (`school_id`),
  CONSTRAINT `students_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`),
  CONSTRAINT `students_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE,
  CONSTRAINT `students_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `students`
--

LOCK TABLES `students` WRITE;
/*!40000 ALTER TABLE `students` DISABLE KEYS */;
INSERT INTO `students` VALUES (1,1,8,'001','20260001','L','2008-03-15',1,1,NULL,'2026-10-16 09:35:03','2026-10-16 10:37:40','2026-10-16 10:37:40'),(2,1,9,'002','20260002','P','2008-07-22',2,1,NULL,'2026-10-16 09:35:03','2026-10-16 10:37:40','2026-10-16 10:37:40'),(3,1,10,'003','20260003','L','2007-11-08',3,1,NULL,'2026-10-16 09:35:03','2026-10-16 10:37:40','2026-10-16 10:37:40'),(4,1,11,'004','20260004','P','2008-01-30',4,1,NULL,'2026-10-16 09:35:03','2026-10-16 10:37:40','2026-10-16 10:37:40'),(5,1,12,'005','20260005','L','2007-09-12',5,1,NULL,'2026-10-16 09:35:03','2026-10-16 10:37:40','2026-10-16 10:37:40'),(6,1,13,'006','20260006','P','2008-05-18',6,1,NULL,'2026-10-16 09:35:03','2026-10-16 10:37:40','2026-10-16 10:37:40'),(7,1,14,'007','20260007','L','2007-12-01',7,1,NULL,'2026-10-16 09:35:03','2026-10-16 10:37:40','2026-10-16 10:37:40'),(8,1,15,'008','20260008','P','2008-04-25',1,1,NULL,'2026-10-16 09:35:03','2026-10-16 10:37:40','2026-10-16 10:37:40'),(9,1,16,'009','20260009','L','2007-08-14',2,1,NULL,'2026-10-16 09:35:03','2026-10-16 10:37:40','2026-10-16 10:37:40'),(10,1,17,'010','20260010','P','2008-06-03',3,1,NULL,'2026-10-16 09:35:03','2026-10-16 10:37:40','2026-10-16 10:37:40');
/*!40000 ALTER TABLE `students` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subjects`
--

DROP TABLE IF EXISTS `subjects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `subjects` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint(20) unsigned DEFAULT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` enum('wajib','muatan_lokal','pilihan') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subjects_code_unique` (`code`),
  KEY `subjects_code_index` (`code`),
  KEY `subjects_category_index` (`category`),
  KEY `subjects_school_id_foreign` (`school_id`),
  CONSTRAINT `subjects_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subjects`
--

LOCK TABLES `subjects` WRITE;
/*!40000 ALTER TABLE `subjects` DISABLE KEYS */;
INSERT INTO `subjects` VALUES (1,1,'MAT','Matematika','wajib','2026-10-16 09:35:02','2026-10-16 10:37:23','2026-10-16 10:37:23'),(2,1,'BIN','Bahasa Indonesia','wajib','2026-10-16 09:35:03','2026-10-16 10:37:23','2026-10-16 10:37:23'),(3,1,'BING','Bahasa Inggris','wajib','2026-10-16 09:35:03','2026-10-16 10:37:23','2026-10-16 10:37:23'),(4,1,'IPA','Ilmu Pengetahuan Alam','wajib','2026-10-16 09:35:03','2026-10-16 10:37:23','2026-10-16 10:37:23'),(5,1,'IPS','Ilmu Pengetahuan Sosial','wajib','2026-10-16 09:35:03','2026-10-16 10:37:23','2026-10-16 10:37:23'),(6,1,'PKN','PPKn','wajib','2026-10-16 09:35:03','2026-10-16 10:37:23','2026-10-16 10:37:23'),(7,1,'AGM','Agama Islam','wajib','2026-10-16 09:35:03','2026-10-16 10:37:23','2026-10-16 10:37:23'),(8,1,'PJK','PJOK','wajib','2026-10-16 09:35:03','2026-10-16 10:37:23','2026-10-16 10:37:23'),(9,1,'BSA','Bahasa Sunda','muatan_lokal','2026-10-16 09:35:03','2026-10-16 10:37:23','2026-10-16 10:37:23'),(10,1,'INFOR','Informatika','pilihan','2026-10-16 09:35:03','2026-10-16 10:37:23','2026-10-16 10:37:23'),(11,1,'EKOKON','Ekonomi Kopi','pilihan','2026-10-16 09:35:03','2026-10-16 10:37:23','2026-10-16 10:37:23');
/*!40000 ALTER TABLE `subjects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `teacher_subject_classes`
--

DROP TABLE IF EXISTS `teacher_subject_classes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `teacher_subject_classes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `teacher_id` bigint(20) unsigned NOT NULL,
  `subject_id` bigint(20) unsigned NOT NULL,
  `class_id` bigint(20) unsigned NOT NULL,
  `academic_year_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tsc_teacher_subject_unique` (`teacher_id`,`subject_id`,`class_id`,`academic_year_id`),
  KEY `teacher_subject_classes_academic_year_id_foreign` (`academic_year_id`),
  KEY `tsc_teacher_year_idx` (`teacher_id`,`academic_year_id`),
  KEY `tsc_class_year_idx` (`class_id`,`academic_year_id`),
  KEY `tsc_subject_idx` (`subject_id`),
  CONSTRAINT `teacher_subject_classes_academic_year_id_foreign` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE,
  CONSTRAINT `teacher_subject_classes_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `teacher_subject_classes_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`),
  CONSTRAINT `teacher_subject_classes_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `teacher_subject_classes`
--

LOCK TABLES `teacher_subject_classes` WRITE;
/*!40000 ALTER TABLE `teacher_subject_classes` DISABLE KEYS */;
INSERT INTO `teacher_subject_classes` VALUES (1,3,1,1,1,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(2,3,2,1,1,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(3,3,3,1,1,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(4,4,1,2,1,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(5,4,4,2,1,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(6,5,1,3,1,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(7,5,5,3,1,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(8,6,2,4,1,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(9,6,3,4,1,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(10,7,4,5,1,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(11,7,5,5,1,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(12,3,6,6,1,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(13,4,7,6,1,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(14,5,8,7,1,'2026-10-16 09:35:03','2026-10-16 09:35:03'),(15,6,9,7,1,'2026-10-16 09:35:03','2026-10-16 09:35:03');
/*!40000 ALTER TABLE `teacher_subject_classes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','school_admin','teacher','student','parent') NOT NULL,
  `signature` varchar(255) DEFAULT NULL COMMENT 'Scan tanda tangan digital transparan guru/wali kelas',
  `avatar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_school_id_foreign` (`school_id`),
  CONSTRAINT `users_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,NULL,'Super Admin','admin@sekolah.id','$2y$12$g0WWUUgHu6YUs.VuUy.uh.aVpp/kR1GnNVccI/fujyu9sbv.8ZqiC','super_admin',NULL,NULL,'2026-10-16 09:34:52','2026-10-16 09:34:52',NULL),(2,1,'Kepala Sekolah','kepsek@sekolah.id','$2y$12$McJITvJ7rNGxKftmd0aKjehJjTXUyB4ZD25qiIeht5cgSlMcWs6JG','school_admin',NULL,NULL,'2026-10-16 09:34:52','2026-10-16 09:34:52',NULL),(3,1,'Drs. Bambang Sutrisno, M.Pd.','bambang@sekolah.id','$2y$12$JkkImfwxfQKFEsK27mMYF.t/zAHl0Ddgtz6N0x6BuQN9VUYl8Mp8q','teacher',NULL,NULL,'2026-10-16 09:34:55','2026-10-17 02:51:32','2026-10-17 02:51:32'),(4,1,'Sri Wahyuni, S.Pd.','sri@sekolah.id','$2y$12$WzldmEiNHjHMvmfm7mJGBeY0ZgQhC4Jf.80twDn9dQJgqPA4H.x2G','teacher',NULL,NULL,'2026-10-16 09:34:55','2026-10-17 02:51:32','2026-10-17 02:51:32'),(5,1,'Hendra Wijaya, S.Pd.','hendra@sekolah.id','$2y$12$hSaaAbAchbtqVTita07Og.Ymb5rjZgtoRNFMpmlyZwYuktDekTeQi','teacher',NULL,NULL,'2026-10-16 09:34:55','2026-10-17 02:51:32','2026-10-17 02:51:32'),(6,1,'Ratna Sari, S.Pd.','ratna@sekolah.id','$2y$12$pHwCWDcNDV8a35rNK.Cjse0muXTt2SRz1XfyJjAiiRFyCObvTjDfW','teacher',NULL,NULL,'2026-10-16 09:34:55','2026-10-17 02:51:32','2026-10-17 02:51:32'),(7,1,'Agus Prasetyo, M.Si.','agus@sekolah.id','$2y$12$aA6yLbVlW9xgNcgs1xfEIOVxPYuty0sJWVy8i5X5o8bWG4GIi2TbG','teacher',NULL,NULL,'2026-10-16 09:34:55','2026-10-17 02:51:32','2026-10-17 02:51:32'),(8,1,'Ahmad Fauzi','ahmad.fauzi@siswa.id','$2y$12$RtxP0xendoeEvrkUU1//iu3mSSDfSD9JoovLXyVl/Dv2NpEpvYuwi','student',NULL,NULL,'2026-10-16 09:35:02','2026-10-17 02:37:00',NULL),(9,1,'Siti Nurhaliza','siti.nurhaliza@siswa.id','$2y$12$mQWScwYF9EW1dFXdQI1p5etOYRiPOgcuwz6dPSMFEc3ctfTC/7LFy','student',NULL,NULL,'2026-10-16 09:35:02','2026-10-17 02:37:00',NULL),(10,1,'Budi Santoso','budi.santoso@siswa.id','$2y$12$Zf2hXb9VLHKc4XupSlwY9evxLk9d2fv3dYqGZ5CDN/yxrRchCfhpG','student',NULL,NULL,'2026-10-16 09:35:02','2026-10-17 02:37:00',NULL),(11,1,'Dewi Lestari','dewi.lestari@siswa.id','$2y$12$Psj78m9nKnlqIbg1AylPbeeGvKxnQd3TfEAX5h1mevwYHC8l6cVZO','student',NULL,NULL,'2026-10-16 09:35:02','2026-10-17 02:37:00',NULL),(12,1,'Rizky Pratama','rizky.pratama@siswa.id','$2y$12$VyS2rlOANQ6K1yAUA5yIsuo1mFHwYcDyc/n0865j0aGhdw3GfEK4u','student',NULL,NULL,'2026-10-16 09:35:02','2026-10-17 02:37:00',NULL),(13,1,'Maya Indah','maya.indah@siswa.id','$2y$12$VJGhqrPDBZux5rZDMn/xceQmtFEDLGjsC5xl6PQLeF4PnK998fUOe','student',NULL,NULL,'2026-10-16 09:35:02','2026-10-17 02:37:00',NULL),(14,1,'Fajar Nugroho','fajar.nugroho@siswa.id','$2y$12$ROyb/bNTLvgkfIHpcn2uWOtfRIGfkZYSs2w5VfCG4I1AQySnk0oMq','student',NULL,NULL,'2026-10-16 09:35:02','2026-10-17 02:37:00',NULL),(15,1,'Putri Rahayu','putri.rahayu@siswa.id','$2y$12$ZCBmFdQh3zQOaTQ/PVonkeGCcW6RZ6Gj4I8aQijSQ07gu6F9qERCK','student',NULL,NULL,'2026-10-16 09:35:02','2026-10-17 02:37:00',NULL),(16,1,'Dimas Adi','dimas.adi@siswa.id','$2y$12$YA6kvDs7GOW5iUhKUeiJKOrju5sICtzolDcS2a.C.dIBebXDHsr3G','student',NULL,NULL,'2026-10-16 09:35:02','2026-10-17 02:37:00',NULL),(17,1,'Nadia Putri','nadia.putri@siswa.id','$2y$12$IfJMCKnh5MKZCDdqY693b.lNzoJ2kbPs7Ffi0a9UYc6o66qQayifW','student',NULL,NULL,'2026-10-16 09:35:02','2026-10-17 02:37:00',NULL),(19,1,'ayunk gharam ashin','admin@veyra.id','$2y$12$0QwKVOdGEgy634nZe6hPjuX5PDJ/QlFRwJBLUHL3vMfYmoJCoN04y','teacher',NULL,NULL,'2026-10-17 02:52:43','2026-10-17 02:52:43',NULL);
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

-- Dump completed on 2026-10-18  8:53:13
