<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\TenantController;
use App\Http\Controllers\API\ProjectController;
use App\Http\Controllers\API\TaskController;
use App\Http\Controllers\API\SprintController;
use App\Http\Controllers\API\CommentController;
use App\Http\Controllers\API\AttachmentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// API routes with session authentication and tenant middleware
Route::middleware(['api-session', 'auth:web', 'tenant'])->group(function () {
    
    // Tenant routes
    Route::apiResource('tenants', TenantController::class);
    Route::post('tenants/{tenant}/switch', [TenantController::class, 'switch']);
    Route::get('tenants/{tenant}/members', [TenantController::class, 'members']);
    Route::post('tenants/{tenant}/members', [TenantController::class, 'addMember']);
    Route::delete('tenants/{tenant}/members/{user}', [TenantController::class, 'removeMember']);
    Route::put('tenants/{tenant}/members/{user}/role', [TenantController::class, 'updateMemberRole']);

    // Project routes
    Route::apiResource('projects', ProjectController::class);
    Route::get('projects/{project}/members', [ProjectController::class, 'members']);
    Route::post('projects/{project}/members', [ProjectController::class, 'addMember']);
    Route::delete('projects/{project}/members/{user}', [ProjectController::class, 'removeMember']);
    Route::put('projects/{project}/members/{user}/role', [ProjectController::class, 'updateMemberRole']);

    // Task routes
    Route::apiResource('tasks', TaskController::class);
    Route::post('tasks/{task}/move', [TaskController::class, 'move']);
    Route::get('projects/{project}/kanban', [TaskController::class, 'kanban']);

    // Sprint routes
    Route::apiResource('sprints', SprintController::class);

    // Comment routes
    Route::get('tasks/{task}/comments', [CommentController::class, 'index']);
    Route::post('tasks/{task}/comments', [CommentController::class, 'store']);
    Route::apiResource('comments', CommentController::class)->except(['index', 'store']);

    // Attachment routes
    Route::get('tasks/{task}/attachments', [AttachmentController::class, 'index']);
    Route::post('tasks/{task}/attachments', [AttachmentController::class, 'store']);
    Route::get('attachments/{attachment}/download', [AttachmentController::class, 'download']);
    Route::apiResource('attachments', AttachmentController::class)->except(['index', 'store']);
});
