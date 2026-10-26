<?php

namespace Tests\Feature;

use App\Models\GalleryAlbum;
use App\Models\GalleryImage;
use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MediaModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_news_can_be_saved_with_a_date_cast_and_timestamps(): void
    {
        $news = News::create([
            'title' => 'Portal update',
            'news_date' => '2026-10-14',
            'image' => 'images/news.jpg',
            'domain' => 'mobility',
        ])->fresh();

        $this->assertDatabaseHas('news', [
            'id' => $news->id,
            'title' => 'Portal update',
            'image' => 'images/news.jpg',
            'domain' => 'mobility',
        ]);
        $this->assertSame('2026-10-14', $news->news_date->toDateString());
        $this->assertTrue(News::whereKey($news->id)->whereDate('news_date', '2026-10-14')->exists());
        $this->assertNotNull($news->created_at);
        $this->assertNotNull($news->updated_at);
        $this->assertTrue(\Illuminate\Support\Facades\Schema::hasColumn('news', 'domain'));
        $this->assertFalse(\Illuminate\Support\Facades\Schema::hasColumn('news', 'source'));
        $this->assertFalse(\Illuminate\Support\Facades\Schema::hasColumn('news', 'url'));
    }

    public function test_album_relationships_defaults_and_database_cascade_delete(): void
    {
        $album = GalleryAlbum::create([
            'title' => 'Community event',
            'album_date' => '2026-10-14',
        ])->fresh();
        $image = $album->images()->create(['image_path' => 'images/event.jpg'])->fresh();
        $otherAlbum = GalleryAlbum::create(['title' => 'Another event', 'album_date' => '2026-10-13']);
        $otherImage = GalleryImage::create([
            'gallery_album_id' => $otherAlbum->id,
            'image_path' => 'images/another-event.jpg',
            'caption' => 'Event photograph',
            'sort_order' => 2,
        ]);

        $this->assertSame('2026-10-14', $album->album_date->toDateString());
        $this->assertFalse(\Illuminate\Support\Facades\Schema::hasColumn('gallery_albums', 'short_description'));
        $this->assertNull($album->cover_image);
        $this->assertNull($image->caption);
        $this->assertFalse(\Illuminate\Support\Facades\Schema::hasColumn('gallery_albums', 'sort_order'));
        $this->assertTrue(\Illuminate\Support\Facades\Schema::hasColumn('gallery_images', 'sort_order'));
        $this->assertSame(0, $image->sort_order);
        $this->assertTrue($image->album->is($album));
        $this->assertTrue($album->images->first()->is($image));

        // Query-level deletion bypasses model events, verifying the foreign key cascade.
        GalleryAlbum::whereKey($album->id)->delete();

        $this->assertDatabaseMissing('gallery_albums', ['id' => $album->id]);
        $this->assertDatabaseMissing('gallery_images', ['id' => $image->id]);
        $this->assertDatabaseHas('gallery_images', ['id' => $otherImage->id]);
    }
}
