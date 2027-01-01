<?php

namespace Modules\Partisipasi\Services;

use Modules\Partisipasi\Models\JawabanSurvei;
use Modules\Partisipasi\Models\Survei;

/** Survei tanpa identitas. Tidak menyimpan alamat IP, akun, atau penanda peramban pada jawaban. */
class SurveiService
{
    public const MINIMUM = 5;

    public function terbuka()
    {
        $h = now()->toDateString();

        return Survei::where('status', 'terbit')->where('mulai', '<=', $h)->where('sampai', '>=', $h);
    }

    public function pertanyaan(Survei $s) { return $s->daftarPertanyaanSurvei()->orderBy('urutan')->orderBy('id')->get(); }

    public function aturan(Survei $s): array
    {
        $a = [];
        foreach ($this->pertanyaan($s) as $p) {
            $w = $p->wajib ? 'required' : 'nullable';
            $a["j.{$p->id}"] = match ($p->jenis) {
                'skala' => [$w, 'integer', 'between:1,5'],
                'isian' => [$w, 'string', 'max:1000'],
                default => [$w, 'integer', 'min:0', 'max:'.(count($p->daftarPilihan()) - 1)],
            };
        }

        return $a;
    }

    public function simpan(Survei $s, array $j): void { JawabanSurvei::create(['survei_id' => $s->id, 'isi' => array_filter($j, fn ($v) => $v !== null)]); }

    /** @return array{n:int,hasil:array} isian bebas hanya untuk petugas */
    public function hasil(Survei $s, bool $petugas = false): array
    {
        $semua = $s->daftarJawabanSurvei()->pluck('isi')->map(fn ($x) => is_array($x) ? $x : json_decode($x, true));
        $o = [];
        foreach ($this->pertanyaan($s) as $p) {
            $v = $semua->map(fn ($x) => $x[$p->id] ?? null)->filter(fn ($x) => $x !== null);
            if ($p->jenis === 'isian') {
                $petugas && $o[] = ['tanya' => $p->pertanyaan, 'n' => $v->count(), 'teks' => $v->shuffle()->take(200)->values()->all()];
                continue;
            }
            $label = $p->jenis === 'skala' ? [1 => '1 (sangat tidak puas)', 2 => '2', 3 => '3', 4 => '4', 5 => '5 (sangat puas)'] : $p->daftarPilihan();
            $n = $v->countBy(fn ($x) => (int) $x);
            $o[] = ['tanya' => $p->pertanyaan, 'n' => $v->count(), 'rata' => $p->jenis === 'skala' && $v->count() ? round($v->avg(), 2) : null, 'baris' => collect($label)->map(fn ($l, $i) => ['label' => $l, 'n' => $n[$i] ?? 0, 'persen' => $v->count() ? round(($n[$i] ?? 0) / $v->count() * 100, 1) : 0])->values()->all()];
        }

        return ['n' => $semua->count(), 'hasil' => $o];
    }
}
