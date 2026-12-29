# Panduan Posyandu

Data anak dan ibu merupakan data pribadi yang dilindungi. Hanya petugas Posyandu dan tenaga kesehatan yang dapat membukanya, dan setiap pembukaan dicatat. Jangan memotret layar atau mengirim data anak lewat grup percakapan.

{{gambar petugas_posyandu}}

Pada hari Posyandu, daftarkan anak baru di Bayi dan Balita, lalu buka Pemeriksaan Balita dan tekan Tambah. Pilih anak, isi berat, panjang atau tinggi, dan cara ukur. Anak di bawah 24 bulan diukur telentang. Aplikasi menghitung umur dan nilai z menurut standar antropometri anak pada Peraturan Menteri Kesehatan Nomor 2 Tahun 2020.

Hasilnya merupakan penapisan, bukan diagnosis. Ukur ulang bila angkanya tidak wajar. Anak yang nilainya di luar rentang masuk ke daftar tinjauan tenaga kesehatan.

{{peran petugas_posyandu}}

## Tenaga kesehatan

Buka Pantauan Pertumbuhan untuk melihat anak yang perlu ditinjau. Tekan nama anak untuk melihat grafik, lalu tekan Tinjau dan tulis hasil pemeriksaan serta tindak lanjutnya.

{{gambar tenaga_kesehatan}}

{{peran tenaga_kesehatan}}

### Isian menu Posyandu dan Kesehatan

{{modul posyandu}}

{{modul health}}

# Panduan MBG

Modul ini mengikuti alur Makan Bergizi Gratis dari bahan sampai sekolah. Pengelola dapur bekerja dari Papan Operasional.

{{gambar pengelola_dapur}}

Untuk satu hari produksi, hitung kebutuhan bahan dengan memilih menu dan jumlah porsi. Catat bahan yang diterima. Setelah makanan matang, tekan Catat produksi, isi jumlah porsi, jam matang, dan suhunya, lalu isi hasil pemeriksaan mutu. Batch yang lulus dapat dibuatkan surat jalan ke sekolah.

Papan menampilkan batas konsumsi setiap batch. Batasnya mengikuti Surat Edaran Kepala Badan Gizi Nasional Nomor 16 Tahun 2026, yaitu paling lama empat jam sejak makanan matang. Batas itu menjadi lebih pendek, yaitu dua jam, bila suhu makanan berada di antara 5 dan 60 derajat Celsius. Empat jam bukan jaminan bahwa makanan aman. Makanan yang berbau, berubah warna, atau kemasannya rusak tetap harus ditolak. Aturannya dapat dilihat di Aturan Keamanan Pangan.

{{peran pengelola_dapur}}

## Petugas distribusi

Buka Surat Jalan, pilih tujuan, lalu tekan Catat keberangkatan ketika kendaraan berangkat. Cetak surat jalan bila sekolah memerlukan lembar kertas.

{{gambar petugas_distribusi}}

{{peran petugas_distribusi}}

### Isian menu MBG

{{modul mbg}}

# Panduan sekolah

Administrator sekolah memelihara data sekolahnya dan mencatat penerimaan makanan. Buka surat jalan yang tiba, pilih Diterima atau Ditolak, isi porsi yang diterima, suhu, dan nama penerima, tambahkan foto, lalu tanda tangani di layar. Kiriman yang ditolak harus memiliki alasan. Setelah makan selesai, isi Evaluasi Makanan dengan sisa porsi dan penilaian.

{{gambar admin_sekolah}}

Data siswa hanya berupa jumlah. Jangan menulis nama siswa pada catatan karena identitas siswa tidak boleh tampil kepada umum.

{{peran admin_sekolah}}

{{modul education}}

# Panduan UMKM

Pelaku UMKM mendaftarkan usahanya, mengunggah foto produk, mengatur stok, dan mencatat penjualan. Usaha tampil di pasar desa setelah diverifikasi operator desa. Stok berkurang saat penjualan disimpan dan kembali bila penjualan dibatalkan. Promosi menurunkan harga secara otomatis selama masa berlakunya.

{{gambar pelaku_umkm}}

{{peran pelaku_umkm}}

{{modul umkm}}

# Panduan masyarakat

Warga dapat membuka portal desa tanpa akun. Portal memuat profil, berita, agenda, layanan, statistik, transparansi anggaran, pasar desa, peta, dan pengaduan. Statistik ditampilkan sebagai jumlah, bukan nama.

{{gambar portal}}

Untuk mengadu, buka Pengaduan, pilih kategori, tulis judul dan uraian, lalu kirim. Nama boleh dikosongkan. Simpan nomor tiket dan kode lacak yang muncul, karena keduanya diperlukan untuk melihat perkembangan pengaduan. Jangan menulis NIK atau data kesehatan pada uraian.

Untuk memesan barang, buka Pasar desa, tekan Pesan, lalu isi nama, kontak, dan jumlah. Pembayaran dan pengiriman diatur langsung dengan penjual. Surat keterangan diajukan lewat OpenSID, dan syaratnya dapat dibaca pada halaman Layanan.

Warga yang memiliki akun dapat memantau pengaduan dan pesanannya setelah masuk. Tampilan pada ponsel menyesuaikan lebar layar.

{{gambar masyarakat}}

{{gambar ponsel}}

# GIS

Peta Desa menggabungkan batas wilayah, jalan, irigasi, lahan, sekolah, Posyandu, UMKM, proyek, dan sensor. Centang lapisan di kanan atas untuk menampilkan atau menyembunyikannya. Pakai alat di kiri peta untuk menggambar titik, garis, atau bidang, lalu isi nama dan lapisannya. Luas dan jarak dihitung otomatis.

Tombol GeoJSON mengunduh peta untuk QGIS. Tombol Impor menerima berkas GeoJSON berkoordinat WGS84 paling banyak 2.000 objek. Impor dibatalkan seluruhnya bila satu objek saja cacat. Batas yang digambar di sini bukan batas resmi. Rujukan resmi tetap peraturan bupati atau wali kota tentang batas desa.

{{modul gis}}

# IoT

Daftarkan alat di menu Perangkat, buka rinciannya, lalu terbitkan token. Token hanya ditampilkan sekali. Masukkan ID perangkat dan token ke alat, kemudian buka Pemantauan Sensor untuk melihat datanya. Alat dianggap luring bila tidak mengirim data dalam tiga kali jeda kirimnya, dengan batas paling singkat dua menit.

Isi Batas Ambang supaya pemberitahuan muncul ketika suhu atau kelembapan melewati batas. Data mentah direkap setiap hari dan dihapus setelah 90 hari, sedangkan rekapnya tetap disimpan. Tanpa alat fisik, alurnya dapat dicoba dengan simulator berikut.

```bat
python scripts\iot\simulator.py --id SENSOR-01 --jenis gudang --jeda 10
```

{{modul iot}}

# AI

Pusat Analitik memuat ringkasan, rekomendasi, neraca pangan, dan prediksi. Ringkasan dan rekomendasi dihitung dengan aturan tetap serta mencantumkan sumber datanya. Prediksi memerlukan layanan Python yang dinyalakan `start.bat`.

Pilih satu analisis, lalu jalankan. Hasil prediksi menampilkan garis perkiraan, rentang 80 persen, dan galat model dibandingkan dengan cara sederhana. Bila cara sederhana lebih tepat, pakai angka itu. Pesan Data belum cukup berarti riwayatnya terlalu pendek, dan aplikasi memang tidak menampilkan angka.

Neraca pangan mengubah gabah menjadi setara beras dengan rendemen 64,02 persen dari Survei Konversi Gabah ke Beras BPS 2018. Angkanya dapat diganti pada Data Referensi bila daerah memiliki angka sendiri. Defisit pada neraca tidak berarti warga kekurangan pangan, karena beras yang dibeli dari luar desa tidak tercatat.

Asisten Desa menjawab pertanyaan dari data yang boleh dibuka penanya dan menyebutkan sumbernya. Asisten menolak permintaan data pribadi. Periksa kembali jawabannya sebelum dipakai untuk keputusan yang berdampak pada warga.

{{modul referensi}}

# Laporan

Buka menu Laporan dan pilih jenisnya. Isi tanggal Dari dan Sampai atau tekan Bulan ini, lalu Terapkan. Bagian atas menampilkan jumlah dan grafik, sedangkan bagian bawah menampilkan pratinjau sampai 200 baris. Unduhan memuat baris lebih banyak daripada pratinjau.

Cetak membuka tampilan cetak peramban. PDF cocok untuk arsip, Excel untuk pengolahan lanjutan, dan CSV untuk aplikasi lain. Data terenkripsi seperti NIK tidak dimasukkan ke laporan umum. Laporan keuangan BUMDes dan laporan kasir memiliki halaman sendiri karena susunannya berbeda.
