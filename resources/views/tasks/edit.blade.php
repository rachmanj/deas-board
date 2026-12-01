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

    <div class="mx-auto max-w-2xl rounded-card border border-hairline bg-surface-card p-4 sm:p-6">
        <p class="mb-1 font-mono text-xs text-secondary">{{ $task->code }}</p>
        <h2 class="mb-4 text-base font-semibold text-primary">Ubah task</h2>
        @include('partials.task-form', [
            'task' => $task,
            'statusLabels' => $statusLabels,
            'priorityLabels' => $priorityLabels,
            'sessions' => $sessions,
            'projects' => $projects,
            'labels' => $labels,
        ])
    </div>
@endsection
