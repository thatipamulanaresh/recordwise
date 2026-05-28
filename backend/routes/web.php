<?php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\HealthRecordController;
use App\Http\Controllers\Admin\AcademicRecordController;
use App\Http\Controllers\Admin\RemarkController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Student\DownloadController;
use App\Http\Controllers\Officer\ExportController;
use App\Http\Controllers\Admin\DashboardController;

// 1. Root and Auth Routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'showForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Additional student auth endpoints
Route::get('/student/login', [LoginController::class, 'showForm'])->name('student.login');
Route::post('/student/login', [LoginController::class, 'login'])->middleware('throttle:10,1');

// 2. Admin and School Staff Routes
Route::middleware(['auth', 'role:school_admin,admin,health_partner,teacher,student_viewer'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    
    // Student registration restricted to admin roles
    Route::middleware('role:school_admin,admin')->group(function () {
        Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
        Route::post('/students', [StudentController::class, 'store'])->name('students.store');
    });
    
    // View profile and manage records (all scoped via SchoolScopeMiddleware)
    Route::middleware('school.scope')->group(function () {
        Route::get('/students/{id}', [StudentController::class, 'show'])->name('students.show');
        
        // Health Records - Admin, Health Partner, and Teacher can manage
        Route::middleware('role:school_admin,admin,health_partner,teacher')->group(function () {
            Route::get('/students/{id}/health/create', [HealthRecordController::class, 'create'])->name('health.create');
            Route::post('/students/{id}/health', [HealthRecordController::class, 'store'])->name('health.store');
        });
        
        // Academic Logs & Remarks - Only Admin and Teacher can manage
        Route::middleware('role:school_admin,admin,teacher')->group(function () {
            Route::get('/students/{id}/academic/create', [AcademicRecordController::class, 'create'])->name('academic.create');
            Route::post('/students/{id}/academic', [AcademicRecordController::class, 'store'])->name('academic.store');
            
            Route::get('/students/{id}/remarks/create', [RemarkController::class, 'create'])->name('remarks.create');
            Route::post('/students/{id}/remarks', [RemarkController::class, 'store'])->name('remarks.store');
        });
    });
});

// 3. Student / Parent Routes
Route::middleware('student.auth')->prefix('student')->name('student.')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/download/{type}', [DownloadController::class, 'download'])->name('download');
});

    // Teacher Routes
    Route::middleware(['auth', 'role:teacher'])
        ->prefix('teacher')
        ->name('teacher.')
        ->group(function () {
            Route::get('/', [\App\Http\Controllers\Teacher\WorkflowController::class, 'index'])
                ->name('students');
            Route::get('/{id}/health', [\App\Http\Controllers\Teacher\WorkflowController::class, 'viewHealth'])
                ->name('students.health');
            Route::get('/{id}/academic/create', [\App\Http\Controllers\Teacher\WorkflowController::class, 'createAcademic'])
                ->name('students.academic.create');
            Route::post('/{id}/academic', [\App\Http\Controllers\Teacher\WorkflowController::class, 'storeAcademic'])
                ->name('students.academic.store');
            Route::get('/{id}/remarks/create', [\App\Http\Controllers\Teacher\WorkflowController::class, 'createRemark'])
                ->name('students.remark.create');
            Route::post('/{id}/remarks', [\App\Http\Controllers\Teacher\WorkflowController::class, 'storeRemark'])
                ->name('students.remark.store');
        });

// // 4. District Officer Routes
// Route::middleware(['auth', 'role:district_officer'])->prefix('officer')->name('officer.')->group(function () {
//     Route::get('/dashboard', [AnalyticsController::class, 'dashboard'])->name('dashboard');
    
//     // Quick school selection redirect
//     Route::get('/school/{id}', function ($id) {
//         return redirect()->route('officer.dashboard', ['school_id' => $id]);
//     })->name('school.filter');
    
//     Route::get('/export/csv', [ExportController::class, 'exportCsv'])->name('export.csv');
// });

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
