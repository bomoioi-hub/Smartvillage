# Cadangan dan pemulihan

Cadangan berupa ZIP terenkripsi AES-256 yang memuat kedua basis data dan berkas unggahan. Cadangan dibuat otomatis setiap pukul 01.30 selama penjadwal berjalan. Jumlah yang disimpan mengikuti `BACKUP_KEEP`, bawaannya 14.

Cadangan hanya berguna bila `.env` juga tersedia. `BACKUP_PASSWORD` membuka ZIP, sedangkan `APP_KEY` membaca NIK, nomor KK, dan data terenkripsi lain. Simpan salinan `.env` terpisah dari berkas cadangan, misalnya dalam amplop tertutup di brankas kantor.

## Membuat cadangan

Tekan Buat cadangan pada menu Sistem, Cadangan. Di Windows dapat juga dipakai `backup.bat`, sedangkan di Linux perintahnya `php artisan sv:backup`. Salin hasilnya dari `storage/app/backup` ke diska lain. Cadangan pada komputer yang sama tidak melindungi dari pencurian atau kerusakan diska.

## Menguji tanpa mengubah data aktif

Tekan Uji pulih. Aplikasi membuat basis data sementara, memulihkan isi cadangan ke sana, membandingkan jumlah baris setiap tabel, lalu menghapus basis data sementara itu. Jumlah pada tabel log dapat berbeda karena aplikasi tetap bekerja setelah cadangan dibuat. Akun basis data memerlukan hak membuat basis data. Bila hak itu tidak diberikan, aplikasi menolak dan menjelaskan sebabnya.

![Cadangan](../screenshots/38-cadangan-uji-pulih.png)

## Memulihkan data aktif

Pemulihan mengganti seluruh data dengan isi cadangan. Semua catatan setelah cadangan dibuat akan hilang. Umumkan penghentian layanan, buat cadangan keadaan terakhir, lalu jalankan `restore.bat` atau perintah berikut.

```bash
php artisan down
php artisan sv:pulihkan NAMA_BERKAS.zip
php artisan up
php artisan sv:cek
```

Perintah meminta Anda mengetik `PULIHKAN` sebelum bekerja. Sesudahnya, buka satu data penduduk yang Anda kenali dan pastikan NIK dapat dibaca petugas berwenang. Bila hanya beberapa baris yang terhapus, gunakan menu Data terhapus karena cara itu tidak mengganggu data lain.

## Pindah komputer

Pasang aplikasi dengan versi yang sama, salin `.env` lama, lalu pulihkan cadangan. Jangan membuat `APP_KEY` baru. Setelah data terbukti terbaca, barulah jalankan pembaruan versi.
