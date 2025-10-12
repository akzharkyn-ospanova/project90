<?php

use App\Http\Controllers\ConditionerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhoneController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Здесь регистрируем API маршруты для устройств (Devices).
|
*/



Route::resource('conditioners', ConditionerController::class)->only([
    'index', 'store', 'update'
]);

Route::post('conditioners/deactivate', [ConditionerController::class, 'deactivate']);


Route::apiResources([
    'phones' => PhoneController::class,
]);

Route::post("/phones/activate", [PhoneController::class, 'activate']);
Route::post("/phones/deactivate", [PhoneController::class, 'deactivate']);

