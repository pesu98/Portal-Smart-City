# Ratings pages

## Routes and data

- /ratings redirects to /ratings/level-1.
- /ratings/level-1 through /ratings/level-4 share RatingController and pages/ratings/show.blade.php.
- config/ratings.php holds level titles, publication status, criteria, weights, progress, evidence and indicators. Level 1 is Achieved as supplied by the portal owner. Its assessment numbers are separately labelled sample data. The controller computes weighted completion (87.5%, displayed as 88%), 3/4 completed criteria, 10/11 submitted evidence items and 9/12 achieved indicators.
- Levels 2–4 currently render a forthcoming-details view. To publish one, add its criteria/indicators under assessments and update its levels metadata. Use the same keys as Level 1; the layout, summaries and progression are shared. Keep the sample flag true for illustrative assessments and confirm programme wording before publishing official criteria.
- No database schema, admin or authentication changes. No external dependencies or compilation step.

## Reused portal components

layouts/portal, partials/navbar, footer, breadcrumb and existing sticky-navbar scripts; Inter; style.css palette tokens (--navy, --blue, --teal, --text, --muted, --line, --glass-shadow); Bootstrap container/breakpoints; section-pad, section-heading, eyebrow, solid-button, outline-button; domain-themes.css accent colours.

ratings.css scopes the new grids, rings, status chips and evidence presentation to this page. Footer markup is unchanged. The shared navbar gains Ratings while retaining Domains, and its long menu labels wrap. Shared dropdown selectors include Ratings; hover is limited to desktop to avoid conflicting with taps in the collapsed navigation.

## Reusable view partials

- partials/ratings/progression.blade.php
- partials/ratings/criterion.blade.php (including evidence checklist)
- partials/ratings/ring.blade.php

## Validation

php artisan test --compact tests/Feature/RatingsTest.php

Browser checks cover 1440/1200/390/320 px layouts, dropdown open/close, Level 2 CTA, sticky navbar, dark mode, 12 indicator rows and four criterion cards. The page needs no page-specific JavaScript and remains readable with reduced motion or JavaScript disabled.
