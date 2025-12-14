<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;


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
})->name('welcome');
;


// web.php
Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cartpage');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
});

Route::post('/checkout', [OrderController::class, 'checkout'])
    ->middleware('auth')
    ->name('checkout');



// storepage 
Route::get('/store', [CategoryController::class, 'getstorepage'])->name('storepage');
Route::get('/store/category/{id}', [CategoryController::class, 'filterByCategory'])
    ->name('fillter.category');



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
Route::get('/admin/dashboard', [CategoryController::class, 'showDashboard'])
    ->middleware(['auth', 'role:admin'])
    ->name('dashboard');

// รายการ admin ในหน้าdashboard ตรวจสอบสิทธิด้วย middleware
Route::get('/admin/listadmin', [UserController::class, 'listadmin'])
    ->name('listadmin')
    ->middleware(['auth', 'role:admin']);

// รายการ user ในหน้าdashboar ตรวจสอบสิทธิด้วย middleware
Route::get('/admin/listuser', [UserController::class, 'listuser'])
    ->name('listuser')
    ->middleware(['auth', 'role:admin']);

// รายการ banuser ในหน้าdashboar ตรวจสอบสิทธิด้วย middleware
Route::get('/admin/listbanuser', [UserController::class, 'listbanuser'])
    ->name('listbanuser')
    ->middleware(['auth', 'role:admin']);

// การเปลี่ยน status ของ user ตรวจสอบสิทธิด้วย middleware
Route::post('/admin/user/{id}/ChangeStatus', [UserController::class, 'ChangeStatus'])
    ->name('ChangeStatus')
    ->middleware(['auth', 'role:admin']);

// หน้าแก้ไข user
Route::get('/admin/user/edit/{id}', [UserController::class, 'edit'])
    ->middleware(['auth', 'role:admin'])
    ->name('editUser');

// อัปเดต user
Route::put('/admin/user/update/{id}', [UserController::class, 'update'])
    ->middleware(['auth', 'role:admin'])
    ->name('updateUser');


// การลบ user ตรวจสอบสิทธิด้วย middleware
Route::delete('/admin/user/{id}/delete', [UserController::class, 'deleteUser'])
    ->name('deleteUser')
    ->middleware(['auth', 'role:admin']);


Route::get('/category/{id}', [CategoryController::class, 'showproduct'])
    ->middleware(['auth', 'role:admin'])
    ->name('category.products');

Route::get('/admin/createcategory', [CategoryController::class, 'create'])
    ->middleware(['auth', 'role:admin'])
    ->name('create.category');

Route::post('/admin/store', [CategoryController::class, 'store'])
    ->middleware(['auth', 'role:admin'])
    ->name('store.category');

Route::get('/category/{id}/edit', [CategoryController::class, 'edit'])
    ->middleware(['auth', 'role:admin'])
    ->name('edit.category');

Route::post('/category/{id}/update', [CategoryController::class, 'update'])
    ->middleware(['auth', 'role:admin'])
    ->name('update.category');

Route::get('/category/{id}/delete', [CategoryController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('delete.category');




Route::get('/product/create', [ProductController::class, 'create'])
    ->middleware(['auth', 'role:admin'])
    ->name('product.create');

Route::post('/product/store', [ProductController::class, 'store'])
    ->middleware(['auth', 'role:admin'])
    ->name('product.store');

Route::get('/product/{id}/edit', [ProductController::class, 'edit'])
    ->middleware(['auth', 'role:admin'])
    ->name('product.edit');

Route::put('/product/{id}', [ProductController::class, 'update'])
    ->middleware(['auth', 'role:admin'])
    ->name('product.update');

Route::delete('/product/{id}/delete', [ProductController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('product.delete');

