<?php

namespace App\Http\Controllers;

use App\Http\Requests\PrinterSolutionsRequest;
use App\Models\PrinterSolutions;

class PrinterSolutionsController extends Controller
{
    public function index()
    {
        return PrinterSolutions::with('problem')->get();
    }

    public function store(PrinterSolutionsRequest $request)
    {
        $solution = PrinterSolutions::create($request->validated());
        return response()->json($solution->load('problem'), 201);
    }

    public function update(PrinterSolutionsRequest $request, $id)
    {
        $solution = PrinterSolutions::findOrFail($id);
        $solution->update($request->validated());
        return response()->json($solution->load('problem'));
    }
}
