<?php

use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\CounterController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\QueueLogController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/counter', [CounterController::class, 'getCounterData'])->name('api.counter');

Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

Route::middleware(['web'])->group(function () {
    Route::get('/count-remaining-inprogress', [ServiceController::class, 'getRemainingAndInProgress'])->name('api.service.get-remaining-and-inprogress');
});

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('service')->group(function () {
        Route::put('/done/{id}', [ServiceController::class, 'setStatusDone'])->name('api.service.set-status-done');
        Route::put('/take/{id}', [ServiceController::class, 'setStatusProcessing'])->name('api.service.set-status-processing');
        Route::put('/pending/{id}', [ServiceController::class, 'setStatusPending'])->name('api.service.set-status-pending');
        Route::put('/cancel/{id}', [ServiceController::class, 'setStatusCancel'])->name('api.service.set-status-cancel');
    });

    Route::prefix('datatable')->group(function () {
        Route::get('/service', [ServiceController::class, 'getServiceDataTable'])->name('api.datatable.service.get');
        Route::get('/all-service', [ServiceController::class, 'getAllServiceDataTable'])->name('api.datatable.service.get-all');
        Route::get('queue-log/{service_id}', [QueueLogController::class, 'getByServiceId'])->name('api.datatable.queue-log.get');
        Route::get('queue-log', [QueueLogController::class, 'getAll'])->name('api.datatable.queue-log.get-all');
        Route::get('feedback', [FeedbackController::class, 'getAll'])->name('api.datatable.feedback.get-all');
    });
});
