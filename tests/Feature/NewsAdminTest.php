<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class NewsAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function signIn(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user)->withSession(['admin.last_activity' => now()->timestamp]);
        return $user;
    }

    private function article(array $attributes = []): News
    {
        Storage::disk('public')->put('news/current.jpg', 'test image content');
        return News::create(array_merge([
            'title' => 'Smart city update', 'news_date' => '2026-10-14',
            'image' => 'news/current.jpg', 'url' => 'https://example.com/news',
        ], $attributes));
    }

    private function fields(array $attributes = []): array
    {
        return array_merge(['title' => 'Community news', 'news_date' => '2026-10-14', 'url' => 'https://example.com/article'], $attributes);
    }

    public function test_admin_routes_require_sign_in(): void
    {
        $news = $this->article();
        foreach (['/admin', '/admin/news', '/admin/news/create', "/admin/news/{$news->id}/edit"] as $url) $this->get($url)->assertRedirect(route('login'));
        $this->post('/admin/news')->assertRedirect(route('login'));
        $this->put("/admin/news/{$news->id}")->assertRedirect(route('login'));
        $this->delete("/admin/news/{$news->id}")->assertRedirect(route('login'));
        $this->assertDatabaseCount('news', 1);
        Storage::disk('public')->assertExists($news->image);
    }

    public function test_admin_pages_and_missing_records(): void
    {
        $this->signIn();
        $news = $this->article();
        $this->get('/admin')->assertOk()->assertSee('Recent News');
        $this->get('/admin/news')->assertOk()->assertSee('Smart city update')->assertSee('delete-news');
        $this->get('/admin/news/create')->assertOk()->assertSee('Create News Article')->assertSee('Publishing Tips')->assertDontSee('Save as Draft');
        $this->get("/admin/news/{$news->id}/edit")->assertOk()->assertSee('Smart city update')->assertSee('2026-10-14')->assertSee('Current image');
        $this->get('/admin/news/999/edit')->assertNotFound();
        $this->put('/admin/news/999', $this->fields())->assertNotFound();
        $this->delete('/admin/news/999')->assertNotFound();
    }

    public function test_create_uploads_an_image_and_publishes_database_content(): void
    {
        $this->signIn();
        $this->post(route('admin.news.store'), $this->fields(['image' => UploadedFile::fake()->image('city.png', 1200, 630)]))
            ->assertRedirect(route('admin.news.index'))->assertSessionHas('success')->assertSessionHasNoErrors();
        $news = News::sole();
        $this->assertStringStartsWith('news/', $news->image);
        $this->assertSame('https://example.com/article', $news->url);
        Storage::disk('public')->assertExists($news->image);
        $this->get('/news')->assertOk()->assertSee('Community news')->assertSee($news->image_url)->assertSee('href="https://example.com/article"', false)->assertSee('rel="noopener noreferrer"', false);
    }

    public static function invalidFields(): array
    {
        return [
            'missing title' => ['title', ''],
            'long title' => ['title', str_repeat('A', 121)],
            'missing date' => ['news_date', ''],
            'invalid date' => ['news_date', '2026-02-30'],
            'missing protocol' => ['url', 'www.example.com/news'],
            'javascript URL' => ['url', 'javascript:alert(1)'],
            'FTP URL' => ['url', 'ftp://example.com/news'],
            'too long URL' => ['url', 'https://example.com/'.str_repeat('a', 250)],
        ];
    }

    #[DataProvider('invalidFields')]
    public function test_field_validation_preserves_text_input(string $field, string $value): void
    {
        $this->signIn();
        $data = $this->fields([$field => $value, 'image' => UploadedFile::fake()->image('city.jpg')]);
        $preserved = $field === 'title' ? 'news_date' : 'title';
        $this->from(route('admin.news.create'))->post(route('admin.news.store'), $data)
            ->assertRedirect(route('admin.news.create'))->assertSessionHasErrors($field)
            ->assertSessionHasInput($preserved, $data[$preserved]);
        $this->get(route('admin.news.create'))->assertOk()->assertSee('before saving this article')->assertSee('aria-invalid="true"', false);
        $this->assertDatabaseCount('news', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('news'));
    }

    public function test_image_is_required_and_must_be_an_allowed_image_at_most_ten_mb(): void
    {
        $this->signIn();
        $this->post('/admin/news', $this->fields())->assertSessionHasErrors('image');
        foreach ([UploadedFile::fake()->create('script.php', 10, 'text/plain'), UploadedFile::fake()->image('large.jpg')->size(10241), UploadedFile::fake()->image('animation.gif')] as $image) {
            $this->post('/admin/news', $this->fields(['image' => $image]))->assertSessionHasErrors('image');
        }
        $this->assertDatabaseCount('news', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('news'));
    }

    public function test_source_is_saved_displayed_updated_and_can_be_cleared(): void
    {
        $this->signIn();
        $this->post(route('admin.news.store'), $this->fields([
            'source' => 'The Star', 'image' => UploadedFile::fake()->image('source.jpg'),
        ]))->assertSessionHasNoErrors()->assertRedirect(route('admin.news.index'));
        $news = News::firstOrFail();
        $this->assertSame('The Star', $news->source);
        $this->get(route('admin.news.edit', $news))->assertSee('value="The Star"', false);
        $this->get(route('admin.news.index'))->assertSee('The Star');
        $response = $this->get(route('news'))->assertOk();
        $this->assertSame(3, substr_count($response->getContent(), 'aria-label="Source: The Star"'));
        $this->put(route('admin.news.update', $news), $this->fields(['source' => 'Berita Harian']))->assertSessionHasNoErrors();
        $this->assertSame('Berita Harian', $news->fresh()->source);
        $this->put(route('admin.news.update', $news), $this->fields(['source' => '']))->assertSessionHasNoErrors();
        $this->assertNull($news->fresh()->source);
        $this->get(route('news'))->assertOk()->assertDontSee('aria-label="Source:', false);
    }

    public function test_source_validation_preserves_input_and_public_badges_escape_html(): void
    {
        $this->signIn();
        $news = $this->article();
        $source = str_repeat('s', 101);
        $this->from(route('admin.news.edit', $news))->put(route('admin.news.update', $news), $this->fields(['source' => $source]))
            ->assertSessionHasErrors('source')->assertSessionHasInput('source', $source);
        $news->update(['source' => '<script>alert(1)</script>']);
        $this->get(route('news'))->assertOk()->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_ten_mb_image_is_accepted_on_create_and_replacement(): void
    {
        $this->signIn();
        $this->post(route('admin.news.store'), $this->fields([
            'image' => UploadedFile::fake()->image('maximum.jpg')->size(10240),
        ]))->assertSessionHasNoErrors()->assertRedirect(route('admin.news.index'));
        $news = News::firstOrFail();
        Storage::disk('public')->assertExists($news->image);
        $this->put(route('admin.news.update', $news), $this->fields([
            'image' => UploadedFile::fake()->image('replacement.png')->size(10240),
        ]))->assertSessionHasNoErrors()->assertRedirect(route('admin.news.index'));
        Storage::disk('public')->assertExists($news->fresh()->image);
    }

    public function test_jpg_png_and_webp_uploads_are_accepted_and_url_is_optional(): void
    {
        $this->signIn();
        foreach (['jpg', 'png', 'webp'] as $extension) {
            $this->post('/admin/news', $this->fields(['url' => '', 'image' => UploadedFile::fake()->image('city.'.$extension)]))->assertSessionHasNoErrors()->assertRedirect(route('admin.news.index'));
        }
        $this->assertDatabaseCount('news', 3);
        foreach (News::all() as $news) {
            $this->assertSame('', $news->url);
            Storage::disk('public')->assertExists($news->image);
        }
    }

    public function test_edit_keeps_image_unless_replaced_and_replacement_removes_old_file(): void
    {
        $this->signIn();
        $news = $this->article();
        $this->put(route('admin.news.update', $news), $this->fields(['url' => '']))->assertRedirect(route('admin.news.index'))->assertSessionHas('success');
        $this->assertSame('Community news', $news->fresh()->title);
        $this->assertSame('', $news->fresh()->url);
        $this->assertSame('news/current.jpg', $news->fresh()->image);
        Storage::disk('public')->assertExists('news/current.jpg');
        $this->put(route('admin.news.update', $news), $this->fields(['image' => UploadedFile::fake()->image('replacement.webp')]))->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing('news/current.jpg');
        Storage::disk('public')->assertExists($news->fresh()->image);
    }

    public function test_invalid_edit_does_not_change_the_record_or_image(): void
    {
        $this->signIn();
        $news = $this->article();
        $this->put(route('admin.news.update', $news), $this->fields(['title' => '', 'image' => UploadedFile::fake()->image('replacement.jpg')]))->assertSessionHasErrors('title');
        $this->assertSame('Smart city update', $news->fresh()->title);
        $this->assertSame(['news/current.jpg'], Storage::disk('public')->allFiles('news'));
    }

    public function test_delete_removes_record_and_stored_image(): void
    {
        $this->signIn();
        $news = $this->article();
        $this->delete(route('admin.news.destroy', $news))->assertRedirect(route('admin.news.index'))->assertSessionHas('success');
        $this->assertDatabaseMissing('news', ['id' => $news->id]);
        Storage::disk('public')->assertMissing($news->image);
        $this->get('/news')->assertOk()->assertDontSee('Smart city update')->assertSee('No news has been published yet');
    }

    public function test_delete_preserves_shared_images_and_non_news_assets(): void
    {
        $this->signIn();
        $first = $this->article();
        $second = $this->article(['title' => 'Shared image']);
        $this->delete(route('admin.news.destroy', $first))->assertSessionHas('success');
        Storage::disk('public')->assertExists($second->image);
        Storage::disk('public')->put('gallery/keep.jpg', 'keep');
        $other = $this->article(['image' => 'gallery/keep.jpg']);
        $this->delete(route('admin.news.destroy', $other))->assertSessionHas('success');
        Storage::disk('public')->assertExists('gallery/keep.jpg');
    }

    public function test_search_sort_and_pagination(): void
    {
        $this->signIn();
        $this->article(['title' => 'Oldest announcement', 'news_date' => '2024-01-01']);
        $this->article(['title' => 'Latest announcement', 'news_date' => '2026-10-14']);
        $this->get('/admin/news?sort=oldest')->assertSeeInOrder(['Oldest announcement', 'Latest announcement']);
        $this->get('/admin/news?sort=newest')->assertSeeInOrder(['Latest announcement', 'Oldest announcement']);
        $this->get('/admin/news?search=Latest')->assertSee('Latest announcement')->assertDontSee('Oldest announcement');
        for ($i = 0; $i < 10; $i++) $this->article(['title' => 'Extra '.$i]);
        $this->get('/admin/news?page=2')->assertOk()->assertSee('Page 2 of 2');
    }

    public function test_public_news_sorts_by_date_escapes_content_and_omits_unsafe_links(): void
    {
        $old = $this->article(['title' => 'Old announcement', 'news_date' => '2024-01-01']);
        $new = $this->article(['title' => '<script>alert("news")</script>', 'news_date' => '2026-10-14', 'url' => 'javascript:alert(1)']);
        $html = $this->get('/news')->assertOk()->assertSeeInOrder([$new->title, $old->title])->assertDontSee('href="javascript:', false)->getContent();
        $this->assertStringNotContainsString('<script>alert("news")</script>', $html);
        $this->assertStringContainsString('target="_blank" rel="noopener noreferrer"', $html);
        $this->get('/news.php')->assertRedirect(route('news'));
    }

    public function test_sign_in_logout_and_invalid_credentials(): void
    {
        $user = User::factory()->create(['email' => 'admin@example.com', 'password' => Hash::make('ExamplePassword123')]);
        $this->get('/admin/login')->assertOk();
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'ExamplePassword123'])->assertRedirect(route('admin.home'));
        $this->assertAuthenticatedAs($user);
        $this->post('/admin/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_account_command_creates_a_hashed_password(): void
    {
        $this->artisan('admin:create')->expectsQuestion('Administrator name', 'News Admin')
            ->expectsQuestion('Administrator email', 'news@example.com')
            ->expectsQuestion('Password (at least 12 characters)', 'ExamplePassword123')
            ->expectsQuestion('Confirm password', 'ExamplePassword123')->assertSuccessful();
        $this->assertTrue(Hash::check('ExamplePassword123', User::where('email', 'news@example.com')->sole()->password));
    }
}
