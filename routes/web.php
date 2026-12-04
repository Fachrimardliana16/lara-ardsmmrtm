<?php

use App\Http\Controllers\SitemapController;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;

Route::any('/api/v1/{any?}', function () {
    require public_path('api/index.php');
})->where('any', '.*')->withoutMiddleware([VerifyCsrfToken::class, ValidateCsrfToken::class]);

Route::any('/v1/{any?}', function () {
    require public_path('api/index.php');
})->where('any', '.*')->withoutMiddleware([VerifyCsrfToken::class, ValidateCsrfToken::class]);

Route::view('/', 'pages.index')->name('home');
Route::get('/sitemap.xml', SitemapController::class);

$pageRoutes = [
    'index.html' => 'pages.index',
    'about' => 'pages.about',
    'about.html' => 'pages.about',
    'jobs' => 'pages.jobs',
    'jobs.html' => 'pages.jobs',
    'job' => 'pages.job',
    'job.html' => 'pages.job',
    'seafarers' => 'pages.seafarers',
    'seafarers.html' => 'pages.seafarers',
    'principals' => 'pages.principals',
    'principals.html' => 'pages.principals',
    'emergency' => 'pages.emergency',
    'emergency.html' => 'pages.emergency',
    'training' => 'pages.training',
    'training.html' => 'pages.training',
    'insights' => 'pages.insights',
    'insights.html' => 'pages.insights',
    'insight' => 'pages.insight',
    'insight.html' => 'pages.insight',
    'contact' => 'pages.contact',
    'contact.html' => 'pages.contact',
    'privacy' => 'pages.privacy',
    'privacy.html' => 'pages.privacy',
    'terms' => 'pages.terms',
    'terms.html' => 'pages.terms',
    'mlc-compliance' => 'pages.mlc-compliance',
    'mlc-compliance.html' => 'pages.mlc-compliance',
    'sitemap' => 'pages.sitemap',
    'sitemap.html' => 'pages.sitemap',
];

foreach ($pageRoutes as $uri => $view) {
    Route::view('/' . $uri, $view);
}

Route::view('/admin', 'admin.index');
Route::view('/admin/index.html', 'admin.index');
Route::view('/admin/login', 'admin.login');
Route::view('/admin/login.html', 'admin.login');
Route::view('/admin/reset', 'admin.reset');
