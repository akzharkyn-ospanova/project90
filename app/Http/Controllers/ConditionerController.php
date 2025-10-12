<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConditionerRequest;
use App\Models\Conditioner;
use Illuminate\Http\JsonResponse;

class ConditionerController extends Controller
{
    public function index(): JsonResponse 
    {
        return $this->getResponse();
    }

    public function store(ConditionerRequest $request): JsonResponse
    {
        $request->validated();

        Conditioner::create([
            'status' => $request->status,
            'system_id' => $request->system_id,
            'address' => $request->address,
            'serial_number' => $request->serial_number,
        ]);

        return $this->getResponse();
    }
    public function update(ConditionerRequest $request, $id): JsonResponse
    {
        $request->validated();

        $conditioner = Conditioner::find($id);

        if (!$conditioner) {
            return response()->json(['message' => 'Device not found'], 404);
        }

        $conditioner->update([
            'status' => $request->status,
            'system_id' => $request->system_id,
            'address' => $request->address,
            'serial_number' => $request->serial_number,
        ]);

        return $this->getResponse();
    }


    public function deactivate(ConditionerRequest $request): JsonResponse
    {
        $request->validated();

        $conditioner = Conditioner::find($request->id);
        if ($conditioner) {
            $conditioner->update([
                'status' => $conditioner->status ? 0 : 1, 
            ]);
        }

        return $this->getResponse();
    }

    private function getResponse(): JsonResponse
    {
        $conditioners = Conditioner::all(); 
        return response()->json([
            'status' => true,
            'message' => "Success",
            'conditioners' => $conditioners
        ]);
    }
}

