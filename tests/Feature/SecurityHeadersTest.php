<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_response_contains_security_headers_without_technology_disclosure(): void
    {
        $response = $this->get('/login');

        $response->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(self), microphone=(), geolocation=()');

        $this->assertStringContainsString("frame-ancestors 'none'", (string) $response->headers->get('Content-Security-Policy'));
        $this->assertStringContainsString("script-src 'self' 'nonce-", (string) $response->headers->get('Content-Security-Policy'));
        $this->assertStringNotContainsString("'unsafe-inline'", (string) $response->headers->get('Content-Security-Policy'));
        $response->assertSee('nonce=', false);
        $this->assertFalse($response->headers->has('X-Powered-By'));
    }

    public function test_browser_readable_xsrf_cookie_is_not_issued(): void
    {
        $response = $this->get('/login');

        $cookieNames = array_map(
            static fn ($cookie) => $cookie->getName(),
            $response->headers->getCookies()
        );

        $this->assertNotContains('XSRF-TOKEN', $cookieNames);
    }

    public function test_hsts_is_only_sent_over_https(): void
    {
        $this->get('/login')->assertHeaderMissing('Strict-Transport-Security');
        $this->get('https://localhost/login')
            ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    }

    public function test_redirect_responses_do_not_disclose_a_response_body(): void
    {
        $response = $this->get('/admin/academic-terms');

        $response->assertRedirect('/login')
            ->assertHeader('Content-Length', '0');
        $this->assertSame('', $response->getContent());
    }

    public function test_public_asset_versions_use_content_hashes_instead_of_unix_timestamps(): void
    {
        $expectedVersion = substr(sha1_file(public_path('css/app.css')), 0, 12);

        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('css/app.css?v='.$expectedVersion, false);

        $this->get(route('serial-numbers.verify'))
            ->assertOk()
            ->assertSee('css/landing.css?v='.substr(sha1_file(public_path('css/landing.css')), 0, 12), false)
            ->assertSee('css/serial-number-verification.css?v='.substr(sha1_file(public_path('css/serial-number-verification.css')), 0, 12), false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('css/app.css?v='.$expectedVersion, false)
            ->assertSee('student-registration.js?v='.substr(sha1_file(public_path('js/student-registration.js')), 0, 12), false)
            ->assertSee('nonce=', false);
    }

    public function test_serial_number_query_is_html_escaped(): void
    {
        $payload = '"><script>alert(1)</script>';

        $this->get(route('serial-numbers.verify', ['student_name' => $payload]))
            ->assertOk()
            ->assertSee('&quot;&gt;&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee($payload, false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
