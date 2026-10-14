# Smart City Iskandar Puteri — Laravel

The existing portal is now a Laravel 12 application in this same directory. Its PHP pages were converted to Blade; the portal's CSS, images, layout and existing interactive scripts were retained.

## Run on this Windows / XAMPP installation

Start **MySQL** in the XAMPP Control Panel. Then open PowerShell:

```powershell
Set-Location 'C:\xampp\htdocs\smart-iskandar-puteri'
php artisan serve
```

Open **http://127.0.0.1:8000**. Leave this terminal open; press Ctrl+C to stop.

PHP is already on PATH and resolves to XAMPP PHP. If a new terminal cannot find it:

```powershell
Set-Location 'C:\xampp\htdocs\smart-iskandar-puteri'
& 'C:\xampp\php\php.exe' artisan serve --host=127.0.0.1 --port=8000
```

No npm build is required for the current portal. Laravel serves the original static assets directly. Apache is not required for `artisan serve`.

## Already configured

- Laravel framework 12.69.3, installed with Composer 2.8.12, using XAMPP PHP 8.2.12.
- MySQL-compatible XAMPP MariaDB 10.4.32 at `127.0.0.1:3306`.
- Database: `smart_iskandar_puteri`; local username: `root`; password: blank, as confirmed for this installation.
- `.env` exists and the application key has been generated. Do not regenerate it for normal startup.
- `APP_URL=http://127.0.0.1:8000`; timezone `Asia/Kuala_Lumpur`.
- File sessions and cache; synchronous queues. The current portal does not need database tables, so no migrations or seeders were run.

## Where to edit the portal now

- Page content: `resources/views/pages/*.blade.php` (for example, `smart-people.blade.php`).
- Shared shell: `resources/views/layouts/portal.blade.php`.
- Navbar, footer, scripts, breadcrumbs and common cards: `resources/views/partials/`.
- Styles: `public/css/`.
- JavaScript: `public/js/`.
- Images: `public/images/`.
- Routes: `routes/web.php`; page controller: `app/Http/Controllers/PortalController.php`.

Use routes such as `/domains`, `/smart-people`, `/initiatives`, `/parkmax` and `/gallery`. Original `.php` links redirect to their matching routes. Selecting a domain still updates the browser URL, so refresh stays on the selected domain.

## Verification commands

```powershell
php artisan test
node --test tests/Frontend/domain-navigation.test.cjs
php artisan route:list --except-vendor
```

The automated checks cover all content pages, redirects, assets, domain counts, gallery markup and data, and domain navigation/history. They do not simulate every visual animation or fullscreen interaction in a real browser.

## Reinstall dependencies only when needed

The dependencies are already installed. For a fresh checkout, use this installation's Composer location:

```powershell
Set-Location 'C:\xampp\htdocs\smart-iskandar-puteri'
& 'C:\xampp\php\php.exe' -d extension=zip 'C:\ProgramData\ComposerSetup\bin\composer.phar' install
if (-not (Test-Path '.env')) {
    Copy-Item '.env.example' '.env'
    php artisan key:generate
}
php artisan optimize:clear
php artisan serve
```

The `-d extension=zip` option enables XAMPP's installed ZIP extension for Composer for that command only. No global PHP configuration was changed.

The database already exists on this computer. On a different local XAMPP installation with the same root credentials, create it without changing existing tables:

```powershell
& 'C:\xampp\mysql\bin\mysql.exe' --host=127.0.0.1 --port=3306 --user=root -e 'CREATE DATABASE IF NOT EXISTS smart_iskandar_puteri CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;'
```

## Optional XAMPP Apache URL

With Apache and MySQL running, `http://localhost/smart-iskandar-puteri/` redirects to `http://localhost/smart-iskandar-puteri/public/`. The root `.htaccess` protects private application folders and sends old project links into Laravel. Its RewriteBase is specific to this existing folder name. For a virtual host, set its document root directly to this project's `public` directory.

## Migration record

See [the exact file changes and reasons](docs/LARAVEL-MIGRATION.md) and [the machine-readable file manifest](docs/migration-files.json).

Original entry pages, shared includes, CSS and JS are retained locally in `.migration/original/`; the images were moved unchanged into `public/images/`. This local backup and `.env` are excluded from Git.

Existing limitations retained: the account icon points to `login.php`, but the original project did not contain a login page or authentication implementation. Existing sample indicator/award/dashboard data and external CDN dependencies remain as before. No new authentication system or database-backed content management was invented during migration.
