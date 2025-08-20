<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\TagController;
use Illuminate\Support\Facades\Route;

Route::get("/", [AdminController::class, "login"])->name("admin.login");
Route::post("/auth", [AdminController::class, "auth"])->name("admin.auth");
Route::prefix('admin')->middleware('admin')->group(function(){
    Route::get('dashboard', [AdminController::class, 'index'])->name('admin.index');
    Route::post('logout', [AdminController::class, 'logout'])->name('admin.logout');
    Route::resource('tags', TagController::class,
[
    'names' => [
        'index' => 'admin.tags.index',
        'create' => 'admin.tags.create',
        'store' => 'admin.tags.store',
        'show' => 'admin.tags.show',
        'edit' => 'admin.tags.edit',
        'update' => 'admin.tags.update',
        'destroy' => 'admin.tags.destroy',
    ]
]);
});
