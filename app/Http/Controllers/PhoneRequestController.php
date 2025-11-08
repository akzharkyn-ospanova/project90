<?php

namespace App\Http\Controllers;

use App\Models\PhoneRequest;
use App\Http\Requests\PhoneRequestRequest;
use App\Models\Phone;
use App\Models\PhoneProblem;
use App\Models\PhoneSolution;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PhoneRequestController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->getResponse();
    }

    private function getResponse(): JsonResponse
    {
        $phone_requests = PhoneRequest::with('phones', 'problems', 'solutions')->get();
        $phones = Phone::all();
        $problems = PhoneProblem::all();
        $solutions = PhoneSolution::all();

        return response()->json(data: [
            'status' => true,
            'message' => 'Успешно',
            'phone_requests' => $phone_requests,
            'phones' => $phones,
            'problems' => $problems,
            'solutions' => $solutions
        ]);
    }

    public function store(PhoneRequestRequest $request): JsonResponse
    {
        PhoneRequest::create(array_merge($request->validated(), [
            'status' => 0
        ]));

        return $this->getResponse();
    }

    public function update(PhoneRequestRequest $request): JsonResponse
    {
        $phone_requests = PhoneRequest::find($request->id);
        $phone_requests->update($request->validated());

        return $this->getResponse();
    }

    public function atWork(Request $request): JsonResponse
    {
        $phone_requests = PhoneRequest::find($request->id);
        $phone_requests->update([
            'status' => 1,
            'expires_at' => Carbon::now()->addHours(2)
        ]);

        return $this->getResponse();
    }

    public function closed(Request $request, PhoneRequest $phone_requests): JsonResponse
    {
        $request->validate(['solution_id' => 'required']);

        $phone_requests = PhoneRequest::find($request->id);
        $phone_requests->update([
            'solution_id' => $request->solution_id,
            'status' => 2
        ]);

        return $this->getResponse();
    }

    public function cancel(Request $request, PhoneRequest $phone_requests): JsonResponse
    {
        $phone_requests = PhoneRequest::find($request->id);
        $phone_requests->update(['status' => 3]);

        return $this->getResponse();
    }
}
