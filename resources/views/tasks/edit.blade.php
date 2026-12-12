
@extends('layouts.app')

@section('title', 'Edit Task | Tasks Pro')
@section('page-heading', 'Edit Task')

@section('content')

<div class="max-w-3xl mx-auto">

    <!-- Page Header -->
    <div class="mb-8">

        <a href="{{ route('teams.tasks.index', $team->id) }}"
           class="text-sm font-medium text-violet-600 hover:text-violet-700">
            ← Back to Team Tasks
        </a>

        <h2 class="text-2xl font-bold text-slate-900 mt-4">
            Edit Task
        </h2>

        <p class="text-sm text-slate-500 mt-2">
            Update task details and manage assigned team members.
        </p>

        <p class="text-sm text-slate-400 mt-2">
            Team: {{ $team->name }} · Task #{{ $task->id }}
        </p>

    </div>

    <!-- Form -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8">

        <!-- Validation Errors -->
        @if($errors->any())

            <div class="mb-6 p-5 rounded-xl bg-red-50 border border-red-200 shadow-sm">

                <p class="text-sm font-semibold text-red-700 mb-2">
                    Please fix the following errors:
                </p>

                @foreach($errors->all() as $error)
                    <p class="text-sm text-red-600">
                        {{ $error }}
                    </p>
                @endforeach

            </div>

        @endif

        <form action="{{ route('teams.tasks.update', [$team->id, $task->id]) }}"
              method="POST">

            @csrf
            @method('PUT')

            <!-- Title -->
            <div class="mb-6">

                <label for="title" class="block text-sm font-semibold text-slate-700 mb-2">
                    Task Title <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    name="title"
                    id="title"
                    value="{{ old('title', $task->title) }}"
                    required
                    maxlength="255"
                    placeholder="Enter task title..."
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-500 focus:ring-2 focus:ring-violet-100 outline-none"
                >

                @error('title')
                    <p class="text-xs font-medium text-red-600 mt-2 flex items-center gap-1">
                        <span>!</span>
                        {{ $message }}
                    </p>                    
                @enderror

            </div>

            <!-- Description -->
            <div class="mb-6">

                <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">
                    Description
                </label>

                <textarea
                    name="description"
                    id="description"
                    rows="5"
                    placeholder="Describe the task..."
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-500 focus:ring-2 focus:ring-violet-100 outline-none resize-y"
                >{{ old('description', $task->description) }}</textarea>

                @error('description')
                    <p class="text-xs font-medium text-red-600 mt-2 flex items-center gap-1">
                        <span>!</span>
                        {{ $message }}
                    </p>                    
                @enderror

            </div>

            <!-- Assignees -->
            <div class="mb-8">

                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Assign to Team Members
                </label>

                <p class="text-xs text-slate-500 mb-4">
                    Click on members to select or deselect them.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                    @forelse($users as $user)

                        <label class="cursor-pointer">

                            <input
                                type="checkbox"
                                name="assignees[]"
                                value="{{ $user->id }}"
                                class="peer sr-only"
                                {{ in_array($user->id, old('assignees', $task->assignees->pluck('id')->toArray())) ? 'checked' : '' }}
                            >

                            <div class="flex items-center justify-between gap-3 p-4 rounded-xl border-2 border-slate-200 bg-white hover:border-violet-300 peer-checked:border-violet-600 peer-checked:bg-violet-50 transition">

                                <div class="flex items-center gap-3 min-w-0">

                                    <div class="w-10 h-10 shrink-0 rounded-full bg-violet-100 text-violet-700 flex items-center justify-center font-bold">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>

                                    <span class="text-sm font-semibold text-slate-700 truncate">
                                        {{ $user->name }}
                                    </span>

                                </div>

                                <span class="w-5 h-5 shrink-0 rounded-md border-2 border-slate-300 peer-checked:border-violet-600 peer-checked:bg-violet-600 flex items-center justify-center text-white text-xs">
                                    ✓
                                </span>

                            </div>

                        </label>

                    @empty

                        <p class="text-sm text-slate-500">
                            No team members available.
                        </p>

                    @endforelse

                </div>

                @error('assignees')
                    <p class="text-xs font-medium text-red-600 mt-2 flex items-center gap-1">
                        <span>!</span>
                        {{ $message }}
                    </p>                    
                @enderror

                @error('assignees.*')
                    <p class="text-xs font-medium text-red-600 mt-2 flex items-center gap-1">
                        <span>!</span>
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <!-- Actions -->
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-6 border-t border-slate-100">

                <a href="{{ route('teams.tasks.index', $team->id) }}"
                   class="text-center px-6 py-3 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-medium transition">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="px-6 py-3 rounded-xl bg-violet-600 hover:bg-violet-700 text-white font-semibold transition"
                >
                    Update Task
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
