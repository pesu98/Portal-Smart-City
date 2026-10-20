# Gallery Admin module

The Gallery admin uses the existing authenticated admin layout, gallery_albums and gallery_images tables. The existing tables are reused. A later migration removes album-level sort_order; image-level sort_order is retained. Saved albums are immediately visible on the public Gallery page; there are no invented Draft/Hidden states.

## Usage
- Open Gallery ? Gallery Albums from the admin sidebar.
- Add Album now has two steps: Album Details & Cover, then Manage Images. Keep the same existing fields and click Next: Manage Images to save the album and continue.
- Upload photos on Manage Images. Review the pending previews and click Upload Images.
- Edit captions and order numbers, drag handles, or use the up/down buttons. Save Order saves both captions and ordering.
- Select photos for bulk deletion or use each photo's Delete action. Deletion requires confirmation.
- Preview opens the existing public Gallery viewer for that album. Empty albums display ?Photos coming soon? instead of opening an empty viewer.
- Admin and public albums sort by album_date descending (newest first). Photos sort by sort_order ascending, then id ascending.
- Without an uploaded cover, the first sorted photo is used. Empty albums use a neutral graphic.

## Routes (all admin routes use web + auth middleware)
| Method | URL | Named route |
|---|---|---|
| GET | /admin/gallery | admin.gallery.index |
| GET | /admin/gallery/create | admin.gallery.create |
| POST | /admin/gallery | admin.gallery.store |
| GET | /admin/gallery/{album}/edit | admin.gallery.edit |
| PUT/PATCH | /admin/gallery/{album} | admin.gallery.update |
| DELETE | /admin/gallery/{album} | admin.gallery.destroy |
| GET | /admin/gallery/{album}/images | admin.gallery.images.index |
| POST | /admin/gallery/{album}/images | admin.gallery.images.store |
| PUT | /admin/gallery/{album}/images | admin.gallery.images.update |
| DELETE | /admin/gallery/{album}/images | admin.gallery.images.destroy |
| GET | /gallery | gallery (now database-backed) |

The existing /gallery.php alias remains intact. Named routes and request-aware asset URLs preserve the XAMPP project subdirectory.

## Validation and storage
- Album title required, max 80 characters.
- Description optional, max 160 characters.
- Album date required, YYYY-MM-DD.
- Image sort order required, integer 0?2147483647. Albums have no sort-order field.
- Covers optional, JPEG/PNG/WebP up to 10 MB.
- Photos JPEG/PNG/WebP up to 10 MB each; at most 10 photos / 30 MB in one request. This keeps uploads below the existing XAMPP 40 MB request limit.
- Captions optional, max 1000 characters.
- Image edits/deletions validate every selected image belongs to the selected album before making changes.
- Files: storage/app/public/gallery/covers and storage/app/public/gallery/images. Only relative paths are stored.
- Replacing/deleting images cleans up managed files only when no album/image still references them. Original public assets are preserved.
- Album deletion uses the existing cascade foreign key to delete image records and explicitly cleans up the files.
- Public photo captions are escaped, and lightbox JSON uses HTML-safe encoding.

## Files created
- app/Http/Controllers/Admin/GalleryAlbumController.php
- app/Http/Controllers/Admin/GalleryImageController.php
- app/Http/Controllers/PublicGalleryController.php
- app/Http/Requests/Admin/GalleryAlbumRequest.php
- app/Support/GalleryFiles.php
- resources/views/admin/gallery/assets.blade.php
- resources/views/admin/gallery/errors.blade.php
- resources/views/admin/gallery/pagination.blade.php
- resources/views/admin/gallery/index.blade.php
- resources/views/admin/gallery/form.blade.php
- resources/views/admin/gallery/images.blade.php
- public/css/admin-gallery.css
- public/js/admin-gallery.js
- public/images/gallery-placeholder.svg
- tests/Feature/GalleryAdminTest.php
- tests/Frontend/gallery.test.cjs
- docs/GALLERY-ADMIN.md

## Files changed
- app/Models/GalleryAlbum.php ? cover URL/fallback accessor; original relationship preserved.
- app/Models/GalleryImage.php ? image URL accessor; original relationship preserved.
- routes/web.php ? protected Gallery admin routes and database-backed public route.
- resources/views/layouts/admin.blade.php ? enables Gallery sidebar entries, contextual breadcrumbs, optional page assets/actions.
- resources/views/pages/gallery.blade.php ? database album cards, dates, cover/count and safe lightbox data; retains existing hero/viewer.
- public/js/gallery.js ? storage URLs, caption search, album preview hash and empty-album guard.
- public/css/gallery.css ? compact description styling and empty-album cursor.

## Commands
The album sort-order removal migration has been applied locally. On another checkout run `php artisan migrate`. No build or package installation is needed. The existing public/storage junction already points at storage/app/public.

Start the portal if needed:
```powershell
php artisan serve
```

On another checkout only, if the public/storage link is absent:
```powershell
php artisan storage:link
```

Verification:
```powershell
php artisan test --compact
node --test tests/Frontend/*.test.cjs
```

## Verification
102 PHP tests (1230 assertions) and 30 frontend tests passed, including 19 Gallery backend tests and three public Gallery JavaScript tests. Tests use an isolated database and fake file storage; no sample albums were inserted into the live portal.

Checked album CRUD, cover retention/replacement/removal, valid and invalid batch uploads, upload limits, caption/order saving, image ownership validation, single/bulk deletion, cascades and shared-file preservation, search/year/sort/pagination, public album ordering, empty states, HTML escaping and XAMPP subfolder URLs. Public viewer tests cover storage URL handling, photo navigation/downloads, captions, caption search and deep-linked previews.

No connected browser was available for visual verification. Check the desktop/mobile layout, drag-and-drop reordering, native file picker, upload previews, deletion dialogs and fullscreen behaviour in your browser.


## Add Album two-step flow (15 October 2026)

Manage Images is now part of Add Album instead of a separate sidebar item. The Add Album menu stays active throughout both steps. Back to Album Details returns to the saved title, date and cover; Next updates that same album without creating a duplicate. Uploaded photos remain attached. Upload, Save Order and Delete keep the add-album context. Existing albums can still be opened through their Edit Album or Manage Images card actions.

No form fields, validation rules, tables or routes were changed. Existing routes carry `flow=add` to preserve navigation context without sharing state across browser tabs. A new `resources/views/admin/gallery/steps.blade.php` partial shows progress. Updated the two Gallery controllers, album form/image views, shared admin sidebar, Gallery CSS and Gallery feature tests. The existing unsaved caption/order warning still protects navigation with pending edits.

Verification: all 21 Gallery tests (170 assertions) passed, including Next/Back, retained cover/photos, no duplicate album, active menu and validation return locations. No migration or new command is needed.


## Album ordering update (15 October 2026)

Removed gallery_albums.sort_order through a new migration. Both admin and public album queries now use only album_date DESC. Removed album sort/direction filters, the order display on album cards, and the Sort Order form section. The Add Album two-step flow is preserved. Public Blade/CSS/JS and image sorting are unchanged.

Files changed:
- database/migrations/2026_10_15_000000_remove_sort_order_from_gallery_albums_table.php (new; rollback recreates the column with default zero, not previous values)
- app/Models/GalleryAlbum.php
- app/Http/Requests/Admin/GalleryAlbumRequest.php
- app/Http/Controllers/Admin/GalleryAlbumController.php
- app/Http/Controllers/PublicGalleryController.php
- resources/views/admin/gallery/form.blade.php
- resources/views/admin/gallery/index.blade.php
- tests/Feature/GalleryAdminTest.php
- tests/Feature/MediaModelsTest.php
- docs/GALLERY-ADMIN.md

Verified 23 Gallery/model tests (186 assertions), including newest-first ordering, stale sort query parameters, album creation without sort order, and unchanged image ordering. Ran `php artisan migrate --force` and `php artisan view:clear` locally.

## Album description removal (19 October 2026)

Album descriptions have been removed from Add/Edit Album, admin cards, public cards and search data. The new migration `2026_10_19_000000_remove_short_description_from_gallery_albums_table.php` drops `gallery_albums.short_description`. Run `php artisan migrate` after starting XAMPP MySQL; do not manually remove the column in phpMyAdmin. Rolling this migration back recreates an empty nullable column, not its former data. Image captions and image sort order are unchanged.

## Inline steps and publication status (20 October 2026)

The two-step indicator now sits inside the Album Details form card and the photo
upload card: Album details -> Add photos. The former separate step panel is removed.
Existing Next/Back navigation, fields, uploads, captions and image ordering remain.

`gallery_albums.status` accepts `draft` or `published`. New albums default to draft.
The migration preserves all pre-existing albums as published. Admin cards show the
current status. Draft previews lead to authenticated image management; public Gallery
cards and lightbox JSON include only published albums. Public layout is unchanged.

Step 1 contains album details, cover image, Next and Cancel. Next saves a new
album as a draft; editing details preserves its current publication status.
Publication is controlled only by the Save as Draft / Publish Album buttons at
the bottom of Step 2. Both also save captions and image order before returning
to Albums. Save as Draft removes a published album from public listings.

Migration (already run locally):
`php artisan migrate --path=database/migrations/2026_10_20_000000_add_status_to_gallery_albums_table.php`

No new routes or dependencies. The migration rollback drops publication status;
rolling back the application together with it restores the old all-public behaviour.

Checks: GalleryPublicationTest, GalleryAdminTest, MediaModelsTest and
AdminDashboardTest; browser layouts and form controls at 320/390/768/1024/1440px.
During browser verification, a document-scroll edge case in admin-session.js was
fixed by checking whether the event target supports closest() before calling it.
