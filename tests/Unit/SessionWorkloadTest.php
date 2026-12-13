<?php

namespace Tests\Unit;

use App\Models\Session;
use App\Models\Task;
use App\Models\TaskComment;
use App\Support\SessionWorkload;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class SessionWorkloadTest extends TestCase
{
    use RefreshDatabase;

    public function test_open_counts_per_status_and_totals(): void
    {
        Carbon::setTestNow('2026-12-01 12:00:00');

        $alpha = Session::create(['label' => 'Alpha', 'topic_id' => '100', 'is_active' => true]);
        $beta = Session::create(['label' => 'Beta', 'topic_id' => '200', 'is_active' => false]);

        Task::create(['code' => 'A-1', 'title' => 'a', 'status' => 'todo', 'priority' => 'normal', 'assignee_session_id' => $alpha->id]);
        Task::create(['code' => 'A-2', 'title' => 'b', 'status' => 'todo', 'priority' => 'normal', 'assignee_session_id' => $alpha->id]);
        Task::create(['code' => 'A-3', 'title' => 'c', 'status' => 'in_progress', 'priority' => 'normal', 'assignee_session_id' => $alpha->id]);
        Task::create(['code' => 'A-4', 'title' => 'd', 'status' => 'blocked', 'priority' => 'normal', 'assignee_session_id' => $alpha->id]);
        Task::create(['code' => 'A-5', 'title' => 'e', 'status' => 'review', 'priority' => 'normal', 'assignee_session_id' => $alpha->id]);
        Task::create(['code' => 'B-1', 'title' => 'f', 'status' => 'in_progress', 'priority' => 'normal', 'assignee_session_id' => $beta->id]);

        $result = SessionWorkload::build();

        $this->assertCount(2, $result['rows']);
        $this->assertSame(2, $result['sessions_count']);

        $alphaRow = collect($result['rows'])->firstWhere('label', 'Alpha');
        $this->assertSame(['todo' => 2, 'in_progress' => 1, 'blocked' => 1, 'review' => 1], $alphaRow['open']);
        $this->assertSame(5, $alphaRow['open_total']);
        $this->assertTrue($alphaRow['is_active']);

        $betaRow = collect($result['rows'])->firstWhere('label', 'Beta');
        $this->assertSame(1, $betaRow['open_total']);
        $this->assertFalse($betaRow['is_active']);

        $this->assertSame(6, $result['totals']['open_total']);
        $this->assertSame(1, $result['totals']['blocked']);
    }

    public function test_done_30d_counts_only_tasks_completed_in_window(): void
    {
        Carbon::setTestNow('2026-12-01 12:00:00');

        $session = Session::create(['label' => 'S', 'topic_id' => '1', 'is_active' => true]);

        Task::create(['code' => 'D-1', 'title' => 'd1', 'status' => 'done', 'priority' => 'normal', 'assignee_session_id' => $session->id, 'done_at' => now()->subDays(10)]);
        Task::create(['code' => 'D-2', 'title' => 'd2', 'status' => 'done', 'priority' => 'normal', 'assignee_session_id' => $session->id, 'done_at' => now()->subDays(40)]);
        Task::create(['code' => 'D-3', 'title' => 'd3', 'status' => 'todo', 'priority' => 'normal', 'assignee_session_id' => $session->id, 'done_at' => now()->subDays(5)]);

        $row = SessionWorkload::build()['rows'][0];

        $this->assertSame(1, $row['done_30d']);
    }

    public function test_hanging_counts_stale_in_progress_tasks_only(): void
    {
        Carbon::setTestNow('2026-12-01 12:00:00');

        $session = Session::create(['label' => 'S', 'topic_id' => '1', 'is_active' => true]);

        Task::create(['code' => 'H-1', 'title' => 'fresh', 'status' => 'in_progress', 'priority' => 'normal', 'assignee_session_id' => $session->id]);

        $stale = Task::create(['code' => 'H-2', 'title' => 'stale', 'status' => 'in_progress', 'priority' => 'normal', 'assignee_session_id' => $session->id]);
        $stale->updated_at = now()->subHours(3);
        $stale->save();

        $staleTodo = Task::create(['code' => 'H-3', 'title' => 'todo', 'status' => 'todo', 'priority' => 'normal', 'assignee_session_id' => $session->id]);
        $staleTodo->updated_at = now()->subHours(3);
        $staleTodo->save();

        $row = SessionWorkload::build()['rows'][0];

        $this->assertSame(1, $row['hanging']);
        $this->assertSame(2, $row['open']['in_progress']);
    }

    public function test_comments_7d_counts_recent_comments_on_sessions_tasks(): void
    {
        Carbon::setTestNow('2026-12-01 12:00:00');

        $session = Session::create(['label' => 'S', 'topic_id' => '1', 'is_active' => true]);
        $task = Task::create(['code' => 'C-1', 'title' => 'c', 'status' => 'todo', 'priority' => 'normal', 'assignee_session_id' => $session->id]);

        TaskComment::create(['task_id' => $task->id, 'body_md' => 'baru 1']);
        TaskComment::create(['task_id' => $task->id, 'body_md' => 'baru 2']);

        $old = TaskComment::create(['task_id' => $task->id, 'body_md' => 'lama']);
        $old->created_at = now()->subDays(10);
        $old->save();

        $row = SessionWorkload::build()['rows'][0];

        $this->assertSame(2, $row['comments_7d']);
        $this->assertNotNull($row['last_activity']);
    }

    public function test_unassigned_row_includes_orphan_tasks(): void
    {
        Carbon::setTestNow('2026-12-01 12:00:00');

        $session = Session::create(['label' => 'S', 'topic_id' => '1', 'is_active' => true]);

        Task::create(['code' => 'U-1', 'title' => 'orphan', 'status' => 'todo', 'priority' => 'normal', 'assignee_session_id' => null]);
        Task::create(['code' => 'S-1', 'title' => 'assigned', 'status' => 'todo', 'priority' => 'normal', 'assignee_session_id' => $session->id]);

        $rows = SessionWorkload::build()['rows'];

        $unassigned = collect($rows)->firstWhere('id', null);
        $this->assertNotNull($unassigned);
        $this->assertSame('Unassigned', $unassigned['label']);
        $this->assertSame(1, $unassigned['open_total']);
        $this->assertSame(1, $unassigned['open']['todo']);
    }

    public function test_ordering_by_open_total_then_done_30d_then_label(): void
    {
        Carbon::setTestNow('2026-12-01 12:00:00');

        $high = Session::create(['label' => 'Zeta', 'topic_id' => '1', 'is_active' => true]);
        $midA = Session::create(['label' => 'Beta', 'topic_id' => '2', 'is_active' => true]);
        $midB = Session::create(['label' => 'Alpha', 'topic_id' => '3', 'is_active' => true]);

        Task::create(['code' => 'Z-1', 'title' => 'z', 'status' => 'todo', 'priority' => 'normal', 'assignee_session_id' => $high->id]);
        Task::create(['code' => 'Z-2', 'title' => 'z2', 'status' => 'todo', 'priority' => 'normal', 'assignee_session_id' => $high->id]);
        Task::create(['code' => 'Z-3', 'title' => 'z3', 'status' => 'todo', 'priority' => 'normal', 'assignee_session_id' => $high->id]);

        Task::create(['code' => 'B-1', 'title' => 'b', 'status' => 'todo', 'priority' => 'normal', 'assignee_session_id' => $midA->id]);
        Task::create(['code' => 'B-D1', 'title' => 'bd1', 'status' => 'done', 'priority' => 'normal', 'assignee_session_id' => $midA->id, 'done_at' => now()->subDays(2)]);
        Task::create(['code' => 'B-D2', 'title' => 'bd2', 'status' => 'done', 'priority' => 'normal', 'assignee_session_id' => $midA->id, 'done_at' => now()->subDays(3)]);

        Task::create(['code' => 'A-1', 'title' => 'a', 'status' => 'todo', 'priority' => 'normal', 'assignee_session_id' => $midB->id]);
        Task::create(['code' => 'A-D1', 'title' => 'ad1', 'status' => 'done', 'priority' => 'normal', 'assignee_session_id' => $midB->id, 'done_at' => now()->subDays(1)]);

        $rows = SessionWorkload::build()['rows'];

        $this->assertSame(['Zeta', 'Beta', 'Alpha'], array_map(fn ($row) => $row['label'], $rows));
    }

    public function test_duplicate_labels_keep_distinct_topic_ids_and_unassigned_has_null(): void
    {
        Carbon::setTestNow('2026-12-01 12:00:00');

        $first = Session::create(['label' => 'AccountingOne', 'topic_id' => '10', 'is_active' => true]);
        $second = Session::create(['label' => 'AccountingOne', 'topic_id' => '20', 'is_active' => true]);

        Task::create(['code' => 'X-1', 'title' => 'x1', 'status' => 'todo', 'priority' => 'normal', 'assignee_session_id' => $first->id]);
        Task::create(['code' => 'X-2', 'title' => 'x2', 'status' => 'todo', 'priority' => 'normal', 'assignee_session_id' => $second->id]);
        Task::create(['code' => 'U-1', 'title' => 'orphan', 'status' => 'todo', 'priority' => 'normal', 'assignee_session_id' => null]);

        $rows = SessionWorkload::build()['rows'];

        $accountingRows = collect($rows)->where('label', 'AccountingOne')->values();
        $this->assertCount(2, $accountingRows);
        $this->assertSame(['10', '20'], $accountingRows->pluck('topic_id')->sort()->values()->all());

        $unassigned = collect($rows)->firstWhere('id', null);
        $this->assertNotNull($unassigned);
        $this->assertNull($unassigned['topic_id']);
    }
}
