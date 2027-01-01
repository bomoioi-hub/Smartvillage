<?php

use App\Support\Nomor;
use Illuminate\Validation\ValidationException;
use Modules\Partisipasi\Models\JawabanSurvei;
use Modules\Partisipasi\Models\PertanyaanSurvei;
use Modules\Partisipasi\Models\Survei;
use Modules\Partisipasi\Models\UsulanWarga;

UsulanWarga::creating(function (UsulanWarga $u) { $u->nomor = Nomor::buat('USL', UsulanWarga::class); });
Survei::saving(function (Survei $s) {
    if ($s->sampai < $s->mulai) {
        throw ValidationException::withMessages(['sampai' => 'Tanggal penutupan tidak boleh sebelum pembukaan.']);
    }
});
// Mengubah pertanyaan setelah ada jawaban akan membuat hasilnya keliru.
$kunci = function (PertanyaanSurvei $p) {
    if (JawabanSurvei::whereIn('survei_id', array_filter([$p->survei_id, $p->getOriginal('survei_id')]))->exists()) {
        throw ValidationException::withMessages(['pertanyaan' => 'Survei ini sudah mempunyai jawaban, sehingga pertanyaannya tidak dapat diubah.']);
    }
    if ($p->jenis === 'pilihan' && count($p->daftarPilihan()) < 2) {
        throw ValidationException::withMessages(['pilihan' => 'Tulis sedikitnya dua pilihan, satu per baris.']);
    }
};
PertanyaanSurvei::saving($kunci);
PertanyaanSurvei::deleting($kunci);
