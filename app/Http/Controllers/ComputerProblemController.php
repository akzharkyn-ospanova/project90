<?php

namespace App\Http\Controllers;

use App\Http\Requests\ComputerProblemRequest;
use App\Models\ComputerProblem;
use Illuminate\Http\JsonResponse;

class ComputerProblemController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->response();
    }

    public function store(ComputerProblemRequest $request): JsonResponse
    {
        ComputerProblem::create($request->validated());
        return $this->response();
    }

    public function update(ComputerProblemRequest $request, int $id): JsonResponse
    {
        $problem = ComputerProblem::findOrFail($id);
        $problem->update($request->validated());
        return $this->response();
    }

    private function response(): JsonResponse
    {
        $problems = ComputerProblem::query()
            ->where('is_deleted', false)
            ->orderBy('id')
            ->get();

        return response()->json([
            'status'   => true,
            'message'  => 'Success',
            'problems' => $problems,
        ]);
    }
}
