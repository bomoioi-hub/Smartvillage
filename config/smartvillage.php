<?php

return [
    'versi' => '2.0.0-alpha.1',
    'nama_rilis' => 'Next Generation',
    'penggagas' => 'Universitas Sumatera Utara (USU)',
    'github' => 'https://github.com/bomoioi-hub/Smartvillage',
    'riwayat' => [
        '2.0.0-alpha.1' => ['2027-01-01', 'Pra-rilis: verifikasi dua langkah, pusat komando, administrasi dan produk hukum desa, literasi, partisipasi warga, kelola API, aplikasi web yang dapat dipasang, serta uji pemulihan cadangan. Belum untuk produksi.'],
        '1.2.2' => ['2026-12-31', 'Portal berita menjadi halaman utama pembaca pada pemasangan multidesa, dan tampilan dasbor, portal, serta halaman masuk diselaraskan.'],
        '1.2.1' => ['2026-12-30', 'Portal Berita Desa yang menggabungkan berita semua desa.'],
        '1.2.0' => ['2026-12-30', 'Master wilayah nasional, registrasi desa, data penduduk, Community Data Quality, SDGs Desa, IDM historis, Indeks Desa, pemeringkatan, AI Village Advisor, simulasi, dan API Integration Hub.'],
        '1.0.0' => ['2026-12-29', 'Platform multidesa pertama dengan OpenSID baca saja, 18 modul pelayanan, portal publik, dan panduan XAMPP.'],
    ],
    'nama_lengkap' => 'Integrated Smart Village Artificial Intelligence Platform',
    'tagline' => 'Intelligent and Integrated Village Governance Ecosystem',
    // Layanan AI lokal (FastAPI) dan LLM lokal opsional (Ollama). Keduanya tidak berbayar.
    'ai_url' => env('AI_SERVICE_URL', 'http://127.0.0.1:8100'),
    'ai_token' => env('AI_SERVICE_TOKEN'),
    'ollama_url' => env('OLLAMA_URL'),
    'ollama_model' => env('OLLAMA_MODEL', 'qwen2.5:3b'),
    'mysql_bin' => env('MYSQL_BIN_PATH'),
    'backup_password' => env('BACKUP_PASSWORD'),
    'backup_simpan' => (int) env('BACKUP_KEEP', 14),
    'sensor_retensi_hari' => (int) env('SENSOR_RETENTION_DAYS', 90),
    'peta_url' => env('MAP_TILE_URL', 'https://tile.openstreetmap.org/{z}/{x}/{y}.png'),
    'peta_atribusi' => env('MAP_ATTRIBUTION', '&copy; kontributor OpenStreetMap'),
    'whatsapp_url' => env('WHATSAPP_API_URL'),
    'whatsapp_token' => env('WHATSAPP_API_TOKEN'),
];
