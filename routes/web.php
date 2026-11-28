<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\apicontroller;
use App\Models\addtrainer;
use App\Models\addequipment;
use App\Models\package;
use App\Models\addattendance;
use App\Models\addmember;



//admin
Route::get('/', function () {
    return view('home');
});
//home
Route::get('/', [apicontroller::class, 'home'])->name('home');

Route::view('/trainerlogin', 'trainerlogin')->name('trainerlogin');


Route::post('/trainer/login', [apicontroller::class, 'trainerlogin'])
    ->middleware('throttle:5,1')
    ->name('trainer.login');


//Route::view('/1trainerdashboard', '1trainerdashboard')->name('1trainerdashboard');

Route::view('/trainerdashboard', 'trainerdashboard')
    ->name('trainerdashboard');

Route::view('/addtrainer', 'addtrainer')->name('addtrainer'); 
Route::post('/addtrainer1', [apicontroller::class, 'addtrainerpost'])
    ->name('addtrainer.store');

Route::get('/viewtrainer', [apicontroller::class, 'viewtrainer'])
    ->name('viewtrainer');
Route::view('/approvetrainer', 'approvetrainer')->name('approvetrainer');

Route::get('/trainershift', [apicontroller::class, 'trainershift'])
    ->name('trainershift');
Route::view('/packagedashboard', 'packagedashboard')
    ->name('packagedashboard');
Route::view('/addpackage', 'addpackage')->name('addpackage');


Route::post('/addpackage', [apicontroller::class, 'storePackage'])
    ->name('addpackage.store');
Route::get('/viewpackage', [apicontroller::class, 'viewpackage'])
    ->name('viewpackage');

Route::view('/equipment', 'equipmenet')
    ->name('equipment');

Route::view('/addequipmentform', 'addequipment')
    ->name('addequipment');
Route::post('/addequipment', [apicontroller::class, 'addequipment'])
    ->name('addequipment.store');
Route::get('/viewequipment', [apicontroller::class, 'viewequipment'])
    ->name('viewequipment');

Route::view('/memberdashboard', 'memberdashboard')
    ->name('memberdashboard');
 Route::view('/addmember', 'addmember')->name('addmember');
Route::get('/addmember', [apicontroller::class, 'createMember'])
    ->name('addmember');

Route::post('/addmember', [apicontroller::class, 'storeMember'])
    ->name('addmember.store');
Route::get('/viewmember', [apicontroller::class, 'viewmember'])
    ->name('viewmember');

Route::get('/memberpackage', [apicontroller::class, 'memberpackage'])
    ->name('memberpackage');

Route::view('/attendancedashboard', 'attendancedashboard')
    ->name('attendancedashboard');
 Route::get('/addattendance', [apicontroller::class, 'addattendance'])
    ->name('addattendance');

Route::post('/addattendance', [apicontroller::class, 'storeAttendance'])
    ->name('addattendance.store');
Route::get('/viewattendance', [apicontroller::class, 'viewattendance'])
    ->name('viewattendance');

Route::get('/viewattendance/{id}', [apicontroller::class, 'memberAttendance'])
    ->whereNumber('id')
    ->name('attendance.member');
//trainer
Route::get('/trainer/members', [apicontroller::class, 'trainerMembers'])
    ->middleware('auth:trainer')
    ->name('trainer.members');

//my member
Route::get('/trainer/my-members', [apicontroller::class, 'myMembers'])
    ->middleware('auth:trainer')
    ->name('trainer.my-members');
//take attendance
Route::middleware('auth:trainer')->group(function () {
    Route::get('/trainer/attendance', [apicontroller::class, 'trainerAttendance'])
        ->name('trainer.attendance');

Route::post('/trainer/attendance', [apicontroller::class, 'storeTrainerAttendance'])
        ->name('trainer.attendance.store');
});
//view attendance
Route::middleware('auth:trainer')->group(function () {
    Route::get('/trainer/viewattendance', [apicontroller::class, 'trainerViewAttendance'])
        ->name('trainer.viewattendance');

Route::get('/trainer/viewattendance/{id}', [apicontroller::class, 'trainerMemberAttendance'])
        ->whereNumber('id')
        ->name('trainer.attendance.member');
});
//packagelist for trainer
Route::get('/trainer/packages', [apicontroller::class, 'trainerPackageList'])
    ->middleware('auth:trainer')
    ->name('trainer.packages');
//equipment list for trainer
Route::get('/trainer/equipment', [apicontroller::class, 'trainerEquipmentList'])
    ->middleware('auth:trainer')
    ->name('trainer.equipment');

    //memberlogin
    Route::view('/memberlogin', 'memberlogin')
    ->name('memberlogin');

Route::post('/member/login', [apicontroller::class, 'memberlogin'])
    ->middleware('throttle:5,1')
    ->name('member.login');

Route::view('/member/home', '1memberdashboard')
    ->middleware('auth:member')
    ->name('member.home');

Route::post('/member/logout', [apicontroller::class, 'logout'])
    ->middleware('auth:member')
    ->name('member.logout');
// a member to view  packages
Route::get('/member/packages', [apicontroller::class, 'memberPackages'])
    ->middleware('auth:member')
    ->name('member.packages');
//a member to view equipment
Route::get('/member/equipment', [apicontroller::class, 'memberEquipment'])
    ->middleware('auth:member')
    ->name('member.equipment');
//a member to view trainers
Route::get('/member/trainers', [apicontroller::class, 'memberTrainers'])
    ->middleware('auth:member')
    ->name('member.trainers');
//a member to view attendance
Route::get('/member/attendance', [apicontroller::class, 'memberAttendanceHistory'])
    ->middleware('auth:member')
    ->name('member.attendance');

//admin login
Route::view('/adminlogin', 'adminlogin')
    ->name('adminlogin');

Route::post('/admin/login', [apicontroller::class, 'adminlogin'])
    ->middleware('throttle:5,1')
    ->name('admin.login');

Route::view('/admin/dashboard', 'admindashboard')
    ->middleware('auth:admin')
    ->name('admin.dashboard');

Route::post('/admin/logout', [apicontroller::class, 'adminlogout'])
    ->middleware('auth:admin')
    ->name('admin.logout');
//approve trainer
Route::view('/trainersignup', 'trainersignup')
    ->name('trainer.signup');

Route::post('/trainersignup', [apicontroller::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('trainer.signup.store');

Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/trainers/pending', [apicontroller::class, 'index'])
        ->name('admin.trainers.pending');

    Route::post('/admin/trainers/{id}/approve', [apicontroller::class, 'approve'])
        ->whereNumber('id')
        ->name('admin.trainers.approve');
});
//edit and delete trainer
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/trainers/{id}/edit', [apicontroller::class, 'editTrainer'])
        ->whereNumber('id')
        ->name('admin.trainers.edit');

    Route::put('/admin/trainers/{id}', [apicontroller::class, 'updateTrainer'])
        ->whereNumber('id')
        ->name('admin.trainers.update');

    Route::delete('/admin/trainers/{id}', [apicontroller::class, 'deleteTrainer'])
        ->whereNumber('id')
        ->name('admin.trainers.destroy');
});

//edit and delete package
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/packages/{id}/edit', [apicontroller::class, 'editPackage'])
        ->whereNumber('id')
        ->name('admin.packages.edit');

    Route::put('/admin/packages/{id}', [apicontroller::class, 'updatePackage'])
        ->whereNumber('id')
        ->name('admin.packages.update');

    Route::delete('/admin/packages/{id}', [apicontroller::class, 'deletePackage'])
        ->whereNumber('id')
        ->name('admin.packages.destroy');
});
//edit and delete member
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/members/{id}/edit', [apicontroller::class, 'editMember'])
        ->whereNumber('id')
        ->name('admin.members.edit');

    Route::put('/admin/members/{id}', [apicontroller::class, 'updateMember'])
        ->whereNumber('id')
        ->name('admin.members.update');

    Route::delete('/admin/members/{id}', [apicontroller::class, 'deleteMember'])
        ->whereNumber('id')
        ->name('admin.members.destroy');
});
//edit and delete equipment
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/equipment/{id}/edit', [apicontroller::class, 'editEquipment'])
        ->whereNumber('id')
        ->name('admin.equipment.edit');

    Route::put('/admin/equipment/{id}', [apicontroller::class, 'updateEquipment'])
        ->whereNumber('id')
        ->name('admin.equipment.update');

    Route::delete('/admin/equipment/{id}', [apicontroller::class, 'deleteEquipment'])
        ->whereNumber('id')
        ->name('admin.equipment.destroy');
});
//about us
Route::get('/aboutus', [apicontroller::class, 'aboutus'])
    ->name('aboutus');
//admin dashboard
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/dashboard', [apicontroller::class, 'index2'])
        ->name('admin.dashboard');

    Route::get('/admin/dashboard/stats', [apicontroller::class, 'stats'])
        ->name('admin.dashboard.stats');
});
Route::post('/admin/login', [apicontroller::class, 'adminlogin1'])
    ->middleware('throttle:5,1')
    ->name('admin.login');

Route::get('/admin/dashboard', [apicontroller::class, 'index2'])
    ->middleware('auth:admin')
    ->name('admin.dashboard');
//trainer dashboard
Route::middleware('auth:trainer')->group(function () {
    Route::get('/trainer/dashboard', [apicontroller::class, 'index3'])
        ->name('1trainerdashboard');

    Route::get('/trainer/dashboard/stats', [apicontroller::class, 'stats1'])
        ->name('trainer.dashboard.stats');
});
//logout trainer
Route::post('/trainer/logout', [apicontroller::class, 'logouttrainer'])
    ->middleware('auth:trainer')
    ->name('trainer.logout');
//member dashboard
Route::middleware('auth:member')->group(function () {
    Route::get('/member/home', [apicontroller::class, 'memberDashboard'])
        ->name('member.home');

    Route::get('/member/dashboard/stats', [apicontroller::class, 'memberDashboardStats'])
        ->name('member.dashboard.stats');
});