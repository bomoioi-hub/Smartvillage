# SmartVillage AI dan OpenSID

OpenSID adalah sistem informasi desa berlisensi GPL yang dikembangkan OpenDesa dan telah dipakai ribuan desa. Dokumen OpenDesa bertanggal 24 Juli 2023 menyebut pengguna aktif harian melebihi 6.500 desa ([OpenDesa, 2023](https://opendesa.id/wp-content/uploads/2023/11/Solusi-Satu-Data-bersama-OpenDesa-2-3.pdf)). SmartVillage AI belum pernah dipakai desa mana pun. Karena itu tabel di bawah membandingkan keberadaan fungsi, bukan mutu atau manfaatnya. Tidak ada pernyataan bahwa salah satunya lebih unggul.

Keterangan OpenSID berasal dari panduan resmi, dokumen OpenDesa, artikel penelitian, dan nama tabel pada migrasi versi 2607.0.1 yang dibaca untuk membuat konektor. Kolom itu dapat tertinggal dari rilis terbaru. Tanda "tidak diperiksa" berarti kami tidak memiliki sumber yang cukup, bukan berarti fiturnya tidak ada.

| No. | Aspek | OpenSID | SmartVillage AI v2.0.0-alpha.1 | Catatan |
|---|---|---|---|---|
| 1 | Administrasi pemerintahan desa | Matang, dengan menu [pemerintah desa](https://panduan.opendesa.id/opensid/halaman-administrasi/info-desa/pemerintah-desa) dan sekretariat | Aparatur, agenda, disposisi, produk hukum, notulen, dan 23 buku | Kolom buku SmartVillage belum dicocokkan dengan lampiran peraturan |
| 2 | Administrasi kependudukan | Fungsi inti, diisi lewat [modul kartu keluarga](https://journal.uinmataram.ac.id/index.php/transformasi/article/download/13976/3915/41807) | Penduduk, keluarga, mutasi dengan persetujuan, impor, dan pemeriksaan mutu | Desa pengguna OpenSID sebaiknya tetap memakai OpenSID sebagai sumber |
| 3 | Pelayanan surat | Matang, dengan banyak format surat | 12 templat, persetujuan dua orang, QR, PDF, DOCX | Jumlah format SmartVillage lebih sedikit |
| 4 | Pelayanan masyarakat | [Layanan Mandiri](https://panduan.opendesa.id/id/home/layanan-mandiri) | Permohonan surat, aduan, survei, dan usulan tanpa akun | Pendekatan identitasnya berbeda |
| 5 | Pengelolaan wilayah | Dusun, RW, RT | Dusun, RW, RT, dan wilayah berjenjang nasional | |
| 6 | Dokumen | Tersedia | Dokumen publik, produk hukum, dokumen penduduk dengan batas simpan | |
| 7 | Bantuan sosial | Modul [Bantuan](https://panduan.opendesa.id/opensid/halaman-administrasi/bantuan) | Hanya distribusi pangan dan beasiswa desa | OpenSID lebih lengkap pada aspek ini |
| 8 | Keuangan | Modul [Keuangan](https://panduan.opendesa.id/opensid/halaman-administrasi/keuangan/input-data) | Anggaran, kas desa, dan akuntansi BUMDes | Keduanya bukan pengganti aplikasi keuangan resmi |
| 9 | Statistik desa | Matang, termasuk halaman publik | Statistik agregat, SDGs, indeks, dan peringkat | |
| 10 | Pemetaan | Modul [Peta](https://panduan.opendesa.id/opensid/halaman-administrasi/pemetaan/peta) | Peta objek, batas, GeoJSON, KML, CSV, dan lapisan kejadian | |
| 11 | Portal publik | Situs desa dengan berita dan statistik | Portal tiap desa dan portal berita gabungan | Pilihan tema OpenSID lebih beragam |
| 12 | Aparatur | Tersedia | Aparatur, BPD, dan riwayat jabatan | |
| 13 | Aset | Modul [Inventaris](https://www.panduan.opendesa.id/opensid/halaman-administrasi/sekretariat/inventaris) | Inventaris, tanah desa, dan pemeliharaan aset BUMDes | |
| 14 | Anggaran | Tersedia | Pagu, realisasi, dan halaman transparansi | |
| 15 | Integrasi eksternal | API mobile, OpenDK, dan OpenKab | REST, OpenAPI, webhook, BMKG, BPS, dan pembaca OpenSID | Konektor SmartVillage ke BMKG dan BPS belum dicoba langsung |
| 16 | Aplikasi ponsel | Aplikasi Android layanan mandiri dan [KelolaDesa](https://panduan.opendesa.id/id/keloladesa/halaman-mobile) | Aplikasi web yang dapat dipasang | SmartVillage tidak memiliki aplikasi asli |
| 17 | AI | Tidak diperiksa | Penasihat berbasis aturan, asisten, dan pemeriksa peraturan | Belum dievaluasi pada data nyata |
| 18 | Machine Learning | Tidak diperiksa | Prediksi, anomali, pengelompokan, dan saran kategori | Ketepatan hanya diukur pada data rekaan |
| 19 | IoT | Tidak diperiksa | Telemetri, ambang, dan pemeliharaan alat | Baru diuji dengan simulator |
| 20 | Ketahanan pangan | Tidak diperiksa | Tanam, panen, lumbung, neraca, dan asal pangan | |
| 21 | BUMDes | Tidak diperiksa | Unit usaha, kasir, jurnal, dan laporan | Susunan akun perlu ditinjau akuntan |
| 22 | Kesehatan | Modul [Kesehatan dan Stunting](https://panduan.opendesa.id/opensid/halaman-administrasi/kesehatan/stunting) | Posyandu, grafik pertumbuhan, dan rujukan | Perlu ditinjau tenaga kesehatan |
| 23 | Pendidikan | Tidak diperiksa | Sekolah, guru, perpustakaan, beasiswa, dan anak putus sekolah | |
| 24 | SDGs Desa | Tidak diperiksa | Instrumen 2020 dan kerangka 2025 | Skor internal, bukan skor resmi |
| 25 | Indeks Desa | Halaman [Status Desa](https://panduan.opendesa.id/opensid/halaman-administrasi/info-desa/status-desa) | IDM historis dan Indeks Desa 2024 | Cakupan halaman OpenSID belum dibaca rinci |
| 26 | Keamanan data | Tidak diaudit oleh kami | Enkripsi NIK, dua langkah, audit log, dan isolasi desa | Belum ada uji penetrasi independen pada SmartVillage |
| 27 | Ekosistem komunitas | Komunitas aktif dan ribuan desa pengguna | Belum ada komunitas | OpenSID jauh lebih matang |
| 28 | Kematangan dokumentasi | Panduan daring dan pengalaman lapangan | Panduan tiap peran dan dokumentasi teknis | Dokumentasi SmartVillage belum diuji pembaca |
| 29 | Skalabilitas | Dipakai dalam skala besar oleh banyak pemasangan | Diuji dengan 100.000 penduduk dan 1.000 desa rekaan pada satu komputer | Uji laboratorium tidak setara dengan pemakaian nyata |
| 30 | Kesiapan implementasi | Dipakai sehari-hari | Pra-rilis alfa | OpenSID lebih siap dipakai sekarang |

Desa yang membutuhkan administrasi kependudukan dan surat hari ini sebaiknya memakai OpenSID. SmartVillage AI cocok dicoba sebagai pelengkap untuk pangan, BUMDes, MBG, sensor, dan analitik karena dapat membaca OpenSID tanpa mengubahnya. Kode, desain, dan aset OpenSID tidak disalin ke proyek ini.
