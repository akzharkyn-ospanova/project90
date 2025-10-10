<?php

use App\Http\Controllers\DeviceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Здесь регистрируем API маршруты для устройств (Devices).
|
*/
/*Route::get('/all', function () {
    return response()->json([
        [
            'id' => 1,
            'status' => 'active',
            'system_id' => '12345',
            'address' => 'Абая, 24',
            'serial_number' => 'S12345',
            'created_at' => "2025-08-30 15:01",
            'updated_at' => "2025-08-30 15:01",
        ],
    ]);
});*/


Route::get('/all', [DeviceController::class, 'index']);
Route::post('/create', [DeviceController::class, 'store']); 
Route::post('/update', [DeviceController::class, 'update']);
Route::post('/deactivate', [DeviceController::class, 'deactivate']);



