<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Perintah artisan tambahan aplikasi.
     */
    protected $commands = [
        //
    ];

    /**
     * Definisikan jadwal perintah aplikasi.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();
    }

    /**
     * Daftarkan perintah untuk aplikasi.
     */
    protected function commands(): void
    {
        //
    }
}
