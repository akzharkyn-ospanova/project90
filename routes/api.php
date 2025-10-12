<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrinterController;
use App\Http\Controllers\ConditionerController;
use App\Http\Controllers\PhoneController;
use Illuminate\Http\Request;

Route::get('/all', [PrinterController::class, 'index']);
Route::post('/create', [PrinterController::class, 'create']);
Route::patch('/edit', [PrinterController::class, 'edit']);

Route::resource('conditioners', ConditionerController::class)->only([
    'index', 'store', 'update'
]);
Route::post('conditioners/deactivate', [ConditionerController::class, 'deactivate']);

Route::apiResources([
    'phones' => PhoneController::class,
]);
Route::post("/phones/activate", [PhoneController::class, 'activate']);
Route::post("/phones/deactivate", [PhoneController::class, 'deactivate']);
