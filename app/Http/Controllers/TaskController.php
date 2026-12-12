<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function all(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $teamIds = $request->user()
            ->teams()
            ->pluck('teams.id');

        $tasks = Task::whereIn('team_id', $teamIds)
            ->with(['team', 'creator', 'assignees'])
            ->when($search, function ($query, $search) {
                $query->where('title', 'LIKE', "%{$search}%");
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->get()
            ->groupBy('team_id');

        return view('tasks.all', compact('tasks', 'search', 'status'));
    }
    
    public function create($id)
    {
        $team = auth()->user()
            ->teams()
            ->with('members')
            ->findOrFail($id);

        $users = $team->members;

        return view('tasks.create', compact('team', 'users'));
    }

    public function store(Request $request, $id)
    {
        $team = $request->user()
            ->teams()
            ->findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'assignees' => ['nullable', 'array'],
            'assignees.*' => [
                'integer',
                Rule::exists('team_user', 'user_id')
                    ->where('team_id', $team->id)
                    ->whereNull('deleted_at'),
            ],
        ]);

        // Create the task
        $task = $team->tasks()->create([
            'created_by' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
        ]);

        // Get selected users
        $assignees = $validated['assignees'] ?? [];

        // Add the creator as an assignee
        $assignees[] = $request->user()->id;

        // Save all assignees in task_user
        $task->assignees()->sync(array_unique($assignees));

        return redirect()
            ->route('teams.tasks.create', $team->id)
            ->with('success', 'Task created successfully!');
    }

    public function index(Request $request, $id)
    {
        $team = $request->user()
            ->teams()
            ->findOrFail($id);

        $search = $request->input('search');
        $status = $request->input('status');

        $tasks = $team->tasks()
            ->with(['creator', 'assignees'])
            ->when($search, function ($query, $search) {
                $query->where('title', 'LIKE', "%{$search}%");
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('tasks.index', compact('tasks', 'search', 'status', 'team'));
    }    

    public function edit(Request $request, $teamId, $taskId)
    {
        $team = $request->user()
            ->teams()
            ->findOrFail($teamId);

        $task = $team->tasks()
            ->where('created_by', $request->user()->id)
            ->findOrFail($taskId);

        $users = $team->members;

        return view('tasks.edit', compact('task', 'users', 'team'));
    }

    public function update(Request $request, $teamId, $taskId)
    {
        $team = $request->user()
            ->teams()
            ->findOrFail($teamId);

        $task = $team->tasks()
            ->where('created_by', $request->user()->id)
            ->findOrFail($taskId);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assignees' => 'nullable|array',
            'assignees.*' => [
                'integer',
                Rule::exists('team_user', 'user_id')
                    ->where('team_id', $team->id)
                    ->whereNull('deleted_at'),
            ],
        ]);

        $task->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
        ]);

        $assignees = $validated['assignees'] ?? [];

        $assignees[] = $request->user()->id;

        $task->assignees()->sync(array_unique($assignees));

        return redirect()
            ->route('teams.tasks.index', $team->id)
            ->with('success', 'Task updated successfully!');
    }

    public function destroy(Request $request, $teamId, $taskId)
    {
        $team = $request->user()
            ->teams()
            ->findOrFail($teamId);

        $task = $team->tasks()
            ->where('created_by', $request->user()->id)
            ->findOrFail($taskId);

        $task->delete();

        return redirect()
            ->route('teams.tasks.index', $team->id)
            ->with('success', 'Task deleted successfully!');
    }

    public function updateStatus(Request $request, $teamId, $taskId)
    {
        $team = $request->user()
            ->teams()
            ->findOrFail($teamId);

        $task = $team->tasks()
            ->findOrFail($taskId);

        $isOwner = $team->members()
            ->where('users.id', $request->user()->id)
            ->wherePivot('role', 'owner')
            ->exists();

        $isAssignee = $task->assignees()
            ->where('users.id', $request->user()->id)
            ->exists();

        if (! $isOwner && ! $isAssignee) {
            abort(403, 'You are not allowed to update this task.');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,doing,completed',
        ]);

        $task->update($validated);

        return redirect()
            ->route('teams.tasks.index', $team->id)
            ->with('success', 'Task status updated successfully!');
    }
}