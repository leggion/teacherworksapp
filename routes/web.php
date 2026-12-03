<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ScreenController;
use App\Http\Controllers\Student;
use App\Http\Controllers\Teacher;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/setup', [\App\Http\Controllers\SetupController::class, 'show'])->name('setup');
    Route::post('/setup', [\App\Http\Controllers\SetupController::class, 'store']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Экран аудитории с QR (без входа, по секретной ссылке преподавателя)
Route::get('/screen/{key}', [ScreenController::class, 'show'])->name('screen.show');
Route::get('/screen/{key}/live', [ScreenController::class, 'live'])->name('screen.live');

// Сканирование QR: проверка кода не требует входа, отметка — требует
Route::get('/scan/{lesson}', [Student\ScanController::class, 'scan'])->name('scan');

Route::middleware('auth')->group(function () {
    Route::get('/', [AuthController::class, 'home'])->name('home');
    Route::get('/password', [AuthController::class, 'showPassword'])->name('password.edit');
    Route::post('/password', [AuthController::class, 'changePassword'])->name('password.change');
    Route::get('/scan/{lesson}/confirm', [Student\ScanController::class, 'confirm'])->name('scan.confirm');

    Route::middleware('role:teacher')->prefix('teacher')->name('teacher.')->group(function () {
        Route::get('/', [Teacher\LessonController::class, 'index'])->name('lessons.index');
        Route::get('/teachers', [Teacher\TeacherAccountController::class, 'index'])->name('teachers.index');
        Route::post('/teachers', [Teacher\TeacherAccountController::class, 'store'])->name('teachers.store');
        Route::get('/groups', [Teacher\GroupController::class, 'index'])->name('groups.index');
        Route::post('/groups', [Teacher\GroupController::class, 'store'])->name('groups.store');
        Route::get('/groups/{group}', [Teacher\GroupController::class, 'show'])->name('groups.show');
        Route::get('/groups/{group}/print', [Teacher\GroupController::class, 'print'])->name('groups.print');
        Route::post('/groups/{group}/students', [Teacher\GroupController::class, 'addStudents'])->name('groups.students.add');
        Route::post('/groups/{group}/students/{student}/reset', [Teacher\GroupController::class, 'resetPassword'])->name('groups.students.reset');
        Route::delete('/groups/{group}/students/{student}', [Teacher\GroupController::class, 'removeStudent'])->name('groups.students.remove');
        Route::post('/lessons', [Teacher\LessonController::class, 'store'])->name('lessons.store');
        Route::get('/lessons/{lesson}', [Teacher\LessonController::class, 'show'])->name('lessons.show');
        Route::post('/lessons/{lesson}', [Teacher\LessonController::class, 'update'])->name('lessons.update');
        Route::post('/lessons/{lesson}/open', [Teacher\LessonController::class, 'open'])->name('lessons.open');
        Route::post('/lessons/{lesson}/close', [Teacher\LessonController::class, 'close'])->name('lessons.close');
        Route::get('/lessons/{lesson}/live', [Teacher\LessonController::class, 'live'])->name('lessons.live');
        Route::get('/lessons/{lesson}/attendance.csv', [Teacher\LessonController::class, 'csv'])->name('lessons.csv');
        Route::get('/lessons/{lesson}/assignment', [Teacher\LessonController::class, 'assignmentFile'])->name('lessons.assignment');
        Route::get('/submissions/{submission}/file', [Teacher\LessonController::class, 'submissionFile'])->name('submissions.file');
        Route::post('/submissions/{submission}/grade', [Teacher\LessonController::class, 'grade'])->name('submissions.grade');
    });

    Route::middleware('role:student')->prefix('student')->name('student.')->group(function () {
        Route::get('/', [Student\LessonController::class, 'index'])->name('lessons.index');
        Route::get('/lessons/{lesson}', [Student\LessonController::class, 'show'])->name('lessons.show');
        Route::post('/lessons/{lesson}/submit', [Student\LessonController::class, 'submit'])->name('lessons.submit');
        Route::get('/lessons/{lesson}/assignment', [Student\LessonController::class, 'assignmentFile'])->name('lessons.assignment');
        Route::get('/lessons/{lesson}/my-file', [Student\LessonController::class, 'myFile'])->name('lessons.myfile');
    });
});
