@extends('layouts.app')
@section('judul', 'Pembelian barang')
@section('jejak')<li class="breadcrumb-item">BUMDes</li><li class="breadcrumb-item active" aria-current="page">Pembelian</li>@endsection
@section('isi')
<form class="panel" method="post" action="{{ route('bumdes.beli') }}" id="beli">@csrf<div class="isi row g-3">
<div class="col-md-3"><label class="form-label wajib" for="unit">Unit usaha</label><select class="form-select" id="unit" name="unit_usaha_id" required>@foreach ($unit as $x)<option value="{{ $x->id }}">{{ $x->nama }}</option>@endforeach</select></div>
<div class="col-md-3"><label class="form-label wajib" for="tgl">Tanggal</label><input class="form-control" type="date" id="tgl" name="tanggal" value="{{ now()->toDateString() }}" max="{{ now()->toDateString() }}" required></div>
<div class="col-md-3"><label class="form-label wajib" for="met">Pembayaran</label><select class="form-select" id="met" name="metode"><option value="tunai">Tunai</option><option value="utang">Utang, jatuh tempo 30 hari</option></select></div>
<div class="col-md-3"><label class="form-label" for="mit">Pemasok</label><select class="form-select" id="mit" name="mitra_id"><option value="">Tidak dicatat</option>@foreach ($mitra as $x)<option value="{{ $x->id }}">{{ $x->nama }}</option>@endforeach</select></div>
</div><div class="table-responsive"><table class="table"><thead><tr><th>Barang</th><th style="width:140px">Jumlah</th><th style="width:190px">Harga beli (Rp)</th><th class="angka" style="width:160px">Subtotal</th><th></th></tr></thead><tbody id="baris"></tbody><tfoot><tr><td><button type="button" class="btn btn-sm btn-outline-primary" id="tambah"><i class="bi bi-plus-lg"></i> Tambah barang</button></td><th colspan="2" class="angka">Total</th><th class="angka" id="total">Rp0</th><td></td></tr></tfoot></table></div>
<div class="isi border-top"><button class="btn btn-primary">Simpan pembelian</button></div></form>
<template id="tpl"><tr><td><select class="form-select form-select-sm" data-n="produk_id" aria-label="Barang" required></select></td><td><input class="form-control form-control-sm" type="number" step="any" min="0" data-n="jumlah" aria-label="Jumlah" required></td><td><input class="form-control form-control-sm" type="number" step="any" min="0" data-n="harga" aria-label="Harga" required></td><td class="angka">Rp0</td><td><button type="button" class="btn btn-sm" aria-label="Hapus baris"><i class="bi bi-x-lg"></i></button></td></tr></template>
@push('skrip')<script nonce="{{ app('csp.nonce') }}">
{const P={{ Js::from($produk->map(fn ($p) => ['id' => $p->id, 'u' => $p->unit_usaha_id, 'n' => $p->nama, 'h' => $p->harga_beli])) }},U=document.getElementById('unit'),B=document.getElementById('baris');let k=0;
const hitung=()=>{let t=0;B.querySelectorAll('tr').forEach(r=>{const [,j,h]=r.querySelectorAll('[data-n]'),s=(+j.value||0)*(+h.value||0);r.cells[3].textContent=SV.rupiah(s);t+=s});document.getElementById('total').textContent=SV.rupiah(t)};
const isi=s=>{s.replaceChildren(new Option('Pilih',''));P.filter(p=>p.u==U.value).forEach(p=>s.add(new Option(p.n,p.id)))};
const tambah=()=>{const r=document.getElementById('tpl').content.firstElementChild.cloneNode(true);r.querySelectorAll('[data-n]').forEach(e=>e.name=`item[${k}][${e.dataset.n}]`);k++;const s=r.querySelector('select');isi(s);s.addEventListener('change',()=>{const p=P.find(p=>p.id==s.value);if(p)r.querySelector('[data-n=harga]').value=p.h;hitung()});r.querySelector('button').addEventListener('click',()=>{r.remove();hitung()});B.append(r)};
B.addEventListener('input',hitung);U.addEventListener('change',()=>{B.replaceChildren();tambah();hitung()});document.getElementById('tambah').addEventListener('click',tambah);tambah()}
</script>@endpush
@endsection
