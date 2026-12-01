@if($totalTasks === 0)
    <div class="rounded-card border border-hairline bg-surface-card px-6 py-10 text-center text-sm text-secondary">
        <p class="mb-2 text-primary">Belum ada task. Klik <span class="text-secondary">Task baru</span> di atas untuk membuat yang pertama.</p>
        <p class="mt-2 text-xs text-secondary">Sesi Hermes dapat membuat task lewat API.</p>
    </div>
@elseif($hasActiveFilters && $isEmpty)
    <div class="rounded-card border border-hairline bg-surface-card px-6 py-10 text-center text-sm text-secondary">
        <p class="mb-4">Tidak ada task yang cocok dengan filter.</p>
        <a href="{{ $clearFiltersUrl }}"
           class="inline-flex min-h-11 sm:min-h-9 items-center justify-center whitespace-nowrap rounded-card border border-hairline/80 px-3.5 text-center text-sm font-medium text-secondary hover:bg-surface-raised/60 hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
            Clear filters
        </a>
    </div>
@endif
