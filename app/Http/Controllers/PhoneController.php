<?php

namespace App\Http\Controllers;

use App\Http\Requests\PhoneRequest;
use App\Models\Phone;
use Illuminate\Http\JsonResponse;

class PhoneController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->getResponse();
    }

    private function getResponse(): JsonResponse
    {
        $phones = Phone::all();

        return response()->json(data: [
            'status' => true,
            'message' => 'Успешно',
            'phones' => $phones
        ]);
    }

    public function store(PhoneRequest $request): JsonResponse
    {
        Phone::create($request->validated());

        return $this->getResponse();
    }

    public function update(PhoneRequest $request): JsonResponse
    {
        $phone = Phone::find($request->id);
        $phone->update([
            'status' => $request->status,
            'system_id' => $request->system_id,
            'address' => $request->address,
            'serial_number' => $request->serial_number,
        ]);

        return $this->getResponse();
    }

    public function activate(PhoneRequest $request): JsonResponse
    {
        $phone = Phone::find($request->id);
        $phone->update(['status' => 1]);

        return response()->json(['status' => 1]);
    }

    public function deactivate(PhoneRequest $request): JsonResponse
    {
        $phone = Phone::find($request->id);
        $phone->update(['status' => 0]);

        return response()->json(['status' => 0]);
    }
}
