<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiRESTController;

/* API REST */
Route::apiResource('elementos', ApiRESTController::class);

