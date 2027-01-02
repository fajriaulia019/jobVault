<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JobVault - Arsip Lowongan Pribadi')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <header id="site-header" class="site-header">
        <nav aria-label="Navigasi utama" class="site-nav">
            <div class="site-nav-row">
                <a href="{{ route('dashboard') }}" class="site-brand">JobVault</a>

                <div class="hidden items-center gap-1 md:flex">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}"
                           class="site-nav-link {{ request()->routeIs('dashboard') ? 'site-nav-link-active' : '' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('job-listings.index') }}"
                           aria-current="{{ request()->routeIs('job-listings.index', 'job-listings.show', 'job-listings.edit') ? 'page' : 'false' }}"
                           class="site-nav-link {{ request()->routeIs('job-listings.index', 'job-listings.show', 'job-listings.edit') ? 'site-nav-link-active' : '' }}">
                            Arsip Lowongan
                        </a>
                        <a href="{{ route('job-listings.create') }}" class="btn btn-primary ml-2 px-4">
                            Tambah Lowongan
                        </a>
                        <a href="{{ route('password.edit') }}"
                           aria-current="{{ request()->routeIs('password.edit') ? 'page' : 'false' }}"
                           class="site-nav-link {{ request()->routeIs('password.edit') ? 'site-nav-link-active' : '' }}">
                            Ganti Password
                        </a>
                        <span class="ml-2 max-w-32 truncate text-sm text-muted">{{ auth()->user()->username }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="ml-1">
                            @csrf
                            <button type="submit" class="site-nav-link">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="site-nav-link">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-primary ml-1 px-4">Daftar</a>
                    @endauth
                </div>

                <button type="button" id="nav-toggle" class="nav-toggle" aria-controls="site-menu" aria-expanded="false" aria-label="Buka menu">
                    <span class="nav-toggle-line"></span>
                    <span class="nav-toggle-line"></span>
                    <span class="nav-toggle-line"></span>
                </button>
            </div>

            <div id="site-menu" class="hidden border-t border-rule px-4 py-3 sm:px-6 md:hidden">
                <ul class="flex flex-col gap-1">
                    @auth
                        <li>
                            <a href="{{ route('dashboard') }}"
                               aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}"
                               class="site-nav-link w-full {{ request()->routeIs('dashboard') ? 'site-nav-link-active' : '' }}">
                                Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('job-listings.index') }}"
                               aria-current="{{ request()->routeIs('job-listings.index', 'job-listings.show', 'job-listings.edit') ? 'page' : 'false' }}"
                               class="site-nav-link w-full {{ request()->routeIs('job-listings.index', 'job-listings.show', 'job-listings.edit') ? 'site-nav-link-active' : '' }}">
                                Arsip Lowongan
                            </a>
                        </li>
                        <li class="mt-1">
                            <a href="{{ route('job-listings.create') }}" class="btn btn-primary w-full">
                                Tambah Lowongan
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('password.edit') }}"
                               aria-current="{{ request()->routeIs('password.edit') ? 'page' : 'false' }}"
                               class="site-nav-link w-full {{ request()->routeIs('password.edit') ? 'site-nav-link-active' : '' }}">
                                Ganti Password
                            </a>
                        </li>
                        <li class="px-3 py-2 text-sm text-muted">Masuk sebagai {{ auth()->user()->username }}</li>
                        <li class="mt-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-secondary w-full">Keluar</button>
                            </form>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('login') }}" class="site-nav-link w-full">Masuk</a>
                        </li>
                        <li class="mt-1">
                            <a href="{{ route('register') }}" class="btn btn-primary w-full">Daftar</a>
                        </li>
                    @endauth
                </ul>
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
