"""Jembatan MQTT opsional: meneruskan pesan dari broker lokal, misalnya Mosquitto, ke REST API.

Topik  : desa/<device_id>/telemetri
Isi    : {"suhu": 28.4, "kelembapan": 63.1}

    pip install paho-mqtt
    python scripts/iot/jembatan_mqtt.py --peta perangkat.json --broker 127.0.0.1

Berkas peta berisi {"SENSOR-01": "token"}; simpan di luar folder aplikasi dan jangan diunggah ke Git.
Jembatan tetap memakai token tiap perangkat, sehingga aturan akses di server tidak dilonggarkan.
"""
from __future__ import annotations

import argparse
import json
import os
import urllib.error

import paho.mqtt.client as mqtt

from simulator import kirim


def main() -> None:
    p = argparse.ArgumentParser(description="Jembatan MQTT Smart Village AI")
    p.add_argument("--url", default="http://localhost/smart-village")
    p.add_argument("--broker", default="127.0.0.1")
    p.add_argument("--porta", type=int, default=1883)
    p.add_argument("--peta", required=True)
    p.add_argument("--akun")
    a = p.parse_args()
    with open(a.peta, encoding="utf-8") as f:
        peta: dict[str, str] = json.load(f)

    def tersambung(c, _u, _f, kode, _p) -> None:
        # Langganan dibuat ulang setiap tersambung karena broker dapat melupakan sesi lama.
        c.subscribe("desa/+/telemetri", qos=1)
        print(f"Broker: {kode}", flush=True)

    def pesan(_c, _u, m) -> None:
        device = m.topic.split("/")[1]
        if device not in peta:
            print(f"{device}: tidak ada di berkas peta, diabaikan", flush=True)
            return
        try:
            data = json.loads(m.payload)
            print(f"{device}: {kirim(a.url, device, peta[device], data)['diterima']} parameter", flush=True)
        except urllib.error.HTTPError as e:
            print(f"{device}: ditolak HTTP {e.code}", flush=True)
        except (ValueError, OSError) as e:
            print(f"{device}: {type(e).__name__}: {e}", flush=True)

    c = mqtt.Client(mqtt.CallbackAPIVersion.VERSION2)
    if a.akun:
        c.username_pw_set(a.akun, os.environ.get("MQTT_SANDI", ""))
    c.on_connect, c.on_message = tersambung, pesan
    c.connect(a.broker, a.porta)
    c.loop_forever(retry_first_connection=True)


if __name__ == "__main__":
    main()
