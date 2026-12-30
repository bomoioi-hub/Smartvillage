<?php

use Illuminate\Validation\ValidationException;
use Modules\Integrasi\Models\ApiEndpoints;
use Modules\Integrasi\Models\ApiProviders;
use Modules\Integrasi\Services\HttpAman;

ApiProviders::saving(function ($p) {
    if ($p->base_url) {
        try {
            HttpAman::periksaUrl($p->base_url);
        } catch (RuntimeException $e) {
            throw ValidationException::withMessages(['base_url' => $e->getMessage()]);
        }
    }
    if ($p->aktif && (! $p->base_url || in_array($p->ketersediaan, ['import_file', 'belum_tersedia', 'tidak_aktif'], true))) {
        throw ValidationException::withMessages(['aktif' => 'Layanan ini tidak memiliki API yang dapat diaktifkan.']);
    }
});
// Alamat yang berganti dianggap layanan lain: kuncinya dihapus agar tidak terkirim ke host baru.
ApiProviders::updated(function ($p) {
    if ($p->wasChanged('base_url') && parse_url((string) $p->getOriginal('base_url'), PHP_URL_HOST) !== parse_url((string) $p->base_url, PHP_URL_HOST)) {
        \Modules\Integrasi\Models\ApiCredentials::where('provider_id', $p->id)->forceDelete();
    }
});
ApiEndpoints::saving(function ($e) {
    if (preg_match('#^(https?:)?//|\\\\|@|\s#i', (string) $e->jalur)) {
        throw ValidationException::withMessages(['jalur' => 'Isi hanya bagian jalur setelah nama host.']);
    }
});
