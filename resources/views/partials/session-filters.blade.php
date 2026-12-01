<form method="GET" action="{{ route('sessions') }}" class="mb-4 flex flex-wrap items-end gap-3 rounded-card border border-hairline bg-surface-card p-4">
    <div class="min-w-0 flex-1 basis-full sm:basis-auto">
        <label for="session-filter-q" class="mb-1 block text-xs text-secondary">Search</label>
        <input id="session-filter-q" name="q" type="search" value="{{ request('q') }}"
               placeholder="Name, topic ID, or chat ID"
               class="min-h-11 w-full min-w-[12rem] rounded-lg border border-hairline bg-surface-base px-3 text-sm text-primary focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40">
    </div>
    <div>
        <label for="session-filter-status" class="mb-1 block text-xs text-secondary">Status</label>
        <select id="session-filter-status" name="status"
                class="min-h-11 rounded-lg border border-hairline bg-surface-base px-3 text-sm text-primary focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40">
            <option value="">All</option>
            <option value="aktif" @selected(request('status') === 'aktif')>Active</option>
            <option value="nonaktif" @selected(request('status') === 'nonaktif')>Inactive</option>
        </select>
    </div>
    <div>
        <label for="session-filter-status-kerja" class="mb-1 block text-xs text-secondary">Status kerja</label>
        <select id="session-filter-status-kerja" name="status_kerja"
                class="min-h-11 rounded-lg border border-hairline bg-surface-base px-3 text-sm text-primary focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40">
            <option value="">All</option>
            <option value="menggantung" @selected(request('status_kerja') === 'menggantung')>Menggantung</option>
        </select>
    </div>
    <div>
        <label for="session-filter-sort" class="mb-1 block text-xs text-secondary">Sort by</label>
        <select id="session-filter-sort" name="sort"
                class="min-h-11 rounded-lg border border-hairline bg-surface-base px-3 text-sm text-primary focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40">
            <option value="label" @selected(request('sort', 'label') === 'label')>Name</option>
            <option value="topic" @selected(request('sort') === 'topic')>Topic ID</option>
            <option value="tasks" @selected(request('sort') === 'tasks')>Open tasks</option>
        </select>
    </div>
    <button type="submit"
            class="inline-flex min-h-11 sm:min-h-9 items-center justify-center whitespace-nowrap rounded-card bg-accent/90 px-3.5 text-center text-sm font-medium text-on-accent shadow-sm hover:bg-accent active:bg-accent/85 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
        Apply
    </button>
    @if($hasActiveFilters ?? false)
        <a href="{{ route('sessions') }}"
           class="inline-flex min-h-11 sm:min-h-9 items-center justify-center whitespace-nowrap rounded-card border border-hairline/80 px-3.5 text-center text-sm font-medium text-secondary hover:bg-surface-raised/60 hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
            Clear filters
        </a>
    @endif
</form>
