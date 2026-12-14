from __future__ import annotations

import json
from pathlib import Path

from openpyxl import load_workbook


ROOT = Path(__file__).resolve().parents[1]
SOURCE = ROOT / "Portal-Glossary-English-Bahasa-Melayu.xlsx"
OUTPUT = ROOT / "public" / "data" / "portal-glossary.json"


def main() -> None:
    if not SOURCE.exists():
        raise SystemExit(f"Glossary workbook not found: {SOURCE}")

    workbook = load_workbook(SOURCE, read_only=True, data_only=True)
    worksheet = workbook["English - BM"]
    rows = worksheet.iter_rows(values_only=True)
    headers = next(rows, None)

    if headers is None or tuple(str(value).strip() for value in headers[:3]) != (
        "Kategori",
        "English",
        "Bahasa Melayu",
    ):
        raise SystemExit("Expected columns: Kategori, English, Bahasa Melayu")

    entries = []
    for row_number, row in enumerate(rows, start=2):
        category, english, malay = (row[:3] + (None, None, None))[:3]
        if not any(value is not None and str(value).strip() for value in (category, english, malay)):
            continue
        if any(value is None or not str(value).strip() for value in (category, english, malay)):
            raise SystemExit(f"Incomplete glossary entry at row {row_number}")
        entries.append(
            {
                "category": str(category).strip(),
                "en": str(english).strip(),
                "ms": str(malay).strip(),
            }
        )

    OUTPUT.parent.mkdir(parents=True, exist_ok=True)
    OUTPUT.write_text(
        json.dumps(entries, ensure_ascii=False, indent=2) + "\n",
        encoding="utf-8",
    )
    print(f"Exported {len(entries)} English-BM entries to {OUTPUT.relative_to(ROOT)}")


if __name__ == "__main__":
    main()
