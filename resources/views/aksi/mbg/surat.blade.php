<a class="btn btn-outline-primary w-100 mb-3" href="{{ route('mbg.cetak', $m->id) }}" target="_blank" rel="noopener"><i class="bi bi-printer me-1"></i>Cetak surat jalan</a>
@if ($m->status === 'disiapkan' && $r->can('edit'))
<form method="post" action="{{ route('mbg.berangkat', $m->id) }}" class="mb-3" data-konfirmasi="Jam berangkat akan dicatat sekarang.">@csrf<button class="btn btn-primary w-100"><i class="bi bi-truck me-1"></i>Catat keberangkatan</button></form>
@endif
@if ($m->status === 'dikirim' && $r->can('verifikasi'))
<form class="panel mb-3" method="post" enctype="multipart/form-data" action="{{ route('mbg.terima', $m->id) }}">@csrf
    <header><h2>Bukti penerimaan</h2></header><div class="isi vstack gap-3">
    <div><label class="form-label" for="t1">Keputusan</label><select class="form-select" id="t1" name="status"><option value="diterima">Diterima</option><option value="ditolak">Ditolak</option></select></div>
    <div><label class="form-label wajib" for="t2">Nama penerima</label><input class="form-control" id="t2" name="nama_penerima" value="{{ old('nama_penerima', auth()->user()->name) }}" required></div>
    <div class="row g-2"><div class="col"><label class="form-label wajib" for="t3">Porsi diterima</label><input class="form-control" type="number" id="t3" name="porsi_diterima" min="0" max="{{ $m->jumlah_porsi }}" value="{{ old('porsi_diterima', $m->jumlah_porsi) }}" required></div><div class="col"><label class="form-label" for="t4">Suhu (°C)</label><input class="form-control" type="number" step="any" id="t4" name="suhu_terima" value="{{ old('suhu_terima') }}"></div></div>
    <div><label class="form-label" for="t5">Foto penerimaan</label><input class="form-control" type="file" id="t5" name="foto_terima" accept="image/*" capture="environment"></div>
    <div><div class="d-flex justify-content-between"><span class="form-label">Tanda tangan</span><button type="button" class="btn btn-sm" id="hapus-paraf">Ulangi</button></div><canvas class="paraf" data-ke="paraf" data-hapus="#hapus-paraf" aria-label="Bidang tanda tangan"></canvas><input type="hidden" id="paraf" name="paraf"></div>
    <div><label class="form-label" for="t6">Catatan</label><input class="form-control" id="t6" name="catatan" value="{{ old('catatan') }}"><div class="form-text">Wajib diisi bila kiriman ditolak.</div></div>
    <button class="btn btn-primary">Simpan bukti</button></div></form>
@endif
