<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController; // <-- Añadido para el controlador de Admin

/*
|--------------------------------------------------------------------------
| Rutas de las Páginas Estáticas
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('index'); // resources/views/index.blade.php
})->name('home');

Route::get('/anime-details', [PageController::class, 'animeDetails'])->name('anime.details');
Route::get('/anime-watching', [PageController::class, 'animeWatching'])->name('anime.watching');
Route::get('/categories', [PageController::class, 'categories'])->name('categories');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog-details', [PageController::class, 'blogDetails'])->name('blog.details');

/*
|--------------------------------------------------------------------------
| Rutas de Autenticación y Dashboard
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Este archivo contiene las rutas de login, registro, etc.
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Rutas de Administrador
|--------------------------------------------------------------------------
|
| Este grupo de rutas está protegido por dos middlewares:
| 'auth': Asegura que el usuario haya iniciado sesión.
| 'admin': Asegura que el usuario tenga el rol de administrador.
|
*/
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    // Aquí puedes agregar más rutas de admin en el futuro
});