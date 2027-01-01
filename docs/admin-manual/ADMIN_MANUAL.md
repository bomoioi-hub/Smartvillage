---
title: "Panduan Administrator"
subtitle: "SmartVillage AI 2.0.0-alpha.1 - Next Generation"
lang: id
---

<!-- Dibuat oleh scripts/pengembang/buat-panduan.sh dari docs/panduan. Jangan disunting langsung. -->

# Tentang buku ini

Buku ini ditujukan bagi administrator desa sampai nasional, operator, serta petugas yang mengawasi dan memverifikasi data. Pengaturan server dan cadangan dibahas pada [SUPERADMIN_MANUAL.md](../superadmin-manual/SUPERADMIN_MANUAL.md).

Seluruh gambar diambil dari aplikasi yang berjalan dengan data rekaan. Administrator dapat mengubah izin, sehingga tabel hak akses pada buku ini menggambarkan keadaan bawaan. SmartVillage AI digagas di Universitas Sumatera Utara oleh Dr. Fauzan Nur Ahmadi, S.Kom., M.Cs., Prof. Dr. Syahril Efendi, S.Si., M.I.T., dan Prof. Dr. Tamrin, M.Sc. Pencantuman nama ini bukan pernyataan pengesahan resmi universitas atau pemerintah.

# Masuk dan mengenal layar

## Cara masuk

Buka alamat aplikasi yang diberikan administrator, lalu tekan Masuk. Isi nama pengguna dan kata sandi. Pada masuk pertama aplikasi meminta Anda mengganti kata sandi awal dengan kata sandi baru sedikitnya sepuluh karakter yang memuat huruf dan angka. Lima kali salah membuat percobaan berikutnya ditahan sampai lima menit.

![Halaman masuk](../screenshots/01-login.png)

## Verifikasi dua langkah

Buka nama Anda di kanan atas, pilih Keamanan akun, lalu pindai kode QR dengan aplikasi autentikator seperti Aegis, Google Authenticator, atau Microsoft Authenticator. Masukkan enam angka yang muncul dan tekan Aktifkan. Simpan delapan kode cadangan di tempat aman karena hanya ditampilkan sekali. Halaman yang sama menampilkan riwayat masuk dan perangkat yang sedang aktif. Kode QR pada gambar ini sengaja dikaburkan.

![Keamanan akun](../screenshots/35-keamanan-akun.png)

## Mengenal layar

Menu di sisi kiri hanya memuat bagian yang boleh Anda buka. Kotak Cari data menerima nama, nomor, dan NIK lengkap 16 angka. Lonceng memuat pemberitahuan, dan tombol di sebelahnya mengganti tampilan terang atau gelap. Pada ponsel, menu dibuka lewat tombol garis tiga. Aplikasi dapat dipasang dari menu peramban supaya terbuka seperti aplikasi biasa. Tanpa jaringan, hanya halaman publik yang pernah dibuka yang tetap dapat dibaca, sedangkan pengisian data memerlukan jaringan.

## Menambah, mencari, dan mengekspor data

Tekan Tambah, lengkapi isian bertanda bintang, lalu tekan Simpan. Buka satu baris untuk melihat rinciannya, kemudian tekan Ubah bila perlu memperbaiki. Saringan di atas tabel mempersempit daftar. Tombol Laporan menyediakan PDF, Excel, CSV, dan halaman cetak sesuai saringan yang sedang dipakai.

# Administrator Desa

Administrator Desa mengelola akun dan pengaturan satu desa.

## Langkah kerja

Buka Sistem, Pengguna, lalu tekan Tambah dan pilih peran. Nonaktifkan akun petugas yang berhenti pada hari yang sama. Periksa audit log bila ada perubahan yang tidak dikenali.

![Dasbor admin desa](../../screenshots/admin_desa/01-dasbor.png)

![Akun petugas desa](../../screenshots/admin_desa/02-kerja.png)

## Contoh kasus

Kasir diganti. Administrator membuat akun baru untuk kasir pengganti dan menonaktifkan akun lama, sehingga transaksi setiap orang tetap dapat dibedakan.

## Bila ada masalah

Anda tidak dapat membuat atau mengubah akun yang kewenangannya lebih tinggi, termasuk mengganti kata sandi Kepala Desa. Mintalah administrator di atasnya.

## Hak akses bawaan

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
| Smart Infrastructure | - | Proyek Pembangunan; Progres dan Dokumentasi; Pengawasan dan Evaluasi |
| Smart Complaint | - | Kategori Pengaduan; Pengaduan |
| Partisipasi Warga | Usulan dan Aspirasi (tambah, edit, hapus, verifikasi, setujui) | Survei; Pertanyaan Survei; Musyawarah Desa |
| Smart IoT | - | Perangkat; Batas Ambang; Data Sensor; Rekap Harian Sensor |
| AI Analytics | - | Riwayat Analisis |

Pada menu Sistem, peran ini memegang izin pengguna (lihat, tambah, edit); wilayah (lihat, edit); registrasi (lihat); modul (lihat); opensid (lihat, edit); api (lihat, edit); audit (lihat).


# Administrator Kecamatan

Administrator Kecamatan memantau desa dalam satu kecamatan dan memeriksa registrasi desa.

## Langkah kerja

Lihat Pusat Komando untuk seluruh desa, lalu pilih satu desa bila perlu rincian. Registrasi desa diperiksa pada Master Wilayah, Registrasi Desa.

![Dasbor kecamatan](../../screenshots/admin_kecamatan/01-dasbor.png)

![Pemantauan pengaduan desa](../../screenshots/admin_kecamatan/02-pengaduan.png)

## Contoh kasus

Satu desa memiliki banyak aduan lewat tenggat. Administrator membuka desa itu, membaca jenis aduannya, lalu menghubungi pemerintah desanya.

## Bila ada masalah

Bila suatu desa tidak terlihat, desa itu belum aktif atau kodenya berada di kecamatan lain.

## Hak akses bawaan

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

Pada menu Sistem, peran ini memegang izin pengguna (lihat, tambah, edit); wilayah (lihat, tambah, edit); registrasi (lihat, tambah, edit, verifikasi, setujui); modul (lihat); opensid (lihat); api (lihat); audit (lihat).


# Administrator Kabupaten

Administrator Kabupaten memantau desa, memverifikasi penilaian, dan merawat basis regulasi yang dipakai semua desa.

## Langkah kerja

Buka Village Legal Intelligence, Basis Data Regulasi. Tambahkan identitas dan tautan sumber resmi, lalu muat teksnya sebagai versi baru. Tandai peraturan yang diubah atau dicabut pada Hubungan Antarregulasi.

![Dasbor kabupaten](../../screenshots/admin_kabupaten/01-dasbor.png)

![Wilayah kabupaten](../../screenshots/admin_kabupaten/02-desa.png)

![Laporan panen gabungan](../../screenshots/admin_kabupaten/03-panen.png)

## Contoh kasus

Peraturan daerah tentang air tanah diubah. Administrator memuat versi baru dan mencatat hubungannya, sehingga rancangan peraturan desa berikutnya dibandingkan dengan teks yang berlaku.

## Bila ada masalah

Teks hasil salinan PDF sering kehilangan baris baru. Pastikan setiap judul Pasal berada pada barisnya sendiri sebelum dimuat.

## Hak akses bawaan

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

Pada menu Sistem, peran ini memegang izin pengguna (lihat, tambah, edit); wilayah (lihat, tambah, edit); registrasi (lihat, tambah, edit, verifikasi, setujui); modul (lihat); opensid (lihat); api (lihat); audit (lihat).


# Administrator Provinsi

Administrator Provinsi membandingkan capaian antarkabupaten dan mengawasi data referensi.

## Langkah kerja

Gunakan Peta Status Desa dan Pemeringkatan dengan saringan wilayah. Unduh laporan gabungan untuk rapat pembinaan.

![Dasbor provinsi](../../screenshots/admin_provinsi/01-dasbor.png)

![Daftar laporan](../../screenshots/admin_provinsi/02-laporan.png)

![Analitik dan neraca pangan antardesa](../../screenshots/admin_provinsi/03-neraca-pangan.png)

## Contoh kasus

Dua kabupaten memiliki rata-rata skor yang berdekatan, tetapi jumlah desa yang dinilai berbeda jauh. Administrator mencantumkan jumlah desa itu pada laporan agar perbandingannya adil.

## Bila ada masalah

Peringkat hanya memuat desa dengan metodologi, tahun, dan jenis skor yang sama.

## Hak akses bawaan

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

Pada menu Sistem, peran ini memegang izin pengguna (lihat, tambah, edit); wilayah (lihat, tambah, edit); registrasi (lihat, tambah, edit, verifikasi, setujui); modul (lihat); opensid (lihat); api (lihat); audit (lihat).


# Administrator Nasional

Administrator Nasional mengelola master wilayah, registrasi desa, dan pemantauan seluruh desa terdaftar.

## Langkah kerja

Impor referensi wilayah, periksa perubahan kode, lalu setujui registrasi desa. Kode BPS, Kemendagri, dan Kemendesa disimpan pada kolom berbeda beserta riwayat perubahannya.

![Dasbor admin nasional](../../screenshots/admin_nasional/01-dasbor.png)

![Registrasi desa](../../screenshots/admin_nasional/02-kerja.png)

## Contoh kasus

Sebuah desa dimekarkan. Administrator mencatat perubahan wilayah beserta dasar hukumnya, lalu mendaftarkan desa baru tanpa menghapus riwayat desa induk.

## Bila ada masalah

Jangan mengisi kode yang belum terbit dengan angka perkiraan. Biarkan kosong sampai ada sumber resmi.

## Hak akses bawaan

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

Pada menu Sistem, peran ini memegang izin pengguna (lihat, tambah, edit); wilayah (lihat, tambah, edit); registrasi (lihat, tambah, edit, verifikasi, setujui); modul (lihat); opensid (lihat); api (lihat); audit (lihat).


# Auditor

Auditor membaca data pengawasan dan jejak perubahan tanpa dapat mengubahnya.

## Langkah kerja

Buka Sistem, Audit log, lalu saring menurut aksi, pengguna, atau tanggal. Cocokkan nilai sebelum dan sesudah perubahan, kemudian unduh laporan yang diperlukan.

![Dasbor auditor](../../screenshots/auditor/01-dasbor.png)

![Audit log](../../screenshots/auditor/02-kerja.png)

## Contoh kasus

Stok lumbung berkurang tanpa bukti penyaluran. Auditor menelusuri kartu stok sampai akun pencatatnya dan membandingkannya dengan audit log.

## Bila ada masalah

NIK tetap disamarkan. Permintaan membuka data perorangan perlu dasar dan dilakukan oleh petugas yang berwenang.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Peringatan Dini | - | Insiden; Aturan dan Ambang |
| Administrasi Desa | - | Produk Hukum Desa |
| Community Data Quality | - | Nilai Kualitas Data; Temuan Validasi; Dugaan Duplikat; Kasus Kualitas Data |
| Data Referensi | - | Komoditas Pangan |
| Village Legal Intelligence | - | Basis Data Regulasi; Hubungan Antarregulasi; Pemeriksaan Rancangan Peraturan |
| SDGs Desa | - | Versi Instrumen SDGs; Tujuan SDGs Desa; Indikator SDGs Desa; Riwayat Penilaian SDGs; Target Desa |
| IDM dan Indeks Desa | - | Jenis Indeks; Versi Metodologi; Dimensi Indeks; Pertanyaan dan Indikator; Riwayat Penilaian Indeks |
| Pemeringkatan Desa | - | Kawasan dan Kelompok Pembanding; Hasil Pemeringkatan; Peringkat Desa |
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

Pada menu Sistem, peran ini memegang izin wilayah (lihat); registrasi (lihat); audit (lihat).


# Supervisor Data

Supervisor Data mengawasi mutu data desa dan membagi pekerjaan perbaikan.

## Langkah kerja

Buka Dasbor Kualitas Data dan tekan Hitung ulang. Perhatikan dimensi yang skornya paling rendah, buka kasus untuk temuan penting, lalu tetapkan penanggung jawab dan tenggatnya.

![Dasbor supervisor data](../../screenshots/supervisor_data/01-dasbor.png)

![Mutu data desa](../../screenshots/supervisor_data/02-kerja.png)

## Contoh kasus

Nomor KK kosong pada belasan penduduk di satu dusun. Supervisor membuat kasus dan menugaskan petugas pendataan dusun itu.

## Bila ada masalah

Skor dapat turun setelah data baru masuk karena kelengkapannya belum terpenuhi. Itu wajar dan bukan kerusakan.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Data Penduduk | Keluarga (verifikasi, setujui); Penduduk (verifikasi, setujui); Dokumen Penduduk (verifikasi, setujui) | - |
| Administrasi Desa | Usulan Perubahan Penduduk (verifikasi, setujui) | - |
| Community Data Quality | - | Nilai Kualitas Data; Temuan Validasi; Dugaan Duplikat; Kasus Kualitas Data |
| SDGs Desa | Versi Instrumen SDGs (verifikasi, setujui); Tujuan SDGs Desa (verifikasi, setujui); Indikator SDGs Desa (verifikasi, setujui); Target Desa (verifikasi, setujui) | Riwayat Penilaian SDGs |
| IDM dan Indeks Desa | Jenis Indeks (verifikasi, setujui); Versi Metodologi (verifikasi, setujui); Dimensi Indeks (verifikasi, setujui); Pertanyaan dan Indikator (verifikasi, setujui) | Riwayat Penilaian Indeks |
| Pemeringkatan Desa | - | Kawasan dan Kelompok Pembanding; Hasil Pemeringkatan; Peringkat Desa |
| AI Village Advisor | - | Daftar Rekomendasi; Skenario Tersimpan |

Pada menu Sistem, peran ini memegang izin audit (lihat).


# Petugas Verifikasi

Petugas Verifikasi memeriksa data yang diajukan orang lain sebelum dipakai untuk penilaian.

## Langkah kerja

Buka kasus atau penilaian berstatus menunggu, bandingkan dengan buktinya, lalu pilih hasil pemeriksaan. Berikan catatan yang menyebut bagian mana yang harus diperbaiki.

![Dasbor petugas verifikasi](../../screenshots/petugas_verifikasi/01-dasbor.png)

![Kasus yang menunggu pemeriksaan](../../screenshots/petugas_verifikasi/02-kerja.png)

## Contoh kasus

Penilaian Indeks Desa mengisi jarak sekolah tanpa sumber. Petugas mengembalikannya dengan catatan agar lokasi sekolah dilampirkan.

## Bila ada masalah

Data yang Anda isi sendiri tidak dapat Anda verifikasi. Mintalah petugas lain memeriksanya.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Data Penduduk | Keluarga (verifikasi); Penduduk (verifikasi); Dokumen Penduduk (verifikasi) | - |
| Administrasi Desa | Usulan Perubahan Penduduk (verifikasi) | - |
| Community Data Quality | - | Nilai Kualitas Data; Temuan Validasi; Dugaan Duplikat; Kasus Kualitas Data |
| SDGs Desa | Versi Instrumen SDGs (verifikasi); Tujuan SDGs Desa (verifikasi); Indikator SDGs Desa (verifikasi); Target Desa (verifikasi) | Riwayat Penilaian SDGs |
| IDM dan Indeks Desa | Jenis Indeks (verifikasi); Versi Metodologi (verifikasi); Dimensi Indeks (verifikasi); Pertanyaan dan Indikator (verifikasi) | Riwayat Penilaian Indeks |


# Operator Desa

Operator Desa mengisi dan merapikan sebagian besar data desa, serta membantu petugas lain.

## Langkah kerja

Mulailah dari identitas desa, dusun, dan akun petugas. Setelah itu isi data petani, lahan, sarana, dan objek peta. Di lapangan, tekan Pakai lokasi perangkat ini untuk mengisi koordinat. Jalankan sinkronisasi OpenSID setelah memeriksa hasil Pratinjau.

![Dasbor operator desa](../../screenshots/operator_desa/01-dasbor.png)

![Contoh halaman daftar](../../screenshots/operator_desa/02-daftar-petani.png)

![Contoh formulir dengan peta](../../screenshots/operator_desa/03-tambah-lahan.png)

![Peta digital desa](../../screenshots/operator_desa/04-peta.png)

![Integrasi OpenSID](../../screenshots/operator_desa/05-opensid.png)

![Pemantauan sensor](../../screenshots/operator_desa/06-iot.png)

![Laporan dengan saringan tanggal](../../screenshots/operator_desa/07-laporan.png)

![Asisten AI](../../screenshots/operator_desa/08-asisten.png)

![Notifikasi](../../screenshots/operator_desa/09-notifikasi.png)

## Contoh kasus

Hasil sinkronisasi ternyata memakai data desa yang salah. Operator membuka riwayat sinkronisasi dan menekan Batalkan impor, lalu memperbaiki ID konfigurasi sebelum mengulang.

## Bila ada masalah

Bila tombol lokasi tidak bekerja, buka aplikasi lewat HTTPS dan izinkan akses lokasi pada peramban. Peramban menolak lokasi pada alamat HTTP selain localhost.

## Hak akses bawaan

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

Pada menu Sistem, peran ini memegang izin pengguna (lihat, tambah, edit); wilayah (lihat, tambah, edit); modul (lihat, edit); opensid (lihat, edit); audit (lihat).

# Pemecahan masalah umum

| Yang terlihat | Sebab yang mungkin | Yang dilakukan |
|---|---|---|
| Nama pengguna atau kata sandi salah | Huruf besar, salah ketik, atau akun dinonaktifkan | Periksa Caps Lock, lalu hubungi administrator desa |
| Kode verifikasi ditolak | Jam ponsel tidak tepat atau kode sudah dipakai | Aktifkan jam otomatis, tunggu kode baru, atau pakai kode cadangan |
| Halaman tidak ditemukan (404) | Data milik desa lain atau sudah dihapus | Periksa desa yang dipilih. Data terhapus dapat dipulihkan petugas berwenang |
| Akses ditolak (403) | Peran tidak memiliki izin | Minta administrator memeriksa peran, jangan meminjam akun orang lain |
| Halaman kedaluwarsa (419) | Layar dibiarkan terlalu lama | Muat ulang halaman lalu kirim kembali |
| Peta tanpa latar | Internet terputus | Objek desa tetap tampil. Periksa jaringan |
| Prediksi menjawab data belum cukup | Riwayat data terlalu pendek | Lanjutkan pencatatan, jangan membuat data buatan |

Masalah pemasangan dan server dibahas pada [TROUBLESHOOTING.md](../installation/TROUBLESHOOTING.md). Saat melapor, sebutkan halaman, waktu, dan pesan yang tampil. Jangan mengirim kata sandi, NIK, atau foto kartu keluarga.
