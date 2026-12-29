# Skema Basis Data

Dokumen ini dibuat otomatis oleh `scripts/pengembang/buat-dok-skema.php` dari basis data yang berjalan. Seluruhnya ada 113 tabel InnoDB berkarakter utf8mb4 dengan 187 relasi foreign key. `smart_village_master` menyimpan wilayah, akun, peran, dan pengaturan bersama, sedangkan `smart_village_operations` menyimpan data operasional desa. Kolom `village_id` pada tabel operasional menunjuk ke `smart_village_master.villages`, sehingga kedua basis data harus berada pada satu server MySQL 8.

Kolom bertipe text yang diberi tanda enkripsi berisi teks AES-256 dan tidak dapat dibaca langsung lewat phpMyAdmin. Diagram relasinya ada di [docs/ERD.md](docs/ERD.md).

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

Indeks: INDEX (objek, objek_id), INDEX (user_id), INDEX (village_id, created_at), PRIMARY (id).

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

### regions

| Kolom | Tipe | Kosong | Relasi |
|---|---|---|---|
| id | bigint unsigned | tidak |  |
| parent_id | bigint unsigned | ya | regions.id |
| level | enum('provinsi','kabupaten','kecamatan','desa','dusun','rw','rt') | tidak |  |
| code | varchar(30) | tidak |  |
| name | varchar(120) | tidak |  |
| path | varchar(190) | tidak |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |

Indeks: PRIMARY (id), UNIQUE (code), INDEX (level, name), INDEX (parent_id), INDEX (path).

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
| judul | varchar(190) | tidak |  |
| isi | text | tidak |  |
| gambar | varchar(190) | ya |  |
| terbit_pada | date | tidak |  |
| status | enum('draf','terbit') | tidak |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

Indeks: INDEX (created_by), INDEX (village_id, status), INDEX (village_id, terbit_pada), PRIMARY (id).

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
| terakhir_terlihat | datetime | ya |  |
| lat | decimal(10,7) | ya |  |
| lng | decimal(10,7) | ya |  |
| created_by | bigint unsigned | ya |  |
| updated_by | bigint unsigned | ya |  |
| created_at | timestamp | ya |  |
| updated_at | timestamp | ya |  |
| deleted_at | timestamp | ya |  |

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
