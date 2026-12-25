<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class HomeSection extends Model
{
    protected $table = 'home_sections';

    protected $fillable = [
        'sections',
        'sectionContent',
    ];

    protected $casts = [
        'sections'       => 'array',
        'sectionContent' => 'array',
    ];

    protected static ?bool $hasSectionContentCol = null;

    /**
     * Ensure 'sectionContent' column exists, attempting to add it automatically if missing.
     */
    public static function ensureSectionContentColumn(): bool
    {
        if (static::$hasSectionContentCol !== null) {
            return static::$hasSectionContentCol;
        }

        try {
            if (Schema::hasColumn('home_sections', 'sectionContent')) {
                return static::$hasSectionContentCol = true;
            }

            Schema::table('home_sections', function ($table) {
                $table->json('sectionContent')->nullable()->after('sections');
            });

            return static::$hasSectionContentCol = Schema::hasColumn('home_sections', 'sectionContent');
        } catch (\Throwable $e) {
            return static::$hasSectionContentCol = false;
        }
    }

    public function getFillable(): array
    {
        $fillable = $this->fillable;
        if (! static::ensureSectionContentColumn()) {
            $fillable = array_values(array_diff($fillable, ['sectionContent']));
        }
        return $fillable;
    }

    /**
     * The 10 recognized home section IDs.
     */
    public static array $validSections = [
        'hero',
        'about',
        'services',
        'portfolio',
        'stats',
        'clients',
        'testimonials',
        'blog',
        'faq',
        'cta',
    ];

    /**
     * Metadata for all 10 toggleable home sections (matching frontend UI).
     */
    public static array $sectionMetadata = [
        'hero' => [
            'id'          => 'hero',
            'key'         => 'hero',
            'name'        => 'Hero Section / Slider / Video',
            'title'       => 'Hero Section / Slider / Video',
            'description' => 'Main header showcase, headline, call-to-action buttons, and visual media.',
        ],
        'about' => [
            'id'          => 'about',
            'key'         => 'about',
            'name'        => 'About & Brand Story Section',
            'title'       => 'About & Brand Story Section',
            'description' => 'Company introduction, mission, storyboards, and value differentiators.',
        ],
        'services' => [
            'id'          => 'services',
            'key'         => 'services',
            'name'        => 'Services & Solutions Showcase',
            'title'       => 'Services & Solutions Showcase',
            'description' => 'Feature grids, service cards, bento displays, and offering highlights.',
        ],
        'portfolio' => [
            'id'          => 'portfolio',
            'key'         => 'portfolio',
            'name'        => 'Portfolio & Case Studies Stack',
            'title'       => 'Portfolio & Case Studies Stack',
            'description' => 'Featured client projects, interactive tabs, screenshots, and case study previews.',
        ],
        'stats' => [
            'id'          => 'stats',
            'key'         => 'stats',
            'name'        => 'Stats, Key Metrics & Achievements',
            'title'       => 'Stats, Key Metrics & Achievements',
            'description' => 'Animated counters, company numbers, projects completed, and trust statistics.',
        ],
        'clients' => [
            'id'          => 'clients',
            'key'         => 'clients',
            'name'        => 'Client Logos & Marquee Strip',
            'title'       => 'Client Logos & Marquee Strip',
            'description' => 'Brand partner logos, curved loop text marquee, and corporate trust strip.',
        ],
        'testimonials' => [
            'id'          => 'testimonials',
            'key'         => 'testimonials',
            'name'        => 'Testimonials & Reviews Wall',
            'title'       => 'Testimonials & Reviews Wall',
            'description' => 'Client reviews, quote sliders, star ratings, and video feedback.',
        ],
        'blog' => [
            'id'          => 'blog',
            'key'         => 'blog',
            'name'        => 'Latest Insights & Blog Bento',
            'title'       => 'Latest Insights & Blog Bento',
            'description' => 'Recent articles, tech trends, thought leadership, and news cards.',
        ],
        'faq' => [
            'id'          => 'faq',
            'key'         => 'faq',
            'name'        => 'FAQ & Accordion Questions',
            'title'       => 'FAQ & Accordion Questions',
            'description' => 'Frequently asked questions with expandable answer drawers.',
        ],
        'cta' => [
            'id'          => 'cta',
            'key'         => 'cta',
            'name'        => 'Call-to-Action & Contact Banner',
            'title'       => 'Call-to-Action & Contact Banner',
            'description' => 'High-conversion banner inviting users to schedule consultations or contact sales.',
        ],
    ];

    /**
     * Default visibility map (all true).
     */
    public static function defaults(): array
    {
        $map = [];
        foreach (static::$validSections as $sec) {
            $map[$sec] = true;
        }
        return $map;
    }

    public static function isValidSection(string $sectionId): bool
    {
        return in_array($sectionId, static::$validSections, true);
    }

    /**
     * Default editable copy/labels for each homepage section.
     */
    public static function defaultSectionContent(): array
    {
        return [
            'about' => [
                'badge'                 => 'About Us',
                'verifiedBadgeTitle'    => '100% Verified Care',
                'verifiedBadgeSubtitle' => 'Verified Quality & Care Standard',
                'visitorBadgeTitle'     => 'Website Visitors',
                'visitorBadgeSubtitle'  => 'Total visitors since launch',
                'primaryButtonText'     => 'Learn More',
                'secondaryButtonText'   => 'Book a Consultation',
            ],
            'services' => [
                'badge'             => 'Services',
                'title'             => 'The Best Quality Wellness Services You Can Get',
                'subtitle'          => 'Comprehensive medical treatments and personalized clinical specialties tailored to your needs.',
                'ctaButtonText'     => 'Explore All Services',
                'displayMode'       => 'carousel',
                'carouselPerView'   => 3,
                'autoScroll'        => true,
                'autoScrollSeconds' => 3.5,
            ],
            'servicesPage' => [
                'displayMode'       => 'grid',
                'carouselPerView'   => 3,
                'autoScroll'        => true,
                'autoScrollSeconds' => 3.5,
            ],
            'stats' => [
                'badge'    => 'Why Choose Us',
                'title'    => 'Trusted Outcomes & Results',
                'subtitle' => 'Proven clinical care, compassionate guidance, and measurable patient success.',
            ],
            'events' => [
                'badge'         => 'Upcoming Workshops & Sessions',
                'title'         => 'Events & Community Seminars',
                'subtitle'      => 'Join our interactive workshops, webinars, and expert sessions.',
                'ctaButtonText' => 'View All Events',
            ],
            'gallery' => [
                'badge'         => 'Gallery',
                'title'         => 'Inside Our Centre',
                'subtitle'      => 'Explore our welcoming clinical spaces, consultation rooms, and patient care environment.',
                'ctaButtonText' => 'View Full Gallery',
            ],
            'testimonials' => [
                'badge'    => 'Patient Stories',
                'title'    => 'What Our Patients Say',
                'subtitle' => 'Real experiences and heartfelt journeys shared by families we have supported.',
            ],
            'blog' => [
                'badge'         => 'Latest Insights',
                'title'         => 'Latest Articles & Insights',
                'subtitle'      => 'Evidence-based guidance, wellness tips, and expert perspectives from our care team.',
                'ctaButtonText' => 'Read All Articles',
            ],
            'faq' => [
                'badge'    => 'FAQs',
                'title'    => 'Frequently Asked Questions',
                'subtitle' => 'Clear answers to common questions about consultations, treatments, and visits.',
            ],
            'contact' => [
                'badge'               => 'Get In Touch',
                'title'               => 'Schedule Your Consultation',
                'subtitle'            => 'Reach out to our care team for appointments, guidance, or any questions.',
                'phoneCardLabel'      => 'Phone Helpline',
                'phoneCardNote'       => 'Mon - Sat: 9:30 AM - 1:30 PM, 4:00 PM - 8:00 PM',
                'addressCardLabel'    => 'Clinic Address',
                'addressCardNote'     => 'Main Office • Reserved Visitor Parking',
                'emailCardLabel'      => 'Write Us',
                'emailCardNote'       => 'Response within 24 business hours',
                'hoursCardLabel'      => 'Consultation Hours',
                'hoursTrustBadges'    => ['100% Confidential', 'Certified Specialists'],
                'formTitle'           => 'Request Consultation / Send Inquiry',
                'formSubtitle'        => 'Fill out this quick form and our clinical coordinator will be in touch with you promptly.',
                'fullNameLabel'       => 'FULL NAME *',
                'fullNamePlaceholder' => 'e.g., Priya Sharma',
                'phoneLabel'          => 'CONTACT NUMBER *',
                'phonePlaceholder'    => 'e.g., +91 98765 43210',
                'emailLabel'          => 'EMAIL ADDRESS',
                'emailPlaceholder'    => 'e.g., name@example.com',
                'serviceLabel'        => 'SERVICE OF INTEREST',
                'modeLabel'           => 'CONSULTATION MODE',
                'timeSlotLabel'       => 'PREFERRED TIME SLOT',
                'messageLabel'        => 'YOUR MESSAGE / QUESTIONS (OPTIONAL)',
                'messagePlaceholder'  => 'Please share any specific medical questions, past records, or preferred dates...',
                'submitButtonText'    => 'Send Consultation Request',
                'formTrustBadges'     => ['100% Confidential', '24h Response'],
                'consultationModes'   => ['In-Person Visit', 'Online Video Consultation'],
                'timeSlots'           => ['Morning (9:30 AM - 1:30 PM)', 'Evening (4:00 PM - 8:00 PM)', 'Sunday (11:00 AM - 1:00 PM)'],
            ],
        ];
    }

    public static function isValidContentSection(string $sectionId): bool
    {
        return static::isValidSection($sectionId)
            || array_key_exists($sectionId, static::defaultSectionContent());
    }

    /**
     * Return merged sectionContent map (saved values overlaid on defaults).
     */
    public function getSectionContent(): array
    {
        $defaults = static::defaultSectionContent();
        $saved = is_array($this->sectionContent) ? $this->sectionContent : [];

        $merged = [];
        foreach ($defaults as $key => $defaultValues) {
            $sectionSaved = isset($saved[$key]) && is_array($saved[$key]) ? $saved[$key] : [];
            $merged[$key] = array_merge($defaultValues, $sectionSaved);
        }

        foreach ($saved as $key => $sectionSaved) {
            if (! array_key_exists($key, $merged) && is_array($sectionSaved)) {
                $merged[$key] = $sectionSaved;
            }
        }

        return $merged;
    }

    /**
     * Get or initialize the singleton record.
     */
    public static function getSingleton(): static
    {
        $record = static::first();
        if (! $record) {
            $record = static::create([
                'sections' => static::defaults(),
            ]);
        }
        return $record;
    }

    /**
     * Return normalized sections map with all 10 keys present as booleans.
     */
    public function getMap(): array
    {
        $current = is_array($this->sections) ? $this->sections : [];
        $defaults = static::defaults();

        $map = [];
        foreach (static::$validSections as $sec) {
            $map[$sec] = isset($current[$sec]) ? (bool) $current[$sec] : $defaults[$sec];
        }

        return $map;
    }

    /**
     * Return detailed list of sections with title, description, and status for UI cards.
     */
    public function getDetailedList(): array
    {
        $map = $this->getMap();
        $list = [];

        foreach (static::$sectionMetadata as $id => $meta) {
            $enabled = $map[$id] ?? true;
            $list[] = array_merge($meta, [
                'enabled' => (bool) $enabled,
                'visible' => (bool) $enabled,
                'status'  => $enabled ? 'visible' : 'hidden',
            ]);
        }

        return $list;
    }
}

