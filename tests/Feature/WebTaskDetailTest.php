<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Notification;
use App\Models\Session;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\TaskUpdate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebTaskDetailTest extends TestCase
{
    use RefreshDatabase;

    private function user(): User
    {
        return User::factory()->create();
    }

    public function test_guest_is_redirected_to_login_from_task_detail(): void
    {
        $task = Task::create([
            'code' => 'CLK-1',
            'title' => 'Private',
            'status' => 'todo',
            'priority' => 'normal',
        ]);

        $this->get(route('tasks.show', $task))->assertRedirect('/login');
    }

    public function test_detail_page_shows_title_and_existing_comment(): void
    {
        $user = $this->user();
        $task = Task::create([
            'code' => 'CLK-2',
            'title' => 'Tampil di detail',
            'status' => 'todo',
            'priority' => 'normal',
        ]);
        TaskComment::create([
            'task_id' => $task->id,
            'body_md' => 'Komentar awal',
            'author_type' => User::class,
            'author_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->get(route('tasks.show', $task))
            ->assertOk()
            ->assertSee('Tampil di detail')
            ->assertSee('Komentar awal');
    }

    public function test_detail_markdown_uses_prose_and_reading_width(): void
    {
        $user = $this->user();
        $task = Task::create([
            'code' => 'CLK-MD',
            'title' => 'Markdown',
            'description_md' => "- satu\n- dua\n\n1. pertama\n2. kedua",
            'status' => 'todo',
            'priority' => 'normal',
        ]);

        $html = $this->actingAs($user)
            ->get(route('tasks.show', $task))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('max-w-[72ch]', $html);
        $this->assertStringContainsString('prose prose-invert prose-board max-w-none text-sm text-secondary', $html);
        $this->assertMatchesRegularExpression('/<ul[^>]*>.*<li/s', $html);
        $this->assertMatchesRegularExpression('/<ol[^>]*>.*<li/s', $html);
    }

    public function test_detail_markdown_containers_include_prose_invert_on_description_and_comments(): void
    {
        $user = $this->user();
        $task = Task::create([
            'code' => 'CLK-INV',
            'title' => 'Invert prose',
            'description_md' => '**tebal**',
            'status' => 'todo',
            'priority' => 'normal',
        ]);
        TaskComment::create([
            'task_id' => $task->id,
            'body_md' => 'Komentar **markdown**',
            'author_type' => User::class,
            'author_id' => $user->id,
        ]);

        $html = $this->actingAs($user)
            ->get(route('tasks.show', $task))
            ->assertOk()
            ->getContent();

        $this->assertSame(2, substr_count($html, 'prose-invert'));
        $this->assertSame(2, substr_count($html, 'prose-board'));
    }

    public function test_app_css_defines_prose_board_without_utility_directive(): void
    {
        $css = file_get_contents(base_path('resources/css/app.css'));

        $this->assertIsString($css);
        $this->assertStringNotContainsString('@utility prose-board', $css);
        $this->assertMatchesRegularExpression('/\.prose-board\s*\{/', $css);
        $this->assertStringContainsString('--tw-prose-body:', $css);
    }

    public function test_detail_shows_placeholder_when_description_empty(): void
    {
        $user = $this->user();
        $task = Task::create([
            'code' => 'CLK-EMPTY',
            'title' => 'Tanpa deskripsi',
            'status' => 'todo',
            'priority' => 'normal',
        ]);

        $this->actingAs($user)
            ->get(route('tasks.show', $task))
            ->assertOk()
            ->assertSee('Belum ada deskripsi');
    }

    public function test_new_comment_is_saved_and_shown(): void
    {
        $user = $this->user();
        $task = Task::create([
            'code' => 'CLK-3',
            'title' => 'Diskusi',
            'status' => 'todo',
            'priority' => 'normal',
        ]);

        $nonce = $this->commentFormNonceFromShowPage($user, $task);

        $this->actingAs($user)
            ->post(route('tasks.comments.store', $task), [
                'form_nonce' => $nonce,
                'body_md' => 'Komentar baru dari web',
            ])
            ->assertRedirect(route('tasks.show', ['task' => $task, 'tab' => 'diskusi']));

        $this->actingAs($user)
            ->get(route('tasks.show', $task))
            ->assertSee('Komentar baru dari web');
    }

    public function test_duplicate_comment_nonce_is_rejected(): void
    {
        $user = $this->user();
        $task = Task::create([
            'code' => 'CLK-3B',
            'title' => 'Nonce',
            'status' => 'todo',
            'priority' => 'normal',
        ]);

        $nonce = $this->commentFormNonceFromShowPage($user, $task);

        $this->actingAs($user)
            ->post(route('tasks.comments.store', $task), [
                'form_nonce' => $nonce,
                'body_md' => 'Satu kali saja',
            ])
            ->assertRedirect();

        $this->actingAs($user)
            ->post(route('tasks.comments.store', $task), [
                'form_nonce' => $nonce,
                'body_md' => 'Satu kali saja',
            ])
            ->assertRedirect(route('tasks.show', ['task' => $task, 'tab' => 'diskusi']))
            ->assertSessionHasErrors(['body_md']);

        $this->assertSame(1, TaskComment::query()->where('task_id', $task->id)->count());
    }

    public function test_two_distinct_comment_nonces_create_two_comments(): void
    {
        $user = $this->user();
        $task = Task::create([
            'code' => 'CLK-3C',
            'title' => 'Dua nonce',
            'status' => 'todo',
            'priority' => 'normal',
        ]);

        $nonceOne = $this->commentFormNonceFromShowPage($user, $task);
        $this->actingAs($user)
            ->post(route('tasks.comments.store', $task), [
                'form_nonce' => $nonceOne,
                'body_md' => 'Komentar pertama',
            ])
            ->assertRedirect();

        $nonceTwo = $this->commentFormNonceFromShowPage($user, $task);
        $this->actingAs($user)
            ->post(route('tasks.comments.store', $task), [
                'form_nonce' => $nonceTwo,
                'body_md' => 'Komentar kedua',
            ])
            ->assertRedirect();

        $this->assertSame(2, TaskComment::query()->where('task_id', $task->id)->count());
    }

    public function test_task_detail_tab_links_include_perubahan_query(): void
    {
        $user = $this->user();
        $task = Task::create([
            'code' => 'CLK-TAB',
            'title' => 'Tab URL',
            'status' => 'todo',
            'priority' => 'normal',
        ]);

        $this->actingAs($user)
            ->get(route('tasks.show', $task))
            ->assertOk()
            ->assertSee('?tab=perubahan', false);
    }

    public function test_task_detail_perubahan_tab_is_active_from_query(): void
    {
        $user = $this->user();
        $task = Task::create([
            'code' => 'CLK-TAB2',
            'title' => 'Tab aktif',
            'status' => 'todo',
            'priority' => 'normal',
        ]);

        ActivityLog::create([
            'action' => 'task.created',
            'subject_type' => Task::class,
            'subject_id' => $task->id,
            'actor_type' => User::class,
            'actor_id' => $user->id,
            'changes' => ['title' => $task->title],
        ]);

        $html = $this->actingAs($user)
            ->get(route('tasks.show', ['task' => $task, 'tab' => 'perubahan']))
            ->assertOk()
            ->assertSee('task.created')
            ->getContent();

        $this->assertMatchesRegularExpression('/<div role="tabpanel" id="riwayat-perubahan"\s*>/', $html);
        $this->assertDoesNotMatchRegularExpression('/<div role="tabpanel" id="riwayat-perubahan"\s+hidden/', $html);
    }

    public function test_task_detail_unknown_tab_falls_back_to_diskusi(): void
    {
        $user = $this->user();
        $task = Task::create([
            'code' => 'CLK-TAB3',
            'title' => 'Tab ngawur',
            'status' => 'todo',
            'priority' => 'normal',
        ]);

        $html = $this->actingAs($user)
            ->get(route('tasks.show', ['task' => $task, 'tab' => 'ngawur']))
            ->assertOk()
            ->getContent();

        $this->assertMatchesRegularExpression('/<div role="tabpanel" class="space-y-4"\s*>/', $html);
        $this->assertMatchesRegularExpression('/<div role="tabpanel" id="riwayat-perubahan"\s+hidden/', $html);
    }

    public function test_reply_is_nested_under_parent(): void
    {
        $user = $this->user();
        $task = Task::create([
            'code' => 'CLK-4',
            'title' => 'Balasan',
            'status' => 'todo',
            'priority' => 'normal',
        ]);
        $parent = TaskComment::create([
            'task_id' => $task->id,
            'body_md' => 'Induk',
            'author_type' => Session::class,
            'author_id' => Session::create(['label' => 'Sesi', 'topic_id' => '99', 'is_active' => true])->id,
        ]);

        $this->actingAs($user)
            ->post(route('tasks.comments.reply', [$task, $parent]), [
                'body_md' => 'Balasan web',
            ])
            ->assertRedirect();

        $response = $this->actingAs($user)->get(route('tasks.show', $task));
        $response->assertSee('Induk');
        $response->assertSee('Balasan web');
        $response->assertSee('ml-4 border-l border-hairline', false);
    }

    public function test_edit_comment_stores_old_body_in_activity_log(): void
    {
        $user = $this->user();
        $task = Task::create([
            'code' => 'CLK-5',
            'title' => 'Edit',
            'status' => 'todo',
            'priority' => 'normal',
        ]);
        $comment = TaskComment::create([
            'task_id' => $task->id,
            'body_md' => 'Isi lama',
            'author_type' => User::class,
            'author_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->patch(route('tasks.comments.update', [$task, $comment]), [
                'body_md' => 'Isi baru',
            ])
            ->assertRedirect();

        $log = ActivityLog::query()->where('action', 'comment.edited')->first();
        $this->assertNotNull($log);
        $this->assertSame('Isi lama', $log->changes['body_md']['old']);
        $this->assertSame('Isi baru', $log->changes['body_md']['new']);
    }

    public function test_deleted_comment_still_visible_with_marker(): void
    {
        $user = $this->user();
        $task = Task::create([
            'code' => 'CLK-6',
            'title' => 'Hapus',
            'status' => 'todo',
            'priority' => 'normal',
        ]);
        $comment = TaskComment::create([
            'task_id' => $task->id,
            'body_md' => 'Akan dihapus',
            'author_type' => User::class,
            'author_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->delete(route('tasks.comments.destroy', [$task, $comment]))
            ->assertRedirect();

        $this->actingAs($user)
            ->get(route('tasks.show', $task))
            ->assertSee('dihapus')
            ->assertDontSee('Akan dihapus');
    }

    public function test_mention_in_comment_notifies_session(): void
    {
        $user = $this->user();
        $target = Session::create(['label' => 'Target', 'topic_id' => '888', 'is_active' => true]);
        $task = Task::create([
            'code' => 'CLK-7',
            'title' => 'Mention',
            'status' => 'todo',
            'priority' => 'normal',
        ]);

        $nonce = $this->commentFormNonceFromShowPage($user, $task);

        $this->actingAs($user)
            ->post(route('tasks.comments.store', $task), [
                'form_nonce' => $nonce,
                'body_md' => 'Halo @888',
            ])
            ->assertRedirect();

        $this->assertSame(1, Notification::query()->where('type', 'comment.mention')->count());
        $notification = Notification::query()->first();
        $this->assertSame($target->id, $notification->notifiable_id);
    }

    private function commentFormNonceFromShowPage(User $user, Task $task): string
    {
        $html = $this->actingAs($user)
            ->get(route('tasks.show', $task))
            ->assertOk()
            ->getContent();

        if (! preg_match('/name="form_nonce" value="([^"]+)"/', $html, $matches)) {
            $this->fail('form_nonce tidak ditemukan di halaman detail task.');
        }

        return $matches[1];
    }

    public function test_detail_page_survives_legacy_lead_morph_types_and_shows_session_label(): void
    {
        $user = $this->user();
        $session = Session::create(['label' => 'Lead Lama', 'topic_id' => '42', 'is_active' => true]);
        $task = Task::create([
            'code' => 'CLK-LEAD',
            'title' => 'Legacy lead',
            'status' => 'todo',
            'priority' => 'normal',
        ]);

        TaskUpdate::create([
            'task_id' => $task->id,
            'from_status' => 'todo',
            'to_status' => 'doing',
            'actor_type' => 'lead',
            'actor_id' => $session->id,
        ]);

        TaskComment::create([
            'task_id' => $task->id,
            'body_md' => 'Komentar lead',
            'author_type' => 'lead',
            'author_id' => $session->id,
        ]);

        $this->actingAs($user)
            ->get(route('tasks.show', ['task' => $task, 'tab' => 'status']))
            ->assertOk()
            ->assertSee('Lead Lama (42)', false);

        $this->actingAs($user)
            ->get(route('tasks.show', $task))
            ->assertOk()
            ->assertSee('Lead Lama (42)', false)
            ->assertSee('Komentar lead');
    }

    public function test_detail_page_shows_tidak_dikenal_for_unknown_actor_type_without_500(): void
    {
        $user = $this->user();
        $task = Task::create([
            'code' => 'CLK-ALIEN',
            'title' => 'Alien actor',
            'status' => 'todo',
            'priority' => 'normal',
        ]);

        TaskComment::create([
            'task_id' => $task->id,
            'body_md' => 'Dari makhluk asing',
            'author_type' => 'alien',
            'author_id' => 1,
        ]);

        ActivityLog::create([
            'action' => 'task.created',
            'subject_type' => Task::class,
            'subject_id' => $task->id,
            'actor_type' => 'alien',
            'actor_id' => 999,
            'changes' => [],
        ]);

        $this->actingAs($user)
            ->get(route('tasks.show', ['task' => $task, 'tab' => 'perubahan']))
            ->assertOk()
            ->assertSee('Tidak dikenal', false);

        $this->actingAs($user)
            ->get(route('tasks.show', $task))
            ->assertOk()
            ->assertSee('Tidak dikenal', false)
            ->assertSee('Dari makhluk asing');
    }
}
