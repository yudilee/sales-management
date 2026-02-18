<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;



Route::get('/test', function () {
    return 'Hello World';
});

Route::get('/testview', function () {
    return view('welcome');
});

Route::redirect('/', '/dashboard');
Route::redirect('/', '/dashboard');

Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/dashboard/stats', [App\Http\Controllers\HomeController::class, 'stats'])->middleware(['auth'])->name('dashboard.stats');

// 2FA Challenge Routes (Public/Guest)
Route::get('two-factor-challenge', [App\Http\Controllers\Auth\TwoFactorController::class, 'challenge'])->name('two-factor.challenge');
Route::post('two-factor-challenge', [App\Http\Controllers\Auth\TwoFactorController::class, 'verify'])->name('two-factor.verify');

Route::middleware('auth')->group(function () {
    // 2FA Management Routes (Protected)
    Route::get('two-factor/setup', [App\Http\Controllers\Auth\TwoFactorController::class, 'setup'])->name('two-factor.setup');
    Route::post('two-factor/enable', [App\Http\Controllers\Auth\TwoFactorController::class, 'enable'])->name('two-factor.enable');
    Route::post('two-factor/disable', [App\Http\Controllers\Auth\TwoFactorController::class, 'disable'])->name('two-factor.disable');

    Route::get('/transfers', [App\Http\Controllers\TransferController::class, 'index'])->name('transfers.index');
    Route::get('/company/changes', [App\Http\Controllers\CompanyController::class, 'pendingChanges'])->name('company.changes');
    // Session Management (supervisor+)
    Route::middleware('role:supervisor')->group(function () {
        Route::get('/admin/sessions', [App\Http\Controllers\SessionController::class, 'index'])->name('admin.sessions');
        Route::post('/admin/sessions/terminate/{id}', [App\Http\Controllers\SessionController::class, 'terminate'])->name('admin.sessions.terminate');
        Route::post('/admin/sessions/terminate-user/{userId}', [App\Http\Controllers\SessionController::class, 'terminateUser'])->name('admin.sessions.terminate-user');
        Route::post('/admin/sessions/terminate-all-others', [App\Http\Controllers\SessionController::class, 'terminateAllOthers'])->name('admin.sessions.terminate-all-others');
        Route::post('/admin/sessions/cleanup', [App\Http\Controllers\SessionController::class, 'cleanup'])->name('admin.sessions.cleanup');
        Route::get('/admin/activity', [App\Http\Controllers\ActivityLogController::class, 'index'])->name('admin.activity');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'changePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/search', [App\Http\Controllers\SearchController::class, 'search'])->name('search');
    Route::get('/prospects', [App\Http\Controllers\ProspectController::class, 'index'])->name('prospects.index');

    // Export Routes
    Route::get('/export/companies/{format?}', [App\Http\Controllers\ExportController::class, 'exportCompanies'])->name('export.companies');
    Route::get('/export/prospects/{format?}', [App\Http\Controllers\ExportController::class, 'exportProspects'])->name('export.prospects');
    Route::get('/export/visits/{format?}', [App\Http\Controllers\ExportController::class, 'exportVisits'])->name('export.visits');

    // Import Routes
    Route::get('/import', [App\Http\Controllers\ImportController::class, 'index'])->name('import.index');
    Route::post('/import', [App\Http\Controllers\ImportController::class, 'store'])->name('import.store');
    Route::get('/import/template', [App\Http\Controllers\ImportController::class, 'downloadTemplate'])->name('import.template');

    // Calendar Routes
    Route::get('/calendar', [App\Http\Controllers\CalendarController::class, 'index'])->name('calendar');
    Route::get('/calendar/events', [App\Http\Controllers\CalendarController::class, 'events'])->name('calendar.events');
    Route::post('/calendar/update', [App\Http\Controllers\CalendarController::class, 'update'])->name('calendar.update');
    Route::get('/calendar/feed/{token}', [App\Http\Controllers\CalendarController::class, 'feed'])->name('calendar.feed');

    // Map Routes
    Route::get('/map', [App\Http\Controllers\CalendarController::class, 'map'])->name('map');
    Route::get('/map/data', [App\Http\Controllers\CalendarController::class, 'mapData'])->name('map.data');

    // Manager Insights
    Route::get('/manager/dashboard', [App\Http\Controllers\DashboardController::class, 'insights'])->name('manager.dashboard');

    // Help Center
    Route::get('/help', [App\Http\Controllers\HelpController::class, 'index'])->name('help');

    // Company Routes
    Route::get('/company/create', [App\Http\Controllers\CompanyController::class, 'create']);
    Route::post('/company/store', [App\Http\Controllers\CompanyController::class, 'store']);
    Route::get('/company/show/{id}', [App\Http\Controllers\CompanyController::class, 'show']);
    Route::get('/company/showAddress/{id}', [App\Http\Controllers\CompanyController::class, 'showAddress']);
    Route::get('/company/approveEdit/{id}', [App\Http\Controllers\CompanyController::class, 'approveEdit']);
    Route::put('/company/updateApproveEdit', [App\Http\Controllers\CompanyController::class, 'updateApproveEdit']);
    Route::get('/company/rejectEdit/{id}', [App\Http\Controllers\CompanyController::class, 'rejectEdit']);
    Route::put('/company/updateRejectEdit', [App\Http\Controllers\CompanyController::class, 'updateRejectEdit']);

    Route::get('/company/approveTransfer/{id}', [App\Http\Controllers\CompanyController::class, 'approveTransfer']);
    Route::get('/company/approveTransfer1/{id}', [App\Http\Controllers\CompanyController::class, 'approveTransfer1']);
    Route::get('/company/approveTransfer2/{id}', [App\Http\Controllers\CompanyController::class, 'approveTransfer2']);
    Route::get('/company/rejectTransfer/{id}', [App\Http\Controllers\CompanyController::class, 'rejectTransfer']);

    // Visit Routes
    Route::get('/visits', [App\Http\Controllers\VisitController::class, 'index'])->name('visits.index');
    Route::get('/visit/show/{id}', [App\Http\Controllers\VisitController::class, 'show']);
    Route::get('/visit/changeData/{id}', [App\Http\Controllers\VisitController::class, 'changeData']);
    Route::put('/visit/updateData', [App\Http\Controllers\VisitController::class, 'updateData']);
    Route::get('/visit/addVisit/{id}', [App\Http\Controllers\VisitController::class, 'addVisit']);
    Route::put('/visit/updateVisit', [App\Http\Controllers\VisitController::class, 'updateVisit']);
    Route::get('/visit/changeNote/{id}', [App\Http\Controllers\VisitController::class, 'changeNote']);
    Route::put('/visit/updateNote', [App\Http\Controllers\VisitController::class, 'updateNote']);
    Route::get('/visit/viewPhoto/{id}', [App\Http\Controllers\VisitController::class, 'viewPhoto']);
    Route::get('/visit/viewPdf/{id}', [App\Http\Controllers\VisitController::class, 'viewPdf']);
    // Master Data
    Route::resource('branches', App\Http\Controllers\BranchController::class);
    Route::resource('products', App\Http\Controllers\ProductController::class);
    Route::resource('employees', App\Http\Controllers\EmployeeController::class);

    // Reports
    Route::get('/report/rejected', [App\Http\Controllers\ReportController::class, 'rejectedCompanies'])->name('report.rejected');
    Route::get('/report/transferable', [App\Http\Controllers\ReportController::class, 'transferableCompanies'])->name('report.transferable');
});

require __DIR__.'/auth.php';

