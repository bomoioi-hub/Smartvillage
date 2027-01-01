<?php

namespace App\Services;

use App\Modules\Field;
use App\Modules\ModuleManager;

/** Menyusun dokumen OpenAPI 3.0 dari definisi modul, sehingga dokumentasi tidak tertinggal dari kode. */
class OpenApi
{
    public function __construct(private ModuleManager $mm) {}

    public function susun(): array
    {
        $ref = fn ($n) => ['$ref' => "#/components/schemas/$n"];
        $json = fn ($s, $d = 'Berhasil') => ['description' => $d, 'content' => ['application/json' => ['schema' => $s]]];
        $gagal = ['401' => ['description' => 'Token tidak ada atau kedaluwarsa'], '403' => ['description' => 'Tidak berizin, atau desa di luar kewenangan'], '429' => ['description' => 'Batas laju terlampaui']];
        $desa = ['name' => 'X-Village-Id', 'in' => 'header', 'required' => false, 'schema' => ['type' => 'integer'], 'description' => 'Memilih desa. Wajib saat menambah data bila akun mencakup beberapa desa.'];
        $idem = ['name' => 'Idempotency-Key', 'in' => 'header', 'required' => false, 'schema' => ['type' => 'string', 'minLength' => 8, 'maxLength' => 100], 'description' => 'Permintaan ulang dengan kunci dan isi yang sama tidak membuat data baru selama 24 jam.'];
        $id = ['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']];
        $paths = [
            '/v1/masuk' => ['post' => ['tags' => ['Akun'], 'summary' => 'Meminta token', 'security' => [], 'requestBody' => ['required' => true, 'content' => ['application/json' => ['schema' => ['type' => 'object', 'required' => ['username', 'password', 'perangkat'], 'properties' => ['username' => ['type' => 'string'], 'password' => ['type' => 'string', 'format' => 'password'], 'perangkat' => ['type' => 'string'], 'kode' => ['type' => 'string', 'description' => 'Kode autentikasi dua langkah bila aktif']]]]]], 'responses' => ['200' => ['description' => 'Token, berlaku 30 hari'], '422' => ['description' => 'Kredensial atau kode salah']]]],
            '/v1/keluar' => ['post' => ['tags' => ['Akun'], 'summary' => 'Mencabut token ini', 'responses' => ['204' => ['description' => 'Dicabut']] + $gagal]],
            '/v1/saya' => ['get' => ['tags' => ['Akun'], 'summary' => 'Akun, desa, dan izin', 'responses' => ['200' => ['description' => 'Berhasil']] + $gagal]],
            '/v1/modul' => ['get' => ['tags' => ['Akun'], 'summary' => 'Resource yang boleh dibaca', 'responses' => ['200' => ['description' => 'Berhasil']] + $gagal]],
            '/v1/dasbor' => ['get' => ['tags' => ['Akun'], 'summary' => 'Angka dan grafik dasbor', 'parameters' => [$desa], 'responses' => ['200' => ['description' => 'Berhasil']] + $gagal]],
            '/v1/kesehatan' => ['get' => ['tags' => ['Layanan'], 'summary' => 'Keadaan aplikasi dan basis data', 'security' => [], 'responses' => ['200' => ['description' => 'Sehat'], '503' => ['description' => 'Ada bagian yang terganggu']]]],
            '/v1/publik/desa' => ['get' => ['tags' => ['Publik'], 'summary' => 'Daftar desa aktif', 'security' => [], 'responses' => ['200' => ['description' => 'Berhasil']]]],
            '/v1/publik/desa/{slug}/statistik' => ['get' => ['tags' => ['Publik'], 'summary' => 'Statistik agregat desa', 'security' => [], 'parameters' => [['name' => 'slug', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'string']]], 'responses' => ['200' => ['description' => 'Berhasil']]]],
            '/iot/v1/telemetri' => ['post' => ['tags' => ['IoT'], 'summary' => 'Mengirim pembacaan sensor. Autentikasi perangkat dijelaskan di dokumentasi IoT.', 'security' => [], 'parameters' => [['name' => 'X-Device-Id', 'in' => 'header', 'required' => true, 'schema' => ['type' => 'string']]], 'responses' => ['202' => ['description' => 'Diterima'], '401' => ['description' => 'Tanda tangan perangkat salah']]]],
        ];
        $skema = ['Galat' => ['type' => 'object', 'properties' => ['message' => ['type' => 'string'], 'errors' => ['type' => 'object', 'additionalProperties' => ['type' => 'array', 'items' => ['type' => 'string']]]]]];
        $tag = [['name' => 'Akun'], ['name' => 'Layanan'], ['name' => 'Publik'], ['name' => 'IoT']];
        foreach ($this->mm->resources() as $r) {
            if ($r->hidden()) {
                continue;
            }
            $nama = $r->key;
            $modul = $this->mm->all()[$r->module]['nama'];
            $tag[$r->module] = ['name' => $modul];
            [$masuk, $keluar, $wajib] = [[], ['id' => ['type' => 'integer']], []];
            foreach ($r->fields as $n => $f) {
                if ($f->is('hash', 'rahasia')) {
                    continue;
                }
                $s = $this->tipe($f);
                if (! $f->identity()) {
                    $keluar[$n] = $f->is('image', 'file', 'video') ? ['type' => 'boolean', 'description' => $f->label.' (ada atau tidak)', 'nullable' => true] : $s + ['nullable' => ! $f->required];
                }
                if (! $f->system && ! $f->is('image', 'file', 'video')) {
                    $masuk[$n] = $s;
                    $f->required && $wajib[] = $n;
                }
            }
            $skema[$nama] = ['type' => 'object', 'properties' => $keluar];
            $skema["{$nama}_isian"] = ['type' => 'object', 'properties' => $masuk ?: new \stdClass] + ($wajib ? ['required' => $wajib] : []);
            $u = "/v1/data/{$r->module}/{$r->key}";
            $op = fn ($l, $x) => ['tags' => [$modul], 'summary' => $l.' '.$r->label()] + $x;
            $saring = [];
            foreach ($r->filterFields() as $n => $f) {
                $saring[] = ['name' => $n, 'in' => 'query', 'schema' => array_diff_key($this->tipe($f), ['description' => 1])];
            }
            $paths[$u]['get'] = $op('Daftar', ['parameters' => [$desa, ['name' => 'cari', 'in' => 'query', 'schema' => ['type' => 'string']], ['name' => 'page', 'in' => 'query', 'schema' => ['type' => 'integer', 'minimum' => 1]], ['name' => 'per_halaman', 'in' => 'query', 'schema' => ['type' => 'integer', 'minimum' => 1, 'maximum' => 100]], ...$saring], 'responses' => ['200' => $json(['type' => 'object', 'properties' => ['data' => ['type' => 'array', 'items' => $ref($nama)], 'meta' => ['type' => 'object']]])] + $gagal]);
            $paths["$u/{id}"]['get'] = $op('Rincian', ['parameters' => [$desa, $id], 'responses' => ['200' => $json(['type' => 'object', 'properties' => ['data' => $ref($nama)]]), '404' => ['description' => 'Tidak ditemukan']] + $gagal]);
            if (! $r->readonly()) {
                $isi = ['required' => true, 'content' => ['application/json' => ['schema' => $ref("{$nama}_isian")]]];
                $paths[$u]['post'] = $op('Tambah', ['parameters' => [$desa, $idem], 'requestBody' => $isi, 'responses' => ['201' => $json(['type' => 'object', 'properties' => ['data' => $ref($nama)]], 'Tersimpan'), '422' => $json($ref('Galat'), 'Isian salah')] + $gagal]);
                $paths["$u/{id}"]['patch'] = $op('Ubah', ['parameters' => [$desa, $id], 'requestBody' => $isi, 'responses' => ['200' => $json(['type' => 'object', 'properties' => ['data' => $ref($nama)]]), '422' => $json($ref('Galat'), 'Isian salah')] + $gagal]);
                $paths["$u/{id}"]['delete'] = $op('Hapus', ['parameters' => [$desa, $id], 'responses' => ['204' => ['description' => 'Terhapus'], '409' => ['description' => 'Masih dipakai data lain']] + $gagal]);
            }
        }

        return ['openapi' => '3.0.3', 'info' => ['title' => 'SmartVillage AI API', 'version' => config('smartvillage.versi'), 'description' => 'Izin, pembatasan desa, dan validasi sama dengan antarmuka web. NIK, nomor KK, dan hash tidak pernah dikirim.'], 'servers' => [['url' => url('api')]], 'security' => [['token' => []]], 'tags' => array_values($tag), 'paths' => $paths, 'components' => ['securitySchemes' => ['token' => ['type' => 'http', 'scheme' => 'bearer']], 'schemas' => $skema]];
    }

    private function tipe(Field $f): array
    {
        return match (true) {
            $f->is('int') => ['type' => 'integer'], $f->is('fk') => ['type' => 'integer', 'description' => "{$f->label}, id dari {$f->target}"],
            $f->is('dec', 'dec4', 'qty', 'money', 'lat', 'lng') => ['type' => 'number'], $f->is('bool') => ['type' => 'boolean'],
            $f->is('date') => ['type' => 'string', 'format' => 'date'], $f->is('datetime') => ['type' => 'string', 'format' => 'date-time'],
            $f->is('enum') => ['type' => 'string', 'enum' => array_values($f->options)], $f->is('json') => ['type' => 'object'], default => ['type' => 'string'],
        } + ['description' => $f->label];
    }
}
