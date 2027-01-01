---
title: "Panduan Super Administrator"
subtitle: "SmartVillage AI 2.0.0-alpha.1 - Next Generation"
lang: id
---

<!-- Dibuat oleh scripts/pengembang/buat-panduan.sh dari docs/panduan. Jangan disunting langsung. -->

# Tentang buku ini

Buku ini ditujukan bagi orang yang memasang dan menjaga sistem. Langkah pemasangannya ada pada [INSTALLATION_XAMPP.md](../installation/INSTALLATION_XAMPP.md) untuk Windows dan [INSTALLATION_VPS.md](../deployment/INSTALLATION_VPS.md) untuk server.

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

# Tugas Super Administrator

Super Administrator memasang aplikasi, menjaga keamanan dan cadangan, serta mengatur hak akses seluruh pemasangan. Peran ini memiliki semua izin. Karena itu pakai hanya untuk pekerjaan sistem, aktifkan verifikasi dua langkah, dan sediakan sedikitnya dua pemegang akun. Pekerjaan harian sebaiknya memakai akun lain dengan izin yang lebih sempit.

![Dasbor superadmin](../../screenshots/superadmin/01-dasbor.png)

## Menyiapkan pemasangan baru

Setelah wizard selesai, muat referensi wilayah dari Master Wilayah, setujui registrasi desa, lalu lengkapi Identitas desa. Buat akun administrator desa dan serahkan kata sandi awalnya secara langsung. Isi nama instansi, logo, dan saluran pemberitahuan pada menu Pengaturan.

![Registrasi desa](../screenshots/05-registrasi-desa.png)

## Mengelola pengguna, peran, dan izin

Buka Sistem, Pengguna, tekan Tambah, lalu pilih peran beserta wilayahnya. Aplikasi menolak pembuatan akun yang kewenangannya melebihi pembuatnya. Untuk mengubah izin, buka Peran dan izin, pilih perannya, lalu centang tindakan yang diperlukan. Mengatur ulang kata sandi akan mencabut sesi dan token API milik akun itu.

![Izin satu peran](../../screenshots/superadmin/04-izin-peran.png)

## Mewajibkan verifikasi dua langkah

Buka Pengaturan dan nyalakan kewajiban verifikasi dua langkah bagi peran penting. Pengaturan ini mati pada pemasangan baru. Beri tahu para pemegang akun lebih dahulu karena mereka diminta mengaktifkannya saat masuk berikutnya.

![Pengaturan](../screenshots/27-settings.png)

## Mencadangkan dan menguji pemulihan

Buka Sistem, Cadangan, lalu tekan Buat cadangan. Tekan Uji pulih untuk memulihkan berkas itu ke basis data sementara, membandingkan jumlah barisnya, lalu menghapus basis data sementara. Data yang sedang dipakai tidak berubah. Tombol Pulihkan mengganti data aktif, sehingga hanya dipakai saat benar-benar diperlukan. Simpan `.env` dan kata sandi cadangan di tempat terpisah.

![Cadangan](../screenshots/38-cadangan-uji-pulih.png)

## Menghubungkan OpenSID

Buka Integrasi OpenSID, isi sambungan dengan akun yang hanya boleh membaca, lalu tekan Simpan dan uji. Tekan Pratinjau untuk melihat jumlah data yang akan ditambah atau berubah. Tekan Sinkronkan sekarang setelah angkanya masuk akal. Impor yang keliru dikembalikan dengan Batalkan impor. Baris yang telah diubah petugas sesudah impor tidak ikut dikembalikan dan dilaporkan jumlahnya.

![Integrasi OpenSID](../screenshots/11-opensid-integration.png)

## Mengelola API dan webhook

Buka API dan webhook, buat token dengan nama aplikasi serta masa berlaku, lalu salin nilainya karena hanya tampil sekali. Buat akun tersendiri dengan peran sempit untuk setiap aplikasi luar. Webhook ditandatangani HMAC dan hanya dikirim ke alamat HTTPS publik.

![API dan webhook](../screenshots/37-kelola-api.png)

## Memulihkan data terhapus dan membaca audit log

Data yang dihapus lewat layar masuk ke Data terhapus dan dapat dipulihkan. Audit log mencatat pelaku, waktu, nilai sebelum, dan nilai sesudah. Periksa keduanya ketika ada laporan kehilangan data sebelum memulihkan cadangan penuh.

![Audit log](../screenshots/26-audit-log.png)

## Contoh kasus

Seorang kepala desa kehilangan ponselnya. Super Administrator memastikan identitasnya lewat telepon kantor, mengatur ulang verifikasi dua langkah dan kata sandinya, lalu memeriksa riwayat masuk. Sesi pada ponsel yang hilang berakhir saat kata sandi diatur ulang.

## Masalah yang sering muncul

Cadangan yang gagal dengan pesan `BACKUP_PASSWORD belum diisi` berarti berkas `.env` belum lengkap. Isi kata sandi cadangan, simpan salinannya, lalu ulangi. Uji pulih yang ditolak biasanya disebabkan akun basis data tidak berhak membuat basis data sementara. Berikan hak itu hanya pada server uji, atau lakukan uji pulih di komputer lain.

## Perawatan berkala

| Waktu | Pekerjaan |
|---|---|
| Setiap hari | Pastikan cadangan pukul 01.30 berhasil dan tidak ada insiden terbuka tanpa petugas |
| Setiap pekan | Salin cadangan ke diska lain dan baca kesalahan sinkronisasi |
| Setiap bulan | Jalankan uji pulih, tinjau akun tidak aktif, dan cabut token yang tidak dipakai |
| Setiap pembaruan | Buat cadangan, jalankan `update.bat`, lalu `check-system.bat` |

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
