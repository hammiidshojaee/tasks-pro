
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Tasks Pro</title>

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

        <!-- Forgot Password Card -->
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-7 sm:p-9">

            <div class="w-14 h-14 mx-auto rounded-2xl bg-violet-50 text-violet-600 flex items-center justify-center text-2xl mb-6">
                🔒
            </div>

            <h1 class="text-2xl font-bold text-slate-900 text-center">
                Forgot Your Password?
            </h1>

            <p class="text-sm text-slate-500 text-center mt-3 leading-6">
                No worries! Enter your email address and we'll send you a password reset link.
            </p>

            <!-- Status Message -->
            @if (session('status'))
                <div class="mt-6 p-3 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mt-6 p-5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm shadow-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="mt-7 space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="you@example.com"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-violet-500 transition"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full py-3 rounded-xl bg-violet-600 hover:bg-violet-700 text-white font-semibold shadow-sm hover:shadow-md transition"
                >
                    Send Password Reset Link
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-sm font-semibold text-violet-600 hover:text-violet-700">
                    ← Back to Login
                </a>
            </div>

        </div>

        <p class="text-center text-xs text-slate-400 mt-7">
            © {{ date('Y') }} Tasks Pro. All rights reserved.
        </p>

    </div>

</body>
</html>
