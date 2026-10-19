<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ModalAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_json_login_returns_admin_destination_without_persistent_login(): void
    {
        $this->freezeTime();
        $user = User::factory()->create(['password' => 'ExamplePassword123']);
        $this->withSession(['url.intended' => 'https://example.com/unrelated'])->postJson(route('admin.login.store'), [
            'email' => $user->email, 'password' => 'ExamplePassword123', 'remember' => '1',
        ])->assertOk()->assertExactJson(['redirect' => route('admin.home')])
            ->assertCookieMissing(Auth::guard()->getRecallerName())->assertSessionMissing('url.intended');
        $this->assertAuthenticatedAs($user);
        $this->assertSame(now()->timestamp, session('admin.last_activity'));
        $this->get('/admin')->assertOk()->assertSee('Recent News');
        $this->get('/admin/news')->assertOk();
    }

    public function test_modal_login_without_remember_does_not_issue_a_remember_cookie(): void
    {
        $user = User::factory()->create(['password' => 'ExamplePassword123']);
        $this->postJson(route('admin.login.store'), ['email' => $user->email, 'password' => 'ExamplePassword123'])
            ->assertOk()->assertCookieMissing(Auth::guard()->getRecallerName());
        $this->assertAuthenticatedAs($user);
    }

    public function test_validation_and_bad_credentials_return_json_without_authenticating(): void
    {
        $this->postJson(route('admin.login.store'), ['email' => '', 'password' => ''])
            ->assertUnprocessable()->assertJsonValidationErrors(['email', 'password']);
        $this->postJson(route('admin.login.store'), ['email' => 'nobody@example.com', 'password' => 'incorrect'])
            ->assertUnprocessable()->assertJsonValidationErrors('email')->assertJsonMissingPath('redirect');
        $this->assertGuest();
        $this->get('/admin/news')->assertRedirect(route('login'));
    }

    public function test_failed_modal_attempts_are_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson(route('admin.login.store'), ['email' => 'limited@example.com', 'password' => 'incorrect'])->assertUnprocessable();
        }
        $this->postJson(route('admin.login.store'), ['email' => 'limited@example.com', 'password' => 'incorrect'])
            ->assertUnprocessable()->assertJsonPath('errors.email.0', fn ($message) => str_contains($message, 'Too many attempts'));
        $this->assertGuest();
    }

    public function test_logout_invalidates_the_session_and_protects_admin_again(): void
    {
        $user = User::factory()->create(['password' => 'ExamplePassword123']);
        $this->postJson(route('admin.login.store'), ['email' => $user->email, 'password' => 'ExamplePassword123', 'remember' => true])->assertOk();
        $this->withSession(['private_marker' => 'remove-me'])->post(route('admin.logout'))
            ->assertRedirect(route('login'))->assertSessionMissing('private_marker');
        $this->assertGuest();
        $this->get('/admin/news')->assertRedirect(route('login'));
    }
}
