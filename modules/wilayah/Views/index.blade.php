@extends('layouts.app')
@section('judul', 'Master Wilayah Nasional')
@section('ket', $versi ? 'Referensi '.$versi->regulasi.', diterapkan '.App\Support\Format::tanggal($versi->diterapkan_pada).'.' : 'Referensi nasional belum diterapkan.')
@section('jejak')<li class="breadcrumb-item active" aria-current="page">Master wilayah</li>@endsection
@php($u = auth()->user())
@section('tombol')
@if ($u->punyaIzin('sistem.wilayah.ekspor'))<a class="btn btn-outline-primary" href="{{ route('wilayah.ekspor', ['format' => 'csv'] + request()->query()) }}">CSV</a><a class="btn btn-outline-primary" href="{{ route('wilayah.ekspor', ['format' => 'xlsx'] + request()->query()) }}">Excel</a>@endif
@if ($u->punyaIzin('sistem.wilayah.setujui'))<a class="btn btn-primary" href="{{ route('wilayah.impor') }}">Impor referensi</a>@endif
@endsection
@section('isi')
<div class="jalur mb-3">@foreach (['provinsi', 'kabupaten', 'kota', 'kecamatan', 'desa', 'kelurahan', 'desa_adat'] as $j)<a href="{{ route('wilayah.index', ['jenis' => $j]) }}"><span>{{ App\Models\Region::JENIS[$j] }}</span><b>{{ App\Support\Format::angka($jumlah[$j] ?? 0, 0) }}</b></a>@endforeach</div>
@if ($versi?->catatan)<div class="alert alert-light border small">{{ $versi->catatan }}@if ($versi->sumber_url) <a href="{{ $versi->sumber_url }}" rel="noopener" target="_blank">Sumber data</a>@endif</div>@endif
<form class="panel mb-3"><div class="isi row g-2 align-items-end">
<div class="col-md-4"><label class="form-label" for="cari">Kode atau nama</label><input class="form-control" id="cari" name="cari" value="{{ request('cari') }}" placeholder="12.07 atau Medan"></div>
<div class="col-md-3"><label class="form-label" for="jenis">Jenis wilayah</label><select class="form-select" id="jenis" name="jenis"><option value="">Semua</option>@foreach (array_slice(App\Models\Region::JENIS, 0, 7) as $k => $l)<option value="{{ $k }}" @selected(request('jenis') === $k)>{{ $l }}</option>@endforeach</select></div>
<div class="col-md-2"><label class="form-label" for="aktif">Status</label><select class="form-select" id="aktif" name="aktif"><option value="">Semua</option><option value="1" @selected(request('aktif') === '1')>Aktif</option><option value="0" @selected(request('aktif') === '0')>Tidak aktif</option></select></div>
@if ($induk)<input type="hidden" name="induk" value="{{ $induk->id }}"><div class="col-md-auto pb-2 small">Di dalam {{ $induk->sebutan() }}</div>@endif
<div class="col-auto"><button class="btn btn-primary">Cari</button> <a class="btn btn-outline-secondary" href="{{ route('wilayah.index') }}">Atur ulang</a></div></div></form>
<div class="panel table-responsive"><table class="table"><thead><tr><th>Kode Kemendagri</th><th>Kode BPS</th><th>Nama</th><th>Jenis</th><th>Induk</th><th>Status</th></tr></thead><tbody>
@forelse ($daftar as $w)<tr><td class="font-monospace">{{ $w->code }}</td><td class="font-monospace">{{ $w->bps_code ?? '-' }}</td><td><a class="fw-semibold" href="{{ route('wilayah.rinci', $w->id) }}">{{ $w->name }}</a></td><td>{{ App\Models\Region::JENIS[$w->kind] ?? $w->level }}</td><td class="small text-redup">{{ collect([$w->parent, $w->parent?->parent, $w->parent?->parent?->parent])->filter()->map->name->implode(', ') ?: '-' }}</td><td><x-lencana :nilai="$w->active" :teks="$w->active ? ($w->version_id ? 'Aktif' : 'Di luar referensi') : 'Tidak aktif'" /></td></tr>
@empty<tr><td colspan="6"><x-kosong ikon="map">Tidak ada wilayah yang cocok.@unless ($versi) Muat paket referensi lebih dahulu melalui menu Impor.@endunless</x-kosong></td></tr>@endforelse
</tbody></table><div class="isi">{{ $daftar->links() }}</div></div>
@endsection
