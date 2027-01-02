@extends('layouts.app')

@section('title', 'Ganti Password - JobVault')

@section('content')
<div class="mx-auto w-full max-w-md">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink sm:text-3xl">Ganti Password</h1>
        <p class="mt-1 text-sm text-muted">Masukkan password saat ini, lalu password baru.</p>
    </div>

    <div class="sheet mt-6 p-5 sm:p-6">
        @php
            $updatePasswordErrors = $errors->updatePassword;
        @endphp

        @if (session('status') === 'password-updated')
            <div role="status" class="mb-5 border border-ok-ink/40 bg-ok-bg px-4 py-3 text-sm font-medium text-ok-ink">
                Password berhasil diperbarui.
            </div>
        @endif

        @if ($updatePasswordErrors->any())
            <div role="alert" class="mb-5 border border-alert-ink/40 bg-alert-bg px-4 py-3 text-sm text-alert-ink">
                <p class="font-medium">Password gagal diperbarui. Periksa kembali data yang diisi.</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($updatePasswordErrors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('user-password.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="mb-1.5 block text-sm font-medium text-ink">Password Saat Ini</label>
                <input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="field-input" @if ($updatePasswordErrors->has('current_password')) aria-invalid="true" aria-describedby="current-password-error" @endif>
                @if ($updatePasswordErrors->has('current_password'))
                    <p id="current-password-error" class="mt-1 text-sm text-alert-ink">{{ $updatePasswordErrors->first('current_password') }}</p>
                @endif
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-ink">Password Baru</label>
                <input id="password" name="password" type="password" required autocomplete="new-password" class="field-input" @if ($updatePasswordErrors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif>
                @if ($updatePasswordErrors->has('password'))
                    <p id="password-error" class="mt-1 text-sm text-alert-ink">{{ $updatePasswordErrors->first('password') }}</p>
                @endif
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-ink">Konfirmasi Password Baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="field-input">
            </div>

            <button type="submit" class="btn btn-primary w-full" data-loading-label="Menyimpan...">
                Simpan Password Baru
            </button>
        </form>
    </div>

    <p class="mt-5 text-sm">
        <a href="{{ route('dashboard') }}" class="font-medium text-forest underline underline-offset-2 hover:text-forest-dark">Kembali ke Dashboard</a>
    </p>
</div>
@endsection
