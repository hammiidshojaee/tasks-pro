<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tasks Pro - Team Task Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-800 antialiased">

    <!-- Navbar -->
    <header class="border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">

            <a href="/" class="text-2xl font-bold text-violet-600">
                Tasks Pro
            </a>

            <nav class="flex items-center gap-6">

                @auth
                    <a href="{{ route('dashboard') }}"
                       class="px-5 py-2.5 rounded-xl bg-violet-600 text-white font-medium hover:bg-violet-700 transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="text-slate-600 hover:text-violet-600 font-medium">
                        Log in
                    </a>

                    <a href="{{ route('register') }}"
                       class="px-5 py-2.5 rounded-xl bg-violet-600 text-white font-medium hover:bg-violet-700 transition">
                        Get Started
                    </a>
                @endauth

            </nav>
        </div>
    </header>

    <!-- Hero -->
    <main>
        <section class="max-w-7xl mx-auto px-6 py-24 text-center">

            <span class="inline-block px-4 py-2 rounded-full bg-violet-50 text-violet-700 text-sm font-semibold mb-6">
                Simple & Powerful Team Management
            </span>

            <h1 class="text-4xl md:text-6xl font-bold text-slate-900 leading-tight max-w-4xl mx-auto">
                Manage Your Team.
                <span class="text-violet-600">Get Things Done.</span>
            </h1>

            <p class="mt-6 text-lg text-slate-500 max-w-2xl mx-auto leading-8">
                Organize tasks, collaborate with your team, and track progress
                — all in one simple workspace.
            </p>

            <div class="mt-10 flex flex-col sm:flex-row justify-center gap-4">

                @auth
                    <a href="{{ route('dashboard') }}"
                       class="px-8 py-3.5 rounded-xl bg-violet-600 text-white font-semibold hover:bg-violet-700 transition">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="px-8 py-3.5 rounded-xl bg-violet-600 text-white font-semibold hover:bg-violet-700 transition">
                        Get Started for Free
                    </a>

                    <a href="{{ route('login') }}"
                       class="px-8 py-3.5 rounded-xl border border-slate-200 text-slate-700 font-semibold hover:bg-slate-50 transition">
                        Log in
                    </a>
                @endauth

            </div>

        </section>

        <!-- Features -->
        <section class="bg-slate-50 py-20">
            <div class="max-w-7xl mx-auto px-6">

                <div class="text-center mb-14">
                    <h2 class="text-3xl font-bold text-slate-900">
                        Everything Your Team Needs
                    </h2>

                    <p class="mt-4 text-slate-500">
                        Powerful tools to keep your projects organized.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">

                    <div class="bg-white p-8 rounded-2xl border border-slate-100">
                        <div class="w-12 h-12 rounded-xl bg-violet-100 flex items-center justify-center text-violet-600 text-xl mb-5">
                            ✓
                        </div>

                        <h3 class="text-lg font-bold text-slate-900">
                            Task Management
                        </h3>

                        <p class="mt-3 text-slate-500 leading-7">
                            Create, assign, and manage tasks with ease.
                        </p>
                    </div>

                    <div class="bg-white p-8 rounded-2xl border border-slate-100">
                        <div class="w-12 h-12 rounded-xl bg-violet-100 flex items-center justify-center text-violet-600 text-xl mb-5">
                            👥
                        </div>

                        <h3 class="text-lg font-bold text-slate-900">
                            Team Collaboration
                        </h3>

                        <p class="mt-3 text-slate-500 leading-7">
                            Work together and keep everyone on the same page.
                        </p>
                    </div>

                    <div class="bg-white p-8 rounded-2xl border border-slate-100">
                        <div class="w-12 h-12 rounded-xl bg-violet-100 flex items-center justify-center text-violet-600 text-xl mb-5">
                            ↗
                        </div>

                        <h3 class="text-lg font-bold text-slate-900">
                            Progress Tracking
                        </h3>

                        <p class="mt-3 text-slate-500 leading-7">
                            Track task status and see how your team is progressing.
                        </p>
                    </div>

                </div>
            </div>
        </section>
        <!-- How It Works -->
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-6">

                <div class="text-center mb-14">
                    <h2 class="text-3xl font-bold text-slate-900">
                        How It Works
                    </h2>

                    <p class="mt-4 text-slate-500">
                        Get started in three simple steps.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-10">

                    <!-- Step 1 -->
                    <div class="text-center">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-violet-100 text-violet-600 flex items-center justify-center text-xl font-bold">
                            01
                        </div>

                        <h3 class="mt-6 text-lg font-bold text-slate-900">
                            Create Your Team
                        </h3>

                        <p class="mt-3 text-slate-500 leading-7">
                            Create your workspace and invite your team members.
                        </p>
                    </div>

                    <!-- Step 2 -->
                    <div class="text-center">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-violet-100 text-violet-600 flex items-center justify-center text-xl font-bold">
                            02
                        </div>

                        <h3 class="mt-6 text-lg font-bold text-slate-900">
                            Create & Assign Tasks
                        </h3>

                        <p class="mt-3 text-slate-500 leading-7">
                            Organize your work and assign tasks to the right people.
                        </p>
                    </div>

                    <!-- Step 3 -->
                    <div class="text-center">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-violet-100 text-violet-600 flex items-center justify-center text-xl font-bold">
                            03
                        </div>

                        <h3 class="mt-6 text-lg font-bold text-slate-900">
                            Track Your Progress
                        </h3>

                        <p class="mt-3 text-slate-500 leading-7">
                            Monitor task statuses and keep your team moving forward.
                        </p>
                    </div>

                </div>
            </div>
        </section>
        <!-- Final CTA -->
        <section class="py-20 bg-violet-600">
            <div class="max-w-4xl mx-auto px-6 text-center">

                <h2 class="text-3xl md:text-4xl font-bold text-white">
                    Ready to Work Smarter?
                </h2>

                <p class="mt-5 text-violet-100 text-lg leading-8">
                    Bring your team together and manage your work in one place.
                </p>

                @auth
                    <a href="{{ route('dashboard') }}"
                       class="inline-block mt-8 px-8 py-3.5 rounded-xl bg-white text-violet-700 font-semibold hover:bg-violet-50 transition">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="inline-block mt-8 px-8 py-3.5 rounded-xl bg-white text-violet-700 font-semibold hover:bg-violet-50 transition">
                        Create Your Free Account
                    </a>
                @endauth

            </div>
        </section>        
    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 text-slate-400">

        <div class="max-w-7xl mx-auto px-6 py-14">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                <!-- Brand -->
                <div>
                    <a href="/" class="text-2xl font-bold text-white">
                        Tasks Pro
                    </a>

                    <p class="mt-4 text-sm leading-7 max-w-xs">
                        A simple and powerful workspace to manage tasks,
                        organize teams, and get work done.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-white font-semibold mb-5">
                        Quick Links
                    </h3>

                    <ul class="space-y-3 text-sm">
                        <li>
                            <a href="/" class="hover:text-white transition">
                                Home
                            </a>
                        </li>

                        @auth
                            <li>
                                <a href="{{ route('dashboard') }}" class="hover:text-white transition">
                                    Dashboard
                                </a>
                            </li>
                        @else
                            <li>
                                <a href="{{ route('login') }}" class="hover:text-white transition">
                                    Log in
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('register') }}" class="hover:text-white transition">
                                    Get Started
                                </a>
                            </li>
                        @endauth
                    </ul>
                </div>

                <!-- Product -->
                <div>
                    <h3 class="text-white font-semibold mb-5">
                        Product
                    </h3>

                    <ul class="space-y-3 text-sm">
                        <li>
                            <span>Task Management</span>
                        </li>

                        <li>
                            <span>Team Collaboration</span>
                        </li>

                        <li>
                            <span>Progress Tracking</span>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="border-t border-slate-800 mt-12 pt-6 flex flex-col sm:flex-row justify-between items-center gap-4">

                <p class="text-sm">
                    © {{ date('Y') }} Tasks Pro. All rights reserved.
                </p>

                <p class="text-sm">
                    Built for better teamwork.
                </p>

            </div>

        </div>

    </footer>

</body>
</html>