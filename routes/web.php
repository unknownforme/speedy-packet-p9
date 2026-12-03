<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DistributionController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\CourierController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/track/{tracking_number}', [TrackingController::class, 'show'])->name('tracking.show');



Route::middleware(['auth', 'two_factor'])->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();
        $stats = [
            'total' => \App\Models\Package::where('receiver_id', $user->id)->orWhere('company_id', $user->company_id ?? 0)->count(),
            'active' => \App\Models\Package::where('receiver_id', $user->id)->orWhere('company_id', $user->company_id ?? 0)->where('current_status', '!=', 'Bezorgd')->count(),
            'delivered' => \App\Models\Package::where('receiver_id', $user->id)->orWhere('company_id', $user->company_id ?? 0)->where('current_status', 'Bezorgd')->count(),
        ];
        return view('dashboard', compact('stats'));
    })->middleware(['verified'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Package routes
    Route::resource('packages', App\Http\Controllers\PackageController::class)->only(['index', 'create', 'store', 'show']);
    Route::get('packages/qr/{package}/image', [\App\Http\Controllers\PackageController::class, 'showQrCode'])->name('packages.qr.image');
    Route::get('packages/{package}/label', [\App\Http\Controllers\PackageController::class, 'printLabel'])->name('packages.label');

    // Distribution Center routes
    Route::middleware('role:Distributiemedewerker|Admin')->group(function () {
        Route::get('/distribution', [DistributionController::class, 'index'])->name('distribution.index');
        Route::post('/distribution/scan', [DistributionController::class, 'scan'])->name('distribution.scan');
        Route::post('/distribution/update-status', [DistributionController::class, 'updateStatus'])->name('distribution.update-status');
    });

    // Courier routes
    Route::middleware('role:Koerier|Admin')->prefix('courier')->name('courier.')->group(function () {
        Route::get('/', [CourierController::class, 'index'])->name('index');
        Route::post('/scan', [CourierController::class, 'scan'])->name('scan');
        Route::get('/{package}', [CourierController::class, 'show'])->name('show');
        Route::post('/{package}/outcome', [CourierController::class, 'update'])->name('update');
    });

    // Impersonation routes
    Route::get('/impersonate/{user}', [App\Http\Controllers\ImpersonationController::class, 'start'])->name('impersonate.start');
    Route::get('/impersonate/stop', [App\Http\Controllers\ImpersonationController::class, 'stop'])->name('impersonate.stop');

    // Admin Dashboard routes
    Route::middleware('role:Admin|can_be_admin')->group(function () {
        Route::get('/admin/dashboard', [App\Http\Controllers\AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/admin/users', [App\Http\Controllers\AdminDashboardController::class, 'users'])->name('admin.users');
        Route::post('/admin/switch-role', [App\Http\Controllers\AdminDashboardController::class, 'switchRole'])->name('admin.switch_role');
        Route::post('/admin/stop-impersonation', [App\Http\Controllers\AdminDashboardController::class, 'stopImpersonation'])->name('admin.stop_impersonation');
        Route::get('/admin/companies', [App\Http\Controllers\AdminCompanyController::class, 'index'])->name('admin.companies');
    });
});

require __DIR__.'/auth.php';

// Return Management
Route::post('/packages/{package}/return', [ReturnController::class, 'store'])->name('packages.return.store');
Route::get('/packages/{package}/return-receipt', [ReturnController::class, 'downloadReceipt'])->name('packages.return.receipt');
