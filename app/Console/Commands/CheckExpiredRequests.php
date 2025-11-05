<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ConditionerRequest;
use Carbon\Carbon;

class CheckExpiredRequests extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-expired-requests';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check and update expired conditioner requests';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();
   
        $expired = ConditionerRequest::where('status','!=',4)
            ->whereNotIn('status',[2,3]) 
            ->where('expires_at','<=',$now)
            ->get();

        foreach ($expired as $request) {
        $request->update(['status' => 4]);

        
        $newRequest = $request->replicate();
        $newRequest->status = 0;
        $newRequest->expires_at = now()->addHours(2);
        $newRequest->created_at = now();
        $newRequest->updated_at = now();
        $newRequest->save();
}

        $this->info('Expired check done. Count: ' . $expired->count());
        return 0;
    }
}
