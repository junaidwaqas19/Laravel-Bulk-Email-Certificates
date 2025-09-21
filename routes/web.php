<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\AdminAuthController;
use App\Http\Controllers\Admin\ImportData;
use App\Http\Controllers\Admin\EventCertificateController;
use Illuminate\Support\Facades\Artisan;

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
// Route::get('/clear-cache', function() {
//     Artisan::call('cache:clear');
//     return "Cache is cleared";
// });

Route::get('/', function () {
    return view('auth.admin_auth');
});
// Route::group(function () {
    Route::controller(App\Http\Controllers\Admin\Auth\AdminAuthController::class)->group(function(){
        Route::get('admin/login', 'showLoginForm')->name('admin.login');
        Route::post('admin/login', 'login')->name('admin-login-access');
    });
Route::middleware(['admin.auth'])->group(function () {
    Route::controller(App\Http\Controllers\Admin\DashboardController::class)->group(function(){
        Route::get('admin/home', 'index' )->name('admin.home');
    });
    Route::resource('eventTemplate',App\Http\Controllers\Admin\EventTemplateController::class);
    Route::resource('eventDetail', App\Http\Controllers\Admin\EventController::class);
    Route::get('/ready-mail/toggle/{eventDetail}', [App\Http\Controllers\Admin\EventDetailController::class,'toggle'])->name('ready-mail.toggle');


    Route::get('/import-data', [ImportData::class, 'showImportData'])->name('import-data');
    Route::get('import/form', [ImportData::class, 'showImportForm'])->name('import.form');
    Route::post('import/data', [ImportData::class, 'import'])->name('import.data');
    Route::get('/show-event-record', [EventCertificateController::class, 'showEventRecord'])->name('showEventRecord');
    Route::post('/send-email/{participantId}/{eventDetailId}/', [EventCertificateController::class, 'sendEmail'])->name('send.email');

    Route::get('admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');


});



Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');





});

Route::get('/cronsStartToWorkEmailSend', function () {
    \Log::info('Cron job route executed at: ' . now());
    \Artisan::call('dailytask:sendmail');
    return true;
});

require __DIR__.'/auth.php';

// Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard.index');


Route::get('/certificates/download/{user_id}', [App\Http\Controllers\PDFCertficiationController::class, 'downloadCertficiate'])->name('certificates.download');

