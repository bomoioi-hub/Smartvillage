# Dokumentasi REST API

Alamat dasar API adalah `http://localhost/smart-village/api/v1`. Seluruh permintaan dan jawaban memakai JSON. Kirim header `Accept: application/json` supaya galat juga berbentuk JSON. API memakai izin, batas desa, dan validasi yang sama dengan aplikasi web.

## Masuk dan token

```bash
curl -X POST http://localhost/smart-village/api/v1/masuk \
  -H "Accept: application/json" \
  -d "username=demo.operator1" --data-urlencode "password=KATA_SANDI" -d "perangkat=ponsel-kantor"
```

Jawabannya berisi `token` yang berlaku 30 hari dan `berlaku_sampai`. Kirim token itu pada header `Authorization: Bearer TOKEN`. Token tidak diterbitkan untuk akun yang masih memakai kata sandi awal. `POST /keluar` mencabut token yang sedang dipakai.

## Daftar alamat

| Metode dan alamat | Akses | Kegunaan |
|---|---|---|
| `POST /masuk` | umum | Menukar nama pengguna dan kata sandi dengan token |
| `POST /keluar` | token | Mencabut token |
| `GET /saya` | token | Identitas, peran, cakupan, daftar desa, dan izin |
| `GET /modul` | token | Daftar modul dan kolom yang boleh dilihat akun ini |
| `GET /dasbor` | token | Angka ringkasan sesuai cakupan |
| `GET /data/{modul}/{resource}` | token | Daftar data |
| `POST /data/{modul}/{resource}` | token | Menambah data |
| `GET /data/{modul}/{resource}/{id}` | token | Rincian satu data |
| `PATCH /data/{modul}/{resource}/{id}` | token | Mengubah sebagian kolom |
| `DELETE /data/{modul}/{resource}/{id}` | token | Menghapus; data masih tersimpan sebagai arsip |
| `GET /publik/desa` | umum | Daftar desa aktif |
| `GET /publik/desa/{slug}/statistik` | umum | Statistik agregat yang aman dipublikasikan |
| `POST /api/iot/v1/telemetri` | token perangkat | Kiriman sensor; alamat ini tidak memakai awalan `/v1` di depan |

Nama modul, resource, dan kolom dapat dibaca dari `GET /modul`, dan daftar lengkapnya ada di [docs/architecture/DATABASE_SCHEMA.md](../architecture/DATABASE_SCHEMA.md).

## Membaca data

```bash
curl -H "Authorization: Bearer TOKEN" "http://localhost/smart-village/api/v1/data/farming/lahan?per_halaman=1"
```

```json
{
  "data": [{"id": 6, "village_id": 1, "petani_id": 6, "nama": "Petak Yuni Lubis", "jenis_lahan": "sawah_irigasi", "luas_ha": 1.65}],
  "meta": {"halaman": 1, "per_halaman": 1, "total": 6, "halaman_terakhir": 6}
}
```

Parameter `page` memilih halaman, `per_halaman` menerima 1 sampai 100, sedangkan `dari` dan `sampai` menyaring tanggal pada data yang memiliki tanggal. Kolom bertanda saringan juga dapat dipakai langsung, misalnya `?jenis_lahan=sawah_irigasi`.

## Memilih desa

Akun desa selalu bekerja pada desanya sendiri. Akun kecamatan ke atas membaca gabungan desa dalam wilayahnya dan dapat membatasi satu desa dengan header `X-Village-Id`. Desa di luar kewenangan dijawab 403, dan data desa lain yang ditebak lewat nomor dijawab 404.

## Mengirim data sensor

Daftarkan perangkat di menu Smart IoT, terbitkan tokennya, lalu kirim data seperti berikut.

```bash
curl -X POST http://localhost/smart-village/api/iot/v1/telemetri \
  -H "Content-Type: application/json" -H "X-Device-Id: SENSOR-01" -H "X-Device-Token: TOKEN_PERANGKAT" \
  -d '{"data": {"suhu": 28.4, "kelembapan": 63.1}}'
```

Satu kiriman memuat 1 sampai 20 parameter. `waktu` boleh ditambahkan bila perangkat menyimpan data saat jaringan putus, paling lama 7 hari ke belakang. Simulator dan contoh ESP32 ada di folder `scripts/iot`.

## Kode jawaban dan batas

| Kode | Arti |
|---|---|
| 200, 201, 204 | Berhasil |
| 401 | Token tidak ada, salah, atau kedaluwarsa |
| 403 | Peran tidak berizin atau desa di luar kewenangan |
| 404 | Data tidak ada atau bukan milik desa Anda |
| 405 | Data hanya baca, misalnya hasil sinkronisasi atau transaksi kasir |
| 422 | Isian tidak sah; rinciannya pada `errors` |
| 429 | Terlalu banyak permintaan |

Batasnya 120 permintaan per menit untuk pemilik token, 20 per menit untuk masuk dan alamat publik yang mengirim data, dan 600 per menit untuk setiap perangkat IoT.

## OpenAPI, token, dan idempotensi

Spesifikasi OpenAPI tersedia di `GET /api/v1/openapi.json`, dan halaman dokumentasinya ada pada menu Sistem, API dan webhook. Token juga dapat dibuat di menu itu dengan nama serta masa berlaku sendiri. `GET /api/v1/kesehatan` menunjukkan keadaan layanan.

Sertakan header `Idempotency-Key` berisi 8 sampai 100 huruf, angka, garis bawah, atau tanda hubung ketika menambah data dari jaringan yang tidak stabil. Permintaan ulang dengan kunci dan isi yang sama tidak membuat data kedua dan dijawab dengan header `Idempotency-Replayed: true`. Kunci yang sama dengan isi berbeda ditolak.

## Webhook

Webhook mengirim perubahan data ke alamat HTTPS publik. Kiriman memuat header `X-SmartVillage-Event`, `X-SmartVillage-Delivery`, dan `X-SmartVillage-Signature`. Kiriman yang gagal diulang dengan jeda 1, 2, 4, 8, dan 16 menit, lalu dinyatakan gagal setelah percobaan keenam.

```python
import hashlib
import hmac


def sah(rahasia: str, badan: bytes, tanda: str) -> bool:
    harapan = "sha256=" + hmac.new(rahasia.encode(), badan, hashlib.sha256).hexdigest()
    return hmac.compare_digest(harapan, tanda)
```

Fungsi itu menghitung ulang tanda tangan dari isi mentah yang diterima, lalu membandingkannya dengan header. `badan` harus berupa byte asli sebelum JSON diurai karena perubahan spasi pun menghasilkan tanda berbeda. `compare_digest` dipakai supaya lama pembandingan tidak memberi petunjuk kepada penyerang. Simpan nomor pada `X-SmartVillage-Delivery` untuk mengabaikan kiriman yang sama.

![API dan webhook](../screenshots/37-kelola-api.png)
