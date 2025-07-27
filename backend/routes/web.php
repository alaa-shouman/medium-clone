<?php

use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;

Route::get("/", AdminController::class ."login")->name("admin.login");
Route::post("/", AdminController::class ."auth")->name("admin.auth");
Route::prefix('admin')->group(function(){
    Route::get('/',[AdminController::class,'index'])->name('admin.index');
});
