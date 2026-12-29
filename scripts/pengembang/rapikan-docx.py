"""Merapikan DOCX hasil pandoc: ukuran A4, huruf, warna judul, garis tabel, lebar gambar, daftar isi, dan nomor halaman.

Pandoc menulis isi dengan benar tetapi tabelnya tanpa garis dan gambarnya selebar halaman. Skrip ini hanya mengubah
gaya, tidak menyentuh teks. Daftar isi ditulis statis berikut tautannya karena LibreOffice tanpa layar tidak memperbarui
kolom TOC, dan Word baru memperbaruinya setelah pembaca menekan F9.
"""
import sys

from docx import Document
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Cm, Pt, RGBColor

HIJAU, ABU = RGBColor(0x0B, 0x5D, 0x57), "C9D3D1"


def elemen(nama, **atribut):
    e = OxmlElement(nama)
    for k, v in atribut.items():
        e.set(qn("w:" + k), str(v))
    return e


def kolom(paragraf, perintah):
    """Menyisipkan kolom Word seperti PAGE ke dalam paragraf."""
    for jenis in ("begin", None, "end"):
        r = paragraf.add_run()._r
        if jenis:
            r.append(elemen("w:fldChar", fldCharType=jenis))
        else:
            t = elemen("w:instrText")
            t.text = perintah
            r.append(t)


d = Document(sys.argv[1])
s = d.sections[0]
s.page_width, s.page_height = Cm(21), Cm(29.7)
s.left_margin = s.right_margin = Cm(2.3)
s.top_margin = s.bottom_margin = Cm(2.2)
lebar = s.page_width - s.left_margin - s.right_margin

for g in d.styles:  # Pandoc menulis "Heading 1", sedangkan python-docx dan Word mencari "heading 1"
    n = g.element.find(qn("w:name"))
    if n is not None and n.get(qn("w:val"), "").startswith("Heading "):
        n.set(qn("w:val"), n.get(qn("w:val")).lower())
for g in d.styles:
    if g.type != 1:
        continue
    f = g.element.get_or_add_rPr().get_or_add_rFonts()
    for k in list(f.attrib):
        del f.attrib[k]
    for k in ("ascii", "hAnsi", "cs"):
        f.set(qn("w:" + k), "Calibri")
for nama, ukuran, atas in (("Heading 1", 20, 0), ("Heading 2", 15, 16), ("Heading 3", 13, 14), ("Heading 4", 11.5, 10)):
    g = d.styles[nama]
    g.font.size, g.font.color.rgb, g.font.bold, g.font.italic = Pt(ukuran), HIJAU, True, False
    g.paragraph_format.space_before, g.paragraph_format.space_after = Pt(atas), Pt(5)
    g.paragraph_format.keep_with_next = True
d.styles["Heading 1"].paragraph_format.space_before = Pt(22)
# Bab peran dan bab bergambar mulai di halaman baru. Bab pendek mengalir supaya buku tidak penuh halaman kosong.
for p in d.paragraphs:
    if p.style.name == "Heading 1" and any(k in p.text for k in ("Pendahuluan", "Pemasangan aplikasi", "Dasar", "Panduan", "Cadangan")):
        p.paragraph_format.page_break_before = True
    if p.style.name in ("Heading 3", "Heading 4"):  # nomor lima tingkat menyulitkan pembaca
        for r in [r for r in p.runs if r.style.name in ("SectionNumber", "Section Number") or not r.text.strip()]:
            r._r.getparent().remove(r._r)
d.styles["Title"].font.color.rgb = HIJAU
d.styles["Title"].font.size = Pt(30)
d.styles["Title"].paragraph_format.space_before = Pt(180)
for nama in ("Body Text", "First Paragraph"):
    g = d.styles[nama]
    g.font.size = Pt(10.5)
    g.paragraph_format.space_after, g.paragraph_format.line_spacing = Pt(7), 1.2

# Gambar: lebar isi untuk layar komputer, sepertiga halaman untuk layar ponsel yang tinggi.
for g in d.inline_shapes:
    rasio = g.height / g.width
    w = int(lebar * (0.38 if rasio > 1.3 else 0.94))
    g.width, g.height = w, int(w * rasio)
    ln = g._inline.graphic.graphicData.pic.spPr
    garis = OxmlElement("a:ln")
    garis.set("w", "6350")
    isi = OxmlElement("a:solidFill")
    warna = OxmlElement("a:srgbClr")
    warna.set("val", ABU)
    isi.append(warna)
    garis.append(isi)
    ln.append(garis)
for p in d.paragraphs:
    if p.style.name in ("Captioned Figure", "Image Caption"):
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p.paragraph_format.keep_with_next = p.style.name == "Captioned Figure"

for t in d.tables:
    if t._tbl.findall(".//" + qn("w:drawing")):
        continue  # pandoc membungkus gambar bertakarir dalam tabel
    pr = t._tbl.tblPr
    garis = elemen("w:tblBorders")
    for sisi in ("top", "bottom", "insideH"):
        garis.append(elemen("w:" + sisi, val="single", sz=4, space=0, color=ABU))
    pr.append(garis)
    t.autofit = False
    bagi = [0.2, 0.5, 0.3] if len(t.columns) == 3 else [1 / len(t.columns)] * len(t.columns)
    for i, baris in enumerate(t.rows):
        baris._tr.get_or_add_trPr().append(elemen("w:cantSplit"))
        for j, sel in enumerate(baris.cells):
            sel.width = int(lebar * bagi[j])
            for p in sel.paragraphs:
                p.paragraph_format.space_after = p.paragraph_format.space_before = Pt(3)
                for r in p.runs:
                    r.font.size, r.font.bold = Pt(9), i == 0 or None
            if i == 0:
                sel._tc.get_or_add_tcPr().append(elemen("w:shd", val="clear", color="auto", fill="E2EFED"))

# Daftar isi statis: setiap baris menaut ke penanda judul, nomor halamannya lewat kolom PAGEREF.
sdt = next((x for x in d.element.body if x.tag == qn("w:sdt")), None)
if sdt is not None:
    judul = [p for p in d.paragraphs if p.style.name == "Heading 1"]
    acuan = sdt
    kepala = d.add_paragraph("Daftar Isi")
    kepala.runs[0].font.size, kepala.runs[0].font.bold, kepala.runs[0].font.color.rgb = Pt(20), True, HIJAU
    kepala.paragraph_format.page_break_before = True
    semua = [kepala]
    for n, p in enumerate(judul, 1):
        tanda = f"bab{n}"
        p._p.insert(1, elemen("w:bookmarkStart", id=9000 + n, name=tanda))
        p._p.append(elemen("w:bookmarkEnd", id=9000 + n))
        b = d.add_paragraph()
        b.paragraph_format.space_after = Pt(3)
        b.paragraph_format.tab_stops.add_tab_stop(lebar, 2, 1)
        teks = p.text.split("\t")
        b.add_run(f"{n}. {teks[-1].lstrip('0123456789. ')}\t")
        kolom(b, f"PAGEREF {tanda} \\h")
        semua.append(b)
    for p in semua:
        acuan.addnext(p._p)
        acuan = p._p
    d.element.body.remove(sdt)

kaki = s.footer.paragraphs[0] if s.footer.paragraphs else s.footer.add_paragraph()
kaki.alignment = WD_ALIGN_PARAGRAPH.CENTER
kaki.add_run("Buku Panduan Smart Village AI  |  ").font.size = Pt(8.5)
kolom(kaki, "PAGE")
d.save(sys.argv[1])
