@extends('portal.dasar')
@php($L = App\Modules\Field::class)
@section('judul', 'Portal Berita Desa')
@section('meta')<meta name="description" content="Berita dan pengumuman terbaru dari desa-desa pengguna {{ $set['nama_aplikasi'] ?? 'Smart Village AI' }}."><link rel="alternate" type="application/rss+xml" title="Portal Berita Desa" href="{{ route('berita.rss') }}">@endsection
@section('utama')
<div class="container py-4">
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3"><div><h1 class="mb-1">Portal Berita Desa</h1><p class="text-redup mb-0">Kabar dan pengumuman yang diterbitkan pemerintah desa.</p></div><a class="btn btn-outline-primary btn-sm" href="{{ route('berita.rss') }}"><i class="bi bi-rss" aria-hidden="true"></i> RSS</a></div>
<nav class="rubrik mb-3" aria-label="Kategori berita"><a href="{{ route('berita', array_filter([...$s, 'kategori' => ''])) }}" @if (! $s['kategori']) aria-current="page" @endif>Semua</a>@foreach ($kategori as $k)<a href="{{ route('berita', array_filter([...$s, 'kategori' => $k])) }}" @if ($s['kategori'] === $k) aria-current="page" @endif>{{ $L::optionLabel($k) }}</a>@endforeach</nav>
<form class="row g-2 mb-4" role="search" action="{{ route('berita') }}">@if ($s['kategori'])<input type="hidden" name="kategori" value="{{ $s['kategori'] }}">@endif
<div class="col-12 col-md"><input class="form-control" type="search" name="cari" maxlength="100" value="{{ $s['cari'] }}" placeholder="Cari judul atau isi berita" aria-label="Cari berita"></div>
<div class="col-6 col-md-3"><select class="form-select" name="desa" aria-label="Desa"><option value="">Semua desa</option>@foreach ($desa as $v)<option value="{{ $v->slug }}" @selected($s['desa'] === $v->slug)>{{ $v->name }}</option>@endforeach</select></div>
<div class="col-6 col-md-2"><select class="form-select" name="jenis" aria-label="Jenis"><option value="">Semua jenis</option>@foreach (['berita', 'pengumuman'] as $j)<option value="{{ $j }}" @selected($s['jenis'] === $j)>{{ $L::optionLabel($j) }}</option>@endforeach</select></div>
<div class="col-auto"><button class="btn btn-primary">Cari</button>@if ($tersaring)<a class="btn" href="{{ route('berita') }}">Hapus saringan</a>@endif</div></form>
@if ($utama->isNotEmpty() && $daftar->onFirstPage())@php($b = $utama->first())
<div class="row g-4 mb-4"><div class="col-lg-7"><article class="tajuk">@if ($b->gambar)<img class="img-fluid rounded mb-3" src="{{ route('portal.gambar', [$b->village->slug, 'berita', $b->id]) }}" alt="">@endif<div class="small text-redup">{{ $b->label() }}, {{ App\Support\Format::tanggal($b->terbit_pada) }}, Desa {{ $b->village->name }}</div><h2><a class="text-decoration-none" href="{{ route('portal.baca', [$b->village->slug, $b->id]) }}">{{ $b->judul }}</a></h2><p>{{ $b->cuplikan(280) }}</p></article></div>
@if ($utama->count() > 1)<div class="col-lg-5"><div class="panel">@foreach ($utama->skip(1) as $b)<article class="p-3 {{ $loop->last ? '' : 'border-bottom' }}"><div class="small text-redup">{{ $b->label() }}, {{ App\Support\Format::tanggal($b->terbit_pada) }}, Desa {{ $b->village->name }}</div><h3 class="h6 mt-1 mb-0"><a class="text-decoration-none" href="{{ route('portal.baca', [$b->village->slug, $b->id]) }}">{{ $b->judul }}</a></h3></article>@endforeach</div></div>@endif</div>@endif
@if ($tersaring)<p class="text-redup" role="status">{{ $daftar->total() }} berita ditemukan.</p>@elseif ($daftar->isNotEmpty())<h2>Berita lainnya</h2>@endif
<div class="row g-3">@foreach ($daftar as $b)<div class="col-sm-6 col-lg-4">@include('berita.kartu')</div>@endforeach</div>
@if ($daftar->isEmpty() && $utama->isEmpty())<x-kosong ikon="newspaper">{{ $tersaring ? 'Tidak ada berita yang cocok. Ubah kata kunci atau hapus saringan.' : 'Belum ada berita terbit.' }}</x-kosong>@endif
<div class="mt-3">{{ $daftar->links() }}</div></div>
@endsection
