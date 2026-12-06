@extends('layouts.app')

@php
    use App\Support\ActorLabel;

    $formatLogChanges = function ($log) {
        if (! is_array($log->changes) || $log->changes === []) {
            return 'Belum diisi';
        }
        $parts = [];
        foreach ($log->changes as $key => $value) {
            if (is_array($value) && array_key_exists('old', $value) && array_key_exists('new', $value)) {
                $parts[] = $key.': '.$value['old'].' → '.$value['new'];
            } else {
                $parts[] = $key.': '.json_encode($value, JSON_UNESCAPED_UNICODE);
            }
        }

        return implode('; ', $parts);
    };
@endphp

@section('content')
    <div class="overflow-x-hidden">
        <div class="mb-4">
            <a href="{{ route('tasks.index') }}" class="text-sm text-accent hover:text-accent-strong focus:outline-none focus-visible:ring-2 focus-visible:ring-accent">
                ← Kembali ke daftar
            </a>
        </div>

        <div class="flex flex-col gap-4 lg:flex-row lg:items-start">
            <div class="min-w-0 max-w-[72ch] flex-1 space-y-4">
                <div class="rounded-card border border-hairline bg-surface-card p-4 sm:p-6">
                    <p class="font-mono text-xs text-secondary">{{ $task->code }}</p>
                    <h2 class="mt-1 break-words text-xl font-semibold text-primary">{{ $task->title }}</h2>

                    @if($task->labels->isNotEmpty())
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach($task->labels as $label)
                                <span class="status-badge break-words bg-surface-raised/50 px-2.5 py-0.5 text-xs text-secondary">{{ $label->name }}</span>
                            @endforeach
                        </div>
                    @endif

                    <h3 class="mt-4 text-xs font-medium uppercase tracking-wide text-tertiary">Deskripsi</h3>
                    @if($task->description_md)
                        <div class="prose prose-invert prose-board max-w-none text-sm text-secondary mt-4 break-words">
                            {!! \Illuminate\Support\Str::markdown($task->description_md) !!}
                        </div>
                    @else
                        <p class="mt-4 text-sm text-secondary">Belum ada deskripsi</p>
                    @endif
                </div>

                @php
                    $taskTabUrl = fn (string $tab) => route('tasks.show', ['task' => $task, 'tab' => $tab]);
                    $tabLinkClass = fn (string $tab) => $activeTab === $tab
                        ? 'border-b-2 border-accent text-accent'
                        : 'text-secondary hover:text-primary';
                @endphp
                <div class="rounded-card border border-hairline bg-surface-card" id="diskusi">
                    <div class="flex flex-wrap border-b border-hairline" role="tablist">
                        <a href="{{ $taskTabUrl('diskusi') }}" role="tab"
                           aria-selected="{{ $activeTab === 'diskusi' ? 'true' : 'false' }}"
                           class="min-h-11 sm:min-h-9 px-4 text-sm font-medium focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent/60 {{ $tabLinkClass('diskusi') }}">
                            Diskusi
                        </a>
                        <a href="{{ $taskTabUrl('status') }}" role="tab"
                           aria-selected="{{ $activeTab === 'status' ? 'true' : 'false' }}"
                           class="min-h-11 sm:min-h-9 inline-flex items-center px-4 text-sm font-medium focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent/60 {{ $tabLinkClass('status') }}">
                            Riwayat status
                        </a>
                        <a href="{{ $taskTabUrl('perubahan') }}" role="tab"
                           aria-selected="{{ $activeTab === 'perubahan' ? 'true' : 'false' }}"
                           class="min-h-11 sm:min-h-9 inline-flex items-center px-4 text-sm font-medium focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent/60 {{ $tabLinkClass('perubahan') }}">
                            Riwayat perubahan
                        </a>
                    </div>

                    <div class="p-4 sm:p-6">
                        <div role="tabpanel" class="space-y-4" @if($activeTab !== 'diskusi') hidden @endif>
                            @if($errors->any())
                                <div class="rounded-lg border border-red-900/50 bg-red-950/40 px-4 py-3 text-sm text-danger" role="alert">
                                    <ul class="list-inside list-disc">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if($topLevelComments->isEmpty())
                                <p class="text-sm text-secondary">Belum ada komentar. Jadilah yang pertama menulis di diskusi ini.</p>
                            @else
                                <div class="space-y-4">
                                    @foreach($topLevelComments as $comment)
                                        @include('partials.comment-item', [
                                            'comment' => $comment,
                                            'task' => $task,
                                            'allComments' => $allComments,
                                            'depth' => 0,
                                        ])
                                    @endforeach
                                </div>
                            @endif

                            <form method="POST" action="{{ route('tasks.comments.store', $task) }}" class="space-y-2 border-t border-hairline pt-4"
                                  x-data="submitForm('Mengirim...')" @submit="onFormSubmit">
                                @csrf
                                <input type="hidden" name="form_nonce" value="{{ $commentFormNonce }}">
                                <label for="new-comment" class="block text-sm font-medium text-secondary">Tulis komentar</label>
                                @include('partials.mention-textarea', [
                                    'id' => 'new-comment',
                                    'name' => 'body_md',
                                    'rows' => 4,
                                    'placeholder' => 'Markdown didukung. Ketik @ untuk menyebut sesi atau pengguna.',
                                    'required' => true,
                                    'value' => old('body_md'),
                                ])
                                <button type="submit" :disabled="processing"
                                        class="inline-flex min-h-11 sm:min-h-9 items-center justify-center rounded-card bg-accent/90 px-3.5 text-center text-sm font-medium text-on-accent shadow-sm hover:bg-accent active:bg-accent/85 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card disabled:opacity-60"
                                        data-submit-label="Kirim komentar"
                                        x-text="buttonText()">
                                    Kirim komentar
                                </button>
                            </form>
                        </div>

                        <div role="tabpanel" @if($activeTab !== 'status') hidden @endif>
                            @if($updates->isEmpty())
                                <p class="text-sm text-secondary">Belum ada perubahan status.</p>
                            @else
                                <ul class="divide-y divide-hairline text-sm">
                                    @foreach($updates as $update)
                                        <li class="py-3">
                                            <div class="flex flex-wrap gap-2 text-secondary">
                                                <span>{{ $statusLabels[$update->from_status] ?? $update->from_status }}</span>
                                                <span class="text-secondary">→</span>
                                                <span>{{ $statusLabels[$update->to_status] ?? $update->to_status }}</span>
                                            </div>
                                            @if($update->note)
                                                <p class="mt-1 break-words text-secondary">{{ $update->note }}</p>
                                            @endif
                                            @if($update->evidence)
                                                <p class="mt-1 break-words text-xs text-secondary">Bukti: {{ $update->evidence }}</p>
                                            @endif
                                            <p class="mt-1 text-xs text-secondary">
                                                {{ $update->created_at?->format('d M Y H:i') }}
                                                · {{ ActorLabel::label($update->actor_type, $update->actor_id) }}
                                            </p>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div role="tabpanel" id="riwayat-perubahan" @if($activeTab !== 'perubahan') hidden @endif>
                            @if($activityLogs->isEmpty())
                                <p class="text-sm text-secondary">Belum ada aktivitas tercatat.</p>
                            @else
                                <ul class="divide-y divide-hairline text-sm">
                                    @foreach($activityLogs as $log)
                                        <li class="py-3">
                                            <p class="break-words text-secondary">
                                                <span class="font-mono text-xs text-accent/90">{{ $log->action }}</span>
                                                · {{ $formatLogChanges($log) }}
                                            </p>
                                            <p class="mt-1 text-xs text-secondary">
                                                {{ $log->created_at?->format('d M Y H:i') }}
                                                · {{ ActorLabel::label($log->actor_type, $log->actor_id) }}
                                            </p>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <aside class="w-full shrink-0 rounded-card border border-hairline bg-surface-card p-4 text-sm lg:sticky lg:top-20 lg:w-72">
                <div class="mb-4 flex items-center justify-between gap-2">
                    <h3 class="font-semibold text-primary">Detail</h3>
                    <a href="{{ route('tasks.edit', $task) }}"
                       class="inline-flex min-h-11 sm:min-h-9 items-center justify-center rounded-card border border-hairline/80 px-3.5 text-xs font-medium text-accent hover:bg-surface-raised/60 hover:text-accent-strong focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
                        Ubah
                    </a>
                </div>
                <dl class="space-y-3.5">
                    <div class="grid grid-cols-1 gap-0.5">
                        <dt class="text-xs text-tertiary">Status</dt>
                        <dd class="break-words text-primary">{{ $statusLabels[$task->status] ?? $task->status }}</dd>
                    </div>
                    <div class="grid grid-cols-1 gap-0.5">
                        <dt class="text-xs text-tertiary">Prioritas</dt>
                        <dd class="break-words text-primary">{{ $priorityLabels[$task->priority] ?? $task->priority }}</dd>
                    </div>
                    <div class="grid grid-cols-1 gap-0.5">
                        <dt class="text-xs text-tertiary">Sesi penanggung jawab</dt>
                        <dd class="break-words text-primary">
                            @if($task->assigneeSession)
                                {{ $task->assigneeSession->label }} ({{ $task->assigneeSession->topic_id }})
                            @else
                                Belum ada
                            @endif
                        </dd>
                    </div>
                    <div class="grid grid-cols-1 gap-0.5">
                        <dt class="text-xs text-tertiary">Proyek</dt>
                        <dd class="break-words text-primary">{{ $task->project?->name ?? 'Tidak ada' }}</dd>
                    </div>
                    <div class="grid grid-cols-1 gap-0.5">
                        <dt class="text-xs text-tertiary">Tenggat</dt>
                        <dd class="break-words text-primary">{{ $task->due_date?->format('d M Y') ?? 'Tidak ada' }}</dd>
                    </div>
                    <div class="grid grid-cols-1 gap-0.5">
                        <dt class="text-xs text-tertiary">Mulai</dt>
                        <dd class="break-words text-primary">{{ $task->start_date?->format('d M Y') ?? 'Tidak ada' }}</dd>
                    </div>
                    <div class="grid grid-cols-1 gap-0.5">
                        <dt class="text-xs text-tertiary">Referensi eksternal</dt>
                        <dd class="break-words text-primary">{{ $task->external_ref ?? 'Tidak ada' }}</dd>
                    </div>
                    <div class="grid grid-cols-1 gap-0.5">
                        <dt class="text-xs text-tertiary">Dibuat</dt>
                        <dd class="break-words text-primary">{{ $task->created_at?->format('d M Y H:i') }}</dd>
                    </div>
                    @if($task->assigned_at)
                    <div class="grid grid-cols-1 gap-0.5">
                        <dt class="text-xs text-tertiary">Ditugaskan</dt>
                        <dd class="break-words text-primary">{{ $task->assigned_at?->format('d M Y H:i') }}</dd>
                    </div>
                    @endif
                    <div class="grid grid-cols-1 gap-0.5">
                        <dt class="text-xs text-tertiary">Diperbarui</dt>
                        <dd class="break-words text-primary">{{ $task->updated_at?->format('d M Y H:i') }}</dd>
                    </div>
                </dl>
            </aside>
        </div>
    </div>
@endsection
