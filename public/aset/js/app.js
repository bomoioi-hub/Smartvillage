(() => {
  'use strict';
  const $$ = (s, e = document) => [...e.querySelectorAll(s)];
  const css = n => getComputedStyle(document.documentElement).getPropertyValue(n).trim();
  const csrf = document.querySelector('meta[name=csrf-token]')?.content;
  const gelap = () => document.documentElement.dataset.bsTheme === 'dark';
  window.SV = {
    csrf,
    rupiah: n => (n < 0 ? '-' : '') + 'Rp' + Math.abs(Math.round(n)).toLocaleString('id-ID'),
    angka: n => Number(n).toLocaleString('id-ID', { maximumFractionDigits: 2 }),
    pesan: (ikon, judul) => Swal.fire({ toast: true, position: 'top-end', icon: ikon, title: judul, showConfirmButton: false, timer: ikon === 'success' ? 4500 : 8000, timerProgressBar: true, theme: gelap() ? 'dark' : 'light' }),
    async kirim(url, data) {
      const r = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf }, body: JSON.stringify(data) });
      const j = await r.json().catch(() => ({}));
      if (!r.ok) throw new Error(j.errors ? Object.values(j.errors).flat()[0] : (j.message || 'Permintaan gagal (' + r.status + ').'));
      return j;
    },
    async ambil(url) {
      const r = await fetch(url, { headers: { Accept: 'application/json' } });
      if (!r.ok) throw new Error((await r.json().catch(() => ({}))).message || 'Data gagal dimuat.');
      return r.json();
    }
  };

  // Tema
  $$('[data-tema]').forEach(b => b.addEventListener('click', () => {
    const t = gelap() ? 'light' : 'dark';
    document.documentElement.dataset.bsTheme = t;
    localStorage.setItem('tema', t);
    document.dispatchEvent(new Event('tema'));
  }));
  // Menu samping pada layar kecil
  const sisi = document.querySelector('.sisi');
  $$('[data-menu]').forEach(b => b.addEventListener('click', () => sisi.classList.toggle('buka')));
  document.addEventListener('keydown', e => e.key === 'Escape' && sisi?.classList.remove('buka'));
  sisi?.querySelector('.aktif')?.scrollIntoView({ block: 'center' });

  // Pesan kilat
  const kilat = document.getElementById('kilat');
  if (kilat) SV.pesan(kilat.dataset.jenis, kilat.textContent);

  // Draf formulir di perangkat ini. Isian bertanda data-rahasia, sandi, dan berkas tidak pernah disimpan. Berlaku 7 hari.
  const DRAF = 'draf:', drafBaca = k => { try { const d = JSON.parse(localStorage.getItem(k)); return d && Date.now() - d.t < 6048e5 ? d.v : null; } catch { return null; } };
  $$('form[data-hapus-draf]').forEach(f => f.addEventListener('submit', () => Object.keys(localStorage).filter(k => k.startsWith(DRAF)).forEach(k => localStorage.removeItem(k))));
  const galat = !!document.querySelector('.alert-danger,.is-invalid') || kilat?.dataset.jenis === 'error', terkirim = sessionStorage.getItem('draf-terkirim');
  if (terkirim) {
    sessionStorage.removeItem('draf-terkirim');
    // Formulir yang tampil kembali dengan kesalahan berarti isiannya belum diterima server.
    if (!galat) localStorage.removeItem(terkirim);
  }
  $$('form[data-draf]').forEach(f => {
    const k = DRAF + location.pathname + ':' + f.dataset.draf;
    const isi = () => $$('input,select,textarea', f).filter(e => e.name && !('rahasia' in e.dataset) && !['hidden', 'password', 'file', 'submit'].includes(e.type) && !e.classList.contains('isian-jebakan'));
    const lama = drafBaca(k);
    if (lama && !galat) {
      const b = document.createElement('div'), t = document.createElement('span'), pakai = document.createElement('button'), buang = document.createElement('button');
      b.className = 'alert alert-info d-flex flex-wrap align-items-center gap-2'; t.className = 'flex-grow-1'; t.textContent = 'Ada isian yang belum terkirim pada perangkat ini.';
      pakai.type = buang.type = 'button'; pakai.className = 'btn btn-sm btn-primary'; buang.className = 'btn btn-sm btn-outline-secondary'; pakai.textContent = 'Lanjutkan'; buang.textContent = 'Buang';
      pakai.addEventListener('click', () => { isi().forEach((e, i) => { const v = lama[e.name + '#' + i]; if (v == null) return; if (['checkbox', 'radio'].includes(e.type)) e.checked = v; else e.value = v; }); b.remove(); });
      buang.addEventListener('click', () => { localStorage.removeItem(k); b.remove(); });
      b.append(t, pakai, buang); f.before(b);
    }
    let w;
    f.addEventListener('input', () => { clearTimeout(w); w = setTimeout(() => { try { localStorage.setItem(k, JSON.stringify({ t: Date.now(), v: Object.fromEntries(isi().map((e, i) => [e.name + '#' + i, ['checkbox', 'radio'].includes(e.type) ? e.checked : e.value])) })); } catch { /* penyimpanan penuh atau diblokir */ } }, 600); });
    f.addEventListener('submit', e => {
      if (!navigator.onLine) { e.preventDefault(); e.stopImmediatePropagation(); SV.pesan('warning', 'Tidak ada jaringan. Isian tersimpan sebagai draf, kecuali data rahasia. Kirim lagi setelah tersambung.'); return; }
      clearTimeout(w);
      sessionStorage.setItem('draf-terkirim', k);
    }, true);
  });
  if ('serviceWorker' in navigator && isSecureContext && document.body.dataset.sw) navigator.serviceWorker.register(document.body.dataset.sw).catch(() => {});

  // Konfirmasi dan pencegahan kirim ganda
  document.addEventListener('submit', async e => {
    const f = e.target;
    if (f.dataset.konfirmasi && !f.dataset.lolos) {
      e.preventDefault();
      const r = await Swal.fire({ icon: 'warning', title: 'Lanjutkan?', text: f.dataset.konfirmasi, showCancelButton: true, confirmButtonText: f.dataset.ya || 'Ya, lanjutkan', cancelButtonText: 'Batal', reverseButtons: true, theme: gelap() ? 'dark' : 'light' });
      if (r.isConfirmed) { f.dataset.lolos = '1'; f.requestSubmit(); }
      return;
    }
    if (e.defaultPrevented) return;
    if (f.method === 'post') $$('button[type=submit],button:not([type])', f).forEach(b => setTimeout(() => { b.disabled = true; b.insertAdjacentHTML('afterbegin', '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>'); }));
    muat();
  });
  const bar = document.createElement('div');
  bar.className = 'muat';
  document.body.append(bar);
  const muat = () => bar.classList.add('jalan-m');
  addEventListener('beforeunload', muat);
  addEventListener('pageshow', e => { if (e.persisted) location.reload(); });
  $$('select[data-kirim],input[data-kirim]').forEach(s => s.addEventListener('change', () => s.form.requestSubmit()));
  $$('[data-cetak]').forEach(b => b.addEventListener('click', () => print()));
  $$('[data-salin]').forEach(b => b.addEventListener('click', async () => { await navigator.clipboard.writeText(b.dataset.salin); SV.pesan('success', 'Tersalin.'); }));
  $$('[data-centang]').forEach(b => b.addEventListener('change', () => $$(b.dataset.centang).forEach(c => { c.checked = b.checked; })));

  // Pilihan wilayah bertingkat
  $$('select[data-wilayah="0"]').forEach(async awal => {
    const s = $$('select[data-wilayah]', awal.form || document), isi = async (i, induk) => {
      const e = s[i];
      if (!e) return;
      s.slice(i).forEach(x => { x.replaceChildren(new Option('Pilih', '')); x.disabled = true; });
      if (i && !induk) return;
      e.firstChild.text = 'Memuat';
      try {
        const d = await SV.ambil(e.dataset.sumber + (induk ? '?induk=' + induk : ''));
        e.firstChild.text = d.length ? 'Pilih' : 'Belum ada data';
        d.forEach(x => { const o = new Option(x.nama, x.id); o.dataset.kode = x.kode; o.dataset.bps = x.bps || ''; e.add(o); });
        e.disabled = false;
        if (e.dataset.nilai && [...e.options].some(o => o.value === e.dataset.nilai)) { e.value = e.dataset.nilai; e.dataset.nilai = ''; ganti(i); }
      } catch (x) { SV.pesan('error', x.message); }
    }, ganti = i => {
      const o = s[i].selectedOptions[0], k = document.querySelector('[data-kode-wilayah]');
      if (k) k.value = i === s.length - 1 ? (o?.dataset.kode || '') : '';
      const b = document.querySelector('[data-kode-bps]');
      if (b && i === s.length - 1 && !b.value) b.value = o?.dataset.bps || '';
      isi(i + 1, s[i].value);
    };
    s.forEach((e, i) => e.addEventListener('change', () => ganti(i)));
    isi(0);
  });

  // Formulir bertahap: semua bagian tetap berada dalam satu formulir, hanya tampilannya yang bergantian
  $$('form[data-langkah]').forEach(f => {
    const t = $$('.langkah [role=tab]', f), b = $$('[role=tabpanel]', f), mundur = f.querySelector('[data-mundur]'), maju = f.querySelector('[data-maju]');
    let kini = 0;
    const buka = i => {
      kini = i;
      t.forEach((x, n) => { x.setAttribute('aria-selected', n === i); x.tabIndex = n === i ? 0 : -1; });
      b.forEach((x, n) => { x.hidden = n !== i; });
      mundur.disabled = i === 0; maju.disabled = i === t.length - 1;
    };
    const sah = i => { const x = $$('input,select,textarea', b[i]).find(e => !e.checkValidity()); if (x) { buka(i); x.reportValidity(); } return !x; };
    t.forEach((x, i) => { x.addEventListener('click', () => buka(i)); x.addEventListener('keydown', e => { const n = { ArrowRight: i + 1, ArrowLeft: i - 1 }[e.key]; if (t[n]) { buka(n); t[n].focus(); } }); });
    mundur.addEventListener('click', () => buka(kini - 1));
    maju.addEventListener('click', () => sah(kini) && buka(kini + 1));
    f.addEventListener('submit', e => { if (!b.every((_, i) => sah(i))) e.preventDefault(); }, true);
    buka(Math.max(0, t.findIndex(x => x.classList.contains('salah'))));
  });

  // Grafik. Satu seri memakai satu warna; seri banyak memakai urutan tetap yang lolos uji buta warna.
  const grafik = new Map();
  const satuan = (s, v) => v == null ? '-' : s === 'Rp' ? SV.rupiah(v) : SV.angka(v) + (s ? ' ' + s : '');
  const ringkas = v => Math.abs(v) >= 1e9 ? SV.angka(v / 1e9) + ' M' : Math.abs(v) >= 1e6 ? SV.angka(v / 1e6) + ' jt' : Math.abs(v) >= 1e4 ? SV.angka(v / 1e3) + ' rb' : SV.angka(v);
  // Warna aksen instansi sebagai heksadesimal, supaya dapat diberi transparansi di kanvas.
  const aksen = () => { const k = document.createElement('canvas').getContext('2d', { willReadFrequently: true }), s = document.createElement('i'); s.style.color = 'var(--teks-aksen)'; document.body.append(s); k.fillStyle = getComputedStyle(s).color; s.remove(); k.fillRect(0, 0, 1, 1); return '#' + [...k.getImageData(0, 0, 1, 1).data].slice(0, 3).map(v => v.toString(16).padStart(2, '0')).join(''); };
  SV.grafik = (el, d) => {
    grafik.get(el)?.destroy();
    const w = i => css('--s' + (i % 8 + 1)), garis = css('--garis'), redup = css('--redup'), kartu = css('--kartu');
    const utama = aksen();
    const donat = d.tipe === 'doughnut';
    const seri = d.seri || [{ nama: d.judul || '', nilai: d.nilai }];
    const radar = d.tipe === 'radar';
    if (d.tipe === 'gauge') {
      const v = Math.max(0, Math.min(100, +d.nilai[0] || 0));
      grafik.set(el, new Chart(el, { type: 'doughnut', data: { labels: [d.judul || 'Nilai', 'Sisa'], datasets: [{ data: [v, 100 - v], backgroundColor: [utama, garis], borderWidth: 0 }] },
        options: { maintainAspectRatio: false, rotation: -90, circumference: 180, cutout: '74%', animation: { duration: 250 }, plugins: { legend: { display: false }, tooltip: { enabled: false } } },
        plugins: [{ id: 'angka', afterDraw: c => { const { ctx, chartArea: a } = c; ctx.save(); ctx.textAlign = 'center'; ctx.fillStyle = css('--bs-body-color') || redup; ctx.font = '600 28px ' + getComputedStyle(document.body).fontFamily; ctx.fillText(SV.angka(d.nilai[0]), (a.left + a.right) / 2, a.top + (a.bottom - a.top) * .8); ctx.restore(); } }] }));
      el._d = d;
      return;
    }
    const datar = d.label.length > 0 && !donat && d.tipe === 'bar' && !d.tegak && Math.max(...d.label.map(l => String(l).length)) > 14;
    const set = seri.map((s, i) => {
      const c = s.warna ? css(s.warna) : seri.length === 1 ? utama : w(i);
      if (donat) return { data: s.nilai, backgroundColor: s.nilai.map((_, k) => w(k)), borderColor: kartu, borderWidth: 2 };
      if (d.tipe === 'bar' && !s.garis) return { label: s.nama, data: s.nilai, backgroundColor: d.sorot == null ? c : s.nilai.map((_, k) => k === d.sorot ? c : redup + '70'), borderRadius: 4, maxBarThickness: 34 };
      if (radar) return { label: s.nama, data: s.nilai, borderColor: c, backgroundColor: c + '22', borderWidth: 2, pointRadius: 3, pointBackgroundColor: c, spanGaps: true };
      return { label: s.nama, data: s.nilai, borderColor: c, backgroundColor: c + '22', borderWidth: s.tipis ? 1 : 2, borderDash: s.putus ? [5, 4] : [], pointRadius: s.titik ? 4 : 0, pointHoverRadius: 5, pointBackgroundColor: c, cubicInterpolationMode: 'monotone', fill: s.isi ?? (d.tipe === 'area' ? 'origin' : false), spanGaps: true };
    });
    grafik.set(el, new Chart(el, {
      type: donat ? 'doughnut' : radar ? 'radar' : d.tipe === 'bar' ? 'bar' : 'line',
      data: { labels: d.label, datasets: set },
      options: {
        maintainAspectRatio: false, indexAxis: datar ? 'y' : 'x', animation: { duration: 250 }, cutout: donat ? '62%' : undefined,
        interaction: donat ? { mode: 'nearest' } : { mode: 'index', intersect: false, axis: datar ? 'y' : 'x' },
        plugins: {
          legend: { display: donat || seri.length > 1, position: donat ? 'right' : 'top', align: 'start', labels: { color: css('--bs-body-color') || redup, boxWidth: 10, boxHeight: 10, filter: i => !String(i.text).startsWith('_'),
            ...(donat ? { generateLabels: c => c.data.labels.map((l, i) => ({ text: l + ': ' + SV.angka(c.data.datasets[0].data[i]), fillStyle: w(i), strokeStyle: w(i), fontColor: gelap() ? '#dee2e6' : '#212529', index: i })) } : {}) } },
          tooltip: { filter: i => !String(i.dataset.label || '').startsWith('_'), callbacks: { label: c => (donat ? c.label : c.dataset.label || '') + ': ' + satuan(d.satuan, donat ? c.parsed : radar ? c.parsed.r : datar ? c.parsed.x : c.parsed.y) } }
        },
        scales: donat ? {} : radar ? { r: { min: 0, max: d.maks || 100, angleLines: { color: garis }, grid: { color: garis }, pointLabels: { color: redup, font: { size: 11 } }, ticks: { color: redup, backdropColor: 'transparent', maxTicksLimit: 5 } } } : {
          x: { grid: { display: datar, color: garis }, ticks: { color: redup, maxRotation: 0, autoSkipPadding: 12, ...(datar ? { callback: ringkas } : {}) } },
          y: { beginAtZero: !d.bebas, grid: { display: !datar, color: garis }, border: { display: false }, ticks: { color: redup, ...(datar ? {} : { callback: ringkas, maxTicksLimit: 6, ...(seri.every(s => s.nilai.every(v => v == null || Number.isInteger(+v))) ? { precision: 0 } : {}) }) } }
        }
      }
    }));
    el._d = d;
  };
  $$('canvas[data-grafik]').forEach(c => SV.grafik(c, JSON.parse(c.dataset.grafik)));
  document.addEventListener('tema', () => [...grafik.keys()].forEach(c => SV.grafik(c, c._d)));

  // Peta
  const M = document.body.dataset;
  SV.peta = (el, lat, lng, z = 14) => {
    L.Icon.Default.prototype.options.imagePath = M.aset + '/vendor/leaflet/images/';
    const m = L.map(el).setView([lat ?? -2.5, lng ?? 118], lat == null ? 5 : z);
    L.tileLayer(M.ubin, { maxZoom: 19, attribution: M.atribusi }).addTo(m);
    L.control.scale({ imperial: false }).addTo(m);
    return m;
  };
  const WARNA = ['#0f766e', '#257de0', '#c2410c', '#6a4ce2', '#b45309', '#be185d', '#15803d', '#475569'];
  SV.lapisan = (m, geo, kendali = true) => {
    const grup = {};
    geo.features.forEach(f => {
      const p = f.properties, k = p.lapisan;
      if (!grup[k]) grup[k] = { l: L.layerGroup().addTo(m), w: WARNA[Object.keys(grup).length % 8], n: 0 };
      grup[k].n++;
      const w = p.warna || grup[k].w;
      L.geoJSON(f, {
        style: g => g.geometry.type.endsWith('Point') ? {} : { color: w, weight: 2, fillOpacity: .12 },
        pointToLayer: (_, ll) => L.circleMarker(ll, { radius: 7, color: '#fff', weight: 2, fillColor: grup[k].w, fillOpacity: 1 })
      }).bindPopup(() => {
        const d = document.createElement('div'), b = document.createElement('b');
        b.textContent = p.nama; d.append(b, document.createElement('br'), k);
        if (p.luas_m2) d.append(document.createElement('br'), 'Luas ' + SV.angka(p.luas_m2 / 1e4) + ' ha');
        if (p.panjang_m) d.append(document.createElement('br'), 'Panjang ' + SV.angka(p.panjang_m) + ' m');
        if (p.url) { const a = document.createElement('a'); a.href = p.url; a.textContent = 'Lihat rincian'; d.append(document.createElement('br'), a); }
        return d;
      }).addTo(grup[k].l);
    });
    const semua = L.featureGroup(Object.values(grup).flatMap(g => g.l.getLayers()));
    if (semua.getLayers().length) m.fitBounds(semua.getBounds().pad(.1), { maxZoom: 16 });
    if (kendali) L.control.layers(null, Object.fromEntries(Object.entries(grup).map(([k, g]) => { const s = document.createElement('span'); s.textContent = `${k} (${g.n})`; return [s.innerHTML, g.l]; })), { collapsed: innerWidth < 900 }).addTo(m);
    return grup;
  };
  $$('[data-peta-titik]').forEach(el => {
    const t = JSON.parse(el.dataset.petaTitik);
    const m = SV.peta(el);
    if (!t.length) return;
    t.forEach(x => { const d = document.createElement('span'); d.textContent = x.nama + (x.bobot ? ': ' + x.bobot + ' aduan aktif' : ''); L.circleMarker([x.lat, x.lng], { radius: 7, color: '#fff', weight: 2, fillColor: css('--sv'), fillOpacity: 1 }).bindTooltip(d).addTo(m); });
    if (L.heatLayer && t.some(x => x.bobot)) L.heatLayer(t.filter(x => x.bobot).map(x => [x.lat, x.lng, x.bobot]), { radius: 42, blur: 30, max: Math.max(...t.map(x => x.bobot)), maxZoom: 9 }).addTo(m);
    m.fitBounds(L.latLngBounds(t.map(x => [x.lat, x.lng])).pad(.25), { maxZoom: 14 });
  });
  // Pemilih titik dan penggambar bidang pada formulir
  $$('[data-peta-form]').forEach(el => {
    const f = el.closest('form'), lat = f.querySelector('[name=lat]'), lng = f.querySelector('[name=lng]'), geo = f.querySelector('[data-geo]');
    const m = SV.peta(el, lat?.value || el.dataset.lat || null, lng?.value || el.dataset.lng || null, 15);
    let mk;
    const titik = (a, b) => { mk ? mk.setLatLng([a, b]) : mk = L.marker([a, b]).addTo(m); };
    if (lat) {
      if (lat.value && lng.value) titik(+lat.value, +lng.value);
      m.on('click', e => { if (geo && m.pm?.globalDrawModeEnabled()) return; lat.value = e.latlng.lat.toFixed(7); lng.value = e.latlng.lng.toFixed(7); titik(e.latlng.lat, e.latlng.lng); });
      [lat, lng].forEach(i => i.addEventListener('change', () => { if (lat.value && lng.value) { titik(+lat.value, +lng.value); m.panTo([+lat.value, +lng.value]); } }));
    }
    if (lat && navigator.geolocation) {
      const b = document.createElement('button'); b.type = 'button'; b.className = 'btn btn-sm btn-outline-primary mt-2'; b.textContent = 'Pakai lokasi perangkat ini';
      b.addEventListener('click', () => {
        b.disabled = true;
        navigator.geolocation.getCurrentPosition(p => {
          b.disabled = false; lat.value = p.coords.latitude.toFixed(7); lng.value = p.coords.longitude.toFixed(7);
          titik(+lat.value, +lng.value); m.setView([+lat.value, +lng.value], 17); b.textContent = 'Lokasi terisi, ketelitian sekitar ' + SV.angka(Math.round(p.coords.accuracy)) + ' m';
        }, e => { b.disabled = false; SV.pesan('error', e.code === 1 ? 'Izin lokasi ditolak. Klik peta untuk mengisi titik.' : 'Lokasi tidak terbaca. Klik peta untuk mengisi titik.'); }, { enableHighAccuracy: true, timeout: 15000 });
      });
      el.after(b);
    }
    if (geo && m.pm) {
      m.pm.setLang('id'); m.pm.addControls({ position: 'topleft', drawCircle: false, drawCircleMarker: false, drawText: false, cutPolygon: false, rotateMode: false, dragMode: false });
      let g;
      const simpan = () => { geo.value = g ? JSON.stringify(g.toGeoJSON().geometry ?? g.toGeoJSON().features[0].geometry) : ''; };
      const pasang = l => { if (g && g !== l) m.removeLayer(g); g = l; l.on('pm:edit', simpan); simpan(); };
      if (geo.value) { try { const l = L.geoJSON(JSON.parse(geo.value)).getLayers()[0].addTo(m); g = l; l.on('pm:edit', simpan); m.fitBounds(l.getBounds ? l.getBounds() : L.latLngBounds([l.getLatLng()]), { maxZoom: 16 }); } catch { /* geometri lama tidak terbaca */ } }
      m.on('pm:create', e => pasang(e.layer));
      m.on('pm:remove', e => { if (e.layer === g) { g = null; simpan(); } });
    }
  });

  // Tabel sisi server
  $$('table[data-tabel]').forEach(t => {
    const f = document.getElementById('saring');
    const dt = new DataTable(t, {
      serverSide: true, processing: true, pageLength: 25, order: [], autoWidth: false,
      ajax: { url: t.dataset.tabel, data: d => { if (f) new FormData(f).forEach((v, k) => { if (v) d[k] = v; }); }, error: () => SV.pesan('error', 'Data tabel gagal dimuat.') },
      language: { search: 'Cari', lengthMenu: '_MENU_ baris', info: '_START_ sampai _END_ dari _TOTAL_', infoEmpty: 'Tidak ada data', infoFiltered: '(disaring dari _MAX_)', zeroRecords: 'Tidak ada data yang cocok.', emptyTable: 'Belum ada data.', processing: 'Memuat', paginate: { first: '«', previous: '‹', next: '›', last: '»' } },
      columnDefs: [{ targets: $$('th', t).map((h, i) => h.dataset.angka ? i : -1).filter(i => i >= 0), className: 'angka' }, { targets: $$('th', t).map((h, i) => h.dataset.tetap ? i : -1).filter(i => i >= 0), orderable: false }],
      createdRow: () => {}
    });
    f?.addEventListener('change', () => dt.ajax.reload());
    f?.addEventListener('reset', () => setTimeout(() => dt.ajax.reload()));
  });

  // Tanda tangan di layar
  $$('canvas.paraf').forEach(c => {
    const x = c.getContext('2d'), inp = document.getElementById(c.dataset.ke);
    const ukur = () => { c.width = c.offsetWidth; c.height = 150; x.lineWidth = 2.2; x.lineCap = 'round'; x.strokeStyle = '#111'; };
    ukur();
    let on = false;
    const p = e => { const r = c.getBoundingClientRect(); return [e.clientX - r.left, e.clientY - r.top]; };
    c.addEventListener('pointerdown', e => { on = true; c.setPointerCapture(e.pointerId); x.beginPath(); x.moveTo(...p(e)); });
    c.addEventListener('pointermove', e => { if (on) { x.lineTo(...p(e)); x.stroke(); } });
    c.addEventListener('pointerup', () => { on = false; inp.value = c.toDataURL('image/png'); });
    document.querySelector(c.dataset.hapus)?.addEventListener('click', () => { x.clearRect(0, 0, c.width, c.height); inp.value = ''; });
  });

  // Obrolan asisten
  const ob = document.getElementById('obrolan');
  if (ob) {
    const f = document.getElementById('tanya'), i = f.querySelector('[name=tanya]');
    const tulis = (t, k, sm) => { const d = document.createElement('div'); d.className = k; d.textContent = t; if (sm?.length) { const s = document.createElement('small'); s.className = 'sumber'; s.textContent = 'Sumber: ' + sm.map(x => x.judul + (x.jenis ? ' (' + x.jenis + ')' : '')).join('; '); d.append(s); } ob.append(d); ob.scrollTop = ob.scrollHeight; return d; };
    const kirim = async t => {
      tulis(t, 'saya'); i.value = '';
      const n = tulis('Mencari jawaban…', 'dia');
      try { const r = await SV.kirim(f.action, { tanya: t }); n.remove(); tulis(r.jawaban, 'dia', r.sumber); } catch (e) { n.textContent = e.message; }
    };
    f.addEventListener('submit', e => { e.preventDefault(); if (i.value.trim().length > 2) kirim(i.value.trim()); });
    $$('[data-contoh]').forEach(b => b.addEventListener('click', () => kirim(b.textContent.trim())));
  }
})();
