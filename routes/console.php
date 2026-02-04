<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Console\Commands\UpdateExpiredSlots;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Register the UpdateExpiredSlots command
Artisan::command('slots:update-expired', function () {
    $this->call(UpdateExpiredSlots::class);
})->purpose('Update expired slots status to completed or unbooked');
