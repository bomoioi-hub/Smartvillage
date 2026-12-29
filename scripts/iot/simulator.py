"""Simulator perangkat IoT Smart Village AI.

Mengirim nilai buatan ke REST API yang sama dengan yang dipakai perangkat sungguhan, sehingga alur
autentikasi, penyimpanan, dan peringatan ambang dapat dicoba tanpa alat fisik. Hanya memakai pustaka
bawaan Python 3.10 ke atas.

    python scripts/iot/simulator.py --url http://localhost/smart-village --id SENSOR-01 --jenis gudang --jeda 10

Token diminta lewat layar atau dibaca dari variabel lingkungan SV_TOKEN, bukan dari argumen, supaya
tidak tersimpan dalam riwayat terminal.
"""
from __future__ import annotations

import argparse
import getpass
import json
import math
import os
import random
import sys
import time
import urllib.error
import urllib.request
from datetime import datetime

# jenis -> parameter -> (nilai tengah, ayunan harian, derau)
PROFIL: dict[str, dict[str, tuple[float, float, float]]] = {
    "suhu": {"suhu": (28, 4, 0.4)},
    "kelembapan_udara": {"kelembapan": (75, 10, 1.5)},
    "kelembapan_tanah": {"kelembapan_tanah": (45, 6, 1.2)},
    "ketinggian_air": {"ketinggian_air_cm": (60, 8, 1.0)},
    "gudang": {"suhu": (28, 3, 0.3), "kelembapan": (64, 5, 1.0)},
    "kualitas_air": {"ph": (7.1, 0.2, 0.05), "kekeruhan_ntu": (3, 0.5, 0.3)},
    "lingkungan": {"suhu": (28, 4, 0.4), "kelembapan": (75, 10, 1.5), "pm25": (22, 8, 2)},
}


def ukur(jenis: str, jam: float, lonjakan: float = 0.0) -> dict[str, float]:
    """Nilai mengikuti gelombang harian dengan puncak pukul 14.00, ditambah derau acak dan lonjakan opsional."""
    gelombang = math.sin((jam - 8) / 24 * 2 * math.pi)
    data = {k: round(t + a * gelombang + random.gauss(0, d) + lonjakan * t, 2) for k, (t, a, d) in PROFIL[jenis].items()}
    # Kelembapan berupa persentase, jadi tidak boleh melewati 100.
    return {k: min(v, 100.0) if k.startswith("kelembapan") else v for k, v in data.items()}


def kirim(url: str, device: str, token: str, data: dict[str, float]) -> dict:
    """Satu permintaan POST. Token dikirim di header, bukan di alamat, agar tidak tercatat pada log server."""
    r = urllib.request.Request(
        url.rstrip("/") + "/api/iot/v1/telemetri",
        data=json.dumps({"data": data}).encode(),
        headers={"Content-Type": "application/json", "Accept": "application/json", "X-Device-Id": device, "X-Device-Token": token},
    )
    with urllib.request.urlopen(r, timeout=10) as h:
        return json.load(h)


def main() -> int:
    p = argparse.ArgumentParser(description="Simulator sensor Smart Village AI")
    p.add_argument("--url", default="http://localhost/smart-village")
    p.add_argument("--id", required=True, help="Device ID seperti yang terdaftar")
    p.add_argument("--jenis", choices=sorted(PROFIL), default="gudang")
    p.add_argument("--jeda", type=float, default=30, help="detik antarpengiriman")
    p.add_argument("--jumlah", type=int, default=0, help="0 berarti terus sampai Ctrl+C")
    p.add_argument("--lonjakan", type=float, default=0, help="0.5 menaikkan nilai 50 persen untuk mencoba peringatan")
    a = p.parse_args()
    token = os.environ.get("SV_TOKEN") or getpass.getpass("Token perangkat: ")
    n = gagal = 0
    try:
        while a.jumlah == 0 or n < a.jumlah:
            s = datetime.now()
            data = ukur(a.jenis, s.hour + s.minute / 60, a.lonjakan)
            try:
                h = kirim(a.url, a.id, token, data)
                gagal = 0
                print(f"{s:%H:%M:%S} terkirim {data} diterima {h['diterima']} parameter")
            except urllib.error.HTTPError as e:
                print(f"{s:%H:%M:%S} ditolak HTTP {e.code}: {e.read(300).decode(errors='replace')}", file=sys.stderr)
                if e.code in (401, 403, 422):
                    return 1
                gagal += 1
            except (urllib.error.URLError, TimeoutError) as e:
                gagal += 1
                print(f"{s:%H:%M:%S} server belum terjangkau: {e}", file=sys.stderr)
            n += 1
            if a.jumlah == 0 or n < a.jumlah:
                # Jeda berlipat ketika gagal, paling lama lima menit, agar server yang baru pulih tidak dibanjiri.
                time.sleep(min(300, a.jeda * 2 ** min(gagal, 5)))
    except KeyboardInterrupt:
        print("Dihentikan.")
    return 1 if gagal else 0


if __name__ == "__main__":
    raise SystemExit(main())
