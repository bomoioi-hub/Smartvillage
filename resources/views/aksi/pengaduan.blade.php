@php($S = Modules\Complaints\Services\PengaduanService::ALUR[$m->status])
@if ($r->can('verifikasi') && $S)
<form class="panel mb-3" method="post" action="{{ route('pengaduan.status', $m->id) }}">@csrf
    <header><h2>Tindak lanjut</h2></header>
    <div class="isi vstack gap-3">
        <div><label class="form-label" for="a-status">Status berikutnya</label><select class="form-select" id="a-status" name="status" required>@foreach ($S as $s)<option value="{{ $s }}">{{ App\Modules\Field::optionLabel($s) }}</option>@endforeach</select></div>
        <div><label class="form-label" for="a-pj">Penanggung jawab</label><select class="form-select" id="a-pj" name="penanggung_jawab_id"><option value="">Belum ditentukan</option>@foreach (App\Models\User::with('role')->where(['village_id' => $m->village_id, 'active' => true])->whereNull('ref_type')->whereHas('role.permissions', fn ($q) => $q->where('name', 'complaints.pengaduan.lihat'))->whereHas('role', fn ($q) => $q->whereNotIn('key', $r->def['own']))->orderBy('name')->get() as $a)<option value="{{ $a->id }}" @selected($m->penanggung_jawab_id === $a->id)>{{ $a->name }}, {{ $a->role->name }}</option>@endforeach</select></div>
        <div><label class="form-label wajib" for="a-cat">Catatan</label><textarea class="form-control" id="a-cat" name="catatan" rows="3" required minlength="5"></textarea></div>
        <div class="form-check"><input class="form-check-input" type="checkbox" id="a-pub" name="publik" value="1" checked><label class="form-check-label" for="a-pub">Tampilkan catatan ini kepada pelapor</label></div>
        <button class="btn btn-primary">Simpan status</button>
    </div>
</form>
@endif
@if ($m->created_by === auth()->id() && $m->status === 'selesai' && ! $m->nilai)
<form class="panel mb-3" method="post" action="{{ route('pengaduan.nilai', $m->id) }}">@csrf<header><h2>Nilai penanganan</h2></header><div class="isi vstack gap-2"><select class="form-select" name="nilai" aria-label="Nilai">@foreach ([5 => 'Sangat puas', 4 => 'Puas', 3 => 'Cukup', 2 => 'Kurang', 1 => 'Tidak puas'] as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select><input class="form-control" name="ulasan" placeholder="Ulasan" aria-label="Ulasan"><button class="btn btn-primary">Kirim penilaian</button></div></form>
@endif
