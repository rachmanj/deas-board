@php
    use App\Support\BoardHealth;
@endphp
<section id="{{ $id }}" class="rounded-card border border-hairline bg-surface-card">
    <header class="border-b border-hairline px-4 py-3">
        <h2 class="text-sm font-semibold text-primary">{{ $title }}</h2>
        @if(! empty($subtitle))
            <p class="mt-0.5 text-xs text-tertiary">{{ $subtitle }}</p>
        @endif
        <p class="mt-0.5 text-xs text-secondary">{{ $tasks->count() }} task</p>
    </header>
    @if($tasks->isEmpty())
        <p class="px-4 py-6 text-sm text-tertiary">Tidak ada penyimpangan.</p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-hairline text-xs">
                    <tr>
                        <th class="px-3 py-2 font-medium">Kode</th>
                        <th class="px-3 py-2 font-medium">Judul</th>
                        <th class="px-3 py-2 font-medium">Sesi</th>
                        <th class="px-3 py-2 font-medium">Umur</th>
                        <th class="px-3 py-2 font-medium">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline">
                    @foreach($tasks as $task)
                        @php
                            $anchor = BoardHealth::taskActivityAnchor($task);
                        @endphp
                        <tr>
                            <td class="px-3 py-2 font-mono text-xs text-accent">{{ $task->code }}</td>
                            <td class="px-3 py-2 text-primary">{{ $task->title }}</td>
                            <td class="px-3 py-2 text-secondary">
                                @if($task->assigneeSession)
                                    {{ $task->assigneeSession->label }} ({{ $task->assigneeSession->topic_id }})
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-3 py-2 text-secondary">{{ BoardHealth::formatAge($anchor) }}</td>
                            <td class="px-3 py-2">
                                <a href="{{ route('tasks.show', $task) }}"
                                   class="text-accent hover:text-accent-strong focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60">
                                    Buka
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
