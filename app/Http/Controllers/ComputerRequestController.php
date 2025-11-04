<?php

namespace App\Http\Controllers;

use App\Models\ComputerRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class ComputerRequestController extends Controller
{
    // Список всех заявок (для таблицы)
    public function index(): JsonResponse
    {
        $items = ComputerRequest::with(['computer', 'problem', 'solution'])->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'message' => 'OK',
            'requests' => $items,
        ]);
    }

    // Создать заявку: статус 0 (Открыто), дедлайн +2 часа
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'computer_id' => 'required|integer|exists:computers,id',
            'problem_id'  => 'required|integer|exists:computer_problems,id',
        ]);

        $item = ComputerRequest::create([
            'computer_id' => $data['computer_id'],
            'problem_id'  => $data['problem_id'],
            'status'      => 0,
            'expires_at'  => Carbon::now()->addHours(2),
        ]);

        return $this->listResponse();
    }

    // Взять в работу: статус -> 1
    public function take(ComputerRequest $computerRequest): JsonResponse
    {
        if ($computerRequest->status === 0) {
            $computerRequest->update(['status' => 1]);
        }
        return $this->listResponse();
    }

    // Закрыть: требуется solution_id, статус -> 2
    public function close(Request $request, ComputerRequest $computerRequest): JsonResponse
    {
        $data = $request->validate([
            'solution_id' => 'required|integer|exists:computer_solutions,id',
        ]);

        if (in_array($computerRequest->status, [0, 1], true)) {
            $computerRequest->update([
                'solution_id' => $data['solution_id'],
                'status'      => 2,
            ]);
        }
        return $this->listResponse();
    }

    // Отменить: статус -> 3
    public function cancel(ComputerRequest $computerRequest): JsonResponse
    {
        if (in_array($computerRequest->status, [0, 1], true)) {
            $computerRequest->update(['status' => 3]);
        }
        return $this->listResponse();
    }

    private function listResponse(): JsonResponse
    {
        $items = ComputerRequest::with(['computer', 'problem', 'solution'])->orderBy('id', 'desc')->get();

        return response()->json([
            'status'   => true,
            'message'  => 'OK',
            'requests' => $items,
        ]);
    }
}
