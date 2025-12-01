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
Route::get('/register', [AuthController::class, 'registerPage'])->name('auth.register');
// POST บันทึกข้อมูล
Route::post('/register', [AuthController::class, 'register'])->name('auth.registercreate');

Route::get('/login', [AuthController::class,'loginPage'])->name('auth.login');
// POST ตรวจสอบ Login
Route::post('/login', [AuthController::class,'login'])->name('auth.loginpost');

// Logout
Route::post('/logout', [AuthController::class,'logout'])->name('auth.logout');

Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth','role:admin'])->name('admin.dashboard');

Route::get('/listadmin', [UserController::class,'index'])->name('admin.listadmin');