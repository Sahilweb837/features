<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HostedSiteController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoLandingController;
use App\Http\Controllers\Tools\CalculatorController;
use App\Http\Controllers\Tools\ImageToolController;
use App\Http\Controllers\Tools\SeoToolController;
use App\Http\Controllers\Tools\ToolStudioController;
use App\Http\Controllers\Tools\TypingToolController;
use App\Http\Controllers\Tools\UtilityToolController;
use App\Http\Controllers\Tools\VideoToolController;
use Illuminate\Support\Facades\Route;

Route::get('/public/{any?}', function (?string $any = null) {
    return redirect('/' . ltrim((string) $any, '/'), 301);
})->where('any', '.*');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/category/{category}', [HomeController::class, 'category'])->name('tools.category');

// Essential Content, Legal & Dynamic SEO Sitemap/Robots
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('pages.privacy');
Route::get('/terms-of-service', [PageController::class, 'terms'])->name('pages.terms');
Route::get('/about', [PageController::class, 'about'])->name('pages.about');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('pages.contact.submit');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap.xml');
Route::get('/sitemap', [PageController::class, 'sitemapDirectory'])->name('pages.sitemap');
Route::get('/sitemap-categories.xml', [PageController::class, 'sitemapCategories'])->name('sitemap.categories');
Route::get('/sitemap-tools.xml', [PageController::class, 'sitemapTools'])->name('sitemap.tools');
Route::get('/sitemap-core.xml', [PageController::class, 'sitemapCore'])->name('sitemap.core');
Route::get('/sitemap-howto.xml', [PageController::class, 'sitemapHowTo'])->name('sitemap.howto');
Route::get('/sitemap-guides-{page}.xml', [PageController::class, 'sitemapGuides'])->whereNumber('page')->name('sitemap.guides');
Route::get('/robots.txt', [PageController::class, 'robots'])->name('robots.txt');
Route::get('/llms.txt', [PageController::class, 'llms'])->name('llms.txt');
Route::view('/seo/semrush-alternative', 'pages.semrush-alternative')->name('pages.semrush_alternative');
Route::get('/all-tools.html', [SeoLandingController::class, 'allTools'])->name('pages.all_tools');
Route::get('/directory', [SeoLandingController::class, 'directory'])->name('pages.directory');
Route::get('/online/{slug}', [SeoLandingController::class, 'show'])->name('seo.landing');
Route::get('/{slug}.html', [SeoLandingController::class, 'howTo'])->where('slug', '[a-z0-9\-]+')->name('seo.howto');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/settings', [AuthController::class, 'showSettings'])->name('dashboard.settings');
    Route::post('/dashboard/settings', [AuthController::class, 'updateSettings'])->name('dashboard.settings.update');
    Route::get('/dashboard/host', [HostedSiteController::class, 'index'])->name('host.index');
    Route::post('/dashboard/host', [HostedSiteController::class, 'store'])->name('host.store');
    Route::put('/dashboard/host/{site}', [HostedSiteController::class, 'update'])->name('host.update');
    Route::delete('/dashboard/host/{site}', [HostedSiteController::class, 'destroy'])->name('host.destroy');
});

// Wildcard subdomain support (works automatically if *.toolswallet.online DNS is enabled)
Route::domain('{slug}.toolswallet.online')->group(function () {
    Route::get('/{path?}', [HostedSiteController::class, 'serve'])
        ->where('slug', '[a-z0-9\-]+')
        ->where('path', '.*');
});

// Live Hosted Static Websites (works immediately on main domain without wildcard DNS)
Route::get('/sites/{slug}/{path?}', [HostedSiteController::class, 'serve'])
    ->where('slug', '[a-z0-9\-]+')
    ->where('path', '.*')
    ->name('sites.serve');

// SEO & Webmaster Tools
Route::prefix('tools/seo')->group(function () {
    Route::get('/audit', [SeoToolController::class, 'showAudit'])->middleware('tool.guard:seo-audit')->name('tools.seo.audit');
    Route::post('/audit', [SeoToolController::class, 'runAudit'])->middleware('tool.guard:seo-audit')->name('tools.seo.audit.run');

    Route::get('/sitemap', [SeoToolController::class, 'showSitemap'])->middleware('tool.guard:sitemap-generator')->name('tools.seo.sitemap');
    Route::post('/sitemap', [SeoToolController::class, 'runSitemap'])->middleware('tool.guard:sitemap-generator')->name('tools.seo.sitemap.run');

    Route::get('/robots-txt', [SeoToolController::class, 'showRobots'])->middleware('tool.guard:robots-txt')->name('tools.seo.robots');
    Route::post('/robots-txt', [SeoToolController::class, 'runRobots'])->middleware('tool.guard:robots-txt')->name('tools.seo.robots.run');

    Route::get('/meta-tags', [SeoToolController::class, 'showMetaTags'])->middleware('tool.guard:meta-tags')->name('tools.seo.meta');

    Route::get('/http-inspector', [SeoToolController::class, 'showInspector'])->middleware('tool.guard:http-inspector')->name('tools.seo.inspector');
    Route::post('/http-inspector', [SeoToolController::class, 'runInspector'])->middleware('tool.guard:http-inspector')->name('tools.seo.inspector.run');
});

// Typing Tests
Route::prefix('tools/typing')->group(function () {
    Route::get('/english', [TypingToolController::class, 'showEnglish'])->middleware('tool.guard:typing-english')->name('tools.typing.english');
    Route::get('/hindi', [TypingToolController::class, 'showHindi'])->middleware('tool.guard:typing-hindi')->name('tools.typing.hindi');
    Route::get('/game', [TypingToolController::class, 'showGame'])->middleware('tool.guard:typing-game')->name('tools.typing.game');
    Route::post('/result', [TypingToolController::class, 'storeResult'])->name('tools.typing.store');
});

// Image & PDF Studio
Route::prefix('tools/image')->group(function () {
    Route::get('/batch-compress', [ImageToolController::class, 'showBatch'])->middleware('tool.guard:image-batch-compress')->name('tools.image.batch');
    Route::get('/compress', [ImageToolController::class, 'showCompress'])->middleware('tool.guard:image-compress')->name('tools.image.compress');
    Route::post('/compress', [ImageToolController::class, 'runCompress'])->middleware('tool.guard:image-compress')->name('tools.image.compress.run');

    Route::get('/reduce-kb', [ImageToolController::class, 'showReduce'])->middleware('tool.guard:image-reduce-kb')->name('tools.image.reduce');
    Route::post('/reduce-kb', [ImageToolController::class, 'runReduce'])->middleware('tool.guard:image-reduce-kb')->name('tools.image.reduce.run');

    Route::get('/convert', [ImageToolController::class, 'showConvert'])->middleware('tool.guard:image-convert')->name('tools.image.convert');
    Route::post('/convert', [ImageToolController::class, 'runConvert'])->middleware('tool.guard:image-convert')->name('tools.image.convert.run');

    Route::get('/download/{filename}', [ImageToolController::class, 'download'])->name('tools.image.download');
});

Route::prefix('tools/pdf')->group(function () {
    Route::get('/images-to-pdf', [ImageToolController::class, 'showPdfImages'])->middleware('tool.guard:images-to-pdf')->name('tools.pdf.images');
    Route::get('/text-to-pdf', [ImageToolController::class, 'showPdfText'])->middleware('tool.guard:text-to-pdf')->name('tools.pdf.text');
});

Route::prefix('tools/data')->group(function () {
    Route::get('/csv-viewer', [UtilityToolController::class, 'showCsvViewer'])->middleware('tool.guard:csv-viewer')->name('tools.data.csv');
});

// Video Tools (YouTube, Instagram & Permitted Video/Audio Downloader)
Route::prefix('tools/video')->group(function () {
    Route::get('/downloader', [VideoToolController::class, 'showDownloader'])->name('tools.video.downloader');
    Route::post('/downloader/inspect', [VideoToolController::class, 'inspectPermittedUrl'])->name('tools.video.downloader.inspect');
    Route::post('/downloader/queue', [VideoToolController::class, 'queuePermittedDownload'])->name('tools.video.downloader.queue');

    Route::get('/youtube', [VideoToolController::class, 'showYouTube'])->name('tools.video.youtube');
    Route::post('/youtube/metadata', [VideoToolController::class, 'fetchYouTubeMetadata'])->name('tools.video.youtube.metadata');
    Route::get('/youtube/thumbnail', [VideoToolController::class, 'youtubeThumbnail'])->name('tools.video.youtube.thumbnail');

    Route::get('/instagram', [VideoToolController::class, 'showInstagram'])->name('tools.video.instagram');
    Route::get('/instagram/oauth', [VideoToolController::class, 'instagramOAuthRedirect'])->name('tools.video.instagram.oauth');
    Route::get('/instagram/callback', [VideoToolController::class, 'instagramOAuthCallback'])->name('tools.video.instagram.callback');
    Route::post('/instagram/disconnect', [VideoToolController::class, 'instagramDisconnect'])->name('tools.video.instagram.disconnect');
    Route::post('/instagram/media', [VideoToolController::class, 'fetchInstagramMedia'])->name('tools.video.instagram.media');

    Route::post('/process', [VideoToolController::class, 'uploadAndProcess'])->name('tools.video.process');
    Route::get('/jobs/{uuid}', [VideoToolController::class, 'jobStatus'])->name('tools.video.status');
    Route::get('/download/{uuid}', [VideoToolController::class, 'download'])->name('tools.video.download');
    Route::get('/thumbnail/{uuid}', [VideoToolController::class, 'thumbnail'])->name('tools.video.thumbnail');
    Route::get('/history', [VideoToolController::class, 'history'])->name('tools.video.history');
});

// Calculators
Route::prefix('tools/calculators')->group(function () {
    Route::get('/age', [CalculatorController::class, 'showAge'])->middleware('tool.guard:calc-age')->name('tools.calc.age');
    Route::get('/emi', [CalculatorController::class, 'showEmi'])->middleware('tool.guard:calc-emi')->name('tools.calc.emi');
    Route::get('/gst', [CalculatorController::class, 'showGst'])->middleware('tool.guard:calc-gst')->name('tools.calc.gst');
    Route::get('/sip', [CalculatorController::class, 'showSip'])->middleware('tool.guard:calc-sip')->name('tools.calc.sip');
    Route::get('/bmi', [CalculatorController::class, 'showBmi'])->middleware('tool.guard:calc-bmi')->name('tools.calc.bmi');
    Route::get('/percentage', [CalculatorController::class, 'showPercentage'])->middleware('tool.guard:calc-percentage')->name('tools.calc.percentage');
    Route::get('/units', [CalculatorController::class, 'showUnits'])->middleware('tool.guard:calc-units')->name('tools.calc.units');
    Route::get('/suite', [CalculatorController::class, 'showSuite'])->middleware('tool.guard:calc-suite')->name('tools.calc.suite');
    Route::post('/log', [CalculatorController::class, 'logCalculation'])->name('tools.calc.log');
});

// Trending Utilities
Route::prefix('tools/utility')->group(function () {
    Route::get('/qr-code', [UtilityToolController::class, 'showQr'])->middleware('tool.guard:qr-generator')->name('tools.utility.qr');
    Route::get('/json-formatter', [UtilityToolController::class, 'showJson'])->middleware('tool.guard:json-formatter')->name('tools.utility.json');
    Route::get('/password-hash', [UtilityToolController::class, 'showPassword'])->middleware('tool.guard:password-hash')->name('tools.utility.password');
    Route::post('/password-hash', [UtilityToolController::class, 'generateHashes'])->middleware('tool.guard:password-hash')->name('tools.utility.password.hash');
    Route::get('/word-counter', [UtilityToolController::class, 'showWords'])->middleware('tool.guard:word-counter')->name('tools.utility.words');
    Route::get('/base64', [UtilityToolController::class, 'showBase64'])->middleware('tool.guard:base64-codec')->name('tools.utility.base64');
    Route::get('/lorem-ipsum', [UtilityToolController::class, 'showLorem'])->middleware('tool.guard:lorem-generator')->name('tools.utility.lorem');
    Route::get('/case-converter', [UtilityToolController::class, 'showCaseConverter'])->middleware('tool.guard:case-converter')->name('tools.utility.case');
    Route::get('/digital-alarm', [UtilityToolController::class, 'showAlarm'])->middleware('tool.guard:digital-alarm')->name('tools.utility.alarm');
});

// Universal Studio Route for 80+ Catalog Tools
Route::get('/tool/{slug}', [ToolStudioController::class, 'show'])->name('tools.studio');
Route::post('/tool/{slug}/log', [ToolStudioController::class, 'log'])->name('tools.studio.log');

// Admin Control Panel
Route::prefix('admin')->middleware(['admin'])->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/telemetry', [AdminDashboardController::class, 'liveTelemetry'])->name('telemetry');
    Route::post('/tools/{tool}/toggle', [AdminDashboardController::class, 'toggleTool'])->name('tools.toggle');
    Route::patch('/tools/{tool}', [AdminDashboardController::class, 'updateTool'])->name('tools.update');
    Route::post('/users/{user}/toggle-status', [AdminDashboardController::class, 'toggleUserStatus'])->name('users.toggle');
    Route::patch('/users/{user}/role', [AdminDashboardController::class, 'updateUserRole'])->name('users.role');
    Route::post('/settings', [AdminDashboardController::class, 'updateSettings'])->name('settings.update');
    Route::post('/video-settings', [AdminDashboardController::class, 'updateVideoSettings'])->name('video.settings');
    Route::post('/video-cleanup', [AdminDashboardController::class, 'cleanupVideoTemp'])->name('video.cleanup');
});

// Redirect unknown 404 web URLs cleanly to the homepage
Route::fallback(function (\Illuminate\Http\Request $request) {
    if ($request->expectsJson()) {
        return response()->json(['message' => 'Not Found'], 404);
    }

    return redirect()->route('home', [], 301);
});
