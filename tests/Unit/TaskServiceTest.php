<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Task;
use App\Models\User;
use App\Services\TaskService;
use App\Repositories\Eloquent\TaskRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TaskServiceTest extends TestCase
{
    use RefreshDatabase;

    protected TaskService $taskService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->taskService = new TaskService(new TaskRepository());
    }

    public function test_can_create_task()
    {
        $user = User::factory()->create();

        $task = $this->taskService->create([
            'title' => 'Test Task',
            'description' => 'Some description',
            'status' => 'pending',
            'due_date' => now()->addDays(3),
            'assignee_id' => $user->id,
        ]);

        $this->assertDatabaseHas('tasks', ['title' => 'Test Task']);
        $this->assertInstanceOf(Task::class, $task);
    }

    public function test_can_update_task()
    {
        $task = Task::factory()->create(['status' => 'pending']);

        $this->taskService->update($task->id, ['status' => 'completed']);
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'completed']);
    }
}
