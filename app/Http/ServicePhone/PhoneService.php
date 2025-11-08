<?php

namespace App\Http\ServicePhone;

use App\Models\PhoneRequest;
use Carbon\Carbon;

class PhoneService
{
    public function checkExpiration(): void
    {
        PhoneRequest::where('expires_at', '<', Carbon::now())
            ->where('status', 1)->update(['status' => 4]);

        $noSolutionRequest = PhoneRequest::whereIn('status', [1, 4])
            ->whereNull('solution_id')->get();

        foreach ($noSolutionRequest as $request) {
            $createdRequest = PhoneRequest::where('phone_id', $request->phone_id)
                ->whereIn('status', [0, 1, 2, 3])->exists();

            if (in_array($request->status, [1, 4]) && !$createdRequest) {
                $newRequest = $request->replicate();
                $newRequest->status = 0;
                $newRequest->expires_at = now()->addHours(2);
                $newRequest->solution_id = null;
                unset($newRequest->id);
                $newRequest->save();
                $request->status = 4;
                $request->save();
            }
        }
    }
}
