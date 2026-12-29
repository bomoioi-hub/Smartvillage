<?php

return [
    'versi' => '1.0.0',
    'nama_lengkap' => 'Integrated Smart Village Artificial Intelligence Platform',
    'tagline' => 'Integrasi Data, Pelayanan Cerdas, Desa Berdaya.',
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
