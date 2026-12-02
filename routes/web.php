<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\TransactionController;
use App\Http\Middleware\Active;
use App\Http\Middleware\Role;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? (auth()->user()->isOwner() ? 'dashboard' : 'pos') : 'login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Owner + Staff
Route::middleware(['auth', Active::class])->group(function () {
    Route::get('/kasir', [PosController::class, 'index'])->name('pos');
    Route::post('/kasir/checkout', [PosController::class, 'checkout'])->name('checkout');
    Route::get('/riwayat', [TransactionController::class, 'history'])->name('history');
    Route::get('/transaksi/{transaction}/struk', [TransactionController::class, 'receipt'])->name('receipt');

    Route::get('/peminjaman', [RentalController::class, 'index'])->name('rentals');
    Route::post('/peminjaman/{transaction}/kembali', [RentalController::class, 'toggleReturn'])->name('rentals.return');
    Route::post('/peminjaman/{transaction}/ingatkan', [RentalController::class, 'remind'])->name('rentals.remind');

    Route::get('/akun', [AuthController::class, 'account'])->name('account');
    Route::put('/akun', [AuthController::class, 'updatePassword'])->name('account.update');
    Route::put('/akun/profil', [AuthController::class, 'updateProfile'])->name('account.profile');

    // Owner saja
    Route::middleware(Role::class . ':owner')->group(function () {
        Route::get('/dashboard', [TransactionController::class, 'dashboard'])->name('dashboard');
        Route::get('/dashboard/export', [TransactionController::class, 'export'])->name('export');
        Route::post('/transaksi/{transaction}/batal', [TransactionController::class, 'void'])->name('transactions.void');

        Route::get('/menu', [MenuController::class, 'index'])->name('menu');
        Route::post('/menu', [MenuController::class, 'store'])->name('menu.store');
        Route::put('/menu/{product}', [MenuController::class, 'update'])->name('menu.update');
        Route::delete('/menu/{product}', [MenuController::class, 'destroy'])->name('menu.destroy');

        Route::get('/staff', [StaffController::class, 'index'])->name('staff');
        Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
        Route::put('/staff/{user}', [StaffController::class, 'update'])->name('staff.update');
        Route::patch('/staff/{user}/aktif', [StaffController::class, 'toggle'])->name('staff.toggle');
        Route::delete('/staff/{user}', [StaffController::class, 'destroy'])->name('staff.destroy');

        Route::get('/pengaturan', [SettingController::class, 'edit'])->name('settings');
        Route::put('/pengaturan', [SettingController::class, 'update'])->name('settings.update');
    });
});
