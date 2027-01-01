# Laporan audit awal

Audit dijalankan pada 1 Januari 2027 terhadap versi 1.2.2, commit `0019f4d`, sebelum perubahan versi 2 ditulis. Caranya adalah membaca kode, menjalankan seluruh tes, mencoba alur berisiko dengan beberapa peran, dan membandingkan fitur dengan kebutuhan pada permintaan pengembangan. Auditnya dikerjakan pihak pengembang dengan bantuan AI, bukan auditor independen. Uji penetrasi oleh pihak luar belum pernah dilakukan.

Keadaan awal aplikasi cukup baik. Sebanyak 173 tes PHPUnit tidak mengalami kegagalan, dengan 14 tes dilewati karena layanan pendukungnya belum menyala, dan 6 tes Python lolos. Tidak ditemukan masalah tingkat kritis, yaitu celah yang membuka data lintas desa atau merusak data tanpa masuk sebagai pengguna sah. Masalah terberat berada pada pengelolaan akun di dalam satu desa.

## Arti tingkat

Kritis berarti data dapat bocor atau rusak oleh orang tanpa hak. Tinggi berarti pengguna sah dapat melampaui kewenangannya atau akun mudah diambil alih. Sedang berarti perlindungan ada tetapi dapat dilewati pada keadaan tertentu, atau fungsi penting keliru. Rendah berarti kekurangan yang mengurangi kenyamanan, kesiapan, atau pengawasan.

## Temuan

| No. | Tingkat | Area | Temuan pada v1.2.2 | Keadaan pada v2.0.0-alpha.1 |
|---|---|---|---|---|
| T-01 | Tinggi | Autentikasi | Tidak ada verifikasi dua langkah, riwayat masuk, atau cara mengeluarkan perangkat lain | Diperbaiki. TOTP, kode cadangan, riwayat, dan pengelolaan sesi tersedia |
| T-02 | Tinggi | RBAC | Operator desa dapat mengganti kata sandi Kepala Desa atau membuat akun Kepala Desa, lalu menyetujui usulannya sendiri | Diperbaiki. Pembuat akun tidak dapat mengelola akun yang izinnya melebihi miliknya |
| S-01 | Sedang | API dan privasi | Rincian API memuat kontak terenkripsi dalam bentuk terbaca bagi peran yang hanya boleh melihat | Diperbaiki. Kolom sensitif memerlukan izin ubah |
| S-02 | Sedang | Autentikasi | Pengaturan ulang kata sandi oleh admin tidak mencabut token API | Diperbaiki. Sesi dan token dicabut |
| S-03 | Sedang | OpenSID | Pemeriksaan akun baca dapat dilewati bila hak tulis diberikan melalui peran MySQL | Diperbaiki. Hak dari peran ikut diperiksa |
| S-04 | Sedang | Integritas | Pilihan petugas pada disposisi aduan memakai nomor aparatur, padahal kolomnya merujuk ke pengguna | Diperbaiki |
| R-01 | Rendah | Jaringan | Alamat OpenSID dapat diarahkan ke alamat link-local | Diblokir. Tidak memiliki tes tersendiri |
| R-02 | Rendah | Pemulihan | Data terhapus tidak memiliki halaman pemulihan | Diperbaiki melalui Data terhapus |
| R-03 | Rendah | Cadangan | Cadangan tidak pernah diuji pulih sebelum dipakai | Diperbaiki melalui Uji pulih |
| R-04 | Rendah | API | Belum ada OpenAPI, idempotensi, dan webhook | Ditambahkan |
| R-05 | Rendah | OpenSID | Impor tidak dapat dibatalkan dan tidak memiliki simulator | Ditambahkan |
| R-06 | Rendah | Kinerja | Belum pernah ada uji beban | Dilakukan sampai 100.000 penduduk dan 1.000 desa |
| R-07 | Rendah | CI | Tidak ada pemeriksaan gaya kode, pembaruan versi, dan kredensial | Ditambahkan |
| R-08 | Rendah | Kegunaan | NIK terenkripsi tidak dapat dicari | Pencarian NIK dan KK lengkap tersedia melalui sidik |
| R-09 | Rendah | Autentikasi | Kewajiban verifikasi dua langkah mati pada pemasangan baru | Tetap. Keputusan administrator, dijelaskan pada panduan |

## Penilaian menurut area

| Area | Penilaian |
|---|---|
| Arsitektur | Monolit modular Laravel dengan definisi modul deklaratif. Layak dipertahankan karena mudah dirawat pada satu komputer |
| Basis data dan relasi | Dua basis data InnoDB dengan kunci asing antarbasis data. Konsekuensinya, keduanya harus berada pada satu server |
| Integritas data | Transaksi pada kasir, lumbung, dan jurnal telah diuji serentak. Temuan S-04 merupakan pengecualian |
| Otorisasi dan isolasi desa | Penyaring `village_id` berlaku pada semua model operasional dan gagal dengan hasil kosong. Tidak ditemukan kebocoran antardesa |
| API | Memakai izin yang sama dengan web. Temuan S-01 dan R-04 |
| AI dan ML | Lokal, memakai pembanding naif, dan menolak data yang terlalu sedikit. Ketepatan pada data desa nyata belum diketahui |
| IoT | Token per perangkat dan simulator tersedia. Alat fisik belum pernah diuji |
| GIS | Peta dan gambar objek berjalan. Impor hanya GeoJSON, sekarang ditambah KML dan CSV |
| OpenSID | Satu arah dan hanya baca. Belum pernah dicoba pada OpenSID yang dipakai desa |
| Aksesibilitas | Formulir berlabel dan navigasi papan ketik tersedia. Uji dengan pembaca layar belum dilakukan |
| Dokumentasi | Lengkap untuk v1.2, tetapi belum terbagi menurut pembaca |
| Pemasangan | Wizard dan pemasang terminal berjalan di Linux. Windows dengan XAMPP belum dibuktikan |
| Privasi dan kepatuhan | NIK dan KK dienkripsi serta disamarkan. Dokumen dasar pemrosesan, petugas pelindungan data, dan penilaian dampak merupakan kewajiban organisasi yang tidak dapat diselesaikan aplikasi |
| Jejak audit | Perubahan dan pembukaan data sensitif tercatat. Log disimpan pada basis data yang sama, sehingga administrator basis data dapat mengubahnya |

Rincian pemeriksaan keamanan ada di [SECURITY_AUDIT.md](SECURITY_AUDIT.md), kesenjangan fitur di [GAP_ANALYSIS.md](GAP_ANALYSIS.md), dan rencana lanjutan di [IMPROVEMENT_ROADMAP.md](IMPROVEMENT_ROADMAP.md).
