<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\user\DashboardController as UserDashboard;

// Route::get('/', function () {
//     return view('welcome');
// });



// tampilan
Route::get('/login', [AuthController::class, 'index'])->name('login')->middleware('guest');
Route::get('/register', [AuthController::class, 'register'])->name('register')->middleware('guest');

// prosess
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.authenticate');
Route::post('/register', [AuthController::class, 'store'])->name('register.store');
Route::get('logout', [AuthController::class, 'logout'])->name('logout');



Route::middleware('auth:admin')
    ->prefix("/admin")
    ->name("admin.")
    ->group(function () {
        Route::get('/home', [DashboardController::class, 'index'])->name('dashboard.index');

        Route::resource('event', EventController::class);

        Route::resource('coupon', CouponController::class);

        Route::controller(RegistrationController::class)
            ->name('registration.')
            ->prefix('/registration')
            ->group(function () {
                Route::put("/rejected/{registration}", "rejected")->name("rejected");
                Route::put("/approved/{registration}", "approved")->name("approved");
                Route::delete("/destroy/{registration}", "destroy")->name("destroy");
            });
    });

Route::middleware('auth:pengguna')
    ->group(function () {
        Route::get('/pengguna/home', [UserDashboard::class, 'index'])->name('pengguna.index');

        Route::get('/pengguna/detail/{slug}', [UserDashboard::class, 'detail'])->name('pengguna.detail');

        Route::get('/pengguna/payment/{registration}', [UserDashboard::class, 'payment'])->name('pengguna.payment');

        Route::post('/daftar', [UserDashboard::class, 'daftar'])->name('daftar.event');

        Route::post('/pay/{registration}', [UserDashboard::class, 'pay'])->name('pay');

        Route::get('pengguna/history', [UserDashboard::class, 'history'])->name('pengguna.history');
    });
