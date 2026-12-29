@extends('portal.dasar')
@section('judul', 'Pilih desa')
@section('utama')
<div class="sampul" style="padding-bottom:5rem"><div class="container"><h1>{{ $set['nama_aplikasi'] ?? 'Smart Village AI' }}</h1><p class="mt-3">Cari desa Anda untuk melihat layanan, berita, dan data pembangunan.</p><form class="d-flex gap-2 mt-3" style="max-width:480px"><input class="form-control form-control-lg" name="cari" value="{{ request('cari') }}" placeholder="Nama desa" aria-label="Nama desa"><button class="btn btn-light btn-lg">Cari</button></form></div></div>
<div class="container py-4"><div class="row g-3">@forelse ($daftar as $v)<div class="col-sm-6 col-lg-4"><a class="panel d-block p-3 text-decoration-none h-100" href="{{ route('portal', $v->slug) }}"><strong class="d-block">{{ $v->name }}</strong><span class="small text-redup">{{ collect($v->region->silsilah())->only(['kecamatan', 'kabupaten'])->map(fn ($n, $l) => App\Models\Region::lengkap($l, $n))->sortKeysDesc()->implode(', ') }}</span></a></div>@empty<div class="col-12"><x-kosong ikon="search">Desa tidak ditemukan.</x-kosong></div>@endforelse</div><div class="mt-3">{{ $daftar->links() }}</div></div>
@endsection
