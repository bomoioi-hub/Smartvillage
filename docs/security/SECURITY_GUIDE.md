# Keamanan

Cara melaporkan kerentanan ada di [SECURITY.md](../../SECURITY.md) pada akar repositori.

| Ancaman | Perlindungan |
|---|---|
| Akses antardesa | Penyaring `village_id` pada semua model, diuji pada setiap resource web dan API |
| Peningkatan hak | Izin per tindakan, dan pengelola hanya memberi izin yang dimilikinya |
| Injeksi SQL | Parameter terikat. Kueri mentah hanya memakai nama kolom dari kode |
| XSS | Keluaran di-escape dan Content Security Policy memakai nonce |
| CSRF | Token pada semua formulir web |
| SSRF pada konektor | HTTPS, alamat IP publik, dan tanpa pengalihan |
| Injeksi rumus pada ekspor | Sel berawalan `=`, `+`, `-`, atau `@` dinetralkan |
| Unggahan berbahaya | Jenis dan ukuran diperiksa, berkas disimpan di luar folder publik |
| Kebocoran kunci API | AES-256, tidak ditampilkan kembali, dan disaring dari log |
| Pengambilalihan akun | Verifikasi dua langkah, batas percobaan, riwayat masuk, dan pencabutan sesi |
| Pemalsuan surat | Kode QR acak dan sidik isi surat |
| Pemalsuan webhook | Tanda tangan HMAC SHA-256 pada setiap kiriman |
| Verifikasi sepihak | Pengaju dan pemutus harus orang yang berbeda |

NIK dan nomor KK dienkripsi, disamarkan pada layar, dan pembukaannya dicatat pada audit log. Dokumen penduduk memiliki batas penyimpanan. Petugas menerima pemberitahuan setelah batas itu lewat dan dapat memusnahkan berkasnya. Kewajiban pengendali data mengikuti [Undang-Undang Nomor 27 Tahun 2022](https://peraturan.bpk.go.id/Details/229798/uu-no-27-tahun-2022).

## Sebelum aplikasi dibuka untuk petugas

Pasang HTTPS bila aplikasi dibuka dari komputer lain. Tanpa HTTPS, kata sandi dapat disadap di jaringan, dan lokasi serta pemasangan ke ponsel ditolak peramban. Pastikan `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true` pada HTTPS, dan `/.env` tidak dapat dibuka. Jangan memasang data demo pada server pelayanan.

Aktifkan verifikasi dua langkah pada akun Super Administrator, lalu nyalakan kewajibannya untuk peran penting melalui menu Pengaturan. Pengaturan itu mati secara bawaan supaya pemasangan pertama tidak terkunci. Peran yang diwajibkan meliputi administrator semua tingkat, Kepala Desa, Sekretaris Desa, dan Auditor.

Batasi hak berkas `.env` untuk akun layanan web. Salinannya disimpan terpisah dari cadangan. Orang yang memegang `APP_KEY` dan basis data dapat membaca seluruh NIK.

## Selama pemakaian

Tinjau akun setiap bulan dan nonaktifkan akun petugas yang pindah. Buat akun tersendiri untuk setiap aplikasi luar, beri peran sesempit mungkin, dan batasi masa berlaku tokennya. Salin audit log ke tempat lain secara berkala karena administrator basis data secara teknis dapat mengubahnya.

## Bila terjadi kebocoran

Matikan akses luar, atur ulang kata sandi akun terkait, cabut token, dan simpan log sebelum melakukan perbaikan. [Pasal 46 UU Nomor 27 Tahun 2022](https://pasal.id/peraturan/uu/uu-no-27-tahun-2022/pasal-46) mewajibkan pengendali data memberi tahu subjek data dan lembaga secara tertulis paling lambat 3 x 24 jam. Isinya mencakup data yang terungkap, kapan dan bagaimana hal itu terjadi, serta upaya penanganannya. Cocokkan dengan naskah resmi dan hubungi bagian hukum pemerintah daerah.

Hasil pemeriksaan terakhir ada di [SECURITY_AUDIT.md](../SECURITY_AUDIT.md). Uji penetrasi oleh pihak luar belum pernah dilakukan.
