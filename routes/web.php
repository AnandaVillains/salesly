
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});
Route::get('/pos', [POSController::class, 'index']);
Route::middleware(['role:admin'])->group(function () {
    Route::resource('products', ProductController::class);
});
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');


    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');
    // // Halaman yang boleh diakses Admin dan Kasir
    Route::middleware(['role:admin,cashier'])->group(function () {

        Route::get('/kasir', [POSController::class, 'index'])
            ->name('pos.index');

        Route::post('/kasir/transaksi', [POSController::class, 'store'])
            ->name('pos.store');

        Route::get('/kasir/struk/{transaction}', [POSController::class, 'receipt'])
            ->name('pos.receipt');
    });
    // Khusus Admin
    // Route::middleware(['role:admin'])->group(function () {

    //     Route::resource('products', ProductController::class);

    // });
    Route::resource('products', ProductController::class)
    ->middleware('auth');

});

require __DIR__.'/auth.php';
