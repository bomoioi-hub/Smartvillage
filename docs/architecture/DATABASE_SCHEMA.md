# Skema Basis Data

Dokumen ini dibuat otomatis oleh `scripts/pengembang/buat-dok-skema.php` dari basis data yang berjalan. Seluruhnya ada 204 tabel InnoDB berkarakter utf8mb4 dengan 329 relasi foreign key. `smart_village_master` menyimpan wilayah, akun, peran, dan pengaturan bersama, sedangkan `smart_village_operations` menyimpan data operasional desa. Kolom `village_id` pada tabel operasional menunjuk ke `smart_village_master.villages`, sehingga kedua basis data harus berada pada satu server MySQL 8.

Kolom bertipe text yang diberi tanda enkripsi berisi teks AES-256 dan tidak dapat dibaca langsung lewat phpMyAdmin. Diagram relasinya ada di [docs/architecture/ERD.md](docs/architecture/ERD.md).

## Platform

Basis data `smart_village_master`.

### audit_log

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| user_id | bigint unsigned | ya |  |
| village_id | bigint unsigned | ya |  |
| aksi | varchar(40) | tidak |  |
| objek | varchar(100) | tidak |  |
| objek_id | varchar(60) | ya |  |
| perubahan | json | ya |  |
| ip | varchar(45) | ya |  |
| agen | varchar(255) | ya |  |
| created_at | timestamp | tidak |  |

Indeks: INDEX (objek, objek_id), INDEX (user_id), INDEX (village_id, created_at), INDEX (objek, aksi, created_at), PRIMARY (id).

### backup

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| berkas | varchar(190) | tidak |  |
| pemicu | enum('manual','terjadwal','pra_restore') | tidak |  |
| ukuran | bigint unsigned | tidak |  |
| sha256 | char(64) | ya |  |
| status | enum('berhasil','gagal') | tidak |  |
| pesan | text | ya |  |
| diverifikasi_pada | timestamp | ya |  |
| user_id | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |

Indeks: UNIQUE (berkas), PRIMARY (id).

### cache

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| key | varchar(255) | tidak |  |
| value | mediumtext | tidak |  |
| expiration | bigint | tidak |  |

Indeks: INDEX (expiration), PRIMARY (key).

### cache_locks

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| key | varchar(255) | tidak |  |
| owner | varchar(255) | tidak |  |
| expiration | bigint | tidak |  |

Indeks: INDEX (expiration), PRIMARY (key).

### failed_jobs

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| uuid | varchar(255) | tidak |  |
| connection | text | tidak |  |
| queue | text | tidak |  |
| payload | longtext | tidak |  |
| exception | longtext | tidak |  |
| failed_at | timestamp | tidak |  |

Indeks: UNIQUE (uuid), PRIMARY (id).

### initiators

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| urutan | tinyint unsigned | tidak |  |
| gelar_depan | varchar(60) | ya |  |
| nama | varchar(120) | tidak |  |
| gelar_belakang | varchar(80) | ya |  |
| foto | varchar(255) | ya |  |
| institusi | varchar(160) | tidak |  |
| keahlian | varchar(190) | ya |  |
| biografi | text | ya |  |
| publikasi | text | ya |  |
| tautan | json | ya |  |
| aktif | tinyint(1) | tidak |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |

Indeks: PRIMARY (id).

### jobs

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| queue | varchar(255) | tidak |  |
| payload | longtext | tidak |  |
| attempts | tinyint unsigned | tidak |  |
| reserved_at | int unsigned | ya |  |
| available_at | int unsigned | tidak |  |
| created_at | int unsigned | tidak |  |

Indeks: INDEX (queue), PRIMARY (id).

### log_api

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| user_id | bigint unsigned | ya | users.id |
| token_id | bigint unsigned | ya |  |
| metode | varchar(8) | tidak |  |
| jalur | varchar(190) | tidak |  |
| status | smallint unsigned | tidak |  |
| durasi_ms | int unsigned | tidak |  |
| ip | varchar(45) | ya |  |
| created_at | timestamp | tidak |  |

Indeks: INDEX (created_at), INDEX (user_id), PRIMARY (id).

### migrations

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | int unsigned | tidak |  |
| migration | varchar(255) | tidak |  |
| batch | int | tidak |  |

Indeks: PRIMARY (id).

### modul

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| kunci | varchar(40) | tidak |  |
| nama | varchar(100) | tidak |  |
| versi | varchar(20) | tidak |  |
| aktif | tinyint(1) | tidak |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |

Indeks: PRIMARY (kunci).

### modul_desa

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| village_id | bigint unsigned | tidak | villages.id |
| modul_kunci | varchar(40) | tidak | modul.kunci |
| aktif | tinyint(1) | tidak |  |

Indeks: INDEX (modul_kunci), PRIMARY (village_id, modul_kunci).

### notifikasi

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| user_id | bigint unsigned | tidak | users.id |
| village_id | bigint unsigned | ya | villages.id |
| jenis | varchar(40) | tidak |  |
| tingkat | enum('info','peringatan','bahaya') | tidak |  |
| judul | varchar(190) | tidak |  |
| isi | text | ya |  |
| url | varchar(255) | ya |  |
| kunci | varchar(120) | ya |  |
| dibaca_pada | timestamp | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |

Indeks: INDEX (user_id, dibaca_pada), UNIQUE (user_id, kunci), INDEX (village_id), PRIMARY (id).

### opensid_jejak

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| sinkron_id | bigint unsigned | tidak | opensid_sinkron.id |
| entitas | varchar(60) | tidak |  |
| external_id | varchar(80) | tidak |  |
| lokal_id | bigint unsigned | tidak |  |
| aksi | enum('baru','berubah','dihapus') | tidak |  |
| sebelum | longtext | ya |  |
| hash_sesudah | char(64) | ya |  |
| hash_sumber_lama | varchar(64) | ya |  |
| hash_lokal_lama | varchar(64) | ya |  |

Indeks: INDEX (sinkron_id), PRIMARY (id).

### opensid_koneksi

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | villages.id |
| metode | enum('http','database') | tidak |  |
| base_url | varchar(255) | ya |  |
| db_host | varchar(255) | ya |  |
| db_port | smallint unsigned | ya |  |
| db_name | varchar(255) | ya |  |
| db_username | varchar(255) | ya |  |
| db_password | text | ya |  |
| config_id | int unsigned | ya |  |
| interval_menit | smallint unsigned | tidak |  |
| kebijakan_konflik | enum('opensid','tinjau') | tidak |  |
| aktif | tinyint(1) | tidak |  |
| status | enum('belum_diuji','terhubung','gagal') | tidak |  |
| versi_opensid | varchar(60) | ya |  |
| pesan | text | ya |  |
| terakhir_berhasil | timestamp | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| izin_individu | tinyint(1) | tidak |  |
| dasar_individu | varchar(190) | ya |  |
| kode_desa | varchar(20) | ya |  |
| skema | json | ya |  |

Indeks: UNIQUE (village_id), PRIMARY (id).

### opensid_konflik

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | villages.id |
| entitas | varchar(60) | tidak |  |
| external_id | varchar(80) | tidak |  |
| lokal_id | bigint unsigned | tidak |  |
| data_opensid | json | tidak |  |
| data_lokal | json | tidak |  |
| status | enum('terbuka','pakai_opensid','pakai_lokal') | tidak |  |
| diselesaikan_oleh | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |

Indeks: INDEX (village_id, status), PRIMARY (id).

### opensid_pemetaan

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | villages.id |
| entitas | varchar(60) | tidak |  |
| external_id | varchar(80) | tidak |  |
| lokal_id | bigint unsigned | tidak |  |
| hash_sumber | char(64) | tidak |  |
| hash_lokal | char(64) | tidak |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |

Indeks: UNIQUE (village_id, entitas, external_id), PRIMARY (id).

### opensid_sinkron

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | villages.id |
| pemicu | enum('manual','terjadwal') | tidak |  |
| status | enum('berjalan','berhasil','sebagian','gagal') | tidak |  |
| percobaan | tinyint unsigned | tidak |  |
| rincian | json | ya |  |
| pesan | text | ya |  |
| user_id | bigint unsigned | ya |  |
| mulai | timestamp | tidak |  |
| selesai | timestamp | ya |  |
| dibatalkan_pada | timestamp | ya |  |

Indeks: INDEX (village_id, mulai), PRIMARY (id).

### pengaturan

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| kunci | varchar(80) | tidak |  |
| nilai | text | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |

Indeks: PRIMARY (kunci).

### permission_role

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| permission_id | bigint unsigned | tidak | permissions.id |
| role_id | bigint unsigned | tidak | roles.id |

Indeks: INDEX (permission_id), PRIMARY (role_id, permission_id).

### permissions

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| name | varchar(120) | tidak |  |

Indeks: UNIQUE (name), PRIMARY (id).

### personal_access_tokens

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| tokenable_type | varchar(255) | tidak |  |
| tokenable_id | bigint unsigned | tidak |  |
| name | text | tidak |  |
| token | varchar(64) | tidak |  |
| abilities | text | ya |  |
| last_used_at | timestamp | ya |  |
| expires_at | timestamp | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |

Indeks: INDEX (expires_at), UNIQUE (token), INDEX (tokenable_type, tokenable_id), PRIMARY (id).

### region_changes

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| region_id | bigint unsigned | tidak | regions.id |
| jenis | enum('baru','ganti_nama','ganti_kode','pemekaran','penggabungan','nonaktif','aktif','kode_bps','kode_kemendesa') | tidak |  |
| dari | varchar(190) | ya |  |
| ke | varchar(190) | ya |  |
| terkait_id | bigint unsigned | ya | regions.id |
| version_id | bigint unsigned | ya | region_versions.id |
| dasar | varchar(190) | ya |  |
| tanggal | date | tidak |  |
| user_id | bigint unsigned | ya | users.id |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (jenis, tanggal), INDEX (region_id), INDEX (terkait_id), INDEX (user_id), INDEX (version_id).

### region_import_batches

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| version_id | bigint unsigned | tidak | region_versions.id |
| lingkup | enum('penuh','sebagian') | tidak |  |
| status | enum('pratinjau','diterapkan','ditolak') | tidak |  |
| ringkasan | json | ya |  |
| user_id | bigint unsigned | ya | users.id |
| diputuskan_oleh | bigint unsigned | ya | users.id |
| diputuskan_pada | timestamp | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (diputuskan_oleh), INDEX (user_id), INDEX (version_id).

### region_import_rows

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| batch_id | bigint unsigned | tidak | region_import_batches.id |
| code | varchar(30) | tidak |  |
| name | varchar(120) | tidak |  |
| kind | varchar(20) | ya |  |
| bps_code | varchar(20) | ya |  |
| tindakan | enum('baru','ubah_nama','ubah_kode','nonaktif','tetap','tidak_valid','duplikat') | tidak |  |
| region_id | bigint unsigned | ya |  |
| lama | varchar(190) | ya |  |
| pesan | varchar(190) | ya |  |

Indeks: PRIMARY (id), INDEX (batch_id, tindakan).

### region_versions

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| kode | varchar(60) | tidak |  |
| nama | varchar(190) | tidak |  |
| regulasi | varchar(190) | tidak |  |
| sumber_url | varchar(255) | ya |  |
| checksum | varchar(64) | ya |  |
| jumlah | int unsigned | tidak |  |
| rincian | json | ya |  |
| catatan | varchar(500) | ya |  |
| disetujui_oleh | bigint unsigned | ya | users.id |
| diterapkan_pada | timestamp | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (disetujui_oleh), UNIQUE (kode).

### regions

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| parent_id | bigint unsigned | ya | regions.id |
| level | enum('provinsi','kabupaten','kecamatan','desa','dusun','rw','rt') | tidak |  |
| kind | enum('provinsi','kabupaten','kota','kecamatan','desa','kelurahan','desa_adat','dusun','rw','rt') | ya |  |
| code | varchar(30) | tidak |  |
| bps_code | varchar(20) | ya |  |
| kemendesa_code | varchar(20) | ya |  |
| name | varchar(120) | tidak |  |
| active | tinyint(1) | tidak |  |
| version_id | bigint unsigned | ya | region_versions.id |
| path | varchar(190) | tidak |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (bps_code), UNIQUE (code), INDEX (level, name), INDEX (name), INDEX (parent_id), INDEX (path), INDEX (version_id).

### roles

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| key | varchar(60) | tidak |  |
| name | varchar(100) | tidak |  |
| scope | enum('nasional','provinsi','kabupaten','kecamatan','desa') | tidak |  |
| is_system | tinyint(1) | tidak |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |

Indeks: PRIMARY (id), UNIQUE (key).

### sessions

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | varchar(255) | tidak |  |
| user_id | bigint unsigned | ya |  |
| ip_address | varchar(45) | ya |  |
| user_agent | text | ya |  |
| payload | longtext | tidak |  |
| last_activity | int | tidak |  |

Indeks: PRIMARY (id), INDEX (last_activity), INDEX (user_id).

### users

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| name | varchar(255) | tidak |  |
| username | varchar(60) | tidak |  |
| email | varchar(255) | ya |  |
| phone | varchar(40) | ya |  |
| password | varchar(255) | tidak |  |
| mfa_rahasia | text | ya |  |
| mfa_cadangan | text | ya |  |
| mfa_aktif_pada | timestamp | ya |  |
| mfa_langkah_terakhir | bigint unsigned | ya |  |
| role_id | bigint unsigned | tidak | roles.id |
| region_id | bigint unsigned | ya | regions.id |
| village_id | bigint unsigned | ya | villages.id |
| ref_type | varchar(40) | ya |  |
| ref_id | bigint unsigned | ya |  |
| active | tinyint(1) | tidak |  |
| must_change_password | tinyint(1) | tidak |  |
| last_login_at | timestamp | ya |  |
| remember_token | varchar(100) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), UNIQUE (email), INDEX (region_id), INDEX (role_id), UNIQUE (username), INDEX (village_id, role_id).

### village_registration_logs

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| registration_id | bigint unsigned | tidak | village_registrations.id |
| dari | varchar(30) | ya |  |
| ke | varchar(30) | tidak |  |
| catatan | varchar(500) | ya |  |
| user_id | bigint unsigned | ya | users.id |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (registration_id), INDEX (user_id).

### village_registrations

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| nomor | varchar(30) | tidak |  |
| region_id | bigint unsigned | tidak | regions.id |
| bps_code | varchar(20) | ya |  |
| head_name | varchar(120) | ya |  |
| address | varchar(255) | ya |  |
| email | varchar(120) | ya |  |
| phone | varchar(40) | ya |  |
| dokumen | varchar(255) | ya |  |
| status | enum('draft','menunggu_verifikasi','perlu_perbaikan','disetujui','ditolak','nonaktif') | tidak |  |
| catatan | varchar(500) | ya |  |
| kunci_aktif | bigint unsigned | ya |  |
| village_id | bigint unsigned | ya | villages.id |
| user_id | bigint unsigned | ya | users.id |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |

Indeks: PRIMARY (id), UNIQUE (kunci_aktif), UNIQUE (nomor), INDEX (region_id), INDEX (status), INDEX (user_id), INDEX (village_id).

### villages

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| region_id | bigint unsigned | tidak | regions.id |
| slug | varchar(120) | tidak |  |
| name | varchar(120) | tidak |  |
| logo | varchar(255) | ya |  |
| head_name | varchar(120) | ya |  |
| address | varchar(255) | ya |  |
| phone | varchar(40) | ya |  |
| email | varchar(120) | ya |  |
| website | varchar(255) | ya |  |
| lat | decimal(10,7) | ya |  |
| lng | decimal(10,7) | ya |  |
| history | text | ya |  |
| vision | text | ya |  |
| mission | text | ya |  |
| active | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |

Indeks: PRIMARY (id), UNIQUE (region_id), UNIQUE (slug).

### webhook

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | villages.id |
| nama | varchar(120) | tidak |  |
| url | varchar(500) | tidak |  |
| peristiwa | json | tidak |  |
| rahasia | text | tidak |  |
| aktif | tinyint(1) | tidak |  |
| gagal_beruntun | int unsigned | tidak |  |
| created_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (village_id).

### webhook_kiriman

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| webhook_id | bigint unsigned | tidak | webhook.id |
| kunci | char(36) | tidak |  |
| peristiwa | varchar(120) | tidak |  |
| isi | json | tidak |  |
| status | enum('menunggu','terkirim','gagal') | tidak |  |
| percobaan | tinyint unsigned | tidak |  |
| kode_http | smallint unsigned | ya |  |
| pesan | varchar(300) | ya |  |
| coba_pada | timestamp | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |

Indeks: PRIMARY (id), UNIQUE (kunci), INDEX (status, coba_pada), INDEX (webhook_id).

## Peringatan Dini

Basis data `smart_village_operations`.

### insiden

Insiden.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nomor | varchar(190) | ya |  |
| judul | varchar(190) | tidak |  |
| kategori | enum('banjir','kebakaran','kekeringan','cuaca','pangan','kesehatan','keamanan_pangan','lingkungan','infrastruktur','lainnya') | tidak |  |
| tingkat | enum('informasi','waspada','siaga','darurat') | tidak |  |
| mulai | datetime | tidak |  |
| lokasi | varchar(190) | ya |  |
| lat | decimal(10,7) | ya |  |
| lng | decimal(10,7) | ya |  |
| uraian | text | tidak |  |
| imbauan | text | ya |  |
| publik | tinyint(1) | tidak |  |
| sumber | enum('laporan_petugas','sensor','stok_pangan') | tidak |  |
| simulasi | tinyint(1) | tidak |  |
| aturan_peringatan_id | bigint unsigned | ya | aturan_peringatan.id |
| nilai | decimal(14,4) | ya |  |
| status | enum('aktif','diterima','ditangani','selesai') | tidak |  |
| eskalasi | int | tidak |  |
| diterima_pada | datetime | ya |  |
| diterima_oleh | varchar(190) | ya |  |
| selesai_pada | datetime | ya |  |
| hasil | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (aturan_peringatan_id), INDEX (created_by), UNIQUE (village_id, nomor), INDEX (village_id, status), INDEX (village_id, mulai), PRIMARY (id).

### riwayat_insiden

Riwayat Insiden.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| insiden_id | bigint unsigned | tidak | insiden.id |
| peristiwa | varchar(190) | tidak |  |
| catatan | text | ya |  |
| oleh | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (village_id), INDEX (insiden_id).

### aturan_peringatan

Aturan dan Ambang.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nama | varchar(190) | tidak |  |
| kategori | enum('banjir','kebakaran','kekeringan','cuaca','pangan','kesehatan','keamanan_pangan','lingkungan','infrastruktur','lainnya') | tidak |  |
| sumber | enum('sensor','stok_pangan') | tidak |  |
| perangkat_id | bigint unsigned | ya | perangkat.id |
| parameter | varchar(190) | ya |  |
| komoditas_id | bigint unsigned | ya | komoditas.id |
| arah | enum('di_atas','di_bawah') | tidak |  |
| batas_informasi | decimal(14,4) | ya |  |
| batas_waspada | decimal(14,4) | ya |  |
| batas_siaga | decimal(14,4) | ya |  |
| batas_darurat | decimal(14,4) | ya |  |
| berturut | int | tidak |  |
| menit_eskalasi | int | tidak |  |
| dasar | text | tidak |  |
| aktif | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), INDEX (komoditas_id), INDEX (perangkat_id), PRIMARY (id).

## Data Penduduk

Basis data `smart_village_operations`.

### keluarga

Keluarga.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| no_kk | text, terenkripsi | tidak |  |
| no_kk_hash | varchar(64) | ya |  |
| kepala_keluarga | varchar(190) | tidak |  |
| alamat | text | ya |  |
| dusun | varchar(190) | ya |  |
| rw | varchar(190) | ya |  |
| rt | varchar(190) | ya |  |
| kode_pos | varchar(190) | ya |  |
| status | enum('aktif','pindah','bubar') | tidak |  |
| status_kesejahteraan | enum('miskin','rentan','tidak_miskin','belum_didata') | tidak |  |
| sumber_kesejahteraan | varchar(190) | ya |  |
| penerima_bansos | enum('ya','tidak','belum_didata') | tidak |  |
| air_minum_layak | enum('ya','tidak','belum_didata') | tidak |  |
| sanitasi_layak | enum('ya','tidak','belum_didata') | tidak |  |
| listrik | enum('ya','tidak','belum_didata') | tidak |  |
| external_id | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, external_id), UNIQUE (village_id, no_kk_hash), INDEX (village_id, status), PRIMARY (id).

### penduduk

Penduduk.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nik | text, terenkripsi | ya |  |
| nik_hash | varchar(64) | ya |  |
| nama | varchar(190) | tidak |  |
| jenis_kelamin | enum('L','P') | tidak |  |
| tempat_lahir | varchar(190) | ya |  |
| tanggal_lahir | date | ya |  |
| agama | enum('islam','kristen','katolik','hindu','buddha','khonghucu','kepercayaan') | ya |  |
| status_perkawinan | enum('belum_kawin','kawin','cerai_hidup','cerai_mati') | ya |  |
| kewarganegaraan | enum('WNI','WNA') | tidak |  |
| golongan_darah | enum('A','B','AB','O','tidak_tahu') | ya |  |
| foto | varchar(190) | ya |  |
| keluarga_id | bigint unsigned | ya | keluarga.id |
| hubungan_keluarga | enum('kepala_keluarga','suami','istri','anak','menantu','cucu','orang_tua','mertua','famili_lain','pembantu','lainnya') | ya |  |
| nama_ayah | varchar(190) | ya |  |
| nama_ibu | varchar(190) | ya |  |
| nama_pasangan | varchar(190) | ya |  |
| dusun | varchar(190) | ya |  |
| lingkungan | varchar(190) | ya |  |
| rw | varchar(190) | ya |  |
| rt | varchar(190) | ya |  |
| alamat | text | ya |  |
| kode_pos | varchar(190) | ya |  |
| status_domisili | enum('sesuai_kk','berbeda_dengan_kk','merantau') | ya |  |
| pendidikan_terakhir | enum('tidak_sekolah','belum_tamat_sd','sd_sederajat','smp_sederajat','sma_sederajat','diploma_1_2','diploma_3','sarjana','magister','doktor') | ya |  |
| pendidikan_sedang | enum('tidak_sedang_sekolah','paud','sd','smp','sma','pendidikan_tinggi') | ya |  |
| pekerjaan | varchar(190) | ya |  |
| status_pekerjaan | enum('bekerja','mencari_kerja','sekolah','mengurus_rumah_tangga','pensiun','tidak_bekerja') | ya |  |
| bidang_pekerjaan | enum('pertanian','perikanan','perdagangan','industri','jasa','pemerintahan','konstruksi','lainnya') | ya |  |
| status_usaha | enum('tidak_ada','milik_sendiri','usaha_keluarga','kelompok') | ya |  |
| jenis_usaha | varchar(190) | ya |  |
| keterampilan | varchar(190) | ya |  |
| jaminan_kesehatan | enum('bpjs_kesehatan','asuransi_lain','tidak_ada') | ya |  |
| status_penduduk | enum('tetap','sementara','datang','pindah','meninggal') | tidak |  |
| tanggal_perubahan | date | ya |  |
| dasar_perubahan | varchar(190) | ya |  |
| status_verifikasi | enum('belum','terverifikasi_dokumen','terverifikasi_sumber','perlu_perbaikan') | tidak |  |
| diverifikasi_pada | datetime | ya |  |
| telepon | varchar(190) | ya |  |
| whatsapp | varchar(190) | ya |  |
| email | varchar(190) | ya |  |
| external_id | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id, deleted_at), UNIQUE (village_id, external_id), INDEX (keluarga_id), INDEX (nik_hash), UNIQUE (village_id, nik_hash), PRIMARY (id).

### dokumen_penduduk

Dokumen Penduduk.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| penduduk_id | bigint unsigned | tidak | penduduk.id |
| jenis | enum('ktp','kk','akta_kelahiran','akta_perkawinan','akta_kematian','surat_pindah','pendukung') | tidak |  |
| nomor | text, terenkripsi | ya |  |
| tanggal_terbit | date | ya |  |
| berkas | varchar(190) | ya |  |
| simpan_sampai | date | ya |  |
| status_verifikasi | enum('belum','sesuai','tidak_sesuai') | tidak |  |
| catatan | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), INDEX (penduduk_id), PRIMARY (id).

### riwayat_penduduk

Riwayat Kependudukan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| penduduk_id | bigint unsigned | tidak | penduduk.id |
| tanggal | date | tidak |  |
| jenis | enum('tetap','sementara','datang','pindah','meninggal','verifikasi','koreksi') | tidak |  |
| dasar | varchar(190) | ya |  |
| keterangan | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (penduduk_id), INDEX (village_id, tanggal).

## Administrasi Desa

Basis data `smart_village_operations`.

### jenis_surat

Jenis dan Templat Surat.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| kode | varchar(190) | tidak |  |
| nama | varchar(190) | tidak |  |
| judul_cetak | varchar(190) | tidak |  |
| klasifikasi | varchar(190) | ya |  |
| format_nomor | varchar(190) | tidak |  |
| isi_templat | text | tidak |  |
| isian | text | ya |  |
| syarat | text | ya |  |
| dasar_hukum | text | ya |  |
| masa_berlaku_hari | int | ya |  |
| portal | tinyint(1) | tidak |  |
| aktif | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, kode), PRIMARY (id).

### surat_desa

Surat Layanan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nomor_permohonan | varchar(190) | tidak |  |
| jenis_surat_id | bigint unsigned | tidak | jenis_surat.id |
| penduduk_id | bigint unsigned | ya | penduduk.id |
| pemohon | varchar(190) | tidak |  |
| nik | text, terenkripsi | ya |  |
| kontak | text, terenkripsi | ya |  |
| keperluan | varchar(190) | tidak |  |
| data_isian | longtext | ya |  |
| tanggal | date | tidak |  |
| saluran | enum('loket','portal') | tidak |  |
| status | enum('diajukan','diverifikasi','terbit','ditolak','dibatalkan') | tidak |  |
| nomor_surat | varchar(190) | ya |  |
| nomor_urut | int | ya |  |
| tahun | int | ya |  |
| terbit_pada | datetime | ya |  |
| berlaku_sampai | date | ya |  |
| penandatangan | varchar(190) | ya |  |
| jabatan_penandatangan | varchar(190) | ya |  |
| verifikator_id | int | ya |  |
| penyetuju_id | int | ya |  |
| catatan | varchar(190) | ya |  |
| isi_terbit | longtext | ya |  |
| sidik_isi | varchar(64) | ya |  |
| token | varchar(64) | ya |  |
| kode_lacak | varchar(64) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (jenis_surat_id), UNIQUE (village_id, nomor_permohonan), UNIQUE (village_id, nomor_surat), INDEX (penduduk_id), INDEX (village_id, status), INDEX (village_id, tanggal), UNIQUE (village_id, token), UNIQUE (village_id, tahun, nomor_urut).

### riwayat_surat

Riwayat Surat.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| surat_desa_id | bigint unsigned | tidak | surat_desa.id |
| status | varchar(190) | tidak |  |
| catatan | text | ya |  |
| oleh | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (village_id, status), INDEX (surat_desa_id).

### agenda_surat

Agenda Surat Masuk dan Keluar.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| arah | enum('masuk','keluar') | tidak |  |
| nomor_agenda | int | ya |  |
| tanggal_agenda | date | tidak |  |
| nomor_surat | varchar(190) | ya |  |
| tanggal_surat | date | ya |  |
| pihak | varchar(190) | tidak |  |
| perihal | varchar(190) | tidak |  |
| ringkasan | text | ya |  |
| sifat | enum('biasa','penting','segera','rahasia') | tidak |  |
| klasifikasi | varchar(190) | ya |  |
| status | enum('baru','didisposisi','selesai') | tidak |  |
| ekspedisi_penerima | varchar(190) | ya |  |
| ekspedisi_tanggal | date | ya |  |
| lokasi_arsip | varchar(190) | ya |  |
| berkas | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id, arah, nomor_agenda), INDEX (village_id, status), INDEX (village_id, tanggal_agenda), PRIMARY (id).

### disposisi_surat

Disposisi.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| agenda_surat_id | bigint unsigned | tidak | agenda_surat.id |
| kepada | varchar(190) | tidak |  |
| instruksi | text | tidak |  |
| tenggat | date | ya |  |
| status | enum('belum','dikerjakan','selesai') | tidak |  |
| laporan | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (agenda_surat_id), INDEX (created_by), INDEX (village_id, status), PRIMARY (id).

### produk_hukum

Produk Hukum Desa.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| jenis | enum('peraturan_desa','peraturan_bersama','peraturan_kepala_desa','keputusan_kepala_desa','keputusan_bpd') | tidak |  |
| nomor | varchar(190) | ya |  |
| tahun | int | tidak |  |
| tentang | varchar(190) | tidak |  |
| uraian | text | ya |  |
| tanggal_musyawarah | date | ya |  |
| tanggal_kesepakatan_bpd | date | ya |  |
| tanggal_evaluasi | date | ya |  |
| tanggal_ditetapkan | date | ya |  |
| tanggal_diundangkan | date | ya |  |
| nomor_lembaran | varchar(190) | ya |  |
| dilaporkan_pada | date | ya |  |
| tahap | enum('rancangan','konsultasi_publik','pembahasan_bpd','evaluasi','ditetapkan','diundangkan','dicabut') | tidak |  |
| keterangan | text | ya |  |
| berkas | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (village_id, tanggal_ditetapkan).

### notulen

Notulen dan Berita Acara.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| jenis | enum('musyawarah_desa','musrenbang','rapat_bpd','rapat_pemerintah_desa','berita_acara','lainnya') | tidak |  |
| nomor | varchar(190) | ya |  |
| tanggal | date | tidak |  |
| tempat | varchar(190) | ya |  |
| judul | varchar(190) | tidak |  |
| pimpinan | varchar(190) | ya |  |
| peserta | int | ya |  |
| perempuan | int | ya |  |
| pembahasan | text | tidak |  |
| keputusan | text | ya |  |
| tindak_lanjut | text | ya |  |
| berkas | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id, tanggal), PRIMARY (id).

### pejabat_desa

Aparatur dan BPD.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nama | varchar(190) | tidak |  |
| lembaga | enum('pemerintah_desa','bpd') | tidak |  |
| jabatan | varchar(190) | tidak |  |
| nip | varchar(190) | ya |  |
| niap | varchar(190) | ya |  |
| jenis_kelamin | enum('L','P') | tidak |  |
| tempat_lahir | varchar(190) | ya |  |
| tanggal_lahir | date | ya |  |
| pendidikan | varchar(190) | ya |  |
| nomor_sk | varchar(190) | ya |  |
| tanggal_sk | date | ya |  |
| akhir_jabatan | date | ya |  |
| boleh_tanda_tangan | tinyint(1) | tidak |  |
| gambar_ttd | varchar(190) | ya |  |
| aktif | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), PRIMARY (id).

### riwayat_jabatan

Riwayat Jabatan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| pejabat_desa_id | bigint unsigned | tidak | pejabat_desa.id |
| jabatan | varchar(190) | tidak |  |
| nomor_sk | varchar(190) | ya |  |
| mulai | date | tidak |  |
| selesai | date | ya |  |
| keterangan | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (pejabat_desa_id), INDEX (village_id, mulai).

### wilayah_desa

Dusun, RW, dan RT.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| tingkat | enum('dusun','rw','rt') | tidak |  |
| nama | varchar(190) | tidak |  |
| dusun | varchar(190) | ya |  |
| rw | varchar(190) | ya |  |
| ketua | varchar(190) | ya |  |
| telepon | varchar(190) | ya |  |
| aktif | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (village_id).

### aset_desa

Inventaris dan Kekayaan Desa.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| kode_barang | varchar(190) | ya |  |
| nama | varchar(190) | tidak |  |
| golongan | enum('tanah','peralatan_mesin','gedung_bangunan','jalan_irigasi_jaringan','aset_lain','konstruksi') | tidak |  |
| asal | enum('dibeli_sendiri','bantuan_pemerintah_pusat','bantuan_provinsi','bantuan_kabupaten','sumbangan') | tidak |  |
| tanggal_perolehan | date | tidak |  |
| jumlah | int | tidak |  |
| nilai | decimal(18,2) | tidak |  |
| kondisi | enum('baik','rusak_ringan','rusak_berat') | tidak |  |
| lokasi | varchar(190) | ya |  |
| penanggung_jawab | varchar(190) | ya |  |
| dihapus_tanggal | date | ya |  |
| alasan_penghapusan | varchar(190) | ya |  |
| foto | varchar(190) | ya |  |
| keterangan | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id, tanggal_perolehan), PRIMARY (id).

### tanah_desa

Tanah Kas Desa dan Tanah di Desa.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| buku | enum('tanah_kas_desa','tanah_di_desa') | tidak |  |
| nama | varchar(190) | tidak |  |
| nomor_bukti | varchar(190) | ya |  |
| luas_m2 | decimal(14,2) | tidak |  |
| status_hak | enum('hak_milik','hak_guna_bangunan','hak_pakai','hak_guna_usaha','hak_pengelolaan','wakaf','belum_bersertifikat','lainnya') | tidak |  |
| penggunaan | enum('sawah','ladang','kebun','perumahan','perdagangan','perkantoran','fasilitas_umum','hutan','lainnya') | tidak |  |
| lokasi | varchar(190) | ya |  |
| lat | decimal(10,7) | ya |  |
| lng | decimal(10,7) | ya |  |
| keterangan | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (village_id).

### kas_desa

Buku Kas dan Bank Desa.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| buku | enum('kas_umum','kas_pembantu','kas_pembantu_kegiatan','bank') | tidak |  |
| tanggal | date | tidak |  |
| nomor_bukti | varchar(190) | ya |  |
| kode_rekening | varchar(190) | ya |  |
| uraian | varchar(190) | tidak |  |
| penerimaan | decimal(18,2) | tidak |  |
| pengeluaran | decimal(18,2) | tidak |  |
| kegiatan | varchar(190) | ya |  |
| berkas | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id, tanggal), PRIMARY (id).

### kader_desa

Kader Pemberdayaan Masyarakat.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nama | varchar(190) | tidak |  |
| jenis_kelamin | enum('L','P') | tidak |  |
| umur | int | ya |  |
| pendidikan | varchar(190) | ya |  |
| bidang | varchar(190) | tidak |  |
| alamat | varchar(190) | ya |  |
| keterangan | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), PRIMARY (id).

### usulan_penduduk

Usulan Perubahan Penduduk.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| jenis | enum('kelahiran','kematian','kedatangan','kepindahan','perubahan_data') | tidak |  |
| penduduk_id | bigint unsigned | ya | penduduk.id |
| keluarga_id | bigint unsigned | ya | keluarga.id |
| nama | varchar(190) | tidak |  |
| nik | text, terenkripsi | ya |  |
| jenis_kelamin | enum('L','P') | ya |  |
| tempat_lahir | varchar(190) | ya |  |
| tanggal_lahir | date | ya |  |
| nama_ayah | varchar(190) | ya |  |
| nama_ibu | varchar(190) | ya |  |
| pekerjaan | varchar(190) | ya |  |
| alamat | text | ya |  |
| dusun | varchar(190) | ya |  |
| tanggal_peristiwa | date | tidak |  |
| dasar | varchar(190) | tidak |  |
| keterangan | varchar(190) | ya |  |
| berkas | varchar(190) | ya |  |
| status | enum('diajukan','disetujui','ditolak') | tidak |  |
| diputus_oleh | int | ya |  |
| diputus_pada | datetime | ya |  |
| alasan | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (keluarga_id), INDEX (penduduk_id), INDEX (village_id, status), INDEX (village_id, tanggal_peristiwa).

## Community Data Quality

Basis data `smart_village_operations`.

### nilai_mutu

Nilai Kualitas Data.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| cakupan | enum('individu','keluarga','rt','rw','dusun','desa') | tidak |  |
| kunci | varchar(190) | tidak |  |
| penduduk_id | bigint unsigned | ya | penduduk.id |
| periode | varchar(190) | tidak |  |
| completeness | decimal(14,2) | ya |  |
| accuracy | decimal(14,2) | ya |  |
| consistency | decimal(14,2) | ya |  |
| uniqueness | decimal(14,2) | ya |  |
| validity | decimal(14,2) | ya |  |
| timeliness | decimal(14,2) | ya |  |
| skor | decimal(14,2) | ya |  |
| bobot_terukur | decimal(14,2) | ya |  |
| kelas | enum('sangat_baik','baik','cukup','kurang','kritis','belum_terverifikasi') | tidak |  |
| jumlah_data | int | tidak |  |
| dihitung_pada | datetime | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: UNIQUE (village_id, cakupan, kunci, periode), INDEX (penduduk_id), INDEX (village_id, dihitung_pada), PRIMARY (id).

### temuan_mutu

Temuan Validasi.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| penduduk_id | bigint unsigned | ya | penduduk.id |
| keluarga_id | bigint unsigned | ya | keluarga.id |
| aturan | varchar(190) | tidak |  |
| jenis_kasus | varchar(190) | tidak |  |
| dimensi | enum('completeness','accuracy','consistency','uniqueness','validity','timeliness') | tidak |  |
| tingkat | enum('tinggi','sedang','rendah') | tidak |  |
| pesan | varchar(190) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (village_id, aturan), INDEX (keluarga_id), INDEX (penduduk_id).

### dugaan_duplikat

Dugaan Duplikat.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| penduduk_a_id | bigint unsigned | tidak | penduduk.id |
| penduduk_b_id | bigint unsigned | tidak | penduduk.id |
| skor | decimal(14,2) | tidak |  |
| kategori | enum('identik','tinggi','sedang','rendah') | tidak |  |
| rincian | json | ya |  |
| status | enum('baru','diperiksa','bukan_duplikat','koreksi_diajukan','disetujui') | tidak |  |
| catatan | text | ya |  |
| diperiksa_oleh | varchar(190) | ya |  |
| diperiksa_pada | datetime | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (penduduk_a_id, penduduk_b_id), INDEX (penduduk_b_id), INDEX (village_id, status), PRIMARY (id).

### kasus_data

Kasus Kualitas Data.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nomor | varchar(190) | tidak |  |
| jenis | enum('nik_tidak_valid','nik_duplikat','kk_bermasalah','data_tidak_lengkap','data_tidak_konsisten','kode_wilayah_tidak_valid','konflik_opensid','dokumen_tidak_lengkap','data_tidak_mutakhir','belum_diverifikasi','anomali_tanggal') | tidak |  |
| prioritas | enum('rendah','sedang','tinggi','mendesak') | tidak |  |
| status | enum('open','assigned','in_review','waiting_for_evidence','proposed_correction','approved','rejected','resolved','closed') | tidak |  |
| uraian | text | tidak |  |
| penduduk_id | bigint unsigned | ya | penduduk.id |
| duplikat_id | bigint unsigned | ya | dugaan_duplikat.id |
| petugas_id | int | ya |  |
| petugas | varchar(190) | ya |  |
| tenggat | date | ya |  |
| kolom_koreksi | varchar(190) | ya |  |
| nilai_usulan | text, terenkripsi | ya |  |
| dasar_usulan | varchar(190) | ya |  |
| jalur_koreksi | enum('lokal','opensid','dukcapil') | ya |  |
| selesai_pada | datetime | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (duplikat_id), UNIQUE (village_id, nomor), INDEX (penduduk_id), INDEX (village_id, status), PRIMARY (id).

### riwayat_kasus

Jejak Kasus.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| kasus_id | bigint unsigned | tidak | kasus_data.id |
| waktu | datetime | tidak |  |
| dari | varchar(190) | ya |  |
| ke | varchar(190) | tidak |  |
| oleh | varchar(190) | ya |  |
| catatan | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (village_id), INDEX (kasus_id).

### bukti_kasus

Bukti Kasus.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| kasus_id | bigint unsigned | tidak | kasus_data.id |
| nama | varchar(190) | tidak |  |
| berkas | varchar(190) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), INDEX (kasus_id), PRIMARY (id).

## Data Referensi

Basis data `smart_village_operations`.

### komoditas

Komoditas Pangan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| kode | varchar(190) | tidak |  |
| nama | varchar(190) | tidak |  |
| kategori | enum('pangan_pokok','sayur','buah','protein_hewani','protein_nabati','bumbu','perkebunan','lainnya') | tidak |  |
| satuan | varchar(190) | tidak |  |
| metode_keluar | enum('FIFO','FEFO') | tidak |  |
| umur_simpan_hari | int | ya |  |
| olahan_id | bigint unsigned | ya | komoditas.id |
| rendemen_persen | decimal(14,2) | ya |  |
| sumber_rendemen | varchar(190) | ya |  |
| energi_kkal | decimal(14,2) | ya |  |
| protein_g | decimal(14,2) | ya |  |
| lemak_g | decimal(14,2) | ya |  |
| karbohidrat_g | decimal(14,2) | ya |  |
| sumber_data | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (kode), INDEX (olahan_id), PRIMARY (id).

## Village Legal Intelligence

Basis data `smart_village_operations`.

### regulasi

Basis Data Regulasi.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| nama_singkat | varchar(190) | tidak |  |
| jenis | enum('uud','uu_perppu','pp','perpres','perda_provinsi','perda_kabupaten','peraturan_menteri','peraturan_lembaga','peraturan_kepala_daerah','peraturan_desa','putusan_pengadilan') | tidak |  |
| nomor | varchar(190) | tidak |  |
| tahun | int | tidak |  |
| tentang | varchar(190) | tidak |  |
| tanggal_berlaku | date | ya |  |
| status | enum('berlaku','diubah','dicabut_sebagian','dicabut','belum_diperiksa') | tidak |  |
| status_diperiksa_pada | date | ya |  |
| sumber_url | varchar(190) | tidak |  |
| catatan | text | ya |  |
| versi_teks | int | tidak |  |
| jumlah_ketentuan | int | tidak |  |
| sidik_teks | varchar(64) | ya |  |
| teks_dimuat_pada | datetime | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), UNIQUE (nama_singkat), INDEX (status).

### ketentuan

Pasal dan Ayat.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| regulasi_id | bigint unsigned | tidak | regulasi.id |
| versi | int | tidak |  |
| urutan | int | tidak |  |
| bab | varchar(190) | ya |  |
| pasal | varchar(190) | tidak |  |
| ayat | varchar(190) | ya |  |
| teks | text | tidak |  |
| sidik | varchar(64) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (regulasi_id, versi, urutan), PRIMARY (id).

### hubungan_regulasi

Hubungan Antarregulasi.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| regulasi_id | bigint unsigned | tidak | regulasi.id |
| jenis | enum('mengubah','mencabut','mencabut_sebagian','melaksanakan','menguji') | tidak |  |
| terhadap_id | bigint unsigned | tidak | regulasi.id |
| pasal_dasar | varchar(190) | ya |  |
| catatan | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (regulasi_id), INDEX (terhadap_id), PRIMARY (id).

### naskah_hukum

Pemeriksaan Rancangan Peraturan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| judul | varchar(190) | tidak |  |
| jenis | enum('peraturan_desa','peraturan_bersama','peraturan_kepala_desa','keputusan_kepala_desa') | tidak |  |
| produk_hukum_id | bigint unsigned | ya | produk_hukum.id |
| teks | text | tidak |  |
| status | enum('draf','diperiksa_sistem','selesai_ditinjau') | tidak |  |
| diperiksa_pada | datetime | ya |  |
| cakupan_pembanding | text | ya |  |
| peninjau | varchar(190) | ya |  |
| ditinjau_pada | datetime | ya |  |
| catatan_peninjau | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (produk_hukum_id), INDEX (village_id, status), PRIMARY (id).

### temuan_hukum

Temuan Pemeriksaan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| naskah_hukum_id | bigint unsigned | tidak | naskah_hukum.id |
| bagian | varchar(190) | tidak |  |
| kutipan | text | ya |  |
| kategori | enum('potensi_konflik_vertikal','potensi_konflik_horizontal','potensi_kelebihan_kewenangan','tumpang_tindih','ketidakjelasan','struktur','rujukan') | tidak |  |
| ketentuan_id | bigint unsigned | ya | ketentuan.id |
| uraian | text | tidak |  |
| metode | varchar(190) | tidak |  |
| kemiripan | decimal(14,4) | ya |  |
| keyakinan | enum('rendah','sedang','tinggi') | tidak |  |
| keputusan | enum('belum','diterima','ditolak') | tidak |  |
| catatan | text | ya |  |
| diputus_oleh | int | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (village_id), INDEX (ketentuan_id), INDEX (naskah_hukum_id).

## SDGs Desa

Basis data `smart_village_operations`.

### sdgs_indicator_versions

Versi Instrumen SDGs.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| kode | varchar(190) | tidak |  |
| nama | varchar(190) | tidak |  |
| regulasi | varchar(190) | tidak |  |
| sumber_url | varchar(190) | ya |  |
| tahun_mulai | int | tidak |  |
| tahun_akhir | int | ya |  |
| metode | text | tidak |  |
| catatan | text | ya |  |
| terkunci | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), UNIQUE (kode).

### sdgs_goals

Tujuan SDGs Desa.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| versi_id | bigint unsigned | tidak | sdgs_indicator_versions.id |
| nomor | int | tidak |  |
| kode | varchar(190) | tidak |  |
| nama | varchar(190) | tidak |  |
| pilar | varchar(190) | ya |  |
| ikon | varchar(190) | tidak |  |
| deskripsi | text | ya |  |
| bobot | decimal(14,4) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), UNIQUE (versi_id, nomor).

### sdgs_indicators

Indikator SDGs Desa.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| goal_id | bigint unsigned | tidak | sdgs_goals.id |
| kode | varchar(190) | tidak |  |
| nama | varchar(190) | tidak |  |
| subindikator | varchar(190) | ya |  |
| satuan | varchar(190) | tidak |  |
| arah | enum('naik','turun','ada') | tidak |  |
| target | decimal(14,4) | tidak |  |
| batas_terburuk | decimal(14,4) | ya |  |
| bobot | decimal(14,4) | tidak |  |
| rumus | text | ya |  |
| sumber_data | varchar(190) | ya |  |
| sumber_target | varchar(190) | ya |  |
| pemetaan | varchar(190) | ya |  |
| aktif | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), UNIQUE (goal_id, kode).

### sdgs_assessments

Riwayat Penilaian SDGs.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| versi_id | bigint unsigned | tidak | sdgs_indicator_versions.id |
| tahun | int | tidak |  |
| jenis | enum('resmi','internal','simulasi') | tidak |  |
| status | enum('draf','menunggu_verifikasi','perlu_perbaikan','terverifikasi','ditolak') | tidak |  |
| skor | decimal(14,4) | ya |  |
| cakupan | decimal(14,2) | tidak |  |
| final | tinyint(1) | tidak |  |
| sumber | varchar(190) | tidak |  |
| dihitung_pada | datetime | ya |  |
| catatan | text | ya |  |
| kunci_impor | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), UNIQUE (village_id, versi_id, tahun, jenis), INDEX (village_id, status), INDEX (versi_id).

### sdgs_assessment_details

Rincian Indikator SDGs.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| assessment_id | bigint unsigned | tidak | sdgs_assessments.id |
| indicator_id | bigint unsigned | tidak | sdgs_indicators.id |
| nilai | decimal(14,4) | ya |  |
| target | decimal(14,4) | tidak |  |
| skor | decimal(14,4) | ya |  |
| tidak_berlaku | tinyint(1) | tidak |  |
| sumber | varchar(190) | ya |  |
| periode_data | varchar(190) | ya |  |
| metode | enum('manual','impor','otomatis') | tidak |  |
| catatan | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (village_id), INDEX (indicator_id), UNIQUE (assessment_id, indicator_id).

### sdgs_scores

Skor per Tujuan SDGs.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| assessment_id | bigint unsigned | tidak | sdgs_assessments.id |
| goal_id | bigint unsigned | tidak | sdgs_goals.id |
| skor | decimal(14,4) | ya |  |
| cakupan | decimal(14,2) | tidak |  |
| terisi | int | tidak |  |
| total | int | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (village_id), INDEX (goal_id), UNIQUE (assessment_id, goal_id).

### sdgs_targets

Target Desa.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| indicator_id | bigint unsigned | tidak | sdgs_indicators.id |
| tahun | int | tidak |  |
| target | decimal(14,4) | tidak |  |
| dasar | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (indicator_id), UNIQUE (village_id, indicator_id, tahun).

### sdgs_evidence

Bukti SDGs.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| assessment_id | bigint unsigned | tidak | sdgs_assessments.id |
| indicator_id | bigint unsigned | tidak | sdgs_indicators.id |
| nama | varchar(190) | tidak |  |
| berkas | varchar(190) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (assessment_id), INDEX (created_by), INDEX (village_id), INDEX (indicator_id).

### sdgs_verifications

Verifikasi SDGs.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| assessment_id | bigint unsigned | tidak | sdgs_assessments.id |
| waktu | datetime | tidak |  |
| keputusan | enum('draf','menunggu_verifikasi','perlu_perbaikan','terverifikasi','ditolak') | tidak |  |
| skor | decimal(14,4) | ya |  |
| oleh | varchar(190) | ya |  |
| catatan | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (assessment_id), INDEX (created_by), INDEX (village_id).

## IDM dan Indeks Desa

Basis data `smart_village_operations`.

### village_index_types

Jenis Indeks.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| kode | varchar(190) | tidak |  |
| nama | varchar(190) | tidak |  |
| keterangan | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), UNIQUE (kode).

### village_index_versions

Versi Metodologi.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| type_id | bigint unsigned | tidak | village_index_types.id |
| kode | varchar(190) | tidak |  |
| nama | varchar(190) | tidak |  |
| regulasi | varchar(190) | tidak |  |
| sumber_url | varchar(190) | ya |  |
| tahun_mulai | int | tidak |  |
| tahun_akhir | int | ya |  |
| rumus | text | tidak |  |
| skala_maks | decimal(14,4) | tidak |  |
| ambang | json | ya |  |
| terkunci | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), UNIQUE (kode), INDEX (type_id).

### village_index_dimensions

Dimensi Indeks.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| version_id | bigint unsigned | tidak | village_index_versions.id |
| urutan | int | tidak |  |
| kode | varchar(190) | tidak |  |
| nama | varchar(190) | tidak |  |
| skor_maks | decimal(14,4) | tidak |  |
| bobot | decimal(14,4) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: UNIQUE (version_id, kode), PRIMARY (id), INDEX (created_by).

### village_index_indicators

Pertanyaan dan Indikator.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| dimension_id | bigint unsigned | tidak | village_index_dimensions.id |
| urutan | int | tidak |  |
| subdimensi | varchar(190) | ya |  |
| indikator | varchar(190) | tidak |  |
| pertanyaan | text | tidak |  |
| opsi | json | ya |  |
| skor_maks | decimal(14,4) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: UNIQUE (dimension_id, urutan), PRIMARY (id), INDEX (created_by).

### village_index_assessments

Riwayat Penilaian Indeks.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| version_id | bigint unsigned | tidak | village_index_versions.id |
| tahun | int | tidak |  |
| jenis | enum('resmi','internal','simulasi') | tidak |  |
| nilai | decimal(14,4) | ya |  |
| status_desa | enum('mandiri','maju','berkembang','tertinggal','sangat_tertinggal','belum_dihitung') | tidak |  |
| status | enum('draf','menunggu_verifikasi','perlu_perbaikan','terverifikasi','ditolak') | tidak |  |
| cakupan | decimal(14,2) | tidak |  |
| sumber | varchar(190) | tidak |  |
| salinan_metode | json | ya |  |
| dihitung_pada | datetime | ya |  |
| catatan | text | ya |  |
| kunci_impor | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: UNIQUE (village_id, version_id, tahun, jenis), PRIMARY (id), INDEX (created_by), INDEX (village_id, status), INDEX (version_id).

### village_index_scores

Skor Rincian Indeks.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| assessment_id | bigint unsigned | tidak | village_index_assessments.id |
| dimension_id | bigint unsigned | tidak | village_index_dimensions.id |
| indicator_id | bigint unsigned | ya | village_index_indicators.id |
| skor | decimal(14,4) | ya |  |
| nilai | decimal(14,4) | ya |  |
| sumber | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: UNIQUE (assessment_id, dimension_id, indicator_id), PRIMARY (id), INDEX (village_id), INDEX (dimension_id), INDEX (indicator_id).

### village_index_history

Jejak Penilaian Indeks.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| assessment_id | bigint unsigned | tidak | village_index_assessments.id |
| waktu | datetime | tidak |  |
| keputusan | varchar(190) | tidak |  |
| nilai | decimal(14,4) | ya |  |
| status_desa | enum('mandiri','maju','berkembang','tertinggal','sangat_tertinggal','belum_dihitung') | ya |  |
| oleh | varchar(190) | ya |  |
| catatan | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (assessment_id), INDEX (created_by), INDEX (village_id).

## Pemeringkatan Desa

Basis data `smart_village_operations`.

### village_ranking_scopes

Kawasan dan Kelompok Pembanding.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| nama | varchar(190) | tidak |  |
| jenis | enum('kawasan','kelompok') | tidak |  |
| dasar | varchar(190) | ya |  |
| anggota | text | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by).

### village_ranking_snapshots

Hasil Pemeringkatan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| nama | varchar(190) | tidak |  |
| metrik | varchar(190) | tidak |  |
| jenis_skor | enum('resmi','internal') | tidak |  |
| metodologi | varchar(190) | tidak |  |
| tahun | int | tidak |  |
| tingkat | enum('nasional','provinsi','kabupaten','kecamatan','kawasan','kelompok') | tidak |  |
| wilayah_kode | varchar(190) | ya |  |
| wilayah_nama | varchar(190) | ya |  |
| populasi | int | tidak |  |
| terdaftar | int | ya |  |
| rata_rata | decimal(14,4) | ya |  |
| diterbitkan | tinyint(1) | tidak |  |
| dihitung_pada | datetime | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (metrik, tahun, tingkat, wilayah_kode), INDEX (created_by).

### village_rankings

Peringkat Desa.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| snapshot_id | bigint unsigned | tidak | village_ranking_snapshots.id |
| peringkat | int | tidak |  |
| skor | decimal(14,4) | tidak |  |
| status_desa | varchar(190) | ya |  |
| skor_sebelumnya | decimal(14,4) | ya |  |
| perubahan_skor | decimal(14,4) | ya |  |
| perubahan_persen | decimal(14,4) | ya |  |
| perubahan_peringkat | int | ya |  |
| sumber | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), UNIQUE (snapshot_id, village_id), INDEX (village_id).

## AI Village Advisor

Basis data `smart_village_operations`.

### village_recommendations

Daftar Rekomendasi.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| tahun | int | tidak |  |
| asal | enum('sdgs','indeks_desa','idm','kualitas_data','peringkat') | tidak |  |
| masalah | varchar(190) | tidak |  |
| indikator | varchar(190) | tidak |  |
| nilai_kini | varchar(190) | tidak |  |
| target | varchar(190) | tidak |  |
| sumber | varchar(190) | tidak |  |
| alasan | text | tidak |  |
| prioritas | enum('tinggi','sedang','rendah') | tidak |  |
| program | text | tidak |  |
| target_tahunan | varchar(190) | ya |  |
| anggaran | varchar(190) | ya |  |
| keyakinan | enum('tinggi','sedang','rendah') | tidak |  |
| perlu_verifikasi | varchar(190) | tidak |  |
| metode | varchar(190) | tidak |  |
| status | enum('usulan','diterima','ditunda','ditolak') | tidak |  |
| tanggapan | text | ya |  |
| ditanggapi_oleh | varchar(190) | ya |  |
| sidik | varchar(190) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), UNIQUE (village_id, sidik), INDEX (created_by), INDEX (village_id, status).

### village_scenarios

Skenario Tersimpan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nama | varchar(190) | tidak |  |
| metode | enum('indeks_desa','idm','sdgs') | tidak |  |
| acuan_id | int | tidak |  |
| tahun_dasar | int | tidak |  |
| jangka_tahun | int | tidak |  |
| nilai_awal | decimal(14,4) | ya |  |
| nilai_akhir | decimal(14,4) | ya |  |
| status_awal | varchar(190) | ya |  |
| status_akhir | varchar(190) | ya |  |
| status_target | varchar(190) | ya |  |
| anggaran | decimal(18,2) | tidak |  |
| catatan | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (village_id).

### village_scenario_details

Rincian Skenario.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| scenario_id | bigint unsigned | tidak | village_scenarios.id |
| indikator_id | int | tidak |  |
| nama | varchar(190) | tidak |  |
| nilai_awal | decimal(14,4) | ya |  |
| nilai_target | decimal(14,4) | tidak |  |
| dampak | decimal(14,4) | ya |  |
| program | varchar(190) | ya |  |
| anggaran | decimal(18,2) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (village_id), INDEX (scenario_id).

## Smart Governance

Basis data `smart_village_operations`.

### aparatur

Perangkat Desa.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| external_id | varchar(190) | ya |  |
| nama | varchar(190) | tidak |  |
| jabatan | varchar(190) | ya |  |
| nomor_sk | varchar(190) | ya |  |
| masa_jabatan | varchar(190) | ya |  |
| aktif | tinyint(1) | tidak |  |
| urutan | int | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, external_id), PRIMARY (id).

### statistik_penduduk

Statistik Penduduk.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| kelompok | enum('ringkasan','jenis_kelamin','umur','dusun','agama','pendidikan','pekerjaan') | tidak |  |
| kunci | varchar(190) | tidak |  |
| label | varchar(190) | tidak |  |
| laki | int | tidak |  |
| perempuan | int | tidak |  |
| jumlah | int | tidak |  |
| per_tanggal | date | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (village_id).

### layanan_surat

Arsip Layanan Surat.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| external_id | varchar(190) | ya |  |
| tanggal | date | tidak |  |
| jenis_surat | varchar(190) | tidak |  |
| nomor_surat | varchar(190) | ya |  |
| penandatangan | varchar(190) | ya |  |
| status | enum('konsep','verifikasi','selesai','ditolak') | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, external_id), INDEX (village_id, status), INDEX (village_id, tanggal), PRIMARY (id).

### permohonan_surat

Permohonan Surat Online.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| external_id | varchar(190) | ya |  |
| tanggal | date | tidak |  |
| jenis_surat | varchar(190) | tidak |  |
| nomor_antrean | varchar(190) | ya |  |
| status | enum('belum_lengkap','sedang_diperiksa','menunggu_tanda_tangan','siap_diambil','sudah_diambil','dibatalkan') | tidak |  |
| tanggal_ubah | date | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, external_id), INDEX (village_id, status), INDEX (village_id, tanggal), PRIMARY (id).

### surat_masuk

Surat Masuk.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| external_id | varchar(190) | ya |  |
| tanggal | date | tidak |  |
| nomor_surat | varchar(190) | ya |  |
| pengirim | varchar(190) | ya |  |
| ringkasan | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), UNIQUE (village_id, external_id), INDEX (village_id, tanggal).

### surat_keluar

Surat Keluar.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| external_id | varchar(190) | ya |  |
| tanggal | date | tidak |  |
| nomor_surat | varchar(190) | ya |  |
| tujuan | varchar(190) | ya |  |
| ringkasan | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), UNIQUE (village_id, external_id), INDEX (village_id, tanggal).

### inventaris

Inventaris dan Aset Desa.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| external_id | varchar(190) | ya |  |
| golongan | enum('tanah','peralatan','gedung','jalan','aset_tetap_lain','konstruksi') | tidak |  |
| nama_barang | varchar(190) | tidak |  |
| kode_barang | varchar(190) | ya |  |
| tahun | int | ya |  |
| asal | varchar(190) | ya |  |
| harga | decimal(18,2) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, external_id), PRIMARY (id).

### anggaran

Transparansi Anggaran.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| external_id | varchar(190) | ya |  |
| tahun | int | tidak |  |
| jenis | enum('pendapatan','belanja','pembiayaan') | tidak |  |
| kode | varchar(190) | ya |  |
| uraian | varchar(190) | tidak |  |
| anggaran | decimal(18,2) | tidak |  |
| realisasi | decimal(18,2) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, external_id), PRIMARY (id).

### agenda

Agenda Desa.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| judul | varchar(190) | tidak |  |
| mulai | datetime | tidak |  |
| selesai | datetime | ya |  |
| lokasi | varchar(190) | ya |  |
| penyelenggara | varchar(190) | ya |  |
| keterangan | text | ya |  |
| publik | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id, mulai), PRIMARY (id).

### berita

Berita dan Pengumuman.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| jenis | enum('berita','pengumuman','potensi') | tidak |  |
| kategori | enum('umum','pemerintahan','pembangunan','pertanian','ekonomi','kesehatan','pendidikan','lingkungan','sosial_budaya') | tidak |  |
| judul | varchar(190) | tidak |  |
| ringkasan | varchar(190) | ya |  |
| isi | text | tidak |  |
| gambar | varchar(190) | ya |  |
| penulis | varchar(190) | ya |  |
| terbit_pada | date | tidak |  |
| status | enum('draf','terbit') | tidak |  |
| utama | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id, status), INDEX (village_id, terbit_pada), INDEX (status, terbit_pada), PRIMARY (id).

### galeri

Galeri.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| judul | varchar(190) | tidak |  |
| foto | varchar(190) | tidak |  |
| keterangan | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), PRIMARY (id).

### dokumen_publik

Dokumen dan Regulasi.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| jenis | enum('perdes','perkades','sk','sop','persyaratan_layanan','laporan','lainnya') | tidak |  |
| judul | varchar(190) | tidak |  |
| nomor | varchar(190) | ya |  |
| tahun | int | ya |  |
| isi_teks | text | tidak |  |
| berkas | varchar(190) | ya |  |
| akses | enum('publik','internal') | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), PRIMARY (id).

## Smart Farming

Basis data `smart_village_operations`.

### kelompok_tani

Kelompok Tani.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nama | varchar(190) | tidak |  |
| ketua | varchar(190) | ya |  |
| tahun_berdiri | int | ya |  |
| kelas | enum('pemula','lanjut','madya','utama') | ya |  |
| alamat | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, nama), PRIMARY (id).

### petani

Petani.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| kelompok_tani_id | bigint unsigned | ya | kelompok_tani.id |
| nama | varchar(190) | tidak |  |
| nik | text, terenkripsi | ya |  |
| jenis_kelamin | enum('L','P') | tidak |  |
| telepon | varchar(190) | ya |  |
| alamat | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), INDEX (kelompok_tani_id), PRIMARY (id).

### lahan

Lahan Pertanian.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| petani_id | bigint unsigned | tidak | petani.id |
| nama | varchar(190) | tidak |  |
| jenis_lahan | enum('sawah_irigasi','sawah_tadah_hujan','tegalan','kebun','pekarangan') | tidak |  |
| status_kelola | enum('milik','sewa','bagi_hasil','pinjam') | tidak |  |
| luas_ha | decimal(14,4) | tidak |  |
| lat | decimal(10,7) | ya |  |
| lng | decimal(10,7) | ya |  |
| batas | json | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), INDEX (petani_id), PRIMARY (id).

### tanam

Musim Tanam.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| kode | varchar(190) | tidak |  |
| lahan_id | bigint unsigned | tidak | lahan.id |
| komoditas_id | bigint unsigned | tidak | komoditas.id |
| tanggal_tanam | date | tidak |  |
| estimasi_panen | date | tidak |  |
| luas_tanam_ha | decimal(14,4) | tidak |  |
| estimasi_produksi_kg | decimal(16,3) | ya |  |
| kondisi | enum('baik','cukup','terganggu','gagal') | tidak |  |
| status | enum('rencana','tumbuh','panen','selesai','gagal') | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), UNIQUE (village_id, kode), INDEX (komoditas_id), INDEX (lahan_id), INDEX (village_id, status), INDEX (village_id, tanggal_tanam).

### panen

Realisasi Panen.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| tanam_id | bigint unsigned | tidak | tanam.id |
| tanggal | date | tidak |  |
| jumlah_kg | decimal(16,3) | tidak |  |
| mutu | enum('A','B','C') | tidak |  |
| harga_kg | decimal(18,2) | tidak |  |
| pendapatan | decimal(18,2) | tidak |  |
| foto | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (tanam_id), INDEX (village_id, tanggal), PRIMARY (id).

### saprodi

Sarana Produksi dan Biaya.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| tanam_id | bigint unsigned | tidak | tanam.id |
| tanggal | date | tidak |  |
| jenis | enum('benih','pupuk','pestisida','tenaga_kerja','sewa_alat','lainnya') | tidak |  |
| nama | varchar(190) | tidak |  |
| jumlah | decimal(16,3) | tidak |  |
| satuan | varchar(190) | tidak |  |
| biaya | decimal(18,2) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (tanam_id), INDEX (village_id, tanggal).

### hama

Pemantauan Hama.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| lahan_id | bigint unsigned | tidak | lahan.id |
| tanggal | date | tidak |  |
| jenis_hama | varchar(190) | tidak |  |
| tingkat | enum('ringan','sedang','berat','puso') | tidak |  |
| tindakan | text | ya |  |
| foto | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (lahan_id), INDEX (village_id, tanggal), PRIMARY (id).

### cuaca

Catatan Cuaca.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| tanggal | date | tidak |  |
| curah_hujan_mm | decimal(14,2) | tidak |  |
| suhu_min | decimal(14,2) | ya |  |
| suhu_maks | decimal(14,2) | ya |  |
| kelembapan | decimal(14,2) | ya |  |
| sumber | varchar(190) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id, tanggal), UNIQUE (village_id, tanggal), PRIMARY (id).

## Ketahanan Pangan

Basis data `smart_village_operations`.

### kebutuhan_pangan

Kebutuhan Pangan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| komoditas_id | bigint unsigned | tidak | komoditas.id |
| tahun | int | tidak |  |
| jumlah_penduduk | int | tidak |  |
| konsumsi_kg_kapita_tahun | decimal(14,2) | tidak |  |
| sumber | varchar(190) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), INDEX (komoditas_id), PRIMARY (id).

### harga_pangan

Harga Pangan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| komoditas_id | bigint unsigned | tidak | komoditas.id |
| tanggal | date | tidak |  |
| harga | decimal(18,2) | tidak |  |
| lokasi | varchar(190) | tidak |  |
| sumber | varchar(190) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (komoditas_id), INDEX (village_id, tanggal), PRIMARY (id).

### distribusi_pangan

Distribusi Pangan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| komoditas_id | bigint unsigned | tidak | komoditas.id |
| tanggal | date | tidak |  |
| arah | enum('masuk_desa','keluar_desa','bantuan_warga') | tidak |  |
| jumlah_kg | decimal(16,3) | tidak |  |
| tujuan | varchar(190) | tidak |  |
| keterangan | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (komoditas_id), INDEX (village_id, tanggal), PRIMARY (id).

### konsumsi_pangan

Survei Konsumsi.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| komoditas_id | bigint unsigned | tidak | komoditas.id |
| periode | date | tidak |  |
| jumlah_kg | decimal(16,3) | tidak |  |
| jumlah_responden | int | ya |  |
| metode | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (komoditas_id), INDEX (village_id, periode), PRIMARY (id).

## Lumbung Pangan

Basis data `smart_village_operations`.

### gudang

Gudang.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nama | varchar(190) | tidak |  |
| kapasitas_kg | decimal(16,3) | tidak |  |
| penanggung_jawab | varchar(190) | ya |  |
| kondisi | enum('baik','perlu_perbaikan','rusak') | tidak |  |
| alamat | varchar(190) | ya |  |
| lat | decimal(10,7) | ya |  |
| lng | decimal(10,7) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, nama), PRIMARY (id).

### mitra_lumbung

Pemasok dan Penerima.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nama | varchar(190) | tidak |  |
| jenis | enum('petani','supplier','penerima','bumdes','dapur_mbg') | tidak |  |
| petani_id | bigint unsigned | ya | petani.id |
| telepon | varchar(190) | ya |  |
| alamat | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), INDEX (petani_id), PRIMARY (id).

### batas_stok

Batas Stok.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| gudang_id | bigint unsigned | tidak | gudang.id |
| komoditas_id | bigint unsigned | tidak | komoditas.id |
| stok_minimum | decimal(16,3) | tidak |  |
| stok_maksimum | decimal(16,3) | ya |  |
| hari_peringatan | int | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), INDEX (gudang_id), INDEX (komoditas_id), PRIMARY (id).

### batch_stok

Batch Stok.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nomor_batch | varchar(190) | tidak |  |
| gudang_id | bigint unsigned | tidak | gudang.id |
| komoditas_id | bigint unsigned | tidak | komoditas.id |
| mitra_id | bigint unsigned | ya | mitra_lumbung.id |
| panen_id | bigint unsigned | ya | panen.id |
| tanggal_masuk | date | tidak |  |
| kedaluwarsa | date | ya |  |
| mutu | enum('A','B','C') | tidak |  |
| jumlah_awal | decimal(16,3) | tidak |  |
| sisa | decimal(16,3) | tidak |  |
| harga_beli | decimal(18,2) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (gudang_id), INDEX (komoditas_id), INDEX (mitra_id), UNIQUE (village_id, nomor_batch), INDEX (panen_id), INDEX (village_id, tanggal_masuk), PRIMARY (id).

### mutasi_stok

Kartu Stok.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nomor | varchar(190) | tidak |  |
| tanggal | date | tidak |  |
| jenis | enum('masuk','keluar','transfer_masuk','transfer_keluar','opname') | tidak |  |
| gudang_id | bigint unsigned | tidak | gudang.id |
| komoditas_id | bigint unsigned | tidak | komoditas.id |
| batch_id | bigint unsigned | tidak | batch_stok.id |
| mitra_id | bigint unsigned | ya | mitra_lumbung.id |
| jumlah | decimal(16,3) | tidak |  |
| saldo | decimal(16,3) | tidak |  |
| harga | decimal(18,2) | tidak |  |
| keterangan | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (batch_id), INDEX (created_by), INDEX (gudang_id), INDEX (komoditas_id), INDEX (mitra_id), INDEX (village_id, tanggal), PRIMARY (id).

## BUMDes

Basis data `smart_village_operations`.

### bumdes

Profil BUMDes.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nama | varchar(190) | tidak |  |
| nomor_badan_hukum | varchar(190) | ya |  |
| nomor_perdes | varchar(190) | ya |  |
| tanggal_berdiri | date | ya |  |
| modal_awal | decimal(18,2) | tidak |  |
| persen_pades | decimal(14,2) | tidak |  |
| telepon | varchar(190) | ya |  |
| alamat | varchar(190) | ya |  |
| lat | decimal(10,7) | ya |  |
| lng | decimal(10,7) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, nama), PRIMARY (id).

### unit_usaha

Unit Usaha.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| bumdes_id | bigint unsigned | tidak | bumdes.id |
| nama | varchar(190) | tidak |  |
| jenis | enum('perdagangan','jasa','simpan_pinjam','produksi','wisata','persewaan') | tidak |  |
| penanggung_jawab | varchar(190) | ya |  |
| aktif | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (bumdes_id), INDEX (created_by), INDEX (village_id).

### pengurus_bumdes

Pengurus dan Karyawan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| bumdes_id | bigint unsigned | tidak | bumdes.id |
| nama | varchar(190) | tidak |  |
| jabatan | varchar(190) | tidak |  |
| jenis | enum('penasihat','pengawas','pelaksana','karyawan') | tidak |  |
| mulai | date | ya |  |
| telepon | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (bumdes_id), INDEX (created_by), INDEX (village_id), PRIMARY (id).

### kategori_produk

Kategori Produk.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nama | varchar(190) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, nama), PRIMARY (id).

### produk

Produk.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| unit_usaha_id | bigint unsigned | tidak | unit_usaha.id |
| kategori_produk_id | bigint unsigned | ya | kategori_produk.id |
| barcode | varchar(190) | tidak |  |
| nama | varchar(190) | tidak |  |
| satuan | varchar(190) | tidak |  |
| harga_beli | decimal(18,2) | tidak |  |
| harga_jual | decimal(18,2) | tidak |  |
| stok | decimal(16,3) | tidak |  |
| stok_minimum | decimal(16,3) | tidak |  |
| foto | varchar(190) | ya |  |
| deskripsi | text | ya |  |
| tampil_katalog | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), UNIQUE (village_id, barcode), INDEX (created_by), INDEX (kategori_produk_id), INDEX (unit_usaha_id).

### mitra_bumdes

Supplier dan Pelanggan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nama | varchar(190) | tidak |  |
| jenis | enum('supplier','pelanggan') | tidak |  |
| telepon | varchar(190) | ya |  |
| alamat | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), PRIMARY (id).

### pembelian

Riwayat Pembelian.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nomor | varchar(190) | tidak |  |
| unit_usaha_id | bigint unsigned | tidak | unit_usaha.id |
| mitra_id | bigint unsigned | ya | mitra_bumdes.id |
| tanggal | date | tidak |  |
| metode | enum('tunai','utang') | tidak |  |
| total | decimal(18,2) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (mitra_id), UNIQUE (village_id, nomor), INDEX (village_id, tanggal), INDEX (unit_usaha_id), PRIMARY (id).

### pembelian_item

Rincian Pembelian.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| pembelian_id | bigint unsigned | tidak | pembelian.id |
| produk_id | bigint unsigned | tidak | produk.id |
| jumlah | decimal(16,3) | tidak |  |
| harga | decimal(18,2) | tidak |  |
| subtotal | decimal(18,2) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), INDEX (pembelian_id), INDEX (produk_id), PRIMARY (id).

### mutasi_produk

Kartu Persediaan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nomor | varchar(190) | tidak |  |
| tanggal | date | tidak |  |
| produk_id | bigint unsigned | tidak | produk.id |
| jenis | enum('pembelian','penjualan','retur','pembatalan','opname','pesanan') | tidak |  |
| jumlah | decimal(16,3) | tidak |  |
| saldo | decimal(16,3) | tidak |  |
| nilai | decimal(18,2) | tidak |  |
| keterangan | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (produk_id), INDEX (village_id, tanggal), PRIMARY (id).

### akun

Bagan Akun.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| kode | varchar(190) | tidak |  |
| nama | varchar(190) | tidak |  |
| jenis | enum('aset','kewajiban','modal','pendapatan','beban') | tidak |  |
| arus_kas | enum('operasi','investasi','pendanaan') | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, kode), PRIMARY (id).

### jurnal

Jurnal Umum.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nomor | varchar(190) | tidak |  |
| unit_usaha_id | bigint unsigned | tidak | unit_usaha.id |
| tanggal | date | tidak |  |
| keterangan | varchar(190) | tidak |  |
| sumber | varchar(190) | ya |  |
| total | decimal(18,2) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, nomor), INDEX (village_id, tanggal), INDEX (unit_usaha_id), PRIMARY (id).

### jurnal_detail

Rincian Jurnal.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| jurnal_id | bigint unsigned | tidak | jurnal.id |
| akun_id | bigint unsigned | tidak | akun.id |
| debit | decimal(18,2) | tidak |  |
| kredit | decimal(18,2) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (akun_id), INDEX (created_by), INDEX (village_id), INDEX (jurnal_id), PRIMARY (id).

### utang_piutang

Utang dan Piutang.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nomor | varchar(190) | tidak |  |
| unit_usaha_id | bigint unsigned | tidak | unit_usaha.id |
| jenis | enum('utang','piutang') | tidak |  |
| mitra_id | bigint unsigned | ya | mitra_bumdes.id |
| tanggal | date | tidak |  |
| jatuh_tempo | date | ya |  |
| jumlah | decimal(18,2) | tidak |  |
| terbayar | decimal(18,2) | tidak |  |
| status | enum('belum_lunas','lunas') | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (mitra_id), UNIQUE (village_id, nomor), INDEX (village_id, status), INDEX (village_id, tanggal), INDEX (unit_usaha_id).

### aset_bumdes

Aset BUMDes.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| unit_usaha_id | bigint unsigned | tidak | unit_usaha.id |
| nama | varchar(190) | tidak |  |
| jenis | enum('kendaraan','bangunan','peralatan','inventaris') | tidak |  |
| tanggal_perolehan | date | tidak |  |
| nilai_perolehan | decimal(18,2) | tidak |  |
| nilai_residu | decimal(18,2) | tidak |  |
| umur_bulan | int | tidak |  |
| akumulasi_penyusutan | decimal(18,2) | tidak |  |
| kondisi | enum('baik','rusak_ringan','rusak_berat') | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), INDEX (unit_usaha_id), PRIMARY (id).

### pemeliharaan_aset

Pemeliharaan Aset.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| aset_bumdes_id | bigint unsigned | tidak | aset_bumdes.id |
| tanggal | date | tidak |  |
| uraian | varchar(190) | tidak |  |
| biaya | decimal(18,2) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (aset_bumdes_id), INDEX (created_by), INDEX (village_id, tanggal), PRIMARY (id).

### pesanan

Pesanan Marketplace.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nomor | varchar(190) | tidak |  |
| produk_id | bigint unsigned | tidak | produk.id |
| tanggal | date | tidak |  |
| nama_pemesan | varchar(190) | tidak |  |
| telepon | text, terenkripsi | tidak |  |
| alamat_kirim | text, terenkripsi | tidak |  |
| jumlah | decimal(16,3) | tidak |  |
| total | decimal(18,2) | tidak |  |
| pembayaran | enum('belum','lunas') | tidak |  |
| status | enum('baru','diproses','dikirim','selesai','dibatalkan') | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, nomor), INDEX (produk_id), INDEX (village_id, status), INDEX (village_id, tanggal), PRIMARY (id).

## Smart POS

Basis data `smart_village_operations`.

### shift_kasir

Shift Kasir.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| unit_usaha_id | bigint unsigned | tidak | unit_usaha.id |
| nama_kasir | varchar(190) | tidak |  |
| dibuka_pada | datetime | tidak |  |
| ditutup_pada | datetime | ya |  |
| kas_awal | decimal(18,2) | tidak |  |
| kas_sistem | decimal(18,2) | ya |  |
| kas_fisik | decimal(18,2) | ya |  |
| selisih | decimal(18,2) | ya |  |
| status | enum('buka','tutup') | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (village_id, status), INDEX (village_id, dibuka_pada), INDEX (unit_usaha_id).

### penjualan

Transaksi Penjualan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nomor | varchar(190) | tidak |  |
| unit_usaha_id | bigint unsigned | tidak | unit_usaha.id |
| shift_kasir_id | bigint unsigned | tidak | shift_kasir.id |
| tanggal | datetime | tidak |  |
| pelanggan_id | bigint unsigned | ya | mitra_bumdes.id |
| subtotal | decimal(18,2) | tidak |  |
| diskon | decimal(18,2) | tidak |  |
| total | decimal(18,2) | tidak |  |
| hpp | decimal(18,2) | tidak |  |
| metode | enum('tunai','transfer','digital_manual','piutang') | tidak |  |
| dibayar | decimal(18,2) | tidak |  |
| kembali | decimal(18,2) | tidak |  |
| referensi_bayar | varchar(190) | ya |  |
| status | enum('selesai','diretur_sebagian','diretur','dibatalkan') | tidak |  |
| alasan | varchar(190) | ya |  |
| disetujui_oleh | int | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, nomor), INDEX (pelanggan_id), INDEX (shift_kasir_id), INDEX (village_id, status), INDEX (village_id, tanggal), INDEX (unit_usaha_id), PRIMARY (id).

### penjualan_item

Rincian Penjualan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| penjualan_id | bigint unsigned | tidak | penjualan.id |
| produk_id | bigint unsigned | tidak | produk.id |
| nama_produk | varchar(190) | tidak |  |
| jumlah | decimal(16,3) | tidak |  |
| jumlah_retur | decimal(16,3) | tidak |  |
| harga | decimal(18,2) | tidak |  |
| harga_pokok | decimal(18,2) | tidak |  |
| subtotal | decimal(18,2) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), INDEX (penjualan_id), INDEX (produk_id), PRIMARY (id).

## Smart Posyandu

Basis data `smart_village_operations`.

### posyandu

Posyandu.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nama | varchar(190) | tidak |  |
| strata | enum('pratama','madya','purnama','mandiri') | ya |  |
| alamat | varchar(190) | ya |  |
| lat | decimal(10,7) | ya |  |
| lng | decimal(10,7) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, nama), PRIMARY (id).

### kader

Kader.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| posyandu_id | bigint unsigned | tidak | posyandu.id |
| nama | varchar(190) | tidak |  |
| telepon | varchar(190) | ya |  |
| aktif | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), INDEX (posyandu_id), PRIMARY (id).

### jadwal_posyandu

Jadwal Posyandu.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| posyandu_id | bigint unsigned | tidak | posyandu.id |
| waktu | datetime | tidak |  |
| kegiatan | varchar(190) | tidak |  |
| keterangan | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (posyandu_id), INDEX (village_id, waktu), PRIMARY (id).

### balita

Bayi dan Balita.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| posyandu_id | bigint unsigned | tidak | posyandu.id |
| nama | text, terenkripsi | tidak |  |
| nik | text, terenkripsi | ya |  |
| jenis_kelamin | enum('L','P') | tidak |  |
| tanggal_lahir | date | tidak |  |
| nama_ibu | text, terenkripsi | tidak |  |
| berat_lahir_kg | decimal(14,2) | ya |  |
| panjang_lahir_cm | decimal(14,2) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), INDEX (posyandu_id), PRIMARY (id).

### pemeriksaan_balita

Pemeriksaan Balita.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| balita_id | bigint unsigned | tidak | balita.id |
| tanggal | date | tidak |  |
| berat_kg | decimal(14,2) | tidak |  |
| tinggi_cm | decimal(14,2) | tidak |  |
| cara_ukur | enum('telentang','berdiri') | tidak |  |
| lingkar_kepala_cm | decimal(14,2) | ya |  |
| lila_cm | decimal(14,2) | ya |  |
| usia_bulan | int | ya |  |
| z_bbu | decimal(14,2) | ya |  |
| z_tbu | decimal(14,2) | ya |  |
| z_bbtb | decimal(14,2) | ya |  |
| indikasi_bbu | varchar(190) | ya |  |
| indikasi_tbu | varchar(190) | ya |  |
| indikasi_bbtb | varchar(190) | ya |  |
| perlu_tinjauan | tinyint(1) | tidak |  |
| ditinjau_oleh | int | ya |  |
| catatan_tinjauan | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (balita_id), INDEX (created_by), INDEX (village_id, tanggal), PRIMARY (id).

### imunisasi

Imunisasi.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| balita_id | bigint unsigned | tidak | balita.id |
| tanggal | date | tidak |  |
| jenis_vaksin | varchar(190) | tidak |  |
| dosis_ke | int | tidak |  |
| petugas | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (balita_id), INDEX (created_by), INDEX (village_id, tanggal), PRIMARY (id).

### pmt

Pemberian Makanan Tambahan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| balita_id | bigint unsigned | tidak | balita.id |
| tanggal | date | tidak |  |
| jenis | varchar(190) | tidak |  |
| jumlah | varchar(190) | tidak |  |
| keterangan | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (balita_id), INDEX (created_by), INDEX (village_id, tanggal), PRIMARY (id).

## Smart Health

Basis data `smart_village_operations`.

### fasilitas_kesehatan

Fasilitas Kesehatan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nama | varchar(190) | tidak |  |
| jenis | enum('puskesmas','pustu','polindes','klinik','rumah_sakit') | tidak |  |
| telepon | varchar(190) | ya |  |
| alamat | varchar(190) | ya |  |
| lat | decimal(10,7) | ya |  |
| lng | decimal(10,7) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), PRIMARY (id).

### ibu

Ibu Hamil dan Menyusui.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| posyandu_id | bigint unsigned | tidak | posyandu.id |
| nama | text, terenkripsi | tidak |  |
| nik | text, terenkripsi | ya |  |
| tanggal_lahir | date | ya |  |
| status | enum('hamil','menyusui','selesai') | tidak |  |
| hpht | date | ya |  |
| perkiraan_lahir | date | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (posyandu_id), INDEX (village_id, status), PRIMARY (id).

### pemeriksaan_ibu

Pemeriksaan Ibu.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| ibu_id | bigint unsigned | tidak | ibu.id |
| tanggal | date | tidak |  |
| berat_kg | decimal(14,2) | ya |  |
| tekanan_darah | varchar(190) | ya |  |
| lila_cm | decimal(14,2) | ya |  |
| tinggi_fundus_cm | decimal(14,2) | ya |  |
| tablet_fe | int | ya |  |
| catatan | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (ibu_id), INDEX (village_id, tanggal), PRIMARY (id).

### rujukan

Rujukan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| balita_id | bigint unsigned | ya | balita.id |
| ibu_id | bigint unsigned | ya | ibu.id |
| fasilitas_kesehatan_id | bigint unsigned | tidak | fasilitas_kesehatan.id |
| tanggal | date | tidak |  |
| alasan | text | tidak |  |
| status | enum('diajukan','diterima','selesai') | tidak |  |
| hasil | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (balita_id), INDEX (created_by), INDEX (fasilitas_kesehatan_id), INDEX (ibu_id), INDEX (village_id, status), INDEX (village_id, tanggal).

### intervensi

Riwayat Intervensi.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| balita_id | bigint unsigned | tidak | balita.id |
| tanggal | date | tidak |  |
| jenis | varchar(190) | tidak |  |
| pelaksana | varchar(190) | ya |  |
| hasil | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (balita_id), INDEX (created_by), INDEX (village_id, tanggal), PRIMARY (id).

## Smart Education

Basis data `smart_village_operations`.

### sekolah

Sekolah.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| npsn | varchar(190) | ya |  |
| nama | varchar(190) | tidak |  |
| jenjang | enum('PAUD','SD','MI','SMP','MTs','SMA','SMK','MA') | tidak |  |
| kepala_sekolah | varchar(190) | ya |  |
| telepon | varchar(190) | ya |  |
| alamat | varchar(190) | ya |  |
| penerima_mbg | int | tidak |  |
| lat | decimal(10,7) | ya |  |
| lng | decimal(10,7) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (village_id).

### kelas_agregat

Data Kelas (Agregat).

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| sekolah_id | bigint unsigned | tidak | sekolah.id |
| tahun_ajaran | varchar(190) | tidak |  |
| nama_kelas | varchar(190) | tidak |  |
| siswa_laki | int | tidak |  |
| siswa_perempuan | int | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), INDEX (sekolah_id), PRIMARY (id).

### jadwal_makan

Jadwal Distribusi MBG.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| sekolah_id | bigint unsigned | tidak | sekolah.id |
| hari | enum('senin','selasa','rabu','kamis','jumat','sabtu') | tidak |  |
| jam | time | tidak |  |
| jumlah_porsi | int | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), INDEX (sekolah_id), PRIMARY (id).

## Pendidikan dan Perpustakaan

Basis data `smart_village_operations`.

### buku_pustaka

Koleksi Buku.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| kode | varchar(190) | tidak |  |
| judul | varchar(190) | tidak |  |
| pengarang | varchar(190) | ya |  |
| penerbit | varchar(190) | ya |  |
| tahun | int | ya |  |
| isbn | varchar(190) | ya |  |
| kategori | enum('umum','anak','pertanian','kesehatan','agama','keterampilan','fiksi','referensi') | tidak |  |
| jumlah | int | tidak |  |
| rak | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, kode), PRIMARY (id).

### anggota_pustaka

Anggota Perpustakaan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nomor | varchar(190) | tidak |  |
| nama | text, terenkripsi | tidak |  |
| kontak | text, terenkripsi | ya |  |
| golongan | enum('anak','pelajar','umum') | tidak |  |
| aktif | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, nomor), PRIMARY (id).

### pinjaman_buku

Peminjaman Buku.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nomor | varchar(190) | ya |  |
| buku_pustaka_id | bigint unsigned | tidak | buku_pustaka.id |
| anggota_pustaka_id | bigint unsigned | tidak | anggota_pustaka.id |
| tanggal_pinjam | date | tidak |  |
| jatuh_tempo | date | tidak |  |
| tanggal_kembali | date | ya |  |
| status | enum('dipinjam','dikembalikan','hilang') | tidak |  |
| catatan | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (anggota_pustaka_id), INDEX (buku_pustaka_id), INDEX (created_by), UNIQUE (village_id, nomor), INDEX (village_id, status), INDEX (village_id, tanggal_pinjam), PRIMARY (id).

### kegiatan_literasi

Kegiatan Literasi.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nama | varchar(190) | tidak |  |
| jenis | enum('membaca','menulis','literasi_digital','literasi_keuangan','keaksaraan') | tidak |  |
| tanggal | date | tidak |  |
| tempat | varchar(190) | ya |  |
| peserta_laki | int | tidak |  |
| peserta_perempuan | int | tidak |  |
| hasil | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id, tanggal), PRIMARY (id).

### guru_sekolah

Guru dan Tenaga Pendidik.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| sekolah_id | bigint unsigned | tidak | sekolah.id |
| nama | varchar(190) | tidak |  |
| tugas | varchar(190) | tidak |  |
| kepegawaian | enum('asn','honorer','yayasan','relawan') | tidak |  |
| pendidikan | enum('SMA','D1','D2','D3','S1','S2','S3') | ya |  |
| kontak | text, terenkripsi | ya |  |
| aktif | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), INDEX (sekolah_id), PRIMARY (id).

### anak_putus_sekolah

Penanganan Anak Putus Sekolah.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nomor | varchar(190) | ya |  |
| nama | text, terenkripsi | tidak |  |
| kontak_wali | text, terenkripsi | ya |  |
| umur | int | tidak |  |
| jenis_kelamin | enum('L','P') | tidak |  |
| jenjang_terakhir | enum('belum_sekolah','SD','SMP','SMA') | tidak |  |
| penyebab | enum('ekonomi','jarak','disabilitas','bekerja','menikah','kesehatan','lainnya') | tidak |  |
| rencana | text | ya |  |
| status | enum('terdata','didampingi','kembali_sekolah','pendidikan_kesetaraan') | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, nomor), INDEX (village_id, status), PRIMARY (id).

### beasiswa_desa

Beasiswa dan Bantuan Pendidikan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| program | varchar(190) | tidak |  |
| tahun | int | tidak |  |
| sumber_dana | varchar(190) | tidak |  |
| penerima | text, terenkripsi | tidak |  |
| jenjang | enum('PAUD','SD','SMP','SMA','perguruan_tinggi') | tidak |  |
| nilai | decimal(18,2) | tidak |  |
| status | enum('diusulkan','disalurkan','dibatalkan') | tidak |  |
| catatan | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id, status), PRIMARY (id).

### pendidikan_nonformal

Pendidikan Nonformal.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nama | varchar(190) | tidak |  |
| jenis | enum('paket_a','paket_b','paket_c','kursus','keagamaan','pelatihan_kerja') | tidak |  |
| penyelenggara | varchar(190) | tidak |  |
| peserta | int | tidak |  |
| mulai | date | ya |  |
| selesai | date | ya |  |
| aktif | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), PRIMARY (id).

## Smart MBG

Basis data `smart_village_operations`.

### dapur

Dapur MBG / SPPG.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| kode_sppg | varchar(190) | tidak |  |
| nama | varchar(190) | tidak |  |
| kapasitas_porsi | int | tidak |  |
| penanggung_jawab | varchar(190) | ya |  |
| nomor_slhs | varchar(190) | ya |  |
| alamat | varchar(190) | ya |  |
| lat | decimal(10,7) | ya |  |
| lng | decimal(10,7) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, kode_sppg), PRIMARY (id).

### petugas_dapur

Petugas Dapur.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| dapur_id | bigint unsigned | tidak | dapur.id |
| nama | varchar(190) | tidak |  |
| tugas | enum('kepala','ahli_gizi','akuntan','juru_masak','pengemasan','distribusi','kebersihan') | tidak |  |
| telepon | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (dapur_id), INDEX (village_id), PRIMARY (id).

### pemasok_mbg

Pemasok Bahan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nama | varchar(190) | tidak |  |
| jenis | enum('petani','lumbung','bumdes','umkm','luar_desa') | tidak |  |
| telepon | varchar(190) | ya |  |
| alamat | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), PRIMARY (id).

### menu_mbg

Menu.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nama | varchar(190) | tidak |  |
| jenis_pangan | enum('matang_panas','matang_dingin','kering','segar') | tidak |  |
| sasaran | enum('paud','sd','smp','sma','balita','ibu') | tidak |  |
| keterangan | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, nama), PRIMARY (id).

### menu_bahan

Komposisi Menu.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| menu_mbg_id | bigint unsigned | tidak | menu_mbg.id |
| komoditas_id | bigint unsigned | tidak | komoditas.id |
| gram_per_porsi | decimal(14,2) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), INDEX (komoditas_id), INDEX (menu_mbg_id), PRIMARY (id).

### penerimaan_bahan

Penerimaan Bahan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nomor | varchar(190) | tidak |  |
| dapur_id | bigint unsigned | tidak | dapur.id |
| pemasok_mbg_id | bigint unsigned | tidak | pemasok_mbg.id |
| komoditas_id | bigint unsigned | tidak | komoditas.id |
| tanggal | date | tidak |  |
| jumlah_kg | decimal(16,3) | tidak |  |
| harga_total | decimal(18,2) | tidak |  |
| suhu_terima | decimal(14,2) | ya |  |
| hasil_periksa | enum('diterima','diterima_bersyarat','ditolak') | tidak |  |
| lokasi_simpan | enum('kering','chiller','freezer') | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (dapur_id), INDEX (komoditas_id), UNIQUE (village_id, nomor), INDEX (pemasok_mbg_id), INDEX (village_id, tanggal), PRIMARY (id).

### aturan_pangan

Aturan Keamanan Pangan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| nama | varchar(190) | tidak |  |
| jenis_pangan | enum('matang_panas','matang_dingin','kering','segar') | tidak |  |
| suhu_min | decimal(14,2) | ya |  |
| suhu_maks | decimal(14,2) | ya |  |
| batas_menit | int | ya |  |
| batas_menit_tanpa_suhu | int | ya |  |
| dasar | varchar(190) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), PRIMARY (id).

### produksi

Produksi.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nomor_batch | varchar(190) | ya |  |
| dapur_id | bigint unsigned | tidak | dapur.id |
| menu_mbg_id | bigint unsigned | tidak | menu_mbg.id |
| tanggal | date | tidak |  |
| jam_mulai | datetime | ya |  |
| jam_selesai | datetime | ya |  |
| jam_siap | datetime | ya |  |
| suhu_simpan | decimal(14,2) | ya |  |
| jumlah_porsi | int | tidak |  |
| biaya_bahan | decimal(18,2) | tidak |  |
| biaya_operasional | decimal(18,2) | tidak |  |
| petugas_dapur_id | bigint unsigned | ya | petugas_dapur.id |
| foto | varchar(190) | ya |  |
| tahap | enum('rencana','pengolahan','pengemasan','siap','selesai') | tidak |  |
| status_periksa | enum('belum','lulus','tidak_lulus') | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (dapur_id), INDEX (menu_mbg_id), UNIQUE (village_id, nomor_batch), INDEX (petugas_dapur_id), INDEX (village_id, tanggal).

### surat_jalan

Surat Jalan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nomor | varchar(190) | tidak |  |
| produksi_id | bigint unsigned | tidak | produksi.id |
| sekolah_id | bigint unsigned | tidak | sekolah.id |
| jumlah_porsi | int | tidak |  |
| pengantar | varchar(190) | ya |  |
| jam_berangkat | datetime | ya |  |
| jam_diterima | datetime | ya |  |
| target_tiba | datetime | tidak |  |
| nama_penerima | varchar(190) | ya |  |
| porsi_diterima | int | ya |  |
| foto_terima | varchar(190) | ya |  |
| tanda_tangan | varchar(190) | ya |  |
| suhu_terima | decimal(14,2) | ya |  |
| status | enum('disiapkan','dikirim','diterima','ditolak') | tidak |  |
| catatan | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), UNIQUE (village_id, nomor), INDEX (produksi_id), INDEX (sekolah_id), INDEX (village_id, status), INDEX (village_id, jam_berangkat).

### evaluasi_mbg

Evaluasi Makanan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| surat_jalan_id | bigint unsigned | tidak | surat_jalan.id |
| sekolah_id | bigint unsigned | tidak | sekolah.id |
| tanggal | date | tidak |  |
| nilai_rasa | int | tidak |  |
| nilai_mutu | int | tidak |  |
| sisa_porsi | int | tidak |  |
| keluhan | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (sekolah_id), INDEX (surat_jalan_id), INDEX (village_id, tanggal), PRIMARY (id).

## Smart UMKM

Basis data `smart_village_operations`.

### umkm

Pelaku UMKM.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nama_usaha | varchar(190) | tidak |  |
| pemilik | varchar(190) | tidak |  |
| kategori | enum('kuliner','kerajinan','pertanian','perdagangan','jasa','fesyen','lainnya') | tidak |  |
| nib | varchar(190) | ya |  |
| izin_lain | varchar(190) | ya |  |
| telepon | varchar(190) | ya |  |
| alamat | varchar(190) | ya |  |
| deskripsi | text | ya |  |
| foto | varchar(190) | ya |  |
| lat | decimal(10,7) | ya |  |
| lng | decimal(10,7) | ya |  |
| status | enum('diajukan','terverifikasi','nonaktif') | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (village_id, status).

### produk_umkm

Produk UMKM.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| umkm_id | bigint unsigned | tidak | umkm.id |
| external_id | varchar(190) | ya |  |
| nama | varchar(190) | tidak |  |
| harga | decimal(18,2) | tidak |  |
| satuan | varchar(190) | tidak |  |
| stok | decimal(16,3) | tidak |  |
| foto | varchar(190) | ya |  |
| deskripsi | text | ya |  |
| unggulan | tinyint(1) | tidak |  |
| tampil | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), UNIQUE (village_id, external_id), INDEX (umkm_id).

### promosi_umkm

Promosi.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| produk_umkm_id | bigint unsigned | tidak | produk_umkm.id |
| judul | varchar(190) | tidak |  |
| diskon_persen | decimal(14,2) | tidak |  |
| mulai | date | tidak |  |
| selesai | date | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (produk_umkm_id), INDEX (village_id, mulai).

### penjualan_umkm

Penjualan dan Pesanan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nomor | varchar(190) | ya |  |
| produk_umkm_id | bigint unsigned | tidak | produk_umkm.id |
| tanggal | date | tidak |  |
| nama_pembeli | varchar(190) | ya |  |
| kontak_pembeli | text, terenkripsi | ya |  |
| jumlah | decimal(16,3) | tidak |  |
| harga | decimal(18,2) | ya |  |
| total | decimal(18,2) | ya |  |
| saluran | enum('langsung','marketplace') | tidak |  |
| status | enum('baru','diproses','dikirim','selesai','dibatalkan') | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, nomor), INDEX (produk_umkm_id), INDEX (village_id, status), INDEX (village_id, tanggal), PRIMARY (id).

## Smart GIS

Basis data `smart_village_operations`.

### objek_peta

Objek Peta.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nama | varchar(190) | tidak |  |
| lapisan | enum('batas_desa','batas_dusun','batas_rw','batas_rt','kantor_desa','jalan','jembatan','irigasi','fasilitas_umum','lainnya') | tidak |  |
| geometri | json | tidak |  |
| luas_m2 | decimal(14,2) | ya |  |
| panjang_m | decimal(14,2) | ya |  |
| warna | varchar(190) | tidak |  |
| keterangan | text | ya |  |
| publik | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), PRIMARY (id).

## API Integration Hub

Basis data `smart_village_operations`.

### data_source_references

Rujukan Sumber Data.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| nama | varchar(190) | tidak |  |
| pemilik | varchar(190) | tidak |  |
| regulasi | varchar(190) | ya |  |
| url | varchar(190) | tidak |  |
| diperiksa_pada | date | tidak |  |
| catatan | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), PRIMARY (id).

### api_providers

Penyedia Layanan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| kode | varchar(190) | tidak |  |
| nama | varchar(190) | tidak |  |
| pemilik | varchar(190) | tidak |  |
| adapter | enum('bmkg','bps','json','berkas') | tidak |  |
| base_url | varchar(190) | ya |  |
| dokumentasi_url | varchar(190) | ya |  |
| ketersediaan | enum('api_resmi_terverifikasi','memerlukan_api_key','memerlukan_kerja_sama','memerlukan_otorisasi','data_publik_tersedia','import_file','belum_tersedia','tidak_aktif') | tidak |  |
| autentikasi | enum('tanpa','bearer','header','query','path') | tidak |  |
| nama_parameter_kunci | varchar(190) | ya |  |
| timeout_detik | int | tidak |  |
| batas_per_menit | int | tidak |  |
| percobaan | int | tidak |  |
| cache_menit | int | tidak |  |
| versi_data | varchar(190) | ya |  |
| aktif | tinyint(1) | tidak |  |
| status_layanan | enum('belum_diuji','terhubung','gagal','diputus_sementara') | tidak |  |
| terakhir_diuji | datetime | ya |  |
| pesan | varchar(190) | ya |  |
| catatan | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (kode), PRIMARY (id).

### api_endpoints

Endpoint.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| provider_id | bigint unsigned | tidak | api_providers.id |
| kode | varchar(190) | tidak |  |
| nama | varchar(190) | tidak |  |
| metode_http | enum('GET') | tidak |  |
| jalur | varchar(190) | tidak |  |
| dataset | enum('cuaca','statistik_bps','idm','indeks_desa','sdgs') | tidak |  |
| jalur_data | varchar(190) | ya |  |
| kolom_wajib | varchar(190) | ya |  |
| aktif | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (provider_id, kode), PRIMARY (id).

### api_credentials

Kredensial API.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| provider_id | bigint unsigned | tidak | api_providers.id |
| kunci | text, terenkripsi | tidak |  |
| petunjuk | varchar(190) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (provider_id), PRIMARY (id).

### api_data_mappings

Pemetaan Kolom.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| endpoint_id | bigint unsigned | tidak | api_endpoints.id |
| kolom_sumber | varchar(190) | tidak |  |
| kolom_lokal | varchar(190) | tidak |  |
| transformasi | enum('tanpa','angka','persen_ke_rasio','rasio_ke_persen','tanggal','huruf_kecil') | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (endpoint_id, kolom_lokal), PRIMARY (id).

### api_sync_jobs

Jadwal Sinkronisasi.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| endpoint_id | bigint unsigned | tidak | api_endpoints.id |
| nama | varchar(190) | tidak |  |
| jadwal | enum('manual','per_12_jam','harian','mingguan','bulanan') | tidak |  |
| mode | enum('incremental','penuh') | tidak |  |
| perlu_persetujuan | tinyint(1) | tidak |  |
| aktif | tinyint(1) | tidak |  |
| berikutnya | datetime | ya |  |
| terakhir | datetime | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (endpoint_id), PRIMARY (id).

### api_sync_logs

Riwayat Sinkronisasi.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| job_id | bigint unsigned | ya | api_sync_jobs.id |
| provider_id | bigint unsigned | ya | api_providers.id |
| mulai | datetime | tidak |  |
| selesai | datetime | ya |  |
| pemicu | enum('manual','terjadwal','uji') | tidak |  |
| status | enum('berjalan','berhasil','sebagian','gagal') | tidak |  |
| permintaan | int | tidak |  |
| percobaan | int | tidak |  |
| baru | int | tidak |  |
| berubah | int | tidak |  |
| tetap | int | tidak |  |
| konflik | int | tidak |  |
| tidak_valid | int | tidak |  |
| pesan | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (job_id), INDEX (provider_id), INDEX (status), INDEX (mulai), PRIMARY (id).

### api_import_batches

Riwayat Impor.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| nama | varchar(190) | tidak |  |
| dataset | enum('cuaca','statistik_bps','idm','indeks_desa','sdgs') | tidak |  |
| asal | enum('berkas','api') | tidak |  |
| log_id | bigint unsigned | ya | api_sync_logs.id |
| sumber | varchar(190) | tidak |  |
| tahun | int | ya |  |
| checksum | varchar(64) | ya |  |
| status | enum('pratinjau','diterapkan','ditolak') | tidak |  |
| jumlah | int | tidak |  |
| ringkasan | json | ya |  |
| diputuskan_oleh | varchar(190) | ya |  |
| diputuskan_pada | datetime | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (checksum), INDEX (created_by), INDEX (log_id), INDEX (status), PRIMARY (id).

### api_import_rows

Baris Impor.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| batch_id | bigint unsigned | tidak | api_import_batches.id |
| nomor | int | tidak |  |
| kode_wilayah | varchar(190) | ya |  |
| desa_id | int | ya |  |
| data | json | ya |  |
| tindakan | enum('baru','berubah','tetap','konflik','tidak_valid') | tidak |  |
| pesan | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (batch_id, tindakan), PRIMARY (id).

### api_data_conflicts

Konflik Data.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| batch_id | bigint unsigned | tidak | api_import_batches.id |
| dataset | enum('cuaca','statistik_bps','idm','indeks_desa','sdgs') | tidak |  |
| kode_wilayah | varchar(190) | tidak |  |
| desa_id | int | tidak |  |
| data_lokal | json | ya |  |
| data_sumber | json | ya |  |
| status | enum('terbuka','pakai_sumber','pakai_lokal') | tidak |  |
| diselesaikan_oleh | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (batch_id), INDEX (created_by), INDEX (status), PRIMARY (id).

### data_eksternal

Data dari API.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| dataset | enum('cuaca','statistik_bps','idm','indeks_desa','sdgs') | tidak |  |
| kode_wilayah | varchar(190) | tidak |  |
| kunci | varchar(190) | tidak |  |
| periode | varchar(190) | ya |  |
| nilai | decimal(14,4) | ya |  |
| satuan | varchar(190) | ya |  |
| isi | json | ya |  |
| sumber | varchar(190) | tidak |  |
| versi_data | varchar(190) | ya |  |
| diambil_pada | datetime | tidak |  |
| checksum | varchar(190) | tidak |  |
| status_validasi | enum('valid','tidak_valid') | tidak |  |
| status_verifikasi | enum('belum','terverifikasi') | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: UNIQUE (dataset, kode_wilayah, kunci), PRIMARY (id).

## Smart Infrastructure

Basis data `smart_village_operations`.

### proyek

Proyek Pembangunan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| external_id | varchar(190) | ya |  |
| nama | varchar(190) | tidak |  |
| tahun_anggaran | int | tidak |  |
| jenis | enum('jalan','jembatan','irigasi','gedung','air_bersih','sanitasi','lainnya') | tidak |  |
| sumber_dana | varchar(190) | tidak |  |
| anggaran | decimal(18,2) | tidak |  |
| realisasi | decimal(18,2) | tidak |  |
| pelaksana | varchar(190) | ya |  |
| lokasi | varchar(190) | ya |  |
| mulai | date | ya |  |
| target_selesai | date | ya |  |
| tanggal_selesai | date | ya |  |
| progres_fisik | decimal(14,2) | tidak |  |
| status | enum('perencanaan','berjalan','selesai','terhenti') | tidak |  |
| manfaat | text | ya |  |
| lat | decimal(10,7) | ya |  |
| lng | decimal(10,7) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), UNIQUE (village_id, external_id), INDEX (village_id, status), INDEX (village_id, mulai).

### progres_proyek

Progres dan Dokumentasi.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| proyek_id | bigint unsigned | tidak | proyek.id |
| tanggal | date | tidak |  |
| tahap | enum('sebelum','proses','sesudah') | tidak |  |
| progres_fisik | decimal(14,2) | tidak |  |
| realisasi_dana | decimal(18,2) | tidak |  |
| foto | varchar(190) | ya |  |
| catatan | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (proyek_id), INDEX (village_id, tanggal).

### pengawasan_proyek

Pengawasan dan Evaluasi.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| proyek_id | bigint unsigned | tidak | proyek.id |
| tanggal | date | tidak |  |
| pengawas | varchar(190) | tidak |  |
| temuan | text | tidak |  |
| rekomendasi | text | ya |  |
| status | enum('terbuka','ditindaklanjuti','selesai') | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (proyek_id), INDEX (village_id, status), INDEX (village_id, tanggal), PRIMARY (id).

## Smart Complaint

Basis data `smart_village_operations`.

### kategori_pengaduan

Kategori Pengaduan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nama | varchar(190) | tidak |  |
| target_hari | int | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, nama), PRIMARY (id).

### pengaduan

Pengaduan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nomor_tiket | varchar(190) | ya |  |
| kode_lacak | varchar(64) | ya |  |
| kategori_pengaduan_id | bigint unsigned | tidak | kategori_pengaduan.id |
| judul | varchar(190) | tidak |  |
| deskripsi | text | tidak |  |
| nama_pelapor | text, terenkripsi | ya |  |
| kontak_pelapor | text, terenkripsi | ya |  |
| foto | varchar(190) | ya |  |
| video | varchar(190) | ya |  |
| lokasi | varchar(190) | ya |  |
| lat | decimal(10,7) | ya |  |
| lng | decimal(10,7) | ya |  |
| penanggung_jawab_id | int | ya |  |
| tenggat | date | ya |  |
| selesai_pada | datetime | ya |  |
| nilai | int | ya |  |
| ulasan | varchar(190) | ya |  |
| status | enum('diterima','diverifikasi','didisposisikan','diproses','selesai','ditolak') | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (kategori_pengaduan_id), UNIQUE (village_id, nomor_tiket), INDEX (village_id, status), PRIMARY (id).

### riwayat_pengaduan

Riwayat Pengaduan.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| pengaduan_id | bigint unsigned | tidak | pengaduan.id |
| status | varchar(190) | tidak |  |
| catatan | text | ya |  |
| publik | tinyint(1) | tidak |  |
| oleh | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (pengaduan_id), INDEX (village_id, status).

## Partisipasi Warga

Basis data `smart_village_operations`.

### survei

Survei.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| judul | varchar(190) | tidak |  |
| pengantar | text | tidak |  |
| mulai | date | tidak |  |
| sampai | date | tidak |  |
| status | enum('draf','terbit','ditutup') | tidak |  |
| hasil_publik | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), INDEX (village_id, status).

### pertanyaan_survei

Pertanyaan Survei.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| survei_id | bigint unsigned | tidak | survei.id |
| urutan | int | tidak |  |
| pertanyaan | varchar(190) | tidak |  |
| jenis | enum('pilihan','skala','isian') | tidak |  |
| pilihan | text | ya |  |
| wajib | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), INDEX (survei_id), PRIMARY (id).

### jawaban_survei

Jawaban Survei.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| survei_id | bigint unsigned | tidak | survei.id |
| isi | json | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), INDEX (survei_id), PRIMARY (id).

### usulan_warga

Usulan dan Aspirasi.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nomor | varchar(190) | ya |  |
| judul | varchar(190) | tidak |  |
| bidang | enum('pemerintahan','pembangunan','pembinaan','pemberdayaan','lingkungan','lainnya') | tidak |  |
| uraian | text | tidak |  |
| lokasi | varchar(190) | ya |  |
| pengusul | text, terenkripsi | ya |  |
| kontak | text, terenkripsi | ya |  |
| dukungan | int | tidak |  |
| status | enum('masuk','dipertimbangkan','diterima','tidak_dilanjutkan') | tidak |  |
| tanggapan | text | ya |  |
| publik | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (created_by), UNIQUE (village_id, nomor), INDEX (village_id, status).

### musyawarah_desa

Musyawarah Desa.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| nama | varchar(190) | tidak |  |
| jenis | enum('musyawarah_desa','musrenbang','musyawarah_dusun','lainnya') | tidak |  |
| waktu | datetime | tidak |  |
| tempat | varchar(190) | tidak |  |
| pokok_bahasan | text | tidak |  |
| hadir_laki | int | ya |  |
| hadir_perempuan | int | ya |  |
| kesimpulan | text | ya |  |
| notulen_id | bigint unsigned | ya | notulen.id |
| publik | tinyint(1) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (notulen_id), INDEX (village_id, waktu), PRIMARY (id).

## Smart IoT

Basis data `smart_village_operations`.

### perangkat

Perangkat.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| device_id | varchar(190) | tidak |  |
| nama | varchar(190) | tidak |  |
| jenis | enum('suhu','kelembapan_udara','kelembapan_tanah','ketinggian_air','gudang','kualitas_air','lingkungan') | tidak |  |
| gudang_id | bigint unsigned | ya | gudang.id |
| token_hash | varchar(64) | ya |  |
| interval_detik | int | tidak |  |
| aktif | tinyint(1) | tidak |  |
| simulasi | tinyint(1) | tidak |  |
| terakhir_terlihat | datetime | ya |  |
| lat | decimal(10,7) | ya |  |
| lng | decimal(10,7) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |
| kelompok | varchar(190) | ya |  |
| versi_firmware | varchar(190) | ya |  |

Indeks: INDEX (created_by), UNIQUE (village_id, device_id), INDEX (gudang_id), PRIMARY (id).

### ambang_sensor

Batas Ambang.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| perangkat_id | bigint unsigned | tidak | perangkat.id |
| parameter | varchar(190) | tidak |  |
| minimum | decimal(14,2) | ya |  |
| maksimum | decimal(14,2) | ya |  |
| satuan | varchar(190) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id), INDEX (perangkat_id), PRIMARY (id).

### pemeliharaan_perangkat

Pemeliharaan Perangkat.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| perangkat_id | bigint unsigned | tidak | perangkat.id |
| tanggal | date | tidak |  |
| jenis | enum('pemeriksaan','kalibrasi','penggantian_baterai','penggantian_suku_cadang','pembaruan_firmware') | tidak |  |
| tindakan | varchar(190) | tidak |  |
| petugas | varchar(190) | tidak |  |
| biaya | decimal(18,2) | tidak |  |
| berikutnya | date | ya |  |
| keterangan | text | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (perangkat_id), INDEX (village_id, tanggal), PRIMARY (id).

### data_sensor

Data Sensor.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| perangkat_id | bigint unsigned | tidak | perangkat.id |
| waktu | datetime | tidak |  |
| parameter | varchar(190) | tidak |  |
| nilai | decimal(14,4) | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (perangkat_id), INDEX (village_id, waktu), PRIMARY (id).

### sensor_harian

Rekap Harian Sensor.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| perangkat_id | bigint unsigned | tidak | perangkat.id |
| tanggal | date | tidak |  |
| parameter | varchar(190) | tidak |  |
| rata | decimal(14,4) | tidak |  |
| minimum | decimal(14,4) | tidak |  |
| maksimum | decimal(14,4) | tidak |  |
| jumlah_data | int | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: PRIMARY (id), INDEX (perangkat_id), INDEX (village_id, tanggal).

## AI Analytics

Basis data `smart_village_operations`.

### hasil_ai

Riwayat Analisis.

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| village_id | bigint unsigned | tidak | smart_village_master.villages.id |
| jenis | varchar(190) | tidak |  |
| judul | varchar(190) | tidak |  |
| metode | varchar(190) | ya |  |
| sumber | varchar(190) | tidak |  |
| periode | varchar(190) | ya |  |
| jumlah_data | int | tidak |  |
| mae | decimal(14,4) | ya |  |
| mape | decimal(14,2) | ya |  |
| status | enum('berhasil','data_kurang','gagal') | tidak |  |
| hasil | json | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id, status), PRIMARY (id).
