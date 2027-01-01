/* Pekerja layanan SmartVillage AI.
   Yang disimpan hanya aset aplikasi dan halaman portal publik dalam daftar di bawah.
   Halaman petugas, formulir surat, pelacakan, survei, dan API selalu lewat jaringan dan tidak pernah disimpan. */
const VERSI = 'sv-__VERSI__', DASAR = '__DASAR__', ASET = '__ASET__';
const LURING = DASAR + '/luring';
const AWAL = [LURING, 'css/app.css', 'vendor/bootstrap.min.css', 'vendor/icons/bootstrap-icons.min.css', 'vendor/bootstrap.bundle.min.js', 'vendor/sweetalert2.min.css', 'vendor/sweetalert2.min.js', 'vendor/jquery.min.js', 'js/app.js', 'ikon.svg'].map(x => x.startsWith('/') ? x : ASET + '/' + x);
const UMUM = /^\/desa\/[a-z0-9-]+(\/(profil|berita|berita\/\d+|agenda|layanan|statistik|transparansi|peta|peta\/data|perpustakaan))?\/?$|^\/(berita|tentang|desa)?\/?$/;
const MAKS = 60;

self.addEventListener('install', e => e.waitUntil(caches.open(VERSI).then(c => c.addAll(AWAL)).then(() => self.skipWaiting())));
self.addEventListener('activate', e => e.waitUntil(caches.keys().then(k => Promise.all(k.filter(x => x.startsWith('sv-') && x !== VERSI).map(x => caches.delete(x)))).then(() => self.clients.claim())));

const simpan = async (req, res) => {
  const c = await caches.open(VERSI);
  await c.put(req, res);
  const k = (await c.keys()).filter(r => !new URL(r.url).pathname.startsWith(ASET));
  if (k.length > MAKS) await c.delete(k[0]);
};

self.addEventListener('fetch', e => {
  const u = new URL(e.request.url);
  if (e.request.method !== 'GET' || u.origin !== location.origin) return;
  if (u.pathname.startsWith(ASET + '/')) {
    // app.js dan app.css memakai parameter versi, jadi salinan lama tidak pernah dipakai untuk versi baru.
    e.respondWith(caches.match(e.request, { ignoreSearch: !u.search }).then(c => c || fetch(e.request).then(r => { if (r.ok) e.waitUntil(simpan(e.request, r.clone())); return r; }).catch(() => caches.match(e.request, { ignoreSearch: true }).then(x => x || Response.error()))));
    return;
  }
  const p = u.pathname.slice(DASAR.length) || '/', boleh = UMUM.test(p) && !u.search;
  if (!boleh && e.request.mode !== 'navigate') return;
  e.respondWith(fetch(e.request).then(r => {
    // X-Portal-Umum hanya dipasang server untuk pengunjung yang tidak masuk.
    if (boleh && r.ok && !r.redirected && r.headers.get('X-Portal-Umum') === '1') e.waitUntil(simpan(e.request, r.clone()));
    return r;
  }).catch(async () => (boleh && await caches.match(e.request)) || (e.request.mode === 'navigate' ? await caches.match(LURING) : null) || Response.error()));
});
