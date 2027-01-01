// Mengambil tangkapan layar aplikasi yang sedang berjalan untuk buku panduan. Data yang terlihat adalah data demo.
// Pemakaian: SV_URL=http://localhost/smart-village SV_SANDI=... node scripts/pengembang/tangkapan-layar.mjs [peran ...]
// SV_AKUN mengganti nama akun superadmin bila bukan admin.
// SV_TANGGAL adalah tanggal yang memiliki produksi MBG, bawaannya hari ini.
import fs from 'node:fs';
const { chromium } = await import(process.env.PLAYWRIGHT || 'playwright');
const B = process.env.SV_URL, sandi = process.env.SV_SANDI, tujuan = 'screenshots';
const daftar = JSON.parse(fs.readFileSync('scripts/pengembang/tangkapan-layar.json'));
const pilih = process.argv.slice(2);
const br = await chromium.launch({ executablePath: process.env.CHROME || undefined, proxy: process.env.PROKSI ? { server: process.env.PROKSI, bypass: 'localhost,127.0.0.1' } : undefined });
async function potret([peran, d]) {
  const c = await br.newContext({ viewport: { width: d.lebar || 1280, height: d.tinggi || 800 }, locale: 'id-ID', timezoneId: 'Asia/Jakarta', ignoreHTTPSErrors: !!process.env.PROKSI, colorScheme: 'light' });
  const p = await c.newPage();
  fs.mkdirSync(`${tujuan}/${peran}`, { recursive: true });
  if (d.akun) {
    await p.goto(B + '/masuk'); await p.fill('#username', d.akun === 'admin' ? process.env.SV_AKUN || 'admin' : d.akun); await p.fill('#password', sandi);
    await p.click('button.btn-primary'); await p.waitForLoadState();
    // Tanpa pemeriksaan ini, kegagalan masuk hanya menghasilkan gambar halaman masuk.
    if (new URL(p.url()).pathname.endsWith('/masuk')) throw new Error(`Akun ${d.akun} gagal masuk.`);
  }
  for (const [nama, alamat, , aksi] of d.halaman) {
    const r = await p.goto(B + alamat.replace('{tanggal}', process.env.SV_TANGGAL || new Date().toLocaleDateString('en-CA')), { waitUntil: 'load', timeout: 30000 });
    if (aksi) for (const [a, s, v] of aksi) { a === 'klik' ? await p.click(s) : a === 'isi' ? await p.fill(s, v) : await p.waitForTimeout(+s); }
    await p.waitForTimeout(alamat.includes('peta') || alamat.includes('gis') ? 3500 : 900);
    await p.screenshot({ path: `${tujuan}/${peran}/${nama}.png` });
    if (!r.ok()) console.log('GAGAL', peran, alamat, r.status());
  }
  await c.close(); console.log(peran, d.halaman.length);
}
const antre = Object.entries(daftar).filter(([k]) => !pilih.length || pilih.includes(k));
await Promise.all([1, 2, 3, 4].map(async () => { while (antre.length) await potret(antre.shift()); }));
await br.close();
