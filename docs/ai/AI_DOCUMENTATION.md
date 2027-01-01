# Dokumentasi kecerdasan buatan

Aplikasi memakai beberapa metode yang masing-masing dibatasi pada pekerjaan yang hasilnya dapat diperiksa. Semua berjalan pada komputer sendiri. Tidak ada layanan AI berbayar atau eksternal yang dipanggil.

| Bagian | Metode | Keluaran | Keputusan akhir |
|---|---|---|---|
| Kualitas data dan duplikasi | Aturan dan kemiripan teks | Temuan dan dugaan ganda | Petugas verifikasi |
| AI Village Advisor | Aturan kesenjangan skor, bukan pembelajaran mesin | Usulan prioritas | Kepala Desa melalui musyawarah |
| Pemeriksaan peraturan | BM25, TF-IDF, dan aturan kata | Dugaan konflik beserta kutipan | Peninjau hukum |
| Prediksi | Metode naif, musiman, rerata, regresi, dan Random Forest, dipilih lewat uji mundur | Angka, rentang, dan galat | Pengelola modul |
| Anomali | Isolation Forest | Transaksi yang perlu dilihat | Pengelola atau auditor |
| Pengelompokan petani | K-Means | Kelompok produktivitas | Petugas pertanian |
| Pola pembelian | Dukungan dan keyakinan pasangan | Barang yang sering dibeli bersama | Pengelola BUMDes |
| Saran kategori aduan | TF-IDF n-gram huruf dan regresi logistik | Satu kategori atau "Tidak yakin" | Petugas pelayanan |
| Asisten | Pencocokan maksud dan kueri tetap | Jawaban dari data desa | Pembaca |

Ollama bersifat pilihan dan hanya merapikan kalimat asisten. Angkanya tetap berasal dari kueri aplikasi. Jika `OLLAMA_URL` kosong, asisten tetap bekerja.

## Kapan model menolak menjawab

Prediksi memerlukan jumlah periode minimum dan dibandingkan dengan metode naif. Saran kategori aduan memerlukan sedikitnya 60 aduan berlabel dan 8 contoh per kategori. Seperlima data terbaru dipakai sebagai data uji, hasilnya harus melampaui tebakan kelas terbanyak, dan F1 makro harus mencapai 0,5. Aduan dengan peluang di bawah 0,45 ditandai "Tidak yakin". Bila syarat tidak terpenuhi, layar menjelaskan kekurangannya.

## Kartu model dan pelatihan ulang

Halaman Kartu Model menampilkan sumber data, fitur, cara evaluasi, batas pemakaian, metode terpilih, waktu pelatihan, sidik SHA-256 data, versi aplikasi, dan versi pustaka. Ramalan lama dibandingkan dengan angka yang kemudian terjadi. Perintah `sv:latih-ai` berjalan setiap Senin pukul 03.10 untuk analisis yang pernah berhasil. Petugas diberi tahu bila galatnya memburuk lebih dari seperempat.

![Kartu model](../screenshots/36-kartu-model.png)

## Hasil pada data demo

| Analisis | Galat MAPE |
|---|---|
| Panen bulanan | 11,66% |
| Pengeluaran stok mingguan | 12,11% |
| Porsi MBG harian | 1,97% |
| Omzet BUMDes harian | 42,92% |
| Permintaan UMKM bulanan | 3,82% |

Data demo dibuat oleh program dengan pola yang teratur, sehingga angka tersebut tidak menggambarkan ketepatan di desa. Angka omzet memperlihatkan bahwa prediksi harian usaha kecil dapat meleset jauh walaupun datanya buatan. Pengelompokan petani dan saran kategori aduan menjawab data belum cukup.

## Data pribadi

NIK, nomor KK, nama, dan kontak tidak dikirim ke layanan Python. Saran kategori memakai judul dan uraian aduan. Warga dapat menulis data pribadi di sana, sehingga layanan hanya boleh dijalankan pada `127.0.0.1`. Token antara Laravel dan layanan dibuat acak saat pemasangan.

## Menjalankan layanan

```bash
php scripts/kelola.php pasang-ai
cd ai-services && uvicorn main:app --host 127.0.0.1 --port 8100
```

Perintah pertama membuat lingkungan Python dan memasang pustakanya. Perintah kedua menyalakan FastAPI yang hanya dapat dihubungi dari komputer itu. Di Windows kedua langkah dikerjakan oleh `start.bat`.

## Yang belum dibuat

Analisis sentimen, prediksi harga komoditas, penilaian risiko lingkungan, analisis anggaran dengan pembelajaran mesin, dan pengolahan citra belum tersedia. Data berlabel untuk menguji semuanya belum ada. Cara mengevaluasi pemeriksa peraturan dijelaskan pada [HUKUM.md](../HUKUM.md).
