@php
    $priorityClass = match ($task->priority) {
        'urgent' => 'text-danger',
        'high' => 'text-warning',
        'low' => 'text-secondary',
        default => 'text-secondary',
    };
@endphp
<article class="rounded-lg border border-hairline bg-surface-base p-3 text-sm">
    <div class="mb-1 flex items-center gap-2" x-data="taskCodeCopy()">
        <span class="shrink-0 font-mono text-xs text-secondary" data-task-code="{{ $task->code }}">{{ $task->code }}</span>
        <button type="button"
                aria-label="Copy task code"
                data-code="{{ $task->code }}"
                @click="copy($el.dataset.code)"
                class="inline-flex min-h-11 sm:min-h-9 min-w-11 sm:min-w-9 shrink-0 items-center justify-center whitespace-nowrap rounded-card border border-hairline bg-surface-card px-2 text-xs text-secondary transition-colors hover:bg-surface-raised/60 hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-accent">
            <svg x-show="status === 'idle'" class="h-3.5 w-3.5 shrink-0" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                <rect x="5.5" y="5.5" width="8" height="8" rx="1.5" stroke="currentColor" stroke-width="1.5"/>
                <path d="M10.5 5.5V4.5A1.5 1.5 0 0 0 9 3H4.5A1.5 1.5 0 0 0 3 4.5V9a1.5 1.5 0 0 0 1.5 1.5h1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <span x-show="status === 'copied'" x-cloak>Tersalin</span>
            <span x-show="status === 'failed'" x-cloak>Gagal menyalin</span>
        </button>
    </div>
    <h3 class="mb-2 font-medium text-primary">
        <a href="{{ route('tasks.show', $task) }}" class="hover:text-accent-strong focus:outline-none focus-visible:ring-2 focus-visible:ring-accent">
            {{ $task->title }}
        </a>
    </h3>
    <dl class="mb-3 space-y-1 text-xs text-secondary">
        <div class="flex justify-between gap-2">
            <dt class="shrink-0">Penanggung</dt>
            <dd class="min-w-0 break-words text-right text-secondary">
                @if($task->assigneeSession)
                    {{ $task->assigneeSession->label }} <span class="text-secondary">({{ $task->assigneeSession->topic_id }})</span>
                @else
                    Belum ada
                @endif
            </dd>
        </div>
        <div class="flex justify-between gap-2">
            <dt>Tenggat</dt>
            <dd class="text-right">{{ $task->due_date?->format('d M Y') ?? 'Tidak ada' }}</dd>
        </div>
        <div class="flex justify-between gap-2">
            <dt>Dibuat</dt>
            <dd class="text-right">{{ $task->created_at?->format('d M Y') }}</dd>
        </div>
        @if($task->assigned_at && $task->assigned_at->format('Y-m-d') !== $task->created_at?->format('Y-m-d'))
        <div class="flex justify-between gap-2">
            <dt>Ditugaskan</dt>
            <dd class="text-right">{{ $task->assigned_at?->format('d M Y') }}</dd>
        </div>
        @endif
        <div class="flex justify-between gap-2">
            <dt>Prioritas</dt>
            <dd class="text-right font-medium {{ $priorityClass }}">{{ $priorityLabels[$task->priority] ?? $task->priority }}</dd>
        </div>
        <div class="flex justify-between gap-2">
            <dt>Komentar</dt>
            <dd class="text-right">{{ $task->comments_count }}</dd>
        </div>
    </dl>
    <form method="POST" action="{{ route('tasks.status', $task) }}" class="flex items-center gap-2" x-data="taskCardStatus()">
        @csrf
        @method('PATCH')
        <input type="hidden" name="redirect" value="{{ url()->current() }}">
        @foreach(request()->query() as $key => $value)
            @if(!is_array($value))
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endif
        @endforeach
        <label for="status-{{ $task->id }}" class="sr-only">Status</label>
        <select id="status-{{ $task->id }}" name="status" @change="onStatusChange($event)"
                :disabled="saving"
                class="min-h-11 w-full rounded-lg border border-hairline bg-surface-card px-2 text-xs text-primary focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40 disabled:opacity-60">
            @foreach($statusLabels as $value => $label)
                <option value="{{ $value }}" @selected($task->status === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <span x-show="saving" x-cloak class="shrink-0 text-xs text-secondary">Menyimpan...</span>
    </form>
</article>
