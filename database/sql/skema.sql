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
  KEY `audit_log_user_id_index` (`user_id`),
  KEY `audit_objek_aksi_idx` (`objek`,`aksi`,`created_at`)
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
INSERT INTO `initiators` (`id`, `urutan`, `gelar_depan`, `nama`, `gelar_belakang`, `foto`, `institusi`, `keahlian`, `biografi`, `publikasi`, `tautan`, `aktif`, `created_at`, `updated_at`) VALUES (1,1,'Dr.','Fauzan Nur Ahmadi','S.Kom., M.Cs.',NULL,'Universitas Sumatera Utara',NULL,NULL,NULL,NULL,1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(2,2,'Prof. Dr.','Syahril Efendi','S.Si., M.I.T.',NULL,'Universitas Sumatera Utara',NULL,NULL,NULL,NULL,1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(3,3,'Prof. Dr.','Tamrin','M.Sc.',NULL,'Universitas Sumatera Utara',NULL,NULL,NULL,NULL,1,'2027-01-01 05:17:58','2027-01-01 05:17:58');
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
CREATE TABLE `log_api` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `token_id` bigint unsigned DEFAULT NULL,
  `metode` varchar(8) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jalur` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` smallint unsigned NOT NULL,
  `durasi_ms` int unsigned NOT NULL,
  `ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  KEY `log_api_user_id_foreign` (`user_id`),
  KEY `log_api_created_at_index` (`created_at`),
  CONSTRAINT `log_api_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `log_api` DISABLE KEYS */;
/*!40000 ALTER TABLE `log_api` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'0001_01_01_000001_create_cache_table',1),(2,'0001_01_01_000005_create_personal_access_tokens_table',1),(3,'0001_01_01_000010_create_master_tables',1),(4,'2026_01_01_000100_create_referensi_tables',1),(5,'2026_01_01_000200_create_governance_tables',1),(6,'2026_01_01_000300_create_farming_tables',1),(7,'2026_01_01_000400_create_food_security_tables',1),(8,'2026_01_01_000500_create_food_storage_tables',1),(9,'2026_01_01_000600_create_bumdes_tables',1),(10,'2026_01_01_000700_create_pos_tables',1),(11,'2026_01_01_000800_create_posyandu_tables',1),(12,'2026_01_01_000900_create_health_tables',1),(13,'2026_01_01_001000_create_education_tables',1),(14,'2026_01_01_001100_create_mbg_tables',1),(15,'2026_01_01_001200_create_umkm_tables',1),(16,'2026_01_01_001300_create_gis_tables',1),(17,'2026_01_01_001400_create_infrastructure_tables',1),(18,'2026_01_01_001500_create_complaints_tables',1),(19,'2026_01_01_001600_create_iot_tables',1),(20,'2026_01_01_001700_create_ai_tables',1),(21,'2026_12_30_000100_create_wilayah_dan_inisiator_tables',1),(22,'2026_12_30_001900_create_kependudukan_tables',1),(23,'2026_12_30_002000_create_kualitas_tables',1),(24,'2026_12_30_002100_create_sdgs_tables',1),(25,'2026_12_30_002200_create_indeks_tables',1),(26,'2026_12_30_002300_create_peringkat_tables',1),(27,'2026_12_30_002400_create_perencanaan_tables',1),(28,'2026_12_30_002500_create_integrasi_tables',1),(29,'2026_12_31_000100_lengkapi_berita',1),(30,'2027_01_01_000100_add_keamanan_akun',1),(31,'2027_01_02_002600_create_administrasi_tables',1),(32,'2027_01_03_002700_create_hukum_tables',1),(33,'2027_01_04_000100_add_simulasi_to_perangkat',1),(34,'2027_01_05_002800_create_peringatan_tables',1),(35,'2027_01_06_002900_create_literasi_tables',1),(36,'2027_01_07_003000_create_partisipasi_tables',1),(37,'2027_01_08_000100_create_pengelolaan_api_tables',1),(38,'2027_01_09_000100_create_opensid_jejak_table',1),(39,'2027_01_10_000100_add_penduduk_hitung_index',1),(40,'2027_01_11_000100_add_telusur_dan_pemeliharaan',1);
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
INSERT INTO `modul` (`kunci`, `nama`, `versi`, `aktif`, `created_at`, `updated_at`) VALUES ('administrasi','Administrasi Desa','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('ai','AI Analytics','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('bumdes','BUMDes','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('complaints','Smart Complaint','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('education','Smart Education','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('farming','Smart Farming','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('food-security','Ketahanan Pangan','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('food-storage','Lumbung Pangan','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('gis','Smart GIS','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('governance','Smart Governance','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('health','Smart Health','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('hukum','Village Legal Intelligence','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('indeks','IDM dan Indeks Desa','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('infrastructure','Smart Infrastructure','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('integrasi','API Integration Hub','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('iot','Smart IoT','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('kependudukan','Data Penduduk','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('kualitas','Community Data Quality','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('literasi','Pendidikan dan Perpustakaan','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('mbg','Smart MBG','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('opensid','Integrasi OpenSID','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('partisipasi','Partisipasi Warga','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('perencanaan','AI Village Advisor','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('peringatan','Peringatan Dini','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('peringkat','Pemeringkatan Desa','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('pos','Smart POS','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('posyandu','Smart Posyandu','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('referensi','Data Referensi','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('sdgs','SDGs Desa','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('umkm','Smart UMKM','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),('wilayah','Master Wilayah','1.0.0',1,'2027-01-01 05:17:58','2027-01-01 05:17:58');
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
CREATE TABLE `opensid_jejak` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sinkron_id` bigint unsigned NOT NULL,
  `entitas` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `external_id` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokal_id` bigint unsigned NOT NULL,
  `aksi` enum('baru','berubah','dihapus') COLLATE utf8mb4_unicode_ci NOT NULL,
  `sebelum` longtext COLLATE utf8mb4_unicode_ci,
  `hash_sesudah` char(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hash_sumber_lama` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hash_lokal_lama` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `opensid_jejak_sinkron_id_foreign` (`sinkron_id`),
  CONSTRAINT `opensid_jejak_sinkron_id_foreign` FOREIGN KEY (`sinkron_id`) REFERENCES `opensid_sinkron` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `opensid_jejak` DISABLE KEYS */;
/*!40000 ALTER TABLE `opensid_jejak` ENABLE KEYS */;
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
  `skema` json DEFAULT NULL,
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
  `dibatalkan_pada` timestamp NULL DEFAULT NULL,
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
INSERT INTO `permission_role` (`permission_id`, `role_id`) VALUES (1,2),(1,3),(1,4),(1,5),(1,6),(1,7),(1,11),(1,16),(1,25),(1,26),(1,31),(1,32),(1,35),(1,38),(2,6),(2,7),(2,11),(2,16),(2,26),(2,35),(2,38),(3,6),(3,7),(3,11),(3,16),(3,26),(3,38),(4,6),(4,11),(4,26),(5,5),(5,6),(5,7),(5,11),(5,16),(5,26),(5,38),(6,5),(6,6),(6,11),(6,26),(7,2),(7,3),(7,4),(7,5),(7,6),(7,7),(7,11),(7,16),(7,25),(7,26),(7,31),(7,32),(7,35),(7,38),(8,2),(8,3),(8,4),(8,5),(8,6),(8,7),(8,11),(8,16),(8,25),(8,26),(8,31),(8,32),(8,38),(9,2),(9,3),(9,4),(9,5),(9,6),(9,7),(9,11),(9,25),(9,26),(9,31),(9,32),(9,38),(10,6),(10,11),(10,26),(10,38),(11,6),(11,11),(11,26),(11,38),(12,6),(12,11),(12,26),(13,5),(13,6),(13,11),(13,26),(13,38),(14,5),(14,6),(14,11),(14,26),(15,2),(15,3),(15,4),(15,5),(15,6),(15,7),(15,11),(15,25),(15,26),(15,31),(15,32),(15,38),(16,2),(16,3),(16,4),(16,5),(16,6),(16,7),(16,11),(16,25),(16,26),(16,31),(16,32),(16,38),(17,5),(17,6),(17,7),(17,11),(17,26),(17,27),(17,29),(17,30),(18,6),(18,7),(18,11),(18,26),(18,27),(19,6),(19,7),(19,11),(19,26),(19,27),(20,6),(20,11),(20,26),(21,5),(21,6),(21,11),(21,26),(21,29),(21,30),(22,5),(22,6),(22,11),(22,26),(22,30),(23,5),(23,6),(23,7),(23,11),(23,26),(23,27),(23,29),(23,30),(24,5),(24,6),(24,7),(24,11),(24,26),(24,27),(24,29),(24,30),(25,5),(25,6),(25,7),(25,10),(25,11),(25,26),(25,27),(25,29),(25,30),(26,6),(26,7),(26,11),(26,26),(26,27),(27,6),(27,7),(27,11),(27,26),(27,27),(28,6),(28,11),(28,26),(29,5),(29,6),(29,11),(29,26),(29,29),(29,30),(30,5),(30,6),(30,11),(30,26),(30,30),(31,5),(31,6),(31,7),(31,11),(31,26),(31,27),(31,29),(31,30),(32,5),(32,6),(32,7),(32,11),(32,26),(32,27),(32,29),(32,30),(33,5),(33,6),(33,7),(33,11),(33,26),(33,27),(33,29),(33,30),(34,6),(34,7),(34,11),(34,26),(34,27),(35,6),(35,7),(35,11),(35,26),(35,27),(36,6),(36,11),(36,26),(37,5),(37,6),(37,11),(37,26),(37,29),(37,30),(38,5),(38,6),(38,11),(38,26),(38,30),(39,5),(39,6),(39,7),(39,11),(39,26),(39,27),(39,29),(39,30),(40,5),(40,6),(40,7),(40,11),(40,26),(40,27),(40,29),(40,30),(41,5),(41,6),(41,7),(41,10),(41,11),(41,26),(42,6),(42,7),(42,10),(42,11),(42,26),(43,6),(43,7),(43,10),(43,11),(43,26),(44,6),(44,11),(44,26),(45,5),(45,6),(45,11),(45,26),(46,5),(47,5),(47,6),(47,7),(47,10),(47,11),(47,26),(48,5),(48,6),(48,7),(48,10),(48,11),(48,26),(49,5),(49,6),(49,7),(49,10),(49,11),(49,26),(50,6),(50,7),(50,10),(50,11),(50,26),(51,6),(51,7),(51,10),(51,11),(51,26),(52,6),(52,11),(52,26),(53,5),(53,6),(53,10),(53,11),(53,26),(54,5),(55,5),(55,6),(55,7),(55,10),(55,11),(55,26),(56,5),(56,6),(56,7),(56,10),(56,11),(56,26),(57,5),(57,6),(57,7),(57,8),(57,9),(57,10),(57,11),(57,26),(57,34),(58,6),(58,7),(58,10),(58,11),(58,26),(59,6),(59,7),(59,10),(59,11),(59,26),(60,6),(60,11),(60,26),(61,5),(61,6),(61,11),(61,26),(62,5),(63,5),(63,6),(63,7),(63,8),(63,9),(63,10),(63,11),(63,26),(63,34),(64,5),(64,6),(64,7),(64,8),(64,9),(64,10),(64,11),(64,26),(64,34),(65,5),(65,6),(65,7),(65,11),(65,26),(66,6),(66,7),(66,11),(66,26),(67,6),(67,7),(67,11),(67,26),(68,6),(68,11),(68,26),(69,5),(69,6),(69,11),(69,26),(70,5),(71,5),(71,6),(71,7),(71,11),(71,26),(72,5),(72,6),(72,7),(72,11),(72,26),(73,5),(73,6),(73,7),(73,9),(73,11),(73,26),(73,31),(73,33),(74,6),(74,7),(74,11),(74,26),(75,6),(75,7),(75,11),(75,26),(76,6),(76,11),(76,26),(77,5),(77,6),(77,11),(77,26),(77,33),(78,5),(79,5),(79,6),(79,7),(79,9),(79,11),(79,26),(79,31),(79,33),(80,5),(80,6),(80,7),(80,9),(80,11),(80,26),(80,31),(80,33),(81,5),(81,6),(81,7),(81,9),(81,11),(81,26),(81,33),(82,6),(82,7),(82,9),(82,11),(82,26),(82,33),(83,6),(83,7),(83,9),(83,11),(83,26),(83,33),(84,6),(84,11),(84,26),(85,5),(85,6),(85,11),(85,26),(86,5),(87,5),(87,6),(87,7),(87,9),(87,11),(87,26),(87,33),(88,5),(88,6),(88,7),(88,9),(88,11),(88,26),(88,33),(89,5),(89,6),(89,7),(89,10),(89,11),(89,26),(89,33),(90,6),(90,7),(90,11),(90,26),(91,6),(91,7),(91,11),(91,26),(92,6),(92,11),(92,26),(93,5),(93,6),(93,11),(93,26),(94,5),(95,5),(95,6),(95,7),(95,11),(95,26),(96,5),(96,6),(96,7),(96,11),(96,26),(97,5),(97,6),(97,7),(97,11),(97,26),(98,6),(98,7),(98,11),(98,26),(99,6),(99,7),(99,11),(99,26),(100,6),(100,11),(100,26),(101,5),(101,6),(101,11),(101,26),(102,5),(103,5),(103,6),(103,7),(103,11),(103,26),(104,5),(104,6),(104,7),(104,11),(104,26),(105,5),(105,6),(105,7),(105,11),(105,26),(105,35),(105,39),(106,6),(106,7),(106,11),(106,26),(106,39),(107,6),(107,7),(107,11),(107,26),(107,39),(108,6),(108,11),(108,26),(109,5),(109,6),(109,11),(109,26),(110,5),(111,5),(111,6),(111,7),(111,11),(111,26),(111,39),(112,5),(112,6),(112,7),(112,11),(112,26),(112,39),(113,5),(113,6),(113,7),(113,8),(113,11),(113,26),(113,34),(114,6),(114,7),(114,8),(114,11),(114,26),(115,6),(115,7),(115,8),(115,11),(115,26),(116,6),(116,11),(116,26),(117,5),(117,6),(117,11),(117,26),(118,5),(119,5),(119,6),(119,7),(119,8),(119,11),(119,26),(119,34),(120,5),(120,6),(120,7),(120,8),(120,11),(120,26),(120,34),(121,5),(121,6),(121,7),(121,11),(121,26),(121,39),(122,6),(122,7),(122,11),(122,26),(123,6),(123,7),(123,11),(123,26),(124,6),(124,11),(124,26),(125,5),(125,6),(125,11),(125,26),(126,5),(127,5),(127,6),(127,7),(127,11),(127,26),(127,39),(128,5),(128,6),(128,7),(128,11),(128,26),(128,39),(129,5),(129,6),(129,7),(129,8),(129,11),(129,26),(129,34),(130,6),(130,7),(130,8),(130,11),(130,26),(130,34),(131,6),(131,7),(131,8),(131,11),(131,26),(131,34),(132,6),(132,8),(132,11),(132,26),(132,34),(133,5),(133,6),(133,8),(133,11),(133,26),(133,34),(134,5),(135,5),(135,6),(135,7),(135,8),(135,11),(135,26),(135,34),(136,5),(136,6),(136,7),(136,8),(136,11),(136,26),(136,34),(137,5),(137,6),(137,7),(137,11),(137,26),(138,6),(138,7),(138,11),(138,26),(139,6),(139,7),(139,11),(139,26),(140,6),(140,11),(140,26),(141,5),(141,6),(141,11),(141,26),(142,5),(143,5),(143,6),(143,7),(143,11),(143,26),(144,5),(144,6),(144,7),(144,11),(144,26),(145,5),(145,6),(145,7),(145,11),(145,26),(145,27),(145,29),(145,30),(145,35),(146,6),(146,7),(146,11),(146,26),(146,27),(146,35),(147,6),(147,7),(147,11),(147,26),(147,27),(148,6),(148,11),(148,26),(149,5),(149,6),(149,11),(149,26),(149,29),(149,30),(150,5),(150,30),(151,5),(151,6),(151,7),(151,11),(151,26),(151,27),(151,29),(151,30),(152,5),(152,6),(152,7),(152,11),(152,26),(152,27),(152,29),(152,30),(153,2),(153,3),(153,4),(153,5),(153,6),(153,7),(153,11),(153,25),(153,26),(153,28),(153,29),(153,30),(153,31),(153,32),(153,41),(154,6),(154,7),(154,11),(154,26),(155,6),(155,7),(155,11),(155,26),(156,6),(156,26),(157,5),(157,6),(157,26),(157,29),(157,30),(158,5),(158,6),(158,26),(158,30),(159,5),(159,6),(159,7),(159,11),(159,26),(159,29),(159,30),(160,5),(160,6),(160,7),(160,11),(160,26),(160,29),(160,30),(161,5),(161,6),(161,7),(161,11),(161,26),(161,27),(161,29),(161,30),(161,31),(162,6),(162,7),(162,11),(162,26),(163,6),(163,7),(163,11),(163,26),(164,6),(164,26),(165,5),(165,6),(165,26),(165,29),(165,30),(166,5),(166,6),(166,26),(166,30),(167,5),(167,6),(167,7),(167,11),(167,26),(167,29),(167,30),(167,31),(168,5),(168,6),(168,7),(168,11),(168,26),(168,29),(168,30),(168,31),(169,5),(169,6),(169,7),(169,11),(169,26),(169,29),(169,30),(169,31),(170,6),(170,7),(170,11),(170,26),(171,6),(171,7),(171,11),(171,26),(172,6),(172,26),(173,5),(173,6),(173,26),(173,29),(173,30),(174,5),(174,6),(174,26),(174,30),(175,5),(175,6),(175,7),(175,11),(175,26),(175,29),(175,30),(175,31),(176,5),(176,6),(176,7),(176,11),(176,26),(176,29),(176,30),(176,31),(177,5),(177,6),(177,7),(177,11),(177,26),(177,27),(177,29),(177,30),(177,31),(178,6),(178,7),(178,11),(178,26),(178,27),(179,6),(179,7),(179,11),(179,26),(179,27),(179,29),(180,6),(180,26),(181,5),(181,6),(181,26),(181,29),(181,30),(182,5),(182,6),(182,26),(182,30),(183,5),(183,6),(183,7),(183,11),(183,26),(183,29),(183,30),(183,31),(184,5),(184,6),(184,7),(184,11),(184,26),(184,30),(184,31),(185,2),(185,3),(185,4),(185,5),(185,6),(185,9),(185,11),(185,12),(185,15),(185,16),(185,17),(185,20),(185,25),(185,26),(185,31),(185,32),(185,36),(185,37),(185,41),(193,2),(193,3),(193,4),(193,5),(193,6),(193,7),(193,11),(193,25),(193,26),(193,31),(193,33),(193,41),(194,2),(194,3),(194,25),(195,2),(195,3),(195,25),(196,2),(196,3),(196,25),(197,2),(197,3),(197,25),(198,2),(198,3),(198,25),(199,2),(199,3),(199,4),(199,5),(199,6),(199,7),(199,11),(199,25),(199,26),(199,31),(199,33),(199,41),(200,2),(200,3),(200,4),(200,5),(200,6),(200,7),(200,11),(200,25),(200,26),(200,31),(200,33),(200,41),(201,2),(201,3),(201,4),(201,5),(201,6),(201,7),(201,11),(201,25),(201,26),(201,31),(201,33),(201,41),(202,2),(202,3),(202,25),(203,2),(203,3),(203,25),(204,2),(204,3),(204,25),(205,2),(205,3),(205,25),(206,2),(206,3),(206,25),(207,2),(207,3),(207,4),(207,5),(207,6),(207,7),(207,11),(207,25),(207,26),(207,31),(207,33),(207,41),(208,2),(208,3),(208,4),(208,5),(208,6),(208,7),(208,11),(208,25),(208,26),(208,31),(208,33),(208,41),(209,2),(209,3),(209,4),(209,5),(209,6),(209,7),(209,11),(209,25),(209,26),(209,31),(209,33),(210,2),(210,3),(210,4),(210,6),(210,7),(210,11),(210,25),(210,26),(211,2),(211,3),(211,4),(211,6),(211,7),(211,11),(211,25),(211,26),(212,2),(212,3),(212,4),(212,25),(213,2),(213,3),(213,4),(213,5),(213,6),(213,25),(213,26),(213,33),(214,2),(214,3),(214,4),(214,5),(214,25),(215,2),(215,3),(215,4),(215,5),(215,6),(215,7),(215,11),(215,25),(215,26),(215,31),(215,33),(216,2),(216,3),(216,4),(216,5),(216,6),(216,7),(216,11),(216,25),(216,26),(216,31),(216,33),(217,2),(217,3),(217,4),(217,5),(217,6),(217,9),(217,11),(217,25),(217,26),(217,28),(217,29),(217,30),(217,31),(217,32),(217,33),(217,41),(218,6),(218,9),(218,11),(218,26),(218,28),(219,6),(219,9),(219,11),(219,26),(219,28),(221,2),(221,3),(221,4),(221,25),(221,29),(221,30),(222,2),(222,3),(222,4),(222,25),(222,30),(223,2),(223,3),(223,4),(223,5),(223,6),(223,9),(223,11),(223,25),(223,26),(223,28),(223,29),(223,30),(223,31),(223,32),(223,41),(224,2),(224,3),(224,4),(224,5),(224,6),(224,9),(224,11),(224,25),(224,26),(224,28),(224,29),(224,30),(224,31),(224,32),(224,41),(225,2),(225,3),(225,4),(225,5),(225,6),(225,9),(225,11),(225,25),(225,26),(225,28),(225,29),(225,30),(225,31),(225,32),(225,33),(225,41),(226,6),(226,9),(226,11),(226,26),(226,28),(227,6),(227,9),(227,11),(227,26),(227,28),(229,2),(229,3),(229,4),(229,25),(229,29),(229,30),(230,2),(230,3),(230,4),(230,25),(230,30),(231,2),(231,3),(231,4),(231,5),(231,6),(231,9),(231,11),(231,25),(231,26),(231,28),(231,29),(231,30),(231,31),(231,32),(231,41),(232,2),(232,3),(232,4),(232,5),(232,6),(232,9),(232,11),(232,25),(232,26),(232,28),(232,29),(232,30),(232,31),(232,32),(232,41),(233,2),(233,3),(233,4),(233,5),(233,6),(233,9),(233,11),(233,25),(233,26),(233,28),(233,29),(233,30),(233,31),(233,32),(233,33),(233,41),(234,6),(234,9),(234,11),(234,26),(234,28),(235,6),(235,9),(235,11),(235,26),(235,28),(237,2),(237,3),(237,4),(237,25),(237,29),(237,30),(238,2),(238,3),(238,4),(238,25),(238,30),(239,2),(239,3),(239,4),(239,5),(239,6),(239,9),(239,11),(239,25),(239,26),(239,28),(239,29),(239,30),(239,31),(239,32),(239,41),(240,2),(240,3),(240,4),(240,5),(240,6),(240,9),(240,11),(240,25),(240,26),(240,28),(240,29),(240,30),(240,31),(240,32),(240,41),(241,2),(241,3),(241,4),(241,5),(241,6),(241,9),(241,11),(241,25),(241,26),(241,28),(241,29),(241,30),(241,31),(241,32),(241,33),(241,41),(242,6),(242,9),(242,11),(242,26),(242,28),(243,6),(243,9),(243,11),(243,26),(243,28),(245,2),(245,3),(245,4),(245,25),(245,29),(245,30),(246,2),(246,3),(246,4),(246,25),(246,30),(247,2),(247,3),(247,4),(247,5),(247,6),(247,9),(247,11),(247,25),(247,26),(247,28),(247,29),(247,30),(247,31),(247,32),(247,41),(248,2),(248,3),(248,4),(248,5),(248,6),(248,9),(248,11),(248,25),(248,26),(248,28),(248,29),(248,30),(248,31),(248,32),(248,41),(249,2),(249,3),(249,4),(249,5),(249,6),(249,9),(249,11),(249,25),(249,26),(249,28),(249,29),(249,30),(249,31),(249,32),(249,33),(249,41),(250,6),(250,9),(250,11),(250,26),(250,28),(251,6),(251,9),(251,11),(251,26),(251,28),(253,2),(253,3),(253,4),(253,25),(253,29),(253,30),(254,2),(254,3),(254,4),(254,25),(254,30),(255,2),(255,3),(255,4),(255,5),(255,6),(255,9),(255,11),(255,25),(255,26),(255,28),(255,29),(255,30),(255,31),(255,32),(255,41),(256,2),(256,3),(256,4),(256,5),(256,6),(256,9),(256,11),(256,25),(256,26),(256,28),(256,29),(256,30),(256,31),(256,32),(256,41),(257,2),(257,3),(257,4),(257,5),(257,6),(257,9),(257,11),(257,25),(257,26),(257,28),(257,29),(257,30),(257,31),(257,32),(257,33),(257,41),(258,6),(258,9),(258,11),(258,26),(258,28),(259,6),(259,9),(259,11),(259,26),(259,28),(261,2),(261,3),(261,4),(261,25),(261,29),(261,30),(262,2),(262,3),(262,4),(262,25),(262,30),(263,2),(263,3),(263,4),(263,5),(263,6),(263,9),(263,11),(263,25),(263,26),(263,28),(263,29),(263,30),(263,31),(263,32),(263,41),(264,2),(264,3),(264,4),(264,5),(264,6),(264,9),(264,11),(264,25),(264,26),(264,28),(264,29),(264,30),(264,31),(264,32),(264,41),(265,2),(265,3),(265,4),(265,5),(265,6),(265,9),(265,11),(265,25),(265,26),(265,28),(265,29),(265,30),(265,31),(265,32),(265,33),(265,41),(266,6),(266,9),(266,11),(266,26),(266,28),(267,6),(267,9),(267,11),(267,26),(267,28),(269,2),(269,3),(269,4),(269,25),(269,29),(269,30),(270,2),(270,3),(270,4),(270,25),(270,30),(271,2),(271,3),(271,4),(271,5),(271,6),(271,9),(271,11),(271,25),(271,26),(271,28),(271,29),(271,30),(271,31),(271,32),(271,41),(272,2),(272,3),(272,4),(272,5),(272,6),(272,9),(272,11),(272,25),(272,26),(272,28),(272,29),(272,30),(272,31),(272,32),(272,41),(273,2),(273,3),(273,4),(273,5),(273,6),(273,9),(273,11),(273,25),(273,26),(273,28),(273,29),(273,30),(273,31),(273,32),(273,33),(273,41),(274,6),(274,9),(274,11),(274,26),(274,28),(275,6),(275,9),(275,11),(275,26),(275,28),(277,2),(277,3),(277,4),(277,25),(277,29),(277,30),(278,2),(278,3),(278,4),(278,25),(278,30),(279,2),(279,3),(279,4),(279,5),(279,6),(279,9),(279,11),(279,25),(279,26),(279,28),(279,29),(279,30),(279,31),(279,32),(279,41),(280,2),(280,3),(280,4),(280,5),(280,6),(280,9),(280,11),(280,25),(280,26),(280,28),(280,29),(280,30),(280,31),(280,32),(280,41),(281,2),(281,3),(281,4),(281,5),(281,6),(281,9),(281,11),(281,25),(281,26),(281,28),(281,29),(281,30),(281,31),(281,32),(281,33),(281,41),(282,6),(282,9),(282,11),(282,26),(282,28),(283,6),(283,9),(283,11),(283,26),(283,28),(285,2),(285,3),(285,4),(285,25),(285,29),(285,30),(286,2),(286,3),(286,4),(286,25),(286,30),(287,2),(287,3),(287,4),(287,5),(287,6),(287,9),(287,11),(287,25),(287,26),(287,28),(287,29),(287,30),(287,31),(287,32),(287,41),(288,2),(288,3),(288,4),(288,5),(288,6),(288,9),(288,11),(288,25),(288,26),(288,28),(288,29),(288,30),(288,31),(288,32),(288,41),(289,2),(289,3),(289,4),(289,5),(289,6),(289,9),(289,11),(289,25),(289,26),(289,28),(289,29),(289,30),(289,31),(289,32),(289,33),(289,41),(290,6),(290,9),(290,11),(290,26),(290,28),(291,6),(291,9),(291,11),(291,26),(291,28),(293,2),(293,3),(293,4),(293,25),(293,29),(293,30),(294,2),(294,3),(294,4),(294,25),(294,30),(295,2),(295,3),(295,4),(295,5),(295,6),(295,9),(295,11),(295,25),(295,26),(295,28),(295,29),(295,30),(295,31),(295,32),(295,41),(296,2),(296,3),(296,4),(296,5),(296,6),(296,9),(296,11),(296,25),(296,26),(296,28),(296,29),(296,30),(296,31),(296,32),(296,41),(297,2),(297,3),(297,4),(297,5),(297,6),(297,9),(297,11),(297,25),(297,26),(297,28),(297,30),(297,31),(297,32),(297,41),(301,2),(301,3),(301,4),(301,25),(302,2),(302,3),(302,4),(302,25),(303,2),(303,3),(303,4),(303,5),(303,6),(303,9),(303,11),(303,25),(303,26),(303,28),(303,30),(303,31),(303,32),(303,41),(304,2),(304,3),(304,4),(304,5),(304,6),(304,9),(304,11),(304,25),(304,26),(304,28),(304,30),(304,31),(304,32),(304,41),(305,2),(305,3),(305,4),(305,5),(305,6),(305,9),(305,11),(305,25),(305,26),(305,28),(305,30),(305,31),(305,32),(305,41),(309,2),(309,3),(309,4),(309,25),(310,2),(310,3),(310,4),(310,25),(311,2),(311,3),(311,4),(311,5),(311,6),(311,9),(311,11),(311,25),(311,26),(311,28),(311,30),(311,31),(311,32),(311,41),(312,2),(312,3),(312,4),(312,5),(312,6),(312,9),(312,11),(312,25),(312,26),(312,28),(312,30),(312,31),(312,32),(312,41),(313,2),(313,3),(313,4),(313,5),(313,6),(313,9),(313,11),(313,25),(313,26),(313,28),(313,30),(313,31),(313,32),(313,41),(317,2),(317,3),(317,4),(317,25),(318,2),(318,3),(318,4),(318,25),(319,2),(319,3),(319,4),(319,5),(319,6),(319,9),(319,11),(319,25),(319,26),(319,28),(319,30),(319,31),(319,32),(319,41),(320,2),(320,3),(320,4),(320,5),(320,6),(320,9),(320,11),(320,25),(320,26),(320,28),(320,30),(320,31),(320,32),(320,41),(321,2),(321,3),(321,4),(321,5),(321,6),(321,9),(321,11),(321,25),(321,26),(321,28),(321,30),(321,31),(321,32),(321,33),(322,6),(322,9),(322,11),(322,26),(322,28),(323,6),(323,9),(323,11),(323,26),(323,28),(324,6),(324,9),(325,5),(325,6),(325,9),(325,30),(326,5),(326,6),(326,9),(326,30),(327,2),(327,3),(327,4),(327,5),(327,6),(327,9),(327,11),(327,25),(327,26),(327,28),(327,30),(327,31),(327,32),(327,33),(328,2),(328,3),(328,4),(328,5),(328,6),(328,9),(328,11),(328,25),(328,26),(328,28),(328,30),(328,31),(328,32),(328,33),(329,2),(329,3),(329,4),(329,5),(329,6),(329,9),(329,11),(329,25),(329,26),(329,28),(329,30),(329,31),(329,32),(329,33),(330,6),(330,9),(330,11),(330,26),(330,28),(331,6),(331,9),(331,11),(331,26),(331,28),(332,6),(332,9),(333,5),(333,6),(333,9),(333,30),(334,5),(334,6),(334,9),(334,30),(335,2),(335,3),(335,4),(335,5),(335,6),(335,9),(335,11),(335,25),(335,26),(335,28),(335,30),(335,31),(335,32),(335,33),(336,2),(336,3),(336,4),(336,5),(336,6),(336,9),(336,11),(336,25),(336,26),(336,28),(336,30),(336,31),(336,32),(336,33),(337,2),(337,3),(337,4),(337,5),(337,6),(337,7),(337,8),(337,9),(337,10),(337,11),(337,25),(337,26),(337,31),(337,32),(338,6),(338,7),(338,11),(338,26),(339,6),(339,7),(339,11),(339,26),(340,6),(340,11),(340,26),(341,5),(341,6),(341,11),(341,26),(342,5),(342,6),(342,11),(342,26),(343,2),(343,3),(343,4),(343,5),(343,6),(343,7),(343,8),(343,9),(343,10),(343,11),(343,25),(343,26),(343,31),(343,32),(344,2),(344,3),(344,4),(344,5),(344,6),(344,7),(344,8),(344,9),(344,10),(344,11),(344,25),(344,26),(344,31),(344,32),(345,2),(345,3),(345,4),(345,5),(345,6),(345,7),(345,8),(345,9),(345,10),(345,11),(345,25),(345,26),(345,31),(345,32),(346,6),(346,7),(346,11),(346,26),(347,6),(347,7),(347,11),(347,26),(348,6),(348,11),(348,26),(349,5),(349,6),(349,11),(349,26),(350,5),(350,6),(350,11),(350,26),(351,2),(351,3),(351,4),(351,5),(351,6),(351,7),(351,8),(351,9),(351,10),(351,11),(351,25),(351,26),(351,31),(351,32),(352,2),(352,3),(352,4),(352,5),(352,6),(352,7),(352,8),(352,9),(352,10),(352,11),(352,25),(352,26),(352,31),(352,32),(353,2),(353,3),(353,4),(353,5),(353,6),(353,7),(353,8),(353,9),(353,10),(353,11),(353,25),(353,26),(353,31),(353,32),(354,6),(354,7),(354,11),(354,26),(355,6),(355,7),(355,11),(355,26),(356,6),(356,11),(356,26),(357,5),(357,6),(357,11),(357,26),(358,5),(358,6),(358,11),(358,26),(359,2),(359,3),(359,4),(359,5),(359,6),(359,7),(359,8),(359,9),(359,10),(359,11),(359,25),(359,26),(359,31),(359,32),(360,2),(360,3),(360,4),(360,5),(360,6),(360,7),(360,8),(360,9),(360,10),(360,11),(360,25),(360,26),(360,31),(360,32),(361,2),(361,3),(361,4),(361,5),(361,6),(361,7),(361,8),(361,9),(361,10),(361,11),(361,25),(361,26),(361,31),(361,32),(362,6),(362,7),(362,11),(362,26),(363,6),(363,7),(363,11),(363,26),(364,6),(364,11),(364,26),(365,5),(365,6),(365,11),(365,26),(366,5),(366,6),(366,11),(366,26),(367,2),(367,3),(367,4),(367,5),(367,6),(367,7),(367,8),(367,9),(367,10),(367,11),(367,25),(367,26),(367,31),(367,32),(368,2),(368,3),(368,4),(368,5),(368,6),(368,7),(368,8),(368,9),(368,10),(368,11),(368,25),(368,26),(368,31),(368,32),(369,2),(369,3),(369,4),(369,5),(369,6),(369,7),(369,8),(369,9),(369,10),(369,11),(369,25),(369,26),(369,31),(369,32),(370,6),(370,7),(370,11),(370,26),(371,6),(371,7),(371,11),(371,26),(372,6),(372,11),(372,26),(373,5),(373,6),(373,11),(373,26),(374,5),(374,6),(374,11),(374,26),(375,2),(375,3),(375,4),(375,5),(375,6),(375,7),(375,8),(375,9),(375,10),(375,11),(375,25),(375,26),(375,31),(375,32),(376,2),(376,3),(376,4),(376,5),(376,6),(376,7),(376,8),(376,9),(376,10),(376,11),(376,25),(376,26),(376,31),(376,32),(377,2),(377,3),(377,4),(377,5),(377,6),(377,7),(377,8),(377,9),(377,10),(377,11),(377,25),(377,26),(377,31),(377,32),(378,6),(378,7),(378,11),(378,26),(379,6),(379,7),(379,11),(379,26),(380,6),(380,11),(380,26),(381,5),(381,6),(381,11),(381,26),(382,5),(382,6),(382,11),(382,26),(383,2),(383,3),(383,4),(383,5),(383,6),(383,7),(383,8),(383,9),(383,10),(383,11),(383,25),(383,26),(383,31),(383,32),(384,2),(384,3),(384,4),(384,5),(384,6),(384,7),(384,8),(384,9),(384,10),(384,11),(384,25),(384,26),(384,31),(384,32),(385,2),(385,3),(385,4),(385,5),(385,6),(385,7),(385,8),(385,9),(385,10),(385,11),(385,25),(385,26),(385,31),(385,32),(386,6),(386,7),(386,11),(386,26),(387,6),(387,7),(387,11),(387,26),(388,6),(388,11),(388,26),(389,5),(389,6),(389,11),(389,26),(390,5),(390,6),(390,11),(390,26),(391,2),(391,3),(391,4),(391,5),(391,6),(391,7),(391,8),(391,9),(391,10),(391,11),(391,25),(391,26),(391,31),(391,32),(392,2),(392,3),(392,4),(392,5),(392,6),(392,7),(392,8),(392,9),(392,10),(392,11),(392,25),(392,26),(392,31),(392,32),(393,2),(393,3),(393,4),(393,5),(393,6),(393,7),(393,8),(393,9),(393,10),(393,11),(393,25),(393,26),(393,31),(393,32),(393,33),(393,34),(394,6),(394,7),(394,8),(394,11),(394,26),(395,6),(395,7),(395,8),(395,11),(395,26),(396,6),(396,8),(396,11),(396,26),(397,5),(397,6),(397,8),(397,11),(397,26),(398,5),(398,6),(398,8),(398,11),(398,26),(399,2),(399,3),(399,4),(399,5),(399,6),(399,7),(399,8),(399,9),(399,10),(399,11),(399,25),(399,26),(399,31),(399,32),(399,33),(399,34),(400,2),(400,3),(400,4),(400,5),(400,6),(400,7),(400,8),(400,9),(400,10),(400,11),(400,25),(400,26),(400,31),(400,32),(400,33),(400,34),(401,2),(401,3),(401,4),(401,5),(401,6),(401,7),(401,8),(401,9),(401,10),(401,11),(401,18),(401,19),(401,25),(401,26),(401,31),(401,32),(401,33),(401,35),(402,6),(402,7),(402,9),(402,10),(402,11),(402,26),(403,6),(403,7),(403,9),(403,10),(403,11),(403,26),(404,6),(404,11),(404,26),(405,5),(405,6),(405,11),(405,26),(406,5),(406,6),(406,11),(406,26),(407,2),(407,3),(407,4),(407,5),(407,6),(407,7),(407,8),(407,9),(407,10),(407,11),(407,25),(407,26),(407,31),(407,32),(408,2),(408,3),(408,4),(408,5),(408,6),(408,7),(408,8),(408,9),(408,10),(408,11),(408,25),(408,26),(408,31),(408,32),(409,2),(409,3),(409,4),(409,5),(409,6),(409,7),(409,8),(409,9),(409,10),(409,11),(409,25),(409,26),(409,31),(409,32),(410,6),(410,7),(410,10),(410,11),(410,26),(411,6),(411,7),(411,10),(411,11),(411,26),(412,6),(412,11),(412,26),(413,5),(413,6),(413,11),(413,26),(414,5),(414,6),(414,11),(414,26),(415,2),(415,3),(415,4),(415,5),(415,6),(415,7),(415,8),(415,9),(415,10),(415,11),(415,25),(415,26),(415,31),(415,32),(416,2),(416,3),(416,4),(416,5),(416,6),(416,7),(416,8),(416,9),(416,10),(416,11),(416,25),(416,26),(416,31),(416,32),(417,2),(417,3),(417,4),(417,5),(417,6),(417,7),(417,8),(417,9),(417,10),(417,11),(417,25),(417,26),(417,31),(417,32),(418,6),(418,7),(418,10),(418,11),(418,26),(419,6),(419,7),(419,10),(419,11),(419,26),(420,6),(420,11),(420,26),(421,5),(421,6),(421,11),(421,26),(422,5),(422,6),(422,11),(422,26),(423,2),(423,3),(423,4),(423,5),(423,6),(423,7),(423,8),(423,9),(423,10),(423,11),(423,25),(423,26),(423,31),(423,32),(424,2),(424,3),(424,4),(424,5),(424,6),(424,7),(424,8),(424,9),(424,10),(424,11),(424,25),(424,26),(424,31),(424,32),(425,2),(425,3),(425,4),(425,5),(425,6),(425,7),(425,8),(425,9),(425,10),(425,11),(425,25),(425,26),(425,31),(425,32),(426,6),(426,7),(426,10),(426,11),(426,26),(427,6),(427,7),(427,10),(427,11),(427,26),(428,6),(428,11),(428,26),(429,5),(429,6),(429,11),(429,26),(430,5),(430,6),(430,11),(430,26),(431,2),(431,3),(431,4),(431,5),(431,6),(431,7),(431,8),(431,9),(431,10),(431,11),(431,25),(431,26),(431,31),(431,32),(432,2),(432,3),(432,4),(432,5),(432,6),(432,7),(432,8),(432,9),(432,10),(432,11),(432,25),(432,26),(432,31),(432,32),(433,2),(433,3),(433,4),(433,5),(433,6),(433,9),(433,11),(433,15),(433,16),(433,17),(433,25),(433,26),(433,31),(433,32),(434,11),(434,16),(434,17),(435,11),(435,16),(435,17),(436,11),(436,16),(437,11),(437,16),(438,11),(438,16),(439,2),(439,3),(439,4),(439,5),(439,6),(439,9),(439,11),(439,15),(439,16),(439,17),(439,25),(439,26),(439,31),(439,32),(440,2),(440,3),(440,4),(440,5),(440,6),(440,9),(440,11),(440,15),(440,16),(440,17),(440,25),(440,26),(440,31),(440,32),(441,2),(441,3),(441,4),(441,5),(441,6),(441,9),(441,11),(441,15),(441,16),(441,17),(441,25),(441,26),(441,31),(441,32),(442,11),(442,16),(442,17),(443,11),(443,16),(443,17),(444,11),(444,16),(445,11),(445,16),(446,11),(446,16),(447,2),(447,3),(447,4),(447,5),(447,6),(447,9),(447,11),(447,15),(447,16),(447,17),(447,25),(447,26),(447,31),(447,32),(448,2),(448,3),(448,4),(448,5),(448,6),(448,9),(448,11),(448,15),(448,16),(448,17),(448,25),(448,26),(448,31),(448,32),(449,2),(449,3),(449,4),(449,5),(449,6),(449,9),(449,11),(449,15),(449,16),(449,17),(449,25),(449,26),(449,31),(449,32),(450,11),(450,16),(450,17),(451,11),(451,16),(451,17),(452,11),(452,16),(453,11),(453,16),(454,11),(454,16),(455,2),(455,3),(455,4),(455,5),(455,6),(455,9),(455,11),(455,15),(455,16),(455,17),(455,25),(455,26),(455,31),(455,32),(456,2),(456,3),(456,4),(456,5),(456,6),(456,9),(456,11),(456,15),(456,16),(456,17),(456,25),(456,26),(456,31),(456,32),(457,2),(457,3),(457,4),(457,5),(457,6),(457,9),(457,11),(457,15),(457,16),(457,17),(457,25),(457,26),(457,31),(457,32),(458,11),(458,16),(458,17),(459,11),(459,16),(459,17),(460,11),(460,16),(461,11),(461,16),(462,11),(462,16),(463,2),(463,3),(463,4),(463,5),(463,6),(463,9),(463,11),(463,15),(463,16),(463,17),(463,25),(463,26),(463,31),(463,32),(464,2),(464,3),(464,4),(464,5),(464,6),(464,9),(464,11),(464,15),(464,16),(464,17),(464,25),(464,26),(464,31),(464,32),(465,2),(465,3),(465,4),(465,5),(465,6),(465,9),(465,11),(465,15),(465,16),(465,17),(465,25),(465,26),(465,31),(465,32),(466,11),(466,16),(466,17),(467,11),(467,16),(467,17),(468,11),(468,16),(469,11),(469,16),(470,11),(470,16),(471,2),(471,3),(471,4),(471,5),(471,6),(471,9),(471,11),(471,15),(471,16),(471,17),(471,25),(471,26),(471,31),(471,32),(472,2),(472,3),(472,4),(472,5),(472,6),(472,9),(472,11),(472,15),(472,16),(472,17),(472,25),(472,26),(472,31),(472,32),(473,2),(473,3),(473,4),(473,5),(473,6),(473,9),(473,11),(473,15),(473,16),(473,17),(473,25),(473,26),(473,31),(473,32),(474,11),(474,16),(474,17),(475,11),(475,16),(475,17),(476,11),(476,16),(477,11),(477,16),(478,11),(478,16),(479,2),(479,3),(479,4),(479,5),(479,6),(479,9),(479,11),(479,15),(479,16),(479,17),(479,25),(479,26),(479,31),(479,32),(480,2),(480,3),(480,4),(480,5),(480,6),(480,9),(480,11),(480,15),(480,16),(480,17),(480,25),(480,26),(480,31),(480,32),(481,2),(481,3),(481,4),(481,5),(481,6),(481,9),(481,11),(481,15),(481,16),(481,17),(481,25),(481,26),(481,31),(481,32),(482,11),(482,16),(482,17),(483,11),(483,16),(483,17),(484,11),(484,16),(485,11),(485,16),(486,11),(486,16),(487,2),(487,3),(487,4),(487,5),(487,6),(487,9),(487,11),(487,15),(487,16),(487,17),(487,25),(487,26),(487,31),(487,32),(488,2),(488,3),(488,4),(488,5),(488,6),(488,9),(488,11),(488,15),(488,16),(488,17),(488,25),(488,26),(488,31),(488,32),(489,2),(489,3),(489,4),(489,5),(489,6),(489,9),(489,11),(489,15),(489,16),(489,17),(489,25),(489,26),(489,31),(489,32),(490,11),(490,16),(490,17),(491,11),(491,16),(491,17),(492,11),(492,16),(493,11),(493,16),(494,11),(494,16),(495,2),(495,3),(495,4),(495,5),(495,6),(495,9),(495,11),(495,15),(495,16),(495,17),(495,25),(495,26),(495,31),(495,32),(496,2),(496,3),(496,4),(496,5),(496,6),(496,9),(496,11),(496,15),(496,16),(496,17),(496,25),(496,26),(496,31),(496,32),(497,2),(497,3),(497,4),(497,5),(497,6),(497,11),(497,15),(497,16),(497,25),(497,26),(497,31),(497,32),(498,11),(498,15),(498,16),(499,11),(499,15),(499,16),(500,11),(501,11),(502,11),(503,2),(503,3),(503,4),(503,5),(503,6),(503,11),(503,15),(503,16),(503,25),(503,26),(503,31),(503,32),(504,2),(504,3),(504,4),(504,5),(504,6),(504,11),(504,15),(504,16),(504,25),(504,26),(504,31),(504,32),(505,2),(505,3),(505,4),(505,5),(505,6),(505,11),(505,15),(505,16),(505,17),(505,25),(505,26),(505,31),(505,32),(506,11),(506,15),(506,16),(507,11),(507,15),(507,16),(508,11),(509,11),(510,11),(511,2),(511,3),(511,4),(511,5),(511,6),(511,11),(511,15),(511,16),(511,25),(511,26),(511,31),(511,32),(512,2),(512,3),(512,4),(512,5),(512,6),(512,11),(512,15),(512,16),(512,25),(512,26),(512,31),(512,32),(513,2),(513,3),(513,4),(513,5),(513,6),(513,11),(513,15),(513,16),(513,25),(513,26),(513,31),(513,32),(514,11),(514,15),(514,16),(515,11),(515,15),(515,16),(516,11),(517,11),(518,11),(519,2),(519,3),(519,4),(519,5),(519,6),(519,11),(519,15),(519,16),(519,25),(519,26),(519,31),(519,32),(520,2),(520,3),(520,4),(520,5),(520,6),(520,11),(520,15),(520,16),(520,25),(520,26),(520,31),(520,32),(521,2),(521,3),(521,4),(521,5),(521,6),(521,11),(521,15),(521,16),(521,25),(521,26),(521,31),(521,32),(522,11),(522,15),(522,16),(523,11),(523,15),(523,16),(524,11),(525,11),(526,11),(527,2),(527,3),(527,4),(527,5),(527,6),(527,11),(527,15),(527,16),(527,25),(527,26),(527,31),(527,32),(528,2),(528,3),(528,4),(528,5),(528,6),(528,11),(528,15),(528,16),(528,25),(528,26),(528,31),(528,32),(529,2),(529,3),(529,4),(529,5),(529,6),(529,11),(529,12),(529,15),(529,16),(529,20),(529,25),(529,26),(529,31),(529,32),(529,36),(529,38),(530,11),(530,15),(530,36),(531,11),(531,15),(531,36),(532,15),(533,15),(534,15),(535,2),(535,3),(535,4),(535,5),(535,6),(535,11),(535,12),(535,15),(535,16),(535,20),(535,25),(535,26),(535,31),(535,32),(535,36),(536,2),(536,3),(536,4),(536,5),(536,6),(536,11),(536,12),(536,15),(536,16),(536,20),(536,25),(536,26),(536,31),(536,32),(536,36),(537,2),(537,3),(537,4),(537,5),(537,6),(537,11),(537,12),(537,15),(537,16),(537,20),(537,25),(537,26),(537,31),(537,32),(537,36),(538,11),(538,15),(538,36),(539,11),(539,15),(539,36),(540,15),(541,15),(542,15),(543,2),(543,3),(543,4),(543,5),(543,6),(543,11),(543,12),(543,15),(543,16),(543,20),(543,25),(543,26),(543,31),(543,32),(543,36),(544,2),(544,3),(544,4),(544,5),(544,6),(544,11),(544,12),(544,15),(544,16),(544,20),(544,25),(544,26),(544,31),(544,32),(544,36),(545,2),(545,3),(545,4),(545,5),(545,6),(545,11),(545,12),(545,15),(545,16),(545,20),(545,25),(545,26),(545,31),(545,32),(545,36),(546,11),(546,15),(546,36),(547,11),(547,15),(547,36),(548,15),(549,15),(550,15),(551,2),(551,3),(551,4),(551,5),(551,6),(551,11),(551,12),(551,15),(551,16),(551,20),(551,25),(551,26),(551,31),(551,32),(551,36),(552,2),(552,3),(552,4),(552,5),(552,6),(552,11),(552,12),(552,15),(552,16),(552,20),(552,25),(552,26),(552,31),(552,32),(552,36),(553,2),(553,3),(553,4),(553,5),(553,6),(553,11),(553,12),(553,15),(553,16),(553,17),(553,20),(553,25),(553,26),(553,31),(553,32),(553,36),(554,11),(554,15),(555,11),(555,15),(556,15),(557,15),(558,15),(559,2),(559,3),(559,4),(559,5),(559,6),(559,11),(559,12),(559,15),(559,16),(559,20),(559,25),(559,26),(559,31),(559,32),(559,36),(560,2),(560,3),(560,4),(560,5),(560,6),(560,11),(560,12),(560,15),(560,16),(560,20),(560,25),(560,26),(560,31),(560,32),(560,36),(561,2),(561,3),(561,4),(561,5),(561,6),(561,11),(561,12),(561,15),(561,16),(561,20),(561,25),(561,26),(561,31),(561,32),(561,36),(562,11),(562,15),(562,36),(563,11),(563,15),(563,36),(564,15),(565,15),(566,15),(567,2),(567,3),(567,4),(567,5),(567,6),(567,11),(567,12),(567,15),(567,16),(567,20),(567,25),(567,26),(567,31),(567,32),(567,36),(568,2),(568,3),(568,4),(568,5),(568,6),(568,11),(568,12),(568,15),(568,16),(568,20),(568,25),(568,26),(568,31),(568,32),(568,36),(569,2),(569,3),(569,4),(569,5),(569,6),(569,8),(569,11),(569,12),(569,13),(569,25),(569,26),(569,31),(569,32),(570,12),(570,13),(571,12),(571,13),(572,12),(573,5),(573,12),(574,5),(574,12),(575,2),(575,3),(575,4),(575,5),(575,6),(575,8),(575,11),(575,12),(575,13),(575,25),(575,26),(575,31),(575,32),(576,2),(576,3),(576,4),(576,5),(576,6),(576,8),(576,11),(576,12),(576,13),(576,25),(576,26),(576,31),(576,32),(577,2),(577,3),(577,4),(577,5),(577,6),(577,8),(577,11),(577,12),(577,13),(577,14),(577,25),(577,26),(577,31),(577,32),(578,12),(578,13),(579,12),(579,13),(580,12),(581,5),(581,12),(582,5),(582,12),(583,2),(583,3),(583,4),(583,5),(583,6),(583,8),(583,11),(583,12),(583,13),(583,25),(583,26),(583,31),(583,32),(584,2),(584,3),(584,4),(584,5),(584,6),(584,8),(584,11),(584,12),(584,13),(584,25),(584,26),(584,31),(584,32),(585,2),(585,3),(585,4),(585,5),(585,6),(585,8),(585,11),(585,12),(585,13),(585,25),(585,26),(585,31),(585,32),(586,12),(586,13),(587,12),(587,13),(588,12),(589,5),(589,12),(590,5),(590,12),(591,2),(591,3),(591,4),(591,5),(591,6),(591,8),(591,11),(591,12),(591,13),(591,25),(591,26),(591,31),(591,32),(592,2),(592,3),(592,4),(592,5),(592,6),(592,8),(592,11),(592,12),(592,13),(592,25),(592,26),(592,31),(592,32),(593,2),(593,3),(593,4),(593,5),(593,6),(593,8),(593,11),(593,12),(593,13),(593,25),(593,26),(593,31),(593,32),(594,12),(594,13),(595,12),(595,13),(596,12),(597,5),(597,12),(598,5),(598,12),(599,2),(599,3),(599,4),(599,5),(599,6),(599,8),(599,11),(599,12),(599,13),(599,25),(599,26),(599,31),(599,32),(600,2),(600,3),(600,4),(600,5),(600,6),(600,8),(600,11),(600,12),(600,13),(600,25),(600,26),(600,31),(600,32),(601,2),(601,3),(601,4),(601,5),(601,6),(601,8),(601,11),(601,12),(601,13),(601,14),(601,25),(601,26),(601,31),(601,32),(602,12),(602,13),(603,12),(603,13),(604,12),(605,5),(605,12),(606,5),(606,12),(607,2),(607,3),(607,4),(607,5),(607,6),(607,8),(607,11),(607,12),(607,13),(607,25),(607,26),(607,31),(607,32),(608,2),(608,3),(608,4),(608,5),(608,6),(608,8),(608,11),(608,12),(608,13),(608,25),(608,26),(608,31),(608,32),(609,2),(609,3),(609,4),(609,5),(609,6),(609,8),(609,11),(609,12),(609,13),(609,14),(609,25),(609,26),(609,31),(609,32),(610,12),(610,13),(610,14),(611,12),(611,13),(611,14),(612,12),(613,5),(613,12),(614,5),(614,12),(615,2),(615,3),(615,4),(615,5),(615,6),(615,8),(615,11),(615,12),(615,13),(615,25),(615,26),(615,31),(615,32),(616,2),(616,3),(616,4),(616,5),(616,6),(616,8),(616,11),(616,12),(616,13),(616,25),(616,26),(616,31),(616,32),(617,2),(617,3),(617,4),(617,5),(617,6),(617,8),(617,11),(617,12),(617,13),(617,25),(617,26),(617,31),(617,32),(618,12),(618,13),(619,12),(619,13),(620,12),(621,5),(621,12),(622,5),(622,12),(623,2),(623,3),(623,4),(623,5),(623,6),(623,8),(623,11),(623,12),(623,13),(623,25),(623,26),(623,31),(623,32),(624,2),(624,3),(624,4),(624,5),(624,6),(624,8),(624,11),(624,12),(624,13),(624,25),(624,26),(624,31),(624,32),(625,2),(625,3),(625,4),(625,5),(625,6),(625,8),(625,11),(625,12),(625,13),(625,25),(625,26),(625,31),(625,32),(626,12),(627,12),(628,12),(629,5),(629,12),(629,13),(630,5),(630,12),(631,2),(631,3),(631,4),(631,5),(631,6),(631,8),(631,11),(631,12),(631,13),(631,25),(631,26),(631,31),(631,32),(632,2),(632,3),(632,4),(632,5),(632,6),(632,8),(632,11),(632,12),(632,13),(632,25),(632,26),(632,31),(632,32),(633,2),(633,3),(633,4),(633,5),(633,6),(633,8),(633,11),(633,12),(633,13),(633,25),(633,26),(633,31),(633,32),(634,12),(634,13),(635,12),(635,13),(636,12),(637,5),(637,12),(638,5),(638,12),(639,2),(639,3),(639,4),(639,5),(639,6),(639,8),(639,11),(639,12),(639,13),(639,25),(639,26),(639,31),(639,32),(640,2),(640,3),(640,4),(640,5),(640,6),(640,8),(640,11),(640,12),(640,13),(640,25),(640,26),(640,31),(640,32),(641,2),(641,3),(641,4),(641,5),(641,6),(641,8),(641,11),(641,12),(641,13),(641,25),(641,26),(641,31),(641,32),(642,12),(642,13),(643,12),(643,13),(644,12),(645,5),(645,12),(646,5),(646,12),(647,2),(647,3),(647,4),(647,5),(647,6),(647,8),(647,11),(647,12),(647,13),(647,25),(647,26),(647,31),(647,32),(648,2),(648,3),(648,4),(648,5),(648,6),(648,8),(648,11),(648,12),(648,13),(648,25),(648,26),(648,31),(648,32),(649,2),(649,3),(649,4),(649,5),(649,6),(649,8),(649,11),(649,12),(649,13),(649,25),(649,26),(649,31),(649,32),(650,12),(650,13),(651,12),(651,13),(652,12),(653,5),(653,12),(654,5),(654,12),(655,2),(655,3),(655,4),(655,5),(655,6),(655,8),(655,11),(655,12),(655,13),(655,25),(655,26),(655,31),(655,32),(656,2),(656,3),(656,4),(656,5),(656,6),(656,8),(656,11),(656,12),(656,13),(656,25),(656,26),(656,31),(656,32),(657,2),(657,3),(657,4),(657,5),(657,6),(657,8),(657,11),(657,12),(657,13),(657,25),(657,26),(657,31),(657,32),(658,12),(658,13),(659,12),(659,13),(660,12),(661,5),(661,12),(662,5),(662,12),(663,2),(663,3),(663,4),(663,5),(663,6),(663,8),(663,11),(663,12),(663,13),(663,25),(663,26),(663,31),(663,32),(664,2),(664,3),(664,4),(664,5),(664,6),(664,8),(664,11),(664,12),(664,13),(664,25),(664,26),(664,31),(664,32),(665,2),(665,3),(665,4),(665,5),(665,6),(665,8),(665,11),(665,12),(665,13),(665,25),(665,26),(665,31),(665,32),(666,12),(666,13),(667,12),(667,13),(668,12),(669,5),(669,12),(670,5),(670,12),(671,2),(671,3),(671,4),(671,5),(671,6),(671,8),(671,11),(671,12),(671,13),(671,25),(671,26),(671,31),(671,32),(672,2),(672,3),(672,4),(672,5),(672,6),(672,8),(672,11),(672,12),(672,13),(672,25),(672,26),(672,31),(672,32),(673,2),(673,3),(673,4),(673,5),(673,6),(673,8),(673,11),(673,12),(673,13),(673,14),(673,24),(673,25),(673,26),(673,31),(673,32),(674,12),(674,13),(675,12),(675,13),(676,12),(677,5),(677,12),(677,14),(678,5),(678,12),(679,2),(679,3),(679,4),(679,5),(679,6),(679,8),(679,11),(679,12),(679,13),(679,14),(679,25),(679,26),(679,31),(679,32),(680,2),(680,3),(680,4),(680,5),(680,6),(680,8),(680,11),(680,12),(680,13),(680,14),(680,25),(680,26),(680,31),(680,32),(681,2),(681,3),(681,4),(681,5),(681,6),(681,11),(681,12),(681,13),(681,14),(681,25),(681,26),(681,31),(681,32),(682,12),(683,12),(684,12),(685,12),(686,12),(687,2),(687,3),(687,4),(687,5),(687,6),(687,11),(687,12),(687,13),(687,25),(687,26),(687,31),(687,32),(688,2),(688,3),(688,4),(688,5),(688,6),(688,11),(688,12),(688,13),(688,25),(688,26),(688,31),(688,32),(689,2),(689,3),(689,4),(689,5),(689,6),(689,11),(689,12),(689,13),(689,14),(689,25),(689,26),(689,31),(689,32),(690,12),(690,14),(691,12),(692,12),(693,12),(694,12),(695,2),(695,3),(695,4),(695,5),(695,6),(695,11),(695,12),(695,13),(695,14),(695,25),(695,26),(695,31),(695,32),(696,2),(696,3),(696,4),(696,5),(696,6),(696,11),(696,12),(696,13),(696,25),(696,26),(696,31),(696,32),(697,2),(697,3),(697,4),(697,5),(697,6),(697,11),(697,18),(697,19),(697,25),(697,26),(697,31),(697,32),(698,11),(698,18),(698,19),(699,11),(699,18),(699,19),(700,19),(701,19),(702,19),(703,2),(703,3),(703,4),(703,5),(703,6),(703,11),(703,18),(703,19),(703,25),(703,26),(703,31),(703,32),(704,2),(704,3),(704,4),(704,5),(704,6),(704,11),(704,18),(704,19),(704,25),(704,26),(704,31),(704,32),(705,11),(705,18),(705,19),(706,11),(706,18),(706,19),(707,11),(707,18),(707,19),(708,19),(709,19),(710,19),(711,11),(711,18),(711,19),(712,11),(712,18),(712,19),(713,2),(713,3),(713,4),(713,5),(713,6),(713,11),(713,18),(713,19),(713,25),(713,26),(713,31),(713,32),(714,11),(714,18),(714,19),(715,11),(715,18),(715,19),(716,19),(717,19),(718,19),(719,2),(719,3),(719,4),(719,5),(719,6),(719,11),(719,18),(719,19),(719,25),(719,26),(719,31),(719,32),(720,2),(720,3),(720,4),(720,5),(720,6),(720,11),(720,18),(720,19),(720,25),(720,26),(720,31),(720,32),(721,18),(721,19),(722,18),(722,19),(723,18),(723,19),(724,19),(725,19),(726,19),(727,18),(727,19),(728,18),(728,19),(729,18),(729,19),(730,18),(730,19),(731,18),(731,19),(732,19),(733,19),(734,19),(735,18),(735,19),(736,18),(736,19),(737,18),(737,19),(738,18),(738,19),(739,18),(739,19),(740,19),(741,19),(742,19),(743,18),(743,19),(744,18),(744,19),(745,18),(745,19),(746,18),(746,19),(747,18),(747,19),(748,19),(749,19),(750,19),(751,18),(751,19),(752,18),(752,19),(753,2),(753,3),(753,4),(753,5),(753,6),(753,11),(753,18),(753,19),(753,25),(753,26),(753,31),(753,32),(754,11),(754,18),(754,19),(755,11),(755,18),(755,19),(756,19),(757,19),(758,19),(759,2),(759,3),(759,4),(759,5),(759,6),(759,11),(759,18),(759,19),(759,25),(759,26),(759,31),(759,32),(760,2),(760,3),(760,4),(760,5),(760,6),(760,11),(760,18),(760,19),(760,25),(760,26),(760,31),(760,32),(761,18),(761,19),(762,18),(762,19),(763,18),(763,19),(764,19),(765,19),(766,19),(767,18),(767,19),(768,18),(768,19),(769,18),(769,19),(770,18),(770,19),(771,18),(771,19),(772,19),(773,19),(774,19),(775,18),(775,19),(776,18),(776,19),(777,18),(777,19),(778,18),(778,19),(779,18),(779,19),(780,19),(781,19),(782,19),(783,18),(783,19),(784,18),(784,19),(785,18),(785,19),(786,18),(786,19),(787,18),(787,19),(788,19),(789,19),(790,19),(791,18),(791,19),(792,18),(792,19),(793,2),(793,3),(793,4),(793,5),(793,6),(793,7),(793,10),(793,11),(793,20),(793,21),(793,22),(793,25),(793,26),(793,31),(793,32),(793,37),(794,11),(794,22),(795,11),(795,22),(796,11),(797,11),(798,11),(799,2),(799,3),(799,4),(799,5),(799,6),(799,7),(799,10),(799,11),(799,20),(799,22),(799,25),(799,26),(799,31),(799,32),(800,2),(800,3),(800,4),(800,5),(800,6),(800,7),(800,10),(800,11),(800,20),(800,22),(800,25),(800,26),(800,31),(800,32),(801,2),(801,3),(801,4),(801,5),(801,6),(801,7),(801,10),(801,11),(801,20),(801,22),(801,25),(801,26),(801,31),(801,32),(802,11),(802,22),(803,11),(803,22),(804,11),(805,11),(806,11),(807,2),(807,3),(807,4),(807,5),(807,6),(807,7),(807,10),(807,11),(807,20),(807,22),(807,25),(807,26),(807,31),(807,32),(808,2),(808,3),(808,4),(808,5),(808,6),(808,7),(808,10),(808,11),(808,20),(808,22),(808,25),(808,26),(808,31),(808,32),(809,2),(809,3),(809,4),(809,5),(809,6),(809,7),(809,10),(809,11),(809,20),(809,22),(809,25),(809,26),(809,31),(809,32),(810,11),(810,22),(811,11),(811,22),(812,11),(813,11),(814,11),(815,2),(815,3),(815,4),(815,5),(815,6),(815,7),(815,10),(815,11),(815,20),(815,22),(815,25),(815,26),(815,31),(815,32),(816,2),(816,3),(816,4),(816,5),(816,6),(816,7),(816,10),(816,11),(816,20),(816,22),(816,25),(816,26),(816,31),(816,32),(817,2),(817,3),(817,4),(817,5),(817,6),(817,11),(817,22),(817,25),(817,26),(817,31),(817,32),(817,40),(818,40),(819,40),(820,40),(821,40),(822,40),(823,2),(823,3),(823,4),(823,5),(823,6),(823,11),(823,25),(823,26),(823,31),(823,32),(823,40),(824,2),(824,3),(824,4),(824,5),(824,6),(824,11),(824,25),(824,26),(824,31),(824,32),(824,40),(825,5),(825,6),(825,11),(825,26),(825,40),(826,6),(826,11),(826,26),(826,40),(827,6),(827,11),(827,26),(827,40),(828,6),(828,11),(828,26),(828,40),(829,5),(829,6),(829,11),(829,26),(829,40),(830,5),(830,6),(830,11),(830,26),(830,40),(831,5),(831,6),(831,11),(831,26),(831,40),(832,5),(832,6),(832,11),(832,26),(832,40),(833,5),(833,6),(833,11),(833,26),(833,40),(834,6),(834,11),(834,26),(834,40),(835,6),(835,11),(835,26),(835,40),(836,6),(836,11),(836,26),(836,40),(837,5),(837,6),(837,11),(837,26),(837,40),(838,5),(838,6),(838,11),(838,26),(838,40),(839,5),(839,6),(839,11),(839,26),(839,40),(840,5),(840,6),(840,11),(840,26),(840,40),(841,2),(841,3),(841,4),(841,5),(841,6),(841,11),(841,22),(841,25),(841,26),(841,31),(841,32),(841,40),(842,22),(842,40),(843,22),(843,40),(844,40),(845,40),(846,40),(847,2),(847,3),(847,4),(847,5),(847,6),(847,11),(847,22),(847,25),(847,26),(847,31),(847,32),(847,40),(848,2),(848,3),(848,4),(848,5),(848,6),(848,11),(848,22),(848,25),(848,26),(848,31),(848,32),(848,40),(849,2),(849,3),(849,4),(849,5),(849,6),(849,11),(849,22),(849,25),(849,26),(849,31),(849,32),(850,22),(851,22),(855,2),(855,3),(855,4),(855,5),(855,6),(855,11),(855,22),(855,25),(855,26),(855,31),(855,32),(856,2),(856,3),(856,4),(856,5),(856,6),(856,11),(856,22),(856,25),(856,26),(856,31),(856,32),(857,5),(857,6),(857,11),(857,26),(858,6),(858,11),(858,26),(859,6),(859,11),(859,26),(860,6),(860,11),(860,26),(861,5),(861,6),(861,11),(861,26),(862,5),(862,6),(862,11),(862,26),(863,5),(863,6),(863,11),(863,26),(864,5),(864,6),(864,11),(864,26),(865,5),(865,6),(865,11),(865,26),(866,6),(866,11),(866,26),(867,6),(867,11),(867,26),(868,6),(868,11),(868,26),(869,5),(869,6),(869,11),(869,26),(870,5),(870,6),(870,11),(870,26),(871,5),(871,6),(871,11),(871,26),(872,5),(872,6),(872,11),(872,26),(873,2),(873,3),(873,4),(873,5),(873,6),(873,11),(873,25),(873,26),(873,31),(873,32),(879,2),(879,3),(879,4),(879,5),(879,6),(879,11),(879,25),(879,26),(879,31),(879,32),(880,2),(880,3),(880,4),(880,5),(880,6),(880,11),(880,25),(880,26),(880,31),(880,32),(881,2),(881,3),(881,4),(881,5),(881,6),(881,11),(881,20),(881,21),(881,25),(881,26),(881,31),(881,32),(881,37),(882,20),(882,37),(883,20),(883,37),(884,20),(885,20),(886,20),(887,2),(887,3),(887,4),(887,5),(887,6),(887,11),(887,20),(887,25),(887,26),(887,31),(887,32),(887,37),(888,2),(888,3),(888,4),(888,5),(888,6),(888,11),(888,20),(888,25),(888,26),(888,31),(888,32),(888,37),(889,2),(889,3),(889,4),(889,5),(889,6),(889,11),(889,20),(889,25),(889,26),(889,31),(889,32),(889,37),(890,20),(890,37),(891,20),(891,37),(892,20),(893,20),(894,20),(895,2),(895,3),(895,4),(895,5),(895,6),(895,11),(895,20),(895,25),(895,26),(895,31),(895,32),(895,37),(896,2),(896,3),(896,4),(896,5),(896,6),(896,11),(896,20),(896,25),(896,26),(896,31),(896,32),(896,37),(897,2),(897,3),(897,4),(897,5),(897,6),(897,11),(897,20),(897,25),(897,26),(897,31),(897,32),(897,37),(898,20),(898,37),(899,20),(899,37),(900,20),(901,20),(902,20),(903,2),(903,3),(903,4),(903,5),(903,6),(903,11),(903,20),(903,25),(903,26),(903,31),(903,32),(903,37),(904,2),(904,3),(904,4),(904,5),(904,6),(904,11),(904,20),(904,25),(904,26),(904,31),(904,32),(904,37),(905,2),(905,3),(905,4),(905,5),(905,6),(905,11),(905,20),(905,21),(905,22),(905,25),(905,26),(905,31),(905,32),(905,37),(906,20),(906,37),(907,20),(907,37),(908,20),(909,20),(910,20),(911,2),(911,3),(911,4),(911,5),(911,6),(911,11),(911,20),(911,25),(911,26),(911,31),(911,32),(911,37),(912,2),(912,3),(912,4),(912,5),(912,6),(912,11),(912,20),(912,25),(912,26),(912,31),(912,32),(912,37),(913,2),(913,3),(913,4),(913,5),(913,6),(913,11),(913,20),(913,25),(913,26),(913,31),(913,32),(913,37),(914,20),(914,37),(915,20),(915,37),(916,20),(917,20),(918,20),(919,2),(919,3),(919,4),(919,5),(919,6),(919,11),(919,20),(919,25),(919,26),(919,31),(919,32),(919,37),(920,2),(920,3),(920,4),(920,5),(920,6),(920,11),(920,20),(920,25),(920,26),(920,31),(920,32),(920,37),(921,2),(921,3),(921,4),(921,5),(921,6),(921,11),(921,20),(921,25),(921,26),(921,31),(921,32),(921,37),(922,20),(922,37),(923,20),(923,37),(924,20),(925,20),(926,20),(927,2),(927,3),(927,4),(927,5),(927,6),(927,11),(927,20),(927,25),(927,26),(927,31),(927,32),(927,37),(928,2),(928,3),(928,4),(928,5),(928,6),(928,11),(928,20),(928,25),(928,26),(928,31),(928,32),(928,37),(929,2),(929,3),(929,4),(929,5),(929,6),(929,11),(929,20),(929,25),(929,26),(929,31),(929,32),(929,37),(935,2),(935,3),(935,4),(935,5),(935,6),(935,11),(935,25),(935,26),(935,31),(935,32),(936,2),(936,3),(936,4),(936,5),(936,6),(936,11),(936,25),(936,26),(936,31),(936,32),(937,2),(937,3),(937,4),(937,5),(937,6),(937,11),(937,20),(937,21),(937,25),(937,26),(937,31),(937,32),(937,37),(938,20),(938,37),(939,20),(939,37),(940,20),(941,20),(942,20),(943,2),(943,3),(943,4),(943,5),(943,6),(943,11),(943,20),(943,25),(943,26),(943,31),(943,32),(943,37),(944,2),(944,3),(944,4),(944,5),(944,6),(944,11),(944,20),(944,25),(944,26),(944,31),(944,32),(944,37),(945,2),(945,3),(945,4),(945,5),(945,6),(945,11),(945,20),(945,21),(945,22),(945,25),(945,26),(945,31),(945,32),(945,37),(946,20),(946,37),(947,20),(947,21),(947,37),(948,20),(949,20),(949,22),(950,20),(951,2),(951,3),(951,4),(951,5),(951,6),(951,11),(951,20),(951,21),(951,22),(951,25),(951,26),(951,31),(951,32),(951,37),(952,2),(952,3),(952,4),(952,5),(952,6),(952,11),(952,20),(952,22),(952,25),(952,26),(952,31),(952,32),(952,37),(953,2),(953,3),(953,4),(953,5),(953,6),(953,11),(953,20),(953,22),(953,25),(953,26),(953,31),(953,32),(953,37),(954,20),(954,22),(954,37),(955,20),(955,22),(955,37),(956,20),(957,20),(958,20),(959,2),(959,3),(959,4),(959,5),(959,6),(959,11),(959,20),(959,22),(959,25),(959,26),(959,31),(959,32),(959,37),(960,2),(960,3),(960,4),(960,5),(960,6),(960,11),(960,20),(960,22),(960,25),(960,26),(960,31),(960,32),(960,37),(961,2),(961,3),(961,4),(961,5),(961,6),(961,11),(961,12),(961,23),(961,25),(961,26),(961,31),(961,32),(962,11),(962,23),(963,11),(963,23),(964,11),(965,5),(965,11),(966,5),(966,11),(967,2),(967,3),(967,4),(967,5),(967,6),(967,11),(967,12),(967,23),(967,25),(967,26),(967,31),(967,32),(968,2),(968,3),(968,4),(968,5),(968,6),(968,11),(968,12),(968,23),(968,25),(968,26),(968,31),(968,32),(969,2),(969,3),(969,4),(969,5),(969,6),(969,11),(969,12),(969,23),(969,25),(969,26),(969,31),(969,32),(970,11),(970,23),(971,11),(971,23),(972,11),(973,5),(973,11),(974,5),(974,11),(975,2),(975,3),(975,4),(975,5),(975,6),(975,11),(975,12),(975,23),(975,25),(975,26),(975,31),(975,32),(976,2),(976,3),(976,4),(976,5),(976,6),(976,11),(976,12),(976,23),(976,25),(976,26),(976,31),(976,32),(977,2),(977,3),(977,4),(977,5),(977,6),(977,11),(977,12),(977,23),(977,25),(977,26),(977,31),(977,32),(978,11),(978,23),(979,11),(979,23),(980,11),(981,5),(981,11),(982,5),(982,11),(983,2),(983,3),(983,4),(983,5),(983,6),(983,11),(983,12),(983,23),(983,25),(983,26),(983,31),(983,32),(984,2),(984,3),(984,4),(984,5),(984,6),(984,11),(984,12),(984,23),(984,25),(984,26),(984,31),(984,32),(985,2),(985,3),(985,4),(985,5),(985,6),(985,11),(985,12),(985,23),(985,25),(985,26),(985,31),(985,32),(986,11),(986,23),(987,11),(987,23),(988,11),(989,5),(989,11),(990,5),(990,11),(991,2),(991,3),(991,4),(991,5),(991,6),(991,11),(991,12),(991,23),(991,25),(991,26),(991,31),(991,32),(992,2),(992,3),(992,4),(992,5),(992,6),(992,11),(992,12),(992,23),(992,25),(992,26),(992,31),(992,32),(993,2),(993,3),(993,4),(993,5),(993,6),(993,7),(993,9),(993,11),(993,16),(993,17),(993,25),(993,26),(993,31),(993,32),(993,35),(993,38),(993,39),(994,6),(994,7),(994,9),(994,11),(994,16),(994,26),(994,39),(995,6),(995,7),(995,9),(995,11),(995,16),(995,26),(995,39),(996,11),(996,39),(997,11),(997,39),(998,11),(998,39),(999,2),(999,3),(999,4),(999,5),(999,6),(999,7),(999,9),(999,11),(999,16),(999,25),(999,26),(999,31),(999,32),(999,39),(1000,2),(1000,3),(1000,4),(1000,5),(1000,6),(1000,7),(1000,9),(1000,11),(1000,16),(1000,25),(1000,26),(1000,31),(1000,32),(1000,39),(1001,2),(1001,3),(1001,4),(1001,5),(1001,6),(1001,11),(1001,25),(1001,26),(1001,31),(1001,32),(1009,2),(1009,3),(1009,4),(1009,25),(1009,31),(1009,32),(1015,2),(1015,3),(1015,4),(1015,25),(1015,31),(1015,32),(1016,2),(1016,3),(1016,4),(1016,25),(1016,31),(1016,32),(1017,2),(1017,3),(1017,4),(1017,25),(1017,31),(1017,32),(1023,2),(1023,3),(1023,4),(1023,25),(1023,31),(1023,32),(1024,2),(1024,3),(1024,4),(1024,25),(1024,31),(1024,32),(1025,2),(1025,3),(1025,4),(1025,25),(1025,31),(1025,32),(1031,2),(1031,3),(1031,4),(1031,25),(1031,31),(1031,32),(1032,2),(1032,3),(1032,4),(1032,25),(1032,31),(1032,32),(1033,2),(1033,3),(1033,4),(1033,25),(1033,31),(1033,32),(1039,2),(1039,3),(1039,4),(1039,25),(1039,31),(1039,32),(1040,2),(1040,3),(1040,4),(1040,25),(1040,31),(1040,32),(1041,2),(1041,3),(1041,4),(1041,25),(1041,31),(1041,32),(1047,2),(1047,3),(1047,4),(1047,25),(1047,31),(1047,32),(1048,2),(1048,3),(1048,4),(1048,25),(1048,31),(1048,32),(1049,2),(1049,3),(1049,4),(1049,25),(1049,31),(1049,32),(1055,2),(1055,3),(1055,4),(1055,25),(1055,31),(1055,32),(1056,2),(1056,3),(1056,4),(1056,25),(1056,31),(1056,32),(1057,2),(1057,3),(1057,4),(1057,25),(1057,31),(1057,32),(1063,2),(1063,3),(1063,4),(1063,25),(1063,31),(1063,32),(1064,2),(1064,3),(1064,4),(1064,25),(1064,31),(1064,32),(1065,2),(1065,3),(1065,4),(1065,5),(1065,6),(1065,8),(1065,9),(1065,11),(1065,25),(1065,26),(1065,31),(1065,32),(1065,33),(1065,39),(1066,6),(1066,9),(1066,11),(1067,6),(1067,9),(1067,11),(1068,9),(1068,11),(1069,5),(1069,9),(1069,11),(1070,5),(1070,9),(1070,11),(1071,2),(1071,3),(1071,4),(1071,5),(1071,6),(1071,8),(1071,9),(1071,11),(1071,25),(1071,26),(1071,31),(1071,32),(1071,33),(1072,2),(1072,3),(1072,4),(1072,5),(1072,6),(1072,8),(1072,9),(1072,11),(1072,25),(1072,26),(1072,31),(1072,32),(1072,33),(1073,2),(1073,3),(1073,4),(1073,5),(1073,6),(1073,8),(1073,9),(1073,11),(1073,25),(1073,26),(1073,31),(1073,32),(1073,33),(1074,6),(1074,9),(1074,11),(1075,6),(1075,9),(1075,11),(1076,9),(1076,11),(1077,5),(1077,9),(1077,11),(1078,5),(1078,9),(1078,11),(1079,2),(1079,3),(1079,4),(1079,5),(1079,6),(1079,8),(1079,9),(1079,11),(1079,25),(1079,26),(1079,31),(1079,32),(1079,33),(1080,2),(1080,3),(1080,4),(1080,5),(1080,6),(1080,8),(1080,9),(1080,11),(1080,25),(1080,26),(1080,31),(1080,32),(1080,33),(1081,2),(1081,3),(1081,4),(1081,5),(1081,6),(1081,8),(1081,9),(1081,11),(1081,25),(1081,26),(1081,31),(1081,32),(1081,33),(1082,6),(1082,9),(1082,11),(1083,6),(1083,9),(1083,11),(1084,9),(1084,11),(1085,5),(1085,9),(1085,11),(1086,5),(1086,9),(1086,11),(1087,2),(1087,3),(1087,4),(1087,5),(1087,6),(1087,8),(1087,9),(1087,11),(1087,25),(1087,26),(1087,31),(1087,32),(1087,33),(1088,2),(1088,3),(1088,4),(1088,5),(1088,6),(1088,8),(1088,9),(1088,11),(1088,25),(1088,26),(1088,31),(1088,32),(1088,33),(1089,2),(1089,3),(1089,4),(1089,5),(1089,6),(1089,7),(1089,10),(1089,11),(1089,17),(1089,22),(1089,23),(1089,24),(1089,25),(1089,26),(1089,31),(1089,32),(1090,6),(1090,10),(1090,11),(1091,6),(1091,10),(1091,11),(1092,6),(1092,10),(1092,11),(1093,5),(1093,6),(1093,10),(1093,11),(1094,5),(1094,6),(1094,10),(1094,11),(1095,2),(1095,3),(1095,4),(1095,5),(1095,6),(1095,7),(1095,10),(1095,11),(1095,25),(1095,26),(1095,31),(1095,32),(1096,2),(1096,3),(1096,4),(1096,5),(1096,6),(1096,7),(1096,10),(1096,11),(1096,25),(1096,26),(1096,31),(1096,32),(1097,2),(1097,3),(1097,4),(1097,5),(1097,6),(1097,7),(1097,10),(1097,11),(1097,17),(1097,22),(1097,23),(1097,24),(1097,25),(1097,26),(1097,31),(1097,32),(1097,33),(1097,35),(1098,6),(1098,10),(1098,11),(1098,17),(1098,22),(1098,23),(1098,24),(1099,6),(1099,10),(1099,11),(1100,6),(1100,10),(1100,11),(1101,5),(1101,6),(1101,10),(1101,11),(1102,5),(1102,6),(1102,10),(1102,11),(1103,2),(1103,3),(1103,4),(1103,5),(1103,6),(1103,7),(1103,10),(1103,11),(1103,25),(1103,26),(1103,31),(1103,32),(1103,33),(1104,2),(1104,3),(1104,4),(1104,5),(1104,6),(1104,7),(1104,10),(1104,11),(1104,25),(1104,26),(1104,31),(1104,32),(1104,33),(1105,2),(1105,3),(1105,4),(1105,5),(1105,6),(1105,11),(1105,25),(1105,26),(1105,31),(1105,32),(1105,33),(1111,2),(1111,3),(1111,4),(1111,5),(1111,6),(1111,11),(1111,25),(1111,26),(1111,31),(1111,32),(1111,33),(1112,2),(1112,3),(1112,4),(1112,5),(1112,6),(1112,11),(1112,25),(1112,26),(1112,31),(1112,32),(1112,33),(1113,2),(1113,3),(1113,4),(1113,5),(1113,6),(1113,11),(1113,25),(1113,26),(1113,31),(1113,32),(1113,33),(1119,33),(1120,33),(1121,5),(1121,6),(1121,11),(1121,26),(1121,33),(1122,6),(1122,11),(1122,26),(1123,6),(1123,11),(1123,26),(1124,6),(1124,11),(1124,26),(1125,5),(1125,6),(1125,11),(1125,26),(1126,5),(1126,6),(1126,11),(1126,26),(1127,5),(1127,6),(1127,11),(1127,26),(1128,5),(1128,6),(1128,11),(1128,26),(1129,2),(1129,3),(1129,4),(1129,5),(1129,6),(1129,11),(1129,25),(1129,26),(1129,31),(1129,32),(1129,33),(1130,33),(1131,33),(1135,2),(1135,3),(1135,4),(1135,5),(1135,6),(1135,11),(1135,25),(1135,26),(1135,31),(1135,32),(1135,33),(1136,2),(1136,3),(1136,4),(1136,5),(1136,6),(1136,11),(1136,25),(1136,26),(1136,31),(1136,32),(1136,33),(1137,2),(1137,3),(1137,4),(1137,5),(1137,6),(1137,11),(1137,15),(1137,16),(1137,25),(1137,26),(1137,31),(1137,32),(1137,36),(1137,38),(1138,11),(1138,38),(1139,11),(1139,38),(1140,11),(1140,38),(1141,11),(1141,38),(1142,11),(1142,38),(1143,2),(1143,3),(1143,4),(1143,5),(1143,6),(1143,11),(1143,15),(1143,16),(1143,25),(1143,26),(1143,31),(1143,32),(1143,38),(1144,2),(1144,3),(1144,4),(1144,5),(1144,6),(1144,11),(1144,15),(1144,16),(1144,25),(1144,26),(1144,31),(1144,32),(1144,38),(1145,2),(1145,3),(1145,4),(1145,5),(1145,6),(1145,11),(1145,15),(1145,16),(1145,25),(1145,26),(1145,31),(1145,32),(1145,38),(1146,11),(1146,38),(1147,11),(1147,38),(1148,11),(1148,38),(1149,11),(1149,38),(1150,11),(1150,38),(1151,2),(1151,3),(1151,4),(1151,5),(1151,6),(1151,11),(1151,15),(1151,16),(1151,25),(1151,26),(1151,31),(1151,32),(1151,38),(1152,2),(1152,3),(1152,4),(1152,5),(1152,6),(1152,11),(1152,15),(1152,16),(1152,25),(1152,26),(1152,31),(1152,32),(1152,38),(1153,2),(1153,3),(1153,4),(1153,5),(1153,6),(1153,11),(1153,15),(1153,16),(1153,25),(1153,26),(1153,31),(1153,32),(1153,38),(1154,11),(1154,38),(1155,11),(1155,38),(1156,11),(1156,38),(1157,11),(1157,38),(1158,11),(1158,38),(1159,2),(1159,3),(1159,4),(1159,5),(1159,6),(1159,11),(1159,15),(1159,16),(1159,25),(1159,26),(1159,31),(1159,32),(1159,38),(1160,2),(1160,3),(1160,4),(1160,5),(1160,6),(1160,11),(1160,15),(1160,16),(1160,25),(1160,26),(1160,31),(1160,32),(1160,38),(1161,2),(1161,3),(1161,4),(1161,5),(1161,6),(1161,11),(1161,15),(1161,16),(1161,25),(1161,26),(1161,31),(1161,32),(1161,38),(1162,11),(1162,38),(1163,11),(1163,38),(1164,11),(1164,38),(1165,11),(1165,38),(1166,11),(1166,38),(1167,2),(1167,3),(1167,4),(1167,5),(1167,6),(1167,11),(1167,15),(1167,16),(1167,25),(1167,26),(1167,31),(1167,32),(1167,38),(1168,2),(1168,3),(1168,4),(1168,5),(1168,6),(1168,11),(1168,15),(1168,16),(1168,25),(1168,26),(1168,31),(1168,32),(1168,38),(1169,2),(1169,3),(1169,4),(1169,5),(1169,6),(1169,11),(1169,15),(1169,16),(1169,25),(1169,26),(1169,31),(1169,32),(1169,38),(1170,11),(1170,38),(1171,11),(1171,38),(1172,11),(1172,38),(1173,11),(1173,38),(1174,11),(1174,38),(1175,2),(1175,3),(1175,4),(1175,5),(1175,6),(1175,11),(1175,15),(1175,16),(1175,25),(1175,26),(1175,31),(1175,32),(1175,38),(1176,2),(1176,3),(1176,4),(1176,5),(1176,6),(1176,11),(1176,15),(1176,16),(1176,25),(1176,26),(1176,31),(1176,32),(1176,38),(1177,2),(1177,3),(1177,4),(1177,5),(1177,6),(1177,7),(1177,8),(1177,9),(1177,10),(1177,11),(1177,12),(1177,13),(1177,15),(1177,16),(1177,20),(1177,25),(1177,26),(1177,31),(1177,32),(1177,41),(1183,2),(1183,3),(1183,4),(1183,5),(1183,6),(1183,7),(1183,8),(1183,9),(1183,10),(1183,11),(1183,12),(1183,13),(1183,15),(1183,16),(1183,20),(1183,25),(1183,26),(1183,31),(1183,32),(1183,41),(1184,2),(1184,3),(1184,4),(1184,5),(1184,6),(1184,7),(1184,8),(1184,9),(1184,10),(1184,11),(1184,12),(1184,13),(1184,15),(1184,16),(1184,20),(1184,25),(1184,26),(1184,31),(1184,32),(1184,41),(1185,2),(1185,3),(1185,4),(1185,5),(1185,6),(1185,11),(1185,25),(1185,26),(1186,2),(1186,3),(1186,4),(1186,11),(1186,25),(1186,26),(1187,2),(1187,3),(1187,4),(1187,11),(1187,25),(1187,26),(1193,2),(1193,3),(1193,4),(1193,5),(1193,6),(1193,7),(1193,11),(1193,25),(1193,26),(1193,31),(1193,32),(1194,2),(1194,3),(1194,4),(1194,11),(1194,25),(1195,2),(1195,3),(1195,4),(1195,6),(1195,11),(1195,25),(1195,26),(1198,32),(1199,2),(1199,3),(1199,4),(1199,25),(1199,26),(1199,31),(1200,2),(1200,3),(1200,4),(1200,25),(1201,2),(1201,3),(1201,4),(1201,25),(1202,2),(1202,3),(1202,4),(1202,25),(1203,2),(1203,3),(1203,4),(1203,25),(1204,2),(1204,3),(1204,4),(1204,11),(1204,25),(1204,26),(1206,11),(1212,2),(1212,3),(1212,4),(1212,5),(1212,6),(1212,7),(1212,11),(1212,25),(1212,26),(1214,11),(1214,26),(1216,2),(1216,3),(1216,4),(1216,25),(1216,26),(1217,26),(1223,2),(1223,3),(1223,4),(1223,5),(1223,6),(1223,11),(1223,25),(1223,26),(1223,30),(1223,31);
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
INSERT INTO `permissions` (`id`, `name`) VALUES (59,'administrasi.agenda_surat.edit'),(64,'administrasi.agenda_surat.ekspor'),(60,'administrasi.agenda_surat.hapus'),(63,'administrasi.agenda_surat.laporan'),(57,'administrasi.agenda_surat.lihat'),(62,'administrasi.agenda_surat.setujui'),(58,'administrasi.agenda_surat.tambah'),(61,'administrasi.agenda_surat.verifikasi'),(115,'administrasi.aset_desa.edit'),(120,'administrasi.aset_desa.ekspor'),(116,'administrasi.aset_desa.hapus'),(119,'administrasi.aset_desa.laporan'),(113,'administrasi.aset_desa.lihat'),(118,'administrasi.aset_desa.setujui'),(114,'administrasi.aset_desa.tambah'),(117,'administrasi.aset_desa.verifikasi'),(67,'administrasi.disposisi_surat.edit'),(72,'administrasi.disposisi_surat.ekspor'),(68,'administrasi.disposisi_surat.hapus'),(71,'administrasi.disposisi_surat.laporan'),(65,'administrasi.disposisi_surat.lihat'),(70,'administrasi.disposisi_surat.setujui'),(66,'administrasi.disposisi_surat.tambah'),(69,'administrasi.disposisi_surat.verifikasi'),(43,'administrasi.jenis_surat.edit'),(48,'administrasi.jenis_surat.ekspor'),(44,'administrasi.jenis_surat.hapus'),(47,'administrasi.jenis_surat.laporan'),(41,'administrasi.jenis_surat.lihat'),(46,'administrasi.jenis_surat.setujui'),(42,'administrasi.jenis_surat.tambah'),(45,'administrasi.jenis_surat.verifikasi'),(139,'administrasi.kader_desa.edit'),(144,'administrasi.kader_desa.ekspor'),(140,'administrasi.kader_desa.hapus'),(143,'administrasi.kader_desa.laporan'),(137,'administrasi.kader_desa.lihat'),(142,'administrasi.kader_desa.setujui'),(138,'administrasi.kader_desa.tambah'),(141,'administrasi.kader_desa.verifikasi'),(131,'administrasi.kas_desa.edit'),(136,'administrasi.kas_desa.ekspor'),(132,'administrasi.kas_desa.hapus'),(135,'administrasi.kas_desa.laporan'),(129,'administrasi.kas_desa.lihat'),(134,'administrasi.kas_desa.setujui'),(130,'administrasi.kas_desa.tambah'),(133,'administrasi.kas_desa.verifikasi'),(83,'administrasi.notulen.edit'),(88,'administrasi.notulen.ekspor'),(84,'administrasi.notulen.hapus'),(87,'administrasi.notulen.laporan'),(81,'administrasi.notulen.lihat'),(86,'administrasi.notulen.setujui'),(82,'administrasi.notulen.tambah'),(85,'administrasi.notulen.verifikasi'),(91,'administrasi.pejabat_desa.edit'),(96,'administrasi.pejabat_desa.ekspor'),(92,'administrasi.pejabat_desa.hapus'),(95,'administrasi.pejabat_desa.laporan'),(89,'administrasi.pejabat_desa.lihat'),(94,'administrasi.pejabat_desa.setujui'),(90,'administrasi.pejabat_desa.tambah'),(93,'administrasi.pejabat_desa.verifikasi'),(75,'administrasi.produk_hukum.edit'),(80,'administrasi.produk_hukum.ekspor'),(76,'administrasi.produk_hukum.hapus'),(79,'administrasi.produk_hukum.laporan'),(73,'administrasi.produk_hukum.lihat'),(78,'administrasi.produk_hukum.setujui'),(74,'administrasi.produk_hukum.tambah'),(77,'administrasi.produk_hukum.verifikasi'),(99,'administrasi.riwayat_jabatan.edit'),(104,'administrasi.riwayat_jabatan.ekspor'),(100,'administrasi.riwayat_jabatan.hapus'),(103,'administrasi.riwayat_jabatan.laporan'),(97,'administrasi.riwayat_jabatan.lihat'),(102,'administrasi.riwayat_jabatan.setujui'),(98,'administrasi.riwayat_jabatan.tambah'),(101,'administrasi.riwayat_jabatan.verifikasi'),(51,'administrasi.surat_desa.edit'),(56,'administrasi.surat_desa.ekspor'),(52,'administrasi.surat_desa.hapus'),(55,'administrasi.surat_desa.laporan'),(49,'administrasi.surat_desa.lihat'),(54,'administrasi.surat_desa.setujui'),(50,'administrasi.surat_desa.tambah'),(53,'administrasi.surat_desa.verifikasi'),(123,'administrasi.tanah_desa.edit'),(128,'administrasi.tanah_desa.ekspor'),(124,'administrasi.tanah_desa.hapus'),(127,'administrasi.tanah_desa.laporan'),(121,'administrasi.tanah_desa.lihat'),(126,'administrasi.tanah_desa.setujui'),(122,'administrasi.tanah_desa.tambah'),(125,'administrasi.tanah_desa.verifikasi'),(147,'administrasi.usulan_penduduk.edit'),(152,'administrasi.usulan_penduduk.ekspor'),(148,'administrasi.usulan_penduduk.hapus'),(151,'administrasi.usulan_penduduk.laporan'),(145,'administrasi.usulan_penduduk.lihat'),(150,'administrasi.usulan_penduduk.setujui'),(146,'administrasi.usulan_penduduk.tambah'),(149,'administrasi.usulan_penduduk.verifikasi'),(107,'administrasi.wilayah_desa.edit'),(112,'administrasi.wilayah_desa.ekspor'),(108,'administrasi.wilayah_desa.hapus'),(111,'administrasi.wilayah_desa.laporan'),(105,'administrasi.wilayah_desa.lihat'),(110,'administrasi.wilayah_desa.setujui'),(106,'administrasi.wilayah_desa.tambah'),(109,'administrasi.wilayah_desa.verifikasi'),(1179,'ai.hasil_ai.edit'),(1184,'ai.hasil_ai.ekspor'),(1180,'ai.hasil_ai.hapus'),(1183,'ai.hasil_ai.laporan'),(1177,'ai.hasil_ai.lihat'),(1182,'ai.hasil_ai.setujui'),(1178,'ai.hasil_ai.tambah'),(1181,'ai.hasil_ai.verifikasi'),(635,'bumdes.akun.edit'),(640,'bumdes.akun.ekspor'),(636,'bumdes.akun.hapus'),(639,'bumdes.akun.laporan'),(633,'bumdes.akun.lihat'),(638,'bumdes.akun.setujui'),(634,'bumdes.akun.tambah'),(637,'bumdes.akun.verifikasi'),(659,'bumdes.aset_bumdes.edit'),(664,'bumdes.aset_bumdes.ekspor'),(660,'bumdes.aset_bumdes.hapus'),(663,'bumdes.aset_bumdes.laporan'),(657,'bumdes.aset_bumdes.lihat'),(662,'bumdes.aset_bumdes.setujui'),(658,'bumdes.aset_bumdes.tambah'),(661,'bumdes.aset_bumdes.verifikasi'),(571,'bumdes.bumdes.edit'),(576,'bumdes.bumdes.ekspor'),(572,'bumdes.bumdes.hapus'),(575,'bumdes.bumdes.laporan'),(569,'bumdes.bumdes.lihat'),(574,'bumdes.bumdes.setujui'),(570,'bumdes.bumdes.tambah'),(573,'bumdes.bumdes.verifikasi'),(643,'bumdes.jurnal.edit'),(648,'bumdes.jurnal.ekspor'),(644,'bumdes.jurnal.hapus'),(647,'bumdes.jurnal.laporan'),(641,'bumdes.jurnal.lihat'),(646,'bumdes.jurnal.setujui'),(642,'bumdes.jurnal.tambah'),(645,'bumdes.jurnal.verifikasi'),(595,'bumdes.kategori_produk.edit'),(600,'bumdes.kategori_produk.ekspor'),(596,'bumdes.kategori_produk.hapus'),(599,'bumdes.kategori_produk.laporan'),(593,'bumdes.kategori_produk.lihat'),(598,'bumdes.kategori_produk.setujui'),(594,'bumdes.kategori_produk.tambah'),(597,'bumdes.kategori_produk.verifikasi'),(611,'bumdes.mitra_bumdes.edit'),(616,'bumdes.mitra_bumdes.ekspor'),(612,'bumdes.mitra_bumdes.hapus'),(615,'bumdes.mitra_bumdes.laporan'),(609,'bumdes.mitra_bumdes.lihat'),(614,'bumdes.mitra_bumdes.setujui'),(610,'bumdes.mitra_bumdes.tambah'),(613,'bumdes.mitra_bumdes.verifikasi'),(627,'bumdes.mutasi_produk.edit'),(632,'bumdes.mutasi_produk.ekspor'),(628,'bumdes.mutasi_produk.hapus'),(631,'bumdes.mutasi_produk.laporan'),(625,'bumdes.mutasi_produk.lihat'),(630,'bumdes.mutasi_produk.setujui'),(626,'bumdes.mutasi_produk.tambah'),(629,'bumdes.mutasi_produk.verifikasi'),(619,'bumdes.pembelian.edit'),(624,'bumdes.pembelian.ekspor'),(620,'bumdes.pembelian.hapus'),(623,'bumdes.pembelian.laporan'),(617,'bumdes.pembelian.lihat'),(622,'bumdes.pembelian.setujui'),(618,'bumdes.pembelian.tambah'),(621,'bumdes.pembelian.verifikasi'),(667,'bumdes.pemeliharaan_aset.edit'),(672,'bumdes.pemeliharaan_aset.ekspor'),(668,'bumdes.pemeliharaan_aset.hapus'),(671,'bumdes.pemeliharaan_aset.laporan'),(665,'bumdes.pemeliharaan_aset.lihat'),(670,'bumdes.pemeliharaan_aset.setujui'),(666,'bumdes.pemeliharaan_aset.tambah'),(669,'bumdes.pemeliharaan_aset.verifikasi'),(587,'bumdes.pengurus_bumdes.edit'),(592,'bumdes.pengurus_bumdes.ekspor'),(588,'bumdes.pengurus_bumdes.hapus'),(591,'bumdes.pengurus_bumdes.laporan'),(585,'bumdes.pengurus_bumdes.lihat'),(590,'bumdes.pengurus_bumdes.setujui'),(586,'bumdes.pengurus_bumdes.tambah'),(589,'bumdes.pengurus_bumdes.verifikasi'),(675,'bumdes.pesanan.edit'),(680,'bumdes.pesanan.ekspor'),(676,'bumdes.pesanan.hapus'),(679,'bumdes.pesanan.laporan'),(673,'bumdes.pesanan.lihat'),(678,'bumdes.pesanan.setujui'),(674,'bumdes.pesanan.tambah'),(677,'bumdes.pesanan.verifikasi'),(603,'bumdes.produk.edit'),(608,'bumdes.produk.ekspor'),(604,'bumdes.produk.hapus'),(607,'bumdes.produk.laporan'),(601,'bumdes.produk.lihat'),(606,'bumdes.produk.setujui'),(602,'bumdes.produk.tambah'),(605,'bumdes.produk.verifikasi'),(579,'bumdes.unit_usaha.edit'),(584,'bumdes.unit_usaha.ekspor'),(580,'bumdes.unit_usaha.hapus'),(583,'bumdes.unit_usaha.laporan'),(577,'bumdes.unit_usaha.lihat'),(582,'bumdes.unit_usaha.setujui'),(578,'bumdes.unit_usaha.tambah'),(581,'bumdes.unit_usaha.verifikasi'),(651,'bumdes.utang_piutang.edit'),(656,'bumdes.utang_piutang.ekspor'),(652,'bumdes.utang_piutang.hapus'),(655,'bumdes.utang_piutang.laporan'),(649,'bumdes.utang_piutang.lihat'),(654,'bumdes.utang_piutang.setujui'),(650,'bumdes.utang_piutang.tambah'),(653,'bumdes.utang_piutang.verifikasi'),(1091,'complaints.kategori_pengaduan.edit'),(1096,'complaints.kategori_pengaduan.ekspor'),(1092,'complaints.kategori_pengaduan.hapus'),(1095,'complaints.kategori_pengaduan.laporan'),(1089,'complaints.kategori_pengaduan.lihat'),(1094,'complaints.kategori_pengaduan.setujui'),(1090,'complaints.kategori_pengaduan.tambah'),(1093,'complaints.kategori_pengaduan.verifikasi'),(1099,'complaints.pengaduan.edit'),(1104,'complaints.pengaduan.ekspor'),(1100,'complaints.pengaduan.hapus'),(1103,'complaints.pengaduan.laporan'),(1097,'complaints.pengaduan.lihat'),(1102,'complaints.pengaduan.setujui'),(1098,'complaints.pengaduan.tambah'),(1101,'complaints.pengaduan.verifikasi'),(811,'education.jadwal_makan.edit'),(816,'education.jadwal_makan.ekspor'),(812,'education.jadwal_makan.hapus'),(815,'education.jadwal_makan.laporan'),(809,'education.jadwal_makan.lihat'),(814,'education.jadwal_makan.setujui'),(810,'education.jadwal_makan.tambah'),(813,'education.jadwal_makan.verifikasi'),(803,'education.kelas_agregat.edit'),(808,'education.kelas_agregat.ekspor'),(804,'education.kelas_agregat.hapus'),(807,'education.kelas_agregat.laporan'),(801,'education.kelas_agregat.lihat'),(806,'education.kelas_agregat.setujui'),(802,'education.kelas_agregat.tambah'),(805,'education.kelas_agregat.verifikasi'),(795,'education.sekolah.edit'),(800,'education.sekolah.ekspor'),(796,'education.sekolah.hapus'),(799,'education.sekolah.laporan'),(793,'education.sekolah.lihat'),(798,'education.sekolah.setujui'),(794,'education.sekolah.tambah'),(797,'education.sekolah.verifikasi'),(491,'farming.cuaca.edit'),(496,'farming.cuaca.ekspor'),(492,'farming.cuaca.hapus'),(495,'farming.cuaca.laporan'),(489,'farming.cuaca.lihat'),(494,'farming.cuaca.setujui'),(490,'farming.cuaca.tambah'),(493,'farming.cuaca.verifikasi'),(483,'farming.hama.edit'),(488,'farming.hama.ekspor'),(484,'farming.hama.hapus'),(487,'farming.hama.laporan'),(481,'farming.hama.lihat'),(486,'farming.hama.setujui'),(482,'farming.hama.tambah'),(485,'farming.hama.verifikasi'),(435,'farming.kelompok_tani.edit'),(440,'farming.kelompok_tani.ekspor'),(436,'farming.kelompok_tani.hapus'),(439,'farming.kelompok_tani.laporan'),(433,'farming.kelompok_tani.lihat'),(438,'farming.kelompok_tani.setujui'),(434,'farming.kelompok_tani.tambah'),(437,'farming.kelompok_tani.verifikasi'),(451,'farming.lahan.edit'),(456,'farming.lahan.ekspor'),(452,'farming.lahan.hapus'),(455,'farming.lahan.laporan'),(449,'farming.lahan.lihat'),(454,'farming.lahan.setujui'),(450,'farming.lahan.tambah'),(453,'farming.lahan.verifikasi'),(467,'farming.panen.edit'),(472,'farming.panen.ekspor'),(468,'farming.panen.hapus'),(471,'farming.panen.laporan'),(465,'farming.panen.lihat'),(470,'farming.panen.setujui'),(466,'farming.panen.tambah'),(469,'farming.panen.verifikasi'),(443,'farming.petani.edit'),(448,'farming.petani.ekspor'),(444,'farming.petani.hapus'),(447,'farming.petani.laporan'),(441,'farming.petani.lihat'),(446,'farming.petani.setujui'),(442,'farming.petani.tambah'),(445,'farming.petani.verifikasi'),(475,'farming.saprodi.edit'),(480,'farming.saprodi.ekspor'),(476,'farming.saprodi.hapus'),(479,'farming.saprodi.laporan'),(473,'farming.saprodi.lihat'),(478,'farming.saprodi.setujui'),(474,'farming.saprodi.tambah'),(477,'farming.saprodi.verifikasi'),(459,'farming.tanam.edit'),(464,'farming.tanam.ekspor'),(460,'farming.tanam.hapus'),(463,'farming.tanam.laporan'),(457,'farming.tanam.lihat'),(462,'farming.tanam.setujui'),(458,'farming.tanam.tambah'),(461,'farming.tanam.verifikasi'),(515,'food-security.distribusi_pangan.edit'),(520,'food-security.distribusi_pangan.ekspor'),(516,'food-security.distribusi_pangan.hapus'),(519,'food-security.distribusi_pangan.laporan'),(513,'food-security.distribusi_pangan.lihat'),(518,'food-security.distribusi_pangan.setujui'),(514,'food-security.distribusi_pangan.tambah'),(517,'food-security.distribusi_pangan.verifikasi'),(507,'food-security.harga_pangan.edit'),(512,'food-security.harga_pangan.ekspor'),(508,'food-security.harga_pangan.hapus'),(511,'food-security.harga_pangan.laporan'),(505,'food-security.harga_pangan.lihat'),(510,'food-security.harga_pangan.setujui'),(506,'food-security.harga_pangan.tambah'),(509,'food-security.harga_pangan.verifikasi'),(499,'food-security.kebutuhan_pangan.edit'),(504,'food-security.kebutuhan_pangan.ekspor'),(500,'food-security.kebutuhan_pangan.hapus'),(503,'food-security.kebutuhan_pangan.laporan'),(497,'food-security.kebutuhan_pangan.lihat'),(502,'food-security.kebutuhan_pangan.setujui'),(498,'food-security.kebutuhan_pangan.tambah'),(501,'food-security.kebutuhan_pangan.verifikasi'),(523,'food-security.konsumsi_pangan.edit'),(528,'food-security.konsumsi_pangan.ekspor'),(524,'food-security.konsumsi_pangan.hapus'),(527,'food-security.konsumsi_pangan.laporan'),(521,'food-security.konsumsi_pangan.lihat'),(526,'food-security.konsumsi_pangan.setujui'),(522,'food-security.konsumsi_pangan.tambah'),(525,'food-security.konsumsi_pangan.verifikasi'),(547,'food-storage.batas_stok.edit'),(552,'food-storage.batas_stok.ekspor'),(548,'food-storage.batas_stok.hapus'),(551,'food-storage.batas_stok.laporan'),(545,'food-storage.batas_stok.lihat'),(550,'food-storage.batas_stok.setujui'),(546,'food-storage.batas_stok.tambah'),(549,'food-storage.batas_stok.verifikasi'),(555,'food-storage.batch_stok.edit'),(560,'food-storage.batch_stok.ekspor'),(556,'food-storage.batch_stok.hapus'),(559,'food-storage.batch_stok.laporan'),(553,'food-storage.batch_stok.lihat'),(558,'food-storage.batch_stok.setujui'),(554,'food-storage.batch_stok.tambah'),(557,'food-storage.batch_stok.verifikasi'),(531,'food-storage.gudang.edit'),(536,'food-storage.gudang.ekspor'),(532,'food-storage.gudang.hapus'),(535,'food-storage.gudang.laporan'),(529,'food-storage.gudang.lihat'),(534,'food-storage.gudang.setujui'),(530,'food-storage.gudang.tambah'),(533,'food-storage.gudang.verifikasi'),(539,'food-storage.mitra_lumbung.edit'),(544,'food-storage.mitra_lumbung.ekspor'),(540,'food-storage.mitra_lumbung.hapus'),(543,'food-storage.mitra_lumbung.laporan'),(537,'food-storage.mitra_lumbung.lihat'),(542,'food-storage.mitra_lumbung.setujui'),(538,'food-storage.mitra_lumbung.tambah'),(541,'food-storage.mitra_lumbung.verifikasi'),(563,'food-storage.mutasi_stok.edit'),(568,'food-storage.mutasi_stok.ekspor'),(564,'food-storage.mutasi_stok.hapus'),(567,'food-storage.mutasi_stok.laporan'),(561,'food-storage.mutasi_stok.lihat'),(566,'food-storage.mutasi_stok.setujui'),(562,'food-storage.mutasi_stok.tambah'),(565,'food-storage.mutasi_stok.verifikasi'),(995,'gis.objek_peta.edit'),(1000,'gis.objek_peta.ekspor'),(996,'gis.objek_peta.hapus'),(999,'gis.objek_peta.laporan'),(993,'gis.objek_peta.lihat'),(998,'gis.objek_peta.setujui'),(994,'gis.objek_peta.tambah'),(997,'gis.objek_peta.verifikasi'),(403,'governance.agenda.edit'),(408,'governance.agenda.ekspor'),(404,'governance.agenda.hapus'),(407,'governance.agenda.laporan'),(401,'governance.agenda.lihat'),(406,'governance.agenda.setujui'),(402,'governance.agenda.tambah'),(405,'governance.agenda.verifikasi'),(395,'governance.anggaran.edit'),(400,'governance.anggaran.ekspor'),(396,'governance.anggaran.hapus'),(399,'governance.anggaran.laporan'),(393,'governance.anggaran.lihat'),(398,'governance.anggaran.setujui'),(394,'governance.anggaran.tambah'),(397,'governance.anggaran.verifikasi'),(339,'governance.aparatur.edit'),(344,'governance.aparatur.ekspor'),(340,'governance.aparatur.hapus'),(343,'governance.aparatur.laporan'),(337,'governance.aparatur.lihat'),(342,'governance.aparatur.setujui'),(338,'governance.aparatur.tambah'),(341,'governance.aparatur.verifikasi'),(411,'governance.berita.edit'),(416,'governance.berita.ekspor'),(412,'governance.berita.hapus'),(415,'governance.berita.laporan'),(409,'governance.berita.lihat'),(414,'governance.berita.setujui'),(410,'governance.berita.tambah'),(413,'governance.berita.verifikasi'),(427,'governance.dokumen_publik.edit'),(432,'governance.dokumen_publik.ekspor'),(428,'governance.dokumen_publik.hapus'),(431,'governance.dokumen_publik.laporan'),(425,'governance.dokumen_publik.lihat'),(430,'governance.dokumen_publik.setujui'),(426,'governance.dokumen_publik.tambah'),(429,'governance.dokumen_publik.verifikasi'),(419,'governance.galeri.edit'),(424,'governance.galeri.ekspor'),(420,'governance.galeri.hapus'),(423,'governance.galeri.laporan'),(417,'governance.galeri.lihat'),(422,'governance.galeri.setujui'),(418,'governance.galeri.tambah'),(421,'governance.galeri.verifikasi'),(387,'governance.inventaris.edit'),(392,'governance.inventaris.ekspor'),(388,'governance.inventaris.hapus'),(391,'governance.inventaris.laporan'),(385,'governance.inventaris.lihat'),(390,'governance.inventaris.setujui'),(386,'governance.inventaris.tambah'),(389,'governance.inventaris.verifikasi'),(355,'governance.layanan_surat.edit'),(360,'governance.layanan_surat.ekspor'),(356,'governance.layanan_surat.hapus'),(359,'governance.layanan_surat.laporan'),(353,'governance.layanan_surat.lihat'),(358,'governance.layanan_surat.setujui'),(354,'governance.layanan_surat.tambah'),(357,'governance.layanan_surat.verifikasi'),(363,'governance.permohonan_surat.edit'),(368,'governance.permohonan_surat.ekspor'),(364,'governance.permohonan_surat.hapus'),(367,'governance.permohonan_surat.laporan'),(361,'governance.permohonan_surat.lihat'),(366,'governance.permohonan_surat.setujui'),(362,'governance.permohonan_surat.tambah'),(365,'governance.permohonan_surat.verifikasi'),(347,'governance.statistik_penduduk.edit'),(352,'governance.statistik_penduduk.ekspor'),(348,'governance.statistik_penduduk.hapus'),(351,'governance.statistik_penduduk.laporan'),(345,'governance.statistik_penduduk.lihat'),(350,'governance.statistik_penduduk.setujui'),(346,'governance.statistik_penduduk.tambah'),(349,'governance.statistik_penduduk.verifikasi'),(379,'governance.surat_keluar.edit'),(384,'governance.surat_keluar.ekspor'),(380,'governance.surat_keluar.hapus'),(383,'governance.surat_keluar.laporan'),(377,'governance.surat_keluar.lihat'),(382,'governance.surat_keluar.setujui'),(378,'governance.surat_keluar.tambah'),(381,'governance.surat_keluar.verifikasi'),(371,'governance.surat_masuk.edit'),(376,'governance.surat_masuk.ekspor'),(372,'governance.surat_masuk.hapus'),(375,'governance.surat_masuk.laporan'),(369,'governance.surat_masuk.lihat'),(374,'governance.surat_masuk.setujui'),(370,'governance.surat_masuk.tambah'),(373,'governance.surat_masuk.verifikasi'),(755,'health.fasilitas_kesehatan.edit'),(760,'health.fasilitas_kesehatan.ekspor'),(756,'health.fasilitas_kesehatan.hapus'),(759,'health.fasilitas_kesehatan.laporan'),(753,'health.fasilitas_kesehatan.lihat'),(758,'health.fasilitas_kesehatan.setujui'),(754,'health.fasilitas_kesehatan.tambah'),(757,'health.fasilitas_kesehatan.verifikasi'),(763,'health.ibu.edit'),(768,'health.ibu.ekspor'),(764,'health.ibu.hapus'),(767,'health.ibu.laporan'),(761,'health.ibu.lihat'),(766,'health.ibu.setujui'),(762,'health.ibu.tambah'),(765,'health.ibu.verifikasi'),(787,'health.intervensi.edit'),(792,'health.intervensi.ekspor'),(788,'health.intervensi.hapus'),(791,'health.intervensi.laporan'),(785,'health.intervensi.lihat'),(790,'health.intervensi.setujui'),(786,'health.intervensi.tambah'),(789,'health.intervensi.verifikasi'),(771,'health.pemeriksaan_ibu.edit'),(776,'health.pemeriksaan_ibu.ekspor'),(772,'health.pemeriksaan_ibu.hapus'),(775,'health.pemeriksaan_ibu.laporan'),(769,'health.pemeriksaan_ibu.lihat'),(774,'health.pemeriksaan_ibu.setujui'),(770,'health.pemeriksaan_ibu.tambah'),(773,'health.pemeriksaan_ibu.verifikasi'),(779,'health.rujukan.edit'),(784,'health.rujukan.ekspor'),(780,'health.rujukan.hapus'),(783,'health.rujukan.laporan'),(777,'health.rujukan.lihat'),(782,'health.rujukan.setujui'),(778,'health.rujukan.tambah'),(781,'health.rujukan.verifikasi'),(203,'hukum.hubungan_regulasi.edit'),(208,'hukum.hubungan_regulasi.ekspor'),(204,'hukum.hubungan_regulasi.hapus'),(207,'hukum.hubungan_regulasi.laporan'),(201,'hukum.hubungan_regulasi.lihat'),(206,'hukum.hubungan_regulasi.setujui'),(202,'hukum.hubungan_regulasi.tambah'),(205,'hukum.hubungan_regulasi.verifikasi'),(211,'hukum.naskah_hukum.edit'),(216,'hukum.naskah_hukum.ekspor'),(212,'hukum.naskah_hukum.hapus'),(215,'hukum.naskah_hukum.laporan'),(209,'hukum.naskah_hukum.lihat'),(214,'hukum.naskah_hukum.setujui'),(210,'hukum.naskah_hukum.tambah'),(213,'hukum.naskah_hukum.verifikasi'),(195,'hukum.regulasi.edit'),(200,'hukum.regulasi.ekspor'),(196,'hukum.regulasi.hapus'),(199,'hukum.regulasi.laporan'),(193,'hukum.regulasi.lihat'),(198,'hukum.regulasi.setujui'),(194,'hukum.regulasi.tambah'),(197,'hukum.regulasi.verifikasi'),(291,'indeks.village_index_assessments.edit'),(296,'indeks.village_index_assessments.ekspor'),(292,'indeks.village_index_assessments.hapus'),(295,'indeks.village_index_assessments.laporan'),(289,'indeks.village_index_assessments.lihat'),(294,'indeks.village_index_assessments.setujui'),(290,'indeks.village_index_assessments.tambah'),(293,'indeks.village_index_assessments.verifikasi'),(275,'indeks.village_index_dimensions.edit'),(280,'indeks.village_index_dimensions.ekspor'),(276,'indeks.village_index_dimensions.hapus'),(279,'indeks.village_index_dimensions.laporan'),(273,'indeks.village_index_dimensions.lihat'),(278,'indeks.village_index_dimensions.setujui'),(274,'indeks.village_index_dimensions.tambah'),(277,'indeks.village_index_dimensions.verifikasi'),(283,'indeks.village_index_indicators.edit'),(288,'indeks.village_index_indicators.ekspor'),(284,'indeks.village_index_indicators.hapus'),(287,'indeks.village_index_indicators.laporan'),(281,'indeks.village_index_indicators.lihat'),(286,'indeks.village_index_indicators.setujui'),(282,'indeks.village_index_indicators.tambah'),(285,'indeks.village_index_indicators.verifikasi'),(259,'indeks.village_index_types.edit'),(264,'indeks.village_index_types.ekspor'),(260,'indeks.village_index_types.hapus'),(263,'indeks.village_index_types.laporan'),(257,'indeks.village_index_types.lihat'),(262,'indeks.village_index_types.setujui'),(258,'indeks.village_index_types.tambah'),(261,'indeks.village_index_types.verifikasi'),(267,'indeks.village_index_versions.edit'),(272,'indeks.village_index_versions.ekspor'),(268,'indeks.village_index_versions.hapus'),(271,'indeks.village_index_versions.laporan'),(265,'indeks.village_index_versions.lihat'),(270,'indeks.village_index_versions.setujui'),(266,'indeks.village_index_versions.tambah'),(269,'indeks.village_index_versions.verifikasi'),(1083,'infrastructure.pengawasan_proyek.edit'),(1088,'infrastructure.pengawasan_proyek.ekspor'),(1084,'infrastructure.pengawasan_proyek.hapus'),(1087,'infrastructure.pengawasan_proyek.laporan'),(1081,'infrastructure.pengawasan_proyek.lihat'),(1086,'infrastructure.pengawasan_proyek.setujui'),(1082,'infrastructure.pengawasan_proyek.tambah'),(1085,'infrastructure.pengawasan_proyek.verifikasi'),(1075,'infrastructure.progres_proyek.edit'),(1080,'infrastructure.progres_proyek.ekspor'),(1076,'infrastructure.progres_proyek.hapus'),(1079,'infrastructure.progres_proyek.laporan'),(1073,'infrastructure.progres_proyek.lihat'),(1078,'infrastructure.progres_proyek.setujui'),(1074,'infrastructure.progres_proyek.tambah'),(1077,'infrastructure.progres_proyek.verifikasi'),(1067,'infrastructure.proyek.edit'),(1072,'infrastructure.proyek.ekspor'),(1068,'infrastructure.proyek.hapus'),(1071,'infrastructure.proyek.laporan'),(1065,'infrastructure.proyek.lihat'),(1070,'infrastructure.proyek.setujui'),(1066,'infrastructure.proyek.tambah'),(1069,'infrastructure.proyek.verifikasi'),(1059,'integrasi.api_data_conflicts.edit'),(1064,'integrasi.api_data_conflicts.ekspor'),(1060,'integrasi.api_data_conflicts.hapus'),(1063,'integrasi.api_data_conflicts.laporan'),(1057,'integrasi.api_data_conflicts.lihat'),(1062,'integrasi.api_data_conflicts.setujui'),(1058,'integrasi.api_data_conflicts.tambah'),(1061,'integrasi.api_data_conflicts.verifikasi'),(1027,'integrasi.api_data_mappings.edit'),(1032,'integrasi.api_data_mappings.ekspor'),(1028,'integrasi.api_data_mappings.hapus'),(1031,'integrasi.api_data_mappings.laporan'),(1025,'integrasi.api_data_mappings.lihat'),(1030,'integrasi.api_data_mappings.setujui'),(1026,'integrasi.api_data_mappings.tambah'),(1029,'integrasi.api_data_mappings.verifikasi'),(1019,'integrasi.api_endpoints.edit'),(1024,'integrasi.api_endpoints.ekspor'),(1020,'integrasi.api_endpoints.hapus'),(1023,'integrasi.api_endpoints.laporan'),(1017,'integrasi.api_endpoints.lihat'),(1022,'integrasi.api_endpoints.setujui'),(1018,'integrasi.api_endpoints.tambah'),(1021,'integrasi.api_endpoints.verifikasi'),(1051,'integrasi.api_import_batches.edit'),(1056,'integrasi.api_import_batches.ekspor'),(1052,'integrasi.api_import_batches.hapus'),(1055,'integrasi.api_import_batches.laporan'),(1049,'integrasi.api_import_batches.lihat'),(1054,'integrasi.api_import_batches.setujui'),(1050,'integrasi.api_import_batches.tambah'),(1053,'integrasi.api_import_batches.verifikasi'),(1011,'integrasi.api_providers.edit'),(1016,'integrasi.api_providers.ekspor'),(1012,'integrasi.api_providers.hapus'),(1015,'integrasi.api_providers.laporan'),(1009,'integrasi.api_providers.lihat'),(1014,'integrasi.api_providers.setujui'),(1010,'integrasi.api_providers.tambah'),(1013,'integrasi.api_providers.verifikasi'),(1035,'integrasi.api_sync_jobs.edit'),(1040,'integrasi.api_sync_jobs.ekspor'),(1036,'integrasi.api_sync_jobs.hapus'),(1039,'integrasi.api_sync_jobs.laporan'),(1033,'integrasi.api_sync_jobs.lihat'),(1038,'integrasi.api_sync_jobs.setujui'),(1034,'integrasi.api_sync_jobs.tambah'),(1037,'integrasi.api_sync_jobs.verifikasi'),(1043,'integrasi.api_sync_logs.edit'),(1048,'integrasi.api_sync_logs.ekspor'),(1044,'integrasi.api_sync_logs.hapus'),(1047,'integrasi.api_sync_logs.laporan'),(1041,'integrasi.api_sync_logs.lihat'),(1046,'integrasi.api_sync_logs.setujui'),(1042,'integrasi.api_sync_logs.tambah'),(1045,'integrasi.api_sync_logs.verifikasi'),(1003,'integrasi.data_source_references.edit'),(1008,'integrasi.data_source_references.ekspor'),(1004,'integrasi.data_source_references.hapus'),(1007,'integrasi.data_source_references.laporan'),(1001,'integrasi.data_source_references.lihat'),(1006,'integrasi.data_source_references.setujui'),(1002,'integrasi.data_source_references.tambah'),(1005,'integrasi.data_source_references.verifikasi'),(1147,'iot.ambang_sensor.edit'),(1152,'iot.ambang_sensor.ekspor'),(1148,'iot.ambang_sensor.hapus'),(1151,'iot.ambang_sensor.laporan'),(1145,'iot.ambang_sensor.lihat'),(1150,'iot.ambang_sensor.setujui'),(1146,'iot.ambang_sensor.tambah'),(1149,'iot.ambang_sensor.verifikasi'),(1163,'iot.data_sensor.edit'),(1168,'iot.data_sensor.ekspor'),(1164,'iot.data_sensor.hapus'),(1167,'iot.data_sensor.laporan'),(1161,'iot.data_sensor.lihat'),(1166,'iot.data_sensor.setujui'),(1162,'iot.data_sensor.tambah'),(1165,'iot.data_sensor.verifikasi'),(1155,'iot.pemeliharaan_perangkat.edit'),(1160,'iot.pemeliharaan_perangkat.ekspor'),(1156,'iot.pemeliharaan_perangkat.hapus'),(1159,'iot.pemeliharaan_perangkat.laporan'),(1153,'iot.pemeliharaan_perangkat.lihat'),(1158,'iot.pemeliharaan_perangkat.setujui'),(1154,'iot.pemeliharaan_perangkat.tambah'),(1157,'iot.pemeliharaan_perangkat.verifikasi'),(1139,'iot.perangkat.edit'),(1144,'iot.perangkat.ekspor'),(1140,'iot.perangkat.hapus'),(1143,'iot.perangkat.laporan'),(1137,'iot.perangkat.lihat'),(1142,'iot.perangkat.setujui'),(1138,'iot.perangkat.tambah'),(1141,'iot.perangkat.verifikasi'),(1171,'iot.sensor_harian.edit'),(1176,'iot.sensor_harian.ekspor'),(1172,'iot.sensor_harian.hapus'),(1175,'iot.sensor_harian.laporan'),(1169,'iot.sensor_harian.lihat'),(1174,'iot.sensor_harian.setujui'),(1170,'iot.sensor_harian.tambah'),(1173,'iot.sensor_harian.verifikasi'),(35,'kependudukan.dokumen_penduduk.edit'),(40,'kependudukan.dokumen_penduduk.ekspor'),(36,'kependudukan.dokumen_penduduk.hapus'),(39,'kependudukan.dokumen_penduduk.laporan'),(33,'kependudukan.dokumen_penduduk.lihat'),(38,'kependudukan.dokumen_penduduk.setujui'),(34,'kependudukan.dokumen_penduduk.tambah'),(37,'kependudukan.dokumen_penduduk.verifikasi'),(19,'kependudukan.keluarga.edit'),(24,'kependudukan.keluarga.ekspor'),(20,'kependudukan.keluarga.hapus'),(23,'kependudukan.keluarga.laporan'),(17,'kependudukan.keluarga.lihat'),(22,'kependudukan.keluarga.setujui'),(18,'kependudukan.keluarga.tambah'),(21,'kependudukan.keluarga.verifikasi'),(27,'kependudukan.penduduk.edit'),(32,'kependudukan.penduduk.ekspor'),(28,'kependudukan.penduduk.hapus'),(31,'kependudukan.penduduk.laporan'),(25,'kependudukan.penduduk.lihat'),(30,'kependudukan.penduduk.setujui'),(26,'kependudukan.penduduk.tambah'),(29,'kependudukan.penduduk.verifikasi'),(171,'kualitas.dugaan_duplikat.edit'),(176,'kualitas.dugaan_duplikat.ekspor'),(172,'kualitas.dugaan_duplikat.hapus'),(175,'kualitas.dugaan_duplikat.laporan'),(169,'kualitas.dugaan_duplikat.lihat'),(174,'kualitas.dugaan_duplikat.setujui'),(170,'kualitas.dugaan_duplikat.tambah'),(173,'kualitas.dugaan_duplikat.verifikasi'),(179,'kualitas.kasus_data.edit'),(184,'kualitas.kasus_data.ekspor'),(180,'kualitas.kasus_data.hapus'),(183,'kualitas.kasus_data.laporan'),(177,'kualitas.kasus_data.lihat'),(182,'kualitas.kasus_data.setujui'),(178,'kualitas.kasus_data.tambah'),(181,'kualitas.kasus_data.verifikasi'),(155,'kualitas.nilai_mutu.edit'),(160,'kualitas.nilai_mutu.ekspor'),(156,'kualitas.nilai_mutu.hapus'),(159,'kualitas.nilai_mutu.laporan'),(153,'kualitas.nilai_mutu.lihat'),(158,'kualitas.nilai_mutu.setujui'),(154,'kualitas.nilai_mutu.tambah'),(157,'kualitas.nilai_mutu.verifikasi'),(163,'kualitas.temuan_mutu.edit'),(168,'kualitas.temuan_mutu.ekspor'),(164,'kualitas.temuan_mutu.hapus'),(167,'kualitas.temuan_mutu.laporan'),(161,'kualitas.temuan_mutu.lihat'),(166,'kualitas.temuan_mutu.setujui'),(162,'kualitas.temuan_mutu.tambah'),(165,'kualitas.temuan_mutu.verifikasi'),(859,'literasi.anak_putus_sekolah.edit'),(864,'literasi.anak_putus_sekolah.ekspor'),(860,'literasi.anak_putus_sekolah.hapus'),(863,'literasi.anak_putus_sekolah.laporan'),(857,'literasi.anak_putus_sekolah.lihat'),(862,'literasi.anak_putus_sekolah.setujui'),(858,'literasi.anak_putus_sekolah.tambah'),(861,'literasi.anak_putus_sekolah.verifikasi'),(827,'literasi.anggota_pustaka.edit'),(832,'literasi.anggota_pustaka.ekspor'),(828,'literasi.anggota_pustaka.hapus'),(831,'literasi.anggota_pustaka.laporan'),(825,'literasi.anggota_pustaka.lihat'),(830,'literasi.anggota_pustaka.setujui'),(826,'literasi.anggota_pustaka.tambah'),(829,'literasi.anggota_pustaka.verifikasi'),(867,'literasi.beasiswa_desa.edit'),(872,'literasi.beasiswa_desa.ekspor'),(868,'literasi.beasiswa_desa.hapus'),(871,'literasi.beasiswa_desa.laporan'),(865,'literasi.beasiswa_desa.lihat'),(870,'literasi.beasiswa_desa.setujui'),(866,'literasi.beasiswa_desa.tambah'),(869,'literasi.beasiswa_desa.verifikasi'),(819,'literasi.buku_pustaka.edit'),(824,'literasi.buku_pustaka.ekspor'),(820,'literasi.buku_pustaka.hapus'),(823,'literasi.buku_pustaka.laporan'),(817,'literasi.buku_pustaka.lihat'),(822,'literasi.buku_pustaka.setujui'),(818,'literasi.buku_pustaka.tambah'),(821,'literasi.buku_pustaka.verifikasi'),(851,'literasi.guru_sekolah.edit'),(856,'literasi.guru_sekolah.ekspor'),(852,'literasi.guru_sekolah.hapus'),(855,'literasi.guru_sekolah.laporan'),(849,'literasi.guru_sekolah.lihat'),(854,'literasi.guru_sekolah.setujui'),(850,'literasi.guru_sekolah.tambah'),(853,'literasi.guru_sekolah.verifikasi'),(843,'literasi.kegiatan_literasi.edit'),(848,'literasi.kegiatan_literasi.ekspor'),(844,'literasi.kegiatan_literasi.hapus'),(847,'literasi.kegiatan_literasi.laporan'),(841,'literasi.kegiatan_literasi.lihat'),(846,'literasi.kegiatan_literasi.setujui'),(842,'literasi.kegiatan_literasi.tambah'),(845,'literasi.kegiatan_literasi.verifikasi'),(875,'literasi.pendidikan_nonformal.edit'),(880,'literasi.pendidikan_nonformal.ekspor'),(876,'literasi.pendidikan_nonformal.hapus'),(879,'literasi.pendidikan_nonformal.laporan'),(873,'literasi.pendidikan_nonformal.lihat'),(878,'literasi.pendidikan_nonformal.setujui'),(874,'literasi.pendidikan_nonformal.tambah'),(877,'literasi.pendidikan_nonformal.verifikasi'),(835,'literasi.pinjaman_buku.edit'),(840,'literasi.pinjaman_buku.ekspor'),(836,'literasi.pinjaman_buku.hapus'),(839,'literasi.pinjaman_buku.laporan'),(833,'literasi.pinjaman_buku.lihat'),(838,'literasi.pinjaman_buku.setujui'),(834,'literasi.pinjaman_buku.tambah'),(837,'literasi.pinjaman_buku.verifikasi'),(931,'mbg.aturan_pangan.edit'),(936,'mbg.aturan_pangan.ekspor'),(932,'mbg.aturan_pangan.hapus'),(935,'mbg.aturan_pangan.laporan'),(929,'mbg.aturan_pangan.lihat'),(934,'mbg.aturan_pangan.setujui'),(930,'mbg.aturan_pangan.tambah'),(933,'mbg.aturan_pangan.verifikasi'),(883,'mbg.dapur.edit'),(888,'mbg.dapur.ekspor'),(884,'mbg.dapur.hapus'),(887,'mbg.dapur.laporan'),(881,'mbg.dapur.lihat'),(886,'mbg.dapur.setujui'),(882,'mbg.dapur.tambah'),(885,'mbg.dapur.verifikasi'),(955,'mbg.evaluasi_mbg.edit'),(960,'mbg.evaluasi_mbg.ekspor'),(956,'mbg.evaluasi_mbg.hapus'),(959,'mbg.evaluasi_mbg.laporan'),(953,'mbg.evaluasi_mbg.lihat'),(958,'mbg.evaluasi_mbg.setujui'),(954,'mbg.evaluasi_mbg.tambah'),(957,'mbg.evaluasi_mbg.verifikasi'),(915,'mbg.menu_bahan.edit'),(920,'mbg.menu_bahan.ekspor'),(916,'mbg.menu_bahan.hapus'),(919,'mbg.menu_bahan.laporan'),(913,'mbg.menu_bahan.lihat'),(918,'mbg.menu_bahan.setujui'),(914,'mbg.menu_bahan.tambah'),(917,'mbg.menu_bahan.verifikasi'),(907,'mbg.menu_mbg.edit'),(912,'mbg.menu_mbg.ekspor'),(908,'mbg.menu_mbg.hapus'),(911,'mbg.menu_mbg.laporan'),(905,'mbg.menu_mbg.lihat'),(910,'mbg.menu_mbg.setujui'),(906,'mbg.menu_mbg.tambah'),(909,'mbg.menu_mbg.verifikasi'),(899,'mbg.pemasok_mbg.edit'),(904,'mbg.pemasok_mbg.ekspor'),(900,'mbg.pemasok_mbg.hapus'),(903,'mbg.pemasok_mbg.laporan'),(897,'mbg.pemasok_mbg.lihat'),(902,'mbg.pemasok_mbg.setujui'),(898,'mbg.pemasok_mbg.tambah'),(901,'mbg.pemasok_mbg.verifikasi'),(923,'mbg.penerimaan_bahan.edit'),(928,'mbg.penerimaan_bahan.ekspor'),(924,'mbg.penerimaan_bahan.hapus'),(927,'mbg.penerimaan_bahan.laporan'),(921,'mbg.penerimaan_bahan.lihat'),(926,'mbg.penerimaan_bahan.setujui'),(922,'mbg.penerimaan_bahan.tambah'),(925,'mbg.penerimaan_bahan.verifikasi'),(891,'mbg.petugas_dapur.edit'),(896,'mbg.petugas_dapur.ekspor'),(892,'mbg.petugas_dapur.hapus'),(895,'mbg.petugas_dapur.laporan'),(889,'mbg.petugas_dapur.lihat'),(894,'mbg.petugas_dapur.setujui'),(890,'mbg.petugas_dapur.tambah'),(893,'mbg.petugas_dapur.verifikasi'),(939,'mbg.produksi.edit'),(944,'mbg.produksi.ekspor'),(940,'mbg.produksi.hapus'),(943,'mbg.produksi.laporan'),(937,'mbg.produksi.lihat'),(942,'mbg.produksi.setujui'),(938,'mbg.produksi.tambah'),(941,'mbg.produksi.verifikasi'),(947,'mbg.surat_jalan.edit'),(952,'mbg.surat_jalan.ekspor'),(948,'mbg.surat_jalan.hapus'),(951,'mbg.surat_jalan.laporan'),(945,'mbg.surat_jalan.lihat'),(950,'mbg.surat_jalan.setujui'),(946,'mbg.surat_jalan.tambah'),(949,'mbg.surat_jalan.verifikasi'),(1131,'partisipasi.musyawarah_desa.edit'),(1136,'partisipasi.musyawarah_desa.ekspor'),(1132,'partisipasi.musyawarah_desa.hapus'),(1135,'partisipasi.musyawarah_desa.laporan'),(1129,'partisipasi.musyawarah_desa.lihat'),(1134,'partisipasi.musyawarah_desa.setujui'),(1130,'partisipasi.musyawarah_desa.tambah'),(1133,'partisipasi.musyawarah_desa.verifikasi'),(1115,'partisipasi.pertanyaan_survei.edit'),(1120,'partisipasi.pertanyaan_survei.ekspor'),(1116,'partisipasi.pertanyaan_survei.hapus'),(1119,'partisipasi.pertanyaan_survei.laporan'),(1113,'partisipasi.pertanyaan_survei.lihat'),(1118,'partisipasi.pertanyaan_survei.setujui'),(1114,'partisipasi.pertanyaan_survei.tambah'),(1117,'partisipasi.pertanyaan_survei.verifikasi'),(1107,'partisipasi.survei.edit'),(1112,'partisipasi.survei.ekspor'),(1108,'partisipasi.survei.hapus'),(1111,'partisipasi.survei.laporan'),(1105,'partisipasi.survei.lihat'),(1110,'partisipasi.survei.setujui'),(1106,'partisipasi.survei.tambah'),(1109,'partisipasi.survei.verifikasi'),(1123,'partisipasi.usulan_warga.edit'),(1128,'partisipasi.usulan_warga.ekspor'),(1124,'partisipasi.usulan_warga.hapus'),(1127,'partisipasi.usulan_warga.laporan'),(1121,'partisipasi.usulan_warga.lihat'),(1126,'partisipasi.usulan_warga.setujui'),(1122,'partisipasi.usulan_warga.tambah'),(1125,'partisipasi.usulan_warga.verifikasi'),(323,'perencanaan.village_recommendations.edit'),(328,'perencanaan.village_recommendations.ekspor'),(324,'perencanaan.village_recommendations.hapus'),(327,'perencanaan.village_recommendations.laporan'),(321,'perencanaan.village_recommendations.lihat'),(326,'perencanaan.village_recommendations.setujui'),(322,'perencanaan.village_recommendations.tambah'),(325,'perencanaan.village_recommendations.verifikasi'),(331,'perencanaan.village_scenarios.edit'),(336,'perencanaan.village_scenarios.ekspor'),(332,'perencanaan.village_scenarios.hapus'),(335,'perencanaan.village_scenarios.laporan'),(329,'perencanaan.village_scenarios.lihat'),(334,'perencanaan.village_scenarios.setujui'),(330,'perencanaan.village_scenarios.tambah'),(333,'perencanaan.village_scenarios.verifikasi'),(11,'peringatan.aturan_peringatan.edit'),(16,'peringatan.aturan_peringatan.ekspor'),(12,'peringatan.aturan_peringatan.hapus'),(15,'peringatan.aturan_peringatan.laporan'),(9,'peringatan.aturan_peringatan.lihat'),(14,'peringatan.aturan_peringatan.setujui'),(10,'peringatan.aturan_peringatan.tambah'),(13,'peringatan.aturan_peringatan.verifikasi'),(3,'peringatan.insiden.edit'),(8,'peringatan.insiden.ekspor'),(4,'peringatan.insiden.hapus'),(7,'peringatan.insiden.laporan'),(1,'peringatan.insiden.lihat'),(6,'peringatan.insiden.setujui'),(2,'peringatan.insiden.tambah'),(5,'peringatan.insiden.verifikasi'),(299,'peringkat.village_ranking_scopes.edit'),(304,'peringkat.village_ranking_scopes.ekspor'),(300,'peringkat.village_ranking_scopes.hapus'),(303,'peringkat.village_ranking_scopes.laporan'),(297,'peringkat.village_ranking_scopes.lihat'),(302,'peringkat.village_ranking_scopes.setujui'),(298,'peringkat.village_ranking_scopes.tambah'),(301,'peringkat.village_ranking_scopes.verifikasi'),(307,'peringkat.village_ranking_snapshots.edit'),(312,'peringkat.village_ranking_snapshots.ekspor'),(308,'peringkat.village_ranking_snapshots.hapus'),(311,'peringkat.village_ranking_snapshots.laporan'),(305,'peringkat.village_ranking_snapshots.lihat'),(310,'peringkat.village_ranking_snapshots.setujui'),(306,'peringkat.village_ranking_snapshots.tambah'),(309,'peringkat.village_ranking_snapshots.verifikasi'),(315,'peringkat.village_rankings.edit'),(320,'peringkat.village_rankings.ekspor'),(316,'peringkat.village_rankings.hapus'),(319,'peringkat.village_rankings.laporan'),(313,'peringkat.village_rankings.lihat'),(318,'peringkat.village_rankings.setujui'),(314,'peringkat.village_rankings.tambah'),(317,'peringkat.village_rankings.verifikasi'),(691,'pos.penjualan.edit'),(696,'pos.penjualan.ekspor'),(692,'pos.penjualan.hapus'),(695,'pos.penjualan.laporan'),(689,'pos.penjualan.lihat'),(694,'pos.penjualan.setujui'),(690,'pos.penjualan.tambah'),(693,'pos.penjualan.verifikasi'),(683,'pos.shift_kasir.edit'),(688,'pos.shift_kasir.ekspor'),(684,'pos.shift_kasir.hapus'),(687,'pos.shift_kasir.laporan'),(681,'pos.shift_kasir.lihat'),(686,'pos.shift_kasir.setujui'),(682,'pos.shift_kasir.tambah'),(685,'pos.shift_kasir.verifikasi'),(723,'posyandu.balita.edit'),(728,'posyandu.balita.ekspor'),(724,'posyandu.balita.hapus'),(727,'posyandu.balita.laporan'),(721,'posyandu.balita.lihat'),(726,'posyandu.balita.setujui'),(722,'posyandu.balita.tambah'),(725,'posyandu.balita.verifikasi'),(739,'posyandu.imunisasi.edit'),(744,'posyandu.imunisasi.ekspor'),(740,'posyandu.imunisasi.hapus'),(743,'posyandu.imunisasi.laporan'),(737,'posyandu.imunisasi.lihat'),(742,'posyandu.imunisasi.setujui'),(738,'posyandu.imunisasi.tambah'),(741,'posyandu.imunisasi.verifikasi'),(715,'posyandu.jadwal_posyandu.edit'),(720,'posyandu.jadwal_posyandu.ekspor'),(716,'posyandu.jadwal_posyandu.hapus'),(719,'posyandu.jadwal_posyandu.laporan'),(713,'posyandu.jadwal_posyandu.lihat'),(718,'posyandu.jadwal_posyandu.setujui'),(714,'posyandu.jadwal_posyandu.tambah'),(717,'posyandu.jadwal_posyandu.verifikasi'),(707,'posyandu.kader.edit'),(712,'posyandu.kader.ekspor'),(708,'posyandu.kader.hapus'),(711,'posyandu.kader.laporan'),(705,'posyandu.kader.lihat'),(710,'posyandu.kader.setujui'),(706,'posyandu.kader.tambah'),(709,'posyandu.kader.verifikasi'),(731,'posyandu.pemeriksaan_balita.edit'),(736,'posyandu.pemeriksaan_balita.ekspor'),(732,'posyandu.pemeriksaan_balita.hapus'),(735,'posyandu.pemeriksaan_balita.laporan'),(729,'posyandu.pemeriksaan_balita.lihat'),(734,'posyandu.pemeriksaan_balita.setujui'),(730,'posyandu.pemeriksaan_balita.tambah'),(733,'posyandu.pemeriksaan_balita.verifikasi'),(747,'posyandu.pmt.edit'),(752,'posyandu.pmt.ekspor'),(748,'posyandu.pmt.hapus'),(751,'posyandu.pmt.laporan'),(745,'posyandu.pmt.lihat'),(750,'posyandu.pmt.setujui'),(746,'posyandu.pmt.tambah'),(749,'posyandu.pmt.verifikasi'),(699,'posyandu.posyandu.edit'),(704,'posyandu.posyandu.ekspor'),(700,'posyandu.posyandu.hapus'),(703,'posyandu.posyandu.laporan'),(697,'posyandu.posyandu.lihat'),(702,'posyandu.posyandu.setujui'),(698,'posyandu.posyandu.tambah'),(701,'posyandu.posyandu.verifikasi'),(187,'referensi.komoditas.edit'),(192,'referensi.komoditas.ekspor'),(188,'referensi.komoditas.hapus'),(191,'referensi.komoditas.laporan'),(185,'referensi.komoditas.lihat'),(190,'referensi.komoditas.setujui'),(186,'referensi.komoditas.tambah'),(189,'referensi.komoditas.verifikasi'),(243,'sdgs.sdgs_assessments.edit'),(248,'sdgs.sdgs_assessments.ekspor'),(244,'sdgs.sdgs_assessments.hapus'),(247,'sdgs.sdgs_assessments.laporan'),(241,'sdgs.sdgs_assessments.lihat'),(246,'sdgs.sdgs_assessments.setujui'),(242,'sdgs.sdgs_assessments.tambah'),(245,'sdgs.sdgs_assessments.verifikasi'),(227,'sdgs.sdgs_goals.edit'),(232,'sdgs.sdgs_goals.ekspor'),(228,'sdgs.sdgs_goals.hapus'),(231,'sdgs.sdgs_goals.laporan'),(225,'sdgs.sdgs_goals.lihat'),(230,'sdgs.sdgs_goals.setujui'),(226,'sdgs.sdgs_goals.tambah'),(229,'sdgs.sdgs_goals.verifikasi'),(219,'sdgs.sdgs_indicator_versions.edit'),(224,'sdgs.sdgs_indicator_versions.ekspor'),(220,'sdgs.sdgs_indicator_versions.hapus'),(223,'sdgs.sdgs_indicator_versions.laporan'),(217,'sdgs.sdgs_indicator_versions.lihat'),(222,'sdgs.sdgs_indicator_versions.setujui'),(218,'sdgs.sdgs_indicator_versions.tambah'),(221,'sdgs.sdgs_indicator_versions.verifikasi'),(235,'sdgs.sdgs_indicators.edit'),(240,'sdgs.sdgs_indicators.ekspor'),(236,'sdgs.sdgs_indicators.hapus'),(239,'sdgs.sdgs_indicators.laporan'),(233,'sdgs.sdgs_indicators.lihat'),(238,'sdgs.sdgs_indicators.setujui'),(234,'sdgs.sdgs_indicators.tambah'),(237,'sdgs.sdgs_indicators.verifikasi'),(251,'sdgs.sdgs_targets.edit'),(256,'sdgs.sdgs_targets.ekspor'),(252,'sdgs.sdgs_targets.hapus'),(255,'sdgs.sdgs_targets.laporan'),(249,'sdgs.sdgs_targets.lihat'),(254,'sdgs.sdgs_targets.setujui'),(250,'sdgs.sdgs_targets.tambah'),(253,'sdgs.sdgs_targets.verifikasi'),(1217,'sistem.api.edit'),(1216,'sistem.api.lihat'),(1223,'sistem.audit.lihat'),(1220,'sistem.backup.edit'),(1221,'sistem.backup.hapus'),(1218,'sistem.backup.lihat'),(1222,'sistem.backup.setujui'),(1219,'sistem.backup.tambah'),(1206,'sistem.modul.edit'),(1207,'sistem.modul.hapus'),(1204,'sistem.modul.lihat'),(1205,'sistem.modul.tambah'),(1214,'sistem.opensid.edit'),(1215,'sistem.opensid.hapus'),(1212,'sistem.opensid.lihat'),(1213,'sistem.opensid.tambah'),(1210,'sistem.pengaturan.edit'),(1211,'sistem.pengaturan.hapus'),(1208,'sistem.pengaturan.lihat'),(1209,'sistem.pengaturan.tambah'),(1187,'sistem.pengguna.edit'),(1188,'sistem.pengguna.hapus'),(1185,'sistem.pengguna.lihat'),(1186,'sistem.pengguna.tambah'),(1191,'sistem.peran.edit'),(1192,'sistem.peran.hapus'),(1189,'sistem.peran.lihat'),(1190,'sistem.peran.tambah'),(1201,'sistem.registrasi.edit'),(1199,'sistem.registrasi.lihat'),(1203,'sistem.registrasi.setujui'),(1200,'sistem.registrasi.tambah'),(1202,'sistem.registrasi.verifikasi'),(1195,'sistem.wilayah.edit'),(1198,'sistem.wilayah.ekspor'),(1196,'sistem.wilayah.hapus'),(1193,'sistem.wilayah.lihat'),(1197,'sistem.wilayah.setujui'),(1194,'sistem.wilayah.tambah'),(987,'umkm.penjualan_umkm.edit'),(992,'umkm.penjualan_umkm.ekspor'),(988,'umkm.penjualan_umkm.hapus'),(991,'umkm.penjualan_umkm.laporan'),(985,'umkm.penjualan_umkm.lihat'),(990,'umkm.penjualan_umkm.setujui'),(986,'umkm.penjualan_umkm.tambah'),(989,'umkm.penjualan_umkm.verifikasi'),(971,'umkm.produk_umkm.edit'),(976,'umkm.produk_umkm.ekspor'),(972,'umkm.produk_umkm.hapus'),(975,'umkm.produk_umkm.laporan'),(969,'umkm.produk_umkm.lihat'),(974,'umkm.produk_umkm.setujui'),(970,'umkm.produk_umkm.tambah'),(973,'umkm.produk_umkm.verifikasi'),(979,'umkm.promosi_umkm.edit'),(984,'umkm.promosi_umkm.ekspor'),(980,'umkm.promosi_umkm.hapus'),(983,'umkm.promosi_umkm.laporan'),(977,'umkm.promosi_umkm.lihat'),(982,'umkm.promosi_umkm.setujui'),(978,'umkm.promosi_umkm.tambah'),(981,'umkm.promosi_umkm.verifikasi'),(963,'umkm.umkm.edit'),(968,'umkm.umkm.ekspor'),(964,'umkm.umkm.hapus'),(967,'umkm.umkm.laporan'),(961,'umkm.umkm.lihat'),(966,'umkm.umkm.setujui'),(962,'umkm.umkm.tambah'),(965,'umkm.umkm.verifikasi');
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
  `jenis` enum('baru','ganti_nama','ganti_kode','pemekaran','penggabungan','nonaktif','aktif','kode_bps','kode_kemendesa') COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `kemendesa_code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Kode Kemendesa, berbeda dari kode Kemendagri dan BPS',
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
INSERT INTO `roles` (`id`, `key`, `name`, `scope`, `is_system`, `created_at`, `updated_at`) VALUES (1,'superadmin','Super Administrator','nasional',1,'2027-01-01 05:17:57','2027-01-01 05:17:57'),(2,'admin_provinsi','Administrator Provinsi','provinsi',1,'2027-01-01 05:17:57','2027-01-01 05:17:57'),(3,'admin_kabupaten','Administrator Kabupaten','kabupaten',1,'2027-01-01 05:17:57','2027-01-01 05:17:57'),(4,'admin_kecamatan','Administrator Kecamatan','kecamatan',1,'2027-01-01 05:17:57','2027-01-01 05:17:57'),(5,'kepala_desa','Kepala Desa','desa',1,'2027-01-01 05:17:57','2027-01-01 05:17:57'),(6,'sekretaris_desa','Sekretaris Desa','desa',1,'2027-01-01 05:17:57','2027-01-01 05:17:57'),(7,'kaur_pemerintahan','Kaur Pemerintahan','desa',1,'2027-01-01 05:17:57','2027-01-01 05:17:57'),(8,'kaur_keuangan','Kaur Keuangan','desa',1,'2027-01-01 05:17:57','2027-01-01 05:17:57'),(9,'kaur_perencanaan','Kaur Perencanaan','desa',1,'2027-01-01 05:17:57','2027-01-01 05:17:57'),(10,'kasi_pelayanan','Kasi Pelayanan','desa',1,'2027-01-01 05:17:57','2027-01-01 05:17:57'),(11,'operator_desa','Operator Desa','desa',1,'2027-01-01 05:17:57','2027-01-01 05:17:57'),(12,'pengelola_bumdes','Pengelola BUMDes','desa',1,'2027-01-01 05:17:57','2027-01-01 05:17:57'),(13,'bendahara_bumdes','Bendahara BUMDes','desa',1,'2027-01-01 05:17:57','2027-01-01 05:17:57'),(14,'kasir_bumdes','Kasir BUMDes','desa',1,'2027-01-01 05:17:57','2027-01-01 05:17:57'),(15,'pengelola_lumbung','Pengelola Lumbung Pangan','desa',1,'2027-01-01 05:17:57','2027-01-01 05:17:57'),(16,'petugas_pertanian','Petugas Pertanian','desa',1,'2027-01-01 05:17:57','2027-01-01 05:17:57'),(17,'ketua_kelompok_tani','Ketua Kelompok Tani','desa',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(18,'petugas_posyandu','Petugas Posyandu','desa',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(19,'tenaga_kesehatan','Tenaga Kesehatan','desa',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(20,'pengelola_dapur','Pengelola Dapur MBG','desa',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(21,'petugas_distribusi','Petugas Distribusi MBG','desa',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(22,'admin_sekolah','Administrator Sekolah','desa',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(23,'pelaku_umkm','Pelaku UMKM','desa',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(24,'masyarakat','Masyarakat','desa',1,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(25,'admin_nasional','Administrator Nasional','nasional',0,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(26,'admin_desa','Administrator Desa','desa',0,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(27,'petugas_pendataan','Petugas Pendataan','desa',0,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(28,'petugas_sdgs','Petugas SDGs Desa','desa',0,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(29,'petugas_verifikasi','Petugas Verifikasi','desa',0,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(30,'supervisor_data','Supervisor Data','desa',0,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(31,'auditor','Auditor','nasional',0,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(32,'analis_data','Analis Data','nasional',0,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(33,'bpd','Badan Permusyawaratan Desa','desa',0,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(34,'bendahara_desa','Bendahara Desa','desa',0,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(35,'kepala_dusun','Kepala Dusun','desa',0,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(36,'petugas_gudang','Petugas Gudang','desa',0,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(37,'operator_sppg','Operator SPPG','desa',0,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(38,'operator_iot','Operator IoT','desa',0,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(39,'operator_gis','Operator GIS','desa',0,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(40,'pustakawan','Pengelola Perpustakaan Desa','desa',0,'2027-01-01 05:17:58','2027-01-01 05:17:58'),(41,'peneliti','Peneliti','nasional',0,'2027-01-01 05:17:58','2027-01-01 05:17:58');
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
  `mfa_rahasia` text COLLATE utf8mb4_unicode_ci,
  `mfa_cadangan` text COLLATE utf8mb4_unicode_ci COMMENT 'Hash kode cadangan',
  `mfa_aktif_pada` timestamp NULL DEFAULT NULL,
  `mfa_langkah_terakhir` bigint unsigned DEFAULT NULL COMMENT 'Mencegah kode yang sama dipakai dua kali',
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
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `webhook` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `peristiwa` json NOT NULL,
  `rahasia` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `gagal_beruntun` int unsigned NOT NULL DEFAULT '0',
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `webhook_village_id_foreign` (`village_id`),
  CONSTRAINT `webhook_village_id_foreign` FOREIGN KEY (`village_id`) REFERENCES `villages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `webhook` DISABLE KEYS */;
/*!40000 ALTER TABLE `webhook` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `webhook_kiriman` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `webhook_id` bigint unsigned NOT NULL,
  `kunci` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `peristiwa` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi` json NOT NULL,
  `status` enum('menunggu','terkirim','gagal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `percobaan` tinyint unsigned NOT NULL DEFAULT '0',
  `kode_http` smallint unsigned DEFAULT NULL,
  `pesan` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `coba_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `webhook_kiriman_kunci_unique` (`kunci`),
  KEY `webhook_kiriman_webhook_id_foreign` (`webhook_id`),
  KEY `webhook_kiriman_status_coba_pada_index` (`status`,`coba_pada`),
  CONSTRAINT `webhook_kiriman_webhook_id_foreign` FOREIGN KEY (`webhook_id`) REFERENCES `webhook` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `webhook_kiriman` DISABLE KEYS */;
/*!40000 ALTER TABLE `webhook_kiriman` ENABLE KEYS */;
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
CREATE TABLE `agenda_surat` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `arah` enum('masuk','keluar') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_agenda` int DEFAULT NULL,
  `tanggal_agenda` date NOT NULL,
  `nomor_surat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_surat` date DEFAULT NULL,
  `pihak` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `perihal` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ringkasan` text COLLATE utf8mb4_unicode_ci,
  `sifat` enum('biasa','penting','segera','rahasia') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'biasa',
  `klasifikasi` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('baru','didisposisi','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baru',
  `ekspedisi_penerima` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ekspedisi_tanggal` date DEFAULT NULL,
  `lokasi_arsip` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `berkas` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `agenda_surat_tanggal_idx` (`village_id`,`tanggal_agenda`),
  KEY `agenda_surat_nomor_idx` (`village_id`,`arah`,`nomor_agenda`),
  KEY `agenda_surat_status_idx` (`village_id`,`status`),
  KEY `agenda_surat_created_by_index` (`created_by`),
  CONSTRAINT `agenda_surat_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `agenda_surat` DISABLE KEYS */;
/*!40000 ALTER TABLE `agenda_surat` ENABLE KEYS */;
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
CREATE TABLE `anak_putus_sekolah` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nomor` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `kontak_wali` text COLLATE utf8mb4_unicode_ci,
  `umur` int NOT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenjang_terakhir` enum('belum_sekolah','SD','SMP','SMA') COLLATE utf8mb4_unicode_ci NOT NULL,
  `penyebab` enum('ekonomi','jarak','disabilitas','bekerja','menikah','kesehatan','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `rencana` text COLLATE utf8mb4_unicode_ci,
  `status` enum('terdata','didampingi','kembali_sekolah','pendidikan_kesetaraan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'terdata',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `anak_putus_sekolah_nomor_unik` (`village_id`,`nomor`),
  KEY `anak_putus_sekolah_status_idx` (`village_id`,`status`),
  KEY `anak_putus_sekolah_created_by_index` (`created_by`),
  CONSTRAINT `anak_putus_sekolah_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `anak_putus_sekolah` DISABLE KEYS */;
/*!40000 ALTER TABLE `anak_putus_sekolah` ENABLE KEYS */;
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
CREATE TABLE `anggota_pustaka` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nomor` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `kontak` text COLLATE utf8mb4_unicode_ci,
  `golongan` enum('anak','pelajar','umum') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'umum',
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `anggota_pustaka_nomor_unik` (`village_id`,`nomor`),
  KEY `anggota_pustaka_created_by_index` (`created_by`),
  CONSTRAINT `anggota_pustaka_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `anggota_pustaka` DISABLE KEYS */;
/*!40000 ALTER TABLE `anggota_pustaka` ENABLE KEYS */;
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
INSERT INTO `api_endpoints` (`id`, `provider_id`, `kode`, `nama`, `metode_http`, `jalur`, `dataset`, `jalur_data`, `kolom_wajib`, `aktif`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,1,'cuaca-desa','Prakiraan cuaca desa','GET','/publik/cuaca/{kode_kemendagri}','cuaca','data.0.cuaca','local_datetime,t,hu,weather_desc',1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(2,2,'indikator-strategis','Indikator strategis provinsi','GET','/v1/api/list/model/indicators/domain/{kode_bps_provinsi}/key/{kunci}','statistik_bps','data.1','title,value',1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL);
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
INSERT INTO `api_providers` (`id`, `kode`, `nama`, `pemilik`, `adapter`, `base_url`, `dokumentasi_url`, `ketersediaan`, `autentikasi`, `nama_parameter_kunci`, `timeout_detik`, `batas_per_menit`, `percobaan`, `cache_menit`, `versi_data`, `aktif`, `status_layanan`, `terakhir_diuji`, `pesan`, `catatan`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,'BMKG','BMKG Prakiraan Cuaca','Badan Meteorologi, Klimatologi, dan Geofisika','bmkg','https://www.bmkg.go.id','https://www.bmkg.go.id/data/prakiraan-cuaca','api_resmi_terverifikasi','tanpa',NULL,15,30,3,180,NULL,0,'belum_diuji',NULL,NULL,'Tanpa kunci. BMKG membatasi 60 permintaan per menit per alamat IP dan mewajibkan pencantuman BMKG sebagai sumber.',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(2,'BPS','BPS WebAPI','Badan Pusat Statistik','bps','https://webapi.bps.go.id','https://webapi.bps.go.id/documentation','memerlukan_api_key','path','key',20,30,3,1440,NULL,0,'belum_diuji',NULL,NULL,'Kunci diperoleh dengan mendaftar pada portal pengembang BPS. Menurut spesifikasi OpenAPI BPS, indikator strategis hanya tersedia untuk pusat dan provinsi, bukan desa. Kode BPS provinsi harus terisi pada master wilayah.',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(3,'KEMENDESA','Sistem Informasi Desa Kemendesa (IDM, Indeks Desa, SDGs Desa)','Kementerian Desa dan Pembangunan Daerah Tertinggal','berkas',NULL,'https://sid.kemendesa.go.id','memerlukan_kerja_sama','tanpa',NULL,15,30,3,60,NULL,0,'belum_diuji',NULL,NULL,'Dokumentasi API publik tidak ditemukan. Gunakan Impor Data Resmi, atau ajukan permohonan akses kepada Kemendesa.',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(4,'KEMENDAGRI','Kode wilayah Kemendagri','Kementerian Dalam Negeri','berkas',NULL,'https://ditjenbinaadwil.kemendagri.go.id','import_file','tanpa',NULL,15,30,3,60,NULL,0,'belum_diuji',NULL,NULL,'Diterbitkan sebagai keputusan menteri. Diperbarui melalui impor pada menu Master Wilayah.',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(5,'DUKCAPIL','Data kependudukan Dukcapil','Direktorat Jenderal Kependudukan dan Pencatatan Sipil','json',NULL,'https://dukcapil.kemendagri.go.id','memerlukan_otorisasi','tanpa',NULL,15,30,3,60,NULL,0,'belum_diuji',NULL,NULL,'Hanya dapat diakses melalui perjanjian kerja sama hak akses. Aplikasi ini tidak memvalidasi NIK ke Dukcapil.',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(6,'SATUDATA','Portal Satu Data Indonesia','Sekretariat Satu Data Indonesia','json',NULL,'https://data.go.id','belum_tersedia','tanpa',NULL,15,30,3,60,NULL,0,'belum_diuji',NULL,NULL,'Belum diverifikasi saat rilis disusun. Isi base URL dan endpoint setelah dokumentasi resminya diperiksa.',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL);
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
INSERT INTO `api_sync_jobs` (`id`, `endpoint_id`, `nama`, `jadwal`, `mode`, `perlu_persetujuan`, `aktif`, `berikutnya`, `terakhir`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,1,'Prakiraan cuaca desa','per_12_jam','incremental',0,0,NULL,NULL,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(2,2,'Indikator strategis provinsi','bulanan','incremental',1,0,NULL,NULL,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL);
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
CREATE TABLE `aset_desa` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `kode_barang` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `golongan` enum('tanah','peralatan_mesin','gedung_bangunan','jalan_irigasi_jaringan','aset_lain','konstruksi') COLLATE utf8mb4_unicode_ci NOT NULL,
  `asal` enum('dibeli_sendiri','bantuan_pemerintah_pusat','bantuan_provinsi','bantuan_kabupaten','sumbangan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_perolehan` date NOT NULL,
  `jumlah` int NOT NULL DEFAULT '1',
  `nilai` decimal(18,2) NOT NULL,
  `kondisi` enum('baik','rusak_ringan','rusak_berat') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baik',
  `lokasi` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penanggung_jawab` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dihapus_tanggal` date DEFAULT NULL,
  `alasan_penghapusan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aset_desa_tanggal_idx` (`village_id`,`tanggal_perolehan`),
  KEY `aset_desa_created_by_index` (`created_by`),
  CONSTRAINT `aset_desa_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `aset_desa` DISABLE KEYS */;
/*!40000 ALTER TABLE `aset_desa` ENABLE KEYS */;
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
INSERT INTO `aturan_pangan` (`id`, `nama`, `jenis_pangan`, `suhu_min`, `suhu_maks`, `batas_menit`, `batas_menit_tanpa_suhu`, `dasar`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,'Makanan matang panas','matang_panas',60.00,NULL,240,120,'SE Kepala BGN No. 16/2026: konsumsi maksimal 4 jam sejak matang; WHO Five Keys to Safer Food: suhu bahaya 5-60 °C, maksimal 2 jam di suhu ruang',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(2,'Makanan matang dingin','matang_dingin',NULL,5.00,240,120,'SE Kepala BGN No. 16/2026: konsumsi maksimal 4 jam sejak matang; WHO Five Keys to Safer Food: suhu bahaya 5-60 °C, maksimal 2 jam di suhu ruang',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(3,'Makanan kering','kering',NULL,NULL,240,240,'SE Kepala BGN No. 16/2026: konsumsi maksimal 4 jam sejak matang; untuk produk kemasan ikuti tanggal kedaluwarsa pada label',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(4,'Buah dan pangan segar potong','segar',NULL,5.00,240,120,'SE Kepala BGN No. 16/2026: konsumsi maksimal 4 jam sejak matang; WHO Five Keys to Safer Food: suhu bahaya 5-60 °C, maksimal 2 jam di suhu ruang',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL);
/*!40000 ALTER TABLE `aturan_pangan` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `aturan_peringatan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` enum('banjir','kebakaran','kekeringan','cuaca','pangan','kesehatan','keamanan_pangan','lingkungan','infrastruktur','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `sumber` enum('sensor','stok_pangan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sensor',
  `perangkat_id` bigint unsigned DEFAULT NULL,
  `parameter` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `komoditas_id` bigint unsigned DEFAULT NULL,
  `arah` enum('di_atas','di_bawah') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'di_atas',
  `batas_informasi` decimal(14,4) DEFAULT NULL,
  `batas_waspada` decimal(14,4) DEFAULT NULL,
  `batas_siaga` decimal(14,4) DEFAULT NULL,
  `batas_darurat` decimal(14,4) DEFAULT NULL,
  `berturut` int NOT NULL DEFAULT '2',
  `menit_eskalasi` int NOT NULL DEFAULT '30',
  `dasar` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aturan_peringatan_desa_fk` (`village_id`),
  KEY `aturan_peringatan_perangkat_id_fk` (`perangkat_id`),
  KEY `aturan_peringatan_komoditas_id_fk` (`komoditas_id`),
  KEY `aturan_peringatan_created_by_index` (`created_by`),
  CONSTRAINT `aturan_peringatan_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `aturan_peringatan_komoditas_id_fk` FOREIGN KEY (`komoditas_id`) REFERENCES `komoditas` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `aturan_peringatan_perangkat_id_fk` FOREIGN KEY (`perangkat_id`) REFERENCES `perangkat` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `aturan_peringatan` DISABLE KEYS */;
/*!40000 ALTER TABLE `aturan_peringatan` ENABLE KEYS */;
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
CREATE TABLE `beasiswa_desa` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `program` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun` int NOT NULL,
  `sumber_dana` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penerima` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenjang` enum('PAUD','SD','SMP','SMA','perguruan_tinggi') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai` decimal(18,2) NOT NULL,
  `status` enum('diusulkan','disalurkan','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diusulkan',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `beasiswa_desa_status_idx` (`village_id`,`status`),
  KEY `beasiswa_desa_created_by_index` (`created_by`),
  CONSTRAINT `beasiswa_desa_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `beasiswa_desa` DISABLE KEYS */;
/*!40000 ALTER TABLE `beasiswa_desa` ENABLE KEYS */;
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
CREATE TABLE `buku_pustaka` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `kode` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pengarang` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penerbit` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun` int DEFAULT NULL,
  `isbn` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kategori` enum('umum','anak','pertanian','kesehatan','agama','keterampilan','fiksi','referensi') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` int NOT NULL DEFAULT '1',
  `rak` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `buku_pustaka_kode_unik` (`village_id`,`kode`),
  KEY `buku_pustaka_created_by_index` (`created_by`),
  CONSTRAINT `buku_pustaka_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `buku_pustaka` DISABLE KEYS */;
/*!40000 ALTER TABLE `buku_pustaka` ENABLE KEYS */;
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
INSERT INTO `data_source_references` (`id`, `nama`, `pemilik`, `regulasi`, `url`, `diperiksa_pada`, `catatan`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,'Kode dan Data Wilayah Administrasi Pemerintahan','Kementerian Dalam Negeri','Kepmendagri Nomor 300.2.2-2430 Tahun 2025','https://ditjenbinaadwil.kemendagri.go.id/peraturan/keputusan-menteri-dalam-negeri-300.2.2-2430-2025-228','2026-12-30','Paket bawaan aplikasi adalah transkripsi komunitas dari proyek cahyadsn/wilayah.',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(2,'Indeks Desa','Kementerian Desa dan Pembangunan Daerah Tertinggal','Permendesa PDTT Nomor 9 Tahun 2024','https://peraturan.bpk.go.id/Details/307189/permendesa-pdtt-no-9-tahun-2024','2026-12-30',NULL,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(3,'Indeks Desa Membangun','Kementerian Desa, PDT, dan Transmigrasi','Permendesa PDTT Nomor 2 Tahun 2016 (dicabut)','https://peraturan.bpk.go.id/Download/142786/Permendesa%20Nomor%202%20Tahun%202016.pdf','2026-12-30',NULL,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(4,'SDGs Desa','Kementerian Desa dan Pembangunan Daerah Tertinggal','Permendesa PDT Nomor 13 Tahun 2025','https://peraturan.bpk.go.id/Download/405906/Permen%20Desa_dan_PDT_Nomor_13_Tahun_2025.pdf','2026-12-30','Lampiran indikator belum terbaca saat rilis disusun.',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(5,'Prakiraan cuaca kelurahan dan desa','Badan Meteorologi, Klimatologi, dan Geofisika',NULL,'https://www.bmkg.go.id/data/prakiraan-cuaca','2026-12-30',NULL,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(6,'WebAPI BPS','Badan Pusat Statistik',NULL,'https://webapi.bps.go.id/developer/','2026-12-30',NULL,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL);
/*!40000 ALTER TABLE `data_source_references` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `disposisi_surat` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `agenda_surat_id` bigint unsigned NOT NULL,
  `kepada` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `instruksi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tenggat` date DEFAULT NULL,
  `status` enum('belum','dikerjakan','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum',
  `laporan` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `disposisi_surat_agenda_surat_id_fk` (`agenda_surat_id`),
  KEY `disposisi_surat_status_idx` (`village_id`,`status`),
  KEY `disposisi_surat_created_by_index` (`created_by`),
  CONSTRAINT `disposisi_surat_agenda_surat_id_fk` FOREIGN KEY (`agenda_surat_id`) REFERENCES `agenda_surat` (`id`) ON DELETE CASCADE,
  CONSTRAINT `disposisi_surat_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `disposisi_surat` DISABLE KEYS */;
/*!40000 ALTER TABLE `disposisi_surat` ENABLE KEYS */;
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
CREATE TABLE `guru_sekolah` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `sekolah_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tugas` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kepegawaian` enum('asn','honorer','yayasan','relawan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `pendidikan` enum('SMA','D1','D2','D3','S1','S2','S3') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kontak` text COLLATE utf8mb4_unicode_ci,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `guru_sekolah_desa_fk` (`village_id`),
  KEY `guru_sekolah_sekolah_id_fk` (`sekolah_id`),
  KEY `guru_sekolah_created_by_index` (`created_by`),
  CONSTRAINT `guru_sekolah_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `guru_sekolah_sekolah_id_fk` FOREIGN KEY (`sekolah_id`) REFERENCES `sekolah` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `guru_sekolah` DISABLE KEYS */;
/*!40000 ALTER TABLE `guru_sekolah` ENABLE KEYS */;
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
CREATE TABLE `hubungan_regulasi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `regulasi_id` bigint unsigned NOT NULL,
  `jenis` enum('mengubah','mencabut','mencabut_sebagian','melaksanakan','menguji') COLLATE utf8mb4_unicode_ci NOT NULL,
  `terhadap_id` bigint unsigned NOT NULL,
  `pasal_dasar` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `hubungan_regulasi_regulasi_id_fk` (`regulasi_id`),
  KEY `hubungan_regulasi_terhadap_id_fk` (`terhadap_id`),
  KEY `hubungan_regulasi_created_by_index` (`created_by`),
  CONSTRAINT `hubungan_regulasi_regulasi_id_fk` FOREIGN KEY (`regulasi_id`) REFERENCES `regulasi` (`id`) ON DELETE CASCADE,
  CONSTRAINT `hubungan_regulasi_terhadap_id_fk` FOREIGN KEY (`terhadap_id`) REFERENCES `regulasi` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `hubungan_regulasi` DISABLE KEYS */;
/*!40000 ALTER TABLE `hubungan_regulasi` ENABLE KEYS */;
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
CREATE TABLE `insiden` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nomor` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `judul` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` enum('banjir','kebakaran','kekeringan','cuaca','pangan','kesehatan','keamanan_pangan','lingkungan','infrastruktur','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tingkat` enum('informasi','waspada','siaga','darurat') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'waspada',
  `mulai` datetime NOT NULL,
  `lokasi` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `uraian` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `imbauan` text COLLATE utf8mb4_unicode_ci,
  `publik` tinyint(1) NOT NULL DEFAULT '0',
  `sumber` enum('laporan_petugas','sensor','stok_pangan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'laporan_petugas',
  `simulasi` tinyint(1) NOT NULL DEFAULT '0',
  `aturan_peringatan_id` bigint unsigned DEFAULT NULL,
  `nilai` decimal(14,4) DEFAULT NULL,
  `status` enum('aktif','diterima','ditangani','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `eskalasi` int NOT NULL DEFAULT '0',
  `diterima_pada` datetime DEFAULT NULL,
  `diterima_oleh` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `selesai_pada` datetime DEFAULT NULL,
  `hasil` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `insiden_nomor_unik` (`village_id`,`nomor`),
  KEY `insiden_aturan_peringatan_id_fk` (`aturan_peringatan_id`),
  KEY `insiden_tanggal_idx` (`village_id`,`mulai`),
  KEY `insiden_status_idx` (`village_id`,`status`),
  KEY `insiden_created_by_index` (`created_by`),
  CONSTRAINT `insiden_aturan_peringatan_id_fk` FOREIGN KEY (`aturan_peringatan_id`) REFERENCES `aturan_peringatan` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `insiden_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `insiden` DISABLE KEYS */;
/*!40000 ALTER TABLE `insiden` ENABLE KEYS */;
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
CREATE TABLE `jawaban_survei` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `survei_id` bigint unsigned NOT NULL,
  `isi` json NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jawaban_survei_desa_fk` (`village_id`),
  KEY `jawaban_survei_survei_id_fk` (`survei_id`),
  KEY `jawaban_survei_created_by_index` (`created_by`),
  CONSTRAINT `jawaban_survei_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `jawaban_survei_survei_id_fk` FOREIGN KEY (`survei_id`) REFERENCES `survei` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `jawaban_survei` DISABLE KEYS */;
/*!40000 ALTER TABLE `jawaban_survei` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `jenis_surat` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `kode` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul_cetak` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `klasifikasi` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `format_nomor` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '{urut}/{klasifikasi}/{desa}/{bulan}/{tahun}',
  `isi_templat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `isian` text COLLATE utf8mb4_unicode_ci,
  `syarat` text COLLATE utf8mb4_unicode_ci,
  `dasar_hukum` text COLLATE utf8mb4_unicode_ci,
  `masa_berlaku_hari` int DEFAULT NULL,
  `portal` tinyint(1) NOT NULL DEFAULT '1',
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `jenis_surat_kode_unik` (`village_id`,`kode`),
  KEY `jenis_surat_created_by_index` (`created_by`),
  CONSTRAINT `jenis_surat_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `jenis_surat` DISABLE KEYS */;
/*!40000 ALTER TABLE `jenis_surat` ENABLE KEYS */;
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
CREATE TABLE `kader_desa` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `umur` int DEFAULT NULL,
  `pendidikan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bidang` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kader_desa_desa_fk` (`village_id`),
  KEY `kader_desa_created_by_index` (`created_by`),
  CONSTRAINT `kader_desa_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `kader_desa` DISABLE KEYS */;
/*!40000 ALTER TABLE `kader_desa` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `kas_desa` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `buku` enum('kas_umum','kas_pembantu','kas_pembantu_kegiatan','bank') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `nomor_bukti` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_rekening` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uraian` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penerimaan` decimal(18,2) NOT NULL DEFAULT '0.00',
  `pengeluaran` decimal(18,2) NOT NULL DEFAULT '0.00',
  `kegiatan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `berkas` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kas_desa_tanggal_idx` (`village_id`,`tanggal`),
  KEY `kas_desa_created_by_index` (`created_by`),
  CONSTRAINT `kas_desa_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `kas_desa` DISABLE KEYS */;
/*!40000 ALTER TABLE `kas_desa` ENABLE KEYS */;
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
CREATE TABLE `kegiatan_literasi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('membaca','menulis','literasi_digital','literasi_keuangan','keaksaraan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `tempat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `peserta_laki` int NOT NULL DEFAULT '0',
  `peserta_perempuan` int NOT NULL DEFAULT '0',
  `hasil` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kegiatan_literasi_tanggal_idx` (`village_id`,`tanggal`),
  KEY `kegiatan_literasi_created_by_index` (`created_by`),
  CONSTRAINT `kegiatan_literasi_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `kegiatan_literasi` DISABLE KEYS */;
/*!40000 ALTER TABLE `kegiatan_literasi` ENABLE KEYS */;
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
CREATE TABLE `ketentuan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `regulasi_id` bigint unsigned NOT NULL,
  `versi` int NOT NULL,
  `urutan` int NOT NULL,
  `bab` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pasal` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ayat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `teks` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sidik` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ketentuan_urut_idx` (`regulasi_id`,`versi`,`urutan`),
  CONSTRAINT `ketentuan_regulasi_id_fk` FOREIGN KEY (`regulasi_id`) REFERENCES `regulasi` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `ketentuan` DISABLE KEYS */;
/*!40000 ALTER TABLE `ketentuan` ENABLE KEYS */;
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
INSERT INTO `komoditas` (`id`, `kode`, `nama`, `kategori`, `satuan`, `metode_keluar`, `umur_simpan_hari`, `olahan_id`, `rendemen_persen`, `sumber_rendemen`, `energi_kkal`, `protein_g`, `lemak_g`, `karbohidrat_g`, `sumber_data`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,'BRS','Beras','pangan_pokok','kg','FIFO',180,NULL,NULL,NULL,357.00,8.40,1.70,77.10,'TKPI 2017, Kementerian Kesehatan RI, kode AR001',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(2,'GKG','Gabah kering giling','pangan_pokok','kg','FIFO',365,1,64.02,'BPS, Konversi Gabah ke Beras (SKGB) 2018, angka nasional',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(3,'JGG','Jagung pipil kering','pangan_pokok','kg','FIFO',180,NULL,NULL,NULL,366.00,9.80,7.30,69.10,'TKPI 2017, Kementerian Kesehatan RI, kode AR016',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(4,'SGK','Singkong','pangan_pokok','kg','FEFO',5,NULL,NULL,NULL,154.00,1.00,0.30,36.80,'TKPI 2017, Kementerian Kesehatan RI, kode BR016',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(5,'KDL','Kedelai','protein_nabati','kg','FIFO',180,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(6,'BYM','Bayam','sayur','kg','FEFO',3,NULL,NULL,NULL,16.00,0.90,0.40,2.90,'TKPI 2017, Kementerian Kesehatan RI, kode DR008',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(7,'WRT','Wortel','sayur','kg','FEFO',14,NULL,NULL,NULL,36.00,1.00,0.60,7.90,'TKPI 2017, Kementerian Kesehatan RI, kode DR166',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(8,'TMT','Tomat','sayur','kg','FEFO',7,NULL,NULL,NULL,24.00,1.30,0.50,4.70,'TKPI 2017, Kementerian Kesehatan RI, kode DR161',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(9,'CBM','Cabai merah','bumbu','kg','FEFO',7,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(10,'BWM','Bawang merah','bumbu','kg','FEFO',60,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(11,'PSG','Pisang ambon','buah','kg','FEFO',7,NULL,NULL,NULL,108.00,1.00,0.80,24.30,'TKPI 2017, Kementerian Kesehatan RI, kode ER074',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(12,'TPE','Tempe','protein_nabati','kg','FEFO',3,NULL,NULL,NULL,201.00,20.80,8.80,13.50,'TKPI 2017, Kementerian Kesehatan RI, kode CP077',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(13,'THU','Tahu','protein_nabati','kg','FEFO',3,NULL,NULL,NULL,80.00,10.90,4.70,0.80,'TKPI 2017, Kementerian Kesehatan RI, kode CP061',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(14,'TLR','Telur ayam','protein_hewani','kg','FEFO',21,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(15,'AYM','Daging ayam','protein_hewani','kg','FEFO',3,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(16,'LLE','Ikan lele','protein_hewani','kg','FEFO',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(17,'SWT','Kelapa sawit (TBS)','perkebunan','kg','FEFO',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(18,'KRT','Karet','perkebunan','kg','FIFO',365,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL);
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
CREATE TABLE `musyawarah_desa` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('musyawarah_desa','musrenbang','musyawarah_dusun','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `waktu` datetime NOT NULL,
  `tempat` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pokok_bahasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `hadir_laki` int DEFAULT NULL,
  `hadir_perempuan` int DEFAULT NULL,
  `kesimpulan` text COLLATE utf8mb4_unicode_ci,
  `notulen_id` bigint unsigned DEFAULT NULL,
  `publik` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `musyawarah_desa_notulen_id_fk` (`notulen_id`),
  KEY `musyawarah_desa_tanggal_idx` (`village_id`,`waktu`),
  KEY `musyawarah_desa_created_by_index` (`created_by`),
  CONSTRAINT `musyawarah_desa_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `musyawarah_desa_notulen_id_fk` FOREIGN KEY (`notulen_id`) REFERENCES `notulen` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `musyawarah_desa` DISABLE KEYS */;
/*!40000 ALTER TABLE `musyawarah_desa` ENABLE KEYS */;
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
CREATE TABLE `naskah_hukum` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `judul` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('peraturan_desa','peraturan_bersama','peraturan_kepala_desa','keputusan_kepala_desa') COLLATE utf8mb4_unicode_ci NOT NULL,
  `produk_hukum_id` bigint unsigned DEFAULT NULL,
  `teks` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('draf','diperiksa_sistem','selesai_ditinjau') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draf',
  `diperiksa_pada` datetime DEFAULT NULL,
  `cakupan_pembanding` text COLLATE utf8mb4_unicode_ci,
  `peninjau` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ditinjau_pada` datetime DEFAULT NULL,
  `catatan_peninjau` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `naskah_hukum_produk_hukum_id_fk` (`produk_hukum_id`),
  KEY `naskah_hukum_status_idx` (`village_id`,`status`),
  KEY `naskah_hukum_created_by_index` (`created_by`),
  CONSTRAINT `naskah_hukum_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `naskah_hukum_produk_hukum_id_fk` FOREIGN KEY (`produk_hukum_id`) REFERENCES `produk_hukum` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `naskah_hukum` DISABLE KEYS */;
/*!40000 ALTER TABLE `naskah_hukum` ENABLE KEYS */;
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
CREATE TABLE `notulen` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `jenis` enum('musyawarah_desa','musrenbang','rapat_bpd','rapat_pemerintah_desa','berita_acara','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal` date NOT NULL,
  `tempat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `judul` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pimpinan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `peserta` int DEFAULT NULL,
  `perempuan` int DEFAULT NULL,
  `pembahasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `keputusan` text COLLATE utf8mb4_unicode_ci,
  `tindak_lanjut` text COLLATE utf8mb4_unicode_ci,
  `berkas` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notulen_tanggal_idx` (`village_id`,`tanggal`),
  KEY `notulen_created_by_index` (`created_by`),
  CONSTRAINT `notulen_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `notulen` DISABLE KEYS */;
/*!40000 ALTER TABLE `notulen` ENABLE KEYS */;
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
CREATE TABLE `pejabat_desa` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lembaga` enum('pemerintah_desa','bpd') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pemerintah_desa',
  `jabatan` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nip` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `niap` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `pendidikan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_sk` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_sk` date DEFAULT NULL,
  `akhir_jabatan` date DEFAULT NULL,
  `boleh_tanda_tangan` tinyint(1) NOT NULL DEFAULT '0',
  `gambar_ttd` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pejabat_desa_desa_fk` (`village_id`),
  KEY `pejabat_desa_created_by_index` (`created_by`),
  CONSTRAINT `pejabat_desa_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `pejabat_desa` DISABLE KEYS */;
/*!40000 ALTER TABLE `pejabat_desa` ENABLE KEYS */;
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
CREATE TABLE `pemeliharaan_perangkat` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `perangkat_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jenis` enum('pemeriksaan','kalibrasi','penggantian_baterai','penggantian_suku_cadang','pembaruan_firmware') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tindakan` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `petugas` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `biaya` decimal(18,2) NOT NULL DEFAULT '0.00',
  `berikutnya` date DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pemeliharaan_perangkat_perangkat_id_fk` (`perangkat_id`),
  KEY `pemeliharaan_perangkat_tanggal_idx` (`village_id`,`tanggal`),
  KEY `pemeliharaan_perangkat_created_by_index` (`created_by`),
  CONSTRAINT `pemeliharaan_perangkat_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pemeliharaan_perangkat_perangkat_id_fk` FOREIGN KEY (`perangkat_id`) REFERENCES `perangkat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `pemeliharaan_perangkat` DISABLE KEYS */;
/*!40000 ALTER TABLE `pemeliharaan_perangkat` ENABLE KEYS */;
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
CREATE TABLE `pendidikan_nonformal` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('paket_a','paket_b','paket_c','kursus','keagamaan','pelatihan_kerja') COLLATE utf8mb4_unicode_ci NOT NULL,
  `penyelenggara` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `peserta` int NOT NULL DEFAULT '0',
  `mulai` date DEFAULT NULL,
  `selesai` date DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pendidikan_nonformal_desa_fk` (`village_id`),
  KEY `pendidikan_nonformal_created_by_index` (`created_by`),
  CONSTRAINT `pendidikan_nonformal_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `pendidikan_nonformal` DISABLE KEYS */;
/*!40000 ALTER TABLE `pendidikan_nonformal` ENABLE KEYS */;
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
  KEY `penduduk_desa_hapus_index` (`village_id`,`deleted_at`),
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
  `simulasi` tinyint(1) NOT NULL DEFAULT '0',
  `terakhir_terlihat` datetime DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `kelompok` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `versi_firmware` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
CREATE TABLE `pertanyaan_survei` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `survei_id` bigint unsigned NOT NULL,
  `urutan` int NOT NULL DEFAULT '1',
  `pertanyaan` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('pilihan','skala','isian') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pilihan',
  `pilihan` text COLLATE utf8mb4_unicode_ci,
  `wajib` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pertanyaan_survei_desa_fk` (`village_id`),
  KEY `pertanyaan_survei_survei_id_fk` (`survei_id`),
  KEY `pertanyaan_survei_created_by_index` (`created_by`),
  CONSTRAINT `pertanyaan_survei_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pertanyaan_survei_survei_id_fk` FOREIGN KEY (`survei_id`) REFERENCES `survei` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `pertanyaan_survei` DISABLE KEYS */;
/*!40000 ALTER TABLE `pertanyaan_survei` ENABLE KEYS */;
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
CREATE TABLE `pinjaman_buku` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nomor` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `buku_pustaka_id` bigint unsigned NOT NULL,
  `anggota_pustaka_id` bigint unsigned NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `jatuh_tempo` date NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `status` enum('dipinjam','dikembalikan','hilang') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dipinjam',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pinjaman_buku_nomor_unik` (`village_id`,`nomor`),
  KEY `pinjaman_buku_buku_pustaka_id_fk` (`buku_pustaka_id`),
  KEY `pinjaman_buku_anggota_pustaka_id_fk` (`anggota_pustaka_id`),
  KEY `pinjaman_buku_tanggal_idx` (`village_id`,`tanggal_pinjam`),
  KEY `pinjaman_buku_status_idx` (`village_id`,`status`),
  KEY `pinjaman_buku_created_by_index` (`created_by`),
  CONSTRAINT `pinjaman_buku_anggota_pustaka_id_fk` FOREIGN KEY (`anggota_pustaka_id`) REFERENCES `anggota_pustaka` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pinjaman_buku_buku_pustaka_id_fk` FOREIGN KEY (`buku_pustaka_id`) REFERENCES `buku_pustaka` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pinjaman_buku_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `pinjaman_buku` DISABLE KEYS */;
/*!40000 ALTER TABLE `pinjaman_buku` ENABLE KEYS */;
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
CREATE TABLE `produk_hukum` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `jenis` enum('peraturan_desa','peraturan_bersama','peraturan_kepala_desa','keputusan_kepala_desa','keputusan_bpd') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun` int NOT NULL,
  `tentang` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `uraian` text COLLATE utf8mb4_unicode_ci,
  `tanggal_musyawarah` date DEFAULT NULL,
  `tanggal_kesepakatan_bpd` date DEFAULT NULL,
  `tanggal_evaluasi` date DEFAULT NULL,
  `tanggal_ditetapkan` date DEFAULT NULL,
  `tanggal_diundangkan` date DEFAULT NULL,
  `nomor_lembaran` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dilaporkan_pada` date DEFAULT NULL,
  `tahap` enum('rancangan','konsultasi_publik','pembahasan_bpd','evaluasi','ditetapkan','diundangkan','dicabut') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'rancangan',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `berkas` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `produk_hukum_tanggal_idx` (`village_id`,`tanggal_ditetapkan`),
  KEY `produk_hukum_created_by_index` (`created_by`),
  CONSTRAINT `produk_hukum_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `produk_hukum` DISABLE KEYS */;
/*!40000 ALTER TABLE `produk_hukum` ENABLE KEYS */;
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
CREATE TABLE `regulasi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_singkat` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('uud','uu_perppu','pp','perpres','perda_provinsi','perda_kabupaten','peraturan_menteri','peraturan_lembaga','peraturan_kepala_daerah','peraturan_desa','putusan_pengadilan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun` int NOT NULL,
  `tentang` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_berlaku` date DEFAULT NULL,
  `status` enum('berlaku','diubah','dicabut_sebagian','dicabut','belum_diperiksa') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_diperiksa',
  `status_diperiksa_pada` date DEFAULT NULL,
  `sumber_url` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `versi_teks` int NOT NULL DEFAULT '0',
  `jumlah_ketentuan` int NOT NULL DEFAULT '0',
  `sidik_teks` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `teks_dimuat_pada` datetime DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `regulasi_nama_singkat_unik` (`nama_singkat`),
  KEY `regulasi_status_idx` (`status`),
  KEY `regulasi_created_by_index` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `regulasi` DISABLE KEYS */;
/*!40000 ALTER TABLE `regulasi` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `riwayat_insiden` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `insiden_id` bigint unsigned NOT NULL,
  `peristiwa` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `oleh` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `riwayat_insiden_desa_fk` (`village_id`),
  KEY `riwayat_insiden_insiden_id_fk` (`insiden_id`),
  KEY `riwayat_insiden_created_by_index` (`created_by`),
  CONSTRAINT `riwayat_insiden_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `riwayat_insiden_insiden_id_fk` FOREIGN KEY (`insiden_id`) REFERENCES `insiden` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `riwayat_insiden` DISABLE KEYS */;
/*!40000 ALTER TABLE `riwayat_insiden` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `riwayat_jabatan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `pejabat_desa_id` bigint unsigned NOT NULL,
  `jabatan` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_sk` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mulai` date NOT NULL,
  `selesai` date DEFAULT NULL,
  `keterangan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `riwayat_jabatan_pejabat_desa_id_fk` (`pejabat_desa_id`),
  KEY `riwayat_jabatan_tanggal_idx` (`village_id`,`mulai`),
  KEY `riwayat_jabatan_created_by_index` (`created_by`),
  CONSTRAINT `riwayat_jabatan_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `riwayat_jabatan_pejabat_desa_id_fk` FOREIGN KEY (`pejabat_desa_id`) REFERENCES `pejabat_desa` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `riwayat_jabatan` DISABLE KEYS */;
/*!40000 ALTER TABLE `riwayat_jabatan` ENABLE KEYS */;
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
CREATE TABLE `riwayat_surat` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `surat_desa_id` bigint unsigned NOT NULL,
  `status` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `oleh` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `riwayat_surat_surat_desa_id_fk` (`surat_desa_id`),
  KEY `riwayat_surat_status_idx` (`village_id`,`status`),
  KEY `riwayat_surat_created_by_index` (`created_by`),
  CONSTRAINT `riwayat_surat_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `riwayat_surat_surat_desa_id_fk` FOREIGN KEY (`surat_desa_id`) REFERENCES `surat_desa` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `riwayat_surat` DISABLE KEYS */;
/*!40000 ALTER TABLE `riwayat_surat` ENABLE KEYS */;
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
INSERT INTO `sdgs_goals` (`id`, `versi_id`, `nomor`, `kode`, `nama`, `pilar`, `ikon`, `deskripsi`, `bobot`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,1,1,'kemiskinan','Desa Tanpa Kemiskinan',NULL,'wallet2',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(2,1,2,'kelaparan','Desa Tanpa Kelaparan',NULL,'basket',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(3,1,3,'sehat','Desa Sehat dan Sejahtera',NULL,'heart-pulse',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(4,1,4,'pendidikan','Pendidikan Desa Berkualitas',NULL,'mortarboard',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(5,1,5,'perempuan','Keterlibatan Perempuan Desa',NULL,'gender-female',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(6,1,6,'air','Desa Layak Air Bersih dan Sanitasi',NULL,'droplet',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(7,1,7,'energi','Desa Berenergi Bersih dan Terbarukan',NULL,'lightning-charge',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(8,1,8,'ekonomi','Pertumbuhan Ekonomi Desa Merata',NULL,'graph-up-arrow',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(9,1,9,'infrastruktur','Infrastruktur dan Inovasi Desa Sesuai Kebutuhan',NULL,'building-gear',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(10,1,10,'kesenjangan','Desa Tanpa Kesenjangan',NULL,'distribute-vertical',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(11,1,11,'permukiman','Kawasan Permukiman Desa Aman dan Nyaman',NULL,'houses',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(12,1,12,'konsumsi','Konsumsi dan Produksi Desa Sadar Lingkungan',NULL,'recycle',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(13,1,13,'iklim','Desa Tanggap Perubahan Iklim',NULL,'cloud-sun',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(14,1,14,'laut','Desa Peduli Lingkungan Laut',NULL,'water',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(15,1,15,'darat','Desa Peduli Lingkungan Darat',NULL,'tree',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(16,1,16,'damai','Desa Damai Berkeadilan',NULL,'shield-check',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(17,1,17,'kemitraan','Kemitraan untuk Pembangunan Desa',NULL,'people',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(18,1,18,'kelembagaan','Kelembagaan Desa Dinamis dan Budaya Desa Adaptif',NULL,'bank',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(19,2,1,'kemiskinan','Desa Tanpa Kemiskinan','Pembangunan sosial','wallet2',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(20,2,2,'kelaparan','Desa Tanpa Kelaparan','Pembangunan sosial','basket',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(21,2,3,'sehat','Desa Sehat dan Sejahtera','Pembangunan sosial','heart-pulse',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(22,2,4,'pendidikan','Pendidikan Desa Berkualitas','Pembangunan sosial','mortarboard',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(23,2,5,'perempuan','Keterlibatan Perempuan Desa','Pembangunan sosial','gender-female',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(24,2,6,'air','Air Minum dan Sanitasi Aman','Pembangunan lingkungan','droplet',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(25,2,7,'energi','Desa Berenergi Bersih dan Terbarukan','Pembangunan ekonomi','lightning-charge',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(26,2,8,'ekonomi','Pertumbuhan Ekonomi Desa Merata','Pembangunan ekonomi','graph-up-arrow',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(27,2,9,'infrastruktur','Infrastruktur dan Inovasi Desa Sesuai Kebutuhan','Pembangunan ekonomi','building-gear',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(28,2,10,'kesenjangan','Desa Tanpa Kesenjangan','Pembangunan ekonomi','distribute-vertical',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(29,2,11,'permukiman','Kawasan Permukiman Desa Aman dan Nyaman','Pembangunan lingkungan','houses',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(30,2,12,'konsumsi','Konsumsi dan Produksi Desa Sadar Lingkungan','Pembangunan lingkungan','recycle',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(31,2,13,'iklim','Desa Tanggap Perubahan Iklim','Pembangunan lingkungan','cloud-sun',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(32,2,14,'laut','Desa Peduli Lingkungan Laut','Pembangunan lingkungan','water',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(33,2,15,'darat','Desa Peduli Lingkungan Darat','Pembangunan lingkungan','tree',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(34,2,16,'damai','Desa Damai Berkeadilan','Pembangunan hukum dan tata kelola','shield-check',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(35,2,17,'kemitraan','Kemitraan untuk Pembangunan Desa','Pembangunan ekonomi','people',NULL,1.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL);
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
INSERT INTO `sdgs_indicator_versions` (`id`, `kode`, `nama`, `regulasi`, `sumber_url`, `tahun_mulai`, `tahun_akhir`, `metode`, `catatan`, `terkunci`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,'SDGS-2020','SDGs Desa 18 tujuan','Permendesa PDTT Nomor 13 Tahun 2020 dan Nomor 21 Tahun 2020','https://peraturan.bpk.go.id/Details/199685/permendesa-pdtt-no-21-tahun-2020',2020,2025,'Metode internal Smart Village AI. Indikator naik: nilai dibagi target. Indikator turun: jarak nilai terhadap batas terburuk. Indikator ada/tidak: 100 atau 0. Skor tujuan adalah rata-rata tertimbang indikator yang terisi, dan skor desa adalah rata-rata tertimbang tujuan. Bukan skor resmi pemerintah.','Indikator dan target disalin dari Lampiran I Rancangan Peraturan Bupati Cirebon tentang RPJM Desa dan RKP Desa (Agustus 2025), sumber sekunder: https://jdih.cirebonkab.go.id/storage/app/uploads/public/rap/erb/up_/raperbup_rpjmdesa_dan_rkpdesa_6_agust_2025.pdf. Tujuan ke-18 belum memiliki indikator terverifikasi.',0,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(2,'SDGS-2025','SDGs Desa 17 tujuan','Permendesa PDT Nomor 13 Tahun 2025, Pasal 106 dan 107','https://peraturan.bpk.go.id/Download/405906/Permen%20Desa_dan_PDT_Nomor_13_Tahun_2025.pdf',2025,NULL,'Metode internal Smart Village AI. Indikator naik: nilai dibagi target. Indikator turun: jarak nilai terhadap batas terburuk. Indikator ada/tidak: 100 atau 0. Skor tujuan adalah rata-rata tertimbang indikator yang terisi, dan skor desa adalah rata-rata tertimbang tujuan. Bukan skor resmi pemerintah.','Tujuan dan pilar disalin dari batang tubuh peraturan. Lampiran indikatornya belum terbaca sehingga indikator tidak diisi. Tambahkan dari naskah resmi, atau salin dari versi 2020 bila pemerintah desa memutuskan memakainya sementara.',0,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL);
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
INSERT INTO `sdgs_indicators` (`id`, `goal_id`, `kode`, `nama`, `subindikator`, `satuan`, `arah`, `target`, `batas_terburuk`, `bobot`, `rumus`, `sumber_data`, `sumber_target`, `pemetaan`, `aktif`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,1,'1.1','Tingkat kemiskinan Desa',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen','keluarga.miskin',1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(2,1,'1.2','Warga peserta Sistem Jaminan Sosial Nasional',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(3,1,'1.3','Keluarga miskin penerima bantuan sosial',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen','keluarga.miskin_bansos',1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(4,1,'1.4','Keluarga miskin mendapat layanan kesehatan, pendidikan, air bersih, dan hunian layak',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(5,1,'1.5','Keluarga miskin korban bencana yang ditangani',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(6,2,'2.1','Prevalensi kurang gizi, kurus, stunting, dan anemia',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen','balita.gizi',1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(7,2,'2.2','Bayi mendapat ASI eksklusif',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(8,2,'2.3','Kawasan pertanian pangan berkelanjutan',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(9,3,'3.1','Warga peserta BPJS Kesehatan',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen','penduduk.bpjs_kesehatan',1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(10,3,'3.2','Persalinan di fasilitas kesehatan oleh tenaga terampil',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(11,3,'3.3','Bayi mendapat imunisasi dasar lengkap',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(12,3,'3.4','RT yang mencapai eliminasi malaria, kusta, dan filariasis',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(13,3,'3.5','Posyandu yang menangani kesehatan jiwa',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(14,3,'3.6','Korban NAPZA yang ditangani',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(15,3,'3.7','Pasangan menikah usia 18-49 tahun memakai kontrasepsi',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(16,3,'3.8','Kebutuhan pelayanan kesehatan yang tidak terpenuhi',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(17,3,'3.9','Prevalensi HIV, TBC, hipertensi, obesitas, dan narkoba',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(18,3,'3.10','Perokok di bawah 18 tahun',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(19,3,'3.11','Korban mati dan luka berat akibat kecelakaan lalu lintas',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(20,3,'3.12','Angka kematian ibu',NULL,'per 100.000 kelahiran hidup','turun',0.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(21,3,'3.13','Angka kematian bayi',NULL,'per 1.000 kelahiran hidup','turun',0.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(22,3,'3.14','Angka kelahiran pada usia 15-19 tahun',NULL,'per 1.000 perempuan','turun',0.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(23,3,'3.15','Total fertility rate',NULL,'anak per perempuan','turun',1.5000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(24,4,'4.1','Akses ke SD, SMP, dan SMA terakreditasi minimal B',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(25,4,'4.2','Akses ke pesantren',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(26,4,'4.3','Angka partisipasi kasar',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(27,4,'4.4','Angka partisipasi murni',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(28,4,'4.5','Penduduk di atas 15 tahun yang melek aksara',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(29,4,'4.6','Rata-rata lama sekolah penduduk di atas 20 tahun',NULL,'tahun','naik',12.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(30,4,'4.7','Taman bacaan masyarakat atau perpustakaan Desa',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(31,5,'5.1','Perdes atau SK Kades yang responsif gender',NULL,'%','naik',30.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(32,5,'5.2','Perdes atau SK Kades tentang layanan KB dan kesehatan reproduksi',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(33,5,'5.3','Kekerasan terhadap anak perempuan',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(34,5,'5.4','Kebutuhan KB yang tidak terpenuhi',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(35,5,'5.5','Kasus kekerasan terhadap perempuan yang mendapat layanan',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(36,5,'5.6','Angka partisipasi kasar SMA dan sederajat bagi perempuan',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(37,5,'5.7','Pasangan usia subur yang memahami sedikitnya empat metode kontrasepsi',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(38,5,'5.8','Median usia kawin pertama perempuan',NULL,'tahun','naik',18.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(39,5,'5.9','Perempuan pada BPD dan perangkat Desa',NULL,'%','naik',30.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(40,5,'5.10','Perempuan yang hadir pada musyawarah Desa',NULL,'%','naik',30.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(41,6,'6.1','Keluarga dengan air minum dan sanitasi layak',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen','keluarga.air_sanitasi',1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(42,6,'6.2','Keluarga yang terlayani air baku',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(43,6,'6.3','Keluarga pengguna fasilitas air limbah',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(44,6,'6.4','RT dengan kualitas sumber air yang baik',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(45,6,'6.5','Perdes tentang air tanah dan sumber daya air',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(46,6,'6.6','Pengurangan ongkos air untuk irigasi',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(47,6,'6.7','Perdes tentang pelestarian aliran sungai',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(48,6,'6.8','Informasi hidrologi dan klimatologi',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(49,6,'6.9','Informasi sumber daya air',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(50,6,'6.10','Penanaman pohon atau pengerukan sungai',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(51,7,'7.1','Keluarga pengguna listrik lebih dari 1.200 kWh per kapita',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(52,7,'7.2','Keluarga memasak dengan gas atau sampah kayu',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(53,7,'7.3','Bauran energi terbarukan',NULL,'%','naik',60.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(54,7,'7.4','Pengguna minyak bumi',NULL,'%','turun',50.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(55,8,'8.1','PDB Desa rata-rata per kapita',NULL,'juta rupiah','naik',30.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(56,8,'8.2','Pekerja sektor formal',NULL,'%','naik',51.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(57,8,'8.3','Akses permodalan formal',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(58,8,'8.4','Tingkat pengangguran terbuka',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen','penduduk.pengangguran',1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(59,8,'8.5','Penganggur yang terserap Padat Karya Tunai Desa',NULL,'%','naik',50.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(60,8,'8.6','Angkatan kerja baru yang dilatih',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(61,8,'8.7','Tempat kerja dengan fasilitas kesehatan dan keamanan',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(62,8,'8.8','Kontribusi wisata pada PDB Desa',NULL,'%','naik',8.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(63,9,'9.1','Jalan Desa dalam kondisi baik',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(64,9,'9.2','Dermaga dalam kondisi baik',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(65,9,'9.3','Inovasi Desa yang tercatat',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(66,9,'9.4','Kontribusi industri pengolahan pada PDB Desa',NULL,'%','naik',8.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(67,9,'9.5','Industri yang mencemari udara',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(68,10,'10.1','Koefisien Gini Desa',NULL,'indeks','turun',0.2000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(69,10,'10.2','Tingkat kemiskinan',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen','keluarga.miskin',1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(70,10,'10.3','Indeks kebebasan sipil',NULL,'indeks','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(71,10,'10.4','Pekerja peserta BPJS Ketenagakerjaan',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(72,10,'10.5','Perdes tentang pelindungan pekerja migran',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(73,11,'11.1','Rumah kumuh',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(74,11,'11.2','RT dengan pengamanan swakarsa',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(75,11,'11.3','Budaya lokal yang dilestarikan',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(76,11,'11.4','Keluarga yang mengelola sampah',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(77,11,'11.5','Pengguna transportasi umum',NULL,'%','naik',50.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(78,11,'11.6','Keluarga yang pindah ke kota',NULL,'%','turun',15.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(79,11,'11.7','Keterlibatan swasta dan organisasi masyarakat',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(80,11,'11.8','Peringatan dini bencana',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(81,11,'11.9','Taman atau lapangan Desa',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(82,11,'11.10','Indeks risiko bencana',NULL,'indeks','turun',0.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(83,12,'12.1','Perdes tentang usaha yang tidak mencemari dan pengelolaan limbah',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(84,12,'12.2','Unit pengolah sampah',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(85,13,'13.1','Indeks risiko bencana',NULL,'indeks','turun',0.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(86,13,'13.2','RT yang melakukan mitigasi bencana',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(87,14,'14.1','Perdes tentang tata ruang laut',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(88,14,'14.2','Penangkapan ikan dalam batas wajar',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(89,14,'14.3','Kawasan konservasi perairan',NULL,'%','naik',33.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(90,14,'14.4','Penangkapan ikan ilegal',NULL,'kejadian','turun',0.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(91,15,'15.1','Perdes tentang keanekaragaman hayati',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(92,15,'15.2','Lahan terbuka hijau',NULL,'%','naik',33.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(93,15,'15.3','Hutan rusak dan lahan kritis',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(94,15,'15.4','Lahan gambut yang direstorasi',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(95,15,'15.5','Pelaku perusakan lingkungan yang diproses hukum',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(96,15,'15.6','Peningkatan populasi satwa terancam',NULL,'%','naik',50.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(97,16,'16.1','Kriminalitas, perkelahian, KDRT, dan kekerasan anak',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(98,16,'16.2','Pekerja anak',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(99,16,'16.3','Perdagangan manusia',NULL,'%','turun',0.0000,100.0000,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(100,16,'16.4','Gotong royong lintas golongan',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(101,16,'16.5','Pengadaan barang dan jasa Desa terbuka',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(102,16,'16.6','Laporan pertanggungjawaban diterima musyawarah Desa',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(103,16,'16.7','Susunan organisasi Desa sesuai peraturan',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(104,16,'16.8','Dokumen Desa dapat diakses dalam satu hari',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(105,16,'16.9','Perempuan pada BPD dan perangkat Desa',NULL,'%','naik',30.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(106,16,'16.10','Indeks demokrasi Desa',NULL,'indeks','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(107,16,'16.11','Anak yang memiliki akta kelahiran',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(108,16,'16.12','Aduan SARA yang ditangani',NULL,'%','naik',100.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(109,17,'17.1','Rasio pajak terhadap PDB Desa',NULL,'%','naik',12.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(110,17,'17.2','Kerja sama Desa',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(111,17,'17.3','Jaringan internet',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(112,17,'17.4','Ekspor produk Desa meningkat',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(113,17,'17.5','Informasi sosial dan ekonomi Desa terbuka',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(114,17,'17.6','Statistik Desa tersedia setiap tahun',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(115,17,'17.7','Data SDGs Desa diperbarui setiap tahun',NULL,'ada/tidak','ada',1.0000,NULL,1.0000,NULL,NULL,'Transkripsi sekunder, lihat catatan versi instrumen',NULL,1,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL);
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
CREATE TABLE `surat_desa` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nomor_permohonan` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_surat_id` bigint unsigned NOT NULL,
  `penduduk_id` bigint unsigned DEFAULT NULL,
  `pemohon` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik` text COLLATE utf8mb4_unicode_ci,
  `kontak` text COLLATE utf8mb4_unicode_ci,
  `keperluan` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `data_isian` longtext COLLATE utf8mb4_unicode_ci,
  `tanggal` date NOT NULL,
  `saluran` enum('loket','portal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'loket',
  `status` enum('diajukan','diverifikasi','terbit','ditolak','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diajukan',
  `nomor_surat` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_urut` int DEFAULT NULL,
  `tahun` int DEFAULT NULL,
  `terbit_pada` datetime DEFAULT NULL,
  `berlaku_sampai` date DEFAULT NULL,
  `penandatangan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jabatan_penandatangan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verifikator_id` int DEFAULT NULL,
  `penyetuju_id` int DEFAULT NULL,
  `catatan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `isi_terbit` longtext COLLATE utf8mb4_unicode_ci,
  `sidik_isi` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_lacak` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `surat_desa_nomor_permohonan_unik` (`village_id`,`nomor_permohonan`),
  UNIQUE KEY `surat_desa_nomor_surat_unik` (`village_id`,`nomor_surat`),
  UNIQUE KEY `surat_desa_token_unik` (`village_id`,`token`),
  UNIQUE KEY `surat_desa_urut_unik` (`village_id`,`tahun`,`nomor_urut`),
  KEY `surat_desa_jenis_surat_id_fk` (`jenis_surat_id`),
  KEY `surat_desa_penduduk_id_fk` (`penduduk_id`),
  KEY `surat_desa_tanggal_idx` (`village_id`,`tanggal`),
  KEY `surat_desa_status_idx` (`village_id`,`status`),
  KEY `surat_desa_created_by_index` (`created_by`),
  CONSTRAINT `surat_desa_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `surat_desa_jenis_surat_id_fk` FOREIGN KEY (`jenis_surat_id`) REFERENCES `jenis_surat` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `surat_desa_penduduk_id_fk` FOREIGN KEY (`penduduk_id`) REFERENCES `penduduk` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `surat_desa` DISABLE KEYS */;
/*!40000 ALTER TABLE `surat_desa` ENABLE KEYS */;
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
CREATE TABLE `survei` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `judul` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pengantar` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `mulai` date NOT NULL,
  `sampai` date NOT NULL,
  `status` enum('draf','terbit','ditutup') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draf',
  `hasil_publik` tinyint(1) NOT NULL DEFAULT '0',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `survei_status_idx` (`village_id`,`status`),
  KEY `survei_created_by_index` (`created_by`),
  CONSTRAINT `survei_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `survei` DISABLE KEYS */;
/*!40000 ALTER TABLE `survei` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `tanah_desa` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `buku` enum('tanah_kas_desa','tanah_di_desa') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_bukti` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `luas_m2` decimal(14,2) NOT NULL,
  `status_hak` enum('hak_milik','hak_guna_bangunan','hak_pakai','hak_guna_usaha','hak_pengelolaan','wakaf','belum_bersertifikat','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `penggunaan` enum('sawah','ladang','kebun','perumahan','perdagangan','perkantoran','fasilitas_umum','hutan','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tanah_desa_desa_fk` (`village_id`),
  KEY `tanah_desa_created_by_index` (`created_by`),
  CONSTRAINT `tanah_desa_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `tanah_desa` DISABLE KEYS */;
/*!40000 ALTER TABLE `tanah_desa` ENABLE KEYS */;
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
CREATE TABLE `temuan_hukum` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `naskah_hukum_id` bigint unsigned NOT NULL,
  `bagian` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kutipan` text COLLATE utf8mb4_unicode_ci,
  `kategori` enum('potensi_konflik_vertikal','potensi_konflik_horizontal','potensi_kelebihan_kewenangan','tumpang_tindih','ketidakjelasan','struktur','rujukan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `ketentuan_id` bigint unsigned DEFAULT NULL,
  `uraian` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `metode` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kemiripan` decimal(14,4) DEFAULT NULL,
  `keyakinan` enum('rendah','sedang','tinggi') COLLATE utf8mb4_unicode_ci NOT NULL,
  `keputusan` enum('belum','diterima','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `diputus_oleh` int DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `temuan_hukum_desa_fk` (`village_id`),
  KEY `temuan_hukum_naskah_hukum_id_fk` (`naskah_hukum_id`),
  KEY `temuan_hukum_ketentuan_id_fk` (`ketentuan_id`),
  KEY `temuan_hukum_created_by_index` (`created_by`),
  CONSTRAINT `temuan_hukum_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `temuan_hukum_ketentuan_id_fk` FOREIGN KEY (`ketentuan_id`) REFERENCES `ketentuan` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `temuan_hukum_naskah_hukum_id_fk` FOREIGN KEY (`naskah_hukum_id`) REFERENCES `naskah_hukum` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `temuan_hukum` DISABLE KEYS */;
/*!40000 ALTER TABLE `temuan_hukum` ENABLE KEYS */;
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
CREATE TABLE `usulan_penduduk` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `jenis` enum('kelahiran','kematian','kedatangan','kepindahan','perubahan_data') COLLATE utf8mb4_unicode_ci NOT NULL,
  `penduduk_id` bigint unsigned DEFAULT NULL,
  `keluarga_id` bigint unsigned DEFAULT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik` text COLLATE utf8mb4_unicode_ci,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tempat_lahir` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `nama_ayah` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_ibu` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pekerjaan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `dusun` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_peristiwa` date NOT NULL,
  `dasar` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `berkas` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('diajukan','disetujui','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diajukan',
  `diputus_oleh` int DEFAULT NULL,
  `diputus_pada` datetime DEFAULT NULL,
  `alasan` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `usulan_penduduk_penduduk_id_fk` (`penduduk_id`),
  KEY `usulan_penduduk_keluarga_id_fk` (`keluarga_id`),
  KEY `usulan_penduduk_tanggal_idx` (`village_id`,`tanggal_peristiwa`),
  KEY `usulan_penduduk_status_idx` (`village_id`,`status`),
  KEY `usulan_penduduk_created_by_index` (`created_by`),
  CONSTRAINT `usulan_penduduk_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `usulan_penduduk_keluarga_id_fk` FOREIGN KEY (`keluarga_id`) REFERENCES `keluarga` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `usulan_penduduk_penduduk_id_fk` FOREIGN KEY (`penduduk_id`) REFERENCES `penduduk` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `usulan_penduduk` DISABLE KEYS */;
/*!40000 ALTER TABLE `usulan_penduduk` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `usulan_warga` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `nomor` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `judul` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bidang` enum('pemerintahan','pembangunan','pembinaan','pemberdayaan','lingkungan','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `uraian` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pengusul` text COLLATE utf8mb4_unicode_ci,
  `kontak` text COLLATE utf8mb4_unicode_ci,
  `dukungan` int NOT NULL DEFAULT '0',
  `status` enum('masuk','dipertimbangkan','diterima','tidak_dilanjutkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'masuk',
  `tanggapan` text COLLATE utf8mb4_unicode_ci,
  `publik` tinyint(1) NOT NULL DEFAULT '0',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `usulan_warga_nomor_unik` (`village_id`,`nomor`),
  KEY `usulan_warga_status_idx` (`village_id`,`status`),
  KEY `usulan_warga_created_by_index` (`created_by`),
  CONSTRAINT `usulan_warga_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `usulan_warga` DISABLE KEYS */;
/*!40000 ALTER TABLE `usulan_warga` ENABLE KEYS */;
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
INSERT INTO `village_index_dimensions` (`id`, `version_id`, `urutan`, `kode`, `nama`, `skor_maks`, `bobot`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,1,1,'IKS','Indeks Ketahanan Sosial',1.0000,33.3333,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(2,1,2,'IKE','Indeks Ketahanan Ekonomi',1.0000,33.3333,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(3,1,3,'IKL','Indeks Ketahanan Lingkungan',1.0000,33.3333,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(4,2,1,'D1','Layanan Dasar',170.0000,26.7700,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(5,2,2,'D2','Sosial',85.0000,13.3900,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(6,2,3,'D3','Ekonomi',160.0000,25.2000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(7,2,4,'D4','Lingkungan',90.0000,14.1700,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(8,2,5,'D5','Aksesibilitas',50.0000,7.8700,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(9,2,6,'D6','Tata Kelola Pemerintahan Desa',80.0000,12.6000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL);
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
INSERT INTO `village_index_indicators` (`id`, `dimension_id`, `urutan`, `subdimensi`, `indikator`, `pertanyaan`, `opsi`, `skor_maks`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,4,1,'Pendidikan','1. Akses Terhadap PAUD/TK/Sederajat','Ketersediaan','{\"1\": \"Tidak ada PAUD/TK/Sederajat\", \"2\": \"Terdapat 1 PAUD/TK/Sederajat\", \"3\": \"Terdapat 2 PAUD/TK/Sederajat\", \"4\": \"Terdapat 3-4 PAUD/TK/Sederajat\", \"5\": \"PAUD/TK/Sederajat\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(2,4,2,'Pendidikan','1. Akses Terhadap PAUD/TK/Sederajat','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >0,5 Km, waktu >1-3 menit, transportasi tidak ada; jarak >0,5 Km, waktu >3 menit, transportasi ada; jarak >0,5 Km, waktu >3 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,1-0,5 Km, waktu >1-3 menit, transportasi tidak ada; jarak >0,1-0,5 Km, waktu >3 menit, transportasi tidak ada; jarak >0,5 Km, waktu 0-1 menit, transportasi tidak ada; jarak >0,5 Km, waktu >0-1 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-0,1 Km, waktu >3 menit, transportasi tidak ada; jarak >0,1-0,5 Km, waktu >1-3 menit, transportasi ada; jarak >0,1-0,5 Km, waktu >3 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,1 Km, waktu >1-3 menit, transportasi tidak ada; jarak >0,1-0,5 Km, waktu 0-1 menit, transportasi ada; jarak >0,1-0,5 Km, waktu 0-1 menit, transportasi tidak ada; jarak >0,5 Km, waktu 0-1 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,1 Km, waktu 0-1 menit, transportasi ada; jarak 0-0,1 Km, waktu 0-1 menit, transportasi tidak ada; jarak 0-0,1 Km, waktu >1-3 menit, transportasi ada; jarak 0-0,1 Km, waktu >3 menit, transportasi ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(3,4,3,'Pendidikan','1. Akses Terhadap PAUD/TK/Sederajat','Angka Partisipasi Murni (APM)','{\"1\": \"Mempunyai persentase 0-20%\", \"2\": \"Mempunyai persentase >20 - 40%\", \"3\": \"Mempunyai persentase >40 - 60%\", \"4\": \"Mempunyai persentase >60 - 80%\", \"5\": \"Mempunyai persentase >80 - 100%\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(4,4,4,'Pendidikan','2. Akses Terhadap SD/MI/Sederajat','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >0,5 Km, waktu >1-3 menit, transportasi tidak ada; jarak >0,5 Km, waktu >3 menit, transportasi ada; jarak >0,5 Km, waktu >3 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,15-0,5 Km, waktu >1-3 menit, transportasi tidak ada; jarak >0,15-0,5 Km, waktu >3 menit, transportasi tidak ada; jarak >0,5 Km, waktu 0-1 menit, transportasi tidak ada; jarak >0,5 Km, waktu >0-1 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-0,15 Km, waktu >3 menit, transportasi tidak ada; jarak >0,15-0,5 Km, waktu >1-3 menit, transportasi ada; jarak >0,15-0,5 Km, waktu >3 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,15 Km, waktu >1-3 menit, transportasi tidak ada; jarak >0,15-0,5 Km, waktu 0-1 menit, transportasi ada; jarak >0,15-0,5 Km, waktu 0-1 menit, transportasi tidak ada; jarak >0,5 Km, waktu 0-1 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,15 Km, waktu 0-1 menit, transportasi ada; jarak 0-0,15 Km, waktu 0-1 menit, transportasi tidak ada; jarak 0-0,15 Km, waktu >1-3 menit, transportasi ada; jarak 0-0,15 Km, waktu >3 menit, transportasi ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(5,4,5,'Pendidikan','2. Akses Terhadap SD/MI/Sederajat','Angka Partisipasi Murni (APM)','{\"1\": \"Mempunyai persentase 0-20%\", \"2\": \"Mempunyai persentase >20 - 40%\", \"3\": \"Mempunyai persentase >40 - 60%\", \"4\": \"Mempunyai persentase >60 - 80%\", \"5\": \"Mempunyai persentase >80 - 100%\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(6,4,6,'Pendidikan','3. Akses Terhadap SMP/MTs/Sederajat','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >2 Km, waktu >3-8 menit, transportasi tidak ada; jarak >2 Km, waktu >8 menit, transportasi ada; jarak >2 Km, waktu >8 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,5-2 Km, waktu >3-8 menit, transportasi tidak ada; jarak >0,5-2 Km, waktu >8 menit, transportasi tidak ada; jarak >2 Km, waktu 0-3 menit, transportasi tidak ada; jarak >2 Km, waktu >3-8 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-0,5 Km, waktu >8 menit, transportasi tidak ada; jarak >0,5-2 Km, waktu >3-8 menit, transportasi ada; jarak >0,5-2 Km, waktu >8 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,5 Km, waktu >3-8 menit, transportasi tidak ada; jarak >0,5-2 Km, waktu 0-3 menit, transportasi ada; jarak >0,5-2 Km, waktu 0-3 menit, transportasi tidak ada; jarak >2 Km, waktu 0-3 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,5 Km, waktu 0-3 menit, transportasi ada; jarak 0-0,5 Km, waktu 0-3 menit, transportasi tidak ada; jarak 0-0,5 Km, waktu >3-8 menit, transportasi ada; jarak 0-0,5 Km, waktu >8 menit, transportasi ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(7,4,7,'Pendidikan','3. Akses Terhadap SMP/MTs/Sederajat','Angka Partisipasi Murni (APM)','{\"1\": \"Mempunyai persentase 0-20%\", \"2\": \"Mempunyai persentase >20 - 40%\", \"3\": \"Mempunyai persentase >40 - 60%\", \"4\": \"Mempunyai persentase >60 - 80%\", \"5\": \"Mempunyai persentase >80 - 100%\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(8,4,8,'Pendidikan','4. Akses Terhadap SMA/SMK/MA/MAK/Sederajat','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >5 Km, waktu >5-15 menit, transportasi tidak ada; jarak >5 Km, waktu >15 menit, transportasi ada; jarak >5 Km, waktu >15 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >1-5 Km, waktu >5-15 menit, transportasi tidak ada; jarak >1-5 Km, waktu >15 menit, transportasi tidak ada; jarak >5 Km, waktu 0-5 menit, transportasi tidak ada; jarak >5 Km, waktu >5-15 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-1 Km, waktu >15 menit, transportasi tidak ada; jarak >1-5 Km, waktu >5-15 menit, transportasi ada; jarak >1-5 Km, waktu >15 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-1 Km, waktu >5-15 menit, transportasi tidak ada; jarak >1-5 Km, waktu 0-5 menit, transportasi ada; jarak >1-5 Km, waktu 0-5 menit, transportasi tidak ada; jarak >5 Km, waktu 0-5 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-1 Km, waktu 0-5 menit, transportasi ada; jarak 0-1 Km, waktu 0-5 menit, transportasi tidak ada; jarak 0-1 Km, waktu >5-15 menit, transportasi ada; jarak 0-1 Km, waktu >15 menit, transportasi ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(9,4,9,'Pendidikan','4. Akses Terhadap SMA/SMK/MA/MAK/Sederajat','Angka Partisipasi Murni (APM)','{\"1\": \"0-20%\", \"2\": \">20-40%\", \"3\": \">40-60%\", \"4\": \">60-80%\", \"5\": \">80%\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(10,4,10,'Kesehatan','5. Layanan Sarana Kesehatan','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >2 Km, waktu >3-8 menit, transportasi tidak ada; jarak >2 Km, waktu >8 menit, transportasi ada; jarak >2 Km, waktu >8 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,2-2 Km, waktu >3-8 menit, transportasi tidak ada; jarak >0,2-2 Km, waktu >8 menit, transportasi tidak ada; jarak >2 Km, waktu 0-3 menit, transportasi tidak ada; jarak >2 Km, waktu >3-8 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-0,5 Km, waktu >8 menit, transportasi tidak ada; jarak >0,5-2 Km, waktu >3-8 menit, transportasi ada; jarak >0,5-2 Km, waktu >8 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,5 Km, waktu >3-8 menit, transportasi tidak ada; jarak >0,5-2 Km, waktu 0-3 menit, transportasi ada; jarak >0,5-2 Km, waktu 0-3 menit, transportasi tidak ada; jarak >2 Km, waktu 0-3 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,5 Km, waktu 0-3 menit, transportasi ada; jarak 0-0,5 Km, waktu 0-3 menit, transportasi tidak ada; jarak 0-0,5 Km, waktu >3-8 menit, transportasi ada; jarak 0-0,5 Km, waktu >8 menit, transportasi ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(11,4,11,'Kesehatan','6. Fasilitas Kesehatan pos kesehatan Desa, pondok bersalin Desa, atau pos pelayanan terpadu','Ketersediaan','{\"1\": \"Tidak ada\", \"5\": \"Terdapat\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(12,4,12,'Kesehatan','6. Fasilitas Kesehatan pos kesehatan Desa, pondok bersalin Desa, atau pos pelayanan terpadu','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >5 Km, waktu >2-15 menit, transportasi tidak ada; jarak >5 Km, waktu >15 menit, transportasi ada; jarak >5 Km, waktu >15 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,3-5 Km, waktu >2-15 menit, transportasi tidak ada; jarak >0,3-5 Km, waktu >15 menit, transportasi tidak ada; jarak >5 Km, waktu 0-2 menit, transportasi tidak ada; jarak >5 Km, waktu >2-15 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-0,3 Km, waktu >15 menit, transportasi tidak ada; jarak >0,3-5 Km, waktu >2-15 menit, transportasi ada; jarak >0,3-5 Km, waktu >15 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,3 Km, waktu >2-15 menit, transportasi tidak ada; jarak >0,3-5 Km, waktu 0-2 menit, transportasi ada; jarak >0,3-5 Km, waktu 0-2 menit, transportasi tidak ada; jarak >5 Km, waktu 0-2 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,3 Km, waktu 0-2 menit, transportasi ada; jarak 0-0,3 Km, waktu 0-2 menit, transportasi tidak ada; jarak 0-0,3 Km, waktu >2-15 menit, transportasi ada; jarak 0-0,3 Km, waktu >15 menit, transportasi ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(13,4,13,'Kesehatan','7. Aktivitas Posyandu','Ketersediaan','{\"1\": \"Tidak ada Posyandu\", \"5\": \"Terdapat Posyandu\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(14,4,14,'Kesehatan','7. Aktivitas Posyandu','Jumlah Aktivitas Rutin','{\"1\": \"Tidak ada aktivitas\", \"2\": \"Rutin 1 kali per tahun\", \"3\": \"Rutin 2-4 kali per tahun\", \"4\": \"Rutin 5-7 kali per tahun\", \"5\": \"Rutin 8 kali atau lebih per tahun\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(15,4,15,'Kesehatan','7. Aktivitas Posyandu','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >3,5 Km, waktu >3-10 menit, transportasi tidak ada; jarak >3,5 Km, waktu >10 menit, transportasi ada; jarak >3,5 Km, waktu >10 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,5-3,5 Km, waktu >3-10 menit, transportasi tidak ada; jarak >0,5-3,5 Km, waktu >10 menit, transportasi tidak ada; jarak >3,5 Km, waktu 0-3 menit, transportasi tidak ada; jarak >3,5 Km, waktu >3-10 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-0,5 Km, waktu >10 menit, transportasi tidak ada; jarak >0,5-3,5 Km, waktu >3-10 menit, transportasi ada; jarak >0,5-3,5 Km, waktu >10 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,5 Km, waktu >3-10 menit, transportasi tidak ada; jarak >0,5-3,5 Km, waktu 0-3 menit, transportasi ada; jarak >0,5-3,5 Km, waktu 0-3 menit, transportasi tidak ada; jarak >3,5 Km, waktu 0-3 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,5 Km, waktu 0-3 menit, transportasi ada; jarak 0-0,5 Km, waktu 0-3 menit, transportasi tidak ada; jarak 0-0,5 Km, waktu >3-10 menit, transportasi ada; jarak 0-0,5 Km, waktu >10 menit, transportasi ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(16,4,16,'Kesehatan','8. Layanan Dokter','Ketersediaan Layanan Dokter','{\"1\": \"Tidak Tersedia Layanan\", \"5\": \"Tersedia Layanan\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(17,4,17,'Kesehatan','8. Layanan Dokter','Hari Operasional','{\"1\": \"Tidak memiliki waktu operasional yang tetap\", \"3\": \"Tersedia 1 kali lebih dari seminggu\", \"5\": \"Tersedia 1 kali dalam seminggu\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(18,4,18,'Kesehatan','8. Layanan Dokter','Penyedia Layanan','{\"1\": \"Yayasan/Swasta/Masyarakat\", \"5\": \"Pemerintah\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(19,4,19,'Kesehatan','8. Layanan Dokter','Penyedia transportasi penunjang','{\"1\": \"Tidak Tersedia Sarana Transportasi\", \"5\": \"Tersedia Sarana Transportasi yang bisa diakses untuk menuju fasilitas Layanan dokter di Desa\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(20,4,20,'Kesehatan','9. Layanan Bidan','Ketersediaan Layanan','{\"1\": \"Tidak Tersedia Layanan\", \"5\": \"Tersedia Layanan\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(21,4,21,'Kesehatan','9. Layanan Bidan','Hari Operasional','{\"1\": \"Tidak memiliki waktu operasional yang tetap\", \"3\": \"Tersedia 1 kali lebih dari seminggu\", \"5\": \"Tersedia 1 kali dalam seminggu\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(22,4,22,'Kesehatan','9. Layanan Bidan','Penyedia Layanan','{\"1\": \"Yayasan/Swasta/Masyarakat\", \"5\": \"Pemerintah\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(23,4,23,'Kesehatan','9. Layanan Bidan','Penyedia transportasi penunjang','{\"1\": \"Tidak Tersedia Sarana Transportasi\", \"5\": \"Tersedia Sarana Transportasi yang bisa diakses untuk menuju fasilitas Layanan Bidan di Desa\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(24,4,24,'Kesehatan','10. Layanan Tenaga Kesehatan','Ketersediaan layanan','{\"1\": \"Tidak tersedia layanan\", \"5\": \"Tersedia layanan\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(25,4,25,'Kesehatan','10. Layanan Tenaga Kesehatan','Hari Operasional','{\"1\": \"Tidak memiliki waktu operasional yang tetap\", \"3\": \"Tersedia 1 kali lebih dari seminggu\", \"5\": \"Tersedia 1 kali dalam seminggu\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(26,4,26,'Kesehatan','10. Layanan Tenaga Kesehatan','Penyedia Layanan','{\"1\": \"Yayasan/Swasta/Masyarakat\", \"5\": \"Pemerintah\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(27,4,27,'Kesehatan','10. Layanan Tenaga Kesehatan','Penyedia transportasi penunjang','{\"1\": \"Tidak Tersedia Sarana Transportasi\", \"5\": \"Tersedia Sarana Transportasi yang bisa diakses untuk menuju fasilitas Layanan Tenaga Kesehatan di Desa\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(28,4,28,'Kesehatan','11. Jaminan Kesehatan Nasional','Persentase kepesertaan Jaminan Kesehatan Nasional','{\"1\": \"Persentase 0 - 20%\", \"2\": \"Persentase >20 - 40%\", \"3\": \"Persentase >40 - 60%\", \"4\": \"Persentase >60 - 80%\", \"5\": \"Persentase >80 - 100%\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(29,4,29,'Kesehatan','11. Jaminan Kesehatan Nasional','Kegiatan sosialisasi dan/atau advokasi','{\"1\": \"Tidak terdapat kegiatan\", \"5\": \"Terdapat kegiatan\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(30,4,30,'Utilitas Dasar','12. Air Minum','Hari operasional penyediaan Air Minum di Desa dalam kurun waktu satu minggu','{\"1\": \"Kurang dari 4 hari\", \"3\": \"4-6 hari\", \"5\": \"7 hari\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(31,4,31,'Utilitas Dasar','12. Air Minum','Ketersediaan Air Minum untuk warga Desa','{\"1\": \"Sangat sedikit warga yang bisa mengakses air minum (<50%)\", \"3\": \"Sebagian warga bisa mengakses air minum (50-100%)\", \"5\": \"Seluruh warga sudah bisa mengakses air minum (100%)\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(32,4,32,'Utilitas Dasar','12. Air Minum','Kemudahan akses Air Minum untuk warga di Desa','{\"1\": \"Sulit (masih memakai 1 sumber mata air atau air tanah)\", \"3\": \"Sedang (sebagian terlayani PDAM, sebagian memakai air tanah)\", \"5\": \"Mudah (sudah terlayani PDAM secara menyeluruh)\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(33,4,33,'Utilitas Dasar','12. Air Minum','Kualitas air minum di Desa','{\"1\": \"Tidak layak (berbau, berwarna, dan berasa)\", \"5\": \"Layak (tidak berbau, tidak berwarna, dan tidak berasa)\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(34,4,34,'Utilitas Dasar','13. Persentase Rumah Tidak Layak Huni','Persentase rumah tidak layak huni','{\"1\": \"Persentase >80 - 100%\", \"2\": \"Persentase >60 - 80%\", \"3\": \"Persentase >40 - 60%\", \"4\": \"Persentase >20 - 40%\", \"5\": \"Persentase <20 %\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(35,5,35,'Aktivitas','14. Kearifan Sosial/ Budaya','Kearifan budaya/sosial','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(36,5,36,'Aktivitas','14. Kearifan Sosial/ Budaya','Kearifan budaya/sosial masih dipertahankan/dilestarikan','{\"1\": \"Tidak ada yang dipertahankan\", \"3\": \"Kurang dari 3 yang dipertahankan\", \"5\": \"Lebih dari 3 yang dipertahankan\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(37,5,37,'Aktivitas','15. Frekuensi Gotong Royong','Kegiatan Gotong Royong','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(38,5,38,'Aktivitas','15. Frekuensi Gotong Royong','Frekuensi kegiatan Gotong Royong','{\"1\": \"Tidak terdapat kegiatan\", \"3\": \"Terdapat 1-2 kegiatan dalam 1 bulan\", \"5\": \"Terdapat > 2 kegiatan dalam 1 bulan\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(39,5,39,'Aktivitas','15. Frekuensi Gotong Royong','Keterlibatan Warga Gotong Royong','{\"1\": \"Tidak terdapat kegiatan\", \"3\": \"Sebagian kecil warga terlibat (<50%)\", \"5\": \"Sebagian besar warga terlibat (>=50%)\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(40,5,40,'Aktivitas','16. Kegiatan Olahraga','Frekuensi Kegiatan Olahraga dalam 1 bulan','{\"1\": \"Rata-rata tidak terdapat kegiatan\", \"2\": \"Rata-rata terdapat 1 kali kegiatan\", \"3\": \"Rata-rata terdapat 2-3 kali kegiatan\", \"4\": \"Rata-rata terdapat 4-5 kali kegiatan\", \"5\": \"Rata-rata terdapat >5 kali kegiatan\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(41,5,41,'Aktivitas','17. Mitigasi dan Penanganan Konflik Sosial','Penyelesaian Konflik secara damai','{\"1\": \"Tidak ada\", \"3\": \"Ada tetapi tidak tuntas\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(42,5,42,'Aktivitas','17. Mitigasi dan Penanganan Konflik Sosial','Peran Aparat keamanan menjadi mediator','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(43,5,43,'Aktivitas','17. Mitigasi dan Penanganan Konflik Sosial','Peran aparat pemerintah','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(44,5,44,'Aktivitas','17. Mitigasi dan Penanganan Konflik Sosial','Peran tokoh masyarakat','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(45,5,45,'Aktivitas','17. Mitigasi dan Penanganan Konflik Sosial','Peran tokoh agama','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(46,5,46,'Aktivitas','18. Satuan keamanan lingkungan','Terdapat Satuan Keamanan Lingkungan','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(47,5,47,'Aktivitas','18. Satuan keamanan lingkungan','Terdapat Aktivitas Satuan Keamanan Lingkungan','{\"1\": \"Tidak terdapat aktivitas\", \"2\": \"Terdapat 1 kali aktivitas\", \"3\": \"Terdapat 2 kali aktivitas\", \"4\": \"Terdapat 3 kali aktivitas\", \"5\": \"Terdapat >3 kali aktivitas\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(48,5,48,'Fasilitas Masyarakat','19. Taman Bacaan Masyarakat/Perpustakaan Desa','Terdapat taman bacaan masyarakat/perpustakaan Desa','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(49,5,49,'Fasilitas Masyarakat','19. Taman Bacaan Masyarakat/Perpustakaan Desa','Hari Operasional','{\"1\": \"Tidak beroperasi\", \"2\": \"Beroperasi selama 1 hari\", \"3\": \"Beroperasi selama 2-3 hari\", \"4\": \"Beroperasi selama 4-5 hari\", \"5\": \"Beroperasi selama 6-7 hari\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(50,5,50,'Fasilitas Masyarakat','20. Fasilitas Olahraga','Ketersediaan fasilitas dan kondisi/keadaan','{\"1\": \"Rata-rata tidak terdapat fasilitas\", \"2\": \"Rata-rata kondisi fasilitas rusak parah\", \"3\": \"Rata-rata kondisi fasilitas rusak sedang\", \"4\": \"Rata-rata fasilitas rusak ringan\", \"5\": \"Rata-rata fasilitas baik\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(51,5,51,'Fasilitas Masyarakat','21. Keberadaan Ruang Publik Terbuka','Keberadaan Fasilitas/Keadaan Ruang Publik Terbuka','{\"1\": \"Rata-rata tidak terdapat fasilitas\", \"2\": \"Rata-rata kondisi fasilitas rusak parah\", \"3\": \"Rata-rata kondisi fasilitas rusak sedang\", \"4\": \"Rata-rata fasilitas rusak ringan\", \"5\": \"Rata-rata fasilitas baik\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(52,6,52,'Produksi Desa','22. Keragaman Aktivitas Ekonomi','Keragaman Aktivitas Ekonomi','{\"1\": \"Terdapat 1 sektor/aktivitas\", \"3\": \"Terdapat 2 sektor/aktivitas\", \"5\": \"Terdapat lebih dari 2 sektor/aktivitas\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(53,6,53,'Produksi Desa','22. Keragaman Aktivitas Ekonomi','Keaktifan Aktivitas Ekonomi','{\"1\": \"Tidak aktif (tidak memiliki produk/jasa yang dihasilkan)\", \"5\": \"Aktif (memiliki produk/jasa yang dihasilkan)\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(54,6,54,'Produksi Desa','23. Produk Unggulan Desa','Ketersediaan Produk Unggulan Desa','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(55,6,55,'Produksi Desa','23. Produk Unggulan Desa','Cakupan Pasar Produk Unggulan','{\"1\": \"Penjualan masih di dalam Desa\", \"5\": \"Penjualan sudah sampai keluar Desa\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(56,6,56,'Produksi Desa','23. Produk Unggulan Desa','Ketersediaan Merek Dagang','{\"1\": \"Merek dagang tidak terdaftar\", \"5\": \"Merek dagang terdaftar\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(57,6,57,'Produksi Desa','24. Ekonomi Kreatif','Terdapat Kearifan Lokal atau Kebudayaan sebagai Kegiatan Ekonomi','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(58,6,58,'Produksi Desa','25. Kerja sama Desa','Telah dilakukan Kerjasama Desa dengan Desa lainnya','{\"1\": \"Belum\", \"5\": \"Sudah\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(59,6,59,'Produksi Desa','25. Kerja sama Desa','Telah dilakukan kerjasama Desa dengan pihak ketiga','{\"1\": \"Belum\", \"5\": \"Sudah\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(60,6,60,'Fasilitas Pendukung Ekonomi','26. Akses Terhadap Pendidikan Non-Formal, Pusat Keterampilan, atau Kursus','Ketersediaan pendidikan non-formal, pusat keterampilan, atau kursus','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(61,6,61,'Fasilitas Pendukung Ekonomi','26. Akses Terhadap Pendidikan Non-Formal, Pusat Keterampilan, atau Kursus','Keterlibatan pendidikan non-formal, pusat keterampilan, atau kursus','{\"1\": \"Tidak aktif\", \"3\": \"Melibatkan sebagian kecil /<50% angkatan kerja yang tidak bekerja di Desa\", \"5\": \"Melibatkan sebagian besar />50% angkatan kerja yang tidak bekerja di Desa\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(62,6,62,'Fasilitas Pendukung Ekonomi','27. Pasar Rakyat','Ketersediaan','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(63,6,63,'Fasilitas Pendukung Ekonomi','27. Pasar Rakyat','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >3 Km, waktu >2-10 menit, transportasi tidak ada; jarak >3 Km, waktu >10 menit, transportasi ada; jarak >3 Km, waktu >10 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,2-3 Km, waktu >2-10 menit, transportasi tidak ada; jarak >0,2-3 Km, waktu >10 menit, transportasi tidak ada; jarak >3 Km, waktu 0-2 menit, transportasi tidak ada; jarak >3 Km, waktu >2-10 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-0,2 Km, waktu >10 menit, transportasi tidak ada; jarak >0,2-3 Km, waktu >2-10 menit, transportasi ada; jarak >0,2-3 Km, waktu >10 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,2 Km, waktu >2-10 menit, transportasi tidak ada; jarak >0,2-3 Km, waktu 0-2 menit, transportasi ada; jarak >0,2-3 Km, waktu 0-2 menit, transportasi tidak ada; jarak >3 Km, waktu 0-2 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,2 Km, waktu 0-2 menit, transportasi ada; jarak 0-0,2 Km, waktu 0-2 menit, transportasi tidak ada; jarak 0-0,2 Km, waktu >2-10 menit, transportasi ada; jarak 0-0,2 Km, waktu >10 menit, transportasi ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(64,6,64,'Fasilitas Pendukung Ekonomi','28. Toko/Pertokoan','Ketersediaan','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(65,6,65,'Fasilitas Pendukung Ekonomi','28. Toko/Pertokoan','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >15 Km, waktu >3-15 menit, transportasi tidak ada; jarak >15 Km, waktu >15 menit, transportasi ada; jarak >15 Km, waktu >15 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,5-15 Km, waktu >3-15 menit, transportasi tidak ada; jarak >0,5-15 Km, waktu >15 menit, transportasi tidak ada; jarak >15 Km, waktu 0-3 menit, transportasi tidak ada; jarak >15 Km, waktu >3-15 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-3 Km, waktu >30 menit, transportasi tidak ada; jarak >3-12 Km, waktu >5-30 menit, transportasi ada; jarak >3-12 Km, waktu >30 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,5 Km, waktu >3-15 menit, transportasi tidak ada; jarak >0,5-15 Km, waktu 0-3 menit, transportasi ada; jarak >0,5-15 Km, waktu 0-3 menit, transportasi tidak ada; jarak >15 Km, waktu 0-3 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,5 Km, waktu 0-3 menit, transportasi ada; jarak 0-0,5 Km, waktu 0-3 menit, transportasi tidak ada; jarak 0-0,5 Km, waktu >3-15 menit, transportasi ada; jarak 0-0,5 Km, waktu >15 menit, transportasi ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(66,6,66,'Fasilitas Pendukung Ekonomi','29. Kedai/Rumah Makan','Ketersediaan','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(67,6,67,'Fasilitas Pendukung Ekonomi','29. Kedai/Rumah Makan','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >5 Km, waktu >2-15 menit, transportasi tidak ada; jarak >5 Km, waktu >15 menit, transportasi ada; jarak >5 Km, waktu >15 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,35-5 Km, waktu >2-15 menit, transportasi tidak ada; jarak >0,35-5 Km, waktu >15 menit, transportasi tidak ada; jarak >5 Km, waktu 0-2 menit, transportasi tidak ada; jarak >5 Km, waktu >2-15 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-35 Km, waktu >15 menit, transportasi tidak ada; jarak >0,35-5 Km, waktu >2-15 menit, transportasi ada; jarak >0,35-5 Km, waktu >15 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,35 Km, waktu >2-15 menit, transportasi tidak ada; jarak >0,35-5 Km, waktu 0-2 menit, transportasi ada; jarak >0,35-5 Km, waktu 0-2 menit, transportasi tidak ada; jarak >5 Km, waktu 0-2 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,35 Km, waktu 0-2 menit, transportasi ada; jarak 0-0,35 Km, waktu 0-2 menit, transportasi tidak ada; jarak 0-0,35 Km, waktu >2-15 menit, transportasi ada; jarak 0-0,35 Km, waktu >15 menit, transportasi ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(68,6,68,'Fasilitas Pendukung Ekonomi','30. Penginapan','Ketersediaan','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(69,6,69,'Fasilitas Pendukung Ekonomi','30. Penginapan','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >18 Km, waktu >8-40 menit, transportasi tidak ada; jarak >18 Km, waktu >40 menit, transportasi ada; jarak >18 Km, waktu >40 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >2,5-18 Km, waktu >8-40 menit, transportasi tidak ada; jarak >2,5-18 Km, waktu >40 menit, transportasi tidak ada; jarak >18 Km, waktu 0-8 menit, transportasi tidak ada; jarak >18 Km, waktu >8-40 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-2,5 Km, waktu >30 menit, transportasi tidak ada; jarak >2,5-18 Km, waktu >8-40 menit, transportasi ada; jarak >2,5-18 Km, waktu >40 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-2,5 Km, waktu >8-40 menit, transportasi tidak ada; jarak >2,5-18 Km, waktu 0-8 menit, transportasi ada; jarak >2,5-18 Km, waktu 0-8 menit, transportasi tidak ada; jarak >18 Km, waktu 0-8 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,25 Km, waktu 0-8 menit, transportasi ada; jarak 0-0,25 Km, waktu 0-8 menit, transportasi tidak ada; jarak 0-0,25 Km, waktu >8-40 menit, transportasi ada; jarak 0-0,25 Km, waktu >40 menit, transportasi ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(70,6,70,'Fasilitas Pendukung Ekonomi','31. Layanan Pos dan Logistik','Ketersediaan','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(71,6,71,'Fasilitas Pendukung Ekonomi','31. Layanan Pos dan Logistik','Kemudahan Akses','{\"1\": \"Sangat Sulit: jarak >6,5 Km, waktu >3-15 menit, transportasi tidak ada; jarak >6,5 Km, waktu >15 menit, transportasi ada; jarak >6,5 Km, waktu >15 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,5-6,5 Km, waktu >3-15 menit, transportasi tidak ada; jarak >0,5-6,5 Km, waktu >15 menit, transportasi tidak ada; jarak >6,5 Km, waktu 0-3 menit, transportasi tidak ada; jarak >6,5 Km, waktu >5-15 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-0,5 Km, waktu >15 menit, transportasi tidak ada; jarak >0,5-6,5 Km, waktu >3-15 menit, transportasi ada; jarak >0,5-6,5 Km, waktu >15 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,5 Km, waktu >3-15 menit, transportasi tidak ada; jarak >0,5-6,5 Km, waktu 0-3 menit, transportasi ada; jarak >0,5-6,5 Km, waktu 0-3 menit, transportasi tidak ada; jarak >6,5 Km, waktu 0-3 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,5 Km, waktu 0-3 menit, transportasi ada; jarak 0-0,5 Km, waktu 0-3 menit, transportasi tidak ada; jarak 0-0,5 Km, waktu >3-15 menit, transportasi ada; jarak 0-0,5 Km, waktu >15 menit, transportasi ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(72,6,72,'Fasilitas Pendukung Ekonomi','32. Lembaga Ekonomi','Terdapat BUM Desa/BUM Desa Bersama','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(73,6,73,'Fasilitas Pendukung Ekonomi','32. Lembaga Ekonomi','BUM Desa/BUM Desa Bersama Berbadan Hukum','{\"1\": \"Belum berbadan hukum\", \"5\": \"Sudah berbadan hukum\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(74,6,74,'Fasilitas Pendukung Ekonomi','32. Lembaga Ekonomi','Hari Operasional','{\"1\": \"Tidak terdapat lembaga ekonomi\", \"2\": \"Waktu pelayanan tidak pasti\", \"3\": \"Beroperasi 1-3 hari seminggu\", \"4\": \"Beroperasi 4-5 hari seminggu\", \"5\": \"Beroperasi >5 hari seminggu\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(75,6,75,'Fasilitas Pendukung Ekonomi','32. Lembaga Ekonomi','Ketersediaan Lembaga Ekonomi Lainnya','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(76,6,76,'Fasilitas Pendukung Ekonomi','32. Lembaga Ekonomi','Ketersediaan KUD','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(77,6,77,'Fasilitas Pendukung Ekonomi','32. Lembaga Ekonomi','Ketersediaan UMKM','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(78,6,78,'Fasilitas Pendukung Ekonomi','33. Layanan Keuangan','Tersedia Layanan Perbankan','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(79,6,79,'Fasilitas Pendukung Ekonomi','33. Layanan Keuangan','Hari Operasional','{\"1\": \"Tidak terdapat lembaga ekonomi\", \"2\": \"Waktu pelayanan tidak pasti\", \"3\": \"Beroperasi 1-3 hari seminggu\", \"4\": \"Beroperasi 4-5 hari seminggu\", \"5\": \"Beroperasi >5 hari seminggu\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(80,6,80,'Fasilitas Pendukung Ekonomi','33. Layanan Keuangan','Layanan Fasilitas Kredit KUR','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(81,6,81,'Fasilitas Pendukung Ekonomi','33. Layanan Keuangan','Layanan Fasilitas Kredit KKP-E','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(82,6,82,'Fasilitas Pendukung Ekonomi','33. Layanan Keuangan','Layanan Fasilitas Kredit KUK','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(83,6,83,'Fasilitas Pendukung Ekonomi','33. Layanan Keuangan','Status Layanan Fasilitas Kredit','{\"1\": \"Tidak resmi\", \"5\": \"Resmi\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(84,7,84,'Pengelolaan Lingkungan','34. Kearifan Lingkungan','Upaya menjaga/mempertahankan/melestarikan kearifan lingkungan','{\"1\": \"Tidak ada\", \"3\": \"Terdapat hanya 1 kearifan lingkungan yang dijaga/ dipertahankan/ dilestarikan\", \"5\": \"Terdapat lebih dari 1 kearifan lingkungan yang dijaga/ dipertahankan/ dilestarikan\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(85,7,85,'Pengelolaan Lingkungan','34. Kearifan Lingkungan','Peraturan/regulasi yang mengatur terkait pelestarian lingkungan Desa','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(86,7,86,'Pengelolaan Lingkungan','34. Kearifan Lingkungan','Peraturan/regulasi yang mengatur terkait pelestarian lingkungan Desa (butir kedua pada tabel sumber)','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(87,7,87,'Pengelolaan Lingkungan','34. Kearifan Lingkungan','Kegiatan pelestarian lingkungan berbasis kearifan lokal','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(88,7,88,'Pengelolaan Lingkungan','34. Kearifan Lingkungan','Pemanfaatan energi baru terbarukan','{\"1\": \"Tidak ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(89,7,89,'Pengelolaan Lingkungan','35. Sistem Pengelolaan Sampah','Tempat Pembuangan Sampah','{\"1\": \"Tidak dibuang ke tempat penampungan sampah\", \"5\": \"Dibuang ke tempat penampungan sampah\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(90,7,90,'Pengelolaan Lingkungan','35. Sistem Pengelolaan Sampah','Pengelolaan sampah','{\"1\": \"Tidak diolah\", \"5\": \"Diolah\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(91,7,91,'Pengelolaan Lingkungan','35. Sistem Pengelolaan Sampah','Pemanfaatan Sampah','{\"1\": \"Tidak dimanfaatkan\", \"5\": \"Dimanfaatkan dan memiliki nilai jual\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(92,7,92,'Pengelolaan Lingkungan','36. Tingkat Pencemaran Lingkungan','Kejadian Pencemaran Lingkungan','{\"1\": \"Skor pencemaran lingkungan bernilai 1\", \"2\": \"Skor pencemaran lingkungan bernilai >=0.5\", \"4\": \"Skor pencemaran lingkungan bernilai <0.5\", \"5\": \"Skor pencemaran lingkungan bernilai 0\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(93,7,93,'Pengelolaan Lingkungan','37. Sistem Pembuangan Air Limbah Rumah Tangga','Tersedia dan Memiliki Jamban','{\"1\": \"Masih menggunakan jamban komunal\", \"3\": \"Sebagian kecil rumah tangga sudah memiliki jamban individu (<50%)\", \"5\": \"Sebagian besar rumah tangga sudah memiliki jamban individu (>=50%)\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(94,7,94,'Pengelolaan Lingkungan','37. Sistem Pembuangan Air Limbah Rumah Tangga','Keberfungsian Jamban','{\"1\": \"Jamban tidak berfungsi\", \"5\": \"Jamban berfungsi\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(95,7,95,'Pengelolaan Lingkungan','37. Sistem Pembuangan Air Limbah Rumah Tangga','Tersedia Septic tank','{\"1\": \"Tidak memiliki septic tank\", \"3\": \"Septic tank bersama/komunal\", \"5\": \"Septic tank sendiri/individu\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(96,7,96,'Pengelolaan Lingkungan','37. Sistem Pembuangan Air Limbah Rumah Tangga','Pembuangan Air limbah Cair Rumah','{\"1\": \"Tidak memiliki aliran khusus/ langsung dibuang ke tanah/sungai/danau/ saluran/irigasi/laut\", \"5\": \"Memiliki aliran khusus (seperti lubang khusus/resapan, dan lainnya)\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(97,7,97,'Penanggulangan Bencana','38. Penanggulangan Bencana','Aspek Informasi Kebencanaan','{\"1\": \"Tidak tersedia data kejadian bencana, indeks resiko bencana dan peta rawan bencana\", \"5\": \"Tersedia data kejadian bencana, indeks resiko bencana dan peta rawan bencana\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(98,7,98,'Penanggulangan Bencana','38. Penanggulangan Bencana','Fasilitas Mitigasi Bencana','{\"1\": \"Tidak ada fasilitas\", \"5\": \"Ada fasilitas (peringatan dini, perlengkapan keselamatan, jalur evakuasi)\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(99,7,99,'Penanggulangan Bencana','38. Penanggulangan Bencana','Akses Menuju Fasilitas Mitigasi Bencana','{\"1\": \"Sangat Sulit: jarak >3 Km, waktu >1-10 menit, transportasi tidak ada; jarak >3 Km, waktu >10 menit, transportasi ada; jarak >3 Km, waktu >10 menit, transportasi tidak ada\", \"2\": \"Sulit: jarak >0,1-3 Km, waktu >1-10 menit, transportasi tidak ada; jarak >0,1-3 Km, waktu >10 menit, transportasi tidak ada; jarak >3 Km, waktu 0-1 menit, transportasi tidak ada; jarak >3 Km, waktu >1-10 menit, transportasi ada\", \"3\": \"Sedang: jarak 0-0,1 Km, waktu >10 menit, transportasi tidak ada; jarak >0,1-3 Km, waktu >1-10 menit, transportasi ada; jarak >0,1-3 Km, waktu >10 menit, transportasi ada\", \"4\": \"Mudah: jarak 0-0,1 Km, waktu >1-10 menit, transportasi tidak ada; jarak >0,1-3 Km, waktu 0-1 menit, transportasi ada; jarak >0,1-3 Km, waktu 0-1 menit, transportasi tidak ada; jarak >3 Km, waktu 0-1 menit, transportasi ada\", \"5\": \"Sangat Mudah: jarak 0-0,1 Km, waktu 0-1 menit, transportasi ada; jarak 0-0,1 Km, waktu 0-1 menit, transportasi tidak ada; jarak 0-0,1 Km, waktu >1-10 menit, transportasi ada; jarak 0-0,1 Km, waktu >10 menit, transportasi ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(100,7,100,'Penanggulangan Bencana','38. Penanggulangan Bencana','Aktivitas Mitigasi dan atau Rehabilitasi Bencana','{\"1\": \"Tidak ada program penanggulangan bencana\", \"3\": \"Ada program penanggulangan bencana dalam dokumen perencanaan Desa dan tidak terealisasi\", \"5\": \"Ada Program penanggulangan bencana dalam dokumen perencanaan Desa dan terealisasi\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(101,7,101,'Penanggulangan Bencana','38. Penanggulangan Bencana','Fasilitas Aspek Tanggap Darurat Bencana','{\"1\": \"Tidak tersedia titik evakuasi, pos keamanan bencana dan alat kesiapsiagaan bencana\", \"5\": \"Tersedia titik evakuasi, pos keamanan bencana dan alat kesiapsiagaan bencana\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(102,8,102,'Kondisi Akses Jalan','39. Kondisi Jalan di Desa','Jenis Permukaan Jalan','{\"1\": \"Tidak ada akses apapun\", \"2\": \"Akses lainnya\", \"3\": \"Tanah\", \"4\": \"Diperkeras (kerikil, batu, dll)\", \"5\": \"Aspal/beton\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(103,8,103,'Kondisi Akses Jalan','39. Kondisi Jalan di Desa','Kualitas Jalan','{\"1\": \"Rusak berat, tidak dapat dilalui setiap hari\", \"2\": \"Rusak berat, dapat dilalui setiap hari\", \"3\": \"Rusak ringan, tidak dapat dilalui setiap hari\", \"4\": \"Rusak ringan, dapat dilalui setiap hari\", \"5\": \"Baik, dapat dilalui setiap hari\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(104,8,104,'Kondisi Akses Jalan','40. Kondisi Penerangan Jalan Utama Desa','Penerangan Jalan Utama','{\"1\": \"Tidak terdapat PJU\", \"5\": \"Terdapat PJU\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(105,8,105,'Kondisi Akses Jalan','40. Kondisi Penerangan Jalan Utama Desa','Hari Operasional PJU','{\"1\": \"Tidak Teraliri Listrik\", \"2\": \"< 6 Jam dalam 1 hari\", \"4\": \"6-12 Jam dalam 1 hari\", \"5\": \"> 12 Jam dalam 1 hari\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(106,8,106,'Kemudahan Akses','41. Keberadaan Angkutan Perdesaan, Angkutan Lokal, atau angkutan yang sejenis','Angkutan Perdesaan, Angkutan Lokal, atau angkutan yang sejenis','{\"1\": \"Tidak ada Angkutan Umum\", \"5\": \"Ada Angkutan Umum\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(107,8,107,'Kemudahan Akses','41. Keberadaan Angkutan Perdesaan, Angkutan Lokal, atau angkutan yang sejenis','Hari Operasional','{\"1\": \"Tidak ada Transportasi Umum\", \"2\": \"Beroperasi 1-3 hari dalam seminggu\", \"4\": \"Beroperasi 4-6 hari dalam 1 minggu\", \"5\": \"Beroperasi setiap hari dalam seminggu\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(108,8,108,'Kemudahan Akses','42. Akses Listrik','Pelayanan Listrik','{\"1\": \"Tidak Ada\", \"3\": \"Ada sebagian kecil (<= 50% terakses)\", \"5\": \"Ada sebagian besar (> 50 % terakses)\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(109,8,109,'Kemudahan Akses','42. Akses Listrik','Lama Durasi Layanan Listrik','{\"1\": \"Tidak tersedia\", \"2\": \"Tersedia < 6 jam\", \"4\": \"Tersedia 6-12 jam\", \"5\": \"Tersedia >12\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(110,8,110,'Kemudahan Akses','43. Layanan Telekomunikasi','Akses Telepon','{\"1\": \"Tidak ada akses sinyal\", \"3\": \"Ya, tapi sinyal lemah\", \"5\": \"Ya, sinyal kuat\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(111,8,111,'Kemudahan Akses','43. Layanan Telekomunikasi','Akses Internet','{\"1\": \"Tidak ada akses sinyal\", \"2\": \"Terdapat akses 2G dan lainnya\", \"4\": \"Terdapat akses 3G\", \"5\": \"Terdapat akses 4G dan 5G\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(112,9,112,'Kelembagaan dan Pelayanan Desa','44. Pelaksanaan Pelayanan dan Adminsitrasi Desa','Layanan diberikan','{\"1\": \"Kurang dari hari kerja\", \"3\": \"Hanya di Hari Kerja\", \"5\": \"Setiap Hari\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(113,9,113,'Kelembagaan dan Pelayanan Desa','45. Pemanfaatan Teknologi dalam Pelayanan Desa','Publikasi Informasi Pelayanan','{\"1\": \"Belum\", \"5\": \"Sudah\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(114,9,114,'Kelembagaan dan Pelayanan Desa','45. Pemanfaatan Teknologi dalam Pelayanan Desa','Pelayanan Administrasi','{\"1\": \"Belum\", \"5\": \"Sudah\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(115,9,115,'Kelembagaan dan Pelayanan Desa','45. Pemanfaatan Teknologi dalam Pelayanan Desa','Pelayanan Pengaduan','{\"1\": \"Belum\", \"5\": \"Sudah\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(116,9,116,'Kelembagaan dan Pelayanan Desa','45. Pemanfaatan Teknologi dalam Pelayanan Desa','Pelayanan Lainnya','{\"1\": \"Belum\", \"5\": \"Sudah\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(117,9,117,'Kelembagaan dan Pelayanan Desa','46. Musyawarah Desa','Musyawarah Desa dalam 1 Tahun','{\"1\": \"Terlaksana 0-2 kali musdes\", \"2\": \"Terlaksana 3-4 kali musdes\", \"3\": \"Terlaksana 5-6 kali musdes\", \"4\": \"Terlaksana 7-9 kali musdes\", \"5\": \"Terlaksana >=10 kali musdes\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(118,9,118,'Kelembagaan dan Pelayanan Desa','46. Musyawarah Desa','Musyawarah Desa dihadiri oleh unsur masyarakat','{\"1\": \"Tidak Ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(119,9,119,'Tata Kelola Keuangan Desa','47. Pendapatan Asli Desa dan Dana Desa','Pendapatan Asli Desa','{\"1\": \"Tidak Ada\", \"5\": \"Ada\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(120,9,120,'Tata Kelola Keuangan Desa','47. Pendapatan Asli Desa dan Dana Desa','Peningkatan PADes','{\"1\": \"Menurun\", \"2\": \"Tetap\", \"4\": \"Ya, meningkat 0-1%\", \"5\": \"Ya, meningkat >1%\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(121,9,121,'Tata Kelola Keuangan Desa','47. Pendapatan Asli Desa dan Dana Desa','Penyertaan Modal dari DD ke BUM Desa','{\"1\": \"Tidak\", \"5\": \"Ya\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(122,9,122,'Tata Kelola Keuangan Desa','48. Jumlah Kepemilikan dan Produktivitas Aset Desa','Aset berupa Tanah Desa','{\"1\": \"Tidak Ada\", \"3\": \"Ada, tidak produktif untuk Kepentingan Masyarakat\", \"5\": \"Ada, produktif untuk Kepentingan Masyarakat\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(123,9,123,'Tata Kelola Keuangan Desa','48. Jumlah Kepemilikan dan Produktivitas Aset Desa','Aset berupa Kantor Desa','{\"1\": \"Tidak Ada\", \"3\": \"Ada, tidak produktif untuk Kepentingan Masyarakat\", \"5\": \"Ada, produktif untuk Kepentingan Masyarakat\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(124,9,124,'Tata Kelola Keuangan Desa','48. Jumlah Kepemilikan dan Produktivitas Aset Desa','Aset berupa Pasar Desa','{\"1\": \"Tidak Ada\", \"3\": \"Ada, tidak produktif untuk Kepentingan Masyarakat\", \"5\": \"Ada, produktif untuk Kepentingan Masyarakat\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(125,9,125,'Tata Kelola Keuangan Desa','48. Jumlah Kepemilikan dan Produktivitas Aset Desa','Aset Lainnya','{\"1\": \"Tidak Ada\", \"3\": \"Ada, tidak produktif untuk Kepentingan Masyarakat\", \"5\": \"Ada, produktif untuk Kepentingan Masyarakat\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(126,9,126,'Tata Kelola Keuangan Desa','48. Jumlah Kepemilikan dan Produktivitas Aset Desa','Produktivitas Kepemilikan Aset Desa','{\"1\": \"Aset Desa yang produktif untuk kepentingan masyarakat 0-20%\", \"2\": \"Aset Desa yang produktif untuk kepentingan masyarakat >20 - 40%\", \"3\": \"Aset Desa yang produktif untuk kepentingan masyarakat >40 - 60%\", \"4\": \"Aset Desa yang produktif untuk kepentingan masyarakat >60 - 80%\", \"5\": \"Aset Desa yang produktif untuk kepentingan masyarakat >80 - 100%\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(127,9,127,'Tata Kelola Keuangan Desa','48. Jumlah Kepemilikan dan Produktivitas Aset Desa','Inventarisasi Aset Desa','{\"1\": \"Belum\", \"5\": \"Sudah\"}',5.0000,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL);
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
INSERT INTO `village_index_types` (`id`, `kode`, `nama`, `keterangan`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,'IDM','Indeks Desa Membangun','Dipakai sampai tahun 2024. Disimpan sebagai data historis.',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(2,'INDEKS_DESA','Indeks Desa','Menggantikan Indeks Desa Membangun berdasarkan Permendesa PDTT Nomor 9 Tahun 2024.',NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL);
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
INSERT INTO `village_index_versions` (`id`, `type_id`, `kode`, `nama`, `regulasi`, `sumber_url`, `tahun_mulai`, `tahun_akhir`, `rumus`, `skala_maks`, `ambang`, `terkunci`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,1,'IDM-2016','IDM 2016','Permendesa PDTT Nomor 2 Tahun 2016 (dicabut oleh Permendesa PDTT Nomor 9 Tahun 2024)','https://peraturan.bpk.go.id/Download/142786/Permendesa%20Nomor%202%20Tahun%202016.pdf',2016,2024,'IDM = 1/3 (IKS + IKE + IKL)',1.0000,'{\"op\": \">\", \"batas\": {\"maju\": 7072, \"mandiri\": 8155, \"berkembang\": 5989, \"tertinggal\": 4907}, \"faktor\": 10000}',0,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL),(2,2,'ID-2024','Indeks Desa 2024','Permendesa PDTT Nomor 9 Tahun 2024','https://peraturan.bpk.go.id/Details/307189/permendesa-pdtt-no-9-tahun-2024',2024,NULL,'Indeks Desa = total skor 127 pertanyaan / 635 × 100',100.0000,'{\"op\": \">=\", \"batas\": {\"maju\": 6935, \"mandiri\": 7963, \"berkembang\": 5739, \"tertinggal\": 4949}, \"faktor\": 100}',0,NULL,NULL,'2027-01-01 05:17:58','2027-01-01 05:17:58',NULL);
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
/*!40101 SET @saved_cs_client     = @@character_set_client */;
CREATE TABLE `wilayah_desa` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_id` bigint unsigned NOT NULL,
  `tingkat` enum('dusun','rw','rt') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dusun` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rw` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ketua` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `wilayah_desa_desa_fk` (`village_id`),
  KEY `wilayah_desa_created_by_index` (`created_by`),
  CONSTRAINT `wilayah_desa_desa_fk` FOREIGN KEY (`village_id`) REFERENCES `smart_village_master`.`villages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40000 ALTER TABLE `wilayah_desa` DISABLE KEYS */;
/*!40000 ALTER TABLE `wilayah_desa` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;
/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
SET FOREIGN_KEY_CHECKS=1;
