@extends('layouts.app')
@php($F = App\Support\Format::class)
@section('judul', 'Pratinjau impor')
@section('ket', $b->nama.', '.$b->sumber)
@section('jejak')<li class="breadcrumb-item"><a href="{{ route('integrasi.impor') }}">Impor data resmi</a></li><li class="breadcrumb-item active" aria-current="page">Pratinjau</li>@endsection
@section('tombol')@if ($b->status === 'pratinjau' && auth()->user()->punyaIzin('integrasi.api_import_batches.setujui'))<form method="post" data-konfirmasi="Nilai baru akan disimpan sebagai skor resmi terverifikasi. Baris yang konflik menunggu keputusan terpisah." data-ya="Terapkan">@csrf<input type="hidden" name="keputusan" value="terapkan"><button class="btn btn-primary" @disabled(! array_sum(Arr::only($b->ringkasan ?? [], ['baru', 'konflik'])))>Terapkan</button></form><form method="post">@csrf<input type="hidden" name="keputusan" value="tolak"><button class="btn btn-outline-secondary">Tolak</button></form>@else<x-lencana :nilai="$b->status" />@endif @endsection
@section('isi')
<div class="jalur mb-3">@foreach (['baru' => 'Baru', 'konflik' => 'Konflik', 'tetap' => 'Sudah sama', 'tidak_valid' => 'Tidak valid'] as $k => $n)<div><span>{{ $n }}</span><b>{{ $F::angka($b->ringkasan[$k] ?? 0, 0) }}</b></div>@endforeach</div>
<div class="panel table-responsive"><table class="table"><thead><tr><th class="angka">Baris</th><th>Kode desa</th><th>Tahun</th><th class="angka">Nilai</th><th>Status</th><th>Hasil</th><th>Keterangan</th></tr></thead><tbody>@foreach ($baris as $r)<tr><td class="angka">{{ $r->nomor }}</td><td>{{ $r->kode_wilayah ?? '-' }}</td><td>{{ $r->data['tahun'] ?? '-' }}</td><td class="angka">{{ isset($r->data['nilai']) ? $F::angka($r->data['nilai']) : '-' }}</td><td>{{ isset($r->data['status']) ? App\Modules\Field::optionLabel($r->data['status']) : '-' }}</td><td><x-lencana :nilai="$r->tindakan" /></td><td>{{ $r->pesan }}</td></tr>@endforeach</tbody></table><div class="isi">{{ $baris->links() }}</div></div>
@endsection
