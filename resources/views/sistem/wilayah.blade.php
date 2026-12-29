@extends('layouts.app')
@section('judul', $induk ? ucfirst($induk->level).' '.$induk->name : 'Wilayah')
@section('jejak')<li class="breadcrumb-item"><a href="{{ route('sistem.wilayah') }}">Wilayah</a></li>@foreach ($jejak as $j)<li class="breadcrumb-item">@if ($loop->last){{ $j->name }}@else<a href="{{ route('sistem.wilayah', ['induk' => $j->id]) }}">{{ $j->name }}</a>@endif</li>@endforeach @endsection
@php($L = App\Models\Region::LEVEL)
@php($bawah = $L[$induk ? array_search($induk->level, $L) + 1 : 0] ?? null)
@php($u = auth()->user())
@section('isi')
@if ($bawah && $u->punyaIzin('sistem.wilayah.tambah') && ($induk || $u->isSuperadmin()))
<form class="panel mb-3" method="post" action="{{ route('sistem.wilayah.simpan') }}">@csrf<input type="hidden" name="parent_id" value="{{ $induk?->id }}"><div class="isi row g-2 align-items-end"><div class="col-md-3"><label class="form-label" for="wc">Kode</label><input class="form-control" id="wc" name="code" value="{{ old('code', $induk ? $induk->code.'.' : '') }}" required></div><div class="col-md-5"><label class="form-label" for="wn">Nama {{ $bawah }}</label><input class="form-control" id="wn" name="name" value="{{ old('name') }}" required></div><div class="col-auto"><button class="btn btn-primary">Tambah {{ $bawah }}</button></div></div></form>
@endif
<div class="panel table-responsive"><table class="table"><thead><tr><th>Kode</th><th>Nama</th><th>Tingkat</th><th class="angka">Bawahan</th><th></th></tr></thead><tbody>
@forelse ($daftar as $w)<tr><td>{{ $w->code }}</td><td>@if ($w->level !== 'rt')<a class="fw-semibold" href="{{ route('sistem.wilayah', ['induk' => $w->id]) }}">{{ $w->name }}</a>@else{{ $w->name }}@endif</td><td>{{ ucfirst($w->level) }}</td><td class="angka">{{ $w->children_count }}</td><td class="text-end text-nowrap">
@if ($w->village)<a class="btn btn-sm btn-outline-primary" href="{{ route('sistem.desa', $w->village->id) }}">Identitas</a>@endif
@if ($u->punyaIzin('sistem.wilayah.edit'))<button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#ubah{{ $w->id }}">Ubah</button>
<div class="modal fade text-start" id="ubah{{ $w->id }}" tabindex="-1" aria-label="Ubah nama wilayah"><div class="modal-dialog"><form class="modal-content" method="post" action="{{ route('sistem.wilayah.ubah', $w->id) }}">@csrf @method('put')<div class="modal-header"><h2>Ubah nama {{ $w->level }}</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div><div class="modal-body"><input class="form-control" name="name" value="{{ $w->name }}" aria-label="Nama" required></div><div class="modal-footer"><button class="btn btn-primary">Simpan</button></div></form></div></div>@endif
@if ($u->punyaIzin('sistem.wilayah.hapus') && ! $w->village && ! $w->children_count)<form class="d-inline" method="post" action="{{ route('sistem.wilayah.hapus', $w->id) }}" data-konfirmasi="{{ $w->name }} akan dihapus." data-ya="Hapus">@csrf @method('delete')<button class="btn btn-sm btn-outline-danger" aria-label="Hapus"><i class="bi bi-trash"></i></button></form>@endif
</td></tr>@empty<tr><td colspan="5"><x-kosong ikon="map">{{ $bawah ? "Belum ada $bawah di sini." : 'RT adalah tingkat terendah.' }}</x-kosong></td></tr>@endforelse
</tbody></table><div class="isi">{{ $daftar->links() }}</div></div>
@endsection
