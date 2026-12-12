
@extends('layouts.app')

@section('title', 'All Tasks | Tasks Pro')
@section('page-heading', 'All Tasks')

@section('content')

<div class="space-y-6">

    <!-- Page Header -->
    <div>
        <h2 class="text-2xl font-bold text-slate-900">
            All Tasks
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            Manage tasks across all your teams.
        </p>
    </div>

    <!-- Filters -->
    <div class="bg-white border border-slate-200 rounded-2xl p-5">

        <form action="{{ route('tasks.all') }}" method="GET"
              class="flex flex-col sm:flex-row gap-3">

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Search tasks..."
                class="flex-1 rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-500 focus:ring-2 focus:ring-violet-100 outline-none">

            <select
                name="status"
                class="rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-500 outline-none">

                <option value="">All Statuses</option>
                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>
                    Pending
                </option>
                <option value="doing" {{ $status === 'doing' ? 'selected' : '' }}>
                    In Progress
                </option>
                <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>
                    Completed
                </option>

            </select>

            <button type="submit"
                class="bg-violet-600 hover:bg-violet-700 text-white font-semibold px-6 py-3 rounded-xl text-sm transition">
                Search
            </button>

            <a href="{{ route('tasks.all') }}"
               class="text-center border border-slate-200 hover:bg-slate-50 text-slate-600 font-semibold px-5 py-3 rounded-xl text-sm transition">
                Reset
            </a>

        </form>

    </div>


    <!-- Tasks Grouped by Team -->
    <div class="space-y-6">

        @forelse($tasks as $teamId => $teamTasks)

            @php
                $team = $teamTasks->first()->team;
            @endphp

            <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

                <!-- Team Header -->
                <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <button
                        type="button"
                        onclick="toggleTeamTasks('team-{{ $teamId }}', this)"
                        class="flex items-center justify-between gap-4 text-left flex-1 min-w-0">

                        <div>
                            <h3 class="text-lg font-bold text-slate-900">
                                {{ $team->name }}
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                {{ $teamTasks->count() }} tasks
                            </p>
                        </div>

                        <span class="text-slate-400 transition-transform duration-200">
                            ▼
                        </span>

                    </button>

                    <a href="{{ route('teams.tasks.index', $team->id) }}"
                       class="inline-flex items-center justify-center bg-violet-50 hover:bg-violet-100 text-violet-700 font-semibold px-4 py-2.5 rounded-xl text-sm transition whitespace-nowrap">
                        Open Team Tasks →
                    </a>

                </div>

                <!-- Team Tasks -->
                <div id="team-{{ $teamId }}" class="divide-y divide-slate-100">

                    @foreach($teamTasks as $task)

                        <div class="p-6 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">

                            <!-- Task Information -->
                            <div class="flex-1 min-w-0">

                                <h4 class="text-base font-semibold text-slate-900">
                                    {{ $task->title }}
                                </h4>

                                @if($task->description)
                                    <p class="text-sm text-slate-500 mt-2">
                                        {{ $task->description }}
                                    </p>
                                @endif

                                <div class="flex flex-wrap gap-x-4 gap-y-2 mt-3 text-xs text-slate-500">

                                    <span>
                                        Created by:
                                        <strong class="text-slate-700">
                                            {{ $task->creator->name }}
                                        </strong>
                                    </span>

                                    <span>
                                        {{ $task->assignees->count() }} assignees
                                    </span>

                                </div>

                                <!-- Assignees -->
                                <div class="flex flex-wrap gap-2 mt-3">

                                    @forelse($task->assignees as $assignee)
                                        <span class="bg-slate-100 text-slate-600 text-xs px-3 py-1.5 rounded-lg">
                                            {{ $assignee->name }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-slate-400">
                                            No assignees
                                        </span>
                                    @endforelse

                                </div>

                            </div>

                            <!-- Task Status -->
                            <div>

                                @if($task->status === 'completed')
                                    <span class="inline-flex bg-green-50 text-green-700 px-3 py-1.5 rounded-lg text-xs font-semibold">
                                        Completed
                                    </span>
                                @elseif($task->status === 'doing')
                                    <span class="inline-flex bg-amber-50 text-amber-700 px-3 py-1.5 rounded-lg text-xs font-semibold">
                                        In Progress
                                    </span>
                                @else
                                    <span class="inline-flex bg-blue-50 text-blue-700 px-3 py-1.5 rounded-lg text-xs font-semibold">
                                        Pending
                                    </span>
                                @endif

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        @empty

            <div class="bg-white border border-slate-200 rounded-2xl py-16 px-6 text-center">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-violet-50 flex items-center justify-center text-3xl mb-4">
                    ▦
                </div>

                <h3 class="text-lg font-bold text-slate-900">
                    No Tasks Found
                </h3>

                <p class="text-sm text-slate-500 mt-2">
                    No tasks match your search or filter.
                </p>

            </div>

        @endforelse

    </div>


</div>

@endsection

<script>
    function toggleTeamTasks(id, button) {
        const tasks = document.getElementById(id);
        const arrow = button.querySelector('span');

        tasks.classList.toggle('hidden');
        arrow.classList.toggle('rotate-180');
    }
</script>