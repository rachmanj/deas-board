@if($doneStrip['total'] > 0)
    <section
        id="board-done-strip"
        class="mt-4 rounded-card border border-hairline bg-surface-card px-3 py-3"
        aria-labelledby="board-done-strip-heading"
    >
        <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
            <h2 id="board-done-strip-heading" class="text-sm font-medium text-primary">
                Done
                <span class="ml-1 text-secondary">({{ $doneStrip['total'] }})</span>
            </h2>
            <a
                href="{{ route('tasks.index', $viewAllQuery) }}"
                class="text-xs text-accent hover:text-accent-strong focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60"
            >
                View all
            </a>
        </div>
        <div class="flex max-h-[5.25rem] flex-wrap gap-2 overflow-hidden">
            @foreach($doneStrip['tasks'] as $task)
                <a
                    href="{{ route('tasks.show', $task) }}"
                    class="inline-flex max-w-full min-w-0 items-center gap-1.5 rounded-lg border border-hairline bg-surface-base px-2.5 py-1.5 text-xs text-secondary hover:border-hairline hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60"
                    data-done-chip
                >
                    <span class="shrink-0 font-mono text-secondary">{{ $task->code }}</span>
                    <span class="min-w-0 truncate text-primary">{{ $task->title }}</span>
                    <span class="hidden shrink-0 text-tertiary sm:inline">·</span>
                    <span class="hidden min-w-0 truncate text-secondary sm:inline">
                        @if($task->assigneeSession)
                            {{ $task->assigneeSession->label }} ({{ $task->assigneeSession->topic_id }})
                        @else
                            Belum ada
                        @endif
                    </span>
                </a>
            @endforeach
        </div>
    </section>
@endif
