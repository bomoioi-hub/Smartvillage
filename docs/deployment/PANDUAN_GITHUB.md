# Bekerja dengan GitHub

Repositori ini terbuka untuk umum. Semua yang diunggah dapat dibaca siapa saja, dan berkas yang sudah pernah diunggah tetap ada di riwayat walaupun kemudian dihapus. Jangan mengunggah kata sandi, kunci API, token, data penduduk, data kesehatan, cadangan basis data, atau `.env`. Berkas-berkas itu sudah tercantum di `.gitignore`, tetapi tetap periksa sebelum mengunggah.

## Mengambil dan memperbarui

```bash
git clone https://github.com/bomoioi-hub/Smartvillage.git smart-village
cd smart-village
git pull --ff-only
```

Pada komputer yang sudah terpasang, pakai `update.bat` karena skrip itu membuat cadangan sebelum mengambil versi baru.

## Mengubah kode

```bash
git switch -c perbaikan/nama-singkat
git add -p
git diff --cached
git commit -m "Jelaskan perubahan dan alasannya"
git push -u origin perbaikan/nama-singkat
```

`git diff --cached` menampilkan isi yang akan diunggah. Bacalah untuk memastikan tidak ada rahasia. Setelah itu buka pull request di GitHub, isi templatnya, dan tunggu pemeriksaan otomatis selesai.

## Menerbitkan versi

Nomor versi mengikuti Semantic Versioning. Perbarui `versi` di `config/smartvillage.php` dan `CHANGELOG.md`, gabungkan ke `main`, lalu buat tag.

```bash
git switch main && git pull --ff-only
git tag -a v1.0.0 -m "Versi 1.0.0"
git push origin v1.0.0
```

Tag berawalan `v` menjalankan alur rilis yang membuat berkas ZIP beserta pustaka PHP, sehingga pemakai di desa tidak memerlukan Composer.

## Bila rahasia terlanjur terunggah

Anggap rahasia itu sudah bocor. Ganti kata sandi atau tokennya lebih dahulu, baru bersihkan riwayat Git. Menghapus berkas pada commit berikutnya tidak menghilangkannya dari riwayat.
