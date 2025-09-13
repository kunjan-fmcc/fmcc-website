<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;


Route::get('/', function () {
    return view('welcome');
});

// ************ Admin Dashboard Routes ********************//

Route::get('/sidebar', [AdminController::class, 'sidebar'])->name('sidebar');
Route::get('/add-students', [AdminController::class, 'addstudents'])->name('addstudents');
