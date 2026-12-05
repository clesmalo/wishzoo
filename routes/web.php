<?php

use App\Http\Controllers\AccessController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\WishController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/entrar', [AccessController::class, 'loginPage'])->name('login');
    Route::post('/entrar', [AccessController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/invitacion', [AccessController::class, 'invitePage']);
    Route::post('/invitacion', [AccessController::class, 'activate'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [FamilyController::class, 'index'])->name('family');
    Route::get('/familia/{member}', [FamilyController::class, 'wishes'])->name('family.wishes');
    Route::get('/mis-regalos', [FamilyController::class, 'gifts'])->name('gifts');
    Route::post('/salir', [AccessController::class, 'logout']);
    Route::post('/deseos', [WishController::class, 'store']);
    Route::patch('/deseos/{wish}', [WishController::class, 'update']);
    Route::delete('/deseos/{wish}', [WishController::class, 'destroy']);
    Route::get('/deseos/{wish}/foto', [WishController::class, 'image'])->name('wishes.image');
    Route::post('/deseos/{wish}/apartado', [ReservationController::class, 'store']);
    Route::delete('/deseos/{wish}/apartado', [ReservationController::class, 'destroy']);
});
