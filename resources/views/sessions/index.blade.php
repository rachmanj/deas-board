@extends('layouts.app')

@php
    use App\Support\SessionPresence;
@endphp

@section('content')
    @php
        $editingSessionId = (int) old('_editing_session', 0);
        $inlineInputClass = 'min-h-11 w-full rounded-lg border border-hairline bg-surface-base px-3 text-sm text-primary focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40';
    @endphp
    <div class="space-y-6">
        <section class="rounded-card border border-hairline bg-surface-card p-4 sm:p-6">
            <h2 class="text-base font-semibold text-primary">Tambah sesi</h2>
            <form method="POST" action="{{ route('sessions.store') }}" class="mt-4 grid gap-4 sm:grid-cols-2"
                  x-data="submitForm()" @submit="onFormSubmit">
                @csrf
                @foreach($filterQuery as $filterKey => $filterValue)
                    <input type="hidden" name="{{ $filterKey }}" value="{{ $filterValue }}">
                @endforeach
                <div>
                    <label for="label" class="mb-1 block text-sm text-secondary">Label</label>
                    <input id="label" name="label" type="text" value="{{ old('label') }}" required
                           class="min-h-11 w-full rounded-lg border border-hairline bg-surface-base px-3 text-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40">
                    @error('label')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="topic_id" class="mb-1 block text-sm text-secondary">Topic ID</label>
                    <input id="topic_id" name="topic_id" type="text" value="{{ old('topic_id') }}" required
                           class="min-h-11 w-full rounded-lg border border-hairline bg-surface-base px-3 text-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40">
                    @error('topic_id')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="chat_id" class="mb-1 block text-sm text-secondary">Chat ID</label>
                    <input id="chat_id" name="chat_id" type="text" value="{{ old('chat_id') }}"
                           class="min-h-11 w-full rounded-lg border border-hairline bg-surface-base px-3 text-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40">
                </div>
                <div>
                    <label for="host" class="mb-1 block text-sm text-secondary">Host</label>
                    <input id="host" name="host" type="text" value="{{ old('host') }}"
                           class="min-h-11 w-full rounded-lg border border-hairline bg-surface-base px-3 text-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40">
                </div>
                <div class="sm:col-span-2">
                    <label for="notes" class="mb-1 block text-sm text-secondary">Catatan</label>
                    <textarea id="notes" name="notes" rows="2"
                              class="w-full rounded-lg border border-hairline bg-surface-base px-3 py-2 text-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40">{{ old('notes') }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" :disabled="processing"
                            class="inline-flex min-h-11 sm:min-h-9 items-center justify-center rounded-card bg-accent/90 px-3.5 text-center text-sm font-medium text-on-accent shadow-sm hover:bg-accent active:bg-accent/85 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card disabled:opacity-60"
                            data-submit-label="Simpan sesi"
                            x-text="buttonText()">
                        Simpan sesi
                    </button>
                </div>
            </form>
        </section>

        @if($totalSessions > 0)
            @include('partials.session-filters', ['hasActiveFilters' => $hasActiveFilters])

            @if($hasActiveFilters && $sessions->isEmpty())
                <div class="rounded-card border border-hairline bg-surface-card px-6 py-10 text-center text-sm text-secondary">
                    <p class="mb-4">Tidak ada sesi yang cocok dengan filter</p>
                    <a href="{{ route('sessions') }}"
                       class="inline-flex min-h-11 sm:min-h-9 items-center justify-center whitespace-nowrap rounded-card border border-hairline/80 px-3.5 text-center text-sm font-medium text-secondary hover:bg-surface-raised/60 hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
                        Clear filters
                    </a>
                </div>
            @else
                <section class="overflow-hidden rounded-card border border-hairline bg-surface-card">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm">
                            <thead class="border-b border-hairline">
                                <tr>
                                    <th class="px-3 py-2 font-medium">Label</th>
                                    <th class="px-3 py-2 font-medium">Topic ID</th>
                                    <th class="px-3 py-2 font-medium">Chat ID</th>
                                    <th class="px-3 py-2 font-medium">Host</th>
                                    <th class="px-3 py-2 font-medium">Catatan</th>
                                    <th class="px-3 py-2 font-medium">Aktif</th>
                                    <th class="px-3 py-2 font-medium">Kehadiran</th>
                                    <th class="px-3 py-2 font-medium">Terakhir dilihat</th>
                                    <th class="px-3 py-2 font-medium">Token aktif</th>
                                    <th class="px-3 py-2 font-medium">Task per status</th>
                                    <th class="px-3 py-2 font-medium">In progress</th>
                                    <th class="px-3 py-2 font-medium">Commit</th>
                                    <th class="px-3 py-2 font-medium">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-hairline" x-data="sessionTable(@js($editingSessionId ?: null))">
                                @foreach($sessions as $session)
                                    @php
                                        $editFormId = 'session-edit-'.$session->id;
                                        $isRowEditing = $editingSessionId === $session->id;
                                        $menggantung = SessionPresence::isMenggantung($session);
                                        $topInProgress = $session->assignedTasks->first();
                                    @endphp
                                    <tr class="align-top {{ $menggantung ? 'text-danger' : '' }}">
                                        <td class="px-3 py-3 text-primary">
                                            <span x-show="!isEditing({{ $session->id }})">{{ $session->label }}</span>
                                            <div x-show="isEditing({{ $session->id }})" x-cloak>
                                                <input form="{{ $editFormId }}" name="label" type="text" required
                                                       value="{{ $isRowEditing ? old('label', $session->label) : $session->label }}"
                                                       class="{{ $inlineInputClass }}">
                                                @if($isRowEditing)
                                                    @error('label')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-3 py-3 font-mono text-xs text-secondary">{{ $session->topic_id }}</td>
                                        <td class="px-3 py-3 text-secondary">
                                            <span x-show="!isEditing({{ $session->id }})">{{ $session->chat_id ?? 'Belum diisi' }}</span>
                                            <div x-show="isEditing({{ $session->id }})" x-cloak>
                                                <input form="{{ $editFormId }}" name="chat_id" type="text"
                                                       value="{{ $isRowEditing ? old('chat_id', $session->chat_id) : $session->chat_id }}"
                                                       class="{{ $inlineInputClass }}">
                                                @if($isRowEditing)
                                                    @error('chat_id')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-3 py-3 text-secondary">
                                            <span x-show="!isEditing({{ $session->id }})">{{ $session->host ?? 'Belum diisi' }}</span>
                                            <div x-show="isEditing({{ $session->id }})" x-cloak>
                                                <input form="{{ $editFormId }}" name="host" type="text"
                                                       value="{{ $isRowEditing ? old('host', $session->host) : $session->host }}"
                                                       class="{{ $inlineInputClass }}">
                                                @if($isRowEditing)
                                                    @error('host')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-3 py-3 text-secondary">
                                            <span x-show="!isEditing({{ $session->id }})" class="line-clamp-2 max-w-[12rem]">{{ $session->notes ?: '—' }}</span>
                                            <div x-show="isEditing({{ $session->id }})" x-cloak>
                                                <textarea form="{{ $editFormId }}" name="notes" rows="2"
                                                          class="w-full min-w-[10rem] rounded-lg border border-hairline bg-surface-base px-3 py-2 text-sm text-primary focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40">{{ $isRowEditing ? old('notes', $session->notes) : $session->notes }}</textarea>
                                                @if($isRowEditing)
                                                    @error('notes')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-3 py-3">
                                            @if($session->is_active)
                                                <span class="text-accent">Ya</span>
                                            @else
                                                <span class="text-secondary">Tidak</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-3 text-sm {{ $menggantung ? 'text-danger' : 'text-secondary' }}">
                                            <span>{{ SessionPresence::activityLabel($session->last_seen_at) }}</span>
                                            @if($menggantung)
                                                <span class="ml-1 font-medium">· Menggantung</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-3 text-xs {{ $menggantung ? 'text-danger' : 'text-secondary' }}">
                                            {{ SessionPresence::formatLastSeenWib($session->last_seen_at) }}
                                        </td>
                                        <td class="px-3 py-3 text-secondary">{{ $session->active_tokens_count }}</td>
                                        <td class="px-3 py-3 font-mono text-xs {{ $menggantung ? 'text-danger' : 'text-secondary' }}">
                                            todo {{ $session->tasks_todo_count }}
                                            · prog {{ $session->tasks_in_progress_count }}
                                            · blk {{ $session->tasks_blocked_count }}
                                            · rev {{ $session->tasks_review_count }}
                                            · done {{ $session->tasks_done_count }}
                                        </td>
                                        <td class="px-3 py-3 text-xs {{ $menggantung ? 'text-danger' : 'text-secondary' }}">
                                            {{ $topInProgress?->title ?? '—' }}
                                        </td>
                                        <td class="px-3 py-3 font-mono text-xs {{ $menggantung ? 'text-danger' : 'text-secondary' }}">
                                            {{ $session->last_commit_ref ?? '—' }}
                                        </td>
                                        <td class="px-3 py-3">
                                            <form id="{{ $editFormId }}" method="POST"
                                                  action="{{ route('sessions.update', $session) }}"
                                                  class="hidden">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="_editing_session" value="{{ $session->id }}">
                                                @foreach($filterQuery as $filterKey => $filterValue)
                                                    <input type="hidden" name="{{ $filterKey }}" value="{{ $filterValue }}">
                                                @endforeach
                                            </form>
                                            <div class="flex flex-wrap gap-2">
                                                <button type="button"
                                                        x-show="!isEditing({{ $session->id }})"
                                                        @click="startEdit({{ $session->id }}, $event)"
                                                        :aria-expanded="isEditing({{ $session->id }})"
                                                        class="inline-flex min-h-11 sm:min-h-9 items-center justify-center whitespace-nowrap rounded-card border border-hairline/80 px-3.5 text-center text-xs font-medium text-secondary hover:bg-surface-raised/60 hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
                                                    Ubah
                                                </button>
                                                <div x-show="isEditing({{ $session->id }})" x-cloak class="flex flex-wrap gap-2">
                                                    <button type="submit" form="{{ $editFormId }}"
                                                            class="inline-flex min-h-11 sm:min-h-9 items-center justify-center whitespace-nowrap rounded-card bg-accent/90 px-3.5 text-center text-xs font-medium text-on-accent shadow-sm hover:bg-accent active:bg-accent/85 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
                                                        Simpan
                                                    </button>
                                                    <button type="button" @click="cancelEdit()"
                                                            class="inline-flex min-h-11 sm:min-h-9 items-center justify-center whitespace-nowrap rounded-card border border-hairline/80 px-3.5 text-center text-xs font-medium text-secondary hover:bg-surface-raised/60 hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
                                                        Batal
                                                    </button>
                                                </div>
                                                <div x-show="!isEditing({{ $session->id }})" class="flex flex-wrap gap-2">
                                                    @if($session->is_active)
                                                        <form method="POST" action="{{ route('sessions.deactivate', $session) }}">
                                                            @csrf
                                                            @method('PATCH')
                                                            @foreach($filterQuery as $filterKey => $filterValue)
                                                                <input type="hidden" name="{{ $filterKey }}" value="{{ $filterValue }}">
                                                            @endforeach
                                                            <button type="submit"
                                                                    class="inline-flex min-h-11 sm:min-h-9 items-center justify-center whitespace-nowrap rounded-card border border-hairline/80 px-3.5 text-center text-xs font-medium text-secondary hover:bg-surface-raised/60 hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
                                                                Nonaktifkan
                                                            </button>
                                                        </form>
                                                    @else
                                                        <form method="POST" action="{{ route('sessions.activate', $session) }}">
                                                            @csrf
                                                            @method('PATCH')
                                                            @foreach($filterQuery as $filterKey => $filterValue)
                                                                <input type="hidden" name="{{ $filterKey }}" value="{{ $filterValue }}">
                                                            @endforeach
                                                            <button type="submit"
                                                                    class="inline-flex min-h-11 sm:min-h-9 items-center justify-center whitespace-nowrap rounded-card border border-accent/40 px-3.5 text-center text-xs font-medium text-accent hover:bg-accent/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
                                                                Aktifkan
                                                            </button>
                                                        </form>
                                                    @endif
                                                    <form method="POST" action="{{ route('sessions.tokens.issue', $session) }}"
                                                          x-data="submitForm()" @submit="onFormSubmit">
                                                        @csrf
                                                        @foreach($filterQuery as $filterKey => $filterValue)
                                                            <input type="hidden" name="{{ $filterKey }}" value="{{ $filterValue }}">
                                                        @endforeach
                                                        <button type="submit" :disabled="processing"
                                                                class="inline-flex min-h-11 sm:min-h-9 items-center justify-center whitespace-nowrap rounded-card bg-accent/15 px-3.5 text-center text-xs font-medium text-accent hover:bg-accent/25 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card disabled:opacity-60"
                                                                data-submit-label="Terbitkan token"
                                                                x-text="buttonText()">
                                                            Terbitkan token
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                            @if($session->tokens->isNotEmpty())
                                                <div class="mt-3 space-y-2 border-t border-hairline pt-3" x-show="!isEditing({{ $session->id }})">
                                                    <p class="text-xs font-medium text-secondary">Token</p>
                                                    @foreach($session->tokens as $token)
                                                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                                            <div class="min-w-0 text-secondary">
                                                                <span class="text-secondary">{{ $token->name }}</span>
                                                                <span class="text-secondary">·</span>
                                                                dibuat {{ $token->created_at->format('Y-m-d H:i') }}
                                                                @if($token->last_used_at)
                                                                    <span class="text-secondary">·</span>
                                                                    terakhir {{ $token->last_used_at->format('Y-m-d H:i') }}
                                                                @endif
                                                            </div>
                                                            <form method="POST" action="{{ route('sessions.tokens.revoke', [$session, $token]) }}">
                                                                @csrf
                                                                @method('DELETE')
                                                                @foreach($filterQuery as $filterKey => $filterValue)
                                                                    <input type="hidden" name="{{ $filterKey }}" value="{{ $filterValue }}">
                                                                @endforeach
                                                                <button type="submit"
                                                                        class="inline-flex min-h-11 sm:min-h-9 items-center justify-center whitespace-nowrap rounded-card border border-hairline/80 px-3.5 text-center text-xs font-medium text-danger hover:bg-surface-raised/60 hover:text-danger focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card">
                                                                    Cabut
                                                                </button>
                                                            </form>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif
        @else
            <section class="overflow-hidden rounded-card border border-hairline bg-surface-card">
                <div class="px-3 py-6 text-center text-sm text-secondary">Belum ada sesi.</div>
            </section>
        @endif
    </div>
@endsection
