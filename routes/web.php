<?php


use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/about', function () {
    return view('about');
});

Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('profil');

Route::get('/admin', [App\Http\Controllers\ProfileController::class, 'admin'])->name('admin');

Route::post('/admin/profile/update', [App\Http\Controllers\ProfileController::class, 'updateProfile'])->name('admin.profile.update');

Route::delete('/admin/message/{message}', [App\Http\Controllers\ProfileController::class, 'deleteMessage'])->name('admin.message.delete');

Route::post('/profile/message', [App\Http\Controllers\ProfileController::class, 'storeMessage'])->name('store.message');
