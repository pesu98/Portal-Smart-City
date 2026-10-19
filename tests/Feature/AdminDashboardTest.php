<?php

namespace Tests\Feature;

use App\Models\GalleryAlbum;
use App\Models\GalleryImage;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): void
    {
        $this->actingAs(User::factory()->create())
            ->withSession(['admin.last_activity' => now()->timestamp]);
    }

    public function test_dashboard_requires_an_active_admin_session(): void
    {
        $this->get(route('admin.home'))->assertRedirect(route('login'));
        $this->admin();
        $this->travel(31)->minutes();
        $this->get(route('admin.home'))->assertRedirect(route('login', ['expired' => 1]));
    }

    public function test_empty_dashboard_has_real_zero_counts_and_working_creation_links(): void
    {
        $this->admin();
        $this->get(route('admin.home'))->assertOk()->assertViewIs('admin.dashboard')
            ->assertViewHas('totalNews', 0)->assertViewHas('publishedNews', 0)->assertViewHas('totalGalleryImages', 0)
            ->assertSee('No news articles yet')->assertSee('No gallery images yet')
            ->assertSee(route('admin.news.create'))->assertSee(route('admin.gallery.index', ['upload' => 1]))
            ->assertDontSee('Draft News')->assertDontSee('Recent Activity');
        $this->get(route('admin.news.create'))->assertOk();
        $this->get(route('admin.gallery.index', ['upload' => 1]))->assertOk()
            ->assertSee('Choose an album below')->assertSee(route('admin.gallery.create'));
        $this->get(route('admin.gallery.create'))->assertOk();
    }

    public function test_dashboard_counts_all_content_and_limits_recent_lists_in_correct_order(): void
    {
        $this->admin();
        $album = GalleryAlbum::create(['title' => 'Community event', 'album_date' => '2026-10-19']);
        foreach (range(1, 8) as $index) {
            News::create(['title' => 'Article '.$index, 'news_date' => '2026-10-'.str_pad($index, 2, '0', STR_PAD_LEFT), 'image' => 'images/mbip.jpeg', 'url' => '']);
            $image = new GalleryImage(['image_path' => 'images/mbip.jpeg', 'caption' => 'Photo '.$index, 'sort_order' => 9 - $index]);
            $image->created_at = now()->subDays(9 - $index);
            $album->images()->save($image);
        }
        // A cover-only album is not an uploaded gallery image.
        GalleryAlbum::create(['title' => 'Cover only', 'album_date' => '2026-10-18', 'cover_image' => 'images/mbip.jpeg']);
        $response = $this->get(route('admin.home'))->assertOk()
            ->assertViewHas('totalNews', 8)->assertViewHas('publishedNews', 8)->assertViewHas('totalGalleryImages', 8)
            ->assertViewHas('recentNews', fn ($items) => $items->pluck('title')->all() === ['Article 8', 'Article 7', 'Article 6', 'Article 5', 'Article 4'])
            ->assertViewHas('recentImages', fn ($items) => $items->pluck('caption')->all() === ['Photo 8', 'Photo 7', 'Photo 6', 'Photo 5', 'Photo 4', 'Photo 3'])
            ->assertSee('Published')->assertSee(route('admin.news.edit', 8))
            ->assertSee(route('admin.gallery.images.index', $album));
        $this->assertCount(5, $response->viewData('recentNews'));
        $this->assertCount(6, $response->viewData('recentImages'));
        $this->get(route('admin.gallery.images.index', $album))->assertOk();
        $this->get(route('admin.news.edit', 8))->assertOk();
    }

    public function test_recent_content_is_escaped_and_missing_caption_uses_album_title(): void
    {
        $this->admin();
        $title = '<script>alert("unsafe")</script>';
        News::create(['title' => $title, 'news_date' => '2026-10-19', 'image' => 'images/mbip.jpeg', 'url' => '']);
        $album = GalleryAlbum::create(['title' => 'Album without caption', 'album_date' => '2026-10-19']);
        $album->images()->create(['image_path' => 'images/mbip.jpeg']);
        $this->get(route('admin.home'))->assertOk()->assertSee($title)
            ->assertDontSee($title, false)->assertSee('Album without caption');
    }

    public function test_upload_album_selection_preserves_search_and_pagination(): void
    {
        $this->admin();
        foreach (range(1, 7) as $index) {
            GalleryAlbum::create(['title' => 'Event '.$index, 'album_date' => '2026-10-19']);
        }
        $response = $this->get(route('admin.gallery.index', ['upload' => 1, 'search' => 'Event']))->assertOk()
            ->assertSee('Choose an album below')->assertSee('name="upload" value="1"', false);
        $next = $response->viewData('albums')->nextPageUrl();
        $response->assertSee($next);
        parse_str(parse_url($next, PHP_URL_QUERY), $query);
        $this->assertEquals(['upload' => '1', 'search' => 'Event', 'page' => '2'], $query);
    }
}
