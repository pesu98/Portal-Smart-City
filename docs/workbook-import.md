# MBIP workbook import — Phase C staging

## Scope and state

Branch: `audit/workbook-indicators-2025`.

The owner confirmed **Level 1, evaluation year 2025**. The workbook title says Tahap 2; both the original title and the owner's confirmation are recorded in `import_runs`. The level is an explicit import field, not inferred from the title. No translations or achievement statuses were generated.

Only staging is implemented. No routes, Blade, CSS, authentication, News or Gallery code was changed. Existing public pages retain their original dummy/editorial data. `config/workbook.php` reserves independent `INDICATORS_SOURCE`, `INDICATOR_DETAILS_SOURCE` and `RATINGS_SOURCE` switches, defaulting to `dummy`; **Phase D adapters are not implemented yet**, so setting a switch to `workbook` does not currently connect a public page.

## Storage and privacy

- Connection: `workbook_staging`, private SQLite at `storage/app/private/workbook/staging.sqlite`. The portal's default database connection is unchanged.
- Migration: `database/migrations/workbook_staging/2026_11_11_000000_create_workbook_staging_tables.php`. It lives in a nested directory and is run explicitly, not by normal top-level portal migrations.
- Reviewed JSON: `storage/app/private/workbook/review-2025.json`.
- Database-derived review: `storage/app/private/workbook/review-level-1-2025.md`.
- Independent workbook-to-database verification: `storage/app/private/workbook/verification-2025.json`.
- Append-only command log: `storage/app/private/workbook/import.log`.
- No workbook files, raw JSON, issue text, or SQLite databases are in `public/` or committed to Git.
- Internal issues have no HTTP route. Access is through the operator's console/private files; no new admin UI has been added.
- `Indicator` serialization uses an explicit public-field allowlist. Catatan, original Semakan, provenance and issue details are excluded. Public querying must use `published()` when the Phase D adapter is built.

## External conversion script

The converter is outside Laravel:

`C:/Users/User/AppData/Local/Temp/mbip-workbook-audit-2025/convert_workbook.py`

Keep a backup in your preferred external tools folder before clearing temporary files. It uses the existing bundled Python/openpyxl; nothing was installed. It does not edit or recalculate the workbook. It validates headers, formula caches, totals and domain counts, preserving source cell references, original text and precision.

```powershell
& 'C:/Users/User/.cache/codex-runtimes/codex-primary-runtime/dependencies/python/python.exe' -X utf8 `
  'C:/Users/User/AppData/Local/Temp/mbip-workbook-audit-2025/convert_workbook.py' `
  'C:/Users/User/Downloads/Rumusan_Indikator_Bandar_Pintar_MBIP_2025.xlsx' `
  'C:/xampp/htdocs/smart-iskandar-puteri/storage/app/private/workbook/review-2025.json' `
  --level 1 --year 2025
```

This converter's current review approval is Level 1 only. Other levels require confirmation and a new conversion approval; the database and Artisan importer store the explicit level as data. If source headers or ambiguous alias references change, conversion fails for review instead of guessing.

## Initialize, validate, import and review

Run from the Laravel project directory:

```powershell
& C:/xampp/php/php.exe artisan indicators:staging-init
& C:/xampp/php/php.exe artisan indicators:import storage/app/private/workbook/review-2025.json --level=1 --year=2025 --dry-run
& C:/xampp/php/php.exe artisan indicators:import storage/app/private/workbook/review-2025.json --level=1 --year=2025
& C:/xampp/php/php.exe artisan indicators:review --level=1 --year=2025
```

The dry-run has no database reads/writes; it writes an operational log only. Review the JSON/report before importing updated workbooks. The import uses one transaction and an explicit staging connection. All imported indicators, initiatives, associations and supporting blocks are unpublished. There is no automatic publishing command.

The current workbook yields:

- 10 indicators, 51 source associations, 46 unique-marked initiative entities.
- 11 source data issues with 14 indicator associations.
- 11 supporting blocks with 12 indicator associations (the inventory block belongs to both Indicators 6 and 7).
- 196 nonempty formula caches in the JSON.
- 50 mapped initiative associations and 1 unresolved association (`1.1`).

## Interpretation rules

- Exact decimal arithmetic uses the already-installed `brick/math` library. Numerator, denominator and percentage values are stored as decimal strings to preserve precision under SQLite as well as other databases.
- Indicators 1–9: numerator / denominator × 100, half-up to two decimal places.
- Indicator 10: `direct_percentage`, source numerator 1 = 100% coverage. Population 666,893 is retained as context, not used as a divisor.
- Reported percentages retain source precision. Comparison rounds both calculated and reported percentages half-up to two places. Indicators 3 and 8 are mismatches. The workbook's original tolerance check is retained privately, not overwritten.
- Missing inputs/zero denominator produce `data_pending`, never an invented zero result.
- Open issues mark otherwise arithmetically matching records `under_verification`. This is evidence review, not an achievement badge.
- Primary-domain totals: Governance 2, Economy 1, Living 2, People 0, Mobility 2, Environment 1, Infrastructure 2.
- `1.10` remains a text ID distinct from `1.1`.
- Four explicit aliases are retained as source associations linked to their canonical record: `1.8 -> 4.1`, `1.9 -> 8.1`, `1.14 -> 3.9`, `1.15 -> 3.1`.
- OSC `1.1 -> 2.1–2.4` is unresolved. It is not discarded or expanded into four links. Its original association fields remain intact.
- The 46 entities are the workbook's unique-marked candidates, not an assertion that all underlying systems are semantically distinct.
- Platform names stay text. Fully qualified HTTP(S) values are stored only as candidate URLs with `url_verified=false`; availability has not been checked. No URLs are invented for platform names.
- Supporting free-form notes are private and unpublished. Supporting table cells also need explicit review before any Phase D rendering.
- Indicator 9 has an open High issue (92 vs 34 signals). Model saves reject publication and the `published()` scope excludes it even if a bulk update bypassed model events. Unresolved mappings also block indicator publication.
- No assessment status, target, K1–K3 evidence, rating completion or general historical trend is inferred. The source Ind 7 installation history is not a city-wide indicator trend.

## Re-import and rollback

Indicator identity is `(rating_level_id, evaluation_year, number)`. Canonical initiative identity is `(rating_level_id, evaluation_year, source_id)` within this MBIP source namespace. Association identity preserves the source ID under its indicator.

Repeating the same JSON against the same staging state is a no-op and reuses the existing import ID. An updated workbook is upserted. Missing records remain stored with `in_current_source=false` and are reported; issues are not automatically cleared when absent. Unchanged source issues preserve manual resolutions; changed issue content or indicator links reopen them. Re-import refuses if any published staging records exist, requiring a separately approved revision workflow.

Every import retains before/after snapshots. To roll back the latest batch, use the ID printed by the importer:

```powershell
& C:/xampp/php/php.exe artisan indicators:rollback 2
```

Batch 2 is the current actual workbook import. Batch 1 was deliberately rolled back during staging verification. The rollback command restores the previous snapshot and retains the audit record. It refuses if a later import or manual review has changed the data, protecting subsequent edits. Back up the private staging database and JSON before moving machines. Do not run a portal-wide `migrate:rollback` to undo a workbook import.

## Files created/modified

Modified:
- `config/database.php` — dedicated private staging connection only.

Created:
- `config/workbook.php` — per-module source flags, all dummy by default.
- `database/migrations/workbook_staging/2026_11_11_000000_create_workbook_staging_tables.php` — staging tables only.
- `app/Services/Workbook/WorkbookPayload.php` — input validation, reconciliation and decimal calculations.
- `app/Services/Workbook/StagingImporter.php` — transactional import, canonical mapping, snapshots and rollback.
- `app/Models/Workbook/Indicator.php` — private-field protection and publication gates.
- `app/Console/Commands/InitializeWorkbookStaging.php`.
- `app/Console/Commands/ImportWorkbookIndicators.php`.
- `app/Console/Commands/ReviewWorkbookIndicators.php`.
- `app/Console/Commands/RollbackWorkbookImport.php`.
- `tests/Feature/WorkbookImportTest.php` — isolated in-memory staging tests; fixtures are tests only.
- `docs/workbook-import.md` — this operator guide.
- External converter and private review/staging/log artifacts listed above.

## Approval boundary

Phase C does not publish anything. Phase D's Indicators list has now been approved and connected for private review, scoped to Level 1, evaluation year 2025, indicator numbers 1–10. Indicator Details and Ratings still require their next module approvals. Publishing records also requires explicit approval; connecting a module does not itself approve publication.

## Phase D — Indicators list review

Sign in through the existing admin login, then open:

`http://127.0.0.1:8000/admin/workbook/indicators/governance#indicators-title`

Use the domain links in the private preview to review all seven domains. The same route accepts `economy`, `living`, `people`, `mobility`, `environment`, and `infrastructure`. These GET routes reuse existing admin authentication and inactivity middleware; they return private/no-store responses and noindex headers. No authentication logic was changed.

Primary-domain counts are Governance 2, Economy 1, Living 2, People 0, Mobility 2, Environment 1, Infrastructure 2. The preview includes unpublished records and generic verification labels, but never internal notes or issue details. Review those separately in the private Markdown report. Indicator 9 remains blocked from public exposure by the existing High-issue gate.

The public `INDICATORS_SOURCE` default remains `dummy`. Setting it to `workbook` connects the public lists to **published** records only; it does not publish anything. Until publication is separately approved, this would produce public empty states. Keep the default during review. `INDICATOR_DETAILS_SOURCE` and `RATINGS_SOURCE` are still reserved for their later adapters; those pages retain existing content. No new migration or package is required for this list step.

The list uses existing cards, search, ISO-category dropdown, breakpoints and dark styles. It displays calculated and separately reported measurements without invented achievement/target/progress labels. Coverage indicator 10 is shown as a direct percentage. Source English names and Malay descriptions are preserved; nullable translations are used only when present. No automatic translation is performed. Workbook cards do not link to the existing dummy traffic-light detail; real detail links await the next approved module.

Files added for this step:

- `app/Services/Workbook/IndicatorList.php` — scoped retrieval and publication filtering.
- `app/Http/Controllers/WorkbookPreviewController.php` — authenticated preview response.
- `resources/views/partials/workbook/indicator-list.blade.php` — shared list rendering.
- `tests/Feature/WorkbookIndicatorListTest.php` — isolation, scope, privacy, authentication and rendering tests.

Files updated for this step:

- `app/Http/Controllers/PortalController.php` and `routes/web.php` — source adapter and private preview route.
- `resources/views/pages/smart-{governance,economy,living,people,mobility,environment,infrastructure}.blade.php` — conditional list partial and matching hero counts; dummy branches retained.
- `config/workbook.php` and this guide — source flag documentation.

No CSS files, database records, News/Gallery, session handlers or public navigation changed in this step. To return public lists to their original source, set `INDICATORS_SOURCE=dummy` and run `php artisan config:clear` if configuration is cached. Unpublished staging data can remain intact.

Validation: all 17 workbook tests passed (201 assertions). Local Chrome checked all ten rendered percentages against the verified workbook values, search/category/reset behaviour, light/dark appearance and no horizontal overflow at 1440, 768 and 390 pixels. No runtime JavaScript errors occurred in that check. Browser checks used locally rendered views and cached Bootstrap assets with external font/icon requests disabled; authentication was covered by Laravel HTTP tests. QA output is ignored under `storage/app/private/video-inspection/workbook-*`.

## Verification performed

- 11 workbook import tests passed, 126 assertions, using an independent in-memory staging database.
- These cover decimal results, text ID identity (`1.1` versus `1.10`), validation failures, no-op re-import, snapshot rollback, changed-source updates, year separation, preserved reviews, safe candidate URLs and High-issue publication gates.
- HTTP tests compared the exact HTML before/after staging import for 11 public pages: Domains, seven domain pages, Ratings, Initiatives and the traffic-light indicator detail. All remained unchanged.
- Existing External News, Gallery publication, login and session tests: 26 passed initially; one strict session-countdown test expected 600 seconds but observed 598 after test execution delay. That isolated test passed on rerun. No authentication/session code or tests were changed.
- Two existing Ratings tests also passed, preserving Level 1's current sample summary and the future-level empty states.
- Independent Python/openpyxl/SQLite read-only comparison verified every imported indicator field, calculated and reported percentage, all 51 original association records, canonical references, source issue text/links and all supporting table cells/notes against the source workbook. Foreign-key checks passed; published count is zero.
- Re-importing the final reviewed JSON reused batch 2 without creating new data. The rollback command was also exercised on staging batch 1 before the final import.
