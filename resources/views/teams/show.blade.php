
@extends('layouts.app')

@section('title', $team->name . ' | Tasks Pro')
@section('page-heading', 'Team Details')

@section('content')

<div class="max-w-7xl mx-auto space-y-8">

    <!-- Team Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

            <div class="flex items-center gap-4">

                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-violet-500 to-indigo-600 text-white flex items-center justify-center text-2xl font-bold shadow-sm">
                    {{ strtoupper(substr($team->name, 0, 1)) }}
                </div>

                <div class="min-w-0">

                    <div class="flex flex-wrap items-center gap-2 mb-1">

                        <p class="text-sm font-semibold text-violet-600">
                            Team Workspace
                        </p>

                        @if($team->pivot->role === 'owner')
                            <span class="px-2.5 py-1 rounded-full bg-violet-50 text-violet-700 text-xs font-bold">
                                Owner
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">
                                Member
                            </span>
                        @endif

                    </div>

                    <h2 class="text-2xl font-bold text-slate-900 break-words">
                        {{ $team->name }}
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Team #{{ $team->id }}
                        <span class="mx-1">·</span>
                        Created by {{ $team->creator->name }}
                    </p>

                </div>

            </div>

            <div class="flex flex-wrap items-center gap-3">

                <a href="{{ route('teams.tasks.index', $team->id) }}"
                   class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-violet-600 hover:bg-violet-700 text-white font-semibold transition">
                    View Team Tasks →
                </a>

                <a href="{{ route('teams.index') }}"
                   class="inline-flex items-center justify-center px-5 py-3 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-medium transition">
                    Back to Teams
                </a>

            </div>

        </div>

        @if($team->pivot->role === 'member')
            <div class="mt-6 pt-5 border-t border-slate-100">
                <form action="{{ route('teams.leave', $team->id) }}"
                      method="POST"
                      data-confirm
                      data-confirm-title="Leave Team?"
                      data-confirm-message="Are you sure you want to leave this team? You may need a new invitation to join again."
                      data-confirm-button="Leave Team"
                      data-confirm-type="danger">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 text-sm font-semibold transition">
                        Leave Team
                    </button>
                </form>
            </div>
        @endif

    </div>

    <!-- Success Messages -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Invitation Link -->
    @if(session('invitation_link'))
        <div class="bg-gradient-to-r from-violet-50 to-indigo-50 border border-violet-200 rounded-2xl p-6 shadow-sm">

            <h3 class="font-bold text-violet-900 mb-2">
                Invitation Link Created
            </h3>

            <p class="text-sm text-violet-700 mb-3">
                Share this link with the invited member.
            </p>

            <input
                type="text"
                value="{{ session('invitation_link') }}"
                readonly
                class="w-full rounded-xl border border-violet-200 bg-white px-4 py-3 text-sm text-slate-700 focus:outline-none"
                onclick="this.select()"
            >

        </div>
    @endif

    <!-- Team Members -->
    <section class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

        <div class="p-6 border-b border-slate-100 flex items-center justify-between">

            <div>
                <h3 class="text-lg font-bold text-slate-900">
                    Team Members
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    People working in this team
                </p>
            </div>

            <span class="px-3 py-1 rounded-full bg-violet-50 text-violet-700 text-sm font-semibold">
                {{ $team->members->count() }} Members
            </span>

        </div>

        <div class="divide-y divide-slate-100">

            @forelse($team->members as $member)

                <div class="p-5 sm:px-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 hover:bg-slate-50/70 transition">

                    <div class="flex items-center gap-4">

                        <div class="w-11 h-11 rounded-full bg-violet-100 text-violet-700 flex items-center justify-center font-bold shadow-sm">
                            {{ strtoupper(substr($member->name, 0, 1)) }}
                        </div>

                        <div>
                            <h4 class="font-semibold text-slate-900">
                                {{ $member->name }}
                            </h4>

                            <p class="text-sm text-slate-500 mt-1">
                                {{ $member->email }}
                            </p>
                        </div>

                    </div>

                    <div class="flex items-center gap-3">

                        @if($member->pivot->role === 'owner')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-violet-50 text-violet-700 text-xs font-bold border border-violet-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-violet-500"></span>
                                Owner
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-50 text-slate-600 text-xs font-semibold border border-slate-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                Member
                            </span>
                        @endif

                        @if($team->pivot->role === 'owner' && $member->pivot->role !== 'owner')

                            <form action="{{ route('teams.members.destroy', [$team->id, $member->id]) }}"
                                  method="POST"
                                  data-confirm
                                  data-confirm-title="Remove Team Member?"
                                  data-confirm-message="Are you sure you want to remove this member from the team?"
                                  data-confirm-button="Remove Member"
                                  data-confirm-type="danger">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-semibold text-red-600 bg-red-50 hover:bg-red-100 transition">
                                    Remove
                                </button>

                            </form>

                        @endif

                    </div>

                </div>

            @empty

                <div class="p-10 text-center text-slate-500">
                    No members found.
                </div>

            @endforelse

        </div>

    </section>

    <!-- Owner Management -->
    @if($team->pivot->role === 'owner')

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Add Existing Member -->
            <section class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition duration-200">

                <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl mb-4">
                    +
                </div>

                <h3 class="text-lg font-bold text-slate-900">
                    Add Existing Member
                </h3>

                <p class="text-sm text-slate-500 mt-2 mb-6">
                    Add an existing user to your team using their email address.
                </p>

                <form action="{{ route('teams.members.store', $team->id) }}" method="POST">

                    @csrf

                    <label for="email" class="block text-sm font-medium text-slate-700 mb-2">
                        User Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        required
                        placeholder="name@example.com"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-500 focus:ring-2 focus:ring-violet-100 outline-none"
                    >

                    @error('email')
                        <p class="text-xs font-medium text-red-600 mt-2 flex items-center gap-1">
                            <span>!</span>
                            {{ $message }}
                        </p>
                    @enderror

                    <button type="submit"
                            class="w-full mt-4 bg-violet-600 hover:bg-violet-700 text-white font-semibold py-3 rounded-xl transition shadow-sm hover:shadow-md">
                        Add Member
                    </button>

                </form>

            </section>

            <!-- Invite New Member -->
            <section class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition duration-200">

                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-4">
                    ✉
                </div>

                <h3 class="text-lg font-bold text-slate-900">
                    Invite New Member
                </h3>

                <p class="text-sm text-slate-500 mt-2 mb-6">
                    Invite someone who doesn't have access to this team yet.
                </p>

                <form action="{{ route('teams.invitations.store', $team->id) }}" method="POST">

                    @csrf

                    <label for="invite_email" class="block text-sm font-medium text-slate-700 mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="invite_email"
                        value="{{ old('email') }}"
                        required
                        placeholder="name@example.com"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-500 focus:ring-2 focus:ring-violet-100 outline-none"
                    >

                    @error('email')
                        <p class="text-xs font-medium text-red-600 mt-2 flex items-center gap-1">
                            <span>!</span>
                            {{ $message }}
                        </p>
                    @enderror

                    <button type="submit"
                            class="w-full mt-4 bg-slate-900 hover:bg-slate-800 text-white font-semibold py-3 rounded-xl transition shadow-sm hover:shadow-md">
                        Send Invitation
                    </button>

                </form>

            </section>

        </div>

        <!-- Transfer Ownership -->
        <section class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

            <div class="flex items-start gap-4 mb-6">

                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                    ⇄
                </div>

                <div>
                    <h3 class="text-lg font-bold text-slate-900">
                        Transfer Team Ownership
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Transfer ownership of this team to another member.
                    </p>
                </div>

            </div>

            <form action="{{ route('teams.transfer-ownership', $team->id) }}"
                  method="POST"
                  data-confirm
                  data-confirm-title="Transfer Team Ownership?"
                  data-confirm-message="Are you sure you want to transfer ownership? You will lose your owner privileges and become a regular member."
                  data-confirm-button="Transfer Ownership"
                  data-confirm-type="danger"
                  class="flex flex-col sm:flex-row gap-3">

                @csrf
                @method('PUT')

                <select name="user_id" required
                        class="flex-1 rounded-xl border border-slate-200 px-4 py-3 text-sm bg-white focus:border-violet-500 outline-none">

                    <option value="">Select New Owner</option>

                    @foreach($team->members as $member)
                        @if($member->pivot->role !== 'owner')
                            <option value="{{ $member->id }}">
                                {{ $member->name }} ({{ $member->email }})
                            </option>
                        @endif
                    @endforeach

                </select>

                <button type="submit"
                        class="px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold transition shadow-sm hover:shadow-md">
                    Transfer Ownership
                </button>

            </form>

        </section>

    @endif

</div>

@endsection
