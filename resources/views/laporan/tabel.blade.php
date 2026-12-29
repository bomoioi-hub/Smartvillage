<div class="table-responsive"><table class="table data"><thead><tr><th>No</th>@if ($lintas)<th>Desa</th>@endif @foreach ($kolom as $f)<th @class(['angka' => $f->is('int', 'dec', 'dec4', 'qty', 'money')])>{{ $f->label }}</th>@endforeach</tr></thead><tbody>
@forelse ($data as $m)<tr><td>{{ $loop->iteration }}</td>@if ($lintas)<td>{{ $m->village?->name }}</td>@endif @foreach ($kolom as $f)<td @class(['angka' => $f->is('int', 'dec', 'dec4', 'qty', 'money')])>{{ $sel($m, $f) }}</td>@endforeach</tr>
@empty<tr><td colspan="{{ count($kolom) + 2 }}" style="text-align:center;padding:20px">Tidak ada data pada periode ini.</td></tr>@endforelse
</tbody></table></div>
