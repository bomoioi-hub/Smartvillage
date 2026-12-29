<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Modules\ModuleModel;

class AuditService
{
    public function catat(string $aksi, string $objek, $id = null, ?array $perubahan = null, ?int $villageId = null): void
    {
        AuditLog::insert([
            'user_id' => auth()->id() ?? (str_starts_with($aksi, 'masuk') && $objek === 'sesi' ? $id : null), 'village_id' => $villageId, 'aksi' => $aksi, 'objek' => $objek, 'objek_id' => $id,
            'perubahan' => $perubahan ? json_encode($perubahan, JSON_UNESCAPED_UNICODE) : null,
            'ip' => request()->ip(), 'agen' => mb_substr((string) request()->userAgent(), 0, 250), 'created_at' => now(),
        ]);
    }

    public function model(string $aksi, ModuleModel $m): void
    {
        $r = $m->resource();
        // Telemetri sensor bervolume tinggi dan salinan OpenSID punya riwayat sendiri.
        if ($r->light() || ($r->mirror() && ! auth()->check()) || app()->bound('audit.senyap')) {
            return;
        }
        $ubah = [];
        foreach ($aksi === 'edit' ? $m->getChanges() : [] as $k => $v) {
            if (in_array($k, ['updated_at', 'updated_by'], true)) {
                continue;
            }
            $rahasia = $r->sensitive() || ($r->fields[$k] ?? null)?->secret();
            $ubah[$k] = $rahasia ? 'berubah' : ['dari' => $m->getPrevious()[$k] ?? null, 'ke' => is_scalar($v) ? mb_substr((string) $v, 0, 200) : $v];
        }
        $this->catat($aksi, $r->id, $m->id, $ubah ?: null, $m->village_id);
    }
}
