<?php

use App\Http\Controllers\ActivityLogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\CounterController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\ProblemController;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\UserController;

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

Route::get('/', [AuthController::class, 'redirectTo'])->name('home');


Route::middleware('guest')->group(function () {
    Route::get('/counter', [CounterController::class, 'counter'])->name('counter');
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('toLogin');
    Route::get('/form', [FormController::class, 'index'])->name('form');
    Route::get('/jira-tickets', [FormController::class, 'getJiraTicketsWithEmail'])->name('form.jira');
    // Route::get('/jira-tickets-key', [FormController::class, 'getJiraTicketsWithKey'])->name('form.jira-key');
    Route::post('/form', [FormController::class, 'store'])->name('toSubmit');
    Route::put('/cancel-by-user/{id}', [FormController::class, 'userCancelToken'])->name('userCancelToken');
    Route::put('/waiting-by-user/{id}', [FormController::class, 'userWaitingToken'])->name('userWaitingToken');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/service', [ServiceController::class, 'index'])->name('service');
    Route::get('/service-detail/{id}', [ServiceController::class, 'show'])->name('service-detail');
    Route::get('/api/service/export', [\App\Http\Controllers\Api\ServiceController::class, 'exportExcel'])->name('api.service.export');
    Route::put('/service-detail/update/{session_id}', [ServiceController::class, 'update'])->name('service-detail.update');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/queue', [QueueController::class, 'index'])->name('queue');

    Route::prefix('manage-user')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('manageUser');
        Route::get('/create', [UserController::class, 'create'])->name('manageUser.create');
        Route::post('/store', [UserController::class, 'store'])->name('manageUser.store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('manageUser.edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('manageUser.update');
        Route::delete('/destroy/{id}', [UserController::class, 'destroy'])->name('manageUser.destroy');

        // filepond
        Route::post(
            '/temp-upload',
            [UserController::class, 'tempImageStore']
        )->name('manageUser.tempImageStore');

        Route::delete('/temp-delete', [UserController::class, 'tempDestroy'])->name('manageUser.tempDestroy');
    });

    Route::put('/change-password', [UserController::class, 'changePassword'])->name('changePassword');
    Route::put('/change-photo', [UserController::class, 'changePhoto'])->name('changePhoto');
    Route::delete('/delete-photo', [UserController::class, 'deletePhoto'])->name('deletePhoto');

    Route::prefix('master-data')->group(function () {
        Route::get('status', [MasterDataController::class, 'index'])->name('masterDataStatus');
        Route::get('status/create', [MasterDataController::class, 'create'])->name('masterDataStatusCreate');
        Route::post('status', [MasterDataController::class, 'store'])->name('masterDataStatusStore');
        Route::get('status/edit/{id}', [MasterDataController::class, 'edit'])->name('masterDataStatusEdit');
        Route::put('status/{id}', [MasterDataController::class, 'update'])->name('masterDataStatusUpdate');
        Route::delete('status/{id}', [MasterDataController::class, 'destroy'])->name('masterDataStatusDelete');

        Route::prefix('type')->group(function () {
            Route::get('/', [TypeController::class, 'index'])->name('masterData.type.index');
            Route::get('/create', [TypeController::class, 'create'])->name('masterData.type.create');
            Route::post('/store', [TypeController::class, 'store'])->name('masterData.type.store');
            Route::get('/edit/{id}', [TypeController::class, 'edit'])->name('masterData.type.edit');
            Route::put('/update/{id}', [TypeController::class, 'update'])->name('masterData.type.update');
            Route::delete('/delete/{id}', [TypeController::class, 'destroy'])->name('masterData.type.destroy');
        });

        Route::resource('category', CategoryController::class)->except(['show']);
        Route::resource('problems', ProblemController::class);
    });

    Route::prefix('queue-counter')->group(function () {
        Route::get('/', [CounterController::class, 'index'])->name('queue-counter');
    });

    Route::prefix('activity-log')->group(function () {
        Route::get('/', [ActivityLogController::class, 'index'])->name('activity-log');
    });

    Route::prefix('feedback')->group(function () {
        Route::get('/', [FeedbackController::class, 'index'])->name('feedback');
    });
    Route::get('/test-reverb', function () {
        $service = \App\Models\Service::latest()->first();
        if (!$service)
            return 'No service found';
        \App\Events\ServiceStatusChanged::dispatch($service);
        return 'Event Dispatched for Service ID: ' . $service->id;
    });
});
