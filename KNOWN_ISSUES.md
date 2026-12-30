# Masalah yang diketahui

## Belum dibuktikan

Pemasangan di Windows 10 atau 11 dengan XAMPP belum pernah dijalankan utuh. Berkas `.bat` sudah dicoba lewat Wine dengan PHP Windows, tetapi bagian basis data tidak dapat dicoba di sana karena PHP itu tidak memiliki `pdo_mysql`.

Sinkronisasi OpenSID diuji terhadap 243 tabel yang dibuat oleh migrasi OpenSID 2607.0.1 dan berisi data rekaan. Versi OpenSID lain mungkin memiliki kolom yang berbeda. Jalur API internal hanya diuji dengan balasan tiruan.

Sketsa ESP32 belum dicoba pada alat. Certbot, firewall, dan layanan systemd pada panduan server belum dijalankan. Pencetak struk fisik juga belum dicoba. Uji beban dengan puluhan pengguna bersamaan belum dilakukan.

Konektor BMKG dan BPS hanya diuji dengan balasan tiruan karena jaringan pengembangan tidak dapat membuka alamat `.go.id`. Pembaruan dari v1.0.0 diuji di Linux dengan data demo, belum dengan data desa sungguhan.

## Keterbatasan

Skor SDGs internal memakai rumus aplikasi karena rumus resmi yang terbuka tidak ditemukan. Target indikatornya berasal dari sumber sekunder, sedangkan indikator kerangka 17 tujuan tahun 2025 belum terisi. Kode wilayah adalah transkripsi komunitas. Bobot deteksi duplikat belum dikalibrasi dengan data sungguhan. Aplikasi tidak terhubung ke Dukcapil dan Kemendesa.

Smart Village AI memerlukan PHP 8.3 dan MySQL 8, sedangkan OpenSID 2607.0.1 memerlukan PHP 8.2 ke bawah dan MariaDB. Keduanya tidak dapat berbagi satu XAMPP. Panduan pemasangan menjelaskan susunan berdampingan.

Pembayaran QRIS, transfer, dan dompet digital dicatat manual. Pemberitahuan email memerlukan server SMTP milik desa, sedangkan WhatsApp memerlukan layanan yang dipilih dan dibayar sendiri oleh desa.

Data yang dihapus dari layar masih tersimpan di basis data, tetapi belum ada halaman untuk mengembalikannya. Laporan PDF dibatasi 1.000 baris, sedangkan Excel dan CSV dibatasi 5.000 baris. Batas itu ditulis pada laporan yang terpotong.

Kehilangan `APP_KEY` membuat NIK dan data anak tidak dapat dibaca lagi, termasuk dari cadangan.

## Perlu ditinjau ahlinya

Batas konsumsi makanan mengikuti Surat Edaran Kepala Badan Gizi Nasional Nomor 16 Tahun 2026. Batas suhu dan penyimpanan lain mengacu pada WHO Five Keys to Safer Food, tetapi belum dicocokkan lagi dengan naskah aslinya. Ahli gizi atau petugas keamanan pangan perlu memeriksanya.

Rendemen gabah ke beras 64,02 persen berasal dari SKGB BPS 2018 yang dibaca lewat sumber kedua karena halaman BPS tidak dapat dibuka. Angkanya dapat diubah di menu Komoditas Pangan.

Dari pembacaan kode, alamat `internal_api/pemerintah` pada OpenSID mungkin menampilkan NIK aparatur. Temuan ini belum dibuktikan pada aplikasi yang berjalan. Smart Village AI tidak menyimpan kolom itu. Periksa pada OpenSID milik desa sebelum membuka alamat tersebut ke internet.
