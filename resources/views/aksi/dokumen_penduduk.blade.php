<div class="panel"><header><h2>Penyimpanan berkas</h2></header><div class="isi">
@if (! $m->berkas)<p class="mb-0">Tidak ada berkas yang tersimpan.</p>
@elseif (! $m->simpan_sampai?->isPast())<p class="mb-0">{{ $m->simpan_sampai ? 'Berkas disimpan sampai '.App\Support\Format::tanggal($m->simpan_sampai).'.' : 'Batas penyimpanan belum diisi.' }}</p>
@else<p>Batas penyimpanan berakhir pada {{ App\Support\Format::tanggal($m->simpan_sampai) }}.</p>
@if (auth()->user()->punyaIzin('kependudukan.dokumen_penduduk.hapus'))<form method="post" action="{{ route('kependudukan.musnah', $m->id) }}" data-konfirmasi="Berkas akan dihapus permanen. Catatan dokumennya tetap ada." data-ya="Musnahkan">@csrf<button class="btn btn-outline-danger">Musnahkan berkas</button></form>@endif
@endif</div></div>
