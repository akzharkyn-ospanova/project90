<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConditionerRequestForm;
use App\Models\ConditionerRequest;
use Illuminate\Http\JsonResponse;

class ConditionerRequestController extends Controller
{

    public function index(): JsonResponse
    {
        return $this->getResponse();
    }


    public function store(ConditionerRequestForm $request): JsonResponse
    {
        $validated = $request->validated();

        ConditionerRequest::create([
            'conditioner_id' => $validated['conditioner_id'],
            'problem_id' => $validated['problem_id'],
            'solution_id' => $validated['solution_id'] ?? null,
            'status' => $validated['status'] ?? 0, 
                'expires_at' => now()->addHours(2), 
  
        ]);

        return $this->getResponse();
    }


    public function update(ConditionerRequestForm $request, $id): JsonResponse
    {
        $validated = $request->validated();

        $requestItem = ConditionerRequest::find($id);

        if (!$requestItem) {
            return response()->json(['message' => 'Заявка не найдена']);
        }

  
        if (in_array($requestItem->status, [2, 3, 4])) {
            return response()->json([
                'status' => false,
                'message' => 'Заявка уже закрыта или отменена'
            ]);
        }

        $requestItem->update([
            'status' => $validated['status'] ?? $requestItem->status,
            'solution_id' => $validated['solution_id'] ?? $requestItem->solution_id,
        ]);

        return $this->getResponse();
    }

    private function getResponse(): JsonResponse
    {
        $requests = ConditionerRequest::with([
            'conditioner',
            'conditionerProblem',
            'conditionerSolution'
        ])->get();

        return response()->json([
            'status' => true,
            'conditioner_requests' => $requests
        ]);
    }
}
