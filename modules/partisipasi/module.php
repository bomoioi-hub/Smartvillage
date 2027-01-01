<?php
return ['key' => 'partisipasi', 'nama' => 'Partisipasi Warga', 'ikon' => 'chat-square-heart', 'urutan' => 96, 'resources' => [
    'survei' => ['label' => 'Survei', 'ikon' => 'ui-checks', 'judul' => 'judul', 'aksi' => 'survei', 'fields' => [
        'judul' => 'str|Judul|!*', 'pengantar' => 'text|Pengantar|!||Jelaskan tujuan survei dan pemakaian hasilnya.', 'mulai' => 'date|Dibuka|!*', 'sampai' => 'date|Ditutup|!*', 'status' => 'enum:draf,terbit,ditutup|Status|!*?|draf', 'hasil_publik' => 'bool|Tampilkan hasil di portal|*?|0|Hasil baru tampil setelah sedikitnya 5 jawaban. Jawaban isian bebas tidak pernah ditampilkan.',
    ]],
    'pertanyaan_survei' => ['label' => 'Pertanyaan Survei', 'ikon' => 'question-circle', 'judul' => 'pertanyaan', 'fields' => [
        'survei_id' => 'fk:partisipasi.survei|Survei|!*?^', 'urutan' => 'int|Urutan|!*|1', 'pertanyaan' => 'str|Pertanyaan|!*', 'jenis' => 'enum:pilihan,skala,isian|Jenis|!*?|pilihan', 'pilihan' => 'text|Pilihan jawaban|||Satu pilihan per baris, hanya untuk jenis pilihan.', 'wajib' => 'bool|Wajib dijawab|*|1',
    ]],
    'jawaban_survei' => ['label' => 'Jawaban Survei', 'judul' => 'id', 'sistem' => true, 'sembunyi' => true, 'fields' => ['survei_id' => 'fk:partisipasi.survei|Survei|!*?^', 'isi' => 'json|Isi|!']],
    'usulan_warga' => ['label' => 'Usulan dan Aspirasi', 'ikon' => 'lightbulb', 'judul' => 'judul', 'tanggal' => 'created_at', 'fields' => [
        'nomor' => 'str|Nomor|~*u', 'judul' => 'str|Judul|!*', 'bidang' => 'enum:pemerintahan,pembangunan,pembinaan,pemberdayaan,lingkungan,lainnya|Bidang|!*?', 'uraian' => 'text|Uraian|!', 'lokasi' => 'str|Lokasi|*', 'pengusul' => 'enc|Nama pengusul|', 'kontak' => 'enc|Kontak|', 'dukungan' => 'int|Dukungan|~*|0', 'status' => 'enum:masuk,dipertimbangkan,diterima,tidak_dilanjutkan|Status|!*?|masuk', 'tanggapan' => 'text|Tanggapan desa|', 'publik' => 'bool|Tampilkan di portal|*?|0|Periksa dahulu agar tidak memuat data pribadi.',
    ]],
    'musyawarah_desa' => ['label' => 'Musyawarah Desa', 'ikon' => 'people', 'judul' => 'nama', 'tanggal' => 'waktu', 'fields' => [
        'nama' => 'str|Nama musyawarah|!*', 'jenis' => 'enum:musyawarah_desa,musrenbang,musyawarah_dusun,lainnya|Jenis|!*?', 'waktu' => 'datetime|Waktu|!*', 'tempat' => 'str|Tempat|!*', 'pokok_bahasan' => 'text|Pokok bahasan|!', 'hadir_laki' => 'int|Hadir laki-laki|*', 'hadir_perempuan' => 'int|Hadir perempuan|*', 'kesimpulan' => 'text|Kesimpulan|', 'notulen_id' => 'fk:administrasi.notulen|Notulen|', 'publik' => 'bool|Tampilkan di portal|*?|1',
    ]],
]];
