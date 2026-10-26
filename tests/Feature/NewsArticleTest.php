<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NewsArticleTest extends TestCase
{
    use RefreshDatabase;

    private function fields(array $overrides = []): array
    {
        return array_merge([
            'domain' => 'mobility', 'title' => 'Portal announcement', 'news_date' => '2026-10-23',
            'short_description' => 'A short introduction.',
            'content' => "First paragraph.\nA second line.\n\nSecond paragraph.",
        ], $overrides);
    }

    private function signIn(): void
    {
        $this->actingAs(User::factory()->create())->withSession(['admin.last_activity' => now()->timestamp]);
    }

    public function test_article_layout_has_summary_headings_and_estimated_reading_time(): void
    {
        $news = News::create([...$this->fields([
            'content' => "## Programme details\n".str_repeat('word ', 420)."\n\n## <script>unsafe</script>\nClosing paragraph.",
        ]), 'image' => 'images/logo2.png']);
        $this->get(route('news.show', $news))->assertOk()
            ->assertSeeInOrder(['A short introduction.', '<figure class="news-article-figure">', '<h2>Programme details</h2>'], false)
            ->assertSee('3 min read')->assertSee('<h2>&lt;script&gt;unsafe&lt;/script&gt;</h2>', false)
            ->assertDontSee('<script>unsafe</script>', false)->assertSee('Copy link')->assertSee('Print');
    }

    public function test_related_news_prioritises_domain_and_neighbours_use_date_then_id(): void
    {
        $older = News::create([...$this->fields(['title' => 'Older same domain', 'news_date' => '2025-01-01']), 'image' => 'images/logo2.png']);
        $previous = News::create([...$this->fields(['title' => 'Earlier same day']), 'image' => 'images/logo2.png']);
        $current = News::create([...$this->fields(), 'image' => 'images/logo2.png']);
        $next = News::create([...$this->fields(['title' => 'Later same day', 'domain' => 'living']), 'image' => 'images/logo2.png']);
        News::create([...$this->fields(['title' => 'Newest other domain', 'domain' => 'living', 'news_date' => '2026-10-24']), 'image' => 'images/logo2.png']);
        $response = $this->get(route('news.show', $current))->assertOk();
        $this->assertSame($previous->id, $response->viewData('previousNews')->id);
        $this->assertSame($next->id, $response->viewData('nextNews')->id);
        $this->assertSame([$previous->id, $older->id], $response->viewData('relatedNews')->take(2)->pluck('id')->all());
        $this->assertCount(3, $response->viewData('relatedNews'));
        $this->assertFalse($response->viewData('relatedNews')->contains('id', $current->id));
        $this->get(route('news.show', $older))->assertViewHas('previousNews', null);
        $this->get(route('news.show', $next))->assertSee('Previous Article')->assertSee('Next Article');
    }

    public function test_create_edit_listing_detail_preview_and_delete_flow(): void
    {
        Storage::fake('public');
        $this->signIn();
        $this->post(route('admin.news.store'), $this->fields([
            'image' => UploadedFile::fake()->image('city.jpg'),
        ]))->assertSessionHasNoErrors()->assertRedirect(route('admin.news.index'));
        $news = News::sole();
        $originalImage = $news->image;
        Storage::disk('public')->assertExists($originalImage);
        $this->get(route('news'))->assertSee('A short introduction.')
            ->assertSee('href="'.route('news.show', $news).'"', false);
        $this->get(route('news.show', $news))->assertOk()->assertSee('First paragraph.')
            ->assertSee('Second paragraph.')->assertSee('Back to News')->assertSee($news->image_url);
        $this->get(route('admin.news.index'))->assertSee('href="'.route('news.show', $news).'"', false);
        $this->put(route('admin.news.update', $news), $this->fields([
            'short_description' => '', 'content' => 'Revised article body.',
        ]))->assertSessionHasNoErrors();
        $this->assertSame($originalImage, $news->fresh()->image);
        $this->assertNull($news->fresh()->short_description);
        $this->get(route('news.show', $news))->assertSee('Revised article body.')->assertDontSee('First paragraph.');
        $this->delete(route('admin.news.destroy', $news))->assertRedirect(route('admin.news.index'));
        Storage::disk('public')->assertMissing($originalImage);
        $this->get(route('news.show', $news))->assertNotFound();
    }

    public function test_preview_uses_article_template_without_persisting_text_or_images(): void
    {
        Storage::fake('public');
        $this->post(route('admin.news.preview'), $this->fields())->assertRedirect(route('login'));
        $this->signIn();
        $response = $this->post(route('admin.news.preview'), $this->fields([
            'image' => UploadedFile::fake()->image('preview.png'),
        ]))->assertOk()->assertViewIs('pages.news-show')->assertSee('Unsaved preview.')
            ->assertSee('First paragraph.')->assertSee('data:image/png;base64,', false);
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertDatabaseCount('news', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());

        foreach (News::DOMAINS as $domain => $label) {
            $this->post(route('admin.news.preview'), $this->fields(['domain' => $domain]))
                ->assertOk()->assertSee('Domain: '.$label)->assertSee('domain-'.$domain, false);
        }

        $news = News::create([...$this->fields(), 'image' => 'images/logo2.png']);
        $this->put(route('admin.news.preview', $news), $this->fields(['content' => 'Unsaved revision.']))
            ->assertOk()->assertSee('Unsaved revision.')->assertSee($news->image_url);
        $this->assertSame($this->fields()['content'], $news->fresh()->content);
        $this->post(route('admin.news.preview'), $this->fields(['content' => '']))->assertSessionHasErrors('content');
    }

    public function test_untagged_legacy_articles_keep_images_and_open_internally(): void
    {
        $news = News::create(['title' => 'Legacy announcement', 'news_date' => '2024-01-01',
            'image' => 'images/logo2.png']);
        $this->get(route('news.show', $news))->assertOk()->assertSee('The full article is not yet available')
            ->assertSee($news->image_url)->assertDontSee('https://example.com/legacy');
        $this->get(route('news'))->assertSee(route('news.show', $news))->assertDontSee('https://example.com/legacy');
        $this->get('/news/does-not-exist')->assertNotFound();
        $this->get('/news/99999')->assertNotFound();
    }

    public function test_article_text_is_escaped_and_form_retains_invalid_input(): void
    {
        $unsafe = '<script>alert("article")</script>';
        $news = News::create([...$this->fields(['content' => $unsafe, 'short_description' => $unsafe]), 'image' => 'images/logo2.png']);
        $this->get(route('news.show', $news))->assertOk()->assertSee(e($unsafe), false)->assertDontSee($unsafe, false);
        $this->signIn();
        $this->from(route('admin.news.edit', $news))->put(route('admin.news.update', $news), $this->fields(['content' => '']))
            ->assertSessionHasErrors('content')->assertSessionHasInput('short_description', 'A short introduction.');
        $this->assertSame($unsafe, $news->fresh()->content);
    }
}
