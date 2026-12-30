@extends('layouts.app')
@section('judul', 'Impor data penduduk')
@section('ket', 'Membaca CSV atau XLSX, memeriksa setiap baris, lalu menyimpan yang lolos.')
@section('jejak')<li class="breadcrumb-item"><a href="{{ route('resource.index', ['kependudukan', 'penduduk']) }}">Penduduk</a></li><li class="breadcrumb-item active" aria-current="page">Impor</li>@endsection
@section('tombol')<a class="btn btn-outline-primary" href="{{ route('kependudukan.contoh') }}"><i class="bi bi-download me-1"></i>Unduh contoh berkas</a>@endsection
@section('isi')
<form class="panel" method="post" enctype="multipart/form-data" action="{{ route('kependudukan.unggah') }}">@csrf<div class="isi row g-3">
<div class="col-md-6"><label class="form-label wajib" for="berkas">Berkas</label><input class="form-control" type="file" id="berkas" name="berkas" accept=".csv,.xlsx" required><div class="form-text">Paling banyak {{ number_format(Modules\Kependudukan\Services\ImporPenduduk::MAKS, 0, ',', '.') }} baris. Kolom NIK dan KK harus berformat teks. Berkas tidak disimpan di server.</div></div>
<div class="col-md-6"><label class="form-label" for="mode">Tindakan</label><select class="form-select" id="mode" name="mode"><option value="periksa">Periksa saja, jangan simpan</option><option value="simpan">Periksa lalu simpan baris yang lolos</option></select><div class="form-text">Penduduk yang sudah tercatat dilewati dan tidak ditimpa.</div></div></div>
<div class="isi border-top"><button class="btn btn-primary">Jalankan</button></div></form>
@if ($hasil)
<div class="jalur my-3"><div><span>{{ $hasil['simpan'] ? 'Tersimpan' : 'Siap disimpan' }}</span><b>{{ $hasil['baru'] }}</b></div><div><span>Keluarga baru</span><b>{{ $hasil['keluarga'] }}</b></div><div><span>Sudah tercatat</span><b>{{ $hasil['ada'] }}</b></div><div><span>Ditolak</span><b>{{ $hasil['jumlah_salah'] }}</b></div></div>
@if ($hasil['salah'])<div class="panel table-responsive"><header><h2>Baris yang ditolak</h2></header><table class="table"><thead><tr><th>Baris</th><th>Alasan</th></tr></thead><tbody>@foreach ($hasil['salah'] as $no => $p)<tr><td>{{ $no }}</td><td>{{ $p }}</td></tr>@endforeach</tbody></table></div>@endif
@endif
@endsection
