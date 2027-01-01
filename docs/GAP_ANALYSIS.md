# Analisis kesenjangan

Tabel ini membandingkan keadaan v1.2.2, hasil pada v2.0.0-alpha.1, dan kekurangan yang masih ada. Kata "selesai" berarti fiturnya memiliki basis data, aturan, izin, tampilan, dan tes otomatis. Kata itu tidak berarti fiturnya sudah terbukti di kantor desa.

| Bidang | v1.2.2 | v2.0.0-alpha.1 | Yang belum ada |
|---|---|---|---|
| Administrasi dan surat | Hanya membaca surat OpenSID | Selesai: 12 templat surat, permohonan daring, persetujuan, nomor, QR, PDF, DOCX, 23 buku administrasi | Unggah templat DOCX sendiri dan pencocokan kolom buku dengan lampiran peraturan |
| Tanda tangan elektronik | Belum ada | QR pemeriksaan keaslian | Tanda tangan tersertifikasi melalui penyelenggara resmi |
| Peraturan desa | Belum ada | Selesai: regulasi berversi, pencarian pasal, pemeriksaan konflik dan tumpang tindih | Korpus regulasi nyata serta evaluasi oleh ahli hukum |
| Peringatan dini dan Pusat Komando | Ambang sensor saja | Selesai: aturan, insiden, eskalasi, peta, dan ekspor | Umpan langsung dari BMKG |
| Pendidikan dan literasi | Data sekolah | Selesai: perpustakaan, guru, anak putus sekolah, beasiswa, nonformal | Sambungan ke data pokok pendidikan |
| Partisipasi | Pengaduan | Selesai: usulan, dukungan, survei, musyawarah | Pemungutan suara dengan pembuktian identitas |
| Keamanan akun | Kata sandi | Selesai: dua langkah, riwayat, sesi | Masuk tunggal dengan identitas pemerintah |
| OpenSID | Sinkronisasi satu arah | Selesai: pemeriksaan skema, pratinjau, pembatalan, simulator | Uji pada OpenSID desa dan sinkronisasi dua arah |
| AI | Prediksi, anomali, kelompok | Ditambah saran kategori aduan, kartu model, pelatihan ulang, pembandingan dengan kenyataan | Analisis sentimen, prediksi harga, risiko lingkungan, dan pengolahan citra |
| IoT | Telemetri dan ambang | Ditambah kelompok perangkat, versi firmware, dan pemeliharaan | Uji alat fisik |
| Pangan | Lumbung dan neraca | Ditambah label asal pangan | Sertifikasi mutu |
| API | REST dan token | Ditambah OpenAPI, pengelolaan token, idempotensi, webhook, dan catatan pemakaian | SDK klien |
| Ponsel | Tampilan responsif | Aplikasi web yang dapat dipasang dan halaman luring | Aplikasi Android dan iOS asli serta pengisian data luring |
| Notifikasi | Aplikasi, email, WhatsApp Cloud API | Tetap | SMS dan uji pengiriman WhatsApp sungguhan |
| Data resmi | BMKG, BPS, dan impor berkas | Tetap | Sambungan Dukcapil dan Kemendesa, yang memerlukan kerja sama resmi |

Analisis sentimen sengaja tidak dibuat karena tidak tersedia data aduan berlabel untuk mengukurnya. Prediksi harga, risiko lingkungan, dan pengolahan citra ditunda dengan alasan yang sama. Menampilkan halaman tanpa model yang teruji akan menyesatkan petugas.
