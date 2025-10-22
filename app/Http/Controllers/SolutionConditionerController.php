<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\SolutionConditionerRequest;
use App\Models\SolutionConditioner;
use Illuminate\Http\JsonResponse;

class SolutionConditionerController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->getResponse();
    }

    public function store(SolutionConditionerRequest $request): JsonResponse
    {
        $request->validated();

        SolutionConditioner::create([
            'problem_id' => $request->problem_id,
            'title' => $request->title,
        ]);

        return $this->getResponse();
    }

    public function update(SolutionConditionerRequest $request, $id): JsonResponse
    {
        $request->validated();

        $solution = SolutionConditioner::find($id);

        if (!$solution) {
            return response()->json(['message' => 'Решение не найдено'], 404);
        }

        $solution->update([
           'problem_id' => $request->problem_id ?? $solution->problem_id,
            'title' => $request->title,
        ]);

        return $this->getResponse();
    }

    public function softDelete($id): JsonResponse
    {
        $solution = SolutionConditioner::find($id);

        if (!$solution) {
            return response()->json(['message' => 'Решение не найдено'], 404);
        }

        $solution->is_deleted = true;
        $solution->save();

        return $this->getResponse();
    }

    private function getResponse(): JsonResponse
    {
         $solutions = SolutionConditioner::with('problem')
            ->where('is_deleted', false)
            ->get();

        return response()->json([
            'status' => true,
            'message' => "Success",
            'solutions' => $solutions
        ]);
    }
}
