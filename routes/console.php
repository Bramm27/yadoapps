<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Generate tagihan: tgl 1 tiap bulan jam 00:05
Schedule::command('tagihan:generate-bulanan')
    ->monthlyOn(1, '00:05')
    ->withoutOverlapping()
    ->runInBackground();

// Reminder kontrak H-30: setiap hari jam 08:00
Schedule::command('kontrak:send-reminder')
    ->dailyAt('08:00')
    ->withoutOverlapping()
    ->runInBackground();

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
