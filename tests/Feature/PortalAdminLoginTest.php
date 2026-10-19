<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class PortalAdminLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_links_preserve_xampp_subdirectory(): void
    {
        $this->actingAs(User::factory()->create())->withSession(['admin.last_activity' => now()->timestamp]);
        $this->call('GET', 'http://localhost/smart-iskandar-puteri/public/admin', [], [], [], [
            'SCRIPT_NAME' => '/smart-iskandar-puteri/public/index.php',
            'SCRIPT_FILENAME' => public_path('index.php'),
            'PHP_SELF' => '/smart-iskandar-puteri/public/index.php',
        ])->assertOk()->assertSee('href="http://localhost/smart-iskandar-puteri/public/admin/news"', false)->assertSee('Recent News');
    }

    public function test_dedicated_login_page_and_public_modal_link(): void
    {
        $this->get(route('login'))->assertOk()
            ->assertSee('Portal Admin Login')->assertSee('Email or Username')
            ->assertSee('login-brand-panel')->assertSee('login-form-panel')
            ->assertSee('css/admin-login.css')->assertSee('js/admin-login.js')
            ->assertDontSee('admin-sidebar')->assertDontSee('Forgot password');
        $this->get(route('home'))->assertOk()
            ->assertSee('href="'.route('login').'" data-profile-admin', false)
            ->assertSee('Coming soon')->assertDontSee('data-profile-form');
    }

    public function test_email_form_login_redirects_to_admin_without_persistent_login(): void
    {
        $user = User::factory()->create(['password' => 'ExamplePassword123']);
        $this->from(route('login'))->post(route('admin.login.store'), [
            'email' => $user->email, 'password' => 'ExamplePassword123', 'remember' => '1',
        ])->assertRedirect(route('admin.home'))->assertCookieMissing(Auth::guard()->getRecallerName());
        $this->assertAuthenticatedAs($user);
        $this->get(route('login'))->assertRedirect(route('admin.home'));
    }

    public function test_username_sign_in_is_case_insensitive(): void
    {
        $user = User::factory()->create(['username' => 'portal.editor', 'password' => 'ExamplePassword123']);
        $this->post(route('admin.login.store'), [
            'email' => 'PORTAL.EDITOR', 'password' => 'ExamplePassword123',
        ])->assertRedirect(route('admin.home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_failed_login_preserves_identity_but_never_password(): void
    {
        $this->from(route('login'))->post(route('admin.login.store'), [
            'email' => 'unknown.editor', 'password' => 'WrongPassword123', 'remember' => '1',
        ])->assertRedirect(route('login'))->assertSessionHasErrors('email')
            ->assertSessionHasInput('email', 'unknown.editor')
            ->assertSessionMissing('_old_input.password');
        $this->get(route('login'))->assertOk()->assertSee('Unable to sign in')
            ->assertSee('value="unknown.editor"', false)->assertDontSee('WrongPassword123');
        $this->assertGuest();
    }

    public function test_display_names_are_not_used_as_usernames(): void
    {
        User::factory()->create(['name' => 'DisplayName', 'password' => 'ExamplePassword123']);
        $this->from(route('login'))->post(route('admin.login.store'), [
            'email' => 'DisplayName', 'password' => 'ExamplePassword123',
        ])->assertRedirect(route('login'))->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_command_creates_an_optional_unique_username(): void
    {
        $this->artisan('admin:create', ['--username' => 'Portal.Editor'])
            ->expectsQuestion('Administrator name', 'Portal Editor')
            ->expectsQuestion('Administrator email', 'editor@example.com')
            ->expectsQuestion('Password (at least 12 characters)', 'ExamplePassword123')
            ->expectsQuestion('Confirm password', 'ExamplePassword123')->assertSuccessful();
        $this->assertDatabaseHas('users', ['email' => 'editor@example.com', 'username' => 'portal.editor']);
        $this->artisan('admin:create', ['--username' => 'portal.editor'])
            ->expectsQuestion('Administrator name', 'Another Editor')
            ->expectsQuestion('Administrator email', 'another@example.com')
            ->expectsQuestion('Password (at least 12 characters)', 'ExamplePassword123')
            ->expectsQuestion('Confirm password', 'ExamplePassword123')->assertFailed();
        $this->assertDatabaseMissing('users', ['email' => 'another@example.com']);
    }
}
