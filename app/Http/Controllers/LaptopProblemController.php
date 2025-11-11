<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LaptopProblem;

class LaptopProblemController extends Controller
{
    public function index()
    {
        return response()->json([
            'problems' => LaptopProblem::orderBy('id', 'desc')->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        LaptopProblem::create($validated);

        return response()->json([
            'problems' => LaptopProblem::orderBy('id', 'desc')->get()
        ]);
    }

    public function update(Request $request, $id)
    {
        $problem = LaptopProblem::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $problem->update($validated);

        return response()->json([
            'problems' => LaptopProblem::orderBy('id', 'desc')->get()
        ]);
    }
}
