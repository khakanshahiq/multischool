<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\AdminController;


//backend controllers
use App\Http\Controllers\Backend\EventController;

use App\Http\Controllers\Backend\SchoolclassController;
use App\Http\Controllers\Backend\SubjectController;
use App\Http\Controllers\Backend\TeacherController;
use App\Http\Controllers\Backend\StudentController;
use App\Http\Controllers\Backend\FeesController;
use App\Http\Controllers\Backend\AttendanceController;
use App\Http\Controllers\Backend\AssignsubjectController;
use App\Http\Controllers\Backend\AssignclassController;
use App\Http\Controllers\Backend\TeacherAssignClassController;
use App\Http\Controllers\Backend\ClassTimetableController;
use App\Http\Controllers\Backend\AssignassignementController;












/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/logout', [HomeController::class, 'logout'])->name('logout');
Route::get('/admin/profile', [HomeController::class, 'adminProfile'])->name('admin.profile');
Route::post('/admin/profile/update/{id}', [HomeController::class, 'updateAdminProfile'])->name('update.admin.profile');
Route::post('/update/password', [HomeController::class, 'updatePassword'])->name('update.password');





Route::controller(EventController::class)->group(function () {
    Route::get('/event/index', 'index')->name('event.index');
    Route::get('/event/create', 'create')->name('event.create');
    Route::post('/event/store', 'store')->name('event.store');
    Route::get('/event/edit/{id}','edit')->name('event.edit');
    Route::post('/event/update/{id}','update')->name('event.update');
    Route::get('/event/destroy/{id}','destroy')->name('event.destroy');
    Route::get('/event/show/{id}','show')->name('event.show');
});

Route::controller(AdminController::class)->group(function () {
    Route::get('/admin/index', 'index')->name('admin.index');
    Route::get('/admin/create', 'create')->name('admin.create');
    Route::post('/admin/store', 'store')->name('admin.store');
    Route::get('/admin/edit/{id}','edit')->name('admin.edit');
    Route::post('/admin/update/{id}','update')->name('admin.update');
    Route::get('/admin/destroy/{id}','destroy')->name('admin.destroy');
    Route::get('/admin/show/{id}','show')->name('admin.show');
});

Route::resources([
    'roles' => RoleController::class,
    'users' => UserController::class,
    'products' => ProductController::class,
]);

Route::controller(PermissionController::class)->group(function () {
    Route::get('/permission/index', 'index')->name('permission.index');
    Route::get('/permission/create', 'create')->name('permission.create');
    Route::post('/permission/store', 'store')->name('permission.store');
    Route::get('/permission/edit/{id}','edit')->name('permission.edit');
    Route::post('/permission/update/{id}','update')->name('permission.update');
    Route::get('/permission/destroy/{id}','destroy')->name('permission.destroy');
    Route::get('/permission/show/{id}','show')->name('permission.show');
});

Route::controller(TeacherController::class)->group(function () {
    Route::get('/teacher/index', 'index')->name('teacher.index');
    Route::get('/teacher/create', 'create')->name('teacher.create');
    Route::post('/teacher/store', 'store')->name('teacher.store');
    Route::get('/teacher/edit/{id}','edit')->name('teacher.edit');
    Route::post('/teacher/update/{id}','update')->name('teacher.update');
    Route::get('/teacher/destroy/{id}','destroy')->name('teacher.destroy');
    Route::get('/teacher/show/{id}','show')->name('teacher.show');
});

Route::controller(StudentController::class)->group(function () {
    Route::get('/student/index', 'index')->name('student.index');
    Route::get('/student/create', 'create')->name('student.add');
    Route::post('/student/store', 'store')->name('student.store');
    Route::get('/student/edit/{id}','edit')->name('student.edit');
    Route::post('/student/update/{id}','update')->name('student.update');
    Route::get('/student/destroy/{id}','destroy')->name('student.destroy');
     Route::get('/student/show/{id}','show')->name('student.show');
});



Route::controller(SchoolclassController::class)->group(function () {
    Route::get('/school/class/view', 'index')->name('schoolclass.view');
    Route::get('/school/class/add', 'create')->name('schoolclass.add');
    Route::post('/school/class/store', 'store')->name('schoolclass.store');
    Route::get('/school/class/edit/{id}', 'edit')->name('schoolclass.edit');
    Route::post('/school/class/update/{id}', 'update')->name('schoolclass.update');
    Route::get('/school/class/show/{id}', 'show')->name('schoolclass.show');
    Route::get('/school/class/delete/{id}', 'delete')->name('schoolclass.delete');

});
Route::controller(SubjectController::class)->group(function () {
    Route::get('/school/subject/view', 'index')->name('schoolsubject.view');
    Route::get('/school/subject/add', 'create')->name('schoolsubject.add');
    Route::post('/school/subject/store', 'store')->name('schoolsubject.store');
    Route::get('/school/subject/edit/{id}', 'edit')->name('schoolsubject.edit');
    Route::get('/school/subject/show/{id}', 'show')->name('schoolsubject.show');
    Route::post('/school/subject/update/{id}', 'update')->name('schoolsubject.update');
    Route::get('/school/subject/delete/{id}', 'delete')->name('schoolsubject.delete');
});

Route::controller(FeesController::class)->group(function () {
    Route::get('/school/fee/view', 'index')->name('schoolfee.view');
    Route::get('/school/fee/add', 'create')->name('schoolfee.add');
    Route::post('/school/fee/store', 'store')->name('schoolfee.store');
    Route::get('/school/fee/edit/{id}', 'edit')->name('schoolfee.edit');
    Route::post('/school/fee/update/{id}', 'update')->name('schoolfee.update');
    Route::get('/school/fee/delete/{id}', 'delete')->name('schoolfee.delete');
    Route::get('/school/fee/show/{id}', 'show')->name('schoolfee.show');
    });
//attendance  controller
Route::controller(AttendanceController::class)->group(function () {
    Route::get('/student/attendance/view', 'index')->name('studentattendance.view');
    Route::get('/student/attendance/add', 'create')->name('studentattendance.add');
    Route::post('/student/attendance/store', 'store')->name('studentattendance.store');
    // Route::get('/student/attendance/add', 'create')->name('studentattendance.add');

   
    });


    Route::controller(AssignsubjectController::class)->group(function () {
        Route::get('/assign/subject/view', 'index')->name('assignsubject.view');
        Route::get('/assign/subject/add', 'create')->name('assignsubject.add');
        Route::post('/assign/subject/store', 'store')->name('assignsubject.store');
        Route::get('/assign/subject/edit/{id}', 'edit')->name('assignsubject.edit');
        Route::post('/assign/subject/update/{id}', 'update')->name('assignsubject.update');
        Route::get('/assign/subject/delete/{id}', 'delete')->name('assignsubject.delete');
        Route::get('/assign/subject/show/{id}', 'show')->name('assignsubject.show');
        });

        Route::controller(AssignclassController::class)->group(function () {
            Route::get('/assign/class/view', 'index')->name('assignclass.view');
            Route::get('/assign/class/add', 'create')->name('assignclass.add');
            Route::post('/assign/class/store', 'store')->name('assignclass.store');
            Route::get('/assign/class/edit/{id}', 'edit')->name('assignclass.edit');
            Route::post('/assign/class/update/{id}', 'update')->name('assignclass.update');
            Route::get('/assign/class/delete/{id}', 'delete')->name('assignclass.delete');
            Route::get('/assign/class/show/{id}', 'show')->name('assignclass.show');
            });

            //teacher assign class controllers
            Route::controller(TeacherAssignClassController::class)->group(function () {
                Route::get('/assign/teacher/class/view', 'index')->name('assignteacherclass.view');
                Route::get('/assign/teacher/add', 'create')->name('assignteacherclass.add');
                Route::post('/assign/teacher/store', 'store')->name('assignteacherclass.store');
                Route::get('/assign/teacher/edit/{id}', 'edit')->name('assignteacherclass.edit');
                Route::post('/assign/teacher/update/{id}', 'update')->name('assignteacherclass.update');
                Route::get('/assign/teacher/delete/{id}', 'delete')->name('assignteacherclass.delete');
                Route::get('/assign/teacher/show/{id}', 'show')->name('assignteacherclass.show');
                });
    
//class timetable
Route::controller(ClassTimetableController::class)->group(function () {
    Route::get('/ClassTimetable/view', 'index')->name('ClassTimetable.view');
    Route::get('/ClassTimetable/add', 'create')->name('ClassTimetable.add');
    Route::post('/ClassTimetable/store', 'store')->name('ClassTimetable.store');
    Route::get('/ClassTimetable/edit/{id}', 'edit')->name('ClassTimetable.edit');
    Route::post('/ClassTimetable/update/{id}', 'update')->name('ClassTimetable.update');
    Route::get('/ClassTimetable/delete/{id}', 'delete')->name('ClassTimetable.delete');
    Route::get('/ClassTimetable/show/{id}', 'show')->name('ClassTimetable.show');
    });
//assign assignment controller
    Route::controller(AssignassignementController::class)->group(function () {
        Route::get('/assigment/view', 'index')->name('assigment.view');
        Route::get('/assigment/add', 'create')->name('assigment.add');
        Route::post('/assigment/store', 'store')->name('assigment.store');
        Route::get('/assigment/edit/{id}', 'edit')->name('assigment.edit');
        Route::post('/assigment/update/{id}', 'update')->name('assigment.update');
        Route::get('/assigment/submit/{id}', 'submit')->name('assigment.submit');
        Route::post('/assigment/student/submit', 'submitAssignment')->name('assigment.student.submit');
        Route::get('/submit/assigment/view', 'submitAssignmentView')->name('submit.assigment.view');

        Route::get('/assigment/show/{id}', 'show')->name('assigment.show');
        Route::get('/submit/assigment/show/{id}', 'submitAssignmentShow')->name('submit.assigment.show');

        });
                
            