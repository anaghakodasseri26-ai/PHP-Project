<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController; 

Route::get('/', [StudentController::class, 'create']);
Route::post('/insert_student', [StudentController::class, 'store'])->name('insert_student');
Route::get('/list', [StudentController::class, 'index'])->name('list');
Route::get('/student_edit/{id}',[StudentController::class,'edit'])->name('student_edit');
Route::get('/student_form', [StudentController::class, 'create'])->name('student_form');
Route::post('/student_update',[StudentController::class,'update'])
->name('student_update');
Route::get('/student_delete/{id}',[StudentController::class,'delete'])->name('student_delete');









































