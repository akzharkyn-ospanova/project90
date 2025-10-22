<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConditionerProblemRequest;
use App\Models\ConditionerProblem;
use Illuminate\Http\JsonResponse;

class ConditionerProblemController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->getResponse();
    }

    public function store(ConditionerProblemRequest $request): JsonResponse
    {
        $request->validated();

        ConditionerProblem::create([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return $this->getResponse();
    }

    public function update(ConditionerProblemRequest $request, $id): JsonResponse
    {
        $request->validated();

        $problem = ConditionerProblem::find($id);

        if (!$problem) {
            return response()->json(['message' => 'Проблема не найдена'], 404);
        }

        $problem->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return $this->getResponse();
    }

    public function softDelete($id): JsonResponse
    {
        $problem = ConditionerProblem::find($id);

        if (!$problem) {
            return response()->json(['message' => 'Проблема не найдена'], 404);
        }

        $problem->is_deleted = true;
        $problem->save();

        return $this->getResponse();
    }

    private function getResponse(): JsonResponse
    {
        $problems = ConditionerProblem::where('is_deleted', false)->get();

        return response()->json([
            'status' => true,
            'message' => "Success",
            'conditionerProblems' => $problems
        ]);
    }
}
