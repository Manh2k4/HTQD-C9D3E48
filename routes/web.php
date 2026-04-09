<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DongChiController;
use App\Http\Controllers\ThamKhachController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. TRANG CÔNG KHAI (Dành cho người thân thăm thân)
|--------------------------------------------------------------------------
*/
// Chỉ duy nhất trang này khách vãng lai (không đăng nhập) vào được
Route::get('/', [ThamKhachController::class, 'create'])->name('thamkhach.create');
Route::post('/tham-khach/store-public', [ThamKhachController::class, 'store'])->name('thamkhach.store_public');
Route::get('/huong-dan-quy-dinh', function () {
    return view('thamkhachs.huongdan');
})->name('thamkhach.huongdan');

/*
|--------------------------------------------------------------------------
| 2. ĐĂNG NHẬP / ĐĂNG XUẤT
|--------------------------------------------------------------------------
*/
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');


/*
|--------------------------------------------------------------------------
| 3. VÙNG NỘI BỘ (Yêu cầu Đăng nhập & là Admin [1] hoặc CanBo [2])
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:1,2'])->group(function () {

    // --- TRANG CHỦ NỘI BỘ ---
    Route::get('/dong-chis', [DongChiController::class, 'index'])->name('dongchi.index');

    // --- QUẢN LÝ TRÍCH NGANG (ĐỒNG CHÍ) ---
    Route::prefix('dong-chis')->group(function () {
        Route::get('/export', [DongChiController::class, 'export'])->name('dongchi.export');
        Route::post('/import', [DongChiController::class, 'import'])->name('dongchi.import');
        Route::get('/trash', [DongChiController::class, 'trash'])->name('dongchi.trash');
        Route::get('/create', [DongChiController::class, 'create'])->name('dongchi.create');
        Route::post('/store', [DongChiController::class, 'store'])->name('dongchi.store');

        // Thao tác với ID (Sử dụng Model Binding)
        Route::get('/{dong_chi}', [DongChiController::class, 'show'])->name('dongchi.show')->whereNumber('dong_chi');
        Route::get('/{dong_chi}/edit', [DongChiController::class, 'edit'])->name('dongchi.edit')->whereNumber('dong_chi');
        Route::put('/{dong_chi}', [DongChiController::class, 'update'])->name('dongchi.update')->whereNumber('dong_chi');
        Route::delete('/{dong_chi}', [DongChiController::class, 'destroy'])->name('dongchi.destroy')->whereNumber('dong_chi');

        // Thùng rác
        Route::patch('/{id}/restore', [DongChiController::class, 'restore'])->name('dongchi.restore')->whereNumber('id');
        Route::delete('/{id}/force-delete', [DongChiController::class, 'forceDelete'])->name('dongchi.forceDelete')->whereNumber('id');
    });

    // --- XEM DANH SÁCH THĂM KHÁCH ---
    Route::get('/admin/tham-khach', [ThamKhachController::class, 'index'])->name('thamkhach.index');
    Route::patch('/admin/tham-khach/{id}/status', [ThamKhachController::class, 'updateStatus'])->name('thamkhach.updateStatus');
    Route::get('/admin/tham-khach/{tham_khach}', [ThamKhachController::class, 'show'])->name('thamkhach.show');


    /*
    |--------------------------------------------------------------------------
    | 4. VÙNG QUẢN TRỊ CAO CẤP (Chỉ dành riêng cho ADMIN [ID 1])
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:1'])->prefix('admin/accounts')->name('admin.accounts.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::post('/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('toggleStatus');
    });
});
Route::get('/test-403', function () {
    abort(403);
});
