<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\SocialController;
use App\Http\Controllers\Dashboard\DashboardRedirectController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Dashboard\SuperAdmin\DashboardController as SuperAdminDashboard;
use App\Http\Controllers\Dashboard\Teacher\DashboardController as TeacherDashboard;
use App\Http\Controllers\Dashboard\TeacherAssistant\DashboardController as TeacherAs;
use App\Http\Controllers\Dashboard\Student\DashboardController as StudentDashboard;
use App\Http\Controllers\Dashboard\TeacherAssistant\DashboardController;
use App\Http\Controllers\Management\UsersController;

Route::get('/', function () {
    return view('index');
});

// Auth (Jetstream) Manual Default Dashboard
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->get('/dashboard', DashboardRedirectController::class)->name('dashboard');

// Role-based Dashboards
Route::middleware(['auth:sanctum', 'verified', 'role:Super-Admin'])
->prefix('super-admin')
->name('super.')
->group(function () {
    Route::get('/dashboard', [SuperAdminDashboard::class, 'index'])->name('dashboard');
});

Route::middleware(['auth:sanctum', 'verified', 'role:Teacher'])
->prefix('teacher')
->name('teacher.')
->group(function () {
    Route::get('/dashboard', [TeacherDashboard::class, 'index'])->name('dashboard');
});

Route::middleware(['auth:sanctum', 'verified', 'role:Teacher-Assistant'])
->prefix('ta')
->name('ta.')
->group(function () {
    Route::get('/dashboard', [TeacherAs::class, 'index'])->name('dashboard');
});

Route::middleware(['auth:sanctum', 'verified', 'role:Student'])
->prefix('student')
->name('student.')
->group(function () {
    Route::get('/dashboard', [StudentDashboard::class, 'index'])->name('dashboard');
});

// Auth Automation Socialite Routes
Route::middleware('guest')->group(function () {
    Route::get('/auth/{provider}', [SocialController::class, 'redirectToProvider'])
    ->where('provider', 'google|facebook')
    ->name('social.redirect');

    Route::get('/auth/{provider}/callback', [SocialController::class, 'handleProviderCallback'])
    ->where('provider', 'google|facebook')
    ->name('social.callback');
});

// Student Logout Route
Route::post('/student/logout', [StudentDashboard::class, 'logout'])->name('student.logout');

// Super Admin Management Routes
Route::middleware(['auth:sanctum', 'verified', 'role:Super-Admin'])
->prefix('dashboard/super-admin')
->as('super-admin.')
->group(function () {
    // CRUD Users Management
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [UsersController::class, 'index'])->name('users');
    Route::post('users/data', [UsersController::class, 'getData'])->name('users.data');
    Route::get('users/add-users', [UsersController::class, 'addUser'])->name('users.add');
    Route::post('users/store', [UsersController::class, 'store'])->name('users.store');
    Route::delete('users/delete/{id}', [UsersController::class, 'delete'])->name('users.delete');
    Route::get('users/edit/{id}', [UsersController::class, 'edit'])->name('users.edit');
    Route::post('users/update/{id}', [UsersController::class, 'update'])->name('users.update');

    // Stats API endpoint
    Route::get('/stats', [SuperAdminDashboard::class, 'getStats'])->name('stats');
});

// Route untuk Role Management
// Route::prefix('user-roles')->group(function () {
//     Route::get('/', [UserRoleController::class, 'index'])->name('user-roles.index');
//     Route::post('/assign-role', [UserRoleController::class, 'assignRole'])->name('user-roles.assign');
//     Route::post('/remove-role', [UserRoleController::class, 'removeRole'])->name('user-roles.remove');
//     Route::post('/update-permissions', [UserRoleController::class, 'updatePermissions'])->name('user-roles.permissions');
// });
