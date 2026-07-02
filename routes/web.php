<?php

use App\Http\Controllers\AvailableClassController;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\SpecialtyController;
use App\Http\Controllers\TimeSlotController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SavedScheduleController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home_layout', function () {
    return view('layout');
});
Route::get("/hola", function () {
    return "Hola mundo";
});

Route::get('/subjects', function () {
    return view('subjects.index');
});

Route::resource('available-classes', AvailableClassController::class);
Route::resource('semesters', SemesterController::class);
Route::resource('specialties', SpecialtyController::class);
Route::resource('time-slots', TimeSlotController::class);

// Vista tipo calendario con todas las clases programadas (filtrable),
// y su version para imprimir.
Route::get('/horarios', [ScheduleController::class, 'index'])->name('schedule.grid');
Route::get('/horarios/imprimir', [ScheduleController::class, 'print'])->name('schedule.print');

// Horarios personales guardados por el usuario (armados a partir de
// las clases disponibles). El controlador ya contempla modo demo
// mientras el login no este activo para todos, por eso no se
// restringe con el middleware "auth" todavia.
Route::get('/mis-horarios', [SavedScheduleController::class, 'index'])->name('saved-schedules.index');
Route::get('/mis-horarios/nuevo', [SavedScheduleController::class, 'create'])->name('saved-schedules.create');
Route::post('/mis-horarios', [SavedScheduleController::class, 'store'])->name('saved-schedules.store');
Route::get('/mis-horarios/{savedSchedule}', [SavedScheduleController::class, 'show'])->name('saved-schedules.show');
Route::get('/mis-horarios/{savedSchedule}/imprimir', [SavedScheduleController::class, 'print'])->name('saved-schedules.print');
Route::delete('/mis-horarios/{savedSchedule}', [SavedScheduleController::class, 'destroy'])->name('saved-schedules.destroy');


Route::middleware(['auth'])->group(function () {
    Route::get('/perfil', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/perfil/editar', [ProfileController::class, 'edit'])->name('profile.edit');
});
