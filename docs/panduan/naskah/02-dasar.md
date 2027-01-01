# Dasar pemakaian

Bagian ini berlaku untuk semua peran. Buka alamat aplikasi, tekan Masuk, lalu isi nama pengguna dan kata sandi. Akun baru diminta mengganti kata sandi saat pertama kali masuk. Setelah beberapa kali salah, akun terkunci sementara.

![Halaman masuk](../../screenshots/portal/09-masuk.png)

Menu di sebelah kiri hanya memuat bagian yang boleh dibuka peran Anda. Bagian atas memuat pemilih desa untuk admin wilayah, tautan portal, pengalih mode terang dan gelap, lonceng pemberitahuan, dan menu profil. Pada ponsel, menu kiri dibuka lewat tombol bergaris tiga.

Setiap halaman daftar bekerja dengan cara yang sama. Saring data lewat pilihan di atas tabel, ketik kata pada kotak Cari, dan tekan judul kolom untuk mengurutkan. Tekan nama yang bergaris bawah untuk membuka rinciannya. Tombol Tambah membuka formulir. Isian bertanda bintang wajib diisi. Tombol Ubah dan Hapus berada di halaman rincian, dan penghapusan selalu meminta persetujuan. Data yang dihapus hilang dari layar tetapi barisnya masih tersimpan di basis data. Belum ada tombol untuk mengembalikannya, jadi periksa sekali lagi sebelum menghapus.

![Contoh halaman daftar](../../screenshots/operator_desa/02-daftar-petani.png)

Tombol Laporan membuka halaman yang dapat disaring, dicetak, dan diunduh sebagai PDF, Excel, atau CSV. Peran yang tidak memiliki izin ekspor hanya melihat hasilnya.

# Panduan superadmin

Superadmin menyiapkan aplikasi untuk semua desa. Pekerjaan pertamanya adalah melengkapi wilayah, membuat akun, dan mengatur cadangan.

{{gambar superadmin}}

Untuk menambah desa, buka Wilayah, masuk ke provinsi, kabupaten, lalu kecamatan, kemudian isi kode dan nama desa. Setelah itu buka Identitas desa untuk melengkapi alamat, visi, logo, dan koordinat.

Untuk membuat akun, buka Pengguna, tekan Tambah, lalu pilih peran. Peran tingkat desa wajib memiliki desa, sedangkan peran tingkat wilayah wajib memiliki kecamatan, kabupaten, atau provinsi. Isian Batasi pada membatasi akun ke satu sekolah atau satu unit usaha. Berikan kata sandi awal secara langsung kepada pemiliknya.

Untuk membuat peran baru, buka Peran dan izin, isi nama dan tingkatnya, lalu tekan Buat peran. Tekan Atur izin dan centang tindakan yang diperbolehkan. Terdapat delapan tindakan, yaitu lihat, tambah, edit, hapus, verifikasi, setujui, laporan, dan ekspor. Berikan izin seperlunya, terutama untuk Posyandu dan Health.

Menu Modul mematikan modul untuk semua desa tanpa menghapus datanya. Menu Pengaturan mengubah nama, logo, warna, kontak, dan saluran pemberitahuan. Audit log mencatat siapa mengubah apa, termasuk siapa yang membuka data kesehatan.

# Panduan admin kabupaten

Admin kabupaten melihat gabungan desa dalam kabupatennya. Angka di dasbor merupakan jumlah semua desa sampai satu desa dipilih lewat pemilih di atas. Peran ini memantau dan membuat laporan, bukan mengisi data desa.

{{gambar admin_kabupaten}}

Untuk membandingkan desa, buka Laporan, pilih jenis data, isi rentang tanggal, lalu tekan Terapkan. Kolom desa tampil otomatis pada laporan gabungan. Menu Pengguna dapat dipakai untuk membuat akun dalam wilayah kabupaten, dengan izin yang tidak melebihi izin admin tersebut.

{{peran admin_kabupaten}}

Administrator provinsi memakai layar yang sama dengan cakupan seluruh kabupaten.

{{gambar admin_provinsi}}

# Panduan admin kecamatan

Admin kecamatan membina desa di wilayahnya. Buka dasbor setiap pagi untuk melihat pengaduan yang belum selesai, stok lumbung, dan proyek yang terlambat. Pilih satu desa di bagian atas bila perlu melihat lebih rinci.

{{gambar admin_kecamatan}}

{{peran admin_kecamatan}}

# Panduan kepala desa

Kepala desa memakai dasbor untuk mengetahui keadaan desa dan memberi persetujuan. Pemberitahuan di lonceng memuat hal yang menunggu keputusan, misalnya proyek yang melewati target atau pengaduan yang melewati tenggat.

{{gambar kepala_desa}}

Untuk menyetujui, buka data dari pemberitahuan, baca rinciannya, lalu ubah statusnya sesuai kewenangan. Surat yang diajukan lewat Smart Village AI disetujui pada menu Pelayanan Surat. Permohonan yang berasal dari OpenSID hanya ditampilkan, dan penandatanganannya tetap dilakukan di OpenSID. Laporan keuangan BUMDes dapat dibaca tanpa dapat diubah.

{{peran kepala_desa}}

# Panduan sekretaris desa

Sekretaris desa mengelola berita, agenda, galeri, dan dokumen publik, serta membantu tindak lanjut pengaduan. Berita berstatus draf belum tampil di portal. Ubah statusnya menjadi terbit setelah isinya diperiksa.

{{gambar sekretaris_desa}}

{{peran sekretaris_desa}}

## Kaur pemerintahan

Kaur pemerintahan memantau data aparatur, statistik penduduk, dan arsip surat yang disalin dari OpenSID. Perbaikan dilakukan di OpenSID.

{{gambar kaur_pemerintahan}}

{{peran kaur_pemerintahan}}

## Kaur keuangan

Kaur keuangan memeriksa anggaran dan realisasi yang tampil pada halaman transparansi. Bila desa sudah tersambung ke OpenSID, barisnya berasal dari sinkronisasi.

{{gambar kaur_keuangan}}

{{peran kaur_keuangan}}

## Kaur perencanaan

Kaur perencanaan mencatat proyek pembangunan, progres fisik, dokumentasi foto, serta hasil pengawasan. Isi target selesai supaya aplikasi dapat memberi tahu bila proyek terlambat.

{{gambar kaur_perencanaan}}

{{peran kaur_perencanaan}}

## Kasi pelayanan

Kasi pelayanan menindaklanjuti pengaduan. Buka pengaduan, pilih status berikutnya dan penanggung jawab, tulis catatan, lalu tekan Simpan status. Centang Tampilkan catatan ini kepada pelapor hanya bila catatannya layak dibaca warga.

{{gambar kasi_pelayanan}}

{{peran kasi_pelayanan}}

# Panduan operator desa

Operator desa merupakan pengguna paling sering. Peran ini mengisi data pertanian, UMKM, pendidikan, peta, dan pembangunan, membuat akun petugas desa, serta menjalankan sinkronisasi OpenSID.

{{gambar operator_desa}}

Urutan pengisian yang disarankan untuk desa baru adalah identitas desa, akun petugas, sambungan OpenSID, kelompok tani dan petani, lahan, UMKM, sekolah, lalu batas dusun pada peta. Lahan memerlukan petani, dan tanam memerlukan lahan, jadi urutan itu menghindari formulir yang pilihannya masih kosong.

{{peran operator_desa}}

### Isian menu tata kelola

Bagian ini menjelaskan isian setiap menu pada Smart Governance, Smart Infrastructure, dan Smart Complaint.

{{modul governance}}

{{modul infrastructure}}

{{modul complaints}}
