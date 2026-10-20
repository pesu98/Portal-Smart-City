<?php

namespace Tests\Feature;

use App\Models\GalleryAlbum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GalleryPublicationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): void
    {
        $this->actingAs(User::factory()->create())->withSession(['admin.last_activity' => now()->timestamp]);
    }

    public function test_draft_can_be_saved_completed_published_and_unpublished(): void
    {
        $this->admin();
        $fields = ['title' => 'Unreleased gallery', 'album_date' => '2026-10-20', 'status' => 'published'];
        $this->post(route('admin.gallery.store', ['flow' => 'add']), [...$fields, 'next' => 'images'])
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.gallery.images.index', ['album' => 1, 'flow' => 'add']));
        $album = GalleryAlbum::firstOrFail();
        $image = $album->images()->create(['image_path' => 'gallery/images/unreleased.jpg', 'sort_order' => 3]);
        $this->assertSame('draft', $album->status);
        $this->get(route('gallery'))->assertDontSee('Unreleased gallery')->assertDontSee('unreleased.jpg');
        $this->get(route('admin.gallery.index'))->assertSee('Unreleased gallery')->assertSee('Draft')
            ->assertDontSee(route('gallery').'#album-'.$album->id, false);
        $this->get(route('admin.gallery.edit', ['album' => $album, 'flow' => 'add']))->assertOk()
            ->assertDontSee('name="status"', false);
        $this->put(route('admin.gallery.images.update', ['album' => $album, 'finish' => 1]), [
            'status' => 'published', 'images' => [['id' => $image->id, 'caption' => 'Opening ceremony', 'sort_order' => 1]],
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.gallery.index'));
        $this->assertSame('published', $album->fresh()->status);
        $this->assertSame('Opening ceremony', $image->fresh()->caption);
        $this->assertSame(1, $image->fresh()->sort_order);
        $this->get(route('gallery'))->assertSee('Unreleased gallery')->assertSee('Opening ceremony');
        $this->put(route('admin.gallery.update', $album), [...$fields, 'status' => 'draft'])->assertSessionHasNoErrors();
        $this->assertSame('published', $album->fresh()->status);
        $this->put(route('admin.gallery.images.update', $album), ['status' => 'draft'])->assertSessionHasNoErrors();
        $this->get(route('gallery'))->assertDontSee('Unreleased gallery')->assertDontSee('unreleased.jpg');
    }

    public function test_cover_only_album_can_be_published_and_status_validation_is_atomic(): void
    {
        $this->admin();
        $album = GalleryAlbum::create(['title' => 'Cover album', 'album_date' => '2026-10-20', 'cover_image' => 'images/logo2.png']);
        $this->assertSame('draft', $album->status);
        $this->put(route('admin.gallery.images.update', ['album' => $album, 'finish' => 1]), ['status' => 'published'])
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.gallery.index'));
        $this->get(route('gallery'))->assertSee('Cover album');
        $image = $album->images()->create(['image_path' => 'gallery/images/photo.jpg', 'caption' => 'Original']);
        $this->put(route('admin.gallery.images.update', $album), [
            'status' => 'invalid', 'images' => [['id' => $image->id, 'caption' => 'Must not save', 'sort_order' => 1]],
        ])->assertSessionHasErrors('status');
        $this->assertSame('published', $album->fresh()->status);
        $this->assertSame('Original', $image->fresh()->caption);
        $this->post(route('admin.gallery.store'), ['title' => 'Missing status', 'album_date' => '2026-10-20'])
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('gallery_albums', ['title' => 'Missing status', 'status' => 'draft']);
        $this->put(route('admin.gallery.images.update', $album), ['status' => 'draft'])->assertSessionHasNoErrors();
        $this->assertSame('draft', $album->fresh()->status);
    }

    public function test_steps_are_inside_the_form_and_publication_buttons_only_appear_in_step_two(): void
    {
        $this->admin();
        $html = $this->get(route('admin.gallery.create'))->assertOk()->assertDontSee('name="status"', false)->getContent();
        $dom = new \DOMDocument();
        @$dom->loadHTML($html);
        $xpath = new \DOMXPath($dom);
        $this->assertSame(1, $xpath->query('//form[@data-gallery-album-form]//section[1]/nav[@aria-label="Album steps"]')->length);
        $this->assertSame(1, $xpath->query('//nav[@aria-label="Album steps"]')->length);
        $album = GalleryAlbum::create(['title' => 'New album', 'album_date' => '2026-10-20']);
        $html = $this->get(route('admin.gallery.images.index', ['album' => $album, 'flow' => 'add']))->assertOk()
            ->assertSee('Save as Draft')->assertSee('Publish Album')->getContent();
        @$dom->loadHTML($html);
        $xpath = new \DOMXPath($dom);
        $this->assertSame(1, $xpath->query('//form[@data-gallery-upload-form]/nav[@aria-label="Album steps"]')->length);
    }

    public function test_migration_preserves_existing_published_albums_and_defaults_new_records_to_draft(): void
    {
        $migration = require database_path('migrations/2026_10_20_000000_add_status_to_gallery_albums_table.php');
        $migration->down();
        $id = DB::table('gallery_albums')->insertGetId(['title' => 'Existing album', 'album_date' => '2026-01-01']);
        $migration->up();
        $this->assertDatabaseHas('gallery_albums', ['id' => $id, 'status' => 'published']);
        $newId = DB::table('gallery_albums')->insertGetId(['title' => 'New draft', 'album_date' => '2026-10-20']);
        $this->assertDatabaseHas('gallery_albums', ['id' => $newId, 'status' => 'draft']);
    }
}
