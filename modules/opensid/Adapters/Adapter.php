<?php

namespace Modules\Opensid\Adapters;

/**
 * Kontrak pembacaan OpenSID. Adapter hanya boleh membaca; tidak ada metode tulis.
 * ambil() mengembalikan [external_id => atribut lokal]; null berarti entitas tidak didukung jalur ini.
 */
interface Adapter
{
    /** @return array{versi:?string,nama_desa:?string,pesan:string} */
    public function uji(): array;

    public function ambil(string $entitas): ?array;
}
