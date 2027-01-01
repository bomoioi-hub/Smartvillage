# Hasil pengujian

Hasil untuk versi terbaru ada di [docs/testing/TESTING_V1.2.0.md](docs/testing/TESTING_V1.2.0.md). Catatan di bawah ini adalah hasil v1.0.0.

Dijalankan 29 Desember 2026 di Ubuntu Linux dengan PHP 8.3.6, Apache 2.4.58, dan MySQL 8.0.46. Tidak ada pengujian di Windows sungguhan. Cara menjalankannya ada di [docs/testing/PENGUJIAN.md](docs/testing/PENGUJIAN.md).

## Tes otomatis

| Kelompok | Lingkungan | Hasil |
|---|---|---|
| Seluruh PHPUnit | MySQL 8.0.46, MariaDB OpenSID, dan layanan AI menyala | 117 tes, 6.423 pemeriksaan, semuanya lolos |
| Unit dan Fitur | MySQL 8.4.2 | 99 tes, 6.312 pemeriksaan, lolos |
| Cadangan dan transaksi serentak | MySQL 8.4.2 | 6 tes, lolos |
| Layanan AI (pytest) | Python 3.13 | 6 tes, lolos |
| GitHub Actions | Ubuntu 24.04 dengan MySQL 8.0 dan 8.4 | 117 tes pada masing-masing versi: 105 lolos dan 12 dilewati karena memerlukan OpenSID atau layanan AI. Enam tes Python lolos |

Tes mencakup autentikasi, izin 24 peran, isolasi antardesa, seluruh formulir modul, kasir dan jurnal, lumbung FIFO dan FEFO, MBG, pengaduan, portal, laporan, REST API, IoT, wizard, dan keamanan. Tes memakai basis data tersendiri.

## Pengujian menyeluruh

| Yang diuji | Hasil |
|---|---|
| OpenSID | 243 tabel dari migrasi 2607.0.1 pada MariaDB 10.11.14 dengan data rekaan. Sembilan tes integrasi dan dua tes HTTP dengan balasan tiruan lolos |
| Transaksi serentak | Empat proses memperebutkan 30 barang. Tepat 30 terjual, 10 ditolak, dan jurnal seimbang |
| Wizard | Sepuluh langkah di peramban pada salinan bersih. Migrasi 11 detik, data demo 79 detik, lalu wizard terkunci |
| Pemasang terminal | Pasang, mulai, henti, cadangan, pulih, pembaruan, dan pemeriksaan lolos di Linux |
| Pemulihan | Data kembali seperti saat dicadangkan. Konfirmasi yang salah membatalkan proses |
| Tampilan | Semua peran dijelajahi di Chromium tanpa galat HTTP dan JavaScript, termasuk lebar ponsel dan mode gelap |
| Laporan | PDF, Excel, dan CSV panen dibuka dan diperiksa |
| IoT | Simulator, ambang batas, token salah, dan jembatan MQTT lewat Mosquitto |
| Berkas SQL | Impor lolos di MySQL 8.0 dan 8.4. Impor ulang berhenti tanpa menimpa |
| Pustaka PHP | `composer audit` tidak menemukan celah yang diketahui |
| Nginx | Konfigurasi dicoba lokal dengan PHP-FPM 8.3. `.env` ditolak dengan 403 |

## Diuji sebagian

Berkas `.bat` dijalankan lewat Wine dengan PHP Windows 8.6.1. Pencarian PHP, pemeriksaan ekstensi, pengubahan `php.ini` dengan salinan cadangan, dan penolakan pemulihan tanpa konfirmasi bekerja. Bagian basis data tidak dapat dijalankan di sana.

## Belum diuji

Yang belum diuji adalah pemasangan utuh di Windows dengan XAMPP, OpenSID yang sedang dipakai desa, alat ESP32, pencetak struk, server VPS sungguhan, dan beban puluhan pengguna bersamaan. Alasan dan dampaknya ditulis di [KNOWN_ISSUES.md](KNOWN_ISSUES.md).
