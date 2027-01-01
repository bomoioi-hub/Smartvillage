# Diagram Relasi

Diagram dibuat otomatis dari foreign key yang ada. GitHub menampilkannya sebagai gambar. Relasi `village_id`, `created_by`, dan `updated_by` tidak digambar pada setiap modul karena hampir semua tabel memilikinya.

## Platform

```mermaid
erDiagram
  users ||--o{ log_api : "user_id"
  modul ||--o{ modul_desa : "modul_kunci"
  users ||--o{ notifikasi : "user_id"
  opensid_sinkron ||--o{ opensid_jejak : "sinkron_id"
  permissions ||--o{ permission_role : "permission_id"
  roles ||--o{ permission_role : "role_id"
  regions ||--o{ region_changes : "region_id"
  regions ||--o{ region_changes : "terkait_id"
  region_versions ||--o{ region_changes : "version_id"
  users ||--o{ region_changes : "user_id"
  region_versions ||--o{ region_import_batches : "version_id"
  users ||--o{ region_import_batches : "user_id"
  users ||--o{ region_import_batches : "diputuskan_oleh"
  region_import_batches ||--o{ region_import_rows : "batch_id"
  users ||--o{ region_versions : "disetujui_oleh"
  regions ||--o{ regions : "parent_id"
  region_versions ||--o{ regions : "version_id"
  roles ||--o{ users : "role_id"
  regions ||--o{ users : "region_id"
  village_registrations ||--o{ village_registration_logs : "registration_id"
  users ||--o{ village_registration_logs : "user_id"
  regions ||--o{ village_registrations : "region_id"
  users ||--o{ village_registrations : "user_id"
  regions ||--o{ villages : "region_id"
  webhook ||--o{ webhook_kiriman : "webhook_id"
  audit_log {
    bigint id PK
    bigint user_id
    varchar aksi
    varchar objek
    varchar objek_id
    json perubahan
    varchar ip
    varchar agen
  }
  backup {
    bigint id PK
    varchar berkas
    enum pemicu
    bigint ukuran
    char sha256
    enum status
    text pesan
    timestamp diverifikasi_pada
    bigint user_id
  }
  cache {
    varchar key PK
    mediumtext value
    bigint expiration
  }
  cache_locks {
    varchar key PK
    varchar owner
    bigint expiration
  }
  failed_jobs {
    bigint id PK
    varchar uuid
    text connection
    text queue
    longtext payload
    longtext exception
    timestamp failed_at
  }
  initiators {
    bigint id PK
    tinyint urutan
    varchar gelar_depan
    varchar nama
    varchar gelar_belakang
    varchar foto
    varchar institusi
    varchar keahlian
    text biografi
    text publikasi
    json tautan
    tinyint aktif
  }
  jobs {
    bigint id PK
    varchar queue
    longtext payload
    tinyint attempts
    int reserved_at
    int available_at
  }
  log_api {
    bigint id PK
    bigint user_id FK
    bigint token_id
    varchar metode
    varchar jalur
    smallint status
    int durasi_ms
    varchar ip
  }
  migrations {
    int id PK
    varchar migration
    int batch
  }
  modul {
    varchar kunci PK
    varchar nama
    varchar versi
    tinyint aktif
  }
  modul_desa {
    varchar modul_kunci PK,FK
    tinyint aktif
  }
  notifikasi {
    bigint id PK
    bigint user_id FK
    varchar jenis
    enum tingkat
    varchar judul
    text isi
    varchar url
    varchar kunci
    timestamp dibaca_pada
  }
  opensid_jejak {
    bigint id PK
    bigint sinkron_id FK
    varchar entitas
    varchar external_id
    bigint lokal_id
    enum aksi
    longtext sebelum
    char hash_sesudah
    varchar hash_sumber_lama
    varchar hash_lokal_lama
  }
  opensid_koneksi {
    bigint id PK
    enum metode
    varchar base_url
    varchar db_host
    smallint db_port
    varchar db_name
    varchar db_username
    text db_password
    int config_id
    smallint interval_menit
    enum kebijakan_konflik
    tinyint aktif
    enum status
    varchar versi_opensid
    text pesan
    timestamp terakhir_berhasil
    tinyint izin_individu
    varchar dasar_individu
    varchar kode_desa
    json skema
  }
  opensid_konflik {
    bigint id PK
    varchar entitas
    varchar external_id
    bigint lokal_id
    json data_opensid
    json data_lokal
    enum status
    bigint diselesaikan_oleh
  }
  opensid_pemetaan {
    bigint id PK
    varchar entitas
    varchar external_id
    bigint lokal_id
    char hash_sumber
    char hash_lokal
  }
  opensid_sinkron {
    bigint id PK
    enum pemicu
    enum status
    tinyint percobaan
    json rincian
    text pesan
    bigint user_id
    timestamp mulai
    timestamp selesai
    timestamp dibatalkan_pada
  }
  pengaturan {
    varchar kunci PK
    text nilai
  }
  permission_role {
    bigint permission_id PK,FK
    bigint role_id PK,FK
  }
  permissions {
    bigint id PK
    varchar name
  }
  personal_access_tokens {
    bigint id PK
    varchar tokenable_type
    bigint tokenable_id
    text name
    varchar token
    text abilities
    timestamp last_used_at
    timestamp expires_at
  }
  region_changes {
    bigint id PK
    bigint region_id FK
    enum jenis
    varchar dari
    varchar ke
    bigint terkait_id FK
    bigint version_id FK
    varchar dasar
    date tanggal
    bigint user_id FK
  }
  region_import_batches {
    bigint id PK
    bigint version_id FK
    enum lingkup
    enum status
    json ringkasan
    bigint user_id FK
    bigint diputuskan_oleh FK
    timestamp diputuskan_pada
  }
  region_import_rows {
    bigint id PK
    bigint batch_id FK
    varchar code
    varchar name
    varchar kind
    varchar bps_code
    enum tindakan
    bigint region_id
    varchar lama
    varchar pesan
  }
  region_versions {
    bigint id PK
    varchar kode
    varchar nama
    varchar regulasi
    varchar sumber_url
    varchar checksum
    int jumlah
    json rincian
    varchar catatan
    bigint disetujui_oleh FK
    timestamp diterapkan_pada
  }
  regions {
    bigint id PK
    bigint parent_id FK
    enum level
    enum kind
    varchar code
    varchar bps_code
    varchar kemendesa_code
    varchar name
    tinyint active
    bigint version_id FK
    varchar path
  }
  roles {
    bigint id PK
    varchar key
    varchar name
    enum scope
    tinyint is_system
  }
  sessions {
    varchar id PK
    bigint user_id
    varchar ip_address
    text user_agent
    longtext payload
    int last_activity
  }
  users {
    bigint id PK
    varchar name
    varchar username
    varchar email
    varchar phone
    varchar password
    text mfa_rahasia
    text mfa_cadangan
    timestamp mfa_aktif_pada
    bigint mfa_langkah_terakhir
    bigint role_id FK
    bigint region_id FK
    varchar ref_type
    bigint ref_id
    tinyint active
    tinyint must_change_password
    timestamp last_login_at
    varchar remember_token
  }
  village_registration_logs {
    bigint id PK
    bigint registration_id FK
    varchar dari
    varchar ke
    varchar catatan
    bigint user_id FK
  }
  village_registrations {
    bigint id PK
    varchar nomor
    bigint region_id FK
    varchar bps_code
    varchar head_name
    varchar address
    varchar email
    varchar phone
    varchar dokumen
    enum status
    varchar catatan
    bigint kunci_aktif
    bigint user_id FK
  }
  villages {
    bigint id PK
    bigint region_id FK
    varchar slug
    varchar name
    varchar logo
    varchar head_name
    varchar address
    varchar phone
    varchar email
    varchar website
    decimal lat
    decimal lng
    text history
    text vision
    text mission
    tinyint active
  }
  webhook {
    bigint id PK
    varchar nama
    varchar url
    json peristiwa
    text rahasia
    tinyint aktif
    int gagal_beruntun
  }
  webhook_kiriman {
    bigint id PK
    bigint webhook_id FK
    char kunci
    varchar peristiwa
    json isi
    enum status
    tinyint percobaan
    smallint kode_http
    varchar pesan
    timestamp coba_pada
  }
```

## Peringatan Dini

```mermaid
erDiagram
  aturan_peringatan ||--o{ insiden : "aturan_peringatan_id"
  insiden ||--o{ riwayat_insiden : "insiden_id"
  perangkat ||--o{ aturan_peringatan : "perangkat_id"
  komoditas ||--o{ aturan_peringatan : "komoditas_id"
  insiden {
    bigint id PK
    varchar nomor
    varchar judul
    enum kategori
    enum tingkat
    datetime mulai
    varchar lokasi
    decimal lat
    decimal lng
    text uraian
    text imbauan
    tinyint publik
    enum sumber
    tinyint simulasi
    bigint aturan_peringatan_id FK
    decimal nilai
    enum status
    int eskalasi
    datetime diterima_pada
    varchar diterima_oleh
    datetime selesai_pada
    text hasil
  }
  riwayat_insiden {
    bigint id PK
    bigint insiden_id FK
    varchar peristiwa
    text catatan
    varchar oleh
  }
  aturan_peringatan {
    bigint id PK
    varchar nama
    enum kategori
    enum sumber
    bigint perangkat_id FK
    varchar parameter
    bigint komoditas_id FK
    enum arah
    decimal batas_informasi
    decimal batas_waspada
    decimal batas_siaga
    decimal batas_darurat
    int berturut
    int menit_eskalasi
    text dasar
    tinyint aktif
  }
```

## Data Penduduk

```mermaid
erDiagram
  keluarga ||--o{ penduduk : "keluarga_id"
  penduduk ||--o{ dokumen_penduduk : "penduduk_id"
  penduduk ||--o{ riwayat_penduduk : "penduduk_id"
  keluarga {
    bigint id PK
    text no_kk
    varchar no_kk_hash
    varchar kepala_keluarga
    text alamat
    varchar dusun
    varchar rw
    varchar rt
    varchar kode_pos
    enum status
    enum status_kesejahteraan
    varchar sumber_kesejahteraan
    enum penerima_bansos
    enum air_minum_layak
    enum sanitasi_layak
    enum listrik
    varchar external_id
  }
  penduduk {
    bigint id PK
    text nik
    varchar nik_hash
    varchar nama
    enum jenis_kelamin
    varchar tempat_lahir
    date tanggal_lahir
    enum agama
    enum status_perkawinan
    enum kewarganegaraan
    enum golongan_darah
    varchar foto
    bigint keluarga_id FK
    enum hubungan_keluarga
    varchar nama_ayah
    varchar nama_ibu
    varchar nama_pasangan
    varchar dusun
    varchar lingkungan
    varchar rw
    varchar rt
    text alamat
    varchar kode_pos
    enum status_domisili
    enum pendidikan_terakhir
    enum pendidikan_sedang
    varchar pekerjaan
    enum status_pekerjaan
    enum bidang_pekerjaan
    enum status_usaha
    varchar jenis_usaha
    varchar keterampilan
    enum jaminan_kesehatan
    enum status_penduduk
    date tanggal_perubahan
    varchar dasar_perubahan
    enum status_verifikasi
    datetime diverifikasi_pada
    varchar telepon
    varchar whatsapp
    varchar email
    varchar external_id
  }
  dokumen_penduduk {
    bigint id PK
    bigint penduduk_id FK
    enum jenis
    text nomor
    date tanggal_terbit
    varchar berkas
    date simpan_sampai
    enum status_verifikasi
    text catatan
  }
  riwayat_penduduk {
    bigint id PK
    bigint penduduk_id FK
    date tanggal
    enum jenis
    varchar dasar
    varchar keterangan
  }
```

## Administrasi Desa

```mermaid
erDiagram
  jenis_surat ||--o{ surat_desa : "jenis_surat_id"
  penduduk ||--o{ surat_desa : "penduduk_id"
  surat_desa ||--o{ riwayat_surat : "surat_desa_id"
  agenda_surat ||--o{ disposisi_surat : "agenda_surat_id"
  pejabat_desa ||--o{ riwayat_jabatan : "pejabat_desa_id"
  penduduk ||--o{ usulan_penduduk : "penduduk_id"
  keluarga ||--o{ usulan_penduduk : "keluarga_id"
  jenis_surat {
    bigint id PK
    varchar kode
    varchar nama
    varchar judul_cetak
    varchar klasifikasi
    varchar format_nomor
    text isi_templat
    text isian
    text syarat
    text dasar_hukum
    int masa_berlaku_hari
    tinyint portal
    tinyint aktif
  }
  surat_desa {
    bigint id PK
    varchar nomor_permohonan
    bigint jenis_surat_id FK
    bigint penduduk_id FK
    varchar pemohon
    text nik
    text kontak
    varchar keperluan
    longtext data_isian
    date tanggal
    enum saluran
    enum status
    varchar nomor_surat
    int nomor_urut
    int tahun
    datetime terbit_pada
    date berlaku_sampai
    varchar penandatangan
    varchar jabatan_penandatangan
    int verifikator_id
    int penyetuju_id
    varchar catatan
    longtext isi_terbit
    varchar sidik_isi
    varchar token
    varchar kode_lacak
  }
  riwayat_surat {
    bigint id PK
    bigint surat_desa_id FK
    varchar status
    text catatan
    varchar oleh
  }
  agenda_surat {
    bigint id PK
    enum arah
    int nomor_agenda
    date tanggal_agenda
    varchar nomor_surat
    date tanggal_surat
    varchar pihak
    varchar perihal
    text ringkasan
    enum sifat
    varchar klasifikasi
    enum status
    varchar ekspedisi_penerima
    date ekspedisi_tanggal
    varchar lokasi_arsip
    varchar berkas
  }
  disposisi_surat {
    bigint id PK
    bigint agenda_surat_id FK
    varchar kepada
    text instruksi
    date tenggat
    enum status
    text laporan
  }
  produk_hukum {
    bigint id PK
    enum jenis
    varchar nomor
    int tahun
    varchar tentang
    text uraian
    date tanggal_musyawarah
    date tanggal_kesepakatan_bpd
    date tanggal_evaluasi
    date tanggal_ditetapkan
    date tanggal_diundangkan
    varchar nomor_lembaran
    date dilaporkan_pada
    enum tahap
    text keterangan
    varchar berkas
  }
  notulen {
    bigint id PK
    enum jenis
    varchar nomor
    date tanggal
    varchar tempat
    varchar judul
    varchar pimpinan
    int peserta
    int perempuan
    text pembahasan
    text keputusan
    text tindak_lanjut
    varchar berkas
  }
  pejabat_desa {
    bigint id PK
    varchar nama
    enum lembaga
    varchar jabatan
    varchar nip
    varchar niap
    enum jenis_kelamin
    varchar tempat_lahir
    date tanggal_lahir
    varchar pendidikan
    varchar nomor_sk
    date tanggal_sk
    date akhir_jabatan
    tinyint boleh_tanda_tangan
    varchar gambar_ttd
    tinyint aktif
  }
  riwayat_jabatan {
    bigint id PK
    bigint pejabat_desa_id FK
    varchar jabatan
    varchar nomor_sk
    date mulai
    date selesai
    varchar keterangan
  }
  wilayah_desa {
    bigint id PK
    enum tingkat
    varchar nama
    varchar dusun
    varchar rw
    varchar ketua
    varchar telepon
    tinyint aktif
  }
  aset_desa {
    bigint id PK
    varchar kode_barang
    varchar nama
    enum golongan
    enum asal
    date tanggal_perolehan
    int jumlah
    decimal nilai
    enum kondisi
    varchar lokasi
    varchar penanggung_jawab
    date dihapus_tanggal
    varchar alasan_penghapusan
    varchar foto
    text keterangan
  }
  tanah_desa {
    bigint id PK
    enum buku
    varchar nama
    varchar nomor_bukti
    decimal luas_m2
    enum status_hak
    enum penggunaan
    varchar lokasi
    decimal lat
    decimal lng
    text keterangan
  }
  kas_desa {
    bigint id PK
    enum buku
    date tanggal
    varchar nomor_bukti
    varchar kode_rekening
    varchar uraian
    decimal penerimaan
    decimal pengeluaran
    varchar kegiatan
    varchar berkas
  }
  kader_desa {
    bigint id PK
    varchar nama
    enum jenis_kelamin
    int umur
    varchar pendidikan
    varchar bidang
    varchar alamat
    varchar keterangan
  }
  usulan_penduduk {
    bigint id PK
    enum jenis
    bigint penduduk_id FK
    bigint keluarga_id FK
    varchar nama
    text nik
    enum jenis_kelamin
    varchar tempat_lahir
    date tanggal_lahir
    varchar nama_ayah
    varchar nama_ibu
    varchar pekerjaan
    text alamat
    varchar dusun
    date tanggal_peristiwa
    varchar dasar
    varchar keterangan
    varchar berkas
    enum status
    int diputus_oleh
    datetime diputus_pada
    varchar alasan
  }
```

## Community Data Quality

```mermaid
erDiagram
  penduduk ||--o{ nilai_mutu : "penduduk_id"
  penduduk ||--o{ temuan_mutu : "penduduk_id"
  keluarga ||--o{ temuan_mutu : "keluarga_id"
  penduduk ||--o{ dugaan_duplikat : "penduduk_a_id"
  penduduk ||--o{ dugaan_duplikat : "penduduk_b_id"
  penduduk ||--o{ kasus_data : "penduduk_id"
  dugaan_duplikat ||--o{ kasus_data : "duplikat_id"
  kasus_data ||--o{ riwayat_kasus : "kasus_id"
  kasus_data ||--o{ bukti_kasus : "kasus_id"
  nilai_mutu {
    bigint id PK
    enum cakupan
    varchar kunci
    bigint penduduk_id FK
    varchar periode
    decimal completeness
    decimal accuracy
    decimal consistency
    decimal uniqueness
    decimal validity
    decimal timeliness
    decimal skor
    decimal bobot_terukur
    enum kelas
    int jumlah_data
    datetime dihitung_pada
  }
  temuan_mutu {
    bigint id PK
    bigint penduduk_id FK
    bigint keluarga_id FK
    varchar aturan
    varchar jenis_kasus
    enum dimensi
    enum tingkat
    varchar pesan
  }
  dugaan_duplikat {
    bigint id PK
    bigint penduduk_a_id FK
    bigint penduduk_b_id FK
    decimal skor
    enum kategori
    json rincian
    enum status
    text catatan
    varchar diperiksa_oleh
    datetime diperiksa_pada
  }
  kasus_data {
    bigint id PK
    varchar nomor
    enum jenis
    enum prioritas
    enum status
    text uraian
    bigint penduduk_id FK
    bigint duplikat_id FK
    int petugas_id
    varchar petugas
    date tenggat
    varchar kolom_koreksi
    text nilai_usulan
    varchar dasar_usulan
    enum jalur_koreksi
    datetime selesai_pada
  }
  riwayat_kasus {
    bigint id PK
    bigint kasus_id FK
    datetime waktu
    varchar dari
    varchar ke
    varchar oleh
    varchar catatan
  }
  bukti_kasus {
    bigint id PK
    bigint kasus_id FK
    varchar nama
    varchar berkas
  }
```

## Data Referensi

```mermaid
erDiagram
  komoditas ||--o{ komoditas : "olahan_id"
  komoditas {
    bigint id PK
    varchar kode
    varchar nama
    enum kategori
    varchar satuan
    enum metode_keluar
    int umur_simpan_hari
    bigint olahan_id FK
    decimal rendemen_persen
    varchar sumber_rendemen
    decimal energi_kkal
    decimal protein_g
    decimal lemak_g
    decimal karbohidrat_g
    varchar sumber_data
  }
```

## Village Legal Intelligence

```mermaid
erDiagram
  regulasi ||--o{ ketentuan : "regulasi_id"
  regulasi ||--o{ hubungan_regulasi : "regulasi_id"
  regulasi ||--o{ hubungan_regulasi : "terhadap_id"
  produk_hukum ||--o{ naskah_hukum : "produk_hukum_id"
  naskah_hukum ||--o{ temuan_hukum : "naskah_hukum_id"
  ketentuan ||--o{ temuan_hukum : "ketentuan_id"
  regulasi {
    bigint id PK
    varchar nama_singkat
    enum jenis
    varchar nomor
    int tahun
    varchar tentang
    date tanggal_berlaku
    enum status
    date status_diperiksa_pada
    varchar sumber_url
    text catatan
    int versi_teks
    int jumlah_ketentuan
    varchar sidik_teks
    datetime teks_dimuat_pada
  }
  ketentuan {
    bigint id PK
    bigint regulasi_id FK
    int versi
    int urutan
    varchar bab
    varchar pasal
    varchar ayat
    text teks
    varchar sidik
  }
  hubungan_regulasi {
    bigint id PK
    bigint regulasi_id FK
    enum jenis
    bigint terhadap_id FK
    varchar pasal_dasar
    varchar catatan
  }
  naskah_hukum {
    bigint id PK
    varchar judul
    enum jenis
    bigint produk_hukum_id FK
    text teks
    enum status
    datetime diperiksa_pada
    text cakupan_pembanding
    varchar peninjau
    datetime ditinjau_pada
    text catatan_peninjau
  }
  temuan_hukum {
    bigint id PK
    bigint naskah_hukum_id FK
    varchar bagian
    text kutipan
    enum kategori
    bigint ketentuan_id FK
    text uraian
    varchar metode
    decimal kemiripan
    enum keyakinan
    enum keputusan
    text catatan
    int diputus_oleh
  }
```

## SDGs Desa

```mermaid
erDiagram
  sdgs_indicator_versions ||--o{ sdgs_goals : "versi_id"
  sdgs_goals ||--o{ sdgs_indicators : "goal_id"
  sdgs_indicator_versions ||--o{ sdgs_assessments : "versi_id"
  sdgs_assessments ||--o{ sdgs_assessment_details : "assessment_id"
  sdgs_indicators ||--o{ sdgs_assessment_details : "indicator_id"
  sdgs_assessments ||--o{ sdgs_scores : "assessment_id"
  sdgs_goals ||--o{ sdgs_scores : "goal_id"
  sdgs_indicators ||--o{ sdgs_targets : "indicator_id"
  sdgs_assessments ||--o{ sdgs_evidence : "assessment_id"
  sdgs_indicators ||--o{ sdgs_evidence : "indicator_id"
  sdgs_assessments ||--o{ sdgs_verifications : "assessment_id"
  sdgs_indicator_versions {
    bigint id PK
    varchar kode
    varchar nama
    varchar regulasi
    varchar sumber_url
    int tahun_mulai
    int tahun_akhir
    text metode
    text catatan
    tinyint terkunci
  }
  sdgs_goals {
    bigint id PK
    bigint versi_id FK
    int nomor
    varchar kode
    varchar nama
    varchar pilar
    varchar ikon
    text deskripsi
    decimal bobot
  }
  sdgs_indicators {
    bigint id PK
    bigint goal_id FK
    varchar kode
    varchar nama
    varchar subindikator
    varchar satuan
    enum arah
    decimal target
    decimal batas_terburuk
    decimal bobot
    text rumus
    varchar sumber_data
    varchar sumber_target
    varchar pemetaan
    tinyint aktif
  }
  sdgs_assessments {
    bigint id PK
    bigint versi_id FK
    int tahun
    enum jenis
    enum status
    decimal skor
    decimal cakupan
    tinyint final
    varchar sumber
    datetime dihitung_pada
    text catatan
    varchar kunci_impor
  }
  sdgs_assessment_details {
    bigint id PK
    bigint assessment_id FK
    bigint indicator_id FK
    decimal nilai
    decimal target
    decimal skor
    tinyint tidak_berlaku
    varchar sumber
    varchar periode_data
    enum metode
    varchar catatan
  }
  sdgs_scores {
    bigint id PK
    bigint assessment_id FK
    bigint goal_id FK
    decimal skor
    decimal cakupan
    int terisi
    int total
  }
  sdgs_targets {
    bigint id PK
    bigint indicator_id FK
    int tahun
    decimal target
    varchar dasar
  }
  sdgs_evidence {
    bigint id PK
    bigint assessment_id FK
    bigint indicator_id FK
    varchar nama
    varchar berkas
  }
  sdgs_verifications {
    bigint id PK
    bigint assessment_id FK
    datetime waktu
    enum keputusan
    decimal skor
    varchar oleh
    varchar catatan
  }
```

## IDM dan Indeks Desa

```mermaid
erDiagram
  village_index_types ||--o{ village_index_versions : "type_id"
  village_index_versions ||--o{ village_index_dimensions : "version_id"
  village_index_dimensions ||--o{ village_index_indicators : "dimension_id"
  village_index_versions ||--o{ village_index_assessments : "version_id"
  village_index_assessments ||--o{ village_index_scores : "assessment_id"
  village_index_dimensions ||--o{ village_index_scores : "dimension_id"
  village_index_indicators ||--o{ village_index_scores : "indicator_id"
  village_index_assessments ||--o{ village_index_history : "assessment_id"
  village_index_types {
    bigint id PK
    varchar kode
    varchar nama
    text keterangan
  }
  village_index_versions {
    bigint id PK
    bigint type_id FK
    varchar kode
    varchar nama
    varchar regulasi
    varchar sumber_url
    int tahun_mulai
    int tahun_akhir
    text rumus
    decimal skala_maks
    json ambang
    tinyint terkunci
  }
  village_index_dimensions {
    bigint id PK
    bigint version_id FK
    int urutan
    varchar kode
    varchar nama
    decimal skor_maks
    decimal bobot
  }
  village_index_indicators {
    bigint id PK
    bigint dimension_id FK
    int urutan
    varchar subdimensi
    varchar indikator
    text pertanyaan
    json opsi
    decimal skor_maks
  }
  village_index_assessments {
    bigint id PK
    bigint version_id FK
    int tahun
    enum jenis
    decimal nilai
    enum status_desa
    enum status
    decimal cakupan
    varchar sumber
    json salinan_metode
    datetime dihitung_pada
    text catatan
    varchar kunci_impor
  }
  village_index_scores {
    bigint id PK
    bigint assessment_id FK
    bigint dimension_id FK
    bigint indicator_id FK
    decimal skor
    decimal nilai
    varchar sumber
  }
  village_index_history {
    bigint id PK
    bigint assessment_id FK
    datetime waktu
    varchar keputusan
    decimal nilai
    enum status_desa
    varchar oleh
    varchar catatan
  }
```

## Pemeringkatan Desa

```mermaid
erDiagram
  village_ranking_snapshots ||--o{ village_rankings : "snapshot_id"
  village_ranking_scopes {
    bigint id PK
    varchar nama
    enum jenis
    varchar dasar
    text anggota
  }
  village_ranking_snapshots {
    bigint id PK
    varchar nama
    varchar metrik
    enum jenis_skor
    varchar metodologi
    int tahun
    enum tingkat
    varchar wilayah_kode
    varchar wilayah_nama
    int populasi
    int terdaftar
    decimal rata_rata
    tinyint diterbitkan
    datetime dihitung_pada
  }
  village_rankings {
    bigint id PK
    bigint snapshot_id FK
    int peringkat
    decimal skor
    varchar status_desa
    decimal skor_sebelumnya
    decimal perubahan_skor
    decimal perubahan_persen
    int perubahan_peringkat
    varchar sumber
  }
```

## AI Village Advisor

```mermaid
erDiagram
  village_scenarios ||--o{ village_scenario_details : "scenario_id"
  village_recommendations {
    bigint id PK
    int tahun
    enum asal
    varchar masalah
    varchar indikator
    varchar nilai_kini
    varchar target
    varchar sumber
    text alasan
    enum prioritas
    text program
    varchar target_tahunan
    varchar anggaran
    enum keyakinan
    varchar perlu_verifikasi
    varchar metode
    enum status
    text tanggapan
    varchar ditanggapi_oleh
    varchar sidik
  }
  village_scenarios {
    bigint id PK
    varchar nama
    enum metode
    int acuan_id
    int tahun_dasar
    int jangka_tahun
    decimal nilai_awal
    decimal nilai_akhir
    varchar status_awal
    varchar status_akhir
    varchar status_target
    decimal anggaran
    text catatan
  }
  village_scenario_details {
    bigint id PK
    bigint scenario_id FK
    int indikator_id
    varchar nama
    decimal nilai_awal
    decimal nilai_target
    decimal dampak
    varchar program
    decimal anggaran
  }
```

## Smart Governance

```mermaid
erDiagram
  aparatur {
    bigint id PK
    varchar external_id
    varchar nama
    varchar jabatan
    varchar nomor_sk
    varchar masa_jabatan
    tinyint aktif
    int urutan
  }
  statistik_penduduk {
    bigint id PK
    enum kelompok
    varchar kunci
    varchar label
    int laki
    int perempuan
    int jumlah
    date per_tanggal
  }
  layanan_surat {
    bigint id PK
    varchar external_id
    date tanggal
    varchar jenis_surat
    varchar nomor_surat
    varchar penandatangan
    enum status
  }
  permohonan_surat {
    bigint id PK
    varchar external_id
    date tanggal
    varchar jenis_surat
    varchar nomor_antrean
    enum status
    date tanggal_ubah
  }
  surat_masuk {
    bigint id PK
    varchar external_id
    date tanggal
    varchar nomor_surat
    varchar pengirim
    text ringkasan
  }
  surat_keluar {
    bigint id PK
    varchar external_id
    date tanggal
    varchar nomor_surat
    varchar tujuan
    text ringkasan
  }
  inventaris {
    bigint id PK
    varchar external_id
    enum golongan
    varchar nama_barang
    varchar kode_barang
    int tahun
    varchar asal
    decimal harga
  }
  anggaran {
    bigint id PK
    varchar external_id
    int tahun
    enum jenis
    varchar kode
    varchar uraian
    decimal anggaran
    decimal realisasi
  }
  agenda {
    bigint id PK
    varchar judul
    datetime mulai
    datetime selesai
    varchar lokasi
    varchar penyelenggara
    text keterangan
    tinyint publik
  }
  berita {
    bigint id PK
    enum jenis
    enum kategori
    varchar judul
    varchar ringkasan
    text isi
    varchar gambar
    varchar penulis
    date terbit_pada
    enum status
    tinyint utama
  }
  galeri {
    bigint id PK
    varchar judul
    varchar foto
    varchar keterangan
  }
  dokumen_publik {
    bigint id PK
    enum jenis
    varchar judul
    varchar nomor
    int tahun
    text isi_teks
    varchar berkas
    enum akses
  }
```

## Smart Farming

```mermaid
erDiagram
  kelompok_tani ||--o{ petani : "kelompok_tani_id"
  petani ||--o{ lahan : "petani_id"
  lahan ||--o{ tanam : "lahan_id"
  komoditas ||--o{ tanam : "komoditas_id"
  tanam ||--o{ panen : "tanam_id"
  tanam ||--o{ saprodi : "tanam_id"
  lahan ||--o{ hama : "lahan_id"
  kelompok_tani {
    bigint id PK
    varchar nama
    varchar ketua
    int tahun_berdiri
    enum kelas
    varchar alamat
  }
  petani {
    bigint id PK
    bigint kelompok_tani_id FK
    varchar nama
    text nik
    enum jenis_kelamin
    varchar telepon
    varchar alamat
  }
  lahan {
    bigint id PK
    bigint petani_id FK
    varchar nama
    enum jenis_lahan
    enum status_kelola
    decimal luas_ha
    decimal lat
    decimal lng
    json batas
  }
  tanam {
    bigint id PK
    varchar kode
    bigint lahan_id FK
    bigint komoditas_id FK
    date tanggal_tanam
    date estimasi_panen
    decimal luas_tanam_ha
    decimal estimasi_produksi_kg
    enum kondisi
    enum status
  }
  panen {
    bigint id PK
    bigint tanam_id FK
    date tanggal
    decimal jumlah_kg
    enum mutu
    decimal harga_kg
    decimal pendapatan
    varchar foto
  }
  saprodi {
    bigint id PK
    bigint tanam_id FK
    date tanggal
    enum jenis
    varchar nama
    decimal jumlah
    varchar satuan
    decimal biaya
  }
  hama {
    bigint id PK
    bigint lahan_id FK
    date tanggal
    varchar jenis_hama
    enum tingkat
    text tindakan
    varchar foto
  }
  cuaca {
    bigint id PK
    date tanggal
    decimal curah_hujan_mm
    decimal suhu_min
    decimal suhu_maks
    decimal kelembapan
    varchar sumber
  }
```

## Ketahanan Pangan

```mermaid
erDiagram
  komoditas ||--o{ kebutuhan_pangan : "komoditas_id"
  komoditas ||--o{ harga_pangan : "komoditas_id"
  komoditas ||--o{ distribusi_pangan : "komoditas_id"
  komoditas ||--o{ konsumsi_pangan : "komoditas_id"
  kebutuhan_pangan {
    bigint id PK
    bigint komoditas_id FK
    int tahun
    int jumlah_penduduk
    decimal konsumsi_kg_kapita_tahun
    varchar sumber
  }
  harga_pangan {
    bigint id PK
    bigint komoditas_id FK
    date tanggal
    decimal harga
    varchar lokasi
    varchar sumber
  }
  distribusi_pangan {
    bigint id PK
    bigint komoditas_id FK
    date tanggal
    enum arah
    decimal jumlah_kg
    varchar tujuan
    varchar keterangan
  }
  konsumsi_pangan {
    bigint id PK
    bigint komoditas_id FK
    date periode
    decimal jumlah_kg
    int jumlah_responden
    varchar metode
  }
```

## Lumbung Pangan

```mermaid
erDiagram
  petani ||--o{ mitra_lumbung : "petani_id"
  gudang ||--o{ batas_stok : "gudang_id"
  komoditas ||--o{ batas_stok : "komoditas_id"
  gudang ||--o{ batch_stok : "gudang_id"
  komoditas ||--o{ batch_stok : "komoditas_id"
  mitra_lumbung ||--o{ batch_stok : "mitra_id"
  panen ||--o{ batch_stok : "panen_id"
  gudang ||--o{ mutasi_stok : "gudang_id"
  komoditas ||--o{ mutasi_stok : "komoditas_id"
  batch_stok ||--o{ mutasi_stok : "batch_id"
  mitra_lumbung ||--o{ mutasi_stok : "mitra_id"
  gudang {
    bigint id PK
    varchar nama
    decimal kapasitas_kg
    varchar penanggung_jawab
    enum kondisi
    varchar alamat
    decimal lat
    decimal lng
  }
  mitra_lumbung {
    bigint id PK
    varchar nama
    enum jenis
    bigint petani_id FK
    varchar telepon
    varchar alamat
  }
  batas_stok {
    bigint id PK
    bigint gudang_id FK
    bigint komoditas_id FK
    decimal stok_minimum
    decimal stok_maksimum
    int hari_peringatan
  }
  batch_stok {
    bigint id PK
    varchar nomor_batch
    bigint gudang_id FK
    bigint komoditas_id FK
    bigint mitra_id FK
    bigint panen_id FK
    date tanggal_masuk
    date kedaluwarsa
    enum mutu
    decimal jumlah_awal
    decimal sisa
    decimal harga_beli
  }
  mutasi_stok {
    bigint id PK
    varchar nomor
    date tanggal
    enum jenis
    bigint gudang_id FK
    bigint komoditas_id FK
    bigint batch_id FK
    bigint mitra_id FK
    decimal jumlah
    decimal saldo
    decimal harga
    varchar keterangan
  }
```

## BUMDes

```mermaid
erDiagram
  bumdes ||--o{ unit_usaha : "bumdes_id"
  bumdes ||--o{ pengurus_bumdes : "bumdes_id"
  unit_usaha ||--o{ produk : "unit_usaha_id"
  kategori_produk ||--o{ produk : "kategori_produk_id"
  unit_usaha ||--o{ pembelian : "unit_usaha_id"
  mitra_bumdes ||--o{ pembelian : "mitra_id"
  pembelian ||--o{ pembelian_item : "pembelian_id"
  produk ||--o{ pembelian_item : "produk_id"
  produk ||--o{ mutasi_produk : "produk_id"
  unit_usaha ||--o{ jurnal : "unit_usaha_id"
  jurnal ||--o{ jurnal_detail : "jurnal_id"
  akun ||--o{ jurnal_detail : "akun_id"
  unit_usaha ||--o{ utang_piutang : "unit_usaha_id"
  mitra_bumdes ||--o{ utang_piutang : "mitra_id"
  unit_usaha ||--o{ aset_bumdes : "unit_usaha_id"
  aset_bumdes ||--o{ pemeliharaan_aset : "aset_bumdes_id"
  produk ||--o{ pesanan : "produk_id"
  bumdes {
    bigint id PK
    varchar nama
    varchar nomor_badan_hukum
    varchar nomor_perdes
    date tanggal_berdiri
    decimal modal_awal
    decimal persen_pades
    varchar telepon
    varchar alamat
    decimal lat
    decimal lng
  }
  unit_usaha {
    bigint id PK
    bigint bumdes_id FK
    varchar nama
    enum jenis
    varchar penanggung_jawab
    tinyint aktif
  }
  pengurus_bumdes {
    bigint id PK
    bigint bumdes_id FK
    varchar nama
    varchar jabatan
    enum jenis
    date mulai
    varchar telepon
  }
  kategori_produk {
    bigint id PK
    varchar nama
  }
  produk {
    bigint id PK
    bigint unit_usaha_id FK
    bigint kategori_produk_id FK
    varchar barcode
    varchar nama
    varchar satuan
    decimal harga_beli
    decimal harga_jual
    decimal stok
    decimal stok_minimum
    varchar foto
    text deskripsi
    tinyint tampil_katalog
  }
  mitra_bumdes {
    bigint id PK
    varchar nama
    enum jenis
    varchar telepon
    varchar alamat
  }
  pembelian {
    bigint id PK
    varchar nomor
    bigint unit_usaha_id FK
    bigint mitra_id FK
    date tanggal
    enum metode
    decimal total
  }
  pembelian_item {
    bigint id PK
    bigint pembelian_id FK
    bigint produk_id FK
    decimal jumlah
    decimal harga
    decimal subtotal
  }
  mutasi_produk {
    bigint id PK
    varchar nomor
    date tanggal
    bigint produk_id FK
    enum jenis
    decimal jumlah
    decimal saldo
    decimal nilai
    varchar keterangan
  }
  akun {
    bigint id PK
    varchar kode
    varchar nama
    enum jenis
    enum arus_kas
  }
  jurnal {
    bigint id PK
    varchar nomor
    bigint unit_usaha_id FK
    date tanggal
    varchar keterangan
    varchar sumber
    decimal total
  }
  jurnal_detail {
    bigint id PK
    bigint jurnal_id FK
    bigint akun_id FK
    decimal debit
    decimal kredit
  }
  utang_piutang {
    bigint id PK
    varchar nomor
    bigint unit_usaha_id FK
    enum jenis
    bigint mitra_id FK
    date tanggal
    date jatuh_tempo
    decimal jumlah
    decimal terbayar
    enum status
  }
  aset_bumdes {
    bigint id PK
    bigint unit_usaha_id FK
    varchar nama
    enum jenis
    date tanggal_perolehan
    decimal nilai_perolehan
    decimal nilai_residu
    int umur_bulan
    decimal akumulasi_penyusutan
    enum kondisi
  }
  pemeliharaan_aset {
    bigint id PK
    bigint aset_bumdes_id FK
    date tanggal
    varchar uraian
    decimal biaya
  }
  pesanan {
    bigint id PK
    varchar nomor
    bigint produk_id FK
    date tanggal
    varchar nama_pemesan
    text telepon
    text alamat_kirim
    decimal jumlah
    decimal total
    enum pembayaran
    enum status
  }
```

## Smart POS

```mermaid
erDiagram
  unit_usaha ||--o{ shift_kasir : "unit_usaha_id"
  unit_usaha ||--o{ penjualan : "unit_usaha_id"
  shift_kasir ||--o{ penjualan : "shift_kasir_id"
  mitra_bumdes ||--o{ penjualan : "pelanggan_id"
  penjualan ||--o{ penjualan_item : "penjualan_id"
  produk ||--o{ penjualan_item : "produk_id"
  shift_kasir {
    bigint id PK
    bigint unit_usaha_id FK
    varchar nama_kasir
    datetime dibuka_pada
    datetime ditutup_pada
    decimal kas_awal
    decimal kas_sistem
    decimal kas_fisik
    decimal selisih
    enum status
  }
  penjualan {
    bigint id PK
    varchar nomor
    bigint unit_usaha_id FK
    bigint shift_kasir_id FK
    datetime tanggal
    bigint pelanggan_id FK
    decimal subtotal
    decimal diskon
    decimal total
    decimal hpp
    enum metode
    decimal dibayar
    decimal kembali
    varchar referensi_bayar
    enum status
    varchar alasan
    int disetujui_oleh
  }
  penjualan_item {
    bigint id PK
    bigint penjualan_id FK
    bigint produk_id FK
    varchar nama_produk
    decimal jumlah
    decimal jumlah_retur
    decimal harga
    decimal harga_pokok
    decimal subtotal
  }
```

## Smart Posyandu

```mermaid
erDiagram
  posyandu ||--o{ kader : "posyandu_id"
  posyandu ||--o{ jadwal_posyandu : "posyandu_id"
  posyandu ||--o{ balita : "posyandu_id"
  balita ||--o{ pemeriksaan_balita : "balita_id"
  balita ||--o{ imunisasi : "balita_id"
  balita ||--o{ pmt : "balita_id"
  posyandu {
    bigint id PK
    varchar nama
    enum strata
    varchar alamat
    decimal lat
    decimal lng
  }
  kader {
    bigint id PK
    bigint posyandu_id FK
    varchar nama
    varchar telepon
    tinyint aktif
  }
  jadwal_posyandu {
    bigint id PK
    bigint posyandu_id FK
    datetime waktu
    varchar kegiatan
    varchar keterangan
  }
  balita {
    bigint id PK
    bigint posyandu_id FK
    text nama
    text nik
    enum jenis_kelamin
    date tanggal_lahir
    text nama_ibu
    decimal berat_lahir_kg
    decimal panjang_lahir_cm
  }
  pemeriksaan_balita {
    bigint id PK
    bigint balita_id FK
    date tanggal
    decimal berat_kg
    decimal tinggi_cm
    enum cara_ukur
    decimal lingkar_kepala_cm
    decimal lila_cm
    int usia_bulan
    decimal z_bbu
    decimal z_tbu
    decimal z_bbtb
    varchar indikasi_bbu
    varchar indikasi_tbu
    varchar indikasi_bbtb
    tinyint perlu_tinjauan
    int ditinjau_oleh
    text catatan_tinjauan
  }
  imunisasi {
    bigint id PK
    bigint balita_id FK
    date tanggal
    varchar jenis_vaksin
    int dosis_ke
    varchar petugas
  }
  pmt {
    bigint id PK
    bigint balita_id FK
    date tanggal
    varchar jenis
    varchar jumlah
    varchar keterangan
  }
```

## Smart Health

```mermaid
erDiagram
  posyandu ||--o{ ibu : "posyandu_id"
  ibu ||--o{ pemeriksaan_ibu : "ibu_id"
  balita ||--o{ rujukan : "balita_id"
  ibu ||--o{ rujukan : "ibu_id"
  fasilitas_kesehatan ||--o{ rujukan : "fasilitas_kesehatan_id"
  balita ||--o{ intervensi : "balita_id"
  fasilitas_kesehatan {
    bigint id PK
    varchar nama
    enum jenis
    varchar telepon
    varchar alamat
    decimal lat
    decimal lng
  }
  ibu {
    bigint id PK
    bigint posyandu_id FK
    text nama
    text nik
    date tanggal_lahir
    enum status
    date hpht
    date perkiraan_lahir
  }
  pemeriksaan_ibu {
    bigint id PK
    bigint ibu_id FK
    date tanggal
    decimal berat_kg
    varchar tekanan_darah
    decimal lila_cm
    decimal tinggi_fundus_cm
    int tablet_fe
    text catatan
  }
  rujukan {
    bigint id PK
    bigint balita_id FK
    bigint ibu_id FK
    bigint fasilitas_kesehatan_id FK
    date tanggal
    text alasan
    enum status
    text hasil
  }
  intervensi {
    bigint id PK
    bigint balita_id FK
    date tanggal
    varchar jenis
    varchar pelaksana
    text hasil
  }
```

## Smart Education

```mermaid
erDiagram
  sekolah ||--o{ kelas_agregat : "sekolah_id"
  sekolah ||--o{ jadwal_makan : "sekolah_id"
  sekolah {
    bigint id PK
    varchar npsn
    varchar nama
    enum jenjang
    varchar kepala_sekolah
    varchar telepon
    varchar alamat
    int penerima_mbg
    decimal lat
    decimal lng
  }
  kelas_agregat {
    bigint id PK
    bigint sekolah_id FK
    varchar tahun_ajaran
    varchar nama_kelas
    int siswa_laki
    int siswa_perempuan
  }
  jadwal_makan {
    bigint id PK
    bigint sekolah_id FK
    enum hari
    time jam
    int jumlah_porsi
  }
```

## Pendidikan dan Perpustakaan

```mermaid
erDiagram
  buku_pustaka ||--o{ pinjaman_buku : "buku_pustaka_id"
  anggota_pustaka ||--o{ pinjaman_buku : "anggota_pustaka_id"
  sekolah ||--o{ guru_sekolah : "sekolah_id"
  buku_pustaka {
    bigint id PK
    varchar kode
    varchar judul
    varchar pengarang
    varchar penerbit
    int tahun
    varchar isbn
    enum kategori
    int jumlah
    varchar rak
  }
  anggota_pustaka {
    bigint id PK
    varchar nomor
    text nama
    text kontak
    enum golongan
    tinyint aktif
  }
  pinjaman_buku {
    bigint id PK
    varchar nomor
    bigint buku_pustaka_id FK
    bigint anggota_pustaka_id FK
    date tanggal_pinjam
    date jatuh_tempo
    date tanggal_kembali
    enum status
    text catatan
  }
  kegiatan_literasi {
    bigint id PK
    varchar nama
    enum jenis
    date tanggal
    varchar tempat
    int peserta_laki
    int peserta_perempuan
    text hasil
  }
  guru_sekolah {
    bigint id PK
    bigint sekolah_id FK
    varchar nama
    varchar tugas
    enum kepegawaian
    enum pendidikan
    text kontak
    tinyint aktif
  }
  anak_putus_sekolah {
    bigint id PK
    varchar nomor
    text nama
    text kontak_wali
    int umur
    enum jenis_kelamin
    enum jenjang_terakhir
    enum penyebab
    text rencana
    enum status
  }
  beasiswa_desa {
    bigint id PK
    varchar program
    int tahun
    varchar sumber_dana
    text penerima
    enum jenjang
    decimal nilai
    enum status
    text catatan
  }
  pendidikan_nonformal {
    bigint id PK
    varchar nama
    enum jenis
    varchar penyelenggara
    int peserta
    date mulai
    date selesai
    tinyint aktif
  }
```

## Smart MBG

```mermaid
erDiagram
  dapur ||--o{ petugas_dapur : "dapur_id"
  menu_mbg ||--o{ menu_bahan : "menu_mbg_id"
  komoditas ||--o{ menu_bahan : "komoditas_id"
  dapur ||--o{ penerimaan_bahan : "dapur_id"
  pemasok_mbg ||--o{ penerimaan_bahan : "pemasok_mbg_id"
  komoditas ||--o{ penerimaan_bahan : "komoditas_id"
  dapur ||--o{ produksi : "dapur_id"
  menu_mbg ||--o{ produksi : "menu_mbg_id"
  petugas_dapur ||--o{ produksi : "petugas_dapur_id"
  produksi ||--o{ surat_jalan : "produksi_id"
  sekolah ||--o{ surat_jalan : "sekolah_id"
  surat_jalan ||--o{ evaluasi_mbg : "surat_jalan_id"
  sekolah ||--o{ evaluasi_mbg : "sekolah_id"
  dapur {
    bigint id PK
    varchar kode_sppg
    varchar nama
    int kapasitas_porsi
    varchar penanggung_jawab
    varchar nomor_slhs
    varchar alamat
    decimal lat
    decimal lng
  }
  petugas_dapur {
    bigint id PK
    bigint dapur_id FK
    varchar nama
    enum tugas
    varchar telepon
  }
  pemasok_mbg {
    bigint id PK
    varchar nama
    enum jenis
    varchar telepon
    varchar alamat
  }
  menu_mbg {
    bigint id PK
    varchar nama
    enum jenis_pangan
    enum sasaran
    text keterangan
  }
  menu_bahan {
    bigint id PK
    bigint menu_mbg_id FK
    bigint komoditas_id FK
    decimal gram_per_porsi
  }
  penerimaan_bahan {
    bigint id PK
    varchar nomor
    bigint dapur_id FK
    bigint pemasok_mbg_id FK
    bigint komoditas_id FK
    date tanggal
    decimal jumlah_kg
    decimal harga_total
    decimal suhu_terima
    enum hasil_periksa
    enum lokasi_simpan
  }
  aturan_pangan {
    bigint id PK
    varchar nama
    enum jenis_pangan
    decimal suhu_min
    decimal suhu_maks
    int batas_menit
    int batas_menit_tanpa_suhu
    varchar dasar
  }
  produksi {
    bigint id PK
    varchar nomor_batch
    bigint dapur_id FK
    bigint menu_mbg_id FK
    date tanggal
    datetime jam_mulai
    datetime jam_selesai
    datetime jam_siap
    decimal suhu_simpan
    int jumlah_porsi
    decimal biaya_bahan
    decimal biaya_operasional
    bigint petugas_dapur_id FK
    varchar foto
    enum tahap
    enum status_periksa
  }
  surat_jalan {
    bigint id PK
    varchar nomor
    bigint produksi_id FK
    bigint sekolah_id FK
    int jumlah_porsi
    varchar pengantar
    datetime jam_berangkat
    datetime jam_diterima
    datetime target_tiba
    varchar nama_penerima
    int porsi_diterima
    varchar foto_terima
    varchar tanda_tangan
    decimal suhu_terima
    enum status
    varchar catatan
  }
  evaluasi_mbg {
    bigint id PK
    bigint surat_jalan_id FK
    bigint sekolah_id FK
    date tanggal
    int nilai_rasa
    int nilai_mutu
    int sisa_porsi
    text keluhan
  }
```

## Smart UMKM

```mermaid
erDiagram
  umkm ||--o{ produk_umkm : "umkm_id"
  produk_umkm ||--o{ promosi_umkm : "produk_umkm_id"
  produk_umkm ||--o{ penjualan_umkm : "produk_umkm_id"
  umkm {
    bigint id PK
    varchar nama_usaha
    varchar pemilik
    enum kategori
    varchar nib
    varchar izin_lain
    varchar telepon
    varchar alamat
    text deskripsi
    varchar foto
    decimal lat
    decimal lng
    enum status
  }
  produk_umkm {
    bigint id PK
    bigint umkm_id FK
    varchar external_id
    varchar nama
    decimal harga
    varchar satuan
    decimal stok
    varchar foto
    text deskripsi
    tinyint unggulan
    tinyint tampil
  }
  promosi_umkm {
    bigint id PK
    bigint produk_umkm_id FK
    varchar judul
    decimal diskon_persen
    date mulai
    date selesai
  }
  penjualan_umkm {
    bigint id PK
    varchar nomor
    bigint produk_umkm_id FK
    date tanggal
    varchar nama_pembeli
    text kontak_pembeli
    decimal jumlah
    decimal harga
    decimal total
    enum saluran
    enum status
  }
```

## Smart GIS

```mermaid
erDiagram
  objek_peta {
    bigint id PK
    varchar nama
    enum lapisan
    json geometri
    decimal luas_m2
    decimal panjang_m
    varchar warna
    text keterangan
    tinyint publik
  }
```

## API Integration Hub

```mermaid
erDiagram
  api_providers ||--o{ api_endpoints : "provider_id"
  api_providers ||--o{ api_credentials : "provider_id"
  api_endpoints ||--o{ api_data_mappings : "endpoint_id"
  api_endpoints ||--o{ api_sync_jobs : "endpoint_id"
  api_sync_jobs ||--o{ api_sync_logs : "job_id"
  api_providers ||--o{ api_sync_logs : "provider_id"
  api_sync_logs ||--o{ api_import_batches : "log_id"
  api_import_batches ||--o{ api_import_rows : "batch_id"
  api_import_batches ||--o{ api_data_conflicts : "batch_id"
  data_source_references {
    bigint id PK
    varchar nama
    varchar pemilik
    varchar regulasi
    varchar url
    date diperiksa_pada
    text catatan
  }
  api_providers {
    bigint id PK
    varchar kode
    varchar nama
    varchar pemilik
    enum adapter
    varchar base_url
    varchar dokumentasi_url
    enum ketersediaan
    enum autentikasi
    varchar nama_parameter_kunci
    int timeout_detik
    int batas_per_menit
    int percobaan
    int cache_menit
    varchar versi_data
    tinyint aktif
    enum status_layanan
    datetime terakhir_diuji
    varchar pesan
    text catatan
  }
  api_endpoints {
    bigint id PK
    bigint provider_id FK
    varchar kode
    varchar nama
    enum metode_http
    varchar jalur
    enum dataset
    varchar jalur_data
    varchar kolom_wajib
    tinyint aktif
  }
  api_credentials {
    bigint id PK
    bigint provider_id FK
    text kunci
    varchar petunjuk
  }
  api_data_mappings {
    bigint id PK
    bigint endpoint_id FK
    varchar kolom_sumber
    varchar kolom_lokal
    enum transformasi
  }
  api_sync_jobs {
    bigint id PK
    bigint endpoint_id FK
    varchar nama
    enum jadwal
    enum mode
    tinyint perlu_persetujuan
    tinyint aktif
    datetime berikutnya
    datetime terakhir
  }
  api_sync_logs {
    bigint id PK
    bigint job_id FK
    bigint provider_id FK
    datetime mulai
    datetime selesai
    enum pemicu
    enum status
    int permintaan
    int percobaan
    int baru
    int berubah
    int tetap
    int konflik
    int tidak_valid
    text pesan
  }
  api_import_batches {
    bigint id PK
    varchar nama
    enum dataset
    enum asal
    bigint log_id FK
    varchar sumber
    int tahun
    varchar checksum
    enum status
    int jumlah
    json ringkasan
    varchar diputuskan_oleh
    datetime diputuskan_pada
  }
  api_import_rows {
    bigint id PK
    bigint batch_id FK
    int nomor
    varchar kode_wilayah
    int desa_id
    json data
    enum tindakan
    varchar pesan
  }
  api_data_conflicts {
    bigint id PK
    bigint batch_id FK
    enum dataset
    varchar kode_wilayah
    int desa_id
    json data_lokal
    json data_sumber
    enum status
    varchar diselesaikan_oleh
  }
  data_eksternal {
    bigint id PK
    enum dataset
    varchar kode_wilayah
    varchar kunci
    varchar periode
    decimal nilai
    varchar satuan
    json isi
    varchar sumber
    varchar versi_data
    datetime diambil_pada
    varchar checksum
    enum status_validasi
    enum status_verifikasi
  }
```

## Smart Infrastructure

```mermaid
erDiagram
  proyek ||--o{ progres_proyek : "proyek_id"
  proyek ||--o{ pengawasan_proyek : "proyek_id"
  proyek {
    bigint id PK
    varchar external_id
    varchar nama
    int tahun_anggaran
    enum jenis
    varchar sumber_dana
    decimal anggaran
    decimal realisasi
    varchar pelaksana
    varchar lokasi
    date mulai
    date target_selesai
    date tanggal_selesai
    decimal progres_fisik
    enum status
    text manfaat
    decimal lat
    decimal lng
  }
  progres_proyek {
    bigint id PK
    bigint proyek_id FK
    date tanggal
    enum tahap
    decimal progres_fisik
    decimal realisasi_dana
    varchar foto
    text catatan
  }
  pengawasan_proyek {
    bigint id PK
    bigint proyek_id FK
    date tanggal
    varchar pengawas
    text temuan
    text rekomendasi
    enum status
  }
```

## Smart Complaint

```mermaid
erDiagram
  kategori_pengaduan ||--o{ pengaduan : "kategori_pengaduan_id"
  pengaduan ||--o{ riwayat_pengaduan : "pengaduan_id"
  kategori_pengaduan {
    bigint id PK
    varchar nama
    int target_hari
  }
  pengaduan {
    bigint id PK
    varchar nomor_tiket
    varchar kode_lacak
    bigint kategori_pengaduan_id FK
    varchar judul
    text deskripsi
    text nama_pelapor
    text kontak_pelapor
    varchar foto
    varchar video
    varchar lokasi
    decimal lat
    decimal lng
    int penanggung_jawab_id
    date tenggat
    datetime selesai_pada
    int nilai
    varchar ulasan
    enum status
  }
  riwayat_pengaduan {
    bigint id PK
    bigint pengaduan_id FK
    varchar status
    text catatan
    tinyint publik
    varchar oleh
  }
```

## Partisipasi Warga

```mermaid
erDiagram
  survei ||--o{ pertanyaan_survei : "survei_id"
  survei ||--o{ jawaban_survei : "survei_id"
  notulen ||--o{ musyawarah_desa : "notulen_id"
  survei {
    bigint id PK
    varchar judul
    text pengantar
    date mulai
    date sampai
    enum status
    tinyint hasil_publik
  }
  pertanyaan_survei {
    bigint id PK
    bigint survei_id FK
    int urutan
    varchar pertanyaan
    enum jenis
    text pilihan
    tinyint wajib
  }
  jawaban_survei {
    bigint id PK
    bigint survei_id FK
    json isi
  }
  usulan_warga {
    bigint id PK
    varchar nomor
    varchar judul
    enum bidang
    text uraian
    varchar lokasi
    text pengusul
    text kontak
    int dukungan
    enum status
    text tanggapan
    tinyint publik
  }
  musyawarah_desa {
    bigint id PK
    varchar nama
    enum jenis
    datetime waktu
    varchar tempat
    text pokok_bahasan
    int hadir_laki
    int hadir_perempuan
    text kesimpulan
    bigint notulen_id FK
    tinyint publik
  }
```

## Smart IoT

```mermaid
erDiagram
  gudang ||--o{ perangkat : "gudang_id"
  perangkat ||--o{ ambang_sensor : "perangkat_id"
  perangkat ||--o{ pemeliharaan_perangkat : "perangkat_id"
  perangkat ||--o{ data_sensor : "perangkat_id"
  perangkat ||--o{ sensor_harian : "perangkat_id"
  perangkat {
    bigint id PK
    varchar device_id
    varchar nama
    enum jenis
    bigint gudang_id FK
    varchar token_hash
    int interval_detik
    tinyint aktif
    tinyint simulasi
    datetime terakhir_terlihat
    decimal lat
    decimal lng
    varchar kelompok
    varchar versi_firmware
  }
  ambang_sensor {
    bigint id PK
    bigint perangkat_id FK
    varchar parameter
    decimal minimum
    decimal maksimum
    varchar satuan
  }
  pemeliharaan_perangkat {
    bigint id PK
    bigint perangkat_id FK
    date tanggal
    enum jenis
    varchar tindakan
    varchar petugas
    decimal biaya
    date berikutnya
    text keterangan
  }
  data_sensor {
    bigint id PK
    bigint perangkat_id FK
    datetime waktu
    varchar parameter
    decimal nilai
  }
  sensor_harian {
    bigint id PK
    bigint perangkat_id FK
    date tanggal
    varchar parameter
    decimal rata
    decimal minimum
    decimal maksimum
    int jumlah_data
  }
```

## AI Analytics

```mermaid
erDiagram
  hasil_ai {
    bigint id PK
    varchar jenis
    varchar judul
    varchar metode
    varchar sumber
    varchar periode
    int jumlah_data
    decimal mae
    decimal mape
    enum status
    json hasil
  }
```
