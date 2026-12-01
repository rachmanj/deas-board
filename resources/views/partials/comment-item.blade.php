@php
    use App\Models\User;
    use App\Support\ActorLabel;

    $authorLabel = ActorLabel::label($comment->author_type, $comment->author_id);
    $isDeleted = $comment->trashed();
    $authorIsUser = ($comment->author_type === User::class || $comment->author_type === 'user')
        && $comment->author_id !== null;
    $canManage = ! $isDeleted
        && $authorIsUser
        && auth()->id() === $comment->author_id;
    $replies = $allComments->where('parent_id', $comment->id)->values();

    $btnSecondaryXs = 'inline-flex min-h-11 sm:min-h-9 items-center justify-center whitespace-nowrap rounded-card border border-hairline/80 px-3.5 text-center text-xs font-medium text-secondary hover:bg-surface-raised/60 hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card';
    $btnPrimaryXs = 'inline-flex min-h-11 sm:min-h-9 items-center justify-center whitespace-nowrap rounded-card bg-accent/90 px-3.5 text-center text-xs font-medium text-on-accent shadow-sm hover:bg-accent active:bg-accent/85 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60 focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card disabled:opacity-60';
@endphp

<article class="{{ $depth > 0 ? 'ml-4 border-l border-hairline pl-4' : '' }}" id="comment-{{ $comment->id }}">
    <header class="mb-1 flex flex-wrap items-center gap-2 text-xs text-secondary">
        <span class="font-medium text-secondary">{{ $authorLabel }}</span>
        <time datetime="{{ $comment->created_at?->toIso8601String() }}">{{ $comment->created_at?->format('d M Y H:i') }}</time>
        @if($comment->edited_at)
            <span class="text-secondary">diedit {{ $comment->edited_at->format('d M Y H:i') }}</span>
        @endif
        @if($isDeleted)
            <span class="status-badge rounded-full bg-surface-raised/80 px-1.5 py-0.5 text-secondary">dihapus</span>
        @endif
    </header>

    @if($isDeleted)
        <p class="text-sm italic text-secondary">Komentar ini telah dihapus.</p>
    @else
        <div class="prose prose-invert prose-board max-w-none text-sm text-secondary break-words">
            {!! \Illuminate\Support\Str::markdown($comment->body_md) !!}
        </div>

        @if($canManage)
            <div class="mt-2 flex flex-wrap gap-2">
                <button type="button"
                        class="{{ $btnSecondaryXs }}"
                        onclick="document.getElementById('edit-comment-{{ $comment->id }}').classList.toggle('hidden')">
                    Ubah
                </button>
                <form method="POST" action="{{ route('tasks.comments.destroy', [$task, $comment]) }}" class="inline"
                      onsubmit="return confirm('Hapus komentar ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="{{ $btnSecondaryXs }} text-danger hover:text-danger">
                        Hapus
                    </button>
                </form>
            </div>
            <form id="edit-comment-{{ $comment->id }}" method="POST" action="{{ route('tasks.comments.update', [$task, $comment]) }}"
                  class="mt-2 hidden space-y-2" x-data="submitForm()" @submit="onFormSubmit">
                @csrf
                @method('PATCH')
                <textarea name="body_md" rows="3" required
                          class="w-full rounded-lg border border-hairline bg-surface-base px-3 py-2 text-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40">{{ $comment->body_md }}</textarea>
                <button type="submit" :disabled="processing"
                        class="{{ $btnPrimaryXs }}"
                        data-submit-label="Simpan"
                        x-text="buttonText()">
                    Simpan
                </button>
            </form>
        @else
            <div class="mt-2">
                <button type="button"
                        class="{{ $btnSecondaryXs }}"
                        onclick="document.getElementById('reply-comment-{{ $comment->id }}').classList.toggle('hidden')">
                    Balas
                </button>
            </div>
            <form id="reply-comment-{{ $comment->id }}" method="POST" action="{{ route('tasks.comments.reply', [$task, $comment]) }}"
                  class="mt-2 hidden space-y-2" x-data="submitForm('Mengirim...')" @submit="onFormSubmit">
                @csrf
                @include('partials.mention-textarea', ['name' => 'body_md', 'id' => 'reply-body-'.$comment->id, 'rows' => 3, 'placeholder' => 'Tulis balasan…', 'required' => true])
                <button type="submit" :disabled="processing"
                        class="{{ $btnPrimaryXs }}"
                        data-submit-label="Kirim balasan"
                        x-text="buttonText()">
                    Kirim balasan
                </button>
            </form>
        @endif
    @endif

    @foreach($replies as $reply)
        @include('partials.comment-item', [
            'comment' => $reply,
            'task' => $task,
            'allComments' => $allComments,
            'depth' => ($depth ?? 0) + 1,
        ])
    @endforeach
</article>
