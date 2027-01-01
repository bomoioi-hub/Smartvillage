@extends('layouts.app')
@section('judul', 'Buku administrasi desa')
@section('ket', 'Terisi dari data yang dicatat di aplikasi ini.')
@section('jejak')<li class="breadcrumb-item">Administrasi Desa</li><li class="breadcrumb-item active" aria-current="page">Buku administrasi</li>@endsection
@section('isi')
<div class="row g-3">@foreach ($kelompok as $k => [$nama, $pasal])<div class="col-md-6 col-xl-4"><section class="panel h-100"><header><h2>{{ $nama }}</h2></header><div class="list-group list-group-flush">@foreach ($daftar[$k] as $b)@if ($b['boleh'])<a class="list-group-item list-group-item-action" href="{{ route('administrasi.buku.isi', $b['kunci']) }}">{{ $b['nama'] }}</a>@else<span class="list-group-item text-redup">{{ $b['nama'] }} <i class="bi bi-lock" title="Tidak termasuk kewenangan peran Anda"></i></span>@endif @endforeach</div><div class="isi small text-redup">{{ $pasal }}</div></section></div>@endforeach</div>
<p class="small text-redup mt-3">Nama buku mengikuti <a href="{{ Modules\Administrasi\Services\BukuService::SUMBER }}" rel="noopener" target="_blank">Permendagri 47/2016 Pasal 5 sampai Pasal 9</a>. Susunan kolom belum dicocokkan dengan format lampirannya. Pertanggungjawaban keuangan resmi tetap melalui aplikasi yang ditetapkan pemerintah.</p>
@endsection
