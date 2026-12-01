<div class="grid gap-3 lg:grid-cols-4">
    @foreach($columns as $status => $items)
        <section class="flex min-w-0 flex-col rounded-card border border-hairline bg-surface-card" aria-labelledby="col-{{ $status }}">
            <header class="border-b border-hairline px-3 py-3">
                <h2 id="col-{{ $status }}" class="text-sm font-medium text-primary">
                    {{ $statusLabels[$status] }}
                    <span class="ml-1 text-secondary">({{ $items->count() }})</span>
                </h2>
            </header>
            <div class="flex flex-col gap-2 p-2">
                @forelse($items as $task)
                    @include('partials.task-card', [
                        'task' => $task,
                        'statusLabels' => $statusLabels,
                        'priorityLabels' => $priorityLabels,
                    ])
                @empty
                    @if(!empty($statusDoneFilter))
                        <p class="px-2 py-4 text-center text-xs text-secondary">Task selesai ditampilkan di strip Done di bawah.</p>
                    @else
                        <p class="px-2 py-4 text-center text-xs text-secondary">Kosong</p>
                    @endif
                @endforelse
            </div>
        </section>
    @endforeach
</div>
