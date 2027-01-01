#!/usr/bin/env bash
# Membuat buku panduan lengkap dan tiga buku peran dalam Markdown, DOCX, dan PDF. Perlu pandoc, python-docx, dan LibreOffice.
set -euo pipefail
cd "$(dirname "$0")/../.."
php scripts/pengembang/buat-panduan.php
php scripts/pengembang/buat-manual.php
for f in panduan/PANDUAN_PENGGUNA user-manual/USER_MANUAL admin-manual/ADMIN_MANUAL superadmin-manual/SUPERADMIN_MANUAL; do
  (
    cd "docs/$(dirname "$f")"; n=$(basename "$f"); t=$(mktemp -d)
    pandoc "$n.md" -o "$n.docx" --toc --toc-depth=2 --metadata toc-title="Daftar Isi" --number-sections
    python3 ../../scripts/pengembang/rapikan-docx.py "$n.docx"
    # Profil terpisah supaya beberapa LibreOffice dapat berjalan bersamaan.
    soffice "-env:UserInstallation=file://$t" --headless --convert-to pdf "$n.docx" >/dev/null 2>&1; rm -rf "$t"
    ls -la "$n.docx" "$n.pdf"
  ) &
done
wait
