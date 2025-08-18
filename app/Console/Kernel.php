<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Artisan;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
//        $schedule->command('check:expiry')->everySixHours();

        $schedule->call(function(){
            Artisan::call('check:expiry');
        })->everySixHours();

        $schedule->call(function(){
            Artisan::call('check:schedule');
        })->everyFifteenSeconds();

        $schedule->command('app:plan-postpaid')->hourly();
        $schedule->command('app:plan-notice')->hourly();
        $schedule->command('app:check-expired-number')->hourly();
        $schedule->command('app:role-assign')->hourly();

        // $schedule->command('inspire')->hourly();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
