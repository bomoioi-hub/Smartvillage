<?php
// Data anak dan penerima bantuan disimpan seperlunya; nama dan kontak terenkripsi, tanpa NIK.
return ['key' => 'literasi', 'nama' => 'Pendidikan dan Perpustakaan', 'ikon' => 'book', 'urutan' => 71, 'menu' => [
    ['label' => 'Ringkasan Pendidikan', 'ikon' => 'bar-chart', 'route' => 'literasi.ringkasan', 'izin' => 'literasi.buku_pustaka.laporan'],
], 'resources' => [
    'buku_pustaka' => ['label' => 'Koleksi Buku', 'ikon' => 'book', 'judul' => 'judul', 'fields' => [
        'kode' => 'str|Kode koleksi|!*u', 'judul' => 'str|Judul|!*', 'pengarang' => 'str|Pengarang|*', 'penerbit' => 'str|Penerbit|', 'tahun' => 'int|Tahun terbit|', 'isbn' => 'str|ISBN|', 'kategori' => 'enum:umum,anak,pertanian,kesehatan,agama,keterampilan,fiksi,referensi|Kategori|!*?', 'jumlah' => 'int|Jumlah eksemplar|!*|1', 'rak' => 'str|Lokasi rak|*',
    ]],
    'anggota_pustaka' => ['label' => 'Anggota Perpustakaan', 'ikon' => 'person-badge', 'judul' => 'nomor', 'sensitif' => true, 'fields' => [
        'nomor' => 'str|Nomor anggota|!*u', 'nama' => 'enc|Nama|!*', 'kontak' => 'enc|Kontak|', 'golongan' => 'enum:anak,pelajar,umum|Golongan|!*?|umum', 'aktif' => 'bool|Aktif|*?|1',
    ]],
    'pinjaman_buku' => ['label' => 'Peminjaman Buku', 'ikon' => 'arrow-left-right', 'judul' => 'nomor', 'tanggal' => 'tanggal_pinjam', 'aksi' => 'pinjaman', 'fields' => [
        'nomor' => 'str|Nomor|~*u', 'buku_pustaka_id' => 'fk:literasi.buku_pustaka|Buku|!*?', 'anggota_pustaka_id' => 'fk:literasi.anggota_pustaka|Anggota|!*', 'tanggal_pinjam' => 'date|Tanggal pinjam|!*', 'jatuh_tempo' => 'date|Jatuh tempo|!*', 'tanggal_kembali' => 'date|Tanggal kembali|~*', 'status' => 'enum:dipinjam,dikembalikan,hilang|Status|~*?|dipinjam', 'catatan' => 'text|Catatan|',
    ]],
    'kegiatan_literasi' => ['label' => 'Kegiatan Literasi', 'ikon' => 'easel', 'judul' => 'nama', 'tanggal' => 'tanggal', 'fields' => [
        'nama' => 'str|Nama kegiatan|!*', 'jenis' => 'enum:membaca,menulis,literasi_digital,literasi_keuangan,keaksaraan|Jenis|!*?', 'tanggal' => 'date|Tanggal|!*', 'tempat' => 'str|Tempat|*', 'peserta_laki' => 'int|Peserta laki-laki|!*|0', 'peserta_perempuan' => 'int|Peserta perempuan|!*|0', 'hasil' => 'text|Hasil|',
    ]],
    'guru_sekolah' => ['label' => 'Guru dan Tenaga Pendidik', 'ikon' => 'person-workspace', 'judul' => 'nama', 'fields' => [
        'sekolah_id' => 'fk:education.sekolah|Sekolah|!*?', 'nama' => 'str|Nama|!*', 'tugas' => 'str|Mata pelajaran atau tugas|!*', 'kepegawaian' => 'enum:asn,honorer,yayasan,relawan|Kepegawaian|!*?', 'pendidikan' => 'enum:SMA,D1,D2,D3,S1,S2,S3|Pendidikan terakhir|*?', 'kontak' => 'enc|Kontak|', 'aktif' => 'bool|Aktif|*?|1',
    ]],
    'anak_putus_sekolah' => ['label' => 'Penanganan Anak Putus Sekolah', 'ikon' => 'person-exclamation', 'judul' => 'nomor', 'sensitif' => true, 'fields' => [
        'nomor' => 'str|Nomor kasus|~*u', 'nama' => 'enc|Nama anak|!', 'kontak_wali' => 'enc|Kontak wali|', 'umur' => 'int|Umur|!*', 'jenis_kelamin' => 'enum:L,P|Jenis kelamin|!*?', 'jenjang_terakhir' => 'enum:belum_sekolah,SD,SMP,SMA|Jenjang terakhir|!*?', 'penyebab' => 'enum:ekonomi,jarak,disabilitas,bekerja,menikah,kesehatan,lainnya|Penyebab utama|!*?', 'rencana' => 'text|Rencana penanganan|', 'status' => 'enum:terdata,didampingi,kembali_sekolah,pendidikan_kesetaraan|Status|!*?|terdata',
    ]],
    'beasiswa_desa' => ['label' => 'Beasiswa dan Bantuan Pendidikan', 'ikon' => 'award', 'judul' => 'program', 'sensitif' => true, 'fields' => [
        'program' => 'str|Nama program|!*', 'tahun' => 'int|Tahun|!*', 'sumber_dana' => 'str|Sumber dana|!*', 'penerima' => 'enc|Nama penerima|!', 'jenjang' => 'enum:PAUD,SD,SMP,SMA,perguruan_tinggi|Jenjang|!*?', 'nilai' => 'money|Nilai bantuan|!*', 'status' => 'enum:diusulkan,disalurkan,dibatalkan|Status|!*?|diusulkan', 'catatan' => 'text|Catatan|',
    ]],
    'pendidikan_nonformal' => ['label' => 'Pendidikan Nonformal', 'ikon' => 'people', 'judul' => 'nama', 'fields' => [
        'nama' => 'str|Nama program atau lembaga|!*', 'jenis' => 'enum:paket_a,paket_b,paket_c,kursus,keagamaan,pelatihan_kerja|Jenis|!*?', 'penyelenggara' => 'str|Penyelenggara|!*', 'peserta' => 'int|Jumlah peserta|!*|0', 'mulai' => 'date|Mulai|*', 'selesai' => 'date|Selesai|*', 'aktif' => 'bool|Aktif|*?|1',
    ]],
]];
