<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Console\Scheduling\Schedule;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })

    ->withSchedule(function (Schedule $schedule) {

        // scheduled tasks
        $schedule->command('jobs:run-interview-selection')->everyMinute();

        //$schedule->command('jobs:run-interview-selection')->dailyAt('00:30'); //run daily at 12:30 AM for production use


        $schedule->call(function () {
            info("Scheduler heartbeat at " . now());
        })->everyMinute();
    }) 
    ->create();
