<?php

namespace Tests\Feature;

use App\Models\Session;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebWorkloadTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_open_workload_page(): void
    {
        $user = User::factory()->create();
        Session::create(['label' => 'Alpha', 'topic_id' => '100', 'is_active' => true]);

        $response = $this->actingAs($user)->get('/workload');

        $response->assertOk()
            ->assertSee('Open tasks by session');
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/workload')->assertRedirect('/login');
    }

    public function test_empty_state_shows_indonesian_message(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/workload')
            ->assertOk()
            ->assertSee('Belum ada sesi. Tambahkan sesi lebih dulu agar beban kerja bisa diukur.')
            ->assertSee('Sessions');
    }
}
