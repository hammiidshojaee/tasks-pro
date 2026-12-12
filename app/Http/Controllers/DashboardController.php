<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $teams = $user->teams;

        $teamIds = $teams->pluck('id');

        $tasks = \App\Models\Task::whereIn('team_id', $teamIds)
            ->with(['creator', 'assignees', 'team'])
            ->latest()
            ->get();

        $assignedTasks = \App\Models\Task::whereIn('team_id', $teamIds)
            ->whereHas('assignees', function ($query) use ($user) {
                $query->where('users.id', $user->id);
            })
            ->with(['creator', 'assignees', 'team'])
            ->latest()
            ->take(5)
            ->get();            

        $totalTasks = $tasks->count();

        $pendingTasks = $tasks->where('status', 'pending')->count();

        $doingTasks = $tasks->where('status', 'doing')->count();

        $completedTasks = $tasks->where('status', 'completed')->count();

        return view('dashboard', compact(
            'teams',
            'tasks',
            'assignedTasks',
            'totalTasks',
            'pendingTasks',
            'doingTasks',
            'completedTasks'
        ));
    }

    public function myTasks(Request $request)
    {
        $user = $request->user();

        $teamIds = $user->teams->pluck('id');

        $assignedTasks = \App\Models\Task::whereIn('team_id', $teamIds)
            ->whereHas('assignees', function ($query) use ($user) {
                $query->where('users.id', $user->id);
            })
            ->with(['creator', 'assignees', 'team'])
            ->latest()
            ->paginate(10);

        return view('tasks.my-tasks', compact('assignedTasks'));
    }    
}
