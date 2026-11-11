<?php

use Illuminate\Support\Facades\Schedule;
use App\Jobs\SendReminderEmail;
use App\Models\Subscription;

Schedule::call(function () {
    $tomorrow = now()->addDay()->toDateString();

    Subscription::with('user')
        ->where('next_billing_date', $tomorrow)
        ->where('status', 'active')
        ->each(function ($subscription) {
            SendReminderEmail::dispatch($subscription);
        });
})->daily();