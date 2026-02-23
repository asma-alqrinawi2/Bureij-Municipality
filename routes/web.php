<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\CouncilController;
use App\Http\Controllers\YouthCouncilController;
use App\Http\Controllers\NeighborhoodsCouncilController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PhotoAlbumController;
use App\Http\Controllers\VideosController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\TenderController;
use App\Http\Controllers\InfoPageController;
use App\Http\Controllers\ServiceCategoryController;
use App\Http\Controllers\ServiceTemplateController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Schedule;
use App\Http\Controllers\AboutController;




/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// الصفحة الرئيسية
Route::get('/', [HomeController::class, 'home'])->name('home');

// صفحات المشاريع العامة
Route::prefix('projects')->name('projects.')->group(function () {
    Route::get('/', [ProjectController::class, 'index'])->name('index');
    Route::get('/{project:slug}', [ProjectController::class, 'show'])->name('show');
});
Route::view('/about', 'about')->name('about');


Route::get('/published', [PublicationController::class, 'index'])->name('published.index');

Route::get('/council', [CouncilController::class, 'index'])->name('council.index');


Route::get('/youth-council', [YouthCouncilController::class, 'index'])->name('youth.council');
Route::get('/neighborhoods-council', [NeighborhoodsCouncilController::class, 'index'])->name('neighborhoods.council');

Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');

Route::get('/media/photos', [PhotoAlbumController::class, 'index'])->name('photos.index');
Route::get('/media/photos/{slug}', [PhotoAlbumController::class, 'show'])->name('photos.show');

Route::get('/videos', [VideosController::class, 'index'])->name('videos.index');
Route::get('/videos/{video}', [VideosController::class, 'show'])->name('videos.show');

Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/announcements/{slug}', [AnnouncementController::class, 'show'])->name('announcements.show');
Route::get('/tenders', [TenderController::class, 'index'])->name('tenders.index');
Route::get('/tenders/{slug}', [TenderController::class, 'show'])->name('tenders.show');
Route::get('/p/{slug}', [InfoPageController::class, 'show'])->name('pages.show');

Route::get('/camp', [InfoPageController::class, 'camp'])->name('pages.camp');



Route::get('/services', [ServiceTemplateController::class, 'index'])->name('services.index');
Route::get('/services/{category:slug}', [ServiceTemplateController::class, 'category'])->name('services.category');
Route::get('/services/{category:slug}/{serviceSlug}', [ServiceTemplateController::class, 'show'])->name('services.show');

Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/', [HomeController::class, 'home'])->name('home');
Schedule::command('sync:youtube-videos')->everyFiveMinutes();

Route::get('/about', AboutController::class)->name('about');
