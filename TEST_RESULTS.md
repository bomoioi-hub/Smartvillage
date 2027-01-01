# Hasil pengujian v2.0.0-alpha.1

Dijalankan pada 1 Januari 2027 di Ubuntu 24.04 dengan PHP 8.3.6, MySQL 8.0.46, dan empat inti prosesor serta memori 16 GB. Semua data rekaan. Cara menjalankannya ada di [PENGUJIAN.md](docs/testing/PENGUJIAN.md), sedangkan hasil seri v1.2 tetap tersedia di [TESTING_V1.2.0.md](docs/testing/TESTING_V1.2.0.md).

## Tes otomatis

| Pengujian | Hasil |
|---|---|
| PHPUnit | 225 tes dan 107.290 pemeriksaan lolos. Tidak ada yang gagal atau dilewati. Simulator OpenSID dan layanan AI menyala |
| pytest layanan AI | 8 tes lolos |
| Gaya kode dan sintaks | Pint, ruff, sintaks JavaScript, dan kompilasi Blade lolos |
| Celah pustaka | `composer audit` tidak menemukan celah yang diketahui |
| Kredensial | gitleaks memeriksa seluruh riwayat. Satu contoh pada dokumentasi lama dinyatakan bukan rahasia |
| Pembanding awal | Pada v1.2.2 terdapat 173 tes tanpa kegagalan, 14 di antaranya dilewati |

Tes yang sama berjalan di GitHub Actions dengan MySQL 8.0 dan 8.4. Hasil terakhirnya dapat dibaca pada tab Actions repositori.

## Pemasangan dan pembaruan

| Pengujian | Hasil |
|---|---|
| Pemasangan bersih lewat peramban | Sepuluh langkah wizard selesai pada salinan bersih, superadmin dapat masuk, dan `/install` menjawab 404 sesudahnya |
| Migrasi bersih | 7 detik, ditambah 35 detik untuk data demo |
| Pembaruan dari v1.2.2 | 163 tabel lama diperiksa dengan jumlah baris dan sidik isi. Hanya lima tabel sistem yang berubah |
| Migrasi, pembatalan, dan migrasi ulang | Lolos pada basis data kosong |
| Uji pulih cadangan | Cadangan dipulihkan ke basis data sementara, jumlah barisnya dibandingkan, lalu basis data itu dihapus |

## Uji beban

Aplikasi dijalankan dengan server bawaan PHP berisi empat proses. Setiap ukuran memakai satu desa. Angka adalah waktu jawaban dalam milidetik, diukur dari komputer yang sama. Tidak ada galat pada seluruh percobaan.

| Halaman | 1.000 penduduk | 10.000 | 50.000 | 100.000 |
|---|---|---|---|---|
| Daftar penduduk, median | 20 | 20 | 25 | 33 |
| Daftar, delapan pengguna serentak, median dan p95 | 44 dan 74 | 41 dan 108 | 41 dan 131 | 68 dan 96 |
| Halaman terakhir | 20 | 36 | 99 | 186 |
| Cari NIK lengkap | 16 | 18 | 22 | 30 |
| Cari potongan nama | 21 | 66 | 196 | 354 |
| Dasbor | 40 | 39 | 38 | 40 |
| Rekapitulasi penduduk | 21 | 35 | 94 | 208 |

| Halaman | 10 desa | 100 desa | 1.000 desa |
|---|---|---|---|
| Dasbor nasional | 49 | 68 | 230 |
| Pusat Komando | 25 | 35 | 86 |
| Daftar desa | 19 | 22 | 48 |
| Kualitas data nasional | 79 | 86 | 127 |
| Portal satu desa | 18 | 19 | 18 |

Memori server tertinggi sekitar 275 MB. Sebelum indeks baru ditambahkan, daftar 100.000 penduduk memerlukan 141 milidetik dan pencarian nama 450 milidetik. Pemeriksaan mutu data memerlukan 0,6 detik untuk 1.000 penduduk dan 8,2 detik untuk 10.000 penduduk. Ukuran yang lebih besar belum dicoba untuk pemeriksaan itu. Kedua sumbu, yaitu banyak penduduk dan banyak desa, diuji terpisah. Ulangi pengukuran dengan `php scripts/pengembang/uji-beban.php`.

## OpenSID, AI, dan IoT

| Bagian | Hasil | Batasnya |
|---|---|---|
| Konektor OpenSID | Sinkronisasi, konflik, rekonsiliasi, pratinjau, dan pembatalan lolos | Memakai simulator dengan tabel buatan sendiri |
| Prediksi pada data demo | MAPE 1,97% sampai 42,92% | Data buatan, bukan ukuran ketepatan di desa |
| Pemeriksa peraturan | Konflik: presisi 1,00 dan perolehan 0,88. Tumpang tindih: 1,00 dan 1,00 | 20 pasangan buatan sendiri |
| Saran kategori aduan | Tolakan data sedikit dan pengukuran F1 berjalan | Hanya teks buatan |
| Telemetri IoT | Token, ambang, insiden, versi firmware, dan status luring lolos | Hanya simulator |

## Tampilan

Halaman dijelajahi otomatis di Chromium. Superadmin membuka 300 halaman pada lebar 1.366 piksel dan 700 halaman pada lebar 390 piksel. BPD membuka 94 halaman, pustakawan 30, dan tamu portal 50. Tidak ada galat JavaScript, galat server, atau halaman yang melebar. Satu tautan yang mengarah ke halaman terlarang ditemukan dan diperbaiki. Dasbor serta halaman kerja 41 peran dibuka untuk tangkapan layar buku panduan. Surat PDF dan DOCX diperiksa secara visual.

## Belum diuji

Pemasangan utuh di Windows dengan XAMPP, OpenSID yang dipakai desa, perangkat IoT fisik, pencetak struk, server publik, sambungan langsung BMKG dan BPS, pengiriman WhatsApp, pembaca layar, uji penetrasi, dan uji penerimaan pengguna belum dilakukan. Prosedurnya tersedia pada [uji Windows](docs/testing/WINDOWS_TEST_PROCEDURE.md) dan [paket uji coba](docs/testing/UAT.md).
