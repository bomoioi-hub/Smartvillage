// Menjalankan wizard pemasangan dari langkah 1 sampai 10 pada salinan aplikasi yang BELUM terpasang, sambil mengambil tangkapan layar.
// Sekaligus menjadi uji pemasangan bersih lewat peramban. Jangan diarahkan ke pemasangan yang dipakai.
// Pemakaian: SV_URL=http://127.0.0.1:8400 SV_DB=nama_awal SV_DB_ADMIN=root SV_DB_ADMIN_SANDI=... SV_DB_PORTA=3306 node scripts/pengembang/tangkapan-wizard.mjs
import { randomBytes } from 'node:crypto';
import fs from 'node:fs';
const { chromium } = await import(process.env.PLAYWRIGHT || 'playwright');
const B = process.env.SV_URL, db = process.env.SV_DB || 'sv_wizard', acak = () => `A1${randomBytes(9).toString('hex')}`;
const berkas = ['', '01-persyaratan', '02-basis-data', '03-aplikasi', '04-identitas-desa', '05-opensid', '06-superadmin', '07-modul', '08-data-demo', '09-pengujian', '10-selesai'];
const sandi = process.env.SV_SANDI || acak(), dbSandi = acak();
const isi = {
  2: { '#database': 'smart_village_master', '#operations': 'smart_village_operations', '#username': 'smart_village', '#password': dbSandi, '#admin': 'root', '#admin_sandi': 'contoh' },
  4: { '#provinsi': 'Sumatera Utara', '#kabupaten': 'Kabupaten Contoh', '#kecamatan': 'Kecamatan Contoh', '#desa': 'Contoh Rekaan', '#kode': '99.01.01.2001', '#alamat': 'Jalan Balai Desa No. 1' },
  6: { '#name': 'Administrator Contoh', '#username': 'admin', '#password': sandi, '#password_confirmation': sandi },
};
const nyata = { '#port': process.env.SV_DB_PORTA || '3306', '#database': `${db}_master`, '#operations': `${db}_operations`, '#username': db, '#admin': process.env.SV_DB_ADMIN || 'root', '#admin_sandi': process.env.SV_DB_ADMIN_SANDI || '' };
const br = await chromium.launch({ executablePath: process.env.CHROME || undefined });
const p = await (await br.newContext({ viewport: { width: 1280, height: 800 }, locale: 'id-ID', colorScheme: 'light' })).newPage();
fs.mkdirSync('screenshots/wizard', { recursive: true });
await p.goto(`${B}/install`);
for (let n = 1; n <= 10; n++) {
  await p.evaluate(() => document.querySelectorAll('details').forEach((d) => { d.open = true; }));
  for (const [k, v] of Object.entries(isi[n] || {})) await p.fill(k, v);
  await p.waitForTimeout(300);
  await p.screenshot({ path: `screenshots/wizard/${berkas[n]}.png`, fullPage: true });
  // Gambar langkah 2 memakai nama bawaan; pemasangan uji memakai nama basis data sendiri.
  if (n === 2) for (const [k, v] of Object.entries(nyata)) await p.fill(k, v);
  const t = Date.now();
  await p.click('main button[type=submit], form button.btn-primary', { timeout: 10000 });
  await p.waitForURL((u) => (n < 10 ? u.pathname.endsWith(`/install/${n + 1}`) : u.pathname.endsWith('/masuk')), { timeout: 90000 }).catch(async () => { throw new Error(`Langkah ${n} tidak berlanjut: ${(await p.innerText('body')).slice(0, 600)}`); });
  console.log(`langkah ${n} selesai, ${((Date.now() - t) / 1000).toFixed(1)} dtk`);
}
await p.fill('#username', 'admin'); await p.fill('#password', sandi); await p.click('button.btn-primary'); await p.waitForURL('**/dasbor');
console.log('masuk berhasil; /install sekarang:', (await p.goto(`${B}/install`)).status(), new URL(p.url()).pathname);
await br.close();
