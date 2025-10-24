<?php

namespace App\Http\Controllers;

use App\Http\Requests\ComputerSolutionRequest;
use App\Models\ComputerSolution;
use Illuminate\Http\JsonResponse;

class ComputerSolutionController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->response();
    }

    public function store(ComputerSolutionRequest $request): JsonResponse
    {
        ComputerSolution::create($request->validated());

        return $this->response('Создано');
    }

    public function update(ComputerSolutionRequest $request, int $id): JsonResponse
    {
        $solution = ComputerSolution::findOrFail($id);
        $solution->update($request->validated());

        return $this->response('Обновлено');
    }

    public function softDelete(int $id): JsonResponse
    {
        if ($solution = ComputerSolution::find($id)) {
            $solution->is_deleted = true;
            $solution->save();
        }

        return $this->response('Удалено');
    }
    private function response(string $message = 'Success'): JsonResponse
    {
        $solutions = ComputerSolution::query()
            ->with(['problem:id,title'])
            ->where('is_deleted', false)
            ->orderByDesc('id')
            ->get(['id', 'problem_id', 'title', 'is_deleted', 'created_at', 'updated_at']);

        return response()->json([
            'status'    => true,
            'message'   => $message,
            'solutions' => $solutions,
        ]);
    }
}
