<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class SystemSetting extends Model
{
    public const INACTIVITY_TIMEOUT_DEFAULT = 30;

    public const BRANDING_DEFAULTS = [
        'organization_name' => 'Tarlac Agricultural University',
        'organization_short_name' => 'TAU',
        'program_name' => 'National Service Training Program',
        'program_short_name' => 'NSTP',
        'platform_name' => 'Smart NSTP Management and AI-Integrated Platform',
        'organization_website' => 'https://www.tau.edu.ph',
        'organization_logo_path' => null,
        'program_logo_path' => null,
    ];

    public const STUDENT_ID_DESIGN_DEFAULTS = [
        'title' => 'STUDENT ID',
        'primary_color' => '#123B70',
        'secondary_color' => '#2878CE',
        'accent_color' => '#27A78B',
        'footer_text' => 'Official identification for enrolled NSTP students',
        'show_course' => true,
        'show_component' => true,
        'show_emergency_contact' => true,
    ];

    public const SYSTEM_COLOR_DEFAULTS = [
        'primary_color' => '#2563EB',
        'secondary_color' => '#10264B',
        'accent_color' => '#15996F',
    ];

    public const LANDING_PAGE_DEFAULTS = [
        'hero_slide_1_url' => '/images/landing/hero-first-aid.webp',
        'hero_slide_2_url' => '/images/landing/hero-rotc-leadership.webp',
        'hero_slide_3_url' => '/images/landing/hero-community-environment.webp',
        'hero_slide_4_url' => '/images/landing/hero-literacy-service.webp',
        'hero_brand' => 'Smart NSTP',
        'hero_line_1' => 'Empowering Students.',
        'hero_line_2' => 'Serving Communities.',
        'hero_line_3' => 'Building Future Leaders.',
        'hero_lead_1' => 'Purposeful training, civic responsibility, and community engagement.',
        'hero_lead_2' => 'One digital platform for every TAU NSTP journey.',
        'about_eyebrow' => 'About the program',
        'about_title' => 'National Service Training Program',
        'about_lead' => 'The National Service Training Program develops civic consciousness, defense preparedness, and a genuine commitment to nation-building among Filipino youth.',
        'about_body' => 'At TAU, students choose a path that matches how they want to serve—through military training, community welfare initiatives, or literacy education. Smart NSTP supports that journey from registration and enrollment to attendance, assessment, community engagement, and completion.',
        'about_law_title' => 'Republic Act No. 9163',
        'about_law_body' => "The NSTP Act of 2001 established ROTC, CWTS, and LTS as the program's three components.",
        'components_eyebrow' => 'Program options',
        'components_title' => 'NSTP Program Components',
        'components_intro' => 'Students complete one of three components according to their chosen area of national and community service.',
        'rotc_image_url' => '/images/landing/component-rotc-leadership.webp',
        'rotc_title' => 'Military training and national defense readiness',
        'rotc_body' => 'ROTC provides military education and training that prepares students for national defense and public-service leadership.',
        'cwts_image_url' => '/images/landing/component-cwts-community-service.webp',
        'cwts_title' => 'Community welfare and civic engagement',
        'cwts_body' => 'CWTS equips students to design and carry out activities that improve health, education, environment, safety, and community welfare.',
        'lts_image_url' => '/images/landing/component-lts-literacy-session.webp',
        'lts_title' => 'Literacy and numeracy education',
        'lts_body' => 'LTS trains students to teach literacy and numeracy skills to children, out-of-school youth, and other community members who need support.',
        'activities_eyebrow' => 'News and media',
        'activities_title' => 'NSTP Activities and Updates',
        'activities_intro' => 'Explore official TAU stories from training grounds, campus initiatives, and community-centered activities.',
        'activities_credit' => 'Official media is published by the NSTP Office and authorized component coordinators.',
        'announcements_eyebrow' => 'Stay informed',
        'announcements_title' => 'Latest announcements.',
        'announcements_link_label' => 'View all in the portal',
        'announcements_empty_title' => 'Official announcements are published through Smart NSTP.',
        'announcements_empty_body' => 'Sign in to see notices for your component, section, schedules, requirements, and activities.',
        'services_eyebrow' => 'Online services',
        'services_title' => 'Public Services and Requests',
        'services_intro' => 'Access NSTP registration, records verification, assistance requests, and the student portal.',
        'snapie_title' => 'Need help choosing a service?',
        'snapie_body' => 'SNAPIE identifies the appropriate online request for your concern.',
        'faq_eyebrow' => 'Student information',
        'faq_title' => 'Frequently Asked Questions',
        'faq_intro' => 'For enrollment- or section-specific concerns, contact your assigned facilitator or the NSTP Office.',
        'faq_1_question' => 'Who must take NSTP?',
        'faq_1_answer' => 'Students covered by the NSTP Act complete one of its three components—ROTC, CWTS, or LTS—as part of their degree requirements.',
        'faq_2_question' => 'How do I choose an NSTP component?',
        'faq_2_answer' => 'Start a student registration and follow the component-selection period announced by the NSTP Office. Availability may depend on the active academic term and section capacity.',
        'faq_3_question' => 'What should I prepare for registration?',
        'faq_3_answer' => 'Prepare your enrollment information, Certificate of Registration, a formal photo, and any component-specific supporting document requested by the system.',
        'faq_4_question' => 'Where can I check attendance and submissions?',
        'faq_4_answer' => 'Sign in to the Student Portal to view your section, attendance history, assigned activities, assessments, submitted documents, and completion progress.',
        'faq_5_question' => 'Can I verify an NSTP serial number online?',
        'faq_5_answer' => 'Yes. Use the public Serial Number Verifier and enter the serial number exactly as issued by the NSTP Office.',
        'faq_6_question' => 'Where can I see official NSTP announcements?',
        'faq_6_answer' => 'Current public notices appear on this landing page. Sign in to the portal for announcements specific to your component or section.',
        'faq_7_question' => 'Who can help with my registration concern?',
        'faq_7_answer' => 'Contact the NSTP Office or submit an assistance request through the public services section.',
        'faq_8_question' => 'Can I change my selected NSTP component?',
        'faq_8_answer' => 'Component changes depend on the active term, available slots, and approval of the NSTP Office.',
        'faq_9_question' => 'Where can I download learning materials?',
        'faq_9_answer' => 'Assigned learning materials are available in the Student Portal after you sign in.',
        'faq_10_question' => 'How will I know if I completed NSTP?',
        'faq_10_answer' => 'Your completion status, grades, requirements, and issued serial number can be reviewed through the Student Portal.',
        'contact_eyebrow' => 'Contact',
        'contact_title' => 'NSTP Office',
        'contact_body' => 'Visit the NSTP Office at Tarlac Agricultural University or use the Student Portal for enrollment-specific concerns.',
        'contact_primary_label' => 'Register for NSTP',
        'contact_secondary_label' => 'Visit TAU website',
        'footer_description' => 'Smart NSTP Management and AI-Integrated Platform',
        'footer_quick_links_title' => 'Quick links',
        'footer_services_title' => 'Student services',
        'footer_institution_title' => 'Institution',
        'footer_copyright' => '© LZPatalod 2026',
    ];

    protected $fillable = ['institution_id', 'key', 'value', 'updated_by'];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function branding(): array
    {
        if (! Schema::hasTable('system_settings')) {
            return self::BRANDING_DEFAULTS;
        }

        $stored = json_decode((string) static::query()->where('key', 'institution_branding')->value('value'), true);

        return array_replace(self::BRANDING_DEFAULTS, is_array($stored) ? array_intersect_key($stored, self::BRANDING_DEFAULTS) : []);
    }

    public static function brandingLogoUrl(string $type): string
    {
        $branding = self::branding();
        $key = $type === 'program' ? 'program_logo_path' : 'organization_logo_path';
        $fallback = $type === 'program' ? 'images/branding/nstp-logo.png' : 'images/branding/tau-logo.png';

        return filled($branding[$key] ?? null)
            ? Storage::disk('public')->url($branding[$key])
            : asset($fallback);
    }

    public static function studentIdDesign(): array
    {
        if (! Schema::hasTable('system_settings')) {
            return self::STUDENT_ID_DESIGN_DEFAULTS;
        }

        $stored = json_decode((string) static::query()->where('key', 'student_id_design')->value('value'), true);
        $design = array_replace(
            self::STUDENT_ID_DESIGN_DEFAULTS,
            is_array($stored) ? array_intersect_key($stored, self::STUDENT_ID_DESIGN_DEFAULTS) : []
        );

        foreach (['show_course', 'show_component', 'show_emergency_contact'] as $key) {
            $design[$key] = filter_var($design[$key], FILTER_VALIDATE_BOOL);
        }

        return $design;
    }

    public static function systemColors(): array
    {
        if (! Schema::hasTable('system_settings')) {
            return self::SYSTEM_COLOR_DEFAULTS;
        }

        $stored = json_decode((string) static::query()->where('key', 'system_colors')->value('value'), true);
        $colors = array_replace(
            self::SYSTEM_COLOR_DEFAULTS,
            is_array($stored) ? array_intersect_key($stored, self::SYSTEM_COLOR_DEFAULTS) : []
        );

        foreach ($colors as $key => $color) {
            if (! is_string($color) || preg_match('/^#[0-9A-Fa-f]{6}$/', $color) !== 1) {
                $colors[$key] = self::SYSTEM_COLOR_DEFAULTS[$key];
            }
        }

        return $colors;
    }

    public static function landingPageContent(): array
    {
        $stored = json_decode((string) static::query()->where('key', 'landing_page_content')->value('value'), true);
        $content = array_replace(self::LANDING_PAGE_DEFAULTS, is_array($stored) ? array_intersect_key($stored, self::LANDING_PAGE_DEFAULTS) : []);

        $legacyComponentImages = [
            'rotc_image_url' => 'https://tau.edu.ph/images/Content/2025/613.png',
            'cwts_image_url' => 'https://tau.edu.ph/images/Content/2026/64.png',
            'lts_image_url' => 'https://www.tau.edu.ph/images/2025/Content/509.png',
        ];

        foreach ($legacyComponentImages as $key => $legacyUrl) {
            if ($content[$key] === $legacyUrl) {
                $content[$key] = self::LANDING_PAGE_DEFAULTS[$key];
            }
        }

        return $content;
    }

    public static function inactivityTimeoutMinutes(): int
    {
        return max(1, min(1440, (int) static::query()
            ->where('key', 'inactivity_timeout_minutes')
            ->value('value') ?: self::INACTIVITY_TIMEOUT_DEFAULT));
    }

    public static function componentSelectionIsOpen(): bool
    {
        return static::query()
            ->where('key', 'component_selection_open')
            ->value('value') !== '0';
    }

    public static function studentRegistrationIsOpen(): bool
    {
        return static::query()->where('key', 'student_registration_open')->value('value') !== '0';
    }

    public static function studentRegistrationAcademicYear(): string
    {
        return static::query()->where('key', 'student_registration_academic_year')->value('value')
            ?: self::defaultStudentRegistrationAcademicYear();
    }

    public static function defaultStudentRegistrationAcademicYear(): string
    {
        $startYear = now()->month >= 6 ? now()->year : now()->year - 1;

        return $startYear.'-'.($startYear + 1);
    }

    public static function studentRegistrationSemester(): string
    {
        return static::query()->where('key', 'student_registration_semester')->value('value')
            ?: self::defaultStudentRegistrationSemester();
    }

    public static function defaultStudentRegistrationSemester(): string
    {
        return now()->month >= 6 ? 'first' : 'second';
    }

    public static function defaultPassingPercentage(): float
    {
        return max(1, min(99.99, (float) (static::query()
            ->where('key', 'default_passing_percentage')
            ->value('value') ?: 75)));
    }

    public static function defaultPassingGrade(): float
    {
        return max(1.01, min(4.99, (float) (static::query()
            ->where('key', 'default_passing_grade')
            ->value('value') ?: 3)));
    }

    public static function requiredDocumentsAreEnforced(): bool
    {
        return static::query()
            ->where('key', 'required_documents_enforced')
            ->value('value') !== '0';
    }
}
