<?php

namespace App\Http\Controllers;

use App\Models\LaptopSolution;
use Illuminate\Http\Request;

class LaptopSolutionController extends Controller
{
    public function index()
    {
         $solutions = LaptopSolution::with('laptop_problem')->get();
    return response()->json([
        'status' => true,
        'solutions' => $solutions,
    ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'laptop_problem_id' => 'required|exists:laptop_problems,id',
        ]);

        LaptopSolution::create($validated);

        return response()->json([
            'message' => 'Решение успешно добавлено',
            'solutions' => LaptopSolution::with('laptop_problem')->get()
        ]);
    }

    public function update(Request $request, $id)
    {
        $solution = LaptopSolution::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'laptop_problem_id' => 'nullable|exists:laptop_problems,id',
        ]);

        $solution->update($validated);

        return response()->json([
            'message' => 'Решение успешно обновлено',
            'solutions' => LaptopSolution::with('laptop_problem')->get()
        ]);
    }

    public function destroy($id)
    {
        LaptopSolution::findOrFail($id)->delete();

        return response()->json(['message' => 'Решение удалено']);
    }
}
