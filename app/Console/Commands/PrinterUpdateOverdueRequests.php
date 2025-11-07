<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class PrinterUpdateOverdueRequests extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-expired-requests';
    protected $description = 'Обновляет статус просроченных заявок';

    public function handle()
    {
        $now = Carbon::now();
        $updated = PrinterRequest::where('status', 0)
            ->where('expires_at', '<', $now)
            ->update(['status' => 4]);

        $this->info("Обновлено $updated просроченных заявок");
    }
}
