<?php

namespace App\Http\Controllers;

use App\Http\Requests\PrinterProblemsRequest;
use App\Models\PrinterProblems;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PrinterProblemsController extends Controller
{
    public function index(): JsonResponse
    {
        $problems = PrinterProblems::orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'problems' => $problems,
        ]);
    }

    public function store(PrinterProblemsRequest $request): JsonResponse
    {
        $validated = $request->validated();

        PrinterProblems::create($validated);

        $problems = PrinterProblems::orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'message' => 'Поломка создана',
            'problems' => $problems,
        ]);
    }

    public function update(PrinterProblemsRequest $request, $id): JsonResponse
    {
        $validated = $request->validated();

        $problem = PrinterProblems::findOrFail($id);
        $problem->update($validated);

        $problems = PrinterProblems::orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'message' => 'Поломка обновлена',
            'problems' => $problems,
        ]);
    }
}
