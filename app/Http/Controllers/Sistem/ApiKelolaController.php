<?php

namespace App\Http\Controllers\Sistem;

use App\Http\Controllers\Controller;
use App\Models\Webhook;
use App\Models\WebhookKiriman;
use App\Modules\ModuleManager;
use App\Services\AuditService;
use App\Services\OpenApi;
use App\Services\WebhookService;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\Integrasi\Services\HttpAman;

/** Token milik sendiri, webhook desa, catatan pemakaian, dan dokumentasi API. */
class ApiKelolaController extends Controller
{
    public function __construct(private AuditService $audit, private Tenancy $t, private ModuleManager $mm) {}

    public function index(Request $r)
    {
        $this->izin('sistem.api.lihat');
        $u = $r->user();
        $peristiwa = [];
        foreach ($this->mm->resources() as $x) {
            if ($x->tenant() && ! $x->hidden() && ! $x->light() && $x->can('lihat') && $this->mm->enabled($x->module)) {
                $peristiwa[$this->mm->all()[$x->module]['nama']][$x->id] = $x->label();
            }
        }
        $log = DB::table('log_api')->when(! $u->isSuperadmin(), fn ($q) => $q->where('user_id', $u->id));

        return view('sistem.api', ['token' => $u->tokens()->latest('id')->get(), 'webhook' => Webhook::whereIn('village_id', $this->t->ids())->withCount(['kiriman as menunggu' => fn ($q) => $q->where('status', 'menunggu'), 'kiriman as gagal' => fn ($q) => $q->where('status', 'gagal')])->latest('id')->get(), 'kiriman' => WebhookKiriman::with('webhook:id,nama')->whereHas('webhook', fn ($q) => $q->whereIn('village_id', $this->t->ids()))->latest('id')->limit(20)->get(),
            'peristiwa' => $peristiwa, 'log' => (clone $log)->latest('id')->limit(30)->get(), 'ringkas' => (clone $log)->where('created_at', '>=', now()->subDay())->selectRaw('count(*) n, sum(status >= 500) galat, sum(status between 400 and 499) tolak, avg(durasi_ms) rata, max(durasi_ms) maks')->first(), 'desa' => $this->t->active()]);
    }

    public function token(Request $r)
    {
        $this->izin('sistem.api.lihat');
        $d = $r->validate(['nama' => 'required|string|max:60', 'hari' => 'required|integer|in:7,30,90', 'password' => 'required|current_password']);
        $t = $r->user()->createToken($d['nama'], ['*'], now()->addDays((int) $d['hari']));
        $this->audit->catat('token_dibuat', 'api', $t->accessToken->id, ['nama' => $d['nama'], 'hari' => (int) $d['hari']]);

        return back()->with('token_baru', $t->plainTextToken);
    }

    /** Putar: token lama dicabut dan diganti dengan nama serta sisa masa berlaku yang sama. */
    public function putar(Request $r, int $id)
    {
        $this->izin('sistem.api.lihat');
        $l = $r->user()->tokens()->findOrFail($id);
        abort_if($l->expires_at?->isPast(), 422, 'Token ini sudah kedaluwarsa. Buat token baru.');
        $b = $r->user()->createToken($l->name, $l->abilities, $l->expires_at ?? now()->addDays(30));
        $l->delete();
        $this->audit->catat('token_diputar', 'api', $b->accessToken->id, ['nama' => $l->name]);

        return back()->with('token_baru', $b->plainTextToken);
    }

    public function cabut(Request $r, int $id)
    {
        $this->izin('sistem.api.lihat');
        $r->user()->tokens()->findOrFail($id)->delete();
        $this->audit->catat('token_dicabut', 'api', $id);

        return back()->with('sukses', 'Token dicabut.');
    }

    public function webhook(Request $r, WebhookService $s)
    {
        $this->izin('sistem.api.edit');
        $desa = $this->t->activeId() ?? throw ValidationException::withMessages(['url' => 'Pilih satu desa lebih dahulu.']);
        $d = $r->validate(['nama' => 'required|string|max:120', 'url' => 'required|string|max:500', 'peristiwa' => 'required|array|min:1|max:40', 'peristiwa.*' => 'string']);
        try {
            HttpAman::periksaUrl($d['url']);
        } catch (\RuntimeException $e) {
            throw ValidationException::withMessages(['url' => $e->getMessage()]);
        }
        foreach ($d['peristiwa'] as $p) {
            // Pemasang tidak boleh berlangganan data yang tidak boleh dilihatnya sendiri.
            if (! preg_match('/^([a-z-]+\.[a-z_]+)\.\*$/', $p, $m) || ! $r->user()->punyaIzin("$m[1].lihat")) {
                throw ValidationException::withMessages(['peristiwa' => 'Peristiwa tidak dikenal atau tidak diizinkan.']);
            }
        }
        $w = Webhook::create($d + ['village_id' => $desa, 'rahasia' => $k = Str::random(48), 'created_by' => $r->user()->id]);
        $s->lupakan();
        $this->audit->catat('webhook_dibuat', 'webhook', $w->id, ['host' => parse_url($d['url'], PHP_URL_HOST)], $desa);

        return back()->with('rahasia_baru', $k);
    }

    public function webhookUbah(Request $r, int $id, WebhookService $s)
    {
        $this->izin('sistem.api.edit');
        $w = Webhook::whereIn('village_id', $this->t->ids())->findOrFail($id);
        $a = $r->validate(['aksi' => 'required|in:aktif,nonaktif,hapus,uji'])['aksi'];
        if ($a === 'uji') {
            $k = WebhookKiriman::create(['webhook_id' => $w->id, 'kunci' => (string) Str::uuid(), 'peristiwa' => 'uji', 'isi' => ['village_id' => $w->village_id], 'coba_pada' => now()]);
            $s->kirim($k);
            $k->refresh();

            return back()->with($k->status === 'terkirim' ? 'sukses' : 'peringatan', $k->status === 'terkirim' ? 'Penerima menjawab dengan benar.' : 'Uji gagal: '.$k->pesan);
        }
        $a === 'hapus' ? $w->delete() : $w->update(['aktif' => $a === 'aktif', 'gagal_beruntun' => 0]);
        $s->lupakan();
        $this->audit->catat("webhook_$a", 'webhook', $id, null, $w->village_id);

        return back()->with('sukses', 'Webhook diperbarui.');
    }

    public function dokumentasi()
    {
        $this->izin('sistem.api.lihat');

        return view('sistem.api-dokumentasi');
    }

    public function openapi(OpenApi $o) { return response()->json($o->susun(), 200, [], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); }

    public function kesehatan()
    {
        $b = [];
        foreach (['mysql' => 'basis_data_induk', 'operations' => 'basis_data_operasional'] as $c => $n) {
            try {
                DB::connection($c)->select('select 1');
                $b[$n] = true;
            } catch (\Throwable) {
                $b[$n] = false;
            }
        }
        $b['penyimpanan'] = is_writable(storage_path('app'));
        $ok = ! in_array(false, $b, true);

        return response()->json(['status' => $ok ? 'sehat' : 'terganggu', 'bagian' => $b, 'waktu' => now()->toIso8601String()], $ok ? 200 : 503)->header('Cache-Control', 'no-store');
    }
}
