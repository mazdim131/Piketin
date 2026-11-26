<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('piket:evaluate-warnings')
    ->weeklyOn(6, '00:10')
    ->description('Evaluasi peringatan piket mingguan');
