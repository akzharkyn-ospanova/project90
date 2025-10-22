<?php

namespace App\Http\Controllers;

use App\Models\PhoneProblem;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\PhoneProblemRequest;

class PhoneProblemController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->getResponse();
    }

    private function getResponse(): JsonResponse
    {
        $problems = PhoneProblem::all();

        return response()->json(data: [
            'status' => true,
            'message' => 'Успешно',
            'problems' => $problems
        ]);
    }

    public function store(PhoneProblemRequest $request): JsonResponse
    {
        PhoneProblem::create($request->validated());

        return $this->getResponse();
    }

    public function update(PhoneProblemRequest $request, PhoneProblem $problem): JsonResponse
    {
        $problem->update($request->validated());

        return $this->getResponse();
    }
}
