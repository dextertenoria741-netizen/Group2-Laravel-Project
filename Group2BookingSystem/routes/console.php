<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Checks every minute for bookings 30+ minutes past their time with no arrival, and auto-cancels them.
Schedule::command('bookings:auto-cancel-late')->everyMinute();
