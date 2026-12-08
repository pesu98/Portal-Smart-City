# MBIP 2025 hybrid catalogue

## Source and ownership

The reviewed workbook is `Rumusan_Indikator_Bandar_Pintar_MBIP_2025.xlsx`. Its confirmed assessment is **Level 1 / 2025**, independently of the source title mentioning Level 2. No translation was generated.

`config/workbook_indicators.php` contains 10 indicator masters: number, English name, main/secondary domains, ISO category, department, reference, original Malay meaning and internal Catatan.

`config/workbook_initiatives.php` contains all **51 original associations**, keyed by exact string IDs (including `1.1` and `1.10`). It retains indicator number/name, initiative domain, Malay name/description, agency, type, historical 2025 scale, original platform, calculation role, cross-reference, unique flag and the previously reviewed canonical mapping. **46** entries are explicitly unique. No fuzzy matching or additional merging is performed.

Both configs include source SHA-256 and assessment identity. `MasterCatalog` projects static fields only when the imported workbook hash, evaluation year and actual rating-level number match. Database primary keys are not assumed to be level numbers. A different workbook revision falls back to its imported master text until a matching static catalogue is reviewed/exported, rather than silently inheriting stale text. Existing translated database fields remain available.

## Database-driven information

The existing private `workbook_staging` connection remains authoritative for numerator, denominator, their units, calculated and reported percentages, calculation type, Semakan, verification state, current-source/publication flags, verified URLs, supporting tables, issue records and resolutions. These are not exported into indicator master configuration.

Calculated and reported percentages remain separate, including indicator 8's reported precision. Indicator 10 remains **direct coverage**, with population as context, not a divisor. The existing `WorkbookPayload` decimal calculation and validation remain unchanged.

All **11 supporting blocks** and **11 internal data issues** already exist in staging and matched the reviewed JSON, including original cells and notes. The 12 support-to-indicator links include shared blocks. No blocks were invented, records overwritten or migrations run.

## Presentation and publication

- `IndicatorList` applies existing publication gates, then projects master fields for lists and Ratings.
- `IndicatorDetail` uses that read-only projection and exact association IDs for static text. Its Blade/CSS and displayed detail content were not changed by this refactor.
- `/initiatives` shows canonical systems with an eligible published indicator association. Grouping affects presentation only: all 51 source links remain in config and DB. Cards use the initiative's own domain, not the indicator's main domain. Existing filters, load-more and card styles are reused. Non-ParkMax links open the associated indicator(s); the existing ParkMax route remains available.
- `INITIATIVES_SOURCE=dummy|workbook` is independent of the existing three module flags. The old catalogue remains in `config/initiative_samples.php`. This installation uses `workbook` for all four modules; example defaults remain `dummy` for installations without staging data.
- Operating badges use the existing owner-approved Active list. They are not inferred from calculation roles or percentages.

Source totals: **10 indicators / 51 associations / 46 unique initiatives / 6 primary domains**. Smart People has zero main indicators but two initiative entries. All seven domain assignments are preserved.

The public subset remains **9 indicators / 47 associations / 43 unique systems**. Indicator 9 is held for its unresolved **92 vs 34** High-priority issue. Indicator 1's approved measurement remains public while OSC association `1.1` stays hidden. Its cross-reference to `2.1–2.4` is not converted into a guessed single canonical system. All ten indicators remain available to authenticated review.

## Ratings review

Existing routes are unchanged:

- Public `/ratings?level=1`: `RatingController` → shared Ratings view/workbook panel. Eligible actual calculated/reported measurements, without internal notes.
- Private `/admin/workbook/ratings?level=1`: `WorkbookPreviewController` → same controller/view in preview mode. Existing authentication, inactivity middleware and private/no-store/noindex headers stay in force.

`RatingReview` joins `data_issues` through `data_issue_indicator` to scoped record IDs. Each of the ten records shows separate percentages, verification, original Semakan, publication hold, Catatan and expandable issue/resolution text. Public Ratings never receives this review payload.

Neither workbook nor database supplies an overall rating score, achieved/in-progress assessment decision, confirmed targets, K1–K3 evidence results or multi-year trend. Semakan/issue notes are validation information, not ratings. Absent results stay pending; sample 88% is not substituted into workbook mode.

Other discrepancies are retained: indicator 3 calculates 58.66% but reports 58.77%; indicator 8 calculates 91.23% but reports 91.235%. All 11 issue records remain available to internal review. Named platforms without verified URLs have not been turned into guessed external links.

## Verification performed

- Original Excel master text/IDs matched the reviewed JSON; cached formulas were populated and payload reconciliation passed.
- All 10 measurements and units matched database/JSON. All 51 static associations and their domains were preserved; canonical source count remains 46.
- All 19 Indicator Details main sections (9 public plus 10 private) were byte-identical before/after. The complete staging data snapshot was unchanged.
- Workbook, Ratings and relevant News/Gallery/login/session regression checks passed. Legacy sample Ratings tests now explicitly select dummy mode, independently of local environment flags.
- Browser checks at 1440, 768 and 390 pixels passed: keyboard filters, search, load-more, empty results, private review disclosures, light/dark mode and no horizontal overflow/runtime errors. Without JavaScript all 43 published initiative cards remain readable.

## Updating and reverting

The existing Excel → reviewed JSON → validation → staging → review/publish workflow stays intact. Do not rerun import against published staging: its existing guard requires a separately reviewed revision.

Validate without DB writes:

```shell
php artisan indicators:import path/to/reviewed.json --level=1 --year=2025 --dry-run
php artisan indicators:export-master path/to/reviewed.json --level=1 --year=2025 --dry-run
```

After reviewing static changes, generate both master configs (no DB writes):

```shell
php artisan indicators:export-master path/to/reviewed.json --level=1 --year=2025
php artisan config:clear
```

Review the config diff before deployment. This command replaces only the two static config files; it cannot publish, resolve issues or change measurements. Approved revisions and publication still use the commands/guards in `workbook-import.md`.

To switch a module back, set its source flag to `dummy` and clear config cache. To revert just the master projection, restore the two configs/code from version control; absent or mismatched catalogue provenance uses stored DB master data. No schema rollback is needed. Do not delete staging or roll back a published batch for this refactor.

## Changed files

Created:
- `app/Console/Commands/ExportWorkbookMaster.php`
- `app/Services/Workbook/MasterCatalog.php`, `InitiativeList.php`, `RatingReview.php`
- `config/workbook_indicators.php`, `workbook_initiatives.php`, `initiative_samples.php`
- `resources/views/partials/workbook/initiative-cards.blade.php`, `rating-review.blade.php`
- `docs/workbook-hybrid.md`

Updated:
- `app/Services/Workbook/IndicatorList.php`, `IndicatorDetail.php`
- `app/Http/Controllers/PortalController.php`, `RatingController.php`
- `config/workbook.php`, `.env` (new module flag only), `.env.example`
- `resources/views/pages/initiatives.blade.php`
- `resources/views/partials/workbook/rating-panel.blade.php`
- `tests/Feature/WorkbookDetailsRatingsTest.php`
- `tests/Feature/RatingsTest.php` (explicit sample-mode isolation and current header assertion)
- `docs/workbook-import.md`

No routes, authentication, News/Gallery, schema or Indicator Details templates/styles changed for this task.
