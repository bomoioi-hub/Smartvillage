@extends('layouts.app')
@section('judul', 'Laporan '.$r->label())
@section('jejak')<li class="breadcrumb-item"><a href="{{ route('laporan.index') }}">Laporan</a></li><li class="breadcrumb-item active" aria-current="page">{{ $r->label() }}</li>@endsection
@section('tombol')
@foreach (['cetak' => ['Cetak', 'printer'], 'pdf' => ['PDF', 'file-earmark-pdf'], 'xlsx' => ['Excel', 'file-earmark-spreadsheet'], 'csv' => ['CSV', 'filetype-csv']] as $f => [$l, $i])@if ($f === 'cetak' || $r->can('ekspor'))<a class="btn btn-outline-primary" @if ($f === 'cetak') target="_blank" rel="noopener" @endif href="{{ request()->fullUrlWithQuery(['format' => $f]) }}"><i class="bi bi-{{ $i }} me-1"></i>{{ $l }}</a>@endif @endforeach
@endsection
@section('isi')
<form class="panel mb-3"><div class="isi row g-2 align-items-end">
@if ($r->dateField())<div class="col-6 col-md-2"><label class="form-label small" for="dari">Dari</label><input class="form-control form-control-sm" type="date" id="dari" name="dari" value="{{ request('dari') }}"></div><div class="col-6 col-md-2"><label class="form-label small" for="sampai">Sampai</label><input class="form-control form-control-sm" type="date" id="sampai" name="sampai" value="{{ request('sampai') }}"></div>@endif
@foreach ($r->filterFields() as $n => $f)<div class="col-6 col-md-3"><label class="form-label small" for="s-{{ $n }}">{{ $f->label }}</label>@if ($f->is('enum', 'fk', 'bool'))<select class="form-select form-select-sm" id="s-{{ $n }}" name="{{ $n }}"><option value="">Semua</option>@foreach ($f->is('fk') ? $opsi[$n] : ($f->is('bool') ? [1 => 'Ya', 0 => 'Tidak'] : array_combine($f->options, array_map(App\Modules\Field::optionLabel(...), $f->options))) as $k => $o)<option value="{{ $k }}" @selected(request($n) !== null && request($n) !== '' && (string) request($n) === (string) $k)>{{ $o }}</option>@endforeach</select>@else<input class="form-control form-control-sm" id="s-{{ $n }}" name="{{ $n }}" value="{{ request($n) }}">@endif</div>@endforeach
<div class="col-auto"><button class="btn btn-sm btn-primary">Terapkan</button></div>@if ($r->dateField())<div class="col-auto"><a class="btn btn-sm btn-outline-secondary" href="?periode=bulan">Bulan ini</a> <a class="btn btn-sm btn-outline-secondary" href="?periode=tahun">Tahun ini</a> <a class="btn btn-sm btn-outline-secondary" href="{{ url()->current() }}">Semua</a></div>@endif
</div></form>
<div class="jalur mb-3"><div><span>Jumlah data</span><b>@angka($info['jumlah'])</b></div>@foreach ($rekap['total'] as $l => $v)<div><span>Total {{ Str::lcfirst($l) }}</span><b>{{ $v }}</b></div>@endforeach</div>
<div class="row g-3 mb-3">
@if ($rekap['bulan'])<div class="col-lg-7"><section class="panel h-100"><header><h2>Jumlah data per bulan</h2></header><div class="isi"><x-grafik :d="['judul' => 'Jumlah data', 'tipe' => 'bar', 'tegak' => true, 'label' => array_map(fn ($b) => now()->parse($b.'-01')->locale('id')->translatedFormat('M y'), array_keys($rekap['bulan'])), 'nilai' => array_values($rekap['bulan'])]" /></div></section></div>@endif
@if ($rekap['kelompok'] && $rekap['kelompok']['data'])<div class="col-lg-5"><section class="panel h-100"><header><h2>Menurut {{ Str::lcfirst($rekap['kelompok']['label']) }}</h2></header><div class="isi"><x-grafik :d="['judul' => 'Jumlah', 'tipe' => 'bar', 'label' => array_keys($rekap['kelompok']['data']), 'nilai' => array_values($rekap['kelompok']['data'])]" /></div></section></div>@endif
</div>
<div class="panel"><header><h2>Pratinjau</h2>@if ($info['terpotong'])<span class="small text-redup">Menampilkan {{ $info['batas'] }} baris pertama. Unduhan memuat lebih banyak.</span>@endif</header>@include('laporan.tabel')</div>
@endsection
