<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('app:send-immunization-recall-emails')->dailyAt('08:00');
Schedule::command('app:send-booking-reminder-emails')->dailyAt('08:00');
