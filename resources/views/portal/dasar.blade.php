@php($nama = isset($d) ? 'Desa '.$d->name : '')
<!DOCTYPE html>
<html lang="id"><head>@include('layouts.kepala')@isset($d)<meta name="description" content="Situs resmi {{ $nama }}, {{ $d->address }}">@endisset</head>
<body class="portal" data-aset="{{ asset('aset') }}" data-ubin="{{ config('smartvillage.peta_url') }}" data-atribusi="{{ html_entity_decode(config('smartvillage.peta_atribusi')) }}">
<a class="visually-hidden-focusable" href="#isi">Langsung ke isi</a>
<nav class="navbar navbar-expand-lg sticky-top" aria-label="Menu portal"><div class="container">
<a class="navbar-brand d-flex align-items-center gap-2 fw-semibold" href="{{ isset($d) ? route('portal', $d->slug) : route('beranda') }}"><img class="tanda" src="{{ isset($d) && $d->logo ? route('media', $d->logo) : (! empty($set['logo']) ? route('media', $set['logo']) : asset('aset/ikon.svg')) }}" alt="">{{ $nama ?: ($set['nama_aplikasi'] ?? 'Smart Village AI') }}</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Buka menu"><i class="bi bi-list"></i></button>
<div class="collapse navbar-collapse" id="nav">@isset($d)@php($mm = app(App\Modules\ModuleManager::class))<ul class="navbar-nav ms-auto">
@foreach (['profil' => 'Profil', 'berita' => 'Berita', 'agenda' => 'Agenda', 'layanan' => 'Layanan', 'statistik' => 'Statistik', 'transparansi' => 'Transparansi', 'pasar' => 'Pasar desa', 'peta' => 'Peta', 'galeri' => 'Galeri'] as $h => $l)<li class="nav-item"><a class="nav-link {{ request()->route('hal') === $h ? 'active' : '' }}" href="{{ route('portal.halaman', [$d->slug, $h]) }}">{{ $l }}</a></li>@endforeach
@if ($mm->enabled('complaints'))<li class="nav-item"><a class="nav-link {{ request()->route('hal') === 'pengaduan' ? 'active' : '' }}" href="{{ route('portal.halaman', [$d->slug, 'pengaduan']) }}">Pengaduan</a></li>@endif</ul>@endisset
<div class="d-flex gap-1 ms-lg-2 {{ isset($d) ? '' : 'ms-auto' }}"><button class="btn" data-tema aria-label="Ganti mode terang atau gelap"><i class="bi bi-circle-half"></i></button><a class="btn btn-outline-primary text-nowrap" href="{{ auth()->check() ? route('dashboard') : route('login') }}">{{ auth()->check() ? 'Dasbor' : 'Masuk' }}</a></div></div></div></nav>
<main id="isi">@yield('utama')</main>
<footer><div class="container d-flex flex-wrap justify-content-between gap-3">@isset($d)<div><strong>Kantor Desa {{ $d->name }}</strong><br>{{ $d->address }}@if ($d->phone)<br>Telepon {{ $d->phone }}@endif @if ($d->email)<br>{{ $d->email }}@endif</div>@endisset<div class="text-redup">{{ $set['footer'] ?? '' ?: 'Smart Village AI. '.config('smartvillage.tagline') }}<br><a href="{{ route('beranda') }}">Desa lain</a> &nbsp; <a href="{{ route('tentang') }}">Tentang Smart Village AI, digagas oleh {{ config('smartvillage.penggagas') }}</a></div></div></footer>
@include('layouts.kaki')</body></html>
