# Portal Berita Desa

Portal di alamat `/berita` menggabungkan berita dan pengumuman dari semua desa aktif. Setiap desa tetap memiliki halaman beritanya sendiri di `/desa/{nama-desa}/berita`.

Bila aplikasi melayani lebih dari satu desa, portal ini juga menjadi halaman utama di alamat `/`, sedangkan daftar desa berada di `/desa`. Bila hanya ada satu desa aktif, `/` langsung menuju beranda desa itu.

## Menerbitkan berita

Buka Smart Governance, Berita dan Pengumuman, lalu tambah data. Isi kategori, judul, ringkasan, isi, gambar, dan nama penulis. Berita berstatus draf tidak terlihat oleh umum. Setelah statusnya diubah menjadi terbit dan tanggal terbitnya tiba, berita tampil di portal desa dan Portal Berita Desa.

Tanda Berita utama mendahulukan berita di halaman depan. Lepaskan tanda itu setelah beritanya tidak lagi penting, karena berita utama yang lama tetap didahulukan. Data berjenis potensi hanya tampil di profil desa.

## Membaca

Pembaca dapat memilih kategori, desa, atau jenis, dan mencari kata pada judul, ringkasan, serta isi. RSS tersedia di `/berita/rss` dan memuat 30 berita terbaru.

## Batasan

Hanya berita terbit dari desa aktif yang ditampilkan, siapa pun yang membukanya. Isi berita ditampilkan sebagai teks biasa, sehingga kode HTML tidak dijalankan. Komentar pembaca dan hitungan pembaca belum tersedia. Setiap berita dimiliki satu desa, sehingga berita dari kecamatan atau kabupaten perlu diterbitkan melalui salah satu desa.

Periksa izin orang yang tampil pada foto sebelum menerbitkannya, terutama anak-anak. Jangan memuat NIK, nomor KK, atau data kesehatan warga.

![Portal Berita Desa](../screenshots/28-portal-berita.png)
