@extends('layouts.app')

@section('title', 'Dashboard | Tasks Pro')
@section('page-heading', 'Dashboard')

@section('content')


<div class="max-w-7xl mx-auto space-y-8">

    <!-- Welcome -->
    <div>
        <h2 class="text-2xl font-bold text-slate-900">
            Welcome back, {{ auth()->user()->name }}!
        </h2>

        <p class="text-sm text-slate-500 mt-2">
            Here's what's happening across your teams.
        </p>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <!-- Total Tasks -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Total Tasks</p>

                <div class="w-11 h-11 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center text-xl">
                    ▦
                </div>
            </div>

            <p class="text-3xl font-bold text-slate-900 mt-5">
                {{ $totalTasks }}
            </p>

            <p class="text-xs text-slate-400 mt-2">Across your teams</p>
        </div>

        <!-- Pending -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Pending Tasks</p>

                <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                    ◷
                </div>
            </div>

            <p class="text-3xl font-bold text-blue-600 mt-5">
                {{ $pendingTasks }}
            </p>

            <p class="text-xs text-slate-400 mt-2">Waiting to be started</p>
        </div>

        <!-- In Progress -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">In Progress</p>

                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                    ↻
                </div>
            </div>

            <p class="text-3xl font-bold text-amber-600 mt-5">
                {{ $doingTasks }}
            </p>

            <p class="text-xs text-slate-400 mt-2">Currently being worked on</p>
        </div>

        <!-- Completed -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Completed Tasks</p>

                <div class="w-11 h-11 rounded-xl bg-green-50 text-green-600 flex items-center justify-center text-xl">
                    ✓
                </div>
            </div>

            <p class="text-3xl font-bold text-green-600 mt-5">
                {{ $completedTasks }}
            </p>

            <p class="text-xs text-slate-400 mt-2">Successfully completed</p>
        </div>

    </div>

    <!-- Recent Tasks -->
    <section class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-slate-900">
                    Recent Tasks
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Latest tasks across your teams
                </p>
            </div>

            <a href="{{ route('tasks.all') }}"
               class="text-sm font-semibold text-violet-600 hover:text-violet-700">
                View Tasks →
            </a>
        </div>

        <div class="divide-y divide-slate-100">

            @forelse($tasks->take(5) as $task)

                <div class="p-5 sm:px-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div class="min-w-0">

                        <h4 class="font-semibold text-slate-900">
                            {{ $task->title }}
                        </h4>

                        <p class="text-sm text-slate-500 mt-1">
                            {{ $task->team->name }}
                            <span class="mx-1">·</span>
                            Created by {{ $task->creator->name }}
                        </p>

                    </div>

                    <div>
                        @if($task->status === 'pending')
                            <span class="inline-block px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">
                                Pending
                            </span>
                        @elseif($task->status === 'doing')
                            <span class="inline-block px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">
                                In Progress
                            </span>
                        @else
                            <span class="inline-block px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                                Completed
                            </span>
                        @endif
                    </div>

                </div>

            @empty

                <div class="p-10 text-center">
                    <p class="font-semibold text-slate-700">
                        No tasks yet
                    </p>

                    <p class="text-sm text-slate-500 mt-2">
                        Tasks from your teams will appear here.
                    </p>
                </div>

            @endforelse

        </div>

    </section>

    <!-- My Assigned Tasks -->
    <section class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

        <div class="p-6 border-b border-slate-100 flex items-center justify-between gap-4">
            <div>
                <h3 class="text-lg font-bold text-slate-900">
                    My Assigned Tasks
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    Tasks assigned to you
                </p>
            </div>

            <a href="{{ route('my-tasks.index') }}"
               class="text-sm font-semibold text-violet-600 hover:text-violet-700 whitespace-nowrap">
                View Assigned Tasks →
            </a>
        </div>

        <div class="divide-y divide-slate-100">

            @forelse($assignedTasks as $task)

                <div class="p-5 sm:px-6">
                    <div class="flex items-center justify-between gap-4">

                        <div>
                            <h4 class="font-semibold text-slate-900">
                                {{ $task->title }}
                            </h4>

                            <p class="text-sm text-slate-500 mt-1">
                                {{ $task->team->name }}
                            </p>
                        </div>

                        <span class="text-xs font-semibold px-3 py-1 rounded-full
                            {{ $task->status === 'completed'
                                ? 'bg-green-100 text-green-700'
                                : ($task->status === 'doing'
                                    ? 'bg-amber-100 text-amber-700'
                                    : 'bg-blue-100 text-blue-700') }}">

                            {{ ucfirst($task->status) }}

                        </span>

                    </div>
                </div>

            @empty

                <div class="p-8 text-center">
                    <p class="text-sm text-slate-500">
                        No tasks assigned to you yet.
                    </p>
                </div>

            @endforelse

        </div>

    </section>
    <!-- My Teams -->
    <section>

        <div class="flex items-center justify-between mb-5">

            <div>
                <h3 class="text-lg font-bold text-slate-900">
                    My Teams
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Your team workspaces
                </p>
            </div>

            <a href="{{ route('teams.index') }}"
               class="text-sm font-semibold text-violet-600 hover:text-violet-700">
                View All →
            </a>

        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

            @forelse($teams as $team)

                <a href="{{ route('teams.show', $team->id) }}"
                   class="group bg-white border border-slate-200 rounded-2xl p-6 hover:border-violet-300 hover:shadow-lg transition">

                    <div class="flex items-center gap-4 mb-5">

                        <div class="w-12 h-12 rounded-xl bg-violet-100 text-violet-700 flex items-center justify-center text-xl font-bold">
                            {{ strtoupper(substr($team->name, 0, 1)) }}
                        </div>

                        <div class="min-w-0">
                            <h4 class="font-bold text-slate-900 group-hover:text-violet-700 transition truncate">
                                {{ $team->name }}
                            </h4>

                            <p class="text-xs text-slate-400 mt-1">
                                Team #{{ $team->id }}
                            </p>
                        </div>

                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-slate-100">

                        <span class="text-sm text-slate-500">
                            Open Workspace
                        </span>

                        <span class="text-violet-600 group-hover:translate-x-1 transition">
                            →
                        </span>

                    </div>

                </a>

            @empty

                <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-8 text-center sm:col-span-2 xl:col-span-3">

                    <p class="font-semibold text-slate-700">
                        No teams yet
                    </p>

                    <p class="text-sm text-slate-500 mt-2">
                        Create your first team to get started.
                    </p>

                    <a href="{{ route('teams.create') }}"
                       class="inline-flex mt-5 bg-violet-600 hover:bg-violet-700 text-white font-semibold px-5 py-3 rounded-xl transition">
                        Create Team
                    </a>

                </div>

            @endforelse

        </div>

    </section>

    <!-- Quick Actions -->
    <section>
        <div class="mb-5">
            <h3 class="text-lg font-bold text-slate-900">
                Quick Actions
            </h3>
            <p class="text-sm text-slate-500 mt-1">
                Get things done faster
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

            <!-- View Teams -->
            <a href="{{ route('teams.index') }}"
               class="bg-white border border-slate-200 rounded-2xl p-6 hover:border-violet-300 hover:shadow-md transition group">

                <div class="w-12 h-12 rounded-xl bg-violet-100 text-violet-700 flex items-center justify-center text-xl mb-4">
                    👥
                </div>

                <h4 class="font-bold text-slate-900 group-hover:text-violet-700">
                    View My Teams
                </h4>

                <p class="text-sm text-slate-500 mt-2">
                    Manage your team workspaces.
                </p>
            </a>

            <!-- Create Team -->
            <a href="{{ route('teams.create') }}"
               class="bg-white border border-slate-200 rounded-2xl p-6 hover:border-violet-300 hover:shadow-md transition group">

                <div class="w-12 h-12 rounded-xl bg-green-100 text-green-700 flex items-center justify-center text-xl mb-4">
                    +
                </div>

                <h4 class="font-bold text-slate-900 group-hover:text-violet-700">
                    Create New Team
                </h4>

                <p class="text-sm text-slate-500 mt-2">
                    Start a new team workspace.
                </p>
            </a>

            <!-- View Assigned Tasks -->
            <a href="{{ route('my-tasks.index') }}"
               class="bg-white border border-slate-200 rounded-2xl p-6 hover:border-violet-300 hover:shadow-md transition group">

                <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-xl mb-4">
                    ✓
                </div>

                <h4 class="font-bold text-slate-900 group-hover:text-violet-700">
                    My Assigned Tasks
                </h4>

                <p class="text-sm text-slate-500 mt-2">
                    Review tasks assigned to you.
                </p>
            </a>

        </div>
    </section>
</div>

@endsection