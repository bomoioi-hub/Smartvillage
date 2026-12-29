@extends('layouts.app')
@section('judul', 'Transaksi stok lumbung')
@section('jejak')<li class="breadcrumb-item">Lumbung Pangan</li><li class="breadcrumb-item active" aria-current="page">Transaksi stok</li>@endsection
@php($u = auth()->user())
@php($boleh = $aktif && $u->punyaIzin('food-storage.mutasi_stok.tambah'))
@php($opn = $aktif && $u->punyaIzin('food-storage.mutasi_stok.verifikasi'))
@section('tombol')<a class="btn btn-outline-primary" href="{{ route('resource.index', ['food-storage', 'mutasi_stok']) }}">Kartu stok</a>@endsection
@section('isi')
<div class="row g-3">
<div class="{{ $boleh || $opn ? 'col-xl-7' : 'col-12' }}">
    <div class="panel mb-3"><header><h2>Isi gudang</h2></header><div class="isi vstack gap-3">@forelse ($gudang as $g)@php($p = $g->kapasitas_kg > 0 ? min(100, ($isi[$g->id] ?? 0) / $g->kapasitas_kg * 100) : 0)<div><div class="d-flex justify-content-between"><span>{{ $g->nama }}</span><span class="text-redup">@angka($isi[$g->id] ?? 0) dari @angka($g->kapasitas_kg) kg</span></div><div class="progress mt-1" style="height:8px" role="progressbar" aria-label="Isi {{ $g->nama }}" aria-valuenow="{{ round($p) }}" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width:{{ $p }}%;background:{{ $p > 90 ? 'var(--s8)' : 'var(--sv)' }}"></div></div></div>@empty<x-kosong ikon="building">Belum ada gudang. Tambahkan melalui menu Gudang.</x-kosong>@endforelse</div></div>
    <div class="panel table-responsive"><table class="table"><thead><tr><th>Gudang</th><th>Komoditas</th><th class="angka">Sisa</th><th>Kedaluwarsa terdekat</th><th>Metode</th><th class="angka">Nilai</th></tr></thead><tbody>@forelse ($ringkas as $r)<tr><td>{{ $r->gudang }}</td><td>{{ $r->komoditas }}</td><td class="angka">@angka($r->sisa) {{ $r->satuan }}</td><td>{{ App\Support\Format::tanggal($r->terdekat) }} @if ($r->terdekat && $r->terdekat < now()->addDays(14)->toDateString())<x-lencana nilai="gagal" :teks="$r->terdekat < now()->toDateString() ? 'Lewat' : 'Segera'" />@endif</td><td>{{ $r->metode_keluar }}</td><td class="angka">@rupiah($r->nilai)</td></tr>@empty<tr><td colspan="6"><x-kosong>Belum ada stok.</x-kosong></td></tr>@endforelse</tbody></table></div>
</div>
@if ($boleh || $opn)
<div class="col-xl-5"><div class="panel">
    <header><ul class="nav nav-pills" role="tablist">@foreach (($boleh ? ['terima' => 'Barang masuk', 'keluar' => 'Barang keluar', 'transfer' => 'Transfer'] : []) + ($opn ? ['opname' => 'Opname'] : []) as $k => $l)<li class="nav-item"><button class="nav-link py-1 px-2 {{ old('_aksi', $boleh ? 'terima' : 'opname') === $k ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#t-{{ $k }}" type="button" role="tab">{{ $l }}</button></li>@endforeach</ul></header>
    <div class="tab-content isi">
    @if ($boleh)@foreach (['terima', 'keluar', 'transfer'] as $k)
    <form class="tab-pane row g-3 {{ old('_aksi', 'terima') === $k ? 'active' : '' }}" id="t-{{ $k }}" role="tabpanel" method="post" action="{{ route('lumbung.simpan', $k) }}">@csrf<input type="hidden" name="_aksi" value="{{ $k }}">
        <div class="col-12"><label class="form-label wajib">Gudang{{ $k === 'transfer' ? ' asal' : '' }}<select class="form-select mt-1" name="gudang_id" required>@foreach ($gudang as $g)<option value="{{ $g->id }}" @selected(old('gudang_id') == $g->id)>{{ $g->nama }}</option>@endforeach</select></label></div>
        @if ($k === 'transfer')<div class="col-12"><label class="form-label wajib">Gudang tujuan<select class="form-select mt-1" name="gudang_tujuan_id" required>@foreach ($gudang as $g)<option value="{{ $g->id }}" @selected(old('gudang_tujuan_id') == $g->id)>{{ $g->nama }}</option>@endforeach</select></label></div>@endif
        <div class="col-7"><label class="form-label wajib w-100">Komoditas<select class="form-select mt-1" name="komoditas_id" required>@foreach ($komoditas as $x)<option value="{{ $x->id }}" @selected(old('komoditas_id') == $x->id)>{{ $x->nama }}</option>@endforeach</select></label></div>
        <div class="col-5"><label class="form-label wajib w-100">Jumlah (kg)<input class="form-control mt-1" type="number" step="any" min="0" name="jumlah" value="{{ old('jumlah') }}" required></label></div>
        <div class="col-6"><label class="form-label wajib w-100">Tanggal<input class="form-control mt-1" type="date" name="tanggal" max="{{ now()->toDateString() }}" value="{{ old('tanggal', now()->toDateString()) }}" required></label></div>
        @if ($k !== 'transfer')<div class="col-6"><label class="form-label w-100 {{ $k === 'terima' ? 'wajib' : '' }}">Harga per kg (Rp)<input class="form-control mt-1" type="number" step="any" min="0" name="harga" value="{{ old('harga') }}" @required($k === 'terima')></label></div>
        <div class="col-12"><label class="form-label w-100">{{ $k === 'terima' ? 'Pemasok' : 'Penerima' }}<select class="form-select mt-1" name="mitra_id"><option value="">Tidak dicatat</option>@foreach ($mitra as $x)<option value="{{ $x->id }}">{{ $x->nama }} ({{ App\Modules\Field::optionLabel($x->jenis) }})</option>@endforeach</select></label></div>@endif
        @if ($k === 'terima')<div class="col-4"><label class="form-label wajib w-100">Mutu<select class="form-select mt-1" name="mutu"><option>A</option><option selected>B</option><option>C</option></select></label></div><div class="col-8"><label class="form-label w-100">Kedaluwarsa<input class="form-control mt-1" type="date" name="kedaluwarsa"><span class="form-text">Kosongkan untuk memakai umur simpan komoditas.</span></label></div>
        <div class="col-12"><label class="form-label w-100">Asal panen<select class="form-select mt-1" name="panen_id"><option value="">Bukan dari panen tercatat</option>@foreach ($panen as $x)<option value="{{ $x->id }}">{{ App\Support\Format::tanggal($x->tanggal) }}, {{ $x->tanam?->komoditas?->nama }}, @angka($x->jumlah_kg) kg</option>@endforeach</select></label></div>@endif
        <div class="col-12"><label class="form-label w-100">Keterangan<input class="form-control mt-1" name="keterangan" maxlength="190" value="{{ old('keterangan') }}"></label></div>
        <div class="col-12">@if ($k !== 'terima')<p class="small text-redup">Batch dipilih otomatis menurut metode FIFO atau FEFO komoditas. Batch kedaluwarsa tidak ikut keluar.</p>@endif<button class="btn btn-primary">Simpan</button></div>
    </form>@endforeach @endif
    @if ($opn)<form class="tab-pane row g-3 {{ old('_aksi', $boleh ? '' : 'opname') === 'opname' ? 'active' : '' }}" id="t-opname" role="tabpanel" method="post" action="{{ route('lumbung.simpan', 'opname') }}" data-konfirmasi="Stok sistem akan disamakan dengan hitungan fisik.">@csrf<input type="hidden" name="_aksi" value="opname">
        <div class="col-12"><label class="form-label wajib w-100">Batch<select class="form-select mt-1" name="batch_id" required>@foreach ($batch as $b)<option value="{{ $b->id }}">{{ $b->nomor_batch }}, {{ $b->komoditas->nama }}, {{ $b->gudang->nama }} (@angka($b->sisa) kg)</option>@endforeach</select></label></div>
        <div class="col-6"><label class="form-label wajib w-100">Hitungan fisik (kg)<input class="form-control mt-1" type="number" step="any" min="0" name="fisik" required></label></div><div class="col-6"><label class="form-label wajib w-100">Tanggal<input class="form-control mt-1" type="date" name="tanggal" value="{{ now()->toDateString() }}" max="{{ now()->toDateString() }}" required></label></div>
        <div class="col-12"><label class="form-label wajib w-100">Penjelasan selisih<input class="form-control mt-1" name="keterangan" required></label></div><div class="col-12"><button class="btn btn-primary">Simpan opname</button></div></form>@endif
    </div></div></div>
@endif
</div>
@if (! $aktif)<div class="alert alert-info mt-3">Pilih satu desa pada bilah atas untuk mencatat transaksi.</div>@endif
@endsection
