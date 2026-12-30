{{-- Tombol alur verifikasi penilaian. --}}
@props(['m', 'izin', 'aksi'])
@php($A = App\Support\AlurPenilaian::class)
@php($langkah = array_filter($A::ALUR[$m->status] ?? [], fn ($i) => auth()->user()->punyaIzin("$izin.$i")))
@if ($langkah)
<form class="panel mb-3 tanpa-cetak" method="post" action="{{ $aksi }}">@csrf<header><h2>Verifikasi</h2></header><div class="isi vstack gap-2">
<input class="form-control" name="catatan" maxlength="190" placeholder="Catatan" aria-label="Catatan verifikasi" value="{{ old('catatan') }}">
<div class="d-flex flex-wrap gap-2">@foreach ($langkah as $k => $i)<button class="btn btn-sm {{ $loop->first ? 'btn-primary' : 'btn-outline-secondary' }}" name="status" value="{{ $k }}">{{ $A::TOMBOL[$k] }}</button>@endforeach</div></div></form>
@endif
