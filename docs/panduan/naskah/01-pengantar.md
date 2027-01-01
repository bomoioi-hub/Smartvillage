---
title: "Buku Panduan Smart Village AI"
subtitle: "Integrasi Data, Pelayanan Cerdas, Desa Berdaya. Versi 2.0.0-alpha.1"
lang: id
---

# Pendahuluan

Smart Village AI membantu pemerintah desa, BUMDes, Posyandu, sekolah, petani, dan pelaku UMKM bekerja pada data yang sama. Desa yang memakai OpenSID dapat meneruskan administrasi kependudukan dan suratnya di sana, lalu Smart Village AI membaca hasilnya. Desa lain dapat memakai modul kependudukan dan administrasi bawaan. Keduanya dilengkapi dengan pertanian, lumbung pangan, kasir BUMDes, tumbuh kembang anak, Makan Bergizi Gratis, UMKM, peta, pembangunan, pengaduan, sensor, dan analitik.

Buku ini ditulis untuk petugas yang memakai aplikasi sehari-hari dan untuk orang yang memasangnya. Pembaca cukup membuka bab peran masing-masing. Semua gambar diambil dari aplikasi yang berjalan dengan data demo. Nama orang, desa, dan angka di dalamnya rekaan. Tangkapan layar dibuat pada peramban berbahasa Inggris, sehingga isian tanggal tampak sebagai bulan/hari/tahun; pada Windows berbahasa Indonesia urutannya hari/bulan/tahun.

# Tujuan

Aplikasi dibuat supaya data desa dicatat sekali dan dipakai bersama. Hasil panen yang masuk lumbung langsung mengubah stok, penjualan kasir langsung menjadi jurnal, dan pengiriman makanan ke sekolah memiliki bukti terima. Tujuan kedua adalah memberi kepala desa dan pembina wilayah gambaran yang dapat ditelusuri sampai ke catatan asalnya.

Aplikasi tidak menggantikan keputusan petugas. Hasil ukur Posyandu merupakan penapisan awal dan harus ditinjau tenaga kesehatan. Prediksi AI merupakan perkiraan yang disertai rentang dan galatnya.

# Arsitektur

Aplikasi berjalan di satu komputer. Apache menjalankan aplikasi Laravel, MySQL 8 menyimpan data dalam `smart_village_master` dan `smart_village_operations`, sedangkan layanan Python kecil menghitung prediksi. Komputer lain di kantor cukup memakai peramban. OpenSID hanya dibaca dengan akun baca saja.

Setiap desa memiliki ruang data sendiri. Operator Desa A tidak dapat membuka data Desa B. Admin kecamatan, kabupaten, dan provinsi melihat data desa dalam wilayahnya, tetapi tidak melihat data kesehatan perorangan. Penjelasan teknisnya ada di berkas `ARCHITECTURE.md`.

# Kebutuhan perangkat keras

Untuk satu desa dengan beberapa petugas, komputer dengan prosesor empat inti, memori 8 GB, dan ruang kosong 20 GB pada SSD merupakan titik awal yang wajar. Bila OpenSID, dua server basis data, dan layanan AI berjalan bersama, memori 16 GB lebih aman. Angka ini perkiraan penyusun dari ukuran aplikasi, bukan hasil uji beban di kantor desa. Uji beban di laboratorium dijelaskan pada `docs/testing/TEST_RESULTS.md`.

Siapkan juga UPS karena mati listrik saat menulis data dapat merusak basis data, serta diska luar untuk menyimpan salinan cadangan. Pencetak struk 58 atau 80 mm dan pemindai barcode USB bersifat pilihan. Pemindai bekerja seperti papan ketik.

# Kebutuhan perangkat lunak

Aplikasi memerlukan Windows 10 atau 11 64-bit, XAMPP dengan PHP 8.3 atau lebih baru, MySQL 8.0.16 atau lebih baru dengan anjuran 8.4 LTS, dan Composer. Python 3.10 atau lebih baru diperlukan untuk prediksi AI. Peramban yang dianjurkan adalah Chrome, Edge, atau Firefox versi terbaru.

MariaDB bawaan XAMPP tidak dapat dipakai untuk Smart Village AI. OpenSID 2607.0.1 memerlukan PHP 8.2 ke bawah dan MariaDB, jadi keduanya dipasang berdampingan, bukan digabung.

# Pemasangan XAMPP

Unduh XAMPP dari apachefriends.org, pilih versi dengan PHP 8.3 atau 8.4, lalu pasang di `C:\xampp`. Buka XAMPP Control Panel dan tekan Start pada Apache. Alamat `http://localhost` harus menampilkan halaman XAMPP.

Buka `C:\xampp\apache\conf\httpd.conf` dan pastikan blok `htdocs` memuat `AllowOverride All`. Buka `C:\xampp\php\php.ini`, aktifkan `extension=zip`, `extension=gd`, dan `extension=intl`, lalu mulai ulang Apache. Pengaturan pertama melindungi berkas konfigurasi agar tidak dapat dibuka dari peramban.

# Pemasangan MySQL

Unduh MSI MySQL Community Server 8.4 LTS dari dev.mysql.com. Pada MySQL Configurator, isi porta 3307, buat kata sandi root yang kuat, dan pilih agar MySQL berjalan sebagai layanan Windows. Porta 3306 dibiarkan untuk MariaDB milik XAMPP dan OpenSID.

Akun root hanya dipakai saat pemasangan untuk membuat dua basis data dan akun aplikasi. Aplikasi menolak berjalan dengan akun root. Cara membuka MySQL 8 lewat phpMyAdmin dijelaskan pada `docs/installation/PHPMYADMIN.md`.

# Pemasangan aplikasi

Salin aplikasi ke `C:\xampp\htdocs\smart-village` sehingga `install.bat` berada langsung di folder tersebut. Klik dua kali `install.bat` dan jawab pertanyaannya, atau buka `http://localhost/smart-village` untuk memakai wizard. Sepuluh langkah wizard ditampilkan pada gambar berikut.

Langkah 1 memeriksa PHP, ekstensi, folder, dan perlindungan berkas .env. Langkah berikutnya belum terbuka sebelum semua syarat wajib terpenuhi.

![Wizard langkah 1](../../screenshots/wizard/01-persyaratan.png)

Langkah 2 meminta alamat MySQL 8 dan akun aplikasi. Buka bagian Buatkan basis data dan akunnya sekarang bila akun itu belum ada.

![Wizard langkah 2](../../screenshots/wizard/02-basis-data.png)

Langkah 3 menentukan nama, alamat aplikasi, dan lokasi program MySQL untuk cadangan.

![Wizard langkah 3](../../screenshots/wizard/03-aplikasi.png)

Langkah 4 mencatat provinsi sampai desa. Pakai kode desa dari Kementerian Dalam Negeri.

![Wizard langkah 4](../../screenshots/wizard/04-identitas-desa.png)

Langkah 5 menyambungkan OpenSID. Langkah ini boleh dilewati dan diatur kemudian.

![Wizard langkah 5](../../screenshots/wizard/05-opensid.png)

Langkah 6 membuat akun superadmin dengan kata sandi sedikitnya sepuluh karakter.

![Wizard langkah 6](../../screenshots/wizard/06-superadmin.png)

Langkah 7 memilih modul yang dipakai. Modul yang dimatikan dapat dinyalakan lagi kapan saja.

![Wizard langkah 7](../../screenshots/wizard/07-modul.png)

Langkah 8 menawarkan data demo. Pilih Tidak bila aplikasi langsung dipakai untuk desa sungguhan.

![Wizard langkah 8](../../screenshots/wizard/08-data-demo.png)

Langkah 9 menguji basis data, akun, enkripsi, dan cadangan. Catat kata sandi akun demo bila muncul.

![Wizard langkah 9](../../screenshots/wizard/09-pengujian.png)

Langkah 10 mengunci wizard supaya tidak dapat dijalankan orang lain.

![Wizard langkah 10](../../screenshots/wizard/10-selesai.png)

Setelah selesai, jalankan `start.bat` setiap kali komputer menyala. Skrip ini menjalankan penjadwal dan layanan AI. Pakai `check-system.bat` kapan saja untuk memeriksa keadaan sistem.

# Konfigurasi OpenSID

Buatlah akun baca saja di MariaDB milik OpenSID, lalu buka Sistem dan pilih Integrasi OpenSID. Isi host, porta, nama basis data, akun, dan kata sandi, kemudian tekan Simpan dan uji. Aplikasi menolak akun yang masih dapat mengubah data. Bila basis data OpenSID memuat beberapa desa, isi ID konfigurasi desa.

Tekan Sinkronkan sekarang untuk mengambil data. Riwayat di sebelah kanan menampilkan jumlah data baru, berubah, dan dihapus. Bila ada data yang berubah di kedua aplikasi, bagian Perbedaan data menampilkan keduanya. Pilih Pakai data OpenSID atau Pertahankan data Smart Village, lalu tekan Selesaikan. Perintah SQL untuk membuat akunnya dan daftar tabel yang dibaca ada di `docs/opensid/KONFIGURASI_OPENSID.md`.

# Konfigurasi basis data

Alamat dan akun MySQL tersimpan di `.env` pada baris yang diawali `DB_`. Setelah mengubahnya, muat ulang aplikasi. `MYSQL_BIN_PATH` harus menunjuk ke folder `bin` milik MySQL 8 supaya cadangan dapat dibuat.

Jangan mengubah `APP_KEY` setelah aplikasi terisi. Kunci itu dipakai untuk mengenkripsi NIK dan data anak. Bila hilang, data tersebut tidak dapat dipulihkan. Simpan salinan `.env` di tempat aman, terpisah dari cadangan.
