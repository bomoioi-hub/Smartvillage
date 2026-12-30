# Arsitektur

## Gambaran umum

Aplikasi berupa satu proyek Laravel 13 dengan modul terpisah, dua basis data MySQL 8, dan satu layanan Python kecil untuk analitik. Rancangan ini dipilih karena harus dapat dirawat di komputer kantor desa. Memecahnya menjadi banyak layanan akan menambah pekerjaan pemasangan tanpa manfaat pada skala tersebut.

```mermaid
flowchart LR
  B[Peramban] --> W[Laravel dan Apache]
  A[Aplikasi lain] -->|REST API| W
  S[Sensor IoT] -->|token perangkat| W
  W --> M[(smart_village_master)]
  W --> O[(smart_village_operations)]
  W -->|127.0.0.1:8100| P[FastAPI dan scikit-learn]
  W -.->|hanya SELECT| D[(Basis data OpenSID)]
  J[Penjadwal] --> W
```

## Susunan folder

| Folder | Isi |
|---|---|
| `app/Modules` | Mesin modul: membaca `module.php`, membentuk kolom, izin, validasi, dan formulir |
| `app/Support/Tenancy.php` | Penentu desa yang boleh diakses |
| `app/Services` | Audit, cadangan, notifikasi, dasbor, dan kueri data |
| `modules/<nama>` | Definisi, migrasi, model, layanan, rute, dan tampilan setiap modul |
| `ai-services` | Layanan analitik Python |
| `database` | Migrasi platform, seeder, dan berkas SQL |
| `scripts`, `deployment` | Pengelola Windows dan Linux, simulator IoT, contoh konfigurasi server |

## Modul berbasis definisi

Setiap data dijelaskan sekali di `modules/<nama>/module.php`, misalnya `'luas_ha' => 'dec|Luas (ha)|!*'`. Dari satu baris itu terbentuk kolom formulir, validasi, daftar, saringan, laporan, ekspor, API, dan izin. Perubahan kolom tidak perlu disalin ke banyak tempat, dan setiap modul mengikuti aturan akses yang sama. Alur yang tidak dapat diringkas menjadi definisi, seperti kasir, stok, jurnal, dan perhitungan gizi, ditulis sebagai layanan khusus.

Untuk menambah data baru, tulis definisinya, lalu jalankan `php artisan sv:scaffold <modul>` untuk membuat migrasi, model, dan factory. Opsi `--timpa` mengganti berkas yang sudah disunting, jadi simpan perubahan lebih dahulu.

## Pemisahan antardesa

Semua tabel operasional memiliki `village_id`, dan semua model memakai penyaring global dari `Tenancy`. Bila desa pengguna tidak dapat ditentukan, kueri mengembalikan data kosong, bukan semua desa. Akun kecamatan, kabupaten, dan provinsi membaca desa dalam jalur wilayahnya. Penulisan selalu memerlukan satu desa yang dipilih. Pemisahan ini diuji pada setiap resource untuk web dan API.

Pilihan satu basis data bersama lebih sederhana dirawat daripada satu basis data per desa, dan memungkinkan laporan kabupaten. Konsekuensinya, setiap kueri mentah harus menyertakan `village_id` sendiri.

## Hak akses

Izin berbentuk `modul.resource.aksi` dengan aksi lihat, tambah, edit, hapus, verifikasi, setujui, laporan, dan ekspor. Peran bawaan berjumlah 32 dan dapat ditambah lewat layar. Seorang admin hanya dapat memberikan izin yang ia miliki sendiri. Data kesehatan individu tidak diberikan kepada admin wilayah maupun kepala desa.

## Ketepatan stok dan uang

Penjualan, pembelian, retur, dan mutasi lumbung berjalan dalam transaksi dengan penguncian baris. Empat proses yang menjual barang yang sama secara bersamaan tidak dapat menjual melebihi stok. Setiap transaksi BUMDes membentuk jurnal yang debit dan kreditnya sama. Transaksi tidak diubah atau dihapus, melainkan diretur atau dikoreksi.

## Analitik AI

Layanan Python menyediakan prakiraan, regresi, deteksi anomali, klaster, dan keranjang belanja. Prakiraan selalu dibandingkan dengan acuan sederhana dan menampilkan galat serta rentangnya. Data yang kurang dijawab "belum cukup". Chatbot mengambil jawaban dari data aplikasi sesuai izin penanya. Ollama dapat dipakai untuk merapikan bahasanya secara lokal dan tidak wajib. AI tidak mengubah data dan tidak memutuskan apa pun.

## Keamanan

Kata sandi disimpan dengan bcrypt. NIK, nama anak, kontak, dan kredensial OpenSID dienkripsi dengan AES-256. Formulir dilindungi CSRF, keluaran di-escape, dan Content Security Policy memakai nonce. Pembukaan data kesehatan dicatat di audit log. Unggahan diperiksa jenisnya dan dilayani lewat aplikasi. Cadangan berupa ZIP AES-256 dengan sidik SHA-256.
