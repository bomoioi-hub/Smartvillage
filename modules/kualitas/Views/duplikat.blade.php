@extends('layouts.app')
@section('judul', 'Deteksi duplikasi penduduk')
@section('ket', 'Pasangan yang mirip menurut mesin perbandingan. Tidak ada data yang digabung atau dihapus otomatis.')
@section('jejak')<li class="breadcrumb-item"><a href="{{ route('kualitas.index') }}">Kualitas data</a></li><li class="breadcrumb-item active" aria-current="page">Duplikasi</li>@endsection
@section('isi')
<div class="jalur mb-3">@foreach (Modules\Kualitas\Services\DuplikatService::AMBANG as $k => $min)<a href="{{ route('kualitas.duplikat', ['kategori' => $k]) }}"><span>{{ ucfirst($k) }} ({{ $k === 'identik' ? 'NIK sama' : "skor $min ke atas" }})</span><b>{{ $jumlah[$k] ?? 0 }}</b></a>@endforeach</div>
<div class="panel table-responsive"><header><h2>Pasangan</h2><form method="get" class="d-flex gap-2"><select class="form-select form-select-sm" name="status" data-kirim aria-label="Status"><option value="">Semua status</option>@foreach (['baru', 'diperiksa', 'bukan_duplikat', 'koreksi_diajukan', 'disetujui'] as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ App\Modules\Field::optionLabel($s) }}</option>@endforeach</select></form></header>
<table class="table"><thead><tr><th>Data pertama</th><th>Data kedua</th><th class="angka">Kemiripan</th><th>Kategori</th><th>Status</th><th></th></tr></thead><tbody>
@forelse ($daftar as $d)<tr>@foreach ([$d->pendudukA, $d->pendudukB] as $p)<td>{{ $p?->nama ?? 'Data terhapus' }}<div class="small text-redup">{{ App\Support\Format::tanggal($p?->tanggal_lahir) }}</div></td>@endforeach<td class="angka">{{ App\Support\Format::angka($d->skor) }}%</td><td><x-lencana :nilai="$d->kategori" /></td><td><x-lencana :nilai="$d->status" /></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('kualitas.banding', $d->id) }}">Bandingkan</a></td></tr>
@empty<tr><td colspan="6"><x-kosong ikon="files">Tidak ada pasangan yang diduga duplikat. Pemindaian berjalan bersama perhitungan kualitas data.</x-kosong></td></tr>@endforelse</tbody></table><div class="isi">{{ $daftar->links() }}</div></div>
@endsection
