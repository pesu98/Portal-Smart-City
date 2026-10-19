<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AdminSessionExpiryTest extends TestCase
{
    use RefreshDatabase;

    private function login(): User
    {
        config(['admin.idle_timeout' => 30]);
        $user = User::factory()->create(['password' => 'ExamplePassword123']);
        $this->post(route('admin.login.store'), ['email' => $user->email, 'password' => 'ExamplePassword123'])
            ->assertRedirect(route('admin.home'));
        return $user;
    }

    public function test_idle_admin_must_sign_in_again_at_thirty_minutes(): void
    {
        $this->login();
        $this->travel(30)->minutes();
        $this->get(route('admin.home'))->assertRedirect(route('login', ['expired' => 1]))
            ->assertSessionMissing('admin.last_activity');
        $this->assertGuest();
        $this->get(route('login', ['expired' => 1]))->assertOk()->assertSee('Your admin session has expired');
    }

    public function test_public_browsing_does_not_extend_admin_access(): void
    {
        $this->login();
        $last = session('admin.last_activity');
        $this->travel(20)->minutes();
        $this->get(route('home'))->assertOk()->assertSessionHas('admin.last_activity', $last);
        $this->travel(11)->minutes();
        $this->get(route('about'))->assertOk()->assertSessionHas('admin.last_activity', $last);
        $this->get(route('admin.news.index'))->assertRedirect(route('login', ['expired' => 1]));
        $this->assertGuest();
    }

    public function test_admin_activity_extends_access_but_status_checks_do_not(): void
    {
        $this->login();
        $this->travel(20)->minutes();
        $this->getJson(route('admin.session.status'))->assertOk()->assertJsonPath('remaining_seconds', 600);
        $this->postJson(route('admin.session.activity'))->assertOk()->assertJsonPath('remaining_seconds', 1800);
        $this->travel(20)->minutes();
        $this->get(route('admin.news.index'))->assertOk()->assertSessionHas('admin.last_activity', now()->timestamp);
        $this->travel(30)->minutes();
        $this->getJson(route('admin.session.status'))->assertUnauthorized();
        $this->assertGuest();
    }

    public function test_expired_activity_cannot_restart_the_session(): void
    {
        $this->login();
        $this->travel(31)->minutes();
        $this->postJson(route('admin.session.activity'))->assertUnauthorized();
        $this->assertGuest();
    }

    public function test_warning_window_can_be_renewed_without_changing_the_timeout_policy(): void
    {
        $this->login();
        $last = session('admin.last_activity');
        $this->travel(29)->minutes();
        $this->getJson(route('admin.session.status'))->assertOk()
            ->assertJsonPath('remaining_seconds', 60)->assertSessionHas('admin.last_activity', $last);
        $this->postJson(route('admin.session.activity'))->assertOk()
            ->assertJsonPath('remaining_seconds', 1800);
        $this->travel(29)->minutes();
        $this->getJson(route('admin.session.status'))->assertOk()->assertJsonPath('remaining_seconds', 60);
        $this->travel(60)->seconds();
        $token = session()->token();
        $this->postJson(route('admin.session.activity'))->assertUnauthorized()
            ->assertSessionMissing('admin.last_activity');
        $this->assertGuest();
        $this->assertNotSame($token, session()->token());
    }

    public function test_warning_logout_uses_existing_session_invalidation(): void
    {
        $this->login();
        $this->travel(29)->minutes();
        $token = session()->token();
        $this->postJson(route('admin.logout'))->assertRedirect(route('login'))
            ->assertSessionMissing('admin.last_activity');
        $this->assertGuest();
        $this->assertNotSame($token, session()->token());
        $this->getJson(route('admin.session.status'))->assertUnauthorized();
    }

    public function test_admin_pages_include_one_warning_and_the_configured_deadline(): void
    {
        $this->login();
        config(['admin.idle_timeout' => 10]);
        $response = $this->get(route('admin.home'))->assertOk()
            ->assertSee('data-timeout="600"', false)
            ->assertSee('data-remaining="600"', false)
            ->assertSee(route('admin.logout'))
            ->assertSee('Your Session Is About to Expire')
            ->assertSee('Stay Logged In');
        $this->assertSame(1, substr_count($response->getContent(), 'id="admin-session-warning"'));
        $this->get(route('home'))->assertDontSee('id="admin-session-warning"', false);
    }

    public function test_expired_mutation_is_rejected_before_changing_data(): void
    {
        $this->login();
        $news = News::create(['title' => 'Keep me', 'news_date' => '2026-10-16', 'image' => 'news/keep.jpg', 'url' => '']);
        $this->travel(31)->minutes();
        $this->delete(route('admin.news.destroy', $news))->assertRedirect(route('login', ['expired' => 1]));
        $this->assertDatabaseHas('news', ['id' => $news->id]);
    }

    public function test_login_page_rejects_expired_auth_instead_of_redirecting_to_admin(): void
    {
        $this->login();
        $this->travel(31)->minutes();
        $this->get(route('login'))->assertRedirect(route('login', ['expired' => 1]));
        $this->assertGuest();
    }

    public function test_preexisting_session_without_admin_timestamp_requires_fresh_login(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get(route('admin.gallery.index'))->assertRedirect(route('login', ['expired' => 1]));
        $this->assertGuest();
    }

    public function test_old_remember_cookie_cannot_restore_admin_access(): void
    {
        $user = User::factory()->create(['remember_token' => 'previous-remember-token']);
        $cookie = Auth::guard()->getRecallerName();
        $this->withCookie($cookie, $user->id.'|'.$user->remember_token.'|'.$user->password)
            ->get(route('admin.home'))->assertRedirect(route('login', ['expired' => 1]));
        $this->assertGuest();
        $this->assertNotSame('previous-remember-token', $user->fresh()->remember_token);
    }

    public function test_session_endpoints_require_authentication_and_admin_responses_are_not_cached(): void
    {
        $this->getJson(route('admin.session.status'))->assertUnauthorized();
        $this->postJson(route('admin.session.activity'))->assertUnauthorized();
        $this->login();
        $response = $this->get(route('admin.news.index'))->assertOk();
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->get(route('login'))->assertRedirect(route('admin.home'));
    }
}
