# Cadangan

Penjadwal membuat cadangan setiap hari pukul 01.30 selama `start.bat` berjalan dan komputer menyala. Untuk membuatnya sendiri, buka Cadangan lalu tekan Buat cadangan, atau jalankan `backup.bat`. Berkasnya berupa ZIP terenkripsi AES-256 yang memuat dua basis data dan berkas unggahan, tersimpan di `storage\app\backup`. Cadangan terjadwal disimpan 14 buah terakhir, sedangkan cadangan yang dibuat sendiri tidak dihapus otomatis.

Kata sandinya ada pada `BACKUP_PASSWORD` di `.env`. Catat di tempat lain, karena cadangan tidak dapat dibuka tanpanya. Salin cadangan ke diska luar setidaknya seminggu sekali. Cadangan yang hanya berada di komputer yang sama ikut hilang bila komputernya rusak.

Tombol Periksa mencocokkan sidik berkas dan mencoba membukanya tanpa mengubah data.

# Pemulihan

Pemulihan mengganti seluruh data sekarang dengan isi cadangan. Beri tahu petugas lain agar berhenti bekerja lebih dahulu. Buka Cadangan, tekan Pulihkan pada berkas yang dipilih, ketik PULIHKAN, lalu isi kata sandi Anda. Aplikasi membuat cadangan keadaan sekarang sebelum memulai, sehingga pemulihan yang keliru masih dapat dibatalkan. Basis data OpenSID tidak disentuh.

Bila aplikasi tidak dapat dibuka, jalankan `restore.bat`, pilih nomor cadangan, lalu ketik PULIHKAN. Untuk memindahkan aplikasi ke komputer baru, salin juga `.env` lama supaya data terenkripsi tetap terbaca. Lakukan latihan pemulihan di komputer lain sekurang-kurangnya setahun sekali.

# Keamanan

Setiap petugas memakai akun sendiri. Nonaktifkan akun petugas yang berhenti pada hari yang sama. Pakai kata sandi yang panjang dan berbeda dari layanan lain, serta kunci layar komputer ketika ditinggalkan.

Beri peran yang paling sempit untuk pekerjaan itu. Data kesehatan hanya untuk petugas Posyandu dan tenaga kesehatan. Periksa Audit log secara berkala untuk melihat siapa membuka data yang dilindungi.

Jangan membuka aplikasi ke internet tanpa HTTPS. Jangan membuka porta MySQL ke jaringan. Jangan mengirim `.env`, cadangan, atau hasil ekspor lewat percakapan umum. Bila ada dugaan kebocoran, ganti kata sandi, simpan audit log, dan laporkan kepada kepala desa. Undang-Undang Nomor 27 Tahun 2022 mengatur kewajiban pengendali data pribadi.

# Pemecahan masalah

Jalankan `check-system.bat` lebih dahulu. Baris GAGAL disertai penyebabnya, sedangkan baris OPSIONAL tidak menghalangi aplikasi.

Bila halaman tidak terbuka, periksa Apache di XAMPP Control Panel. Bila muncul pesan basis data, buka Services Windows dan pastikan layanan MySQL 8 berjalan. Bila menu tidak muncul, peran Anda belum memiliki izinnya atau modulnya dimatikan. Bila data kosong pada akun wilayah, periksa pemilih desa di bagian atas.

Bila tombol Tambah tidak ada, data itu berasal dari OpenSID atau terisi otomatis dari transaksi. Bila pemberitahuan dan sinkronisasi berhenti, jalankan kembali `start.bat`. Bila lupa kata sandi, mintalah admin desa mengaturnya ulang. Masalah pemasangan yang lebih teknis dijelaskan pada `docs/installation/TROUBLESHOOTING.md`.

# Pemasangan di server

Aplikasi dapat dipindahkan ke server Linux bila perlu dibuka dari luar kantor. Server memerlukan PHP 8.3, MySQL 8, Nginx atau Apache, dan sertifikat HTTPS. Akar situs harus menunjuk ke folder `public`. Penjadwal dijalankan lewat cron dan layanan AI lewat systemd.

Langkah lengkap, berkas konfigurasi Nginx, dan cara memperbarui ada di `docs/deployment/INSTALLATION_VPS.md`. Sewa server dan domain biasanya berbayar, sehingga keputusan itu berada pada pemerintah desa.
