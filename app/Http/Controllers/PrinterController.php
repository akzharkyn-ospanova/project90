<?php

namespace App\Http\Controllers;

use App\Http\Requests\PrinterRequest;
use App\Models\Printer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PrinterController extends Controller
{
    public function index(): JsonResponse {
        return $this->getResponse();
    }

    public function create(PrinterRequest $request): JsonResponse
    {

        $validated = $request->validated();
        Printer::create([
            'status' => $request->get('status'),
            'address' => $request->get('address'),
            'serial_number' => $request->get('serial_number'),
            'system_id' => $request->get('system_id'),
        ]);

        return $this->getResponse();
    }

    public function edit(PrinterRequest $request): JsonResponse
    {
        $validated = $request->validated();
        Printer::find($request->get('id'))->update([
            'status' => $request->get('status'),
            'address' => $request->get('address'),
            'serial_number' => $request->get('serial_number'),
            'system_id' => $request->get('system_id'),
        ]);

        return $this->getResponse();
    }

    private function getResponse()
    {
        $printers = Printer::all();

        return response()->json([
            'status' => true,
            'message' => 'Success',
            'printers' => $printers,
        ]);
    }

}
