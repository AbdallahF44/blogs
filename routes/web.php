<?php

use App\Livewire\Posts;
use App\Livewire\RolesPermissions;
use App\Livewire\Tests;
use App\Livewire\Users;
use Livewire\Volt\Volt;
use App\Models\Category;
use App\Livewire\Comments;
use App\Livewire\PostsList;
use App\Livewire\Categories;
use App\Livewire\Auth\LoginForm;
use App\Livewire\RolePermission;
use App\Livewire\Auth\RegisterForm;
use App\Livewire\PostPreview;
use App\Livewire\RestorePosts;
use App\Livewire\UserProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Volt::route('/', 'posts-list');

Route::get('login', LoginForm::class)->name('login');
Route::get('register', RegisterForm::class)->name('register');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');
    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/login');
    })->name('logout');
    Route::prefix('dashboard')->group(function () {
        Route::get('users', Users::class)->name('users');
        Route::get('categories', Categories::class)->name('categories');
        Route::get('posts', Posts::class)->name('posts');
        Route::get('comments', Comments::class)->name('comments');
        Route::get('roles', RolesPermissions::class)->middleware('permission:modify roles and permissions')->name('roles');
        Route::get('restore-posts', RestorePosts::class)->middleware('permission:restore posts')->name('restore-posts');
    });
});
Route::get('posts', PostsList::class)->name(name: 'postsList');
Route::get('user/{user:name}', UserProfile::class)->name('profile');
Route::get('post/{slug}', PostPreview::class)->name('post-preview');
