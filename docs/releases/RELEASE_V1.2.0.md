# Rilis v1.2.0

Nama rilis adalah "Smart Village AI v1.2.0 – USU Intelligent Village Ecosystem, SDGs, IDM & Community Data Quality" dengan tag `v.1.2.0`. Catatan untuk pengguna ada di [RELEASE_NOTES_V1.2.0.md](RELEASE_NOTES_V1.2.0.md), audit di [RELEASE_V1.2.0_AUDIT.md](RELEASE_V1.2.0_AUDIT.md), dan pengujian di [TESTING_V1.2.0.md](../testing/TESTING_V1.2.0.md).

Tag menjalankan `.github/workflows/rilis.yml`, yang membungkus aplikasi beserta pustaka PHP menjadi ZIP dan membuat GitHub Release. Bila Release sudah dibuat lewat situs GitHub, alur itu hanya melampirkan ZIP dan tidak mengubah judul atau catatannya. Judul dan catatan rilis diambil dari `docs/RELEASE_NOTES_V<versi>.md`, jadi berkas itu harus ada sebelum tag dibuat. Pemasang yang memakai ZIP itu tidak perlu menjalankan Composer.

Tag yang sudah terbit tidak dipindahkan. Perbaikan setelah rilis diterbitkan sebagai versi baru, misalnya v1.2.2.
