# Diagram Relasi

Diagram dibuat otomatis dari foreign key yang ada. GitHub menampilkannya sebagai gambar. Relasi `village_id`, `created_by`, dan `updated_by` tidak digambar pada setiap modul karena hampir semua tabel memilikinya.

## Platform

```mermaid
erDiagram
  modul ||--o{ modul_desa : "modul_kunci"
  users ||--o{ notifikasi : "user_id"
  permissions ||--o{ permission_role : "permission_id"
  roles ||--o{ permission_role : "role_id"
  regions ||--o{ regions : "parent_id"
  roles ||--o{ users : "role_id"
  regions ||--o{ users : "region_id"
  regions ||--o{ villages : "region_id"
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
  jobs {
    bigint id PK
    varchar queue
    longtext payload
    tinyint attempts
    int reserved_at
    int available_at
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
  regions {
    bigint id PK
    bigint parent_id FK
    enum level
    varchar code
    varchar name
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
    bigint role_id FK
    bigint region_id FK
    varchar ref_type
    bigint ref_id
    tinyint active
    tinyint must_change_password
    timestamp last_login_at
    varchar remember_token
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
    varchar judul
    text isi
    varchar gambar
    date terbit_pada
    enum status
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

## Smart IoT

```mermaid
erDiagram
  gudang ||--o{ perangkat : "gudang_id"
  perangkat ||--o{ ambang_sensor : "perangkat_id"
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
    datetime terakhir_terlihat
    decimal lat
    decimal lng
  }
  ambang_sensor {
    bigint id PK
    bigint perangkat_id FK
    varchar parameter
    decimal minimum
    decimal maksimum
    varchar satuan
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
