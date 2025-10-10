<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeviceRequest;
use App\Models\Device;
use Illuminate\Http\JsonResponse;

class DeviceController extends Controller
{
    public function index(): JsonResponse 
    {
        return $this->getResponse();
    }

    public function store(DeviceRequest $request): JsonResponse
    {
        $request->validated();

        Device::create([
            'status' => $request->status,
            'system_id' => $request->system_id,
            'address' => $request->address,
            'serial_number' => $request->serial_number,
            'created_at' => $request->created_at,
            'updated_at' => $request->updated_at
        ]);

        return $this->getResponse();
    }

    public function update(DeviceRequest $request): JsonResponse
    {
        $request->validated();

        $device = Device::find($request->id);
        if ($device) {
            $device->update([
                'status' => $request->status,
                'system_id' => $request->system_id,
                'address' => $request->address,
                'serial_number' => $request->serial_number,
                'created_at' => $request->created_at,
                'updated_at' => $request->updated_at
            ]);
        }

        return $this->getResponse();
    }

    // исправленный метод деактивации / переключения статуса
    public function deactivate(DeviceRequest $request): JsonResponse
    {
        $request->validated();

        $device = Device::find($request->id);
        if ($device) {
            $device->update([
                'status' => $device->status ? 0 : 1, // переключаем 1 ↔ 0
            ]);
        }

        return $this->getResponse();
    }

    private function getResponse(): JsonResponse
    {
        $devices = Device::all(); 
        return response()->json([
            'status' => true,
            'message' => "Success",
            'devices' => $devices
        ]);
    }
}
