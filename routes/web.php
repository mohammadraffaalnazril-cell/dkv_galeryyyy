<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WorkController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;

Route::get('/', [DashboardController::class, 'index'])->name('home');
Route::view('/syarat-ketentuan', 'pages.terms')->name('terms');
Route::view('/kontak', 'pages.contact')->name('contact');

Route::get('/works', [WorkController::class, 'index'])->name('works.index');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/user/{username}', [ProfileController::class, 'showPublicProfile'])->name('profile.public');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'userDashboard'])->name('dashboard');

    // Works Management (registered before /works/{id} to avoid route collision)
    Route::get('/works/create', [WorkController::class, 'create'])->name('works.create');
    Route::post('/works', [WorkController::class, 'store'])->name('works.store');
    Route::get('/works/my', [WorkController::class, 'myWorks'])->name('works.my');
    Route::get('/works/{id}/edit', [WorkController::class, 'edit'])->name('works.edit')->whereNumber('id');
    Route::put('/works/{id}', [WorkController::class, 'update'])->name('works.update')->whereNumber('id');
    Route::delete('/works/{id}', [WorkController::class, 'destroy'])->name('works.destroy')->whereNumber('id');
    Route::get('/works/{id}/download', [WorkController::class, 'download'])->name('works.download')->whereNumber('id');
    Route::post('/works/{id}/like', [LikeController::class, 'toggle'])->name('works.like')->whereNumber('id');
    Route::post('/works/{id}/bookmark', [BookmarkController::class, 'toggle'])->name('works.bookmark')->whereNumber('id');
    Route::get('/bookmarks', [BookmarkController::class, 'index'])->name('bookmarks.index');
    Route::post('/works/{id}/comments', [CommentController::class, 'store'])->name('comments.store')->whereNumber('id');
    Route::delete('/comments/{id}', [CommentController::class, 'destroy'])->name('comments.destroy')->whereNumber('id');

    // Profile & Settings
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password');
    Route::delete('/settings/account', [SettingsController::class, 'destroyAccount'])->name('settings.destroy');
});

// Public Work Detail (registered after /works/create and /works/my)
Route::get('/works/{id}', [WorkController::class, 'show'])->name('works.show')->whereNumber('id');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Works Management
    Route::get('/works', [AdminController::class, 'works'])->name('works.index');
    Route::patch('/works/{id}/featured', [AdminController::class, 'toggleFeatured'])->name('works.toggle-featured')->whereNumber('id');
    Route::patch('/works/{id}/status', [AdminController::class, 'toggleStatus'])->name('works.toggle-status')->whereNumber('id');

    // Categories Management
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories.index');
    Route::get('/categories/{id}', [AdminController::class, 'showCategory'])->name('categories.show')->whereNumber('id');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{id}', [AdminController::class, 'updateCategory'])->name('categories.update')->whereNumber('id');
    Route::delete('/categories/{id}', [AdminController::class, 'destroyCategory'])->name('categories.destroy')->whereNumber('id');

    // Users Management
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::get('/users/export', [AdminController::class, 'exportUsers'])->name('users.export');
    Route::patch('/users/{id}/role', [AdminController::class, 'updateUserRole'])->name('users.update-role')->whereNumber('id');
    Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('users.destroy')->whereNumber('id');
});

// Fallback route to serve uploaded public storage files when a static symlink is unavailable (e.g. serverless).
Route::get('/storage/{path}', function (string $path) {
    /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
    $disk = Storage::disk('public');

    if (! $disk->exists($path)) {
        abort(404);
    }

    return $disk->response($path, null, [
        'Cache-Control' => 'public, max-age=604800',
    ]);
})->where('path', '.*');
