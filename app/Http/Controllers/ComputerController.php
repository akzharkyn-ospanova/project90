<?php

namespace App\Http\Controllers;

use App\Http\Requests\ComputerRequest;
use App\Models\Computer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ComputerController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->getResponse();
    }

    public function store(ComputerRequest $request): JsonResponse
    {
        $data = $request->validated();

        Computer::create([
            'status'        => 1,
            'system_id'     => $data['system_id'],
            'address'       => $data['address'],
            'serial_number' => $data['serial_number'],
        ]);

        return $this->getResponse();
    }

    // PATCH /api/computers/{computer}
    public function update(ComputerRequest $request, Computer $computer): JsonResponse
    {
        $data = $request->validated();

        $computer->update([
            'system_id'     => $data['system_id']     ?? $computer->system_id,
            'address'       => $data['address']       ?? $computer->address,
            'serial_number' => $data['serial_number'] ?? $computer->serial_number,
        ]);

        return $this->getResponse();
    }

    // PATCH /api/computers/{computer}/toggle
    public function deactivate(Request $request, Computer $computer): JsonResponse
    {
        $computer->update([
            'status' => $computer->status ? 0 : 1,
        ]);

        return $this->getResponse();
    }

    private function getResponse(): JsonResponse
    {
        return response()->json([
            'status'    => true,
            'message'   => 'Success',
            'computers' => Computer::all(),
        ]);
    }
}
