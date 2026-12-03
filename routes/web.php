<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;

// English Routes
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/services', [SiteController::class, 'services'])->name('services');
Route::get('/divisions', [SiteController::class, 'divisions'])->name('divisions');
Route::get('/projects-main', [SiteController::class, 'projects'])->name('projects');
Route::get('/sustainability', [SiteController::class, 'sustainability'])->name('sustainability');
Route::get('/news', [SiteController::class, 'news'])->name('news');
Route::get('/careers', [SiteController::class, 'careers'])->name('careers');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');

// English Sub-pages
Route::get('/division/{slug}', [SiteController::class, 'subpage'])->name('division.show');
Route::get('/service/{slug}', [SiteController::class, 'subpage'])->name('service.show');
Route::get('/projects/{slug?}', [SiteController::class, 'projectsSubpage'])->name('projects.sub');
Route::get('/project/{slug}', [SiteController::class, 'subpage'])->name('project.show');
Route::get('/sector/{slug}', [SiteController::class, 'subpage'])->name('sector.show');
Route::get('/clients/{any?}', [SiteController::class, 'subpage'])->where('any', '.*')->name('clients.sub');
Route::get('/award/{slug}', [SiteController::class, 'newsShow'])->name('award.show');
Route::get('/news/{slug}', [SiteController::class, 'newsShow'])->name('news.show');
Route::get('/awards', [SiteController::class, 'news'])->name('awards');
Route::get('/blogs', [SiteController::class, 'blogs'])->name('blogs');
Route::get('/blog/{slug}', [SiteController::class, 'blogShow'])->name('blog.show');
Route::get('/application/{slug}', [SiteController::class, 'subpage'])->name('application.show');
Route::get('/refer-now/{slug}', [SiteController::class, 'subpage'])->name('refer.show');
Route::get('/how-we-work', [SiteController::class, 'howWeWork'])->name('how-we-work');
Route::get('/our-leadership', [SiteController::class, 'ourLeadership'])->name('our-leadership');
Route::get('/legacy-and-history', [SiteController::class, 'ourLeadership']);
Route::get('/company-profile', [SiteController::class, 'companyProfile'])->name('company-profile');
Route::get('/licenses', [SiteController::class, 'licenses'])->name('licenses');
Route::get('/licences', [SiteController::class, 'licenses']);
Route::get('/vendors-registration', [SiteController::class, 'subpage']);
Route::get('/about-us', [SiteController::class, 'about']);
Route::get('/privacy-policy', [SiteController::class, 'subpage']);
Route::get('/faq', [SiteController::class, 'subpage']);
Route::get('/sitemap', [SiteController::class, 'subpage']);

// Arabic Routes (/ar and all /ar/* subpages)
Route::get('/ar', [SiteController::class, 'homeAr'])->name('ar.home');
Route::get('/ar/{any}', [SiteController::class, 'arSubpage'])->where('any', '.*')->name('ar.subpage');

// SEO Sitemap
Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap.xml');

Route::post('/api/inquiry', [SiteController::class, 'submitInquiry'])->name('inquiry.submit');
