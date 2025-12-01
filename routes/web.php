<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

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
    return view('welcome');
});

// แสดงฟอร์ม Register
Route::get('/register', [AuthController::class, 'registerPage'])
    ->name('register');

// POST บันทึกข้อมูล
Route::post('/register', [AuthController::class, 'register'])
    ->name('registercreate');

// แสดงฟอร์ม login
Route::get('/login', [AuthController::class, 'loginPage'])
    ->name('login');

// POST ตรวจสอบ Login
Route::post('/login', [AuthController::class, 'login'])
    ->name('loginpost');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// ไปหน้า dashboard และตรวจสอบการ login ว่าเป็น admin ไหม
Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'role:admin'])->name('dashboard');

// รายการ admin ในหน้าdashboard ตรวจสอบสิทธิด้วย middleware
Route::get('/listadmin', [UserController::class, 'listadmin'])
    ->name('listadmin')
    ->middleware(['auth', 'role:admin']);

    // รายการ user ในหน้าdashboar ตรวจสอบสิทธิด้วย middleware
Route::get('/listuser', [UserController::class, 'listuser'])
    ->name('listuser')
    ->middleware(['auth', 'role:admin']);

     // รายการ banuser ในหน้าdashboar ตรวจสอบสิทธิด้วย middleware
Route::get('/listbanuser', [UserController::class, 'listbanuser'])
    ->name('listbanuser')
    ->middleware(['auth', 'role:admin']);

     // การเปลี่ยน status ของ user ตรวจสอบสิทธิด้วย middleware
Route::post('/admin/user/{id}/ChagneStatus', [UserController::class, 'ChangeStatus'])
    ->name('ChangeStatus')
    ->middleware(['auth', 'role:admin']);

    // การลบ user ตรวจสอบสิทธิด้วย middleware
Route::delete('/admin/user/{id}/delete', [UserController::class, 'deleteUser'])
    ->name('deleteUser')
    ->middleware(['auth', 'role:admin']);
