<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ReportPublicController;
use App\Http\Controllers\ITSupportController;
use App\Http\Controllers\ReportDetailController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ChartController;
use App\Http\Controllers\SignatureController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SuperadminController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\ItemController;

// =======================
// ✅ PUBLIC ROUTES
// =======================

// Welcome & Master Layout
Route::get('/laravel', fn () => view('welcome'))->name('welcome.view');
Route::get('/master', fn () => view('master'))->name('master.view');

// Authentication
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.custom');

// Landing Page & Public Reports
Route::get('/', [ReportPublicController::class, 'landing'])->name('report.public');
Route::get('/layanan-it', [ReportPublicController::class, 'create'])->name('lapor.create');
Route::post('/lapor', [ReportPublicController::class, 'store'])->name('lapor.store');
Route::get('/lapor/{id}', [ReportPublicController::class, 'show'])->name('lapor.show');

// Report Tracking
Route::get('/track', [ReportPublicController::class, 'trackForm'])->name('report.track.form');
Route::get('/track/result', [ReportPublicController::class, 'trackResult'])->name('report.track');
Route::get('/cek-laporan', [ReportPublicController::class, 'showCheckForm'])->name('report.check');
Route::post('/cek-laporan', [ReportPublicController::class, 'processCheck']);

// Signature Upload
Route::post('/report/{id}/signature', [ReportPublicController::class, 'uploadSignature'])->name('report.uploadSignature');

// Accept Report (requires auth)
Route::post('/lapor/{id}/accept', [ReportPublicController::class, 'accept'])
    ->middleware('auth')
    ->name('lapor.accept');

// =======================
// ✅ PROTECTED ROUTES (LOGIN REQUIRED)
// =======================
Route::middleware(['auth'])->group(function () {
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // Chart Data APIs
    Route::get('/reports/data', [ChartController::class, 'getReportsData'])->name('reports.data');
    Route::get('/chart/widgets', [ChartController::class, 'getWidgetsData'])->name('chart.widgets');

    // ✅ SUPERADMIN ROUTES
    Route::middleware(['role:superadmin'])->group(function () {
        Route::get('/dashboard-superadmin', fn () => view('dashboard.superadmin'))->name('dashboard.superadmin');
        
        // User Registration (Superadmin Only)
        Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
        Route::post('/register', [RegisterController::class, 'customRegister'])->name('register.custom');
        
        // Charts & Analytics
        Route::get('/chart/perangkat', [ChartController::class, 'index'])->name('chart.perangkat');
        Route::get('/reports/charts', [ChartController::class, 'getChartData'])->name('reports.charts');
        Route::post('/reports/comparison', [ChartController::class, 'getComparisonData'])->name('reports.comparison');
        Route::get('/reports/export', [ChartController::class, 'exportData'])->name('reports.export');
        Route::get('/reports/realtime-stats', [ChartController::class, 'getRealTimeStats'])->name('reports.realtime-stats');
        Route::get('/chart/superadmin', [ChartController::class, 'superadminCharts'])->name('chart.superadmin');
        
        // Superadmin Dashboard & Reports
        Route::get('/superadmin', [SuperadminController::class, 'index'])->name('superadmin.dashboard');
        Route::get('/superadmin/reports', [SuperadminController::class, 'showReports'])->name('superadmin.reports');
        Route::get('/superadmin/report/{id}', [SuperadminController::class, 'showReport'])->name('superadmin.report.show');
        Route::post('/superadmin/report/{id}/accept', [SuperadminController::class, 'acceptReport'])->name('superadmin.report.accept');
        Route::post('/superadmin/report/{report}/signature', [SuperadminController::class, 'storeSignature'])->name('superadmin.signature.store');
        
        // Document Generation
        Route::get('/superadmin/report/{id}/surat-tugas', [SuperadminController::class, 'generateSuratTugas'])->name('superadmin.surat-tugas');
        Route::get('/superadmin/report/{id}/form-pemeriksaan', [SuperadminController::class, 'showFormPemeriksaan'])->name('superadmin.report.form-pemeriksaan');
        Route::get('/superadmin/report/{id}/surat-pemeriksaan', [SuperadminController::class, 'generateSuratPemeriksaan'])->name('superadmin.report.surat-pemeriksaan');
        Route::put('/superadmin/report/{id}/inspection-data', [SuperadminController::class, 'storeInspectionData'])->name('superadmin.report.store-inspection');
        
        // Data Management
        Route::get('/manage-data', [SuperadminController::class, 'manageData'])->name('superadmin.manage.data');
        Route::get('/manage-categories', [SuperadminController::class, 'manageCategories'])->name('superadmin.manage.categories');
        Route::get('/manage-branches', [SuperadminController::class, 'manageBranches'])->name('superadmin.manage.branches');
        
        // Category CRUD
        Route::post('/category/store', [SuperadminController::class, 'storeCategory'])->name('superadmin.category.store');
        Route::put('/category/{id}/update', [SuperadminController::class, 'updateCategory'])->name('superadmin.category.update');
        Route::delete('/category/{id}/delete', [SuperadminController::class, 'deleteCategory'])->name('superadmin.category.delete');
        
        // Branch CRUD
        Route::post('/branch/store', [SuperadminController::class, 'storeBranch'])->name('superadmin.branch.store');
        Route::put('/branch/{id}/update', [SuperadminController::class, 'updateBranch'])->name('superadmin.branch.update');
        Route::delete('/branch/{id}/delete', [SuperadminController::class, 'deleteBranch'])->name('superadmin.branch.delete');
        
        // Asset Management
        Route::group(['prefix' => 'assets', 'as' => 'superadmin.assets.'], function () {
            Route::get('/', [AssetController::class, 'index'])->name('index');
            Route::get('/create', [AssetController::class, 'create'])->name('create');
            Route::post('/', [AssetController::class, 'store'])->name('store');
            Route::get('/{id}', [AssetController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [AssetController::class, 'edit'])->name('edit');
            Route::put('/{id}', [AssetController::class, 'update'])->name('update');
            Route::delete('/{id}', [AssetController::class, 'destroy'])->name('destroy');
            Route::get('/{id}/label', [AssetController::class, 'generateLabel'])->name('label');
            Route::get('/report/generate', [AssetController::class, 'report'])->name('report');
            Route::get('/export/csv', [AssetController::class, 'export'])->name('export');
        });
        
        // Items Management
        Route::group(['prefix' => 'items', 'as' => 'superadmin.items.'], function () {
            Route::get('/', [ItemController::class, 'index'])->name('index');
            Route::get('/create', [ItemController::class, 'create'])->name('create');
            Route::post('/', [ItemController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [ItemController::class, 'edit'])->name('edit');
            Route::put('/{id}', [ItemController::class, 'update'])->name('update');
            Route::delete('/{id}', [ItemController::class, 'destroy'])->name('destroy');
        });
        
        // User Management
        Route::resource('user', UserController::class);
        Route::get('/superadmin/users', [UserController::class, 'index'])->name('superadmin.users');
        
        // Phone Tracking
        Route::get('/phone-tracking', [DashboardController::class, 'phoneTracking'])->name('phone.tracking');
        Route::get('/phone-tracking/{phone}', [DashboardController::class, 'phoneDetail'])->name('phone.detail');
        
        // Test Route
        Route::get('/test-chart', function() {
            try {
                return response()->json([
                    'message' => 'Chart routes are working',
                    'timestamp' => now(),
                    'test_data' => [
                        'locations' => \App\Models\Location::count(),
                        'items' => \App\Models\Item::count(),
                        'reports' => \App\Models\Report::count()
                    ],
                    'database_connection' => 'OK'
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Database connection failed',
                    'message' => $e->getMessage()
                ], 500);
            }
        });
    });

    // ✅ IT SUPPORT ROUTES
    Route::middleware(['role:it_supp'])->group(function () {
        Route::get('/dashboard-it', fn () => redirect()->route('it.reports'))->name('dashboard.it');
        
        // IT Support Charts
        Route::get('/chart/itsupport', [ChartController::class, 'itSupportCharts'])->name('chart.itsupport');
        Route::get('/itsupport/charts', [ChartController::class, 'getITSupportChartData'])->name('itsupport.charts');
        Route::get('/itsupport/export', [ChartController::class, 'exportData'])->name('itsupport.export');
        
        // IT Support Reports (Legacy Routes)
        Route::get('/reports', [ITSupportController::class, 'showReports'])->name('it_support.reports');
        Route::get('/reportss', [ITSupportController::class, 'showReports'])->name('it.reports');
        Route::get('/report/{id}/surat', [ITSupportController::class, 'generateSuratTugas'])->name('report.surat');
        Route::post('/report/{id}/pindah-divisi', [ITSupportController::class, 'pindahDivisi'])->name('report.pindahDivisi');
        Route::get('/report/{id}/detail', [ReportController::class, 'detail'])->name('report.detail');
        Route::get('/report-detail/{id}/edit', [ReportDetailController::class, 'edit'])->name('report_detail.edit');
        Route::put('/report-detail/{id}', [ReportDetailController::class, 'update'])->name('report_detail.update');
        Route::delete('/report/detail/{id}', [ReportDetailController::class, 'destroy'])->name('report_detail.destroy');
        Route::post('/report/{id}/next-day', [ITSupportController::class, 'nextDay'])->name('report.nextDay');
        Route::get('/report/{id}/surat-pemeriksaan', [ITSupportController::class, 'generateSuratPemeriksaan'])->name('report.surat-pemeriksaan');
        Route::put('/report/{id}/inspection', [ITSupportController::class, 'updateInspectionData'])->name('report.update-inspection');
        
        // Item Management in Reports
        Route::post('/report/{report_id}/items', [ITSupportController::class, 'addItemToReport'])->name('report.add-item');
        Route::put('/report/{report_id}/items/{detail_id}', [ITSupportController::class, 'updateReportItem'])->name('report.update-item');
        Route::delete('/report/{report_id}/items/{detail_id}', [ITSupportController::class, 'removeItemFromReport'])->name('report.remove-item');
    });

    // ✅ IT SUPPORT ROUTES WITH PREFIX
    Route::middleware(['auth', 'role:it_supp'])->prefix('it')->name('it.')->group(function () {
        Route::get('/reports', [ITSupportController::class, 'showReports'])->name('reports');
        Route::get('/report/{id}', [ReportController::class, 'show'])->name('show');
        Route::post('/report/{id}/accept', [ITSupportController::class, 'accept'])->name('accept');
        Route::get('/report/{id}/form-pemeriksaan', [ITSupportController::class, 'showFormPemeriksaan'])->name('form-pemeriksaan');
        Route::get('/report/{id}/surat', [ITSupportController::class, 'generateSuratTugas'])->name('report.surat');
        Route::post('/report/{id}/pindah-divisi', [ITSupportController::class, 'pindahDivisi'])->name('report.pindahDivisi');
        Route::get('/report/{id}/detail', [ReportController::class, 'detail'])->name('report.detail');
        Route::get('/report-detail/{id}/edit', [ReportDetailController::class, 'edit'])->name('report_detail.edit');
        Route::put('/report-detail/{id}', [ReportDetailController::class, 'update'])->name('report_detail.update');
        Route::delete('/report/detail/{id}', [ReportDetailController::class, 'destroy'])->name('report_detail.destroy');
        Route::post('/report/{id}/next-day', [ITSupportController::class, 'nextDay'])->name('report.nextDay');
        Route::get('/report/{id}/surat-pemeriksaan', [ITSupportController::class, 'generateSuratPemeriksaan'])->name('report.surat-pemeriksaan');
        Route::put('/report/{id}/inspection', [ITSupportController::class, 'updateInspectionData'])->name('report.update-inspection');
        
        // Item Management
        Route::post('/report/{report_id}/items', [ITSupportController::class, 'addItemToReport'])->name('report.add-item');
        Route::put('/report/{report_id}/items/{detail_id}', [ITSupportController::class, 'updateReportItem'])->name('report.update-item');
        Route::delete('/report/{report_id}/items/{detail_id}', [ITSupportController::class, 'removeItemFromReport'])->name('report.remove-item');
        Route::post('/reports/{id}/done', [ITSupportController::class, 'markAsDone'])->name('reports.done');
    });

    // ✅ SHARED ROUTES - Accessible by both SUPERADMIN and IT_SUPP
    Route::middleware(['role:superadmin,it_supp'])->group(function () {
        // Signature handling
        Route::post('/signature', [SignatureController::class, 'store'])->name('signature.store');
    });

    // ✅ GENERAL REPORT ROUTES
    Route::prefix('report')->name('report.')->group(function () {
        Route::get('/create', [ReportController::class, 'create'])->name('create');
        Route::post('/store', [ReportController::class, 'store'])->name('store');
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/{id}', [ReportController::class, 'show'])->name('show');

        // Report Management
        Route::post('/{id}/add-detail', [ITSupportController::class, 'addDetail'])->name('addDetail');
        Route::post('/{id}/simpan-tanggal-surat', [ITSupportController::class, 'simpanTanggalSurat'])->name('simpanTanggalSurat');
        Route::post('/{id}/forward', [ITSupportController::class, 'forward'])->name('forward');
        Route::put('/{id}/update-surat-jalan', [ReportController::class, 'updateSuratJalanDate'])->name('updateSuratJalanDate');

        // Documents & Details
        Route::get('/{id}/surat', [ITSupportController::class, 'generateSuratTugas'])->name('surat');
        Route::get('/detail/{detail_id}/edit', [ITSupportController::class, 'editDetail'])->name('detail.edit');
        Route::post('/detail/{detail_id}/update', [ITSupportController::class, 'updateDetail'])->name('detail.update');
    });

    // ✅ DASHBOARD
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user && ($user->role ?? null) === 'it_supp') {
            return redirect()->route('it.reports');
        }
        return app(\App\Http\Controllers\DashboardController::class)->index();
    })->name('dashboard');
    
    // ✅ PROFILE ROUTES
    Route::get('/profile', [UserController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
});

// =======================
// ✅ DEBUG & TEST ROUTES
// =======================
Route::middleware(['role:it_supp'])->get('/tes-role', function () {
    return 'Kamu berhasil masuk sebagai IT Support!';
});