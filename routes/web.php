<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\IssueTagController;
use App\Http\Controllers\IssueUserController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('projects.index')
        : view('welcome');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', fn () => redirect()->route('projects.index'))
        ->name('dashboard');

    Route::get('/onboarding', [OnboardingController::class, 'show'])->name('onboarding');
    Route::post('/onboarding', [OnboardingController::class, 'store'])->name('onboarding.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile/avatar', [ProfileController::class, 'removeAvatar'])->name('profile.avatar.remove');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Projects
    Route::resource('projects', ProjectController::class);

    Route::resource('projects.issues', IssueController::class)->except(['index']);

    // AJAX routes — scoped under a project/issue pair
    Route::prefix('projects/{project}/issues/{issue}')
        ->name('projects.issues.')
        ->group(function () {
            Route::put('tags', [IssueTagController::class, 'update'])
                ->name('tags.update');

            Route::put('assignees', [IssueUserController::class, 'update'])
                ->name('assignees.update');

            Route::get('comments', [CommentController::class, 'index'])
                ->name('comments.index');

            Route::post('comments', [CommentController::class, 'store'])
                ->name('comments.store');
        });

    // Tags
    Route::get('tags', [TagController::class, 'index'])->name('tags.index');
    Route::post('tags', [TagController::class, 'store'])->name('tags.store');

    // Team / members
    Route::get('team', [UserController::class, 'index'])->name('users.index');
    Route::get('team/{user}', [UserController::class, 'show'])->name('users.show');
});

require __DIR__.'/auth.php';
