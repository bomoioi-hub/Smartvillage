<?php
return ['key' => 'ai', 'nama' => 'AI Analytics', 'ikon' => 'stars', 'urutan' => 110, 'menu' => [
    ['label' => 'Pusat Analitik', 'ikon' => 'graph-up', 'route' => 'ai.index', 'izin' => 'ai.hasil_ai.lihat'],
    ['label' => 'Kartu Model', 'ikon' => 'card-checklist', 'route' => 'ai.model', 'izin' => 'ai.hasil_ai.lihat'],
    ['label' => 'Asisten Desa', 'ikon' => 'chat-dots', 'route' => 'ai.chat', 'izin' => null],
], 'resources' => [
    'hasil_ai' => ['label' => 'Riwayat Analisis', 'ikon' => 'clock-history', 'judul' => 'judul', 'tanggal' => 'created_at', 'sistem' => true, 'fields' => [
        'jenis' => 'str|Jenis analisis|!*?', 'judul' => 'str|Judul|!*', 'metode' => 'str|Metode|*', 'sumber' => 'str|Sumber data|!*', 'periode' => 'str|Periode data|*', 'jumlah_data' => 'int|Jumlah data|!*', 'mae' => 'dec4|MAE|*', 'mape' => 'dec|MAPE (%)|*', 'status' => 'enum:berhasil,data_kurang,gagal|Status|!*?', 'hasil' => 'json|Hasil|',
    ]],
]];
