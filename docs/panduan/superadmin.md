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
