<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Schedule::command('restaurant:invoice')->dailyAt("06:00")
    ->emailOutputOnFailure('sean@str94.co.uk')
    ->emailOutputTo('sean@str94.co.uk')
    ->timezone('Europe/London');
