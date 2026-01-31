<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;

Route::get('/', [CourseController::class, 'introduction'])->name('course.introduction');

Route::prefix('chapter')->group(function () {
    Route::get('1', [CourseController::class, 'start'])->name('course.start');
    Route::get('2', [CourseController::class, 'basics'])->name('course.basics');
    Route::get('3', [CourseController::class, 'variables'])->name('course.variables');
    Route::get('4', [CourseController::class, 'operators'])->name('course.operators');
    Route::get('5', [CourseController::class, 'arrays'])->name('course.arrays');
    Route::get('6', [CourseController::class, 'controlStructures'])->name('course.control_structures');
    Route::get('7', [CourseController::class, 'functions'])->name('course.functions');
    Route::get('8', [CourseController::class, 'fileHandling'])->name('course.file_handling');
    Route::get('9', [CourseController::class, 'oop'])->name('course.oop');
});
