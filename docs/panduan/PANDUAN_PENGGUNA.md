<!-- Dibuat oleh scripts/pengembang/buat-panduan.sh. Sunting naskahnya di docs/panduan/naskah. -->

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

# Dasar pemakaian

Bagian ini berlaku untuk semua peran. Buka alamat aplikasi, tekan Masuk, lalu isi nama pengguna dan kata sandi. Akun baru diminta mengganti kata sandi saat pertama kali masuk. Setelah beberapa kali salah, akun terkunci sementara.

![Halaman masuk](../../screenshots/portal/09-masuk.png)

Menu di sebelah kiri hanya memuat bagian yang boleh dibuka peran Anda. Bagian atas memuat pemilih desa untuk admin wilayah, tautan portal, pengalih mode terang dan gelap, lonceng pemberitahuan, dan menu profil. Pada ponsel, menu kiri dibuka lewat tombol bergaris tiga.

Setiap halaman daftar bekerja dengan cara yang sama. Saring data lewat pilihan di atas tabel, ketik kata pada kotak Cari, dan tekan judul kolom untuk mengurutkan. Tekan nama yang bergaris bawah untuk membuka rinciannya. Tombol Tambah membuka formulir. Isian bertanda bintang wajib diisi. Tombol Ubah dan Hapus berada di halaman rincian, dan penghapusan selalu meminta persetujuan. Data yang dihapus hilang dari layar tetapi barisnya masih tersimpan di basis data. Belum ada tombol untuk mengembalikannya, jadi periksa sekali lagi sebelum menghapus.

![Contoh halaman daftar](../../screenshots/operator_desa/02-daftar-petani.png)

Tombol Laporan membuka halaman yang dapat disaring, dicetak, dan diunduh sebagai PDF, Excel, atau CSV. Peran yang tidak memiliki izin ekspor hanya melihat hasilnya.

# Panduan superadmin

Superadmin menyiapkan aplikasi untuk semua desa. Pekerjaan pertamanya adalah melengkapi wilayah, membuat akun, dan mengatur cadangan.

![Gambar 1. Dasbor superadmin dengan angka gabungan semua desa](../../screenshots/superadmin/01-dasbor.png)

![Gambar 2. Daftar pengguna](../../screenshots/superadmin/02-pengguna.png)

![Gambar 3. Peran dan jumlah izinnya](../../screenshots/superadmin/03-peran.png)

![Gambar 4. Matriks izin satu peran](../../screenshots/superadmin/04-izin-peran.png)

![Gambar 5. Pengaktifan modul](../../screenshots/superadmin/05-modul.png)

![Gambar 6. Pengaturan aplikasi](../../screenshots/superadmin/06-pengaturan.png)

![Gambar 7. Pencadangan dan pemulihan](../../screenshots/superadmin/07-cadangan.png)

![Gambar 8. Audit log](../../screenshots/superadmin/08-audit.png)

![Gambar 9. Wilayah administrasi](../../screenshots/superadmin/09-wilayah.png)

![Gambar 10. Token, webhook, dan pemakaian API](../../screenshots/superadmin/10-api.png)

![Gambar 11. Data terhapus yang dapat dipulihkan](../../screenshots/superadmin/11-sampah.png)

Untuk menambah desa, buka Wilayah, masuk ke provinsi, kabupaten, lalu kecamatan, kemudian isi kode dan nama desa. Setelah itu buka Identitas desa untuk melengkapi alamat, visi, logo, dan koordinat.

Untuk membuat akun, buka Pengguna, tekan Tambah, lalu pilih peran. Peran tingkat desa wajib memiliki desa, sedangkan peran tingkat wilayah wajib memiliki kecamatan, kabupaten, atau provinsi. Isian Batasi pada membatasi akun ke satu sekolah atau satu unit usaha. Berikan kata sandi awal secara langsung kepada pemiliknya.

Untuk membuat peran baru, buka Peran dan izin, isi nama dan tingkatnya, lalu tekan Buat peran. Tekan Atur izin dan centang tindakan yang diperbolehkan. Terdapat delapan tindakan, yaitu lihat, tambah, edit, hapus, verifikasi, setujui, laporan, dan ekspor. Berikan izin seperlunya, terutama untuk Posyandu dan Health.

Menu Modul mematikan modul untuk semua desa tanpa menghapus datanya. Menu Pengaturan mengubah nama, logo, warna, kontak, dan saluran pemberitahuan. Audit log mencatat siapa mengubah apa, termasuk siapa yang membuka data kesehatan.

# Panduan admin kabupaten

Admin kabupaten melihat gabungan desa dalam kabupatennya. Angka di dasbor merupakan jumlah semua desa sampai satu desa dipilih lewat pemilih di atas. Peran ini memantau dan membuat laporan, bukan mengisi data desa.

![Gambar 12. Dasbor kabupaten](../../screenshots/admin_kabupaten/01-dasbor.png)

![Gambar 13. Wilayah kabupaten](../../screenshots/admin_kabupaten/02-desa.png)

![Gambar 14. Laporan panen gabungan](../../screenshots/admin_kabupaten/03-panen.png)

Untuk membandingkan desa, buka Laporan, pilih jenis data, isi rentang tanggal, lalu tekan Terapkan. Kolom desa tampil otomatis pada laporan gabungan. Menu Pengguna dapat dipakai untuk membuat akun dalam wilayah kabupaten, dengan izin yang tidak melebihi izin admin tersebut.

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Peringatan Dini | - | Insiden; Aturan dan Ambang |
| Community Data Quality | - | Nilai Kualitas Data |
| Data Referensi | - | Komoditas Pangan |
| Village Legal Intelligence | Basis Data Regulasi (tambah, edit, hapus, verifikasi, setujui); Hubungan Antarregulasi (tambah, edit, hapus, verifikasi, setujui); Pemeriksaan Rancangan Peraturan (tambah, edit, hapus, verifikasi, setujui) | - |
| SDGs Desa | Versi Instrumen SDGs (verifikasi, setujui); Tujuan SDGs Desa (verifikasi, setujui); Indikator SDGs Desa (verifikasi, setujui); Target Desa (verifikasi, setujui) | Riwayat Penilaian SDGs |
| IDM dan Indeks Desa | Jenis Indeks (verifikasi, setujui); Versi Metodologi (verifikasi, setujui); Dimensi Indeks (verifikasi, setujui); Pertanyaan dan Indikator (verifikasi, setujui) | Riwayat Penilaian Indeks |
| Pemeringkatan Desa | Kawasan dan Kelompok Pembanding (verifikasi, setujui) | Hasil Pemeringkatan; Peringkat Desa |
| AI Village Advisor | - | Daftar Rekomendasi; Skenario Tersimpan |
| Smart Governance | - | Perangkat Desa; Statistik Penduduk; Arsip Layanan Surat; Permohonan Surat Online; Surat Masuk; Surat Keluar; Inventaris dan Aset Desa; Transparansi Anggaran; Agenda Desa; Berita dan Pengumuman; Galeri; Dokumen dan Regulasi |
| Smart Farming | - | Kelompok Tani; Petani; Lahan Pertanian; Musim Tanam; Realisasi Panen; Sarana Produksi dan Biaya; Pemantauan Hama; Catatan Cuaca |
| Ketahanan Pangan | - | Kebutuhan Pangan; Harga Pangan; Distribusi Pangan; Survei Konsumsi |
| Lumbung Pangan | - | Gudang; Pemasok dan Penerima; Batas Stok; Batch Stok; Kartu Stok |
| BUMDes | - | Profil BUMDes; Unit Usaha; Pengurus dan Karyawan; Kategori Produk; Produk; Supplier dan Pelanggan; Riwayat Pembelian; Kartu Persediaan; Bagan Akun; Jurnal Umum; Utang dan Piutang; Aset BUMDes; Pemeliharaan Aset; Pesanan Marketplace |
| Smart POS | - | Shift Kasir; Transaksi Penjualan |
| Smart Posyandu | - | Posyandu; Jadwal Posyandu |
| Smart Health | - | Fasilitas Kesehatan |
| Smart Education | - | Sekolah; Data Kelas (Agregat); Jadwal Distribusi MBG |
| Pendidikan dan Perpustakaan | - | Koleksi Buku; Kegiatan Literasi; Guru dan Tenaga Pendidik; Pendidikan Nonformal |
| Smart MBG | - | Dapur MBG / SPPG; Petugas Dapur; Pemasok Bahan; Menu; Komposisi Menu; Penerimaan Bahan; Aturan Keamanan Pangan; Produksi; Surat Jalan; Evaluasi Makanan |
| Smart UMKM | - | Pelaku UMKM; Produk UMKM; Promosi; Penjualan dan Pesanan |
| Smart GIS | - | Objek Peta |
| API Integration Hub | - | Rujukan Sumber Data; Penyedia Layanan; Endpoint; Pemetaan Kolom; Jadwal Sinkronisasi; Riwayat Sinkronisasi; Riwayat Impor; Konflik Data |
| Smart Infrastructure | - | Proyek Pembangunan; Progres dan Dokumentasi; Pengawasan dan Evaluasi |
| Smart Complaint | - | Kategori Pengaduan; Pengaduan |
| Partisipasi Warga | - | Survei; Pertanyaan Survei; Musyawarah Desa |
| Smart IoT | - | Perangkat; Batas Ambang; Data Sensor; Rekap Harian Sensor |
| AI Analytics | - | Riwayat Analisis |

Administrator provinsi memakai layar yang sama dengan cakupan seluruh kabupaten.

![Gambar 15. Dasbor provinsi](../../screenshots/admin_provinsi/01-dasbor.png)

![Gambar 16. Daftar laporan](../../screenshots/admin_provinsi/02-laporan.png)

![Gambar 17. Analitik dan neraca pangan antardesa](../../screenshots/admin_provinsi/03-neraca-pangan.png)

# Panduan admin kecamatan

Admin kecamatan membina desa di wilayahnya. Buka dasbor setiap pagi untuk melihat pengaduan yang belum selesai, stok lumbung, dan proyek yang terlambat. Pilih satu desa di bagian atas bila perlu melihat lebih rinci.

![Gambar 18. Dasbor kecamatan](../../screenshots/admin_kecamatan/01-dasbor.png)

![Gambar 19. Pemantauan pengaduan desa](../../screenshots/admin_kecamatan/02-pengaduan.png)

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Peringatan Dini | - | Insiden; Aturan dan Ambang |
| Community Data Quality | - | Nilai Kualitas Data |
| Data Referensi | - | Komoditas Pangan |
| Village Legal Intelligence | Pemeriksaan Rancangan Peraturan (tambah, edit, hapus, verifikasi, setujui) | Basis Data Regulasi; Hubungan Antarregulasi |
| SDGs Desa | Versi Instrumen SDGs (verifikasi, setujui); Tujuan SDGs Desa (verifikasi, setujui); Indikator SDGs Desa (verifikasi, setujui); Target Desa (verifikasi, setujui) | Riwayat Penilaian SDGs |
| IDM dan Indeks Desa | Jenis Indeks (verifikasi, setujui); Versi Metodologi (verifikasi, setujui); Dimensi Indeks (verifikasi, setujui); Pertanyaan dan Indikator (verifikasi, setujui) | Riwayat Penilaian Indeks |
| Pemeringkatan Desa | Kawasan dan Kelompok Pembanding (verifikasi, setujui) | Hasil Pemeringkatan; Peringkat Desa |
| AI Village Advisor | - | Daftar Rekomendasi; Skenario Tersimpan |
| Smart Governance | - | Perangkat Desa; Statistik Penduduk; Arsip Layanan Surat; Permohonan Surat Online; Surat Masuk; Surat Keluar; Inventaris dan Aset Desa; Transparansi Anggaran; Agenda Desa; Berita dan Pengumuman; Galeri; Dokumen dan Regulasi |
| Smart Farming | - | Kelompok Tani; Petani; Lahan Pertanian; Musim Tanam; Realisasi Panen; Sarana Produksi dan Biaya; Pemantauan Hama; Catatan Cuaca |
| Ketahanan Pangan | - | Kebutuhan Pangan; Harga Pangan; Distribusi Pangan; Survei Konsumsi |
| Lumbung Pangan | - | Gudang; Pemasok dan Penerima; Batas Stok; Batch Stok; Kartu Stok |
| BUMDes | - | Profil BUMDes; Unit Usaha; Pengurus dan Karyawan; Kategori Produk; Produk; Supplier dan Pelanggan; Riwayat Pembelian; Kartu Persediaan; Bagan Akun; Jurnal Umum; Utang dan Piutang; Aset BUMDes; Pemeliharaan Aset; Pesanan Marketplace |
| Smart POS | - | Shift Kasir; Transaksi Penjualan |
| Smart Posyandu | - | Posyandu; Jadwal Posyandu |
| Smart Health | - | Fasilitas Kesehatan |
| Smart Education | - | Sekolah; Data Kelas (Agregat); Jadwal Distribusi MBG |
| Pendidikan dan Perpustakaan | - | Koleksi Buku; Kegiatan Literasi; Guru dan Tenaga Pendidik; Pendidikan Nonformal |
| Smart MBG | - | Dapur MBG / SPPG; Petugas Dapur; Pemasok Bahan; Menu; Komposisi Menu; Penerimaan Bahan; Aturan Keamanan Pangan; Produksi; Surat Jalan; Evaluasi Makanan |
| Smart UMKM | - | Pelaku UMKM; Produk UMKM; Promosi; Penjualan dan Pesanan |
| Smart GIS | - | Objek Peta |
| API Integration Hub | - | Rujukan Sumber Data; Penyedia Layanan; Endpoint; Pemetaan Kolom; Jadwal Sinkronisasi; Riwayat Sinkronisasi; Riwayat Impor; Konflik Data |
| Smart Infrastructure | - | Proyek Pembangunan; Progres dan Dokumentasi; Pengawasan dan Evaluasi |
| Smart Complaint | - | Kategori Pengaduan; Pengaduan |
| Partisipasi Warga | - | Survei; Pertanyaan Survei; Musyawarah Desa |
| Smart IoT | - | Perangkat; Batas Ambang; Data Sensor; Rekap Harian Sensor |
| AI Analytics | - | Riwayat Analisis |

# Panduan kepala desa

Kepala desa memakai dasbor untuk mengetahui keadaan desa dan memberi persetujuan. Pemberitahuan di lonceng memuat hal yang menunggu keputusan, misalnya proyek yang melewati target atau pengaduan yang melewati tenggat.

![Gambar 20. Dasbor kepala desa](../../screenshots/kepala_desa/01-dasbor.png)

![Gambar 21. Proyek yang menunggu persetujuan](../../screenshots/kepala_desa/02-proyek.png)

![Gambar 22. Laporan keuangan BUMDes](../../screenshots/kepala_desa/03-keuangan-bumdes.png)

![Gambar 23. Pusat Komando desa](../../screenshots/kepala_desa/04-komando.png)

![Gambar 24. Surat yang menunggu persetujuan](../../screenshots/kepala_desa/05-surat.png)

Untuk menyetujui, buka data dari pemberitahuan, baca rinciannya, lalu ubah statusnya sesuai kewenangan. Surat yang diajukan lewat Smart Village AI disetujui pada menu Pelayanan Surat. Permohonan yang berasal dari OpenSID hanya ditampilkan, dan penandatanganannya tetap dilakukan di OpenSID. Laporan keuangan BUMDes dapat dibaca tanpa dapat diubah.

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Peringatan Dini | Insiden (verifikasi, setujui); Aturan dan Ambang (verifikasi, setujui) | - |
| Data Penduduk | Keluarga (verifikasi, setujui); Penduduk (verifikasi, setujui); Dokumen Penduduk (verifikasi, setujui) | - |
| Administrasi Desa | Jenis dan Templat Surat (verifikasi, setujui); Agenda Surat Masuk dan Keluar (verifikasi, setujui); Disposisi (verifikasi, setujui); Produk Hukum Desa (verifikasi, setujui); Notulen dan Berita Acara (verifikasi, setujui); Aparatur dan BPD (verifikasi, setujui); Riwayat Jabatan (verifikasi, setujui); Dusun, RW, dan RT (verifikasi, setujui); Inventaris dan Kekayaan Desa (verifikasi, setujui); Tanah Kas Desa dan Tanah di Desa (verifikasi, setujui); Buku Kas dan Bank Desa (verifikasi, setujui); Kader Pemberdayaan Masyarakat (verifikasi, setujui); Usulan Perubahan Penduduk (verifikasi, setujui) | Surat Layanan |
| Community Data Quality | - | Nilai Kualitas Data; Temuan Validasi; Dugaan Duplikat; Kasus Kualitas Data |
| Data Referensi | - | Komoditas Pangan |
| Village Legal Intelligence | Pemeriksaan Rancangan Peraturan (verifikasi, setujui) | Basis Data Regulasi; Hubungan Antarregulasi |
| SDGs Desa | - | Versi Instrumen SDGs; Tujuan SDGs Desa; Indikator SDGs Desa; Riwayat Penilaian SDGs; Target Desa |
| IDM dan Indeks Desa | - | Jenis Indeks; Versi Metodologi; Dimensi Indeks; Pertanyaan dan Indikator; Riwayat Penilaian Indeks |
| Pemeringkatan Desa | - | Kawasan dan Kelompok Pembanding; Hasil Pemeringkatan; Peringkat Desa |
| AI Village Advisor | - | Daftar Rekomendasi; Skenario Tersimpan |
| Smart Governance | Transparansi Anggaran (verifikasi, setujui); Agenda Desa (verifikasi, setujui); Berita dan Pengumuman (verifikasi, setujui); Galeri (verifikasi, setujui); Dokumen dan Regulasi (verifikasi, setujui) | Perangkat Desa; Statistik Penduduk; Arsip Layanan Surat; Permohonan Surat Online; Surat Masuk; Surat Keluar; Inventaris dan Aset Desa |
| Smart Farming | - | Kelompok Tani; Petani; Lahan Pertanian; Musim Tanam; Realisasi Panen; Sarana Produksi dan Biaya; Pemantauan Hama; Catatan Cuaca |
| Ketahanan Pangan | - | Kebutuhan Pangan; Harga Pangan; Distribusi Pangan; Survei Konsumsi |
| Lumbung Pangan | - | Gudang; Pemasok dan Penerima; Batas Stok; Batch Stok; Kartu Stok |
| BUMDes | Profil BUMDes (verifikasi, setujui); Unit Usaha (verifikasi, setujui); Pengurus dan Karyawan (verifikasi, setujui); Kategori Produk (verifikasi, setujui); Produk (verifikasi, setujui); Supplier dan Pelanggan (verifikasi, setujui); Bagan Akun (verifikasi, setujui); Aset BUMDes (verifikasi, setujui); Pemeliharaan Aset (verifikasi, setujui) | Riwayat Pembelian; Kartu Persediaan; Jurnal Umum; Utang dan Piutang; Pesanan Marketplace |
| Smart POS | - | Shift Kasir; Transaksi Penjualan |
| Smart Posyandu | - | Posyandu; Jadwal Posyandu |
| Smart Health | - | Fasilitas Kesehatan |
| Smart Education | - | Sekolah; Data Kelas (Agregat); Jadwal Distribusi MBG |
| Pendidikan dan Perpustakaan | Anggota Perpustakaan (verifikasi, setujui); Peminjaman Buku (verifikasi, setujui); Penanganan Anak Putus Sekolah (verifikasi, setujui); Beasiswa dan Bantuan Pendidikan (verifikasi, setujui) | Koleksi Buku; Kegiatan Literasi; Guru dan Tenaga Pendidik; Pendidikan Nonformal |
| Smart MBG | - | Dapur MBG / SPPG; Petugas Dapur; Pemasok Bahan; Menu; Komposisi Menu; Penerimaan Bahan; Aturan Keamanan Pangan; Produksi; Surat Jalan; Evaluasi Makanan |
| Smart UMKM | Pelaku UMKM (verifikasi, setujui); Produk UMKM (verifikasi, setujui); Promosi (verifikasi, setujui); Penjualan dan Pesanan (verifikasi, setujui) | - |
| Smart GIS | - | Objek Peta |
| API Integration Hub | - | Rujukan Sumber Data |
| Smart Infrastructure | Proyek Pembangunan (verifikasi, setujui); Progres dan Dokumentasi (verifikasi, setujui); Pengawasan dan Evaluasi (verifikasi, setujui) | - |
| Smart Complaint | Kategori Pengaduan (verifikasi, setujui); Pengaduan (verifikasi, setujui) | - |
| Partisipasi Warga | Usulan dan Aspirasi (verifikasi, setujui) | Survei; Pertanyaan Survei; Musyawarah Desa |
| Smart IoT | - | Perangkat; Batas Ambang; Data Sensor; Rekap Harian Sensor |
| AI Analytics | - | Riwayat Analisis |

# Panduan sekretaris desa

Sekretaris desa mengelola berita, agenda, galeri, dan dokumen publik, serta membantu tindak lanjut pengaduan. Berita berstatus draf belum tampil di portal. Ubah statusnya menjadi terbit setelah isinya diperiksa.

![Gambar 25. Dasbor sekretaris desa](../../screenshots/sekretaris_desa/01-dasbor.png)

![Gambar 26. Pengelolaan berita](../../screenshots/sekretaris_desa/02-berita.png)

![Gambar 27. Formulir agenda](../../screenshots/sekretaris_desa/03-tambah-agenda.png)

![Gambar 28. Buku administrasi desa](../../screenshots/sekretaris_desa/04-buku.png)

![Gambar 29. Hasil pemeriksaan rancangan peraturan](../../screenshots/sekretaris_desa/05-naskah.png)

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Peringatan Dini | Insiden (tambah, edit, hapus, verifikasi, setujui); Aturan dan Ambang (tambah, edit, hapus, verifikasi, setujui) | - |
| Data Penduduk | Keluarga (tambah, edit, hapus, verifikasi, setujui); Penduduk (tambah, edit, hapus, verifikasi, setujui); Dokumen Penduduk (tambah, edit, hapus, verifikasi, setujui) | - |
| Administrasi Desa | Jenis dan Templat Surat (tambah, edit, hapus, verifikasi); Agenda Surat Masuk dan Keluar (tambah, edit, hapus, verifikasi); Disposisi (tambah, edit, hapus, verifikasi); Produk Hukum Desa (tambah, edit, hapus, verifikasi); Notulen dan Berita Acara (tambah, edit, hapus, verifikasi); Aparatur dan BPD (tambah, edit, hapus, verifikasi); Riwayat Jabatan (tambah, edit, hapus, verifikasi); Dusun, RW, dan RT (tambah, edit, hapus, verifikasi); Inventaris dan Kekayaan Desa (tambah, edit, hapus, verifikasi); Tanah Kas Desa dan Tanah di Desa (tambah, edit, hapus, verifikasi); Buku Kas dan Bank Desa (tambah, edit, hapus, verifikasi); Kader Pemberdayaan Masyarakat (tambah, edit, hapus, verifikasi); Usulan Perubahan Penduduk (tambah, edit, hapus, verifikasi) | Surat Layanan |
| Community Data Quality | - | Nilai Kualitas Data; Temuan Validasi; Dugaan Duplikat; Kasus Kualitas Data |
| Data Referensi | - | Komoditas Pangan |
| Village Legal Intelligence | Pemeriksaan Rancangan Peraturan (tambah, edit, verifikasi) | Basis Data Regulasi; Hubungan Antarregulasi |
| SDGs Desa | Versi Instrumen SDGs (tambah, edit); Tujuan SDGs Desa (tambah, edit); Indikator SDGs Desa (tambah, edit); Target Desa (tambah, edit) | Riwayat Penilaian SDGs |
| IDM dan Indeks Desa | Jenis Indeks (tambah, edit); Versi Metodologi (tambah, edit); Dimensi Indeks (tambah, edit); Pertanyaan dan Indikator (tambah, edit) | Riwayat Penilaian Indeks |
| Pemeringkatan Desa | - | Kawasan dan Kelompok Pembanding; Hasil Pemeringkatan; Peringkat Desa |
| AI Village Advisor | - | Daftar Rekomendasi; Skenario Tersimpan |
| Smart Governance | Transparansi Anggaran (tambah, edit, hapus, verifikasi, setujui); Agenda Desa (tambah, edit, hapus, verifikasi, setujui); Berita dan Pengumuman (tambah, edit, hapus, verifikasi, setujui); Galeri (tambah, edit, hapus, verifikasi, setujui); Dokumen dan Regulasi (tambah, edit, hapus, verifikasi, setujui) | Perangkat Desa; Statistik Penduduk; Arsip Layanan Surat; Permohonan Surat Online; Surat Masuk; Surat Keluar; Inventaris dan Aset Desa |
| Smart Farming | - | Kelompok Tani; Petani; Lahan Pertanian; Musim Tanam; Realisasi Panen; Sarana Produksi dan Biaya; Pemantauan Hama; Catatan Cuaca |
| Ketahanan Pangan | - | Kebutuhan Pangan; Harga Pangan; Distribusi Pangan; Survei Konsumsi |
| Lumbung Pangan | - | Gudang; Pemasok dan Penerima; Batas Stok; Batch Stok; Kartu Stok |
| BUMDes | - | Profil BUMDes; Unit Usaha; Pengurus dan Karyawan; Kategori Produk; Produk; Supplier dan Pelanggan; Riwayat Pembelian; Kartu Persediaan; Bagan Akun; Jurnal Umum; Utang dan Piutang; Aset BUMDes; Pemeliharaan Aset; Pesanan Marketplace |
| Smart POS | - | Shift Kasir; Transaksi Penjualan |
| Smart Posyandu | - | Posyandu; Jadwal Posyandu |
| Smart Health | - | Fasilitas Kesehatan |
| Smart Education | - | Sekolah; Data Kelas (Agregat); Jadwal Distribusi MBG |
| Pendidikan dan Perpustakaan | Anggota Perpustakaan (tambah, edit, hapus, verifikasi, setujui); Peminjaman Buku (tambah, edit, hapus, verifikasi, setujui); Penanganan Anak Putus Sekolah (tambah, edit, hapus, verifikasi, setujui); Beasiswa dan Bantuan Pendidikan (tambah, edit, hapus, verifikasi, setujui) | Koleksi Buku; Kegiatan Literasi; Guru dan Tenaga Pendidik; Pendidikan Nonformal |
| Smart MBG | - | Dapur MBG / SPPG; Petugas Dapur; Pemasok Bahan; Menu; Komposisi Menu; Penerimaan Bahan; Aturan Keamanan Pangan; Produksi; Surat Jalan; Evaluasi Makanan |
| Smart UMKM | - | Pelaku UMKM; Produk UMKM; Promosi; Penjualan dan Pesanan |
| Smart GIS | Objek Peta (tambah, edit) | - |
| API Integration Hub | - | Rujukan Sumber Data |
| Smart Infrastructure | Proyek Pembangunan (tambah, edit); Progres dan Dokumentasi (tambah, edit); Pengawasan dan Evaluasi (tambah, edit) | - |
| Smart Complaint | Kategori Pengaduan (tambah, edit, hapus, verifikasi, setujui); Pengaduan (tambah, edit, hapus, verifikasi, setujui) | - |
| Partisipasi Warga | Usulan dan Aspirasi (tambah, edit, hapus, verifikasi, setujui) | Survei; Pertanyaan Survei; Musyawarah Desa |
| Smart IoT | - | Perangkat; Batas Ambang; Data Sensor; Rekap Harian Sensor |
| AI Analytics | - | Riwayat Analisis |

## Kaur pemerintahan

Kaur pemerintahan memantau data aparatur, statistik penduduk, dan arsip surat yang disalin dari OpenSID. Perbaikan dilakukan di OpenSID.

![Gambar 30. Dasbor kaur pemerintahan](../../screenshots/kaur_pemerintahan/01-dasbor.png)

![Gambar 31. Data aparatur](../../screenshots/kaur_pemerintahan/02-aparatur.png)

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Peringatan Dini | Insiden (tambah, edit, verifikasi) | Aturan dan Ambang |
| Data Penduduk | Keluarga (tambah, edit); Penduduk (tambah, edit); Dokumen Penduduk (tambah, edit) | - |
| Administrasi Desa | Jenis dan Templat Surat (tambah, edit); Agenda Surat Masuk dan Keluar (tambah, edit); Disposisi (tambah, edit); Produk Hukum Desa (tambah, edit); Notulen dan Berita Acara (tambah, edit); Aparatur dan BPD (tambah, edit); Riwayat Jabatan (tambah, edit); Dusun, RW, dan RT (tambah, edit); Inventaris dan Kekayaan Desa (tambah, edit); Tanah Kas Desa dan Tanah di Desa (tambah, edit); Buku Kas dan Bank Desa (tambah, edit); Kader Pemberdayaan Masyarakat (tambah, edit); Usulan Perubahan Penduduk (tambah, edit) | Surat Layanan |
| Community Data Quality | - | Nilai Kualitas Data; Temuan Validasi; Dugaan Duplikat; Kasus Kualitas Data |
| Village Legal Intelligence | Pemeriksaan Rancangan Peraturan (tambah, edit) | Basis Data Regulasi; Hubungan Antarregulasi |
| Smart Governance | Transparansi Anggaran (tambah, edit); Agenda Desa (tambah, edit); Berita dan Pengumuman (tambah, edit); Galeri (tambah, edit); Dokumen dan Regulasi (tambah, edit) | Perangkat Desa; Statistik Penduduk; Arsip Layanan Surat; Permohonan Surat Online; Surat Masuk; Surat Keluar; Inventaris dan Aset Desa |
| Smart Education | - | Sekolah; Data Kelas (Agregat); Jadwal Distribusi MBG |
| Smart GIS | Objek Peta (tambah, edit) | - |
| Smart Complaint | - | Kategori Pengaduan; Pengaduan |
| AI Analytics | - | Riwayat Analisis |

## Kaur keuangan

Kaur keuangan memeriksa anggaran dan realisasi yang tampil pada halaman transparansi. Bila desa sudah tersambung ke OpenSID, barisnya berasal dari sinkronisasi.

![Gambar 32. Dasbor kaur keuangan](../../screenshots/kaur_keuangan/01-dasbor.png)

![Gambar 33. Anggaran dan realisasi](../../screenshots/kaur_keuangan/02-anggaran.png)

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Administrasi Desa | Inventaris dan Kekayaan Desa (tambah, edit); Buku Kas dan Bank Desa (tambah, edit, hapus, verifikasi) | Agenda Surat Masuk dan Keluar |
| Smart Governance | Transparansi Anggaran (tambah, edit, hapus, verifikasi, setujui) | Perangkat Desa; Statistik Penduduk; Arsip Layanan Surat; Permohonan Surat Online; Surat Masuk; Surat Keluar; Inventaris dan Aset Desa; Agenda Desa; Berita dan Pengumuman; Galeri; Dokumen dan Regulasi |
| BUMDes | - | Profil BUMDes; Unit Usaha; Pengurus dan Karyawan; Kategori Produk; Produk; Supplier dan Pelanggan; Riwayat Pembelian; Kartu Persediaan; Bagan Akun; Jurnal Umum; Utang dan Piutang; Aset BUMDes; Pemeliharaan Aset; Pesanan Marketplace |
| Smart Infrastructure | - | Proyek Pembangunan; Progres dan Dokumentasi; Pengawasan dan Evaluasi |
| AI Analytics | - | Riwayat Analisis |

## Kaur perencanaan

Kaur perencanaan mencatat proyek pembangunan, progres fisik, dokumentasi foto, serta hasil pengawasan. Isi target selesai supaya aplikasi dapat memberi tahu bila proyek terlambat.

![Gambar 34. Dasbor kaur perencanaan](../../screenshots/kaur_perencanaan/01-dasbor.png)

![Gambar 35. Daftar proyek](../../screenshots/kaur_perencanaan/02-proyek.png)

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Administrasi Desa | Notulen dan Berita Acara (tambah, edit) | Agenda Surat Masuk dan Keluar; Produk Hukum Desa |
| Data Referensi | - | Komoditas Pangan |
| SDGs Desa | Versi Instrumen SDGs (tambah, edit); Tujuan SDGs Desa (tambah, edit); Indikator SDGs Desa (tambah, edit); Target Desa (tambah, edit) | Riwayat Penilaian SDGs |
| IDM dan Indeks Desa | Jenis Indeks (tambah, edit); Versi Metodologi (tambah, edit); Dimensi Indeks (tambah, edit); Pertanyaan dan Indikator (tambah, edit) | Riwayat Penilaian Indeks |
| Pemeringkatan Desa | - | Kawasan dan Kelompok Pembanding; Hasil Pemeringkatan; Peringkat Desa |
| AI Village Advisor | - | Daftar Rekomendasi; Skenario Tersimpan |
| Smart Governance | Agenda Desa (tambah, edit) | Perangkat Desa; Statistik Penduduk; Arsip Layanan Surat; Permohonan Surat Online; Surat Masuk; Surat Keluar; Inventaris dan Aset Desa; Transparansi Anggaran; Berita dan Pengumuman; Galeri; Dokumen dan Regulasi |
| Smart Farming | - | Kelompok Tani; Petani; Lahan Pertanian; Musim Tanam; Realisasi Panen; Sarana Produksi dan Biaya; Pemantauan Hama; Catatan Cuaca |
| Smart GIS | Objek Peta (tambah, edit) | - |
| Smart Infrastructure | Proyek Pembangunan (tambah, edit, hapus, verifikasi, setujui); Progres dan Dokumentasi (tambah, edit, hapus, verifikasi, setujui); Pengawasan dan Evaluasi (tambah, edit, hapus, verifikasi, setujui) | - |
| AI Analytics | - | Riwayat Analisis |

## Kasi pelayanan

Kasi pelayanan menindaklanjuti pengaduan. Buka pengaduan, pilih status berikutnya dan penanggung jawab, tulis catatan, lalu tekan Simpan status. Centang Tampilkan catatan ini kepada pelapor hanya bila catatannya layak dibaca warga.

![Gambar 36. Dasbor kasi pelayanan](../../screenshots/kasi_pelayanan/01-dasbor.png)

![Gambar 37. Tindak lanjut pengaduan](../../screenshots/kasi_pelayanan/02-pengaduan.png)

![Gambar 38. Pelayanan surat](../../screenshots/kasi_pelayanan/03-surat.png)

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Data Penduduk | - | Penduduk |
| Administrasi Desa | Jenis dan Templat Surat (tambah, edit); Agenda Surat Masuk dan Keluar (tambah, edit) | Surat Layanan; Aparatur dan BPD |
| Smart Governance | Agenda Desa (tambah, edit); Berita dan Pengumuman (tambah, edit); Galeri (tambah, edit); Dokumen dan Regulasi (tambah, edit) | Perangkat Desa; Statistik Penduduk; Arsip Layanan Surat; Permohonan Surat Online; Surat Masuk; Surat Keluar; Inventaris dan Aset Desa; Transparansi Anggaran |
| Smart Education | - | Sekolah; Data Kelas (Agregat); Jadwal Distribusi MBG |
| Smart Complaint | Kategori Pengaduan (tambah, edit, hapus, verifikasi, setujui); Pengaduan (tambah, edit, hapus, verifikasi, setujui) | - |
| AI Analytics | - | Riwayat Analisis |

# Panduan operator desa

Operator desa merupakan pengguna paling sering. Peran ini mengisi data pertanian, UMKM, pendidikan, peta, dan pembangunan, membuat akun petugas desa, serta menjalankan sinkronisasi OpenSID.

![Gambar 39. Dasbor operator desa](../../screenshots/operator_desa/01-dasbor.png)

![Gambar 40. Contoh halaman daftar](../../screenshots/operator_desa/02-daftar-petani.png)

![Gambar 41. Contoh formulir dengan peta](../../screenshots/operator_desa/03-tambah-lahan.png)

![Gambar 42. Peta digital desa](../../screenshots/operator_desa/04-peta.png)

![Gambar 43. Integrasi OpenSID](../../screenshots/operator_desa/05-opensid.png)

![Gambar 44. Pemantauan sensor](../../screenshots/operator_desa/06-iot.png)

![Gambar 45. Laporan dengan saringan tanggal](../../screenshots/operator_desa/07-laporan.png)

![Gambar 46. Asisten AI](../../screenshots/operator_desa/08-asisten.png)

![Gambar 47. Notifikasi](../../screenshots/operator_desa/09-notifikasi.png)

Urutan pengisian yang disarankan untuk desa baru adalah identitas desa, akun petugas, sambungan OpenSID, kelompok tani dan petani, lahan, UMKM, sekolah, lalu batas dusun pada peta. Lahan memerlukan petani, dan tanam memerlukan lahan, jadi urutan itu menghindari formulir yang pilihannya masih kosong.

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Peringatan Dini | Insiden (tambah, edit, hapus, verifikasi, setujui); Aturan dan Ambang (tambah, edit, hapus, verifikasi, setujui) | - |
| Data Penduduk | Keluarga (tambah, edit, hapus, verifikasi, setujui); Penduduk (tambah, edit, hapus, verifikasi, setujui); Dokumen Penduduk (tambah, edit, hapus, verifikasi, setujui) | - |
| Administrasi Desa | Jenis dan Templat Surat (tambah, edit, hapus, verifikasi); Agenda Surat Masuk dan Keluar (tambah, edit, hapus, verifikasi); Disposisi (tambah, edit, hapus, verifikasi); Produk Hukum Desa (tambah, edit, hapus, verifikasi); Notulen dan Berita Acara (tambah, edit, hapus, verifikasi); Aparatur dan BPD (tambah, edit, hapus, verifikasi); Riwayat Jabatan (tambah, edit, hapus, verifikasi); Dusun, RW, dan RT (tambah, edit, hapus, verifikasi); Inventaris dan Kekayaan Desa (tambah, edit, hapus, verifikasi); Tanah Kas Desa dan Tanah di Desa (tambah, edit, hapus, verifikasi); Buku Kas dan Bank Desa (tambah, edit, hapus, verifikasi); Kader Pemberdayaan Masyarakat (tambah, edit, hapus, verifikasi); Usulan Perubahan Penduduk (tambah, edit, hapus, verifikasi) | Surat Layanan |
| Community Data Quality | - | Nilai Kualitas Data; Temuan Validasi; Dugaan Duplikat; Kasus Kualitas Data |
| Data Referensi | - | Komoditas Pangan |
| Village Legal Intelligence | Pemeriksaan Rancangan Peraturan (tambah, edit) | Basis Data Regulasi; Hubungan Antarregulasi |
| SDGs Desa | Versi Instrumen SDGs (tambah, edit); Tujuan SDGs Desa (tambah, edit); Indikator SDGs Desa (tambah, edit); Target Desa (tambah, edit) | Riwayat Penilaian SDGs |
| IDM dan Indeks Desa | Jenis Indeks (tambah, edit); Versi Metodologi (tambah, edit); Dimensi Indeks (tambah, edit); Pertanyaan dan Indikator (tambah, edit) | Riwayat Penilaian Indeks |
| Pemeringkatan Desa | - | Kawasan dan Kelompok Pembanding; Hasil Pemeringkatan; Peringkat Desa |
| AI Village Advisor | - | Daftar Rekomendasi; Skenario Tersimpan |
| Smart Governance | Transparansi Anggaran (tambah, edit, hapus, verifikasi, setujui); Agenda Desa (tambah, edit, hapus, verifikasi, setujui); Berita dan Pengumuman (tambah, edit, hapus, verifikasi, setujui); Galeri (tambah, edit, hapus, verifikasi, setujui); Dokumen dan Regulasi (tambah, edit, hapus, verifikasi, setujui) | Perangkat Desa; Statistik Penduduk; Arsip Layanan Surat; Permohonan Surat Online; Surat Masuk; Surat Keluar; Inventaris dan Aset Desa |
| Smart Farming | Kelompok Tani (tambah, edit, hapus, verifikasi, setujui); Petani (tambah, edit, hapus, verifikasi, setujui); Lahan Pertanian (tambah, edit, hapus, verifikasi, setujui); Musim Tanam (tambah, edit, hapus, verifikasi, setujui); Realisasi Panen (tambah, edit, hapus, verifikasi, setujui); Sarana Produksi dan Biaya (tambah, edit, hapus, verifikasi, setujui); Pemantauan Hama (tambah, edit, hapus, verifikasi, setujui); Catatan Cuaca (tambah, edit, hapus, verifikasi, setujui) | - |
| Ketahanan Pangan | Kebutuhan Pangan (tambah, edit, hapus, verifikasi, setujui); Harga Pangan (tambah, edit, hapus, verifikasi, setujui); Distribusi Pangan (tambah, edit, hapus, verifikasi, setujui); Survei Konsumsi (tambah, edit, hapus, verifikasi, setujui) | - |
| Lumbung Pangan | Gudang (tambah, edit); Pemasok dan Penerima (tambah, edit); Batas Stok (tambah, edit) | Batch Stok; Kartu Stok |
| BUMDes | - | Profil BUMDes; Unit Usaha; Pengurus dan Karyawan; Kategori Produk; Produk; Supplier dan Pelanggan; Riwayat Pembelian; Kartu Persediaan; Bagan Akun; Jurnal Umum; Utang dan Piutang; Aset BUMDes; Pemeliharaan Aset; Pesanan Marketplace |
| Smart POS | - | Shift Kasir; Transaksi Penjualan |
| Smart Posyandu | Posyandu (tambah, edit); Kader (tambah, edit); Jadwal Posyandu (tambah, edit) | - |
| Smart Health | Fasilitas Kesehatan (tambah, edit) | - |
| Smart Education | Sekolah (tambah, edit, hapus, verifikasi, setujui); Data Kelas (Agregat) (tambah, edit, hapus, verifikasi, setujui); Jadwal Distribusi MBG (tambah, edit, hapus, verifikasi, setujui) | - |
| Pendidikan dan Perpustakaan | Anggota Perpustakaan (tambah, edit, hapus, verifikasi, setujui); Peminjaman Buku (tambah, edit, hapus, verifikasi, setujui); Penanganan Anak Putus Sekolah (tambah, edit, hapus, verifikasi, setujui); Beasiswa dan Bantuan Pendidikan (tambah, edit, hapus, verifikasi, setujui) | Koleksi Buku; Kegiatan Literasi; Guru dan Tenaga Pendidik; Pendidikan Nonformal |
| Smart MBG | - | Dapur MBG / SPPG; Petugas Dapur; Pemasok Bahan; Menu; Komposisi Menu; Penerimaan Bahan; Aturan Keamanan Pangan; Produksi; Surat Jalan; Evaluasi Makanan |
| Smart UMKM | Pelaku UMKM (tambah, edit, hapus, verifikasi, setujui); Produk UMKM (tambah, edit, hapus, verifikasi, setujui); Promosi (tambah, edit, hapus, verifikasi, setujui); Penjualan dan Pesanan (tambah, edit, hapus, verifikasi, setujui) | - |
| Smart GIS | Objek Peta (tambah, edit, hapus, verifikasi, setujui) | - |
| API Integration Hub | - | Rujukan Sumber Data |
| Smart Infrastructure | Proyek Pembangunan (tambah, edit, hapus, verifikasi, setujui); Progres dan Dokumentasi (tambah, edit, hapus, verifikasi, setujui); Pengawasan dan Evaluasi (tambah, edit, hapus, verifikasi, setujui) | - |
| Smart Complaint | Kategori Pengaduan (tambah, edit, hapus, verifikasi, setujui); Pengaduan (tambah, edit, hapus, verifikasi, setujui) | - |
| Partisipasi Warga | Usulan dan Aspirasi (tambah, edit, hapus, verifikasi, setujui) | Survei; Pertanyaan Survei; Musyawarah Desa |
| Smart IoT | Perangkat (tambah, edit, hapus, verifikasi, setujui); Batas Ambang (tambah, edit, hapus, verifikasi, setujui) | Data Sensor; Rekap Harian Sensor |
| AI Analytics | - | Riwayat Analisis |

### Isian menu tata kelola

Bagian ini menjelaskan isian setiap menu pada Smart Governance, Smart Infrastructure, dan Smart Complaint.

#### Perangkat Desa

Buka menu Perangkat Desa untuk melihat data yang disalin dari OpenSID. Data ini tidak ditambah atau diubah di sini. Perbaiki di OpenSID, lalu jalankan sinkronisasi.

#### Statistik Penduduk

Buka menu Statistik Penduduk untuk melihat data yang disalin dari OpenSID. Data ini tidak ditambah atau diubah di sini. Perbaiki di OpenSID, lalu jalankan sinkronisasi.

#### Arsip Layanan Surat

Buka menu Arsip Layanan Surat untuk melihat data yang disalin dari OpenSID. Data ini tidak ditambah atau diubah di sini. Perbaiki di OpenSID, lalu jalankan sinkronisasi.

#### Permohonan Surat Online

Buka menu Permohonan Surat Online untuk melihat data yang disalin dari OpenSID. Data ini tidak ditambah atau diubah di sini. Perbaiki di OpenSID, lalu jalankan sinkronisasi.

#### Surat Masuk

Buka menu Surat Masuk untuk melihat data yang disalin dari OpenSID. Data ini tidak ditambah atau diubah di sini. Perbaiki di OpenSID, lalu jalankan sinkronisasi.

#### Surat Keluar

Buka menu Surat Keluar untuk melihat data yang disalin dari OpenSID. Data ini tidak ditambah atau diubah di sini. Perbaiki di OpenSID, lalu jalankan sinkronisasi.

#### Inventaris dan Aset Desa

Buka menu Inventaris dan Aset Desa untuk melihat data yang disalin dari OpenSID. Data ini tidak ditambah atau diubah di sini. Perbaiki di OpenSID, lalu jalankan sinkronisasi.

#### Transparansi Anggaran

Buka menu Transparansi Anggaran, tekan Tambah, lalu isi Tahun, Jenis, Uraian, Anggaran, dan Realisasi. Isian Kode rekening boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Agenda Desa

Buka menu Agenda Desa, tekan Tambah, lalu isi Judul dan Mulai. Isian Selesai, Lokasi, Penyelenggara, Keterangan, dan Tampil di portal boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Berita dan Pengumuman

Buka menu Berita dan Pengumuman, tekan Tambah, lalu isi Jenis, Judul, Isi, Tanggal terbit, dan Status. Isian Kategori, Ringkasan, Gambar, Penulis, dan Berita utama boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

**Ringkasan.** Satu kalimat untuk halaman depan. Bila kosong, awal isi berita dipakai. **Status.** Berita dan pengumuman yang terbit tampil di portal desa dan Portal Berita Desa. **Berita utama.** Didahulukan di halaman depan Portal Berita Desa.

#### Galeri

Buka menu Galeri, tekan Tambah, lalu isi Judul dan Foto. Isian Keterangan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Dokumen dan Regulasi

Buka menu Dokumen dan Regulasi, tekan Tambah, lalu isi Jenis, Judul, Isi teks, dan Akses. Isian Nomor, Tahun, dan Berkas boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

**Isi teks.** |Teks ini dipakai oleh pencarian dokumen dan chatbot.

#### Proyek Pembangunan

Buka menu Proyek Pembangunan, tekan Tambah, lalu isi Nama kegiatan, Tahun anggaran, Jenis, Sumber dana, Anggaran, dan Status. Isian Pelaksana, Lokasi, Mulai, Target selesai, Tanggal selesai, Manfaat, Lintang, dan Bujur boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Progres dan Dokumentasi

Buka menu Progres dan Dokumentasi, tekan Tambah, lalu isi Proyek, Tanggal, Tahap dokumentasi, Progres fisik kumulatif (%), dan Realisasi dana kumulatif. Isian Foto dan Catatan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Pengawasan dan Evaluasi

Buka menu Pengawasan dan Evaluasi, tekan Tambah, lalu isi Proyek, Tanggal, Pengawas, Temuan, dan Status. Isian Rekomendasi boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Kategori Pengaduan

Buka menu Kategori Pengaduan, tekan Tambah, lalu isi Nama kategori dan Target penyelesaian (hari). Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Pengaduan

Buka menu Pengaduan, tekan Tambah, lalu isi Kategori, Judul, dan Uraian. Isian Nama pelapor, Kontak pelapor, Foto, Video, Lokasi kejadian, Lintang, dan Bujur boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

# Panduan pengelola BUMDes

Pengelola BUMDes menyiapkan profil, unit usaha, produk, dan pemasok, lalu mengawasi stok serta laporan. Setiap penjualan, pembelian, dan retur membentuk jurnal secara otomatis.

![Gambar 48. Dasbor pengelola BUMDes](../../screenshots/pengelola_bumdes/01-dasbor.png)

![Gambar 49. Pembelian persediaan](../../screenshots/pengelola_bumdes/02-pembelian.png)

![Gambar 50. Produk dan stok](../../screenshots/pengelola_bumdes/03-produk.png)

![Gambar 51. Unit usaha BUMDes](../../screenshots/pengelola_bumdes/04-unit-usaha.png)

Untuk mencatat pembelian, buka Pembelian Barang, pilih unit usaha, tanggal, dan cara bayar, lalu pilih barang beserta jumlah dan harga belinya. Pembelian dengan utang memerlukan pemasok dan jatuh tempo. Setelah Simpan pembelian ditekan, stok bertambah, harga beli rata-rata dihitung ulang, dan jurnal terbentuk. Pembelian tidak dapat diubah. Bila keliru, buat koreksi lewat retur atau opname.

Pesanan dari pasar desa muncul di Pesanan Marketplace. Hubungi pembeli untuk memastikan pembayaran, lalu ubah status pesanan. Stok kembali bila pesanan dibatalkan, dan jurnal penjualan terbentuk ketika pesanan selesai.

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Data Referensi | - | Komoditas Pangan |
| Lumbung Pangan | - | Gudang; Pemasok dan Penerima; Batas Stok; Batch Stok; Kartu Stok |
| BUMDes | Profil BUMDes (tambah, edit, hapus, verifikasi, setujui); Unit Usaha (tambah, edit, hapus, verifikasi, setujui); Pengurus dan Karyawan (tambah, edit, hapus, verifikasi, setujui); Kategori Produk (tambah, edit, hapus, verifikasi, setujui); Produk (tambah, edit, hapus, verifikasi, setujui); Supplier dan Pelanggan (tambah, edit, hapus, verifikasi, setujui); Bagan Akun (tambah, edit, hapus, verifikasi, setujui); Aset BUMDes (tambah, edit, hapus, verifikasi, setujui); Pemeliharaan Aset (tambah, edit, hapus, verifikasi, setujui) | Riwayat Pembelian; Kartu Persediaan; Jurnal Umum; Utang dan Piutang; Pesanan Marketplace |
| Smart POS | - | Shift Kasir; Transaksi Penjualan |
| Smart UMKM | - | Pelaku UMKM; Produk UMKM; Promosi; Penjualan dan Pesanan |
| AI Analytics | - | Riwayat Analisis |

## Bendahara BUMDes

Bendahara mencatat kas yang tidak berasal dari kasir. Buka Kas dan Jurnal, pilih jenis transaksi seperti Bayar gaji atau Setor kas ke bank, isi jumlah dan keterangan, lalu tekan Simpan jurnal. Pilihan Isi akun sendiri dipakai bila jenisnya tidak tersedia. Utang dan piutang dilunasi pada panel di sebelah kanan. Tekan Hitung penyusutan sekali setiap bulan untuk aset tetap.

![Gambar 52. Dasbor bendahara](../../screenshots/bendahara_bumdes/01-dasbor.png)

![Gambar 53. Laba rugi, neraca, dan arus kas](../../screenshots/bendahara_bumdes/02-keuangan.png)

![Gambar 54. Kas masuk, kas keluar, dan pelunasan](../../screenshots/bendahara_bumdes/03-kas.png)

Laporan Keuangan menampilkan laba rugi, neraca, dan arus kas untuk rentang tanggal yang dipilih. Jumlah aset harus sama dengan jumlah kewajiban dan modal.

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| BUMDes | Profil BUMDes (tambah, edit); Unit Usaha (tambah, edit); Pengurus dan Karyawan (tambah, edit); Kategori Produk (tambah, edit); Produk (tambah, edit); Supplier dan Pelanggan (tambah, edit); Bagan Akun (tambah, edit); Aset BUMDes (tambah, edit); Pemeliharaan Aset (tambah, edit) | Riwayat Pembelian; Kartu Persediaan; Jurnal Umum; Utang dan Piutang; Pesanan Marketplace |
| Smart POS | - | Shift Kasir; Transaksi Penjualan |
| AI Analytics | - | Riwayat Analisis |

### Isian menu BUMDes

#### Profil BUMDes

Buka menu Profil BUMDes, tekan Tambah, lalu isi Nama BUMDes dan Porsi hasil usaha untuk PADes (%). Isian Nomor badan hukum, Nomor Perdes pendirian, Tanggal berdiri, Modal awal, Telepon, Alamat, Lintang, dan Bujur boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

**Porsi hasil usaha untuk PADes (%).** Ikuti anggaran dasar BUMDes.

#### Unit Usaha

Buka menu Unit Usaha, tekan Tambah, lalu isi BUMDes, Nama unit, dan Jenis. Isian Penanggung jawab dan Aktif boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Pengurus dan Karyawan

Buka menu Pengurus dan Karyawan, tekan Tambah, lalu isi BUMDes, Nama, Jabatan, dan Jenis. Isian Mulai menjabat dan Telepon boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Kategori Produk

Buka menu Kategori Produk, tekan Tambah, lalu isi Nama kategori. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Produk

Buka menu Produk, tekan Tambah, lalu isi Unit usaha, Barcode, Nama produk, Satuan, Harga jual, dan Stok minimum. Isian Kategori, Foto, Deskripsi, dan Tampil di marketplace boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Supplier dan Pelanggan

Buka menu Supplier dan Pelanggan, tekan Tambah, lalu isi Nama dan Jenis. Isian Telepon dan Alamat boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Riwayat Pembelian

Halaman ini terisi otomatis dari transaksi, jadi tidak memiliki tombol Tambah. Pakai saringan di bagian atas untuk mencari, lalu tekan barisnya untuk membuka rincian.

#### Kartu Persediaan

Halaman ini terisi otomatis dari transaksi, jadi tidak memiliki tombol Tambah. Pakai saringan di bagian atas untuk mencari, lalu tekan barisnya untuk membuka rincian.

#### Bagan Akun

Buka menu Bagan Akun, tekan Tambah, lalu isi Kode, Nama akun, Jenis, dan Kelompok arus kas. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Jurnal Umum

Halaman ini terisi otomatis dari transaksi, jadi tidak memiliki tombol Tambah. Pakai saringan di bagian atas untuk mencari, lalu tekan barisnya untuk membuka rincian.

#### Utang dan Piutang

Halaman ini terisi otomatis dari transaksi, jadi tidak memiliki tombol Tambah. Pakai saringan di bagian atas untuk mencari, lalu tekan barisnya untuk membuka rincian.

#### Aset BUMDes

Buka menu Aset BUMDes, tekan Tambah, lalu isi Unit usaha, Nama aset, Jenis, Tanggal perolehan, Nilai perolehan, Nilai residu, Umur manfaat (bulan), dan Kondisi. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Pemeliharaan Aset

Buka menu Pemeliharaan Aset, tekan Tambah, lalu isi Aset, Tanggal, Uraian, dan Biaya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Pesanan Marketplace

Halaman ini terisi otomatis dari transaksi, jadi tidak memiliki tombol Tambah. Pakai saringan di bagian atas untuk mencari, lalu tekan barisnya untuk membuka rincian.

# Panduan kasir

Kasir bekerja dalam shift. Pada awal shift, buka Layar Kasir, pilih unit usaha, isi uang awal di laci, lalu tekan Buka shift.

![Gambar 55. Dasbor kasir](../../screenshots/kasir_bumdes/01-dasbor.png)

![Gambar 56. Keranjang belanja pada layar kasir](../../screenshots/kasir_bumdes/02-kasir.png)

![Gambar 57. Laporan penjualan](../../screenshots/kasir_bumdes/03-laporan.png)

![Gambar 58. Struk penjualan](../../screenshots/kasir_bumdes/04-struk.png)

Pindai barcode atau ketik nama barang, lalu tekan barangnya untuk memasukkan ke keranjang. Ubah jumlah pada kolom angka. Pilih cara bayar, isi uang diterima, periksa kembaliannya, dan tekan Selesaikan transaksi. Struk terbuka dan siap dicetak. Pembayaran transfer, QRIS, dan dompet digital dicatat manual, jadi pastikan uangnya sudah masuk sebelum menyerahkan barang. Aplikasi tidak terhubung ke bank.

Penjualan yang salah tidak dihapus. Buka Transaksi Penjualan, pilih transaksinya, lalu tekan Batal atau retur. Tindakan itu memerlukan nama pengguna dan kata sandi atasan yang berwenang.

Pada akhir shift, tekan Tutup shift, hitung uang fisik di laci, lalu isi jumlahnya. Aplikasi menampilkan selisih antara catatan dan uang fisik. Jumlah menurut sistem sengaja tidak ditampilkan sebelum uang dihitung.

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| BUMDes | Supplier dan Pelanggan (tambah, edit) | Unit Usaha; Produk; Pesanan Marketplace |
| Smart POS | - | Shift Kasir; Transaksi Penjualan |

#### Shift Kasir

Halaman ini terisi otomatis dari transaksi, jadi tidak memiliki tombol Tambah. Pakai saringan di bagian atas untuk mencari, lalu tekan barisnya untuk membuka rincian.

#### Transaksi Penjualan

Halaman ini terisi otomatis dari transaksi, jadi tidak memiliki tombol Tambah. Pakai saringan di bagian atas untuk mencari, lalu tekan barisnya untuk membuka rincian.

# Panduan petugas pertanian

Petugas pertanian mencatat petani, lahan, musim tanam, sarana produksi, hama, dan panen.

![Gambar 59. Dasbor petugas pertanian](../../screenshots/petugas_pertanian/01-dasbor.png)

![Gambar 60. Musim tanam](../../screenshots/petugas_pertanian/02-tanam.png)

![Gambar 61. Rincian tanam](../../screenshots/petugas_pertanian/03-rincian-tanam.png)

Untuk musim baru, buka Musim Tanam dan tekan Tambah. Pilih lahan dan komoditas, isi tanggal tanam, perkiraan panen, luas tanam, serta perkiraan produksi. Aplikasi memberi tahu tujuh hari sebelum perkiraan panen. Ketika panen, buka Realisasi Panen, pilih musim tanamnya, lalu isi jumlah dan mutu. Halaman rincian tanam membandingkan biaya dengan pendapatan.

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Peringatan Dini | Insiden (tambah, edit, verifikasi) | - |
| Data Referensi | - | Komoditas Pangan |
| Smart Farming | Kelompok Tani (tambah, edit, hapus, verifikasi, setujui); Petani (tambah, edit, hapus, verifikasi, setujui); Lahan Pertanian (tambah, edit, hapus, verifikasi, setujui); Musim Tanam (tambah, edit, hapus, verifikasi, setujui); Realisasi Panen (tambah, edit, hapus, verifikasi, setujui); Sarana Produksi dan Biaya (tambah, edit, hapus, verifikasi, setujui); Pemantauan Hama (tambah, edit, hapus, verifikasi, setujui); Catatan Cuaca (tambah, edit, hapus, verifikasi, setujui) | - |
| Ketahanan Pangan | Kebutuhan Pangan (tambah, edit); Harga Pangan (tambah, edit); Distribusi Pangan (tambah, edit); Survei Konsumsi (tambah, edit) | - |
| Lumbung Pangan | - | Gudang; Pemasok dan Penerima; Batas Stok; Batch Stok; Kartu Stok |
| Smart GIS | Objek Peta (tambah, edit) | - |
| Smart IoT | - | Perangkat; Batas Ambang; Data Sensor; Rekap Harian Sensor |
| AI Analytics | - | Riwayat Analisis |

## Ketua kelompok tani

Ketua kelompok tani dapat mengisi data anggotanya, membaca harga pangan, dan menyampaikan pengaduan.

![Gambar 62. Dasbor ketua kelompok tani](../../screenshots/ketua_kelompok_tani/01-dasbor.png)

![Gambar 63. Catatan panen](../../screenshots/ketua_kelompok_tani/02-panen.png)

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Data Referensi | - | Komoditas Pangan |
| Smart Farming | Kelompok Tani (tambah, edit); Petani (tambah, edit); Lahan Pertanian (tambah, edit); Musim Tanam (tambah, edit); Realisasi Panen (tambah, edit); Sarana Produksi dan Biaya (tambah, edit); Pemantauan Hama (tambah, edit); Catatan Cuaca (tambah, edit) | - |
| Ketahanan Pangan | - | Harga Pangan |
| Lumbung Pangan | - | Batch Stok |
| Smart GIS | - | Objek Peta |
| Smart Complaint | Pengaduan (tambah) | Kategori Pengaduan |

### Isian menu pertanian dan ketahanan pangan

#### Kelompok Tani

Buka menu Kelompok Tani, tekan Tambah, lalu isi Nama kelompok. Isian Ketua, Tahun berdiri, Kelas kelompok, dan Alamat boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Petani

Buka menu Petani, tekan Tambah, lalu isi Nama petani dan Jenis kelamin. Isian Kelompok tani, NIK, Telepon, dan Alamat boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

**NIK.** Disimpan terenkripsi dan tidak ikut diekspor.

#### Lahan Pertanian

Buka menu Lahan Pertanian, tekan Tambah, lalu isi Petani pengelola, Nama lahan, Jenis lahan, Status pengelolaan, dan Luas (ha). Isian Lintang, Bujur, dan Polygon lahan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Musim Tanam

Buka menu Musim Tanam, tekan Tambah, lalu isi Kode tanam, Lahan, Komoditas, Tanggal tanam, Estimasi panen, Luas tanam (ha), Kondisi tanaman, dan Status. Isian Estimasi produksi (kg) boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Realisasi Panen

Buka menu Realisasi Panen, tekan Tambah, lalu isi Musim tanam, Tanggal panen, Jumlah (kg), Mutu, dan Harga jual per kg. Isian Dokumentasi boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Sarana Produksi dan Biaya

Buka menu Sarana Produksi dan Biaya, tekan Tambah, lalu isi Musim tanam, Tanggal, Jenis, Nama, Jumlah, Satuan, dan Biaya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Pemantauan Hama

Buka menu Pemantauan Hama, tekan Tambah, lalu isi Lahan, Tanggal, Hama atau penyakit, dan Tingkat serangan. Isian Tindakan dan Foto boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Catatan Cuaca

Buka menu Catatan Cuaca, tekan Tambah, lalu isi Tanggal, Curah hujan (mm), dan Sumber data. Isian Suhu minimum (°C), Suhu maksimum (°C), dan Kelembapan (%) boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

**Sumber data.** Misalnya penakar hujan desa atau stasiun BMKG terdekat.

#### Kebutuhan Pangan

Buka menu Kebutuhan Pangan, tekan Tambah, lalu isi Komoditas, Tahun, Jumlah penduduk, Konsumsi per kapita (kg/tahun), dan Sumber angka konsumsi. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

**Sumber angka konsumsi.** Misalnya Susenas BPS atau survei desa.

#### Harga Pangan

Buka menu Harga Pangan, tekan Tambah, lalu isi Komoditas, Tanggal, Harga per satuan, Lokasi pantau, dan Sumber. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Distribusi Pangan

Buka menu Distribusi Pangan, tekan Tambah, lalu isi Komoditas, Tanggal, Arah, Jumlah (kg), dan Asal atau tujuan. Isian Keterangan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Survei Konsumsi

Buka menu Survei Konsumsi, tekan Tambah, lalu isi Komoditas, Periode, dan Konsumsi (kg). Isian Jumlah responden dan Metode boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

# Panduan pengelola lumbung

Pengelola lumbung menjaga stok pangan. Semua gerakan barang dicatat pada halaman Transaksi Stok yang memiliki empat tab.

![Gambar 64. Dasbor pengelola lumbung](../../screenshots/pengelola_lumbung/01-dasbor.png)

![Gambar 65. Penerimaan, pengeluaran, dan pemindahan stok](../../screenshots/pengelola_lumbung/02-lumbung.png)

![Gambar 66. Batch stok dan kedaluwarsa](../../screenshots/pengelola_lumbung/03-batch.png)

Tab Barang masuk membuat batch baru dengan tanggal, mutu, harga, dan kedaluwarsa. Tab Barang keluar mengambil batch secara otomatis. Komoditas FIFO mengeluarkan barang yang paling lama masuk, sedangkan FEFO mengeluarkan yang paling dekat kedaluwarsanya. Tab Transfer memindahkan stok antargudang. Tab Opname menyamakan catatan dengan hitungan fisik dan memerlukan alasan.

Isi Batas Stok untuk setiap komoditas supaya pemberitahuan muncul ketika stok kurang, berlebih, atau mendekati kedaluwarsa.

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Data Referensi | - | Komoditas Pangan |
| Smart Farming | - | Kelompok Tani; Petani; Lahan Pertanian; Musim Tanam; Realisasi Panen; Sarana Produksi dan Biaya; Pemantauan Hama; Catatan Cuaca |
| Ketahanan Pangan | Kebutuhan Pangan (tambah, edit); Harga Pangan (tambah, edit); Distribusi Pangan (tambah, edit); Survei Konsumsi (tambah, edit) | - |
| Lumbung Pangan | Gudang (tambah, edit, hapus, verifikasi, setujui); Pemasok dan Penerima (tambah, edit, hapus, verifikasi, setujui); Batas Stok (tambah, edit, hapus, verifikasi, setujui) | Batch Stok; Kartu Stok |
| Smart IoT | - | Perangkat; Batas Ambang; Data Sensor; Rekap Harian Sensor |
| AI Analytics | - | Riwayat Analisis |

#### Gudang

Buka menu Gudang, tekan Tambah, lalu isi Nama gudang, Kapasitas (kg), dan Kondisi gudang. Isian Penanggung jawab, Alamat, Lintang, dan Bujur boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Pemasok dan Penerima

Buka menu Pemasok dan Penerima, tekan Tambah, lalu isi Nama dan Jenis. Isian Data petani, Telepon, dan Alamat boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Batas Stok

Buka menu Batas Stok, tekan Tambah, lalu isi Gudang, Komoditas, Stok minimum, dan Peringatan kedaluwarsa (hari). Isian Stok maksimum boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Batch Stok

Halaman ini terisi otomatis dari transaksi, jadi tidak memiliki tombol Tambah. Pakai saringan di bagian atas untuk mencari, lalu tekan barisnya untuk membuka rincian.

#### Kartu Stok

Halaman ini terisi otomatis dari transaksi, jadi tidak memiliki tombol Tambah. Pakai saringan di bagian atas untuk mencari, lalu tekan barisnya untuk membuka rincian.

# Panduan Posyandu

Data anak dan ibu merupakan data pribadi yang dilindungi. Hanya petugas Posyandu dan tenaga kesehatan yang dapat membukanya, dan setiap pembukaan dicatat. Jangan memotret layar atau mengirim data anak lewat grup percakapan.

![Gambar 67. Dasbor petugas Posyandu](../../screenshots/petugas_posyandu/01-dasbor.png)

![Gambar 68. Formulir penimbangan](../../screenshots/petugas_posyandu/02-periksa.png)

![Gambar 69. Grafik pertumbuhan anak](../../screenshots/petugas_posyandu/03-anak.png)

Pada hari Posyandu, daftarkan anak baru di Bayi dan Balita, lalu buka Pemeriksaan Balita dan tekan Tambah. Pilih anak, isi berat, panjang atau tinggi, dan cara ukur. Anak di bawah 24 bulan diukur telentang. Aplikasi menghitung umur dan nilai z menurut standar antropometri anak pada Peraturan Menteri Kesehatan Nomor 2 Tahun 2020.

Hasilnya merupakan penapisan, bukan diagnosis. Ukur ulang bila angkanya tidak wajar. Anak yang nilainya di luar rentang masuk ke daftar tinjauan tenaga kesehatan.

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Smart Governance | - | Agenda Desa |
| Smart Posyandu | Posyandu (tambah, edit); Kader (tambah, edit); Jadwal Posyandu (tambah, edit); Bayi dan Balita (tambah, edit); Pemeriksaan Balita (tambah, edit); Imunisasi (tambah, edit); Pemberian Makanan Tambahan (tambah, edit) | - |
| Smart Health | Fasilitas Kesehatan (tambah, edit); Ibu Hamil dan Menyusui (tambah, edit); Pemeriksaan Ibu (tambah, edit); Rujukan (tambah, edit); Riwayat Intervensi (tambah, edit) | - |

## Tenaga kesehatan

Buka Pantauan Pertumbuhan untuk melihat anak yang perlu ditinjau. Tekan nama anak untuk melihat grafik, lalu tekan Tinjau dan tulis hasil pemeriksaan serta tindak lanjutnya.

![Gambar 70. Dasbor tenaga kesehatan](../../screenshots/tenaga_kesehatan/01-dasbor.png)

![Gambar 71. Hasil ukur yang perlu ditinjau](../../screenshots/tenaga_kesehatan/02-pantauan.png)

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Smart Governance | - | Agenda Desa |
| Smart Posyandu | Posyandu (tambah, edit, hapus, verifikasi, setujui); Kader (tambah, edit, hapus, verifikasi, setujui); Jadwal Posyandu (tambah, edit, hapus, verifikasi, setujui); Bayi dan Balita (tambah, edit, hapus, verifikasi, setujui); Pemeriksaan Balita (tambah, edit, hapus, verifikasi, setujui); Imunisasi (tambah, edit, hapus, verifikasi, setujui); Pemberian Makanan Tambahan (tambah, edit, hapus, verifikasi, setujui) | - |
| Smart Health | Fasilitas Kesehatan (tambah, edit, hapus, verifikasi, setujui); Ibu Hamil dan Menyusui (tambah, edit, hapus, verifikasi, setujui); Pemeriksaan Ibu (tambah, edit, hapus, verifikasi, setujui); Rujukan (tambah, edit, hapus, verifikasi, setujui); Riwayat Intervensi (tambah, edit, hapus, verifikasi, setujui) | - |

### Isian menu Posyandu dan Kesehatan

#### Posyandu

Buka menu Posyandu, tekan Tambah, lalu isi Nama Posyandu. Isian Strata, Alamat, Lintang, dan Bujur boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Kader

Buka menu Kader, tekan Tambah, lalu isi Posyandu dan Nama kader. Isian Telepon dan Aktif boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Jadwal Posyandu

Buka menu Jadwal Posyandu, tekan Tambah, lalu isi Posyandu, Waktu, dan Kegiatan. Isian Keterangan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Bayi dan Balita

Buka menu Bayi dan Balita, tekan Tambah, lalu isi Posyandu, Nama anak, Jenis kelamin, Tanggal lahir, dan Nama ibu. Isian NIK, Berat lahir (kg), dan Panjang lahir (cm) boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

Data ini dilindungi. Setiap pembukaannya tercatat di audit log beserta nama pengguna dan waktunya.

#### Pemeriksaan Balita

Buka menu Pemeriksaan Balita, tekan Tambah, lalu isi Anak, Tanggal, Berat (kg), Panjang/tinggi (cm), dan Cara ukur. Isian Lingkar kepala (cm) dan Lingkar lengan atas (cm) boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

**Cara ukur.** Anak di bawah 24 bulan diukur telentang.

Data ini dilindungi. Setiap pembukaannya tercatat di audit log beserta nama pengguna dan waktunya.

#### Imunisasi

Buka menu Imunisasi, tekan Tambah, lalu isi Anak, Tanggal, Jenis vaksin, dan Dosis ke. Isian Petugas boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

Data ini dilindungi. Setiap pembukaannya tercatat di audit log beserta nama pengguna dan waktunya.

#### Pemberian Makanan Tambahan

Buka menu Pemberian Makanan Tambahan, tekan Tambah, lalu isi Anak, Tanggal, Jenis makanan, dan Jumlah. Isian Keterangan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

Data ini dilindungi. Setiap pembukaannya tercatat di audit log beserta nama pengguna dan waktunya.

#### Fasilitas Kesehatan

Buka menu Fasilitas Kesehatan, tekan Tambah, lalu isi Nama dan Jenis. Isian Telepon, Alamat, Lintang, dan Bujur boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Ibu Hamil dan Menyusui

Buka menu Ibu Hamil dan Menyusui, tekan Tambah, lalu isi Posyandu, Nama, dan Status. Isian NIK, Tanggal lahir, Hari pertama haid terakhir, dan Perkiraan persalinan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

Data ini dilindungi. Setiap pembukaannya tercatat di audit log beserta nama pengguna dan waktunya.

#### Pemeriksaan Ibu

Buka menu Pemeriksaan Ibu, tekan Tambah, lalu isi Ibu dan Tanggal. Isian Berat (kg), Tekanan darah, LILA (cm), Tinggi fundus (cm), Tablet tambah darah, dan Catatan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

Data ini dilindungi. Setiap pembukaannya tercatat di audit log beserta nama pengguna dan waktunya.

#### Rujukan

Buka menu Rujukan, tekan Tambah, lalu isi Fasilitas tujuan, Tanggal, Alasan rujukan, dan Status. Isian Anak, Ibu, dan Hasil boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

Data ini dilindungi. Setiap pembukaannya tercatat di audit log beserta nama pengguna dan waktunya.

#### Riwayat Intervensi

Buka menu Riwayat Intervensi, tekan Tambah, lalu isi Anak, Tanggal, dan Jenis intervensi. Isian Pelaksana dan Hasil boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

Data ini dilindungi. Setiap pembukaannya tercatat di audit log beserta nama pengguna dan waktunya.

# Panduan MBG

Modul ini mengikuti alur Makan Bergizi Gratis dari bahan sampai sekolah. Pengelola dapur bekerja dari Papan Operasional.

![Gambar 72. Dasbor pengelola dapur MBG](../../screenshots/pengelola_dapur/01-dasbor.png)

![Gambar 73. Papan produksi dan batas waktu konsumsi](../../screenshots/pengelola_dapur/02-papan.png)

![Gambar 74. Rincian menu dan komposisinya](../../screenshots/pengelola_dapur/03-menu.png)

Untuk satu hari produksi, hitung kebutuhan bahan dengan memilih menu dan jumlah porsi. Catat bahan yang diterima. Setelah makanan matang, tekan Catat produksi, isi jumlah porsi, jam matang, dan suhunya, lalu isi hasil pemeriksaan mutu. Batch yang lulus dapat dibuatkan surat jalan ke sekolah.

Papan menampilkan batas konsumsi setiap batch. Batasnya mengikuti Surat Edaran Kepala Badan Gizi Nasional Nomor 16 Tahun 2026, yaitu paling lama empat jam sejak makanan matang. Batas itu menjadi lebih pendek, yaitu dua jam, bila suhu makanan berada di antara 5 dan 60 derajat Celsius. Empat jam bukan jaminan bahwa makanan aman. Makanan yang berbau, berubah warna, atau kemasannya rusak tetap harus ditolak. Aturannya dapat dilihat di Aturan Keamanan Pangan.

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Data Referensi | - | Komoditas Pangan |
| Lumbung Pangan | - | Gudang; Pemasok dan Penerima; Batas Stok; Batch Stok; Kartu Stok |
| Smart Education | - | Sekolah; Data Kelas (Agregat); Jadwal Distribusi MBG |
| Smart MBG | Dapur MBG / SPPG (tambah, edit, hapus, verifikasi, setujui); Petugas Dapur (tambah, edit, hapus, verifikasi, setujui); Pemasok Bahan (tambah, edit, hapus, verifikasi, setujui); Menu (tambah, edit, hapus, verifikasi, setujui); Komposisi Menu (tambah, edit, hapus, verifikasi, setujui); Penerimaan Bahan (tambah, edit, hapus, verifikasi, setujui); Produksi (tambah, edit, hapus, verifikasi, setujui); Evaluasi Makanan (tambah, edit, hapus, verifikasi, setujui) | Aturan Keamanan Pangan; Surat Jalan |
| AI Analytics | - | Riwayat Analisis |

## Petugas distribusi

Buka Surat Jalan, pilih tujuan, lalu tekan Catat keberangkatan ketika kendaraan berangkat. Cetak surat jalan bila sekolah memerlukan lembar kertas.

![Gambar 75. Dasbor petugas distribusi](../../screenshots/petugas_distribusi/01-dasbor.png)

![Gambar 76. Surat jalan](../../screenshots/petugas_distribusi/02-surat-jalan.png)

![Gambar 77. Cetakan surat jalan](../../screenshots/petugas_distribusi/03-cetak.png)

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Smart Education | - | Sekolah |
| Smart MBG | - | Dapur MBG / SPPG; Menu; Produksi; Surat Jalan |

### Isian menu MBG

#### Dapur MBG / SPPG

Buka menu Dapur MBG / SPPG, tekan Tambah, lalu isi Kode SPPG, Nama dapur, dan Kapasitas porsi per hari. Isian Penanggung jawab, Nomor sertifikat laik higiene sanitasi, Alamat, Lintang, dan Bujur boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Petugas Dapur

Buka menu Petugas Dapur, tekan Tambah, lalu isi Dapur, Nama, dan Tugas. Isian Telepon boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Pemasok Bahan

Buka menu Pemasok Bahan, tekan Tambah, lalu isi Nama pemasok dan Jenis. Isian Telepon dan Alamat boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Menu

Buka menu Menu, tekan Tambah, lalu isi Nama menu, Jenis pangan, dan Sasaran. Isian Keterangan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

**Jenis pangan.** Menentukan aturan keamanan pangan yang dipakai.

#### Komposisi Menu

Buka menu Komposisi Menu, tekan Tambah, lalu isi Menu, Bahan, dan Gram per porsi. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Penerimaan Bahan

Buka menu Penerimaan Bahan, tekan Tambah, lalu isi Nomor, Dapur, Pemasok, Bahan, Tanggal, Jumlah (kg), Harga total, Hasil pemeriksaan, dan Penyimpanan. Isian Suhu saat diterima (°C) boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Aturan Keamanan Pangan

Buka menu Aturan Keamanan Pangan, tekan Tambah, lalu isi Nama aturan, Jenis pangan, dan Dasar ketentuan. Isian Suhu simpan minimum (°C), Suhu simpan maksimum (°C), Batas waktu bila suhu terjaga (menit), dan Batas waktu bila suhu tidak terjaga atau tidak diukur (menit) boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Produksi

Buka menu Produksi, tekan Tambah, lalu isi Dapur, Menu, Tanggal produksi, Jumlah porsi, Biaya bahan, Biaya operasional, Tahap, dan Pemeriksaan mutu. Isian Mulai masak, Selesai masak, Makanan siap (matang), Suhu penyimpanan (°C), Petugas, dan Foto makanan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Surat Jalan

Halaman ini terisi otomatis dari transaksi, jadi tidak memiliki tombol Tambah. Pakai saringan di bagian atas untuk mencari, lalu tekan barisnya untuk membuka rincian.

#### Evaluasi Makanan

Buka menu Evaluasi Makanan, tekan Tambah, lalu isi Surat jalan, Sekolah, Tanggal, Nilai rasa (1-5), Nilai mutu (1-5), dan Sisa makanan (porsi). Isian Keluhan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

# Panduan sekolah

Administrator sekolah memelihara data sekolahnya dan mencatat penerimaan makanan. Buka surat jalan yang tiba, pilih Diterima atau Ditolak, isi porsi yang diterima, suhu, dan nama penerima, tambahkan foto, lalu tanda tangani di layar. Kiriman yang ditolak harus memiliki alasan. Setelah makan selesai, isi Evaluasi Makanan dengan sisa porsi dan penilaian.

![Gambar 78. Dasbor administrator sekolah](../../screenshots/admin_sekolah/01-dasbor.png)

![Gambar 79. Penerimaan makanan di sekolah](../../screenshots/admin_sekolah/02-penerimaan.png)

Data siswa hanya berupa jumlah. Jangan menulis nama siswa pada catatan karena identitas siswa tidak boleh tampil kepada umum.

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Smart Education | Sekolah (tambah, edit); Data Kelas (Agregat) (tambah, edit); Jadwal Distribusi MBG (tambah, edit) | - |
| Pendidikan dan Perpustakaan | Kegiatan Literasi (tambah, edit); Guru dan Tenaga Pendidik (tambah, edit) | Koleksi Buku |
| Smart MBG | Evaluasi Makanan (tambah, edit) | Menu; Surat Jalan |
| Smart Complaint | Pengaduan (tambah) | Kategori Pengaduan |

#### Sekolah

Buka menu Sekolah, tekan Tambah, lalu isi Nama sekolah, Jenjang, dan Penerima MBG. Isian NPSN, Kepala sekolah, Telepon, Alamat, Lintang, dan Bujur boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Data Kelas (Agregat)

Buka menu Data Kelas (Agregat), tekan Tambah, lalu isi Sekolah, Tahun ajaran, Kelas, Siswa laki-laki, dan Siswa perempuan. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Jadwal Distribusi MBG

Buka menu Jadwal Distribusi MBG, tekan Tambah, lalu isi Sekolah, Hari, Jam makan, dan Jumlah porsi. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

# Panduan UMKM

Pelaku UMKM mendaftarkan usahanya, mengunggah foto produk, mengatur stok, dan mencatat penjualan. Usaha tampil di pasar desa setelah diverifikasi operator desa. Stok berkurang saat penjualan disimpan dan kembali bila penjualan dibatalkan. Promosi menurunkan harga secara otomatis selama masa berlakunya.

![Gambar 80. Dasbor pelaku UMKM](../../screenshots/pelaku_umkm/01-dasbor.png)

![Gambar 81. Produk UMKM](../../screenshots/pelaku_umkm/02-produk.png)

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Smart UMKM | Pelaku UMKM (tambah, edit); Produk UMKM (tambah, edit); Promosi (tambah, edit); Penjualan dan Pesanan (tambah, edit) | - |
| Smart Complaint | Pengaduan (tambah) | Kategori Pengaduan |

#### Pelaku UMKM

Buka menu Pelaku UMKM, tekan Tambah, lalu isi Nama usaha, Pemilik, dan Kategori. Isian NIB, Izin lain (PIRT, halal), Telepon usaha, Alamat, Deskripsi, Foto, Lintang, dan Bujur boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Produk UMKM

Buka menu Produk UMKM, tekan Tambah, lalu isi UMKM, Nama produk, Harga, Satuan, dan Stok. Isian Foto, Deskripsi, Produk unggulan, dan Tampil di katalog boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Promosi

Buka menu Promosi, tekan Tambah, lalu isi Produk, Judul promosi, Diskon (%), Mulai, dan Selesai. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Penjualan dan Pesanan

Buka menu Penjualan dan Pesanan, tekan Tambah, lalu isi Produk, Tanggal, Jumlah, Saluran, dan Status. Isian Pembeli dan Kontak pembeli boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

# Panduan masyarakat

Warga dapat membuka portal desa tanpa akun. Portal memuat profil, berita, agenda, layanan, statistik, transparansi anggaran, pasar desa, peta, dan pengaduan. Statistik ditampilkan sebagai jumlah, bukan nama.

![Gambar 82. Halaman depan portal publik untuk memilih desa](../../screenshots/portal/01-pilih-desa.png)

![Gambar 83. Beranda desa](../../screenshots/portal/02-beranda-desa.png)

![Gambar 84. Statistik agregat penduduk](../../screenshots/portal/03-statistik.png)

![Gambar 85. Transparansi anggaran dan pembangunan](../../screenshots/portal/04-transparansi.png)

![Gambar 86. Pasar desa untuk produk BUMDes dan UMKM](../../screenshots/portal/05-pasar.png)

![Gambar 87. Formulir pengaduan dan pelacakan tiket](../../screenshots/portal/06-pengaduan.png)

![Gambar 88. Peta publik desa](../../screenshots/portal/07-peta.png)

![Gambar 89. Asisten informasi untuk warga](../../screenshots/portal/08-tanya.png)

![Gambar 90. Halaman masuk](../../screenshots/portal/09-masuk.png)

Untuk mengadu, buka Pengaduan, pilih kategori, tulis judul dan uraian, lalu kirim. Nama boleh dikosongkan. Simpan nomor tiket dan kode lacak yang muncul, karena keduanya diperlukan untuk melihat perkembangan pengaduan. Jangan menulis NIK atau data kesehatan pada uraian.

Untuk memesan barang, buka Pasar desa, tekan Pesan, lalu isi nama, kontak, dan jumlah. Pembayaran dan pengiriman diatur langsung dengan penjual. Surat keterangan diajukan lewat OpenSID, dan syaratnya dapat dibaca pada halaman Layanan.

Warga yang memiliki akun dapat memantau pengaduan dan pesanannya setelah masuk. Tampilan pada ponsel menyesuaikan lebar layar.

![Gambar 91. Dasbor warga](../../screenshots/masyarakat/01-dasbor.png)

![Gambar 92. Formulir pengaduan](../../screenshots/masyarakat/02-pengaduan.png)

![Gambar 93. Permohonan surat dari portal](../../screenshots/masyarakat/03-surat.png)

![Gambar 94. Usulan dan survei warga](../../screenshots/masyarakat/04-partisipasi.png)

![Gambar 95. Dasbor warga pada layar ponsel](../../screenshots/ponsel/01-dasbor.png)

![Gambar 96. Portal desa pada layar ponsel](../../screenshots/ponsel/02-portal.png)

# GIS

Peta Desa menggabungkan batas wilayah, jalan, irigasi, lahan, sekolah, Posyandu, UMKM, proyek, dan sensor. Centang lapisan di kanan atas untuk menampilkan atau menyembunyikannya. Pakai alat di kiri peta untuk menggambar titik, garis, atau bidang, lalu isi nama dan lapisannya. Luas dan jarak dihitung otomatis.

Tombol GeoJSON mengunduh peta untuk QGIS. Tombol Impor menerima berkas GeoJSON berkoordinat WGS84 paling banyak 2.000 objek. Impor dibatalkan seluruhnya bila satu objek saja cacat. Batas yang digambar di sini bukan batas resmi. Rujukan resmi tetap peraturan bupati atau wali kota tentang batas desa.

#### Objek Peta

Buka menu Objek Peta, tekan Tambah, lalu isi Nama objek, Lapisan, dan Geometri (GeoJSON). Isian Warna, Keterangan, dan Tampil di portal boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

# IoT

Daftarkan alat di menu Perangkat, buka rinciannya, lalu terbitkan token. Token hanya ditampilkan sekali. Masukkan ID perangkat dan token ke alat, kemudian buka Pemantauan Sensor untuk melihat datanya. Alat dianggap luring bila tidak mengirim data dalam tiga kali jeda kirimnya, dengan batas paling singkat dua menit.

Isi Batas Ambang supaya pemberitahuan muncul ketika suhu atau kelembapan melewati batas. Data mentah direkap setiap hari dan dihapus setelah 90 hari, sedangkan rekapnya tetap disimpan. Tanpa alat fisik, alurnya dapat dicoba dengan simulator berikut.

```bat
python scripts\iot\simulator.py --id SENSOR-01 --jenis gudang --jeda 10
```

#### Perangkat

Buka menu Perangkat, tekan Tambah, lalu isi Device ID, Nama, Jenis, dan Interval kirim (detik). Isian Gudang terpasang, Aktif, Perangkat simulasi, Kelompok, Lintang, dan Bujur boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

**Perangkat simulasi.** Tandai bila data berasal dari simulator, bukan alat fisik. **Kelompok.** Misalnya nama dusun atau gudang, untuk menyaring perangkat.

#### Batas Ambang

Buka menu Batas Ambang, tekan Tambah, lalu isi Perangkat dan Parameter. Isian Minimum, Maksimum, dan Satuan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Pemeliharaan Perangkat

Buka menu Pemeliharaan Perangkat, tekan Tambah, lalu isi Perangkat, Tanggal, Jenis, Tindakan, dan Petugas. Isian Biaya, Jadwal berikutnya, dan Keterangan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Data Sensor

Halaman ini terisi otomatis dari transaksi, jadi tidak memiliki tombol Tambah. Pakai saringan di bagian atas untuk mencari, lalu tekan barisnya untuk membuka rincian.

#### Rekap Harian Sensor

Halaman ini terisi otomatis dari transaksi, jadi tidak memiliki tombol Tambah. Pakai saringan di bagian atas untuk mencari, lalu tekan barisnya untuk membuka rincian.

# AI

Pusat Analitik memuat ringkasan, rekomendasi, neraca pangan, dan prediksi. Ringkasan dan rekomendasi dihitung dengan aturan tetap serta mencantumkan sumber datanya. Prediksi memerlukan layanan Python yang dinyalakan `start.bat`.

Pilih satu analisis, lalu jalankan. Hasil prediksi menampilkan garis perkiraan, rentang 80 persen, dan galat model dibandingkan dengan cara sederhana. Bila cara sederhana lebih tepat, pakai angka itu. Pesan Data belum cukup berarti riwayatnya terlalu pendek, dan aplikasi memang tidak menampilkan angka.

Neraca pangan mengubah gabah menjadi setara beras dengan rendemen 64,02 persen dari Survei Konversi Gabah ke Beras BPS 2018. Angkanya dapat diganti pada Data Referensi bila daerah memiliki angka sendiri. Defisit pada neraca tidak berarti warga kekurangan pangan, karena beras yang dibeli dari luar desa tidak tercatat.

Asisten Desa menjawab pertanyaan dari data yang boleh dibuka penanya dan menyebutkan sumbernya. Asisten menolak permintaan data pribadi. Periksa kembali jawabannya sebelum dipakai untuk keputusan yang berdampak pada warga.

#### Komoditas Pangan

Buka menu Komoditas Pangan, tekan Tambah, lalu isi Kode, Nama komoditas, Kategori, Satuan, dan Metode pengeluaran. Isian Umur simpan (hari), Hasil olahan, Rendemen olahan (%), Sumber rendemen, Energi per 100 g (kkal), Protein per 100 g (g), Lemak per 100 g (g), Karbohidrat per 100 g (g), dan Sumber data gizi boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

**Metode pengeluaran.** FEFO untuk komoditas yang kedaluwarsa, FIFO untuk yang tahan lama. **Hasil olahan.** Isi bila komoditas ini diolah menjadi bahan pangan lain, misalnya gabah menjadi beras. **Rendemen olahan (%).** Persen bobot hasil olahan terhadap bahan asal. **Sumber rendemen.** Cantumkan sumber angkanya. **Sumber data gizi.** Cantumkan sumber, misalnya Tabel Komposisi Pangan Indonesia.

# Laporan

Buka menu Laporan dan pilih jenisnya. Isi tanggal Dari dan Sampai atau tekan Bulan ini, lalu Terapkan. Bagian atas menampilkan jumlah dan grafik, sedangkan bagian bawah menampilkan pratinjau sampai 200 baris. Unduhan memuat baris lebih banyak daripada pratinjau.

Cetak membuka tampilan cetak peramban. PDF cocok untuk arsip, Excel untuk pengolahan lanjutan, dan CSV untuk aplikasi lain. Data terenkripsi seperti NIK tidak dimasukkan ke laporan umum. Laporan keuangan BUMDes dan laporan kasir memiliki halaman sendiri karena susunannya berbeda.

# Cadangan

Penjadwal membuat cadangan setiap hari pukul 01.30 selama `start.bat` berjalan dan komputer menyala. Untuk membuatnya sendiri, buka Cadangan lalu tekan Buat cadangan, atau jalankan `backup.bat`. Berkasnya berupa ZIP terenkripsi AES-256 yang memuat dua basis data dan berkas unggahan, tersimpan di `storage\app\backup`. Cadangan terjadwal disimpan 14 buah terakhir, sedangkan cadangan yang dibuat sendiri tidak dihapus otomatis.

Kata sandinya ada pada `BACKUP_PASSWORD` di `.env`. Catat di tempat lain, karena cadangan tidak dapat dibuka tanpanya. Salin cadangan ke diska luar setidaknya seminggu sekali. Cadangan yang hanya berada di komputer yang sama ikut hilang bila komputernya rusak.

Tombol Periksa mencocokkan sidik berkas dan mencoba membukanya tanpa mengubah data.

# Pemulihan

Pemulihan mengganti seluruh data sekarang dengan isi cadangan. Beri tahu petugas lain agar berhenti bekerja lebih dahulu. Buka Cadangan, tekan Pulihkan pada berkas yang dipilih, ketik PULIHKAN, lalu isi kata sandi Anda. Aplikasi membuat cadangan keadaan sekarang sebelum memulai, sehingga pemulihan yang keliru masih dapat dibatalkan. Basis data OpenSID tidak disentuh.

Bila aplikasi tidak dapat dibuka, jalankan `restore.bat`, pilih nomor cadangan, lalu ketik PULIHKAN. Untuk memindahkan aplikasi ke komputer baru, salin juga `.env` lama supaya data terenkripsi tetap terbaca. Lakukan latihan pemulihan di komputer lain sekurang-kurangnya setahun sekali.

# Keamanan

Setiap petugas memakai akun sendiri. Nonaktifkan akun petugas yang berhenti pada hari yang sama. Pakai kata sandi yang panjang dan berbeda dari layanan lain, serta kunci layar komputer ketika ditinggalkan.

Beri peran yang paling sempit untuk pekerjaan itu. Data kesehatan hanya untuk petugas Posyandu dan tenaga kesehatan. Periksa Audit log secara berkala untuk melihat siapa membuka data yang dilindungi.

Jangan membuka aplikasi ke internet tanpa HTTPS. Jangan membuka porta MySQL ke jaringan. Jangan mengirim `.env`, cadangan, atau hasil ekspor lewat percakapan umum. Bila ada dugaan kebocoran, ganti kata sandi, simpan audit log, dan laporkan kepada kepala desa. Undang-Undang Nomor 27 Tahun 2022 mengatur kewajiban pengendali data pribadi.

# Pemecahan masalah

Jalankan `check-system.bat` lebih dahulu. Baris GAGAL disertai penyebabnya, sedangkan baris OPSIONAL tidak menghalangi aplikasi.

Bila halaman tidak terbuka, periksa Apache di XAMPP Control Panel. Bila muncul pesan basis data, buka Services Windows dan pastikan layanan MySQL 8 berjalan. Bila menu tidak muncul, peran Anda belum memiliki izinnya atau modulnya dimatikan. Bila data kosong pada akun wilayah, periksa pemilih desa di bagian atas.

Bila tombol Tambah tidak ada, data itu berasal dari OpenSID atau terisi otomatis dari transaksi. Bila pemberitahuan dan sinkronisasi berhenti, jalankan kembali `start.bat`. Bila lupa kata sandi, mintalah admin desa mengaturnya ulang. Masalah pemasangan yang lebih teknis dijelaskan pada `docs/installation/TROUBLESHOOTING.md`.

# Pemasangan di server

Aplikasi dapat dipindahkan ke server Linux bila perlu dibuka dari luar kantor. Server memerlukan PHP 8.3, MySQL 8, Nginx atau Apache, dan sertifikat HTTPS. Akar situs harus menunjuk ke folder `public`. Penjadwal dijalankan lewat cron dan layanan AI lewat systemd.

Langkah lengkap, berkas konfigurasi Nginx, dan cara memperbarui ada di `docs/deployment/INSTALLATION_VPS.md`. Sewa server dan domain biasanya berbayar, sehingga keputusan itu berada pada pemerintah desa.

# Panduan modul versi 2

Bab ini menjelaskan modul yang ditambahkan pada versi 2. Panduan singkat untuk setiap peran, termasuk sembilan peran baru, ada di buku Panduan Pengguna dan Panduan Administrator.

## Administrasi desa

Surat bergerak melalui tiga tahap, yaitu diajukan, diverifikasi, dan terbit setelah disetujui pejabat. Pemeriksa dan penyetuju harus dua orang. Nomor surat dibuat saat terbit, dan kode QR pada surat membuka halaman pemeriksaan yang hanya menampilkan data seperlunya. Kode QR itu membuktikan surat tercatat pada aplikasi, tetapi bukan tanda tangan elektronik tersertifikasi.

![Pelayanan surat](../screenshots/31-surat-desa.png)

Buku administrasi terisi dari data yang sama dan dapat dicetak ke PDF, Excel, atau CSV. Susunan kolomnya belum dicocokkan dengan lampiran peraturan, jadi bandingkan dengan format yang diminta kecamatan.

![Buku administrasi desa](../screenshots/32-buku-administrasi.png)

#### Jenis dan Templat Surat

Buka menu Jenis dan Templat Surat, tekan Tambah, lalu isi Kode, Nama surat, Judul pada surat, Format nomor, dan Isi surat. Isian Kode klasifikasi, Isian tambahan, Persyaratan, Dasar hukum, Masa berlaku (hari), Dapat diajukan di portal, dan Aktif boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

**Kode.** Huruf kecil tanpa spasi, misalnya domisili. **Kode klasifikasi.** Kode klasifikasi arsip yang dipakai desa. Kosong bila belum ditetapkan. **Format nomor.** Isian: {urut}, {klasifikasi}, {kode}, {desa}, {bulan}, {tahun}. **Isi surat.** Gunakan [[nama_isian]], misalnya [[nama]] atau [[keperluan]]. [[data_diri]] pada baris tersendiri menjadi tabel identitas. **Isian tambahan.** Satu baris satu isian: kunci|Label|teks, panjang, angka, atau tanggal|wajib **Dasar hukum.** Diisi oleh desa setelah diperiksa. Tidak diisi otomatis.

#### Surat Layanan

Halaman ini terisi otomatis dari transaksi, jadi tidak memiliki tombol Tambah. Pakai saringan di bagian atas untuk mencari, lalu tekan barisnya untuk membuka rincian.

Data ini dilindungi. Setiap pembukaannya tercatat di audit log beserta nama pengguna dan waktunya.

#### Agenda Surat Masuk dan Keluar

Buka menu Agenda Surat Masuk dan Keluar, tekan Tambah, lalu isi Arah, Tanggal diterima atau dikirim, Pengirim atau tujuan, Perihal, dan Sifat. Isian Nomor surat, Tanggal surat, Isi singkat, Kode klasifikasi, Penerima ekspedisi, Tanggal ekspedisi, Lokasi arsip fisik, dan Berkas boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Disposisi

Buka menu Disposisi, tekan Tambah, lalu isi Surat masuk, Diteruskan kepada, Instruksi, dan Status. Isian Tenggat dan Laporan pelaksanaan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Produk Hukum Desa

Buka menu Produk Hukum Desa, tekan Tambah, lalu isi Jenis, Tahun, Tentang, dan Tahap. Isian Nomor, Uraian singkat, Tanggal konsultasi publik, Tanggal kesepakatan dengan BPD, Tanggal hasil evaluasi, Tanggal ditetapkan, Tanggal diundangkan, Nomor lembaran atau berita desa, Tanggal disampaikan kepada bupati atau wali kota, Keterangan, dan Berkas boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Notulen dan Berita Acara

Buka menu Notulen dan Berita Acara, tekan Tambah, lalu isi Jenis, Tanggal, Acara, dan Pembahasan. Isian Nomor, Tempat, Pimpinan, Jumlah peserta, Peserta perempuan, Keputusan, Tindak lanjut, dan Daftar hadir atau berkas boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Aparatur dan BPD

Buka menu Aparatur dan BPD, tekan Tambah, lalu isi Nama, Lembaga, Jabatan, dan Jenis kelamin. Isian NIP, NIAP, Tempat lahir, Tanggal lahir, Pendidikan terakhir, Nomor keputusan pengangkatan, Tanggal keputusan pengangkatan, Akhir masa jabatan, Berwenang menandatangani surat, Gambar tanda tangan, dan Aktif boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

**Gambar tanda tangan.** Gambar tanda tangan bukan tanda tangan elektronik tersertifikasi.

#### Riwayat Jabatan

Buka menu Riwayat Jabatan, tekan Tambah, lalu isi Nama, Jabatan, dan Mulai. Isian Nomor keputusan, Selesai, dan Keterangan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Dusun, RW, dan RT

Buka menu Dusun, RW, dan RT, tekan Tambah, lalu isi Tingkat dan Nama atau nomor. Isian Dusun induk, RW induk, Kepala atau ketua, Telepon, dan Aktif boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Inventaris dan Kekayaan Desa

Buka menu Inventaris dan Kekayaan Desa, tekan Tambah, lalu isi Nama barang, Golongan, Asal, Tanggal perolehan, Jumlah, Nilai perolehan, dan Kondisi. Isian Kode barang, Lokasi, Penanggung jawab, Tanggal penghapusan, Alasan penghapusan, Foto, dan Keterangan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Tanah Kas Desa dan Tanah di Desa

Buka menu Tanah Kas Desa dan Tanah di Desa, tekan Tambah, lalu isi Buku, Asal atau pemilik, Luas (m²), Status hak, dan Penggunaan. Isian Nomor sertifikat, letter C, atau persil, Lokasi, Lintang, Bujur, dan Keterangan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Buku Kas dan Bank Desa

Buka menu Buku Kas dan Bank Desa, tekan Tambah, lalu isi Buku, Tanggal, Uraian, Penerimaan, dan Pengeluaran. Isian Nomor bukti, Kode rekening, Kegiatan, dan Bukti boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Kader Pemberdayaan Masyarakat

Buka menu Kader Pemberdayaan Masyarakat, tekan Tambah, lalu isi Nama, Jenis kelamin, dan Bidang. Isian Umur, Pendidikan atau kursus, Alamat, dan Keterangan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Usulan Perubahan Penduduk

Buka menu Usulan Perubahan Penduduk, tekan Tambah, lalu isi Peristiwa, Nama, Tanggal peristiwa, dan Dokumen dasar. Isian Penduduk yang berubah, Keluarga tujuan, NIK, Jenis kelamin, Tempat lahir, Tanggal lahir, Nama ayah, Nama ibu, Pekerjaan, Alamat, Dusun, Asal, tujuan, atau sebab, dan Dokumen pendukung boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

**Penduduk yang berubah.** Kosongkan untuk kelahiran dan kedatangan penduduk baru. **Dokumen dasar.** Nomor surat keterangan atau akta.

Data ini dilindungi. Setiap pembukaannya tercatat di audit log beserta nama pengguna dan waktunya.

## Village Legal Intelligence

Modul ini mencari pasal pada regulasi yang teksnya telah dimuat dan memeriksa rancangan peraturan desa. Hasilnya berupa dugaan yang harus ditinjau orang, bukan pendapat hukum.

![Hasil pemeriksaan rancangan](../screenshots/33-naskah-hukum.png)

![Tanya regulasi](../screenshots/34-tanya-regulasi.png)

#### Basis Data Regulasi

Buka menu Basis Data Regulasi, tekan Tambah, lalu isi Nama singkat, Jenis, Nomor, Tahun, Tentang, Status, dan Alamat sumber resmi. Isian Mulai berlaku, Status diperiksa pada, dan Catatan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

**Nama singkat.** Misalnya UU 6/2014 atau Perda Kabupaten X 3/2020.

#### Hubungan Antarregulasi

Buka menu Hubungan Antarregulasi, tekan Tambah, lalu isi Regulasi, Hubungan, dan Terhadap. Isian Pasal dasar dan Catatan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Pemeriksaan Rancangan Peraturan

Buka menu Pemeriksaan Rancangan Peraturan, tekan Tambah, lalu isi Judul rancangan, Jenis, dan Naskah lengkap. Isian Produk hukum terkait boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

## Peringatan dini dan Pusat Komando

Aturan ambang membuat insiden secara otomatis ketika nilai sensor atau angka lain melewati batas. Insiden yang tidak ditangani sampai tenggat diteruskan kepada atasan. Data latihan diberi tanda simulasi dan tidak ikut dihitung.

![Pusat Komando](../screenshots/30-pusat-komando.png)

#### Insiden

Buka menu Insiden, tekan Tambah, lalu isi Judul, Kategori, Tingkat, Mulai, dan Uraian. Isian Lokasi, Lintang, Bujur, Imbauan kepada warga, dan Tampilkan di portal desa boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

**Tampilkan di portal desa.** Hanya tingkat waspada ke atas yang tampil. Jangan menuliskan data pribadi.

#### Aturan dan Ambang

Buka menu Aturan dan Ambang, tekan Tambah, lalu isi Nama aturan, Kategori, Sumber data, Berbahaya bila nilai, Pembacaan berturut-turut, Eskalasi bila belum diterima (menit), dan Dasar penetapan ambang. Isian Perangkat, Parameter, Komoditas, Batas informasi, Batas waspada, Batas siaga, Batas darurat, dan Aktif boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

**Perangkat.** Wajib untuk sumber sensor. **Parameter.** Nama parameter sensor, misalnya tinggi_air. **Komoditas.** Untuk sumber stok pangan. Nilainya kilogram. **Pembacaan berturut-turut.** Mencegah satu pembacaan keliru memicu peringatan. **Dasar penetapan ambang.** Sebutkan pengukuran setempat atau acuan instansi yang dipakai.

## Pendidikan dan perpustakaan

![Koleksi buku](../screenshots/40-literasi.png)

#### Koleksi Buku

Buka menu Koleksi Buku, tekan Tambah, lalu isi Kode koleksi, Judul, Kategori, dan Jumlah eksemplar. Isian Pengarang, Penerbit, Tahun terbit, ISBN, dan Lokasi rak boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Anggota Perpustakaan

Buka menu Anggota Perpustakaan, tekan Tambah, lalu isi Nomor anggota, Nama, dan Golongan. Isian Kontak dan Aktif boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

Data ini dilindungi. Setiap pembukaannya tercatat di audit log beserta nama pengguna dan waktunya.

#### Peminjaman Buku

Buka menu Peminjaman Buku, tekan Tambah, lalu isi Buku, Anggota, Tanggal pinjam, dan Jatuh tempo. Isian Catatan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Kegiatan Literasi

Buka menu Kegiatan Literasi, tekan Tambah, lalu isi Nama kegiatan, Jenis, Tanggal, Peserta laki-laki, dan Peserta perempuan. Isian Tempat dan Hasil boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Guru dan Tenaga Pendidik

Buka menu Guru dan Tenaga Pendidik, tekan Tambah, lalu isi Sekolah, Nama, Mata pelajaran atau tugas, dan Kepegawaian. Isian Pendidikan terakhir, Kontak, dan Aktif boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

#### Penanganan Anak Putus Sekolah

Buka menu Penanganan Anak Putus Sekolah, tekan Tambah, lalu isi Nama anak, Umur, Jenis kelamin, Jenjang terakhir, Penyebab utama, dan Status. Isian Kontak wali dan Rencana penanganan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

Data ini dilindungi. Setiap pembukaannya tercatat di audit log beserta nama pengguna dan waktunya.

#### Beasiswa dan Bantuan Pendidikan

Buka menu Beasiswa dan Bantuan Pendidikan, tekan Tambah, lalu isi Nama program, Tahun, Sumber dana, Nama penerima, Jenjang, Nilai bantuan, dan Status. Isian Catatan boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

Data ini dilindungi. Setiap pembukaannya tercatat di audit log beserta nama pengguna dan waktunya.

#### Pendidikan Nonformal

Buka menu Pendidikan Nonformal, tekan Tambah, lalu isi Nama program atau lembaga, Jenis, Penyelenggara, dan Jumlah peserta. Isian Mulai, Selesai, dan Aktif boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

## Partisipasi warga

Warga mengirim usulan dan mengisi survei dari portal. Nama dan kontak disimpan terenkripsi dan tidak ditampilkan kepada umum.

![Partisipasi warga](../screenshots/42-partisipasi-warga.png)

#### Survei

Buka menu Survei, tekan Tambah, lalu isi Judul, Pengantar, Dibuka, Ditutup, dan Status. Isian Tampilkan hasil di portal boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

**Pengantar.** Jelaskan tujuan survei dan pemakaian hasilnya. **Tampilkan hasil di portal.** Hasil baru tampil setelah sedikitnya 5 jawaban. Jawaban isian bebas tidak pernah ditampilkan.

#### Pertanyaan Survei

Buka menu Pertanyaan Survei, tekan Tambah, lalu isi Survei, Urutan, Pertanyaan, dan Jenis. Isian Pilihan jawaban dan Wajib dijawab boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

**Pilihan jawaban.** Satu pilihan per baris, hanya untuk jenis pilihan.

#### Usulan dan Aspirasi

Buka menu Usulan dan Aspirasi, tekan Tambah, lalu isi Judul, Bidang, Uraian, dan Status. Isian Lokasi, Nama pengusul, Kontak, Tanggapan desa, dan Tampilkan di portal boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

**Tampilkan di portal.** Periksa dahulu agar tidak memuat data pribadi.

#### Musyawarah Desa

Buka menu Musyawarah Desa, tekan Tambah, lalu isi Nama musyawarah, Jenis, Waktu, Tempat, dan Pokok bahasan. Isian Hadir laki-laki, Hadir perempuan, Kesimpulan, Notulen, dan Tampilkan di portal boleh dikosongkan atau dibiarkan pada nilai awalnya. Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.

## Menelusuri asal pangan

Label batch lumbung memuat kode QR. Halaman yang terbuka menampilkan komoditas, mutu, tanggal masuk, dan batas simpan. Nama petani dan harga tidak ditampilkan. Halaman itu bukan sertifikat mutu.

![Asal bahan pangan](../screenshots/44-telusur-pangan.png)

