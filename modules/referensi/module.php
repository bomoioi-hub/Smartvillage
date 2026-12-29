<?php
// Modul referensi: data acuan nasional yang dipakai lintas modul (tidak terikat desa).
return ['key' => 'referensi', 'nama' => 'Data Referensi', 'ikon' => 'bookmarks', 'urutan' => 5, 'inti' => true, 'resources' => [
    'komoditas' => ['label' => 'Komoditas Pangan', 'ikon' => 'basket', 'judul' => 'nama', 'tenant' => false, 'fields' => [
        'kode' => 'str|Kode|!*u',
        'nama' => 'str|Nama komoditas|!*',
        'kategori' => 'enum:pangan_pokok,sayur,buah,protein_hewani,protein_nabati,bumbu,perkebunan,lainnya|Kategori|!*?',
        'satuan' => 'str|Satuan|!*|kg',
        'metode_keluar' => 'enum:FIFO,FEFO|Metode pengeluaran|!*|FEFO|FEFO untuk komoditas yang kedaluwarsa, FIFO untuk yang tahan lama.',
        'umur_simpan_hari' => 'int|Umur simpan (hari)|*',
        'energi_kkal' => 'dec|Energi per 100 g (kkal)|',
        'protein_g' => 'dec|Protein per 100 g (g)|',
        'lemak_g' => 'dec|Lemak per 100 g (g)|',
        'karbohidrat_g' => 'dec|Karbohidrat per 100 g (g)|',
        'sumber_data' => 'str|Sumber data gizi|||Cantumkan sumber, misalnya Tabel Komposisi Pangan Indonesia.',
    ]],
]];
