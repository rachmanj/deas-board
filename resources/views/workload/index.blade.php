@extends('layouts.app')

@section('content')
    @php
        $segmentClasses = [
            'todo' => 'bg-secondary',
            'in_progress' => 'bg-accent',
            'blocked' => 'bg-danger',
            'review' => 'bg-warning',
        ];
        $segmentLabels = [
            'todo' => 'To do',
            'in_progress' => 'In progress',
            'blocked' => 'Blocked',
            'review' => 'Review',
        ];
    @endphp

    @if($sessionsCount === 0)
        <div class="rounded-card border border-hairline bg-surface-card px-6 py-10 text-center">
            <p class="text-sm text-secondary">Belum ada sesi. Tambahkan sesi lebih dulu agar beban kerja bisa diukur.</p>
            <a href="{{ route('sessions') }}"
               class="mt-4 inline-flex min-h-11 sm:min-h-9 items-center justify-center whitespace-nowrap rounded-card border border-hairline/80 px-3.5 text-center text-sm font-medium text-secondary hover:bg-surface-raised/60 hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
                Sessions
            </a>
        </div>
    @else
        <div class="space-y-6">
            <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                <div class="rounded-card border border-hairline bg-surface-card p-4">
                    <p class="text-2xl font-semibold tabular-nums text-primary">{{ $totals['open_total'] }}</p>
                    <p class="mt-1 text-xs uppercase tracking-wide text-tertiary">Open tasks</p>
                </div>
                <div class="rounded-card border border-hairline bg-surface-card p-4">
                    <p class="text-2xl font-semibold tabular-nums text-primary">{{ $totals['blocked'] }}</p>
                    <p class="mt-1 text-xs uppercase tracking-wide text-tertiary">Blocked</p>
                </div>
                <div class="rounded-card border border-hairline bg-surface-card p-4">
                    <p class="text-2xl font-semibold tabular-nums text-primary">{{ $totals['hanging'] }}</p>
                    <p class="mt-1 text-xs uppercase tracking-wide text-tertiary">Hanging &gt; 2h</p>
                </div>
                <div class="rounded-card border border-hairline bg-surface-card p-4">
                    <p class="text-2xl font-semibold tabular-nums text-primary">{{ $totals['done_30d'] }}</p>
                    <p class="mt-1 text-xs uppercase tracking-wide text-tertiary">Done, last 30 days</p>
                </div>
            </div>

            <section class="rounded-card border border-hairline bg-surface-card p-4 sm:p-6">
                <h2 class="text-base font-semibold text-primary">Open tasks by session</h2>
                <p class="text-sm text-secondary">Distribusi task terbuka per sesi, per status.</p>

                @if($maxOpenTotal === 0)
                    <p class="mt-4 text-sm text-secondary">Belum ada task terbuka.</p>
                @else
                    <div class="mt-4 space-y-3">
                        @foreach($rows as $row)
                            <div class="flex items-center gap-3">
                                <div class="w-40 shrink-0">
                                    <span class="block truncate text-sm text-primary">{{ $row['label'] }}</span>
                                    @if($row['topic_id'])<span class="text-xs tabular-nums text-tertiary">#{{ $row['topic_id'] }}</span>@endif
                                    @if(! $row['is_active'] && $row['id'] !== null)
                                        <span class="text-xs text-tertiary">Inactive</span>
                                    @endif
                                </div>

                                @if($row['open_total'] === 0)
                                    <span class="text-xs text-secondary">Tidak ada task terbuka</span>
                                @else
                                    <div class="flex h-6 flex-1 overflow-hidden rounded-control bg-surface-raised">
                                        @foreach(['todo', 'in_progress', 'blocked', 'review'] as $status)
                                            @if($row['open'][$status] > 0)
                                                <div class="inline-block h-full {{ $segmentClasses[$status] }}"
                                                     style="width: {{ $row['open_pct'][$status] }}%"
                                                     title="{{ $row['label'] }}: {{ $row['open'][$status] }}"></div>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif

                                <span class="w-10 text-right text-sm tabular-nums text-primary">{{ $row['open_total'] }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 flex flex-wrap items-center gap-4 text-sm text-secondary">
                        @foreach(['todo', 'in_progress', 'blocked', 'review'] as $status)
                            <span class="inline-flex items-center gap-2">
                                <span class="inline-block h-2 w-2 rounded-full {{ $segmentClasses[$status] }}"></span>
                                {{ $segmentLabels[$status] }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="rounded-card border border-hairline bg-surface-card p-4 sm:p-6">
                <h2 class="text-base font-semibold text-primary">Throughput, last 30 days</h2>
                <p class="text-sm text-secondary">Task yang selesai dalam 30 hari terakhir.</p>

                @if($maxDone === 0)
                    <p class="mt-4 text-sm text-secondary">Belum ada task yang selesai dalam 30 hari terakhir.</p>
                @else
                    <div class="mt-4 space-y-3">
                        @foreach($rows as $row)
                            <div class="flex items-center gap-3">
                                <div class="w-40 shrink-0">
                                    <span class="block truncate text-sm text-primary">{{ $row['label'] }}</span>
                                    @if($row['topic_id'])<span class="text-xs tabular-nums text-tertiary">#{{ $row['topic_id'] }}</span>@endif
                                </div>
                                <div class="flex h-6 flex-1 overflow-hidden rounded-control bg-surface-raised">
                                    @if($row['done_30d'] > 0)
                                        <div class="inline-block h-full bg-accent-strong"
                                             style="width: {{ $row['done_pct'] }}%"
                                             title="{{ $row['label'] }}: {{ $row['done_30d'] }}"></div>
                                    @endif
                                </div>
                                <span class="w-10 text-right text-sm tabular-nums text-primary">{{ $row['done_30d'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="overflow-hidden rounded-card border border-hairline bg-surface-card">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="border-b border-hairline">
                            <tr>
                                <th class="px-3 py-2 text-[11.5px] uppercase tracking-[.04em] font-semibold text-tertiary">Session</th>
                                <th class="px-3 py-2 text-right text-[11.5px] uppercase tracking-[.04em] font-semibold text-tertiary">Open</th>
                                <th class="px-3 py-2 text-right text-[11.5px] uppercase tracking-[.04em] font-semibold text-tertiary">Blocked</th>
                                <th class="px-3 py-2 text-right text-[11.5px] uppercase tracking-[.04em] font-semibold text-tertiary">Hanging</th>
                                <th class="px-3 py-2 text-right text-[11.5px] uppercase tracking-[.04em] font-semibold text-tertiary">Comments 7d</th>
                                <th class="px-3 py-2 text-right text-[11.5px] uppercase tracking-[.04em] font-semibold text-tertiary">Last activity</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @foreach($rows as $row)
                                <tr class="align-top">
                                    <td class="px-3 py-3 text-primary">{{ $row['label'] }}@if($row['topic_id'])<span class="ml-1 text-xs tabular-nums text-tertiary">#{{ $row['topic_id'] }}</span>@endif</td>
                                    <td class="px-3 py-3 text-right tabular-nums text-primary">{{ $row['open_total'] }}</td>
                                    <td class="px-3 py-3 text-right tabular-nums text-primary">{{ $row['open']['blocked'] }}</td>
                                    <td class="px-3 py-3 text-right tabular-nums text-primary">{{ $row['hanging'] }}</td>
                                    <td class="px-3 py-3 text-right tabular-nums text-primary">{{ $row['comments_7d'] }}</td>
                                    <td class="px-3 py-3 text-right tabular-nums text-secondary">
                                        @if($row['last_activity'])
                                            {{ $row['last_activity']->diffForHumans() }}
                                        @else
                                            Belum pernah
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    @endif
@endsection
