<?php

use App\Http\Controllers\Api\BoardColumnController;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\WorkspaceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Health check endpoint
Route::get('/health', HealthController::class);

// Authenticated user endpoint (Sanctum)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Core Trackket Domain Routes (starter vertical slice)
Route::get('/workspaces', [WorkspaceController::class, 'index']);
Route::post('/workspaces', [WorkspaceController::class, 'store']);
Route::get('/workspaces/{workspace}', [WorkspaceController::class, 'show']);

Route::get('/projects', [ProjectController::class, 'index']);
Route::post('/projects', [ProjectController::class, 'store']);
Route::get('/projects/{project}/board', [ProjectController::class, 'board']);

Route::post('/projects/{project}/columns', [BoardColumnController::class, 'store']);
Route::patch('/columns/{boardColumn}', [BoardColumnController::class, 'update']);
Route::delete('/columns/{boardColumn}', [BoardColumnController::class, 'destroy']);

Route::get('/tickets', [TicketController::class, 'index']);
Route::post('/tickets', [TicketController::class, 'store']);
Route::get('/tickets/{ticket}', [TicketController::class, 'show']);
Route::patch('/tickets/{ticket}', [TicketController::class, 'update']);
Route::patch('/tickets/{ticket}/move', [TicketController::class, 'move']);
Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy']);
