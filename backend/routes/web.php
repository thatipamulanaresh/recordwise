<?php

use Illuminate\Support\Facades\Route;

        // (removed stray template route - duplicate)
Route::middleware(['auth', \App\Http\Middleware\CheckSuperAdmin::class])
    ->prefix('super')
    ->name('super.')
    ->group(function () {
        // Bulk upload and template routes (must be before resources to avoid {id} conflict)
        Route::get('classes/template', [App\Http\Controllers\SuperAdmin\ClassController::class, 'downloadTemplate'])->name('classes.template');
        Route::post('classes/upload', [App\Http\Controllers\SuperAdmin\ClassController::class, 'bulkUpload'])->name('classes.upload');
        Route::get('sections/template', [App\Http\Controllers\SuperAdmin\SectionController::class, 'downloadTemplate'])->name('sections.template');
        Route::post('sections/upload', [App\Http\Controllers\SuperAdmin\SectionController::class, 'bulkUpload'])->name('sections.upload');
        Route::get('subjects/template', [App\Http\Controllers\SuperAdmin\SubjectController::class, 'downloadTemplate'])->name('subjects.template');
        Route::post('subjects/upload', [App\Http\Controllers\SuperAdmin\SubjectController::class, 'bulkUpload'])->name('subjects.upload');
        Route::post('schools/upload', [App\Http\Controllers\SuperAdmin\SchoolController::class, 'bulkUpload'])->name('schools.upload');
        Route::post('students/upload', [App\Http\Controllers\SuperAdmin\StudentUploadController::class, 'bulkUpload'])->name('students.upload');
        Route::get('schools/template', [App\Http\Controllers\SuperAdmin\SchoolController::class, 'downloadTemplate'])->name('schools.template');
        Route::get('students/template', [App\Http\Controllers\SuperAdmin\StudentUploadController::class, 'downloadTemplate'])->name('students.template');
        // Resource routes
        Route::resource('schools', App\Http\Controllers\SuperAdmin\SchoolController::class);
        Route::resource('classes', App\Http\Controllers\SuperAdmin\ClassController::class);
        Route::resource('sections', App\Http\Controllers\SuperAdmin\SectionController::class);
        Route::resource('subjects', App\Http\Controllers\SuperAdmin\SubjectController::class);
        // Bulk upload endpoints
        Route::get('classes/template', [App\Http\Controllers\SuperAdmin\ClassController::class, 'downloadTemplate'])->name('classes.template');
        Route::post('classes/upload', [App\Http\Controllers\SuperAdmin\ClassController::class, 'bulkUpload'])->name('classes.upload');
        Route::get('sections/template', [App\Http\Controllers\SuperAdmin\SectionController::class, 'downloadTemplate'])->name('sections.template');
        Route::post('sections/upload', [App\Http\Controllers\SuperAdmin\SectionController::class, 'bulkUpload'])->name('sections.upload');
        Route::get('subjects/template', [App\Http\Controllers\SuperAdmin\SubjectController::class, 'downloadTemplate'])->name('subjects.template');
        Route::post('subjects/upload', [App\Http\Controllers\SuperAdmin\SubjectController::class, 'bulkUpload'])->name('subjects.upload');
        Route::post('schools/upload', [App\Http\Controllers\SuperAdmin\SchoolController::class, 'bulkUpload'])->name('schools.upload');
        Route::post('students/upload', [App\Http\Controllers\SuperAdmin\StudentUploadController::class, 'bulkUpload'])->name('students.upload');
        Route::get('schools/template', [App\Http\Controllers\SuperAdmin\SchoolController::class, 'downloadTemplate'])->name('schools.template');
        Route::get('students/template', [App\Http\Controllers\SuperAdmin\StudentUploadController::class, 'downloadTemplate'])->name('students.template');
        Route::get('uploads/history', [App\Http\Controllers\SuperAdmin\UploadHistoryController::class, 'index'])
            ->name('uploads.history');
        Route::get('dashboard', [App\Http\Controllers\SuperAdmin\DashboardController::class, 'index'])->name('dashboard');
    });

// 1. Root and Auth Routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showForm'])
    ->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])
    ->name('logout');

// Additional student auth endpoints
Route::get('/student/login', [App\Http\Controllers\Auth\LoginController::class, 'showForm'])
    ->name('student.login');
Route::post('/student/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])
    ->middleware('throttle:10,1');

// 2. Admin and School Staff Routes
Route::middleware(['auth', 'role:school_admin,admin,health_partner,teacher,student_viewer'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])
            ->name('dashboard');
        Route::get('/students', [App\Http\Controllers\Admin\StudentController::class, 'index'])
            ->name('students.index');

        // Student registration restricted to admin roles
        Route::middleware('role:school_admin,admin')
            ->group(function () {
                Route::get('/students/create', [App\Http\Controllers\Admin\StudentController::class, 'create'])
                    ->name('students.create');
                Route::post('/students', [App\Http\Controllers\Admin\StudentController::class, 'store'])
                    ->name('students.store');
            });

        // View profile and manage records (all scoped via SchoolScopeMiddleware)
        Route::middleware('school.scope')
            ->group(function () {
                Route::get('/students/{id}', [App\Http\Controllers\Admin\StudentController::class, 'show'])
                    ->name('students.show');

                // Health Records - Admin, Health Partner, and Teacher can manage
                Route::middleware('role:school_admin,admin,health_partner,teacher')
                    ->group(function () {
                        Route::get('/students/{id}/health/create', [App\Http\Controllers\Admin\HealthRecordController::class, 'create'])
                            ->name('health.create');
                        Route::post('/students/{id}/health', [App\Http\Controllers\Admin\HealthRecordController::class, 'store'])
                            ->name('health.store');
                    });

                // Academic Logs & Remarks - Only Admin and Teacher can manage
                Route::middleware('role:school_admin,admin,teacher')
                    ->group(function () {
                        Route::get('/students/{id}/academic/create', [App\Http\Controllers\Admin\AcademicRecordController::class, 'create'])
                            ->name('academic.create');
                        Route::post('/students/{id}/academic', [App\Http\Controllers\Admin\AcademicRecordController::class, 'store'])
                            ->name('academic.store');

                        Route::get('/students/{id}/remarks/create', [App\Http\Controllers\Admin\RemarkController::class, 'create'])
                            ->name('remarks.create');
                        Route::post('/students/{id}/remarks', [App\Http\Controllers\Admin\RemarkController::class, 'store'])
                            ->name('remarks.store');
                    });
            });
    });

// 3. Student / Parent Routes
Route::middleware('student.auth')
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/profile', [App\Http\Controllers\Student\ProfileController::class, 'show'])
            ->name('profile');
        Route::get('/download/{type}', [App\Http\Controllers\Student\DownloadController::class, 'download'])
            ->name('download');
    });

    // Teacher Routes
    Route::middleware(['auth', 'role:teacher'])
        ->prefix('teacher')
        ->name('teacher.')
        ->group(function () {
            Route::get('/dashboard', [App\Http\Controllers\Teacher\WorkflowController::class, 'index'])
                ->name('dashboard');
            Route::get('/', [App\Http\Controllers\Teacher\WorkflowController::class, 'index'])
                ->name('students');
            Route::get('/{id}/health', [App\Http\Controllers\Teacher\WorkflowController::class, 'viewHealth'])
                ->name('students.health');
            Route::get('/{id}/academic/create', [App\Http\Controllers\Teacher\WorkflowController::class, 'createAcademic'])
                ->name('students.academic.create');
            Route::post('/{id}/academic', [App\Http\Controllers\Teacher\WorkflowController::class, 'storeAcademic'])
                ->name('students.academic.store');
            Route::get('/{id}/remarks/create', [App\Http\Controllers\Teacher\WorkflowController::class, 'createRemark'])
                ->name('students.remark.create');
            Route::post('/{id}/remarks', [App\Http\Controllers\Teacher\WorkflowController::class, 'storeRemark'])
                ->name('students.remark.store');
        });

    // Health Partner Routes
    Route::middleware(['auth', 'role:health_partner'])
        ->prefix('health')
        ->name('health.')
        ->group(function () {
            Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])
                ->name('dashboard');
        });

// Serve static frontend pages with correct path relative to project root
Route::get('/frontend/achievements.html', function () {
    return response()->file(base_path('../frontend/achievements.html'));
});
Route::get('/frontend/remarks.html', function () {
    return response()->file(base_path('../frontend/remarks.html'));
});
Route::get('/frontend/parent_updates.html', function () {
    return response()->file(base_path('../frontend/parent_updates.html'));
});
// Serve any other static frontend pages from the sibling 'frontend' folder
Route::get('/frontend/{file}', function ($file) {
    $path = base_path('../frontend/' . $file);
    if (file_exists($path)) {
        return response()->file($path);
    }
    abort(404);
})->where('file', '.*');

// Sanctum CSRF Cookie stub for stateless cookie initialization
Route::get('/sanctum/csrf-cookie', function () {
    return response()->json(['status' => 'OK']);
});

Route::middleware('auth')->get('/debug/session', function () {
    return response()->json([
        'authenticated' => \Auth::check(),
        'user' => optional(\Auth::user())->only(['id','email','role']),
        'session' => session()->all(),
    ]);
});

Route::middleware('auth')->get('/debug/auth', function () {
    return response()->json([
        'authenticated' => \Auth::check(),
        'user' => optional(\Auth::user())->only(['id','email','role']),
        'session' => session()->all(),
    ]);
});
?>
