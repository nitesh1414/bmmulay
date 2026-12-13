<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Core\Router;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PwaController;
use App\Http\Controllers\ServiceController;

// ---------------------------------------------------------------------------
// Public site
// ---------------------------------------------------------------------------
Router::get('/', [HomeController::class, 'index'], 'home');
Router::get('/services', [PageController::class, 'services'], 'services');
Router::get('/services/{slug}', [ServiceController::class, 'show'], 'service');
Router::get('/about', static fn () => (new PageController())->show('about'), 'about');
Router::get('/blog', [BlogController::class, 'index'], 'blog');
Router::get('/blog/{slug}', [BlogController::class, 'show'], 'blog.show');
Router::get('/contact', [PageController::class, 'contact'], 'contact');
Router::post('/contact', [ContactController::class, 'submit'], 'contact.submit');
Router::get('/faq', [PageController::class, 'faq'], 'faq');

Router::get('/feed.xml', [BlogController::class, 'feed'], 'feed');
Router::get('/sitemap.xml', [BlogController::class, 'sitemap'], 'sitemap');
Router::get('/robots.txt', static function (): void {
    header('Content-Type: text/plain; charset=UTF-8');
    // Disallow paths are relative to the domain, so the install directory has
    // to be included when the app lives in a subfolder.
    $base = site_base_path();
    echo "User-agent: *\nAllow: /\nDisallow: " . $base . "/admin\nDisallow: " . $base . "/uploads/tmp"
        . "\n\nSitemap: " . base_url('sitemap.xml') . "\n";
}, 'robots');

// PWA
Router::get('/manifest.webmanifest', [PwaController::class, 'manifest'], 'pwa.manifest');
Router::get('/sw.js', [PwaController::class, 'serviceWorker'], 'pwa.sw');
Router::get('/offline', [PwaController::class, 'offline'], 'offline');

// CMS pages (must stay last so they do not swallow specific routes)
Router::get('/p/{slug}', [PageController::class, 'show'], 'page');

// ---------------------------------------------------------------------------
// Admin authentication
// ---------------------------------------------------------------------------
Router::get('/admin/login', [AuthController::class, 'showLogin'], 'admin.login');
Router::post('/admin/login', [AuthController::class, 'login'], 'admin.login.post');
Router::post('/admin/logout', static function (): void {
    (new AuthController())->logout();
}, 'admin.logout');
Router::get('/admin/forgot-password', [AuthController::class, 'showForgot'], 'admin.forgot');
Router::post('/admin/forgot-password', [AuthController::class, 'sendReset'], 'admin.forgot.post');

// ---------------------------------------------------------------------------
// Admin (authenticated)
// ---------------------------------------------------------------------------
$admin = static function (string $pattern, callable|array $handler): void {
    $guard = static function (...$params) use ($handler): void {
        require_admin();
        Router::invoke($handler, $params);
    };
    Router::add('GET', $pattern, $guard);
    Router::add('POST', $pattern, $guard);
};

Router::get('/admin', static function (): void {
    require_admin();
    (new DashboardController())->index();
}, 'admin.dashboard');

$admin('/admin/posts', [AdminPostController::class, 'index']);
$admin('/admin/posts/create', [AdminPostController::class, 'create']);
$admin('/admin/posts/{id}/edit', [AdminPostController::class, 'edit']);
$admin('/admin/posts/{id}/delete', [AdminPostController::class, 'destroy']);
Router::post('/admin/posts/store', static function (): void {
    require_admin();
    (new AdminPostController())->store();
});
Router::post('/admin/posts/{id}/update', static function (string $id): void {
    require_admin();
    (new AdminPostController())->update($id);
});
Router::post('/admin/upload', static function (): void {
    require_admin();
    (new AdminPostController())->upload();
});

$admin('/admin/services', [AdminServiceController::class, 'index']);
$admin('/admin/services/create', [AdminServiceController::class, 'create']);
$admin('/admin/services/{id}/edit', [AdminServiceController::class, 'edit']);
$admin('/admin/services/{id}/delete', [AdminServiceController::class, 'destroy']);
Router::post('/admin/services/store', static function (): void {
    require_admin();
    (new AdminServiceController())->store();
});
Router::post('/admin/services/{id}/update', static function (string $id): void {
    require_admin();
    (new AdminServiceController())->update($id);
});

$admin('/admin/pages', [AdminPageController::class, 'index']);
$admin('/admin/pages/create', [AdminPageController::class, 'create']);
$admin('/admin/pages/{id}/edit', [AdminPageController::class, 'edit']);
$admin('/admin/pages/{id}/delete', [AdminPageController::class, 'destroy']);
Router::post('/admin/pages/store', static function (): void {
    require_admin();
    (new AdminPageController())->store();
});
Router::post('/admin/pages/{id}/update', static function (string $id): void {
    require_admin();
    (new AdminPageController())->update($id);
});

$admin('/admin/media', [MediaController::class, 'index']);
$admin('/admin/media/api', [MediaController::class, 'api']);
$admin('/admin/media/delete/{id}', [MediaController::class, 'destroy']);
Router::post('/admin/media/upload', static function (): void {
    require_admin();
    (new MediaController())->upload();
});

$admin('/admin/enquiries', [EnquiryController::class, 'index']);
$admin('/admin/enquiries/{id}', [EnquiryController::class, 'show']);
$admin('/admin/enquiries/{id}/delete', [EnquiryController::class, 'destroy']);
Router::post('/admin/enquiries/{id}/update', static function (string $id): void {
    require_admin();
    (new EnquiryController())->update($id);
});

$admin('/admin/categories', [CategoryController::class, 'index']);
$admin('/admin/categories/{id}/delete', [CategoryController::class, 'destroy']);
Router::post('/admin/categories/store', static function (): void {
    require_admin();
    (new CategoryController())->store();
});
Router::post('/admin/categories/{id}/update', static function (string $id): void {
    require_admin();
    (new CategoryController())->update($id);
});

$admin('/admin/team', [ContentController::class, 'team']);
$admin('/admin/team/{id}/delete', [ContentController::class, 'deleteTeam']);
Router::post('/admin/team/store', static function (): void {
    require_admin();
    (new ContentController())->saveTeam();
});

$admin('/admin/testimonials', [ContentController::class, 'testimonials']);
$admin('/admin/testimonials/{id}/delete', [ContentController::class, 'deleteTestimonial']);
Router::post('/admin/testimonials/store', static function (): void {
    require_admin();
    (new ContentController())->saveTestimonial();
});

$admin('/admin/faqs', [ContentController::class, 'faqs']);
$admin('/admin/faqs/{id}/delete', [ContentController::class, 'deleteFaq']);
Router::post('/admin/faqs/store', static function (): void {
    require_admin();
    (new ContentController())->saveFaq();
});

$admin('/admin/announcements', [ContentController::class, 'announcements']);
$admin('/admin/announcements/{id}/delete', [ContentController::class, 'deleteAnnouncement']);
Router::post('/admin/announcements/store', static function (): void {
    require_admin();
    (new ContentController())->saveAnnouncement();
});

$admin('/admin/home-sections', [ContentController::class, 'home']);
Router::post('/admin/home-sections/store', static function (): void {
    require_admin();
    (new ContentController())->saveHome();
});

// These two pages post to themselves, so only GET is registered here: the
// POST handlers below verify CSRF and would otherwise be shadowed.
Router::get('/admin/settings', static function (): void {
    require_admin();
    (new SettingsController())->index();
}, 'admin.settings');
Router::post('/admin/settings', static function (): void {
    require_admin();
    (new SettingsController())->update();
}, 'admin.settings.post');
Router::get('/admin/account', static function (): void {
    require_admin();
    (new SettingsController())->account();
}, 'admin.account');
Router::post('/admin/account', static function (): void {
    require_admin();
    (new SettingsController())->updateAccount();
}, 'admin.account.post');
