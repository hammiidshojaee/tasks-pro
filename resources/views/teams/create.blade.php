
@extends('layouts.app')

@section('title', 'Create Team | Tasks Pro')
@section('page-heading', 'Create Team')

@section('content')

<div class="max-w-3xl mx-auto">

    <!-- Back Link -->
    <a href="{{ route('teams.index') }}"
       class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-violet-700 mb-6 transition">
        ← Back to My Teams
    </a>

    <!-- Form Card -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        <!-- Header -->
        <div class="p-6 sm:p-8 border-b border-slate-100">
            <div class="w-14 h-14 rounded-2xl bg-violet-100 text-violet-700 flex items-center justify-center text-2xl mb-5">
                👥
            </div>

            <h2 class="text-2xl font-bold text-slate-900">
                Create a New Team
            </h2>

            <p class="text-sm text-slate-500 mt-2">
                Set up a workspace and start collaborating with your team.
            </p>
        </div>

        <!-- Form -->
        <form action="{{ route('teams.store') }}" method="POST" class="p-6 sm:p-8">

            @csrf

            <div class="mb-8">
                <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                    Team Name
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name') }}"
                    placeholder="e.g. Design Team"
                    required
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-violet-500 transition"
                >

                @error('name')
                    <p class="text-xs font-medium text-red-600 mt-2 flex items-center gap-1">
                        <span>!</span>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                <a href="{{ route('teams.index') }}"
                   class="px-5 py-3 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold text-center hover:bg-slate-50 transition">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="px-5 py-3 rounded-xl bg-violet-600 text-white text-sm font-semibold hover:bg-violet-700 shadow-sm transition">
                    Create Team →
                </button>

            </div>

        </form>

    </div>

    <!-- Helper Text -->
    <p class="text-center text-xs text-slate-400 mt-5">
        You will become the owner of this team.
    </p>

</div>

@endsection
