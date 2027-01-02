@extends('layouts.app')

@section('title', 'Masuk - JobVault')

@section('content')
@php($lockoutSeconds = session('lockout_seconds'))

<div class="mx-auto w-full max-w-md">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink sm:text-3xl">Masuk</h1>
        <p class="mt-1 text-sm text-muted">Gunakan username dan password akun JobVault kamu.</p>
    </div>

    <div class="sheet mt-6 p-5 sm:p-6">
        @if ($errors->any())
            <div role="alert" class="mb-5 border border-alert-ink/40 bg-alert-bg px-4 py-3 text-sm text-alert-ink">
                <p class="font-medium">Masuk gagal. Periksa kembali data yang diisi.</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>
                            @if ($lockoutSeconds)
                                Terlalu banyak percobaan login. <span data-countdown-seconds="{{ $lockoutSeconds }}">Coba lagi dalam {{ $lockoutSeconds }} detik.</span>
                            @else
                                {{ $error }}
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="username" class="mb-1.5 block text-sm font-medium text-ink">Username</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus autocomplete="username" autocapitalize="none" spellcheck="false" class="field-input" @error('username') aria-invalid="true" aria-describedby="username-error" @enderror>
                @error('username')
                    <p id="username-error" class="mt-1 text-sm text-alert-ink">
                        @if ($lockoutSeconds)
                            Terlalu banyak percobaan login. <span data-countdown-seconds="{{ $lockoutSeconds }}">Coba lagi dalam {{ $lockoutSeconds }} detik.</span>
                        @else
                            {{ $message }}
                        @endif
                    </p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-ink">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="field-input" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                @error('password')
                    <p id="password-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-muted">
                <input type="checkbox" name="remember" value="1" class="size-4 accent-forest" @checked(old('remember'))>
                Ingat saya
            </label>

            <button type="submit" class="btn btn-primary w-full" data-loading-label="Memproses...">
                Masuk
            </button>
        </form>

        <p class="mt-5 text-sm text-muted">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-medium text-forest underline underline-offset-2 hover:text-forest-dark">Daftar</a>
        </p>
    </div>
</div>
@endsection
