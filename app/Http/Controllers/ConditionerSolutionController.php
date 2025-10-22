<?php

namespace App\Http\Controllers;
use App\Http\Requests\ConditionerSolutionRequest;
use App\Models\ConditionerSolution;
use Illuminate\Http\JsonResponse;

class ConditionerSolutionController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->getResponse();
    }

    public function store(ConditionerSolutionRequest $request): JsonResponse
    {
        $request->validated();

        ConditionerSolution::create([
            'problem_id' => $request->problem_id,
            'title' => $request->title,
        ]);

        return $this->getResponse();
    }

    public function update(ConditionerSolutionRequest $request, $id): JsonResponse
    {
        $request->validated();

        $solution = ConditionerSolution::find($id);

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
        $solution = ConditionerSolution::find($id);

        if (!$solution) {
            return response()->json(['message' => 'Решение не найдено'], 404);
        }

        $solution->is_deleted = true;
        $solution->save();

        return $this->getResponse();
    }

    private function getResponse(): JsonResponse
{
    $solutions = ConditionerSolution::with('conditionerProblem')
        ->where('is_deleted', false)
        ->get()
        ->map(function ($solution) {
            return [
                'id' => $solution->id,
                'title' => $solution->title,
                'problem' => $solution->conditionerProblem ? $solution->conditionerProblem->title : null,
                'created_at' => $solution->created_at,
                'updated_at' => $solution->updated_at,
            ];
        });

    return response()->json([
        'status' => true,
        'solutions' => $solutions,
    ]);
}


}
