@extends('layouts.app')
@section('judul', 'Tinjau impor wilayah')
@section('ket', $b->version->nama.'. '.$b->version->regulasi.'.')
@section('jejak')<li class="breadcrumb-item"><a href="{{ route('wilayah.impor') }}">Impor</a></li><li class="breadcrumb-item active" aria-current="page">Tinjau</li>@endsection
@php($label = ['baru' => 'Wilayah baru', 'ubah_nama' => 'Perubahan nama', 'ubah_kode' => 'Perubahan kode', 'nonaktif' => 'Tidak tercantum', 'tetap' => 'Dicocokkan', 'tidak_valid' => 'Tidak valid', 'duplikat' => 'Kode ganda'])
@section('tombol')@if ($b->status === 'pratinjau')
<form method="post" action="{{ route('wilayah.putuskan', $b->id) }}">@csrf<input type="hidden" name="keputusan" value="tolak"><button class="btn btn-outline-danger">Tolak</button></form>
<form method="post" action="{{ route('wilayah.putuskan', $b->id) }}" data-konfirmasi="Perubahan akan diterapkan pada master wilayah. Baris yang tidak valid dilewati." data-ya="Terapkan">@csrf<input type="hidden" name="keputusan" value="terapkan"><button class="btn btn-primary">Setujui dan terapkan</button></form>@endif @endsection
@section('isi')
<div class="jalur mb-3">@foreach ($label as $k => $l)<a href="{{ route('wilayah.tinjau', [$b->id, 'tindakan' => $k]) }}"><span>{{ $l }}</span><b>{{ App\Support\Format::angka($b->ringkasan[$k] ?? 0, 0) }}</b></a>@endforeach</div>
<div class="panel table-responsive"><table class="table"><thead><tr><th>Hasil</th><th>Kode</th><th>Nama</th><th>Jenis</th><th>Sebelumnya</th><th>Keterangan</th></tr></thead><tbody>
@forelse ($baris as $x)<tr><td><x-lencana :nilai="['tidak_valid' => 'gagal', 'duplikat' => 'gagal', 'nonaktif' => 'belum', 'baru' => 'baru', 'tetap' => 'baik'][$x->tindakan] ?? 'diproses'" :teks="$label[$x->tindakan]" /></td><td class="font-monospace">{{ $x->code }}</td><td>{{ $x->name }}</td><td>{{ App\Models\Region::JENIS[$x->kind] ?? '-' }}</td><td>{{ $x->lama ?? '-' }}</td><td class="small">{{ $x->pesan }}</td></tr>
@empty<tr><td colspan="6"><x-kosong>{{ $b->status === 'pratinjau' ? 'Tidak ada baris pada kelompok ini.' : 'Impor sudah '.$b->status.'. Rincian perubahan ada pada riwayat perubahan wilayah.' }}</x-kosong></td></tr>@endforelse</tbody></table><div class="isi">{{ $baris->links() }}</div></div>
@endsection
