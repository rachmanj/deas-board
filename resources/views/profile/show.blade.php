@extends('layouts.app')

@section('content')
    @if($errors->any())
        <div class="mb-4 rounded-lg border border-red-900/50 bg-red-950/40 px-4 py-3 text-sm text-danger" role="alert">
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mx-auto max-w-lg space-y-6">
        <div class="rounded-card border border-hairline bg-surface-card p-4 sm:p-6">
            <h2 class="mb-3 text-base font-semibold text-primary">Akun</h2>
            <dl class="space-y-2 text-sm">
                <div>
                    <dt class="text-secondary">Nama</dt>
                    <dd class="text-primary">{{ auth()->user()->name }}</dd>
                </div>
                <div>
                    <dt class="text-secondary">Email</dt>
                    <dd class="text-primary">{{ auth()->user()->email }}</dd>
                </div>
            </dl>
        </div>

        <div class="rounded-card border border-hairline bg-surface-card p-4 sm:p-6">
            <h2 class="mb-4 text-base font-semibold text-primary">Ganti kata sandi</h2>
            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4"
                  x-data="submitForm()" @submit="onFormSubmit">
                @csrf
                @method('PATCH')
                <div>
                    <label for="current_password" class="mb-1 block text-sm text-secondary">Kata sandi sekarang</label>
                    <input id="current_password" name="current_password" type="password" required autocomplete="current-password"
                           class="min-h-11 w-full rounded-lg border border-hairline bg-surface-base px-3 text-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40 @error('current_password') border-red-800 @enderror">
                    @error('current_password')
                        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password" class="mb-1 block text-sm text-secondary">Kata sandi baru</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                           class="min-h-11 w-full rounded-lg border border-hairline bg-surface-base px-3 text-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40">
                    <p class="mt-1 text-xs text-secondary">Minimal 12 karakter.</p>
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1 block text-sm text-secondary">Ulangi kata sandi baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="min-h-11 w-full rounded-lg border border-hairline bg-surface-base px-3 text-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40">
                </div>
                <button type="submit" :disabled="processing"
                        class="inline-flex min-h-11 sm:min-h-9 items-center justify-center rounded-card bg-accent/90 px-3.5 text-center text-sm font-medium text-on-accent shadow-sm hover:bg-accent active:bg-accent/85 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card disabled:opacity-60"
                        data-submit-label="Simpan kata sandi"
                        x-text="buttonText()">
                    Simpan kata sandi
                </button>
            </form>
        </div>
    </div>
@endsection
