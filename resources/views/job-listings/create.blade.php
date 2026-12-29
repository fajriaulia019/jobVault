@extends('layouts.app')

@section('title', 'Tambah Lowongan - JobVault')

@section('content')
<div class="mx-auto max-w-3xl space-y-4 sm:space-y-6">
    <div>
        <a href="{{ route('job-listings.index') }}" class="text-sm font-medium text-forest underline-offset-2 hover:underline">Kembali ke Arsip Lowongan</a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-ink sm:text-3xl">Tambah Lowongan</h1>
        <p class="mt-1 text-sm text-muted">Salin deskripsi dan persyaratan lengkap agar arsip tetap terbaca meski tautan sumber hilang</p>
    </div>

    @include('partials.job-form')
</div>
@endsection
