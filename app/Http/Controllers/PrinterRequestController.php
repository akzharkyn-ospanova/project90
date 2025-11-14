<?php
namespace App\Http\Controllers;

use App\Models\PrinterRequest;
use Illuminate\Http\Request;

class PrinterRequestController extends Controller
{
    public function index()
    {
        $requests = PrinterRequest::with(['printer', 'problem', 'solution'])->orderByDesc('id')->get();

        return response()->json([
            'status' => true,
            'requests' => $requests,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'printer_id' => 'required|exists:printers,id',
            'problem_id' => 'required|exists:printer_problems,id',
        ]);

        $data['status'] = PrinterRequest::STATUS_OPEN;
        $data['solution_id'] = null; 

        PrinterRequest::create($data);

        return $this->index();
    }


    public function update(Request $request, $id)
    {
        $printerRequest = PrinterRequest::findOrFail($id);

        if ($printerRequest->status !== 0) {
            throw ValidationException::withMessages([
                'status' => ['Редактировать можно только открытые заявки.']
            ]);
        }

        $validated = $request->validate([
            'printer_id' => 'required|exists:printers,id',
            'problem_id' => 'required|exists:printer_problems,id',
        ]);

        $printerRequest->update($validated);

        return $this->refreshData();
    }

    public function takeInWork($id)
    {
        $requestModel = PrinterRequest::findOrFail($id);

        if ($requestModel->status !== 0) return response()->json(['error' => 'Заявка не открыта'], 400);

        $requestModel->update(['status' => 1]);
        return $this->index();
    }


    public function close(Request $request, $id)
    {
        $data = $request->validate([
            'solution_id' => 'required|exists:printer_solutions,id',
        ]);

        $printerRequest = PrinterRequest::findOrFail($id);
        $printerRequest->update([
            'status' => 2, 
            'solution_id' => $data['solution_id']
        ]);

        $requests = PrinterRequest::with(['printer', 'problem', 'solution'])->orderByDesc('id')->get();

        return response()->json([
            'status' => true,
            'requests' => $requests
        ]);
    }



    public function cancel($id)
    {
        $request = PrinterRequest::findOrFail($id);
        $request->update(['status' => 3]); 

        $requests = PrinterRequest::with(['printer', 'problem', 'solution'])->orderByDesc('id')->get();

        return response()->json(['requests' => $requests]);
    }

}
