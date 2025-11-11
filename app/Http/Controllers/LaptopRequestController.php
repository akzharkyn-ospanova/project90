<?php

namespace App\Http\Controllers;

use App\Models\LaptopRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class LaptopRequestController extends Controller
{
    public function index(): JsonResponse
    {
        $items = LaptopRequest::with(['laptop', 'problem', 'solution'])->orderBy('id', 'desc')->get();
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'requests' => $items,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'laptop_id' => 'required|integer|exists:laptops,id',
            'problem_id' => 'required|integer|exists:laptop_problems,id',
        ]);

        LaptopRequest::create([
            'laptop_id' => $data['laptop_id'],
            'problem_id' => $data['problem_id'],
            'status' => 0,
            'expires_at' => Carbon::now()->addHours(2),
        ]);

        return $this->listResponse();
    }

    public function take(LaptopRequest $laptopRequest): JsonResponse
    {
        if ($laptopRequest->status === 0) {
            $laptopRequest->update(['status' => 1]);
        }
        return $this->listResponse();
    }

    public function close(Request $request, LaptopRequest $laptopRequest): JsonResponse
    {
        $data = $request->validate([
            'solution_id' => 'required|integer|exists:laptop_solutions,id',
        ]);

        if (in_array($laptopRequest->status, [0, 1], true)) {
            $laptopRequest->update([
                'solution_id' => $data['solution_id'],
                'status' => 2,
            ]);
        }
        return $this->listResponse();
    }

    public function cancel(LaptopRequest $laptopRequest): JsonResponse
    {
        if (in_array($laptopRequest->status, [0, 1], true)) {
            $laptopRequest->update(['status' => 3]);
        }
        return $this->listResponse();
    }

    private function listResponse(): JsonResponse
    {
        $items = LaptopRequest::with(['laptop', 'problem', 'solution'])->orderBy('id', 'desc')->get();
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'requests' => $items,
        ]);
    }
}


