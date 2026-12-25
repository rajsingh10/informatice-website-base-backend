<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AdminModuleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventReviewController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\FeaturedController;
use App\Http\Controllers\FloatingButtonController;
use App\Http\Controllers\FooterController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HeroSlideController;
use App\Http\Controllers\HomeSectionController;
use App\Http\Controllers\InquiryController; // [Contact Page API]
use App\Http\Controllers\LayoutController;
use App\Http\Controllers\LegalPageController;
use App\Http\Controllers\MediaUploadController;
use App\Http\Controllers\NavbarController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SiteSettingController;
use App\Http\Controllers\StatController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\TopbarController;
use App\Http\Controllers\TrustController;
use App\Http\Controllers\CtaSectionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public direct aliases without prefix (e.g. /api/topbar, /api/services, /api/footer)
Route::get('hero-slides', [HeroSlideController::class, 'indexPublic']);
Route::get('hero', [HeroSlideController::class, 'indexPublic']);
Route::get('about', [AboutController::class, 'showPublic']);
Route::get('topbar', [TopbarController::class, 'showPublic']);
Route::match(['put', 'post'], 'topbar', [TopbarController::class, 'saveTopbar']);
Route::match(['put', 'post'], 'topbar/toggle', [TopbarController::class, 'toggle']);
Route::get('topbar/items', [TopbarController::class, 'getItems']);
Route::get('topbar/socials', [TopbarController::class, 'getItems']);
Route::get('services', [ServiceController::class, 'indexPublic']);
Route::get('services/{slug}', [ServiceController::class, 'showPublic']);
Route::get('featured', [FeaturedController::class, 'indexPublic']);
Route::get('is-featured', [FeaturedController::class, 'indexPublic']);
Route::get('is-feature', [FeaturedController::class, 'indexPublic']);
Route::get('isFeature', [FeaturedController::class, 'indexPublic']);
Route::get('isFeatured', [FeaturedController::class, 'indexPublic']);
Route::get('footer', [FooterController::class, 'showPublic']);
Route::get('floating-button', [FloatingButtonController::class, 'showPublic']);
Route::get('floating-cta', [FloatingButtonController::class, 'showPublic']);
Route::get('stats', [StatController::class, 'indexPublic']);
Route::get('trust', [TrustController::class, 'showPublic']);
Route::get('trusted-by', [TrustController::class, 'showPublic']);
Route::get('dashboard', [DashboardController::class, 'index']);

// CTA Section (Call To Action banner) — public aliases
Route::get('cta', [CtaSectionController::class, 'showPublic']);
Route::get('cta-section', [CtaSectionController::class, 'showPublic']);
Route::get('call-to-action', [CtaSectionController::class, 'showPublic']);

// Contact Messages & Inquiries public direct routes (no id required)
Route::get('inquiries', [InquiryController::class, 'index']);
Route::match(['put', 'patch'], 'inquiries', [InquiryController::class, 'updateStatus']);
Route::post('inquiries', [InquiryController::class, 'submitInquiry']);
Route::match(['put', 'patch', 'post'], 'inquiries/{id}', [InquiryController::class, 'updateStatus']);
Route::get('inquiries/{id}', [InquiryController::class, 'show']);

Route::get('messages', [InquiryController::class, 'index']);
Route::match(['put', 'patch'], 'messages', [InquiryController::class, 'updateStatus']);
Route::post('messages', [InquiryController::class, 'submitInquiry']);
Route::match(['put', 'patch', 'post'], 'messages/{id}', [InquiryController::class, 'updateStatus']);
Route::get('messages/{id}', [InquiryController::class, 'show']);

Route::post('contact/inquiry', [InquiryController::class, 'submitInquiry']);
Route::post('contact/message', [InquiryController::class, 'submitInquiry']);
Route::post('contact/messages', [InquiryController::class, 'submitInquiry']);
Route::post('inquiry', [InquiryController::class, 'submitInquiry']);
Route::post('message', [InquiryController::class, 'submitInquiry']);
Route::match(['put', 'patch', 'post'], 'inquiry/{id}', [InquiryController::class, 'updateStatus']);
Route::match(['put', 'patch', 'post'], 'contact/messages/{id}', [InquiryController::class, 'updateStatus']);
Route::match(['put', 'patch', 'post'], 'message/{id}', [InquiryController::class, 'updateStatus']);

// ═══════════════════════════════════════════════════════════
//  PUBLIC routes  (No Auth)
// ═══════════════════════════════════════════════════════════
Route::prefix('public')->group(function () {
    // Hero Slides (Hero Section)
    Route::get('hero-slides', [HeroSlideController::class, 'indexPublic']);
    Route::get('hero', [HeroSlideController::class, 'indexPublic']);
    Route::get('hero-slides/{id}', [HeroSlideController::class, 'show']);

    // Featured API (Shows all isFeatured items across modules)
    Route::get('featured', [FeaturedController::class, 'indexPublic']);
    Route::get('is-featured', [FeaturedController::class, 'indexPublic']);
    Route::get('is-feature', [FeaturedController::class, 'indexPublic']);
    Route::get('isFeature', [FeaturedController::class, 'indexPublic']);
    Route::get('isFeatured', [FeaturedController::class, 'indexPublic']);

    // Layouts
    Route::get('layouts', [LayoutController::class, 'index']);
    Route::match(['put', 'post'], 'layouts', [LayoutController::class, 'save']);
    Route::get('layouts/{key}', [LayoutController::class, 'show']);

    // Module 12: Footer
    Route::get('footer', [FooterController::class, 'showPublic']);
    Route::get('footer/bottom', [FooterController::class, 'getBottomPublic']);
    Route::get('floating-button', [FloatingButtonController::class, 'showPublic']);
    Route::get('floating-cta', [FloatingButtonController::class, 'showPublic']);
    Route::get('stats', [StatController::class, 'indexPublic']);
    Route::get('trust', [TrustController::class, 'showPublic']);
    Route::get('trusted-by', [TrustController::class, 'showPublic']);
    Route::get('cta', [CtaSectionController::class, 'showPublic']);
    Route::get('cta-section', [CtaSectionController::class, 'showPublic']);
    Route::get('call-to-action', [CtaSectionController::class, 'showPublic']);

    // Module: About Page
    Route::get('about', [AboutController::class, 'showPublic']);

    // Module 1: Top Bar
    Route::get('topbar', [TopbarController::class, 'showPublic']);
    Route::match(['put', 'post'], 'topbar', [TopbarController::class, 'saveTopbar']);
    Route::match(['put', 'post'], 'topbar/toggle', [TopbarController::class, 'toggle']);
    Route::get('topbar/items', [TopbarController::class, 'getItems']);
    Route::get('topbar/socials', [TopbarController::class, 'getItems']);
    Route::get('navigation/topbar', [TopbarController::class, 'showPublic']);

    // 3.2 SEO
    Route::get('seo/{page}', [SeoController::class, 'showPublic']);

    // 3.4 Site Settings
    Route::get('settings', [SiteSettingController::class, 'show']);

    // Module 2: Navbar Navigation
    Route::get('navigation/navbar', [NavbarController::class, 'showPublic']);
    Route::match(['put', 'post'], 'navigation/navbar', [NavbarController::class, 'updateNavbar']);
    Route::match(['put', 'post'], 'navbar', [NavbarController::class, 'updateNavbar']);

    // Module 3: Home Sections
    Route::get('home-sections', [HomeSectionController::class, 'index']);
    Route::match(['put', 'post'], 'home-sections', [HomeSectionController::class, 'toggle']);
    Route::match(['put', 'post'], 'home-sections/{sectionId}', [HomeSectionController::class, 'toggle']);

    // Module 4: Services
    Route::get('services', [ServiceController::class, 'indexPublic']);
    Route::get('services/{slug}', [ServiceController::class, 'showPublic']);

    // Module 5: Portfolio
    Route::get('portfolio', [PortfolioController::class, 'indexPublic']);
    Route::get('portfolio/{slug}', [PortfolioController::class, 'showPublic']);

    // Module 6: Blog
    Route::get('blog', [BlogController::class, 'indexPublic']);
    Route::get('blogs', [BlogController::class, 'indexPublic']);
    Route::get('blog/{slug}', [BlogController::class, 'showPublic']);
    Route::get('blogs/{slug}', [BlogController::class, 'showPublic']);

    // Module 7: Events
    Route::get('events', [EventController::class, 'indexPublic']);
    Route::get('events/{eventIdOrSlug}/reviews', [EventReviewController::class, 'byEventPublic']);
    Route::get('events/{slug}', [EventController::class, 'showPublic']);
    Route::get('event-reviews/settings', [EventReviewController::class, 'getSettings']);
    Route::get('event-reviews', [EventReviewController::class, 'indexPublic']);

    // Module 8: Team
    Route::get('team', [TeamController::class, 'indexPublic']);
    Route::get('team/{id}', [TeamController::class, 'showPublic']);

    // ─── Contact Page API (Module 11) ───
    Route::get('contact', [InquiryController::class, 'getPublicContact']); // Contact Page API
    Route::get('inquiries', [InquiryController::class, 'index']);
    Route::match(['put', 'patch'], 'inquiries', [InquiryController::class, 'updateStatus']);
    Route::post('inquiries', [InquiryController::class, 'submitInquiry']);
    Route::match(['put', 'patch', 'post'], 'inquiries/{id}', [InquiryController::class, 'updateStatus']);
    Route::get('inquiries/{id}', [InquiryController::class, 'show']);
    Route::get('messages', [InquiryController::class, 'index']);
    Route::match(['put', 'patch'], 'messages', [InquiryController::class, 'updateStatus']);
    Route::post('messages', [InquiryController::class, 'submitInquiry']);
    Route::match(['put', 'patch', 'post'], 'messages/{id}', [InquiryController::class, 'updateStatus']);
    Route::get('messages/{id}', [InquiryController::class, 'show']);
    Route::post('contact/inquiry', [InquiryController::class, 'submitInquiry']); // Contact Page API
    Route::post('contact/message', [InquiryController::class, 'submitInquiry']);
    Route::post('contact/messages', [InquiryController::class, 'submitInquiry']);
    Route::post('contact', [InquiryController::class, 'submitInquiry']);
    Route::post('inquiry', [InquiryController::class, 'submitInquiry']); // Contact Page API
    Route::post('message', [InquiryController::class, 'submitInquiry']);
    // Module 9: Testimonials
    Route::get('testimonials', [TestimonialController::class, 'indexPublic']);
    Route::get('testimonials/{id}', [TestimonialController::class, 'showPublic']);
    Route::post('testimonials', [TestimonialController::class, 'storePublic']);
    Route::post('testimonials/submit', [TestimonialController::class, 'storePublic']);
    Route::post('reviews', [TestimonialController::class, 'storePublic']);

    // Module 10: Gallery
    Route::get('gallery', [GalleryController::class, 'indexPublic']);
    Route::get('gallery/{id}', [GalleryController::class, 'showPublic']);

    // Module 13: Careers
    Route::get('careers', [CareerController::class, 'indexPublic']);
    Route::get('careers/{slug}', [CareerController::class, 'showPublic']);

    // Module 14: FAQs
    Route::get('faqs', [FaqController::class, 'indexPublic']);

    // Module 15 & 16: Legal Pages (Terms & Privacy)
    Route::get('legal/{type}', [LegalPageController::class, 'showPublic']);
    Route::get('terms', [LegalPageController::class, 'showTermsPublic']);
    Route::get('privacy', [LegalPageController::class, 'showPrivacyPublic']);
});

// ═══════════════════════════════════════════════════════════
//  ADMIN routes
// ═══════════════════════════════════════════════════════════
Route::prefix('admin')->group(function () {

    // ── Public Auth (Supports both /login and /auth/login) ──
    Route::post('login', [AuthController::class, 'login']);
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::get('dashboard', [DashboardController::class, 'index']);

    // Public inquiries without auth (with or without id):
    Route::get('inquiries', [InquiryController::class, 'index']);
    Route::match(['put', 'patch'], 'inquiries', [InquiryController::class, 'updateStatus']);
    Route::post('inquiries', [InquiryController::class, 'submitInquiry']);
    Route::match(['put', 'patch', 'post'], 'inquiries/{id}', [InquiryController::class, 'updateStatus']);
    Route::get('inquiries/{id}', [InquiryController::class, 'show']);
    Route::get('messages', [InquiryController::class, 'index']);
    Route::match(['put', 'patch'], 'messages', [InquiryController::class, 'updateStatus']);
    Route::post('messages', [InquiryController::class, 'submitInquiry']);
    Route::match(['put', 'patch', 'post'], 'messages/{id}', [InquiryController::class, 'updateStatus']);
    Route::get('messages/{id}', [InquiryController::class, 'show']);

    // ── Protected (Requires Bearer token) ──────────────────
    Route::middleware('auth:api')->group(function () {
        // Auth session & profile
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::match(['put', 'post'], 'profile', [AuthController::class, 'updateProfile']);
        Route::match(['put', 'post'], 'auth/profile', [AuthController::class, 'updateProfile']);
        Route::match(['put', 'post'], 'change-password', [AuthController::class, 'changePassword']);
        Route::match(['put', 'post'], 'auth/change-password', [AuthController::class, 'changePassword']);

        // Direct Module Admin GET APIs (e.g. /api/admin/topbar)
        Route::get('topbar', [AdminModuleController::class, 'getTopbar']);
        Route::get('navbar', [AdminModuleController::class, 'getNavbar']);
        Route::get('footer', [AdminModuleController::class, 'getFooter']);
        Route::get('home', [AdminModuleController::class, 'getHome']);
        Route::get('service-detail', [AdminModuleController::class, 'getServiceDetail']);
        Route::get('portfolio-detail', [AdminModuleController::class, 'getPortfolioDetail']);
        Route::get('blog-detail', [AdminModuleController::class, 'getBlogDetail']);
        Route::get('events-feed', [AdminModuleController::class, 'getEvents']);
        Route::get('event-detail', [AdminModuleController::class, 'getEventDetail']);
        Route::get('team-feed', [AdminModuleController::class, 'getTeam']);
        Route::get('testimonials-feed', [AdminModuleController::class, 'getTestimonials']);
        Route::get('gallery-feed', [AdminModuleController::class, 'getGallery']);
        Route::get('about-feed', [AdminModuleController::class, 'getAbout']);

        // About Page Content CRUD & Image ALT management
        Route::get('about', [AboutController::class, 'showAdmin']);
        Route::match(['put', 'post'], 'about', [AboutController::class, 'update']);
        Route::match(['put', 'post'], 'about/images', [AboutController::class, 'updateImages']);
        Route::post('about/images/add', [AboutController::class, 'addImage']);
        Route::post('about/image', [AboutController::class, 'addImage']);
        Route::match(['put', 'patch', 'post'], 'about/images/{identifier}', [AboutController::class, 'updateSingleImage']);
        Route::delete('about/images/{identifier}', [AboutController::class, 'deleteSingleImage']);
        Route::post('about/reset', [AboutController::class, 'reset']);
        Route::get('career', [AdminModuleController::class, 'getCareer']);
        Route::get('faq', [AdminModuleController::class, 'getFaq']);
        Route::get('terms', [AdminModuleController::class, 'getTerms']);
        Route::get('privacy', [AdminModuleController::class, 'getPrivacy']);

        // Contact Page API (Module 11)
        Route::get('contact', [AdminModuleController::class, 'getContact']); // Contact Page API
        Route::match(['put', 'post'], 'contact', [InquiryController::class, 'updateContactInfo']); // Contact Page API
        Route::match(['put', 'post'], 'contact/info', [InquiryController::class, 'updateContactInfo']); // Contact Page API

        // Module-wise Admin GET APIs (Backward compatibility aliases)
        Route::prefix('modules')->group(function () {
            Route::get('topbar', [AdminModuleController::class, 'getTopbar']);
            Route::get('topbar/items', [TopbarController::class, 'getItems']);
            Route::get('topbar/socials', [TopbarController::class, 'getItems']);
            Route::get('navbar', [AdminModuleController::class, 'getNavbar']);
            Route::get('navigation/navbar', [AdminModuleController::class, 'getNavbar']);
            Route::get('home', [AdminModuleController::class, 'getHome']);
            Route::get('home-sections', [AdminModuleController::class, 'getHome']);
            Route::get('services', [AdminModuleController::class, 'getServices']);
            Route::get('api/public/services', [AdminModuleController::class, 'getServices']);
            Route::get('service-detail', [AdminModuleController::class, 'getServiceDetail']);
            Route::get('portfolio', [AdminModuleController::class, 'getPortfolio']);
            Route::get('portfolio-detail', [AdminModuleController::class, 'getPortfolioDetail']);
            Route::get('blog', [AdminModuleController::class, 'getBlog']);
            Route::get('blog-detail', [AdminModuleController::class, 'getBlogDetail']);
            Route::get('events', [AdminModuleController::class, 'getEvents']);
            Route::get('event-detail', [AdminModuleController::class, 'getEventDetail']);
            Route::get('team', [AdminModuleController::class, 'getTeam']);

            // Contact Page API (Module 11)
            Route::get('contact', [AdminModuleController::class, 'getContact']); // Contact Page API
            Route::match(['put', 'post'], 'contact', [InquiryController::class, 'updateContactInfo']); // Contact Page API
            Route::match(['put', 'post'], 'contact/info', [InquiryController::class, 'updateContactInfo']); // Contact Page API

            Route::get('testimonials', [AdminModuleController::class, 'getTestimonials']);
            Route::get('gallery', [AdminModuleController::class, 'getGallery']);
            Route::get('about', [AdminModuleController::class, 'getAbout']);
            Route::get('settings', [AdminModuleController::class, 'getSettings']);
            Route::get('layouts', [AdminModuleController::class, 'getLayouts']);
            Route::get('featured', [FeaturedController::class, 'indexAdmin']);
            Route::get('is-featured', [FeaturedController::class, 'indexAdmin']);
            Route::get('is-feature', [FeaturedController::class, 'indexAdmin']);
            Route::get('isFeature', [FeaturedController::class, 'indexAdmin']);
            Route::get('isFeatured', [FeaturedController::class, 'indexAdmin']);
        });

        // Featured API
        Route::get('featured', [FeaturedController::class, 'indexAdmin']);
        Route::get('is-featured', [FeaturedController::class, 'indexAdmin']);
        Route::get('is-feature', [FeaturedController::class, 'indexAdmin']);
        Route::get('isFeature', [FeaturedController::class, 'indexAdmin']);
        Route::get('isFeatured', [FeaturedController::class, 'indexAdmin']);

        // Layouts (Modules 1, 2, 3, 4, 5 etc.)
        Route::get('layouts', [LayoutController::class, 'indexAdmin']);
        Route::get('layouts/{key}', [LayoutController::class, 'show']);
        Route::post('layouts/save', [LayoutController::class, 'save']);
        Route::match(['put', 'post'], 'layouts', [LayoutController::class, 'store']);
        Route::match(['put', 'post', 'patch'], 'layouts/{key}', [LayoutController::class, 'update']);

        // 3.2 SEO
        Route::get('seo/{page}', [SeoController::class, 'showAdmin']);
        Route::match(['put', 'post'], 'seo/{page}', [SeoController::class, 'update']);

        // 3.3 Media Uploads
        Route::post('uploads', [MediaUploadController::class, 'store']);
        Route::delete('uploads/{id}', [MediaUploadController::class, 'destroy']);

        // 3.4 Site Settings
        Route::get('settings', [SiteSettingController::class, 'show']);
        Route::put('settings', [SiteSettingController::class, 'update']);

        // Module 1: Top Bar (Admin CRUD, items, toggle, delete)
        Route::get('topbar', [TopbarController::class, 'showAdmin']);
        Route::match(['put', 'post', 'patch'], 'topbar', [TopbarController::class, 'saveTopbar']);
        Route::delete('topbar', [TopbarController::class, 'destroy']);
        Route::match(['put', 'post', 'patch'], 'topbar/toggle', [TopbarController::class, 'toggle']);

        // Topbar specific sections
        Route::match(['put', 'post', 'patch'], 'topbar/contact', [TopbarController::class, 'updateContact']);
        Route::match(['put', 'post', 'patch'], 'topbar/notice', [TopbarController::class, 'updateNotice']);
        Route::match(['put', 'post', 'patch'], 'topbar/announcement', [TopbarController::class, 'updateNotice']);
        Route::match(['put', 'post', 'patch'], 'topbar/notice/toggle', [TopbarController::class, 'toggleNotice']);
        Route::match(['put', 'post', 'patch'], 'topbar/cta', [TopbarController::class, 'updateCta']);
        Route::match(['put', 'post', 'patch'], 'topbar/cta/toggle', [TopbarController::class, 'toggleCta']);

        // Topbar items / socials CRUD (Add, Edit, Toggle, Delete)
        Route::get('topbar/items', [TopbarController::class, 'getItems']);
        Route::post('topbar/items', [TopbarController::class, 'addItem']);
        Route::post('topbar/item', [TopbarController::class, 'addItem']);
        Route::match(['put', 'post', 'patch'], 'topbar/items/{id}', [TopbarController::class, 'updateItem']);
        Route::match(['put', 'post', 'patch'], 'topbar/item/{id}', [TopbarController::class, 'updateItem']);
        Route::match(['put', 'post', 'patch'], 'topbar/items/{id}/toggle', [TopbarController::class, 'toggleItem']);
        Route::match(['delete', 'post'], 'topbar/items/{id}', [TopbarController::class, 'deleteItem']);
        Route::match(['delete', 'post'], 'topbar/items/{id}/delete', [TopbarController::class, 'deleteItem']);

        // Socials alias routes
        Route::get('topbar/socials', [TopbarController::class, 'getItems']);
        Route::post('topbar/socials', [TopbarController::class, 'addItem']);
        Route::post('topbar/social', [TopbarController::class, 'addItem']);
        Route::match(['put', 'post', 'patch'], 'topbar/socials/{id}', [TopbarController::class, 'updateItem']);
        Route::match(['put', 'post', 'patch'], 'topbar/socials/{id}/toggle', [TopbarController::class, 'toggleItem']);
        Route::match(['delete', 'post'], 'topbar/socials/{id}', [TopbarController::class, 'deleteItem']);

        // Navigation topbar aliases
        Route::get('navigation/topbar', [TopbarController::class, 'showAdmin']);
        Route::match(['put', 'post', 'patch'], 'navigation/topbar', [TopbarController::class, 'saveTopbar']);
        Route::delete('navigation/topbar', [TopbarController::class, 'destroy']);
        Route::match(['put', 'post', 'patch'], 'navigation/topbar/toggle', [TopbarController::class, 'toggle']);

        // Module 2: Navbar Navigation
        Route::get('navigation/navbar', [NavbarController::class, 'showAdmin']);
        Route::match(['put', 'post'], 'navigation/navbar', [NavbarController::class, 'updateNavbar']);
        Route::match(['put', 'post'], 'navbar', [NavbarController::class, 'updateNavbar']);
        Route::put('navigation/navbar/behavior', [NavbarController::class, 'updateBehavior']);
        Route::put('navigation/navbar/items', [NavbarController::class, 'updateItems']);
        Route::put('navigation/navbar/cta', [NavbarController::class, 'updateCta']);
        Route::put('navbar/behavior', [NavbarController::class, 'updateBehavior']);
        Route::put('navigation/navbar/cta', [NavbarController::class, 'updateCta']);
        Route::put('navbar/cta', [NavbarController::class, 'updateCta']);
        Route::post('navigation/navbar/reset', [NavbarController::class, 'reset']);
        Route::post('navbar/reset', [NavbarController::class, 'reset']);

        // Navbar Menu Links Manager (List, Add, Edit, Toggle Show/Hide, Reorder, Delete)
        Route::get('navigation/navbar/items', [NavbarController::class, 'getItems']);
        Route::get('navbar/items', [NavbarController::class, 'getItems']);
        Route::post('navigation/navbar/items', [NavbarController::class, 'addItem']);
        Route::post('navbar/items', [NavbarController::class, 'addItem']);
        Route::post('navigation/navbar/items/{parentId}/subitems', [NavbarController::class, 'addSubItem']);
        Route::post('navbar/items/{parentId}/subitems', [NavbarController::class, 'addSubItem']);
        Route::post('navigation/navbar/items/{parentId}/submenu', [NavbarController::class, 'addSubItem']);
        Route::post('navbar/items/{parentId}/submenu', [NavbarController::class, 'addSubItem']);
        Route::post('navigation/navbar/item', [NavbarController::class, 'addItem']);
        Route::post('navbar/item', [NavbarController::class, 'addItem']);
        Route::put('navigation/navbar/items', [NavbarController::class, 'updateItems']);
        Route::put('navbar/items', [NavbarController::class, 'updateItems']);
        Route::match(['put', 'post', 'patch'], 'navigation/navbar/items/{id}', [NavbarController::class, 'updateItem']);
        Route::match(['put', 'post', 'patch'], 'navbar/items/{id}', [NavbarController::class, 'updateItem']);
        Route::match(['put', 'post', 'patch'], 'navigation/navbar/item/{id}', [NavbarController::class, 'updateItem']);
        Route::match(['put', 'post', 'patch'], 'navbar/item/{id}', [NavbarController::class, 'updateItem']);
        Route::match(['put', 'post'], 'navigation/navbar/items/{id}/toggle', [NavbarController::class, 'toggleItem']);
        Route::match(['put', 'post'], 'navbar/items/{id}/toggle', [NavbarController::class, 'toggleItem']);
        Route::match(['put', 'post'], 'navigation/navbar/items/reorder', [NavbarController::class, 'reorderItems']);
        Route::match(['put', 'post'], 'navbar/items/reorder', [NavbarController::class, 'reorderItems']);
        Route::match(['put', 'post'], 'navigation/navbar/items/{id}/move-up', [NavbarController::class, 'moveUp']);
        Route::match(['put', 'post'], 'navigation/navbar/items/{id}/move-down', [NavbarController::class, 'moveDown']);
        Route::match(['put', 'post'], 'navbar/items/{id}/move-up', [NavbarController::class, 'moveUp']);
        Route::match(['put', 'post'], 'navbar/items/{id}/move-down', [NavbarController::class, 'moveDown']);
        Route::match(['delete', 'post'], 'navigation/navbar/items/{id}', [NavbarController::class, 'deleteItem']);
        Route::match(['delete', 'post'], 'navbar/items/{id}', [NavbarController::class, 'deleteItem']);
        Route::match(['delete', 'post'], 'navigation/navbar/items/{id}/delete', [NavbarController::class, 'deleteItem']);
        Route::match(['delete', 'post'], 'navbar/items/{id}/delete', [NavbarController::class, 'deleteItem']);

        // Hero Slides (Hero Section CRUD)
        Route::get('hero-slides', [HeroSlideController::class, 'indexAdmin']);
        Route::get('hero', [HeroSlideController::class, 'indexAdmin']);
        Route::post('hero-slides', [HeroSlideController::class, 'store']);
        Route::post('hero', [HeroSlideController::class, 'store']);
        Route::get('hero-slides/{id}', [HeroSlideController::class, 'show']);
        Route::get('hero/{id}', [HeroSlideController::class, 'show']);
        Route::match(['put', 'patch', 'post'], 'hero-slides/{id}', [HeroSlideController::class, 'update']);
        Route::match(['put', 'patch', 'post'], 'hero/{id}', [HeroSlideController::class, 'update']);
        Route::delete('hero-slides/{id}', [HeroSlideController::class, 'destroy']);
        Route::delete('hero/{id}', [HeroSlideController::class, 'destroy']);

        // Module 3: Home Sections (GET & POST on/off toggle APIs)
        Route::get('home-sections', [HomeSectionController::class, 'index']);
        Route::match(['put', 'post'], 'home-sections', [HomeSectionController::class, 'toggle']);
        Route::match(['put', 'post'], 'home-sections/toggle', [HomeSectionController::class, 'toggle']);
        Route::match(['put', 'post'], 'home-sections/batch', [HomeSectionController::class, 'batch']);
        Route::post('home-sections/reset', [HomeSectionController::class, 'reset']);
        Route::match(['put', 'post'], 'home-sections/{sectionId}', [HomeSectionController::class, 'toggle']);
        Route::match(['put', 'post'], 'home', [HomeSectionController::class, 'toggle']);

        // Module 4: Services CRUD
        Route::get('services', [ServiceController::class, 'indexAdmin']);
        Route::get('services/{id}', [ServiceController::class, 'showAdmin']);
        Route::post('services', [ServiceController::class, 'store']);
        Route::match(['put', 'post', 'patch'], 'services/{id}', [ServiceController::class, 'update']);
        Route::delete('services/{id}', [ServiceController::class, 'destroy']);

        // Module 5: Portfolio CRUD
        Route::get('portfolio', [PortfolioController::class, 'indexAdmin']);
        Route::get('portfolio/{id}', [PortfolioController::class, 'showAdmin']);
        Route::post('portfolio', [PortfolioController::class, 'store']);
        Route::put('portfolio/{id}', [PortfolioController::class, 'update']);
        Route::delete('portfolio/{id}', [PortfolioController::class, 'destroy']);

        // Module 6: Blog CRUD
        Route::get('blog', [BlogController::class, 'indexAdmin']);
        Route::get('blogs', [BlogController::class, 'indexAdmin']);
        Route::get('blog/{id}', [BlogController::class, 'showAdmin']);
        Route::get('blogs/{id}', [BlogController::class, 'showAdmin']);
        Route::post('blog', [BlogController::class, 'store']);
        Route::post('blogs', [BlogController::class, 'store']);
        Route::match(['put', 'patch', 'post'], 'blog/{id}', [BlogController::class, 'update']);
        Route::match(['put', 'patch', 'post'], 'blogs/{id}', [BlogController::class, 'update']);
        Route::delete('blog/{id}', [BlogController::class, 'destroy']);
        Route::delete('blogs/{id}', [BlogController::class, 'destroy']);

        // Module 7: Events CRUD
        Route::get('events', [EventController::class, 'indexAdmin']);
        Route::get('events/{id}', [EventController::class, 'showAdmin']);
        Route::post('events', [EventController::class, 'store']);
        Route::put('events/{id}', [EventController::class, 'update']);
        Route::delete('events/{id}', [EventController::class, 'destroy']);

        // Module 7.1: Event Reviews CRUD & Settings
        Route::get('event-reviews/settings', [EventReviewController::class, 'getSettings']);
        Route::match(['put', 'post'], 'event-reviews/settings', [EventReviewController::class, 'updateSettings']);
        Route::get('event-reviews', [EventReviewController::class, 'indexAdmin']);
        Route::post('event-reviews', [EventReviewController::class, 'store']);
        Route::get('event-reviews/{id}', [EventReviewController::class, 'showAdmin']);
        Route::match(['put', 'patch'], 'event-reviews/{id}', [EventReviewController::class, 'update']);
        Route::delete('event-reviews/{id}', [EventReviewController::class, 'destroy']);

        // Module 8: Team CRUD
        Route::get('team', [TeamController::class, 'indexAdmin']);
        Route::get('team/{id}', [TeamController::class, 'showAdmin']);
        Route::post('team', [TeamController::class, 'store']);
        Route::put('team/{id}', [TeamController::class, 'update']);
        Route::delete('team/{id}', [TeamController::class, 'destroy']);

        // ─── Contact Page API (Module 11: Inquiries Management) ───
        Route::delete('inquiries/{id}', [InquiryController::class, 'destroy']); // Contact Page API
        Route::delete('contact/messages/{id}', [InquiryController::class, 'destroy']);
        Route::delete('messages/{id}', [InquiryController::class, 'destroy']);
        // Module 9: Testimonials CRUD
        Route::get('testimonials', [TestimonialController::class, 'indexAdmin']);
        Route::get('testimonials/{id}', [TestimonialController::class, 'showAdmin']);
        Route::post('testimonials', [TestimonialController::class, 'store']);
        Route::match(['put', 'patch', 'post'], 'testimonials/{id}', [TestimonialController::class, 'update']);
        Route::delete('testimonials/{id}', [TestimonialController::class, 'destroy']);

        // Module 10: Gallery CRUD
        Route::get('gallery', [GalleryController::class, 'indexAdmin']);
        Route::get('gallery/{id}', [GalleryController::class, 'showAdmin']);
        Route::post('gallery', [GalleryController::class, 'store']);
        Route::put('gallery/{id}', [GalleryController::class, 'update']);
        Route::delete('gallery/{id}', [GalleryController::class, 'destroy']);

        // Module 12: Footer
        Route::get('footer', [FooterController::class, 'showAdmin']);
        Route::match(['put', 'post', 'patch'], 'footer', [FooterController::class, 'updateFooter']);
        Route::get('footer/links', [FooterController::class, 'getLinks']);
        Route::match(['put', 'post', 'patch'], 'footer/links', [FooterController::class, 'updateLinks']);
        Route::get('footer/items', [FooterController::class, 'getLinks']);
        Route::match(['put', 'post', 'patch'], 'footer/items', [FooterController::class, 'updateLinks']);
        Route::get('footer/cta', [FooterController::class, 'getCta']);
        Route::match(['put', 'post', 'patch'], 'footer/cta', [FooterController::class, 'updateCta']);
        Route::get('footer/grid', [FooterController::class, 'getGrid']);
        Route::match(['put', 'post', 'patch'], 'footer/grid', [FooterController::class, 'updateGrid']);
        Route::get('footer/custom-code', [FooterController::class, 'getCustomCode']);
        Route::match(['put', 'post', 'patch'], 'footer/custom-code', [FooterController::class, 'updateCustomCode']);
        Route::get('footer/bottom', [FooterController::class, 'getBottom']);
        Route::match(['put', 'post', 'patch'], 'footer/bottom', [FooterController::class, 'updateBottom']);
        Route::match(['post', 'put', 'get'], 'footer/reset', [FooterController::class, 'reset']);

        // Floating Button (Floating CTA Settings)
        Route::get('floating-button', [FloatingButtonController::class, 'showAdmin']);
        Route::get('floating-cta', [FloatingButtonController::class, 'showAdmin']);
        Route::match(['put', 'post', 'patch'], 'floating-button', [FloatingButtonController::class, 'update']);
        Route::match(['put', 'post', 'patch'], 'floating-cta', [FloatingButtonController::class, 'update']);
        Route::match(['post', 'put', 'get'], 'floating-button/reset', [FloatingButtonController::class, 'reset']);
        Route::match(['post', 'put', 'get'], 'floating-cta/reset', [FloatingButtonController::class, 'reset']);

        // Key Metrics & Stats (Counters)
        Route::get('stats', [StatController::class, 'indexAdmin']);
        Route::get('stats/{id}', [StatController::class, 'show'])->whereNumber('id');
        Route::post('stats', [StatController::class, 'store']);
        Route::match(['put', 'patch'], 'stats/reorder', [StatController::class, 'reorder']);
        Route::match(['patch', 'put', 'post'], 'stats/{id}/visibility', [StatController::class, 'toggleVisibility'])->whereNumber('id');
        Route::match(['put', 'patch', 'post'], 'stats/{id}', [StatController::class, 'update'])->whereNumber('id');
        Route::delete('stats/{id}', [StatController::class, 'destroy'])->whereNumber('id');

        // Trust / Clients Section CRUD
        Route::get('trust', [TrustController::class, 'showAdmin']);
        Route::get('trusted-by', [TrustController::class, 'showAdmin']);
        Route::match(['put', 'post', 'patch'], 'trust', [TrustController::class, 'updateSection']);
        Route::match(['put', 'post', 'patch'], 'trusted-by', [TrustController::class, 'updateSection']);
        Route::get('trust/clients', [TrustController::class, 'getClients']);
        Route::post('trust/clients', [TrustController::class, 'storeClient']);
        Route::match(['put', 'patch', 'post'], 'trust/clients/reorder', [TrustController::class, 'reorder']);
        Route::get('trust/clients/{id}', [TrustController::class, 'showClient']);
        Route::match(['put', 'patch', 'post'], 'trust/clients/{id}', [TrustController::class, 'updateClient']);
        Route::match(['patch', 'put', 'post'], 'trust/clients/{id}/visibility', [TrustController::class, 'toggleVisibility']);
        Route::delete('trust/clients/{id}', [TrustController::class, 'destroyClient']);
        Route::match(['post', 'put', 'get'], 'trust/reset', [TrustController::class, 'reset']);

        // ─── CTA Section (Call-To-Action Banner) CRUD ───────────────────────
        Route::get('cta', [CtaSectionController::class, 'showAdmin']);
        Route::get('cta-section', [CtaSectionController::class, 'showAdmin']);
        Route::get('call-to-action', [CtaSectionController::class, 'showAdmin']);
        Route::match(['put', 'post', 'patch'], 'cta', [CtaSectionController::class, 'updateSection']);
        Route::match(['put', 'post', 'patch'], 'cta-section', [CtaSectionController::class, 'updateSection']);
        Route::match(['patch', 'post'], 'cta/toggle', [CtaSectionController::class, 'toggleSection']);
        Route::match(['patch', 'post'], 'cta-section/toggle', [CtaSectionController::class, 'toggleSection']);
        Route::match(['post', 'put', 'get'], 'cta/reset', [CtaSectionController::class, 'reset']);
        Route::match(['post', 'put', 'get'], 'cta-section/reset', [CtaSectionController::class, 'reset']);

        // Buttons — bulk actions (must come BEFORE /{id} routes)
        Route::get('cta/buttons', [CtaSectionController::class, 'getButtons']);
        Route::post('cta/buttons', [CtaSectionController::class, 'storeButton']);
        Route::match(['put', 'patch', 'post'], 'cta/buttons/reorder', [CtaSectionController::class, 'reorderButtons']);
        Route::match(['post', 'put', 'patch'], 'cta/buttons/enable-all', [CtaSectionController::class, 'enableAllButtons']);
        Route::match(['post', 'put', 'patch'], 'cta/buttons/disable-all', [CtaSectionController::class, 'disableAllButtons']);

        // Buttons — single item
        Route::get('cta/buttons/{id}', [CtaSectionController::class, 'showButton']);
        Route::match(['put', 'patch', 'post'], 'cta/buttons/{id}', [CtaSectionController::class, 'updateButton']);
        Route::match(['patch', 'put', 'post'], 'cta/buttons/{id}/toggle', [CtaSectionController::class, 'toggleButton']);
        Route::delete('cta/buttons/{id}', [CtaSectionController::class, 'destroyButton']);

        // Module 13: Careers CRUD
        Route::get('careers', [CareerController::class, 'indexAdmin']);
        Route::get('careers/items', [CareerController::class, 'indexAdmin']);
        Route::get('careers/item', [CareerController::class, 'indexAdmin']);
        Route::get('career/items', [CareerController::class, 'indexAdmin']);
        Route::get('careers/{id}', [CareerController::class, 'showAdmin']);
        Route::get('careers/item/{id}', [CareerController::class, 'showAdmin']);
        Route::get('career/{id}', [CareerController::class, 'showAdmin']);
        Route::post('careers', [CareerController::class, 'store']);
        Route::post('careers/item', [CareerController::class, 'store']);
        Route::post('career/item', [CareerController::class, 'store']);
        Route::match(['put', 'patch', 'post'], 'careers/{id}', [CareerController::class, 'update']);
        Route::match(['put', 'patch', 'post'], 'careers/item/{id}', [CareerController::class, 'update']);
        Route::match(['put', 'patch', 'post'], 'career/{id}', [CareerController::class, 'update']);
        Route::match(['delete', 'post'], 'careers/{id}', [CareerController::class, 'destroy']);
        Route::match(['delete', 'post'], 'careers/item/{id}', [CareerController::class, 'destroy']);
        Route::match(['delete', 'post'], 'career/{id}', [CareerController::class, 'destroy']);

        // Module 14: FAQs CRUD
        Route::get('faqs', [FaqController::class, 'indexAdmin']);
        Route::get('faqs/items', [FaqController::class, 'indexAdmin']);
        Route::get('faqs/item', [FaqController::class, 'indexAdmin']);
        Route::get('faq', [FaqController::class, 'indexAdmin']);
        Route::get('faqs/{id}', [FaqController::class, 'showAdmin']);
        Route::get('faqs/item/{id}', [FaqController::class, 'showAdmin']);
        Route::match(['put', 'post'], 'faqs', [FaqController::class, 'saveAll']);
        Route::post('faqs/item', [FaqController::class, 'store']);
        Route::post('faqs/items', [FaqController::class, 'store']);
        Route::post('faq/item', [FaqController::class, 'store']);
        Route::match(['put', 'patch', 'post'], 'faqs/item/{id}', [FaqController::class, 'update']);
        Route::match(['put', 'patch', 'post'], 'faqs/{id}', [FaqController::class, 'update']);
        Route::match(['delete', 'post'], 'faqs/item/{id}', [FaqController::class, 'destroy']);
        Route::match(['delete', 'post'], 'faqs/{id}', [FaqController::class, 'destroy']);

        // Modules 15 & 16: Legal Pages (Terms & Privacy)
        Route::get('legal/{type}', [LegalPageController::class, 'showAdmin']);
        Route::match(['put', 'patch', 'post'], 'legal/{type}', [LegalPageController::class, 'update']);
        Route::get('terms', [LegalPageController::class, 'showTermsAdmin']);
        Route::match(['put', 'patch', 'post'], 'terms', [LegalPageController::class, 'updateTerms']);
        Route::get('privacy', [LegalPageController::class, 'showPrivacyAdmin']);
        Route::match(['put', 'patch', 'post'], 'privacy', [LegalPageController::class, 'updatePrivacy']);
    });
});
