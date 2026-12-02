<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\PreRegistrationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\IsAdmin;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', [UserController::class, 'rootPage']);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [UserController::class,'showDashboard'])->name('dashboard');
    Route::get('/gradeReportView', [UserController::class,'showGradeReport'])->name('grade_report_view');
});
Route::middleware('auth')->group(function () {
    Route::prefix("/api")->group(function (){
        Route::get("/studentAndAverageGrades", [GradeController::class, 'getStudentAndAverageGrades']);
    });
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('/admin')->middleware(['auth', IsAdmin::class])->group(function () {
    Route::get("/", [AdminController::class, 'showDashboard'])->name('admin_dashboard');
    Route::prefix("/semester")->group( function(){
        Route::get("/new", [AdminController::class, 'showNewSemester'])->name('new_semester_grade');
        Route::get("/gradesInput", [AdminController::class, 'showGradesInput'])->name('grades_input');
        Route::post("/submitGrades", [GradeController::class, 'submitGrades'])->name('submit_grades');
    });
    Route::prefix("/studentManager")->group( function(){
        Route::get('/',[AdminController::class, 'showStudentManager'])->name('show_student_manager');
        Route::get('/create',[AdminController::class, 'showStudentCreate'])->name('show_student_create');
        Route::post('/',[AdminController::class, 'storeStudent'])->name('store_student');
        Route::get('/edit/{id}',[AdminController::class, 'showStudentEdit'])->name('show_student_edit');
        Route::post('/edit/{id}',[AdminController::class, 'updateStudent'])->name('update_student');
        Route::get('/grades/{id}',[AdminController::class, 'showStudentGrades'])->name('show_student_grades');
    });
    Route::prefix("/courseManager")->group( function(){
        Route::get('/',[CourseController::class, 'showCourseManager'])->name('show_course_manager');
        Route::get('/create',[CourseController::class, 'showCourseCreate'])->name('show_course_create');
        Route::post('/',[CourseController::class, 'storeCourse'])->name('store_course');
        Route::get('/edit/{id}',[CourseController::class, 'showCourseEdit'])->name('show_course_edit');
        Route::post('/edit/{id}',[CourseController::class, 'updateCourse'])->name('update_course');
        Route::delete('/{id}',[CourseController::class, 'destroyCourse'])->name('destroy_course');
    });
    Route::prefix("/pre-registrations")->group( function(){
        Route::get('/', [PreRegistrationController::class, 'adminIndex'])->name('admin_pre_registrations');
        Route::get('/{id}', [PreRegistrationController::class, 'adminShow'])->name('admin_pre_registration_show');
        Route::post('/{id}/approve', [PreRegistrationController::class, 'approve'])->name('admin_pre_registration_approve');
        Route::post('/{id}/reject', [PreRegistrationController::class, 'reject'])->name('admin_pre_registration_reject');
    });
    Route::prefix("/api")->group(function (){
        Route::post("/getCourses/{id}", [CourseController::class,'coursesOfClassroom']);
        Route::get("/studentAndAverageGrades", [GradeController::class, 'getStudentAndAverageGrades']);
        Route::get("/getAverageOfCourses", [CourseController::class, 'getAvergaeOfCourses']);
    });
});

// Pre-registration (public)
Route::get('/pre-register', [PreRegistrationController::class, 'create'])->name('pre_registration_create');
Route::post('/pre-register', [PreRegistrationController::class, 'store'])->name('pre_registration_store');

Route::get('/pre-register/login', [PreRegistrationController::class, 'loginForm'])->name('pre_registration_login');
Route::post('/pre-register/login', [PreRegistrationController::class, 'authenticate'])->name('pre_registration_authenticate');

Route::middleware('pre.registered')->group(function () {
    Route::get('/pre-register/status', [PreRegistrationController::class, 'status'])->name('pre_registration_status');
    Route::post('/pre-register/logout', [PreRegistrationController::class, 'logout'])->name('pre_registration_logout');
    Route::get('/pre-register/documents/{document}', [PreRegistrationController::class, 'downloadDocument'])->name('pre_registration_document_download');
});



require __DIR__ . '/auth.php';
