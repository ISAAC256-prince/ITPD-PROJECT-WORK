<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BinController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TruckController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\IotController;
use App\Http\Controllers\AdminUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('home');
})->name('home');

Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');

require __DIR__.'/auth.php';

Route::post('/api/iot/update', [IotController::class, 'update'])->name('iot.update');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/map', [DashboardController::class, 'map'])->name('map');

    Route::resource('reports', ReportController::class)->only(['index', 'create', 'store', 'show']);

    Route::middleware('role:admin,resident')->group(function () {
        Route::get('bins', [BinController::class, 'index'])->name('bins.index');
        Route::get('bins/{bin}', [BinController::class, 'show'])->whereNumber('bin')->name('bins.show');
        Route::get('trucks', [TruckController::class, 'index'])->name('trucks.index');
        Route::get('/iot/simulate', [IotController::class, 'simulate'])->name('iot.simulate');
    });

    Route::middleware('role:admin,resident,collector')->group(function () {
        Route::get('collections', [CollectionController::class, 'index'])->name('collections.index');
        Route::get('collections/{collection}', [CollectionController::class, 'show'])->whereNumber('collection')->name('collections.show');
    });

    Route::middleware('role:admin,collector')->group(function () {
        Route::patch('collections/{collection}/complete', [CollectionController::class, 'complete'])->name('collections.complete');
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('admin/users/create', [AdminUserController::class, 'create'])->name('admin.users.create');
        Route::post('admin/users', [AdminUserController::class, 'store'])->name('admin.users.store');

        Route::get('bins/create', [BinController::class, 'create'])->name('bins.create');
        Route::post('bins', [BinController::class, 'store'])->name('bins.store');
        Route::get('bins/{bin}/edit', [BinController::class, 'edit'])->whereNumber('bin')->name('bins.edit');
        Route::match(['put', 'patch'], 'bins/{bin}', [BinController::class, 'update'])->whereNumber('bin')->name('bins.update');
        Route::delete('bins/{bin}', [BinController::class, 'destroy'])->whereNumber('bin')->name('bins.destroy');

        Route::get('trucks/create', [TruckController::class, 'create'])->name('trucks.create');
        Route::post('trucks', [TruckController::class, 'store'])->name('trucks.store');
        Route::get('trucks/{truck}/edit', [TruckController::class, 'edit'])->whereNumber('truck')->name('trucks.edit');
        Route::match(['put', 'patch'], 'trucks/{truck}', [TruckController::class, 'update'])->whereNumber('truck')->name('trucks.update');
        Route::delete('trucks/{truck}', [TruckController::class, 'destroy'])->whereNumber('truck')->name('trucks.destroy');

        Route::get('collections/create', [CollectionController::class, 'create'])->name('collections.create');
        Route::post('collections', [CollectionController::class, 'store'])->name('collections.store');
        Route::delete('collections/{collection}', [CollectionController::class, 'destroy'])->name('collections.destroy');
        Route::patch('reports/{report}/status', [ReportController::class, 'updateStatus'])->name('reports.updateStatus');
        Route::delete('reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');
        Route::post('/iot/tick', [IotController::class, 'tick'])->name('iot.tick');
        Route::post('/iot/reset', [IotController::class, 'reset'])->name('iot.reset');
    });
});