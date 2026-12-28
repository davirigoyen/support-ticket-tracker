<?php

use App\Http\Controllers\TicketCommentController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::apiResource('tickets', TicketController::class);
Route::apiResource('clients', ClientController::class);
Route::apiResource('tickets.comments', TicketCommentController::class)->shallow();
