"""Layanan AI lokal. Jalankan: uvicorn main:app --host 127.0.0.1 --port 8100"""
from __future__ import annotations

import hmac
import os
from typing import Any, Literal

import models as m
import numpy
import pandas
import sklearn
from fastapi import Depends, FastAPI, Header, HTTPException
from pydantic import BaseModel, Field

app = FastAPI(title="Smart Village AI - Layanan Analitik", version="2.0.0-alpha.1")
TOKEN = os.environ.get("AI_SERVICE_TOKEN", "")


def sah(x_ai_token: str = Header(default="")) -> None:
    if not TOKEN or not hmac.compare_digest(TOKEN, x_ai_token):
        raise HTTPException(401, "Token layanan AI tidak sah atau belum dikonfigurasi.")


class Ramal(BaseModel):
    nilai: list[float] = Field(max_length=5000)
    freq: Literal["D", "W", "M"]
    horizon: int = Field(ge=1, le=60)


class Tabel(BaseModel):
    baris: list[dict[str, Any]] = Field(max_length=20000)
    fitur: list[str] = Field(default_factory=list, max_length=20)
    target: str = ""


class Teks(BaseModel):
    latih: list[dict[str, str]] = Field(max_length=10000)
    tanya: list[str] = Field(default_factory=list, max_length=200)


class Keranjang(BaseModel):
    transaksi: list[list[str]] = Field(max_length=20000)


@app.get("/sehat")
def sehat() -> dict:
    return {"status": "aktif", "token": bool(TOKEN), "versi": app.version, "pustaka": {"scikit-learn": sklearn.__version__, "numpy": numpy.__version__, "pandas": pandas.__version__}}


@app.post("/ramal", dependencies=[Depends(sah)])
def ramal(d: Ramal) -> dict:
    return m.ramal(d.nilai, d.freq, d.horizon)


@app.post("/regresi", dependencies=[Depends(sah)])
def regresi(d: Tabel) -> dict:
    return m.regresi(d.baris, d.target)


@app.post("/anomali", dependencies=[Depends(sah)])
def anomali(d: Tabel) -> dict:
    return m.anomali(d.baris, d.fitur)


@app.post("/klaster", dependencies=[Depends(sah)])
def klaster(d: Tabel) -> dict:
    return m.klaster(d.baris, d.fitur)


@app.post("/klasifikasi", dependencies=[Depends(sah)])
def klasifikasi(d: Teks) -> dict:
    return m.klasifikasi(d.latih, d.tanya)


@app.post("/keranjang", dependencies=[Depends(sah)])
def keranjang(d: Keranjang) -> dict:
    return m.keranjang(d.transaksi)
