// Mengambil tangkapan layar rilis dari aplikasi yang sedang berjalan dengan data demo rekaan.
// Pemakaian: SV_URL=http://localhost/smart-village SV_AKUN=admin SV_SANDI=... node scripts/pengembang/tangkapan-rilis.mjs [nomor ...]
// SV_BERKAS berisi alamat rincian yang nomornya bergantung pada data, misalnya {"kasus":3,"skenario":1,"sdgs":1,"indeks":4,"telusur":"1-abc"}.
import fs from 'node:fs';
const { chromium } = await import(process.env.PLAYWRIGHT || 'playwright');
const B = process.env.SV_URL, id = { kasus: 1, skenario: 1, sdgs: 1, indeks: 4, duplikat: 1, desa: 1, provinsi: 1, naskah: 1, telusur: '', ...JSON.parse(process.env.SV_BERKAS || '{}') };
const tujuan = 'docs/screenshots', pilih = process.argv.slice(2);
fs.mkdirSync(tujuan, { recursive: true });
// [berkas, alamat, cakupan: tamu | nasional | desa, tinggi]
const H = [
  ['01-login', '/masuk', 'tamu'], ['02-dashboard', '/dasbor', 'nasional', 1500], ['03-about-usu', '/tentang', 'tamu', 1500],
  ['04-master-wilayah', `/wilayah?induk=${id.provinsi}`, 'nasional'], ['05-registrasi-desa', '/registrasi', 'nasional'],
  ['06-form-penduduk', '/modul/kependudukan/penduduk/tambah', 'desa', 1300], ['07-data-keluarga', '/modul/kependudukan/keluarga', 'desa'],
  ['08-data-quality', '/kualitas', 'desa', 1300], ['09-duplicate-detection', `/kualitas/duplikat/${id.duplikat}`, 'desa', 1100], ['10-quality-case', `/modul/kualitas/kasus_data/${id.kasus}`, 'desa', 1000],
  ['11-opensid-integration', '/sistem/opensid', 'desa', 1300], ['12-sdgs-dashboard', '/sdgs', 'desa', 1300], ['13-sdgs-18-goals', `/sdgs/penilaian/${id.sdgs}`, 'desa', 1500],
  ['14-idm-dashboard', '/indeks/idm', 'desa', 1100], ['15-indeks-desa', `/indeks/penilaian/${id.indeks}`, 'desa', 1300],
  ['16-ranking-desa', '/peringkat', 'desa', 1200], ['17-ranking-nasional', '/peringkat', 'nasional', 1200], ['18-ranking-provinsi', '/peringkat?lingkup=provinsi:99', 'nasional', 1200],
  ['19-ai-recommendation', '/perencanaan/rekomendasi', 'desa', 1200], ['20-scenario-simulation', `/perencanaan/simulasi/${id.skenario}`, 'desa', 1300],
  ['21-api-management', '/integrasi', 'nasional', 1200], ['22-api-synchronization', '/integrasi/sinkronisasi', 'nasional', 1000], ['23-gis-map', '/gis/status', 'nasional', 1100],
  ['24-laporan', '/laporan', 'desa', 1100], ['25-user-management', '/sistem/pengguna', 'nasional'], ['26-audit-log', '/sistem/audit', 'nasional'], ['27-settings', '/sistem/pengaturan', 'nasional', 1100],
  ['28-portal-berita', '/berita', 'tamu', 1300], ['29-beranda-desa', '/desa/mekar-sari', 'tamu', 1260],
  ['30-pusat-komando', '/pusat-komando', 'desa', 1300], ['31-surat-desa', '/administrasi/surat', 'desa', 1000], ['32-buku-administrasi', '/administrasi/buku', 'desa', 1000],
  ['33-naskah-hukum', `/modul/hukum/naskah_hukum/${id.naskah}`, 'desa', 1500], ['34-tanya-regulasi', '/hukum/tanya?q=sumur%20bor', 'desa', 1000],
  ['35-keamanan-akun', '/keamanan', 'nasional', 1100], ['36-kartu-model', '/ai/model', 'desa', 1300], ['37-kelola-api', '/sistem/api', 'nasional', 1100],
  ['38-cadangan-uji-pulih', '/sistem/backup', 'nasional', 1000], ['39-insiden', '/modul/peringatan/insiden', 'desa', 900], ['40-literasi', '/modul/literasi/buku_pustaka', 'desa', 900],
  ['41-perpustakaan-publik', '/desa/mekar-sari/perpustakaan', 'tamu', 1000], ['42-partisipasi-warga', '/desa/mekar-sari/partisipasi', 'tamu', 1000],
  ['43-surat-daring', '/desa/mekar-sari/surat', 'tamu', 1000], ['44-telusur-pangan', `/desa/mekar-sari/telusur/${id.telusur}`, 'tamu', 800],
  ['45-formulir-lokasi', '/modul/farming/lahan/tambah', 'desa', 1300],
].filter(([n]) => !pilih.length || pilih.includes(n.slice(0, 2)));
const br = await chromium.launch({ executablePath: process.env.CHROME || undefined, proxy: process.env.PROKSI ? { server: process.env.PROKSI, bypass: 'localhost,127.0.0.1' } : undefined });
await Promise.all(['tamu', 'nasional', 'desa'].map(async (cakupan) => {
  const c = await br.newContext({ viewport: { width: 1366, height: 820 }, deviceScaleFactor: 2, locale: 'id-ID', timezoneId: 'Asia/Jakarta', colorScheme: 'light', ignoreHTTPSErrors: !!process.env.PROKSI });
  const p = await c.newPage();
  p.on('pageerror', (e) => console.log('GALAT JS', p.url(), e.message));
  if (cakupan !== 'tamu') {
    await p.goto(B + '/masuk'); await p.fill('#username', process.env.SV_AKUN || 'admin'); await p.fill('#password', process.env.SV_SANDI);
    await p.click('button.btn-primary'); await p.waitForLoadState();
    if (cakupan === 'desa') { await p.selectOption('select[name=village_id]', String(id.desa)); await p.waitForLoadState(); await p.waitForTimeout(500); }
  }
  for (const [n, u, k, t] of H) {
    if (k !== cakupan) continue;
    await p.setViewportSize({ width: 1366, height: t || 820 });
    const r = await p.goto(B + u, { waitUntil: 'load', timeout: 30000 });
    await p.waitForTimeout(u.startsWith('/gis') ? 4000 : 1000);
    // Kunci verifikasi dua langkah dikaburkan karena gambar diterbitkan di repositori terbuka.
    if (n === '35-keamanan-akun') await p.addStyleTag({ content: 'img[alt*=QR], svg:has(path):where([width="200"]), main code, .qr { filter: blur(9px) }' });
    await p.screenshot({ path: `${tujuan}/${n}.png` });
    console.log(r.ok() ? 'ok' : 'GAGAL', r.status(), n);
  }
  await c.close();
}));
await br.close();
