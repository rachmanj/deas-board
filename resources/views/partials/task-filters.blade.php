@php
    $filterPriorityLabels = [
        'low' => 'Low',
        'normal' => 'Normal',
        'high' => 'High',
        'urgent' => 'Urgent',
    ];
@endphp
<form method="GET" action="{{ $filterAction }}" class="mb-4 flex flex-wrap items-end gap-3 rounded-card border border-hairline bg-surface-card p-4">
    <div>
        <label for="filter-assignee" class="mb-1 block text-xs text-secondary">Session</label>
        <select id="filter-assignee" name="assignee"
                class="min-h-11 rounded-lg border border-hairline bg-surface-base px-3 text-sm text-primary focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40">
            <option value="">All sessions</option>
            @foreach($filters['sessions'] as $session)
                <option value="{{ $session->id }}" @selected(request('assignee') == $session->id)>{{ $session->label }} ({{ $session->topic_id }})</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="filter-session-id" class="mb-1 block text-xs text-secondary">Session ID</label>
        <input id="filter-session-id" name="session_id" type="text" inputmode="numeric" value="{{ request('session_id') }}"
               placeholder="e.g. 34926"
               class="min-h-11 w-32 rounded-lg border border-hairline bg-surface-base px-3 text-sm text-primary focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40">
    </div>
    <div>
        <label for="filter-project" class="mb-1 block text-xs text-secondary">Project</label>
        <select id="filter-project" name="project"
                class="min-h-11 rounded-lg border border-hairline bg-surface-base px-3 text-sm text-primary focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40">
            <option value="">All projects</option>
            @foreach($filters['projects'] as $project)
                <option value="{{ $project->slug }}" @selected(request('project') == $project->slug || request('project') == $project->id)>{{ $project->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="filter-priority" class="mb-1 block text-xs text-secondary">Priority</label>
        <select id="filter-priority" name="priority"
                class="min-h-11 rounded-lg border border-hairline bg-surface-base px-3 text-sm text-primary focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40">
            <option value="">All priorities</option>
            @foreach($filters['priorities'] as $priority)
                <option value="{{ $priority }}" @selected(request('priority') === $priority)>{{ $filterPriorityLabels[$priority] ?? $priority }}</option>
            @endforeach
        </select>
    </div>
    @isset($showStatusFilter)
        <div>
            <label for="filter-status" class="mb-1 block text-xs text-secondary">Status</label>
            <select id="filter-status" name="status"
                    class="min-h-11 rounded-lg border border-hairline bg-surface-base px-3 text-sm text-primary focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40">
                <option value="">All statuses</option>
                @foreach($statusLabels as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    @endisset
    <div class="flex min-h-11 items-center gap-2">
        <input id="filter-overdue" type="checkbox" name="overdue" value="1" @checked(request('overdue') === '1')
               class="size-4 rounded border-hairline bg-surface-base text-accent focus:ring-accent">
        <label for="filter-overdue" class="text-sm text-secondary">Overdue only</label>
    </div>
    <div class="min-w-0 flex-1 basis-full sm:basis-auto">
        <label for="filter-q" class="mb-1 block text-xs text-secondary">Search</label>
        <input id="filter-q" name="q" type="search" value="{{ request('q') }}"
               placeholder="Title, code, or session name"
               class="min-h-11 w-full min-w-[12rem] rounded-lg border border-hairline bg-surface-base px-3 text-sm text-primary focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40">
    </div>
    <button type="submit"
            class="inline-flex min-h-11 sm:min-h-9 items-center justify-center whitespace-nowrap rounded-card bg-accent/90 px-3.5 text-center text-sm font-medium text-on-accent shadow-sm hover:bg-accent active:bg-accent/85 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
        Apply
    </button>
</form>
