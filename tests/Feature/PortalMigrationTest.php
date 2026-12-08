<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PortalMigrationTest extends TestCase
{
    use RefreshDatabase;

    public static function pages(): array
    {
        return [
            'about' => ['/about', 'about'],
            'achievements' => ['/achievements', 'achievements'],
            'dashboard' => ['/dashboard', 'dashboard'],
            'domains' => ['/domains', 'domains'],
            'gallery' => ['/gallery', 'gallery'],
            'governance' => ['/governance', 'governance'],
            'index' => ['/', 'home'],
            'initiatives' => ['/initiatives', 'initiatives'],
            'intelligent-traffic-light' => ['/intelligent-traffic-light', 'intelligent-traffic-light'],
            'journey' => ['/journey', 'journey'],
            'news' => ['/news', 'news'],
            'parkmax' => ['/parkmax', 'parkmax'],
            'smart-economy' => ['/smart-economy', 'smart-economy'],
            'smart-environment' => ['/smart-environment', 'smart-environment'],
            'smart-governance' => ['/smart-governance', 'smart-governance'],
            'smart-infrastructure' => ['/smart-infrastructure', 'smart-infrastructure'],
            'smart-living' => ['/smart-living', 'smart-living'],
            'smart-mobility' => ['/smart-mobility', 'smart-mobility'],
            'smart-people' => ['/smart-people', 'smart-people'],
        ];
    }

    #[DataProvider('pages')]
    public function test_existing_pages_render_with_shared_navigation_and_resolvable_assets(string $path, string $name): void
    {
        $response = $this->get($path)->assertOk();
        $html = $response->getContent();
        $this->assertStringContainsString('id="primary-navigation"', $html);
        $this->assertStringContainsString('<h1', $html);
        $this->assertStringContainsString('js/page-heroes.js', $html);
        $this->assertSame(1, substr_count($html, 'id="profile-login-modal"'));
        $this->assertStringContainsString('aria-controls="profile-login-modal"', $html);
        $this->assertStringContainsString('href="'.route('login').'" data-profile-admin', $html);
        $this->assertStringNotContainsString('data-profile-form', $html);
        $this->assertStringContainsString('type="button" disabled aria-disabled="true"', $html);
        $this->assertStringNotContainsString('@include(', $html);
        $this->assertStringNotContainsString('@extends(', $html);
        $dom = new DOMDocument();
        @$dom->loadHTML($html);
        $xpath = new DOMXPath($dom);
        foreach ($xpath->query('//*[@src or @href]') as $node) {
            foreach (['src', 'href'] as $attribute) {
                $value = $node->getAttribute($attribute);
                $asset = rawurldecode(parse_url($value, PHP_URL_PATH) ?? '');
                if (preg_match('~^/(?:images|css|js)/~', $asset)) {
                    $this->assertFileExists(public_path(ltrim($asset, '/')), $path.': '.$asset);
                }
            }
        }
        $this->assertSame(url($path), route($name));
    }

    #[DataProvider('pages')]
    public function test_original_php_bookmarks_redirect_with_query_strings(string $path, string $name): void
    {
        $legacy = $path === '/' ? '/index.php' : $path.'.php';
        $this->get($legacy.'?lang=bm')->assertRedirect(url($path).'?lang=bm');
    }

    public function test_domain_aliases_validate_the_domain_parameter(): void
    {
        foreach (['governance', 'economy', 'living', 'people', 'mobility', 'environment', 'infrastructure'] as $domain) {
            $this->get('/domain-indicators.php?domain='.$domain)->assertRedirect(route('smart-'.$domain));
        }
        $this->get('/domain-indicators?domain=unknown')->assertRedirect(route('domains'));
        $this->get('/domain-indicators?domain[]=mobility')->assertRedirect(route('domains'));
    }

    public function test_domain_card_counts_and_inline_filter_initializers_are_preserved(): void
    {
        foreach (['governance' => 8, 'economy' => 4, 'living' => 15, 'people' => 8, 'mobility' => 9, 'environment' => 9, 'infrastructure' => 9] as $domain => $count) {
            $html = $this->get('/smart-'.$domain)->assertOk()->getContent();
            $this->assertSame($count, substr_count($html, 'class="governance-indicator"'));
            $this->assertStringContainsString('id="indicator-search"', $html);
            $this->assertStringContainsString('id="indicator-category"', $html);
            $this->assertMatchesRegularExpression('~</main>\s*<script>~', $html);
            $this->assertStringContainsString('href="'.route('domains').'"', $html);
            $this->assertStringContainsString('href="'.route('initiatives').'"', $html);
        }
    }

    public function test_gallery_album_payload_and_viewer_controls_survive_conversion(): void
    {
        $html = $this->get('/gallery')->assertOk()->getContent();
        foreach (['gallery-download', 'gallery-fullscreen', 'gallery-close', 'gallery-photo'] as $id) {
            $this->assertStringContainsString('id="'.$id.'"', $html);
        }
        preg_match_all('~<script[^>]*type="application/json"[^>]*>(.*?)</script>~s', $html, $scripts);
        $this->assertNotEmpty($scripts[1]);
        foreach ($scripts[1] as $json) {
            $this->assertIsArray(json_decode($json, true, 512, JSON_THROW_ON_ERROR));
        }
    }

    public function test_phone_component_can_render_repeatedly_without_global_functions(): void
    {
        $this->get('/parkmax')->assertOk()->assertSee('pm-phone', false);
        $this->get('/parkmax')->assertOk()->assertSee('E-Coupon', false);
    }

    public function test_missing_pages_are_not_used_as_arbitrary_view_paths(): void
    {
        $this->get('/unknown-page')->assertNotFound();
        $this->get('/.env')->assertNotFound();
    }
}
