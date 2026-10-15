# Gallery Admin module

The Gallery admin uses the existing authenticated admin layout, gallery_albums and gallery_images tables. No tables, columns or migrations were added. Saved albums are immediately visible on the public Gallery page; there are no invented Draft/Hidden states.

## Usage
- Open Gallery ? Gallery Albums from the admin sidebar.
- Create an album, optionally choose a cover, then Save Album or Save & Manage Images.
- Upload photos on Manage Images. Review the pending previews and click Upload Images.
- Edit captions and order numbers, drag handles, or use the up/down buttons. Save Order saves both captions and ordering.
- Select photos for bulk deletion or use each photo's Delete action. Deletion requires confirmation.
- Preview opens the existing public Gallery viewer for that album. Empty albums display ?Photos coming soon? instead of opening an empty viewer.
- Public albums sort by sort_order ascending, album_date descending, then id descending. Photos sort by sort_order ascending, then id ascending.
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
- Sort order required, integer 0?2147483647.
- Covers optional, JPEG/PNG/WebP up to 10 MB.
- Photos JPEG/PNG/WebP up to 10 MB each; at most 10 photos / 30 MB in one request. This keeps uploads below the existing XAMPP 40 MB request limit.
- Captions optional, max 1000 characters.
- Image edits/deletions validate every selected image belongs to the selected album before making changes.
- Files: storage/app/public/gallery/covers and storage/app/public/gallery/images. Only relative paths are stored.
- Replacing/deleting images cleans up managed files only when no album/image still references them. Original public assets are preserved.
- Album deletion uses the existing cascade foreign key to delete image records and explicitly cleans up the files.
- Public captions/descriptions are escaped, and lightbox JSON uses HTML-safe encoding.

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
- resources/views/pages/gallery.blade.php ? database album cards, dates, descriptions, cover/count and safe lightbox data; retains existing hero/viewer.
- public/js/gallery.js ? storage URLs, description search, album preview hash and empty-album guard.
- public/css/gallery.css ? compact description styling and empty-album cursor.

## Commands
No installation, build or database migration is needed for this checkout. The existing public/storage junction already points at storage/app/public.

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

Checked album CRUD, cover retention/replacement/removal, valid and invalid batch uploads, upload limits, caption/order saving, image ownership validation, single/bulk deletion, cascades and shared-file preservation, search/year/sort/pagination, public album ordering, empty states, HTML escaping and XAMPP subfolder URLs. Public viewer tests cover storage URL handling, photo navigation/downloads, captions, description search and deep-linked previews.

No connected browser was available for visual verification. Check the desktop/mobile layout, drag-and-drop reordering, native file picker, upload previews, deletion dialogs and fullscreen behaviour in your browser.
