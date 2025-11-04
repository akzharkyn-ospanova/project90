<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use App\Models\ComputerRequest;

class ExpireComputerRequests extends Command
{
    protected $signature = 'requests:expire';
    protected $description = 'Пометить просроченные заявки и создать новые открытые копии';

    public function handle(): int
    {
        $now = Carbon::now();

        // Находим все открытые, у которых дедлайн настал/превышен
        $expired = ComputerRequest::where('status', 0)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', $now)
            ->get();

        foreach ($expired as $r) {
            // 1) Пометить как просроченная
            $r->update(['status' => 4]);

            // 2) Создать новую открытую заявку-клон
            ComputerRequest::create([
                'computer_id' => $r->computer_id,
                'problem_id'  => $r->problem_id,
                'solution_id' => null,
                'status'      => 0,
                'expires_at'  => Carbon::now()->addHours(2),
            ]);
        }

        $this->info('Processed: ' . $expired->count() . ' expired requests');
        return Command::SUCCESS;
    }
}
