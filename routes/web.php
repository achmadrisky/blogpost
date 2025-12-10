<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\SuperAdminPostController;
use App\Http\Controllers\AdminPostController;
use App\Http\Controllers\UserPostController;
use App\Http\Controllers\SuperAdminUserController;



Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'super admin') {
        return redirect()->route('super.dashboard');
    }

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// Super Admin
Route::middleware(['auth', 'verified', 'role:super admin'])->group(function () {
      Route::get('/super-admin', [SuperAdminController::class, 'index'])
        ->name('super.dashboard');

    // Validasi Post
    Route::get('/super-admin/posts', [SuperAdminPostController::class, 'index'])->name('super.posts');
    Route::post('/super-admin/posts/{id}/approve', [SuperAdminPostController::class, 'approve'])->name('super.posts.approve');
    Route::post('/super-admin/posts/{id}/reject', [SuperAdminPostController::class, 'reject'])->name('super.posts.reject');

    // User Management
    Route::get('/super-admin/users', [UserManagementController::class, 'index'])->name('super.users');
    Route::post('/super-admin/users/{id}/update-role', [UserManagementController::class, 'updateRole'])->name('super.users.updateRole');
    Route::delete('/super-admin/users/{id}', [UserManagementController::class, 'destroy'])->name('super.users.delete');

        // LIST USER BANNED
    // Halaman daftar user yang dibanned
    Route::get('/super-admin/users/banned', [SuperAdminController::class, 'bannedUsers'])
        ->name('superadmin.users.banned');

    // Menghapus banned
    Route::delete('/super-admin/users/banned/{id}', [SuperAdminController::class, 'unbanUser'])
        ->name('superadmin.users.unban');
});



// Admin
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/posts', [AdminPostController::class, 'index'])->name('admin.posts');
    Route::post('/admin/posts/{id}/approve', [AdminPostController::class, 'approve'])->name('admin.posts.approve');
    Route::post('/admin/posts/{id}/reject', [AdminPostController::class, 'reject'])->name('admin.posts.reject');
});



// User
Route::middleware(['auth', 'verified', 'role:user'])->group(function () {
    Route::get('/user', [UserController::class, 'index'])->name('user.dashboard');

    Route::get('/user/posts', [UserPostController::class, 'index'])->name('user.posts');
    Route::get('/user/posts/create', [UserPostController::class, 'create'])->name('user.posts.create');
    Route::post('/user/posts', [UserPostController::class, 'store'])->name('user.posts.store');
});




Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
