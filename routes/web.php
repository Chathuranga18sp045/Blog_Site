<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserAuthController;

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

Route::get('/', function () {
    return view('welcome');
});

// Redirect after login
Route::get('/redirect-after-login', [UserAuthController::class, 'redirectAfterLogin'])->middleware('auth')->name('redirect.after.login');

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

// Keep the default Jetstream routes
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/default-dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
