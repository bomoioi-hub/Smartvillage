"""Model analitik lokal Smart Village AI. Tidak ada data yang keluar dari komputer ini.

Setiap fungsi mengembalikan status 'data_kurang' bila data tidak cukup, bukan angka karangan.
"""
from __future__ import annotations

from itertools import combinations

import numpy as np
import pandas as pd
from sklearn.cluster import KMeans
from sklearn.ensemble import IsolationForest, RandomForestRegressor
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.linear_model import LogisticRegression, Ridge
from sklearn.metrics import f1_score, silhouette_score
from sklearn.model_selection import KFold, cross_val_predict
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler

MUSIM = {"D": 7, "W": 4, "M": 12}
MINIMUM = {"D": 28, "W": 16, "M": 12}


def kurang(n: int, minimum: int, ket: str = "titik data") -> dict:
    return {"status": "data_kurang", "jumlah_data": n, "minimum": minimum, "pesan": f"Data belum memadai untuk prediksi: tersedia {n} {ket}, diperlukan sedikitnya {minimum}."}


def _fitur(n: int, musim: int, mulai: int = 0) -> np.ndarray:
    t = np.arange(mulai, mulai + n)
    w = 2 * np.pi * t / musim
    return np.column_stack([t, np.sin(w), np.cos(w)])


def _naif(y, h, m):
    return np.repeat(y[-1], h)


def _musiman(y, h, m):
    return np.array([y[len(y) - m + (i % m)] for i in range(h)]) if len(y) >= m else _naif(y, h, m)


def _rerata(y, h, m):
    return np.repeat(np.mean(y[-min(m, len(y)):]), h)


def _regresi(y, h, m):
    model = make_pipeline(StandardScaler(), Ridge(alpha=1.0)).fit(_fitur(len(y), m), y)
    return model.predict(_fitur(h, m, len(y)))


def _hutan(y, h, m):
    lag = min(m, 7)
    if len(y) < lag * 3:
        return _rerata(y, h, m)
    X = np.array([y[i - lag:i] for i in range(lag, len(y))])
    model = RandomForestRegressor(n_estimators=60, min_samples_leaf=2, random_state=0, n_jobs=1).fit(X, y[lag:])
    riw, out = list(y), []
    for _ in range(h):
        p = float(model.predict([riw[-lag:]])[0])
        out.append(p)
        riw.append(p)
    return np.array(out)


KANDIDAT = {"Naif (nilai terakhir)": _naif, "Naif musiman": _musiman, "Rata-rata bergerak": _rerata, "Regresi tren dan musim (Ridge)": _regresi, "Random Forest autoregresif": _hutan}


def ramal(nilai: list[float], freq: str, horizon: int) -> dict:
    """Memilih model dengan galat terkecil pada uji mundur (rolling origin), lalu meramal ke depan."""
    y = np.asarray(nilai, dtype=float)
    m, n = MUSIM[freq], len(y)
    if n < MINIMUM[freq]:
        return kurang(n, MINIMUM[freq])
    if np.count_nonzero(y) < max(4, n * 0.15):
        return {"status": "data_kurang", "jumlah_data": n, "minimum": MINIMUM[freq], "pesan": "Sebagian besar periode bernilai nol sehingga pola tidak dapat dipelajari secara andal."}
    h = min(horizon, max(1, n // 4))
    lipatan = [n - h - i for i in range(min(6, n - h - max(4, n // 2) + 1))]
    galat = {}
    for nama, f in KANDIDAT.items():
        g = np.concatenate([y[a:a + h] - np.clip(f(y[:a], h, m), 0, None) for a in lipatan])
        galat[nama] = g
    mae = {k: float(np.mean(np.abs(v))) for k, v in galat.items()}
    terbaik = min(mae, key=mae.get)
    nyata = np.concatenate([y[a:a + h] for a in lipatan])
    ada = nyata != 0
    mape = float(np.mean(np.abs(galat[terbaik][ada] / nyata[ada])) * 100) if ada.any() else None
    prediksi = np.clip(KANDIDAT[terbaik](y, horizon, m), 0, None)
    # Interval 80% dari sebaran galat uji mundur, melebar mengikuti jarak ramalan.
    q = float(np.quantile(np.abs(galat[terbaik]), 0.8))
    lebar = q * np.sqrt(1 + np.arange(horizon) / max(1, h))
    return {
        "status": "berhasil", "metode": terbaik, "jumlah_data": n, "mae": round(mae[terbaik], 4), "mape": round(mape, 2) if mape is not None else None,
        "mae_pembanding": {k: round(v, 4) for k, v in sorted(mae.items(), key=lambda x: x[1])}, "titik_uji": len(nyata),
        "prediksi": [{"nilai": round(float(p), 2), "bawah": round(float(max(0, p - w)), 2), "atas": round(float(p + w), 2)} for p, w in zip(prediksi, lebar)],
        "penjelasan": f"Lima metode diuji pada {len(lipatan)} potongan data lampau. {terbaik} dipilih karena galat rata-ratanya paling kecil. Interval mencakup 80% galat uji.",
        "keandalan": "rendah" if mape is None or mape > 50 else "sedang" if mape > 20 else "baik",
    }


def regresi(baris: list[dict], target: str) -> dict:
    """Regresi terstandar dengan validasi silang; koefisien menunjukkan hubungan, bukan sebab-akibat."""
    d = pd.DataFrame(baris)
    fitur = [c for c in d.columns if c != target]
    if d.empty:
        return kurang(0, 20, "baris")
    d = d.apply(pd.to_numeric, errors="coerce").dropna()
    fitur = [c for c in fitur if d[c].nunique() > 1]
    if len(d) < max(20, 5 * len(fitur)) or not fitur:
        return kurang(len(d), max(20, 5 * len(fitur)), "baris lengkap")
    X, y = d[fitur].to_numpy(), d[target].to_numpy()
    model = make_pipeline(StandardScaler(), Ridge(alpha=1.0))
    p = cross_val_predict(model, X, y, cv=KFold(5, shuffle=True, random_state=0))
    model.fit(X, y)
    mae = float(np.mean(np.abs(y - p)))
    dasar = float(np.mean(np.abs(y - y.mean())))
    ss = float(((y - y.mean()) ** 2).sum())
    r2 = 1 - float(((y - p) ** 2).sum()) / ss if ss else 0.0
    ada = y != 0
    return {
        "status": "berhasil", "metode": "Regresi Ridge, validasi silang 5 lipatan", "jumlah_data": len(d), "mae": round(mae, 4), "mape": round(float(np.mean(np.abs((y[ada] - p[ada]) / y[ada])) * 100), 2) if ada.any() else None,
        "mae_tebakan_rata_rata": round(dasar, 4), "r2": round(r2, 3), "pengaruh": sorted([{"faktor": f, "koefisien": round(float(c), 3)} for f, c in zip(fitur, model[-1].coef_)], key=lambda x: -abs(x["koefisien"])),
        "penjelasan": ("Model lebih baik daripada menebak rata-rata. " if mae < dasar else "Model TIDAK lebih baik daripada menebak rata-rata, jadi hasilnya jangan dipakai mengambil keputusan. ") + "Koefisien menunjukkan perubahan target untuk setiap kenaikan satu simpangan baku faktor, dan tidak membuktikan sebab-akibat.",
        "keandalan": "baik" if r2 > 0.6 else "sedang" if r2 > 0.3 else "rendah",
    }


def anomali(baris: list[dict], fitur: list[str], porsi: float = 0.05) -> dict:
    d = pd.DataFrame(baris)
    if len(d) < 30:
        return kurang(len(d), 30, "transaksi")
    X = StandardScaler().fit_transform(d[fitur].apply(pd.to_numeric, errors="coerce").fillna(0))
    model = IsolationForest(n_estimators=150, contamination=porsi, random_state=0).fit(X)
    skor = -model.score_samples(X)
    d["_skor"], d["_z"] = skor, np.abs(X).max(axis=1)
    # Ambang ganda mencegah data yang seragam ikut ditandai hanya karena kuota.
    t = d[(model.predict(X) == -1) & (d["_z"] > 2.5)].sort_values("_skor", ascending=False)
    return {"status": "berhasil", "metode": "Isolation Forest", "jumlah_data": len(d), "mae": None, "mape": None, "temuan": [{**{k: v for k, v in r.items() if not k.startswith("_")}, "skor": round(float(r["_skor"]), 3)} for r in t.head(25).to_dict("records")],
            "penjelasan": "Transaksi ditandai karena polanya jauh berbeda dari kebanyakan. Penanda ini perlu diperiksa petugas dan bukan bukti pelanggaran."}


def klaster(baris: list[dict], fitur: list[str]) -> dict:
    d = pd.DataFrame(baris)
    if len(d) < 10:
        return kurang(len(d), 10, "objek")
    X = StandardScaler().fit_transform(d[fitur].apply(pd.to_numeric, errors="coerce").fillna(0))
    terbaik = None
    for k in range(2, min(5, len(d) - 1) + 1):
        lab = KMeans(k, n_init=10, random_state=0).fit_predict(X)
        if len(set(lab)) < 2:
            continue
        s = silhouette_score(X, lab)
        if terbaik is None or s > terbaik[0]:
            terbaik = (s, k, lab)
    if terbaik is None:
        return {"status": "data_kurang", "jumlah_data": len(d), "minimum": 10, "pesan": "Semua objek serupa sehingga tidak ada kelompok yang dapat dibedakan."}
    s, k, lab = terbaik
    d["klaster"] = lab
    ring = d.groupby("klaster")[fitur].mean().round(2)
    return {"status": "berhasil", "metode": f"K-Means, {k} kelompok", "jumlah_data": len(d), "mae": None, "mape": None, "silhouette": round(float(s), 3), "ringkasan": [{"klaster": int(i) + 1, "anggota": int((lab == i).sum()), **r} for i, r in ring.to_dict("index").items()],
            "anggota": [{"nama": r.get("nama"), "klaster": int(r["klaster"]) + 1} for r in d.to_dict("records")], "penjelasan": f"Nilai silhouette {s:.2f}. " + ("Pemisahan kelompok cukup jelas." if s > 0.5 else "Pemisahan kelompok lemah, gunakan hanya sebagai gambaran awal."), "keandalan": "baik" if s > 0.5 else "rendah"}


def keranjang(transaksi: list[list[str]]) -> dict:
    n = len(transaksi)
    if n < 50:
        return kurang(n, 50, "transaksi")
    satu, dua = {}, {}
    for t in transaksi:
        u = sorted(set(t))
        for a in u:
            satu[a] = satu.get(a, 0) + 1
        for p in combinations(u, 2):
            dua[p] = dua.get(p, 0) + 1
    out = [{"a": a, "b": b, "bersama": c, "lift": round(c * n / (satu[a] * satu[b]), 2)} for (a, b), c in dua.items() if c >= max(5, n * 0.01)]
    return {"status": "berhasil", "metode": "Analisis keranjang (lift)", "jumlah_data": n, "mae": None, "mape": None, "pasangan": sorted([o for o in out if o["lift"] > 1.1], key=lambda x: -x["lift"])[:15], "penjelasan": "Lift di atas 1 berarti dua produk lebih sering dibeli bersama daripada kebetulan."}


def klasifikasi(latih: list[dict], tanya: list[str]) -> dict:
    """Menyarankan kategori teks dari contoh yang sudah diberi label petugas.

    `latih` harus berurutan menurut waktu. Seperlima terakhir dipakai sebagai data uji, sehingga nilainya
    menggambarkan kemampuan menebak teks yang datang setelah model dilatih.
    """
    contoh = [(str(b.get("teks", "")).strip(), str(b.get("label", ""))) for b in latih]
    contoh = [c for c in contoh if c[0] and c[1]]
    jumlah = pd.Series([c[1] for c in contoh], dtype=object).value_counts()
    sah = set(jumlah[jumlah >= 8].index)
    contoh = [c for c in contoh if c[1] in sah]
    if len(contoh) < 60 or len(sah) < 2:
        return kurang(len(contoh), 60, "teks berlabel pada kategori yang memiliki sedikitnya 8 contoh")
    batas = int(len(contoh) * 0.8)
    awal, uji = contoh[:batas], contoh[batas:]
    if len({c[1] for c in awal}) < 2:
        return kurang(len({c[1] for c in awal}), 2, "kategori pada masa pelatihan")

    def buat():
        # Potongan huruf menangkap imbuhan dan salah ketik bahasa Indonesia tanpa kamus kata dasar.
        return make_pipeline(TfidfVectorizer(analyzer="char_wb", ngram_range=(3, 5), sublinear_tf=True, max_features=30000), LogisticRegression(max_iter=1000, C=5.0, class_weight="balanced"))

    model = buat().fit([c[0] for c in awal], [c[1] for c in awal])
    nyata = [c[1] for c in uji]
    duga = list(model.predict([c[0] for c in uji]))
    umum = pd.Series([c[1] for c in awal]).mode()[0]
    f1 = float(f1_score(nyata, duga, average="macro", zero_division=0))
    dasar = float(f1_score(nyata, [umum] * len(nyata), average="macro", zero_division=0))
    layak = f1 >= 0.5 and f1 > dasar
    saran = []
    if layak and tanya:
        akhir = buat().fit([c[0] for c in contoh], [c[1] for c in contoh])
        for p in akhir.predict_proba(tanya):
            i = int(np.argmax(p))
            # Peluang rendah dikembalikan sebagai "tidak yakin", bukan ditebak.
            saran.append({"label": str(akhir.classes_[i]) if p[i] >= 0.45 else None, "peluang": round(float(p[i]), 3)})
    return {
        "status": "berhasil", "metode": "TF-IDF potongan huruf dan regresi logistik", "jumlah_data": len(contoh), "mae": None, "mape": None, "akurasi": round(float(np.mean([a == b for a, b in zip(nyata, duga)])), 3),
        "f1_makro": round(f1, 3), "f1_pembanding": round(dasar, 3), "jumlah_uji": len(uji), "layak": layak, "saran": saran, "kategori": sorted(sah),
        "penjelasan": f"Dilatih pada {len(awal)} teks terdahulu dan diuji pada {len(uji)} teks sesudahnya. " + ("Saran tetap perlu diperiksa petugas." if layak else "Hasil uji belum cukup baik, sehingga saran kategori tidak diberikan."),
        "keandalan": "baik" if f1 >= 0.8 else "sedang" if layak else "rendah",
    }
