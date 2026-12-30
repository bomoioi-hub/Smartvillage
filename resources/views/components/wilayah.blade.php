{{-- Pilihan wilayah bertingkat. nama: awalan isian terakhir; nilai: id desa terpilih. --}}
@props(['nilai' => null, 'sampai' => 'desa', 'nama' => 'region_id', 'wajib' => true, 'kelas' => 'col-md-6 col-xl-3'])
@php($w = $nilai ? App\Models\Region::with('parent.parent.parent')->find($nilai) : null)
@php($jalur = [])
@while ($w)@php(array_unshift($jalur, $w->id))@php($w = $w->parent)@endwhile
@php($tk = array_slice(['provinsi' => 'Provinsi', 'kabupaten' => 'Kabupaten atau kota', 'kecamatan' => 'Kecamatan', 'desa' => 'Desa atau kelurahan'], 0, array_search($sampai, ['provinsi', 'kabupaten', 'kecamatan', 'desa']) + 1, true))
@foreach ($tk as $k => $l)
@php($n = $k === $sampai ? $nama : $k.'_id')
<div class="{{ $kelas }}"><label class="form-label {{ $wajib ? 'wajib' : '' }}" for="w-{{ $k }}">{{ $l }}</label>
<select class="form-select @error($n) is-invalid @enderror" id="w-{{ $k }}" name="{{ $n }}" data-wilayah="{{ $loop->index }}" data-sumber="{{ route('wilayah.anak') }}" data-nilai="{{ old($n, $jalur[$loop->index] ?? '') }}" @required($wajib) @disabled(! $loop->first)><option value="">Pilih</option></select>
@error($n)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
@endforeach
