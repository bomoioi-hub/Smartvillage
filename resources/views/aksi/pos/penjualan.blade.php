<a class="btn btn-outline-primary w-100 mb-3" href="{{ route('pos.struk', $m->id) }}" target="_blank" rel="noopener"><i class="bi bi-receipt me-1"></i>Buka struk</a>
@if (in_array($m->status, ['selesai', 'diretur_sebagian'], true))
<form class="panel mb-3" method="post" action="{{ route('pos.kembalikan', $m->id) }}" data-konfirmasi="Stok dan jurnal akan disesuaikan.">@csrf
    <header><h2>Batal atau retur</h2></header><div class="isi vstack gap-3">
    <select class="form-select" name="jenis" aria-label="Jenis">@if ($m->status === 'selesai')<option value="batal">Batalkan seluruh transaksi</option>@endif<option value="retur">Retur sebagian barang</option></select>
    @foreach ($m->daftarPenjualanItem as $i)<div class="d-flex align-items-center gap-2"><label class="flex-grow-1 small" for="rt{{ $i->id }}">{{ $i->nama_produk }} (dibeli @angka($i->jumlah), sudah retur @angka($i->jumlah_retur))</label><input class="form-control form-control-sm" style="width:90px" type="number" step="any" min="0" max="{{ $i->jumlah - $i->jumlah_retur }}" id="rt{{ $i->id }}" name="item[{{ $i->id }}]"></div>@endforeach
    <input class="form-control" name="alasan" placeholder="Alasan" aria-label="Alasan" required minlength="5">
    <p class="small text-redup m-0">Tindakan ini memerlukan persetujuan atasan yang berwenang.</p>
    <input class="form-control" name="otorisasi_nama" placeholder="Nama pengguna atasan" aria-label="Nama pengguna atasan" required autocomplete="off"><input class="form-control" type="password" name="otorisasi_sandi" placeholder="Kata sandi atasan" aria-label="Kata sandi atasan" required autocomplete="new-password">
    <button class="btn btn-outline-danger">Proses</button></div></form>
@endif
