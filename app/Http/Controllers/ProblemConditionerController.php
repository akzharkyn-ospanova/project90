<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ProblemConditionerRequest;
use App\Models\ProblemConditioner;
use Illuminate\Http\JsonResponse;

class ProblemConditionerController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->getResponse();
    }

    public function store(ProblemConditionerRequest $request): JsonResponse
    {
        $request->validated();

        ProblemConditioner::create([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return $this->getResponse();
    }

    public function update(ProblemConditionerRequest $request, $id): JsonResponse
    {
        $request->validated();

        $problem = ProblemConditioner::find($id);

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
        $problem = ProblemConditioner::find($id);

        if (!$problem) {
            return response()->json(['message' => 'Проблема не найдена'], 404);
        }

        $problem->is_deleted = true;
        $problem->save();

        return $this->getResponse();
    }

    private function getResponse(): JsonResponse
    {
        $problems = ProblemConditioner::where('is_deleted', false)->get();

        return response()->json([
            'status' => true,
            'message' => "Success",
            'problems' => $problems
        ]);
    }
}
