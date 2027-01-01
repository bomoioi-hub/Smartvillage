# SmartVillage AI v2.0.0-alpha.1 — Next Generation

Pra-rilis ini ditujukan untuk percobaan dengan data rekaan. Jangan memakainya untuk pelayanan. Aplikasi digagas di Universitas Sumatera Utara oleh Dr. Fauzan Nur Ahmadi, S.Kom., M.Cs., Prof. Dr. Syahril Efendi, S.Si., M.I.T., dan Prof. Dr. Tamrin, M.Sc. Penyebutan itu bukan pengesahan resmi universitas atau pemerintah.

## Fitur baru

Administrasi desa mencakup permohonan surat dari warga atau loket, pemeriksaan, persetujuan oleh orang lain, nomor, kode QR, serta keluaran PDF dan DOCX. Dari data yang sama, aplikasi menyusun 23 buku administrasi. Kode QR membuktikan surat tercatat di aplikasi dan bukan tanda tangan elektronik tersertifikasi.

Village Legal Intelligence menyimpan regulasi berversi, mencari pasal beserta kutipannya, dan menandai dugaan konflik, tumpang tindih, serta rujukan bermasalah pada rancangan peraturan desa. Peninjau manusia memutus setiap temuan.

Peringatan dini dan Pusat Komando mengubah ambang menjadi insiden yang dapat ditangani dan dieskalasi. Modul perpustakaan, anak putus sekolah, beasiswa, survei, usulan warga, dan musyawarah melengkapi pelayanan. Terdapat 41 peran, sembilan di antaranya baru.

API memperoleh OpenAPI, pengelolaan token, idempotensi, dan webhook bertanda tangan. Aplikasi web dapat dipasang pada ponsel. OpenSID mendapat pemeriksaan skema, pratinjau, pembatalan impor, dan simulator. Prediksi AI memiliki kartu model dan pelatihan ulang.

## Peningkatan

Daftar 100.000 penduduk tampil dalam median 33 milidetik, turun dari 141 milidetik. NIK lengkap dapat dicari tanpa membuka enkripsinya. Peta menerima KML dan CSV. Batch lumbung memiliki label asal pangan. Cadangan dapat diuji pulih tanpa menyentuh data aktif.

## Perbaikan bug

Disposisi pengaduan kini merujuk pengguna yang benar. Navigasi portal tidak lagi melebar. Menu yang tidak boleh dibuka tidak ditampilkan.

## Perbaikan keamanan

Operator desa pada v1.2.2 dapat mengatur ulang kata sandi Kepala Desa atau membuat akun Kepala Desa, lalu menyetujui usulannya sendiri. Celah itu ditutup. Rincian API tidak lagi membuka kontak kepada akun yang hanya boleh melihat, dan pengaturan ulang kata sandi mencabut token. Verifikasi dua langkah, riwayat masuk, dan pengelolaan perangkat ditambahkan. Pengguna v1.2.2 yang memberi peran Operator Desa kepada lebih dari satu orang perlu memeriksa daftar akunnya.

## Perubahan basis data

Terdapat 11 migrasi baru yang hanya menambah tabel dan kolom, termasuk satu pilihan baru pada riwayat kode wilayah. Jumlah tabel menjadi 204. Tidak ada tabel atau kolom lama yang dihapus.

## Perubahan yang perlu diperhatikan

Operator Desa kehilangan kemampuan mengelola akun yang izinnya lebih tinggi. Integrasi yang membaca kontak lewat API memerlukan akun dengan izin ubah. Token API harus dibuat ulang setelah kata sandi diatur ulang. Akun baca OpenSID yang memiliki hak tulis melalui peran ditolak. Lokasi dokumen berpindah ke subfolder.

## Pembaruan

Buat cadangan, salin `.env`, lalu jalankan `update.bat` atau ikuti [panduan pembaruan](https://github.com/bomoioi-hub/Smartvillage/blob/v2.0.0-alpha.1/docs/installation/UPGRADE.md). Jangan menjalankan `migrate:fresh`.

## Pemasangan

Unduh `smart-village-v2.0.0-alpha.1.zip`, ekstrak ke `C:\xampp\htdocs\smart-village`, jalankan `install.bat`, lalu ikuti wizard. Panduannya tersedia untuk [XAMPP](https://github.com/bomoioi-hub/Smartvillage/blob/v2.0.0-alpha.1/docs/installation/INSTALLATION_XAMPP.md), [Linux](https://github.com/bomoioi-hub/Smartvillage/blob/v2.0.0-alpha.1/docs/installation/INSTALLATION_LINUX.md), dan [server](https://github.com/bomoioi-hub/Smartvillage/blob/v2.0.0-alpha.1/docs/deployment/INSTALLATION_VPS.md).

## Kebutuhan sistem dan kecocokan

| Bagian | Kebutuhan |
|---|---|
| PHP | 8.3 ke atas dengan pdo_mysql, mbstring, zip, gd, dan intl |
| Basis data | MySQL 8.0.16 ke atas. MariaDB tidak didukung |
| Python | 3.10 ke atas, hanya untuk prediksi AI |
| Komputer | Anjuran awal empat inti, memori 8 GB, dan SSD |
| Peramban | Chrome, Edge, atau Firefox terbaru. Hanya Chromium yang diuji |
| OpenSID | Konektor disusun menurut 2607.0.1. Versi lain belum dicoba |

## Hasil pengujian

Sebanyak 225 tes PHPUnit dan 8 tes Python lolos di Linux tanpa tes yang dilewati. Wizard selesai pada pemasangan bersih. Pembaruan dari v1.2.2 mempertahankan isi 158 tabel lama, sedangkan lima tabel sistem bertambah. [Laporan pengujian](https://github.com/bomoioi-hub/Smartvillage/blob/v2.0.0-alpha.1/TEST_RESULTS.md) memuat angka uji beban dan batasnya.

## Masalah yang diketahui

Pemasangan utuh di Windows, OpenSID yang dipakai desa, perangkat IoT fisik, sambungan langsung BMKG dan BPS, uji penetrasi, dan uji pengguna belum dilakukan. Ketepatan AI serta pemeriksa peraturan hanya diukur pada data buatan. Skor internal bukan skor resmi pemerintah. Daftar lengkapnya ada pada [masalah yang diketahui](https://github.com/bomoioi-hub/Smartvillage/blob/v2.0.0-alpha.1/KNOWN_ISSUES.md).

Lisensi: GPL-3.0. Kode dan dokumentasi dibuat dengan bantuan Claude dari Anthropic.
