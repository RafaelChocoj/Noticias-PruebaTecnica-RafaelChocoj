<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\NoticiaController;
use App\Http\Controllers\NoticiaPublicController;
use App\Http\Controllers\SocialAuthController;



// Google
Route::get('auth/google',[SocialAuthController::class,'redirectToGoogle']);
Route::get('auth/google/callback',[SocialAuthController::class,'handleGoogleCallback']);

// Facebook
Route::get('auth/facebook', [SocialAuthController::class,'redirectToFacebook']);
Route::get('auth/facebook/callback',[SocialAuthController::class,'handleFacebookCallback']);

Route::get('/', function () {
    return view('auth.login');
});


#Auth::routes(['reset'=>false]);
Auth::routes(['verify' => true]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'verified'])->prefix('categorias')->group(function(){
    Route::get('/', [CategoriaController::class, 'index'])->name('categorias');
    Route::get('/create', [CategoriaController::class, 'create'])->name('categorias.create');
    Route::get('/edit/{id}', [CategoriaController::class, 'edit'])->name('categorias.edit');


    //api
    Route::post('/store', [CategoriaController::class, 'store'])->name('categorias.store');
    Route::delete('/destroy/{id}', [CategoriaController::class, 'destroy'])->name('categorias.destroy');
    Route::patch('/update/{id}', [CategoriaController::class, 'update'])->name('categorias.update');
});

Route::middleware(['auth', 'verified'])->prefix('noticias')->group(function(){
    Route::get('/', [NoticiaController::class, 'index'])->name('noticias');
    Route::get('/create', [NoticiaController::class, 'create'])->name('noticias.create');
    Route::get('/edit/{id}', [NoticiaController::class, 'edit'])->name('noticias.edit');


    //api
    Route::post('/store', [NoticiaController::class, 'store'])->name('noticias.store');
    Route::delete('/destroy/{id}', [NoticiaController::class, 'destroy'])->name('noticias.destroy');
    Route::patch('/update/{id}', [NoticiaController::class, 'update'])->name('noticias.update');
});


Route::prefix('noticias-all')->group(function(){
    Route::get('/{id?}', [NoticiaPublicController::class, 'index'])->name('noticias.all');

    Route::get('/load', [NoticiaController::class, 'load'])->name('noticias.load');
    Route::get('/show/{id}/{tipo}', [NoticiaPublicController::class, 'show'])->name('noticias.all.show');
    //Route::get('/edit/{id}', [NoticiaPublicController::class, 'edit'])->name('noticias.all.edit');
    
});


