<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\NilaiController;

/*
|--------------------------------------------------------------------------
| Guest
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.process');

    // Register
    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'store'])
        ->name('register.store');
});

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/', [HomeController::class, 'index'])
        ->name('home');

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [AuthController::class, 'profile'])
        ->name('profile');

    Route::post('/profile', [AuthController::class, 'updateProfile'])
        ->name('profile.update');

    Route::post('/profile/password', [AuthController::class, 'updatePassword'])
        ->name('profile.password');

    Route::delete('/profile/photo', [AuthController::class, 'deletePhoto'])
        ->name('profile.photo.delete');

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Mahasiswa
    |--------------------------------------------------------------------------
    */

    Route::resource('mahasiswa', MahasiswaController::class);

    /*
    |--------------------------------------------------------------------------
    | Jurusan
    |--------------------------------------------------------------------------
    */

    // Route::resource('jurusan', JurusanController::class);

    /*
    |--------------------------------------------------------------------------
    | Nilai
    |--------------------------------------------------------------------------
    */

    Route::resource('nilai', NilaiController::class);

    /*
    |--------------------------------------------------------------------------
    | AJAX Mata Kuliah Berdasarkan Jurusan
    |--------------------------------------------------------------------------
    */

    Route::get('/mata-kuliah/{jurusan}', [NilaiController::class, 'getMataKuliah'])
        ->name('nilai.get-mata-kuliah');

});
