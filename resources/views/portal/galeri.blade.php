@extends('portal.halaman')
@section('judul', 'Galeri')
@section('isi')<div class="row g-3">@forelse ($daftar as $g)<div class="col-6 col-lg-4"><figure class="barang m-0"><div class="gambar"><img loading="lazy" src="{{ route('portal.gambar', [$d->slug, 'galeri', $g->id]) }}" alt="{{ $g->judul }}"></div><figcaption class="teks"><strong>{{ $g->judul }}</strong><span class="small text-redup">{{ $g->keterangan }}</span></figcaption></figure></div>@empty<x-kosong ikon="images">Belum ada foto.</x-kosong>@endforelse</div><div class="mt-3">{{ $daftar->links() }}</div>@endsection
