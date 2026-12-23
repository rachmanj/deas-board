<?php

namespace Tests\Feature;

use App\Models\Email;
use App\Models\Project;
use App\Models\Session;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\TaskUpdate;
use App\Support\Mojibake;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelTextNormalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_create_normalizes_title_and_description(): void
    {
        $task = Task::create([
            'code' => 'CLK-NORM-1',
            'title' => "UJI \u{00E2}\u{20AC}\u{201D} TANPA VJ \u{00E2}\u{20AC}\u{201C} tes",
            'description_md' => "Juli\u{00E2}\u{20AC}\u{201C}September",
        ]);

        $this->assertSame('UJI — TANPA VJ – tes', $task->title);
        $this->assertSame('Juli–September', $task->description_md);
    }

    public function test_task_update_normalizes_title(): void
    {
        $task = Task::create([
            'code' => 'CLK-NORM-2',
            'title' => 'Judul awal',
        ]);

        $task->update([
            'title' => "ubah \u{00E2}\u{20AC}\u{201D} judul",
        ]);

        $this->assertSame('ubah — judul', $task->title);
    }

    public function test_task_comment_create_normalizes_body(): void
    {
        $task = Task::create([
            'code' => 'CLK-NORM-3',
            'title' => 'Judul',
        ]);

        $comment = TaskComment::create([
            'task_id' => $task->id,
            'body_md' => "komentar \u{00E2}\u{20AC}\u{201D} rusak",
        ]);

        $this->assertSame('komentar — rusak', $comment->body_md);
    }

    public function test_task_update_create_normalizes_note_and_evidence(): void
    {
        $task = Task::create([
            'code' => 'CLK-NORM-4',
            'title' => 'Judul',
        ]);

        $update = TaskUpdate::create([
            'task_id' => $task->id,
            'to_status' => 'review',
            'note' => "catatan \u{00E2}\u{2020}\u{2019} panah",
            'evidence' => "bukti \u{00E2}\u{2020}\u{2019} panah",
        ]);

        $this->assertSame('catatan → panah', $update->note);
        $this->assertSame('bukti → panah', $update->evidence);
    }

    public function test_session_and_project_and_email_normalize_registered_fields(): void
    {
        $session = Session::create([
            'label' => "Sesi \u{00E2}\u{20AC}\u{201D} satu",
            'topic_id' => 'norm-session-1',
            'notes' => "Catatan \u{00E2}\u{2020}\u{2019} panah",
        ]);

        $project = Project::create([
            'slug' => 'norm-project-1',
            'name' => "Proyek \u{00E2}\u{20AC}\u{201D} satu",
        ]);

        $email = Email::create([
            'uid' => 'norm-email-1',
            'subject' => "Subjek \u{00E2}\u{20AC}\u{201D} satu",
            'summary' => "Ringkas \u{00E2}\u{2020}\u{2019} panah",
        ]);

        $this->assertSame('Sesi — satu', $session->label);
        $this->assertSame('Catatan → panah', $session->notes);
        $this->assertSame('Proyek — satu', $project->name);
        $this->assertSame('Subjek — satu', $email->subject);
        $this->assertSame('Ringkas → panah', $email->summary);
    }

    public function test_already_clean_text_is_unchanged_and_does_not_error(): void
    {
        $task = Task::create([
            'code' => 'CLK-NORM-5',
            'title' => 'Alur: A → B — selesai',
            'description_md' => 'Sudah benar ✅ tanpa mojibake',
        ]);

        $this->assertSame('Alur: A → B — selesai', $task->title);
        $this->assertSame('Sudah benar ✅ tanpa mojibake', $task->description_md);
    }

    public function test_mojibake_detection_covers_remaining_cp1252_family(): void
    {
        $this->assertTrue(Mojibake::containsPattern("selisih (statement \u{00E2}\u{02C6}\u{2019} app)"));
        $this->assertSame(
            'selisih (statement − app)',
            Mojibake::repair("selisih (statement \u{00E2}\u{02C6}\u{2019} app)")
        );

        $this->assertSame('**0** ✅', Mojibake::repair("**0** \u{00E2}\u{0153}\u{2026}"));
        $this->assertSame('GAGAL** ❌', Mojibake::repair("GAGAL** \u{00E2}\u{009D}\u{0152}"));
    }

    public function test_valid_text_without_mojibake_pattern_is_unchanged(): void
    {
        $value = 'Alur: A → B — selesai ✅';

        $this->assertFalse(Mojibake::containsPattern($value));
        $this->assertSame($value, Mojibake::repair($value));
    }
}
