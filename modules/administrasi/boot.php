<?php

use Illuminate\Validation\ValidationException;
use Modules\Administrasi\Models\AgendaSurat;
use Modules\Administrasi\Models\AsetDesa;
use Modules\Administrasi\Models\DisposisiSurat;
use Modules\Administrasi\Models\JenisSurat;
use Modules\Administrasi\Models\KasDesa;
use Modules\Administrasi\Models\ProdukHukum;
use Modules\Administrasi\Models\RiwayatJabatan;
use Modules\Administrasi\Models\SuratDesa;

$tolak = fn (string $k, string $p) => throw ValidationException::withMessages([$k => $p]);

// Nomor agenda berjalan per arah dan tahun. Penguncian mencegah dua petugas mendapat nomor yang sama.
AgendaSurat::creating(function (AgendaSurat $a) {
    $th = \Illuminate\Support\Carbon::parse($a->tanggal_agenda)->year;
    $a->nomor_agenda = 1 + (int) AgendaSurat::withTrashed()->where('arah', $a->arah)->whereBetween('tanggal_agenda', ["$th-01-01", "$th-12-31"])->lockForUpdate()->max('nomor_agenda');
});
AgendaSurat::updating(fn (AgendaSurat $a) => $a->isDirty('arah') ? $tolak('arah', 'Arah surat tidak dapat diubah karena nomor agendanya sudah tercatat.') : null);
$ikuti = function (DisposisiSurat $d) {
    $a = AgendaSurat::find($d->agenda_surat_id);
    if ($a) {
        $s = DisposisiSurat::where('agenda_surat_id', $a->id)->pluck('status');
        $a->status = $s->isEmpty() ? 'baru' : ($s->every(fn ($x) => $x === 'selesai') ? 'selesai' : 'didisposisi');
        $a->save();
    }
};
DisposisiSurat::saving(fn (DisposisiSurat $d) => $d->status === 'selesai' && blank($d->laporan) && $d->exists ? $tolak('laporan', 'Isi laporan pelaksanaan sebelum menandai disposisi selesai.') : null);
DisposisiSurat::saved($ikuti);
DisposisiSurat::deleted($ikuti);
JenisSurat::saving(function (JenisSurat $j) use ($tolak) {
    preg_match('/^[a-z0-9_]{2,40}$/i', $j->kode) || $tolak('kode', 'Kode hanya berisi huruf, angka, dan garis bawah.');
});
KasDesa::saving(function (KasDesa $k) use ($tolak) {
    (float) $k->penerimaan > 0 && (float) $k->pengeluaran > 0 && $tolak('pengeluaran', 'Satu baris hanya memuat penerimaan atau pengeluaran.');
});
ProdukHukum::saving(function (ProdukHukum $p) use ($tolak) {
    if (in_array($p->tahap, ['ditetapkan', 'diundangkan'], true)) {
        blank($p->nomor) && $tolak('nomor', 'Nomor wajib diisi setelah ditetapkan.');
        ! $p->tanggal_ditetapkan && $tolak('tanggal_ditetapkan', 'Tanggal penetapan wajib diisi.');
    }
    $p->tahap === 'diundangkan' && ! $p->tanggal_diundangkan && $tolak('tanggal_diundangkan', 'Tanggal pengundangan wajib diisi.');
    $p->tanggal_diundangkan && $p->tanggal_ditetapkan && $p->tanggal_diundangkan->lt($p->tanggal_ditetapkan) && $tolak('tanggal_diundangkan', 'Tanggal pengundangan tidak boleh mendahului penetapan.');
});
RiwayatJabatan::saving(fn (RiwayatJabatan $r) => $r->selesai && $r->selesai->lt($r->mulai) ? $tolak('selesai', 'Tanggal selesai tidak boleh mendahului tanggal mulai.') : null);
AsetDesa::saving(fn (AsetDesa $a) => $a->dihapus_tanggal && blank($a->alasan_penghapusan) ? $tolak('alasan_penghapusan', 'Isi alasan penghapusan aset.') : null);
// Surat terbit bersifat tetap. Hanya pembatalan yang boleh mengubahnya.
SuratDesa::updating(function (SuratDesa $s) {
    if (in_array($s->getOriginal('status'), ['terbit', 'dibatalkan'], true) && array_diff(array_keys($s->getDirty()), ['status', 'catatan', 'updated_by', 'updated_at'])) {
        throw new LogicException('Surat yang sudah terbit tidak dapat diubah.');
    }
});
SuratDesa::deleting(fn () => throw new LogicException('Surat tidak dapat dihapus; gunakan pembatalan.'));
