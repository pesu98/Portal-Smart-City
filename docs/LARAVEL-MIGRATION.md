# Laravel migration record

Completed 13 October 2026 in the existing project directory. No redesign was performed.

## Environment and database

Composer 2.8.12 was already installed; PHP resolves to C:\xampp\php\php.exe (8.2.12). Laravel was not present in this project. Composer created a Laravel 12 scaffold, which was integrated into this root; the installed framework is 12.69.3. Laravel 12 supports PHP 8.2 ([official requirements](https://laravel.com/docs/12.x/deployment)). The global Laravel installer is not required.

The user started XAMPP MySQL and confirmed root with no password. The smart_iskandar_puteri database was created with utf8mb4 using CREATE DATABASE IF NOT EXISTS. The Laravel PDO connection was verified against XAMPP MariaDB 10.4.32. No migrations, seeders or table changes were needed: the original portal uses PHP arrays and browser-side data. File sessions/cache and synchronous queues keep the pages independent of framework database tables. The generated APP_KEY remains only in the ignored .env file.

## Implementation

Nineteen existing content pages became Blade views. The twentieth PHP entry, domain-indicators.php, was a redirect dispatcher and is now handled in the controller. Routes preserve old PHP bookmarks with redirects and retain query strings; the original index.html URL opens the current homepage. The original inline scripts, layout classes and IDs were retained, including the main + script relationship needed by the animated domain loader.

All static files were moved into public/. The only JavaScript adaptation changes breadcrumb URL matching in the domain transition loader. Its pushState/popstate behavior still supports refresh, browser Back/Forward and in-page anchors. CSS and images were not redesigned or altered. Static links use asset(), existing page links resolve through named Laravel routes, and file timestamps use public_path(). The old global PHP breadcrumb and ParkMax phone functions are now reusable Blade partials.

The old project URL under XAMPP Apache redirects into public/. The root .htaccess denies access to private Laravel directories and dotfiles. No XAMPP php.ini or Apache global configuration was changed. Composer downloads used the already-installed PHP ZIP extension with a command-level -d option.

## Verification and limits

- 19/19 content routes returned HTTP 200 through php artisan serve on 127.0.0.1:8000.
- Laravel tests: 45 passed, 630 assertions.
- Node navigation tests: 16 passed, covering all seven domains at root and XAMPP subdirectory URLs, anchors, failed fetches and modified clicks.
- Original/migrated HTML element order, classes and IDs matched on every content page.
- All original inline scripts matched before the targeted missing-image data repair.
- Every CSS/image asset checksum is unchanged. Other JS files are unchanged; domain-transition.js has the documented route adaptation.
- XAMPP public-page access and old-URL redirects were checked; .env and local source backups returned 403 through Apache.
- No connected browser was available for a visual/fullscreen/animation interaction check. HTTP, markup and automated checks are not a substitute for that visual review.

Two pre-existing references to the absent hero-governance.jpg asset (News and Gallery) were corrected to the existing hero-gov.jpg. No login.php page or authentication implementation existed; the account link is retained and remains an existing limitation. Existing sample figures/content and external Bootstrap, icons and fonts remain as before.

## Run commands

See [README.md](../README.md) for exact PowerShell commands. Normal startup is:

```powershell
Set-Location 'C:\xampp\htdocs\smart-iskandar-puteri'
php artisan serve
```

Open http://127.0.0.1:8000. Start MySQL in XAMPP for database access. Apache and npm are not required for artisan serve.

## Original file mapping

Every original file is listed below. PHP sources/includes and CSS/JS snapshots are preserved in .migration/original; images were moved unchanged to public/images. .migration/original-manifest.json records the original SHA-256 values. The backup is local and ignored by Git.

| Original | Laravel destination | Reason |
|---|---|---|
| about.php | resources/views/pages/about.blade.php | Preserve page data, markup, inline scripts and design; use a shared Blade layout, public_path(), asset() and Laravel page links. |
| achievements.php | resources/views/pages/achievements.blade.php | Preserve page data, markup, inline scripts and design; use a shared Blade layout, public_path(), asset() and Laravel page links. |
| dashboard.php | resources/views/pages/dashboard.blade.php | Preserve page data, markup, inline scripts and design; use a shared Blade layout, public_path(), asset() and Laravel page links. |
| domain-indicators.php | app/Http/Controllers/PortalController.php | Move the old domain dispatcher into validated Laravel redirects, including Smart Governance. |
| domains.php | resources/views/pages/domains.blade.php | Preserve page data, markup, inline scripts and design; use a shared Blade layout, public_path(), asset() and Laravel page links. |
| gallery.php | resources/views/pages/gallery.blade.php | Preserve page data, markup, inline scripts and design; use a shared Blade layout, public_path(), asset() and Laravel page links. Repair the pre-existing missing hero-governance.jpg reference using the supplied hero-gov.jpg. |
| governance.php | resources/views/pages/governance.blade.php | Preserve page data, markup, inline scripts and design; use a shared Blade layout, public_path(), asset() and Laravel page links. |
| index.php | resources/views/pages/index.blade.php | Preserve page data, markup, inline scripts and design; use a shared Blade layout, public_path(), asset() and Laravel page links. |
| initiatives.php | resources/views/pages/initiatives.blade.php | Preserve page data, markup, inline scripts and design; use a shared Blade layout, public_path(), asset() and Laravel page links. |
| intelligent-traffic-light.php | resources/views/pages/intelligent-traffic-light.blade.php | Preserve page data, markup, inline scripts and design; use a shared Blade layout, public_path(), asset() and Laravel page links. |
| journey.php | resources/views/pages/journey.blade.php | Preserve page data, markup, inline scripts and design; use a shared Blade layout, public_path(), asset() and Laravel page links. |
| news.php | resources/views/pages/news.blade.php | Preserve page data, markup, inline scripts and design; use a shared Blade layout, public_path(), asset() and Laravel page links. Repair the pre-existing missing hero-governance.jpg reference using the supplied hero-gov.jpg. |
| parkmax.php | resources/views/pages/parkmax.blade.php | Preserve page data, markup, inline scripts and design; use a shared Blade layout, public_path(), asset() and Laravel page links. Extract the phone preview function into a reusable Blade partial. |
| smart-economy.php | resources/views/pages/smart-economy.blade.php | Preserve page data, markup, inline scripts and design; use a shared Blade layout, public_path(), asset() and Laravel page links. |
| smart-environment.php | resources/views/pages/smart-environment.blade.php | Preserve page data, markup, inline scripts and design; use a shared Blade layout, public_path(), asset() and Laravel page links. |
| smart-governance.php | resources/views/pages/smart-governance.blade.php | Preserve page data, markup, inline scripts and design; use a shared Blade layout, public_path(), asset() and Laravel page links. |
| smart-infrastructure.php | resources/views/pages/smart-infrastructure.blade.php | Preserve page data, markup, inline scripts and design; use a shared Blade layout, public_path(), asset() and Laravel page links. |
| smart-living.php | resources/views/pages/smart-living.blade.php | Preserve page data, markup, inline scripts and design; use a shared Blade layout, public_path(), asset() and Laravel page links. |
| smart-mobility.php | resources/views/pages/smart-mobility.blade.php | Preserve page data, markup, inline scripts and design; use a shared Blade layout, public_path(), asset() and Laravel page links. |
| smart-people.php | resources/views/pages/smart-people.blade.php | Preserve page data, markup, inline scripts and design; use a shared Blade layout, public_path(), asset() and Laravel page links. |
| index.html | .migration/original/index.html | Preserve the older standalone HTML source; /index.html routes to the active portal homepage. |
| includes/breadcrumb.php | resources/views/partials/breadcrumb.blade.php | Use reusable Blade templates instead of filesystem PHP includes. |
| includes/domain-initiative-cards.php | resources/views/partials/domain-initiative-cards.blade.php | Use reusable Blade templates instead of filesystem PHP includes. |
| includes/footer.php | resources/views/partials/footer.blade.php + resources/views/partials/scripts.blade.php | Use reusable Blade templates instead of filesystem PHP includes. |
| includes/header.php | resources/views/layouts/portal.blade.php + resources/views/partials/navbar.blade.php | Use reusable Blade templates instead of filesystem PHP includes. |
| css/about-governance.css | public/css/about-governance.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/about.css | public/css/about.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/achievements.css | public/css/achievements.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/breadcrumb.css | public/css/breadcrumb.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/dashboard.css | public/css/dashboard.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/domain-dashboard.css | public/css/domain-dashboard.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/domain-governance-hero.css | public/css/domain-governance-hero.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/domain-indicators.css | public/css/domain-indicators.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/domain-themes.css | public/css/domain-themes.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/domains.css | public/css/domains.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/filters.css | public/css/filters.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/gallery.css | public/css/gallery.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/governance-building.css | public/css/governance-building.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/governance-hologram.css | public/css/governance-hologram.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/governance-open-layout.css | public/css/governance-open-layout.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/governance.css | public/css/governance.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/home-partners.css | public/css/home-partners.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/home-scroll-story.css | public/css/home-scroll-story.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/indicator-detail.css | public/css/indicator-detail.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/indicator-layout.css | public/css/indicator-layout.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/initiatives.css | public/css/initiatives.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/journey.css | public/css/journey.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/news.css | public/css/news.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/page-heroes.css | public/css/page-heroes.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/parkmax.css | public/css/parkmax.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/smart-mobility.css | public/css/smart-mobility.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| css/style.css | public/css/style.css | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| js/about-scroll.js | public/js/about-scroll.js | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| js/achievements.js | public/js/achievements.js | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| js/back-to-top.js | public/js/back-to-top.js | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| js/dashboard.js | public/js/dashboard.js | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| js/domain-transition.js | public/js/domain-transition.js | Update breadcrumb matching for generated Laravel URLs; preserve selected-domain history and refresh. |
| js/filters.js | public/js/filters.js | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| js/gallery.js | public/js/gallery.js | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| js/governance-motion.js | public/js/governance-motion.js | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| js/home-partners.js | public/js/home-partners.js | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| js/home-scroll-story.js | public/js/home-scroll-story.js | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| js/home-section-fade.js | public/js/home-section-fade.js | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| js/initiatives-menu.js | public/js/initiatives-menu.js | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| js/initiatives.js | public/js/initiatives.js | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| js/journey.js | public/js/journey.js | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| js/navigation-dropdowns.js | public/js/navigation-dropdowns.js | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| js/news.js | public/js/news.js | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| js/page-heroes.js | public/js/page-heroes.js | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/1.jpg | public/images/1.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/2.png | public/images/2.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/3.png | public/images/3.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/4.png | public/images/4.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/5.jpg | public/images/5.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/6.jpg | public/images/6.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/buildingsvector.webp | public/images/buildingsvector.webp | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/bulanbintang.jpg | public/images/bulanbintang.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/dashboard-hero.jpg | public/images/dashboard-hero.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/domains-hero.webp | public/images/domains-hero.webp | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/domains-illustration.png | public/images/domains-illustration.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/domains.png | public/images/domains.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/economy-.png | public/images/economy-.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/economy-hero-green-transparent.png | public/images/economy-hero-green-transparent.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/economy-hero-transparent.png | public/images/economy-hero-transparent.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/economy-skyline.png | public/images/economy-skyline.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/economy.jpg | public/images/economy.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/environment-skyline.png | public/images/environment-skyline.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/governance-skyline.png | public/images/governance-skyline.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/government.png | public/images/government.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/header.jpg | public/images/header.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/hero-achievement.jpg | public/images/hero-achievement.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/hero-gov.jpg | public/images/hero-gov.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/hero-journey.jpg | public/images/hero-journey.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/infrastructure-skyline.png | public/images/infrastructure-skyline.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/infrastructure.jpg | public/images/infrastructure.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/iniatives-hero.png | public/images/iniatives-hero.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/Iskandar-Puteri.jpeg | public/images/Iskandar-Puteri.jpeg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/iskandarputeri.png | public/images/iskandarputeri.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/journey.jpg | public/images/journey.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/journeyhero.webp | public/images/journeyhero.webp | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/living-skyline.png | public/images/living-skyline.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/living.jpg | public/images/living.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/logo.jpg | public/images/logo.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/logo2.png | public/images/logo2.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/mbip.jpeg | public/images/mbip.jpeg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/mbpg.png | public/images/mbpg.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/miniature.jpg | public/images/miniature.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/mobility-skyline.png | public/images/mobility-skyline.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/people-skyline.png | public/images/people-skyline.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/people.jpg | public/images/people.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/se.jpg | public/images/se.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/sg.webp | public/images/sg.webp | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/sinf.jpg | public/images/sinf.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/sip.png | public/images/sip.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/sliv.jpg | public/images/sliv.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/sm.webp | public/images/sm.webp | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/smart economy.jpg | public/images/smart economy.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/smart environment.jpeg | public/images/smart environment.jpeg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/smart governance.webp | public/images/smart governance.webp | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/smart infrastructure.jpeg | public/images/smart infrastructure.jpeg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/smart living.jpeg | public/images/smart living.jpeg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/smart mobility.jpg | public/images/smart mobility.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/smart people.jpg | public/images/smart people.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/smart.jpg | public/images/smart.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/smart2.jpg | public/images/smart2.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/smart3.jpg | public/images/smart3.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/smart4.jpg | public/images/smart4.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/smart5.jpg | public/images/smart5.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/smart6.jpg | public/images/smart6.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/smartcity.jpg | public/images/smartcity.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/smartcitylogo.png | public/images/smartcitylogo.png | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/sme.jpg | public/images/sme.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/spp.jpg | public/images/spp.jpg | Serve the existing static asset from Laravel public; preserve its filename and contents. |
| images/traffic.jpeg | public/images/traffic.jpeg | Serve the existing static asset from Laravel public; preserve its filename and contents. |

## Added or configured application files

| File | Why |
|---|---|
| .env | Configure local XAMPP MySQL, file sessions/cache, URL, timezone and generated application key. Key is not published. |
| .env.example | Provide reproducible local environment defaults without an application key. |
| .gitignore | Exclude local secrets, dependencies, generated runtime files and the migration backup. |
| .htaccess | Protect private files and redirect old XAMPP project URLs into public/. |
| composer.json | Set portal metadata, autoload portal_url(), and run PHP-only development without forced migrations or npm. |
| composer.lock | Pin the installed Laravel/PHP dependency versions. |
| config/app.php | Use Asia/Kuala_Lumpur as the environment-configurable timezone. |
| routes/web.php | Register 19 content pages, named routes and original URL compatibility redirects. |
| app/Http/Controllers/PortalController.php | Render existing pages and validate legacy redirects. |
| app/Support/portal.php | Resolve existing local links to named Laravel routes while preserving anchors and query strings. |
| resources/views/layouts/portal.blade.php | Assemble the shared original document shell and page content. |
| resources/views/partials/navbar.blade.php | Reuse the original navigation and active states. |
| resources/views/partials/footer.blade.php | Reuse the original footer and back-to-top markup. |
| resources/views/partials/scripts.blade.php | Keep original shared scripts and initialize them after the page content. |
| resources/views/partials/breadcrumb.blade.php | Replace the global breadcrumb PHP function with a Blade partial. |
| resources/views/partials/domain-initiative-cards.blade.php | Reuse the common initiative cards with Blade includes. |
| resources/views/partials/parkmax-phone.blade.php | Replace the global phone function with a repeatable Blade partial. |
| tests/Feature/PortalMigrationTest.php | Regression coverage for page routes, redirects, assets, indicator lists and gallery data. |
| tests/Frontend/domain-navigation.test.cjs | Test domain URL/history behavior under artisan and XAMPP subdirectory URLs. |
| README.md | Exact Windows startup, dependency installation and verification commands. |
| docs/LARAVEL-MIGRATION.md | Explain migration decisions, verification results and every changed file. |
| docs/migration-files.json | Machine-readable mapping of original files and framework additions. |

## Additional standard Laravel scaffold files

These files were added by Composer, not copied from the portal. Default user/cache/job migration files are present but have not been executed. The welcome view and Vite starter assets are not used by portal routes. Vendor packages are recorded individually in composer.lock, not edited manually.

- .editorconfig
- .gitattributes
- app/Http/Controllers/Controller.php
- app/Models/User.php
- app/Providers/AppServiceProvider.php
- artisan
- bootstrap/app.php
- bootstrap/cache/.gitignore
- bootstrap/providers.php
- config/auth.php
- config/cache.php
- config/database.php
- config/filesystems.php
- config/logging.php
- config/mail.php
- config/queue.php
- config/services.php
- config/session.php
- database/.gitignore
- database/factories/UserFactory.php
- database/migrations/0001_01_01_000000_create_users_table.php
- database/migrations/0001_01_01_000001_create_cache_table.php
- database/migrations/0001_01_01_000002_create_jobs_table.php
- database/seeders/DatabaseSeeder.php
- package.json
- phpunit.xml
- public/.htaccess
- public/favicon.ico
- public/index.php
- public/robots.txt
- resources/css/app.css
- resources/js/app.js
- resources/js/bootstrap.js
- resources/views/welcome.blade.php
- routes/console.php
- storage/app/.gitignore
- storage/app/private/.gitignore
- storage/app/public/.gitignore
- storage/framework/.gitignore
- storage/framework/cache/.gitignore
- storage/framework/cache/data/.gitignore
- storage/framework/sessions/.gitignore
- storage/framework/testing/.gitignore
- storage/framework/views/.gitignore
- storage/logs/.gitignore
- tests/Feature/ExampleTest.php
- tests/TestCase.php
- tests/Unit/ExampleTest.php
- vite.config.js

## Generated local files

Composer generated vendor/ and its autoloader. Laravel generated package manifests in bootstrap/cache, compiled views, sessions and test caches under storage/framework, and logs under storage/logs. Temporary installation files and original HTML snapshots remain under the ignored .migration folder. None of these replace the editable portal source files listed above.
