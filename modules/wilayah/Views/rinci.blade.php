@extends('layouts.app')
@section('judul', $w->sebutan())
@section('jejak')<li class="breadcrumb-item"><a href="{{ route('wilayah.index') }}">Master wilayah</a></li>@foreach ($jejak as $j)<li class="breadcrumb-item">@if ($loop->last){{ $j->name }}@else<a href="{{ route('wilayah.rinci', $j->id) }}">{{ $j->name }}</a>@endif</li>@endforeach @endsection
@php($k = explode('.', $w->code))
@section('isi')
<div class="row g-3"><div class="col-lg-6"><div class="panel"><header><h2>Identitas wilayah</h2><x-lencana :nilai="$w->active" :teks="$w->active ? 'Aktif' : 'Tidak aktif'" /></header><div class="isi"><dl class="rincian">
<dt>Kode Kemendagri</dt><dd class="font-monospace">{{ $w->code }}</dd>
@foreach (['Kode provinsi', 'Kode kabupaten atau kota', 'Kode kecamatan', 'Kode desa atau kelurahan'] as $i => $l)@isset ($k[$i])<dt>{{ $l }}</dt><dd class="font-monospace">{{ implode('.', array_slice($k, 0, $i + 1)) }}</dd>@endisset @endforeach
<dt>Kode BPS</dt><dd class="font-monospace">{{ $w->bps_code ?? 'Belum tersedia' }}</dd><dt>Kode Kemendesa</dt><dd class="font-monospace">{{ $w->kemendesa_code ?? 'Belum tersedia' }}</dd><dt>ID internal Smart Village AI</dt><dd>{{ $w->id }}</dd>
<dt>Referensi</dt><dd>{{ $w->version?->regulasi ?? 'Tidak tercantum pada referensi yang diterapkan' }}</dd>
<dt>Desa terdaftar</dt><dd>@if ($w->village){{ $w->village->name }}@else Belum terdaftar @endif</dd>
@foreach ($anak as $j => $n)<dt>Jumlah {{ Str::lower(App\Models\Region::JENIS[$j] ?? $j) }}</dt><dd><a href="{{ route('wilayah.index', ['induk' => $w->id, 'jenis' => $j]) }}">{{ App\Support\Format::angka($n, 0) }}</a></dd>@endforeach
</dl></div></div></div>
<div class="col-lg-6"><div class="panel"><header><h2>Riwayat perubahan</h2></header><div class="isi">@forelse ($riwayat as $r)@if ($loop->first)<ul class="linimasa">@endif<li><div>{{ Str::ucfirst(str_replace('_', ' ', $r->jenis)) }}: {{ $r->dari ?? '-' }}{{ $r->ke ? ' menjadi '.$r->ke : '' }}</div><div class="small text-redup">{{ App\Support\Format::tanggal($r->tanggal) }}. {{ $r->dasar }}</div></li>@if ($loop->last)</ul>@endif @empty<x-kosong ikon="clock-history">Belum ada perubahan yang tercatat.</x-kosong>@endforelse</div></div></div></div>
@endsection
