<?php

namespace Tests\Feature;

use App\Models\Session;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\Concerns\ActsAsApiActor;
use Tests\TestCase;

class TaskAssignedAtTest extends TestCase
{
    use ActsAsApiActor;
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_web_create_with_assignee_sets_assigned_at(): void
    {
        $user = User::factory()->create();
        $session = Session::create(['label' => 'Penanggung', 'topic_id' => '501', 'is_active' => true]);

        Carbon::setTestNow('2026-12-01 10:00:00');

        $this->actingAs($user)->post('/tasks', [
            'title' => 'Task baru ditugaskan',
            'assignee_session_id' => $session->id,
        ])->assertRedirect();

        $task = Task::query()->where('title', 'Task baru ditugaskan')->first();
        $this->assertNotNull($task);
        $this->assertSame($session->id, $task->assignee_session_id);
        $this->assertNotNull($task->assigned_at);
        $this->assertSame('2026-12-01T10:00:00+00:00', $task->assigned_at->toIso8601String());
    }

    public function test_api_patch_changing_assignee_updates_assigned_at(): void
    {
        $first = Session::create(['label' => 'Satu', 'topic_id' => '502', 'is_active' => true]);
        $second = Session::create(['label' => 'Dua', 'topic_id' => '503', 'is_active' => true]);
        $actor = Session::create(['label' => 'Actor', 'topic_id' => '504', 'is_active' => true]);

        Carbon::setTestNow('2026-12-01 08:00:00');
        $task = Task::create([
            'code' => 'CLK-1',
            'title' => 'Reassign me',
            'status' => 'todo',
            'priority' => 'normal',
            'assignee_session_id' => $first->id,
            'assigned_at' => now(),
        ]);

        Carbon::setTestNow('2026-12-05 14:30:00');
        $this->asSession($actor)->patchJson("/api/tasks/{$task->id}", [
            'assignee_session_id' => $second->id,
        ])->assertOk();

        $task->refresh();
        $this->assertSame($second->id, $task->assignee_session_id);
        $this->assertSame('2026-12-05T14:30:00+00:00', $task->assigned_at->toIso8601String());
    }

    public function test_clearing_assignee_nulls_assigned_at(): void
    {
        $session = Session::create(['label' => 'S', 'topic_id' => '505', 'is_active' => true]);

        $task = Task::create([
            'code' => 'CLK-2',
            'title' => 'Will clear assignee',
            'status' => 'todo',
            'priority' => 'normal',
            'assignee_session_id' => $session->id,
            'assigned_at' => now(),
        ]);

        $this->asSession($session)->patchJson("/api/tasks/{$task->id}", [
            'assignee_session_id' => null,
        ])->assertOk();

        $task->refresh();
        $this->assertNull($task->assignee_session_id);
        $this->assertNull($task->assigned_at);
    }

    public function test_board_card_shows_created_and_assigned_only_when_dates_differ(): void
    {
        $user = User::factory()->create();
        $session = Session::create(['label' => 'Kartu', 'topic_id' => '506', 'is_active' => true]);

        Carbon::setTestNow('2026-12-01 09:00:00');
        Task::create([
            'code' => 'CLK-SAME',
            'title' => 'Same day assign',
            'status' => 'todo',
            'priority' => 'normal',
            'assignee_session_id' => $session->id,
            'assigned_at' => now(),
        ]);

        Carbon::setTestNow('2026-12-02 09:00:00');
        Task::create([
            'code' => 'CLK-DIFF',
            'title' => 'Different day assign',
            'status' => 'todo',
            'priority' => 'normal',
            'assignee_session_id' => $session->id,
            'assigned_at' => Carbon::parse('2026-12-10 16:00:00'),
        ]);

        $response = $this->actingAs($user)->get('/');

        $response->assertOk()
            ->assertSee('Dibuat', false)
            ->assertSee('01 Dec 2026', false)
            ->assertSee('02 Dec 2026', false)
            ->assertSee('Same day assign')
            ->assertSee('Different day assign');

        $html = $response->getContent();
        $samePos = (int) strpos($html, 'CLK-SAME');
        $diffPos = (int) strpos($html, 'CLK-DIFF');
        $this->assertNotFalse($samePos);
        $this->assertNotFalse($diffPos);
        $sameSection = substr($html, $samePos, 2000);
        $diffSection = substr($html, $diffPos, 2000);

        $this->assertStringNotContainsString('Ditugaskan', $sameSection);
        $this->assertStringContainsString('Ditugaskan', $diffSection);
        $this->assertStringContainsString('10 Dec 2026', $diffSection);
    }
}