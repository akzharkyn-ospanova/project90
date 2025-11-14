<?php

use Illuminate\Support\Facades\Route;

// === Контроллеры команды ===
use App\Http\Controllers\PrinterController;
use App\Http\Controllers\PrinterProblemsController;
use App\Http\Controllers\PrinterSolutionsController;
use App\Http\Controllers\PrinterRequestController;

use App\Http\Controllers\PhoneController;
use App\Http\Controllers\PhoneProblemController;
use App\Http\Controllers\PhoneSolutionController;
use App\Http\Controllers\PhoneRequestController;
use App\Http\Controllers\ComputerController;

use App\Http\Controllers\ComputerProblemController;
use App\Http\Controllers\ComputerSolutionController;
use App\Http\Controllers\ComputerRequestController;

use App\Http\Controllers\ConditionerController;
use App\Http\Controllers\ConditionerProblemController;
use App\Http\Controllers\ConditionerSolutionController;
use App\Http\Controllers\ConditionerRequestController;

use App\Http\Controllers\LaptopController;
use App\Http\Controllers\LaptopProblemController;
use App\Http\Controllers\LaptopSolutionController;
use App\Http\Controllers\LaptopRequestController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Общие маршруты для команды + наш функционал
*/

// --- PRINTERS ---
Route::get('/printers', [PrinterController::class, 'index']);
Route::post('/create', [PrinterController::class, 'create']);
Route::patch('/edit', [PrinterController::class, 'edit']);

Route::get('/printers/problems', [PrinterProblemsController::class, 'index']);
Route::post('/printers/problems', [PrinterProblemsController::class, 'store']);
Route::put('/printers/problems/{id}', [PrinterProblemsController::class, 'update']);

Route::get('/printers/solutions', [PrinterSolutionsController::class, 'index']);
Route::post('/printers/solutions', [PrinterSolutionsController::class, 'store']);
Route::put('/printers/solutions/{id}', [PrinterSolutionsController::class, 'update']);

Route::get('/printer-requests', [PrinterRequestController::class, 'index']);
Route::post('/printer-requests', [PrinterRequestController::class, 'store']);
Route::patch('/printer-requests/{id}/take', [PrinterRequestController::class, 'takeInWork']);
Route::patch('/printer-requests/{printerRequest}/close', [PrinterRequestController::class, 'close']);
Route::patch('/printer-requests/{printerRequest}/cancel', [PrinterRequestController::class, 'cancel']);
Route::patch('/printer-requests/{id}', [PrinterRequestController::class, 'update']);

// --- CONDITIONERS ---
Route::resource('conditioners', ConditionerController::class)->only([
    'index',
    'store',
    'update'
]);
Route::post('conditioners/deactivate', [ConditionerController::class, 'deactivate']);

Route::resource('conditioner-problems', ConditionerProblemController::class)
    ->only(['index', 'store', 'update']);


Route::resource('conditioner-solutions', ConditionerSolutionController::class)
    ->only(['index', 'store', 'update']);

Route::resource('conditioner-requests', ConditionerRequestController::class)
    ->only(['index', 'store', 'update']);



// --- PHONES ---
Route::apiResources([
    'phones/problems' => PhoneProblemController::class,
    'phones/solutions' => PhoneSolutionController::class,
    'phones/requests' => PhoneRequestController::class,
    'phones' => PhoneController::class
]);

Route::post('/phones/activate', [PhoneController::class, 'activate']);
Route::post('/phones/deactivate', [PhoneController::class, 'deactivate']);

Route::post('/phones/requests/atWork', [PhoneRequestController::class, 'atWork']);
Route::post('/phones/requests/cancel/{id}', [PhoneRequestController::class, 'cancel']);
Route::post('/phones/requests/closed/{id}', [PhoneRequestController::class, 'closed']);

// --- COMPUTERS
Route::apiResource('computers', ComputerController::class)
    ->only(['index', 'store', 'update']);

Route::patch(
    'computers/{computer}/toggle',
    [ComputerController::class, 'deactivate']
)->name('computers.toggle');
Route::patch('computers/{computer}/toggle', [ComputerController::class, 'deactivate'])
    ->name('computers.toggle');

// problems
Route::resource('computer-problems', ComputerProblemController::class)
    ->only(['index', 'store', 'update']);

// solutions
Route::resource('computer-solutions', ComputerSolutionController::class)
    ->only(['index', 'store', 'update']);
Route::get('computer-requests', [ComputerRequestController::class, 'index']);
Route::post('computer-requests', [ComputerRequestController::class, 'store']);
Route::patch('computer-requests/{computerRequest}', [ComputerRequestController::class, 'update']); // <--- НОВЫЙ
Route::patch('computer-requests/{computerRequest}/take',   [ComputerRequestController::class, 'take']);
Route::patch('computer-requests/{computerRequest}/close',  [ComputerRequestController::class, 'close']);
Route::patch('computer-requests/{computerRequest}/cancel', [ComputerRequestController::class, 'cancel']);

// --- LAPTOPS ---

Route::apiResource('laptops', LaptopController::class)
    ->only(['index', 'store', 'update']);

Route::patch('laptops/{laptop}/toggle', [LaptopController::class, 'toggle'])
    ->name('laptops.toggle');

Route::get('/laptop-problems', [LaptopProblemController::class, 'index']);
Route::post('/laptop-problems', [LaptopProblemController::class, 'store']);
Route::put('/laptop-problems/{id}', [LaptopProblemController::class, 'update']);


Route::get('/laptop-solutions', [LaptopSolutionController::class, 'index']);
Route::post('/laptop-solutions', [LaptopSolutionController::class, 'store']);
Route::put('/laptop-solutions/{id}', [LaptopSolutionController::class, 'update']);

Route::apiResource('laptop-requests', LaptopRequestController::class)
    ->only(['index', 'store']);

Route::patch('laptop-requests/{laptopRequest}/take', [LaptopRequestController::class, 'take']);
Route::patch('laptop-requests/{laptopRequest}/close', [LaptopRequestController::class, 'close']);
Route::patch('laptop-requests/{laptopRequest}/cancel', [LaptopRequestController::class, 'cancel']);