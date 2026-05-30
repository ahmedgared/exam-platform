<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExamController as AdminExamController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Student\ExamController as StudentExamController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('student.index');
});

// Student Routes
Route::prefix('student')->name('student.')->group(function () {
    Route::get('/', [StudentExamController::class, 'index'])->name('index');
    Route::post('/start', [StudentExamController::class, 'start'])->name('start');
    Route::get('/exam/{exam_attempt}', [StudentExamController::class, 'show'])->name('exam.show');
    Route::post('/exam/{exam_attempt}/save', [StudentExamController::class, 'saveAnswer'])->name('exam.save');
    Route::post('/exam/{exam_attempt}/submit', [StudentExamController::class, 'submit'])->name('exam.submit');
    Route::get('/exam/{exam_attempt}/result', [StudentExamController::class, 'result'])->name('exam.result');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Auth Routes
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Protected Routes
    Route::middleware(['admin.auth'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Full Management Resources
        Route::resource('admins', AdminUserController::class)->except(['show']);
        Route::resource('students', AdminStudentController::class)->except(['show', 'create', 'store']);
        
        Route::resource('exams', AdminExamController::class);
        Route::resource('exams.questions', QuestionController::class)->except(['index', 'show']);
    });
});
