<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_the_public_landing_page(): void
    {
        $response = $this->get(route('landing'));

        $response->assertOk()
            ->assertSee('Empowering Students.')
            ->assertSee('Serving Communities.')
            ->assertSee('Student Portal')
            ->assertSee('data-hero-slideshow', false)
            ->assertSee('data-hero-slide', false)
            ->assertSee('data-hero-next', false)
            ->assertSee(asset('images/landing/hero-first-aid.webp'), false)
            ->assertSee(asset('images/landing/hero-rotc-leadership.webp'), false)
            ->assertSee(asset('images/landing/component-rotc-leadership.webp'), false)
            ->assertSee(asset('images/landing/component-cwts-community-service.webp'), false)
            ->assertSee(asset('images/landing/component-lts-literacy-session.webp'), false)
            ->assertDontSee('data-hero-video', false)
            ->assertSee('All components')
            ->assertSee('data-gallery-filter="rotc"', false)
            ->assertSee('data-gallery-filter="cwts"', false)
            ->assertSee('data-gallery-filter="lts"', false)
            ->assertDontSee('data-gallery-filter="photo"', false)
            ->assertDontSee('data-gallery-filter="video"', false)
            ->assertSee(asset('images/landing/activity-rotc-first-aid.webp'), false)
            ->assertSee(asset('images/landing/activity-cwts-environment.webp'), false)
            ->assertSee(asset('images/landing/activity-lts-literacy.webp'), false)
            ->assertSee('Disaster Readiness and First-Aid Training')
            ->assertSee('Environmental Community Action')
            ->assertSee('Community Reading and Learning Session')
            ->assertSee('Scroll for program details')
            ->assertSee('images/characters/snapie-qr.webp', false)
            ->assertSee(route('register'), false)
            ->assertSee(route('serial-numbers.verify'), false);
    }

    public function test_legacy_component_images_are_replaced_with_local_landing_assets(): void
    {
        SystemSetting::create([
            'key' => 'landing_page_content',
            'value' => json_encode(array_replace(SystemSetting::LANDING_PAGE_DEFAULTS, [
                'rotc_image_url' => 'https://tau.edu.ph/images/Content/2025/613.png',
                'cwts_image_url' => 'https://tau.edu.ph/images/Content/2026/64.png',
                'lts_image_url' => 'https://www.tau.edu.ph/images/2025/Content/509.png',
            ]), JSON_THROW_ON_ERROR),
        ]);

        $this->get(route('landing'))
            ->assertOk()
            ->assertSee(asset('images/landing/component-rotc-leadership.webp'), false)
            ->assertSee(asset('images/landing/component-cwts-community-service.webp'), false)
            ->assertSee(asset('images/landing/component-lts-literacy-session.webp'), false)
            ->assertDontSee('https://tau.edu.ph/images/Content/2025/613.png', false);
    }

    public function test_public_landing_page_only_shows_current_announcements_marked_as_public(): void
    {
        Announcement::create([
            'title' => 'Visible NSTP advisory',
            'body' => 'This notice should be visible on the public landing page.',
            'audience' => 'students',
            'is_public' => true,
            'status' => 'published',
            'published_at' => now()->subMinute(),
        ]);

        Announcement::create([
            'title' => 'Portal-only student advisory',
            'body' => 'This notice requires a portal account.',
            'audience' => 'students',
            'is_public' => false,
            'status' => 'published',
            'published_at' => now()->subMinute(),
        ]);

        Announcement::create([
            'title' => 'Internal facilitator advisory',
            'body' => 'This notice is for facilitators only.',
            'audience' => 'facilitators',
            'is_public' => false,
            'status' => 'published',
            'published_at' => now()->subMinute(),
        ]);

        Announcement::create([
            'title' => 'Draft advisory',
            'body' => 'This notice is still a draft.',
            'audience' => 'all',
            'status' => 'draft',
        ]);

        $this->get(route('landing'))
            ->assertOk()
            ->assertSee('data-back-to-top', false)
            ->assertSee('aria-label="Back to top"', false)
            ->assertSee('Visible NSTP advisory')
            ->assertDontSee('Portal-only student advisory')
            ->assertDontSee('Internal facilitator advisory')
            ->assertDontSee('Draft advisory');
    }

    public function test_authenticated_user_can_view_the_public_landing_page(): void
    {
        $student = User::factory()->create(['role' => 'student', 'status' => 'active']);

        $this->actingAs($student)
            ->get(route('landing'))
            ->assertOk()
            ->assertSee('Empowering Students.')
            ->assertSee('Student Portal');
    }
}
