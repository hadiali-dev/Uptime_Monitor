<?php
use Illuminate\Support\Facades\Schedule;

Schedule::command('pulse:dispatch-checks')->everyMinute();
