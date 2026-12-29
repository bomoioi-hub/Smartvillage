@php($S = Modules\Bumdes\Services\PersediaanService::ALUR[$m->status])
@if ($r->can('verifikasi') && $S)
<form class="panel mb-3" method="post" action="{{ route('bumdes.pesanan.status', $m->id) }}">@csrf<header><h2>Proses pesanan</h2></header><div class="isi vstack gap-3">
    <select class="form-select" name="status" aria-label="Status berikutnya">@foreach ($S as $s)<option value="{{ $s }}">{{ App\Modules\Field::optionLabel($s) }}</option>@endforeach</select>
    <div class="form-check"><input class="form-check-input" type="checkbox" id="a-lunas" name="lunas" value="1"><label class="form-check-label" for="a-lunas">Pembayaran sudah diterima</label></div>
    <p class="small text-redup m-0">Pesanan yang dibatalkan mengembalikan stok. Pesanan selesai membuat jurnal penjualan.</p>
    <button class="btn btn-primary">Simpan status</button></div></form>
@endif
