<?php

namespace Tests\Feature;

use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeNewsTest extends TestCase
{
    use RefreshDatabase;

    private function story(array $attributes = []): News
    {
        return News::create(array_merge([
            'title' => 'City announcement', 'news_date' => '2026-10-19',
            'image' => 'news/photo.jpg', 'url' => 'https://example.com/article', 'source' => 'The Star',
        ], $attributes));
    }

    public function test_home_shows_four_latest_database_stories_with_external_links_and_sources(): void
    {
        $this->story(['title' => 'Old news', 'news_date' => '2025-01-01']);
        $this->story(['title' => 'Fourth story', 'news_date' => '2026-01-01']);
        $this->story(['title' => 'Third story', 'news_date' => '2026-06-01']);
        $this->story(['title' => 'Second story']);
        $latest = $this->story(['title' => 'Latest story', 'source' => 'Berita Harian']);

        $response = $this->get(route('home'))->assertOk()
            ->assertSeeInOrder(['Latest story', 'Second story', 'Third story', 'Fourth story'])
            ->assertDontSee('Old news')->assertSee('Berita Harian')->assertSee('19 Oct 2026')
            ->assertSee('src="'.$latest->image_url.'"', false)
            ->assertSee('href="https://example.com/article" target="_blank" rel="noopener noreferrer"', false)
            ->assertSee('href="'.route('news').'">View All News', false);
        $this->assertSame(4, substr_count($response->getContent(), 'class="home-news-link"'));

        $latest->update(['title' => 'Updated headline', 'url' => 'https://example.com/updated']);
        $this->get(route('home'))->assertSee('Updated headline')->assertDontSee('Latest story')
            ->assertSee('href="https://example.com/updated"', false);
        $latest->delete();
        $this->get(route('home'))->assertDontSee('Updated headline')->assertSee('Old news');
    }

    public function test_missing_or_unsafe_urls_are_not_clickable_and_content_is_escaped(): void
    {
        $this->story(['url' => '']);
        $this->story(['title' => '<script>unsafe</script>', 'url' => 'javascript:alert(1)', 'source' => '<b>Source</b>']);
        $this->get(route('home'))->assertOk()->assertSee('&lt;script&gt;unsafe&lt;/script&gt;', false)
            ->assertSee('&lt;b&gt;Source&lt;/b&gt;', false)->assertDontSee('class="home-news-link"', false)
            ->assertDontSee('href="javascript:', false)->assertDontSee('<script>unsafe</script>', false);
    }

    public function test_empty_and_single_story_homepages_render_without_an_empty_carousel(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('No news has been published yet.')
            ->assertDontSee('id="news-track"', false);
        $story = $this->story(['image' => 'images/logo2.png']);
        $this->get(route('home'))->assertOk()->assertSee($story->title)
            ->assertSee('src="'.asset('images/logo2.png').'"', false)
            ->assertSee('news-showcase is-single')->assertDontSee('id="news-track"', false);
        $this->get('/index.php')->assertRedirect(route('home'));
    }
}
