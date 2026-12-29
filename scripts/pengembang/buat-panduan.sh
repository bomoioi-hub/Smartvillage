#!/usr/bin/env bash
# Membuat buku panduan dalam Markdown, DOCX, dan PDF. Perlu pandoc, python-docx, dan LibreOffice.
set -euo pipefail
cd "$(dirname "$0")/../.."
php scripts/pengembang/buat-panduan.php
cd docs/panduan
pandoc PANDUAN_PENGGUNA.md -o PANDUAN_PENGGUNA.docx --toc --toc-depth=2 --metadata toc-title="Daftar Isi" --number-sections
python3 ../../scripts/pengembang/rapikan-docx.py PANDUAN_PENGGUNA.docx
soffice --headless --convert-to pdf PANDUAN_PENGGUNA.docx >/dev/null 2>&1
ls -la PANDUAN_PENGGUNA.*
