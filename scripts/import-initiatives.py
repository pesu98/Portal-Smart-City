#!/usr/bin/env python3
"""Validate the SCIP 2030 workbook and regenerate the portal initiative JSON."""
import json
import sys
from collections import Counter
from pathlib import Path

try:
    from openpyxl import load_workbook
except ImportError as exc:
    raise SystemExit("Missing openpyxl. Install it in the local Python environment before importing.") from exc

ROOT = Path(__file__).resolve().parents[1]
SOURCE = ROOT / "data/source/Inisiatif_SCIP2030_MBIP_Portal.xlsx"
OUTPUT = ROOT / "config/scip_initiatives.json"
CATEGORY_CODES = {"SG", "SE", "SP", "SL", "SM", "SEnv", "SD"}
STATUSES = {"Telah dilaksanakan", "Sedang dilaksanakan", "Belum dilaksanakan"}
STATUS_CODES = {"selesai", "dalam_pelaksanaan", "belum_bermula"}
STATUS_CODE_BY_LABEL = {
    "Telah dilaksanakan": "selesai",
    "Sedang dilaksanakan": "dalam_pelaksanaan",
    "Belum dilaksanakan": "belum_bermula",
}
DETAIL_MODES = {"butiran_penuh", "senarai_status"}


def table(sheet, header_row=1, first_data_row=2):
    headers = [cell.value for cell in sheet[header_row]]
    while headers and headers[-1] is None:
        headers.pop()
    if len(headers) != len(set(headers)) or any(not value for value in headers):
        raise ValueError(f"{sheet.title}: header kosong atau berganda")
    return [dict(zip(headers, row)) for row in sheet.iter_rows(min_row=first_data_row, max_col=len(headers), values_only=True)
            if any(value is not None for value in row)]


def split_list(value):
    return [part.strip() for part in str(value).split(";") if part.strip()] if value else []


def main():
    if not SOURCE.is_file():
        raise SystemExit(f"Workbook tidak dijumpai: {SOURCE}")
    book = load_workbook(SOURCE, data_only=True, read_only=True)
    for name in ("Portal", "Komponen", "Kategori"):
        if name not in book.sheetnames:
            raise SystemExit(f"Sheet wajib tiada: {name}")
    initiatives = table(book["Portal"])
    components = table(book["Komponen"])

    ids = [row["id"] for row in initiatives]
    slugs = [row["slug"] for row in initiatives]
    if len(ids) != len(set(ids)):
        raise SystemExit("Import dibatalkan: id inisiatif tidak unik.")
    if len(slugs) != len(set(slugs)):
        raise SystemExit("Import dibatalkan: slug inisiatif tidak unik.")
    for row in initiatives:
        if row["kategori_kod"] not in CATEGORY_CODES:
            raise SystemExit(f"{row['id']}: kategori_kod tidak sah: {row['kategori_kod']}")
        if row["status"] not in STATUSES or row["status_kod"] not in STATUS_CODES:
            raise SystemExit(f"{row['id']}: status/status_kod tidak sah.")
        if STATUS_CODE_BY_LABEL[row["status"]] != row["status_kod"]:
            raise SystemExit(f"{row['id']}: status dan status_kod tidak sepadan.")
        if row["paparan"] not in DETAIL_MODES:
            raise SystemExit(f"{row['id']}: paparan tidak sah: {row['paparan']}")
    known = set(ids)
    unknown = sorted({row["id_inisiatif"] for row in components} - known)
    if unknown:
        raise SystemExit("Import dibatalkan: komponen merujuk id yang tiada: " + ", ".join(unknown))
    status_totals = Counter(row["status"] for row in initiatives)
    category_totals = Counter(row["kategori_kod"] for row in initiatives)
    display_totals = Counter(row["paparan"] for row in initiatives)
    if len(initiatives) != 29 or len(components) != 50 or len(set(CATEGORY_CODES) & set(category_totals)) != 7:
        raise SystemExit("Import dibatalkan: jumlah bukan 29 inisiatif, 50 komponen dan 7 kategori.")
    if [status_totals[name] for name in ("Telah dilaksanakan", "Sedang dilaksanakan", "Belum dilaksanakan")] != [19, 6, 4]:
        raise SystemExit("Import dibatalkan: kiraan status bukan 19/6/4.")
    if [display_totals[name] for name in ("butiran_penuh", "senarai_status")] != [19, 10]:
        raise SystemExit("Import dibatalkan: kiraan paparan bukan 19/10.")
    expected_categories = {"SG": 7, "SE": 3, "SP": 1, "SL": 4, "SM": 6, "SEnv": 5, "SD": 3}
    if {code: category_totals[code] for code in expected_categories} != expected_categories:
        raise SystemExit("Import dibatalkan: pecahan kategori tidak sepadan dengan data yang dijangka.")

    component_map = {identifier: [] for identifier in ids}
    for row in components:
        component_map[row["id_inisiatif"]].append({key: row[key] for key in ("jenis", "nama", "nilai", "unit", "catatan")})

    records = []
    for row in sorted(initiatives, key=lambda item: item["susunan"]):
        item = dict(row)
        item["ciri_utama"] = split_list(item["ciri_utama"])
        item["gambar_bukti"] = split_list(item["gambar_bukti"])
        item["komponen"] = component_map[item["id"]]
        records.append(item)

    categories = [row for row in table(book["Kategori"], 3, 4) if row["kod"] in CATEGORY_CODES]
    if len(categories) != 7 or {row["kod"] for row in categories} != CATEGORY_CODES:
        raise SystemExit("Import dibatalkan: sheet Kategori mesti mempunyai tujuh kod kategori yang sah.")

    payload = {"categories": categories, "initiatives": records}
    OUTPUT.write_text(json.dumps(payload, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
    counts = Counter(row["status"] for row in records)
    print(f"Import selesai: {len(records)} inisiatif, {len(components)} komponen; status {counts['Telah dilaksanakan']}/{counts['Sedang dilaksanakan']}/{counts['Belum dilaksanakan']}; output {OUTPUT.relative_to(ROOT)}")


if __name__ == "__main__":
    try:
        main()
    except (KeyError, ValueError) as error:
        print(f"Import dibatalkan: {error}", file=sys.stderr)
        raise SystemExit(1)
