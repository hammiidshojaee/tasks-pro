
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Tasks Pro</title>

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

            <p class="text-slate-500 text-sm mt-3">
                Start organizing your team's work today.
            </p>

        </div>

        <!-- Register Card -->
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-7 sm:p-9">

            <div class="mb-7">
                <h1 class="text-2xl font-bold text-slate-900">
                    Create your account
                </h1>

                <p class="text-sm text-slate-500 mt-2">
                    Join Tasks Pro and manage your work better.
                </p>
            </div>

            @if($errors->any())
                <div class="mb-5 p-5 rounded-xl bg-red-50 border border-red-200 text-red-600 text-sm shadow-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                        Full Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="John Doe"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-violet-500 focus:ring-4 focus:ring-violet-100 outline-none transition"
                    >
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                        placeholder="name@example.com"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-violet-500 focus:ring-4 focus:ring-violet-100 outline-none transition"
                    >
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        required
                        autocomplete="new-password"
                        placeholder="Create a password"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-violet-500 focus:ring-4 focus:ring-violet-100 outline-none transition"
                    >
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-2">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Confirm your password"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-violet-500 focus:ring-4 focus:ring-violet-100 outline-none transition"
                    >
                </div>

                <!-- Submit -->
                <button
                    type="submit"
                    class="w-full py-3 rounded-xl bg-violet-600 hover:bg-violet-700 text-white font-semibold shadow-sm hover:shadow-md transition"
                >
                    Create Account
                </button>

            </form>

            <div class="mt-7 pt-6 border-t border-slate-100 text-center">

                <p class="text-sm text-slate-500">
                    Already have an account?

                    <a href="{{ route('login') }}"
                       class="font-semibold text-violet-600 hover:text-violet-700">
                        Sign in
                    </a>
                </p>

            </div>

        </div>

        <p class="text-center text-xs text-slate-400 mt-7">
            © {{ date('Y') }} Tasks Pro. All rights reserved.
        </p>

    </div>

</body>
</html>
