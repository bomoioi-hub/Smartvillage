@if (session('token_perangkat'))
<div class="panel mb-3"><header><h2>Token perangkat</h2></header><div class="isi"><p>Salin sekarang. Token ini tidak akan ditampilkan lagi.</p><code class="d-block mb-3 text-break">{{ session('token_perangkat') }}</code><button class="btn btn-sm btn-outline-primary" data-salin="{{ session('token_perangkat') }}"><i class="bi bi-clipboard me-1"></i>Salin</button></div></div>
@endif
<a class="btn btn-outline-primary w-100 mb-3" href="{{ route('iot.pantau', ['perangkat' => $m->id]) }}"><i class="bi bi-activity me-1"></i>Lihat pemantauan</a>
@if ($r->can('setujui'))<form method="post" action="{{ route('iot.token', $m->id) }}" class="mb-3" data-konfirmasi="Token lama langsung tidak berlaku, dan perangkat harus diisi token baru.">@csrf<button class="btn btn-outline-secondary w-100"><i class="bi bi-key me-1"></i>{{ $m->token_hash ? 'Ganti token' : 'Terbitkan token' }}</button></form>@endif
