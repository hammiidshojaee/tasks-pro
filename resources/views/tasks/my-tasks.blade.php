
@extends('layouts.app')

@section('title', 'My Tasks | Tasks Pro')
@section('page-heading', 'My Assigned Tasks')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <!-- Page Header -->
    <div>
        <h2 class="text-2xl font-bold text-slate-900">
            My Assigned Tasks
        </h2>
        <p class="text-sm text-slate-500 mt-2">
            All tasks assigned to you across your teams.
        </p>
    </div>

    <!-- Tasks List -->
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

        <div class="p-6 border-b border-slate-100">
            <h3 class="text-lg font-bold text-slate-900">
                Assigned Tasks
            </h3>
            <p class="text-sm text-slate-500 mt-1">
                {{ $assignedTasks->total() }} tasks assigned to you
            </p>
        </div>

        <div class="divide-y divide-slate-100">


            @forelse($assignedTasks as $task)

                <div class="p-5 sm:p-6 hover:bg-slate-50/70 transition">

                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-5">

                        <!-- Task Details -->
                        <div class="flex-1 min-w-0">

                            <div class="flex flex-wrap items-center gap-2">

                                <h4 class="text-base font-bold text-slate-900">
                                    {{ $task->title }}
                                </h4>

                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-violet-50 text-violet-700 text-xs font-semibold">
                                    {{ $task->team->name }}
                                </span>

                            </div>

                            @if($task->description)
                                <p class="text-sm text-slate-500 mt-3 leading-6">
                                    {{ $task->description }}
                                </p>
                            @endif

                            <div class="flex flex-wrap items-center gap-x-5 gap-y-2 mt-4">

                                <span class="inline-flex items-center gap-1.5 text-xs text-slate-500">
                                    <span class="text-slate-400">Created by</span>
                                    <strong class="text-slate-700">
                                        {{ $task->creator->name }}
                                    </strong>
                                </span>

                                <span class="text-xs text-slate-400">
                                    {{ $task->created_at->format('M d, Y') }}
                                </span>

                            </div>

                        </div>

                        <!-- Task Status -->
                        <div class="shrink-0">

                            @if($task->status === 'completed')
                                <span class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 px-3 py-1.5 rounded-lg text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                    Completed
                                </span>

                            @elseif($task->status === 'doing')
                                <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 px-3 py-1.5 rounded-lg text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    In Progress
                                </span>

                            @else
                                <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 px-3 py-1.5 rounded-lg text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                    Pending
                                </span>
                            @endif

                        </div>

                    </div>

                </div>

            @empty

                <div class="p-12 text-center">
                    <div class="text-4xl mb-4">📋</div>

                    <h3 class="text-lg font-bold text-slate-900">
                        No assigned tasks yet
                    </h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Tasks assigned to you will appear here.
                    </p>

                    <a href="{{ route('teams.index') }}"
                       class="inline-flex mt-5 px-5 py-3 rounded-xl bg-violet-600 text-white text-sm font-semibold hover:bg-violet-700 transition">
                        View My Teams
                    </a>
                </div>

            @endforelse

        </div>

        <!-- Pagination -->
        @if($assignedTasks->hasPages())
            <div class="p-5 border-t border-slate-100">
                {{ $assignedTasks->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
