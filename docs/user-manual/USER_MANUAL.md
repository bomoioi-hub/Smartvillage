---
title: "Panduan Pengguna"
subtitle: "SmartVillage AI 2.0.0-alpha.1 - Next Generation"
lang: id
---

<!-- Dibuat oleh scripts/pengembang/buat-panduan.sh dari docs/panduan. Jangan disunting langsung. -->

# Tentang buku ini

Buku ini ditujukan bagi perangkat desa, petugas layanan, pengelola usaha, peneliti, dan warga. Baca bab masuk dan mengenal layar, lalu langsung ke bab peran Anda. Rincian setiap isian ada pada buku panduan lengkap di [PANDUAN_PENGGUNA.md](../panduan/PANDUAN_PENGGUNA.md).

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

# Kepala Desa

Kepala Desa memakai aplikasi untuk membaca keadaan desa dan memberi keputusan. Tujuannya supaya setiap persetujuan memiliki catatan siapa yang mengusulkan, siapa yang memeriksa, dan kapan diputuskan.

## Langkah kerja

Buka Pusat Komando untuk melihat insiden, aduan yang lewat tenggat, dan surat yang menunggu. Buka menu Administrasi Desa, Pelayanan Surat, lalu pilih surat berstatus diverifikasi. Baca isinya, pilih pejabat penanda tangan, kemudian tekan Setujui dan terbitkan, atau Tolak dengan alasan. Usulan perubahan penduduk diputus dengan cara yang sama pada menu Usulan Perubahan Penduduk.

![Dasbor kepala desa](../../screenshots/kepala_desa/01-dasbor.png)

![Proyek yang menunggu persetujuan](../../screenshots/kepala_desa/02-proyek.png)

![Laporan keuangan BUMDes](../../screenshots/kepala_desa/03-keuangan-bumdes.png)

![Pusat Komando desa](../../screenshots/kepala_desa/04-komando.png)

![Surat yang menunggu persetujuan](../../screenshots/kepala_desa/05-surat.png)

## Contoh kasus

Kasi Pelayanan telah memeriksa permohonan surat keterangan domisili. Kepala Desa membukanya dari lonceng pemberitahuan, mencocokkan nama dan keperluan, lalu menerbitkannya. Nomor surat dan kode QR dibuat saat itu juga, dan pemohon melihat status terbit dari halaman lacak.

## Bila ada masalah

Bila tombol persetujuan tidak muncul, suratnya belum diverifikasi petugas atau Anda sendiri yang memeriksanya. Pemeriksa dan penyetuju harus dua orang berbeda.

## Hak akses bawaan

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

Pada menu Sistem, peran ini memegang izin pengguna (lihat); wilayah (lihat); opensid (lihat); audit (lihat).


# Sekretaris Desa

Sekretaris Desa mengelola administrasi umum, produk hukum, berita, dan agenda surat. Tujuannya agar buku administrasi dapat dicetak kapan saja dari data yang sama.

## Langkah kerja

Catat surat masuk pada Agenda Surat Masuk dan Keluar, lalu buat disposisinya. Susun rancangan peraturan pada Village Legal Intelligence, Pemeriksaan Rancangan Peraturan, kemudian tekan Periksa rancangan. Tinjau setiap temuan, tekan Terima atau Tolak, dan akhiri dengan Selesai ditinjau. Buku administrasi dicetak dari menu Buku Administrasi Desa.

![Dasbor sekretaris desa](../../screenshots/sekretaris_desa/01-dasbor.png)

![Pengelolaan berita](../../screenshots/sekretaris_desa/02-berita.png)

![Formulir agenda](../../screenshots/sekretaris_desa/03-tambah-agenda.png)

![Buku administrasi desa](../../screenshots/sekretaris_desa/04-buku.png)

![Hasil pemeriksaan rancangan peraturan](../../screenshots/sekretaris_desa/05-naskah.png)

## Contoh kasus

Rancangan peraturan tentang air bersih ditandai memuat pungutan. Sekretaris Desa membaca kutipan pasalnya, menerima temuan itu, lalu membahasnya dengan bagian hukum kabupaten sebelum rancangan dibawa ke musyawarah.

## Bila ada masalah

Bila pemeriksaan menyebut belum ada regulasi pembanding, teks regulasinya belum dimuat oleh admin kabupaten. Hasil kosong dalam keadaan itu tidak berarti rancangan sudah sesuai.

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
| Smart Infrastructure | Proyek Pembangunan (tambah, edit); Progres dan Dokumentasi (tambah, edit); Pengawasan dan Evaluasi (tambah, edit) | - |
| Smart Complaint | Kategori Pengaduan (tambah, edit, hapus, verifikasi, setujui); Pengaduan (tambah, edit, hapus, verifikasi, setujui) | - |
| Partisipasi Warga | Usulan dan Aspirasi (tambah, edit, hapus, verifikasi, setujui) | Survei; Pertanyaan Survei; Musyawarah Desa |
| Smart IoT | - | Perangkat; Batas Ambang; Data Sensor; Rekap Harian Sensor |
| AI Analytics | - | Riwayat Analisis |

Pada menu Sistem, peran ini memegang izin pengguna (lihat); wilayah (lihat, edit); opensid (lihat); audit (lihat).


# Kaur Pemerintahan

Kaur Pemerintahan merawat data aparatur, wilayah dusun, tanah desa, dan usulan perubahan penduduk.

## Langkah kerja

Isi dusun, RW, dan RT lebih dahulu karena formulir lain merujuk ke sana. Catat kelahiran, kematian, kepindahan, atau kedatangan pada Usulan Perubahan Penduduk beserta tanggal peristiwanya. Data penduduk baru berubah setelah pejabat menyetujui usulan itu.

![Dasbor kaur pemerintahan](../../screenshots/kaur_pemerintahan/01-dasbor.png)

![Data aparatur](../../screenshots/kaur_pemerintahan/02-aparatur.png)

## Contoh kasus

Seorang warga pindah ke kabupaten lain. Kaur Pemerintahan mencatat usulan pindah, Kepala Desa menyetujuinya, lalu status penduduk berubah dan muncul pada Buku Mutasi Penduduk bulan itu.

## Bila ada masalah

Bila usulan tidak dapat diubah lagi, usulan itu sudah diputus. Buat usulan baru untuk perbaikannya agar riwayat lama tetap terbaca.

## Hak akses bawaan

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

Pada menu Sistem, peran ini memegang izin wilayah (lihat); opensid (lihat).


# Kaur Keuangan

Kaur Keuangan mencatat anggaran dan buku kas desa sebagai catatan pembanding. Pertanggungjawaban resmi tetap dikerjakan pada aplikasi keuangan yang ditetapkan pemerintah.

## Langkah kerja

Isi pagu pada menu Anggaran di Smart Governance, lalu catat penerimaan dan pengeluaran pada Buku Kas dan Bank Desa. Pilih jenis kas dengan benar karena kolom itu menentukan buku tempat transaksi muncul.

![Dasbor kaur keuangan](../../screenshots/kaur_keuangan/01-dasbor.png)

![Anggaran dan realisasi](../../screenshots/kaur_keuangan/02-anggaran.png)

## Contoh kasus

Pembelian alat tulis dibayar tunai. Setelah dicatat sebagai pengeluaran kas, transaksi itu tampil pada Buku Kas Umum dan saldo berjalannya ikut berubah.

## Bila ada masalah

Bila saldo berbeda dari catatan bank, periksa transaksi yang bertanggal mundur atau tercatat pada jenis kas yang keliru.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Administrasi Desa | Inventaris dan Kekayaan Desa (tambah, edit); Buku Kas dan Bank Desa (tambah, edit, hapus, verifikasi) | Agenda Surat Masuk dan Keluar |
| Smart Governance | Transparansi Anggaran (tambah, edit, hapus, verifikasi, setujui) | Perangkat Desa; Statistik Penduduk; Arsip Layanan Surat; Permohonan Surat Online; Surat Masuk; Surat Keluar; Inventaris dan Aset Desa; Agenda Desa; Berita dan Pengumuman; Galeri; Dokumen dan Regulasi |
| BUMDes | - | Profil BUMDes; Unit Usaha; Pengurus dan Karyawan; Kategori Produk; Produk; Supplier dan Pelanggan; Riwayat Pembelian; Kartu Persediaan; Bagan Akun; Jurnal Umum; Utang dan Piutang; Aset BUMDes; Pemeliharaan Aset; Pesanan Marketplace |
| Smart Infrastructure | - | Proyek Pembangunan; Progres dan Dokumentasi; Pengawasan dan Evaluasi |
| AI Analytics | - | Riwayat Analisis |


# Bendahara Desa

Bendahara Desa mencatat transaksi kas harian. Peran ini tidak menyetujui anggaran.

## Langkah kerja

Buka Administrasi Desa, Buku Kas dan Bank Desa, lalu tekan Tambah. Isi tanggal, uraian, jenis kas, arah uang, dan nilainya. Cocokkan saldo akhir hari dengan uang yang ada sebelum pulang.

![Dasbor bendahara desa](../../screenshots/bendahara_desa/01-dasbor.png)

![Buku kas dan bank desa](../../screenshots/bendahara_desa/02-kerja.png)

## Contoh kasus

Dana ditarik dari bank untuk kas tunai. Bendahara mencatatnya sebagai pengeluaran bank dan penerimaan kas, sehingga kedua buku tetap seimbang.

## Bila ada masalah

Bila salah mengisi nilai, buka barisnya dan tekan Ubah. Perubahan tersimpan pada audit log, jadi tuliskan alasannya pada uraian.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Administrasi Desa | Buku Kas dan Bank Desa (tambah, edit, hapus, verifikasi) | Agenda Surat Masuk dan Keluar; Inventaris dan Kekayaan Desa |
| Smart Governance | - | Transparansi Anggaran |


# Kaur Perencanaan

Kaur Perencanaan menyiapkan kegiatan pembangunan dari data, bukan dari perkiraan.

## Langkah kerja

Buka AI Village Advisor, Rekomendasi, untuk melihat kesenjangan terbesar, lalu terima, tunda, atau tolak setiap usulan. Kegiatan yang disepakati dicatat pada Proyek Pembangunan dengan pagu, lokasi, dan target selesai. Perbarui progresnya setiap pekan.

![Dasbor kaur perencanaan](../../screenshots/kaur_perencanaan/01-dasbor.png)

![Daftar proyek](../../screenshots/kaur_perencanaan/02-proyek.png)

## Contoh kasus

Skor akses air bersih paling rendah. Setelah musyawarah menyetujui perbaikan saluran, proyeknya dicatat dan lokasinya tampil pada peta serta halaman transparansi.

## Bila ada masalah

Rekomendasi kosong berarti penilaian SDGs atau Indeks Desa tahun itu belum terverifikasi. Lengkapi penilaiannya terlebih dahulu.

## Hak akses bawaan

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


# Kasi Pelayanan

Kasi Pelayanan menerima permohonan surat dan aduan, lalu memastikan keduanya selesai sebelum tenggat.

## Langkah kerja

Buka Pelayanan Surat. Permohonan dari portal dan loket berada dalam satu daftar. Cocokkan pemohon dengan data penduduk, periksa syaratnya, lalu simpan hasil pemeriksaan. Surat yang sesuai diteruskan kepada pejabat, sedangkan yang tidak memenuhi syarat ditolak dengan catatan yang dapat dibaca pemohon.

![Dasbor kasi pelayanan](../../screenshots/kasi_pelayanan/01-dasbor.png)

![Tindak lanjut pengaduan](../../screenshots/kasi_pelayanan/02-pengaduan.png)

![Pelayanan surat](../../screenshots/kasi_pelayanan/03-surat.png)

## Contoh kasus

Warga datang tanpa ponsel. Petugas memilih jenis surat di kolom Buat surat di loket, mencari nama pemohon, mengisi keperluan, lalu menekan Simpan permohonan. Nomor permohonannya disampaikan kepada warga.

## Bila ada masalah

Bila nama pemohon tidak ditemukan, periksa ejaannya atau cari dengan NIK lengkap 16 angka. Warga yang belum terdata perlu dimasukkan dahulu oleh petugas pendataan.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Data Penduduk | - | Penduduk |
| Administrasi Desa | Jenis dan Templat Surat (tambah, edit); Agenda Surat Masuk dan Keluar (tambah, edit) | Surat Layanan; Aparatur dan BPD |
| Smart Governance | Agenda Desa (tambah, edit); Berita dan Pengumuman (tambah, edit); Galeri (tambah, edit); Dokumen dan Regulasi (tambah, edit) | Perangkat Desa; Statistik Penduduk; Arsip Layanan Surat; Permohonan Surat Online; Surat Masuk; Surat Keluar; Inventaris dan Aset Desa; Transparansi Anggaran |
| Smart Education | - | Sekolah; Data Kelas (Agregat); Jadwal Distribusi MBG |
| Smart Complaint | Kategori Pengaduan (tambah, edit, hapus, verifikasi, setujui); Pengaduan (tambah, edit, hapus, verifikasi, setujui) | - |
| AI Analytics | - | Riwayat Analisis |


# Kepala Dusun

Kepala Dusun melaporkan peristiwa di dusunnya, yaitu perubahan penduduk, insiden, dan aduan.

## Langkah kerja

Buka Usulan Perubahan Penduduk dan tekan Tambah untuk kelahiran, kematian, kepindahan, atau kedatangan. Buka Peringatan Dini, Insiden, untuk melaporkan banjir, pohon tumbang, atau gangguan lain beserta lokasinya.

![Dasbor kepala dusun](../../screenshots/kepala_dusun/01-dasbor.png)

![Usulan perubahan penduduk dari dusun](../../screenshots/kepala_dusun/02-kerja.png)

## Contoh kasus

Jalan dusun tergenang setelah hujan. Kepala Dusun mencatat insiden banjir bertingkat waspada, dan petugas desa menerimanya melalui pemberitahuan.

## Bila ada masalah

Bila insiden terlanjur dicatat dengan tingkat yang salah, hubungi operator desa. Jangan membuat laporan kedua untuk kejadian yang sama.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Peringatan Dini | Insiden (tambah) | - |
| Administrasi Desa | Usulan Perubahan Penduduk (tambah) | Dusun, RW, dan RT |
| Smart Governance | - | Agenda Desa |
| Smart GIS | - | Objek Peta |
| Smart Complaint | - | Pengaduan |


# Badan Permusyawaratan Desa

Anggota Badan Permusyawaratan Desa membaca bahan musyawarah, produk hukum, anggaran, dan kemajuan pembangunan sebagai bahan pengawasan.

## Langkah kerja

Buka Produk Hukum Desa untuk membaca rancangan dan tahapnya, lalu Notulen dan Berita Acara untuk hasil rapat. Anggaran serta proyek dapat dibaca dari Smart Governance dan Smart Infrastructure.

![Dasbor bpd](../../screenshots/bpd/01-dasbor.png)

![Produk hukum yang dibahas BPD](../../screenshots/bpd/02-kerja.png)

## Contoh kasus

Menjelang rapat, anggota BPD membuka rancangan peraturan, membaca temuan pemeriksaan, dan mencatat pasal yang perlu ditanyakan kepada pemerintah desa.

## Bila ada masalah

Data penduduk perorangan memang tidak tersedia untuk peran ini. Mintalah data jumlah kepada sekretaris desa bila diperlukan.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Administrasi Desa | Produk Hukum Desa (verifikasi); Notulen dan Berita Acara (tambah, edit) | Aparatur dan BPD |
| Village Legal Intelligence | Pemeriksaan Rancangan Peraturan (verifikasi) | Basis Data Regulasi; Hubungan Antarregulasi |
| SDGs Desa | - | Versi Instrumen SDGs; Tujuan SDGs Desa; Indikator SDGs Desa; Riwayat Penilaian SDGs; Target Desa |
| IDM dan Indeks Desa | - | Jenis Indeks; Versi Metodologi; Dimensi Indeks; Pertanyaan dan Indikator; Riwayat Penilaian Indeks |
| AI Village Advisor | - | Daftar Rekomendasi; Skenario Tersimpan |
| Smart Governance | - | Transparansi Anggaran; Agenda Desa |
| Smart Infrastructure | - | Proyek Pembangunan; Progres dan Dokumentasi; Pengawasan dan Evaluasi |
| Smart Complaint | - | Pengaduan |
| Partisipasi Warga | Musyawarah Desa (tambah, edit) | Survei; Pertanyaan Survei; Usulan dan Aspirasi |


# Petugas Pendataan

Petugas Pendataan mencatat keluarga dan penduduk serta memperbaiki data yang kurang lengkap.

## Langkah kerja

Buat keluarga dengan nomor KK, lalu tambahkan anggotanya pada menu Penduduk. Untuk data banyak, unduh contoh berkas pada halaman impor, isi, unggah, dan periksa pratinjaunya sebelum menyimpan. Kasus mutu data yang ditugaskan kepada Anda ada di Community Data Quality.

![Dasbor petugas pendataan](../../screenshots/petugas_pendataan/01-dasbor.png)

![Daftar penduduk dengan NIK disamarkan](../../screenshots/petugas_pendataan/02-kerja.png)

## Contoh kasus

Seorang penduduk muncul sebagai dugaan ganda. Petugas membandingkan kedua catatan dengan kartu keluarga, melampirkan bukti, lalu mengusulkan perbaikannya.

## Bila ada masalah

Pesan NIK sudah terdaftar berarti orang itu sudah ada, mungkin dengan ejaan nama lain. Cari dengan NIK lengkap sebelum menambah data baru.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Data Penduduk | Keluarga (tambah, edit); Penduduk (tambah, edit); Dokumen Penduduk (tambah, edit) | - |
| Administrasi Desa | Usulan Perubahan Penduduk (tambah, edit) | - |
| Community Data Quality | - | Temuan Validasi; Kasus Kualitas Data |


# Petugas SDGs Desa

Petugas SDGs Desa menyusun penilaian SDGs dan Indeks Desa untuk satu tahun.

## Langkah kerja

Buat penilaian baru, pilih versi instrumen, lalu isi nilai setiap indikator beserta sumber datanya. Unggah bukti dan ajukan untuk verifikasi. Skor yang dihitung aplikasi diberi label internal.

![Dasbor petugas sdgs](../../screenshots/petugas_sdgs/01-dasbor.png)

![Dasbor SDGs Desa](../../screenshots/petugas_sdgs/02-kerja.png)

## Contoh kasus

Nilai resmi dari kementerian sudah terbit. Petugas memasukkannya sebagai jenis Resmi dengan tautan sumbernya, dan penilaian internal tetap tersimpan terpisah.

## Bila ada masalah

Indikator yang belum memiliki data dibiarkan kosong. Jangan mengisinya dengan nol karena nol berarti hasil ukurnya memang nol.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Community Data Quality | - | Nilai Kualitas Data |
| SDGs Desa | Versi Instrumen SDGs (tambah, edit); Tujuan SDGs Desa (tambah, edit); Indikator SDGs Desa (tambah, edit); Target Desa (tambah, edit) | Riwayat Penilaian SDGs |
| IDM dan Indeks Desa | Jenis Indeks (tambah, edit); Versi Metodologi (tambah, edit); Dimensi Indeks (tambah, edit); Pertanyaan dan Indikator (tambah, edit) | Riwayat Penilaian Indeks |
| Pemeringkatan Desa | - | Kawasan dan Kelompok Pembanding; Hasil Pemeringkatan; Peringkat Desa |
| AI Village Advisor | - | Daftar Rekomendasi; Skenario Tersimpan |


# Petugas Pertanian

Petugas Pertanian mendata petani, lahan, musim tanam, hama, dan panen.

## Langkah kerja

Daftarkan petani dan lahannya, buat data tanam, lalu catat realisasi panen. Panen yang diserahkan ke lumbung dapat dipilih sebagai asal batch sehingga asal pangannya dapat ditelusuri.

![Dasbor petugas pertanian](../../screenshots/petugas_pertanian/01-dasbor.png)

![Musim tanam](../../screenshots/petugas_pertanian/02-tanam.png)

![Rincian tanam](../../screenshots/petugas_pertanian/03-rincian-tanam.png)

## Contoh kasus

Serangan wereng ditemukan di dua petak. Petugas mencatat hama pada data tanam dan membuat insiden agar kelompok tani lain mendapat peringatan.

## Bila ada masalah

Prediksi panen yang menjawab data belum cukup memerlukan lebih banyak periode panen. Tambahkan catatan nyata dan jangan membuat data perkiraan.

## Hak akses bawaan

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


# Ketua Kelompok Tani

Ketua Kelompok Tani mencatat anggota, lahan, tanam, dan panen kelompoknya.

## Langkah kerja

Buka Smart Farming, perbarui data petani, lalu catat tanam dan panen. Harga pangan dan stok lumbung dapat dibaca untuk menentukan waktu menjual.

![Dasbor ketua kelompok tani](../../screenshots/ketua_kelompok_tani/01-dasbor.png)

![Catatan panen](../../screenshots/ketua_kelompok_tani/02-panen.png)

## Contoh kasus

Lima anggota panen dalam sepekan. Ketua mencatat panen setiap petak dengan berat dan mutunya, sehingga laporan kelompok langsung terisi.

## Bila ada masalah

Lahan yang tidak muncul pada pilihan belum terhubung dengan petaninya. Buka data lahan dan isi petani pengelola.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Data Referensi | - | Komoditas Pangan |
| Smart Farming | Kelompok Tani (tambah, edit); Petani (tambah, edit); Lahan Pertanian (tambah, edit); Musim Tanam (tambah, edit); Realisasi Panen (tambah, edit); Sarana Produksi dan Biaya (tambah, edit); Pemantauan Hama (tambah, edit); Catatan Cuaca (tambah, edit) | - |
| Ketahanan Pangan | - | Harga Pangan |
| Lumbung Pangan | - | Batch Stok |
| Smart GIS | - | Objek Peta |
| Smart Complaint | Pengaduan (tambah) | Kategori Pengaduan |


# Pengelola Lumbung Pangan

Pengelola Lumbung mengatur stok pangan dari barang masuk sampai keluar.

## Langkah kerja

Buka Lumbung Pangan, Transaksi Stok. Pilih Barang masuk, Barang keluar, atau Transfer, lalu isi jumlahnya. Aplikasi memilih batch sesuai metode FIFO atau FEFO. Cetak label batch yang memuat kode QR asal pangan.

![Dasbor pengelola lumbung](../../screenshots/pengelola_lumbung/01-dasbor.png)

![Penerimaan, pengeluaran, dan pemindahan stok](../../screenshots/pengelola_lumbung/02-lumbung.png)

![Batch stok dan kedaluwarsa](../../screenshots/pengelola_lumbung/03-batch.png)

## Contoh kasus

Pembeli ingin mengetahui asal beras. Kode QR pada label membuka halaman yang menampilkan komoditas, tanggal masuk, dan batas simpannya tanpa nama petani.

## Bila ada masalah

Barang keluar yang ditolak berarti jumlahnya melebihi sisa stok. Periksa kartu stok sebelum mencatat penyesuaian.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Data Referensi | - | Komoditas Pangan |
| Smart Farming | - | Kelompok Tani; Petani; Lahan Pertanian; Musim Tanam; Realisasi Panen; Sarana Produksi dan Biaya; Pemantauan Hama; Catatan Cuaca |
| Ketahanan Pangan | Kebutuhan Pangan (tambah, edit); Harga Pangan (tambah, edit); Distribusi Pangan (tambah, edit); Survei Konsumsi (tambah, edit) | - |
| Lumbung Pangan | Gudang (tambah, edit, hapus, verifikasi, setujui); Pemasok dan Penerima (tambah, edit, hapus, verifikasi, setujui); Batas Stok (tambah, edit, hapus, verifikasi, setujui) | Batch Stok; Kartu Stok |
| Smart IoT | - | Perangkat; Batas Ambang; Data Sensor; Rekap Harian Sensor |
| AI Analytics | - | Riwayat Analisis |


# Petugas Gudang

Petugas Gudang mencatat barang masuk dan keluar di lokasi.

## Langkah kerja

Buka Transaksi Stok, pilih gudang dan komoditas, lalu isi jumlah serta tanggal kedaluwarsanya. Periksa batch yang mendekati batas simpan setiap awal pekan.

![Dasbor petugas gudang](../../screenshots/petugas_gudang/01-dasbor.png)

![Penerimaan dan pengeluaran stok](../../screenshots/petugas_gudang/02-kerja.png)

## Contoh kasus

Telur datang dengan kedaluwarsa sembilan hari lagi. Setelah tanggalnya diisi, batch itu dikeluarkan lebih dahulu daripada batch yang masa simpannya lebih panjang.

## Bila ada masalah

Salah mencatat jumlah diperbaiki lewat transaksi penyesuaian oleh pengelola lumbung, bukan dengan menghapus transaksi lama.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Data Referensi | - | Komoditas Pangan |
| Lumbung Pangan | Gudang (tambah, edit); Pemasok dan Penerima (tambah, edit); Batas Stok (tambah, edit) | Batch Stok; Kartu Stok |
| Smart IoT | - | Perangkat |


# Pengelola BUMDes

Pengelola BUMDes mengatur unit usaha, produk, pembelian, dan persediaan.

## Langkah kerja

Lengkapi unit usaha dan produk, lalu catat pembelian barang. Pembelian menambah stok dan membentuk jurnal. Baca laba rugi setiap akhir bulan pada menu Keuangan.

![Dasbor pengelola BUMDes](../../screenshots/pengelola_bumdes/01-dasbor.png)

![Pembelian persediaan](../../screenshots/pengelola_bumdes/02-pembelian.png)

![Produk dan stok](../../screenshots/pengelola_bumdes/03-produk.png)

![Unit usaha BUMDes](../../screenshots/pengelola_bumdes/04-unit-usaha.png)

## Contoh kasus

Stok beras mendekati batas minimum. Pengelola membuat pembelian baru dari pemasok, dan stok kasir bertambah setelah pembelian disimpan.

## Bila ada masalah

Harga pokok yang tampak janggal biasanya berasal dari harga beli yang salah satuan. Periksa pembelian terakhir produk itu.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Data Referensi | - | Komoditas Pangan |
| Lumbung Pangan | - | Gudang; Pemasok dan Penerima; Batas Stok; Batch Stok; Kartu Stok |
| BUMDes | Profil BUMDes (tambah, edit, hapus, verifikasi, setujui); Unit Usaha (tambah, edit, hapus, verifikasi, setujui); Pengurus dan Karyawan (tambah, edit, hapus, verifikasi, setujui); Kategori Produk (tambah, edit, hapus, verifikasi, setujui); Produk (tambah, edit, hapus, verifikasi, setujui); Supplier dan Pelanggan (tambah, edit, hapus, verifikasi, setujui); Bagan Akun (tambah, edit, hapus, verifikasi, setujui); Aset BUMDes (tambah, edit, hapus, verifikasi, setujui); Pemeliharaan Aset (tambah, edit, hapus, verifikasi, setujui) | Riwayat Pembelian; Kartu Persediaan; Jurnal Umum; Utang dan Piutang; Pesanan Marketplace |
| Smart POS | - | Shift Kasir; Transaksi Penjualan |
| Smart UMKM | - | Pelaku UMKM; Produk UMKM; Promosi; Penjualan dan Pesanan |
| AI Analytics | - | Riwayat Analisis |


# Bendahara BUMDes

Bendahara BUMDes mengawasi kas, piutang, utang, dan laporan keuangan unit usaha.

## Langkah kerja

Buka BUMDes, Kas, untuk mencatat pemasukan dan pengeluaran di luar penjualan. Cocokkan kas kasir dengan catatan shift, kemudian periksa neraca dan arus kas.

![Dasbor bendahara](../../screenshots/bendahara_bumdes/01-dasbor.png)

![Laba rugi, neraca, dan arus kas](../../screenshots/bendahara_bumdes/02-keuangan.png)

![Kas masuk, kas keluar, dan pelunasan](../../screenshots/bendahara_bumdes/03-kas.png)

## Contoh kasus

Pelanggan melunasi piutang. Bendahara mencatat pelunasannya sehingga kas bertambah dan saldo piutang berkurang.

## Bila ada masalah

Jurnal tidak dapat dihapus. Kesalahan dibetulkan dengan jurnal pembalik supaya jejaknya tetap ada.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| BUMDes | Profil BUMDes (tambah, edit); Unit Usaha (tambah, edit); Pengurus dan Karyawan (tambah, edit); Kategori Produk (tambah, edit); Produk (tambah, edit); Supplier dan Pelanggan (tambah, edit); Bagan Akun (tambah, edit); Aset BUMDes (tambah, edit); Pemeliharaan Aset (tambah, edit) | Riwayat Pembelian; Kartu Persediaan; Jurnal Umum; Utang dan Piutang; Pesanan Marketplace |
| Smart POS | - | Shift Kasir; Transaksi Penjualan |
| AI Analytics | - | Riwayat Analisis |


# Kasir BUMDes

Kasir melayani penjualan dan bertanggung jawab atas uang tunai selama satu shift.

## Langkah kerja

Buka shift dengan modal awal, pilih produk atau pindai barcode, lalu pilih cara bayar dan cetak struk. Tutup shift dengan menghitung uang yang ada di laci.

![Dasbor kasir](../../screenshots/kasir_bumdes/01-dasbor.png)

![Keranjang belanja pada layar kasir](../../screenshots/kasir_bumdes/02-kasir.png)

![Laporan penjualan](../../screenshots/kasir_bumdes/03-laporan.png)

![Struk penjualan](../../screenshots/kasir_bumdes/04-struk.png)

## Contoh kasus

Pembeli mengembalikan barang rusak. Kasir membuka struknya dan meminta pengelola memproses retur agar stok dan kas ikut diperbaiki.

## Bila ada masalah

Selisih kas saat tutup shift harus dicatat apa adanya beserta keterangannya. QRIS dan transfer dicatat manual setelah uang benar-benar masuk.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| BUMDes | Supplier dan Pelanggan (tambah, edit) | Unit Usaha; Produk; Pesanan Marketplace |
| Smart POS | - | Shift Kasir; Transaksi Penjualan |


# Petugas Posyandu

Petugas Posyandu mencatat jadwal, balita, ibu hamil, dan hasil ukur.

## Langkah kerja

Pilih jadwal, buka data balita, lalu isi berat dan tinggi badan beserta cara ukurnya. Grafik pertumbuhan muncul setelah data disimpan.

![Dasbor petugas Posyandu](../../screenshots/petugas_posyandu/01-dasbor.png)

![Formulir penimbangan](../../screenshots/petugas_posyandu/02-periksa.png)

![Grafik pertumbuhan anak](../../screenshots/petugas_posyandu/03-anak.png)

## Contoh kasus

Berat seorang anak tidak naik dua kali penimbangan. Petugas memberi catatan dan menyampaikannya kepada tenaga kesehatan, bukan menyimpulkan penyakitnya.

## Bila ada masalah

Hasil ukur yang ditolak biasanya salah satuan. Tulis berat dalam kilogram dan tinggi dalam sentimeter.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Smart Governance | - | Agenda Desa |
| Smart Posyandu | Posyandu (tambah, edit); Kader (tambah, edit); Jadwal Posyandu (tambah, edit); Bayi dan Balita (tambah, edit); Pemeriksaan Balita (tambah, edit); Imunisasi (tambah, edit); Pemberian Makanan Tambahan (tambah, edit) | - |
| Smart Health | Fasilitas Kesehatan (tambah, edit); Ibu Hamil dan Menyusui (tambah, edit); Pemeriksaan Ibu (tambah, edit); Rujukan (tambah, edit); Riwayat Intervensi (tambah, edit) | - |


# Tenaga Kesehatan

Tenaga Kesehatan meninjau hasil ukur yang ditandai dan membuat rujukan.

## Langkah kerja

Buka Pantauan, periksa daftar yang memerlukan tinjauan, lalu catat hasil pemeriksaan dan rujukannya. Setiap pembukaan data kesehatan tercatat pada audit log.

![Dasbor tenaga kesehatan](../../screenshots/tenaga_kesehatan/01-dasbor.png)

![Hasil ukur yang perlu ditinjau](../../screenshots/tenaga_kesehatan/02-pantauan.png)

## Contoh kasus

Seorang balita ditandai pendek menurut umur. Tenaga kesehatan mengukur ulang sebelum menentukan tindak lanjut karena salah ukur sering terjadi.

## Bila ada masalah

Tanda dari aplikasi adalah penapisan awal dan tidak menggantikan diagnosis.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Smart Governance | - | Agenda Desa |
| Smart Posyandu | Posyandu (tambah, edit, hapus, verifikasi, setujui); Kader (tambah, edit, hapus, verifikasi, setujui); Jadwal Posyandu (tambah, edit, hapus, verifikasi, setujui); Bayi dan Balita (tambah, edit, hapus, verifikasi, setujui); Pemeriksaan Balita (tambah, edit, hapus, verifikasi, setujui); Imunisasi (tambah, edit, hapus, verifikasi, setujui); Pemberian Makanan Tambahan (tambah, edit, hapus, verifikasi, setujui) | - |
| Smart Health | Fasilitas Kesehatan (tambah, edit, hapus, verifikasi, setujui); Ibu Hamil dan Menyusui (tambah, edit, hapus, verifikasi, setujui); Pemeriksaan Ibu (tambah, edit, hapus, verifikasi, setujui); Rujukan (tambah, edit, hapus, verifikasi, setujui); Riwayat Intervensi (tambah, edit, hapus, verifikasi, setujui) | - |


# Pengelola Dapur MBG

Pengelola Dapur merencanakan menu dan mengawasi produksi makanan sekolah.

## Langkah kerja

Susun menu dan komposisinya, hitung kebutuhan bahan, catat penerimaan bahan, lalu mulai produksi. Papan Operasional menampilkan batas waktu konsumsi.

![Dasbor pengelola dapur MBG](../../screenshots/pengelola_dapur/01-dasbor.png)

![Papan produksi dan batas waktu konsumsi](../../screenshots/pengelola_dapur/02-papan.png)

![Rincian menu dan komposisinya](../../screenshots/pengelola_dapur/03-menu.png)

## Contoh kasus

Produksi melewati batas empat jam. Papan berubah merah dan pengelola menahan makanan itu, kemudian mencatat alasannya.

## Bila ada masalah

Kandungan gizi yang belum lengkap menandakan ada bahan tanpa nilai gizi. Lengkapi data komoditasnya.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Data Referensi | - | Komoditas Pangan |
| Lumbung Pangan | - | Gudang; Pemasok dan Penerima; Batas Stok; Batch Stok; Kartu Stok |
| Smart Education | - | Sekolah; Data Kelas (Agregat); Jadwal Distribusi MBG |
| Smart MBG | Dapur MBG / SPPG (tambah, edit, hapus, verifikasi, setujui); Petugas Dapur (tambah, edit, hapus, verifikasi, setujui); Pemasok Bahan (tambah, edit, hapus, verifikasi, setujui); Menu (tambah, edit, hapus, verifikasi, setujui); Komposisi Menu (tambah, edit, hapus, verifikasi, setujui); Penerimaan Bahan (tambah, edit, hapus, verifikasi, setujui); Produksi (tambah, edit, hapus, verifikasi, setujui); Evaluasi Makanan (tambah, edit, hapus, verifikasi, setujui) | Aturan Keamanan Pangan; Surat Jalan |
| AI Analytics | - | Riwayat Analisis |


# Operator SPPG

Operator SPPG menjalankan pencatatan harian dapur, mulai dari bahan, suhu, sampai surat jalan.

## Langkah kerja

Tekan Catat produksi, isi jumlah porsi serta waktu matang, dan perbarui suhu. Buat surat jalan untuk setiap sekolah sebelum makanan berangkat.

![Dasbor operator sppg](../../screenshots/operator_sppg/01-dasbor.png)

![Papan produksi harian](../../screenshots/operator_sppg/02-kerja.png)

## Contoh kasus

Dua sekolah meminta porsi berbeda. Operator membuat dua surat jalan dari satu produksi dan jumlah totalnya diperiksa aplikasi.

## Bila ada masalah

Surat jalan ditolak bila jumlahnya melebihi porsi yang diproduksi. Periksa jumlah pada produksi.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Data Referensi | - | Komoditas Pangan |
| Smart Education | - | Sekolah |
| Smart MBG | Dapur MBG / SPPG (tambah, edit); Petugas Dapur (tambah, edit); Pemasok Bahan (tambah, edit); Menu (tambah, edit); Komposisi Menu (tambah, edit); Penerimaan Bahan (tambah, edit); Produksi (tambah, edit); Evaluasi Makanan (tambah, edit) | Aturan Keamanan Pangan; Surat Jalan |


# Petugas Distribusi MBG

Petugas Distribusi mengantar makanan dan memastikan sekolah menerimanya.

## Langkah kerja

Buka surat jalan hari itu, ubah statusnya saat berangkat, lalu cetak surat jalannya bila diperlukan. Pengiriman selesai setelah sekolah mengisi jumlah porsi, suhu, dan keputusan penerimaan.

![Dasbor petugas distribusi](../../screenshots/petugas_distribusi/01-dasbor.png)

![Surat jalan](../../screenshots/petugas_distribusi/02-surat-jalan.png)

![Cetakan surat jalan](../../screenshots/petugas_distribusi/03-cetak.png)

## Contoh kasus

Jalan utama tertutup sehingga pengiriman terlambat. Petugas menulis keterangan agar sekolah dan dapur mengetahui sebabnya.

## Bila ada masalah

Bila surat jalan tidak muncul, tanggal atau dapurnya keliru. Mintalah operator SPPG memeriksanya.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Smart Education | - | Sekolah |
| Smart MBG | - | Dapur MBG / SPPG; Menu; Produksi; Surat Jalan |


# Administrator Sekolah

Administrator Sekolah mencatat jumlah siswa dan menerima makanan.

## Langkah kerja

Perbarui jumlah siswa setiap awal bulan. Saat makanan tiba, buka surat jalan, hitung porsi, periksa suhu dan kondisinya, lalu simpan penerimaan.

![Dasbor administrator sekolah](../../screenshots/admin_sekolah/01-dasbor.png)

![Penerimaan makanan di sekolah](../../screenshots/admin_sekolah/02-penerimaan.png)

## Contoh kasus

Dari 103 porsi, dua kotak rusak. Sekolah mencatat 101 porsi baik dan menjelaskan kerusakannya supaya dapur dapat memperbaiki kemasan.

## Bila ada masalah

Jangan membagikan makanan yang melewati batas waktu konsumsi walaupun tampak baik. Hubungi pengelola dapur.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Smart Education | Sekolah (tambah, edit); Data Kelas (Agregat) (tambah, edit); Jadwal Distribusi MBG (tambah, edit) | - |
| Pendidikan dan Perpustakaan | Kegiatan Literasi (tambah, edit); Guru dan Tenaga Pendidik (tambah, edit) | Koleksi Buku |
| Smart MBG | Evaluasi Makanan (tambah, edit) | Menu; Surat Jalan |
| Smart Complaint | Pengaduan (tambah) | Kategori Pengaduan |


# Pelaku UMKM

Pelaku UMKM memasarkan produknya pada halaman pasar desa dan menerima pesanan.

## Langkah kerja

Lengkapi profil usaha, tambahkan produk beserta foto dan harga, lalu nyalakan Tampil di katalog. Pesanan dari portal muncul pada daftar penjualan.

![Dasbor pelaku UMKM](../../screenshots/pelaku_umkm/01-dasbor.png)

![Produk UMKM](../../screenshots/pelaku_umkm/02-produk.png)

## Contoh kasus

Pembeli memesan keripik dari portal. Pemilik usaha menghubungi pembeli, menyepakati pembayaran, dan memperbarui status pesanan.

## Bila ada masalah

Produk yang tidak muncul di portal biasanya belum diberi tanda Tampil di katalog atau usahanya belum diverifikasi desa.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Smart UMKM | Pelaku UMKM (tambah, edit); Produk UMKM (tambah, edit); Promosi (tambah, edit); Penjualan dan Pesanan (tambah, edit) | - |
| Smart Complaint | Pengaduan (tambah) | Kategori Pengaduan |


# Pengelola Perpustakaan Desa

Pengelola Perpustakaan Desa mengatur koleksi, anggota, peminjaman, dan kegiatan literasi.

## Langkah kerja

Tambahkan buku beserta jumlah eksemplarnya, daftarkan anggota, lalu buat peminjaman. Saat buku kembali, buka peminjamannya dan tekan Buku dikembalikan.

![Dasbor pustakawan](../../screenshots/pustakawan/01-dasbor.png)

![Peminjaman buku](../../screenshots/pustakawan/02-kerja.png)

## Contoh kasus

Satu buku memiliki dua eksemplar dan keduanya sedang dipinjam. Aplikasi menolak peminjaman ketiga sampai salah satunya kembali.

## Bila ada masalah

Untuk mencari pinjaman lewat tenggat, saring status dipinjam lalu urutkan menurut tanggal jatuh tempo.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Pendidikan dan Perpustakaan | Koleksi Buku (tambah, edit, hapus, verifikasi, setujui); Anggota Perpustakaan (tambah, edit, hapus, verifikasi, setujui); Peminjaman Buku (tambah, edit, hapus, verifikasi, setujui); Kegiatan Literasi (tambah, edit, hapus, verifikasi, setujui) | - |


# Operator IoT

Operator IoT mendaftarkan sensor, mengatur ambang, dan merawat perangkat.

## Langkah kerja

Daftarkan perangkat, terbitkan token, lalu salin token itu ke alatnya karena hanya ditampilkan sekali. Atur batas ambang dan catat kalibrasi pada Pemeliharaan Perangkat.

![Dasbor operator iot](../../screenshots/operator_iot/01-dasbor.png)

![Pemantauan sensor](../../screenshots/operator_iot/02-kerja.png)

## Contoh kasus

Suhu gudang melewati batas. Pemberitahuan masuk, operator memeriksa kipas, lalu mencatat tindakannya.

## Bila ada masalah

Perangkat berstatus luring berarti tidak ada kiriman dalam jangka waktu yang diharapkan. Periksa daya, jaringan, dan token.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Peringatan Dini | Insiden (tambah, edit, verifikasi); Aturan dan Ambang (tambah, edit, verifikasi) | - |
| Lumbung Pangan | - | Gudang |
| Smart GIS | - | Objek Peta |
| Smart IoT | Perangkat (tambah, edit, hapus, verifikasi, setujui); Batas Ambang (tambah, edit, hapus, verifikasi, setujui) | Data Sensor; Rekap Harian Sensor |


# Operator GIS

Operator GIS merawat batas wilayah dan objek pada peta desa.

## Langkah kerja

Buka Peta Desa, gambar titik, garis, atau bidang, lalu isi nama dan kategorinya. Berkas GeoJSON, KML, dan CSV dapat diimpor, sedangkan hasilnya dapat diekspor.

![Dasbor operator gis](../../screenshots/operator_gis/01-dasbor.png)

![Peta desa](../../screenshots/operator_gis/02-kerja.png)

## Contoh kasus

Batas dusun tersedia dalam KML. Operator mengimpornya, memeriksa posisinya terhadap sungai, lalu menyimpannya.

## Bila ada masalah

Peta tanpa latar menandakan internet terputus. Objek desa tetap dapat dibaca. Batas pada aplikasi tidak menggantikan penetapan batas resmi.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Administrasi Desa | Dusun, RW, dan RT (tambah, edit) | Tanah Kas Desa dan Tanah di Desa |
| Smart GIS | Objek Peta (tambah, edit, hapus, verifikasi, setujui) | - |
| Smart Infrastructure | - | Proyek Pembangunan |


# Masyarakat

Warga memakai portal desa untuk membaca informasi, meminta surat, menyampaikan aduan atau usulan, dan mengikuti survei. Sebagian besar layanan tidak memerlukan akun.

## Langkah kerja

Buka portal desa, pilih Layanan, lalu pilih jenis surat dan lengkapi isiannya. Simpan nomor permohonan serta kode lacak. Keaslian surat yang sudah terbit dapat diperiksa dengan memindai kode QR pada surat.

![Dasbor warga](../../screenshots/masyarakat/01-dasbor.png)

![Formulir pengaduan](../../screenshots/masyarakat/02-pengaduan.png)

![Permohonan surat dari portal](../../screenshots/masyarakat/03-surat.png)

![Usulan dan survei warga](../../screenshots/masyarakat/04-partisipasi.png)

## Contoh kasus

Seorang warga memerlukan surat keterangan usaha. Permohonan dikirim dari rumah, statusnya diperiksa dengan kode lacak, dan warga datang ke kantor hanya untuk mengambil surat.

## Bila ada masalah

Kode lacak yang hilang tidak ditampilkan ulang di portal. Datanglah ke kantor desa dengan kartu identitas.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| BUMDes | - | Pesanan Marketplace |
| Smart Complaint | Pengaduan (tambah) | Kategori Pengaduan |


# Peneliti

Peneliti membaca data jumlah dan indikator tanpa data perorangan.

## Langkah kerja

Buka Laporan, pilih jenis data, atur rentang tahun, lalu unduh Excel atau CSV. Catat versi aplikasi dan tanggal unduhan pada metodologi penelitian.

![Dasbor peneliti](../../screenshots/peneliti/01-dasbor.png)

![Laporan agregat untuk penelitian](../../screenshots/peneliti/02-kerja.png)

## Contoh kasus

Peneliti membandingkan skor Indeks Desa antarwilayah dan memisahkan skor resmi dari skor internal sebelum menganalisisnya.

## Bila ada masalah

Data kosong berarti belum tersedia. Jangan menggantinya dengan nol saat mengolah data.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Community Data Quality | - | Nilai Kualitas Data |
| Data Referensi | - | Komoditas Pangan |
| Village Legal Intelligence | - | Basis Data Regulasi; Hubungan Antarregulasi |
| SDGs Desa | - | Versi Instrumen SDGs; Tujuan SDGs Desa; Indikator SDGs Desa; Riwayat Penilaian SDGs; Target Desa |
| IDM dan Indeks Desa | - | Jenis Indeks; Versi Metodologi; Dimensi Indeks; Pertanyaan dan Indikator; Riwayat Penilaian Indeks |
| Pemeringkatan Desa | - | Kawasan dan Kelompok Pembanding; Hasil Pemeringkatan; Peringkat Desa |
| AI Analytics | - | Riwayat Analisis |


# Analis Data

Analis Data mengolah angka gabungan untuk bahan kebijakan.

## Langkah kerja

Buka Pemeringkatan, IDM dan Indeks Desa, atau Laporan, pilih tahun dan jenis skor, lalu unduh datanya. Kartu Model menjelaskan data latih, metode, dan galat setiap prediksi.

![Dasbor analis data](../../screenshots/analis_data/01-dasbor.png)

![Pemeringkatan desa](../../screenshots/analis_data/02-kerja.png)

## Contoh kasus

Analis menemukan galat prediksi penjualan mendekati 43 persen dan mencantumkannya pada laporan agar pembaca tidak menganggap prediksi itu pasti.

## Bila ada masalah

Bila dua laporan berbeda, periksa apakah salah satunya memakai skor resmi dan yang lain memakai skor internal.

## Hak akses bawaan

| Modul | Dapat mengelola | Hanya melihat |
|---|---|---|
| Peringatan Dini | - | Insiden; Aturan dan Ambang |
| Community Data Quality | - | Nilai Kualitas Data |
| Data Referensi | - | Komoditas Pangan |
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

Pada menu Sistem, peran ini memegang izin wilayah (lihat, ekspor).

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
