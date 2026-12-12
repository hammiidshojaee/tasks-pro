
@extends('layouts.app')

@section('title', 'My Teams | Tasks Pro')
@section('page-heading', 'My Teams')

@section('content')

    <div class="max-w-7xl mx-auto">

        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

            <div>
                <h2 class="text-2xl font-bold text-slate-900">
                    My Teams
                </h2>

                <p class="text-sm text-slate-500 mt-2">
                    Manage your teams and collaborate with your members.
                </p>
            </div>

            <a href="{{ route('teams.create') }}"
               class="inline-flex items-center justify-center gap-2 bg-violet-600 hover:bg-violet-700 text-white font-semibold px-5 py-3 rounded-xl shadow-sm hover:shadow-md transition duration-200">
                <span class="text-xl">+</span>
                Create New Team
            </a>

        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm flex items-center gap-2">
                <span class="font-bold">✓</span>
                {{ session('success') }}
            </div>
        @endif

        <!-- Teams List -->
        @if($teams->count())

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

                @foreach($teams as $team)

                    <a href="{{ route('teams.show', $team->id) }}"
                       class="group bg-white border border-slate-200 rounded-2xl p-6 hover:border-violet-300 hover:shadow-md transition duration-200">

                        <div class="flex items-start justify-between mb-5">

                            <div class="w-12 h-12 rounded-xl bg-violet-100 text-violet-700 flex items-center justify-center text-xl font-bold">
                                {{ strtoupper(substr($team->name, 0, 1)) }}
                            </div>

                            <span class="text-xs font-medium text-slate-400 bg-slate-100 px-3 py-1 rounded-full">
                                Team #{{ $team->id }}
                            </span>

                        </div>

                        <h3 class="text-lg font-bold text-slate-900 group-hover:text-violet-700 transition">
                            {{ $team->name }}
                        </h3>

                        <p class="text-sm text-slate-500 mt-2">
                            Open team workspace
                        </p>

                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between group-hover:border-violet-100 transition">

                            <span class="text-sm font-medium text-slate-500">
                                View Team
                            </span>

                            <span class="text-violet-600 group-hover:translate-x-1 transition">
                                →
                            </span>

                        </div>

                    </a>

                @endforeach

            </div>

        @else

            <!-- Empty State -->
            <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-10 text-center shadow-sm">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-violet-50 text-violet-600 flex items-center justify-center text-3xl mb-5">
                    ◫
                </div>

                <h3 class="text-lg font-bold text-slate-900">
                    No teams yet
                </h3>

                <p class="text-sm text-slate-500 mt-2 max-w-sm mx-auto">
                    You haven't joined any teams yet. Create your first team and start collaborating.
                </p>

                <a href="{{ route('teams.create') }}"
                   class="inline-flex items-center justify-center mt-6 bg-violet-600 hover:bg-violet-700 text-white font-semibold px-5 py-3 rounded-xl transition">
                    Create Your First Team
                </a>

            </div>

        @endif

    </div>

@endsection
