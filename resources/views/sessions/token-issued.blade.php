@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-2xl space-y-4">
        <p class="text-sm text-secondary">
            Token API untuk <span class="text-primary">{{ $session->label }}</span> ({{ $session->topic_id }}).
            Nama token: <span class="text-secondary">{{ $tokenName }}</span>.
        </p>

        <div class="rounded-lg border border-amber-500/40 bg-amber-500/10 px-4 py-3 text-sm text-amber-200" role="alert">
            Simpan token ini sekarang. Nilai lengkap tidak akan ditampilkan lagi setelah Anda meninggalkan halaman ini.
        </div>

        <div>
            <label for="issued-token" class="mb-1 block text-sm text-secondary">Token</label>
            <div class="flex flex-col gap-2 sm:flex-row">
                <input id="issued-token" type="text" readonly value="{{ $plainTextToken }}"
                       class="min-h-11 flex-1 rounded-lg border border-hairline bg-surface-base px-3 font-mono text-xs text-primary focus:outline-none focus:ring-2 focus:ring-accent/40">
                <button type="button" id="copy-token"
                        class="inline-flex min-h-11 sm:min-h-9 shrink-0 items-center justify-center whitespace-nowrap rounded-card border border-hairline/80 px-3.5 text-center text-sm font-medium text-secondary hover:bg-surface-raised/60 hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
                    Salin
                </button>
            </div>
            <span id="copy-status" class="text-xs" role="status" aria-live="polite"></span>
        </div>

        <a href="{{ route('sessions') }}"
           class="inline-flex min-h-11 sm:min-h-9 items-center justify-center rounded-card border border-hairline/80 px-3.5 text-center text-sm font-medium text-secondary hover:bg-surface-raised/60 hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
            Kembali ke daftar sesi
        </a>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const input = document.getElementById('issued-token');
            const copyBtn = document.getElementById('copy-token');
            const statusEl = document.getElementById('copy-status');
            const defaultLabel = 'Salin';

            function selectTokenInput() {
                if (!input) {
                    return;
                }
                input.select();
                input.setSelectionRange(0, input.value.length);
            }

            function copyWithLegacy(text) {
                const textarea = document.createElement('textarea');
                textarea.value = text;
                textarea.style.position = 'fixed';
                textarea.style.top = '-9999px';
                document.body.appendChild(textarea);
                textarea.select();
                textarea.setSelectionRange(0, textarea.value.length);
                const ok = document.execCommand('copy');
                document.body.removeChild(textarea);
                input.focus();
                return ok;
            }

            async function copyToken(text) {
                if (window.isSecureContext && typeof navigator.clipboard?.writeText === 'function') {
                    try {
                        await navigator.clipboard.writeText(text);
                        return true;
                    } catch (e) {
                        return copyWithLegacy(text);
                    }
                }

                return copyWithLegacy(text);
            }

            function resetCopyFeedback() {
                if (copyBtn) {
                    copyBtn.textContent = defaultLabel;
                }
                if (statusEl) {
                    statusEl.textContent = '';
                }
            }

            function showCopyFeedback(success) {
                if (!copyBtn) {
                    return;
                }
                if (success) {
                    copyBtn.textContent = 'Tersalin';
                    if (statusEl) {
                        statusEl.textContent = 'Token tersalin.';
                    }
                } else {
                    copyBtn.textContent = 'Gagal, salin manual';
                    if (statusEl) {
                        statusEl.textContent = 'Tidak bisa menyalin otomatis, tekan Ctrl+C setelah token terseleksi.';
                    }
                    selectTokenInput();
                }
                window.setTimeout(resetCopyFeedback, 3000);
            }

            input?.addEventListener('click', selectTokenInput);
            input?.addEventListener('focus', selectTokenInput);

            copyBtn?.addEventListener('click', function () {
                if (!input) {
                    return;
                }
                const text = input.value;
                copyToken(text).then(function (success) {
                    showCopyFeedback(success);
                });
            });
        })();
    </script>
@endpush
