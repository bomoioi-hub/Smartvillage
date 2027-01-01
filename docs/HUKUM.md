# Village Legal Intelligence

Modul ini membantu perangkat desa mencari ketentuan dan menemukan dugaan masalah pada rancangan peraturan. Seluruh prosesnya memakai aturan dan kemiripan teks yang dapat ditelusuri, tanpa model bahasa. Hasilnya bahan kajian, bukan pendapat hukum, dan setiap temuan harus diputus peninjau manusia.

## Basis regulasi

Administrator kabupaten ke atas memasukkan identitas peraturan, tautan sumber resmi, dan teksnya. Teks dipecah menurut pasal dan ayat. Setiap pemuatan ulang menjadi versi baru sehingga hasil lama tetap dapat dijelaskan. Aplikasi hanya menyertakan daftar awal identitas peraturan. Teks lengkapnya tidak disertakan karena harus diambil dari sumber resmi oleh pengelola.

| Ketentuan yang dipakai aturan pemeriksaan | Sumber |
|---|---|
| Pasal 69 UU Nomor 6 Tahun 2014: jenis peraturan di desa dan evaluasi rancangan tertentu | [pasal.id](https://pasal.id/peraturan/uu/uu-no-6-tahun-2014/pasal-69) |
| UU Nomor 3 Tahun 2024: perubahan kedua UU Desa | [BPK](https://peraturan.bpk.go.id/Details/283617/uu-no-3-tahun-2024) |
| Pasal 15 ayat (1) UU Nomor 12 Tahun 2011: peraturan yang boleh memuat ketentuan pidana | [Hukumonline](https://www.hukumonline.com/klinik/a/bolehkah-peraturan-menteri-memuat-sanksi-pidana-lt5264d6b08c174) |
| Permendagri Nomor 111 Tahun 2014: pedoman teknis peraturan di desa | [peraturan.go.id](https://peraturan.go.id/files/bn2091-2014.pdf) |
| PP Nomor 16 Tahun 2026: pengganti PP Nomor 43 Tahun 2014 | [DDTC News](https://news.ddtc.co.id/berita/nasional/1820017/pp-162026-atur-alokasi-bagian-hasil-pdrd-untuk-desa) |

Status Permendagri 111/2014 dan 47/2016 setelah PP 16/2026 belum dapat dipastikan. Naskah PP yang terbaca selama pengembangan terpotong pada Pasal 154, sehingga ketentuan peralihan dan penutupnya perlu diperiksa pada sumber resmi.

## Cara pemeriksaan

Pemeriksaan pertama melihat kerangka, yaitu Menimbang, Mengingat, Memutuskan, urutan nomor pasal, dan rujukan ke pasal yang tidak ada. Pemeriksaan kedua mencari peraturan yang dirujuk dan statusnya. Pemeriksaan ketiga menandai kata yang kabur, ketentuan pidana, dan pungutan. Pemeriksaan terakhir membandingkan setiap ketentuan dengan basis regulasi memakai kosinus TF-IDF. Pasangan dengan kemiripan mulai 0,45 diperiksa pertentangan norma, angka, atau keharusannya, sedangkan kemiripan mulai 0,85 ditandai tumpang tindih. Hierarki peraturan hanya menentukan nama arah perbandingan dan tidak memutus keabsahan.

Pencarian memakai BM25 dan selalu menampilkan kutipan, sumber, dan versi teks. Bila tidak ada yang cocok, aplikasi mengatakan ketentuan tidak ditemukan pada regulasi yang dimuat.

## Hasil pengukuran

Pengukuran memakai 20 pasangan norma rekaan yang ditulis orang yang sama dengan pembuat aturan. Pada contoh itu, potensi konflik memperoleh presisi 1,00 dan perolehan 0,88, tumpang tindih 1,00 dan 1,00, sedangkan enam dari enam pertanyaan pencarian menempatkan pasal yang tepat pada urutan pertama. Satu konflik yang ditulis dengan kata yang sama sekali berbeda tidak terdeteksi. Kelemahan itu wajar bagi metode berbasis kata.

Angka ini tidak dapat digeneralisasi. Contohnya sedikit, buatan sendiri, dan ambangnya ditetapkan pada contoh yang sama. Angkanya hanya membuktikan bahwa kode bekerja seperti yang dirancang.

## Potensi bias

Hasil bergantung pada regulasi yang dimuat. Basis yang hanya berisi peraturan pusat akan tampak menemukan lebih banyak konflik vertikal dan melewatkan peraturan daerah. Hukum adat, kekhususan daerah, putusan pengadilan, dan bahasa daerah tidak ikut dinilai kecuali teksnya dimuat. Kata "wajib" dan "dilarang" lebih mudah terdeteksi daripada norma yang ditulis halus, sehingga gaya penulisan rancangan memengaruhi jumlah temuan. Karena itu cakupan pembanding selalu ditulis pada hasil, dan keputusan peninjau disimpan agar dapat dievaluasi.
