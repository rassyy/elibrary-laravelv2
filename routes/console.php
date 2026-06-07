<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ── Library: daily overdue check (jam 01:00 setiap hari) ──
Schedule::command('library:check-overdue')->dailyAt('01:00');
