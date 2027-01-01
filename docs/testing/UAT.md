# Paket uji coba dan uji penerimaan

**Keadaan: belum dijalankan dengan pengguna sungguhan.** Dokumen ini berisi lingkungan, skenario, formulir, dan kriteria yang siap dipakai.

## Lingkungan

Pasang salinan khusus percobaan dan pilih data demo pada langkah kedelapan wizard. Data itu memuat sepuluh desa rekaan berkode wilayah 99 yang tidak dipakai Kemendagri. Semua nama serta nomornya buatan. Akun `demo.*` mendapat satu kata sandi acak yang hanya tampil pada layar wizard, sehingga tidak ada kata sandi yang diketahui umum. Jangan memasang data demo pada server pelayanan.

| Peserta | Akun | Jumlah yang dianjurkan |
|---|---|---|
| Kepala desa | `demo.kades1` | 2 |
| Sekretaris desa | `demo.sekdes` | 2 |
| Operator desa | `demo.operator1` | 3 |
| Petugas pelayanan | `demo.pelayanan` | 3 |
| Petugas BUMDes | `demo.bumdes` dan `demo.kasir` | 3 |
| Petugas pertanian | `demo.pertanian` | 3 |
| Petugas kesehatan | `demo.posyandu` dan `demo.nakes` | 3 |
| Masyarakat | Tanpa akun | 5 |

Jelaskan kepada peserta bahwa aplikasinya yang dinilai, bukan orangnya. Pengamat mencatat waktu dan bantuan tanpa menunjukkan tombol.

## Skenario

| Kode | Peserta | Tugas | Dianggap berhasil bila |
|---|---|---|---|
| KD-1 | Kepala desa | Temukan surat yang menunggu dan setujui | Surat berstatus terbit dan memiliki nomor |
| KD-2 | Kepala desa | Sebutkan insiden yang belum ditangani dari Pusat Komando | Jawaban sesuai layar |
| KD-3 | Kepala desa | Aktifkan verifikasi dua langkah, lalu masuk kembali | Berhasil masuk dengan kode |
| SD-1 | Sekretaris desa | Catat surat masuk dan disposisikan | Penerima melihat disposisi |
| SD-2 | Sekretaris desa | Periksa rancangan peraturan dan putuskan dua temuan | Keputusan tersimpan, dan peserta dapat menjelaskan bahwa hasilnya bukan pendapat hukum |
| SD-3 | Sekretaris desa | Cetak Buku Agenda bulan ini | PDF memuat surat dari SD-1 |
| OP-1 | Operator desa | Tambahkan lahan dan tandai lokasinya | Lahan tampil pada peta |
| OP-2 | Operator desa | Hapus satu agenda, lalu pulihkan | Agenda kembali tampil |
| OP-3 | Operator desa | Buat akun kasir dan nonaktifkan | Akun tidak dapat masuk |
| PL-1 | Petugas pelayanan | Buat permohonan surat untuk warga di loket dan verifikasi | Status menjadi diverifikasi |
| PL-2 | Petugas pelayanan | Tolak satu permohonan dengan alasan | Alasan terlihat pada halaman lacak |
| PL-3 | Petugas pelayanan | Tanggapi satu aduan | Pelapor melihat tanggapan |
| BU-1 | Petugas BUMDes | Catat pembelian, buka shift, jual, dan tutup shift | Stok, kas, dan jurnal berubah sesuai transaksi |
| BU-2 | Petugas BUMDes | Batalkan satu transaksi | Stok kembali dan jurnal pembalik terbentuk |
| PT-1 | Petugas pertanian | Catat tanam, hama, dan panen pada satu lahan | Riwayat lahan lengkap |
| PT-2 | Petugas pertanian | Baca prediksi panen dan sebutkan galatnya | Peserta menyebut galat, bukan hanya angkanya |
| KS-1 | Petugas kesehatan | Catat hasil penimbangan dan baca grafiknya | Grafik bertambah satu titik |
| KS-2 | Petugas kesehatan | Tinjau satu hasil yang ditandai dan buat rujukan | Rujukan tersimpan |
| MS-1 | Masyarakat | Ajukan surat dari ponsel dan lacak statusnya | Status tampil dengan kode lacak |
| MS-2 | Masyarakat | Pindai QR pada surat | Halaman menyatakan surat tercatat tanpa menampilkan NIK |
| MS-3 | Masyarakat | Kirim aduan dan isi survei | Nomor tiket diterima dan jawaban tersimpan |

## Formulir hasil

| Kode | Inisial peserta | Selesai tanpa bantuan (ya/tidak) | Lama (menit) | Jumlah kesalahan | Kemudahan (1 sampai 5) | Masalah dan tingkatnya |
|---|---|---|---|---|---|---|
| | | | | | | |

Masalah diberi tingkat kritis bila data hilang, bocor, atau pekerjaan tidak dapat diselesaikan. Tingkat tinggi berarti hanya selesai dengan bantuan pengembang. Tingkat sedang berarti selesai dengan kesulitan, sedangkan tingkat rendah menyangkut kenyamanan.

## Kriteria penerimaan

Uji coba diterima bila semua skenario dicoba oleh jumlah peserta yang dianjurkan, sedikitnya 85 persen percobaan selesai tanpa bantuan, rata-rata kemudahan mencapai 3,5, dan tidak ada masalah kritis atau tinggi yang masih terbuka. Angka 85 persen dan 3,5 ditetapkan penyusun sebagai sasaran awal, bukan standar pemerintah. Desa dapat mengubahnya sebelum uji dimulai, tetapi tidak sesudah hasil terlihat.

| Keputusan | Nama | Jabatan | Tanggal | Tanda tangan |
|---|---|---|---|---|
| Diterima / diterima dengan catatan / ditolak | | | | |
