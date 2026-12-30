@extends('portal.halaman')
@section('judul', $b->judul)
@section('ket', $b->label().', '.App\Support\Format::tanggal($b->terbit_pada).($b->penulis ? ', ditulis oleh '.$b->penulis : ''))
@section('isi')<article style="max-width:70ch">@if ($b->gambar)<img class="img-fluid rounded mb-3" src="{{ route('portal.gambar', [$d->slug, 'berita', $b->id]) }}" alt="">@endif<div style="white-space:pre-line">{{ $b->isi }}</div></article><p class="mt-4"><a href="{{ route('portal.halaman', [$d->slug, 'berita']) }}">Berita lain dari Desa {{ $d->name }}</a> &nbsp; <a href="{{ route('berita') }}">Berita semua desa</a></p>@endsection
