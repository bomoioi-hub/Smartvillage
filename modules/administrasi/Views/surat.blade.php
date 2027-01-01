@extends('layouts.app')
@section('judul', 'Pelayanan surat')
@section('ket', 'Permohonan diperiksa petugas, lalu disetujui pejabat yang berwenang sebelum surat terbit.')
@section('jejak')<li class="breadcrumb-item">Administrasi Desa</li><li class="breadcrumb-item active" aria-current="page">Pelayanan surat</li>@endsection
@section('tombol')<a class="btn btn-outline-primary" href="{{ route('resource.index', ['administrasi', 'surat_desa']) }}">Semua surat</a>@endsection
@section('isi')
@if ($aktif && ! $ttd)<div class="alert alert-warning">Belum ada pejabat yang berwenang menandatangani surat. Tambahkan pada <a href="{{ route('resource.index', ['administrasi', 'pejabat_desa']) }}">Aparatur dan BPD</a>.</div>@endif
<div class="jalur mb-3">@foreach (['diajukan' => 'Menunggu pemeriksaan', 'diverifikasi' => 'Menunggu persetujuan', 'terbit' => 'Terbit', 'ditolak' => 'Ditolak', 'dibatalkan' => 'Dibatalkan'] as $k => $l)<div><span>{{ $l }}</span><b>@angka($jumlah[$k] ?? 0)</b></div>@endforeach</div>
<div class="row g-3"><div class="col-xl-8">
@foreach (['Perlu ditindaklanjuti' => $antre, 'Terbit terbaru' => $terbit] as $jd => $daftar)
<section class="panel mb-3"><header><h2>{{ $jd }}</h2></header><div class="table-responsive"><table class="table"><thead><tr><th>Permohonan</th><th>Jenis surat</th><th>Pemohon</th><th>Saluran</th><th>Status</th></tr></thead><tbody>
@forelse ($daftar as $s)<tr><td><a class="fw-semibold" href="{{ route('resource.show', ['administrasi', 'surat_desa', $s->id]) }}">{{ $s->nomor_surat ?: $s->nomor_permohonan }}</a><div class="small text-redup">{{ App\Support\Format::waktu($s->terbit_pada ?? $s->created_at) }}</div></td><td>{{ $s->jenisSurat->nama }}</td><td>{{ $s->pemohon }}</td><td>{{ App\Modules\Field::optionLabel($s->saluran) }}</td><td><x-lencana :nilai="$s->status" /></td></tr>
@empty<tr><td colspan="5"><x-kosong ikon="envelope-paper">Tidak ada surat.</x-kosong></td></tr>@endforelse</tbody></table></div></section>
@endforeach
</div><div class="col-xl-4"><section class="panel"><header><h2>Buat surat di loket</h2></header><div class="isi">
@if (! $aktif)<p class="mb-0 text-redup">Pilih satu desa pada bilah atas untuk membuat surat.</p>
@else @if ($jenis->isNotEmpty() && auth()->user()->punyaIzin('administrasi.surat_desa.tambah') && auth()->user()->punyaIzin('kependudukan.penduduk.lihat'))<div class="list-group list-group-flush">@foreach ($jenis as $j)<a class="list-group-item list-group-item-action" href="{{ route('administrasi.surat.baru', $j->id) }}">{{ $j->nama }}</a>@endforeach</div>@elseif ($jenis->isEmpty())<p class="text-redup">Belum ada jenis surat. Pasang templat bawaan, lalu sesuaikan isinya.</p>@else<p class="mb-0 text-redup">Peran Anda tidak membuat surat di loket.</p>@endif
@if (auth()->user()->punyaIzin('administrasi.jenis_surat.tambah'))<form class="mt-3" method="post" action="{{ route('administrasi.surat.templat') }}">@csrf<button class="btn btn-outline-primary btn-sm">Pasang templat bawaan</button></form>@endif @endif
</div></section></div></div>
@endsection
