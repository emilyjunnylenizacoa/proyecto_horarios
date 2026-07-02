<?php

use App\Http\Controllers\AvailableClassController;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\SpecialtyController;
use App\Http\Controllers\SubjectTeacherController;
use App\Http\Controllers\TimeSlotController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home_layout', function () {
    return view('layout');
});
Route::get("/hola", function () {
    return "Hola mundo";
});

Route::resource('available-classes', AvailableClassController::class);
Route::resource('semesters', SemesterController::class);
Route::resource('specialties', SpecialtyController::class);
Route::resource('time-slots', TimeSlotController::class);

Route::prefix('subject-teacher')->name('subject-teacher.')->controller(SubjectTeacherController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{subject}/{teacher}', 'show')->name('show');
    Route::get('/{subject}/{teacher}/edit', 'edit')->name('edit');
    Route::put('/{subject}/{teacher}', 'update')->name('update');
    Route::delete('/{subject}/{teacher}', 'destroy')->name('destroy');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/perfil', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/perfil/editar', [ProfileController::class, 'edit'])->name('profile.edit');
});
