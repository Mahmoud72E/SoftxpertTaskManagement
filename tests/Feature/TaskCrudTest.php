<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TaskCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_task()
    {
        $user = User::factory()->manager()->create();
        $token = auth()->login($user);

        $response = $this->postJson('/api/tasks', [
            'title' => 'My Task',
            'description' => 'Details',
            'status' => 'pending',
            'assignee_id' => $user->id,
            'due_date' => now()->addDays(5)
        ], [
            'Authorization' => "Bearer $token"
        ]);
        $response->assertStatus(201);
    }

    public function test_can_update_task()
    {
        $user = User::factory()->manager()->create();
        $task = Task::factory()->create(['assignee_id' => $user->id]);
        $token = auth()->login($user);

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'title' => 'Updated Title'
        ], [
            'Authorization' => "Bearer $token"
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Updated Title']);
    }
}
