@extends('layouts.app')

@section('title', 'Daftar - JobVault')

@section('content')
<div class="mx-auto w-full max-w-md">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink sm:text-3xl">Daftar</h1>
        <p class="mt-1 text-sm text-muted">Buat akun untuk menyimpan arsip lowongan pribadimu.</p>
    </div>

    <div class="sheet mt-6 p-5 sm:p-6">
        @if ($errors->any())
            <div role="alert" class="mb-5 border border-alert-ink/40 bg-alert-bg px-4 py-3 text-sm text-alert-ink">
                <p class="font-medium">Pendaftaran gagal. Periksa kembali data yang diisi.</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-ink">Nama</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" class="field-input" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                @error('name')
                    <p id="name-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="username" class="mb-1.5 block text-sm font-medium text-ink">Username</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" required autocomplete="username" autocapitalize="none" spellcheck="false" class="field-input" @error('username') aria-invalid="true" aria-describedby="username-error" @enderror>
                <p class="mt-1 text-xs text-muted">Gunakan huruf, angka, garis bawah, atau tanda hubung.</p>
                @error('username')
                    <p id="username-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-ink">Password</label>
                <input id="password" name="password" type="password" required autocomplete="new-password" class="field-input" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                @error('password')
                    <p id="password-error" class="mt-1 text-sm text-alert-ink">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-ink">Konfirmasi Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="field-input">
            </div>

            <button type="submit" class="btn btn-primary w-full" data-loading-label="Memproses...">
                Buat Akun
            </button>
        </form>

        <p class="mt-5 text-sm text-muted">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-medium text-forest underline underline-offset-2 hover:text-forest-dark">Masuk</a>
        </p>
    </div>
</div>
@endsection
