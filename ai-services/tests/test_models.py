import os
import sys

import numpy as np

sys.path.insert(0, os.path.dirname(os.path.dirname(__file__)))
os.environ["AI_SERVICE_TOKEN"] = "uji"
from fastapi.testclient import TestClient  # noqa: E402

import main  # noqa: E402
import models as m  # noqa: E402

rng = np.random.default_rng(1)


def test_data_kurang_tidak_mengarang():
    h = m.ramal([1, 2, 3], "M", 3)
    assert h["status"] == "data_kurang" and "prediksi" not in h
    assert m.ramal([0] * 23 + [5], "M", 3)["status"] == "data_kurang"


def test_ramalan_mengalahkan_naif_pada_pola_musiman():
    t = np.arange(48)
    y = 100 + 2 * t + 30 * np.sin(2 * np.pi * t / 12) + rng.normal(0, 3, 48)
    h = m.ramal(list(y), "M", 6)
    asli = 100 + 2 * np.arange(48, 54) + 30 * np.sin(2 * np.pi * np.arange(48, 54) / 12)
    galat = np.mean(np.abs(asli - [p["nilai"] for p in h["prediksi"]]))
    assert h["mae"] < h["mae_pembanding"]["Naif (nilai terakhir)"] and galat < 15
    assert all(p["bawah"] <= p["nilai"] <= p["atas"] for p in h["prediksi"])


def test_regresi_menemukan_faktor_dan_mengakui_derau():
    x = rng.uniform(0, 10, (80, 2))
    b = [{"pupuk": a, "acak": c, "hasil": 5 * a + rng.normal()} for a, c in x]
    h = m.regresi(b, "hasil")
    assert h["pengaruh"][0]["faktor"] == "pupuk" and h["r2"] > 0.9
    derau = m.regresi([{"a": rng.normal(), "hasil": rng.normal()} for _ in range(60)], "hasil")
    assert derau["keandalan"] == "rendah"


def test_anomali_menemukan_transaksi_ganjil():
    b = [{"id": i, "jumlah": float(rng.normal(100, 5))} for i in range(80)] + [{"id": 999, "jumlah": 900.0}]
    assert m.anomali(b, ["jumlah"])["temuan"][0]["id"] == 999


def test_klaster_dan_keranjang():
    b = [{"nama": str(i), "x": float(rng.normal(0 if i < 10 else 50, 1))} for i in range(20)]
    assert len(m.klaster(b, ["x"])["ringkasan"]) == 2
    t = [["beras", "telur"]] * 30 + [["sabun"]] * 40
    assert m.keranjang(t)["pasangan"][0]["bersama"] == 30


def test_api_menolak_tanpa_token():
    c = TestClient(main.app)
    d = {"nilai": [1.0] * 3, "freq": "M", "horizon": 2}
    assert c.post("/ramal", json=d).status_code == 401
    assert c.post("/ramal", json=d, headers={"X-AI-Token": "uji"}).json()["status"] == "data_kurang"
