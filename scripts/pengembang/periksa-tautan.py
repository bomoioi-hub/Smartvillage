"""Memeriksa tautan antarberkas pada semua dokumen Markdown. Alamat internet tidak dibuka.

Setiap tautan dan gambar relatif dicari di disk dari letak dokumennya. Program berakhir dengan kode 1
bila ada yang hilang, sehingga dapat dipakai pada GitHub Actions.
"""
import os
import re
import subprocess
import sys

hilang = []
for f in subprocess.check_output(["git", "ls-files", "-co", "--exclude-standard", "*.md"], text=True).split("\n"):
    if not f or f.startswith(("public/", "docs/panduan/naskah/")) or not os.path.exists(f):
        continue
    with open(f, encoding="utf-8") as h:
        isi = re.sub(r"```.*?```", "", h.read(), flags=re.DOTALL)
    for u in re.findall(r"\]\(([^)\s]+)\)", isi) + re.findall(r'(?:href|src)="([^"]+)"', isi):
        p = u.split("#")[0]
        if p and not re.match(r"(https?:|mailto:|/|\{)", p) and not os.path.exists(os.path.join(os.path.dirname(f), p)):
            hilang.append(f"{f}: {u}")
print("\n".join(hilang) or "Semua tautan ditemukan.")
sys.exit(1 if hilang else 0)
