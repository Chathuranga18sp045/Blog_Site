<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\Web\BlogController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Web\PostController as WebPostController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// OAuth Routes
Route::prefix('auth')->name('auth.')->group(function () {
    // OAuth redirect routes
    Route::get('{provider}/redirect', [UserAuthController::class, 'redirectToProvider'])
        ->whereIn('provider', ['google', 'github'])
        ->name('redirect');
    
    // OAuth callback routes  
    Route::get('{provider}/callback', [UserAuthController::class, 'handleProviderCallback'])
        ->whereIn('provider', ['google', 'github'])
        ->name('callback');
        
    // OAuth management routes (for authenticated users)
    Route::middleware(['auth'])->group(function () {
        Route::delete('unlink', [UserAuthController::class, 'unlinkOAuthAccount'])->name('unlink');
        Route::get('info', [UserAuthController::class, 'getOAuthUserInfo'])->name('info');
    });
});

// Redirect after login
Route::get('/redirect-after-login', [UserAuthController::class, 'redirectAfterLogin'])
    ->middleware('auth')
    ->name('redirect.after.login');

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [UserAuthController::class, 'adminDashboard'])->name('dashboard');
});

// Editor routes  
Route::middleware(['auth', 'role_or_permission:editor|admin'])->prefix('editor')->name('editor.')->group(function () {
    Route::get('/dashboard', [UserAuthController::class, 'editorDashboard'])->name('dashboard');
});

// User routes (authenticated users)
Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/dashboard', [UserAuthController::class, 'userDashboard'])->name('user.dashboard');
});

// Home & Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'contactSubmit'])->name('contact.submit');

// Post management routes
Route::middleware(['auth', 'role_or_permission:editor|admin'])->prefix('posts')->name('posts.')->group(function () {
    // Create new post
    Route::get('/create', [WebPostController::class, 'create'])->name('create');
    Route::post('/', [WebPostController::class, 'store'])->name('store');
    
    // My posts management
    Route::get('/my-posts', [WebPostController::class, 'myPosts'])->name('my-posts');
    
    // Edit and update posts
    Route::get('/{post}/edit', [WebPostController::class, 'edit'])->name('edit');
    Route::put('/{post}', [WebPostController::class, 'update'])->name('update');
    Route::delete('/{post}', [WebPostController::class, 'destroy'])->name('destroy');
    
    // Image upload for TinyMCE editor
    Route::post('/upload-image', [WebPostController::class, 'uploadImage'])->name('upload-image');
    
    // Bookmark functionality
    // Route::post('/{post}/bookmark', [WebPostController::class, 'toggleBookmark'])->name('bookmark');
});

// Public post routes (no auth required for viewing)
Route::prefix('blog')->name('blog.')->group(function () {
    // View individual posts
    Route::get('/{post:slug}', [WebPostController::class, 'show'])->name('show');
});

// User saved posts routes
Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {
    Route::get('/saved-posts', [WebPostController::class, 'savedPosts'])->name('saved-posts');
    Route::delete('/saved-posts/{post}', [WebPostController::class, 'removeBookmark'])->name('remove-bookmark');
});

// Additional utility routes that you might need
Route::middleware(['auth'])->group(function () {
    // Quick actions for posts
    Route::post('/posts/{post}/bookmark', [WebPostController::class, 'toggleBookmark'])->name('posts.toggle-bookmark');
});

// Blog Homepage
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');

// Blog Search
Route::get('/blog/search', [BlogController::class, 'search'])->name('blog.search');

// Blog Categories
Route::get('/blog/category/{category:slug}', [BlogController::class, 'category'])->name('blog.category');

// Blog Tags
Route::get('/blog/tag/{tag:slug}', [BlogController::class, 'tag'])->name('blog.tag');

// Blog Authors
Route::get('/blog/author/{author}', [BlogController::class, 'author'])->name('blog.author');

// Individual Blog Post
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');

// Authenticated User Actions
Route::middleware(['auth', 'verified'])->group(function () {
    // Comment on posts
    Route::post('/blog/{post:slug}/comment', [BlogController::class, 'storeComment'])->name('blog.comment.store');
    
    // BookMark/Unbookmark posts
    Route::post('/posts/{post}/bookmark', [WebPostController::class, 'toggleBookmark'])->name('posts.toggle-bookmark');

    // Like/Unlike posts
    Route::post('/blog/{post:slug}/like', [BlogController::class, 'toggleLike'])->name('blog.like');

    
    // Bookmark/Unbookmark posts
    // Route::post('/blog/{post:slug}/bookmark', [BlogController::class, 'toggleBookmark'])->name('blog.bookmark');
    
    // User's bookmarked posts
    // Route::get('/my/bookmarks', [BlogController::class, 'bookmarks'])->name('blog.bookmarks');
    
    // User dashboard/profile (if needed)
    Route::get('/my/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

// API Routes for AJAX calls
Route::prefix('api')->group(function () {
    Route::get('/blog/stats', [BlogController::class, 'getStats'])->name('api.blog.stats');
});


//------------------------------------------ Admin Routes-------------------------------------------------//
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::controller(UserController::class)->group(function () {
        Route::get('/all/users', 'allUsers')->name('all.users');
        Route::post('/users/store', 'storeUser')->name('users.store');
        Route::put('/users/{id}/update', 'updateUser')->name('users.update');
        Route::get('/delete/user/{id}', 'deleteUser')->name('user.delete');
    });
    
    Route::controller(RoleController::class)->group(function () {
        Route::get('/all/roles', 'allRole')->name('all.role');
        Route::post('/store/role', 'storeRole')->name('store.role');
        Route::put('/update/role/{rid}', 'updateRole')->name('update.role');
        Route::get('/delete/role/{id}', 'deleteRole')->name('delete.role');
        Route::get('/role/{id}/set-permission/', 'setPermission')->name('setPermission');
    });
});

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth', 'verified']], function () {    

    // Admin Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Posts Management (Admin & Editor)
    Route::middleware(['role:admin|editor'])->group(function () {
        Route::resource('posts', PostController::class);
        Route::post('posts/{post}/toggle-status', [PostController::class, 'toggleStatus'])->name('posts.toggle-status');
        Route::post('posts/{post}/duplicate', [PostController::class, 'duplicate'])->name('posts.duplicate');
        Route::get('posts/{post}/preview', [PostController::class, 'preview'])->name('posts.preview');
        Route::post('posts/bulk-action', [PostController::class, 'bulkAction'])->name('posts.bulk-action');
        
        // Categories Management
        Route::resource('categories', CategoryController::class);
        Route::post('categories/{category}/toggle-status', [CategoryController::class, 'toggleStatus'])->name('categories.toggle-status');
        Route::post('categories/bulk-action', [CategoryController::class, 'bulkAction'])->name('categories.bulk-action');
        
        // Tags Management
        Route::resource('tags', TagController::class);
        Route::post('tags/{tag}/toggle-status', [TagController::class, 'toggleStatus'])->name('tags.toggle-status');
        Route::post('tags/bulk-action', [TagController::class, 'bulkAction'])->name('tags.bulk-action');
    });
    
    // Comments Management (Admin only)
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('comments', CommentController::class)->only(['index', 'show', 'edit', 'update', 'destroy']);
        Route::get('comments/{comment}/approve', [CommentController::class, 'approveFromEmail'])->name('comments.approve');
        Route::get('comments/{comment}/reject', [CommentController::class, 'rejectFromEmail'])->name('comments.reject');
        Route::post('comments/{comment}/approve', [CommentController::class, 'approve'])->name('comments.approve');
        Route::post('comments/{comment}/reject', [CommentController::class, 'reject'])->name('comments.reject');
        Route::post('comments/bulk-action', [CommentController::class, 'bulkAction'])->name('comments.bulk-action');
    });
    
    // Analytics (Admin only)
    Route::middleware(['role:admin'])->group(function () {
        Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
        Route::get('analytics/posts', [AnalyticsController::class, 'posts'])->name('analytics.posts');
        Route::get('analytics/users', [AnalyticsController::class, 'users'])->name('analytics.users');
        Route::get('analytics/export', [AnalyticsController::class, 'export'])->name('analytics.export');
    });
    
    // Settings (Admin only)
    Route::middleware(['role:admin'])->group(function () {
        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingsController::class, 'update'])->name('settings.update');
    });
    
    // Profile Management (All authenticated users)
    Route::get('profile', function () {
        return redirect()->route('profile.show');
    })->name('profile.show');
    
    // API Routes for AJAX calls
    Route::group(['prefix' => 'api'], function () {
        Route::get('posts/search', [PostController::class, 'search'])->name('api.posts.search');
        Route::get('categories/search', [CategoryController::class, 'search'])->name('api.categories.search');
        Route::get('tags/search', [TagController::class, 'search'])->name('api.tags.search');
        Route::get('users/search', [CommentController::class, 'searchUsers'])->name('api.users.search');
    });
    
    // File Upload Routes
    Route::post('upload/image', [PostController::class, 'uploadImage'])->name('upload.image');
    Route::delete('upload/image', [PostController::class, 'deleteImage'])->name('delete.image');
});

// text editor image upload route
Route::post('/admin/posts/upload-image', [PostController::class, 'uploadImage'])->name('admin.posts.upload-image');