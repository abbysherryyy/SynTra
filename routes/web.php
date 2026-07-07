<?php

use App\Http\Controllers\Teacher\DashboardController;
use App\Http\Controllers\Teacher\StudentController as TeacherStudentController;
use App\Http\Controllers\Teacher\ScheduleController;
use App\Http\Controllers\Teacher\ProgressController;
use App\Http\Controllers\Teacher\SessionController;
use App\Http\Controllers\Auth\CombinedAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\ParentController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// ============================================================
// TEACHER ROUTES (Authenticated)
// ============================================================
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/students', [TeacherStudentController::class, 'index'])->name('students.index');
    Route::post('/students', [TeacherStudentController::class, 'store'])->name('students.store');

    Route::get('/schedule/{student}', [ScheduleController::class, 'edit'])->name('schedule');
    Route::post('/schedule/{student}', [ScheduleController::class, 'save'])->name('schedule.save');

    Route::get('/progress/{student}', [ProgressController::class, 'index'])->name('progress');
    Route::post('/progress/{student}', [ProgressController::class, 'store'])->name('progress.store');
    Route::get('/progress/{student}/after-session', [ProgressController::class, 'afterSession'])->name('progress.after-session');
    Route::post('/progress/{student}/after-session', [ProgressController::class, 'saveAfterSession'])->name('progress.after-session.save');

    Route::get('/session/ready/{student}', [SessionController::class, 'readyToStart'])->name('session.ready');
    Route::get('/session/start/{student}', [SessionController::class, 'start'])->name('session.start');

    Route::post('/session/current-activity', [SessionController::class, 'getCurrentActivity']);
    Route::post('/session/complete-activity', [SessionController::class, 'completeActivity']);
    Route::post('/session/snooze', [SessionController::class, 'snooze']);
    Route::post('/session/end', [SessionController::class, 'endSession']);
    Route::post('/session/check-lock', [SessionController::class, 'checkLock']);

    // PDF Reports - Teacher
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');

    // Parent Portal
    Route::get('/parent-portal', [App\Http\Controllers\Teacher\ParentPortalController::class, 'index'])->name('teacher.parent-portal');
    Route::post('/parent-portal', [App\Http\Controllers\Teacher\ParentPortalController::class, 'store'])->name('teacher.parent-portal.store');
    Route::delete('/parent-portal/{routine}', [App\Http\Controllers\Teacher\ParentPortalController::class, 'destroy'])->name('teacher.parent-portal.destroy');
    Route::put('/parent-portal/{routine}/complete', [App\Http\Controllers\Teacher\ParentPortalController::class, 'markComplete'])->name('teacher.parent-portal.complete');
    Route::post('/parent-portal/{routine}/remind', [App\Http\Controllers\Teacher\ParentPortalController::class, 'sendReminder'])->name('teacher.parent-portal.remind');

    // Teacher Settings
    Route::get('/settings', [App\Http\Controllers\Teacher\SettingsController::class, 'index'])->name('teacher.settings');
    Route::put('/settings', [App\Http\Controllers\Teacher\SettingsController::class, 'update'])->name('teacher.settings.update');
    });

    // Teacher Reports
    Route::get('/reports', [App\Http\Controllers\Teacher\ReportController::class, 'index'])->name('teacher.reports');
    Route::post('/reports/generate', [App\Http\Controllers\Teacher\ReportController::class, 'generate'])->name('teacher.reports.generate');

// ============================================================
// PROGRESS PLAN FEATURES
// ============================================================
Route::post('/progress/{student}/plan', [ProgressController::class, 'savePlan'])->name('progress.save-plan');
Route::put('/progress/{student}/plan/{plan}', [ProgressController::class, 'updatePlan'])->name('progress.update-plan');
Route::delete('/progress/{student}/plan/{plan}', [ProgressController::class, 'cancelPlan'])->name('progress.cancel-plan');
Route::get('/progress/{student}/start/{plan}', [ProgressController::class, 'startFromPlan'])->name('progress.start-from-plan');

// ============================================================
// SESSION POST ROUTES
// ============================================================
Route::get('/session/post/{student}', [SessionController::class, 'postSession'])->name('session.post');
Route::post('/session/complete/{student}', [SessionController::class, 'completeSession'])->name('session.post-save');

// ============================================================
// PARENT ROUTES (Public)
// ============================================================
Route::prefix('parent')->name('parent.')->group(function () {
    Route::get('/login', [App\Http\Controllers\Parent\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [App\Http\Controllers\Parent\AuthController::class, 'login']);
    Route::post('/logout', [App\Http\Controllers\Parent\AuthController::class, 'logout'])->name('parent.logout');

    Route::middleware('auth:parent')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Parent\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/progress', function () {
            return view('parent.progress');
        })->name('progress');
        Route::get('/progress/generate', [App\Http\Controllers\Parent\ProgressController::class, 'generate'])->name('progress.generate');
        Route::get('/routines', function () {
            return view('parent.routines');
        })->name('routines');
        Route::get('/settings', [App\Http\Controllers\Parent\SettingsController::class, 'index'])->name('settings');
        Route::put('/settings', [App\Http\Controllers\Parent\SettingsController::class, 'update'])->name('settings.update');
    });
});

// ============================================================
// ADMIN ROUTES
// ============================================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Teacher Management
    Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
    Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');
    Route::get('/teachers/{teacher}/edit', [TeacherController::class, 'edit'])->name('teachers.edit');
    Route::put('/teachers/{teacher}', [TeacherController::class, 'update'])->name('teachers.update');
    Route::delete('/teachers/{teacher}', [TeacherController::class, 'destroy'])->name('teachers.destroy');
    Route::get('/teachers/{teacher}', [TeacherController::class, 'show'])->name('teachers.show');

    // Student Management
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::post('/students', [StudentController::class, 'store'])->name('students.store');
    Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
    Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
    Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
    Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');

    // Parent Management
    Route::get('/parents', [ParentController::class, 'index'])->name('parents.index');
    Route::post('/parents', [ParentController::class, 'store'])->name('parents.store');
    Route::get('/parents/{parent}/edit', [ParentController::class, 'edit'])->name('parents.edit');
    Route::put('/parents/{parent}', [ParentController::class, 'update'])->name('parents.update');
    Route::delete('/parents/{parent}', [ParentController::class, 'destroy'])->name('parents.destroy');
    Route::get('/parents/{parent}', [ParentController::class, 'show'])->name('parents.show');

    // Admin Reports
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/generate', [AdminReportController::class, 'generate'])->name('reports.generate');
    Route::post('/reports/full', [App\Http\Controllers\Admin\ReportController::class, 'exportFull'])->name('reports.full');

    // Admin Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

    // Request Access Management
    Route::get('/request-access', [App\Http\Controllers\Admin\RequestAccessController::class, 'index'])->name('request-access.index');
    Route::get('/request-access/{id}', [App\Http\Controllers\Admin\RequestAccessController::class, 'show'])->name('request-access.show');
    Route::put('/request-access/{id}/approve', [App\Http\Controllers\Admin\RequestAccessController::class, 'approve'])->name('request-access.approve');
    Route::put('/request-access/{id}/reject', [App\Http\Controllers\Admin\RequestAccessController::class, 'reject'])->name('request-access.reject');
    Route::delete('/request-access/{id}', [App\Http\Controllers\Admin\RequestAccessController::class, 'destroy'])->name('request-access.destroy');
});

// ============================================================
// COMBINED AUTH ROUTES
// ============================================================
Route::get('/login', [CombinedAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [CombinedAuthController::class, 'login']);
Route::post('/logout', [CombinedAuthController::class, 'logout'])->name('logout');

// ============================================================
// ROOT
// ============================================================
Route::get('/', function () {
    return redirect('/dashboard');
});

// Request Access
Route::get('/request-access', [App\Http\Controllers\Auth\RequestAccessController::class, 'showForm'])->name('request-access');
Route::post('/request-access', [App\Http\Controllers\Auth\RequestAccessController::class, 'submit'])->name('request-access.submit');
Route::get('/request-access/success', [App\Http\Controllers\Auth\RequestAccessController::class, 'success'])->name('request-access.success');


// Parent Routes
Route::prefix('parent')->name('parent.')->group(function () {
    Route::get('/login', [App\Http\Controllers\Parent\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [App\Http\Controllers\Parent\AuthController::class, 'login']);
    Route::post('/logout', [App\Http\Controllers\Parent\AuthController::class, 'logout'])->name('logout');

    Route::middleware('auth:parent')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Parent\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/progress', [App\Http\Controllers\Parent\ProgressController::class, 'index'])->name('progress');
        Route::get('/routines', [App\Http\Controllers\Parent\RoutineController::class, 'index'])->name('routines');
        Route::put('/routines/{routine}/mark-done', [App\Http\Controllers\Parent\RoutineController::class, 'markDone'])->name('routines.mark-done');
    });
});
