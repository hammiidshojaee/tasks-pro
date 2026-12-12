
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Invitation - Tasks Pro</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-md">

        <!-- Logo -->
        <div class="text-center mb-8">

            <a href="/" class="inline-flex items-center gap-2">
                <div class="w-11 h-11 rounded-xl bg-violet-600 text-white flex items-center justify-center text-xl font-bold shadow-lg shadow-violet-200">
                    T
                </div>

                <span class="text-2xl font-bold text-slate-900">
                    Tasks <span class="text-violet-600">Pro</span>
                </span>
            </a>

            <p class="text-sm text-slate-500 mt-3">
                Work better together.
            </p>

        </div>

        <!-- Invitation Card -->
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-7 sm:p-9 text-center">

            <!-- Icon -->
            <div class="w-16 h-16 mx-auto rounded-2xl bg-violet-50 text-violet-600 flex items-center justify-center text-3xl mb-6">
                ✉
            </div>

            <h1 class="text-2xl font-bold text-slate-900">
                You're Invited!
            </h1>

            <p class="text-sm text-slate-500 mt-3 leading-6">
                You've received an invitation to join a team on Tasks Pro.
            </p>

            <!-- Team Information -->
            <div class="mt-7 p-5 rounded-xl bg-slate-50 border border-slate-100">

                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">
                    Team Workspace
                </p>

                <h2 class="text-xl font-bold text-slate-900 mt-2">
                    {{ $invitation->team->name }}
                </h2>

                <div class="mt-4 pt-4 border-t border-slate-200">

                    <p class="text-xs text-slate-400 mb-1">
                        Invited Email
                    </p>

                    <p class="text-sm font-semibold text-slate-700 break-all">
                        {{ $invitation->email }}
                    </p>

                </div>

            </div>

            <!-- Invitation Actions -->
            <div class="mt-7">

                @if(auth()->check())

                    <form action="{{ route('invitations.accept', $invitation->token) }}" method="POST">
                        @csrf

                        <button
                            type="submit"
                            class="w-full py-3 rounded-xl bg-violet-600 hover:bg-violet-700 text-white font-semibold shadow-sm hover:shadow-md transition"
                        >
                            Accept Invitation
                        </button>

                    </form>

                @else

                    <p class="text-sm text-slate-500 leading-6 mb-5">
                        Please sign in with the invited email address to accept this invitation.
                    </p>

                    <a
                        href="{{ route('login') }}"
                        class="inline-flex items-center justify-center w-full py-3 rounded-xl bg-violet-600 hover:bg-violet-700 text-white font-semibold shadow-sm hover:shadow-md transition"
                    >
                        Sign In to Continue
                    </a>

                @endif

            </div>

        </div>

        <p class="text-center text-xs text-slate-400 mt-7">
            © {{ date('Y') }} Tasks Pro. All rights reserved.
        </p>

    </div>

</body>
</html>
