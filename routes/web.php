<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PostCategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;

// Frontend Routes - Public homepage (accessible by everyone)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Fallback route for /home - redirect based on authentication and role
Route::get('/home', function () {
    if (!auth()->check()) {
        return redirect('/');
    }
    
    if (auth()->user()->role === 'anggota') {
        return redirect()->route('anggota.dashboard');
    }
    
    return redirect()->route('dashboard');
})->name('home.redirect');

// Page Routes
Route::get('/page/{slug}', [PageController::class, 'show'])->name('page.show');

// Blog Frontend Routes
Route::get('/blog', [HomeController::class, 'blog'])->name('blog.index');
Route::get('/blog/post/{slug}', [HomeController::class, 'show'])->name('blog.show');
Route::get('/blog/category/{slug}', [HomeController::class, 'category'])->name('blog.category');

// Admin Routes
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // Profile Management
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/password', [\App\Http\Controllers\ProfileController::class, 'editPassword'])->name('profile.password');
    Route::put('/profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // User Management
    Route::resource('users', \App\Http\Controllers\UserController::class);
    Route::post('/users/{user}/reset-password', [\App\Http\Controllers\UserController::class, 'resetPassword'])->name('users.resetPassword');

    // Banner Management
    Route::resource('banners', \App\Http\Controllers\BannerController::class);
    Route::post('/banners/update-order', [\App\Http\Controllers\BannerController::class, 'updateOrder'])->name('banners.updateOrder');
    Route::patch('/banners/{banner}/toggle-status', [\App\Http\Controllers\BannerController::class, 'toggleStatus'])->name('banners.toggleStatus');

    // Page Management
    Route::resource('pages', PageController::class);
    Route::patch('/pages/{page}/toggle-status', [PageController::class, 'toggleStatus'])->name('pages.toggleStatus');

    // Menu Management
    Route::resource('menus', MenuController::class);
    Route::post('/menus/update-order', [MenuController::class, 'updateOrder'])->name('menus.updateOrder');
    Route::patch('/menus/{menu}/toggle-status', [MenuController::class, 'toggleStatus'])->name('menus.toggleStatus');

    // Document Management
    Route::resource('documents', \App\Http\Controllers\DocumentController::class);

    // Post Category Management
    Route::resource('categories', PostCategoryController::class);

    // Post Management
    Route::resource('posts', PostController::class);
    Route::patch('/posts/{post}/toggle-featured', [PostController::class, 'toggleFeatured'])->name('posts.toggleFeatured');
    Route::patch('/posts/{post}/publish', [PostController::class, 'publish'])->name('posts.publish');
    Route::patch('/posts/{post}/archive', [PostController::class, 'archive'])->name('posts.archive');

    // Regulation Management
    Route::resource('regulations', \App\Http\Controllers\RegulationController::class);
    Route::get('/regulations/{regulation}/download', [\App\Http\Controllers\RegulationController::class, 'download'])->name('regulations.download');
    Route::patch('/regulations/{regulation}/toggle-status', [\App\Http\Controllers\RegulationController::class, 'toggleStatus'])->name('regulations.toggleStatus');

    // Profile & Structure Management
    Route::resource('profiles', \App\Http\Controllers\Admin\ProfileController::class);
    
    // Secretariat Management (Profil Sekretariat)
    Route::resource('secretariats', \App\Http\Controllers\Admin\SecretariatController::class);

    // Regulation Document Management (for Pemilu, Pilkada, etc)
    // No role middleware here - RedirectAnggotaFromAdmin middleware will handle redirect
    Route::resource('regulation-documents', \App\Http\Controllers\RegulationDocumentController::class);
    Route::get('/regulation-documents/{regulationDocument}/download', [\App\Http\Controllers\RegulationDocumentController::class, 'download'])->name('regulation-documents.download');

    // Anggota Routes - View and upload only, no edit/delete
    Route::middleware(['role:anggota'])->prefix('anggota')->name('anggota.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Anggota\DashboardController::class, 'index'])->name('dashboard');
        
        // Regulation Documents for Anggota - View list and create only
        Route::get('/regulation-documents', [\App\Http\Controllers\Anggota\RegulationDocumentController::class, 'index'])->name('regulation-documents.index');
        Route::get('/regulation-documents/create', [\App\Http\Controllers\Anggota\RegulationDocumentController::class, 'create'])->name('regulation-documents.create');
        Route::post('/regulation-documents', [\App\Http\Controllers\Anggota\RegulationDocumentController::class, 'store'])->name('regulation-documents.store');
        
        // Documents for Anggota (SK, etc) - Same as regulation-documents
        Route::get('/documents', [\App\Http\Controllers\Anggota\RegulationDocumentController::class, 'index'])->name('documents.index');
        Route::get('/documents/create', [\App\Http\Controllers\Anggota\RegulationDocumentController::class, 'create'])->name('documents.create');
        Route::post('/documents', [\App\Http\Controllers\Anggota\RegulationDocumentController::class, 'store'])->name('documents.store');
    });
});
