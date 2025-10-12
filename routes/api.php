<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhoneController;

Route::apiResources([
    'phones' => PhoneController::class,
]);

Route::post("/phones/activate", [PhoneController::class, 'activate']);
Route::post("/phones/deactivate", [PhoneController::class, 'deactivate']);
