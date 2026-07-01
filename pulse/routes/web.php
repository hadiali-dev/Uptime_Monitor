<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MonitorController;


Route::resource('monitors', MonitorController::class);