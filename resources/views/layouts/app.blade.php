
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tasks Pro')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <div class="min-h-screen flex">

        <!-- Sidebar -->
        <aside class="hidden lg:flex lg:w-64 bg-white border-r border-slate-200 flex-col shrink-0">

            <div class="h-20 flex items-center px-7 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-violet-600 text-white flex items-center justify-center font-bold text-xl">
                    T
                </div>
                <span class="ml-3 text-xl font-bold tracking-tight text-slate-900">
                    Tasks Pro
                </span>
            </div>


            <nav class="flex-1 px-4 py-6 space-y-2">

                <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Workspace
                </p>

                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3 py-3 rounded-xl font-semibold transition
                   {{ request()->routeIs('dashboard') ? 'bg-violet-50 text-violet-700' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span>▦</span>
                    <span>Dashboard</span>
                </a>

                <!-- My Teams -->
                <a href="{{ route('teams.index') }}"
                   class="flex items-center gap-3 px-3 py-3 rounded-xl font-semibold transition
                   {{ request()->routeIs('teams.*') ? 'bg-violet-50 text-violet-700' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span>👥</span>
                    <span>My Teams</span>
                </a>

                <!-- My Assigned Tasks -->
                <a href="{{ route('my-tasks.index') }}"
                   class="flex items-center gap-3 px-3 py-3 rounded-xl font-semibold transition
                   {{ request()->routeIs('my-tasks.*') ? 'bg-violet-50 text-violet-700' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span>✓</span>
                    <span>My Assigned Tasks</span>
                </a>

            </nav>


            <div class="p-5 border-t border-slate-100">
                <p class="text-xs text-slate-400">Tasks Pro</p>
                <p class="text-sm font-medium text-slate-600 mt-1">Workspace Management</p>
            </div>

        </aside>

        <!-- Main Content -->
        <div class="flex-1 min-w-0 flex flex-col">

        <!-- Header -->
        <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-5 lg:px-8">

            <!-- Left Side -->
            <div class="flex items-center gap-4">

                <button
                    type="button"
                    class="lg:hidden w-10 h-10 flex items-center justify-center rounded-xl hover:bg-slate-100 text-slate-700"
                    onclick="openMobileMenu()">
                    ☰
                </button>

                <div>
                    <h1 class="text-xl font-bold text-slate-900">
                        @yield('page-heading', 'Workspace')
                    </h1>

                    <p class="text-sm text-slate-400 mt-1 hidden sm:block">
                        Manage your work efficiently
                    </p>
                </div>

            </div>

            <!-- Right Side -->
            <div class="flex items-center gap-3">

                <div class="hidden sm:block text-right">
                    <p class="text-sm font-semibold text-slate-800">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs text-slate-400 mt-0.5">
                        Workspace Member
                    </p>
                </div>

                <div class="w-10 h-10 rounded-full bg-violet-100 border border-violet-200 text-violet-700 flex items-center justify-center font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

            </div>

        </header>

            <!-- Toast Notifications -->
            <div id="toast-container"
                 class="fixed top-5 right-5 z-[100] flex flex-col gap-3 w-[calc(100%-2.5rem)] max-w-sm pointer-events-none">
            </div>

            <!-- Mobile Menu Overlay -->
            <div
                id="mobile-overlay"
                class="hidden fixed inset-0 bg-slate-900/50 z-40 lg:hidden"
                onclick="closeMobileMenu()">
            </div>

            <!-- Mobile Side Drawer -->
            <aside
                id="mobile-menu"
                class="fixed top-0 left-0 h-full w-72 max-w-[85vw] bg-white shadow-xl z-50 transform -translate-x-full invisible transition-transform duration-300 ease-in-out lg:hidden">

                <!-- Drawer Header -->
                <div class="h-20 flex items-center justify-between px-6 border-b border-slate-100">

                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-xl bg-violet-600 text-white flex items-center justify-center font-bold text-xl">
                            T
                        </div>

                        <span class="ml-3 text-xl font-bold text-slate-900">
                            Tasks Pro
                        </span>
                    </div>

                    <button
                        type="button"
                        onclick="closeMobileMenu()"
                        class="w-9 h-9 rounded-lg hover:bg-slate-100 text-slate-500 text-xl">
                        ×
                    </button>

                </div>

                <!-- Drawer Navigation -->
                <nav class="px-4 py-6 space-y-2">

                    <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Workspace
                    </p>

                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3 py-3 rounded-xl font-semibold
                       {{ request()->routeIs('dashboard') ? 'bg-violet-50 text-violet-700' : 'text-slate-600 hover:bg-slate-100' }}">
                        <span>▦</span>
                        Dashboard
                    </a>

                    <a href="{{ route('teams.index') }}"
                       class="flex items-center gap-3 px-3 py-3 rounded-xl font-semibold
                       {{ request()->routeIs('teams.*') ? 'bg-violet-50 text-violet-700' : 'text-slate-600 hover:bg-slate-100' }}">
                        <span>👥</span>
                        My Teams
                    </a>

                    <a href="{{ route('my-tasks.index') }}"
                       class="flex items-center gap-3 px-3 py-3 rounded-xl font-semibold
                       {{ request()->routeIs('my-tasks.*') ? 'bg-violet-50 text-violet-700' : 'text-slate-600 hover:bg-slate-100' }}">
                        <span>✓</span>
                        My Assigned Tasks
                    </a>

                </nav>

            </aside>

            <!-- Page Content -->
            <main class="flex-1 p-5 sm:p-6 lg:p-8">
                <div class="max-w-7xl mx-auto">
                    @yield('content')
                </div>
            </main>

        </div>

    </div>

    <script>
        function openMobileMenu() {
            document.getElementById('mobile-menu').classList.remove('-translate-x-full');
            document.getElementById('mobile-menu').classList.remove('invisible');
            document.getElementById('mobile-overlay').classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeMobileMenu() {
            document.getElementById('mobile-menu').classList.add('-translate-x-full');
            document.getElementById('mobile-menu').classList.add('invisible');
            document.getElementById('mobile-overlay').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    </script>
    <script>
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            while (container.children.length >= 3) {
                container.firstElementChild.remove();
            }

            const toast = document.createElement('div');

            const styles = {
                success: 'bg-green-50 border-green-200 text-green-700',
                error: 'bg-red-50 border-red-200 text-red-700',
                warning: 'bg-amber-50 border-amber-200 text-amber-700',
                info: 'bg-blue-50 border-blue-200 text-blue-700'
            };

            const icons = {
                success: '✓',
                error: '!',
                warning: '⚠',
                info: 'i'
            };

            toast.className = `
                pointer-events-auto
                flex items-center gap-3
                p-4 rounded-xl border shadow-lg
                text-sm font-medium
                ${styles[type] || styles.success}
                transition-all duration-300
            `;

            const icon = document.createElement('span');
            icon.className = 'text-lg font-bold';
            icon.textContent = icons[type] || icons.success;

            const text = document.createElement('span');
            text.textContent = message;

            const closeButton = document.createElement('button');
            closeButton.type = 'button';
            closeButton.textContent = '×';
            closeButton.className = 'ml-auto text-lg opacity-60 hover:opacity-100 transition';

            function removeToast() {
                if (toast.classList.contains('opacity-0')) return;

                toast.classList.add('opacity-0', 'translate-x-5');

                setTimeout(() => {
                    toast.remove();
                }, 300);
            }

            closeButton.addEventListener('click', removeToast);

            toast.appendChild(icon);
            toast.appendChild(text);
            toast.appendChild(closeButton);

            toast.classList.add('opacity-0', 'translate-x-5');

            container.appendChild(toast);

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    toast.classList.remove('opacity-0', 'translate-x-5');
                });
            });

            setTimeout(removeToast, 4000);
        }

        @if(session('success'))
            showToast(@json(session('success')), 'success');
        @endif

        @if(session('error'))
            showToast(@json(session('error')), 'error');
        @endif
    </script>

    <x-confirm-modal />

    <!-- Global confirmation modal -->
    <script>
        let pendingConfirmForm = null;
        let allowNextSubmit = false;

        function openConfirmModal(form, options = {}) {
            pendingConfirmForm = form;

            const modal = document.getElementById('confirm-modal');
            const icon = document.getElementById('confirm-modal-icon');
            const title = document.getElementById('confirm-modal-title');
            const message = document.getElementById('confirm-modal-message');
            const button = document.getElementById('confirm-modal-button');

            title.textContent = options.title || 'Are you sure?';
            message.textContent = options.message || 'Please confirm this action.';
            button.textContent = options.buttonText || 'Confirm';

            if (options.type === 'danger') {
                icon.className = 'w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center text-2xl mb-5';
                button.className = 'px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-semibold transition';
                icon.textContent = '!';
            } else {
                icon.className = 'w-12 h-12 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center text-2xl mb-5';
                button.className = 'px-4 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white font-semibold transition';
                icon.textContent = '?';
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeConfirmModal() {
            const modal = document.getElementById('confirm-modal');

            modal.classList.add('hidden');
            modal.classList.remove('flex');

            pendingConfirmForm = null;
        }

        function confirmModalAction() {
            if (!pendingConfirmForm) return;

            const form = pendingConfirmForm;

            closeConfirmModal();

            allowNextSubmit = true;
            form.requestSubmit();
        }

        document.addEventListener('submit', function (event) {
            const form = event.target;

            if (allowNextSubmit) {
                allowNextSubmit = false;
                return;
            }

            if (!form.matches('form[data-confirm]')) return;

            event.preventDefault();

            openConfirmModal(form, {
                title: form.dataset.confirmTitle,
                message: form.dataset.confirmMessage,
                buttonText: form.dataset.confirmButton,
                type: form.dataset.confirmType || 'danger'
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeConfirmModal();
            }
        });
    </script>

    <script>

        // Prevent duplicate form submissions
        document.addEventListener('submit', function (event) {

            const form = event.target;

            // Skip forms that are already prevented by another script
            if (event.defaultPrevented) return;

            // Skip GET forms
            if (form.method.toLowerCase() === 'get') return;

            // Allow specific forms to opt out
            if (form.hasAttribute('data-no-loading')) return;

            // Find the submit button
            const button = event.submitter || form.querySelector(
                'button[type="submit"], input[type="submit"], button:not([type])'
            );

            if (!button || button.disabled) return;

            // Disable the button
            button.disabled = true;

            button.classList.add(
                'opacity-70',
                'cursor-not-allowed'
            );

            // Set loading text
            const loadingText = button.dataset.loadingText || 'Processing...';

            if (button.tagName === 'INPUT') {
                button.value = loadingText;
            } else {
                const label = button.querySelector('[data-button-label]');

                if (label) {
                    label.textContent = loadingText;
                } else if (button.children.length === 0) {
                    button.textContent = loadingText;
                }
            }

        });
        
    </script>
</body>
</html>
