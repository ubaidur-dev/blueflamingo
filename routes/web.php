<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AssignPermissionController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BlogTagController;
use App\Http\Controllers\Admin\ContactSubmissionController as AdminContactSubmissionController;
use App\Http\Controllers\Admin\DashboardInsightController;
use App\Http\Controllers\Admin\CmsPageController;
use App\Http\Controllers\Admin\DataManagementController;
use App\Http\Controllers\Admin\ListableSectionController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ExportLogController;
use App\Http\Controllers\Front\BlogCategoryController as FrontBlogCategoryController;
use App\Http\Controllers\Front\BlogController as FrontBlogController;
use App\Http\Controllers\Front\BlogTagController as FrontBlogTagController;
use App\Http\Controllers\Front\ContactSubmissionController;
use App\Http\Controllers\Front\FrontController;
use App\Http\Controllers\Front\OrderController;
use App\Http\Controllers\Front\ServiceController;
use App\Http\Controllers\Front\ServicesDemoController;
use Illuminate\Support\Facades\Route;


// Front-end content pages migrated from blueflamingo (one explicit route +
// controller method each, matching that project's own convention).
Route::prefix('/')->name('front.')->group(function () {
    Route::post('/newsletter/subscribe', [FrontController::class, 'storeGlobalNewsletter'])->name('newsletter.store');
    Route::get('/', [FrontController::class, 'home'])->name('index');
    Route::get('/contact', [FrontController::class, 'contact'])->name('contact');
    Route::get('/faqs', [FrontController::class, 'faqs'])->name('faqs');
    Route::get('/news-blog', [FrontBlogController::class, 'index'])->name('news-blog');
    Route::get('/portfolio/beutel-goodman', [FrontController::class, 'portfolioBeutelGoodman'])->name('portfolio-beutel-goodman');
    Route::get('/portfolio/cloudx', [FrontController::class, 'portfolioCloudx'])->name('portfolio-cloudx');
    Route::get('/portfolio/drk', [FrontController::class, 'portfolioDrk'])->name('portfolio-drk');
    Route::get('/portfolio/glp', [FrontController::class, 'portfolioGlp'])->name('portfolio-glp');
    Route::get('/portfolio/i-shot-it', [FrontController::class, 'portfolioIShotIt'])->name('portfolio-i-shot-it');
    Route::get('/portfolio/ipsx', [FrontController::class, 'portfolioIpsx'])->name('portfolio-ipsx');
    Route::get('/portfolio/life-death-matters', [FrontController::class, 'portfolioLifeDeathMatters'])->name('portfolio-life-death-matters');
    Route::get('/portfolio/sipello', [FrontController::class, 'portfolioSipello'])->name('portfolio-sipello');
    Route::get('/portfolio/skyservice', [FrontController::class, 'portfolioSkyservice'])->name('portfolio-skyservice');
    Route::get('/portfolio/surepay', [FrontController::class, 'portfolioSurepay'])->name('portfolio-surepay');
    Route::get('/portfolio/volaris-group', [FrontController::class, 'portfolioVolarisGroup'])->name('portfolio-volaris-group');
    Route::get('/privacy-policy', [FrontController::class, 'privacyPolicy'])->name('privacy-policy');
    Route::get('/terms-and-conditions', [FrontController::class, 'termsAndConditions'])->name('terms-and-conditions');
    Route::get('/showcase', [FrontController::class, 'showcase'])->name('showcase');
    Route::get('/web-development', [FrontController::class, 'webDevelopment'])->name('web-development');
    // vendor-listing, vendors/{id} (vendor-detail), and vendor-sign are provided
    // by the cms-builder/multi-vendor package at the same URIs — registered
    // from a service provider's boot(), which runs before this file loads, so
    // a route here at the same URI would silently win and shadow the
    // package's real (data-backed) version. See multi-vendor-package's README
    // troubleshooting section.
});

// The layout (front/include/app.blade.php) calls route('newsletter.store')
// bare (no "front." prefix) — blueflamingo registers this exact route twice
// (once inside the front. group as "front.newsletter.store", once bare here)
// for that reason; kept the same way rather than editing the layout.
Route::post('/newsletter/subscribe', [FrontController::class, 'storeGlobalNewsletter'])->name('newsletter.store');

Route::post('/contact-submit', [ContactSubmissionController::class, 'store'])->name('contact.submit');
Route::get('/category/{slug}', [FrontBlogCategoryController::class, 'show'])->name('front.blog-category.show');
Route::get('/tag/{slug}', [FrontBlogTagController::class, 'show'])->name('front.blog-tag.show');
// The DB-driven blog catch-all (/{slug}) is registered at the very end of
// this file — it must come after every other route (admin, login, services,
// etc.) or it would shadow all of them.

// Product listing/detail, cart, checkout (incl. Stripe/PayPal) are all
// provided by the cms-builder/ecommerce package's own routes/web.php.

// Admin Services CRUD is provided by the cms-builder/services package's own
// routes/admin.php. Its front-end is intentionally NOT package-owned —
// these routes + services-demo/* views are this project's own reference
// implementation, built with that package's Blade components
// (<x-services::listing> etc. — see packages/cms-builder/services/README.md).
// Route NAMES "services.show" / "services.checkout" match the defaults those
// components link to (so nothing else needs configuring there), but the URI
// prefix is deliberately "/subscriptions", not "/services" — blueflamingo's
// own native /services/{slug} pages (Product/ServicePackage, unrelated to
// this package) already own that path.
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('front.service.show');

// A package with no synced Stripe/PayPal IDs yet (gateways not configured
// in Admin > Settings, or the package hasn't been re-saved since) falls
// back to the lead-capture "request" flow below. Once synced, order-create
// renders cms-builder/services' own <x-services::checkout> component,
// which posts straight to that package's own checkoutStart/checkoutPaypalRecord
// routes — see vendor/cms-builder/services/routes/web.php.
Route::prefix('order')->name('front.order.')->group(function () {
    Route::get('/payment-success', [OrderController::class, 'paid'])->name('paid');
    Route::view('/thank-you', 'front.order-thankyou')->name('thankyou');
    Route::get('/{slug}', [OrderController::class, 'create'])->name('create');
    Route::post('/{slug}/request', [OrderController::class, 'storeRequest'])->name('request');
});

Route::middleware('auth:web')->get('/my-orders', [OrderController::class, 'myOrders'])->name('front.my-orders');

// Guest lookup — no account needed, they just enter the email they checked
// out with. Weaker than an account (anyone who knows the email can see the
// order), but this is the same trade-off every "track my order" page makes.
Route::middleware('throttle:10,1')->get('/track-order', [OrderController::class, 'trackOrder'])->name('front.track-order');

Route::prefix('subscriptions')->group(function () {
    Route::get('/', [ServicesDemoController::class, 'index'])->name('services-demo.index');
    Route::get('/subscribe/success', [ServicesDemoController::class, 'success'])->name('services-demo.success');
    Route::get('/{service}', [ServicesDemoController::class, 'show'])->name('services.show');
    Route::get('/{service}/packages/{package}/checkout', [ServicesDemoController::class, 'checkout'])->name('services.checkout');
});

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']);

Route::prefix('admin')->name('admin.')->group(function () {

    // ── Public (unauthenticated) ──────────────────────────────────────────────
    Route::get('/login', [AdminController::class, 'loginView'])->name('loginView');
    Route::post('/login', [AdminController::class, 'login'])->name('login');
    Route::get('/logout', [AdminController::class, 'adminLogout'])->name('logout');

    // ── Developer-only: Assign Permissions ───────────────────────────────────
    Route::middleware(['auth:web', 'IsDeveloper'])->group(function () {
        Route::get('assign-permissions', [AssignPermissionController::class, 'index'])->name('assign-permissions.index');
        Route::get('assign-permissions/{role}/edit', [AssignPermissionController::class, 'edit'])->name('assign-permissions.edit');
        Route::put('assign-permissions/{role}', [AssignPermissionController::class, 'update'])->name('assign-permissions.update');
    });

    // ── User Management (auth required, permission-guarded) ──────────────────
    Route::middleware(['auth:web'])->group(function () {

        // Permissions
        Route::prefix('permissions')->name('permissions.')->group(function () {
            Route::get('/', [PermissionController::class, 'index'])->name('index')->middleware('can:view_permission');
            Route::get('/create', [PermissionController::class, 'create'])->name('create')->middleware('can:create_permission');
            Route::post('/', [PermissionController::class, 'store'])->name('store')->middleware('can:create_permission');
            Route::get('/{id}/edit', [PermissionController::class, 'edit'])->name('edit')->middleware('can:update_permission');
            Route::put('/{id}', [PermissionController::class, 'update'])->name('update')->middleware('can:update_permission');
            Route::delete('/{id}', [PermissionController::class, 'destroy'])->name('destroy')->middleware('can:delete_permission');
        });

        // Roles
        Route::prefix('roles')->name('roles.')->group(function () {
            Route::get('/', [RoleController::class, 'index'])->name('index')->middleware('can:view_role');
            Route::get('/create', [RoleController::class, 'create'])->name('create')->middleware('can:create_role');
            Route::post('/', [RoleController::class, 'store'])->name('store')->middleware('can:create_role');
            Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('edit')->middleware('can:update_role');
            Route::put('/{role}', [RoleController::class, 'update'])->name('update')->middleware('can:update_role');
            Route::delete('/{role}', [RoleController::class, 'destroy'])->name('destroy')->middleware('can:delete_role');
        });

        // Users
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index')->middleware('can:view_user');
            Route::get('/create', [UserController::class, 'create'])->name('create')->middleware('can:create_user');
            Route::post('/', [UserController::class, 'store'])->name('store')->middleware('can:create_user');
            Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit')->middleware('can:update_user');
            Route::put('/{user}', [UserController::class, 'update'])->name('update')->middleware('can:update_user');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy')->middleware('can:delete_user');
        });
    });

    // ── All other admin routes ────────────────────────────────────────────────
    Route::middleware(['auth:web', 'IsAdmin'])->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard')->middleware('can:view_dashboard');
        Route::get('/calendar', [AdminController::class, 'calendar'])->name('calendar')->middleware('can:view_calendar');

        // AI Insights
        Route::prefix('dashboard/insights')->name('dashboard.insights.')->middleware('can:view_dashboard')->group(function () {
            Route::get('status',   [DashboardInsightController::class, 'status'])->name('status');
            Route::post('generate',[DashboardInsightController::class, 'generate'])->name('generate');
            Route::post('refresh', [DashboardInsightController::class, 'refresh'])->name('refresh');
        });

        // CMS Builder
        Route::prefix('cms-builder')->name('cms-builder.')->group(function () {

            // Pages
            Route::get('pages', [PageController::class, 'index'])->name('pages.index')->middleware('can:view_page');
            Route::get('pages/create', [PageController::class, 'create'])->name('pages.create')->middleware('can:create_page');
            Route::post('pages', [PageController::class, 'store'])->name('pages.store')->middleware('can:create_page');
            Route::get('pages/{page}/edit', [PageController::class, 'edit'])->name('pages.edit')->middleware('can:update_page');
            Route::put('pages/{page}', [PageController::class, 'update'])->name('pages.update')->middleware('can:update_page');
            Route::delete('pages/{page}', [PageController::class, 'destroy'])->name('pages.destroy')->middleware('can:delete_page');

            // CMS Page content editor
            Route::get('cms-pages/{page}/view', [CmsPageController::class, 'show'])->name('page.view')->middleware('can:view_cmspage');
            Route::put('cms-pages/{page}/update-data', [CmsPageController::class, 'updatePageData'])->name('pages.update-data')->middleware('can:update_cmspage');

            // Listable section items (dynamic modules)
            Route::get('/{page}/listable-sections', [ListableSectionController::class, 'index'])->name('pages.listable-sections.index')->middleware('can:view_listablesection');
            Route::get('/{page}/sections/{section}/items/create', [ListableSectionController::class, 'createItem'])->name('pages.sections.items.create')->middleware('can:create_listablesection');
            Route::post('/{page}/sections/{section}/items', [ListableSectionController::class, 'storeItem'])->name('pages.sections.items.store')->middleware('can:create_listablesection');
            Route::get('/{page}/sections/{section}/items/{item}/edit', [ListableSectionController::class, 'editItem'])->name('pages.sections.items.edit')->middleware('can:update_listablesection');
            Route::put('/{page}/sections/{section}/items/{item}', [ListableSectionController::class, 'updateItem'])->name('pages.sections.items.update')->middleware('can:update_listablesection');
            Route::delete('/{page}/sections/{section}/items/{item}', [ListableSectionController::class, 'destroyItem'])->name('pages.sections.items.destroy')->middleware('can:delete_listablesection');

            // Utility fetchers used by forms (no extra permission needed beyond IsAdmin)
            Route::get('/cms-pages/{page}/sections', [PageController::class, 'getPageSections'])->name('pages.sections.fetch');
            Route::get('/cms-sections/{section}/fields', [PageController::class, 'getSectionFields'])->name('sections.fields.fetch');
        });

        // Data management (bulk import/export)
        Route::prefix('modules-data')->name('modules-data.')->group(function () {
            Route::post('modules', [ListableSectionController::class, 'importData'])->name('import.data')->middleware('can:import_data');
            Route::post('modules/{sectionId}/process-import', [ListableSectionController::class, 'processImport'])->name('process-import')->middleware('can:import_data');
            Route::delete('modules/{page}/sections/{section}/items/bulk-delete', [ListableSectionController::class, 'bulkDelete'])->name('bulk-delete')->middleware('can:bulk_delete_data');
        });

        Route::resource('data-management', DataManagementController::class)->except(['show']);

        // Export / Import logs
        Route::prefix('export/logs')->name('export.logs.')->group(function () {
            Route::get('/', [ExportLogController::class, 'index'])->name('index')->middleware('can:view_exportlog');
            Route::get('selective/create', [ExportLogController::class, 'createSelectiveExport'])->name('selective.create')->middleware('can:create_exportlog');
            Route::post('selective', [ExportLogController::class, 'storeSelectiveExport'])->name('selective.store')->middleware(['can:create_exportlog', 'throttle:10,1']);
            Route::get('{log}', [ExportLogController::class, 'download'])->name('download')->middleware('can:view_exportlog');
            Route::post('{log}/re-export', [ExportLogController::class, 'reExport'])->name('re-export')->middleware(['can:create_exportlog', 'throttle:10,1']);
            Route::get('{log}/status', [ExportLogController::class, 'status'])->name('status')->middleware('can:view_exportlog');
            Route::delete('{log}', [ExportLogController::class, 'destroy'])->name('destroy')->middleware('can:delete_exportlog');

            Route::get('import/create', [ExportLogController::class, 'createImport'])->name('import.create')->middleware('can:create_importlog');
            Route::post('import', [ExportLogController::class, 'storeImport'])->name('import.store')->middleware(['can:create_importlog', 'throttle:10,1']);
            Route::get('import/{importLog}/preview', [ExportLogController::class, 'preview'])->name('import.preview')->middleware('can:create_importlog');
            Route::post('import/{importLog}/confirm', [ExportLogController::class, 'confirmImport'])->name('import.confirm')->middleware(['can:create_importlog', 'throttle:5,1']);
            Route::get('import/{importLog}/status', [ExportLogController::class, 'importStatus'])->name('import.status')->middleware('can:create_importlog');
            Route::get('import/{importLog}/details', [ExportLogController::class, 'detailImport'])->name('import.detail')->middleware('can:view_importlog');
            Route::get('import/logs', [ExportLogController::class, 'importLogsIndex'])->name('import.index')->middleware('can:view_importlog');
            Route::post('import-logs/{importLog}/retry', [ExportLogController::class, 'retryImport'])->name('import.retry')->middleware(['can:create_importlog', 'throttle:5,1']);
        });

        // Settings
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index')->middleware('can:view_setting');
        Route::post('settings', [SettingController::class, 'store'])->name('settings.store')->middleware('can:update_setting');
        Route::post('settings/regenerate-recommendations', [SettingController::class, 'regenerateRecommendations'])->name('settings.regenerate-recommendations')->middleware('can:update_featuresetting');
        // Stripe/PayPal "Test Credentials" routes are provided by the
        // cms-builder/ecommerce package's routes/admin.php, if installed.

        // Shipping rate routes are provided by the cms-builder/ecommerce
        // package's routes/admin.php, if installed.

        // Service Categories / Services / Service Subscriptions / Payment Logs
        // routes are provided by the cms-builder/services package's own
        // routes/admin.php, if installed.

        // Contact Form Submissions (migrated from blueflamingo)
        Route::prefix('contact-submissions')->name('contact-submissions.')->group(function () {
            Route::get('/', [AdminContactSubmissionController::class, 'index'])->name('index');
            Route::delete('/{id}', [AdminContactSubmissionController::class, 'destroy'])->name('destroy');
        });

        // Blog Categories (migrated from blueflamingo)
        Route::prefix('blog-categories')->name('blog-categories.')->group(function () {
            Route::get('/', [BlogCategoryController::class, 'index'])->name('index');
            Route::get('/create', [BlogCategoryController::class, 'create'])->name('create');
            Route::post('/', [BlogCategoryController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [BlogCategoryController::class, 'edit'])->name('edit');
            Route::put('/{id}', [BlogCategoryController::class, 'update'])->name('update');
            Route::delete('/{id}', [BlogCategoryController::class, 'destroy'])->name('destroy');
        });

        // Blog Tags (migrated from blueflamingo)
        Route::prefix('blog-tags')->name('blog-tags.')->group(function () {
            Route::get('/', [BlogTagController::class, 'index'])->name('index');
            Route::get('/create', [BlogTagController::class, 'create'])->name('create');
            Route::post('/', [BlogTagController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [BlogTagController::class, 'edit'])->name('edit');
            Route::put('/{id}', [BlogTagController::class, 'update'])->name('update');
            Route::delete('/{id}', [BlogTagController::class, 'destroy'])->name('destroy');
        });

        // Blogs (migrated from blueflamingo)
        Route::prefix('blogs')->name('blogs.')->group(function () {
            Route::get('/', [BlogController::class, 'index'])->name('index');
            Route::get('/create', [BlogController::class, 'create'])->name('create');
            Route::post('/', [BlogController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [BlogController::class, 'edit'])->name('edit');
            Route::put('/{id}', [BlogController::class, 'update'])->name('update');
            Route::delete('/{id}', [BlogController::class, 'destroy'])->name('destroy');
        });

        Route::get('profile-settings', [AdminController::class, 'profileSettings'])->name('settings.profile')->middleware('can:view_profilesetting');
        Route::put('profile-settings', [AdminController::class, 'profileSettingsUpdate'])->name('settings.profile.update')->middleware('can:update_profilesetting');
        Route::delete('profile-settings/avatar', [AdminController::class, 'profileAvatarDelete'])->name('settings.profile.avatar.delete')->middleware('can:update_profilesetting');

        // Activity Logs
        Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index')->middleware('can:view_activitylog');
    });
});

// DB-driven blog post catch-all (migrated from blueflamingo) — MUST be the
// last route registered in this file, since it matches any single path
// segment and would otherwise shadow /login, /admin, /services, etc.
Route::get('/{slug}', [FrontBlogController::class, 'show'])->name('front.blog.show');
