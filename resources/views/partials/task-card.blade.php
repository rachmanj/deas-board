@php
    $priorityClass = match ($task->priority) {
        'urgent' => 'text-danger',
        'high' => 'text-warning',
        'low' => 'text-secondary',
        default => 'text-secondary',
    };
@endphp
<article class="rounded-lg border border-hairline bg-surface-base p-3 text-sm">
    <div class="mb-1 font-mono text-xs text-secondary">{{ $task->code }}</div>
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
