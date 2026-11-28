<?php

use App\Models\Check;
use Illuminate\Support\Facades\Schedule;

Schedule::command('pulse:dispatch-checks')->everyMinute()->withoutOverlapping(10);
Schedule::command('model:prune', ['--model' => [Check::class]])->daily();
