<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ClassesController;

Route::get('/', function(){
    return view('welcome');
});
//sutdents
Route::get('/student/all', [StudentController::class, 'index'])->name('student.index');
Route::get('/student/details/{id}', [StudentController::class, 'show'])->name('student.show');
Route::get('student/create', [StudentController::class, 'create'])->name('student.create');
Route::post('student/store', [StudentController::class, 'store'])->name('student.store');

//profile
Route::get('/student/profile/{student}', [ProfileController::class, 'index'])->name('profile.index');
Route::get('/profile/create', [ProfileController::class, 'create'])->name('profile.create');

Route::get('/student/profile/noProfile', [ProfileController::class, 'noProfile'])->name('profile.noProfile');
Route::post('student/profile/store', [ProfileController::class, 'store'])->name('profile.store');


//classes
Route::get('/classes', [ClassesController::class, 'index'])->name('classes.index');
Route::get('classes/create', [ClassesController::class, 'create'])->name('classes.create');
Route::post('classes/store', [ClassesController::class, 'store'])->name('classes.store');
Route::get('classes/details/{id}', [ClassesController::class, 'details'])->name('classes.details');
Route::get('classes/assign', [ClassesController::class, 'assign'])->name('classes.assign');
Route::post('classes/assign-student', [ClassesController::class, 'assignStudent'])->name('classes.assignStudent');

Route::get('classes/students/{classes}', [ClassesController::class, 'students'])->name('classes.students');

