# News administration

The News List, Add News and Edit News pages use a separate admin layout based on the supplied **Admin – Add News** mockup. The existing public layout and CSS are unchanged. The public `/news` page now reads the `news` table, newest `news_date` first, with descending IDs as a tie-breaker.

## Start and sign in

Start MySQL in XAMPP. From PowerShell:

```powershell
cd C:\xampp\htdocs\smart-iskandar-puteri
php artisan admin:create
php artisan serve
```

The first command interactively asks for the administrator's name, email and password. Password input is hidden, confirmation is required, and passwords need at least 12 characters with letters and numbers. Existing email addresses are rejected; the command does not overwrite users.

Open `http://127.0.0.1:8000/admin/news`; guests are redirected to `/admin/login`. No default administrator or password is supplied. There is no public registration. In this phase the existing `users` table is reserved for trusted administrator accounts, and any authenticated user has access to News management. Before adding non-admin user accounts, introduce role-based authorization.

The public navbar profile icon opens the centered Select Login modal. **Portal Admin** links to the dedicated `GET /admin/login` page; System Admin remains disabled. The split-screen page submits to the existing `POST /admin/login` controller. Failed attempts return to that page with errors and the identity preserved; passwords are never flashed. Successful authentication regenerates the session and redirects to `/admin` (currently forwarding to the News List). Authenticated users visiting the login page also redirect to `/admin`. No password-reset link is shown because reset routes are not configured.

The selector retains Tab focus trapping, Escape/backdrop/close dismissal, scroll restoration and reduced-motion support. Password visibility and Remember Me now live on the dedicated login page. Remember Me uses Laravel's existing remember-token mechanism. `POST /admin/logout` clears authentication, invalidates the session, regenerates the CSRF token and redirects to `/admin/login`.

`php artisan storage:link` has already been run successfully. On this Windows installation, `public/storage` is a junction targeting `storage/app/public`. On a fresh deployment run:

```powershell
php artisan migrate
php artisan storage:link
```

No database migrations or schema changes were added in this phase. The existing non-nullable URL column stores an empty string when the optional URL is omitted. No draft functionality was introduced.

## Routes and controller methods

| Method | URL | Route name | Controller method |
| --- | --- | --- | --- |
| GET | `/admin/news` | `admin.news.index` | `Admin\NewsController@index` |
| GET | `/admin/news/create` | `admin.news.create` | `Admin\NewsController@create` |
| POST | `/admin/news` | `admin.news.store` | `Admin\NewsController@store` |
| GET | `/admin/news/{news}/edit` | `admin.news.edit` | `Admin\NewsController@edit` |
| PUT/PATCH | `/admin/news/{news}` | `admin.news.update` | `Admin\NewsController@update` |
| DELETE | `/admin/news/{news}` | `admin.news.destroy` | `Admin\NewsController@destroy` |
| GET | `/admin/login` | `login` | `Admin\SessionController@create` |
| POST | `/admin/login` | `admin.login.store` | `Admin\SessionController@store` |
| POST | `/admin/logout` | `admin.logout` | `Admin\SessionController@destroy` |
| ANY | `/admin` | `admin.home` | Redirect to `/admin/news` |
| GET | `/news` (existing route updated) | `news` | `PublicNewsController@index` |

The `/news.php` legacy redirect is preserved. All management routes require authentication. Forms include CSRF protection, login attempts are rate limited, and sign-in/sign-out regenerate or invalidate the session. Gallery and dashboard sidebar entries are inactive placeholders for later phases.

## Form rules and image lifecycle

| Field | Server validation |
| --- | --- |
| Title | Required string, maximum 120 characters |
| Date | Required, valid `Y-m-d` date |
| Image | Required on create; optional replacement on edit; valid JPEG, PNG or WebP image; maximum 10240 KB |
| External URL | Optional string, maximum 255 characters, valid HTTP/HTTPS URL |

The title has a live counter. Image selection supports browsing, dropping one file, preview, filename, dimensions and size. Removing an unsaved selection restores the existing image on Edit. A browser cannot repopulate a file input after a validation redirect, so the form retains text/date/URL values and asks the user to reselect any new file. The currently saved image remains intact on failed validation.

Images are stored with generated filenames on Laravel's `public` disk under `storage/app/public/news`. Only relative paths such as `news/generated-name.jpg` are saved in `news.image`. The generated storage URL is used by admin thumbnails and public News cards. Existing `images/...` portal asset paths can also be displayed.

Replacement saves the new file and database change before removing the old file. Failed database saves clean up the newly uploaded file. Deletion removes the row then its unused stored image. Cleanup is restricted to managed `news/filename.jpg|jpeg|png|webp` paths; shared image paths referenced by another news record and files outside that directory are preserved.

External links are escaped, restricted to HTTP/HTTPS, and open with `noopener noreferrer`. Records without URLs display as news cards without a destination link. No existing hardcoded example articles were automatically imported. The database currently has no news records; its empty state is shown until the first article is added. The public page retains its carousel, filters and pagination, including safe handling of zero or one featured article.

## Files created

- `app/Http/Controllers/Admin/NewsController.php` — CRUD, title search, date sort, pagination and managed-file cleanup.
- `app/Http/Controllers/Admin/SessionController.php` — administrator sign-in and sign-out.
- `app/Http/Controllers/PublicNewsController.php` — database-backed public News data.
- `app/Http/Requests/Admin/NewsRequest.php` — create/update validation and field messages.
- `app/Console/Commands/CreateAdmin.php` — interactive account provisioning.
- `resources/views/layouts/admin.blade.php` — sidebar, header, profile and admin shell.
- `resources/views/components/admin/icon.blade.php` — shared local SVG icons.
- `resources/views/admin/news/index.blade.php` — list, filters, pagination and delete dialog.
- `resources/views/admin/news/form.blade.php` — shared Add/Edit form, information cards and preview dialog.
- `resources/views/admin/auth/login.blade.php` — administrator sign-in form.
- `public/css/admin-news.css` — isolated admin styling and responsive layout.
- `public/js/admin-news.js` — counter, image selection, preview and confirmation dialogs.
- `tests/Feature/NewsAdminTest.php` — News CRUD, access, uploads, validation and public integration tests.
- `docs/NEWS-ADMIN.md` — these setup and implementation notes.
- `public/storage` — Laravel public storage junction (generated by `storage:link`).

## Files changed

- `app/Models/News.php` — storage image URL and safe external URL accessors; existing fillable fields/casts retained.
- `routes/web.php` — protected admin routes, session routes and updated public News action.
- `resources/views/pages/news.blade.php` — database records, escaped image/link values, optional links and empty states within the existing layout.
- `public/js/news.js` — handle an empty carousel and hide controls when fewer than two stories exist.
- `tests/Feature/PortalMigrationTest.php` — isolated database setup now that the News route queries the database.

`.env`, database configuration, existing migrations, Gallery functionality and public portal CSS were not modified.

## Verification

```powershell
php artisan test --compact
node --test tests/Frontend/*.test.cjs
node --check public/js/admin-news.js
node --check public/js/news.js
php artisan route:list --path=admin
```

Verification completed: 68 PHP tests (851 assertions) and 21 existing frontend regression tests passed. Feature tests use in-memory SQLite and fake file storage; no test administrator or news record remains in XAMPP MySQL. Live HTTP checks returned 200 for the login page, public News page and both admin assets, and management correctly redirected unauthenticated access to login. The Windows storage junction was verified.

No browser is connected to the automation environment. Manually verify the final appearance against the mockup at desktop and mobile widths, font loading, the native date picker, drag-and-drop, image dimensions/preview/removal, keyboard focus in dialogs, delete confirmation and opening external links. The markup and backend requests were tested, but these browser interactions have not been visually verified.


## Dedicated login page (October 2026)

The optional unique `users.username` column supports email or username login without treating display names as credentials. Existing accounts can continue using email. The form retains the `email` request key for compatibility with the existing endpoint, but it accepts either identity.

Run `php artisan migrate` on other installations. To create a trusted admin interactively, run `php artisan admin:create --username=portal.admin` (omit the option for email-only login). Passwords are entered privately at the prompt. No default admin or password is created.

Dedicated styling: `public/css/admin-login.css`; password toggle: `public/js/admin-login.js`; view: `resources/views/admin/auth/login.blade.php`. Portal and News admin styles are unchanged. Existing web session/CSRF middleware, auth protection on admin content routes, and POST login throttle remain in use.

Automated checks: `php artisan test --compact` and `node --test tests/Frontend/*.test.cjs`. Browser visual verification is still needed at desktop and mobile widths, including logos, externally loaded fonts, error states and keyboard focus.

Files created for this update:
- `database/migrations/2026_10_14_120000_add_username_to_users_table.php` — optional unique username.
- `public/css/admin-login.css` — isolated responsive split-page design.
- `public/js/admin-login.js` — accessible password visibility toggle.
- `tests/Feature/PortalAdminLoginTest.php` — dedicated page, both identity types, error preservation, authenticated redirect and username creation tests.
- `tests/Frontend/admin-login.test.cjs` — password visibility test.

Files changed for this update:
- `app/Http/Controllers/Admin/SessionController.php` — accepts email or username using the existing guard; redirects authenticated visitors away from login.
- `app/Models/User.php` — fillable username.
- `app/Console/Commands/CreateAdmin.php` — optional validated `--username` argument.
- `resources/views/admin/auth/login.blade.php` — standalone login screen matching the supplied mockup.
- `resources/views/partials/profile-login.blade.php` — Portal Admin now links to the login page; removes the inline form.
- `public/css/profile-login.css` — removes obsolete inline-form styles.
- `public/js/profile-login.js` — preserves selector accessibility and removes inline authentication handlers.
- `tests/Feature/PortalMigrationTest.php` — verifies the modal links to the dedicated page across public pages.
- `tests/Feature/ModalAuthenticationTest.php` — adjusts missing-identity validation for username support; existing endpoint/session tests retained.
- `tests/Frontend/profile-login.test.cjs` — retains selector interaction checks; removes superseded inline-login tests.
- `docs/NEWS-ADMIN.md` — updated flow, setup and file inventory.

No route definitions, public portal styles or News/Gallery admin views were changed for this update. Verification: existing 73 PHP tests (1,026 assertions), six new dedicated-page tests (54 assertions), and all 27 frontend tests passed. The username migration was applied to the configured XAMPP MySQL database.


## News publisher/source

Add/Edit News now includes an optional News Source field (maximum 100 characters), with publisher suggestions and custom text support. Source is stored in the nullable `news.source` column by migration `2026_10_14_130000_add_source_to_news_table.php`. Existing rows remain without a badge until an editor supplies a source. The source appears in the admin list/preview and featured, side and grid cards on the public News page. Public keyword searches also match the source. All output is escaped.

The source migration has been applied locally. Other installations should run `php artisan migrate`. Source CRUD, empty values, validation and escaped public output are covered by NewsAdminTest (24 tests, 235 assertions passed).
