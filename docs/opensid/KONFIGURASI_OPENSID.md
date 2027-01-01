# Integrasi OpenSID

OpenSID tetap menjadi inti administrasi desa. Kependudukan, surat, keuangan desa, dan inventaris dikelola di OpenSID, lalu Smart Village AI membacanya. Smart Village AI tidak pernah menulis ke basis data OpenSID dan tidak menyalin fitur yang sudah ada di sana.

Hasil audit di bawah berasal dari kode sumber resmi [OpenSID/OpenSID](https://github.com/OpenSID/OpenSID) versi 2607.0.1, commit `5bcb595f961a3d6ce9d826fcd43bfed233f0e458`, lisensi GPL-3.0.

## Kecocokan versi

OpenSID 2607.0.1 mensyaratkan PHP 8.1 sampai 8.2 serta MySQL di bawah 8.0 atau MariaDB 10.3 ke atas. Smart Village AI mensyaratkan PHP 8.3 ke atas dan MySQL 8. Keduanya tidak dapat memakai PHP dan server basis data yang sama. Susunan yang disarankan pada satu komputer adalah XAMPP dengan PHP 8.2 di `C:\xampp82` porta 8082 untuk OpenSID beserta MariaDB 3306, dan XAMPP dengan PHP 8.3 di `C:\xampp` porta 80 untuk Smart Village AI beserta MySQL 8 porta 3307. OpenSID juga boleh berada di komputer atau server lain selama dapat dihubungi.

## Dua cara menyambung

Cara yang disarankan adalah akun basis data baca saja. OpenSID versi ini tidak menyediakan API untuk ringkasan penduduk rinci, surat, anggaran, dan inventaris, sehingga datanya hanya dapat dibaca langsung. Smart Village AI memeriksa hak akun dengan `SHOW GRANTS` setiap kali tersambung dan menolak akun yang dapat menulis.

Cara kedua adalah HTTP melalui `internal_api` OpenSID. Jalur ini hanya mencakup aparatur, pembangunan, dan jumlah penduduk per dusun. Entitas lain dilaporkan sebagai "tidak didukung jalur ini", bukan dianggap berhasil.

## Membuat akun baca saja

Masuk ke MariaDB milik OpenSID sebagai admin, lalu jalankan perintah berikut. Ganti `opensid`, alamat, dan kata sandinya.

```sql
CREATE USER 'smart_village_baca'@'127.0.0.1' IDENTIFIED BY 'GANTI_DENGAN_KATA_SANDI_KUAT';
GRANT SELECT ON opensid.* TO 'smart_village_baca'@'127.0.0.1';
```

## Menyambungkan desa

Masuk sebagai superadmin atau operator desa, pilih desa, lalu buka Integrasi OpenSID. Pilih Basis data dengan akun baca saja, isi host, porta, nama basis data, akun, dan kata sandi. Bila basis data OpenSID memuat beberapa desa, isi juga `config_id` desa tersebut. Tekan Simpan dan uji. Kata sandi disimpan terenkripsi, tidak pernah ditampilkan kembali, dan harus diketik ulang bila host atau porta diganti.

Tekan Sinkronkan sekarang untuk mengambil data pertama kali. Setelah itu penjadwal mengulanginya sesuai jeda yang diisi, selama `start.bat` berjalan. Riwayat menampilkan jumlah data baru, berubah, dihapus, dan konflik untuk setiap entitas. Sinkronisasi yang gagal dicoba lagi oleh penjadwal, dan data lama tidak dihapus.

## Pemetaan data

| Data Smart Village | Tabel OpenSID | Yang diambil |
|---|---|---|
| Statistik penduduk | `tweb_penduduk`, `tweb_keluarga`, `tweb_wil_clusterdesa` | Hanya jumlah per jenis kelamin, umur, dusun, dan kelompok lain. Nama dan NIK tidak dibaca. |
| Aparatur | `tweb_desa_pamong`, `ref_jabatan` | Nama, gelar, jabatan, nomor SK, dan masa jabatan. NIK tidak diambil. |
| Layanan surat | `log_surat`, `tweb_surat_format` | Tanggal, jenis, nomor, penanda tangan, dan status. Nama pemohon tidak diambil. |
| Permohonan surat | `permohonan_surat`, `tweb_surat_format` | Tanggal, jenis, nomor antrean, dan status. |
| Surat masuk dan keluar | `surat_masuk`, `surat_keluar` | Tanggal, nomor, pengirim atau tujuan, dan isi singkat. |
| Inventaris | `inventaris_tanah`, `inventaris_peralatan`, `inventaris_gedung`, `inventaris_jalan`, `inventaris_asset`, `inventaris_kontruksi` | Nama barang, kode, tahun, asal, dan harga. |
| Anggaran | `keuangan`, `keuangan_template` | Baris rincian tanpa anak, supaya jumlahnya tidak terhitung ganda. |
| Pembangunan | `pembangunan` | Judul, tahun, sumber dana, anggaran, lokasi, dan koordinat. |

Penulisan `inventaris_kontruksi` mengikuti nama tabel aslinya di OpenSID.

## Duplikasi dan konflik

Setiap baris OpenSID dicatat pasangannya di tabel `opensid_pemetaan` beserta sidik isinya, sehingga sinkronisasi ulang tidak menggandakan data. Konflik terjadi bila data yang sama diubah di kedua aplikasi sejak sinkronisasi terakhir. Kebijakan Ikuti OpenSID langsung memakai isi OpenSID. Kebijakan Tinjau satu per satu menahan perubahan sampai petugas memilih salah satunya di halaman Integrasi.

## Yang sudah dan belum diuji

Sinkronisasi diuji terhadap MariaDB 10.11 dengan 243 tabel yang dibentuk dari berkas migrasi OpenSID 2607.0.1 dan diisi data rekaan. Yang diuji meliputi penolakan akun bertulis, basis data gabungan, semua entitas, pengulangan, perubahan, penghapusan, konflik, dan server mati. Jalur HTTP diuji dengan balasan tiruan. Sambungan ke OpenSID yang sedang dipakai desa belum diuji, jadi cocokkan jumlahnya dengan laporan OpenSID pada sinkronisasi pertama.

## Catatan keamanan untuk OpenSID

Dari pembacaan kode, model pamong pada `internal_api/pemerintah` tampaknya tidak menyembunyikan kolom NIK. Hal ini belum dibuktikan pada server yang berjalan. Batasi akses `internal_api` ke jaringan lokal sampai pengelola OpenSID memastikannya.
