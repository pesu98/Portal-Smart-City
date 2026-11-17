"""Read cached Excel values; emit a reviewable payload. Never edits the workbook.

python scripts/import-level2.py path/to/Level2_Indikator_11-35_Bandar_Pintar_MBIP_2025.xlsx
php artisan workbook:import-level2 storage/app/private/level2/payload.json --dry-run
"""
import argparse
from collections import Counter
from decimal import Decimal, ROUND_HALF_UP
import hashlib
import json
from pathlib import Path
import re
import openpyxl

ROOT = Path(__file__).resolve().parents[1]
DOMAINS = ['Governance', 'Economy', 'Living', 'People', 'Mobility', 'Environment', 'Infrastructure']


def number(value):
    return None if value is None else str(Decimal(str(value)))


def domain(value):
    assert value in ['Smart ' + d for d in DOMAINS], value
    return value.removeprefix('Smart ').lower()


def export(source, output):
    workbook = openpyxl.load_workbook(source, data_only=True)
    formulas = openpyxl.load_workbook(source, data_only=False)
    missing = [(s.title, c.coordinate) for s in formulas for row in s for c in row
               if c.data_type == 'f' and workbook[s.title][c.coordinate].value is None]
    assert not missing, f'Missing formula caches: {missing}'
    rows = [(i, r) for i, r in enumerate(workbook['Indikator'].values, 1)
            if i >= 5 and isinstance(r[0], int)]
    assert [r[0] for _, r in rows] == list(range(11, 36))
    assert workbook['Indikator']['L4'].value == 'Jenis Hasil'
    indicators = []
    for rowno, r in rows:
        assert r[2] == 'Level 2'
        percent = r[11].startswith('Peratus')
        multiplier = 100 if percent else 100000 if '100,000' in r[11] else 1000 if '1,000' in r[11] else 1
        calc_type = 'direct_percentage' if r[8] == 'liputan (%)' else 'source_zero' if r[0] == 19 and r[7] == r[9] == 0 else 'ratio'
        n, d, cached = Decimal(str(r[7])), Decimal(str(r[9])), Decimal(str(r[12]))
        expected = n if calc_type == 'direct_percentage' else Decimal(0) if calc_type == 'source_zero' else n / d * (1 if percent else multiplier)
        assert abs(expected - cached) <= Decimal('0.000001'), f'Cache mismatch: {r[0]}'
        value = cached * (100 if percent else 1)
        reported = None if r[13] is None else Decimal(str(r[13])) * (100 if percent else 1)
        tolerance = Decimal(str(r[14])) * (100 if percent else 1)
        verification = 'not_reported' if reported is None else 'arithmetic_matches' if abs(value-reported) <= tolerance else 'mismatch'
        indicators.append(dict(number=r[0], name_en=r[1], start_level=2,
            primary_domain=domain(r[3]), secondary_domains=[] if r[4] in [None, '-'] else [domain(v.strip()) for v in r[4].split(';')],
            iso_category=r[5], source_department_ms=r[6], numerator=number(r[7]), numerator_unit_ms=r[8],
            denominator=number(r[9]), denominator_unit_ms=r[10], result_unit_ms=r[11], is_percentage=percent,
            calculated_value=str(value.quantize(Decimal('.01'), rounding=ROUND_HALF_UP)), reported_value=number(reported),
            cached_result=number(r[12]), calculation_type=calc_type, result_multiplier=str(multiplier),
            result_tolerance=str(tolerance), source_check_ms=r[15], verification_status=verification,
            initiative_count=r[16], iso_reference_ms=r[17], meaning_ms=r[18], internal_notes_ms=r[19],
            provenance=dict(sheet='Indikator', row=rowno, formula=formulas['Indikator'].cell(rowno, 13).value)))
    initiatives = []
    for rowno, r in enumerate(workbook['Inisiatif'].values, 1):
        if rowno < 5 or not r[0]:
            continue
        assert isinstance(r[0], str) and re.fullmatch(r'\d+\.\d+', r[0])
        assert r[1] in range(11, 36) and r[2] == 'Level 2'
        initiatives.append(dict(source_id=r[0], indicator_number=r[1], start_level=2, indicator_name_en=r[3],
            domain=domain(r[4]), name_ms=r[5], description_ms=r[6], agency_ms=r[7], type_ms=r[8], scale_ms=r[9],
            platform_ms=r[10], role=r[11], cross_reference_ms=r[12], source_unique=r[13] == 'Ya',
            alias_targets=re.findall(r'\d+\.\d+', r[12]) if r[12] and r[12].startswith('Sama dengan ') else [],
            provenance=dict(sheet='Inisiatif', row=rowno)))
    assert len(initiatives) == 81 and len({r['source_id'] for r in initiatives}) == 81
    assert sum(r['source_unique'] for r in initiatives) == 77
    for record in indicators:
        assert sum(r['indicator_number'] == record['number'] for r in initiatives) == record['initiative_count']
    # Keep original supporting cells and coordinates, including in-table notes. Private by default.
    support = []
    block = None
    for row in workbook['Data Sokongan']:
        text = row[0].value
        match = re.match(r'^Ind (\d+(?:\s*&\s*\d+)*) - ', text or '') if isinstance(text, str) else None
        if match:
            block = dict(source_key=f'row-{row[0].row}', title_ms=text,
                         indicator_numbers=[int(n) for n in re.findall(r'\d+', match[1])], cells=[], internal_notes=[])
            support.append(block)
        elif block and any(c.value is not None for c in row):
            block['cells'].append([dict(cell=c.coordinate, value=c.value) for c in row if c.value is not None])
    assert workbook['Ringkasan']['A5'].value == 25 and workbook['Ringkasan']['F5'].value == 81 and workbook['Ringkasan']['G5'].value == 77
    counts = Counter(r['primary_domain'] for r in indicators)
    for r in list(workbook['Ringkasan'].values)[16:23]:
        assert counts[domain(r[0])] == r[2]
    payload = dict(metadata=dict(schema_version=1, confirmed_level=2, evaluation_year=2025,
        source_file=source.name, source_sha256=hashlib.sha256(source.read_bytes()).hexdigest(), translated=False),
        indicators=indicators, initiatives=initiatives, supporting_data=support,
        summary=dict(indicators=25, associations=81, unique_initiatives=77, domains=dict(counts)))
    output.parent.mkdir(parents=True, exist_ok=True)
    output.write_text(json.dumps(payload, ensure_ascii=False, indent=2), encoding='utf-8')
    print(json.dumps(payload['summary'], ensure_ascii=False))
    print(f'{len(support)} supporting blocks; no missing formula caches. Payload: {output}')


if __name__ == '__main__':
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('source', type=Path, nargs='?', default=ROOT / 'data/source/Level2_Indikator_11-35_Bandar_Pintar_MBIP_2025.xlsx')
    parser.add_argument('--output', type=Path, default=ROOT / 'storage/app/private/level2/payload.json')
    args = parser.parse_args()
    export(args.source, args.output)
