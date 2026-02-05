<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

use App\Http\Controllers\Admin\AdminController;

Route::prefix('admin')->middleware('auth')->group(function () {
    // Truy cập /admin sẽ redirect sang /admin/dashboard
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Route profile và route updateProfile
    Route::get('/profile', [AuthController::class, 'profile'])->name('admin.profile');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('admin.profile.update'); 
    
    // Route change-password
    Route::get('/change-password', [AuthController::class, 'changePassword'])->name('admin.password.change');
    Route::post('/change-password', [AuthController::class, 'updatePassword'])->name('admin.password.update'); // Đảm bảo đã khai báo route name ở đây
});


use App\Http\Controllers\Admin\UserController;

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::resource('users', UserController::class);
});
use App\Http\Controllers\Admin\UploadController;
Route::post('/admin/upload-image', [UploadController::class, 'uploadImage'])->name('admin.upload-image');

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::resource('categories', AdminCategoryController::class);
});

use App\Http\Controllers\Admin\PostController as AdminPostController;
Route::prefix('admin')->middleware('auth')->group(function () {
	Route::get('/posts/check-slug', [AdminPostController::class, 'checkSlug'])->name('admin.posts.checkSlug');
    Route::resource('posts', AdminPostController::class);
});

use App\Http\Controllers\Admin\FaqController;

Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    Route::resource('faqs', FaqController::class);
});

use App\Http\Controllers\Admin\PageController  as AdminPageController;
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::resource('pages', AdminPageController::class);
    Route::get('/admin/pages/{page}/edit', [PageSectionController::class, 'editPage'])->name('admin.pages.edit');
    Route::post('/admin/pages/{page}/edit', [PageSectionController::class, 'updatePage'])->name('admin.pages.update');
});

    use App\Http\Controllers\Admin\MenuController  as MenuController;
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::resource('menus', MenuController::class);
});
 
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('media', [App\Http\Controllers\Admin\MediaController::class, 'index'])->name('media.index');
    Route::get('media/create', [App\Http\Controllers\Admin\MediaController::class, 'create'])->name('media.create');
    Route::post('media', [App\Http\Controllers\Admin\MediaController::class, 'store'])->name('media.store');
    Route::get('media/{media}/edit', [App\Http\Controllers\Admin\MediaController::class, 'edit'])->name('media.edit');
    Route::put('media/{media}', [App\Http\Controllers\Admin\MediaController::class, 'update'])->name('media.update');
    Route::delete('media/{media}', [App\Http\Controllers\Admin\MediaController::class, 'destroy'])->name('media.destroy');
    Route::get('media/edit-by-type/{id}', [\App\Http\Controllers\Admin\MediaController::class, 'editByType'])->name('media.editByType');
    Route::post('media/bulk-update', [\App\Http\Controllers\Admin\MediaController::class, 'bulkUpdate'])->name('media.bulk.update');
});
    

use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\Admin\MusicCategoryController;
use App\Http\Controllers\SettingController;

Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {
    
    // Contacts
    Route::resource('contacts', AdminContactController::class);
    Route::get('contacts/{id}', [AdminContactController::class, 'show'])->name('contacts.show');
    
    // Comments
    Route::resource('comments', AdminCommentController::class);
    Route::get('comments/{id}', [AdminCommentController::class, 'show'])->name('contacts.show');
    
    // License requests (chỉ index + show)
    Route::resource('license_requests',App\Http\Controllers\Admin\LicenseRequestController::class)->only(['index', 'show']);
    
    // Music categories
    Route::resource('music_categories', MusicCategoryController::class);
    
    Route::get('authors/sort', [\App\Http\Controllers\Admin\AuthorController::class, 'sortPage'])->name('authors.sort.page');
    Route::post('authors/sort', [\App\Http\Controllers\Admin\AuthorController::class, 'sortSave'])->name('authors.sort.save');
    Route::resource('authors', \App\Http\Controllers\Admin\AuthorController::class);
    
    // Settings
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings/update', [SettingController::class, 'update'])->name('settings.update');
    
    Route::get('/sync-genres', [\App\Http\Controllers\Admin\AuthorController::class, 'syncGenres']);
});


/**************** Front end ************/
use App\Http\Controllers\HomeController;
Route::get('/', [HomeController::class, 'index'])->name('home');

use App\Http\Controllers\SeoScoreController;
Route::post('/seo-score', [SeoScoreController::class, 'calculate'])->name('seo.score');

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ContactController;

Route::get('/artist', [PageController::class, 'artist'])->name('artist');
Route::get('/test1', [PostController::class, 'test'])->name('test');
Route::get('/lien-he', [ContactController::class, 'create'])->name('contact.create');
Route::post('/lien-he', [ContactController::class, 'store'])->name('contact.store');
Route::post('/dang-ky-nhan-tin', [ContactController::class, 'subscription'])->name('contact.subscription');
Route::get('/tu-van-phap-ly', [PageController::class, 'legaladvice'])->name('legaladvice');
Route::get('/danh-sach-bai-hat', [PageController::class, 'media'])->name('media');
Route::get('/data-media', [PageController::class, 'media'])->name('media');
Route::get('/media/search', [PageController::class, 'search'])->name('media.search');
Route::get('/search', [PageController::class, 'pagesearch'])->name('search');
Route::post('/comment/{post}/', [PostController::class, 'storeCommentAndRating'])->name('posts.storeCommentAndRating');
Route::get('/cap-phep-online', [PageController::class, 'online'])->name('online');
Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'index']);
Route::post('/userlogin', [PageController::class, 'userlogin'])->name('userlogin');
Route::get('/media/suggest-title', [PageController::class, 'suggestTitle'])->name('media.suggestTitle');
Route::get('/media/suggest-combined', [PageController::class, 'suggestCombined'])->name('media.suggestCombined');
Route::get('/media/suggest-writer', [PageController::class, 'suggestWriter'])->name('media.suggestWriter');
Route::get('/bai-viet', [PageController::class, 'blog'])->name('blog');
Route::get('/danh-cho-nguoi-dung', [PageController::class, 'user'])->name('page.user');

Route::get('/tac-gia/filter', [\App\Http\Controllers\AuthorController::class, 'ajaxFilter'])->name('authors.ajax');
Route::get('/tac-gia', [\App\Http\Controllers\AuthorController::class, 'index'])->name('authors.index');
Route::get('/tac-gia/{slug}', [\App\Http\Controllers\AuthorController::class, 'show'])->name('authors.show');

Route::post('/update-dsbaihat', [App\Http\Controllers\PageController::class, 'update_dsbaihat'])->name('update.dsbaihat');


// routes/web.php hoặc routes/api.php
use App\Http\Controllers\CrawlController;

Route::prefix('crawl')->group(function () {
    // Crawl và xem kết quả (không lưu DB)
    Route::get('/songs', [CrawlController::class, 'crawlSongs']);
    Route::get('/allalbum', [CrawlController::class, 'crawlAllAlbum']);
    Route::get('/album', [CrawlController::class, 'crawlAlbum']);
    Route::get('/album_array', [CrawlController::class, 'crawlAlbumArray']);
    Route::get('/nghesi', [CrawlController::class, 'crawlArtist']);
    Route::get('/song-detail', [CrawlController::class, 'crawlSongDetail']);
    Route::get('/search', [CrawlController::class, 'searchSongs']);
    Route::get('/chart', [CrawlController::class, 'crawlChart']);
    
    // Crawl và LƯU VÀO DATABASE
    Route::post('/save', [CrawlController::class, 'crawlAndSave']);
    
    // Crawl link MP3
    Route::post('/mp3-link', [CrawlController::class, 'crawlMp3Link']);
    Route::post('/bulk-mp3', [CrawlController::class, 'bulkCrawlMp3']);
    
    // Xem danh sách đã lưu
    Route::get('/list', [CrawlController::class, 'listSongs']);
    
    // Debug
    Route::get('/debug', [CrawlController::class, 'debugHtml']);
});

use App\Http\Controllers\LicenseRequestController;

Route::get('/dang-ky-cap-phep-online', [LicenseRequestController::class, 'create'])->name('license.request.form');
Route::post('/license-request', [LicenseRequestController::class, 'store'])->name('license.request.submit');

Route::get('lang/{locale}', function ($locale) {
    if (!in_array($locale, ['en', 'vi'])) {
        abort(400);
    }
    session(['locale' => $locale]);
    
    
    return redirect()->back();
})->name('lang.switch');

Route::get('/clear-cache', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    return 'Đã xóa cache thành công!';
});

Route::redirect(
    'xin-phep-ban-quyen-bai-hat-say-mot-doi-vi-em',
    '/',
    301
);

Route::get('{slug}', function ($slug) {
    // Kiểm tra danh mục
    if ($category = \App\Models\Category::where('slug', $slug)->first()) {
        return (new CategoryController)->show($category);
    }
    
    // Kiểm tra trang tĩnh
    if ($page = \App\Models\Page::where('slug', $slug)->first()) {
        return (new PageController)->show($page);
    }
    
    // Kiểm tra bài viết
    if ($post = \App\Models\Post::where('slug', $slug)->first()) {
        return (new PostController)->show($post);
    }
    
    // Nếu không tìm thấy, trả về 404
    return redirect()->route('home');
})->name('slug.show');


