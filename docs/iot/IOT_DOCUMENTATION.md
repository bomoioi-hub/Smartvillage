# Dokumentasi IoT

Perangkat mengirim data melalui HTTP ke aplikasi. Setiap perangkat memiliki nomor dan token sendiri, sehingga satu alat yang hilang dapat dicabut tanpa mengganggu alat lain. Seluruh pengujian memakai simulator dan jembatan MQTT lokal. Sketsa ESP32 disediakan, tetapi belum pernah dicoba pada alat fisik.

```mermaid
flowchart LR
  A[Sensor atau simulator] -->|HTTPS dan token| T[Telemetri]
  M[Broker MQTT] --> J[jembatan_mqtt.py] --> T
  T --> V[Validasi nilai dan waktu]
  V --> D[(data_sensor)]
  V --> B[Batas ambang] --> I[Insiden dan pemberitahuan]
  D --> R[Rekap harian]
```

## Mendaftarkan perangkat

Buka Smart IoT, Perangkat, lalu isi nomor, jenis, kelompok, lokasi, dan jeda kirim. Terbitkan token dari halaman rinciannya dan salin saat itu juga karena basis data hanya menyimpan sidiknya. Atur batas ambang setelah data pertama masuk. Catat kalibrasi, penggantian baterai, dan perbaikan pada Pemeliharaan Perangkat.

## Mengirim telemetri

```bash
curl -X POST https://ALAMAT/api/iot/v1/telemetri \
  -H "Content-Type: application/json" -H "X-Device-Id: SENSOR-01" -H "X-Device-Token: $TOKEN_PERANGKAT" \
  -d '{"data": {"suhu": 28.4, "kelembapan": 63.1}, "firmware": "1.1.0"}'
```

Satu kiriman memuat 1 sampai 20 parameter. `waktu` boleh diisi untuk data yang tertunda, paling lama tujuh hari. `firmware` bersifat pilihan dan memperbarui versi yang tampil pada daftar perangkat. Jawaban memuat jumlah data yang diterima, waktu server, dan jeda kirim yang dianjurkan. Batasnya 600 permintaan per menit untuk setiap perangkat.

## Mencoba tanpa alat

```bash
python scripts/iot/simulator.py --url http://localhost/smart-village --id SENSOR-01 --jenis gudang --jeda 10
```

Simulator ditulis dengan pustaka bawaan Python. Program itu membuat nilai yang naik dan turun mengikuti jam, menambahkan sedikit derau, lalu mengirimnya ke alamat yang sama dengan alat sungguhan. Token diminta lewat layar supaya tidak tersimpan pada riwayat terminal. Untuk broker MQTT, jalankan `scripts/iot/jembatan_mqtt.py`. Program itu berlangganan topik, memeriksa isinya, lalu meneruskannya ke REST API.

## Perilaku sistem

Perangkat dianggap luring setelah tidak mengirim selama tiga kali jedanya, paling cepat dua menit. Nilai yang melewati ambang membuat insiden. Insiden bertingkat waspada ke atas yang belum diterima petugas akan dieskalasi, dengan bawaan 30 menit. Data mentah disimpan 90 hari dan sesudah itu hanya rekap hariannya yang tersisa. Lama simpannya diatur melalui `SENSOR_RETENTION_DAYS`.

Aplikasi hanya mencatat dan memberi tahu. Perintah balik untuk menyalakan pompa atau alat lain tidak disediakan, karena kendali alat memerlukan pengamanan fisik yang belum diuji.

![Pemantauan sensor](../../screenshots/operator_iot/02-kerja.png)
