@php($nm = Modules\Kualitas\Models\NilaiMutu::where(['cakupan' => 'individu', 'penduduk_id' => $m->id])->first())
<div class="panel mb-3"><header><h2>Kualitas data</h2>@if ($nm)<x-lencana :nilai="$nm->kelas" :teks="App\Modules\Field::optionLabel($nm->kelas)" />@endif</header><div class="isi">
@if ($nm)@foreach (Modules\Kualitas\Services\MutuService::LABEL as $k => $l)<div class="d-flex justify-content-between small"><span>{{ $l }}</span><span>{{ $nm->$k === null ? 'Belum terverifikasi' : App\Support\Format::angka($nm->$k) }}</span></div><div class="progress mb-2" style="height:5px" role="progressbar" aria-label="{{ $l }}" aria-valuenow="{{ (float) $nm->$k }}" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width:{{ (float) $nm->$k }}%"></div></div>@endforeach
<div class="small text-redup">Skor {{ App\Support\Format::angka($nm->skor) }} dari bobot terukur {{ App\Support\Format::angka($nm->bobot_terukur) }}%.</div>@else<p class="mb-0 small text-redup">Belum dihitung. Jalankan perhitungan pada dasbor kualitas data.</p>@endif</div></div>
@if ($r->can('verifikasi'))
<form class="panel mb-3" method="post" action="{{ route('kependudukan.verifikasi', $m->id) }}">@csrf<header><h2>Verifikasi data</h2></header><div class="isi vstack gap-2">
<select class="form-select" name="status_verifikasi" aria-label="Hasil verifikasi"><option value="terverifikasi_dokumen">Sesuai dengan dokumen</option><option value="terverifikasi_sumber">Sesuai dengan sumber berwenang</option><option value="perlu_perbaikan">Perlu perbaikan</option></select>
<input class="form-control" name="dasar" maxlength="190" required placeholder="Dokumen atau sumber yang dicocokkan" aria-label="Dasar verifikasi"><button class="btn btn-primary">Simpan hasil</button></div></form>
@endif
