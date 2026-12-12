<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskCardCopyCodeTest extends TestCase
{
    use RefreshDatabase;

    private const COPY_BUTTON_CLASS = 'min-h-11 sm:min-h-9 min-w-11 sm:min-w-9';

    private function actingUser(): User
    {
        return User::factory()->create();
    }

    private function windowAround(string $haystack, string $needle, int $radius = 200): string
    {
        $position = strpos($haystack, $needle);

        $this->assertNotFalse($position, "Substring not found: {$needle}");

        return substr($haystack, max(0, $position - $radius), strlen($needle) + ($radius * 2));
    }

    public function test_board_with_two_tasks_renders_one_copy_button_per_card_with_responsive_height(): void
    {
        $user = $this->actingUser();

        Task::create(['code' => 'CLK-1001', 'title' => 'Task satu', 'status' => 'todo', 'priority' => 'normal']);
        Task::create(['code' => 'CLK-2002', 'title' => 'Task dua', 'status' => 'in_progress', 'priority' => 'normal']);

        $content = $this->actingAs($user)->get('/')->assertOk()->getContent();

        $this->assertSame(2, substr_count($content, 'aria-label="Copy task code"'));

        $copyButtonFragment = $this->windowAround($content, 'aria-label="Copy task code"');
        $this->assertStringContainsString(self::COPY_BUTTON_CLASS, $copyButtonFragment);

        $copiedLabelFragment = $this->windowAround($content, "x-show=\"status === 'copied'\"");
        $this->assertStringContainsString('x-cloak', $copiedLabelFragment);

        $failedLabelFragment = $this->windowAround($content, "x-show=\"status === 'failed'\"");
        $this->assertStringContainsString('x-cloak', $failedLabelFragment);
    }

    public function test_task_card_exposes_task_code_in_data_attribute_for_copying(): void
    {
        $user = $this->actingUser();

        Task::create(['code' => 'CLK-1001', 'title' => 'Task satu', 'status' => 'todo', 'priority' => 'normal']);
        Task::create(['code' => 'CLK-2002', 'title' => 'Task dua', 'status' => 'in_progress', 'priority' => 'normal']);

        $content = $this->actingAs($user)->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('data-task-code="CLK-1001"', $content);
        $this->assertStringContainsString('data-task-code="CLK-2002"', $content);
    }

    public function test_app_js_registers_copy_component_with_legacy_fallback_and_no_unguarded_clipboard_catch(): void
    {
        $js = file_get_contents(base_path('resources/js/app.js'));

        $this->assertStringContainsString('window.taskCodeCopy', $js);
        $this->assertStringContainsString("document.execCommand('copy')", $js);

        $this->assertSame(
            0,
            preg_match('/navigator\.clipboard\?\.writeText\([^)]*\)\.catch\(/', $js),
            'Clipboard write must not be chained with .catch() without an isSecureContext guard.'
        );
    }
}
