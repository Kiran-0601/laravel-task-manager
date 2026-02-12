<?php

use App\Http\Controllers\TaskController;
use App\Models\Status;
use App\Models\Priority;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('statuses', function () {
    return response()->json(Status::all());
});

Route::get('priorities', function () {
    return response()->json(Priority::all());
});

Route::apiResource('tasks', TaskController::class);
