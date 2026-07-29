<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AdminController;

// Public Front-end Routes
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/services', [PublicController::class, 'services'])->name('services');
Route::get('/portfolio', [PublicController::class, 'portfolio'])->name('portfolio');
Route::get('/portfolio/{slug}', [PublicController::class, 'projectShow'])->name('portfolio.show');
Route::get('/blog', [PublicController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [PublicController::class, 'blogShow'])->name('blog.show');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'contactSubmit'])->name('contact.submit');
Route::get('/cv', function () {
    return view('cv');
})->name('cv');


// Admin Authentication Routes
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AdminController::class, 'authenticate'])->name('login.post');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('logout');

// Admin Protected Dashboard & CMS Routes
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Projects CMS
    Route::get('/projects', [AdminController::class, 'projects'])->name('admin.projects');
    Route::post('/projects', [AdminController::class, 'storeProject'])->name('admin.projects.store');
    Route::post('/projects/{project}', [AdminController::class, 'updateProject'])->name('admin.projects.update'); // POST for multipart file upload compatibility
    Route::delete('/projects/{project}', [AdminController::class, 'deleteProject'])->name('admin.projects.delete');
    
    // Blogs CMS
    Route::get('/blogs', [AdminController::class, 'blogs'])->name('admin.blogs');
    Route::post('/blogs', [AdminController::class, 'storeBlog'])->name('admin.blogs.store');
    Route::post('/blogs/{blog}', [AdminController::class, 'updateBlog'])->name('admin.blogs.update'); // POST for multipart file upload compatibility
    Route::delete('/blogs/{blog}', [AdminController::class, 'deleteBlog'])->name('admin.blogs.delete');
    
    // Experience/Timeline CMS
    Route::get('/experiences', [AdminController::class, 'experiences'])->name('admin.experiences');
    Route::post('/experiences', [AdminController::class, 'storeExperience'])->name('admin.experiences.store');
    Route::put('/experiences/{experience}', [AdminController::class, 'updateExperience'])->name('admin.experiences.update');
    Route::delete('/experiences/{experience}', [AdminController::class, 'deleteExperience'])->name('admin.experiences.delete');
    
    // Contact Inbox CMS
    Route::get('/messages', [AdminController::class, 'messages'])->name('admin.messages');
    Route::post('/messages/{message}/read', [AdminController::class, 'readMessage'])->name('admin.messages.read');
    Route::delete('/messages/{message}', [AdminController::class, 'deleteMessage'])->name('admin.messages.delete');
});
