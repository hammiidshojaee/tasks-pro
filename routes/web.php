<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/my-tasks', [DashboardController::class, 'myTasks'])
        ->name('my-tasks.index');

    Route::get('/teams/{teamId}/tasks/{taskId}/edit', [TaskController::class, 'edit'])
        ->name('teams.tasks.edit');

    Route::put('/teams/{teamId}/tasks/{taskId}', [TaskController::class, 'update'])
        ->name('teams.tasks.update');

    Route::delete('/teams/{teamId}/tasks/{taskId}', [TaskController::class, 'destroy'])
        ->name('teams.tasks.destroy');

    Route::patch('/teams/{teamId}/tasks/{taskId}/status', [TaskController::class, 'updateStatus'])
        ->name('teams.tasks.updateStatus');
    
    Route::get('/teams', [TeamController::class, 'index'])
        ->name('teams.index');
    
    Route::get('/teams/create', [TeamController::class, 'create'])
        ->name('teams.create');

    Route::post('/teams', [TeamController::class, 'store'])
        ->name('teams.store');

    Route::get('/teams/{id}', [TeamController::class, 'show'])
        ->name('teams.show');

    Route::post('/teams/{id}/members', [TeamController::class, 'addMember'])
        ->name('teams.members.store');

    Route::post('/teams/{id}/invitations', [TeamController::class, 'inviteMember'])
        ->name('teams.invitations.store');

    Route::delete('/teams/{id}/members/{userId}', [TeamController::class, 'removeMember'])
        ->name('teams.members.destroy');

    Route::delete('/teams/{id}/leave', [TeamController::class, 'leaveTeam'])
        ->name('teams.leave');

    Route::put('/teams/{id}/transfer-ownership', [TeamController::class, 'transferOwnership'])
        ->name('teams.transfer-ownership');

    Route::get('/tasks/all', [TaskController::class, 'all'])
        ->name('tasks.all');

    Route::get('/teams/{id}/tasks/create', [TaskController::class, 'create'])
        ->name('teams.tasks.create');

    Route::post('/teams/{id}/tasks', [TaskController::class, 'store'])
        ->name('teams.tasks.store');

    Route::get('/teams/{id}/tasks', [TaskController::class, 'index'])
        ->name('teams.tasks.index');
});

Route::get('/invitations/{token}', [TeamController::class, 'showInvitation'])
    ->name('invitations.show');

Route::post('/invitations/{token}/accept', [TeamController::class, 'acceptInvitation'])
    ->middleware('auth')
    ->name('invitations.accept');
