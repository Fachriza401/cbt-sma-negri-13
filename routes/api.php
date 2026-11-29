<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\ProctorController;
use App\Http\Controllers\Api\PublicController;
use App\Http\Controllers\Api\StudentController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    Route::get('/public/bootstrap', [PublicController::class, 'bootstrap'])->name('api.public.bootstrap');

    Route::prefix('/student')->name('api.student.')->group(function () {
        Route::post('/login', [StudentController::class, 'login'])->name('login');
        Route::post('/logout', [StudentController::class, 'logout'])->name('logout');
        Route::post('/join', [StudentController::class, 'join'])->middleware('auth:student')->name('join');
        Route::post('/answer', [StudentController::class, 'answer'])->middleware('auth:student')->name('answer');
        Route::post('/flag', [StudentController::class, 'flag'])->middleware('auth:student')->name('flag');
        Route::post('/progress', [StudentController::class, 'progress'])->middleware('auth:student')->name('progress');
        Route::post('/violation', [StudentController::class, 'violation'])->middleware('auth:student')->name('violation');
        Route::post('/heartbeat', [StudentController::class, 'heartbeat'])->middleware('auth:student')->name('heartbeat');
        Route::post('/submit', [StudentController::class, 'submit'])->middleware('auth:student')->name('submit');
        Route::get('/session/{id}/state', [StudentController::class, 'state'])->middleware('auth:student')->name('state');
    });

    Route::prefix('/proctor')->name('api.proctor.')->group(function () {
        Route::post('/login', [ProctorController::class, 'login'])->name('login');
        Route::middleware(['auth:teacher', 'teacher.active'])->group(function () {
            Route::get('/overview', [ProctorController::class, 'overview'])->name('overview');
            Route::get('/exams', [ProctorController::class, 'exams'])->name('exams');
            Route::post('/import/parse-questions', [ProctorController::class, 'parseQuestions'])->name('import.parse');
            Route::post('/session/{session}/lock', [ProctorController::class, 'lock'])->name('session.lock');
            Route::post('/session/{session}/unlock', [ProctorController::class, 'unlock'])->name('session.unlock');
            Route::post('/session/{session}/force-submit', [ProctorController::class, 'forceSubmit'])->name('session.submit');
            Route::get('/recap/export', [ProctorController::class, 'recapExport'])->name('recap.export');
        });
    });

    Route::prefix('/admin')->name('api.admin.')->middleware(['auth:admin', 'admin.active'])->group(function () {
        Route::get('/students', [AdminController::class, 'students'])->name('students');
        Route::post('/students', [AdminController::class, 'storeStudent'])->name('students.store');
        Route::post('/students/import', [AdminController::class, 'importStudents'])->name('students.import');
        Route::post('/students/parse-excel', [AdminController::class, 'parseStudents'])->name('students.parse');
        Route::delete('/students/{student}', [AdminController::class, 'destroyStudent'])->name('students.destroy');
        Route::get('/students/print-cards', [AdminController::class, 'printCards'])->name('students.cards');

        Route::post('/proctors', [AdminController::class, 'storeProctor'])->name('proctors.store');
        Route::post('/proctors/import', [AdminController::class, 'importProctors'])->name('proctors.import');
        Route::put('/proctors/{teacher}/supervision', [AdminController::class, 'supervision'])->name('proctors.supervision');
        Route::patch('/proctors/{teacher}/toggle', [AdminController::class, 'toggleProctor'])->name('proctors.toggle');
        Route::delete('/proctors/{teacher}', [AdminController::class, 'destroyProctor'])->name('proctors.destroy');

        Route::put('/exams/{exam}/schedule', [AdminController::class, 'schedule'])->name('exams.schedule');
        Route::put('/exams/{exam}/status', [AdminController::class, 'examStatus'])->name('exams.status');
        Route::delete('/exams/{exam}', [AdminController::class, 'destroyExam'])->name('exams.destroy');

        Route::post('/sessions/bulk', [AdminController::class, 'bulkSessions'])->name('sessions.bulk');
        Route::post('/broadcast', [AdminController::class, 'broadcast'])->name('broadcast');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::post('/settings', [AdminController::class, 'settings'])->name('settings.update');
        Route::get('/templates/{type}', [AdminController::class, 'template'])->name('templates');
    });
});
