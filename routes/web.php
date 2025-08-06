<?php

  

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\QualificationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SlotController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ClassTypeController;
use App\Http\Controllers\GradeController;




  
Route::group(['middleware' => 'prevent-back-history'],function(){
    Route::get('login', [AuthController::class, 'index'])->name('login');

});


Route::post('post-login', [AuthController::class, 'postLogin'])->name('login.post'); 
Route::get('dashboard', [AuthController::class, 'dashboard'])->name('dashboard'); 
Route::get('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('forget-password', [ForgotPasswordController::class, 'showForgetPasswordForm'])->name('forget.password.get');
Route::post('forget-password', [ForgotPasswordController::class, 'submitForgetPasswordForm'])->name('forget.password.post'); 
Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');
Route::post('reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');

Route::middleware(['auth'])->group(function () {
    Route::get('/list-teacher', [TeacherController::class, 'index'])->name('teachers.list');
    Route::get('/create-teacher', [TeacherController::class, 'create'])->name('teachers.create');
    Route::get('/edit-teacher/{id}', [TeacherController::class, 'edit'])->name('teachers.edit');
    Route::get('/delete-teacher/{id}', [TeacherController::class, 'destroy'])->name('teachers.destroy');
    Route::get('/view-teacher/{id}', [TeacherController::class, 'show'])->name('teachers.show');
    Route::post('/save-teacher', [TeacherController::class, 'store'])->name('teachers.store');
    Route::put('/update-teacher/{id}', [TeacherController::class, 'update'])->name('teachers.update');

    Route::get('/list-subject', [SubjectController::class, 'index'])->name('subject.list');
    Route::get('/create-subject', [SubjectController::class, 'create'])->name('subject.create');
    Route::get('/edit-subject/{id}', [SubjectController::class, 'edit'])->name('subject.edit');
    Route::post('/save-subject', [SubjectController::class, 'store'])->name('subject.store');
    Route::put('/update-subject/{id}', [SubjectController::class, 'update'])->name('subject.update');
    Route::get('/delete-subject/{id}', [SubjectController::class, 'destroy'])->name('subject.destroy');

    Route::get('/list-board', [BoardController::class, 'index'])->name('board.list');
    Route::get('/create-board', [BoardController::class, 'create'])->name('board.create');
    Route::get('/edit-board/{id}', [BoardController::class, 'edit'])->name('board.edit');
    Route::post('/save-board', [BoardController::class, 'store'])->name('board.store');
    Route::put('/update-board/{id}', [BoardController::class, 'update'])->name('board.update');
    Route::get('/board-delete/{id}', [BoardController::class, 'destroy'])->name('board.destroy');

    Route::get('/list-qualification', [QualificationController::class, 'index'])->name('qualification.list');
    Route::get('/create-qualification', [QualificationController::class, 'create'])->name('qualification.create');
    Route::get('/edit-qualification/{id}', [QualificationController::class, 'edit'])->name('qualification.edit');
    Route::post('/save-qualification', [QualificationController::class, 'store'])->name('qualification.store');
    Route::put('/update-qualification/{id}', [QualificationController::class, 'update'])->name('qualification.update');
    Route::get('/delete-qualification/{id}', [QualificationController::class, 'destroy'])->name('qualification.destroy');

    Route::get('/list-category', [CategoryController::class, 'index'])->name('category.list');
    Route::get('/create-category', [CategoryController::class, 'create'])->name('category.create');
    Route::get('/edit-category/{id}', [CategoryController::class, 'edit'])->name('category.edit');
    Route::post('/save-category', [CategoryController::class, 'store'])->name('category.store');
    Route::put('/update-category/{id}', [CategoryController::class, 'update'])->name('category.update');
    Route::get('/delete-category/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');

    Route::get('/list-slot', [SlotController::class, 'index'])->name('slot.list');
    Route::get('/create-slot', [SlotController::class, 'create'])->name('slot.create');
    Route::get('/edit-slot/{id}', [SlotController::class, 'edit'])->name('slot.edit');
    Route::post('/save-slot', [SlotController::class, 'store'])->name('slot.store');
    Route::put('/update-slot/{id}', [SlotController::class, 'update'])->name('slot.update');
    Route::get('/delete-slot/{id}', [SlotController::class, 'destroy'])->name('slot.destroy');


    Route::get('/list-enquiry', [EnquiryController::class, 'index'])->name('enquiry.list');
    Route::get('/delete-enquiry/{id}', [EnquiryController::class, 'destroy'])->name('enquiry.destroy');
    Route::get('/view-enquiry/{id}', [EnquiryController::class, 'show'])->name('enquiry.show');

    Route::get('/list-student', [StudentController::class, 'index'])->name('student.list');
    Route::get('/create-student', [StudentController::class, 'create'])->name('student.create');
    Route::get('/edit-student/{id}', [StudentController::class, 'edit'])->name('student.edit');
    Route::get('/delete-student/{id}', [StudentController::class, 'destroy'])->name('student.destroy');
    Route::post('/save-student', [StudentController::class, 'store'])->name('student.store');
    Route::put('/update-student/{id}', [StudentController::class, 'update'])->name('student.update');


    Route::post('/add-teacher-subject/{id}', [TeacherController::class, 'addTeacherSubject'])->name('add.teacher-subject');
    Route::post('/update-teacher-subject/{id}', [TeacherController::class, 'updateTeacherSubject'])->name('update.teacher-subject');
    Route::post('/delete-teacher-subject/{id}', [TeacherController::class, 'deleteTeacherSubject'])->name('delete.teacher-subject');
    Route::post('/update-teacher-board/{id}', [TeacherController::class, 'updateTeacherBoard'])->name('update.teacher-board');
    Route::post('/update-teacher-slot/{id}', [TeacherController::class, 'updateTeacherSlot'])->name('update.teacher-slot');
    Route::post('/update-student-subject/{id}', [StudentController::class, 'updateStudentSubject'])->name('update.student-subject');

    Route::get('/list-classtype', [ClassTypeController::class, 'index'])->name('classtype.list');
    Route::get('/create-classtype', [ClassTypeController::class, 'create'])->name('classtype.create');
    Route::get('/edit-classtype/{id}', [ClassTypeController::class, 'edit'])->name('classtype.edit');
    Route::get('/delete-classtype/{id}', [ClassTypeController::class, 'destroy'])->name('classtype.destroy');
    Route::post('/save-classtype', [ClassTypeController::class, 'store'])->name('classtype.store');
    Route::put('/update-classtype/{id}', [ClassTypeController::class, 'update'])->name('classtype.update');

    Route::get('/list-grade', [GradeController::class, 'index'])->name('grade.list');
    Route::get('/create-grade', [GradeController::class, 'create'])->name('grade.create');
    Route::get('/edit-grade/{id}', [GradeController::class, 'edit'])->name('grade.edit');
    Route::get('/delete-grade/{id}', [GradeController::class, 'destroy'])->name('grade.destroy');
    Route::post('/save-grade', [GradeController::class, 'store'])->name('grade.store');
    Route::put('/update-grade/{id}', [GradeController::class, 'update'])->name('grade.update');
});