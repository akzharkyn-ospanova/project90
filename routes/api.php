<?php

use Illuminate\Support\Facades\Route;

// === Контроллеры команды ===
use App\Http\Controllers\PrinterController;
use App\Http\Controllers\ConditionerController;
use App\Http\Controllers\PhoneController;

// === Наш контроллер ===
use App\Http\Controllers\ComputerController;
// Проблемы для кондиционеров
use App\Http\Controllers\ProblemConditionerController;
use App\Http\Controllers\SolutionConditionerCon;
use App\Http\Controllers\SolutionConditionerController;
use App\Models\SolutionConditioner;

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
    'index', 'store', 'update'
]);
Route::post('conditioners/deactivate', [ConditionerController::class, 'deactivate']);

Route::resource('problem-conditioners', ProblemConditionerController::class)
    ->only(['index', 'store', 'update']);
Route::post('problem-conditioners/delete/{problem}', [ProblemConditionerController::class, 'softDelete']);


Route::resource('solution-conditioners', SolutionConditionerController::class)
    ->only(['index', 'store', 'update']);
Route::post('solution-conditioners/delete/{solution}', [SolutionConditionerController::class, 'softDelete']);


// --- PHONES ---
Route::apiResources([
    'phones' => PhoneController::class,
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
