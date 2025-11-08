<?php

namespace App\Http\Controllers;

use App\Models\PhoneSolution;
use App\Http\Requests\PhoneSolutionRequest;
use Illuminate\Http\JsonResponse;

class PhoneSolutionController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->getResponse();
    }

    private function getResponse(): JsonResponse
    {
        $solutions = PhoneSolution::with('problems')->get();

        return response()->json(data: [
            'status' => true,
            'message' => 'Успешно',
            'solutions' => $solutions
        ]);
    }

    public function store(PhoneSolutionRequest $request): JsonResponse
    {
        PhoneSolution::create($request->validated());

        return $this->getResponse();
    }

    public function update(PhoneSolutionRequest $request, PhoneSolution $solution): JsonResponse
    {
        $solution->update($request->validated());

        return $this->getResponse();
    }
}
