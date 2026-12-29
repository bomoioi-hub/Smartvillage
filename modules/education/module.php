<?php
// Hanya data agregat siswa. Tidak ada kolom identitas siswa di modul ini.
return ['key' => 'education', 'nama' => 'Smart Education', 'ikon' => 'mortarboard', 'urutan' => 70, 'resources' => [
    'sekolah' => ['label' => 'Sekolah', 'ikon' => 'building', 'judul' => 'nama', 'peta' => true, 'ref' => ['sekolah' => 'id'], 'fields' => [
        'npsn' => 'str|NPSN|*', 'nama' => 'str|Nama sekolah|!*', 'jenjang' => 'enum:PAUD,SD,MI,SMP,MTs,SMA,SMK,MA|Jenjang|!*?', 'kepala_sekolah' => 'str|Kepala sekolah|*', 'telepon' => 'str|Telepon|', 'alamat' => 'str|Alamat|*', 'penerima_mbg' => 'int|Penerima MBG|!*|0', 'lat' => 'lat|Lintang|', 'lng' => 'lng|Bujur|',
    ]],
    'kelas_agregat' => ['label' => 'Data Kelas (Agregat)', 'ikon' => 'grid', 'judul' => 'nama_kelas', 'ref' => ['sekolah' => 'sekolah_id'], 'fields' => [
        'sekolah_id' => 'fk:education.sekolah|Sekolah|!*?', 'tahun_ajaran' => 'str|Tahun ajaran|!*?', 'nama_kelas' => 'str|Kelas|!*', 'siswa_laki' => 'int|Siswa laki-laki|!*|0', 'siswa_perempuan' => 'int|Siswa perempuan|!*|0',
    ]],
    'jadwal_makan' => ['label' => 'Jadwal Distribusi MBG', 'ikon' => 'calendar-check', 'judul' => 'hari', 'ref' => ['sekolah' => 'sekolah_id'], 'fields' => [
        'sekolah_id' => 'fk:education.sekolah|Sekolah|!*?', 'hari' => 'enum:senin,selasa,rabu,kamis,jumat,sabtu|Hari|!*?', 'jam' => 'time|Jam makan|!*', 'jumlah_porsi' => 'int|Jumlah porsi|!*',
    ]],
]];
