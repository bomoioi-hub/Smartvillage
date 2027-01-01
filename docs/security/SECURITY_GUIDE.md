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
| Verifikasi sepihak | Pengaju dan pemutus harus orang yang berbeda |

NIK dan nomor KK dienkripsi, disamarkan pada layar, dan pembukaannya dicatat pada audit log. Dokumen penduduk memiliki batas penyimpanan. Petugas menerima pemberitahuan setelah batas itu lewat dan dapat memusnahkan berkasnya. Kewajiban pengendali data mengikuti [Undang-Undang Nomor 27 Tahun 2022](https://peraturan.bpk.go.id/Details/229798/uu-no-27-tahun-2022).

Pada 30 Desember 2026 `composer audit` tidak menemukan celah yang diketahui pada pustaka PHP. Uji penetrasi oleh pihak luar belum pernah dilakukan.
