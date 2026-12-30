@extends('layouts.app')
@php($F = App\Support\Format::class)
@section('judul', $m->nama)
@section('ket', 'Dihitung '.$F::waktu($m->dihitung_pada).' dari '.$F::angka($m->populasi, 0).' desa')
@section('jejak')<li class="breadcrumb-item"><a href="{{ route('peringkat.index') }}">Pemeringkatan desa</a></li><li class="breadcrumb-item active" aria-current="page">Hasil</li>@endsection
@section('tombol')<x-jenis-skor :jenis="$m->jenis_skor" />@if (auth()->user()->punyaIzin('peringkat.village_ranking_snapshots.setujui'))<form method="post" action="{{ route('peringkat.terbit', $m->id) }}">@csrf<button class="btn btn-outline-primary">{{ $m->diterbitkan ? 'Tarik penerbitan' : 'Terbitkan' }}</button></form>@endif @endsection
@section('isi')
@unless ($buka)<div class="alert alert-info">Hasil ini belum diterbitkan. Hanya desa dalam kewenangan Anda yang ditampilkan.</div>@endunless
<div class="panel table-responsive"><table class="table"><thead><tr><th class="angka">Peringkat</th><th>Desa</th><th class="angka">Skor</th><th>Status</th><th class="angka">Perubahan skor</th><th class="angka">Perubahan peringkat</th></tr></thead><tbody>@forelse ($daftar as $b)<tr><td class="angka fw-bold">{{ $b->peringkat }}</td><td>{{ $b->village->name }}</td><td class="angka">{{ $F::angka($b->skor) }}</td><td>{{ $b->status_desa ? App\Modules\Field::optionLabel($b->status_desa) : '-' }}</td><td class="angka">{{ $b->perubahan_skor === null ? '-' : $F::angka($b->perubahan_skor) }}</td><td class="angka">{{ $b->perubahan_peringkat ?? '-' }}</td></tr>@empty<tr><td colspan="6"><x-kosong ikon="trophy">Tidak ada desa dalam kewenangan Anda pada hasil ini.</x-kosong></td></tr>@endforelse</tbody></table><div class="isi">{{ $daftar->links() }}</div></div>
@endsection
