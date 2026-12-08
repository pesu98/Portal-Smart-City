# Ratings assessment references

The `/ratings` overview now renders four expandable criteria for each level using
`config/rating_requirements.php`. Native HTML details work without JavaScript;
the existing level selector still handles keyboard selection, query strings and
browser history. No routes, database tables, imports or publication rules changed.

## Data boundaries

- The owner's corrected matrix (17 November 2026) defines the reference weights:
  L1 20/10/20/50 (10 indicators), L2 20/10/20/50 (35),
  L3 5/5/20/70 (63), L4 20/10/20/50 (85).
- Criterion names are stored per level, with Malay headings and English summaries.
  Level 3 retains the owner's 63-indicator scope and its source-discrepancy note;
  Putrajaya's local system count is not used in the MBIP command-centre heading.
- English paraphrases of external guidance are labelled as references, not approved
  MBIP rules. Criterion names retain their Malay labels. Workbook text is unchanged.
- Real measurements and private reviews still come from the existing workbook
  services. Reference guidance never calculates scores or changes publication.
- Sample assessment records remain in `config/ratings.php` behind the existing
  module source flag. Their calculated sample summary remains separate.
- Indicator Details templates and their data retrieval are untouched.

## Sources and verification

Checked 17 November 2026:

- [Level 1](https://smart.putrajaya.my/ms/rating/t1/)
- [Level 2](https://smart.putrajaya.my/ms/rating/t2/)
- [Level 3](https://smart.putrajaya.my/ms/rating/t3/)
- [Level 4](https://smart.putrajaya.my/ms/rating/t4/)
- [Level 3 governance evidence](https://smart.putrajaya.my/ms/rating/t3/k2/)
- [Level 3 command-centre evidence](https://smart.putrajaya.my/ms/rating/t3/k3/)

The corrected weights now match the four level pages. Resolve the Level 3
indicator-count discrepancy against current assessment guidelines before treating
the scope as MBIP-approved. Putrajaya's system
inventory, awards, achievement dates and operational claims are not MBIP evidence.

MBIP criterion scores, evidence acceptance and overall completion remain
unconfirmed. This work does not clear any workbook publication hold.

## Files for this change

- `config/rating_requirements.php`: new reference content and provenance.
- `config/ratings.php`: future-level introductions acknowledge available guidance.
- `app/Http/Controllers/RatingController.php`: passes reference data beside results.
- `resources/views/pages/ratings/show.blade.php`: reference indicator counts on tabs.
- `resources/views/partials/ratings/requirements.blade.php`: shared accordion cards.
- `resources/views/partials/ratings/panel.blade.php`: reference integration and pending results.
- `resources/views/partials/workbook/rating-panel.blade.php`: same reference integration; actual measurements retained.
- `public/css/ratings.css`: scoped styling using existing portal tokens.
- `tests/Feature/RatingsTest.php`, `tests/Feature/WorkbookDetailsRatingsTest.php`: reference and actual-data regression coverage.
- This document.

No migration or dependency installation is needed. On a deployment with cached
configuration/views, run `php artisan config:clear` and `php artisan view:clear`.
