<?php

namespace App\Console;

use App\Http\ServicePhone\PhoneService;
use App\Models\ComputerRequest;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Carbon;

class Kernel extends ConsoleKernel
{

    protected function schedule(Schedule $schedule): void
    {

        $schedule->call(function (PhoneService $phoneService) {
            $phoneService->checkExpiration();
        });

        $schedule->command('requests:expire')->everyMinute();


        $schedule->command('requests:expire-printers')->everyMinute();

        $schedule->command('app:check-expired-requests')->everyMinute(); // для кондиционеров

        $schedule->command('requests:expire')->everyMinute(); //Кернел для компьютера

        $schedule->call(function () {
            $now = Carbon::now();
            // Берём все открытые, у которых дедлайн прошёл
            $items = ComputerRequest::where('status', 0)
                ->where('expires_at', '<=', $now)
                ->get();

            foreach ($items as $req) {
                // 4 = "Просрочена"
                $req->status = 4;
                $req->save();

                // Создаём дубликат с новым дедлайном (+2 часа), статус 0 = "Открыто"
                ComputerRequest::create([
                    'computer_id' => $req->computer_id,
                    'problem_id'  => $req->problem_id,
                    'solution_id' => null,
                    'status'      => 0,
                    'expires_at'  => Carbon::now()->addHours(2),
                ]);
            }
        })->everyMinute();

        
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
