@extends('portal.halaman')
@section('judul', 'Asal bahan pangan')
@section('isi')
@php($F = App\Support\Format::class)
<div class="row"><div class="col-lg-7"><section class="panel"><header><h2 class="mb-0">{{ $b->komoditas->nama }}</h2></header><div class="isi"><dl class="rincian"><dt>Nomor batch</dt><dd>{{ $b->nomor_batch }}</dd><dt>Mutu</dt><dd>{{ $b->mutu }}</dd><dt>Asal</dt><dd>{{ $b->panen ? 'Panen petani Desa '.$d->name : 'Pemasok di luar catatan panen desa' }}</dd>@if ($b->panen)<dt>Tanggal tanam</dt><dd>{{ $F::tanggal($b->panen->tanam?->tanggal_tanam) }}</dd><dt>Tanggal panen</dt><dd>{{ $F::tanggal($b->panen->tanggal) }}</dd>@endif<dt>Masuk lumbung</dt><dd>{{ $F::tanggal($b->tanggal_masuk) }}, {{ $b->gudang->nama }}</dd><dt>Batas simpan</dt><dd>{{ $b->kedaluwarsa ? $F::tanggal($b->kedaluwarsa) : 'Tidak dicatat' }}@if ($b->kedaluwarsa?->endOfDay()->isPast()) <strong>(sudah lewat)</strong>@endif</dd></dl></div></section>
<p class="small text-redup mt-3">Data berasal dari catatan petugas lumbung. Halaman ini bukan sertifikat mutu atau keamanan pangan.</p></div></div>
@endsection
