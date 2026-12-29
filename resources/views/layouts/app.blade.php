<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JobVault - Arsip Lowongan Pribadi')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <header class="border-b border-rule bg-sheet">
        <nav aria-label="Navigasi utama" class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="flex flex-wrap items-center justify-between gap-2 py-3 sm:gap-3">
                <a href="{{ route('dashboard') }}" class="text-xl font-semibold tracking-tight text-ink sm:text-2xl">
                    JobVault
                </a>
                <a href="{{ route('job-listings.create') }}" class="btn btn-primary px-3 sm:px-4">
                    Tambah Lowongan
                </a>
            </div>
            <div class="-mx-4 flex gap-1 overflow-x-auto border-t border-rule px-4 sm:-mx-6 sm:px-6">
                <a href="{{ route('dashboard') }}"
                   aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}"
                   class="inline-flex min-h-11 shrink-0 items-center border-b-2 px-3 text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'border-forest text-ink' : 'border-transparent text-muted hover:border-rule hover:text-ink' }}">
                    Dashboard
                </a>
                <a href="{{ route('job-listings.index') }}"
                   aria-current="{{ request()->routeIs('job-listings.*') ? 'page' : 'false' }}"
                   class="inline-flex min-h-11 shrink-0 items-center border-b-2 px-3 text-sm font-medium transition-colors {{ request()->routeIs('job-listings.*') ? 'border-forest text-ink' : 'border-transparent text-muted hover:border-rule hover:text-ink' }}">
                    Arsip Lowongan
                </a>
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-8">
        @if(session('success'))
            <div role="status" class="mb-5 border border-ok-ink/40 bg-ok-bg px-4 py-3 text-sm font-medium text-ok-ink sm:mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div role="alert" class="mb-5 border border-alert-ink/40 bg-alert-bg px-4 py-3 text-sm font-medium text-alert-ink sm:mb-6">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-rule bg-sheet">
        <div class="mx-auto max-w-6xl px-4 py-5 text-xs text-muted sm:px-6 sm:text-sm">
            JobVault &copy; {{ date('Y') }}, arsip lowongan pribadi
        </div>
    </footer>
</body>
</html>
