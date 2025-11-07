<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule)
    {

    $schedule->command('app:check-expired-requests')->everyMinute(); // для кондиционеров

    $schedule->command('requests:expire')->everyMinute(); //Кернел для компьютера
        $schedule->call(function () {
            $now = Carbon::now();
            // Берём все открытые, у которых дедлайн прошёл
            $items = ComputerRequest::where('status', 0)
                ->where('expires_at', '<=', $now)
                ->get();

    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
