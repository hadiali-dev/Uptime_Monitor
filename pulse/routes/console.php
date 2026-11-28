<?php
use Illuminate\Support\Facades\Schedule;

Schedule::command('pulse:dispatch-checks')->everyMinute()->withoutOverlapping(10);
Schedule::command('model:prune', ['--model' => [\App\Models\Check::class]])->daily();
