# Audit keamanan

Pemeriksaan ini dilakukan pengembang terhadap kode, konfigurasi, dan perilaku aplikasi. Pemeriksaan ini tidak menggantikan uji penetrasi independen, yang perlu dijalankan sebelum data penduduk sungguhan dimasukkan.

| Risiko | Yang diperiksa | Hasil |
|---|---|---|
| Akses antardesa | Semua resource pada web dan API dicoba dengan akun desa lain | Ditolak dengan 404 atau 403 dan diuji otomatis |
| Peningkatan hak | Membuat dan mengubah akun yang lebih tinggi, serta menyetujui pekerjaan sendiri | Dua celah ditemukan (T-02) dan ditutup. Pemeriksa serta penyetuju wajib berbeda |
| Pengambilalihan akun | Tebakan kata sandi, pemakaian ulang kode, dan sesi lama | Lima percobaan per akun setiap lima menit, kode TOTP sekali pakai, serta sesi dan token dicabut saat kata sandi diatur ulang |
| Injeksi SQL | Kueri mentah dan pengurutan kolom | Nilai dari pengguna selalu terikat. Nama kolom berasal dari definisi modul |
| XSS | Keluaran Blade, berita, dan nama berkas | Di-escape. Content Security Policy memakai nonce |
| CSRF | Semua formulir | Token Laravel aktif |
| SSRF | Konektor API, webhook, dan host OpenSID | HTTPS dan alamat publik untuk konektor serta webhook. Link-local ditolak untuk OpenSID |
| Unggahan | Jenis, ukuran, dan lokasi simpan | Disimpan di luar folder publik dan dilayani setelah pemeriksaan hak |
| Injeksi rumus | Ekspor CSV dan Excel | Awalan berbahaya dinetralkan |
| Rahasia pada repositori | Seluruh riwayat commit dengan gitleaks 8.24.3 | Satu temuan berupa teks contoh `TOKEN` pada dokumentasi API lama. Bukan rahasia sungguhan dan dicatat pada `.gitleaksignore` |
| Celah pustaka | `composer audit` | Tidak ada celah yang diketahui per 1 Januari 2027. `pip-audit` dijalankan di GitHub Actions |
| Data pribadi pada AI | Muatan yang dikirim ke layanan Python | Hanya agregat, angka, dan teks aduan. NIK, KK, dan kontak tidak dikirim. Layanan berjalan pada komputer yang sama |
| Keaslian surat | Pemalsuan kode QR dan penelusuran nomor | Kode acak, sidik isi, dan halaman pemeriksaan yang hanya menampilkan data seperlunya |

Masih ada risiko yang harus dikelola pengguna. Aplikasi pada alamat HTTP mengirim kata sandi tanpa enkripsi, sehingga pemakaian dari komputer lain memerlukan HTTPS. Siapa pun yang memegang `.env` dan berkas basis data dapat membaca NIK. Log audit berada pada basis data yang sama dengan datanya, jadi salinan berkala ke tempat lain tetap dibutuhkan. Uraian aduan yang ditulis warga dapat memuat data pribadi, dan teks itu diproses oleh pengelompok aduan lokal.

Petunjuk pengerasan ada di [SECURITY_GUIDE.md](security/SECURITY_GUIDE.md). Cara melaporkan kerentanan ada di [SECURITY.md](../SECURITY.md).
