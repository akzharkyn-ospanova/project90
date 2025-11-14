<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PrinterRequest;
use Illuminate\Support\Carbon;

class ExpirePrinterRequests extends Command
{
    protected $signature = 'requests:expire-printers';
    protected $description = 'Обновляет статус просроченных заявок на принтеры и создаёт новые';

    public function handle()
    {
        $now = Carbon::now();
        $expired = PrinterRequest::where('status', 0)
            ->where('expires_at', '<=', $now)
            ->get();

        foreach ($expired as $req) {
            $req->update(['status' => 4]);

            PrinterRequest::create([
                'printer_id' => $req->printer_id,
                'problem_id' => $req->problem_id, // исправлено
                'solution_id' => null,
                'status' => 0,
                'expires_at' => $now->copy()->addHours(2),
            ]);
        }

        $this->info('Обработано ' . $expired->count() . ' просроченных заявок на принтеры.');
    }
}
