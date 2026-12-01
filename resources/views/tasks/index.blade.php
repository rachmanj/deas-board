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

    @include('partials.task-filters', [
        'filterAction' => route('tasks.index'),
        'filters' => $filters,
        'priorityLabels' => $priorityLabels,
        'statusLabels' => $statusLabels,
        'showStatusFilter' => true,
    ])

    @php
        $visibleCount = $tasks->count();
    @endphp

    @include('partials.empty-states', [
        'totalTasks' => $totalTasks,
        'hasActiveFilters' => $hasActiveFilters,
        'isEmpty' => $visibleCount === 0,
        'clearFiltersUrl' => route('tasks.index'),
    ])

    @if($totalTasks > 0 && $visibleCount > 0)
        <div class="overflow-x-auto rounded-card border border-hairline bg-surface-card">
            <table class="w-full min-w-[48rem] text-left text-sm">
                <thead class="border-b border-hairline text-xs">
                    <tr>
                        <th class="px-3 py-2 font-medium">Code</th>
                        <th class="px-3 py-2 font-medium">Title</th>
                        <th class="px-3 py-2 font-medium">Status</th>
                        <th class="px-3 py-2 font-medium">Priority</th>
                        <th class="px-3 py-2 font-medium">Assignee</th>
                        <th class="px-3 py-2 font-medium">Project</th>
                        <th class="px-3 py-2 font-medium">Due</th>
                        <th class="px-3 py-2 font-medium">Age</th>
                        <th class="px-3 py-2 font-medium">Comments</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline">
                    @foreach($tasks as $task)
                        @php
                            $priorityClass = match ($task->priority) {
                                'urgent' => 'text-danger',
                                'high' => 'text-warning',
                                'low' => 'text-secondary',
                                default => 'text-secondary',
                            };
                            $ageDays = $task->created_at?->startOfDay()->diffInDays(now()->startOfDay());
                        @endphp
                        <tr class="cursor-pointer hover:bg-surface-base/80 focus-within:bg-surface-base/80 focus-within:ring-2 focus-within:ring-inset focus-within:ring-accent"
                            tabindex="0" role="link"
                            onclick="window.location='{{ route('tasks.show', $task) }}'"
                            onkeydown="if (event.key === 'Enter') { window.location='{{ route('tasks.show', $task) }}'; }">
                            <td class="px-3 py-2 font-mono text-xs text-secondary">{{ $task->code }}</td>
                            <td class="px-3 py-2 text-primary">{{ $task->title }}</td>
                            <td class="px-3 py-2 text-secondary">{{ $statusLabels[$task->status] ?? $task->status }}</td>
                            <td class="px-3 py-2 {{ $priorityClass }}">{{ $priorityLabels[$task->priority] ?? $task->priority }}</td>
                            <td class="px-3 py-2 text-secondary">
                                @if($task->assigneeSession)
                                    {{ $task->assigneeSession->label }} <span class="text-secondary">({{ $task->assigneeSession->topic_id }})</span>
                                @else
                                    Belum ada
                                @endif
                            </td>
                            <td class="px-3 py-2 text-secondary">{{ $task->project?->name ?? 'Tidak ada' }}</td>
                            <td class="px-3 py-2 text-secondary">{{ $task->due_date?->format('d M Y') ?? 'Tidak ada' }}</td>
                            <td class="px-3 py-2 text-secondary">{{ $ageDays }}</td>
                            <td class="px-3 py-2 text-secondary">{{ $task->comments_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
