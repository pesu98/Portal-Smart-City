<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExternalNewsTest extends TestCase
{
    use RefreshDatabase;

    private function fields(array $changes = []): array
    {
        return array_replace([
            'news_type' => 'external', 'source_name' => 'The Star',
            'external_url' => 'https://example.com/city-update',
            'title' => 'External city update', 'domain' => 'mobility',
            'news_date' => '2026-11-06', 'short_description' => 'A short summary.',
        ], $changes);
    }

    private function signIn(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create())->withSession(['admin.last_activity' => now()->timestamp]);
    }

    public function test_external_news_create_public_links_edit_preview_and_delete(): void
    {
        $this->signIn();
        $this->post(route('admin.news.store'), $this->fields(['image' => UploadedFile::fake()->image('news.jpg')]))
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.news.index'));
        $news = News::sole();
        $path = $news->image;
        $this->assertSame('external', $news->news_type);
        $this->assertNull($news->content);
        $this->assertSame('The Star', $news->source_name);
        Storage::disk('public')->assertExists($path);
        foreach (['home', 'news', 'admin.news.index'] as $route) {
            $this->get(route($route))->assertOk()->assertSee('href="'.$news->external_url.'"', false)->assertSee('The Star');
        }
        $this->get(route('news.show', $news))->assertRedirect($news->external_url);
        $this->get(route('admin.news.edit', $news))->assertOk()->assertSee('value="external" selected', false)->assertSee($news->external_url);
        $this->put(route('admin.news.preview', $news), $this->fields(['external_url' => 'https://example.org/preview']))
            ->assertOk()->assertSee('Unsaved preview.')->assertSee('https://example.org/preview')->assertSee('Read original article');
        $this->assertSame('https://example.com/city-update', $news->fresh()->external_url);
        $this->put(route('admin.news.update', $news), $this->fields(['external_url' => 'https://example.org/updated']))
            ->assertSessionHasNoErrors();
        $this->assertSame($path, $news->fresh()->image);
        $this->get(route('news.show', $news))->assertRedirect('https://example.org/updated');
        $this->delete(route('admin.news.destroy', $news))->assertRedirect(route('admin.news.index'));
        Storage::disk('public')->assertMissing($path);
        $this->get(route('news.show', $news))->assertNotFound();
    }

    public function test_conditional_validation_rejects_missing_and_unsafe_external_links(): void
    {
        $this->signIn();
        foreach (['', 'javascript:alert(1)', 'data:text/html,bad', '//example.com/article', 'ftp://example.com/file', 'invalid'] as $url) {
            $this->post(route('admin.news.store'), $this->fields(['external_url' => $url, 'image' => UploadedFile::fake()->image('image.jpg')]))
                ->assertSessionHasErrors('external_url');
        }
        $this->post(route('admin.news.preview'), $this->fields(['source_name' => '']))->assertSessionHasErrors('source_name');
        $this->post(route('admin.news.preview'), $this->fields(['news_type' => 'unknown']))->assertSessionHasErrors('news_type');
        $this->post(route('admin.news.preview'), $this->fields(['news_type' => 'internal']))->assertSessionHasErrors('content');
        $this->assertDatabaseCount('news', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_switching_types_preserves_article_body_and_image_and_clears_unused_source(): void
    {
        $this->signIn();
        $news = News::create(['title' => 'Portal article', 'news_date' => '2026-11-05', 'domain' => 'living',
            'content' => 'Existing full article.', 'image' => 'images/logo2.png']);
        $this->assertSame('internal', $news->news_type);
        $this->put(route('admin.news.update', $news), $this->fields())->assertSessionHasNoErrors();
        $this->assertSame('Existing full article.', $news->fresh()->content);
        $this->put(route('admin.news.update', $news), $this->fields(['news_type' => 'internal', 'content' => 'Existing full article.']))
            ->assertSessionHasNoErrors();
        $news->refresh();
        $this->assertNull($news->external_url);
        $this->assertNull($news->source_name);
        $this->assertSame('images/logo2.png', $news->image);
        $this->get(route('news.show', $news))->assertOk()->assertSee('Existing full article.');
    }

    public function test_related_and_neighbour_links_support_external_news_and_source_is_escaped(): void
    {
        $external = News::create([...$this->fields(['source_name' => '<script>bad</script>']), 'image' => 'images/logo2.png']);
        $internal = News::create(['title' => 'Portal article', 'news_date' => '2026-11-05', 'domain' => 'mobility',
            'content' => 'Portal body.', 'image' => 'images/logo2.png']);
        $this->get(route('news.show', $internal))->assertOk()->assertSee('href="'.$external->external_url.'"', false)
            ->assertSee('&lt;script&gt;bad&lt;/script&gt;', false)->assertDontSee('<script>bad</script>', false);
        $this->get(route('news'))->assertSee('&lt;script&gt;bad&lt;/script&gt;', false)->assertDontSee('<script>bad</script>', false);
        $external->update(['external_url' => 'javascript:alert(1)']);
        $this->get(route('news.show', $external))->assertOk()->assertSee('original article link is currently unavailable')
            ->assertDontSee('href="javascript:', false);
    }
}
