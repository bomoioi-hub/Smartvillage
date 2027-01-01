# Pemasangan di Windows

Cara yang dianjurkan di Windows adalah XAMPP untuk Apache dan PHP, ditambah MySQL 8 pada porta 3307. Langkah lengkapnya ada di [INSTALLATION_XAMPP.md](INSTALLATION_XAMPP.md). Dokumen ini menjelaskan pilihannya dan hal khusus Windows.

MariaDB bawaan XAMPP tidak dapat dipakai karena aplikasi memerlukan fitur MySQL 8. MariaDB itu boleh tetap berjalan di porta 3306 untuk OpenSID. OpenSID 2607.0.1 memerlukan PHP 8.2 ke bawah, sedangkan SmartVillage AI memerlukan PHP 8.3 ke atas, sehingga keduanya memakai folder XAMPP yang berbeda.

Unduh ZIP dari halaman rilis karena sudah memuat pustaka PHP. Ekstrak ke `C:\xampp\htdocs\smart-village`, lalu klik dua kali `install.bat`. Setelah selesai, `start.bat` menyalakan penjadwal dan layanan AI, `stop.bat` menghentikannya, `check-system.bat` memeriksa keadaan, `backup.bat` membuat cadangan, `restore.bat` memulihkan, dan `update.bat` memperbarui.

Jangan menaruh aplikasi di folder OneDrive karena penyelarasan dapat mengunci berkas. Bila SmartScreen menampilkan peringatan, periksa bahwa berkas berasal dari halaman rilis resmi sebelum melanjutkan. Jalur instalasi sebaiknya tidak memuat spasi.

Pemasangan utuh pada Windows 10 atau 11 belum pernah dijalankan pembuatnya. Berkas `.bat` hanya dicoba sebagian melalui Wine. Bila Anda menjadi penguji pertama, ikuti [prosedur uji Windows](../testing/WINDOWS_TEST_PROCEDURE.md) dan kirimkan hasilnya.
