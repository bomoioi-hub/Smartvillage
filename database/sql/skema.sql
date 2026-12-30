-- Smart Village AI. Dibuat oleh scripts/pengembang/buat-sql.sh. Struktur dua basis data beserta peran, izin, dan data acuan.
-- Memerlukan MySQL 8.0.16 ke atas. Tidak ada perintah DROP: bila tabelnya sudah ada, impor berhenti dan data lama tetap utuh.
SET NAMES utf8mb4; SET FOREIGN_KEY_CHECKS=0;
CREATE DATABASE IF NOT EXISTS `smart_village_master` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; USE `smart_village_master`;
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `audit_log` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `village_id` bigint unsigned DEFAULT NULL,
  `aksi` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `objek` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `objek_id` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `perubahan` json DEFAULT NULL,
  `ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `agen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `audit_log_village_id_created_at_index` (`village_id`,`created_at`),
  KEY `audit_log_objek_objek_id_index` (`objek`,`objek_id`),
  KEY `audit_log_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `audit_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `audit_log` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `backup` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `berkas` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pemicu` enum('manual','terjadwal','pra_restore') COLLATE utf8mb4_unicode_ci NOT NULL,
  `ukuran` bigint unsigned NOT NULL DEFAULT '0',
  `sha256` char(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('berhasil','gagal') COLLATE utf8mb4_unicode_ci NOT NULL,
  `pesan` text COLLATE utf8mb4_unicode_ci,
  `diverifikasi_pada` timestamp NULL DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `backup_berkas_unique` (`berkas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `backup` DISABLE KEYS */;
/*!40000 ALTER TABLE `backup` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `initiators` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `urutan` tinyint unsigned NOT NULL DEFAULT '1',
  `gelar_depan` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gelar_belakang` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `institusi` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keahlian` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `biografi` text COLLATE utf8mb4_unicode_ci,
  `publikasi` text COLLATE utf8mb4_unicode_ci,
  `tautan` json DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `initiators` DISABLE KEYS */;
INSERT INTO `initiators` (`id`, `urutan`, `gelar_depan`, `nama`, `gelar_belakang`, `foto`, `institusi`, `keahlian`, `biografi`, `publikasi`, `tautan`, `aktif`, `created_at`, `updated_at`) VALUES (1,1,'Dr.','Fauzan Nur Ahmadi','S.Kom., M.Cs.',NULL,'Universitas Sumatera Utara',NULL,NULL,NULL,NULL,1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),(2,2,'Prof. Dr.','Syahril Efendi','S.Si., M.I.T.',NULL,'Universitas Sumatera Utara',NULL,NULL,NULL,NULL,1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),(3,3,'Prof. Dr.','Tamrin','M.Sc.',NULL,'Universitas Sumatera Utara',NULL,NULL,NULL,NULL,1,'2026-12-30 21:02:14','2026-12-30 21:02:14');
/*!40000 ALTER TABLE `initiators` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'0001_01_01_000001_create_cache_table',1),(2,'0001_01_01_000005_create_personal_access_tokens_table',1),(3,'0001_01_01_000010_create_master_tables',1),(4,'2026_01_01_000100_create_referensi_tables',1),(5,'2026_01_01_000200_create_governance_tables',1),(6,'2026_01_01_000300_create_farming_tables',1),(7,'2026_01_01_000400_create_food_security_tables',1),(8,'2026_01_01_000500_create_food_storage_tables',1),(9,'2026_01_01_000600_create_bumdes_tables',1),(10,'2026_01_01_000700_create_pos_tables',1),(11,'2026_01_01_000800_create_posyandu_tables',1),(12,'2026_01_01_000900_create_health_tables',1),(13,'2026_01_01_001000_create_education_tables',1),(14,'2026_01_01_001100_create_mbg_tables',1),(15,'2026_01_01_001200_create_umkm_tables',1),(16,'2026_01_01_001300_create_gis_tables',1),(17,'2026_01_01_001400_create_infrastructure_tables',1),(18,'2026_01_01_001500_create_complaints_tables',1),(19,'2026_01_01_001600_create_iot_tables',1),(20,'2026_01_01_001700_create_ai_tables',1),(21,'2026_12_30_000100_create_wilayah_dan_inisiator_tables',1),(22,'2026_12_30_001900_create_kependudukan_tables',1),(23,'2026_12_30_002000_create_kualitas_tables',1),(24,'2026_12_30_002100_create_sdgs_tables',1),(25,'2026_12_30_002200_create_indeks_tables',1),(26,'2026_12_30_002300_create_peringkat_tables',1),(27,'2026_12_30_002400_create_perencanaan_tables',1),(28,'2026_12_30_002500_create_integrasi_tables',1),(29,'2026_12_31_000100_lengkapi_berita',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `modul` (
  `kunci` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `versi` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1.0.0',
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `modul` DISABLE KEYS */;
INSERT INTO `modul` (`kunci`, `nama`, `versi`, `aktif`, `created_at`, `updated_at`) VALUES ('ai','AI Analytics','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('bumdes','BUMDes','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('complaints','Smart Complaint','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('education','Smart Education','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('farming','Smart Farming','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('food-security','Ketahanan Pangan','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('food-storage','Lumbung Pangan','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('gis','Smart GIS','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('governance','Smart Governance','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('health','Smart Health','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('indeks','IDM dan Indeks Desa','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('infrastructure','Smart Infrastructure','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('integrasi','API Integration Hub','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('iot','Smart IoT','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('kependudukan','Data Penduduk','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('kualitas','Community Data Quality','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('mbg','Smart MBG','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('opensid','Integrasi OpenSID','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('perencanaan','AI Village Advisor','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('peringkat','Pemeringkatan Desa','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('pos','Smart POS','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('posyandu','Smart Posyandu','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('referensi','Data Referensi','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('sdgs','SDGs Desa','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('umkm','Smart UMKM','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),('wilayah','Master Wilayah','1.0.0',1,'2026-12-30 21:02:14','2026-12-30 21:02:14');
/*!40000 ALTER TABLE `modul` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `modul_desa` (
  `village_id` bigint unsigned NOT NULL,
  `modul_kunci` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`village_id`,`modul_kunci`),
  KEY `modul_desa_modul_kunci_foreign` (`modul_kunci`),
  CONSTRAINT `modul_desa_modul_kunci_foreign` FOREIGN KEY (`modul_kunci`) REFERENCES `modul` (`kunci`) ON DELETE CASCADE,
  CONSTRAINT `modul_desa_village_id_foreign` FOREIGN KEY (`village_id`) REFERENCES `villages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `modul_desa` DISABLE KEYS */;
/*!40000 ALTER TABLE `modul_desa` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `notifikasi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `village_id` bigint unsigned DEFAULT NULL,
  `jenis` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tingkat` enum('info','peringatan','bahaya') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'info',
  `judul` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi` text COLLATE utf8mb4_unicode_ci,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kunci` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Mencegah notifikasi ganda',
  `dibaca_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `notifikasi_user_id_kunci_unique` (`user_id`,`kunci`),
  KEY `notifikasi_village_id_foreign` (`village_id`),
  KEY `notifikasi_user_id_dibaca_pada_index` (`user_id`,`dibaca_pada`),
  CONSTRAINT `notifikasi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `notifikasi_village_id_foreign` FOREIGN KEY (`village_id`) REFERENCES `villages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `notifikasi` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifikasi` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `opensid_koneksi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `metode` enum('http','database') COLLATE utf8mb4_unicode_ci NOT NULL,
  `base_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `db_host` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `db_port` smallint unsigned DEFAULT NULL,
  `db_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `db_username` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `db_password` text COLLATE utf8mb4_unicode_ci COMMENT 'Terenkripsi dengan APP_KEY',
  `config_id` int unsigned DEFAULT NULL COMMENT 'config.id pada OpenSID, untuk basis data gabungan',
  `interval_menit` smallint unsigned NOT NULL DEFAULT '1440',
  `kebijakan_konflik` enum('opensid','tinjau') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'opensid',
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `status` enum('belum_diuji','terhubung','gagal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_diuji',
  `versi_opensid` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pesan` text COLLATE utf8mb4_unicode_ci,
  `terakhir_berhasil` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `izin_individu` tinyint(1) NOT NULL DEFAULT '0',
  `dasar_individu` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_desa` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Kode desa menurut OpenSID, untuk dicocokkan dengan kode Kemendagri',
  PRIMARY KEY (`id`),
  UNIQUE KEY `opensid_koneksi_village_id_unique` (`village_id`),
  CONSTRAINT `opensid_koneksi_village_id_foreign` FOREIGN KEY (`village_id`) REFERENCES `villages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `opensid_koneksi` DISABLE KEYS */;
/*!40000 ALTER TABLE `opensid_koneksi` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `opensid_konflik` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `entitas` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `external_id` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokal_id` bigint unsigned NOT NULL,
  `data_opensid` json NOT NULL,
  `data_lokal` json NOT NULL,
  `status` enum('terbuka','pakai_opensid','pakai_lokal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'terbuka',
  `diselesaikan_oleh` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `opensid_konflik_village_id_status_index` (`village_id`,`status`),
  CONSTRAINT `opensid_konflik_village_id_foreign` FOREIGN KEY (`village_id`) REFERENCES `villages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `opensid_konflik` DISABLE KEYS */;
/*!40000 ALTER TABLE `opensid_konflik` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `opensid_pemetaan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `entitas` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `external_id` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokal_id` bigint unsigned NOT NULL,
  `hash_sumber` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hash_lokal` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pemetaan_unik` (`village_id`,`entitas`,`external_id`),
  CONSTRAINT `opensid_pemetaan_village_id_foreign` FOREIGN KEY (`village_id`) REFERENCES `villages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `opensid_pemetaan` DISABLE KEYS */;
/*!40000 ALTER TABLE `opensid_pemetaan` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `opensid_sinkron` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `pemicu` enum('manual','terjadwal') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('berjalan','berhasil','sebagian','gagal') COLLATE utf8mb4_unicode_ci NOT NULL,
  `percobaan` tinyint unsigned NOT NULL DEFAULT '1',
  `rincian` json DEFAULT NULL,
  `pesan` text COLLATE utf8mb4_unicode_ci,
  `user_id` bigint unsigned DEFAULT NULL,
  `mulai` timestamp NOT NULL,
  `selesai` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `opensid_sinkron_village_id_mulai_index` (`village_id`,`mulai`),
  CONSTRAINT `opensid_sinkron_village_id_foreign` FOREIGN KEY (`village_id`) REFERENCES `villages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `opensid_sinkron` DISABLE KEYS */;
/*!40000 ALTER TABLE `opensid_sinkron` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `pengaturan` (
  `kunci` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `pengaturan` DISABLE KEYS */;
/*!40000 ALTER TABLE `pengaturan` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `permission_role` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`permission_id`),
  KEY `permission_role_permission_id_foreign` (`permission_id`),
  CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `permission_role` DISABLE KEYS */;
INSERT INTO `permission_role` (`permission_id`, `role_id`) VALUES (1,5),(1,6),(1,7),(1,11),(1,26),(1,27),(1,29),(1,30),(2,6),(2,7),(2,11),(2,26),(2,27),(3,6),(3,7),(3,11),(3,26),(3,27),(4,6),(4,11),(4,26),(5,5),(5,6),(5,11),(5,26),(5,29),(5,30),(6,5),(6,6),(6,11),(6,26),(6,30),(7,5),(7,6),(7,7),(7,11),(7,26),(7,27),(7,29),(7,30),(8,5),(8,6),(8,7),(8,11),(8,26),(8,27),(8,29),(8,30),(9,5),(9,6),(9,7),(9,11),(9,26),(9,27),(9,29),(9,30),(10,6),(10,7),(10,11),(10,26),(10,27),(11,6),(11,7),(11,11),(11,26),(11,27),(12,6),(12,11),(12,26),(13,5),(13,6),(13,11),(13,26),(13,29),(13,30),(14,5),(14,6),(14,11),(14,26),(14,30),(15,5),(15,6),(15,7),(15,11),(15,26),(15,27),(15,29),(15,30),(16,5),(16,6),(16,7),(16,11),(16,26),(16,27),(16,29),(16,30),(17,5),(17,6),(17,7),(17,11),(17,26),(17,27),(17,29),(17,30),(18,6),(18,7),(18,11),(18,26),(18,27),(19,6),(19,7),(19,11),(19,26),(19,27),(20,6),(20,11),(20,26),(21,5),(21,6),(21,11),(21,26),(21,29),(21,30),(22,5),(22,6),(22,11),(22,26),(22,30),(23,5),(23,6),(23,7),(23,11),(23,26),(23,27),(23,29),(23,30),(24,5),(24,6),(24,7),(24,11),(24,26),(24,27),(24,29),(24,30),(25,2),(25,3),(25,4),(25,5),(25,6),(25,7),(25,11),(25,25),(25,26),(25,28),(25,29),(25,30),(25,31),(25,32),(26,6),(26,7),(26,11),(26,26),(27,6),(27,7),(27,11),(27,26),(28,6),(28,26),(29,5),(29,6),(29,26),(29,29),(29,30),(30,5),(30,6),(30,26),(30,30),(31,5),(31,6),(31,7),(31,11),(31,26),(31,29),(31,30),(32,5),(32,6),(32,7),(32,11),(32,26),(32,29),(32,30),(33,5),(33,6),(33,7),(33,11),(33,26),(33,27),(33,29),(33,30),(33,31),(34,6),(34,7),(34,11),(34,26),(35,6),(35,7),(35,11),(35,26),(36,6),(36,26),(37,5),(37,6),(37,26),(37,29),(37,30),(38,5),(38,6),(38,26),(38,30),(39,5),(39,6),(39,7),(39,11),(39,26),(39,29),(39,30),(39,31),(40,5),(40,6),(40,7),(40,11),(40,26),(40,29),(40,30),(40,31),(41,5),(41,6),(41,7),(41,11),(41,26),(41,29),(41,30),(41,31),(42,6),(42,7),(42,11),(42,26),(43,6),(43,7),(43,11),(43,26),(44,6),(44,26),(45,5),(45,6),(45,26),(45,29),(45,30),(46,5),(46,6),(46,26),(46,30),(47,5),(47,6),(47,7),(47,11),(47,26),(47,29),(47,30),(47,31),(48,5),(48,6),(48,7),(48,11),(48,26),(48,29),(48,30),(48,31),(49,5),(49,6),(49,7),(49,11),(49,26),(49,27),(49,29),(49,30),(49,31),(50,6),(50,7),(50,11),(50,26),(50,27),(51,6),(51,7),(51,11),(51,26),(51,27),(51,29),(52,6),(52,26),(53,5),(53,6),(53,26),(53,29),(53,30),(54,5),(54,6),(54,26),(54,30),(55,5),(55,6),(55,7),(55,11),(55,26),(55,29),(55,30),(55,31),(56,5),(56,6),(56,7),(56,11),(56,26),(56,30),(56,31),(57,2),(57,3),(57,4),(57,5),(57,6),(57,9),(57,11),(57,12),(57,15),(57,16),(57,17),(57,20),(57,25),(57,26),(57,31),(57,32),(65,2),(65,3),(65,4),(65,5),(65,6),(65,9),(65,11),(65,25),(65,26),(65,28),(65,29),(65,30),(65,31),(65,32),(66,6),(66,9),(66,11),(66,26),(66,28),(67,6),(67,9),(67,11),(67,26),(67,28),(69,2),(69,3),(69,4),(69,25),(69,29),(69,30),(70,2),(70,3),(70,4),(70,25),(70,30),(71,2),(71,3),(71,4),(71,5),(71,6),(71,9),(71,11),(71,25),(71,26),(71,28),(71,29),(71,30),(71,31),(71,32),(72,2),(72,3),(72,4),(72,5),(72,6),(72,9),(72,11),(72,25),(72,26),(72,28),(72,29),(72,30),(72,31),(72,32),(73,2),(73,3),(73,4),(73,5),(73,6),(73,9),(73,11),(73,25),(73,26),(73,28),(73,29),(73,30),(73,31),(73,32),(74,6),(74,9),(74,11),(74,26),(74,28),(75,6),(75,9),(75,11),(75,26),(75,28),(77,2),(77,3),(77,4),(77,25),(77,29),(77,30),(78,2),(78,3),(78,4),(78,25),(78,30),(79,2),(79,3),(79,4),(79,5),(79,6),(79,9),(79,11),(79,25),(79,26),(79,28),(79,29),(79,30),(79,31),(79,32),(80,2),(80,3),(80,4),(80,5),(80,6),(80,9),(80,11),(80,25),(80,26),(80,28),(80,29),(80,30),(80,31),(80,32),(81,2),(81,3),(81,4),(81,5),(81,6),(81,9),(81,11),(81,25),(81,26),(81,28),(81,29),(81,30),(81,31),(81,32),(82,6),(82,9),(82,11),(82,26),(82,28),(83,6),(83,9),(83,11),(83,26),(83,28),(85,2),(85,3),(85,4),(85,25),(85,29),(85,30),(86,2),(86,3),(86,4),(86,25),(86,30),(87,2),(87,3),(87,4),(87,5),(87,6),(87,9),(87,11),(87,25),(87,26),(87,28),(87,29),(87,30),(87,31),(87,32),(88,2),(88,3),(88,4),(88,5),(88,6),(88,9),(88,11),(88,25),(88,26),(88,28),(88,29),(88,30),(88,31),(88,32),(89,2),(89,3),(89,4),(89,5),(89,6),(89,9),(89,11),(89,25),(89,26),(89,28),(89,29),(89,30),(89,31),(89,32),(90,6),(90,9),(90,11),(90,26),(90,28),(91,6),(91,9),(91,11),(91,26),(91,28),(93,2),(93,3),(93,4),(93,25),(93,29),(93,30),(94,2),(94,3),(94,4),(94,25),(94,30),(95,2),(95,3),(95,4),(95,5),(95,6),(95,9),(95,11),(95,25),(95,26),(95,28),(95,29),(95,30),(95,31),(95,32),(96,2),(96,3),(96,4),(96,5),(96,6),(96,9),(96,11),(96,25),(96,26),(96,28),(96,29),(96,30),(96,31),(96,32),(97,2),(97,3),(97,4),(97,5),(97,6),(97,9),(97,11),(97,25),(97,26),(97,28),(97,29),(97,30),(97,31),(97,32),(98,6),(98,9),(98,11),(98,26),(98,28),(99,6),(99,9),(99,11),(99,26),(99,28),(101,2),(101,3),(101,4),(101,25),(101,29),(101,30),(102,2),(102,3),(102,4),(102,25),(102,30),(103,2),(103,3),(103,4),(103,5),(103,6),(103,9),(103,11),(103,25),(103,26),(103,28),(103,29),(103,30),(103,31),(103,32),(104,2),(104,3),(104,4),(104,5),(104,6),(104,9),(104,11),(104,25),(104,26),(104,28),(104,29),(104,30),(104,31),(104,32),(105,2),(105,3),(105,4),(105,5),(105,6),(105,9),(105,11),(105,25),(105,26),(105,28),(105,29),(105,30),(105,31),(105,32),(106,6),(106,9),(106,11),(106,26),(106,28),(107,6),(107,9),(107,11),(107,26),(107,28),(109,2),(109,3),(109,4),(109,25),(109,29),(109,30),(110,2),(110,3),(110,4),(110,25),(110,30),(111,2),(111,3),(111,4),(111,5),(111,6),(111,9),(111,11),(111,25),(111,26),(111,28),(111,29),(111,30),(111,31),(111,32),(112,2),(112,3),(112,4),(112,5),(112,6),(112,9),(112,11),(112,25),(112,26),(112,28),(112,29),(112,30),(112,31),(112,32),(113,2),(113,3),(113,4),(113,5),(113,6),(113,9),(113,11),(113,25),(113,26),(113,28),(113,29),(113,30),(113,31),(113,32),(114,6),(114,9),(114,11),(114,26),(114,28),(115,6),(115,9),(115,11),(115,26),(115,28),(117,2),(117,3),(117,4),(117,25),(117,29),(117,30),(118,2),(118,3),(118,4),(118,25),(118,30),(119,2),(119,3),(119,4),(119,5),(119,6),(119,9),(119,11),(119,25),(119,26),(119,28),(119,29),(119,30),(119,31),(119,32),(120,2),(120,3),(120,4),(120,5),(120,6),(120,9),(120,11),(120,25),(120,26),(120,28),(120,29),(120,30),(120,31),(120,32),(121,2),(121,3),(121,4),(121,5),(121,6),(121,9),(121,11),(121,25),(121,26),(121,28),(121,29),(121,30),(121,31),(121,32),(122,6),(122,9),(122,11),(122,26),(122,28),(123,6),(123,9),(123,11),(123,26),(123,28),(125,2),(125,3),(125,4),(125,25),(125,29),(125,30),(126,2),(126,3),(126,4),(126,25),(126,30),(127,2),(127,3),(127,4),(127,5),(127,6),(127,9),(127,11),(127,25),(127,26),(127,28),(127,29),(127,30),(127,31),(127,32),(128,2),(128,3),(128,4),(128,5),(128,6),(128,9),(128,11),(128,25),(128,26),(128,28),(128,29),(128,30),(128,31),(128,32),(129,2),(129,3),(129,4),(129,5),(129,6),(129,9),(129,11),(129,25),(129,26),(129,28),(129,29),(129,30),(129,31),(129,32),(130,6),(130,9),(130,11),(130,26),(130,28),(131,6),(131,9),(131,11),(131,26),(131,28),(133,2),(133,3),(133,4),(133,25),(133,29),(133,30),(134,2),(134,3),(134,4),(134,25),(134,30),(135,2),(135,3),(135,4),(135,5),(135,6),(135,9),(135,11),(135,25),(135,26),(135,28),(135,29),(135,30),(135,31),(135,32),(136,2),(136,3),(136,4),(136,5),(136,6),(136,9),(136,11),(136,25),(136,26),(136,28),(136,29),(136,30),(136,31),(136,32),(137,2),(137,3),(137,4),(137,5),(137,6),(137,9),(137,11),(137,25),(137,26),(137,28),(137,29),(137,30),(137,31),(137,32),(138,6),(138,9),(138,11),(138,26),(138,28),(139,6),(139,9),(139,11),(139,26),(139,28),(141,2),(141,3),(141,4),(141,25),(141,29),(141,30),(142,2),(142,3),(142,4),(142,25),(142,30),(143,2),(143,3),(143,4),(143,5),(143,6),(143,9),(143,11),(143,25),(143,26),(143,28),(143,29),(143,30),(143,31),(143,32),(144,2),(144,3),(144,4),(144,5),(144,6),(144,9),(144,11),(144,25),(144,26),(144,28),(144,29),(144,30),(144,31),(144,32),(145,2),(145,3),(145,4),(145,5),(145,6),(145,9),(145,11),(145,25),(145,26),(145,28),(145,30),(145,31),(145,32),(149,2),(149,3),(149,4),(149,25),(150,2),(150,3),(150,4),(150,25),(151,2),(151,3),(151,4),(151,5),(151,6),(151,9),(151,11),(151,25),(151,26),(151,28),(151,30),(151,31),(151,32),(152,2),(152,3),(152,4),(152,5),(152,6),(152,9),(152,11),(152,25),(152,26),(152,28),(152,30),(152,31),(152,32),(153,2),(153,3),(153,4),(153,5),(153,6),(153,9),(153,11),(153,25),(153,26),(153,28),(153,30),(153,31),(153,32),(157,2),(157,3),(157,4),(157,25),(158,2),(158,3),(158,4),(158,25),(159,2),(159,3),(159,4),(159,5),(159,6),(159,9),(159,11),(159,25),(159,26),(159,28),(159,30),(159,31),(159,32),(160,2),(160,3),(160,4),(160,5),(160,6),(160,9),(160,11),(160,25),(160,26),(160,28),(160,30),(160,31),(160,32),(161,2),(161,3),(161,4),(161,5),(161,6),(161,9),(161,11),(161,25),(161,26),(161,28),(161,30),(161,31),(161,32),(165,2),(165,3),(165,4),(165,25),(166,2),(166,3),(166,4),(166,25),(167,2),(167,3),(167,4),(167,5),(167,6),(167,9),(167,11),(167,25),(167,26),(167,28),(167,30),(167,31),(167,32),(168,2),(168,3),(168,4),(168,5),(168,6),(168,9),(168,11),(168,25),(168,26),(168,28),(168,30),(168,31),(168,32),(169,2),(169,3),(169,4),(169,5),(169,6),(169,9),(169,11),(169,25),(169,26),(169,28),(169,30),(169,31),(169,32),(170,6),(170,9),(170,11),(170,26),(170,28),(171,6),(171,9),(171,11),(171,26),(171,28),(172,6),(172,9),(173,5),(173,6),(173,9),(173,30),(174,5),(174,6),(174,9),(174,30),(175,2),(175,3),(175,4),(175,5),(175,6),(175,9),(175,11),(175,25),(175,26),(175,28),(175,30),(175,31),(175,32),(176,2),(176,3),(176,4),(176,5),(176,6),(176,9),(176,11),(176,25),(176,26),(176,28),(176,30),(176,31),(176,32),(177,2),(177,3),(177,4),(177,5),(177,6),(177,9),(177,11),(177,25),(177,26),(177,28),(177,30),(177,31),(177,32),(178,6),(178,9),(178,11),(178,26),(178,28),(179,6),(179,9),(179,11),(179,26),(179,28),(180,6),(180,9),(181,5),(181,6),(181,9),(181,30),(182,5),(182,6),(182,9),(182,30),(183,2),(183,3),(183,4),(183,5),(183,6),(183,9),(183,11),(183,25),(183,26),(183,28),(183,30),(183,31),(183,32),(184,2),(184,3),(184,4),(184,5),(184,6),(184,9),(184,11),(184,25),(184,26),(184,28),(184,30),(184,31),(184,32),(185,2),(185,3),(185,4),(185,5),(185,6),(185,7),(185,8),(185,9),(185,10),(185,11),(185,25),(185,26),(185,31),(185,32),(186,6),(186,7),(186,11),(186,26),(187,6),(187,7),(187,11),(187,26),(188,6),(188,11),(188,26),(189,5),(189,6),(189,11),(189,26),(190,5),(190,6),(190,11),(190,26),(191,2),(191,3),(191,4),(191,5),(191,6),(191,7),(191,8),(191,9),(191,10),(191,11),(191,25),(191,26),(191,31),(191,32),(192,2),(192,3),(192,4),(192,5),(192,6),(192,7),(192,8),(192,9),(192,10),(192,11),(192,25),(192,26),(192,31),(192,32),(193,2),(193,3),(193,4),(193,5),(193,6),(193,7),(193,8),(193,9),(193,10),(193,11),(193,25),(193,26),(193,31),(193,32),(194,6),(194,7),(194,11),(194,26),(195,6),(195,7),(195,11),(195,26),(196,6),(196,11),(196,26),(197,5),(197,6),(197,11),(197,26),(198,5),(198,6),(198,11),(198,26),(199,2),(199,3),(199,4),(199,5),(199,6),(199,7),(199,8),(199,9),(199,10),(199,11),(199,25),(199,26),(199,31),(199,32),(200,2),(200,3),(200,4),(200,5),(200,6),(200,7),(200,8),(200,9),(200,10),(200,11),(200,25),(200,26),(200,31),(200,32),(201,2),(201,3),(201,4),(201,5),(201,6),(201,7),(201,8),(201,9),(201,10),(201,11),(201,25),(201,26),(201,31),(201,32),(202,6),(202,7),(202,11),(202,26),(203,6),(203,7),(203,11),(203,26),(204,6),(204,11),(204,26),(205,5),(205,6),(205,11),(205,26),(206,5),(206,6),(206,11),(206,26),(207,2),(207,3),(207,4),(207,5),(207,6),(207,7),(207,8),(207,9),(207,10),(207,11),(207,25),(207,26),(207,31),(207,32),(208,2),(208,3),(208,4),(208,5),(208,6),(208,7),(208,8),(208,9),(208,10),(208,11),(208,25),(208,26),(208,31),(208,32),(209,2),(209,3),(209,4),(209,5),(209,6),(209,7),(209,8),(209,9),(209,10),(209,11),(209,25),(209,26),(209,31),(209,32),(210,6),(210,7),(210,11),(210,26),(211,6),(211,7),(211,11),(211,26),(212,6),(212,11),(212,26),(213,5),(213,6),(213,11),(213,26),(214,5),(214,6),(214,11),(214,26),(215,2),(215,3),(215,4),(215,5),(215,6),(215,7),(215,8),(215,9),(215,10),(215,11),(215,25),(215,26),(215,31),(215,32),(216,2),(216,3),(216,4),(216,5),(216,6),(216,7),(216,8),(216,9),(216,10),(216,11),(216,25),(216,26),(216,31),(216,32),(217,2),(217,3),(217,4),(217,5),(217,6),(217,7),(217,8),(217,9),(217,10),(217,11),(217,25),(217,26),(217,31),(217,32),(218,6),(218,7),(218,11),(218,26),(219,6),(219,7),(219,11),(219,26),(220,6),(220,11),(220,26),(221,5),(221,6),(221,11),(221,26),(222,5),(222,6),(222,11),(222,26),(223,2),(223,3),(223,4),(223,5),(223,6),(223,7),(223,8),(223,9),(223,10),(223,11),(223,25),(223,26),(223,31),(223,32),(224,2),(224,3),(224,4),(224,5),(224,6),(224,7),(224,8),(224,9),(224,10),(224,11),(224,25),(224,26),(224,31),(224,32),(225,2),(225,3),(225,4),(225,5),(225,6),(225,7),(225,8),(225,9),(225,10),(225,11),(225,25),(225,26),(225,31),(225,32),(226,6),(226,7),(226,11),(226,26),(227,6),(227,7),(227,11),(227,26),(228,6),(228,11),(228,26),(229,5),(229,6),(229,11),(229,26),(230,5),(230,6),(230,11),(230,26),(231,2),(231,3),(231,4),(231,5),(231,6),(231,7),(231,8),(231,9),(231,10),(231,11),(231,25),(231,26),(231,31),(231,32),(232,2),(232,3),(232,4),(232,5),(232,6),(232,7),(232,8),(232,9),(232,10),(232,11),(232,25),(232,26),(232,31),(232,32),(233,2),(233,3),(233,4),(233,5),(233,6),(233,7),(233,8),(233,9),(233,10),(233,11),(233,25),(233,26),(233,31),(233,32),(234,6),(234,7),(234,11),(234,26),(235,6),(235,7),(235,11),(235,26),(236,6),(236,11),(236,26),(237,5),(237,6),(237,11),(237,26),(238,5),(238,6),(238,11),(238,26),(239,2),(239,3),(239,4),(239,5),(239,6),(239,7),(239,8),(239,9),(239,10),(239,11),(239,25),(239,26),(239,31),(239,32),(240,2),(240,3),(240,4),(240,5),(240,6),(240,7),(240,8),(240,9),(240,10),(240,11),(240,25),(240,26),(240,31),(240,32),(241,2),(241,3),(241,4),(241,5),(241,6),(241,7),(241,8),(241,9),(241,10),(241,11),(241,25),(241,26),(241,31),(241,32),(242,6),(242,7),(242,8),(242,11),(242,26),(243,6),(243,7),(243,8),(243,11),(243,26),(244,6),(244,8),(244,11),(244,26),(245,5),(245,6),(245,8),(245,11),(245,26),(246,5),(246,6),(246,8),(246,11),(246,26),(247,2),(247,3),(247,4),(247,5),(247,6),(247,7),(247,8),(247,9),(247,10),(247,11),(247,25),(247,26),(247,31),(247,32),(248,2),(248,3),(248,4),(248,5),(248,6),(248,7),(248,8),(248,9),(248,10),(248,11),(248,25),(248,26),(248,31),(248,32),(249,2),(249,3),(249,4),(249,5),(249,6),(249,7),(249,8),(249,9),(249,10),(249,11),(249,18),(249,19),(249,25),(249,26),(249,31),(249,32),(250,6),(250,7),(250,9),(250,10),(250,11),(250,26),(251,6),(251,7),(251,9),(251,10),(251,11),(251,26),(252,6),(252,11),(252,26),(253,5),(253,6),(253,11),(253,26),(254,5),(254,6),(254,11),(254,26),(255,2),(255,3),(255,4),(255,5),(255,6),(255,7),(255,8),(255,9),(255,10),(255,11),(255,25),(255,26),(255,31),(255,32),(256,2),(256,3),(256,4),(256,5),(256,6),(256,7),(256,8),(256,9),(256,10),(256,11),(256,25),(256,26),(256,31),(256,32),(257,2),(257,3),(257,4),(257,5),(257,6),(257,7),(257,8),(257,9),(257,10),(257,11),(257,25),(257,26),(257,31),(257,32),(258,6),(258,7),(258,10),(258,11),(258,26),(259,6),(259,7),(259,10),(259,11),(259,26),(260,6),(260,11),(260,26),(261,5),(261,6),(261,11),(261,26),(262,5),(262,6),(262,11),(262,26),(263,2),(263,3),(263,4),(263,5),(263,6),(263,7),(263,8),(263,9),(263,10),(263,11),(263,25),(263,26),(263,31),(263,32),(264,2),(264,3),(264,4),(264,5),(264,6),(264,7),(264,8),(264,9),(264,10),(264,11),(264,25),(264,26),(264,31),(264,32),(265,2),(265,3),(265,4),(265,5),(265,6),(265,7),(265,8),(265,9),(265,10),(265,11),(265,25),(265,26),(265,31),(265,32),(266,6),(266,7),(266,10),(266,11),(266,26),(267,6),(267,7),(267,10),(267,11),(267,26),(268,6),(268,11),(268,26),(269,5),(269,6),(269,11),(269,26),(270,5),(270,6),(270,11),(270,26),(271,2),(271,3),(271,4),(271,5),(271,6),(271,7),(271,8),(271,9),(271,10),(271,11),(271,25),(271,26),(271,31),(271,32),(272,2),(272,3),(272,4),(272,5),(272,6),(272,7),(272,8),(272,9),(272,10),(272,11),(272,25),(272,26),(272,31),(272,32),(273,2),(273,3),(273,4),(273,5),(273,6),(273,7),(273,8),(273,9),(273,10),(273,11),(273,25),(273,26),(273,31),(273,32),(274,6),(274,7),(274,10),(274,11),(274,26),(275,6),(275,7),(275,10),(275,11),(275,26),(276,6),(276,11),(276,26),(277,5),(277,6),(277,11),(277,26),(278,5),(278,6),(278,11),(278,26),(279,2),(279,3),(279,4),(279,5),(279,6),(279,7),(279,8),(279,9),(279,10),(279,11),(279,25),(279,26),(279,31),(279,32),(280,2),(280,3),(280,4),(280,5),(280,6),(280,7),(280,8),(280,9),(280,10),(280,11),(280,25),(280,26),(280,31),(280,32),(281,2),(281,3),(281,4),(281,5),(281,6),(281,9),(281,11),(281,15),(281,16),(281,17),(281,25),(281,26),(281,31),(281,32),(282,11),(282,16),(282,17),(283,11),(283,16),(283,17),(284,11),(284,16),(285,11),(285,16),(286,11),(286,16),(287,2),(287,3),(287,4),(287,5),(287,6),(287,9),(287,11),(287,15),(287,16),(287,17),(287,25),(287,26),(287,31),(287,32),(288,2),(288,3),(288,4),(288,5),(288,6),(288,9),(288,11),(288,15),(288,16),(288,17),(288,25),(288,26),(288,31),(288,32),(289,2),(289,3),(289,4),(289,5),(289,6),(289,9),(289,11),(289,15),(289,16),(289,17),(289,25),(289,26),(289,31),(289,32),(290,11),(290,16),(290,17),(291,11),(291,16),(291,17),(292,11),(292,16),(293,11),(293,16),(294,11),(294,16),(295,2),(295,3),(295,4),(295,5),(295,6),(295,9),(295,11),(295,15),(295,16),(295,17),(295,25),(295,26),(295,31),(295,32),(296,2),(296,3),(296,4),(296,5),(296,6),(296,9),(296,11),(296,15),(296,16),(296,17),(296,25),(296,26),(296,31),(296,32),(297,2),(297,3),(297,4),(297,5),(297,6),(297,9),(297,11),(297,15),(297,16),(297,17),(297,25),(297,26),(297,31),(297,32),(298,11),(298,16),(298,17),(299,11),(299,16),(299,17),(300,11),(300,16),(301,11),(301,16),(302,11),(302,16),(303,2),(303,3),(303,4),(303,5),(303,6),(303,9),(303,11),(303,15),(303,16),(303,17),(303,25),(303,26),(303,31),(303,32),(304,2),(304,3),(304,4),(304,5),(304,6),(304,9),(304,11),(304,15),(304,16),(304,17),(304,25),(304,26),(304,31),(304,32),(305,2),(305,3),(305,4),(305,5),(305,6),(305,9),(305,11),(305,15),(305,16),(305,17),(305,25),(305,26),(305,31),(305,32),(306,11),(306,16),(306,17),(307,11),(307,16),(307,17),(308,11),(308,16),(309,11),(309,16),(310,11),(310,16),(311,2),(311,3),(311,4),(311,5),(311,6),(311,9),(311,11),(311,15),(311,16),(311,17),(311,25),(311,26),(311,31),(311,32),(312,2),(312,3),(312,4),(312,5),(312,6),(312,9),(312,11),(312,15),(312,16),(312,17),(312,25),(312,26),(312,31),(312,32),(313,2),(313,3),(313,4),(313,5),(313,6),(313,9),(313,11),(313,15),(313,16),(313,17),(313,25),(313,26),(313,31),(313,32),(314,11),(314,16),(314,17),(315,11),(315,16),(315,17),(316,11),(316,16),(317,11),(317,16),(318,11),(318,16),(319,2),(319,3),(319,4),(319,5),(319,6),(319,9),(319,11),(319,15),(319,16),(319,17),(319,25),(319,26),(319,31),(319,32),(320,2),(320,3),(320,4),(320,5),(320,6),(320,9),(320,11),(320,15),(320,16),(320,17),(320,25),(320,26),(320,31),(320,32),(321,2),(321,3),(321,4),(321,5),(321,6),(321,9),(321,11),(321,15),(321,16),(321,17),(321,25),(321,26),(321,31),(321,32),(322,11),(322,16),(322,17),(323,11),(323,16),(323,17),(324,11),(324,16),(325,11),(325,16),(326,11),(326,16),(327,2),(327,3),(327,4),(327,5),(327,6),(327,9),(327,11),(327,15),(327,16),(327,17),(327,25),(327,26),(327,31),(327,32),(328,2),(328,3),(328,4),(328,5),(328,6),(328,9),(328,11),(328,15),(328,16),(328,17),(328,25),(328,26),(328,31),(328,32),(329,2),(329,3),(329,4),(329,5),(329,6),(329,9),(329,11),(329,15),(329,16),(329,17),(329,25),(329,26),(329,31),(329,32),(330,11),(330,16),(330,17),(331,11),(331,16),(331,17),(332,11),(332,16),(333,11),(333,16),(334,11),(334,16),(335,2),(335,3),(335,4),(335,5),(335,6),(335,9),(335,11),(335,15),(335,16),(335,17),(335,25),(335,26),(335,31),(335,32),(336,2),(336,3),(336,4),(336,5),(336,6),(336,9),(336,11),(336,15),(336,16),(336,17),(336,25),(336,26),(336,31),(336,32),(337,2),(337,3),(337,4),(337,5),(337,6),(337,9),(337,11),(337,15),(337,16),(337,17),(337,25),(337,26),(337,31),(337,32),(338,11),(338,16),(338,17),(339,11),(339,16),(339,17),(340,11),(340,16),(341,11),(341,16),(342,11),(342,16),(343,2),(343,3),(343,4),(343,5),(343,6),(343,9),(343,11),(343,15),(343,16),(343,17),(343,25),(343,26),(343,31),(343,32),(344,2),(344,3),(344,4),(344,5),(344,6),(344,9),(344,11),(344,15),(344,16),(344,17),(344,25),(344,26),(344,31),(344,32),(345,2),(345,3),(345,4),(345,5),(345,6),(345,11),(345,15),(345,16),(345,25),(345,26),(345,31),(345,32),(346,11),(346,15),(346,16),(347,11),(347,15),(347,16),(348,11),(349,11),(350,11),(351,2),(351,3),(351,4),(351,5),(351,6),(351,11),(351,15),(351,16),(351,25),(351,26),(351,31),(351,32),(352,2),(352,3),(352,4),(352,5),(352,6),(352,11),(352,15),(352,16),(352,25),(352,26),(352,31),(352,32),(353,2),(353,3),(353,4),(353,5),(353,6),(353,11),(353,15),(353,16),(353,17),(353,25),(353,26),(353,31),(353,32),(354,11),(354,15),(354,16),(355,11),(355,15),(355,16),(356,11),(357,11),(358,11),(359,2),(359,3),(359,4),(359,5),(359,6),(359,11),(359,15),(359,16),(359,25),(359,26),(359,31),(359,32),(360,2),(360,3),(360,4),(360,5),(360,6),(360,11),(360,15),(360,16),(360,25),(360,26),(360,31),(360,32),(361,2),(361,3),(361,4),(361,5),(361,6),(361,11),(361,15),(361,16),(361,25),(361,26),(361,31),(361,32),(362,11),(362,15),(362,16),(363,11),(363,15),(363,16),(364,11),(365,11),(366,11),(367,2),(367,3),(367,4),(367,5),(367,6),(367,11),(367,15),(367,16),(367,25),(367,26),(367,31),(367,32),(368,2),(368,3),(368,4),(368,5),(368,6),(368,11),(368,15),(368,16),(368,25),(368,26),(368,31),(368,32),(369,2),(369,3),(369,4),(369,5),(369,6),(369,11),(369,15),(369,16),(369,25),(369,26),(369,31),(369,32),(370,11),(370,15),(370,16),(371,11),(371,15),(371,16),(372,11),(373,11),(374,11),(375,2),(375,3),(375,4),(375,5),(375,6),(375,11),(375,15),(375,16),(375,25),(375,26),(375,31),(375,32),(376,2),(376,3),(376,4),(376,5),(376,6),(376,11),(376,15),(376,16),(376,25),(376,26),(376,31),(376,32),(377,2),(377,3),(377,4),(377,5),(377,6),(377,11),(377,12),(377,15),(377,16),(377,20),(377,25),(377,26),(377,31),(377,32),(378,11),(378,15),(379,11),(379,15),(380,15),(381,15),(382,15),(383,2),(383,3),(383,4),(383,5),(383,6),(383,11),(383,12),(383,15),(383,16),(383,20),(383,25),(383,26),(383,31),(383,32),(384,2),(384,3),(384,4),(384,5),(384,6),(384,11),(384,12),(384,15),(384,16),(384,20),(384,25),(384,26),(384,31),(384,32),(385,2),(385,3),(385,4),(385,5),(385,6),(385,11),(385,12),(385,15),(385,16),(385,20),(385,25),(385,26),(385,31),(385,32),(386,11),(386,15),(387,11),(387,15),(388,15),(389,15),(390,15),(391,2),(391,3),(391,4),(391,5),(391,6),(391,11),(391,12),(391,15),(391,16),(391,20),(391,25),(391,26),(391,31),(391,32),(392,2),(392,3),(392,4),(392,5),(392,6),(392,11),(392,12),(392,15),(392,16),(392,20),(392,25),(392,26),(392,31),(392,32),(393,2),(393,3),(393,4),(393,5),(393,6),(393,11),(393,12),(393,15),(393,16),(393,20),(393,25),(393,26),(393,31),(393,32),(394,11),(394,15),(395,11),(395,15),(396,15),(397,15),(398,15),(399,2),(399,3),(399,4),(399,5),(399,6),(399,11),(399,12),(399,15),(399,16),(399,20),(399,25),(399,26),(399,31),(399,32),(400,2),(400,3),(400,4),(400,5),(400,6),(400,11),(400,12),(400,15),(400,16),(400,20),(400,25),(400,26),(400,31),(400,32),(401,2),(401,3),(401,4),(401,5),(401,6),(401,11),(401,12),(401,15),(401,16),(401,17),(401,20),(401,25),(401,26),(401,31),(401,32),(402,11),(402,15),(403,11),(403,15),(404,15),(405,15),(406,15),(407,2),(407,3),(407,4),(407,5),(407,6),(407,11),(407,12),(407,15),(407,16),(407,20),(407,25),(407,26),(407,31),(407,32),(408,2),(408,3),(408,4),(408,5),(408,6),(408,11),(408,12),(408,15),(408,16),(408,20),(408,25),(408,26),(408,31),(408,32),(409,2),(409,3),(409,4),(409,5),(409,6),(409,11),(409,12),(409,15),(409,16),(409,20),(409,25),(409,26),(409,31),(409,32),(410,11),(410,15),(411,11),(411,15),(412,15),(413,15),(414,15),(415,2),(415,3),(415,4),(415,5),(415,6),(415,11),(415,12),(415,15),(415,16),(415,20),(415,25),(415,26),(415,31),(415,32),(416,2),(416,3),(416,4),(416,5),(416,6),(416,11),(416,12),(416,15),(416,16),(416,20),(416,25),(416,26),(416,31),(416,32),(417,2),(417,3),(417,4),(417,5),(417,6),(417,8),(417,11),(417,12),(417,13),(417,25),(417,26),(417,31),(417,32),(418,12),(418,13),(419,12),(419,13),(420,12),(421,5),(421,12),(422,5),(422,12),(423,2),(423,3),(423,4),(423,5),(423,6),(423,8),(423,11),(423,12),(423,13),(423,25),(423,26),(423,31),(423,32),(424,2),(424,3),(424,4),(424,5),(424,6),(424,8),(424,11),(424,12),(424,13),(424,25),(424,26),(424,31),(424,32),(425,2),(425,3),(425,4),(425,5),(425,6),(425,8),(425,11),(425,12),(425,13),(425,14),(425,25),(425,26),(425,31),(425,32),(426,12),(426,13),(427,12),(427,13),(428,12),(429,5),(429,12),(430,5),(430,12),(431,2),(431,3),(431,4),(431,5),(431,6),(431,8),(431,11),(431,12),(431,13),(431,25),(431,26),(431,31),(431,32),(432,2),(432,3),(432,4),(432,5),(432,6),(432,8),(432,11),(432,12),(432,13),(432,25),(432,26),(432,31),(432,32),(433,2),(433,3),(433,4),(433,5),(433,6),(433,8),(433,11),(433,12),(433,13),(433,25),(433,26),(433,31),(433,32),(434,12),(434,13),(435,12),(435,13),(436,12),(437,5),(437,12),(438,5),(438,12),(439,2),(439,3),(439,4),(439,5),(439,6),(439,8),(439,11),(439,12),(439,13),(439,25),(439,26),(439,31),(439,32),(440,2),(440,3),(440,4),(440,5),(440,6),(440,8),(440,11),(440,12),(440,13),(440,25),(440,26),(440,31),(440,32),(441,2),(441,3),(441,4),(441,5),(441,6),(441,8),(441,11),(441,12),(441,13),(441,25),(441,26),(441,31),(441,32),(442,12),(442,13),(443,12),(443,13),(444,12),(445,5),(445,12),(446,5),(446,12),(447,2),(447,3),(447,4),(447,5),(447,6),(447,8),(447,11),(447,12),(447,13),(447,25),(447,26),(447,31),(447,32),(448,2),(448,3),(448,4),(448,5),(448,6),(448,8),(448,11),(448,12),(448,13),(448,25),(448,26),(448,31),(448,32),(449,2),(449,3),(449,4),(449,5),(449,6),(449,8),(449,11),(449,12),(449,13),(449,14),(449,25),(449,26),(449,31),(449,32),(450,12),(450,13),(451,12),(451,13),(452,12),(453,5),(453,12),(454,5),(454,12),(455,2),(455,3),(455,4),(455,5),(455,6),(455,8),(455,11),(455,12),(455,13),(455,25),(455,26),(455,31),(455,32),(456,2),(456,3),(456,4),(456,5),(456,6),(456,8),(456,11),(456,12),(456,13),(456,25),(456,26),(456,31),(456,32),(457,2),(457,3),(457,4),(457,5),(457,6),(457,8),(457,11),(457,12),(457,13),(457,14),(457,25),(457,26),(457,31),(457,32),(458,12),(458,13),(458,14),(459,12),(459,13),(459,14),(460,12),(461,5),(461,12),(462,5),(462,12),(463,2),(463,3),(463,4),(463,5),(463,6),(463,8),(463,11),(463,12),(463,13),(463,25),(463,26),(463,31),(463,32),(464,2),(464,3),(464,4),(464,5),(464,6),(464,8),(464,11),(464,12),(464,13),(464,25),(464,26),(464,31),(464,32),(465,2),(465,3),(465,4),(465,5),(465,6),(465,8),(465,11),(465,12),(465,13),(465,25),(465,26),(465,31),(465,32),(466,12),(466,13),(467,12),(467,13),(468,12),(469,5),(469,12),(470,5),(470,12),(471,2),(471,3),(471,4),(471,5),(471,6),(471,8),(471,11),(471,12),(471,13),(471,25),(471,26),(471,31),(471,32),(472,2),(472,3),(472,4),(472,5),(472,6),(472,8),(472,11),(472,12),(472,13),(472,25),(472,26),(472,31),(472,32),(473,2),(473,3),(473,4),(473,5),(473,6),(473,8),(473,11),(473,12),(473,13),(473,25),(473,26),(473,31),(473,32),(474,12),(475,12),(476,12),(477,5),(477,12),(477,13),(478,5),(478,12),(479,2),(479,3),(479,4),(479,5),(479,6),(479,8),(479,11),(479,12),(479,13),(479,25),(479,26),(479,31),(479,32),(480,2),(480,3),(480,4),(480,5),(480,6),(480,8),(480,11),(480,12),(480,13),(480,25),(480,26),(480,31),(480,32),(481,2),(481,3),(481,4),(481,5),(481,6),(481,8),(481,11),(481,12),(481,13),(481,25),(481,26),(481,31),(481,32),(482,12),(482,13),(483,12),(483,13),(484,12),(485,5),(485,12),(486,5),(486,12),(487,2),(487,3),(487,4),(487,5),(487,6),(487,8),(487,11),(487,12),(487,13),(487,25),(487,26),(487,31),(487,32),(488,2),(488,3),(488,4),(488,5),(488,6),(488,8),(488,11),(488,12),(488,13),(488,25),(488,26),(488,31),(488,32),(489,2),(489,3),(489,4),(489,5),(489,6),(489,8),(489,11),(489,12),(489,13),(489,25),(489,26),(489,31),(489,32),(490,12),(490,13),(491,12),(491,13),(492,12),(493,5),(493,12),(494,5),(494,12),(495,2),(495,3),(495,4),(495,5),(495,6),(495,8),(495,11),(495,12),(495,13),(495,25),(495,26),(495,31),(495,32),(496,2),(496,3),(496,4),(496,5),(496,6),(496,8),(496,11),(496,12),(496,13),(496,25),(496,26),(496,31),(496,32),(497,2),(497,3),(497,4),(497,5),(497,6),(497,8),(497,11),(497,12),(497,13),(497,25),(497,26),(497,31),(497,32),(498,12),(498,13),(499,12),(499,13),(500,12),(501,5),(501,12),(502,5),(502,12),(503,2),(503,3),(503,4),(503,5),(503,6),(503,8),(503,11),(503,12),(503,13),(503,25),(503,26),(503,31),(503,32),(504,2),(504,3),(504,4),(504,5),(504,6),(504,8),(504,11),(504,12),(504,13),(504,25),(504,26),(504,31),(504,32),(505,2),(505,3),(505,4),(505,5),(505,6),(505,8),(505,11),(505,12),(505,13),(505,25),(505,26),(505,31),(505,32),(506,12),(506,13),(507,12),(507,13),(508,12),(509,5),(509,12),(510,5),(510,12),(511,2),(511,3),(511,4),(511,5),(511,6),(511,8),(511,11),(511,12),(511,13),(511,25),(511,26),(511,31),(511,32),(512,2),(512,3),(512,4),(512,5),(512,6),(512,8),(512,11),(512,12),(512,13),(512,25),(512,26),(512,31),(512,32),(513,2),(513,3),(513,4),(513,5),(513,6),(513,8),(513,11),(513,12),(513,13),(513,25),(513,26),(513,31),(513,32),(514,12),(514,13),(515,12),(515,13),(516,12),(517,5),(517,12),(518,5),(518,12),(519,2),(519,3),(519,4),(519,5),(519,6),(519,8),(519,11),(519,12),(519,13),(519,25),(519,26),(519,31),(519,32),(520,2),(520,3),(520,4),(520,5),(520,6),(520,8),(520,11),(520,12),(520,13),(520,25),(520,26),(520,31),(520,32),(521,2),(521,3),(521,4),(521,5),(521,6),(521,8),(521,11),(521,12),(521,13),(521,14),(521,24),(521,25),(521,26),(521,31),(521,32),(522,12),(522,13),(523,12),(523,13),(524,12),(525,5),(525,12),(525,14),(526,5),(526,12),(527,2),(527,3),(527,4),(527,5),(527,6),(527,8),(527,11),(527,12),(527,13),(527,14),(527,25),(527,26),(527,31),(527,32),(528,2),(528,3),(528,4),(528,5),(528,6),(528,8),(528,11),(528,12),(528,13),(528,14),(528,25),(528,26),(528,31),(528,32),(529,2),(529,3),(529,4),(529,5),(529,6),(529,11),(529,12),(529,13),(529,14),(529,25),(529,26),(529,31),(529,32),(530,12),(531,12),(532,12),(533,12),(534,12),(535,2),(535,3),(535,4),(535,5),(535,6),(535,11),(535,12),(535,13),(535,25),(535,26),(535,31),(535,32),(536,2),(536,3),(536,4),(536,5),(536,6),(536,11),(536,12),(536,13),(536,25),(536,26),(536,31),(536,32),(537,2),(537,3),(537,4),(537,5),(537,6),(537,11),(537,12),(537,13),(537,14),(537,25),(537,26),(537,31),(537,32),(538,12),(538,14),(539,12),(540,12),(541,12),(542,12),(543,2),(543,3),(543,4),(543,5),(543,6),(543,11),(543,12),(543,13),(543,14),(543,25),(543,26),(543,31),(543,32),(544,2),(544,3),(544,4),(544,5),(544,6),(544,11),(544,12),(544,13),(544,25),(544,26),(544,31),(544,32),(545,2),(545,3),(545,4),(545,5),(545,6),(545,11),(545,18),(545,19),(545,25),(545,26),(545,31),(545,32),(546,11),(546,18),(546,19),(547,11),(547,18),(547,19),(548,19),(549,19),(550,19),(551,2),(551,3),(551,4),(551,5),(551,6),(551,11),(551,18),(551,19),(551,25),(551,26),(551,31),(551,32),(552,2),(552,3),(552,4),(552,5),(552,6),(552,11),(552,18),(552,19),(552,25),(552,26),(552,31),(552,32),(553,11),(553,18),(553,19),(554,11),(554,18),(554,19),(555,11),(555,18),(555,19),(556,19),(557,19),(558,19),(559,11),(559,18),(559,19),(560,11),(560,18),(560,19),(561,2),(561,3),(561,4),(561,5),(561,6),(561,11),(561,18),(561,19),(561,25),(561,26),(561,31),(561,32),(562,11),(562,18),(562,19),(563,11),(563,18),(563,19),(564,19),(565,19),(566,19),(567,2),(567,3),(567,4),(567,5),(567,6),(567,11),(567,18),(567,19),(567,25),(567,26),(567,31),(567,32),(568,2),(568,3),(568,4),(568,5),(568,6),(568,11),(568,18),(568,19),(568,25),(568,26),(568,31),(568,32),(569,18),(569,19),(570,18),(570,19),(571,18),(571,19),(572,19),(573,19),(574,19),(575,18),(575,19),(576,18),(576,19),(577,18),(577,19),(578,18),(578,19),(579,18),(579,19),(580,19),(581,19),(582,19),(583,18),(583,19),(584,18),(584,19),(585,18),(585,19),(586,18),(586,19),(587,18),(587,19),(588,19),(589,19),(590,19),(591,18),(591,19),(592,18),(592,19),(593,18),(593,19),(594,18),(594,19),(595,18),(595,19),(596,19),(597,19),(598,19),(599,18),(599,19),(600,18),(600,19),(601,2),(601,3),(601,4),(601,5),(601,6),(601,11),(601,18),(601,19),(601,25),(601,26),(601,31),(601,32),(602,11),(602,18),(602,19),(603,11),(603,18),(603,19),(604,19),(605,19),(606,19),(607,2),(607,3),(607,4),(607,5),(607,6),(607,11),(607,18),(607,19),(607,25),(607,26),(607,31),(607,32),(608,2),(608,3),(608,4),(608,5),(608,6),(608,11),(608,18),(608,19),(608,25),(608,26),(608,31),(608,32),(609,18),(609,19),(610,18),(610,19),(611,18),(611,19),(612,19),(613,19),(614,19),(615,18),(615,19),(616,18),(616,19),(617,18),(617,19),(618,18),(618,19),(619,18),(619,19),(620,19),(621,19),(622,19),(623,18),(623,19),(624,18),(624,19),(625,18),(625,19),(626,18),(626,19),(627,18),(627,19),(628,19),(629,19),(630,19),(631,18),(631,19),(632,18),(632,19),(633,18),(633,19),(634,18),(634,19),(635,18),(635,19),(636,19),(637,19),(638,19),(639,18),(639,19),(640,18),(640,19),(641,2),(641,3),(641,4),(641,5),(641,6),(641,7),(641,10),(641,11),(641,20),(641,21),(641,22),(641,25),(641,26),(641,31),(641,32),(642,11),(642,22),(643,11),(643,22),(644,11),(645,11),(646,11),(647,2),(647,3),(647,4),(647,5),(647,6),(647,7),(647,10),(647,11),(647,20),(647,22),(647,25),(647,26),(647,31),(647,32),(648,2),(648,3),(648,4),(648,5),(648,6),(648,7),(648,10),(648,11),(648,20),(648,22),(648,25),(648,26),(648,31),(648,32),(649,2),(649,3),(649,4),(649,5),(649,6),(649,7),(649,10),(649,11),(649,20),(649,22),(649,25),(649,26),(649,31),(649,32),(650,11),(650,22),(651,11),(651,22),(652,11),(653,11),(654,11),(655,2),(655,3),(655,4),(655,5),(655,6),(655,7),(655,10),(655,11),(655,20),(655,22),(655,25),(655,26),(655,31),(655,32),(656,2),(656,3),(656,4),(656,5),(656,6),(656,7),(656,10),(656,11),(656,20),(656,22),(656,25),(656,26),(656,31),(656,32),(657,2),(657,3),(657,4),(657,5),(657,6),(657,7),(657,10),(657,11),(657,20),(657,22),(657,25),(657,26),(657,31),(657,32),(658,11),(658,22),(659,11),(659,22),(660,11),(661,11),(662,11),(663,2),(663,3),(663,4),(663,5),(663,6),(663,7),(663,10),(663,11),(663,20),(663,22),(663,25),(663,26),(663,31),(663,32),(664,2),(664,3),(664,4),(664,5),(664,6),(664,7),(664,10),(664,11),(664,20),(664,22),(664,25),(664,26),(664,31),(664,32),(665,2),(665,3),(665,4),(665,5),(665,6),(665,11),(665,20),(665,21),(665,25),(665,26),(665,31),(665,32),(666,20),(667,20),(668,20),(669,20),(670,20),(671,2),(671,3),(671,4),(671,5),(671,6),(671,11),(671,20),(671,25),(671,26),(671,31),(671,32),(672,2),(672,3),(672,4),(672,5),(672,6),(672,11),(672,20),(672,25),(672,26),(672,31),(672,32),(673,2),(673,3),(673,4),(673,5),(673,6),(673,11),(673,20),(673,25),(673,26),(673,31),(673,32),(674,20),(675,20),(676,20),(677,20),(678,20),(679,2),(679,3),(679,4),(679,5),(679,6),(679,11),(679,20),(679,25),(679,26),(679,31),(679,32),(680,2),(680,3),(680,4),(680,5),(680,6),(680,11),(680,20),(680,25),(680,26),(680,31),(680,32),(681,2),(681,3),(681,4),(681,5),(681,6),(681,11),(681,20),(681,25),(681,26),(681,31),(681,32),(682,20),(683,20),(684,20),(685,20),(686,20),(687,2),(687,3),(687,4),(687,5),(687,6),(687,11),(687,20),(687,25),(687,26),(687,31),(687,32),(688,2),(688,3),(688,4),(688,5),(688,6),(688,11),(688,20),(688,25),(688,26),(688,31),(688,32),(689,2),(689,3),(689,4),(689,5),(689,6),(689,11),(689,20),(689,21),(689,22),(689,25),(689,26),(689,31),(689,32),(690,20),(691,20),(692,20),(693,20),(694,20),(695,2),(695,3),(695,4),(695,5),(695,6),(695,11),(695,20),(695,25),(695,26),(695,31),(695,32),(696,2),(696,3),(696,4),(696,5),(696,6),(696,11),(696,20),(696,25),(696,26),(696,31),(696,32),(697,2),(697,3),(697,4),(697,5),(697,6),(697,11),(697,20),(697,25),(697,26),(697,31),(697,32),(698,20),(699,20),(700,20),(701,20),(702,20),(703,2),(703,3),(703,4),(703,5),(703,6),(703,11),(703,20),(703,25),(703,26),(703,31),(703,32),(704,2),(704,3),(704,4),(704,5),(704,6),(704,11),(704,20),(704,25),(704,26),(704,31),(704,32),(705,2),(705,3),(705,4),(705,5),(705,6),(705,11),(705,20),(705,25),(705,26),(705,31),(705,32),(706,20),(707,20),(708,20),(709,20),(710,20),(711,2),(711,3),(711,4),(711,5),(711,6),(711,11),(711,20),(711,25),(711,26),(711,31),(711,32),(712,2),(712,3),(712,4),(712,5),(712,6),(712,11),(712,20),(712,25),(712,26),(712,31),(712,32),(713,2),(713,3),(713,4),(713,5),(713,6),(713,11),(713,20),(713,25),(713,26),(713,31),(713,32),(719,2),(719,3),(719,4),(719,5),(719,6),(719,11),(719,25),(719,26),(719,31),(719,32),(720,2),(720,3),(720,4),(720,5),(720,6),(720,11),(720,25),(720,26),(720,31),(720,32),(721,2),(721,3),(721,4),(721,5),(721,6),(721,11),(721,20),(721,21),(721,25),(721,26),(721,31),(721,32),(722,20),(723,20),(724,20),(725,20),(726,20),(727,2),(727,3),(727,4),(727,5),(727,6),(727,11),(727,20),(727,25),(727,26),(727,31),(727,32),(728,2),(728,3),(728,4),(728,5),(728,6),(728,11),(728,20),(728,25),(728,26),(728,31),(728,32),(729,2),(729,3),(729,4),(729,5),(729,6),(729,11),(729,20),(729,21),(729,22),(729,25),(729,26),(729,31),(729,32),(730,20),(731,20),(731,21),(732,20),(733,20),(733,22),(734,20),(735,2),(735,3),(735,4),(735,5),(735,6),(735,11),(735,20),(735,21),(735,22),(735,25),(735,26),(735,31),(735,32),(736,2),(736,3),(736,4),(736,5),(736,6),(736,11),(736,20),(736,22),(736,25),(736,26),(736,31),(736,32),(737,2),(737,3),(737,4),(737,5),(737,6),(737,11),(737,20),(737,22),(737,25),(737,26),(737,31),(737,32),(738,20),(738,22),(739,20),(739,22),(740,20),(741,20),(742,20),(743,2),(743,3),(743,4),(743,5),(743,6),(743,11),(743,20),(743,22),(743,25),(743,26),(743,31),(743,32),(744,2),(744,3),(744,4),(744,5),(744,6),(744,11),(744,20),(744,22),(744,25),(744,26),(744,31),(744,32),(745,2),(745,3),(745,4),(745,5),(745,6),(745,11),(745,12),(745,23),(745,25),(745,26),(745,31),(745,32),(746,11),(746,23),(747,11),(747,23),(748,11),(749,5),(749,11),(750,5),(750,11),(751,2),(751,3),(751,4),(751,5),(751,6),(751,11),(751,12),(751,23),(751,25),(751,26),(751,31),(751,32),(752,2),(752,3),(752,4),(752,5),(752,6),(752,11),(752,12),(752,23),(752,25),(752,26),(752,31),(752,32),(753,2),(753,3),(753,4),(753,5),(753,6),(753,11),(753,12),(753,23),(753,25),(753,26),(753,31),(753,32),(754,11),(754,23),(755,11),(755,23),(756,11),(757,5),(757,11),(758,5),(758,11),(759,2),(759,3),(759,4),(759,5),(759,6),(759,11),(759,12),(759,23),(759,25),(759,26),(759,31),(759,32),(760,2),(760,3),(760,4),(760,5),(760,6),(760,11),(760,12),(760,23),(760,25),(760,26),(760,31),(760,32),(761,2),(761,3),(761,4),(761,5),(761,6),(761,11),(761,12),(761,23),(761,25),(761,26),(761,31),(761,32),(762,11),(762,23),(763,11),(763,23),(764,11),(765,5),(765,11),(766,5),(766,11),(767,2),(767,3),(767,4),(767,5),(767,6),(767,11),(767,12),(767,23),(767,25),(767,26),(767,31),(767,32),(768,2),(768,3),(768,4),(768,5),(768,6),(768,11),(768,12),(768,23),(768,25),(768,26),(768,31),(768,32),(769,2),(769,3),(769,4),(769,5),(769,6),(769,11),(769,12),(769,23),(769,25),(769,26),(769,31),(769,32),(770,11),(770,23),(771,11),(771,23),(772,11),(773,5),(773,11),(774,5),(774,11),(775,2),(775,3),(775,4),(775,5),(775,6),(775,11),(775,12),(775,23),(775,25),(775,26),(775,31),(775,32),(776,2),(776,3),(776,4),(776,5),(776,6),(776,11),(776,12),(776,23),(776,25),(776,26),(776,31),(776,32),(777,2),(777,3),(777,4),(777,5),(777,6),(777,7),(777,9),(777,11),(777,16),(777,17),(777,25),(777,26),(777,31),(777,32),(778,6),(778,7),(778,9),(778,11),(778,16),(778,26),(779,6),(779,7),(779,9),(779,11),(779,16),(779,26),(780,11),(781,11),(782,11),(783,2),(783,3),(783,4),(783,5),(783,6),(783,7),(783,9),(783,11),(783,16),(783,25),(783,26),(783,31),(783,32),(784,2),(784,3),(784,4),(784,5),(784,6),(784,7),(784,9),(784,11),(784,16),(784,25),(784,26),(784,31),(784,32),(785,2),(785,3),(785,4),(785,5),(785,6),(785,11),(785,25),(785,26),(785,31),(785,32),(793,2),(793,3),(793,4),(793,25),(793,31),(793,32),(799,2),(799,3),(799,4),(799,25),(799,31),(799,32),(800,2),(800,3),(800,4),(800,25),(800,31),(800,32),(801,2),(801,3),(801,4),(801,25),(801,31),(801,32),(807,2),(807,3),(807,4),(807,25),(807,31),(807,32),(808,2),(808,3),(808,4),(808,25),(808,31),(808,32),(809,2),(809,3),(809,4),(809,25),(809,31),(809,32),(815,2),(815,3),(815,4),(815,25),(815,31),(815,32),(816,2),(816,3),(816,4),(816,25),(816,31),(816,32),(817,2),(817,3),(817,4),(817,25),(817,31),(817,32),(823,2),(823,3),(823,4),(823,25),(823,31),(823,32),(824,2),(824,3),(824,4),(824,25),(824,31),(824,32),(825,2),(825,3),(825,4),(825,25),(825,31),(825,32),(831,2),(831,3),(831,4),(831,25),(831,31),(831,32),(832,2),(832,3),(832,4),(832,25),(832,31),(832,32),(833,2),(833,3),(833,4),(833,25),(833,31),(833,32),(839,2),(839,3),(839,4),(839,25),(839,31),(839,32),(840,2),(840,3),(840,4),(840,25),(840,31),(840,32),(841,2),(841,3),(841,4),(841,25),(841,31),(841,32),(847,2),(847,3),(847,4),(847,25),(847,31),(847,32),(848,2),(848,3),(848,4),(848,25),(848,31),(848,32),(849,2),(849,3),(849,4),(849,5),(849,6),(849,8),(849,9),(849,11),(849,25),(849,26),(849,31),(849,32),(850,6),(850,9),(850,11),(851,6),(851,9),(851,11),(852,9),(852,11),(853,5),(853,9),(853,11),(854,5),(854,9),(854,11),(855,2),(855,3),(855,4),(855,5),(855,6),(855,8),(855,9),(855,11),(855,25),(855,26),(855,31),(855,32),(856,2),(856,3),(856,4),(856,5),(856,6),(856,8),(856,9),(856,11),(856,25),(856,26),(856,31),(856,32),(857,2),(857,3),(857,4),(857,5),(857,6),(857,8),(857,9),(857,11),(857,25),(857,26),(857,31),(857,32),(858,6),(858,9),(858,11),(859,6),(859,9),(859,11),(860,9),(860,11),(861,5),(861,9),(861,11),(862,5),(862,9),(862,11),(863,2),(863,3),(863,4),(863,5),(863,6),(863,8),(863,9),(863,11),(863,25),(863,26),(863,31),(863,32),(864,2),(864,3),(864,4),(864,5),(864,6),(864,8),(864,9),(864,11),(864,25),(864,26),(864,31),(864,32),(865,2),(865,3),(865,4),(865,5),(865,6),(865,8),(865,9),(865,11),(865,25),(865,26),(865,31),(865,32),(866,6),(866,9),(866,11),(867,6),(867,9),(867,11),(868,9),(868,11),(869,5),(869,9),(869,11),(870,5),(870,9),(870,11),(871,2),(871,3),(871,4),(871,5),(871,6),(871,8),(871,9),(871,11),(871,25),(871,26),(871,31),(871,32),(872,2),(872,3),(872,4),(872,5),(872,6),(872,8),(872,9),(872,11),(872,25),(872,26),(872,31),(872,32),(873,2),(873,3),(873,4),(873,5),(873,6),(873,7),(873,10),(873,11),(873,17),(873,22),(873,23),(873,24),(873,25),(873,26),(873,31),(873,32),(874,6),(874,10),(874,11),(875,6),(875,10),(875,11),(876,6),(876,10),(876,11),(877,5),(877,6),(877,10),(877,11),(878,5),(878,6),(878,10),(878,11),(879,2),(879,3),(879,4),(879,5),(879,6),(879,7),(879,10),(879,11),(879,25),(879,26),(879,31),(879,32),(880,2),(880,3),(880,4),(880,5),(880,6),(880,7),(880,10),(880,11),(880,25),(880,26),(880,31),(880,32),(881,2),(881,3),(881,4),(881,5),(881,6),(881,7),(881,10),(881,11),(881,17),(881,22),(881,23),(881,24),(881,25),(881,26),(881,31),(881,32),(882,6),(882,10),(882,11),(882,17),(882,22),(882,23),(882,24),(883,6),(883,10),(883,11),(884,6),(884,10),(884,11),(885,5),(885,6),(885,10),(885,11),(886,5),(886,6),(886,10),(886,11),(887,2),(887,3),(887,4),(887,5),(887,6),(887,7),(887,10),(887,11),(887,25),(887,26),(887,31),(887,32),(888,2),(888,3),(888,4),(888,5),(888,6),(888,7),(888,10),(888,11),(888,25),(888,26),(888,31),(888,32),(889,2),(889,3),(889,4),(889,5),(889,6),(889,11),(889,15),(889,16),(889,25),(889,26),(889,31),(889,32),(890,11),(891,11),(892,11),(893,11),(894,11),(895,2),(895,3),(895,4),(895,5),(895,6),(895,11),(895,15),(895,16),(895,25),(895,26),(895,31),(895,32),(896,2),(896,3),(896,4),(896,5),(896,6),(896,11),(896,15),(896,16),(896,25),(896,26),(896,31),(896,32),(897,2),(897,3),(897,4),(897,5),(897,6),(897,11),(897,15),(897,16),(897,25),(897,26),(897,31),(897,32),(898,11),(899,11),(900,11),(901,11),(902,11),(903,2),(903,3),(903,4),(903,5),(903,6),(903,11),(903,15),(903,16),(903,25),(903,26),(903,31),(903,32),(904,2),(904,3),(904,4),(904,5),(904,6),(904,11),(904,15),(904,16),(904,25),(904,26),(904,31),(904,32),(905,2),(905,3),(905,4),(905,5),(905,6),(905,11),(905,15),(905,16),(905,25),(905,26),(905,31),(905,32),(906,11),(907,11),(908,11),(909,11),(910,11),(911,2),(911,3),(911,4),(911,5),(911,6),(911,11),(911,15),(911,16),(911,25),(911,26),(911,31),(911,32),(912,2),(912,3),(912,4),(912,5),(912,6),(912,11),(912,15),(912,16),(912,25),(912,26),(912,31),(912,32),(913,2),(913,3),(913,4),(913,5),(913,6),(913,11),(913,15),(913,16),(913,25),(913,26),(913,31),(913,32),(914,11),(915,11),(916,11),(917,11),(918,11),(919,2),(919,3),(919,4),(919,5),(919,6),(919,11),(919,15),(919,16),(919,25),(919,26),(919,31),(919,32),(920,2),(920,3),(920,4),(920,5),(920,6),(920,11),(920,15),(920,16),(920,25),(920,26),(920,31),(920,32),(921,2),(921,3),(921,4),(921,5),(921,6),(921,7),(921,8),(921,9),(921,10),(921,11),(921,12),(921,13),(921,15),(921,16),(921,20),(921,25),(921,26),(921,31),(921,32),(927,2),(927,3),(927,4),(927,5),(927,6),(927,7),(927,8),(927,9),(927,10),(927,11),(927,12),(927,13),(927,15),(927,16),(927,20),(927,25),(927,26),(927,31),(927,32),(928,2),(928,3),(928,4),(928,5),(928,6),(928,7),(928,8),(928,9),(928,10),(928,11),(928,12),(928,13),(928,15),(928,16),(928,20),(928,25),(928,26),(928,31),(928,32),(929,2),(929,3),(929,4),(929,5),(929,6),(929,11),(929,25),(929,26),(930,2),(930,3),(930,4),(930,11),(930,25),(930,26),(931,2),(931,3),(931,4),(931,11),(931,25),(931,26),(937,2),(937,3),(937,4),(937,5),(937,6),(937,7),(937,11),(937,25),(937,26),(937,31),(937,32),(938,2),(938,3),(938,4),(938,11),(938,25),(939,2),(939,3),(939,4),(939,6),(939,11),(939,25),(939,26),(942,32),(943,2),(943,3),(943,4),(943,25),(943,26),(943,31),(944,2),(944,3),(944,4),(944,25),(945,2),(945,3),(945,4),(945,25),(946,2),(946,3),(946,4),(946,25),(947,2),(947,3),(947,4),(947,25),(948,2),(948,3),(948,4),(948,11),(948,25),(948,26),(950,11),(956,2),(956,3),(956,4),(956,5),(956,6),(956,7),(956,11),(956,25),(956,26),(958,11),(958,26),(965,2),(965,3),(965,4),(965,5),(965,6),(965,11),(965,25),(965,26),(965,30),(965,31);
/*!40000 ALTER TABLE `permission_role` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` (`id`, `name`) VALUES (923,'ai.hasil_ai.edit'),(928,'ai.hasil_ai.ekspor'),(924,'ai.hasil_ai.hapus'),(927,'ai.hasil_ai.laporan'),(921,'ai.hasil_ai.lihat'),(926,'ai.hasil_ai.setujui'),(922,'ai.hasil_ai.tambah'),(925,'ai.hasil_ai.verifikasi'),(483,'bumdes.akun.edit'),(488,'bumdes.akun.ekspor'),(484,'bumdes.akun.hapus'),(487,'bumdes.akun.laporan'),(481,'bumdes.akun.lihat'),(486,'bumdes.akun.setujui'),(482,'bumdes.akun.tambah'),(485,'bumdes.akun.verifikasi'),(507,'bumdes.aset_bumdes.edit'),(512,'bumdes.aset_bumdes.ekspor'),(508,'bumdes.aset_bumdes.hapus'),(511,'bumdes.aset_bumdes.laporan'),(505,'bumdes.aset_bumdes.lihat'),(510,'bumdes.aset_bumdes.setujui'),(506,'bumdes.aset_bumdes.tambah'),(509,'bumdes.aset_bumdes.verifikasi'),(419,'bumdes.bumdes.edit'),(424,'bumdes.bumdes.ekspor'),(420,'bumdes.bumdes.hapus'),(423,'bumdes.bumdes.laporan'),(417,'bumdes.bumdes.lihat'),(422,'bumdes.bumdes.setujui'),(418,'bumdes.bumdes.tambah'),(421,'bumdes.bumdes.verifikasi'),(491,'bumdes.jurnal.edit'),(496,'bumdes.jurnal.ekspor'),(492,'bumdes.jurnal.hapus'),(495,'bumdes.jurnal.laporan'),(489,'bumdes.jurnal.lihat'),(494,'bumdes.jurnal.setujui'),(490,'bumdes.jurnal.tambah'),(493,'bumdes.jurnal.verifikasi'),(443,'bumdes.kategori_produk.edit'),(448,'bumdes.kategori_produk.ekspor'),(444,'bumdes.kategori_produk.hapus'),(447,'bumdes.kategori_produk.laporan'),(441,'bumdes.kategori_produk.lihat'),(446,'bumdes.kategori_produk.setujui'),(442,'bumdes.kategori_produk.tambah'),(445,'bumdes.kategori_produk.verifikasi'),(459,'bumdes.mitra_bumdes.edit'),(464,'bumdes.mitra_bumdes.ekspor'),(460,'bumdes.mitra_bumdes.hapus'),(463,'bumdes.mitra_bumdes.laporan'),(457,'bumdes.mitra_bumdes.lihat'),(462,'bumdes.mitra_bumdes.setujui'),(458,'bumdes.mitra_bumdes.tambah'),(461,'bumdes.mitra_bumdes.verifikasi'),(475,'bumdes.mutasi_produk.edit'),(480,'bumdes.mutasi_produk.ekspor'),(476,'bumdes.mutasi_produk.hapus'),(479,'bumdes.mutasi_produk.laporan'),(473,'bumdes.mutasi_produk.lihat'),(478,'bumdes.mutasi_produk.setujui'),(474,'bumdes.mutasi_produk.tambah'),(477,'bumdes.mutasi_produk.verifikasi'),(467,'bumdes.pembelian.edit'),(472,'bumdes.pembelian.ekspor'),(468,'bumdes.pembelian.hapus'),(471,'bumdes.pembelian.laporan'),(465,'bumdes.pembelian.lihat'),(470,'bumdes.pembelian.setujui'),(466,'bumdes.pembelian.tambah'),(469,'bumdes.pembelian.verifikasi'),(515,'bumdes.pemeliharaan_aset.edit'),(520,'bumdes.pemeliharaan_aset.ekspor'),(516,'bumdes.pemeliharaan_aset.hapus'),(519,'bumdes.pemeliharaan_aset.laporan'),(513,'bumdes.pemeliharaan_aset.lihat'),(518,'bumdes.pemeliharaan_aset.setujui'),(514,'bumdes.pemeliharaan_aset.tambah'),(517,'bumdes.pemeliharaan_aset.verifikasi'),(435,'bumdes.pengurus_bumdes.edit'),(440,'bumdes.pengurus_bumdes.ekspor'),(436,'bumdes.pengurus_bumdes.hapus'),(439,'bumdes.pengurus_bumdes.laporan'),(433,'bumdes.pengurus_bumdes.lihat'),(438,'bumdes.pengurus_bumdes.setujui'),(434,'bumdes.pengurus_bumdes.tambah'),(437,'bumdes.pengurus_bumdes.verifikasi'),(523,'bumdes.pesanan.edit'),(528,'bumdes.pesanan.ekspor'),(524,'bumdes.pesanan.hapus'),(527,'bumdes.pesanan.laporan'),(521,'bumdes.pesanan.lihat'),(526,'bumdes.pesanan.setujui'),(522,'bumdes.pesanan.tambah'),(525,'bumdes.pesanan.verifikasi'),(451,'bumdes.produk.edit'),(456,'bumdes.produk.ekspor'),(452,'bumdes.produk.hapus'),(455,'bumdes.produk.laporan'),(449,'bumdes.produk.lihat'),(454,'bumdes.produk.setujui'),(450,'bumdes.produk.tambah'),(453,'bumdes.produk.verifikasi'),(427,'bumdes.unit_usaha.edit'),(432,'bumdes.unit_usaha.ekspor'),(428,'bumdes.unit_usaha.hapus'),(431,'bumdes.unit_usaha.laporan'),(425,'bumdes.unit_usaha.lihat'),(430,'bumdes.unit_usaha.setujui'),(426,'bumdes.unit_usaha.tambah'),(429,'bumdes.unit_usaha.verifikasi'),(499,'bumdes.utang_piutang.edit'),(504,'bumdes.utang_piutang.ekspor'),(500,'bumdes.utang_piutang.hapus'),(503,'bumdes.utang_piutang.laporan'),(497,'bumdes.utang_piutang.lihat'),(502,'bumdes.utang_piutang.setujui'),(498,'bumdes.utang_piutang.tambah'),(501,'bumdes.utang_piutang.verifikasi'),(875,'complaints.kategori_pengaduan.edit'),(880,'complaints.kategori_pengaduan.ekspor'),(876,'complaints.kategori_pengaduan.hapus'),(879,'complaints.kategori_pengaduan.laporan'),(873,'complaints.kategori_pengaduan.lihat'),(878,'complaints.kategori_pengaduan.setujui'),(874,'complaints.kategori_pengaduan.tambah'),(877,'complaints.kategori_pengaduan.verifikasi'),(883,'complaints.pengaduan.edit'),(888,'complaints.pengaduan.ekspor'),(884,'complaints.pengaduan.hapus'),(887,'complaints.pengaduan.laporan'),(881,'complaints.pengaduan.lihat'),(886,'complaints.pengaduan.setujui'),(882,'complaints.pengaduan.tambah'),(885,'complaints.pengaduan.verifikasi'),(659,'education.jadwal_makan.edit'),(664,'education.jadwal_makan.ekspor'),(660,'education.jadwal_makan.hapus'),(663,'education.jadwal_makan.laporan'),(657,'education.jadwal_makan.lihat'),(662,'education.jadwal_makan.setujui'),(658,'education.jadwal_makan.tambah'),(661,'education.jadwal_makan.verifikasi'),(651,'education.kelas_agregat.edit'),(656,'education.kelas_agregat.ekspor'),(652,'education.kelas_agregat.hapus'),(655,'education.kelas_agregat.laporan'),(649,'education.kelas_agregat.lihat'),(654,'education.kelas_agregat.setujui'),(650,'education.kelas_agregat.tambah'),(653,'education.kelas_agregat.verifikasi'),(643,'education.sekolah.edit'),(648,'education.sekolah.ekspor'),(644,'education.sekolah.hapus'),(647,'education.sekolah.laporan'),(641,'education.sekolah.lihat'),(646,'education.sekolah.setujui'),(642,'education.sekolah.tambah'),(645,'education.sekolah.verifikasi'),(339,'farming.cuaca.edit'),(344,'farming.cuaca.ekspor'),(340,'farming.cuaca.hapus'),(343,'farming.cuaca.laporan'),(337,'farming.cuaca.lihat'),(342,'farming.cuaca.setujui'),(338,'farming.cuaca.tambah'),(341,'farming.cuaca.verifikasi'),(331,'farming.hama.edit'),(336,'farming.hama.ekspor'),(332,'farming.hama.hapus'),(335,'farming.hama.laporan'),(329,'farming.hama.lihat'),(334,'farming.hama.setujui'),(330,'farming.hama.tambah'),(333,'farming.hama.verifikasi'),(283,'farming.kelompok_tani.edit'),(288,'farming.kelompok_tani.ekspor'),(284,'farming.kelompok_tani.hapus'),(287,'farming.kelompok_tani.laporan'),(281,'farming.kelompok_tani.lihat'),(286,'farming.kelompok_tani.setujui'),(282,'farming.kelompok_tani.tambah'),(285,'farming.kelompok_tani.verifikasi'),(299,'farming.lahan.edit'),(304,'farming.lahan.ekspor'),(300,'farming.lahan.hapus'),(303,'farming.lahan.laporan'),(297,'farming.lahan.lihat'),(302,'farming.lahan.setujui'),(298,'farming.lahan.tambah'),(301,'farming.lahan.verifikasi'),(315,'farming.panen.edit'),(320,'farming.panen.ekspor'),(316,'farming.panen.hapus'),(319,'farming.panen.laporan'),(313,'farming.panen.lihat'),(318,'farming.panen.setujui'),(314,'farming.panen.tambah'),(317,'farming.panen.verifikasi'),(291,'farming.petani.edit'),(296,'farming.petani.ekspor'),(292,'farming.petani.hapus'),(295,'farming.petani.laporan'),(289,'farming.petani.lihat'),(294,'farming.petani.setujui'),(290,'farming.petani.tambah'),(293,'farming.petani.verifikasi'),(323,'farming.saprodi.edit'),(328,'farming.saprodi.ekspor'),(324,'farming.saprodi.hapus'),(327,'farming.saprodi.laporan'),(321,'farming.saprodi.lihat'),(326,'farming.saprodi.setujui'),(322,'farming.saprodi.tambah'),(325,'farming.saprodi.verifikasi'),(307,'farming.tanam.edit'),(312,'farming.tanam.ekspor'),(308,'farming.tanam.hapus'),(311,'farming.tanam.laporan'),(305,'farming.tanam.lihat'),(310,'farming.tanam.setujui'),(306,'farming.tanam.tambah'),(309,'farming.tanam.verifikasi'),(363,'food-security.distribusi_pangan.edit'),(368,'food-security.distribusi_pangan.ekspor'),(364,'food-security.distribusi_pangan.hapus'),(367,'food-security.distribusi_pangan.laporan'),(361,'food-security.distribusi_pangan.lihat'),(366,'food-security.distribusi_pangan.setujui'),(362,'food-security.distribusi_pangan.tambah'),(365,'food-security.distribusi_pangan.verifikasi'),(355,'food-security.harga_pangan.edit'),(360,'food-security.harga_pangan.ekspor'),(356,'food-security.harga_pangan.hapus'),(359,'food-security.harga_pangan.laporan'),(353,'food-security.harga_pangan.lihat'),(358,'food-security.harga_pangan.setujui'),(354,'food-security.harga_pangan.tambah'),(357,'food-security.harga_pangan.verifikasi'),(347,'food-security.kebutuhan_pangan.edit'),(352,'food-security.kebutuhan_pangan.ekspor'),(348,'food-security.kebutuhan_pangan.hapus'),(351,'food-security.kebutuhan_pangan.laporan'),(345,'food-security.kebutuhan_pangan.lihat'),(350,'food-security.kebutuhan_pangan.setujui'),(346,'food-security.kebutuhan_pangan.tambah'),(349,'food-security.kebutuhan_pangan.verifikasi'),(371,'food-security.konsumsi_pangan.edit'),(376,'food-security.konsumsi_pangan.ekspor'),(372,'food-security.konsumsi_pangan.hapus'),(375,'food-security.konsumsi_pangan.laporan'),(369,'food-security.konsumsi_pangan.lihat'),(374,'food-security.konsumsi_pangan.setujui'),(370,'food-security.konsumsi_pangan.tambah'),(373,'food-security.konsumsi_pangan.verifikasi'),(395,'food-storage.batas_stok.edit'),(400,'food-storage.batas_stok.ekspor'),(396,'food-storage.batas_stok.hapus'),(399,'food-storage.batas_stok.laporan'),(393,'food-storage.batas_stok.lihat'),(398,'food-storage.batas_stok.setujui'),(394,'food-storage.batas_stok.tambah'),(397,'food-storage.batas_stok.verifikasi'),(403,'food-storage.batch_stok.edit'),(408,'food-storage.batch_stok.ekspor'),(404,'food-storage.batch_stok.hapus'),(407,'food-storage.batch_stok.laporan'),(401,'food-storage.batch_stok.lihat'),(406,'food-storage.batch_stok.setujui'),(402,'food-storage.batch_stok.tambah'),(405,'food-storage.batch_stok.verifikasi'),(379,'food-storage.gudang.edit'),(384,'food-storage.gudang.ekspor'),(380,'food-storage.gudang.hapus'),(383,'food-storage.gudang.laporan'),(377,'food-storage.gudang.lihat'),(382,'food-storage.gudang.setujui'),(378,'food-storage.gudang.tambah'),(381,'food-storage.gudang.verifikasi'),(387,'food-storage.mitra_lumbung.edit'),(392,'food-storage.mitra_lumbung.ekspor'),(388,'food-storage.mitra_lumbung.hapus'),(391,'food-storage.mitra_lumbung.laporan'),(385,'food-storage.mitra_lumbung.lihat'),(390,'food-storage.mitra_lumbung.setujui'),(386,'food-storage.mitra_lumbung.tambah'),(389,'food-storage.mitra_lumbung.verifikasi'),(411,'food-storage.mutasi_stok.edit'),(416,'food-storage.mutasi_stok.ekspor'),(412,'food-storage.mutasi_stok.hapus'),(415,'food-storage.mutasi_stok.laporan'),(409,'food-storage.mutasi_stok.lihat'),(414,'food-storage.mutasi_stok.setujui'),(410,'food-storage.mutasi_stok.tambah'),(413,'food-storage.mutasi_stok.verifikasi'),(779,'gis.objek_peta.edit'),(784,'gis.objek_peta.ekspor'),(780,'gis.objek_peta.hapus'),(783,'gis.objek_peta.laporan'),(777,'gis.objek_peta.lihat'),(782,'gis.objek_peta.setujui'),(778,'gis.objek_peta.tambah'),(781,'gis.objek_peta.verifikasi'),(251,'governance.agenda.edit'),(256,'governance.agenda.ekspor'),(252,'governance.agenda.hapus'),(255,'governance.agenda.laporan'),(249,'governance.agenda.lihat'),(254,'governance.agenda.setujui'),(250,'governance.agenda.tambah'),(253,'governance.agenda.verifikasi'),(243,'governance.anggaran.edit'),(248,'governance.anggaran.ekspor'),(244,'governance.anggaran.hapus'),(247,'governance.anggaran.laporan'),(241,'governance.anggaran.lihat'),(246,'governance.anggaran.setujui'),(242,'governance.anggaran.tambah'),(245,'governance.anggaran.verifikasi'),(187,'governance.aparatur.edit'),(192,'governance.aparatur.ekspor'),(188,'governance.aparatur.hapus'),(191,'governance.aparatur.laporan'),(185,'governance.aparatur.lihat'),(190,'governance.aparatur.setujui'),(186,'governance.aparatur.tambah'),(189,'governance.aparatur.verifikasi'),(259,'governance.berita.edit'),(264,'governance.berita.ekspor'),(260,'governance.berita.hapus'),(263,'governance.berita.laporan'),(257,'governance.berita.lihat'),(262,'governance.berita.setujui'),(258,'governance.berita.tambah'),(261,'governance.berita.verifikasi'),(275,'governance.dokumen_publik.edit'),(280,'governance.dokumen_publik.ekspor'),(276,'governance.dokumen_publik.hapus'),(279,'governance.dokumen_publik.laporan'),(273,'governance.dokumen_publik.lihat'),(278,'governance.dokumen_publik.setujui'),(274,'governance.dokumen_publik.tambah'),(277,'governance.dokumen_publik.verifikasi'),(267,'governance.galeri.edit'),(272,'governance.galeri.ekspor'),(268,'governance.galeri.hapus'),(271,'governance.galeri.laporan'),(265,'governance.galeri.lihat'),(270,'governance.galeri.setujui'),(266,'governance.galeri.tambah'),(269,'governance.galeri.verifikasi'),(235,'governance.inventaris.edit'),(240,'governance.inventaris.ekspor'),(236,'governance.inventaris.hapus'),(239,'governance.inventaris.laporan'),(233,'governance.inventaris.lihat'),(238,'governance.inventaris.setujui'),(234,'governance.inventaris.tambah'),(237,'governance.inventaris.verifikasi'),(203,'governance.layanan_surat.edit'),(208,'governance.layanan_surat.ekspor'),(204,'governance.layanan_surat.hapus'),(207,'governance.layanan_surat.laporan'),(201,'governance.layanan_surat.lihat'),(206,'governance.layanan_surat.setujui'),(202,'governance.layanan_surat.tambah'),(205,'governance.layanan_surat.verifikasi'),(211,'governance.permohonan_surat.edit'),(216,'governance.permohonan_surat.ekspor'),(212,'governance.permohonan_surat.hapus'),(215,'governance.permohonan_surat.laporan'),(209,'governance.permohonan_surat.lihat'),(214,'governance.permohonan_surat.setujui'),(210,'governance.permohonan_surat.tambah'),(213,'governance.permohonan_surat.verifikasi'),(195,'governance.statistik_penduduk.edit'),(200,'governance.statistik_penduduk.ekspor'),(196,'governance.statistik_penduduk.hapus'),(199,'governance.statistik_penduduk.laporan'),(193,'governance.statistik_penduduk.lihat'),(198,'governance.statistik_penduduk.setujui'),(194,'governance.statistik_penduduk.tambah'),(197,'governance.statistik_penduduk.verifikasi'),(227,'governance.surat_keluar.edit'),(232,'governance.surat_keluar.ekspor'),(228,'governance.surat_keluar.hapus'),(231,'governance.surat_keluar.laporan'),(225,'governance.surat_keluar.lihat'),(230,'governance.surat_keluar.setujui'),(226,'governance.surat_keluar.tambah'),(229,'governance.surat_keluar.verifikasi'),(219,'governance.surat_masuk.edit'),(224,'governance.surat_masuk.ekspor'),(220,'governance.surat_masuk.hapus'),(223,'governance.surat_masuk.laporan'),(217,'governance.surat_masuk.lihat'),(222,'governance.surat_masuk.setujui'),(218,'governance.surat_masuk.tambah'),(221,'governance.surat_masuk.verifikasi'),(603,'health.fasilitas_kesehatan.edit'),(608,'health.fasilitas_kesehatan.ekspor'),(604,'health.fasilitas_kesehatan.hapus'),(607,'health.fasilitas_kesehatan.laporan'),(601,'health.fasilitas_kesehatan.lihat'),(606,'health.fasilitas_kesehatan.setujui'),(602,'health.fasilitas_kesehatan.tambah'),(605,'health.fasilitas_kesehatan.verifikasi'),(611,'health.ibu.edit'),(616,'health.ibu.ekspor'),(612,'health.ibu.hapus'),(615,'health.ibu.laporan'),(609,'health.ibu.lihat'),(614,'health.ibu.setujui'),(610,'health.ibu.tambah'),(613,'health.ibu.verifikasi'),(635,'health.intervensi.edit'),(640,'health.intervensi.ekspor'),(636,'health.intervensi.hapus'),(639,'health.intervensi.laporan'),(633,'health.intervensi.lihat'),(638,'health.intervensi.setujui'),(634,'health.intervensi.tambah'),(637,'health.intervensi.verifikasi'),(619,'health.pemeriksaan_ibu.edit'),(624,'health.pemeriksaan_ibu.ekspor'),(620,'health.pemeriksaan_ibu.hapus'),(623,'health.pemeriksaan_ibu.laporan'),(617,'health.pemeriksaan_ibu.lihat'),(622,'health.pemeriksaan_ibu.setujui'),(618,'health.pemeriksaan_ibu.tambah'),(621,'health.pemeriksaan_ibu.verifikasi'),(627,'health.rujukan.edit'),(632,'health.rujukan.ekspor'),(628,'health.rujukan.hapus'),(631,'health.rujukan.laporan'),(625,'health.rujukan.lihat'),(630,'health.rujukan.setujui'),(626,'health.rujukan.tambah'),(629,'health.rujukan.verifikasi'),(139,'indeks.village_index_assessments.edit'),(144,'indeks.village_index_assessments.ekspor'),(140,'indeks.village_index_assessments.hapus'),(143,'indeks.village_index_assessments.laporan'),(137,'indeks.village_index_assessments.lihat'),(142,'indeks.village_index_assessments.setujui'),(138,'indeks.village_index_assessments.tambah'),(141,'indeks.village_index_assessments.verifikasi'),(123,'indeks.village_index_dimensions.edit'),(128,'indeks.village_index_dimensions.ekspor'),(124,'indeks.village_index_dimensions.hapus'),(127,'indeks.village_index_dimensions.laporan'),(121,'indeks.village_index_dimensions.lihat'),(126,'indeks.village_index_dimensions.setujui'),(122,'indeks.village_index_dimensions.tambah'),(125,'indeks.village_index_dimensions.verifikasi'),(131,'indeks.village_index_indicators.edit'),(136,'indeks.village_index_indicators.ekspor'),(132,'indeks.village_index_indicators.hapus'),(135,'indeks.village_index_indicators.laporan'),(129,'indeks.village_index_indicators.lihat'),(134,'indeks.village_index_indicators.setujui'),(130,'indeks.village_index_indicators.tambah'),(133,'indeks.village_index_indicators.verifikasi'),(107,'indeks.village_index_types.edit'),(112,'indeks.village_index_types.ekspor'),(108,'indeks.village_index_types.hapus'),(111,'indeks.village_index_types.laporan'),(105,'indeks.village_index_types.lihat'),(110,'indeks.village_index_types.setujui'),(106,'indeks.village_index_types.tambah'),(109,'indeks.village_index_types.verifikasi'),(115,'indeks.village_index_versions.edit'),(120,'indeks.village_index_versions.ekspor'),(116,'indeks.village_index_versions.hapus'),(119,'indeks.village_index_versions.laporan'),(113,'indeks.village_index_versions.lihat'),(118,'indeks.village_index_versions.setujui'),(114,'indeks.village_index_versions.tambah'),(117,'indeks.village_index_versions.verifikasi'),(867,'infrastructure.pengawasan_proyek.edit'),(872,'infrastructure.pengawasan_proyek.ekspor'),(868,'infrastructure.pengawasan_proyek.hapus'),(871,'infrastructure.pengawasan_proyek.laporan'),(865,'infrastructure.pengawasan_proyek.lihat'),(870,'infrastructure.pengawasan_proyek.setujui'),(866,'infrastructure.pengawasan_proyek.tambah'),(869,'infrastructure.pengawasan_proyek.verifikasi'),(859,'infrastructure.progres_proyek.edit'),(864,'infrastructure.progres_proyek.ekspor'),(860,'infrastructure.progres_proyek.hapus'),(863,'infrastructure.progres_proyek.laporan'),(857,'infrastructure.progres_proyek.lihat'),(862,'infrastructure.progres_proyek.setujui'),(858,'infrastructure.progres_proyek.tambah'),(861,'infrastructure.progres_proyek.verifikasi'),(851,'infrastructure.proyek.edit'),(856,'infrastructure.proyek.ekspor'),(852,'infrastructure.proyek.hapus'),(855,'infrastructure.proyek.laporan'),(849,'infrastructure.proyek.lihat'),(854,'infrastructure.proyek.setujui'),(850,'infrastructure.proyek.tambah'),(853,'infrastructure.proyek.verifikasi'),(843,'integrasi.api_data_conflicts.edit'),(848,'integrasi.api_data_conflicts.ekspor'),(844,'integrasi.api_data_conflicts.hapus'),(847,'integrasi.api_data_conflicts.laporan'),(841,'integrasi.api_data_conflicts.lihat'),(846,'integrasi.api_data_conflicts.setujui'),(842,'integrasi.api_data_conflicts.tambah'),(845,'integrasi.api_data_conflicts.verifikasi'),(811,'integrasi.api_data_mappings.edit'),(816,'integrasi.api_data_mappings.ekspor'),(812,'integrasi.api_data_mappings.hapus'),(815,'integrasi.api_data_mappings.laporan'),(809,'integrasi.api_data_mappings.lihat'),(814,'integrasi.api_data_mappings.setujui'),(810,'integrasi.api_data_mappings.tambah'),(813,'integrasi.api_data_mappings.verifikasi'),(803,'integrasi.api_endpoints.edit'),(808,'integrasi.api_endpoints.ekspor'),(804,'integrasi.api_endpoints.hapus'),(807,'integrasi.api_endpoints.laporan'),(801,'integrasi.api_endpoints.lihat'),(806,'integrasi.api_endpoints.setujui'),(802,'integrasi.api_endpoints.tambah'),(805,'integrasi.api_endpoints.verifikasi'),(835,'integrasi.api_import_batches.edit'),(840,'integrasi.api_import_batches.ekspor'),(836,'integrasi.api_import_batches.hapus'),(839,'integrasi.api_import_batches.laporan'),(833,'integrasi.api_import_batches.lihat'),(838,'integrasi.api_import_batches.setujui'),(834,'integrasi.api_import_batches.tambah'),(837,'integrasi.api_import_batches.verifikasi'),(795,'integrasi.api_providers.edit'),(800,'integrasi.api_providers.ekspor'),(796,'integrasi.api_providers.hapus'),(799,'integrasi.api_providers.laporan'),(793,'integrasi.api_providers.lihat'),(798,'integrasi.api_providers.setujui'),(794,'integrasi.api_providers.tambah'),(797,'integrasi.api_providers.verifikasi'),(819,'integrasi.api_sync_jobs.edit'),(824,'integrasi.api_sync_jobs.ekspor'),(820,'integrasi.api_sync_jobs.hapus'),(823,'integrasi.api_sync_jobs.laporan'),(817,'integrasi.api_sync_jobs.lihat'),(822,'integrasi.api_sync_jobs.setujui'),(818,'integrasi.api_sync_jobs.tambah'),(821,'integrasi.api_sync_jobs.verifikasi'),(827,'integrasi.api_sync_logs.edit'),(832,'integrasi.api_sync_logs.ekspor'),(828,'integrasi.api_sync_logs.hapus'),(831,'integrasi.api_sync_logs.laporan'),(825,'integrasi.api_sync_logs.lihat'),(830,'integrasi.api_sync_logs.setujui'),(826,'integrasi.api_sync_logs.tambah'),(829,'integrasi.api_sync_logs.verifikasi'),(787,'integrasi.data_source_references.edit'),(792,'integrasi.data_source_references.ekspor'),(788,'integrasi.data_source_references.hapus'),(791,'integrasi.data_source_references.laporan'),(785,'integrasi.data_source_references.lihat'),(790,'integrasi.data_source_references.setujui'),(786,'integrasi.data_source_references.tambah'),(789,'integrasi.data_source_references.verifikasi'),(899,'iot.ambang_sensor.edit'),(904,'iot.ambang_sensor.ekspor'),(900,'iot.ambang_sensor.hapus'),(903,'iot.ambang_sensor.laporan'),(897,'iot.ambang_sensor.lihat'),(902,'iot.ambang_sensor.setujui'),(898,'iot.ambang_sensor.tambah'),(901,'iot.ambang_sensor.verifikasi'),(907,'iot.data_sensor.edit'),(912,'iot.data_sensor.ekspor'),(908,'iot.data_sensor.hapus'),(911,'iot.data_sensor.laporan'),(905,'iot.data_sensor.lihat'),(910,'iot.data_sensor.setujui'),(906,'iot.data_sensor.tambah'),(909,'iot.data_sensor.verifikasi'),(891,'iot.perangkat.edit'),(896,'iot.perangkat.ekspor'),(892,'iot.perangkat.hapus'),(895,'iot.perangkat.laporan'),(889,'iot.perangkat.lihat'),(894,'iot.perangkat.setujui'),(890,'iot.perangkat.tambah'),(893,'iot.perangkat.verifikasi'),(915,'iot.sensor_harian.edit'),(920,'iot.sensor_harian.ekspor'),(916,'iot.sensor_harian.hapus'),(919,'iot.sensor_harian.laporan'),(913,'iot.sensor_harian.lihat'),(918,'iot.sensor_harian.setujui'),(914,'iot.sensor_harian.tambah'),(917,'iot.sensor_harian.verifikasi'),(19,'kependudukan.dokumen_penduduk.edit'),(24,'kependudukan.dokumen_penduduk.ekspor'),(20,'kependudukan.dokumen_penduduk.hapus'),(23,'kependudukan.dokumen_penduduk.laporan'),(17,'kependudukan.dokumen_penduduk.lihat'),(22,'kependudukan.dokumen_penduduk.setujui'),(18,'kependudukan.dokumen_penduduk.tambah'),(21,'kependudukan.dokumen_penduduk.verifikasi'),(3,'kependudukan.keluarga.edit'),(8,'kependudukan.keluarga.ekspor'),(4,'kependudukan.keluarga.hapus'),(7,'kependudukan.keluarga.laporan'),(1,'kependudukan.keluarga.lihat'),(6,'kependudukan.keluarga.setujui'),(2,'kependudukan.keluarga.tambah'),(5,'kependudukan.keluarga.verifikasi'),(11,'kependudukan.penduduk.edit'),(16,'kependudukan.penduduk.ekspor'),(12,'kependudukan.penduduk.hapus'),(15,'kependudukan.penduduk.laporan'),(9,'kependudukan.penduduk.lihat'),(14,'kependudukan.penduduk.setujui'),(10,'kependudukan.penduduk.tambah'),(13,'kependudukan.penduduk.verifikasi'),(43,'kualitas.dugaan_duplikat.edit'),(48,'kualitas.dugaan_duplikat.ekspor'),(44,'kualitas.dugaan_duplikat.hapus'),(47,'kualitas.dugaan_duplikat.laporan'),(41,'kualitas.dugaan_duplikat.lihat'),(46,'kualitas.dugaan_duplikat.setujui'),(42,'kualitas.dugaan_duplikat.tambah'),(45,'kualitas.dugaan_duplikat.verifikasi'),(51,'kualitas.kasus_data.edit'),(56,'kualitas.kasus_data.ekspor'),(52,'kualitas.kasus_data.hapus'),(55,'kualitas.kasus_data.laporan'),(49,'kualitas.kasus_data.lihat'),(54,'kualitas.kasus_data.setujui'),(50,'kualitas.kasus_data.tambah'),(53,'kualitas.kasus_data.verifikasi'),(27,'kualitas.nilai_mutu.edit'),(32,'kualitas.nilai_mutu.ekspor'),(28,'kualitas.nilai_mutu.hapus'),(31,'kualitas.nilai_mutu.laporan'),(25,'kualitas.nilai_mutu.lihat'),(30,'kualitas.nilai_mutu.setujui'),(26,'kualitas.nilai_mutu.tambah'),(29,'kualitas.nilai_mutu.verifikasi'),(35,'kualitas.temuan_mutu.edit'),(40,'kualitas.temuan_mutu.ekspor'),(36,'kualitas.temuan_mutu.hapus'),(39,'kualitas.temuan_mutu.laporan'),(33,'kualitas.temuan_mutu.lihat'),(38,'kualitas.temuan_mutu.setujui'),(34,'kualitas.temuan_mutu.tambah'),(37,'kualitas.temuan_mutu.verifikasi'),(715,'mbg.aturan_pangan.edit'),(720,'mbg.aturan_pangan.ekspor'),(716,'mbg.aturan_pangan.hapus'),(719,'mbg.aturan_pangan.laporan'),(713,'mbg.aturan_pangan.lihat'),(718,'mbg.aturan_pangan.setujui'),(714,'mbg.aturan_pangan.tambah'),(717,'mbg.aturan_pangan.verifikasi'),(667,'mbg.dapur.edit'),(672,'mbg.dapur.ekspor'),(668,'mbg.dapur.hapus'),(671,'mbg.dapur.laporan'),(665,'mbg.dapur.lihat'),(670,'mbg.dapur.setujui'),(666,'mbg.dapur.tambah'),(669,'mbg.dapur.verifikasi'),(739,'mbg.evaluasi_mbg.edit'),(744,'mbg.evaluasi_mbg.ekspor'),(740,'mbg.evaluasi_mbg.hapus'),(743,'mbg.evaluasi_mbg.laporan'),(737,'mbg.evaluasi_mbg.lihat'),(742,'mbg.evaluasi_mbg.setujui'),(738,'mbg.evaluasi_mbg.tambah'),(741,'mbg.evaluasi_mbg.verifikasi'),(699,'mbg.menu_bahan.edit'),(704,'mbg.menu_bahan.ekspor'),(700,'mbg.menu_bahan.hapus'),(703,'mbg.menu_bahan.laporan'),(697,'mbg.menu_bahan.lihat'),(702,'mbg.menu_bahan.setujui'),(698,'mbg.menu_bahan.tambah'),(701,'mbg.menu_bahan.verifikasi'),(691,'mbg.menu_mbg.edit'),(696,'mbg.menu_mbg.ekspor'),(692,'mbg.menu_mbg.hapus'),(695,'mbg.menu_mbg.laporan'),(689,'mbg.menu_mbg.lihat'),(694,'mbg.menu_mbg.setujui'),(690,'mbg.menu_mbg.tambah'),(693,'mbg.menu_mbg.verifikasi'),(683,'mbg.pemasok_mbg.edit'),(688,'mbg.pemasok_mbg.ekspor'),(684,'mbg.pemasok_mbg.hapus'),(687,'mbg.pemasok_mbg.laporan'),(681,'mbg.pemasok_mbg.lihat'),(686,'mbg.pemasok_mbg.setujui'),(682,'mbg.pemasok_mbg.tambah'),(685,'mbg.pemasok_mbg.verifikasi'),(707,'mbg.penerimaan_bahan.edit'),(712,'mbg.penerimaan_bahan.ekspor'),(708,'mbg.penerimaan_bahan.hapus'),(711,'mbg.penerimaan_bahan.laporan'),(705,'mbg.penerimaan_bahan.lihat'),(710,'mbg.penerimaan_bahan.setujui'),(706,'mbg.penerimaan_bahan.tambah'),(709,'mbg.penerimaan_bahan.verifikasi'),(675,'mbg.petugas_dapur.edit'),(680,'mbg.petugas_dapur.ekspor'),(676,'mbg.petugas_dapur.hapus'),(679,'mbg.petugas_dapur.laporan'),(673,'mbg.petugas_dapur.lihat'),(678,'mbg.petugas_dapur.setujui'),(674,'mbg.petugas_dapur.tambah'),(677,'mbg.petugas_dapur.verifikasi'),(723,'mbg.produksi.edit'),(728,'mbg.produksi.ekspor'),(724,'mbg.produksi.hapus'),(727,'mbg.produksi.laporan'),(721,'mbg.produksi.lihat'),(726,'mbg.produksi.setujui'),(722,'mbg.produksi.tambah'),(725,'mbg.produksi.verifikasi'),(731,'mbg.surat_jalan.edit'),(736,'mbg.surat_jalan.ekspor'),(732,'mbg.surat_jalan.hapus'),(735,'mbg.surat_jalan.laporan'),(729,'mbg.surat_jalan.lihat'),(734,'mbg.surat_jalan.setujui'),(730,'mbg.surat_jalan.tambah'),(733,'mbg.surat_jalan.verifikasi'),(171,'perencanaan.village_recommendations.edit'),(176,'perencanaan.village_recommendations.ekspor'),(172,'perencanaan.village_recommendations.hapus'),(175,'perencanaan.village_recommendations.laporan'),(169,'perencanaan.village_recommendations.lihat'),(174,'perencanaan.village_recommendations.setujui'),(170,'perencanaan.village_recommendations.tambah'),(173,'perencanaan.village_recommendations.verifikasi'),(179,'perencanaan.village_scenarios.edit'),(184,'perencanaan.village_scenarios.ekspor'),(180,'perencanaan.village_scenarios.hapus'),(183,'perencanaan.village_scenarios.laporan'),(177,'perencanaan.village_scenarios.lihat'),(182,'perencanaan.village_scenarios.setujui'),(178,'perencanaan.village_scenarios.tambah'),(181,'perencanaan.village_scenarios.verifikasi'),(147,'peringkat.village_ranking_scopes.edit'),(152,'peringkat.village_ranking_scopes.ekspor'),(148,'peringkat.village_ranking_scopes.hapus'),(151,'peringkat.village_ranking_scopes.laporan'),(145,'peringkat.village_ranking_scopes.lihat'),(150,'peringkat.village_ranking_scopes.setujui'),(146,'peringkat.village_ranking_scopes.tambah'),(149,'peringkat.village_ranking_scopes.verifikasi'),(155,'peringkat.village_ranking_snapshots.edit'),(160,'peringkat.village_ranking_snapshots.ekspor'),(156,'peringkat.village_ranking_snapshots.hapus'),(159,'peringkat.village_ranking_snapshots.laporan'),(153,'peringkat.village_ranking_snapshots.lihat'),(158,'peringkat.village_ranking_snapshots.setujui'),(154,'peringkat.village_ranking_snapshots.tambah'),(157,'peringkat.village_ranking_snapshots.verifikasi'),(163,'peringkat.village_rankings.edit'),(168,'peringkat.village_rankings.ekspor'),(164,'peringkat.village_rankings.hapus'),(167,'peringkat.village_rankings.laporan'),(161,'peringkat.village_rankings.lihat'),(166,'peringkat.village_rankings.setujui'),(162,'peringkat.village_rankings.tambah'),(165,'peringkat.village_rankings.verifikasi'),(539,'pos.penjualan.edit'),(544,'pos.penjualan.ekspor'),(540,'pos.penjualan.hapus'),(543,'pos.penjualan.laporan'),(537,'pos.penjualan.lihat'),(542,'pos.penjualan.setujui'),(538,'pos.penjualan.tambah'),(541,'pos.penjualan.verifikasi'),(531,'pos.shift_kasir.edit'),(536,'pos.shift_kasir.ekspor'),(532,'pos.shift_kasir.hapus'),(535,'pos.shift_kasir.laporan'),(529,'pos.shift_kasir.lihat'),(534,'pos.shift_kasir.setujui'),(530,'pos.shift_kasir.tambah'),(533,'pos.shift_kasir.verifikasi'),(571,'posyandu.balita.edit'),(576,'posyandu.balita.ekspor'),(572,'posyandu.balita.hapus'),(575,'posyandu.balita.laporan'),(569,'posyandu.balita.lihat'),(574,'posyandu.balita.setujui'),(570,'posyandu.balita.tambah'),(573,'posyandu.balita.verifikasi'),(587,'posyandu.imunisasi.edit'),(592,'posyandu.imunisasi.ekspor'),(588,'posyandu.imunisasi.hapus'),(591,'posyandu.imunisasi.laporan'),(585,'posyandu.imunisasi.lihat'),(590,'posyandu.imunisasi.setujui'),(586,'posyandu.imunisasi.tambah'),(589,'posyandu.imunisasi.verifikasi'),(563,'posyandu.jadwal_posyandu.edit'),(568,'posyandu.jadwal_posyandu.ekspor'),(564,'posyandu.jadwal_posyandu.hapus'),(567,'posyandu.jadwal_posyandu.laporan'),(561,'posyandu.jadwal_posyandu.lihat'),(566,'posyandu.jadwal_posyandu.setujui'),(562,'posyandu.jadwal_posyandu.tambah'),(565,'posyandu.jadwal_posyandu.verifikasi'),(555,'posyandu.kader.edit'),(560,'posyandu.kader.ekspor'),(556,'posyandu.kader.hapus'),(559,'posyandu.kader.laporan'),(553,'posyandu.kader.lihat'),(558,'posyandu.kader.setujui'),(554,'posyandu.kader.tambah'),(557,'posyandu.kader.verifikasi'),(579,'posyandu.pemeriksaan_balita.edit'),(584,'posyandu.pemeriksaan_balita.ekspor'),(580,'posyandu.pemeriksaan_balita.hapus'),(583,'posyandu.pemeriksaan_balita.laporan'),(577,'posyandu.pemeriksaan_balita.lihat'),(582,'posyandu.pemeriksaan_balita.setujui'),(578,'posyandu.pemeriksaan_balita.tambah'),(581,'posyandu.pemeriksaan_balita.verifikasi'),(595,'posyandu.pmt.edit'),(600,'posyandu.pmt.ekspor'),(596,'posyandu.pmt.hapus'),(599,'posyandu.pmt.laporan'),(593,'posyandu.pmt.lihat'),(598,'posyandu.pmt.setujui'),(594,'posyandu.pmt.tambah'),(597,'posyandu.pmt.verifikasi'),(547,'posyandu.posyandu.edit'),(552,'posyandu.posyandu.ekspor'),(548,'posyandu.posyandu.hapus'),(551,'posyandu.posyandu.laporan'),(545,'posyandu.posyandu.lihat'),(550,'posyandu.posyandu.setujui'),(546,'posyandu.posyandu.tambah'),(549,'posyandu.posyandu.verifikasi'),(59,'referensi.komoditas.edit'),(64,'referensi.komoditas.ekspor'),(60,'referensi.komoditas.hapus'),(63,'referensi.komoditas.laporan'),(57,'referensi.komoditas.lihat'),(62,'referensi.komoditas.setujui'),(58,'referensi.komoditas.tambah'),(61,'referensi.komoditas.verifikasi'),(91,'sdgs.sdgs_assessments.edit'),(96,'sdgs.sdgs_assessments.ekspor'),(92,'sdgs.sdgs_assessments.hapus'),(95,'sdgs.sdgs_assessments.laporan'),(89,'sdgs.sdgs_assessments.lihat'),(94,'sdgs.sdgs_assessments.setujui'),(90,'sdgs.sdgs_assessments.tambah'),(93,'sdgs.sdgs_assessments.verifikasi'),(75,'sdgs.sdgs_goals.edit'),(80,'sdgs.sdgs_goals.ekspor'),(76,'sdgs.sdgs_goals.hapus'),(79,'sdgs.sdgs_goals.laporan'),(73,'sdgs.sdgs_goals.lihat'),(78,'sdgs.sdgs_goals.setujui'),(74,'sdgs.sdgs_goals.tambah'),(77,'sdgs.sdgs_goals.verifikasi'),(67,'sdgs.sdgs_indicator_versions.edit'),(72,'sdgs.sdgs_indicator_versions.ekspor'),(68,'sdgs.sdgs_indicator_versions.hapus'),(71,'sdgs.sdgs_indicator_versions.laporan'),(65,'sdgs.sdgs_indicator_versions.lihat'),(70,'sdgs.sdgs_indicator_versions.setujui'),(66,'sdgs.sdgs_indicator_versions.tambah'),(69,'sdgs.sdgs_indicator_versions.verifikasi'),(83,'sdgs.sdgs_indicators.edit'),(88,'sdgs.sdgs_indicators.ekspor'),(84,'sdgs.sdgs_indicators.hapus'),(87,'sdgs.sdgs_indicators.laporan'),(81,'sdgs.sdgs_indicators.lihat'),(86,'sdgs.sdgs_indicators.setujui'),(82,'sdgs.sdgs_indicators.tambah'),(85,'sdgs.sdgs_indicators.verifikasi'),(99,'sdgs.sdgs_targets.edit'),(104,'sdgs.sdgs_targets.ekspor'),(100,'sdgs.sdgs_targets.hapus'),(103,'sdgs.sdgs_targets.laporan'),(97,'sdgs.sdgs_targets.lihat'),(102,'sdgs.sdgs_targets.setujui'),(98,'sdgs.sdgs_targets.tambah'),(101,'sdgs.sdgs_targets.verifikasi'),(965,'sistem.audit.lihat'),(962,'sistem.backup.edit'),(963,'sistem.backup.hapus'),(960,'sistem.backup.lihat'),(964,'sistem.backup.setujui'),(961,'sistem.backup.tambah'),(950,'sistem.modul.edit'),(951,'sistem.modul.hapus'),(948,'sistem.modul.lihat'),(949,'sistem.modul.tambah'),(958,'sistem.opensid.edit'),(959,'sistem.opensid.hapus'),(956,'sistem.opensid.lihat'),(957,'sistem.opensid.tambah'),(954,'sistem.pengaturan.edit'),(955,'sistem.pengaturan.hapus'),(952,'sistem.pengaturan.lihat'),(953,'sistem.pengaturan.tambah'),(931,'sistem.pengguna.edit'),(932,'sistem.pengguna.hapus'),(929,'sistem.pengguna.lihat'),(930,'sistem.pengguna.tambah'),(935,'sistem.peran.edit'),(936,'sistem.peran.hapus'),(933,'sistem.peran.lihat'),(934,'sistem.peran.tambah'),(945,'sistem.registrasi.edit'),(943,'sistem.registrasi.lihat'),(947,'sistem.registrasi.setujui'),(944,'sistem.registrasi.tambah'),(946,'sistem.registrasi.verifikasi'),(939,'sistem.wilayah.edit'),(942,'sistem.wilayah.ekspor'),(940,'sistem.wilayah.hapus'),(937,'sistem.wilayah.lihat'),(941,'sistem.wilayah.setujui'),(938,'sistem.wilayah.tambah'),(771,'umkm.penjualan_umkm.edit'),(776,'umkm.penjualan_umkm.ekspor'),(772,'umkm.penjualan_umkm.hapus'),(775,'umkm.penjualan_umkm.laporan'),(769,'umkm.penjualan_umkm.lihat'),(774,'umkm.penjualan_umkm.setujui'),(770,'umkm.penjualan_umkm.tambah'),(773,'umkm.penjualan_umkm.verifikasi'),(755,'umkm.produk_umkm.edit'),(760,'umkm.produk_umkm.ekspor'),(756,'umkm.produk_umkm.hapus'),(759,'umkm.produk_umkm.laporan'),(753,'umkm.produk_umkm.lihat'),(758,'umkm.produk_umkm.setujui'),(754,'umkm.produk_umkm.tambah'),(757,'umkm.produk_umkm.verifikasi'),(763,'umkm.promosi_umkm.edit'),(768,'umkm.promosi_umkm.ekspor'),(764,'umkm.promosi_umkm.hapus'),(767,'umkm.promosi_umkm.laporan'),(761,'umkm.promosi_umkm.lihat'),(766,'umkm.promosi_umkm.setujui'),(762,'umkm.promosi_umkm.tambah'),(765,'umkm.promosi_umkm.verifikasi'),(747,'umkm.umkm.edit'),(752,'umkm.umkm.ekspor'),(748,'umkm.umkm.hapus'),(751,'umkm.umkm.laporan'),(745,'umkm.umkm.lihat'),(750,'umkm.umkm.setujui'),(746,'umkm.umkm.tambah'),(749,'umkm.umkm.verifikasi');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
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
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `region_changes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `region_id` bigint unsigned NOT NULL,
  `jenis` enum('baru','ganti_nama','ganti_kode','pemekaran','penggabungan','nonaktif','aktif','kode_bps') COLLATE utf8mb4_unicode_ci NOT NULL,
  `dari` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ke` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `terkait_id` bigint unsigned DEFAULT NULL,
  `version_id` bigint unsigned DEFAULT NULL,
  `dasar` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal` date NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `region_changes_region_id_foreign` (`region_id`),
  KEY `region_changes_terkait_id_foreign` (`terkait_id`),
  KEY `region_changes_version_id_foreign` (`version_id`),
  KEY `region_changes_user_id_foreign` (`user_id`),
  KEY `region_changes_jenis_tanggal_index` (`jenis`,`tanggal`),
  CONSTRAINT `region_changes_region_id_foreign` FOREIGN KEY (`region_id`) REFERENCES `regions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `region_changes_terkait_id_foreign` FOREIGN KEY (`terkait_id`) REFERENCES `regions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `region_changes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `region_changes_version_id_foreign` FOREIGN KEY (`version_id`) REFERENCES `region_versions` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `region_changes` DISABLE KEYS */;
/*!40000 ALTER TABLE `region_changes` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `region_import_batches` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `version_id` bigint unsigned NOT NULL,
  `lingkup` enum('penuh','sebagian') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sebagian',
  `status` enum('pratinjau','diterapkan','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pratinjau',
  `ringkasan` json DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `diputuskan_oleh` bigint unsigned DEFAULT NULL,
  `diputuskan_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `region_import_batches_version_id_foreign` (`version_id`),
  KEY `region_import_batches_user_id_foreign` (`user_id`),
  KEY `region_import_batches_diputuskan_oleh_foreign` (`diputuskan_oleh`),
  CONSTRAINT `region_import_batches_diputuskan_oleh_foreign` FOREIGN KEY (`diputuskan_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `region_import_batches_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `region_import_batches_version_id_foreign` FOREIGN KEY (`version_id`) REFERENCES `region_versions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `region_import_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `region_import_batches` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `region_import_rows` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `batch_id` bigint unsigned NOT NULL,
  `code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kind` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bps_code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tindakan` enum('baru','ubah_nama','ubah_kode','nonaktif','tetap','tidak_valid','duplikat') COLLATE utf8mb4_unicode_ci NOT NULL,
  `region_id` bigint unsigned DEFAULT NULL,
  `lama` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pesan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `region_import_rows_batch_id_tindakan_index` (`batch_id`,`tindakan`),
  CONSTRAINT `region_import_rows_batch_id_foreign` FOREIGN KEY (`batch_id`) REFERENCES `region_import_batches` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `region_import_rows` DISABLE KEYS */;
/*!40000 ALTER TABLE `region_import_rows` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `region_versions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `regulasi` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sumber_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `checksum` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah` int unsigned NOT NULL DEFAULT '0',
  `rincian` json DEFAULT NULL,
  `catatan` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disetujui_oleh` bigint unsigned DEFAULT NULL,
  `diterapkan_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `region_versions_kode_unique` (`kode`),
  KEY `region_versions_disetujui_oleh_foreign` (`disetujui_oleh`),
  CONSTRAINT `region_versions_disetujui_oleh_foreign` FOREIGN KEY (`disetujui_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `region_versions` DISABLE KEYS */;
/*!40000 ALTER TABLE `region_versions` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `regions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint unsigned DEFAULT NULL,
  `level` enum('provinsi','kabupaten','kecamatan','desa','dusun','rw','rt') COLLATE utf8mb4_unicode_ci NOT NULL,
  `kind` enum('provinsi','kabupaten','kota','kecamatan','desa','kelurahan','desa_adat','dusun','rw','rt') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bps_code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Kode BPS berbeda dari kode Kemendagri',
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `version_id` bigint unsigned DEFAULT NULL,
  `path` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `regions_code_unique` (`code`),
  KEY `regions_parent_id_foreign` (`parent_id`),
  KEY `regions_level_name_index` (`level`,`name`),
  KEY `regions_path_index` (`path`),
  KEY `regions_version_id_foreign` (`version_id`),
  KEY `regions_name_index` (`name`),
  KEY `regions_bps_code_index` (`bps_code`),
  CONSTRAINT `regions_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `regions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `regions_version_id_foreign` FOREIGN KEY (`version_id`) REFERENCES `region_versions` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `regions` DISABLE KEYS */;
/*!40000 ALTER TABLE `regions` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `scope` enum('nasional','provinsi','kabupaten','kecamatan','desa') COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_system` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` (`id`, `key`, `name`, `scope`, `is_system`, `created_at`, `updated_at`) VALUES (1,'superadmin','Super Administrator','nasional',1,'2026-12-30 21:02:13','2026-12-30 21:02:13'),(2,'admin_provinsi','Administrator Provinsi','provinsi',1,'2026-12-30 21:02:13','2026-12-30 21:02:13'),(3,'admin_kabupaten','Administrator Kabupaten','kabupaten',1,'2026-12-30 21:02:13','2026-12-30 21:02:13'),(4,'admin_kecamatan','Administrator Kecamatan','kecamatan',1,'2026-12-30 21:02:13','2026-12-30 21:02:13'),(5,'kepala_desa','Kepala Desa','desa',1,'2026-12-30 21:02:13','2026-12-30 21:02:13'),(6,'sekretaris_desa','Sekretaris Desa','desa',1,'2026-12-30 21:02:13','2026-12-30 21:02:13'),(7,'kaur_pemerintahan','Kaur Pemerintahan','desa',1,'2026-12-30 21:02:13','2026-12-30 21:02:13'),(8,'kaur_keuangan','Kaur Keuangan','desa',1,'2026-12-30 21:02:13','2026-12-30 21:02:13'),(9,'kaur_perencanaan','Kaur Perencanaan','desa',1,'2026-12-30 21:02:13','2026-12-30 21:02:13'),(10,'kasi_pelayanan','Kasi Pelayanan','desa',1,'2026-12-30 21:02:13','2026-12-30 21:02:13'),(11,'operator_desa','Operator Desa','desa',1,'2026-12-30 21:02:13','2026-12-30 21:02:13'),(12,'pengelola_bumdes','Pengelola BUMDes','desa',1,'2026-12-30 21:02:13','2026-12-30 21:02:13'),(13,'bendahara_bumdes','Bendahara BUMDes','desa',1,'2026-12-30 21:02:13','2026-12-30 21:02:13'),(14,'kasir_bumdes','Kasir BUMDes','desa',1,'2026-12-30 21:02:13','2026-12-30 21:02:13'),(15,'pengelola_lumbung','Pengelola Lumbung Pangan','desa',1,'2026-12-30 21:02:13','2026-12-30 21:02:13'),(16,'petugas_pertanian','Petugas Pertanian','desa',1,'2026-12-30 21:02:13','2026-12-30 21:02:13'),(17,'ketua_kelompok_tani','Ketua Kelompok Tani','desa',1,'2026-12-30 21:02:13','2026-12-30 21:02:13'),(18,'petugas_posyandu','Petugas Posyandu','desa',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),(19,'tenaga_kesehatan','Tenaga Kesehatan','desa',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),(20,'pengelola_dapur','Pengelola Dapur MBG','desa',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),(21,'petugas_distribusi','Petugas Distribusi MBG','desa',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),(22,'admin_sekolah','Administrator Sekolah','desa',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),(23,'pelaku_umkm','Pelaku UMKM','desa',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),(24,'masyarakat','Masyarakat','desa',1,'2026-12-30 21:02:14','2026-12-30 21:02:14'),(25,'admin_nasional','Administrator Nasional','nasional',0,'2026-12-30 21:02:14','2026-12-30 21:02:14'),(26,'admin_desa','Administrator Desa','desa',0,'2026-12-30 21:02:14','2026-12-30 21:02:14'),(27,'petugas_pendataan','Petugas Pendataan','desa',0,'2026-12-30 21:02:14','2026-12-30 21:02:14'),(28,'petugas_sdgs','Petugas SDGs Desa','desa',0,'2026-12-30 21:02:14','2026-12-30 21:02:14'),(29,'petugas_verifikasi','Petugas Verifikasi','desa',0,'2026-12-30 21:02:14','2026-12-30 21:02:14'),(30,'supervisor_data','Supervisor Data','desa',0,'2026-12-30 21:02:14','2026-12-30 21:02:14'),(31,'auditor','Auditor','nasional',0,'2026-12-30 21:02:14','2026-12-30 21:02:14'),(32,'analis_data','Analis Data','nasional',0,'2026-12-30 21:02:14','2026-12-30 21:02:14');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  `region_id` bigint unsigned DEFAULT NULL,
  `village_id` bigint unsigned DEFAULT NULL,
  `ref_type` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Pembatasan tambahan: sekolah atau unit_usaha',
  `ref_id` bigint unsigned DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `must_change_password` tinyint(1) NOT NULL DEFAULT '0',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_id_foreign` (`role_id`),
  KEY `users_region_id_foreign` (`region_id`),
  KEY `users_village_id_role_id_index` (`village_id`,`role_id`),
  CONSTRAINT `users_region_id_foreign` FOREIGN KEY (`region_id`) REFERENCES `regions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `users_village_id_foreign` FOREIGN KEY (`village_id`) REFERENCES `villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `village_registration_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `registration_id` bigint unsigned NOT NULL,
  `dari` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ke` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `village_registration_logs_registration_id_foreign` (`registration_id`),
  KEY `village_registration_logs_user_id_foreign` (`user_id`),
  CONSTRAINT `village_registration_logs_registration_id_foreign` FOREIGN KEY (`registration_id`) REFERENCES `village_registrations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `village_registration_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `village_registration_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `village_registration_logs` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `village_registrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `region_id` bigint unsigned NOT NULL,
  `bps_code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `head_name` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dokumen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','menunggu_verifikasi','perlu_perbaikan','disetujui','ditolak','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `catatan` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kunci_aktif` bigint unsigned DEFAULT NULL,
  `village_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `village_registrations_nomor_unique` (`nomor`),
  UNIQUE KEY `village_registrations_kunci_aktif_unique` (`kunci_aktif`),
  KEY `village_registrations_region_id_foreign` (`region_id`),
  KEY `village_registrations_village_id_foreign` (`village_id`),
  KEY `village_registrations_user_id_foreign` (`user_id`),
  KEY `village_registrations_status_index` (`status`),
  CONSTRAINT `village_registrations_region_id_foreign` FOREIGN KEY (`region_id`) REFERENCES `regions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `village_registrations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `village_registrations_village_id_foreign` FOREIGN KEY (`village_id`) REFERENCES `villages` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `village_registrations` DISABLE KEYS */;
/*!40000 ALTER TABLE `village_registrations` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `villages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `region_id` bigint unsigned NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `head_name` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `history` text COLLATE utf8mb4_unicode_ci,
  `vision` text COLLATE utf8mb4_unicode_ci,
  `mission` text COLLATE utf8mb4_unicode_ci,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `villages_region_id_unique` (`region_id`),
  UNIQUE KEY `villages_slug_unique` (`slug`),
  CONSTRAINT `villages_region_id_foreign` FOREIGN KEY (`region_id`) REFERENCES `regions` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `villages` DISABLE KEYS */;
/*!40000 ALTER TABLE `villages` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;
/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
CREATE DATABASE IF NOT EXISTS `smart_village_operations` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; USE `smart_village_operations`;
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `agenda` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `judul` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mulai` datetime NOT NULL,
  `selesai` datetime DEFAULT NULL,
  `lokasi` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penyelenggara` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `publik` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `agenda_tanggal_idx` (`village_id`,`mulai`),
  KEY `agenda_created_by_index` (`created_by`),
  CONSTRAINT `agenda_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `agenda` DISABLE KEYS */;
/*!40000 ALTER TABLE `agenda` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `akun` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `kode` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('aset','kewajiban','modal','pendapatan','beban') COLLATE utf8mb4_unicode_ci NOT NULL,
  `arus_kas` enum('operasi','investasi','pendanaan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'operasi',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `akun_kode_unik` (`village_id`,`kode`),
  KEY `akun_created_by_index` (`created_by`),
  CONSTRAINT `akun_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `akun` DISABLE KEYS */;
/*!40000 ALTER TABLE `akun` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `ambang_sensor` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `perangkat_id` bigint unsigned NOT NULL,
  `parameter` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `minimum` decimal(14,2) DEFAULT NULL,
  `maksimum` decimal(14,2) DEFAULT NULL,
  `satuan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ambang_sensor_desa_fk` (`village_id`),
  KEY `ambang_sensor_perangkat_id_fk` (`perangkat_id`),
  KEY `ambang_sensor_created_by_index` (`created_by`),
  CONSTRAINT `ambang_sensor_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ambang_sensor_perangkat_id_fk` FOREIGN KEY (`perangkat_id`) REFERENCES `perangkat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `ambang_sensor` DISABLE KEYS */;
/*!40000 ALTER TABLE `ambang_sensor` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `anggaran` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `external_id` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun` int NOT NULL,
  `jenis` enum('pendapatan','belanja','pembiayaan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uraian` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `anggaran` decimal(18,2) NOT NULL DEFAULT '0.00',
  `realisasi` decimal(18,2) NOT NULL DEFAULT '0.00',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `anggaran_ext_unik` (`village_id`,`external_id`),
  KEY `anggaran_created_by_index` (`created_by`),
  CONSTRAINT `anggaran_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `anggaran` DISABLE KEYS */;
/*!40000 ALTER TABLE `anggaran` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `aparatur` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `external_id` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_sk` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `masa_jabatan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `urutan` int NOT NULL DEFAULT '0',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `aparatur_ext_unik` (`village_id`,`external_id`),
  KEY `aparatur_created_by_index` (`created_by`),
  CONSTRAINT `aparatur_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `aparatur` DISABLE KEYS */;
/*!40000 ALTER TABLE `aparatur` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `api_credentials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `provider_id` bigint unsigned NOT NULL,
  `kunci` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `petunjuk` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `api_credentials_provider_id_fk` (`provider_id`),
  KEY `api_credentials_created_by_index` (`created_by`),
  CONSTRAINT `api_credentials_provider_id_fk` FOREIGN KEY (`provider_id`) REFERENCES `api_providers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `api_credentials` DISABLE KEYS */;
/*!40000 ALTER TABLE `api_credentials` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `api_data_conflicts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `batch_id` bigint unsigned NOT NULL,
  `dataset` enum('cuaca','statistik_bps','idm','indeks_desa','sdgs') COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_wilayah` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `desa_id` int NOT NULL,
  `data_lokal` json DEFAULT NULL,
  `data_sumber` json DEFAULT NULL,
  `status` enum('terbuka','pakai_sumber','pakai_lokal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'terbuka',
  `diselesaikan_oleh` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `api_data_conflicts_batch_id_fk` (`batch_id`),
  KEY `api_data_conflicts_status_idx` (`status`),
  KEY `api_data_conflicts_created_by_index` (`created_by`),
  CONSTRAINT `api_data_conflicts_batch_id_fk` FOREIGN KEY (`batch_id`) REFERENCES `api_import_batches` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `api_data_conflicts` DISABLE KEYS */;
/*!40000 ALTER TABLE `api_data_conflicts` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `api_data_mappings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `endpoint_id` bigint unsigned NOT NULL,
  `kolom_sumber` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kolom_lokal` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transformasi` enum('tanpa','angka','persen_ke_rasio','rasio_ke_persen','tanggal','huruf_kecil') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tanpa',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `api_mappings_kolom_unik` (`endpoint_id`,`kolom_lokal`),
  KEY `api_data_mappings_created_by_index` (`created_by`),
  CONSTRAINT `api_data_mappings_endpoint_id_fk` FOREIGN KEY (`endpoint_id`) REFERENCES `api_endpoints` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `api_data_mappings` DISABLE KEYS */;
/*!40000 ALTER TABLE `api_data_mappings` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `api_endpoints` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `provider_id` bigint unsigned NOT NULL,
  `kode` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `metode_http` enum('GET') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'GET',
  `jalur` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dataset` enum('cuaca','statistik_bps','idm','indeks_desa','sdgs') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jalur_data` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kolom_wajib` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `api_endpoints_kode_unik` (`provider_id`,`kode`),
  KEY `api_endpoints_created_by_index` (`created_by`),
  CONSTRAINT `api_endpoints_provider_id_fk` FOREIGN KEY (`provider_id`) REFERENCES `api_providers` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `api_endpoints` DISABLE KEYS */;
INSERT INTO `api_endpoints` (`id`, `provider_id`, `kode`, `nama`, `metode_http`, `jalur`, `dataset`, `jalur_data`, `kolom_wajib`, `aktif`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,1,'cuaca-desa','Prakiraan cuaca desa','GET','/publik/cuaca/{kode_kemendagri}','cuaca','data.0.cuaca','local_datetime,t,hu,weather_desc',1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(2,2,'indikator-strategis','Indikator strategis provinsi','GET','/v1/api/list/model/indicators/domain/{kode_bps_provinsi}/key/{kunci}','statistik_bps','data.1','title,value',1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL);
/*!40000 ALTER TABLE `api_endpoints` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `api_import_batches` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dataset` enum('cuaca','statistik_bps','idm','indeks_desa','sdgs') COLLATE utf8mb4_unicode_ci NOT NULL,
  `asal` enum('berkas','api') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'berkas',
  `log_id` bigint unsigned DEFAULT NULL,
  `sumber` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun` int DEFAULT NULL,
  `checksum` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pratinjau','diterapkan','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pratinjau',
  `jumlah` int NOT NULL DEFAULT '0',
  `ringkasan` json DEFAULT NULL,
  `diputuskan_oleh` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `diputuskan_pada` datetime DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `api_import_batches_log_id_fk` (`log_id`),
  KEY `api_import_batches_status_idx` (`status`),
  KEY `api_import_batches_created_by_index` (`created_by`),
  KEY `api_import_batches_checksum_idx` (`checksum`),
  CONSTRAINT `api_import_batches_log_id_fk` FOREIGN KEY (`log_id`) REFERENCES `api_sync_logs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `api_import_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `api_import_batches` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `api_import_rows` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `batch_id` bigint unsigned NOT NULL,
  `nomor` int NOT NULL,
  `kode_wilayah` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `desa_id` int DEFAULT NULL,
  `data` json DEFAULT NULL,
  `tindakan` enum('baru','berubah','tetap','konflik','tidak_valid') COLLATE utf8mb4_unicode_ci NOT NULL,
  `pesan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `api_import_rows_tindakan_idx` (`batch_id`,`tindakan`),
  CONSTRAINT `api_import_rows_batch_id_fk` FOREIGN KEY (`batch_id`) REFERENCES `api_import_batches` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `api_import_rows` DISABLE KEYS */;
/*!40000 ALTER TABLE `api_import_rows` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `api_providers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pemilik` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `adapter` enum('bmkg','bps','json','berkas') COLLATE utf8mb4_unicode_ci NOT NULL,
  `base_url` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dokumentasi_url` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ketersediaan` enum('api_resmi_terverifikasi','memerlukan_api_key','memerlukan_kerja_sama','memerlukan_otorisasi','data_publik_tersedia','import_file','belum_tersedia','tidak_aktif') COLLATE utf8mb4_unicode_ci NOT NULL,
  `autentikasi` enum('tanpa','bearer','header','query','path') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tanpa',
  `nama_parameter_kunci` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `timeout_detik` int NOT NULL DEFAULT '15',
  `batas_per_menit` int NOT NULL DEFAULT '30',
  `percobaan` int NOT NULL DEFAULT '3',
  `cache_menit` int NOT NULL DEFAULT '60',
  `versi_data` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '0',
  `status_layanan` enum('belum_diuji','terhubung','gagal','diputus_sementara') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_diuji',
  `terakhir_diuji` datetime DEFAULT NULL,
  `pesan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `api_providers_kode_unik` (`kode`),
  KEY `api_providers_created_by_index` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `api_providers` DISABLE KEYS */;
INSERT INTO `api_providers` (`id`, `kode`, `nama`, `pemilik`, `adapter`, `base_url`, `dokumentasi_url`, `ketersediaan`, `autentikasi`, `nama_parameter_kunci`, `timeout_detik`, `batas_per_menit`, `percobaan`, `cache_menit`, `versi_data`, `aktif`, `status_layanan`, `terakhir_diuji`, `pesan`, `catatan`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,'BMKG','BMKG Prakiraan Cuaca','Badan Meteorologi, Klimatologi, dan Geofisika','bmkg','https://www.bmkg.go.id','https://www.bmkg.go.id/data/prakiraan-cuaca','api_resmi_terverifikasi','tanpa',NULL,15,30,3,180,NULL,0,'belum_diuji',NULL,NULL,'Tanpa kunci. BMKG membatasi 60 permintaan per menit per alamat IP dan mewajibkan pencantuman BMKG sebagai sumber.',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(2,'BPS','BPS WebAPI','Badan Pusat Statistik','bps','https://webapi.bps.go.id','https://webapi.bps.go.id/documentation','memerlukan_api_key','path','key',20,30,3,1440,NULL,0,'belum_diuji',NULL,NULL,'Kunci diperoleh dengan mendaftar pada portal pengembang BPS. Menurut spesifikasi OpenAPI BPS, indikator strategis hanya tersedia untuk pusat dan provinsi, bukan desa. Kode BPS provinsi harus terisi pada master wilayah.',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(3,'KEMENDESA','Sistem Informasi Desa Kemendesa (IDM, Indeks Desa, SDGs Desa)','Kementerian Desa dan Pembangunan Daerah Tertinggal','berkas',NULL,'https://sid.kemendesa.go.id','memerlukan_kerja_sama','tanpa',NULL,15,30,3,60,NULL,0,'belum_diuji',NULL,NULL,'Dokumentasi API publik tidak ditemukan. Gunakan Impor Data Resmi, atau ajukan permohonan akses kepada Kemendesa.',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(4,'KEMENDAGRI','Kode wilayah Kemendagri','Kementerian Dalam Negeri','berkas',NULL,'https://ditjenbinaadwil.kemendagri.go.id','import_file','tanpa',NULL,15,30,3,60,NULL,0,'belum_diuji',NULL,NULL,'Diterbitkan sebagai keputusan menteri. Diperbarui melalui impor pada menu Master Wilayah.',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(5,'DUKCAPIL','Data kependudukan Dukcapil','Direktorat Jenderal Kependudukan dan Pencatatan Sipil','json',NULL,'https://dukcapil.kemendagri.go.id','memerlukan_otorisasi','tanpa',NULL,15,30,3,60,NULL,0,'belum_diuji',NULL,NULL,'Hanya dapat diakses melalui perjanjian kerja sama hak akses. Aplikasi ini tidak memvalidasi NIK ke Dukcapil.',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(6,'SATUDATA','Portal Satu Data Indonesia','Sekretariat Satu Data Indonesia','json',NULL,'https://data.go.id','belum_tersedia','tanpa',NULL,15,30,3,60,NULL,0,'belum_diuji',NULL,NULL,'Belum diverifikasi saat rilis disusun. Isi base URL dan endpoint setelah dokumentasi resminya diperiksa.',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL);
/*!40000 ALTER TABLE `api_providers` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `api_sync_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `endpoint_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jadwal` enum('manual','per_12_jam','harian','mingguan','bulanan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'manual',
  `mode` enum('incremental','penuh') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'incremental',
  `perlu_persetujuan` tinyint(1) NOT NULL DEFAULT '1',
  `aktif` tinyint(1) NOT NULL DEFAULT '0',
  `berikutnya` datetime DEFAULT NULL,
  `terakhir` datetime DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `api_sync_jobs_endpoint_id_fk` (`endpoint_id`),
  KEY `api_sync_jobs_created_by_index` (`created_by`),
  CONSTRAINT `api_sync_jobs_endpoint_id_fk` FOREIGN KEY (`endpoint_id`) REFERENCES `api_endpoints` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `api_sync_jobs` DISABLE KEYS */;
INSERT INTO `api_sync_jobs` (`id`, `endpoint_id`, `nama`, `jadwal`, `mode`, `perlu_persetujuan`, `aktif`, `berikutnya`, `terakhir`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,1,'Prakiraan cuaca desa','per_12_jam','incremental',0,0,NULL,NULL,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(2,2,'Indikator strategis provinsi','bulanan','incremental',1,0,NULL,NULL,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL);
/*!40000 ALTER TABLE `api_sync_jobs` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `api_sync_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `job_id` bigint unsigned DEFAULT NULL,
  `provider_id` bigint unsigned DEFAULT NULL,
  `mulai` datetime NOT NULL,
  `selesai` datetime DEFAULT NULL,
  `pemicu` enum('manual','terjadwal','uji') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'manual',
  `status` enum('berjalan','berhasil','sebagian','gagal') COLLATE utf8mb4_unicode_ci NOT NULL,
  `permintaan` int NOT NULL DEFAULT '0',
  `percobaan` int NOT NULL DEFAULT '1',
  `baru` int NOT NULL DEFAULT '0',
  `berubah` int NOT NULL DEFAULT '0',
  `tetap` int NOT NULL DEFAULT '0',
  `konflik` int NOT NULL DEFAULT '0',
  `tidak_valid` int NOT NULL DEFAULT '0',
  `pesan` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `api_sync_logs_job_id_fk` (`job_id`),
  KEY `api_sync_logs_provider_id_fk` (`provider_id`),
  KEY `api_sync_logs_tanggal_idx` (`mulai`),
  KEY `api_sync_logs_status_idx` (`status`),
  CONSTRAINT `api_sync_logs_job_id_fk` FOREIGN KEY (`job_id`) REFERENCES `api_sync_jobs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `api_sync_logs_provider_id_fk` FOREIGN KEY (`provider_id`) REFERENCES `api_providers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `api_sync_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `api_sync_logs` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `aset_bumdes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `unit_usaha_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('kendaraan','bangunan','peralatan','inventaris') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_perolehan` date NOT NULL,
  `nilai_perolehan` decimal(18,2) NOT NULL,
  `nilai_residu` decimal(18,2) NOT NULL DEFAULT '0.00',
  `umur_bulan` int NOT NULL DEFAULT '48',
  `akumulasi_penyusutan` decimal(18,2) NOT NULL DEFAULT '0.00',
  `kondisi` enum('baik','rusak_ringan','rusak_berat') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baik',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aset_bumdes_desa_fk` (`village_id`),
  KEY `aset_bumdes_unit_usaha_id_fk` (`unit_usaha_id`),
  KEY `aset_bumdes_created_by_index` (`created_by`),
  CONSTRAINT `aset_bumdes_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `aset_bumdes_unit_usaha_id_fk` FOREIGN KEY (`unit_usaha_id`) REFERENCES `unit_usaha` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `aset_bumdes` DISABLE KEYS */;
/*!40000 ALTER TABLE `aset_bumdes` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `aturan_pangan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_pangan` enum('matang_panas','matang_dingin','kering','segar') COLLATE utf8mb4_unicode_ci NOT NULL,
  `suhu_min` decimal(14,2) DEFAULT NULL,
  `suhu_maks` decimal(14,2) DEFAULT NULL,
  `batas_menit` int DEFAULT NULL,
  `batas_menit_tanpa_suhu` int DEFAULT NULL,
  `dasar` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aturan_pangan_created_by_index` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `aturan_pangan` DISABLE KEYS */;
INSERT INTO `aturan_pangan` (`id`, `nama`, `jenis_pangan`, `suhu_min`, `suhu_maks`, `batas_menit`, `batas_menit_tanpa_suhu`, `dasar`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,'Makanan matang panas','matang_panas',60.00,NULL,240,120,'SE Kepala BGN No. 16/2026: konsumsi maksimal 4 jam sejak matang; WHO Five Keys to Safer Food: suhu bahaya 5-60 °C, maksimal 2 jam di suhu ruang',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(2,'Makanan matang dingin','matang_dingin',NULL,5.00,240,120,'SE Kepala BGN No. 16/2026: konsumsi maksimal 4 jam sejak matang; WHO Five Keys to Safer Food: suhu bahaya 5-60 °C, maksimal 2 jam di suhu ruang',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(3,'Makanan kering','kering',NULL,NULL,240,240,'SE Kepala BGN No. 16/2026: konsumsi maksimal 4 jam sejak matang; untuk produk kemasan ikuti tanggal kedaluwarsa pada label',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(4,'Buah dan pangan segar potong','segar',NULL,5.00,240,120,'SE Kepala BGN No. 16/2026: konsumsi maksimal 4 jam sejak matang; WHO Five Keys to Safer Food: suhu bahaya 5-60 °C, maksimal 2 jam di suhu ruang',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL);
/*!40000 ALTER TABLE `aturan_pangan` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `balita` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `posyandu_id` bigint unsigned NOT NULL,
  `nama` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik` text COLLATE utf8mb4_unicode_ci,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `nama_ibu` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `berat_lahir_kg` decimal(14,2) DEFAULT NULL,
  `panjang_lahir_cm` decimal(14,2) DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `balita_desa_fk` (`village_id`),
  KEY `balita_posyandu_id_fk` (`posyandu_id`),
  KEY `balita_created_by_index` (`created_by`),
  CONSTRAINT `balita_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `balita_posyandu_id_fk` FOREIGN KEY (`posyandu_id`) REFERENCES `posyandu` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `balita` DISABLE KEYS */;
/*!40000 ALTER TABLE `balita` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `batas_stok` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `gudang_id` bigint unsigned NOT NULL,
  `komoditas_id` bigint unsigned NOT NULL,
  `stok_minimum` decimal(16,3) NOT NULL,
  `stok_maksimum` decimal(16,3) DEFAULT NULL,
  `hari_peringatan` int NOT NULL DEFAULT '14',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `batas_stok_desa_fk` (`village_id`),
  KEY `batas_stok_gudang_id_fk` (`gudang_id`),
  KEY `batas_stok_komoditas_id_fk` (`komoditas_id`),
  KEY `batas_stok_created_by_index` (`created_by`),
  CONSTRAINT `batas_stok_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `batas_stok_gudang_id_fk` FOREIGN KEY (`gudang_id`) REFERENCES `gudang` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `batas_stok_komoditas_id_fk` FOREIGN KEY (`komoditas_id`) REFERENCES `komoditas` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `batas_stok` DISABLE KEYS */;
/*!40000 ALTER TABLE `batas_stok` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `batch_stok` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nomor_batch` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gudang_id` bigint unsigned NOT NULL,
  `komoditas_id` bigint unsigned NOT NULL,
  `mitra_id` bigint unsigned DEFAULT NULL,
  `panen_id` bigint unsigned DEFAULT NULL,
  `tanggal_masuk` date NOT NULL,
  `kedaluwarsa` date DEFAULT NULL,
  `mutu` enum('A','B','C') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_awal` decimal(16,3) NOT NULL,
  `sisa` decimal(16,3) NOT NULL,
  `harga_beli` decimal(18,2) NOT NULL DEFAULT '0.00',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `batch_stok_nomor_batch_unik` (`village_id`,`nomor_batch`),
  KEY `batch_stok_gudang_id_fk` (`gudang_id`),
  KEY `batch_stok_komoditas_id_fk` (`komoditas_id`),
  KEY `batch_stok_mitra_id_fk` (`mitra_id`),
  KEY `batch_stok_panen_id_fk` (`panen_id`),
  KEY `batch_stok_tanggal_idx` (`village_id`,`tanggal_masuk`),
  KEY `batch_stok_created_by_index` (`created_by`),
  CONSTRAINT `batch_stok_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `batch_stok_gudang_id_fk` FOREIGN KEY (`gudang_id`) REFERENCES `gudang` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `batch_stok_komoditas_id_fk` FOREIGN KEY (`komoditas_id`) REFERENCES `komoditas` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `batch_stok_mitra_id_fk` FOREIGN KEY (`mitra_id`) REFERENCES `mitra_lumbung` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `batch_stok_panen_id_fk` FOREIGN KEY (`panen_id`) REFERENCES `panen` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `batch_stok` DISABLE KEYS */;
/*!40000 ALTER TABLE `batch_stok` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `berita` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `jenis` enum('berita','pengumuman','potensi') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'berita',
  `kategori` enum('umum','pemerintahan','pembangunan','pertanian','ekonomi','kesehatan','pendidikan','lingkungan','sosial_budaya') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'umum',
  `judul` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ringkasan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `isi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penulis` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `terbit_pada` date NOT NULL,
  `status` enum('draf','terbit') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draf',
  `utama` tinyint(1) NOT NULL DEFAULT '0',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `berita_tanggal_idx` (`village_id`,`terbit_pada`),
  KEY `berita_status_idx` (`village_id`,`status`),
  KEY `berita_created_by_index` (`created_by`),
  KEY `berita_terbit_idx` (`status`,`terbit_pada`),
  CONSTRAINT `berita_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `berita` DISABLE KEYS */;
/*!40000 ALTER TABLE `berita` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `bukti_kasus` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `kasus_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `berkas` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bukti_kasus_desa_fk` (`village_id`),
  KEY `bukti_kasus_kasus_id_fk` (`kasus_id`),
  KEY `bukti_kasus_created_by_index` (`created_by`),
  CONSTRAINT `bukti_kasus_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `bukti_kasus_kasus_id_fk` FOREIGN KEY (`kasus_id`) REFERENCES `kasus_data` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `bukti_kasus` DISABLE KEYS */;
/*!40000 ALTER TABLE `bukti_kasus` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `bumdes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_badan_hukum` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_perdes` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_berdiri` date DEFAULT NULL,
  `modal_awal` decimal(18,2) NOT NULL DEFAULT '0.00',
  `persen_pades` decimal(14,2) NOT NULL DEFAULT '30.00',
  `telepon` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bumdes_nama_unik` (`village_id`,`nama`),
  KEY `bumdes_created_by_index` (`created_by`),
  CONSTRAINT `bumdes_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `bumdes` DISABLE KEYS */;
/*!40000 ALTER TABLE `bumdes` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `cuaca` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `curah_hujan_mm` decimal(14,2) NOT NULL,
  `suhu_min` decimal(14,2) DEFAULT NULL,
  `suhu_maks` decimal(14,2) DEFAULT NULL,
  `kelembapan` decimal(14,2) DEFAULT NULL,
  `sumber` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cuaca_tanggal_unik` (`village_id`,`tanggal`),
  KEY `cuaca_tanggal_idx` (`village_id`,`tanggal`),
  KEY `cuaca_created_by_index` (`created_by`),
  CONSTRAINT `cuaca_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `cuaca` DISABLE KEYS */;
/*!40000 ALTER TABLE `cuaca` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `dapur` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `kode_sppg` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kapasitas_porsi` int NOT NULL,
  `penanggung_jawab` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_slhs` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dapur_kode_sppg_unik` (`village_id`,`kode_sppg`),
  KEY `dapur_created_by_index` (`created_by`),
  CONSTRAINT `dapur_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `dapur` DISABLE KEYS */;
/*!40000 ALTER TABLE `dapur` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `data_eksternal` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `dataset` enum('cuaca','statistik_bps','idm','indeks_desa','sdgs') COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_wilayah` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kunci` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `periode` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nilai` decimal(14,4) DEFAULT NULL,
  `satuan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `isi` json DEFAULT NULL,
  `sumber` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `versi_data` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `diambil_pada` datetime NOT NULL,
  `checksum` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_validasi` enum('valid','tidak_valid') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'valid',
  `status_verifikasi` enum('belum','terverifikasi') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `data_eksternal_kunci_unik` (`dataset`,`kode_wilayah`,`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `data_eksternal` DISABLE KEYS */;
/*!40000 ALTER TABLE `data_eksternal` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `data_sensor` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `perangkat_id` bigint unsigned NOT NULL,
  `waktu` datetime NOT NULL,
  `parameter` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai` decimal(14,4) NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `data_sensor_perangkat_id_fk` (`perangkat_id`),
  KEY `data_sensor_tanggal_idx` (`village_id`,`waktu`),
  CONSTRAINT `data_sensor_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `data_sensor_perangkat_id_fk` FOREIGN KEY (`perangkat_id`) REFERENCES `perangkat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `data_sensor` DISABLE KEYS */;
/*!40000 ALTER TABLE `data_sensor` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `data_source_references` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pemilik` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `regulasi` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `diperiksa_pada` date NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `data_source_references_created_by_index` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `data_source_references` DISABLE KEYS */;
INSERT INTO `data_source_references` (`id`, `nama`, `pemilik`, `regulasi`, `url`, `diperiksa_pada`, `catatan`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,'Kode dan Data Wilayah Administrasi Pemerintahan','Kementerian Dalam Negeri','Kepmendagri Nomor 300.2.2-2430 Tahun 2025','https://ditjenbinaadwil.kemendagri.go.id/peraturan/keputusan-menteri-dalam-negeri-300.2.2-2430-2025-228','2026-12-30','Paket bawaan aplikasi adalah transkripsi komunitas dari proyek cahyadsn/wilayah.',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(2,'Indeks Desa','Kementerian Desa dan Pembangunan Daerah Tertinggal','Permendesa PDTT Nomor 9 Tahun 2024','https://peraturan.bpk.go.id/Details/307189/permendesa-pdtt-no-9-tahun-2024','2026-12-30',NULL,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(3,'Indeks Desa Membangun','Kementerian Desa, PDT, dan Transmigrasi','Permendesa PDTT Nomor 2 Tahun 2016 (dicabut)','https://peraturan.bpk.go.id/Download/142786/Permendesa%20Nomor%202%20Tahun%202016.pdf','2026-12-30',NULL,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(4,'SDGs Desa','Kementerian Desa dan Pembangunan Daerah Tertinggal','Permendesa PDT Nomor 13 Tahun 2025','https://peraturan.bpk.go.id/Download/405906/Permen%20Desa_dan_PDT_Nomor_13_Tahun_2025.pdf','2026-12-30','Lampiran indikator belum terbaca saat rilis disusun.',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(5,'Prakiraan cuaca kelurahan dan desa','Badan Meteorologi, Klimatologi, dan Geofisika',NULL,'https://www.bmkg.go.id/data/prakiraan-cuaca','2026-12-30',NULL,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(6,'WebAPI BPS','Badan Pusat Statistik',NULL,'https://webapi.bps.go.id/developer/','2026-12-30',NULL,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL);
/*!40000 ALTER TABLE `data_source_references` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `distribusi_pangan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `komoditas_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `arah` enum('masuk_desa','keluar_desa','bantuan_warga') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_kg` decimal(16,3) NOT NULL,
  `tujuan` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `distribusi_pangan_komoditas_id_fk` (`komoditas_id`),
  KEY `distribusi_pangan_tanggal_idx` (`village_id`,`tanggal`),
  KEY `distribusi_pangan_created_by_index` (`created_by`),
  CONSTRAINT `distribusi_pangan_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `distribusi_pangan_komoditas_id_fk` FOREIGN KEY (`komoditas_id`) REFERENCES `komoditas` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `distribusi_pangan` DISABLE KEYS */;
/*!40000 ALTER TABLE `distribusi_pangan` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `dokumen_penduduk` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `penduduk_id` bigint unsigned NOT NULL,
  `jenis` enum('ktp','kk','akta_kelahiran','akta_perkawinan','akta_kematian','surat_pindah','pendukung') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor` text COLLATE utf8mb4_unicode_ci,
  `tanggal_terbit` date DEFAULT NULL,
  `berkas` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `simpan_sampai` date DEFAULT NULL,
  `status_verifikasi` enum('belum','sesuai','tidak_sesuai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `dokumen_penduduk_desa_fk` (`village_id`),
  KEY `dokumen_penduduk_penduduk_id_fk` (`penduduk_id`),
  KEY `dokumen_penduduk_created_by_index` (`created_by`),
  CONSTRAINT `dokumen_penduduk_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `dokumen_penduduk_penduduk_id_fk` FOREIGN KEY (`penduduk_id`) REFERENCES `penduduk` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `dokumen_penduduk` DISABLE KEYS */;
/*!40000 ALTER TABLE `dokumen_penduduk` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `dokumen_publik` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `jenis` enum('perdes','perkades','sk','sop','persyaratan_layanan','laporan','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun` int DEFAULT NULL,
  `isi_teks` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `berkas` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `akses` enum('publik','internal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'publik',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `dokumen_publik_desa_fk` (`village_id`),
  KEY `dokumen_publik_created_by_index` (`created_by`),
  CONSTRAINT `dokumen_publik_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `dokumen_publik` DISABLE KEYS */;
/*!40000 ALTER TABLE `dokumen_publik` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `dugaan_duplikat` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `penduduk_a_id` bigint unsigned NOT NULL,
  `penduduk_b_id` bigint unsigned NOT NULL,
  `skor` decimal(14,2) NOT NULL,
  `kategori` enum('identik','tinggi','sedang','rendah') COLLATE utf8mb4_unicode_ci NOT NULL,
  `rincian` json DEFAULT NULL,
  `status` enum('baru','diperiksa','bukan_duplikat','koreksi_diajukan','disetujui') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baru',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `diperiksa_oleh` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `diperiksa_pada` datetime DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dugaan_duplikat_pasangan_unik` (`penduduk_a_id`,`penduduk_b_id`),
  KEY `dugaan_duplikat_penduduk_b_id_fk` (`penduduk_b_id`),
  KEY `dugaan_duplikat_status_idx` (`village_id`,`status`),
  KEY `dugaan_duplikat_created_by_index` (`created_by`),
  CONSTRAINT `dugaan_duplikat_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `dugaan_duplikat_penduduk_a_id_fk` FOREIGN KEY (`penduduk_a_id`) REFERENCES `penduduk` (`id`) ON DELETE CASCADE,
  CONSTRAINT `dugaan_duplikat_penduduk_b_id_fk` FOREIGN KEY (`penduduk_b_id`) REFERENCES `penduduk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `dugaan_duplikat` DISABLE KEYS */;
/*!40000 ALTER TABLE `dugaan_duplikat` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `evaluasi_mbg` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `surat_jalan_id` bigint unsigned NOT NULL,
  `sekolah_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `nilai_rasa` int NOT NULL,
  `nilai_mutu` int NOT NULL,
  `sisa_porsi` int NOT NULL DEFAULT '0',
  `keluhan` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `evaluasi_mbg_surat_jalan_id_fk` (`surat_jalan_id`),
  KEY `evaluasi_mbg_sekolah_id_fk` (`sekolah_id`),
  KEY `evaluasi_mbg_tanggal_idx` (`village_id`,`tanggal`),
  KEY `evaluasi_mbg_created_by_index` (`created_by`),
  CONSTRAINT `evaluasi_mbg_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `evaluasi_mbg_sekolah_id_fk` FOREIGN KEY (`sekolah_id`) REFERENCES `sekolah` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `evaluasi_mbg_surat_jalan_id_fk` FOREIGN KEY (`surat_jalan_id`) REFERENCES `surat_jalan` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `evaluasi_mbg` DISABLE KEYS */;
/*!40000 ALTER TABLE `evaluasi_mbg` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `fasilitas_kesehatan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('puskesmas','pustu','polindes','klinik','rumah_sakit') COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fasilitas_kesehatan_desa_fk` (`village_id`),
  KEY `fasilitas_kesehatan_created_by_index` (`created_by`),
  CONSTRAINT `fasilitas_kesehatan_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `fasilitas_kesehatan` DISABLE KEYS */;
/*!40000 ALTER TABLE `fasilitas_kesehatan` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `galeri` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `judul` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `galeri_desa_fk` (`village_id`),
  KEY `galeri_created_by_index` (`created_by`),
  CONSTRAINT `galeri_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `galeri` DISABLE KEYS */;
/*!40000 ALTER TABLE `galeri` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `gudang` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kapasitas_kg` decimal(16,3) NOT NULL,
  `penanggung_jawab` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kondisi` enum('baik','perlu_perbaikan','rusak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baik',
  `alamat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `gudang_nama_unik` (`village_id`,`nama`),
  KEY `gudang_created_by_index` (`created_by`),
  CONSTRAINT `gudang_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `gudang` DISABLE KEYS */;
/*!40000 ALTER TABLE `gudang` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `hama` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `lahan_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_hama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tingkat` enum('ringan','sedang','berat','puso') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tindakan` text COLLATE utf8mb4_unicode_ci,
  `foto` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `hama_lahan_id_fk` (`lahan_id`),
  KEY `hama_tanggal_idx` (`village_id`,`tanggal`),
  KEY `hama_created_by_index` (`created_by`),
  CONSTRAINT `hama_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `hama_lahan_id_fk` FOREIGN KEY (`lahan_id`) REFERENCES `lahan` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `hama` DISABLE KEYS */;
/*!40000 ALTER TABLE `hama` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `harga_pangan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `komoditas_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `harga` decimal(18,2) NOT NULL,
  `lokasi` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sumber` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `harga_pangan_komoditas_id_fk` (`komoditas_id`),
  KEY `harga_pangan_tanggal_idx` (`village_id`,`tanggal`),
  KEY `harga_pangan_created_by_index` (`created_by`),
  CONSTRAINT `harga_pangan_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `harga_pangan_komoditas_id_fk` FOREIGN KEY (`komoditas_id`) REFERENCES `komoditas` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `harga_pangan` DISABLE KEYS */;
/*!40000 ALTER TABLE `harga_pangan` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `hasil_ai` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `jenis` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `metode` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sumber` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `periode` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah_data` int NOT NULL,
  `mae` decimal(14,4) DEFAULT NULL,
  `mape` decimal(14,2) DEFAULT NULL,
  `status` enum('berhasil','data_kurang','gagal') COLLATE utf8mb4_unicode_ci NOT NULL,
  `hasil` json DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `hasil_ai_status_idx` (`village_id`,`status`),
  KEY `hasil_ai_created_by_index` (`created_by`),
  CONSTRAINT `hasil_ai_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `hasil_ai` DISABLE KEYS */;
/*!40000 ALTER TABLE `hasil_ai` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `ibu` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `posyandu_id` bigint unsigned NOT NULL,
  `nama` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik` text COLLATE utf8mb4_unicode_ci,
  `tanggal_lahir` date DEFAULT NULL,
  `status` enum('hamil','menyusui','selesai') COLLATE utf8mb4_unicode_ci NOT NULL,
  `hpht` date DEFAULT NULL,
  `perkiraan_lahir` date DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ibu_posyandu_id_fk` (`posyandu_id`),
  KEY `ibu_status_idx` (`village_id`,`status`),
  KEY `ibu_created_by_index` (`created_by`),
  CONSTRAINT `ibu_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ibu_posyandu_id_fk` FOREIGN KEY (`posyandu_id`) REFERENCES `posyandu` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `ibu` DISABLE KEYS */;
/*!40000 ALTER TABLE `ibu` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `imunisasi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `balita_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_vaksin` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dosis_ke` int NOT NULL DEFAULT '1',
  `petugas` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `imunisasi_balita_id_fk` (`balita_id`),
  KEY `imunisasi_tanggal_idx` (`village_id`,`tanggal`),
  KEY `imunisasi_created_by_index` (`created_by`),
  CONSTRAINT `imunisasi_balita_id_fk` FOREIGN KEY (`balita_id`) REFERENCES `balita` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `imunisasi_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `imunisasi` DISABLE KEYS */;
/*!40000 ALTER TABLE `imunisasi` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `intervensi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `balita_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jenis` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pelaksana` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hasil` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `intervensi_balita_id_fk` (`balita_id`),
  KEY `intervensi_tanggal_idx` (`village_id`,`tanggal`),
  KEY `intervensi_created_by_index` (`created_by`),
  CONSTRAINT `intervensi_balita_id_fk` FOREIGN KEY (`balita_id`) REFERENCES `balita` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `intervensi_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `intervensi` DISABLE KEYS */;
/*!40000 ALTER TABLE `intervensi` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `inventaris` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `external_id` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `golongan` enum('tanah','peralatan','gedung','jalan','aset_tetap_lain','konstruksi') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_barang` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_barang` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun` int DEFAULT NULL,
  `asal` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `harga` decimal(18,2) DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `inventaris_ext_unik` (`village_id`,`external_id`),
  KEY `inventaris_created_by_index` (`created_by`),
  CONSTRAINT `inventaris_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `inventaris` DISABLE KEYS */;
/*!40000 ALTER TABLE `inventaris` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `jadwal_makan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `sekolah_id` bigint unsigned NOT NULL,
  `hari` enum('senin','selasa','rabu','kamis','jumat','sabtu') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam` time NOT NULL,
  `jumlah_porsi` int NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jadwal_makan_desa_fk` (`village_id`),
  KEY `jadwal_makan_sekolah_id_fk` (`sekolah_id`),
  KEY `jadwal_makan_created_by_index` (`created_by`),
  CONSTRAINT `jadwal_makan_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `jadwal_makan_sekolah_id_fk` FOREIGN KEY (`sekolah_id`) REFERENCES `sekolah` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `jadwal_makan` DISABLE KEYS */;
/*!40000 ALTER TABLE `jadwal_makan` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `jadwal_posyandu` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `posyandu_id` bigint unsigned NOT NULL,
  `waktu` datetime NOT NULL,
  `kegiatan` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jadwal_posyandu_posyandu_id_fk` (`posyandu_id`),
  KEY `jadwal_posyandu_tanggal_idx` (`village_id`,`waktu`),
  KEY `jadwal_posyandu_created_by_index` (`created_by`),
  CONSTRAINT `jadwal_posyandu_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `jadwal_posyandu_posyandu_id_fk` FOREIGN KEY (`posyandu_id`) REFERENCES `posyandu` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `jadwal_posyandu` DISABLE KEYS */;
/*!40000 ALTER TABLE `jadwal_posyandu` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `jurnal` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nomor` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_usaha_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sumber` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total` decimal(18,2) NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `jurnal_nomor_unik` (`village_id`,`nomor`),
  KEY `jurnal_unit_usaha_id_fk` (`unit_usaha_id`),
  KEY `jurnal_tanggal_idx` (`village_id`,`tanggal`),
  KEY `jurnal_created_by_index` (`created_by`),
  CONSTRAINT `jurnal_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `jurnal_unit_usaha_id_fk` FOREIGN KEY (`unit_usaha_id`) REFERENCES `unit_usaha` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `jurnal` DISABLE KEYS */;
/*!40000 ALTER TABLE `jurnal` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `jurnal_detail` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `jurnal_id` bigint unsigned NOT NULL,
  `akun_id` bigint unsigned NOT NULL,
  `debit` decimal(18,2) NOT NULL DEFAULT '0.00',
  `kredit` decimal(18,2) NOT NULL DEFAULT '0.00',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jurnal_detail_desa_fk` (`village_id`),
  KEY `jurnal_detail_jurnal_id_fk` (`jurnal_id`),
  KEY `jurnal_detail_akun_id_fk` (`akun_id`),
  KEY `jurnal_detail_created_by_index` (`created_by`),
  CONSTRAINT `jurnal_detail_akun_id_fk` FOREIGN KEY (`akun_id`) REFERENCES `akun` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `jurnal_detail_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `jurnal_detail_jurnal_id_fk` FOREIGN KEY (`jurnal_id`) REFERENCES `jurnal` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `jurnal_detail` DISABLE KEYS */;
/*!40000 ALTER TABLE `jurnal_detail` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `kader` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `posyandu_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kader_desa_fk` (`village_id`),
  KEY `kader_posyandu_id_fk` (`posyandu_id`),
  KEY `kader_created_by_index` (`created_by`),
  CONSTRAINT `kader_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `kader_posyandu_id_fk` FOREIGN KEY (`posyandu_id`) REFERENCES `posyandu` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `kader` DISABLE KEYS */;
/*!40000 ALTER TABLE `kader` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `kasus_data` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nomor` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('nik_tidak_valid','nik_duplikat','kk_bermasalah','data_tidak_lengkap','data_tidak_konsisten','kode_wilayah_tidak_valid','konflik_opensid','dokumen_tidak_lengkap','data_tidak_mutakhir','belum_diverifikasi','anomali_tanggal') COLLATE utf8mb4_unicode_ci NOT NULL,
  `prioritas` enum('rendah','sedang','tinggi','mendesak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sedang',
  `status` enum('open','assigned','in_review','waiting_for_evidence','proposed_correction','approved','rejected','resolved','closed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `uraian` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `penduduk_id` bigint unsigned DEFAULT NULL,
  `duplikat_id` bigint unsigned DEFAULT NULL,
  `petugas_id` int DEFAULT NULL,
  `petugas` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tenggat` date DEFAULT NULL,
  `kolom_koreksi` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nilai_usulan` text COLLATE utf8mb4_unicode_ci,
  `dasar_usulan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jalur_koreksi` enum('lokal','opensid','dukcapil') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `selesai_pada` datetime DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kasus_data_nomor_unik` (`village_id`,`nomor`),
  KEY `kasus_data_penduduk_id_fk` (`penduduk_id`),
  KEY `kasus_data_duplikat_id_fk` (`duplikat_id`),
  KEY `kasus_data_status_idx` (`village_id`,`status`),
  KEY `kasus_data_created_by_index` (`created_by`),
  CONSTRAINT `kasus_data_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `kasus_data_duplikat_id_fk` FOREIGN KEY (`duplikat_id`) REFERENCES `dugaan_duplikat` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `kasus_data_penduduk_id_fk` FOREIGN KEY (`penduduk_id`) REFERENCES `penduduk` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `kasus_data` DISABLE KEYS */;
/*!40000 ALTER TABLE `kasus_data` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `kategori_pengaduan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_hari` int NOT NULL DEFAULT '7',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kategori_pengaduan_nama_unik` (`village_id`,`nama`),
  KEY `kategori_pengaduan_created_by_index` (`created_by`),
  CONSTRAINT `kategori_pengaduan_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `kategori_pengaduan` DISABLE KEYS */;
/*!40000 ALTER TABLE `kategori_pengaduan` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `kategori_produk` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kategori_produk_nama_unik` (`village_id`,`nama`),
  KEY `kategori_produk_created_by_index` (`created_by`),
  CONSTRAINT `kategori_produk_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `kategori_produk` DISABLE KEYS */;
/*!40000 ALTER TABLE `kategori_produk` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `kebutuhan_pangan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `komoditas_id` bigint unsigned NOT NULL,
  `tahun` int NOT NULL,
  `jumlah_penduduk` int NOT NULL,
  `konsumsi_kg_kapita_tahun` decimal(14,2) NOT NULL,
  `sumber` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kebutuhan_pangan_desa_fk` (`village_id`),
  KEY `kebutuhan_pangan_komoditas_id_fk` (`komoditas_id`),
  KEY `kebutuhan_pangan_created_by_index` (`created_by`),
  CONSTRAINT `kebutuhan_pangan_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `kebutuhan_pangan_komoditas_id_fk` FOREIGN KEY (`komoditas_id`) REFERENCES `komoditas` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `kebutuhan_pangan` DISABLE KEYS */;
/*!40000 ALTER TABLE `kebutuhan_pangan` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `kelas_agregat` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `sekolah_id` bigint unsigned NOT NULL,
  `tahun_ajaran` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kelas` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `siswa_laki` int NOT NULL DEFAULT '0',
  `siswa_perempuan` int NOT NULL DEFAULT '0',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kelas_agregat_desa_fk` (`village_id`),
  KEY `kelas_agregat_sekolah_id_fk` (`sekolah_id`),
  KEY `kelas_agregat_created_by_index` (`created_by`),
  CONSTRAINT `kelas_agregat_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `kelas_agregat_sekolah_id_fk` FOREIGN KEY (`sekolah_id`) REFERENCES `sekolah` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `kelas_agregat` DISABLE KEYS */;
/*!40000 ALTER TABLE `kelas_agregat` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `kelompok_tani` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ketua` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun_berdiri` int DEFAULT NULL,
  `kelas` enum('pemula','lanjut','madya','utama') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kelompok_tani_nama_unik` (`village_id`,`nama`),
  KEY `kelompok_tani_created_by_index` (`created_by`),
  CONSTRAINT `kelompok_tani_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `kelompok_tani` DISABLE KEYS */;
/*!40000 ALTER TABLE `kelompok_tani` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `keluarga` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `no_kk` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_kk_hash` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kepala_keluarga` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `dusun` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rw` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rt` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_pos` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('aktif','pindah','bubar') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `status_kesejahteraan` enum('miskin','rentan','tidak_miskin','belum_didata') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_didata',
  `sumber_kesejahteraan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penerima_bansos` enum('ya','tidak','belum_didata') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_didata',
  `air_minum_layak` enum('ya','tidak','belum_didata') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_didata',
  `sanitasi_layak` enum('ya','tidak','belum_didata') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_didata',
  `listrik` enum('ya','tidak','belum_didata') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_didata',
  `external_id` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `keluarga_no_kk_hash_unik` (`village_id`,`no_kk_hash`),
  UNIQUE KEY `keluarga_ext_unik` (`village_id`,`external_id`),
  KEY `keluarga_status_idx` (`village_id`,`status`),
  KEY `keluarga_created_by_index` (`created_by`),
  CONSTRAINT `keluarga_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `keluarga` DISABLE KEYS */;
/*!40000 ALTER TABLE `keluarga` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `komoditas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` enum('pangan_pokok','sayur','buah','protein_hewani','protein_nabati','bumbu','perkebunan','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `satuan` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'kg',
  `metode_keluar` enum('FIFO','FEFO') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'FEFO',
  `umur_simpan_hari` int DEFAULT NULL,
  `olahan_id` bigint unsigned DEFAULT NULL,
  `rendemen_persen` decimal(14,2) DEFAULT NULL,
  `sumber_rendemen` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `energi_kkal` decimal(14,2) DEFAULT NULL,
  `protein_g` decimal(14,2) DEFAULT NULL,
  `lemak_g` decimal(14,2) DEFAULT NULL,
  `karbohidrat_g` decimal(14,2) DEFAULT NULL,
  `sumber_data` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `komoditas_kode_unik` (`kode`),
  KEY `komoditas_olahan_id_fk` (`olahan_id`),
  KEY `komoditas_created_by_index` (`created_by`),
  CONSTRAINT `komoditas_olahan_id_fk` FOREIGN KEY (`olahan_id`) REFERENCES `komoditas` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `komoditas` DISABLE KEYS */;
INSERT INTO `komoditas` (`id`, `kode`, `nama`, `kategori`, `satuan`, `metode_keluar`, `umur_simpan_hari`, `olahan_id`, `rendemen_persen`, `sumber_rendemen`, `energi_kkal`, `protein_g`, `lemak_g`, `karbohidrat_g`, `sumber_data`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,'BRS','Beras','pangan_pokok','kg','FIFO',180,NULL,NULL,NULL,357.00,8.40,1.70,77.10,'TKPI 2017, Kementerian Kesehatan RI, kode AR001',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(2,'GKG','Gabah kering giling','pangan_pokok','kg','FIFO',365,1,64.02,'BPS, Konversi Gabah ke Beras (SKGB) 2018, angka nasional',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(3,'JGG','Jagung pipil kering','pangan_pokok','kg','FIFO',180,NULL,NULL,NULL,366.00,9.80,7.30,69.10,'TKPI 2017, Kementerian Kesehatan RI, kode AR016',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(4,'SGK','Singkong','pangan_pokok','kg','FEFO',5,NULL,NULL,NULL,154.00,1.00,0.30,36.80,'TKPI 2017, Kementerian Kesehatan RI, kode BR016',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(5,'KDL','Kedelai','protein_nabati','kg','FIFO',180,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(6,'BYM','Bayam','sayur','kg','FEFO',3,NULL,NULL,NULL,16.00,0.90,0.40,2.90,'TKPI 2017, Kementerian Kesehatan RI, kode DR008',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(7,'WRT','Wortel','sayur','kg','FEFO',14,NULL,NULL,NULL,36.00,1.00,0.60,7.90,'TKPI 2017, Kementerian Kesehatan RI, kode DR166',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(8,'TMT','Tomat','sayur','kg','FEFO',7,NULL,NULL,NULL,24.00,1.30,0.50,4.70,'TKPI 2017, Kementerian Kesehatan RI, kode DR161',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(9,'CBM','Cabai merah','bumbu','kg','FEFO',7,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(10,'BWM','Bawang merah','bumbu','kg','FEFO',60,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(11,'PSG','Pisang ambon','buah','kg','FEFO',7,NULL,NULL,NULL,108.00,1.00,0.80,24.30,'TKPI 2017, Kementerian Kesehatan RI, kode ER074',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(12,'TPE','Tempe','protein_nabati','kg','FEFO',3,NULL,NULL,NULL,201.00,20.80,8.80,13.50,'TKPI 2017, Kementerian Kesehatan RI, kode CP077',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(13,'THU','Tahu','protein_nabati','kg','FEFO',3,NULL,NULL,NULL,80.00,10.90,4.70,0.80,'TKPI 2017, Kementerian Kesehatan RI, kode CP061',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(14,'TLR','Telur ayam','protein_hewani','kg','FEFO',21,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(15,'AYM','Daging ayam','protein_hewani','kg','FEFO',3,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(16,'LLE','Ikan lele','protein_hewani','kg','FEFO',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(17,'SWT','Kelapa sawit (TBS)','perkebunan','kg','FEFO',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(18,'KRT','Karet','perkebunan','kg','FIFO',365,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL);
/*!40000 ALTER TABLE `komoditas` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `konsumsi_pangan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `komoditas_id` bigint unsigned NOT NULL,
  `periode` date NOT NULL,
  `jumlah_kg` decimal(16,3) NOT NULL,
  `jumlah_responden` int DEFAULT NULL,
  `metode` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `konsumsi_pangan_komoditas_id_fk` (`komoditas_id`),
  KEY `konsumsi_pangan_tanggal_idx` (`village_id`,`periode`),
  KEY `konsumsi_pangan_created_by_index` (`created_by`),
  CONSTRAINT `konsumsi_pangan_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `konsumsi_pangan_komoditas_id_fk` FOREIGN KEY (`komoditas_id`) REFERENCES `komoditas` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `konsumsi_pangan` DISABLE KEYS */;
/*!40000 ALTER TABLE `konsumsi_pangan` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `lahan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `petani_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_lahan` enum('sawah_irigasi','sawah_tadah_hujan','tegalan','kebun','pekarangan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_kelola` enum('milik','sewa','bagi_hasil','pinjam') COLLATE utf8mb4_unicode_ci NOT NULL,
  `luas_ha` decimal(14,4) NOT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `batas` json DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lahan_desa_fk` (`village_id`),
  KEY `lahan_petani_id_fk` (`petani_id`),
  KEY `lahan_created_by_index` (`created_by`),
  CONSTRAINT `lahan_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `lahan_petani_id_fk` FOREIGN KEY (`petani_id`) REFERENCES `petani` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `lahan` DISABLE KEYS */;
/*!40000 ALTER TABLE `lahan` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `layanan_surat` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `external_id` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal` date NOT NULL,
  `jenis_surat` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_surat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penandatangan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('konsep','verifikasi','selesai','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `layanan_surat_ext_unik` (`village_id`,`external_id`),
  KEY `layanan_surat_tanggal_idx` (`village_id`,`tanggal`),
  KEY `layanan_surat_status_idx` (`village_id`,`status`),
  KEY `layanan_surat_created_by_index` (`created_by`),
  CONSTRAINT `layanan_surat_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `layanan_surat` DISABLE KEYS */;
/*!40000 ALTER TABLE `layanan_surat` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `menu_bahan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `menu_mbg_id` bigint unsigned NOT NULL,
  `komoditas_id` bigint unsigned NOT NULL,
  `gram_per_porsi` decimal(14,2) NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `menu_bahan_desa_fk` (`village_id`),
  KEY `menu_bahan_menu_mbg_id_fk` (`menu_mbg_id`),
  KEY `menu_bahan_komoditas_id_fk` (`komoditas_id`),
  KEY `menu_bahan_created_by_index` (`created_by`),
  CONSTRAINT `menu_bahan_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `menu_bahan_komoditas_id_fk` FOREIGN KEY (`komoditas_id`) REFERENCES `komoditas` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `menu_bahan_menu_mbg_id_fk` FOREIGN KEY (`menu_mbg_id`) REFERENCES `menu_mbg` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `menu_bahan` DISABLE KEYS */;
/*!40000 ALTER TABLE `menu_bahan` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `menu_mbg` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_pangan` enum('matang_panas','matang_dingin','kering','segar') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'matang_panas',
  `sasaran` enum('paud','sd','smp','sma','balita','ibu') COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `menu_mbg_nama_unik` (`village_id`,`nama`),
  KEY `menu_mbg_created_by_index` (`created_by`),
  CONSTRAINT `menu_mbg_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `menu_mbg` DISABLE KEYS */;
/*!40000 ALTER TABLE `menu_mbg` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `mitra_bumdes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('supplier','pelanggan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mitra_bumdes_desa_fk` (`village_id`),
  KEY `mitra_bumdes_created_by_index` (`created_by`),
  CONSTRAINT `mitra_bumdes_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `mitra_bumdes` DISABLE KEYS */;
/*!40000 ALTER TABLE `mitra_bumdes` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `mitra_lumbung` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('petani','supplier','penerima','bumdes','dapur_mbg') COLLATE utf8mb4_unicode_ci NOT NULL,
  `petani_id` bigint unsigned DEFAULT NULL,
  `telepon` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mitra_lumbung_desa_fk` (`village_id`),
  KEY `mitra_lumbung_petani_id_fk` (`petani_id`),
  KEY `mitra_lumbung_created_by_index` (`created_by`),
  CONSTRAINT `mitra_lumbung_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `mitra_lumbung_petani_id_fk` FOREIGN KEY (`petani_id`) REFERENCES `petani` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `mitra_lumbung` DISABLE KEYS */;
/*!40000 ALTER TABLE `mitra_lumbung` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `mutasi_produk` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nomor` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `produk_id` bigint unsigned NOT NULL,
  `jenis` enum('pembelian','penjualan','retur','pembatalan','opname','pesanan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` decimal(16,3) NOT NULL,
  `saldo` decimal(16,3) NOT NULL,
  `nilai` decimal(18,2) NOT NULL,
  `keterangan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mutasi_produk_produk_id_fk` (`produk_id`),
  KEY `mutasi_produk_tanggal_idx` (`village_id`,`tanggal`),
  KEY `mutasi_produk_created_by_index` (`created_by`),
  CONSTRAINT `mutasi_produk_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `mutasi_produk_produk_id_fk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `mutasi_produk` DISABLE KEYS */;
/*!40000 ALTER TABLE `mutasi_produk` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `mutasi_stok` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nomor` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `jenis` enum('masuk','keluar','transfer_masuk','transfer_keluar','opname') COLLATE utf8mb4_unicode_ci NOT NULL,
  `gudang_id` bigint unsigned NOT NULL,
  `komoditas_id` bigint unsigned NOT NULL,
  `batch_id` bigint unsigned NOT NULL,
  `mitra_id` bigint unsigned DEFAULT NULL,
  `jumlah` decimal(16,3) NOT NULL,
  `saldo` decimal(16,3) NOT NULL,
  `harga` decimal(18,2) NOT NULL DEFAULT '0.00',
  `keterangan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mutasi_stok_gudang_id_fk` (`gudang_id`),
  KEY `mutasi_stok_komoditas_id_fk` (`komoditas_id`),
  KEY `mutasi_stok_batch_id_fk` (`batch_id`),
  KEY `mutasi_stok_mitra_id_fk` (`mitra_id`),
  KEY `mutasi_stok_tanggal_idx` (`village_id`,`tanggal`),
  KEY `mutasi_stok_created_by_index` (`created_by`),
  CONSTRAINT `mutasi_stok_batch_id_fk` FOREIGN KEY (`batch_id`) REFERENCES `batch_stok` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `mutasi_stok_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `mutasi_stok_gudang_id_fk` FOREIGN KEY (`gudang_id`) REFERENCES `gudang` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `mutasi_stok_komoditas_id_fk` FOREIGN KEY (`komoditas_id`) REFERENCES `komoditas` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `mutasi_stok_mitra_id_fk` FOREIGN KEY (`mitra_id`) REFERENCES `mitra_lumbung` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `mutasi_stok` DISABLE KEYS */;
/*!40000 ALTER TABLE `mutasi_stok` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `nilai_mutu` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `cakupan` enum('individu','keluarga','rt','rw','dusun','desa') COLLATE utf8mb4_unicode_ci NOT NULL,
  `kunci` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penduduk_id` bigint unsigned DEFAULT NULL,
  `periode` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `completeness` decimal(14,2) DEFAULT NULL,
  `accuracy` decimal(14,2) DEFAULT NULL,
  `consistency` decimal(14,2) DEFAULT NULL,
  `uniqueness` decimal(14,2) DEFAULT NULL,
  `validity` decimal(14,2) DEFAULT NULL,
  `timeliness` decimal(14,2) DEFAULT NULL,
  `skor` decimal(14,2) DEFAULT NULL,
  `bobot_terukur` decimal(14,2) DEFAULT NULL,
  `kelas` enum('sangat_baik','baik','cukup','kurang','kritis','belum_terverifikasi') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_data` int NOT NULL DEFAULT '1',
  `dihitung_pada` datetime NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nilai_mutu_acuan_unik` (`village_id`,`cakupan`,`kunci`,`periode`),
  KEY `nilai_mutu_penduduk_id_fk` (`penduduk_id`),
  KEY `nilai_mutu_tanggal_idx` (`village_id`,`dihitung_pada`),
  CONSTRAINT `nilai_mutu_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `nilai_mutu_penduduk_id_fk` FOREIGN KEY (`penduduk_id`) REFERENCES `penduduk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `nilai_mutu` DISABLE KEYS */;
/*!40000 ALTER TABLE `nilai_mutu` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `objek_peta` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lapisan` enum('batas_desa','batas_dusun','batas_rw','batas_rt','kantor_desa','jalan','jembatan','irigasi','fasilitas_umum','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `geometri` json NOT NULL,
  `luas_m2` decimal(14,2) DEFAULT NULL,
  `panjang_m` decimal(14,2) DEFAULT NULL,
  `warna` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#0f766e',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `publik` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `objek_peta_desa_fk` (`village_id`),
  KEY `objek_peta_created_by_index` (`created_by`),
  CONSTRAINT `objek_peta_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `objek_peta` DISABLE KEYS */;
/*!40000 ALTER TABLE `objek_peta` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `panen` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `tanam_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jumlah_kg` decimal(16,3) NOT NULL,
  `mutu` enum('A','B','C') COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_kg` decimal(18,2) NOT NULL DEFAULT '0.00',
  `pendapatan` decimal(18,2) NOT NULL DEFAULT '0.00',
  `foto` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `panen_tanam_id_fk` (`tanam_id`),
  KEY `panen_tanggal_idx` (`village_id`,`tanggal`),
  KEY `panen_created_by_index` (`created_by`),
  CONSTRAINT `panen_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `panen_tanam_id_fk` FOREIGN KEY (`tanam_id`) REFERENCES `tanam` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `panen` DISABLE KEYS */;
/*!40000 ALTER TABLE `panen` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `pemasok_mbg` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('petani','lumbung','bumdes','umkm','luar_desa') COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pemasok_mbg_desa_fk` (`village_id`),
  KEY `pemasok_mbg_created_by_index` (`created_by`),
  CONSTRAINT `pemasok_mbg_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `pemasok_mbg` DISABLE KEYS */;
/*!40000 ALTER TABLE `pemasok_mbg` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `pembelian` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nomor` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_usaha_id` bigint unsigned NOT NULL,
  `mitra_id` bigint unsigned DEFAULT NULL,
  `tanggal` date NOT NULL,
  `metode` enum('tunai','utang') COLLATE utf8mb4_unicode_ci NOT NULL,
  `total` decimal(18,2) NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pembelian_nomor_unik` (`village_id`,`nomor`),
  KEY `pembelian_unit_usaha_id_fk` (`unit_usaha_id`),
  KEY `pembelian_mitra_id_fk` (`mitra_id`),
  KEY `pembelian_tanggal_idx` (`village_id`,`tanggal`),
  KEY `pembelian_created_by_index` (`created_by`),
  CONSTRAINT `pembelian_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pembelian_mitra_id_fk` FOREIGN KEY (`mitra_id`) REFERENCES `mitra_bumdes` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pembelian_unit_usaha_id_fk` FOREIGN KEY (`unit_usaha_id`) REFERENCES `unit_usaha` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `pembelian` DISABLE KEYS */;
/*!40000 ALTER TABLE `pembelian` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `pembelian_item` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `pembelian_id` bigint unsigned NOT NULL,
  `produk_id` bigint unsigned NOT NULL,
  `jumlah` decimal(16,3) NOT NULL,
  `harga` decimal(18,2) NOT NULL,
  `subtotal` decimal(18,2) NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pembelian_item_desa_fk` (`village_id`),
  KEY `pembelian_item_pembelian_id_fk` (`pembelian_id`),
  KEY `pembelian_item_produk_id_fk` (`produk_id`),
  KEY `pembelian_item_created_by_index` (`created_by`),
  CONSTRAINT `pembelian_item_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pembelian_item_pembelian_id_fk` FOREIGN KEY (`pembelian_id`) REFERENCES `pembelian` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pembelian_item_produk_id_fk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `pembelian_item` DISABLE KEYS */;
/*!40000 ALTER TABLE `pembelian_item` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `pemeliharaan_aset` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `aset_bumdes_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `uraian` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `biaya` decimal(18,2) NOT NULL DEFAULT '0.00',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pemeliharaan_aset_aset_bumdes_id_fk` (`aset_bumdes_id`),
  KEY `pemeliharaan_aset_tanggal_idx` (`village_id`,`tanggal`),
  KEY `pemeliharaan_aset_created_by_index` (`created_by`),
  CONSTRAINT `pemeliharaan_aset_aset_bumdes_id_fk` FOREIGN KEY (`aset_bumdes_id`) REFERENCES `aset_bumdes` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pemeliharaan_aset_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `pemeliharaan_aset` DISABLE KEYS */;
/*!40000 ALTER TABLE `pemeliharaan_aset` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `pemeriksaan_balita` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `balita_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `berat_kg` decimal(14,2) NOT NULL,
  `tinggi_cm` decimal(14,2) NOT NULL,
  `cara_ukur` enum('telentang','berdiri') COLLATE utf8mb4_unicode_ci NOT NULL,
  `lingkar_kepala_cm` decimal(14,2) DEFAULT NULL,
  `lila_cm` decimal(14,2) DEFAULT NULL,
  `usia_bulan` int DEFAULT NULL,
  `z_bbu` decimal(14,2) DEFAULT NULL,
  `z_tbu` decimal(14,2) DEFAULT NULL,
  `z_bbtb` decimal(14,2) DEFAULT NULL,
  `indikasi_bbu` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `indikasi_tbu` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `indikasi_bbtb` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `perlu_tinjauan` tinyint(1) NOT NULL DEFAULT '0',
  `ditinjau_oleh` int DEFAULT NULL,
  `catatan_tinjauan` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pemeriksaan_balita_balita_id_fk` (`balita_id`),
  KEY `pemeriksaan_balita_tanggal_idx` (`village_id`,`tanggal`),
  KEY `pemeriksaan_balita_created_by_index` (`created_by`),
  CONSTRAINT `pemeriksaan_balita_balita_id_fk` FOREIGN KEY (`balita_id`) REFERENCES `balita` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pemeriksaan_balita_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `pemeriksaan_balita` DISABLE KEYS */;
/*!40000 ALTER TABLE `pemeriksaan_balita` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `pemeriksaan_ibu` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `ibu_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `berat_kg` decimal(14,2) DEFAULT NULL,
  `tekanan_darah` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lila_cm` decimal(14,2) DEFAULT NULL,
  `tinggi_fundus_cm` decimal(14,2) DEFAULT NULL,
  `tablet_fe` int DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pemeriksaan_ibu_ibu_id_fk` (`ibu_id`),
  KEY `pemeriksaan_ibu_tanggal_idx` (`village_id`,`tanggal`),
  KEY `pemeriksaan_ibu_created_by_index` (`created_by`),
  CONSTRAINT `pemeriksaan_ibu_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pemeriksaan_ibu_ibu_id_fk` FOREIGN KEY (`ibu_id`) REFERENCES `ibu` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `pemeriksaan_ibu` DISABLE KEYS */;
/*!40000 ALTER TABLE `pemeriksaan_ibu` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `penduduk` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nik` text COLLATE utf8mb4_unicode_ci,
  `nik_hash` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `agama` enum('islam','kristen','katolik','hindu','buddha','khonghucu','kepercayaan') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_perkawinan` enum('belum_kawin','kawin','cerai_hidup','cerai_mati') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kewarganegaraan` enum('WNI','WNA') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'WNI',
  `golongan_darah` enum('A','B','AB','O','tidak_tahu') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keluarga_id` bigint unsigned DEFAULT NULL,
  `hubungan_keluarga` enum('kepala_keluarga','suami','istri','anak','menantu','cucu','orang_tua','mertua','famili_lain','pembantu','lainnya') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_ayah` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_ibu` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_pasangan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dusun` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lingkungan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rw` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rt` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `kode_pos` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_domisili` enum('sesuai_kk','berbeda_dengan_kk','merantau') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pendidikan_terakhir` enum('tidak_sekolah','belum_tamat_sd','sd_sederajat','smp_sederajat','sma_sederajat','diploma_1_2','diploma_3','sarjana','magister','doktor') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pendidikan_sedang` enum('tidak_sedang_sekolah','paud','sd','smp','sma','pendidikan_tinggi') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pekerjaan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_pekerjaan` enum('bekerja','mencari_kerja','sekolah','mengurus_rumah_tangga','pensiun','tidak_bekerja') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bidang_pekerjaan` enum('pertanian','perikanan','perdagangan','industri','jasa','pemerintahan','konstruksi','lainnya') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_usaha` enum('tidak_ada','milik_sendiri','usaha_keluarga','kelompok') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_usaha` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterampilan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jaminan_kesehatan` enum('bpjs_kesehatan','asuransi_lain','tidak_ada') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_penduduk` enum('tetap','sementara','datang','pindah','meninggal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tetap',
  `tanggal_perubahan` date DEFAULT NULL,
  `dasar_perubahan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_verifikasi` enum('belum','terverifikasi_dokumen','terverifikasi_sumber','perlu_perbaikan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum',
  `diverifikasi_pada` datetime DEFAULT NULL,
  `telepon` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `external_id` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `penduduk_nik_hash_unik` (`village_id`,`nik_hash`),
  UNIQUE KEY `penduduk_ext_unik` (`village_id`,`external_id`),
  KEY `penduduk_keluarga_id_fk` (`keluarga_id`),
  KEY `penduduk_nik_hash_index` (`nik_hash`),
  KEY `penduduk_created_by_index` (`created_by`),
  CONSTRAINT `penduduk_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `penduduk_keluarga_id_fk` FOREIGN KEY (`keluarga_id`) REFERENCES `keluarga` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `penduduk` DISABLE KEYS */;
/*!40000 ALTER TABLE `penduduk` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `penerimaan_bahan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nomor` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dapur_id` bigint unsigned NOT NULL,
  `pemasok_mbg_id` bigint unsigned NOT NULL,
  `komoditas_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jumlah_kg` decimal(16,3) NOT NULL,
  `harga_total` decimal(18,2) NOT NULL,
  `suhu_terima` decimal(14,2) DEFAULT NULL,
  `hasil_periksa` enum('diterima','diterima_bersyarat','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diterima',
  `lokasi_simpan` enum('kering','chiller','freezer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'kering',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `penerimaan_bahan_nomor_unik` (`village_id`,`nomor`),
  KEY `penerimaan_bahan_dapur_id_fk` (`dapur_id`),
  KEY `penerimaan_bahan_pemasok_mbg_id_fk` (`pemasok_mbg_id`),
  KEY `penerimaan_bahan_komoditas_id_fk` (`komoditas_id`),
  KEY `penerimaan_bahan_tanggal_idx` (`village_id`,`tanggal`),
  KEY `penerimaan_bahan_created_by_index` (`created_by`),
  CONSTRAINT `penerimaan_bahan_dapur_id_fk` FOREIGN KEY (`dapur_id`) REFERENCES `dapur` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `penerimaan_bahan_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `penerimaan_bahan_komoditas_id_fk` FOREIGN KEY (`komoditas_id`) REFERENCES `komoditas` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `penerimaan_bahan_pemasok_mbg_id_fk` FOREIGN KEY (`pemasok_mbg_id`) REFERENCES `pemasok_mbg` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `penerimaan_bahan` DISABLE KEYS */;
/*!40000 ALTER TABLE `penerimaan_bahan` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `pengaduan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nomor_tiket` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_lacak` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kategori_pengaduan_id` bigint unsigned NOT NULL,
  `judul` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pelapor` text COLLATE utf8mb4_unicode_ci,
  `kontak_pelapor` text COLLATE utf8mb4_unicode_ci,
  `foto` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `penanggung_jawab_id` int DEFAULT NULL,
  `tenggat` date DEFAULT NULL,
  `selesai_pada` datetime DEFAULT NULL,
  `nilai` int DEFAULT NULL,
  `ulasan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('diterima','diverifikasi','didisposisikan','diproses','selesai','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diterima',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengaduan_nomor_tiket_unik` (`village_id`,`nomor_tiket`),
  KEY `pengaduan_kategori_pengaduan_id_fk` (`kategori_pengaduan_id`),
  KEY `pengaduan_status_idx` (`village_id`,`status`),
  KEY `pengaduan_created_by_index` (`created_by`),
  CONSTRAINT `pengaduan_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pengaduan_kategori_pengaduan_id_fk` FOREIGN KEY (`kategori_pengaduan_id`) REFERENCES `kategori_pengaduan` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `pengaduan` DISABLE KEYS */;
/*!40000 ALTER TABLE `pengaduan` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `pengawasan_proyek` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `proyek_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `pengawas` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `temuan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rekomendasi` text COLLATE utf8mb4_unicode_ci,
  `status` enum('terbuka','ditindaklanjuti','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'terbuka',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pengawasan_proyek_proyek_id_fk` (`proyek_id`),
  KEY `pengawasan_proyek_tanggal_idx` (`village_id`,`tanggal`),
  KEY `pengawasan_proyek_status_idx` (`village_id`,`status`),
  KEY `pengawasan_proyek_created_by_index` (`created_by`),
  CONSTRAINT `pengawasan_proyek_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pengawasan_proyek_proyek_id_fk` FOREIGN KEY (`proyek_id`) REFERENCES `proyek` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `pengawasan_proyek` DISABLE KEYS */;
/*!40000 ALTER TABLE `pengawasan_proyek` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `pengurus_bumdes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `bumdes_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('penasihat','pengawas','pelaksana','karyawan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `mulai` date DEFAULT NULL,
  `telepon` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pengurus_bumdes_desa_fk` (`village_id`),
  KEY `pengurus_bumdes_bumdes_id_fk` (`bumdes_id`),
  KEY `pengurus_bumdes_created_by_index` (`created_by`),
  CONSTRAINT `pengurus_bumdes_bumdes_id_fk` FOREIGN KEY (`bumdes_id`) REFERENCES `bumdes` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pengurus_bumdes_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `pengurus_bumdes` DISABLE KEYS */;
/*!40000 ALTER TABLE `pengurus_bumdes` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `penjualan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nomor` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_usaha_id` bigint unsigned NOT NULL,
  `shift_kasir_id` bigint unsigned NOT NULL,
  `tanggal` datetime NOT NULL,
  `pelanggan_id` bigint unsigned DEFAULT NULL,
  `subtotal` decimal(18,2) NOT NULL,
  `diskon` decimal(18,2) NOT NULL DEFAULT '0.00',
  `total` decimal(18,2) NOT NULL,
  `hpp` decimal(18,2) NOT NULL DEFAULT '0.00',
  `metode` enum('tunai','transfer','digital_manual','piutang') COLLATE utf8mb4_unicode_ci NOT NULL,
  `dibayar` decimal(18,2) NOT NULL,
  `kembali` decimal(18,2) NOT NULL DEFAULT '0.00',
  `referensi_bayar` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('selesai','diretur_sebagian','diretur','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'selesai',
  `alasan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disetujui_oleh` int DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `penjualan_nomor_unik` (`village_id`,`nomor`),
  KEY `penjualan_unit_usaha_id_fk` (`unit_usaha_id`),
  KEY `penjualan_shift_kasir_id_fk` (`shift_kasir_id`),
  KEY `penjualan_pelanggan_id_fk` (`pelanggan_id`),
  KEY `penjualan_tanggal_idx` (`village_id`,`tanggal`),
  KEY `penjualan_status_idx` (`village_id`,`status`),
  KEY `penjualan_created_by_index` (`created_by`),
  CONSTRAINT `penjualan_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `penjualan_pelanggan_id_fk` FOREIGN KEY (`pelanggan_id`) REFERENCES `mitra_bumdes` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `penjualan_shift_kasir_id_fk` FOREIGN KEY (`shift_kasir_id`) REFERENCES `shift_kasir` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `penjualan_unit_usaha_id_fk` FOREIGN KEY (`unit_usaha_id`) REFERENCES `unit_usaha` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `penjualan` DISABLE KEYS */;
/*!40000 ALTER TABLE `penjualan` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `penjualan_item` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `penjualan_id` bigint unsigned NOT NULL,
  `produk_id` bigint unsigned NOT NULL,
  `nama_produk` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` decimal(16,3) NOT NULL,
  `jumlah_retur` decimal(16,3) NOT NULL DEFAULT '0.000',
  `harga` decimal(18,2) NOT NULL,
  `harga_pokok` decimal(18,2) NOT NULL DEFAULT '0.00',
  `subtotal` decimal(18,2) NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `penjualan_item_desa_fk` (`village_id`),
  KEY `penjualan_item_penjualan_id_fk` (`penjualan_id`),
  KEY `penjualan_item_produk_id_fk` (`produk_id`),
  KEY `penjualan_item_created_by_index` (`created_by`),
  CONSTRAINT `penjualan_item_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `penjualan_item_penjualan_id_fk` FOREIGN KEY (`penjualan_id`) REFERENCES `penjualan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `penjualan_item_produk_id_fk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `penjualan_item` DISABLE KEYS */;
/*!40000 ALTER TABLE `penjualan_item` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `penjualan_umkm` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nomor` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `produk_umkm_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `nama_pembeli` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kontak_pembeli` text COLLATE utf8mb4_unicode_ci,
  `jumlah` decimal(16,3) NOT NULL,
  `harga` decimal(18,2) DEFAULT NULL,
  `total` decimal(18,2) DEFAULT NULL,
  `saluran` enum('langsung','marketplace') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'langsung',
  `status` enum('baru','diproses','dikirim','selesai','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'selesai',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `penjualan_umkm_nomor_unik` (`village_id`,`nomor`),
  KEY `penjualan_umkm_produk_umkm_id_fk` (`produk_umkm_id`),
  KEY `penjualan_umkm_tanggal_idx` (`village_id`,`tanggal`),
  KEY `penjualan_umkm_status_idx` (`village_id`,`status`),
  KEY `penjualan_umkm_created_by_index` (`created_by`),
  CONSTRAINT `penjualan_umkm_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `penjualan_umkm_produk_umkm_id_fk` FOREIGN KEY (`produk_umkm_id`) REFERENCES `produk_umkm` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `penjualan_umkm` DISABLE KEYS */;
/*!40000 ALTER TABLE `penjualan_umkm` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `perangkat` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `device_id` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('suhu','kelembapan_udara','kelembapan_tanah','ketinggian_air','gudang','kualitas_air','lingkungan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `gudang_id` bigint unsigned DEFAULT NULL,
  `token_hash` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `interval_detik` int NOT NULL DEFAULT '300',
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `terakhir_terlihat` datetime DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `perangkat_device_id_unik` (`village_id`,`device_id`),
  KEY `perangkat_gudang_id_fk` (`gudang_id`),
  KEY `perangkat_created_by_index` (`created_by`),
  CONSTRAINT `perangkat_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `perangkat_gudang_id_fk` FOREIGN KEY (`gudang_id`) REFERENCES `gudang` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `perangkat` DISABLE KEYS */;
/*!40000 ALTER TABLE `perangkat` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `permohonan_surat` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `external_id` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal` date NOT NULL,
  `jenis_surat` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_antrean` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('belum_lengkap','sedang_diperiksa','menunggu_tanda_tangan','siap_diambil','sudah_diambil','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_ubah` date DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permohonan_surat_ext_unik` (`village_id`,`external_id`),
  KEY `permohonan_surat_tanggal_idx` (`village_id`,`tanggal`),
  KEY `permohonan_surat_status_idx` (`village_id`,`status`),
  KEY `permohonan_surat_created_by_index` (`created_by`),
  CONSTRAINT `permohonan_surat_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `permohonan_surat` DISABLE KEYS */;
/*!40000 ALTER TABLE `permohonan_surat` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `pesanan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nomor` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `produk_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `nama_pemesan` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat_kirim` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` decimal(16,3) NOT NULL,
  `total` decimal(18,2) NOT NULL,
  `pembayaran` enum('belum','lunas') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum',
  `status` enum('baru','diproses','dikirim','selesai','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baru',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pesanan_nomor_unik` (`village_id`,`nomor`),
  KEY `pesanan_produk_id_fk` (`produk_id`),
  KEY `pesanan_tanggal_idx` (`village_id`,`tanggal`),
  KEY `pesanan_status_idx` (`village_id`,`status`),
  KEY `pesanan_created_by_index` (`created_by`),
  CONSTRAINT `pesanan_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pesanan_produk_id_fk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `pesanan` DISABLE KEYS */;
/*!40000 ALTER TABLE `pesanan` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `petani` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `kelompok_tani_id` bigint unsigned DEFAULT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik` text COLLATE utf8mb4_unicode_ci,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `petani_desa_fk` (`village_id`),
  KEY `petani_kelompok_tani_id_fk` (`kelompok_tani_id`),
  KEY `petani_created_by_index` (`created_by`),
  CONSTRAINT `petani_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `petani_kelompok_tani_id_fk` FOREIGN KEY (`kelompok_tani_id`) REFERENCES `kelompok_tani` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `petani` DISABLE KEYS */;
/*!40000 ALTER TABLE `petani` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `petugas_dapur` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `dapur_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tugas` enum('kepala','ahli_gizi','akuntan','juru_masak','pengemasan','distribusi','kebersihan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `petugas_dapur_desa_fk` (`village_id`),
  KEY `petugas_dapur_dapur_id_fk` (`dapur_id`),
  KEY `petugas_dapur_created_by_index` (`created_by`),
  CONSTRAINT `petugas_dapur_dapur_id_fk` FOREIGN KEY (`dapur_id`) REFERENCES `dapur` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `petugas_dapur_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `petugas_dapur` DISABLE KEYS */;
/*!40000 ALTER TABLE `petugas_dapur` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `pmt` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `balita_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jenis` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pmt_balita_id_fk` (`balita_id`),
  KEY `pmt_tanggal_idx` (`village_id`,`tanggal`),
  KEY `pmt_created_by_index` (`created_by`),
  CONSTRAINT `pmt_balita_id_fk` FOREIGN KEY (`balita_id`) REFERENCES `balita` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pmt_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `pmt` DISABLE KEYS */;
/*!40000 ALTER TABLE `pmt` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `posyandu` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `strata` enum('pratama','madya','purnama','mandiri') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `posyandu_nama_unik` (`village_id`,`nama`),
  KEY `posyandu_created_by_index` (`created_by`),
  CONSTRAINT `posyandu_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `posyandu` DISABLE KEYS */;
/*!40000 ALTER TABLE `posyandu` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `produk` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `unit_usaha_id` bigint unsigned NOT NULL,
  `kategori_produk_id` bigint unsigned DEFAULT NULL,
  `barcode` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `satuan` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pcs',
  `harga_beli` decimal(18,2) NOT NULL DEFAULT '0.00',
  `harga_jual` decimal(18,2) NOT NULL,
  `stok` decimal(16,3) NOT NULL DEFAULT '0.000',
  `stok_minimum` decimal(16,3) NOT NULL DEFAULT '5.000',
  `foto` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `tampil_katalog` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `produk_barcode_unik` (`village_id`,`barcode`),
  KEY `produk_unit_usaha_id_fk` (`unit_usaha_id`),
  KEY `produk_kategori_produk_id_fk` (`kategori_produk_id`),
  KEY `produk_created_by_index` (`created_by`),
  CONSTRAINT `produk_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `produk_kategori_produk_id_fk` FOREIGN KEY (`kategori_produk_id`) REFERENCES `kategori_produk` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `produk_unit_usaha_id_fk` FOREIGN KEY (`unit_usaha_id`) REFERENCES `unit_usaha` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `produk` DISABLE KEYS */;
/*!40000 ALTER TABLE `produk` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `produk_umkm` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `umkm_id` bigint unsigned NOT NULL,
  `external_id` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` decimal(18,2) NOT NULL,
  `satuan` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pcs',
  `stok` decimal(16,3) NOT NULL DEFAULT '0.000',
  `foto` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `unggulan` tinyint(1) NOT NULL DEFAULT '0',
  `tampil` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `produk_umkm_ext_unik` (`village_id`,`external_id`),
  KEY `produk_umkm_umkm_id_fk` (`umkm_id`),
  KEY `produk_umkm_created_by_index` (`created_by`),
  CONSTRAINT `produk_umkm_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `produk_umkm_umkm_id_fk` FOREIGN KEY (`umkm_id`) REFERENCES `umkm` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `produk_umkm` DISABLE KEYS */;
/*!40000 ALTER TABLE `produk_umkm` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `produksi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nomor_batch` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dapur_id` bigint unsigned NOT NULL,
  `menu_mbg_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` datetime DEFAULT NULL,
  `jam_selesai` datetime DEFAULT NULL,
  `jam_siap` datetime DEFAULT NULL,
  `suhu_simpan` decimal(14,2) DEFAULT NULL,
  `jumlah_porsi` int NOT NULL,
  `biaya_bahan` decimal(18,2) NOT NULL DEFAULT '0.00',
  `biaya_operasional` decimal(18,2) NOT NULL DEFAULT '0.00',
  `petugas_dapur_id` bigint unsigned DEFAULT NULL,
  `foto` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahap` enum('rencana','pengolahan','pengemasan','siap','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'rencana',
  `status_periksa` enum('belum','lulus','tidak_lulus') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `produksi_nomor_batch_unik` (`village_id`,`nomor_batch`),
  KEY `produksi_dapur_id_fk` (`dapur_id`),
  KEY `produksi_menu_mbg_id_fk` (`menu_mbg_id`),
  KEY `produksi_petugas_dapur_id_fk` (`petugas_dapur_id`),
  KEY `produksi_tanggal_idx` (`village_id`,`tanggal`),
  KEY `produksi_created_by_index` (`created_by`),
  CONSTRAINT `produksi_dapur_id_fk` FOREIGN KEY (`dapur_id`) REFERENCES `dapur` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `produksi_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `produksi_menu_mbg_id_fk` FOREIGN KEY (`menu_mbg_id`) REFERENCES `menu_mbg` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `produksi_petugas_dapur_id_fk` FOREIGN KEY (`petugas_dapur_id`) REFERENCES `petugas_dapur` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `produksi` DISABLE KEYS */;
/*!40000 ALTER TABLE `produksi` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `progres_proyek` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `proyek_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `tahap` enum('sebelum','proses','sesudah') COLLATE utf8mb4_unicode_ci NOT NULL,
  `progres_fisik` decimal(14,2) NOT NULL,
  `realisasi_dana` decimal(18,2) NOT NULL,
  `foto` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `progres_proyek_proyek_id_fk` (`proyek_id`),
  KEY `progres_proyek_tanggal_idx` (`village_id`,`tanggal`),
  KEY `progres_proyek_created_by_index` (`created_by`),
  CONSTRAINT `progres_proyek_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `progres_proyek_proyek_id_fk` FOREIGN KEY (`proyek_id`) REFERENCES `proyek` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `progres_proyek` DISABLE KEYS */;
/*!40000 ALTER TABLE `progres_proyek` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `promosi_umkm` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `produk_umkm_id` bigint unsigned NOT NULL,
  `judul` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `diskon_persen` decimal(14,2) NOT NULL,
  `mulai` date NOT NULL,
  `selesai` date NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `promosi_umkm_produk_umkm_id_fk` (`produk_umkm_id`),
  KEY `promosi_umkm_tanggal_idx` (`village_id`,`mulai`),
  KEY `promosi_umkm_created_by_index` (`created_by`),
  CONSTRAINT `promosi_umkm_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `promosi_umkm_produk_umkm_id_fk` FOREIGN KEY (`produk_umkm_id`) REFERENCES `produk_umkm` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `promosi_umkm` DISABLE KEYS */;
/*!40000 ALTER TABLE `promosi_umkm` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `proyek` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `external_id` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun_anggaran` int NOT NULL,
  `jenis` enum('jalan','jembatan','irigasi','gedung','air_bersih','sanitasi','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `sumber_dana` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `anggaran` decimal(18,2) NOT NULL,
  `realisasi` decimal(18,2) NOT NULL DEFAULT '0.00',
  `pelaksana` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mulai` date DEFAULT NULL,
  `target_selesai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `progres_fisik` decimal(14,2) NOT NULL DEFAULT '0.00',
  `status` enum('perencanaan','berjalan','selesai','terhenti') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'perencanaan',
  `manfaat` text COLLATE utf8mb4_unicode_ci,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `proyek_ext_unik` (`village_id`,`external_id`),
  KEY `proyek_tanggal_idx` (`village_id`,`mulai`),
  KEY `proyek_status_idx` (`village_id`,`status`),
  KEY `proyek_created_by_index` (`created_by`),
  CONSTRAINT `proyek_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `proyek` DISABLE KEYS */;
/*!40000 ALTER TABLE `proyek` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `riwayat_kasus` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `kasus_id` bigint unsigned NOT NULL,
  `waktu` datetime NOT NULL,
  `dari` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ke` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `oleh` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `riwayat_kasus_desa_fk` (`village_id`),
  KEY `riwayat_kasus_kasus_id_fk` (`kasus_id`),
  KEY `riwayat_kasus_created_by_index` (`created_by`),
  CONSTRAINT `riwayat_kasus_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `riwayat_kasus_kasus_id_fk` FOREIGN KEY (`kasus_id`) REFERENCES `kasus_data` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `riwayat_kasus` DISABLE KEYS */;
/*!40000 ALTER TABLE `riwayat_kasus` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `riwayat_penduduk` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `penduduk_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jenis` enum('tetap','sementara','datang','pindah','meninggal','verifikasi','koreksi') COLLATE utf8mb4_unicode_ci NOT NULL,
  `dasar` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `riwayat_penduduk_penduduk_id_fk` (`penduduk_id`),
  KEY `riwayat_penduduk_tanggal_idx` (`village_id`,`tanggal`),
  KEY `riwayat_penduduk_created_by_index` (`created_by`),
  CONSTRAINT `riwayat_penduduk_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `riwayat_penduduk_penduduk_id_fk` FOREIGN KEY (`penduduk_id`) REFERENCES `penduduk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `riwayat_penduduk` DISABLE KEYS */;
/*!40000 ALTER TABLE `riwayat_penduduk` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `riwayat_pengaduan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `pengaduan_id` bigint unsigned NOT NULL,
  `status` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `publik` tinyint(1) NOT NULL DEFAULT '1',
  `oleh` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `riwayat_pengaduan_pengaduan_id_fk` (`pengaduan_id`),
  KEY `riwayat_pengaduan_status_idx` (`village_id`,`status`),
  KEY `riwayat_pengaduan_created_by_index` (`created_by`),
  CONSTRAINT `riwayat_pengaduan_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `riwayat_pengaduan_pengaduan_id_fk` FOREIGN KEY (`pengaduan_id`) REFERENCES `pengaduan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `riwayat_pengaduan` DISABLE KEYS */;
/*!40000 ALTER TABLE `riwayat_pengaduan` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `rujukan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `balita_id` bigint unsigned DEFAULT NULL,
  `ibu_id` bigint unsigned DEFAULT NULL,
  `fasilitas_kesehatan_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `alasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('diajukan','diterima','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diajukan',
  `hasil` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `rujukan_balita_id_fk` (`balita_id`),
  KEY `rujukan_ibu_id_fk` (`ibu_id`),
  KEY `rujukan_fasilitas_kesehatan_id_fk` (`fasilitas_kesehatan_id`),
  KEY `rujukan_tanggal_idx` (`village_id`,`tanggal`),
  KEY `rujukan_status_idx` (`village_id`,`status`),
  KEY `rujukan_created_by_index` (`created_by`),
  CONSTRAINT `rujukan_balita_id_fk` FOREIGN KEY (`balita_id`) REFERENCES `balita` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `rujukan_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `rujukan_fasilitas_kesehatan_id_fk` FOREIGN KEY (`fasilitas_kesehatan_id`) REFERENCES `fasilitas_kesehatan` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `rujukan_ibu_id_fk` FOREIGN KEY (`ibu_id`) REFERENCES `ibu` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `rujukan` DISABLE KEYS */;
/*!40000 ALTER TABLE `rujukan` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `saprodi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `tanam_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jenis` enum('benih','pupuk','pestisida','tenaga_kerja','sewa_alat','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` decimal(16,3) NOT NULL,
  `satuan` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'kg',
  `biaya` decimal(18,2) NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `saprodi_tanam_id_fk` (`tanam_id`),
  KEY `saprodi_tanggal_idx` (`village_id`,`tanggal`),
  KEY `saprodi_created_by_index` (`created_by`),
  CONSTRAINT `saprodi_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `saprodi_tanam_id_fk` FOREIGN KEY (`tanam_id`) REFERENCES `tanam` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `saprodi` DISABLE KEYS */;
/*!40000 ALTER TABLE `saprodi` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `sdgs_assessment_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `assessment_id` bigint unsigned NOT NULL,
  `indicator_id` bigint unsigned NOT NULL,
  `nilai` decimal(14,4) DEFAULT NULL,
  `target` decimal(14,4) NOT NULL DEFAULT '0.0000',
  `skor` decimal(14,4) DEFAULT NULL,
  `tidak_berlaku` tinyint(1) NOT NULL DEFAULT '0',
  `sumber` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `periode_data` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metode` enum('manual','impor','otomatis') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'manual',
  `catatan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sdgs_details_indikator_unik` (`assessment_id`,`indicator_id`),
  KEY `sdgs_assessment_details_desa_fk` (`village_id`),
  KEY `sdgs_assessment_details_indicator_id_fk` (`indicator_id`),
  CONSTRAINT `sdgs_assessment_details_assessment_id_fk` FOREIGN KEY (`assessment_id`) REFERENCES `sdgs_assessments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sdgs_assessment_details_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `sdgs_assessment_details_indicator_id_fk` FOREIGN KEY (`indicator_id`) REFERENCES `sdgs_indicators` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `sdgs_assessment_details` DISABLE KEYS */;
/*!40000 ALTER TABLE `sdgs_assessment_details` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `sdgs_assessments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `versi_id` bigint unsigned NOT NULL,
  `tahun` int NOT NULL,
  `jenis` enum('resmi','internal','simulasi') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'internal',
  `status` enum('draf','menunggu_verifikasi','perlu_perbaikan','terverifikasi','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draf',
  `skor` decimal(14,4) DEFAULT NULL,
  `cakupan` decimal(14,2) NOT NULL DEFAULT '0.00',
  `final` tinyint(1) NOT NULL DEFAULT '0',
  `sumber` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dihitung_pada` datetime DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `kunci_impor` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sdgs_assessments_periode_unik` (`village_id`,`versi_id`,`tahun`,`jenis`),
  KEY `sdgs_assessments_versi_id_fk` (`versi_id`),
  KEY `sdgs_assessments_status_idx` (`village_id`,`status`),
  KEY `sdgs_assessments_created_by_index` (`created_by`),
  CONSTRAINT `sdgs_assessments_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `sdgs_assessments_versi_id_fk` FOREIGN KEY (`versi_id`) REFERENCES `sdgs_indicator_versions` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `sdgs_assessments` DISABLE KEYS */;
/*!40000 ALTER TABLE `sdgs_assessments` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `sdgs_evidence` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `assessment_id` bigint unsigned NOT NULL,
  `indicator_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `berkas` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sdgs_evidence_desa_fk` (`village_id`),
  KEY `sdgs_evidence_assessment_id_fk` (`assessment_id`),
  KEY `sdgs_evidence_indicator_id_fk` (`indicator_id`),
  KEY `sdgs_evidence_created_by_index` (`created_by`),
  CONSTRAINT `sdgs_evidence_assessment_id_fk` FOREIGN KEY (`assessment_id`) REFERENCES `sdgs_assessments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sdgs_evidence_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `sdgs_evidence_indicator_id_fk` FOREIGN KEY (`indicator_id`) REFERENCES `sdgs_indicators` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `sdgs_evidence` DISABLE KEYS */;
/*!40000 ALTER TABLE `sdgs_evidence` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `sdgs_goals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `versi_id` bigint unsigned NOT NULL,
  `nomor` int NOT NULL,
  `kode` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pilar` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ikon` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'flag',
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `bobot` decimal(14,4) NOT NULL DEFAULT '1.0000',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sdgs_goals_nomor_unik` (`versi_id`,`nomor`),
  KEY `sdgs_goals_created_by_index` (`created_by`),
  CONSTRAINT `sdgs_goals_versi_id_fk` FOREIGN KEY (`versi_id`) REFERENCES `sdgs_indicator_versions` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `sdgs_goals` DISABLE KEYS */;
INSERT INTO `sdgs_goals` (`id`, `versi_id`, `nomor`, `kode`, `nama`, `pilar`, `ikon`, `deskripsi`, `bobot`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,1,1,'kemiskinan','Desa Tanpa Kemiskinan',NULL,'wallet2',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(2,1,2,'kelaparan','Desa Tanpa Kelaparan',NULL,'basket',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(3,1,3,'sehat','Desa Sehat dan Sejahtera',NULL,'heart-pulse',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(4,1,4,'pendidikan','Pendidikan Desa Berkualitas',NULL,'mortarboard',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(5,1,5,'perempuan','Keterlibatan Perempuan Desa',NULL,'gender-female',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(6,1,6,'air','Desa Layak Air Bersih dan Sanitasi',NULL,'droplet',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(7,1,7,'energi','Desa Berenergi Bersih dan Terbarukan',NULL,'lightning-charge',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(8,1,8,'ekonomi','Pertumbuhan Ekonomi Desa Merata',NULL,'graph-up-arrow',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(9,1,9,'infrastruktur','Infrastruktur dan Inovasi Desa Sesuai Kebutuhan',NULL,'building-gear',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(10,1,10,'kesenjangan','Desa Tanpa Kesenjangan',NULL,'distribute-vertical',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(11,1,11,'permukiman','Kawasan Permukiman Desa Aman dan Nyaman',NULL,'houses',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(12,1,12,'konsumsi','Konsumsi dan Produksi Desa Sadar Lingkungan',NULL,'recycle',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(13,1,13,'iklim','Desa Tanggap Perubahan Iklim',NULL,'cloud-sun',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(14,1,14,'laut','Desa Peduli Lingkungan Laut',NULL,'water',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(15,1,15,'darat','Desa Peduli Lingkungan Darat',NULL,'tree',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(16,1,16,'damai','Desa Damai Berkeadilan',NULL,'shield-check',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(17,1,17,'kemitraan','Kemitraan untuk Pembangunan Desa',NULL,'people',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(18,1,18,'kelembagaan','Kelembagaan Desa Dinamis dan Budaya Desa Adaptif',NULL,'bank',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(19,2,1,'kemiskinan','Desa Tanpa Kemiskinan','Pembangunan sosial','wallet2',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(20,2,2,'kelaparan','Desa Tanpa Kelaparan','Pembangunan sosial','basket',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(21,2,3,'sehat','Desa Sehat dan Sejahtera','Pembangunan sosial','heart-pulse',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(22,2,4,'pendidikan','Pendidikan Desa Berkualitas','Pembangunan sosial','mortarboard',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(23,2,5,'perempuan','Keterlibatan Perempuan Desa','Pembangunan sosial','gender-female',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(24,2,6,'air','Air Minum dan Sanitasi Aman','Pembangunan lingkungan','droplet',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(25,2,7,'energi','Desa Berenergi Bersih dan Terbarukan','Pembangunan ekonomi','lightning-charge',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(26,2,8,'ekonomi','Pertumbuhan Ekonomi Desa Merata','Pembangunan ekonomi','graph-up-arrow',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(27,2,9,'infrastruktur','Infrastruktur dan Inovasi Desa Sesuai Kebutuhan','Pembangunan ekonomi','building-gear',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(28,2,10,'kesenjangan','Desa Tanpa Kesenjangan','Pembangunan ekonomi','distribute-vertical',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(29,2,11,'permukiman','Kawasan Permukiman Desa Aman dan Nyaman','Pembangunan lingkungan','houses',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(30,2,12,'konsumsi','Konsumsi dan Produksi Desa Sadar Lingkungan','Pembangunan lingkungan','recycle',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(31,2,13,'iklim','Desa Tanggap Perubahan Iklim','Pembangunan lingkungan','cloud-sun',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(32,2,14,'laut','Desa Peduli Lingkungan Laut','Pembangunan lingkungan','water',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(33,2,15,'darat','Desa Peduli Lingkungan Darat','Pembangunan lingkungan','tree',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(34,2,16,'damai','Desa Damai Berkeadilan','Pembangunan hukum dan tata kelola','shield-check',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(35,2,17,'kemitraan','Kemitraan untuk Pembangunan Desa','Pembangunan ekonomi','people',NULL,1.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL);
/*!40000 ALTER TABLE `sdgs_goals` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `sdgs_indicator_versions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `regulasi` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sumber_url` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun_mulai` int NOT NULL,
  `tahun_akhir` int DEFAULT NULL,
  `metode` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `terkunci` tinyint(1) NOT NULL DEFAULT '0',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sdgs_indicator_versions_kode_unik` (`kode`),
  KEY `sdgs_indicator_versions_created_by_index` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `sdgs_indicator_versions` DISABLE KEYS */;
INSERT INTO `sdgs_indicator_versions` (`id`, `kode`, `nama`, `regulasi`, `sumber_url`, `tahun_mulai`, `tahun_akhir`, `metode`, `catatan`, `terkunci`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,'SDGS-2020','SDGs Desa 18 tujuan','Permendesa PDTT Nomor 13 Tahun 2020 dan Nomor 21 Tahun 2020','https://peraturan.bpk.go.id/Details/199685/permendesa-pdtt-no-21-tahun-2020',2020,2025,'Metode internal Smart Village AI. Indikator naik: nilai dibagi target. Indikator turun: jarak nilai terhadap batas terburuk. Indikator ada/tidak: 100 atau 0. Skor tujuan adalah rata-rata tertimbang indikator yang terisi, dan skor desa adalah rata-rata tertimbang tujuan. Bukan skor resmi pemerintah.','Indikator dan target disalin dari Lampiran I Rancangan Peraturan Bupati Cirebon tentang RPJM Desa dan RKP Desa (Agustus 2025), sumber sekunder: https://jdih.cirebonkab.go.id/storage/app/uploads/public/rap/erb/up_/raperbup_rpjmdesa_dan_rkpdesa_6_agust_2025.pdf. Tujuan ke-18 belum memiliki indikator terverifikasi.',0,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(2,'SDGS-2025','SDGs Desa 17 tujuan','Permendesa PDT Nomor 13 Tahun 2025, Pasal 106 dan 107','https://peraturan.bpk.go.id/Download/405906/Permen%20Desa_dan_PDT_Nomor_13_Tahun_2025.pdf',2025,NULL,'Metode internal Smart Village AI. Indikator naik: nilai dibagi target. Indikator turun: jarak nilai terhadap batas terburuk. Indikator ada/tidak: 100 atau 0. Skor tujuan adalah rata-rata tertimbang indikator yang terisi, dan skor desa adalah rata-rata tertimbang tujuan. Bukan skor resmi pemerintah.','Tujuan dan pilar disalin dari batang tubuh peraturan. Lampiran indikatornya belum terbaca sehingga indikator tidak diisi. Tambahkan dari naskah resmi, atau salin dari versi 2020 bila pemerintah desa memutuskan memakainya sementara.',0,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL);
/*!40000 ALTER TABLE `sdgs_indicator_versions` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `sdgs_indicators` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `goal_id` bigint unsigned NOT NULL,
  `kode` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subindikator` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `satuan` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `arah` enum('naik','turun','ada') COLLATE utf8mb4_unicode_ci NOT NULL,
  `target` decimal(14,4) NOT NULL,
  `batas_terburuk` decimal(14,4) DEFAULT NULL,
  `bobot` decimal(14,4) NOT NULL DEFAULT '1.0000',
  `rumus` text COLLATE utf8mb4_unicode_ci,
  `sumber_data` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sumber_target` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pemetaan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sdgs_indicators_kode_unik` (`goal_id`,`kode`),
  KEY `sdgs_indicators_created_by_index` (`created_by`),
  CONSTRAINT `sdgs_indicators_goal_id_fk` FOREIGN KEY (`goal_id`) REFERENCES `sdgs_goals` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `sdgs_indicators` DISABLE KEYS */;
INSERT INTO `sdgs_indicators` (`id`, `goal_id`, `kode`, `nama`, `subindikator`, `satuan`, `arah`, `target`, `batas_terburuk`, `bobot`, `rumus`, `sumber_data`, `sumber_target`, `pemetaan`, `aktif`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,1,'1.1','Tingkat kemiskinan Desa',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen','keluarga.miskin',1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(2,1,'1.2','Warga peserta Sistem Jaminan Sosial Nasional',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(3,1,'1.3','Keluarga miskin penerima bantuan sosial',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen','keluarga.miskin_bansos',1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(4,1,'1.4','Keluarga miskin mendapat layanan kesehatan, pendidikan, air bersih, dan hunian layak',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(5,1,'1.5','Keluarga miskin korban bencana yang ditangani',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(6,2,'2.1','Prevalensi kurang gizi, kurus, stunting, dan anemia',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen','balita.gizi',1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(7,2,'2.2','Bayi mendapat ASI eksklusif',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(8,2,'2.3','Kawasan pertanian pangan berkelanjutan',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(9,3,'3.1','Warga peserta BPJS Kesehatan',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen','penduduk.bpjs_kesehatan',1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(10,3,'3.2','Persalinan di fasilitas kesehatan oleh tenaga terampil',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(11,3,'3.3','Bayi mendapat imunisasi dasar lengkap',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(12,3,'3.4','RT yang mencapai eliminasi malaria, kusta, dan filariasis',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(13,3,'3.5','Posyandu yang menangani kesehatan jiwa',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(14,3,'3.6','Korban NAPZA yang ditangani',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(15,3,'3.7','Pasangan menikah usia 18-49 tahun memakai kontrasepsi',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(16,3,'3.8','Kebutuhan pelayanan kesehatan yang tidak terpenuhi',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(17,3,'3.9','Prevalensi HIV, TBC, hipertensi, obesitas, dan narkoba',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(18,3,'3.10','Perokok di bawah 18 tahun',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(19,3,'3.11','Korban mati dan luka berat akibat kecelakaan lalu lintas',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(20,3,'3.12','Angka kematian ibu',NULL,'per 100.000 kelahiran hidup','turun',0.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(21,3,'3.13','Angka kematian bayi',NULL,'per 1.000 kelahiran hidup','turun',0.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(22,3,'3.14','Angka kelahiran pada usia 15-19 tahun',NULL,'per 1.000 perempuan','turun',0.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(23,3,'3.15','Total fertility rate',NULL,'anak per perempuan','turun',1.5000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(24,4,'4.1','Akses ke SD, SMP, dan SMA terakreditasi minimal B',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(25,4,'4.2','Akses ke pesantren',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(26,4,'4.3','Angka partisipasi kasar',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(27,4,'4.4','Angka partisipasi murni',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(28,4,'4.5','Penduduk di atas 15 tahun yang melek aksara',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(29,4,'4.6','Rata-rata lama sekolah penduduk di atas 20 tahun',NULL,'tahun','naik',12.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(30,4,'4.7','Taman bacaan masyarakat atau perpustakaan Desa',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(31,5,'5.1','Perdes atau SK Kades yang responsif gender',NULL,'%','naik',30.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(32,5,'5.2','Perdes atau SK Kades tentang layanan KB dan kesehatan reproduksi',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(33,5,'5.3','Kekerasan terhadap anak perempuan',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(34,5,'5.4','Kebutuhan KB yang tidak terpenuhi',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(35,5,'5.5','Kasus kekerasan terhadap perempuan yang mendapat layanan',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(36,5,'5.6','Angka partisipasi kasar SMA dan sederajat bagi perempuan',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(37,5,'5.7','Pasangan usia subur yang memahami sedikitnya empat metode kontrasepsi',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(38,5,'5.8','Median usia kawin pertama perempuan',NULL,'tahun','naik',18.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(39,5,'5.9','Perempuan pada BPD dan perangkat Desa',NULL,'%','naik',30.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(40,5,'5.10','Perempuan yang hadir pada musyawarah Desa',NULL,'%','naik',30.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(41,6,'6.1','Keluarga dengan air minum dan sanitasi layak',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen','keluarga.air_sanitasi',1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(42,6,'6.2','Keluarga yang terlayani air baku',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(43,6,'6.3','Keluarga pengguna fasilitas air limbah',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(44,6,'6.4','RT dengan kualitas sumber air yang baik',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(45,6,'6.5','Perdes tentang air tanah dan sumber daya air',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(46,6,'6.6','Pengurangan ongkos air untuk irigasi',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(47,6,'6.7','Perdes tentang pelestarian aliran sungai',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(48,6,'6.8','Informasi hidrologi dan klimatologi',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(49,6,'6.9','Informasi sumber daya air',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(50,6,'6.10','Penanaman pohon atau pengerukan sungai',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(51,7,'7.1','Keluarga pengguna listrik lebih dari 1.200 kWh per kapita',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(52,7,'7.2','Keluarga memasak dengan gas atau sampah kayu',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(53,7,'7.3','Bauran energi terbarukan',NULL,'%','naik',60.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(54,7,'7.4','Pengguna minyak bumi',NULL,'%','turun',50.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(55,8,'8.1','PDB Desa rata-rata per kapita',NULL,'juta rupiah','naik',30.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(56,8,'8.2','Pekerja sektor formal',NULL,'%','naik',51.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(57,8,'8.3','Akses permodalan formal',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(58,8,'8.4','Tingkat pengangguran terbuka',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen','penduduk.pengangguran',1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(59,8,'8.5','Penganggur yang terserap Padat Karya Tunai Desa',NULL,'%','naik',50.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(60,8,'8.6','Angkatan kerja baru yang dilatih',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(61,8,'8.7','Tempat kerja dengan fasilitas kesehatan dan keamanan',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(62,8,'8.8','Kontribusi wisata pada PDB Desa',NULL,'%','naik',8.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(63,9,'9.1','Jalan Desa dalam kondisi baik',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(64,9,'9.2','Dermaga dalam kondisi baik',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(65,9,'9.3','Inovasi Desa yang tercatat',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(66,9,'9.4','Kontribusi industri pengolahan pada PDB Desa',NULL,'%','naik',8.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(67,9,'9.5','Industri yang mencemari udara',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(68,10,'10.1','Koefisien Gini Desa',NULL,'indeks','turun',0.2000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(69,10,'10.2','Tingkat kemiskinan',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen','keluarga.miskin',1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(70,10,'10.3','Indeks kebebasan sipil',NULL,'indeks','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(71,10,'10.4','Pekerja peserta BPJS Ketenagakerjaan',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(72,10,'10.5','Perdes tentang pelindungan pekerja migran',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(73,11,'11.1','Rumah kumuh',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(74,11,'11.2','RT dengan pengamanan swakarsa',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(75,11,'11.3','Budaya lokal yang dilestarikan',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(76,11,'11.4','Keluarga yang mengelola sampah',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(77,11,'11.5','Pengguna transportasi umum',NULL,'%','naik',50.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(78,11,'11.6','Keluarga yang pindah ke kota',NULL,'%','turun',15.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(79,11,'11.7','Keterlibatan swasta dan organisasi masyarakat',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(80,11,'11.8','Peringatan dini bencana',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(81,11,'11.9','Taman atau lapangan Desa',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(82,11,'11.10','Indeks risiko bencana',NULL,'indeks','turun',0.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(83,12,'12.1','Perdes tentang usaha yang tidak mencemari dan pengelolaan limbah',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(84,12,'12.2','Unit pengolah sampah',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(85,13,'13.1','Indeks risiko bencana',NULL,'indeks','turun',0.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(86,13,'13.2','RT yang melakukan mitigasi bencana',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(87,14,'14.1','Perdes tentang tata ruang laut',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(88,14,'14.2','Penangkapan ikan dalam batas wajar',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(89,14,'14.3','Kawasan konservasi perairan',NULL,'%','naik',33.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(90,14,'14.4','Penangkapan ikan ilegal',NULL,'kejadian','turun',0.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(91,15,'15.1','Perdes tentang keanekaragaman hayati',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(92,15,'15.2','Lahan terbuka hijau',NULL,'%','naik',33.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(93,15,'15.3','Hutan rusak dan lahan kritis',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(94,15,'15.4','Lahan gambut yang direstorasi',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(95,15,'15.5','Pelaku perusakan lingkungan yang diproses hukum',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(96,15,'15.6','Peningkatan populasi satwa terancam',NULL,'%','naik',50.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(97,16,'16.1','Kriminalitas, perkelahian, KDRT, dan kekerasan anak',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(98,16,'16.2','Pekerja anak',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(99,16,'16.3','Perdagangan manusia',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(100,16,'16.4','Gotong royong lintas golongan',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(101,16,'16.5','Pengadaan barang dan jasa Desa terbuka',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(102,16,'16.6','Laporan pertanggungjawaban diterima musyawarah Desa',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(103,16,'16.7','Susunan organisasi Desa sesuai peraturan',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(104,16,'16.8','Dokumen Desa dapat diakses dalam satu hari',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(105,16,'16.9','Perempuan pada BPD dan perangkat Desa',NULL,'%','naik',30.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(106,16,'16.10','Indeks demokrasi Desa',NULL,'indeks','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(107,16,'16.11','Anak yang memiliki akta kelahiran',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(108,16,'16.12','Aduan SARA yang ditangani',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(109,17,'17.1','Rasio pajak terhadap PDB Desa',NULL,'%','naik',12.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(110,17,'17.2','Kerja sama Desa',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(111,17,'17.3','Jaringan internet',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(112,17,'17.4','Ekspor produk Desa meningkat',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(113,17,'17.5','Informasi sosial dan ekonomi Desa terbuka',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(114,17,'17.6','Statistik Desa tersedia setiap tahun',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(115,17,'17.7','Data SDGs Desa diperbarui setiap tahun',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL);
/*!40000 ALTER TABLE `sdgs_indicators` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `sdgs_scores` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `assessment_id` bigint unsigned NOT NULL,
  `goal_id` bigint unsigned NOT NULL,
  `skor` decimal(14,4) DEFAULT NULL,
  `cakupan` decimal(14,2) NOT NULL DEFAULT '0.00',
  `terisi` int NOT NULL DEFAULT '0',
  `total` int NOT NULL DEFAULT '0',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sdgs_scores_tujuan_unik` (`assessment_id`,`goal_id`),
  KEY `sdgs_scores_desa_fk` (`village_id`),
  KEY `sdgs_scores_goal_id_fk` (`goal_id`),
  CONSTRAINT `sdgs_scores_assessment_id_fk` FOREIGN KEY (`assessment_id`) REFERENCES `sdgs_assessments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sdgs_scores_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `sdgs_scores_goal_id_fk` FOREIGN KEY (`goal_id`) REFERENCES `sdgs_goals` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `sdgs_scores` DISABLE KEYS */;
/*!40000 ALTER TABLE `sdgs_scores` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `sdgs_targets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `indicator_id` bigint unsigned NOT NULL,
  `tahun` int NOT NULL,
  `target` decimal(14,4) NOT NULL,
  `dasar` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sdgs_targets_tahun_unik` (`village_id`,`indicator_id`,`tahun`),
  KEY `sdgs_targets_indicator_id_fk` (`indicator_id`),
  KEY `sdgs_targets_created_by_index` (`created_by`),
  CONSTRAINT `sdgs_targets_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `sdgs_targets_indicator_id_fk` FOREIGN KEY (`indicator_id`) REFERENCES `sdgs_indicators` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `sdgs_targets` DISABLE KEYS */;
/*!40000 ALTER TABLE `sdgs_targets` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `sdgs_verifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `assessment_id` bigint unsigned NOT NULL,
  `waktu` datetime NOT NULL,
  `keputusan` enum('draf','menunggu_verifikasi','perlu_perbaikan','terverifikasi','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL,
  `skor` decimal(14,4) DEFAULT NULL,
  `oleh` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sdgs_verifications_desa_fk` (`village_id`),
  KEY `sdgs_verifications_assessment_id_fk` (`assessment_id`),
  KEY `sdgs_verifications_created_by_index` (`created_by`),
  CONSTRAINT `sdgs_verifications_assessment_id_fk` FOREIGN KEY (`assessment_id`) REFERENCES `sdgs_assessments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sdgs_verifications_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `sdgs_verifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `sdgs_verifications` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `sekolah` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `npsn` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenjang` enum('PAUD','SD','MI','SMP','MTs','SMA','SMK','MA') COLLATE utf8mb4_unicode_ci NOT NULL,
  `kepala_sekolah` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penerima_mbg` int NOT NULL DEFAULT '0',
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sekolah_desa_fk` (`village_id`),
  KEY `sekolah_created_by_index` (`created_by`),
  CONSTRAINT `sekolah_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `sekolah` DISABLE KEYS */;
/*!40000 ALTER TABLE `sekolah` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `sensor_harian` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `perangkat_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `parameter` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rata` decimal(14,4) NOT NULL,
  `minimum` decimal(14,4) NOT NULL,
  `maksimum` decimal(14,4) NOT NULL,
  `jumlah_data` int NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sensor_harian_perangkat_id_fk` (`perangkat_id`),
  KEY `sensor_harian_tanggal_idx` (`village_id`,`tanggal`),
  CONSTRAINT `sensor_harian_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `sensor_harian_perangkat_id_fk` FOREIGN KEY (`perangkat_id`) REFERENCES `perangkat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `sensor_harian` DISABLE KEYS */;
/*!40000 ALTER TABLE `sensor_harian` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `shift_kasir` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `unit_usaha_id` bigint unsigned NOT NULL,
  `nama_kasir` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dibuka_pada` datetime NOT NULL,
  `ditutup_pada` datetime DEFAULT NULL,
  `kas_awal` decimal(18,2) NOT NULL DEFAULT '0.00',
  `kas_sistem` decimal(18,2) DEFAULT NULL,
  `kas_fisik` decimal(18,2) DEFAULT NULL,
  `selisih` decimal(18,2) DEFAULT NULL,
  `status` enum('buka','tutup') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'buka',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `shift_kasir_unit_usaha_id_fk` (`unit_usaha_id`),
  KEY `shift_kasir_tanggal_idx` (`village_id`,`dibuka_pada`),
  KEY `shift_kasir_status_idx` (`village_id`,`status`),
  KEY `shift_kasir_created_by_index` (`created_by`),
  CONSTRAINT `shift_kasir_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `shift_kasir_unit_usaha_id_fk` FOREIGN KEY (`unit_usaha_id`) REFERENCES `unit_usaha` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `shift_kasir` DISABLE KEYS */;
/*!40000 ALTER TABLE `shift_kasir` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `statistik_penduduk` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `kelompok` enum('ringkasan','jenis_kelamin','umur','dusun','agama','pendidikan','pekerjaan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `kunci` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `laki` int NOT NULL DEFAULT '0',
  `perempuan` int NOT NULL DEFAULT '0',
  `jumlah` int NOT NULL DEFAULT '0',
  `per_tanggal` date NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `statistik_penduduk_desa_fk` (`village_id`),
  KEY `statistik_penduduk_created_by_index` (`created_by`),
  CONSTRAINT `statistik_penduduk_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `statistik_penduduk` DISABLE KEYS */;
/*!40000 ALTER TABLE `statistik_penduduk` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `surat_jalan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nomor` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `produksi_id` bigint unsigned NOT NULL,
  `sekolah_id` bigint unsigned NOT NULL,
  `jumlah_porsi` int NOT NULL,
  `pengantar` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jam_berangkat` datetime DEFAULT NULL,
  `jam_diterima` datetime DEFAULT NULL,
  `target_tiba` datetime NOT NULL,
  `nama_penerima` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `porsi_diterima` int DEFAULT NULL,
  `foto_terima` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanda_tangan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `suhu_terima` decimal(14,2) DEFAULT NULL,
  `status` enum('disiapkan','dikirim','diterima','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'disiapkan',
  `catatan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `surat_jalan_nomor_unik` (`village_id`,`nomor`),
  KEY `surat_jalan_produksi_id_fk` (`produksi_id`),
  KEY `surat_jalan_sekolah_id_fk` (`sekolah_id`),
  KEY `surat_jalan_tanggal_idx` (`village_id`,`jam_berangkat`),
  KEY `surat_jalan_status_idx` (`village_id`,`status`),
  KEY `surat_jalan_created_by_index` (`created_by`),
  CONSTRAINT `surat_jalan_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `surat_jalan_produksi_id_fk` FOREIGN KEY (`produksi_id`) REFERENCES `produksi` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `surat_jalan_sekolah_id_fk` FOREIGN KEY (`sekolah_id`) REFERENCES `sekolah` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `surat_jalan` DISABLE KEYS */;
/*!40000 ALTER TABLE `surat_jalan` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `surat_keluar` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `external_id` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal` date NOT NULL,
  `nomor_surat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tujuan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ringkasan` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `surat_keluar_ext_unik` (`village_id`,`external_id`),
  KEY `surat_keluar_tanggal_idx` (`village_id`,`tanggal`),
  KEY `surat_keluar_created_by_index` (`created_by`),
  CONSTRAINT `surat_keluar_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `surat_keluar` DISABLE KEYS */;
/*!40000 ALTER TABLE `surat_keluar` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `surat_masuk` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `external_id` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal` date NOT NULL,
  `nomor_surat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pengirim` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ringkasan` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `surat_masuk_ext_unik` (`village_id`,`external_id`),
  KEY `surat_masuk_tanggal_idx` (`village_id`,`tanggal`),
  KEY `surat_masuk_created_by_index` (`created_by`),
  CONSTRAINT `surat_masuk_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `surat_masuk` DISABLE KEYS */;
/*!40000 ALTER TABLE `surat_masuk` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `tanam` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `kode` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lahan_id` bigint unsigned NOT NULL,
  `komoditas_id` bigint unsigned NOT NULL,
  `tanggal_tanam` date NOT NULL,
  `estimasi_panen` date NOT NULL,
  `luas_tanam_ha` decimal(14,4) NOT NULL,
  `estimasi_produksi_kg` decimal(16,3) DEFAULT NULL,
  `kondisi` enum('baik','cukup','terganggu','gagal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baik',
  `status` enum('rencana','tumbuh','panen','selesai','gagal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tumbuh',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tanam_kode_unik` (`village_id`,`kode`),
  KEY `tanam_lahan_id_fk` (`lahan_id`),
  KEY `tanam_komoditas_id_fk` (`komoditas_id`),
  KEY `tanam_tanggal_idx` (`village_id`,`tanggal_tanam`),
  KEY `tanam_status_idx` (`village_id`,`status`),
  KEY `tanam_created_by_index` (`created_by`),
  CONSTRAINT `tanam_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `tanam_komoditas_id_fk` FOREIGN KEY (`komoditas_id`) REFERENCES `komoditas` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `tanam_lahan_id_fk` FOREIGN KEY (`lahan_id`) REFERENCES `lahan` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `tanam` DISABLE KEYS */;
/*!40000 ALTER TABLE `tanam` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `temuan_mutu` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `penduduk_id` bigint unsigned DEFAULT NULL,
  `keluarga_id` bigint unsigned DEFAULT NULL,
  `aturan` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kasus` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dimensi` enum('completeness','accuracy','consistency','uniqueness','validity','timeliness') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tingkat` enum('tinggi','sedang','rendah') COLLATE utf8mb4_unicode_ci NOT NULL,
  `pesan` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `temuan_mutu_penduduk_id_fk` (`penduduk_id`),
  KEY `temuan_mutu_keluarga_id_fk` (`keluarga_id`),
  KEY `temuan_mutu_aturan_idx` (`village_id`,`aturan`),
  CONSTRAINT `temuan_mutu_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `temuan_mutu_keluarga_id_fk` FOREIGN KEY (`keluarga_id`) REFERENCES `keluarga` (`id`) ON DELETE CASCADE,
  CONSTRAINT `temuan_mutu_penduduk_id_fk` FOREIGN KEY (`penduduk_id`) REFERENCES `penduduk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `temuan_mutu` DISABLE KEYS */;
/*!40000 ALTER TABLE `temuan_mutu` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `umkm` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama_usaha` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pemilik` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` enum('kuliner','kerajinan','pertanian','perdagangan','jasa','fesyen','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nib` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `izin_lain` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `foto` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `status` enum('diajukan','terverifikasi','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diajukan',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `umkm_status_idx` (`village_id`,`status`),
  KEY `umkm_created_by_index` (`created_by`),
  CONSTRAINT `umkm_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `umkm` DISABLE KEYS */;
/*!40000 ALTER TABLE `umkm` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `unit_usaha` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `bumdes_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('perdagangan','jasa','simpan_pinjam','produksi','wisata','persewaan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `penanggung_jawab` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `unit_usaha_desa_fk` (`village_id`),
  KEY `unit_usaha_bumdes_id_fk` (`bumdes_id`),
  KEY `unit_usaha_created_by_index` (`created_by`),
  CONSTRAINT `unit_usaha_bumdes_id_fk` FOREIGN KEY (`bumdes_id`) REFERENCES `bumdes` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `unit_usaha_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `unit_usaha` DISABLE KEYS */;
/*!40000 ALTER TABLE `unit_usaha` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `utang_piutang` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nomor` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_usaha_id` bigint unsigned NOT NULL,
  `jenis` enum('utang','piutang') COLLATE utf8mb4_unicode_ci NOT NULL,
  `mitra_id` bigint unsigned DEFAULT NULL,
  `tanggal` date NOT NULL,
  `jatuh_tempo` date DEFAULT NULL,
  `jumlah` decimal(18,2) NOT NULL,
  `terbayar` decimal(18,2) NOT NULL DEFAULT '0.00',
  `status` enum('belum_lunas','lunas') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_lunas',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `utang_piutang_nomor_unik` (`village_id`,`nomor`),
  KEY `utang_piutang_unit_usaha_id_fk` (`unit_usaha_id`),
  KEY `utang_piutang_mitra_id_fk` (`mitra_id`),
  KEY `utang_piutang_tanggal_idx` (`village_id`,`tanggal`),
  KEY `utang_piutang_status_idx` (`village_id`,`status`),
  KEY `utang_piutang_created_by_index` (`created_by`),
  CONSTRAINT `utang_piutang_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `utang_piutang_mitra_id_fk` FOREIGN KEY (`mitra_id`) REFERENCES `mitra_bumdes` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `utang_piutang_unit_usaha_id_fk` FOREIGN KEY (`unit_usaha_id`) REFERENCES `unit_usaha` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `utang_piutang` DISABLE KEYS */;
/*!40000 ALTER TABLE `utang_piutang` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `village_index_assessments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `version_id` bigint unsigned NOT NULL,
  `tahun` int NOT NULL,
  `jenis` enum('resmi','internal','simulasi') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'internal',
  `nilai` decimal(14,4) DEFAULT NULL,
  `status_desa` enum('mandiri','maju','berkembang','tertinggal','sangat_tertinggal','belum_dihitung') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_dihitung',
  `status` enum('draf','menunggu_verifikasi','perlu_perbaikan','terverifikasi','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draf',
  `cakupan` decimal(14,2) NOT NULL DEFAULT '0.00',
  `sumber` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `salinan_metode` json DEFAULT NULL,
  `dihitung_pada` datetime DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `kunci_impor` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `index_assessments_periode_unik` (`village_id`,`version_id`,`tahun`,`jenis`),
  KEY `village_index_assessments_version_id_fk` (`version_id`),
  KEY `village_index_assessments_status_idx` (`village_id`,`status`),
  KEY `village_index_assessments_created_by_index` (`created_by`),
  CONSTRAINT `village_index_assessments_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `village_index_assessments_version_id_fk` FOREIGN KEY (`version_id`) REFERENCES `village_index_versions` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `village_index_assessments` DISABLE KEYS */;
/*!40000 ALTER TABLE `village_index_assessments` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `village_index_dimensions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `version_id` bigint unsigned NOT NULL,
  `urutan` int NOT NULL,
  `kode` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `skor_maks` decimal(14,4) NOT NULL,
  `bobot` decimal(14,4) DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `index_dimensions_kode_unik` (`version_id`,`kode`),
  KEY `village_index_dimensions_created_by_index` (`created_by`),
  CONSTRAINT `village_index_dimensions_version_id_fk` FOREIGN KEY (`version_id`) REFERENCES `village_index_versions` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `village_index_dimensions` DISABLE KEYS */;
INSERT INTO `village_index_dimensions` (`id`, `version_id`, `urutan`, `kode`, `nama`, `skor_maks`, `bobot`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,1,1,'IKS','Indeks Ketahanan Sosial',1.0000,33.3333,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(2,1,2,'IKE','Indeks Ketahanan Ekonomi',1.0000,33.3333,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(3,1,3,'IKL','Indeks Ketahanan Lingkungan',1.0000,33.3333,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(4,2,1,'D1','Layanan Dasar',170.0000,26.7700,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(5,2,2,'D2','Sosial',85.0000,13.3900,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(6,2,3,'D3','Ekonomi',160.0000,25.2000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(7,2,4,'D4','Lingkungan',90.0000,14.1700,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(8,2,5,'D5','Aksesibilitas',50.0000,7.8700,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(9,2,6,'D6','Tata Kelola Pemerintahan Desa',80.0000,12.6000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL);
/*!40000 ALTER TABLE `village_index_dimensions` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `village_index_history` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `assessment_id` bigint unsigned NOT NULL,
  `waktu` datetime NOT NULL,
  `keputusan` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai` decimal(14,4) DEFAULT NULL,
  `status_desa` enum('mandiri','maju','berkembang','tertinggal','sangat_tertinggal','belum_dihitung') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `oleh` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `village_index_history_desa_fk` (`village_id`),
  KEY `village_index_history_assessment_id_fk` (`assessment_id`),
  KEY `village_index_history_created_by_index` (`created_by`),
  CONSTRAINT `village_index_history_assessment_id_fk` FOREIGN KEY (`assessment_id`) REFERENCES `village_index_assessments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `village_index_history_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `village_index_history` DISABLE KEYS */;
/*!40000 ALTER TABLE `village_index_history` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `village_index_indicators` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `dimension_id` bigint unsigned NOT NULL,
  `urutan` int NOT NULL,
  `subdimensi` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `indikator` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pertanyaan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `opsi` json DEFAULT NULL,
  `skor_maks` decimal(14,4) NOT NULL DEFAULT '5.0000',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `index_indicators_urutan_unik` (`dimension_id`,`urutan`),
  KEY `village_index_indicators_created_by_index` (`created_by`),
  CONSTRAINT `village_index_indicators_dimension_id_fk` FOREIGN KEY (`dimension_id`) REFERENCES `village_index_dimensions` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `village_index_indicators` DISABLE KEYS */;
INSERT INTO `village_index_indicators` (`id`, `dimension_id`, `urutan`, `subdimensi`, `indikator`, `pertanyaan`, `opsi`, `skor_maks`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,4,1,'Pendidikan','1. Akses Terhadap PAUD/TK/Sederajat','Ketersediaan','{\"1\": \"Tidak ada PAUD/TK/Sederajat\", \"2\": \"Terdapat 1 PAUD/TK/Sederajat\", \"3\": \"Terdapat 2 PAUD/TK/Sederajat\", \"4\": \"Terdapat 3-4 PAUD/TK/Sederajat\", \"5\": \"PAUD/TK/Sederajat\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(2,4,2,'Pendidikan','1. Akses Terhadap PAUD/TK/Sederajat','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >0,5 Km, waktu >1-3 menit, transportasi tidak ada; jarak >0,5 Km, waktu >3 menit, transportasi ada; jarak >0,5 Km, waktu >3 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,1-0,5 Km, waktu >1-3 menit, transportasi tidak ada; jarak >0,1-0,5 Km, waktu >3 menit, transportasi tidak ada; jarak >0,5 Km, waktu 0-1 menit, transportasi tidak ada; jarak >0,5 Km, waktu >0-1 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-0,1 Km, waktu >3 menit, transportasi tidak ada; jarak >0,1-0,5 Km, waktu >1-3 menit, transportasi ada; jarak >0,1-0,5 Km, waktu >3 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,1 Km, waktu >1-3 menit, transportasi tidak ada; jarak >0,1-0,5 Km, waktu 0-1 menit, transportasi ada; jarak >0,1-0,5 Km, waktu 0-1 menit, transportasi tidak ada; jarak >0,5 Km, waktu 0-1 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,1 Km, waktu 0-1 menit, transportasi ada; jarak 0-0,1 Km, waktu 0-1 menit, transportasi tidak ada; jarak 0-0,1 Km, waktu >1-3 menit, transportasi ada; jarak 0-0,1 Km, waktu >3 menit, transportasi ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(3,4,3,'Pendidikan','1. Akses Terhadap PAUD/TK/Sederajat','Angka Partisipasi Murni (APM)','{\"1\": \"Mempunyai persentase 0-20%\", \"2\": \"Mempunyai persentase >20 - 40%\", \"3\": \"Mempunyai persentase >40 - 60%\", \"4\": \"Mempunyai persentase >60 - 80%\", \"5\": \"Mempunyai persentase >80 - 100%\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(4,4,4,'Pendidikan','2. Akses Terhadap SD/MI/Sederajat','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >0,5 Km, waktu >1-3 menit, transportasi tidak ada; jarak >0,5 Km, waktu >3 menit, transportasi ada; jarak >0,5 Km, waktu >3 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,15-0,5 Km, waktu >1-3 menit, transportasi tidak ada; jarak >0,15-0,5 Km, waktu >3 menit, transportasi tidak ada; jarak >0,5 Km, waktu 0-1 menit, transportasi tidak ada; jarak >0,5 Km, waktu >0-1 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-0,15 Km, waktu >3 menit, transportasi tidak ada; jarak >0,15-0,5 Km, waktu >1-3 menit, transportasi ada; jarak >0,15-0,5 Km, waktu >3 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,15 Km, waktu >1-3 menit, transportasi tidak ada; jarak >0,15-0,5 Km, waktu 0-1 menit, transportasi ada; jarak >0,15-0,5 Km, waktu 0-1 menit, transportasi tidak ada; jarak >0,5 Km, waktu 0-1 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,15 Km, waktu 0-1 menit, transportasi ada; jarak 0-0,15 Km, waktu 0-1 menit, transportasi tidak ada; jarak 0-0,15 Km, waktu >1-3 menit, transportasi ada; jarak 0-0,15 Km, waktu >3 menit, transportasi ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(5,4,5,'Pendidikan','2. Akses Terhadap SD/MI/Sederajat','Angka Partisipasi Murni (APM)','{\"1\": \"Mempunyai persentase 0-20%\", \"2\": \"Mempunyai persentase >20 - 40%\", \"3\": \"Mempunyai persentase >40 - 60%\", \"4\": \"Mempunyai persentase >60 - 80%\", \"5\": \"Mempunyai persentase >80 - 100%\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(6,4,6,'Pendidikan','3. Akses Terhadap SMP/MTs/Sederajat','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >2 Km, waktu >3-8 menit, transportasi tidak ada; jarak >2 Km, waktu >8 menit, transportasi ada; jarak >2 Km, waktu >8 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,5-2 Km, waktu >3-8 menit, transportasi tidak ada; jarak >0,5-2 Km, waktu >8 menit, transportasi tidak ada; jarak >2 Km, waktu 0-3 menit, transportasi tidak ada; jarak >2 Km, waktu >3-8 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-0,5 Km, waktu >8 menit, transportasi tidak ada; jarak >0,5-2 Km, waktu >3-8 menit, transportasi ada; jarak >0,5-2 Km, waktu >8 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,5 Km, waktu >3-8 menit, transportasi tidak ada; jarak >0,5-2 Km, waktu 0-3 menit, transportasi ada; jarak >0,5-2 Km, waktu 0-3 menit, transportasi tidak ada; jarak >2 Km, waktu 0-3 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,5 Km, waktu 0-3 menit, transportasi ada; jarak 0-0,5 Km, waktu 0-3 menit, transportasi tidak ada; jarak 0-0,5 Km, waktu >3-8 menit, transportasi ada; jarak 0-0,5 Km, waktu >8 menit, transportasi ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(7,4,7,'Pendidikan','3. Akses Terhadap SMP/MTs/Sederajat','Angka Partisipasi Murni (APM)','{\"1\": \"Mempunyai persentase 0-20%\", \"2\": \"Mempunyai persentase >20 - 40%\", \"3\": \"Mempunyai persentase >40 - 60%\", \"4\": \"Mempunyai persentase >60 - 80%\", \"5\": \"Mempunyai persentase >80 - 100%\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(8,4,8,'Pendidikan','4. Akses Terhadap SMA/SMK/MA/MAK/Sederajat','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >5 Km, waktu >5-15 menit, transportasi tidak ada; jarak >5 Km, waktu >15 menit, transportasi ada; jarak >5 Km, waktu >15 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >1-5 Km, waktu >5-15 menit, transportasi tidak ada; jarak >1-5 Km, waktu >15 menit, transportasi tidak ada; jarak >5 Km, waktu 0-5 menit, transportasi tidak ada; jarak >5 Km, waktu >5-15 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-1 Km, waktu >15 menit, transportasi tidak ada; jarak >1-5 Km, waktu >5-15 menit, transportasi ada; jarak >1-5 Km, waktu >15 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-1 Km, waktu >5-15 menit, transportasi tidak ada; jarak >1-5 Km, waktu 0-5 menit, transportasi ada; jarak >1-5 Km, waktu 0-5 menit, transportasi tidak ada; jarak >5 Km, waktu 0-5 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-1 Km, waktu 0-5 menit, transportasi ada; jarak 0-1 Km, waktu 0-5 menit, transportasi tidak ada; jarak 0-1 Km, waktu >5-15 menit, transportasi ada; jarak 0-1 Km, waktu >15 menit, transportasi ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(9,4,9,'Pendidikan','4. Akses Terhadap SMA/SMK/MA/MAK/Sederajat','Angka Partisipasi Murni (APM)','{\"1\": \"0-20%\", \"2\": \">20-40%\", \"3\": \">40-60%\", \"4\": \">60-80%\", \"5\": \">80%\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(10,4,10,'Kesehatan','5. Layanan Sarana Kesehatan','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >2 Km, waktu >3-8 menit, transportasi tidak ada; jarak >2 Km, waktu >8 menit, transportasi ada; jarak >2 Km, waktu >8 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,2-2 Km, waktu >3-8 menit, transportasi tidak ada; jarak >0,2-2 Km, waktu >8 menit, transportasi tidak ada; jarak >2 Km, waktu 0-3 menit, transportasi tidak ada; jarak >2 Km, waktu >3-8 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-0,5 Km, waktu >8 menit, transportasi tidak ada; jarak >0,5-2 Km, waktu >3-8 menit, transportasi ada; jarak >0,5-2 Km, waktu >8 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,5 Km, waktu >3-8 menit, transportasi tidak ada; jarak >0,5-2 Km, waktu 0-3 menit, transportasi ada; jarak >0,5-2 Km, waktu 0-3 menit, transportasi tidak ada; jarak >2 Km, waktu 0-3 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,5 Km, waktu 0-3 menit, transportasi ada; jarak 0-0,5 Km, waktu 0-3 menit, transportasi tidak ada; jarak 0-0,5 Km, waktu >3-8 menit, transportasi ada; jarak 0-0,5 Km, waktu >8 menit, transportasi ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(11,4,11,'Kesehatan','6. Fasilitas Kesehatan pos kesehatan Desa, pondok bersalin Desa, atau pos pelayanan terpadu','Ketersediaan','{\"1\": \"Tidak ada\", \"5\": \"Terdapat\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(12,4,12,'Kesehatan','6. Fasilitas Kesehatan pos kesehatan Desa, pondok bersalin Desa, atau pos pelayanan terpadu','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >5 Km, waktu >2-15 menit, transportasi tidak ada; jarak >5 Km, waktu >15 menit, transportasi ada; jarak >5 Km, waktu >15 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,3-5 Km, waktu >2-15 menit, transportasi tidak ada; jarak >0,3-5 Km, waktu >15 menit, transportasi tidak ada; jarak >5 Km, waktu 0-2 menit, transportasi tidak ada; jarak >5 Km, waktu >2-15 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-0,3 Km, waktu >15 menit, transportasi tidak ada; jarak >0,3-5 Km, waktu >2-15 menit, transportasi ada; jarak >0,3-5 Km, waktu >15 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,3 Km, waktu >2-15 menit, transportasi tidak ada; jarak >0,3-5 Km, waktu 0-2 menit, transportasi ada; jarak >0,3-5 Km, waktu 0-2 menit, transportasi tidak ada; jarak >5 Km, waktu 0-2 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,3 Km, waktu 0-2 menit, transportasi ada; jarak 0-0,3 Km, waktu 0-2 menit, transportasi tidak ada; jarak 0-0,3 Km, waktu >2-15 menit, transportasi ada; jarak 0-0,3 Km, waktu >15 menit, transportasi ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(13,4,13,'Kesehatan','7. Aktivitas Posyandu','Ketersediaan','{\"1\": \"Tidak ada Posyandu\", \"5\": \"Terdapat Posyandu\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(14,4,14,'Kesehatan','7. Aktivitas Posyandu','Jumlah Aktivitas Rutin','{\"1\": \"Tidak ada aktivitas\", \"2\": \"Rutin 1 kali per tahun\", \"3\": \"Rutin 2-4 kali per tahun\", \"4\": \"Rutin 5-7 kali per tahun\", \"5\": \"Rutin 8 kali atau lebih per tahun\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(15,4,15,'Kesehatan','7. Aktivitas Posyandu','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >3,5 Km, waktu >3-10 menit, transportasi tidak ada; jarak >3,5 Km, waktu >10 menit, transportasi ada; jarak >3,5 Km, waktu >10 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,5-3,5 Km, waktu >3-10 menit, transportasi tidak ada; jarak >0,5-3,5 Km, waktu >10 menit, transportasi tidak ada; jarak >3,5 Km, waktu 0-3 menit, transportasi tidak ada; jarak >3,5 Km, waktu >3-10 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-0,5 Km, waktu >10 menit, transportasi tidak ada; jarak >0,5-3,5 Km, waktu >3-10 menit, transportasi ada; jarak >0,5-3,5 Km, waktu >10 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,5 Km, waktu >3-10 menit, transportasi tidak ada; jarak >0,5-3,5 Km, waktu 0-3 menit, transportasi ada; jarak >0,5-3,5 Km, waktu 0-3 menit, transportasi tidak ada; jarak >3,5 Km, waktu 0-3 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,5 Km, waktu 0-3 menit, transportasi ada; jarak 0-0,5 Km, waktu 0-3 menit, transportasi tidak ada; jarak 0-0,5 Km, waktu >3-10 menit, transportasi ada; jarak 0-0,5 Km, waktu >10 menit, transportasi ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(16,4,16,'Kesehatan','8. Layanan Dokter','Ketersediaan Layanan Dokter','{\"1\": \"Tidak Tersedia Layanan\", \"5\": \"Tersedia Layanan\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(17,4,17,'Kesehatan','8. Layanan Dokter','Hari Operasional','{\"1\": \"Tidak memiliki waktu operasional yang tetap\", \"3\": \"Tersedia 1 kali lebih dari seminggu\", \"5\": \"Tersedia 1 kali dalam seminggu\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(18,4,18,'Kesehatan','8. Layanan Dokter','Penyedia Layanan','{\"1\": \"Yayasan/Swasta/Masyarakat\", \"5\": \"Pemerintah\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(19,4,19,'Kesehatan','8. Layanan Dokter','Penyedia transportasi penunjang','{\"1\": \"Tidak Tersedia Sarana Transportasi\", \"5\": \"Tersedia Sarana Transportasi yang bisa diakses untuk menuju fasilitas Layanan dokter di Desa\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(20,4,20,'Kesehatan','9. Layanan Bidan','Ketersediaan Layanan','{\"1\": \"Tidak Tersedia Layanan\", \"5\": \"Tersedia Layanan\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(21,4,21,'Kesehatan','9. Layanan Bidan','Hari Operasional','{\"1\": \"Tidak memiliki waktu operasional yang tetap\", \"3\": \"Tersedia 1 kali lebih dari seminggu\", \"5\": \"Tersedia 1 kali dalam seminggu\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(22,4,22,'Kesehatan','9. Layanan Bidan','Penyedia Layanan','{\"1\": \"Yayasan/Swasta/Masyarakat\", \"5\": \"Pemerintah\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(23,4,23,'Kesehatan','9. Layanan Bidan','Penyedia transportasi penunjang','{\"1\": \"Tidak Tersedia Sarana Transportasi\", \"5\": \"Tersedia Sarana Transportasi yang bisa diakses untuk menuju fasilitas Layanan Bidan di Desa\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(24,4,24,'Kesehatan','10. Layanan Tenaga Kesehatan','Ketersediaan layanan','{\"1\": \"Tidak tersedia layanan\", \"5\": \"Tersedia layanan\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(25,4,25,'Kesehatan','10. Layanan Tenaga Kesehatan','Hari Operasional','{\"1\": \"Tidak memiliki waktu operasional yang tetap\", \"3\": \"Tersedia 1 kali lebih dari seminggu\", \"5\": \"Tersedia 1 kali dalam seminggu\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(26,4,26,'Kesehatan','10. Layanan Tenaga Kesehatan','Penyedia Layanan','{\"1\": \"Yayasan/Swasta/Masyarakat\", \"5\": \"Pemerintah\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(27,4,27,'Kesehatan','10. Layanan Tenaga Kesehatan','Penyedia transportasi penunjang','{\"1\": \"Tidak Tersedia Sarana Transportasi\", \"5\": \"Tersedia Sarana Transportasi yang bisa diakses untuk menuju fasilitas Layanan Tenaga Kesehatan di Desa\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(28,4,28,'Kesehatan','11. Jaminan Kesehatan Nasional','Persentase kepesertaan Jaminan Kesehatan Nasional','{\"1\": \"Persentase 0 - 20%\", \"2\": \"Persentase >20 - 40%\", \"3\": \"Persentase >40 - 60%\", \"4\": \"Persentase >60 - 80%\", \"5\": \"Persentase >80 - 100%\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(29,4,29,'Kesehatan','11. Jaminan Kesehatan Nasional','Kegiatan sosialisasi dan/atau advokasi','{\"1\": \"Tidak terdapat kegiatan\", \"5\": \"Terdapat kegiatan\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(30,4,30,'Utilitas Dasar','12. Air Minum','Hari operasional penyediaan Air Minum di Desa dalam kurun waktu satu minggu','{\"1\": \"Kurang dari 4 hari\", \"3\": \"4-6 hari\", \"5\": \"7 hari\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(31,4,31,'Utilitas Dasar','12. Air Minum','Ketersediaan Air Minum untuk warga Desa','{\"1\": \"Sangat sedikit warga yang bisa mengakses air minum (<50%)\", \"3\": \"Sebagian warga bisa mengakses air minum (50-100%)\", \"5\": \"Seluruh warga sudah bisa mengakses air minum (100%)\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(32,4,32,'Utilitas Dasar','12. Air Minum','Kemudahan akses Air Minum untuk warga di Desa','{\"1\": \"Sulit (masih memakai 1 sumber mata air atau air tanah)\", \"3\": \"Sedang (sebagian terlayani PDAM, sebagian memakai air tanah)\", \"5\": \"Mudah (sudah terlayani PDAM secara menyeluruh)\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(33,4,33,'Utilitas Dasar','12. Air Minum','Kualitas air minum di Desa','{\"1\": \"Tidak layak (berbau, berwarna, dan berasa)\", \"5\": \"Layak (tidak berbau, tidak berwarna, dan tidak berasa)\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(34,4,34,'Utilitas Dasar','13. Persentase Rumah Tidak Layak Huni','Persentase rumah tidak layak huni','{\"1\": \"Persentase >80 - 100%\", \"2\": \"Persentase >60 - 80%\", \"3\": \"Persentase >40 - 60%\", \"4\": \"Persentase >20 - 40%\", \"5\": \"Persentase <20 %\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(35,5,35,'Aktivitas','14. Kearifan Sosial/ Budaya','Kearifan budaya/sosial','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(36,5,36,'Aktivitas','14. Kearifan Sosial/ Budaya','Kearifan budaya/sosial masih dipertahankan/dilestarikan','{\"1\": \"Tidak ada yang dipertahankan\", \"3\": \"Kurang dari 3 yang dipertahankan\", \"5\": \"Lebih dari 3 yang dipertahankan\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(37,5,37,'Aktivitas','15. Frekuensi Gotong Royong','Kegiatan Gotong Royong','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(38,5,38,'Aktivitas','15. Frekuensi Gotong Royong','Frekuensi kegiatan Gotong Royong','{\"1\": \"Tidak terdapat kegiatan\", \"3\": \"Terdapat 1-2 kegiatan dalam 1 bulan\", \"5\": \"Terdapat > 2 kegiatan dalam 1 bulan\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(39,5,39,'Aktivitas','15. Frekuensi Gotong Royong','Keterlibatan Warga Gotong Royong','{\"1\": \"Tidak terdapat kegiatan\", \"3\": \"Sebagian kecil warga terlibat (<50%)\", \"5\": \"Sebagian besar warga terlibat (>=50%)\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(40,5,40,'Aktivitas','16. Kegiatan Olahraga','Frekuensi Kegiatan Olahraga dalam 1 bulan','{\"1\": \"Rata-rata tidak terdapat kegiatan\", \"2\": \"Rata-rata terdapat 1 kali kegiatan\", \"3\": \"Rata-rata terdapat 2-3 kali kegiatan\", \"4\": \"Rata-rata terdapat 4-5 kali kegiatan\", \"5\": \"Rata-rata terdapat >5 kali kegiatan\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(41,5,41,'Aktivitas','17. Mitigasi dan Penanganan Konflik Sosial','Penyelesaian Konflik secara damai','{\"1\": \"Tidak ada\", \"3\": \"Ada tetapi tidak tuntas\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(42,5,42,'Aktivitas','17. Mitigasi dan Penanganan Konflik Sosial','Peran Aparat keamanan menjadi mediator','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(43,5,43,'Aktivitas','17. Mitigasi dan Penanganan Konflik Sosial','Peran aparat pemerintah','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(44,5,44,'Aktivitas','17. Mitigasi dan Penanganan Konflik Sosial','Peran tokoh masyarakat','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(45,5,45,'Aktivitas','17. Mitigasi dan Penanganan Konflik Sosial','Peran tokoh agama','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(46,5,46,'Aktivitas','18. Satuan keamanan lingkungan','Terdapat Satuan Keamanan Lingkungan','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(47,5,47,'Aktivitas','18. Satuan keamanan lingkungan','Terdapat Aktivitas Satuan Keamanan Lingkungan','{\"1\": \"Tidak terdapat aktivitas\", \"2\": \"Terdapat 1 kali aktivitas\", \"3\": \"Terdapat 2 kali aktivitas\", \"4\": \"Terdapat 3 kali aktivitas\", \"5\": \"Terdapat >3 kali aktivitas\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(48,5,48,'Fasilitas Masyarakat','19. Taman Bacaan Masyarakat/Perpustakaan Desa','Terdapat taman bacaan masyarakat/perpustakaan Desa','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(49,5,49,'Fasilitas Masyarakat','19. Taman Bacaan Masyarakat/Perpustakaan Desa','Hari Operasional','{\"1\": \"Tidak beroperasi\", \"2\": \"Beroperasi selama 1 hari\", \"3\": \"Beroperasi selama 2-3 hari\", \"4\": \"Beroperasi selama 4-5 hari\", \"5\": \"Beroperasi selama 6-7 hari\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(50,5,50,'Fasilitas Masyarakat','20. Fasilitas Olahraga','Ketersediaan fasilitas dan kondisi/keadaan','{\"1\": \"Rata-rata tidak terdapat fasilitas\", \"2\": \"Rata-rata kondisi fasilitas rusak parah\", \"3\": \"Rata-rata kondisi fasilitas rusak sedang\", \"4\": \"Rata-rata fasilitas rusak ringan\", \"5\": \"Rata-rata fasilitas baik\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(51,5,51,'Fasilitas Masyarakat','21. Keberadaan Ruang Publik Terbuka','Keberadaan Fasilitas/Keadaan Ruang Publik Terbuka','{\"1\": \"Rata-rata tidak terdapat fasilitas\", \"2\": \"Rata-rata kondisi fasilitas rusak parah\", \"3\": \"Rata-rata kondisi fasilitas rusak sedang\", \"4\": \"Rata-rata fasilitas rusak ringan\", \"5\": \"Rata-rata fasilitas baik\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(52,6,52,'Produksi Desa','22. Keragaman Aktivitas Ekonomi','Keragaman Aktivitas Ekonomi','{\"1\": \"Terdapat 1 sektor/aktivitas\", \"3\": \"Terdapat 2 sektor/aktivitas\", \"5\": \"Terdapat lebih dari 2 sektor/aktivitas\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(53,6,53,'Produksi Desa','22. Keragaman Aktivitas Ekonomi','Keaktifan Aktivitas Ekonomi','{\"1\": \"Tidak aktif (tidak memiliki produk/jasa yang dihasilkan)\", \"5\": \"Aktif (memiliki produk/jasa yang dihasilkan)\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(54,6,54,'Produksi Desa','23. Produk Unggulan Desa','Ketersediaan Produk Unggulan Desa','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(55,6,55,'Produksi Desa','23. Produk Unggulan Desa','Cakupan Pasar Produk Unggulan','{\"1\": \"Penjualan masih di dalam Desa\", \"5\": \"Penjualan sudah sampai keluar Desa\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(56,6,56,'Produksi Desa','23. Produk Unggulan Desa','Ketersediaan Merek Dagang','{\"1\": \"Merek dagang tidak terdaftar\", \"5\": \"Merek dagang terdaftar\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(57,6,57,'Produksi Desa','24. Ekonomi Kreatif','Terdapat Kearifan Lokal atau Kebudayaan sebagai Kegiatan Ekonomi','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(58,6,58,'Produksi Desa','25. Kerja sama Desa','Telah dilakukan Kerjasama Desa dengan Desa lainnya','{\"1\": \"Belum\", \"5\": \"Sudah\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(59,6,59,'Produksi Desa','25. Kerja sama Desa','Telah dilakukan kerjasama Desa dengan pihak ketiga','{\"1\": \"Belum\", \"5\": \"Sudah\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(60,6,60,'Fasilitas Pendukung Ekonomi','26. Akses Terhadap Pendidikan Non-Formal, Pusat Keterampilan, atau Kursus','Ketersediaan pendidikan non-formal, pusat keterampilan, atau kursus','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(61,6,61,'Fasilitas Pendukung Ekonomi','26. Akses Terhadap Pendidikan Non-Formal, Pusat Keterampilan, atau Kursus','Keterlibatan pendidikan non-formal, pusat keterampilan, atau kursus','{\"1\": \"Tidak aktif\", \"3\": \"Melibatkan sebagian kecil /<50% angkatan kerja yang tidak bekerja di Desa\", \"5\": \"Melibatkan sebagian besar />50% angkatan kerja yang tidak bekerja di Desa\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(62,6,62,'Fasilitas Pendukung Ekonomi','27. Pasar Rakyat','Ketersediaan','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(63,6,63,'Fasilitas Pendukung Ekonomi','27. Pasar Rakyat','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >3 Km, waktu >2-10 menit, transportasi tidak ada; jarak >3 Km, waktu >10 menit, transportasi ada; jarak >3 Km, waktu >10 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,2-3 Km, waktu >2-10 menit, transportasi tidak ada; jarak >0,2-3 Km, waktu >10 menit, transportasi tidak ada; jarak >3 Km, waktu 0-2 menit, transportasi tidak ada; jarak >3 Km, waktu >2-10 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-0,2 Km, waktu >10 menit, transportasi tidak ada; jarak >0,2-3 Km, waktu >2-10 menit, transportasi ada; jarak >0,2-3 Km, waktu >10 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,2 Km, waktu >2-10 menit, transportasi tidak ada; jarak >0,2-3 Km, waktu 0-2 menit, transportasi ada; jarak >0,2-3 Km, waktu 0-2 menit, transportasi tidak ada; jarak >3 Km, waktu 0-2 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,2 Km, waktu 0-2 menit, transportasi ada; jarak 0-0,2 Km, waktu 0-2 menit, transportasi tidak ada; jarak 0-0,2 Km, waktu >2-10 menit, transportasi ada; jarak 0-0,2 Km, waktu >10 menit, transportasi ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(64,6,64,'Fasilitas Pendukung Ekonomi','28. Toko/Pertokoan','Ketersediaan','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(65,6,65,'Fasilitas Pendukung Ekonomi','28. Toko/Pertokoan','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >15 Km, waktu >3-15 menit, transportasi tidak ada; jarak >15 Km, waktu >15 menit, transportasi ada; jarak >15 Km, waktu >15 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,5-15 Km, waktu >3-15 menit, transportasi tidak ada; jarak >0,5-15 Km, waktu >15 menit, transportasi tidak ada; jarak >15 Km, waktu 0-3 menit, transportasi tidak ada; jarak >15 Km, waktu >3-15 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-3 Km, waktu >30 menit, transportasi tidak ada; jarak >3-12 Km, waktu >5-30 menit, transportasi ada; jarak >3-12 Km, waktu >30 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,5 Km, waktu >3-15 menit, transportasi tidak ada; jarak >0,5-15 Km, waktu 0-3 menit, transportasi ada; jarak >0,5-15 Km, waktu 0-3 menit, transportasi tidak ada; jarak >15 Km, waktu 0-3 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,5 Km, waktu 0-3 menit, transportasi ada; jarak 0-0,5 Km, waktu 0-3 menit, transportasi tidak ada; jarak 0-0,5 Km, waktu >3-15 menit, transportasi ada; jarak 0-0,5 Km, waktu >15 menit, transportasi ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(66,6,66,'Fasilitas Pendukung Ekonomi','29. Kedai/Rumah Makan','Ketersediaan','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(67,6,67,'Fasilitas Pendukung Ekonomi','29. Kedai/Rumah Makan','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >5 Km, waktu >2-15 menit, transportasi tidak ada; jarak >5 Km, waktu >15 menit, transportasi ada; jarak >5 Km, waktu >15 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,35-5 Km, waktu >2-15 menit, transportasi tidak ada; jarak >0,35-5 Km, waktu >15 menit, transportasi tidak ada; jarak >5 Km, waktu 0-2 menit, transportasi tidak ada; jarak >5 Km, waktu >2-15 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-35 Km, waktu >15 menit, transportasi tidak ada; jarak >0,35-5 Km, waktu >2-15 menit, transportasi ada; jarak >0,35-5 Km, waktu >15 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,35 Km, waktu >2-15 menit, transportasi tidak ada; jarak >0,35-5 Km, waktu 0-2 menit, transportasi ada; jarak >0,35-5 Km, waktu 0-2 menit, transportasi tidak ada; jarak >5 Km, waktu 0-2 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,35 Km, waktu 0-2 menit, transportasi ada; jarak 0-0,35 Km, waktu 0-2 menit, transportasi tidak ada; jarak 0-0,35 Km, waktu >2-15 menit, transportasi ada; jarak 0-0,35 Km, waktu >15 menit, transportasi ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(68,6,68,'Fasilitas Pendukung Ekonomi','30. Penginapan','Ketersediaan','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(69,6,69,'Fasilitas Pendukung Ekonomi','30. Penginapan','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >18 Km, waktu >8-40 menit, transportasi tidak ada; jarak >18 Km, waktu >40 menit, transportasi ada; jarak >18 Km, waktu >40 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >2,5-18 Km, waktu >8-40 menit, transportasi tidak ada; jarak >2,5-18 Km, waktu >40 menit, transportasi tidak ada; jarak >18 Km, waktu 0-8 menit, transportasi tidak ada; jarak >18 Km, waktu >8-40 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-2,5 Km, waktu >30 menit, transportasi tidak ada; jarak >2,5-18 Km, waktu >8-40 menit, transportasi ada; jarak >2,5-18 Km, waktu >40 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-2,5 Km, waktu >8-40 menit, transportasi tidak ada; jarak >2,5-18 Km, waktu 0-8 menit, transportasi ada; jarak >2,5-18 Km, waktu 0-8 menit, transportasi tidak ada; jarak >18 Km, waktu 0-8 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,25 Km, waktu 0-8 menit, transportasi ada; jarak 0-0,25 Km, waktu 0-8 menit, transportasi tidak ada; jarak 0-0,25 Km, waktu >8-40 menit, transportasi ada; jarak 0-0,25 Km, waktu >40 menit, transportasi ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(70,6,70,'Fasilitas Pendukung Ekonomi','31. Layanan Pos dan Logistik','Ketersediaan','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(71,6,71,'Fasilitas Pendukung Ekonomi','31. Layanan Pos dan Logistik','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >6,5 Km, waktu >3-15 menit, transportasi tidak ada; jarak >6,5 Km, waktu >15 menit, transportasi ada; jarak >6,5 Km, waktu >15 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,5-6,5 Km, waktu >3-15 menit, transportasi tidak ada; jarak >0,5-6,5 Km, waktu >15 menit, transportasi tidak ada; jarak >6,5 Km, waktu 0-3 menit, transportasi tidak ada; jarak >6,5 Km, waktu >5-15 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-0,5 Km, waktu >15 menit, transportasi tidak ada; jarak >0,5-6,5 Km, waktu >3-15 menit, transportasi ada; jarak >0,5-6,5 Km, waktu >15 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,5 Km, waktu >3-15 menit, transportasi tidak ada; jarak >0,5-6,5 Km, waktu 0-3 menit, transportasi ada; jarak >0,5-6,5 Km, waktu 0-3 menit, transportasi tidak ada; jarak >6,5 Km, waktu 0-3 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,5 Km, waktu 0-3 menit, transportasi ada; jarak 0-0,5 Km, waktu 0-3 menit, transportasi tidak ada; jarak 0-0,5 Km, waktu >3-15 menit, transportasi ada; jarak 0-0,5 Km, waktu >15 menit, transportasi ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(72,6,72,'Fasilitas Pendukung Ekonomi','32. Lembaga Ekonomi','Terdapat BUM Desa/BUM Desa Bersama','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(73,6,73,'Fasilitas Pendukung Ekonomi','32. Lembaga Ekonomi','BUM Desa/BUM Desa Bersama Berbadan Hukum','{\"1\": \"Belum berbadan hukum\", \"5\": \"Sudah berbadan hukum\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(74,6,74,'Fasilitas Pendukung Ekonomi','32. Lembaga Ekonomi','Hari Operasional','{\"1\": \"Tidak terdapat lembaga ekonomi\", \"2\": \"Waktu pelayanan tidak pasti\", \"3\": \"Beroperasi 1-3 hari seminggu\", \"4\": \"Beroperasi 4-5 hari seminggu\", \"5\": \"Beroperasi >5 hari seminggu\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(75,6,75,'Fasilitas Pendukung Ekonomi','32. Lembaga Ekonomi','Ketersediaan Lembaga Ekonomi Lainnya','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(76,6,76,'Fasilitas Pendukung Ekonomi','32. Lembaga Ekonomi','Ketersediaan KUD','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(77,6,77,'Fasilitas Pendukung Ekonomi','32. Lembaga Ekonomi','Ketersediaan UMKM','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(78,6,78,'Fasilitas Pendukung Ekonomi','33. Layanan Keuangan','Tersedia Layanan Perbankan','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(79,6,79,'Fasilitas Pendukung Ekonomi','33. Layanan Keuangan','Hari Operasional','{\"1\": \"Tidak terdapat lembaga ekonomi\", \"2\": \"Waktu pelayanan tidak pasti\", \"3\": \"Beroperasi 1-3 hari seminggu\", \"4\": \"Beroperasi 4-5 hari seminggu\", \"5\": \"Beroperasi >5 hari seminggu\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(80,6,80,'Fasilitas Pendukung Ekonomi','33. Layanan Keuangan','Layanan Fasilitas Kredit KUR','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(81,6,81,'Fasilitas Pendukung Ekonomi','33. Layanan Keuangan','Layanan Fasilitas Kredit KKP-E','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(82,6,82,'Fasilitas Pendukung Ekonomi','33. Layanan Keuangan','Layanan Fasilitas Kredit KUK','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(83,6,83,'Fasilitas Pendukung Ekonomi','33. Layanan Keuangan','Status Layanan Fasilitas Kredit','{\"1\": \"Tidak resmi\", \"5\": \"Resmi\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(84,7,84,'Pengelolaan Lingkungan','34. Kearifan Lingkungan','Upaya menjaga/mempertahankan/melestarikan kearifan lingkungan','{\"1\": \"Tidak ada\", \"3\": \"Terdapat hanya 1 kearifan lingkungan yang dijaga/ dipertahankan/ dilestarikan\", \"5\": \"Terdapat lebih dari 1 kearifan lingkungan yang dijaga/ dipertahankan/ dilestarikan\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(85,7,85,'Pengelolaan Lingkungan','34. Kearifan Lingkungan','Peraturan/regulasi yang mengatur terkait pelestarian lingkungan Desa','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(86,7,86,'Pengelolaan Lingkungan','34. Kearifan Lingkungan','Peraturan/regulasi yang mengatur terkait pelestarian lingkungan Desa (butir kedua pada tabel sumber)','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(87,7,87,'Pengelolaan Lingkungan','34. Kearifan Lingkungan','Kegiatan pelestarian lingkungan berbasis kearifan lokal','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(88,7,88,'Pengelolaan Lingkungan','34. Kearifan Lingkungan','Pemanfaatan energi baru terbarukan','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(89,7,89,'Pengelolaan Lingkungan','35. Sistem Pengelolaan Sampah','Tempat Pembuangan Sampah','{\"1\": \"Tidak dibuang ke tempat penampungan sampah\", \"5\": \"Dibuang ke tempat penampungan sampah\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(90,7,90,'Pengelolaan Lingkungan','35. Sistem Pengelolaan Sampah','Pengelolaan sampah','{\"1\": \"Tidak diolah\", \"5\": \"Diolah\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(91,7,91,'Pengelolaan Lingkungan','35. Sistem Pengelolaan Sampah','Pemanfaatan Sampah','{\"1\": \"Tidak dimanfaatkan\", \"5\": \"Dimanfaatkan dan memiliki nilai jual\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(92,7,92,'Pengelolaan Lingkungan','36. Tingkat Pencemaran Lingkungan','Kejadian Pencemaran Lingkungan','{\"1\": \"Skor pencemaran lingkungan bernilai 1\", \"2\": \"Skor pencemaran lingkungan bernilai >=0.5\", \"4\": \"Skor pencemaran lingkungan bernilai <0.5\", \"5\": \"Skor pencemaran lingkungan bernilai 0\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(93,7,93,'Pengelolaan Lingkungan','37. Sistem Pembuangan Air Limbah Rumah Tangga','Tersedia dan Memiliki Jamban','{\"1\": \"Masih menggunakan jamban komunal\", \"3\": \"Sebagian kecil rumah tangga sudah memiliki jamban individu (<50%)\", \"5\": \"Sebagian besar rumah tangga sudah memiliki jamban individu (>=50%)\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(94,7,94,'Pengelolaan Lingkungan','37. Sistem Pembuangan Air Limbah Rumah Tangga','Keberfungsian Jamban','{\"1\": \"Jamban tidak berfungsi\", \"5\": \"Jamban berfungsi\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(95,7,95,'Pengelolaan Lingkungan','37. Sistem Pembuangan Air Limbah Rumah Tangga','Tersedia Septic tank','{\"1\": \"Tidak memiliki septic tank\", \"3\": \"Septic tank bersama/komunal\", \"5\": \"Septic tank sendiri/individu\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(96,7,96,'Pengelolaan Lingkungan','37. Sistem Pembuangan Air Limbah Rumah Tangga','Pembuangan Air limbah Cair Rumah','{\"1\": \"Tidak memiliki aliran khusus/ langsung dibuang ke tanah/sungai/danau/ saluran/irigasi/laut\", \"5\": \"Memiliki aliran khusus (seperti lubang khusus/resapan, dan lainnya)\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(97,7,97,'Penanggulangan Bencana','38. Penanggulangan Bencana','Aspek Informasi Kebencanaan','{\"1\": \"Tidak tersedia data kejadian bencana, indeks resiko bencana dan peta rawan bencana\", \"5\": \"Tersedia data kejadian bencana, indeks resiko bencana dan peta rawan bencana\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(98,7,98,'Penanggulangan Bencana','38. Penanggulangan Bencana','Fasilitas Mitigasi Bencana','{\"1\": \"Tidak ada fasilitas\", \"5\": \"Ada fasilitas (peringatan dini, perlengkapan keselamatan, jalur evakuasi)\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(99,7,99,'Penanggulangan Bencana','38. Penanggulangan Bencana','Akses Menuju Fasilitas Mitigasi Bencana','{\"1\": \"Sangat Sulit: jarak >3 Km, waktu >1-10 menit, transportasi tidak ada; jarak >3 Km, waktu >10 menit, transportasi ada; jarak >3 Km, waktu >10 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,1-3 Km, waktu >1-10 menit, transportasi tidak ada; jarak >0,1-3 Km, waktu >10 menit, transportasi tidak ada; jarak >3 Km, waktu 0-1 menit, transportasi tidak ada; jarak >3 Km, waktu >1-10 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-0,1 Km, waktu >10 menit, transportasi tidak ada; jarak >0,1-3 Km, waktu >1-10 menit, transportasi ada; jarak >0,1-3 Km, waktu >10 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,1 Km, waktu >1-10 menit, transportasi tidak ada; jarak >0,1-3 Km, waktu 0-1 menit, transportasi ada; jarak >0,1-3 Km, waktu 0-1 menit, transportasi tidak ada; jarak >3 Km, waktu 0-1 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,1 Km, waktu 0-1 menit, transportasi ada; jarak 0-0,1 Km, waktu 0-1 menit, transportasi tidak ada; jarak 0-0,1 Km, waktu >1-10 menit, transportasi ada; jarak 0-0,1 Km, waktu >10 menit, transportasi ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(100,7,100,'Penanggulangan Bencana','38. Penanggulangan Bencana','Aktivitas Mitigasi dan atau Rehabilitasi Bencana','{\"1\": \"Tidak ada program penanggulangan bencana\", \"3\": \"Ada program penanggulangan bencana dalam dokumen perencanaan Desa dan tidak terealisasi\", \"5\": \"Ada Program penanggulangan bencana dalam dokumen perencanaan Desa dan terealisasi\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(101,7,101,'Penanggulangan Bencana','38. Penanggulangan Bencana','Fasilitas Aspek Tanggap Darurat Bencana','{\"1\": \"Tidak tersedia titik evakuasi, pos keamanan bencana dan alat kesiapsiagaan bencana\", \"5\": \"Tersedia titik evakuasi, pos keamanan bencana dan alat kesiapsiagaan bencana\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(102,8,102,'Kondisi Akses Jalan','39. Kondisi Jalan di Desa','Jenis Permukaan Jalan','{\"1\": \"Tidak ada akses apapun\", \"2\": \"Akses lainnya\", \"3\": \"Tanah\", \"4\": \"Diperkeras (kerikil, batu, dll)\", \"5\": \"Aspal/beton\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(103,8,103,'Kondisi Akses Jalan','39. Kondisi Jalan di Desa','Kualitas Jalan','{\"1\": \"Rusak berat, tidak dapat dilalui setiap hari\", \"2\": \"Rusak berat, dapat dilalui setiap hari\", \"3\": \"Rusak ringan, tidak dapat dilalui setiap hari\", \"4\": \"Rusak ringan, dapat dilalui setiap hari\", \"5\": \"Baik, dapat dilalui setiap hari\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(104,8,104,'Kondisi Akses Jalan','40. Kondisi Penerangan Jalan Utama Desa','Penerangan Jalan Utama','{\"1\": \"Tidak terdapat PJU\", \"5\": \"Terdapat PJU\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(105,8,105,'Kondisi Akses Jalan','40. Kondisi Penerangan Jalan Utama Desa','Hari Operasional PJU','{\"1\": \"Tidak Teraliri Listrik\", \"2\": \"< 6 Jam dalam 1 hari\", \"4\": \"6-12 Jam dalam 1 hari\", \"5\": \"> 12 Jam dalam 1 hari\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(106,8,106,'Kemudahan Akses','41. Keberadaan Angkutan Perdesaan, Angkutan Lokal, atau angkutan yang sejenis','Angkutan Perdesaan, Angkutan Lokal, atau angkutan yang sejenis','{\"1\": \"Tidak ada Angkutan Umum\", \"5\": \"Ada Angkutan Umum\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(107,8,107,'Kemudahan Akses','41. Keberadaan Angkutan Perdesaan, Angkutan Lokal, atau angkutan yang sejenis','Hari Operasional','{\"1\": \"Tidak ada Transportasi Umum\", \"2\": \"Beroperasi 1-3 hari dalam seminggu\", \"4\": \"Beroperasi 4-6 hari dalam 1 minggu\", \"5\": \"Beroperasi setiap hari dalam seminggu\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(108,8,108,'Kemudahan Akses','42. Akses Listrik','Pelayanan Listrik','{\"1\": \"Tidak Ada\", \"3\": \"Ada sebagian kecil (<= 50% terakses)\", \"5\": \"Ada sebagian besar (> 50 % terakses)\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(109,8,109,'Kemudahan Akses','42. Akses Listrik','Lama Durasi Layanan Listrik','{\"1\": \"Tidak tersedia\", \"2\": \"Tersedia < 6 jam\", \"4\": \"Tersedia 6-12 jam\", \"5\": \"Tersedia >12\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(110,8,110,'Kemudahan Akses','43. Layanan Telekomunikasi','Akses Telepon','{\"1\": \"Tidak ada akses sinyal\", \"3\": \"Ya, tapi sinyal lemah\", \"5\": \"Ya, sinyal kuat\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(111,8,111,'Kemudahan Akses','43. Layanan Telekomunikasi','Akses Internet','{\"1\": \"Tidak ada akses sinyal\", \"2\": \"Terdapat akses 2G dan lainnya\", \"4\": \"Terdapat akses 3G\", \"5\": \"Terdapat akses 4G dan 5G\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(112,9,112,'Kelembagaan dan Pelayanan Desa','44. Pelaksanaan Pelayanan dan Adminsitrasi Desa','Layanan diberikan','{\"1\": \"Kurang dari hari kerja\", \"3\": \"Hanya di Hari Kerja\", \"5\": \"Setiap Hari\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(113,9,113,'Kelembagaan dan Pelayanan Desa','45. Pemanfaatan Teknologi dalam Pelayanan Desa','Publikasi Informasi Pelayanan','{\"1\": \"Belum\", \"5\": \"Sudah\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(114,9,114,'Kelembagaan dan Pelayanan Desa','45. Pemanfaatan Teknologi dalam Pelayanan Desa','Pelayanan Administrasi','{\"1\": \"Belum\", \"5\": \"Sudah\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(115,9,115,'Kelembagaan dan Pelayanan Desa','45. Pemanfaatan Teknologi dalam Pelayanan Desa','Pelayanan Pengaduan','{\"1\": \"Belum\", \"5\": \"Sudah\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(116,9,116,'Kelembagaan dan Pelayanan Desa','45. Pemanfaatan Teknologi dalam Pelayanan Desa','Pelayanan Lainnya','{\"1\": \"Belum\", \"5\": \"Sudah\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(117,9,117,'Kelembagaan dan Pelayanan Desa','46. Musyawarah Desa','Musyawarah Desa dalam 1 Tahun','{\"1\": \"Terlaksana 0-2 kali musdes\", \"2\": \"Terlaksana 3-4 kali musdes\", \"3\": \"Terlaksana 5-6 kali musdes\", \"4\": \"Terlaksana 7-9 kali musdes\", \"5\": \"Terlaksana >=10 kali musdes\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(118,9,118,'Kelembagaan dan Pelayanan Desa','46. Musyawarah Desa','Musyawarah Desa dihadiri oleh unsur masyarakat','{\"1\": \"Tidak Ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(119,9,119,'Tata Kelola Keuangan Desa','47. Pendapatan Asli Desa dan Dana Desa','Pendapatan Asli Desa','{\"1\": \"Tidak Ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(120,9,120,'Tata Kelola Keuangan Desa','47. Pendapatan Asli Desa dan Dana Desa','Peningkatan PADes','{\"1\": \"Menurun\", \"2\": \"Tetap\", \"4\": \"Ya, meningkat 0-1%\", \"5\": \"Ya, meningkat >1%\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(121,9,121,'Tata Kelola Keuangan Desa','47. Pendapatan Asli Desa dan Dana Desa','Penyertaan Modal dari DD ke BUM Desa','{\"1\": \"Tidak\", \"5\": \"Ya\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(122,9,122,'Tata Kelola Keuangan Desa','48. Jumlah Kepemilikan dan Produktivitas Aset Desa','Aset berupa Tanah Desa','{\"1\": \"Tidak Ada\", \"3\": \"Ada, tidak produktif untuk Kepentingan Masyarakat\", \"5\": \"Ada, produktif untuk Kepentingan Masyarakat\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(123,9,123,'Tata Kelola Keuangan Desa','48. Jumlah Kepemilikan dan Produktivitas Aset Desa','Aset berupa Kantor Desa','{\"1\": \"Tidak Ada\", \"3\": \"Ada, tidak produktif untuk Kepentingan Masyarakat\", \"5\": \"Ada, produktif untuk Kepentingan Masyarakat\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(124,9,124,'Tata Kelola Keuangan Desa','48. Jumlah Kepemilikan dan Produktivitas Aset Desa','Aset berupa Pasar Desa','{\"1\": \"Tidak Ada\", \"3\": \"Ada, tidak produktif untuk Kepentingan Masyarakat\", \"5\": \"Ada, produktif untuk Kepentingan Masyarakat\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(125,9,125,'Tata Kelola Keuangan Desa','48. Jumlah Kepemilikan dan Produktivitas Aset Desa','Aset Lainnya','{\"1\": \"Tidak Ada\", \"3\": \"Ada, tidak produktif untuk Kepentingan Masyarakat\", \"5\": \"Ada, produktif untuk Kepentingan Masyarakat\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(126,9,126,'Tata Kelola Keuangan Desa','48. Jumlah Kepemilikan dan Produktivitas Aset Desa','Produktivitas Kepemilikan Aset Desa','{\"1\": \"Aset Desa yang produktif untuk kepentingan masyarakat 0-20%\", \"2\": \"Aset Desa yang produktif untuk kepentingan masyarakat >20 - 40%\", \"3\": \"Aset Desa yang produktif untuk kepentingan masyarakat >40 - 60%\", \"4\": \"Aset Desa yang produktif untuk kepentingan masyarakat >60 - 80%\", \"5\": \"Aset Desa yang produktif untuk kepentingan masyarakat >80 - 100%\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(127,9,127,'Tata Kelola Keuangan Desa','48. Jumlah Kepemilikan dan Produktivitas Aset Desa','Inventarisasi Aset Desa','{\"1\": \"Belum\", \"5\": \"Sudah\"}',5.0000,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL);
/*!40000 ALTER TABLE `village_index_indicators` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `village_index_scores` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `assessment_id` bigint unsigned NOT NULL,
  `dimension_id` bigint unsigned NOT NULL,
  `indicator_id` bigint unsigned DEFAULT NULL,
  `skor` decimal(14,4) DEFAULT NULL,
  `nilai` decimal(14,4) DEFAULT NULL,
  `sumber` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `index_scores_unik` (`assessment_id`,`dimension_id`,`indicator_id`),
  KEY `village_index_scores_desa_fk` (`village_id`),
  KEY `village_index_scores_dimension_id_fk` (`dimension_id`),
  KEY `village_index_scores_indicator_id_fk` (`indicator_id`),
  CONSTRAINT `village_index_scores_assessment_id_fk` FOREIGN KEY (`assessment_id`) REFERENCES `village_index_assessments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `village_index_scores_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `village_index_scores_dimension_id_fk` FOREIGN KEY (`dimension_id`) REFERENCES `village_index_dimensions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `village_index_scores_indicator_id_fk` FOREIGN KEY (`indicator_id`) REFERENCES `village_index_indicators` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `village_index_scores` DISABLE KEYS */;
/*!40000 ALTER TABLE `village_index_scores` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `village_index_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `village_index_types_kode_unik` (`kode`),
  KEY `village_index_types_created_by_index` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `village_index_types` DISABLE KEYS */;
INSERT INTO `village_index_types` (`id`, `kode`, `nama`, `keterangan`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,'IDM','Indeks Desa Membangun','Dipakai sampai tahun 2024. Disimpan sebagai data historis.',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(2,'INDEKS_DESA','Indeks Desa','Menggantikan Indeks Desa Membangun berdasarkan Permendesa PDTT Nomor 9 Tahun 2024.',NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL);
/*!40000 ALTER TABLE `village_index_types` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `village_index_versions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type_id` bigint unsigned NOT NULL,
  `kode` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `regulasi` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sumber_url` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun_mulai` int NOT NULL,
  `tahun_akhir` int DEFAULT NULL,
  `rumus` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `skala_maks` decimal(14,4) NOT NULL,
  `ambang` json DEFAULT NULL,
  `terkunci` tinyint(1) NOT NULL DEFAULT '0',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `village_index_versions_kode_unik` (`kode`),
  KEY `village_index_versions_type_id_fk` (`type_id`),
  KEY `village_index_versions_created_by_index` (`created_by`),
  CONSTRAINT `village_index_versions_type_id_fk` FOREIGN KEY (`type_id`) REFERENCES `village_index_types` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `village_index_versions` DISABLE KEYS */;
INSERT INTO `village_index_versions` (`id`, `type_id`, `kode`, `nama`, `regulasi`, `sumber_url`, `tahun_mulai`, `tahun_akhir`, `rumus`, `skala_maks`, `ambang`, `terkunci`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,1,'IDM-2016','IDM 2016','Permendesa PDTT Nomor 2 Tahun 2016 (dicabut oleh Permendesa PDTT Nomor 9 Tahun 2024)','https://peraturan.bpk.go.id/Download/142786/Permendesa%20Nomor%202%20Tahun%202016.pdf',2016,2024,'IDM = 1/3 (IKS + IKE + IKL)',1.0000,'{\"op\": \">\", \"batas\": {\"maju\": 7072, \"mandiri\": 8155, \"berkembang\": 5989, \"tertinggal\": 4907}, \"faktor\": 10000}',0,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL),(2,2,'ID-2024','Indeks Desa 2024','Permendesa PDTT Nomor 9 Tahun 2024','https://peraturan.bpk.go.id/Details/307189/permendesa-pdtt-no-9-tahun-2024',2024,NULL,'Indeks Desa = total skor 127 pertanyaan / 635 × 100',100.0000,'{\"op\": \">=\", \"batas\": {\"maju\": 6935, \"mandiri\": 7963, \"berkembang\": 5739, \"tertinggal\": 4949}, \"faktor\": 100}',0,NULL,NULL,'2026-12-30 21:02:14','2026-12-30 21:02:14',NULL);
/*!40000 ALTER TABLE `village_index_versions` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `village_ranking_scopes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('kawasan','kelompok') COLLATE utf8mb4_unicode_ci NOT NULL,
  `dasar` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `anggota` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `village_ranking_scopes_created_by_index` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `village_ranking_scopes` DISABLE KEYS */;
/*!40000 ALTER TABLE `village_ranking_scopes` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `village_ranking_snapshots` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `metrik` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_skor` enum('resmi','internal') COLLATE utf8mb4_unicode_ci NOT NULL,
  `metodologi` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun` int NOT NULL,
  `tingkat` enum('nasional','provinsi','kabupaten','kecamatan','kawasan','kelompok') COLLATE utf8mb4_unicode_ci NOT NULL,
  `wilayah_kode` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `wilayah_nama` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `populasi` int NOT NULL,
  `terdaftar` int DEFAULT NULL,
  `rata_rata` decimal(14,4) DEFAULT NULL,
  `diterbitkan` tinyint(1) NOT NULL DEFAULT '0',
  `dihitung_pada` datetime NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `village_ranking_snapshots_created_by_index` (`created_by`),
  KEY `ranking_snapshots_cari_idx` (`metrik`,`tahun`,`tingkat`,`wilayah_kode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `village_ranking_snapshots` DISABLE KEYS */;
/*!40000 ALTER TABLE `village_ranking_snapshots` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `village_rankings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `snapshot_id` bigint unsigned NOT NULL,
  `peringkat` int NOT NULL,
  `skor` decimal(14,4) NOT NULL,
  `status_desa` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `skor_sebelumnya` decimal(14,4) DEFAULT NULL,
  `perubahan_skor` decimal(14,4) DEFAULT NULL,
  `perubahan_persen` decimal(14,4) DEFAULT NULL,
  `perubahan_peringkat` int DEFAULT NULL,
  `sumber` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rankings_desa_unik` (`snapshot_id`,`village_id`),
  KEY `village_rankings_desa_fk` (`village_id`),
  CONSTRAINT `village_rankings_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `village_rankings_snapshot_id_fk` FOREIGN KEY (`snapshot_id`) REFERENCES `village_ranking_snapshots` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `village_rankings` DISABLE KEYS */;
/*!40000 ALTER TABLE `village_rankings` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `village_recommendations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `tahun` int NOT NULL,
  `asal` enum('sdgs','indeks_desa','idm','kualitas_data','peringkat') COLLATE utf8mb4_unicode_ci NOT NULL,
  `masalah` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `indikator` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai_kini` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sumber` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `prioritas` enum('tinggi','sedang','rendah') COLLATE utf8mb4_unicode_ci NOT NULL,
  `program` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_tahunan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `anggaran` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keyakinan` enum('tinggi','sedang','rendah') COLLATE utf8mb4_unicode_ci NOT NULL,
  `perlu_verifikasi` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `metode` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('usulan','diterima','ditunda','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'usulan',
  `tanggapan` text COLLATE utf8mb4_unicode_ci,
  `ditanggapi_oleh` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sidik` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `recommendations_sidik_unik` (`village_id`,`sidik`),
  KEY `village_recommendations_status_idx` (`village_id`,`status`),
  KEY `village_recommendations_created_by_index` (`created_by`),
  CONSTRAINT `village_recommendations_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `village_recommendations` DISABLE KEYS */;
/*!40000 ALTER TABLE `village_recommendations` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `village_scenario_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `scenario_id` bigint unsigned NOT NULL,
  `indikator_id` int NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai_awal` decimal(14,4) DEFAULT NULL,
  `nilai_target` decimal(14,4) NOT NULL,
  `dampak` decimal(14,4) DEFAULT NULL,
  `program` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `anggaran` decimal(18,2) NOT NULL DEFAULT '0.00',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `village_scenario_details_desa_fk` (`village_id`),
  KEY `village_scenario_details_scenario_id_fk` (`scenario_id`),
  CONSTRAINT `village_scenario_details_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `village_scenario_details_scenario_id_fk` FOREIGN KEY (`scenario_id`) REFERENCES `village_scenarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `village_scenario_details` DISABLE KEYS */;
/*!40000 ALTER TABLE `village_scenario_details` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `village_scenarios` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `metode` enum('indeks_desa','idm','sdgs') COLLATE utf8mb4_unicode_ci NOT NULL,
  `acuan_id` int NOT NULL,
  `tahun_dasar` int NOT NULL,
  `jangka_tahun` int NOT NULL DEFAULT '3',
  `nilai_awal` decimal(14,4) DEFAULT NULL,
  `nilai_akhir` decimal(14,4) DEFAULT NULL,
  `status_awal` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_akhir` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_target` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `anggaran` decimal(18,2) NOT NULL DEFAULT '0.00',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `village_scenarios_desa_fk` (`village_id`),
  KEY `village_scenarios_created_by_index` (`created_by`),
  CONSTRAINT `village_scenarios_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `village_scenarios` DISABLE KEYS */;
/*!40000 ALTER TABLE `village_scenarios` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;
/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
SET FOREIGN_KEY_CHECKS=1;
