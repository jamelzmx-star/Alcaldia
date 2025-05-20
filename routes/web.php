<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Catalogo;
use Illuminate\Support\Facades\Route;


// se pueden ver o navegar en ellas           nombre funcion
Route::middleware("guest")->group(function(){
    // Rutas para usuarios no autenticados

    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::get('/registro', [AuthController::class, 'registro'])->name('registro');
    Route::post('/registrar', [AuthController::class, 'registrar'])->name('registrar');
    Route::post('/logear',[AuthController::class, 'logear'])->name('logear');
});



//parte restringida 
Route::middleware("auth")->group(function(){
    // Rutas para usuarios autenticados
Route::get('/home', [AuthController::class, 'home'])->name('home');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

 Route::prefix('catalogo')->middleware('auth')->group(function(){
    Route::get('/', [Catalogo::class, 'catalogo'])->name('catalogo');
    Route::get('/agregar', [Catalogo::class, 'agregar'])->name('catalogo.agregar');
    Route::post('/store', [Catalogo::class, 'store'])->name('catalogo.store');
    Route::get('/editar/{id}', [Catalogo::class, 'editar'])->name('catalogo.editar');
    Route::put('/update/{id}', [Catalogo::class, 'update'])->name('catalogo.update');
    Route::get('/eliminar/{id}', [Catalogo::class, 'eliminar'])->name('catalogo.eliminar');
    Route::delete('/destroy/{id}', [Catalogo::class, 'destroy'])->name('catalogo.destroy');
 });



});

