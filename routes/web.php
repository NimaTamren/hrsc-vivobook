<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IndoRegionController;
use App\Http\Controllers\PermitController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ApprovalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Route Dashboard Analytics
Route::get('/dashboard-v2', [App\Http\Controllers\DashboardController::class, 'sandbox'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard.v2');

// Route untuk Tombol Manual Sync
Route::post('/dashboard-v2/sync-location', [App\Http\Controllers\DashboardController::class, 'forceSyncLocation'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard.v2.sync');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

// === GROUP FITUR UTAMA (Hanya User Login) ===
Route::middleware(['auth', 'verified'])->group(function () {

    // 1. Data Pegawai
    Route::resource('employees', EmployeeController::class);
    Route::post('/employees/check-trashed', [EmployeeController::class, 'checkTrashed'])->name('employees.checkTrashed');
    Route::post('/employees/restore/{id}', [EmployeeController::class, 'restoreTrashed'])->name('employees.restoreTrashed');

    // 2. Cetak Kartu Pegawai
    Route::post('/employees/print-batch', [EmployeeController::class, 'printBatchIdCard'])->name('employees.printBatch');

    // 3. Permit System (Week 3)
    Route::get('/permits/history', [PermitController::class, 'history'])->name('permits.history');
    Route::get('/permits/scan', [PermitController::class, 'create'])->name('permits.create');
    Route::post('/permits/check-employee', [PermitController::class, 'checkEmployee'])->name('permits.check');
    Route::post('/permits', [PermitController::class, 'store'])->name('permits.store');
    Route::get('/permits/print-surat', [PermitController::class, 'print'])->name('permits.print');
    Route::post('/permits/employees-by-contractor', [PermitController::class, 'getEmployeesByContractor'])->name('permits.get_by_contractor');
    Route::get('/permits/search-employee', [PermitController::class, 'searchEmployee'])->name('permits.search');

    // 4. Transport Claim System (Dilindungi Gate 'access-claim')
    Route::middleware('can:access-claim')->group(function () {
        Route::get('/claims/create', [ClaimController::class, 'index'])->name('claims.index');
        Route::post('/claims', [ClaimController::class, 'store'])->name('claims.store');
        Route::post('/claims/check-employee', [ClaimController::class, 'checkEmployee'])->name('claims.check');
        Route::post('/claims/print-batch', [ClaimController::class, 'getBatchData'])->name('claims.print_batch');
        Route::get('/claims/suggestions', [ClaimController::class, 'searchEmployeeSuggestions'])->name('claims.suggestions');
        Route::get('/claims/record', [ClaimController::class, 'record'])->name('claims.record');
        Route::post('/claims/print-selected', [ClaimController::class, 'printSelected'])->name('claims.print_selected');
        Route::post('/claims/employees-by-contractor', [ClaimController::class, 'getEmployeesByContractor'])->name('claims.get_by_contractor');
    });

    // 5. Manage Transport Rates (NEW)
    Route::resource('rates', \App\Http\Controllers\TransportRateController::class);
    Route::put('/rates/{rate}/archive', [\App\Http\Controllers\TransportRateController::class, 'archive'])->name('rates.archive');
    Route::post('/rates/store-route', [\App\Http\Controllers\TransportRateController::class, 'storeNewRoute'])->name('rates.store_route');
    Route::delete('/rates/delete/{id}', [\App\Http\Controllers\TransportRateController::class, 'destroy'])->name('rates.delete_route');
    Route::get('/rates/document/{id}', [\App\Http\Controllers\TransportRateController::class, 'viewDocument'])->name('rates.document');

    // 6. User Management & Approval (Hanya Admin)
    Route::middleware('can:admin-only')->group(function () {
        Route::resource('users', \App\Http\Controllers\UserController::class);

        // Route Baru untuk Approval
        Route::get('/approvals', [\App\Http\Controllers\ApprovalController::class, 'index'])->name('approvals.index');
        Route::post('/approvals/process', [\App\Http\Controllers\ApprovalController::class, 'process'])->name('approvals.process');
    });
});

// Route Umum / Helper
Route::get('/employees/{id}/id-card', [EmployeeController::class, 'printIdCard'])->name('employees.printIdCard');
Route::post('/get-kabupaten', [IndoRegionController::class, 'getRegencies'])->name('get.kabupaten');
Route::post('/get-kecamatan', [IndoRegionController::class, 'getDistricts'])->name('get.kecamatan');
Route::get('/search-districts', [App\Http\Controllers\IndoRegionController::class, 'searchDistricts'])->name('search.districts');

// === ROUTE RAHASIA: BERSIHKAN CACHE SERVER ===
Route::get('/clear-cache', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        return 'SUKSES: Ingatan (Cache) server berhasil dibersihkan! Silakan kembali ke web dan Refresh.';
    } catch (\Exception $e) {
        return 'GAGAL: ' . $e->getMessage();
    }
});
