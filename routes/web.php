<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InviteController;
use App\Http\Controllers\ShortUrlController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::middleware(['auth'])->group(function () {
    Route::get('/users/invite', [InviteController::class, 'create'])
        ->name('users.invite');



    Route::post('/users/invite', [InviteController::class, 'store'])
        ->name('users.invite.store');

    Route::get('/invitation/accept/{token}', [InviteController::class, 'accept'])
        ->name('invitation.accept');

});


Route::middleware('auth')->group(function () {
    Route::get('/shortener', [ShortUrlController::class, 'index'])->name('shortener.index');
    Route::post('/shortener', [ShortUrlController::class, 'store'])->name('shortener.store');
});


Route::get('/s/{code}', [ShortUrlController::class, 'redirect'])->name('shortener.redirect');


require __DIR__.'/auth.php';
