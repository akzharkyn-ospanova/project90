<?php

namespace App\Http\Controllers;

use App\Models\PrinterRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PrinterRequestController extends Controller
{
    public function index()
    {
        $requests = PrinterRequest::with(['printer', 'problem', 'solution'])
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'status' => true,
            'requests' => $requests,
        ]);
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'printer_id' => 'required|exists:printers,id',
                'problem_id' => 'required|exists:printer_problems,id',
            ]);

            $data['status'] = PrinterRequest::STATUS_OPEN;
            $data['solution_id'] = null;

            PrinterRequest::create($data);

            return $this->index();
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $printerRequest = PrinterRequest::findOrFail($id);

        if ($printerRequest->status !== PrinterRequest::STATUS_OPEN) {
            throw ValidationException::withMessages([
                'status' => ['Редактировать можно только открытые заявки.']
            ]);
        }

        $validated = $request->validate([
            'printer_id' => 'required|exists:printers,id',
            'problem_id' => 'required|exists:printer_problems,id',
        ]);

        $printerRequest->update($validated);

        return $this->index();
    }

    public function takeInWork($id)
    {
        $requestModel = PrinterRequest::findOrFail($id);

        if ($requestModel->status !== PrinterRequest::STATUS_OPEN) {
            return response()->json([
                'status' => false,
                'error' => 'Заявка не открыта'
            ], 400);
        }

        $requestModel->update(['status' => PrinterRequest::STATUS_IN_WORK]);

        return $this->index();
    }

    public function close(Request $request, $id)
    {
        $data = $request->validate([
            'solution_id' => 'required|exists:printer_solutions,id',
        ]);

        $printerRequest = PrinterRequest::findOrFail($id);
        $printerRequest->update([
            'status' => PrinterRequest::STATUS_CLOSE,
            'solution_id' => $data['solution_id']
        ]);

        return $this->index();
    }

    public function cancel($id)
    {
        $printerRequest = PrinterRequest::findOrFail($id);

        $printerRequest->update(['status' => PrinterRequest::STATUS_CANCEL]);

        return $this->index();
    }
}
