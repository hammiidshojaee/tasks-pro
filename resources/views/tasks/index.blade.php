
@extends('layouts.app')

@section('title', 'Team Tasks | Tasks Pro')
@section('page-heading', 'Team Tasks')

@section('content')

<div class="max-w-7xl mx-auto space-y-7">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <p class="text-sm text-slate-500 mb-2">
                Team #{{ $team->id }} · {{ $team->name }}
            </p>

            <h2 class="text-2xl font-bold text-slate-900">
                Team Tasks
            </h2>

            <p class="text-sm text-slate-500 mt-2">
                Manage and track your team's work.
            </p>
        </div>

        <a href="{{ route('teams.tasks.create', $team->id) }}"
           class="inline-flex items-center justify-center gap-2 bg-violet-600 hover:bg-violet-700 text-white font-semibold px-5 py-3 rounded-xl shadow-sm transition">
            <span class="text-xl">+</span>
            Create New Task
        </a>

    </div>

    <!-- Task Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-sm text-slate-500">Total Tasks</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">
                {{ $tasks->total() }}
            </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-sm text-slate-500">Current Filter</p>
            <p class="text-lg font-bold text-violet-700 mt-3">
                {{ $status ? ucfirst($status) : 'All Statuses' }}
            </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-sm text-slate-500">Search Results</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">
                {{ $tasks->count() }}
            </p>
        </div>

    </div>

    <!-- Search & Filter -->
    <section class="bg-white border border-slate-200 rounded-2xl p-5">

        <form action="{{ route('teams.tasks.index', $team->id) }}"
              method="GET"
              class="flex flex-col md:flex-row gap-3">

            <div class="flex-1">
                <input
                    type="text"
                    name="search"
                    placeholder="Search tasks by title..."
                    value="{{ $search }}"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-500 focus:ring-2 focus:ring-violet-100 outline-none"
                >
            </div>

            <div class="w-full md:w-52">
                <select name="status"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm bg-white focus:border-violet-500 outline-none">

                    <option value="">All Statuses</option>

                    <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="doing" {{ $status == 'doing' ? 'selected' : '' }}>
                        Doing
                    </option>

                    <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>
                        Completed
                    </option>

                </select>
            </div>

            <button type="submit"
                    class="bg-slate-900 hover:bg-slate-800 text-white font-semibold px-6 py-3 rounded-xl transition">
                Search & Filter
            </button>

            <a href="{{ route('teams.tasks.index', $team->id) }}"
               class="text-center border border-slate-200 hover:bg-slate-50 text-slate-600 font-medium px-5 py-3 rounded-xl transition">
                Reset
            </a>

        </form>

    </section>

    <!-- Tasks List -->
    <div class="space-y-4">

        <div class="flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-900">
                Tasks List
            </h3>

            <span class="text-sm text-slate-500">
                {{ $tasks->total() }} tasks
            </span>
        </div>

        @forelse($tasks as $task)

            <article class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 hover:border-violet-200 hover:shadow-sm transition">

                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-5">

                    <!-- Task Information -->
                    <div class="flex-1 min-w-0">

                        <div class="flex flex-wrap items-center gap-3 mb-3">

                            <span class="text-xs text-slate-400 font-medium">
                                TASK #{{ $task->id }}
                            </span>

                            @if($task->status === 'pending')
                                <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">
                                    Pending
                                </span>
                            @elseif($task->status === 'doing')
                                <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">
                                    In Progress
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                                    Completed
                                </span>
                            @endif

                        </div>

                        <h3 class="text-lg font-bold text-slate-900 break-words">
                            {{ $task->title }}
                        </h3>

                        <p class="text-sm text-slate-500 mt-2 break-words">
                            {{ $task->description ?: 'No description provided.' }}
                        </p>

                        <div class="mt-5 flex flex-col sm:flex-row sm:flex-wrap gap-4 text-sm">

                            <div>
                                <span class="text-slate-400">Created by:</span>
                                <span class="font-medium text-slate-700">
                                    {{ $task->creator->name }}
                                </span>
                            </div>

                            <div>
                                <span class="text-slate-400">Assigned to:</span>

                                @forelse($task->assignees as $user)
                                    <span class="inline-block text-slate-700 font-medium mr-1">
                                        {{ $user->name }}{{ !$loop->last ? ',' : '' }}
                                    </span>
                                @empty
                                    <span class="text-slate-400">Unassigned</span>
                                @endforelse

                            </div>

                        </div>

                    </div>

                    <!-- Task Actions -->
                    <div class="flex flex-col sm:flex-row lg:flex-col gap-3 lg:w-48">

                        @if (
                            $team->pivot->role === 'owner' ||
                            $task->assignees->contains('id', auth()->id())
                        )

                            <form action="{{ route('teams.tasks.updateStatus', [$team->id, $task->id]) }}"
                                  method="POST"
                                  class="flex flex-col gap-2">

                                @csrf
                                @method('PATCH')

                                <select name="status"
                                        class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm bg-white focus:border-violet-500 outline-none">

                                    <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="doing" {{ $task->status == 'doing' ? 'selected' : '' }}>
                                        Doing
                                    </option>

                                    <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>
                                        Completed
                                    </option>

                                </select>

                                <button type="submit"
                                        class="w-full rounded-xl bg-violet-50 hover:bg-violet-100 text-violet-700 font-semibold text-sm py-2.5 transition">
                                    Update Status
                                </button>

                            </form>

                        @endif

                        @if($task->created_by == auth()->id())

                            <a href="{{ route('teams.tasks.edit', [$team->id, $task->id]) }}"
                               class="text-center border border-slate-200 hover:bg-slate-50 text-slate-700 font-medium text-sm py-2.5 rounded-xl transition">
                                Edit Task
                            </a>

                            <form action="{{ route('teams.tasks.destroy', [$team->id, $task->id]) }}"
                                  method="POST"
                                  data-confirm
                                  data-confirm-title="Delete Task?"
                                  data-confirm-message="Are you sure you want to delete this task? This action cannot be undone."
                                  data-confirm-button="Delete Task"
                                  data-confirm-type="danger">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="w-full border border-red-100 hover:bg-red-50 text-red-600 font-medium text-sm py-2.5 rounded-xl transition">
                                    Delete Task
                                </button>

                            </form>

                        @endif

                    </div>

                </div>

            </article>

        @empty

            <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-10 text-center">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-violet-50 text-violet-600 flex items-center justify-center text-3xl mb-5">
                    ✓
                </div>

                <h3 class="text-lg font-bold text-slate-900">
                    No tasks found
                </h3>

                <p class="text-sm text-slate-500 mt-2">
                    Try changing your search or create a new task.
                </p>

                <a href="{{ route('teams.tasks.create', $team->id) }}"
                   class="inline-flex mt-6 bg-violet-600 hover:bg-violet-700 text-white font-semibold px-5 py-3 rounded-xl transition">
                    Create New Task
                </a>

            </div>

        @endforelse

    </div>

    <!-- Pagination -->
    <div class="pagination">
        {{ $tasks->links() }}
    </div>

</div>

@endsection
