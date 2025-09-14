<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;


Route::get('/', function () {
    return view('welcome');
});

// ************ Admin Dashboard Routes ********************//

Route::get('/sidebar', [AdminController::class, 'sidebar'])->name('sidebar');
Route::get('/add-students', [AdminController::class, 'addstudents'])->name('addstudents');
Route::get('/upload-advertiesment', [AdminController::class, 'uploadadvertiesment'])->name('advertiesment');
Route::get('/students-details', [AdminController::class, 'studentsdetails'])->name('studentsdetails');

