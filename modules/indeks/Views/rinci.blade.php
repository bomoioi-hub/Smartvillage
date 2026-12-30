@extends('layouts.app')
@php($F = App\Support\Format::class)
@php($m = $a->salinan_metode)
@php($idm = $a->version->type->kode === 'IDM')
@php($L = fn ($s) => App\Modules\Field::optionLabel($s))
@php($ubah = $a->jenis === 'internal' && App\Support\AlurPenilaian::dapatDiisi($a->status) && auth()->user()->punyaIzin('indeks.village_index_assessments.edit'))
@section('judul', $a->version->type->nama.' '.$a->tahun.', '.$a->village->name)
@section('ket', $m['regulasi'])
@section('jejak')<li class="breadcrumb-item"><a href="{{ route($idm ? 'indeks.idm' : 'indeks.desa') }}">{{ $a->version->type->nama }}</a></li><li class="breadcrumb-item active" aria-current="page">{{ $a->tahun }}</li>@endsection
@section('tombol')<button class="btn btn-outline-secondary" data-cetak>Cetak</button>@endsection
@section('isi')
<div class="jalur mb-3"><div><span>Nilai</span><b>{{ $a->nilai === null ? 'Belum dihitung' : $F::angka($a->nilai) }}</b><x-jenis-skor :jenis="$a->jenis" /></div><div><span>Status desa</span><b>{{ $L($a->status_desa) }}</b></div><div><span>Isian</span><b>{{ $F::angka($a->cakupan) }}%</b>@if ($a->nilai === null)<span>Nilai keluar setelah seluruh isian lengkap</span>@endif</div><div><span>Verifikasi</span><b><x-lencana :nilai="$a->status" /></b></div></div>
<div class="row g-3"><div class="col-xl-9">
@if ($a->jenis === 'resmi')<div class="panel"><div class="isi">Nilai ini disalin dari {{ $a->sumber }} dan tidak dihitung ulang oleh aplikasi.</div></div>
@elseif ($idm)<form class="panel" method="post" action="{{ route('indeks.isi', $a->id) }}">@csrf<header><h2>Indeks komposit</h2></header><div class="isi row g-3">@foreach ($dim as $d)<div class="col-md-4"><label class="form-label" for="d{{ $d->id }}">{{ $d->nama }} ({{ $d->kode }})</label><input class="form-control" type="number" step="0.0001" min="0" max="1" id="d{{ $d->id }}" name="s[{{ $d->id }}]" value="{{ isset($perDim[$d->id]->skor) ? (float) $perDim[$d->id]->skor : '' }}" @disabled(! $ubah)></div>@endforeach @if ($ubah)<div class="col-12"><button class="btn btn-primary">Simpan dan hitung</button></div>@endif</div></form>
@else
@if ($perDim->whereNotNull('nilai')->isNotEmpty())<div class="panel mb-3"><header><h2>Nilai per dimensi</h2></header><div class="isi"><x-grafik :d="['judul' => 'Persentase skor maksimum', 'tipe' => 'radar', 'label' => $dim->pluck('nama')->all(), 'nilai' => $dim->map(fn ($d) => isset($perDim[$d->id]->nilai) ? (float) $perDim[$d->id]->nilai : null)->all()]" /></div></div>@endif
@foreach ($dim as $d)<details class="panel mb-2" id="dimensi-{{ $d->urutan }}"><summary class="isi d-flex gap-2"><span class="fw-semibold flex-grow-1">{{ $d->urutan }}. {{ $d->nama }}</span><span>{{ $F::angka($perDim[$d->id]->skor ?? 0) }} dari {{ $F::angka($d->skor_maks) }}</span></summary>
<form method="post" action="{{ route('indeks.isi', $a->id) }}">@csrf<input type="hidden" name="dimensi" value="{{ $d->urutan }}">
@foreach ($butir[$d->id]->groupBy('indikator') as $ind => $bs)<div class="isi border-top"><h3 class="h6">{{ $ind }}</h3>@foreach ($bs as $b)@php($j = isset($jawab[$b->id]) ? (int) $jawab[$b->id] : null)
<fieldset class="mb-3" @disabled(! $ubah)><legend class="fs-6 mb-1">{{ $b->urutan }}. {{ $b->pertanyaan }}</legend>@foreach ($b->opsi as $n => $o)<div class="form-check"><input class="form-check-input" type="radio" id="b{{ $b->id }}-{{ $n }}" name="s[{{ $b->id }}]" value="{{ $n }}" @checked($j === (int) $n)><label class="form-check-label small" for="b{{ $b->id }}-{{ $n }}"><b>{{ $n }}</b> {{ $o }}</label></div>@endforeach</fieldset>@endforeach</div>@endforeach
@if ($ubah)<div class="isi border-top"><button class="btn btn-primary">Simpan dimensi {{ $d->nama }}</button></div>@endif</form></details>@endforeach @endif
</div><div class="col-xl-3"><x-alur-penilaian :m="$a" izin="indeks.village_index_assessments" :aksi="route('indeks.status', $a->id)" />
<div class="panel mb-3"><header><h2>Metodologi</h2></header><div class="isi small"><p>{{ $m['rumus'] }}</p><table class="table table-sm"><tbody>@foreach (Modules\Indeks\Services\IndeksService::batas($m['ambang']) as $k => $b)<tr><td>{{ $L($k) }}</td><td class="angka">{{ $m['ambang']['op'] === '>' ? 'di atas' : 'mulai' }} {{ $F::angka($b / $m['ambang']['faktor']) }}</td></tr>@endforeach</tbody></table><p class="mb-1">Sumber data: {{ $a->sumber }}</p>@if ($a->version->sumber_url)<a href="{{ $a->version->sumber_url }}" target="_blank" rel="noopener">Buka regulasi</a>@endif</div></div>
<div class="panel"><header><h2>Riwayat</h2></header><div class="isi"><ul class="linimasa">@foreach ($jejak as $j)<li><div>{{ $L($j->keputusan) }} oleh {{ $j->oleh }}</div>@if ($j->catatan)<div class="small">{{ $j->catatan }}</div>@endif<div class="small text-redup">{{ $F::waktu($j->waktu) }}</div></li>@endforeach</ul></div></div></div></div>
@endsection
@push('skrip')<script nonce="{{ app('csp.nonce') }}">{const e=location.hash&&document.querySelector(location.hash);if(e){e.open=true;e.scrollIntoView()}}</script>@endpush
