<?php

use Illuminate\Support\Facades\Route;

// === Контроллеры команды ===
use App\Http\Controllers\PrinterController;
use App\Http\Controllers\ConditionerController;
use App\Http\Controllers\PhoneController;
use App\Http\Controllers\PhoneProblemController;
use App\Http\Controllers\PhoneSolutionController;
use App\Http\Controllers\ComputerController;
// Проблемы для кондиционеров
use App\Http\Controllers\ConditionerProblemController;
use App\Http\Controllers\ConditionerSolutionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Общие маршруты для команды + наш функционал
*/

// --- PRINTERS ---
Route::get('/all', [PrinterController::class, 'index']);
Route::post('/create', [PrinterController::class, 'create']);
Route::patch('/edit', [PrinterController::class, 'edit']);


// --- CONDITIONERS ---
Route::resource('conditioners', ConditionerController::class)->only([
    'index',
    'store',
    'update'
]);
Route::post('conditioners/deactivate', [ConditionerController::class, 'deactivate']);

Route::resource('conditioner-problems', ConditionerProblemController::class)
    ->only(['index', 'store', 'update']);
Route::post('conditioner-problems/delete/{problem}', [ConditionerProblemController::class, 'softDelete']);


Route::resource('conditioner-solutions', ConditionerSolutionController::class)
    ->only(['index', 'store', 'update']);
Route::post('conditioner-solutions/delete/{solution}', [ConditionerSolutionController::class, 'softDelete']);


// --- PHONES ---
Route::apiResources([
    'phones' => PhoneController::class,
    'problems' => PhoneProblemController::class,
    'solutions' => PhoneSolutionController::class,
]);

Route::post('/phones/activate', [PhoneController::class, 'activate']);
Route::post('/phones/deactivate', [PhoneController::class, 'deactivate']);


// --- COMPUTERS 
Route::apiResource('computers', ComputerController::class)
    ->only(['index', 'store', 'update']);

Route::patch(
    'computers/{computer}/toggle',
    [ComputerController::class, 'deactivate']
)->name('computers.toggle');
