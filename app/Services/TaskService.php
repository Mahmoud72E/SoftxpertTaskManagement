<?php

namespace App\Services;

use App\Events\TaskCompletedEvent;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Task;

class TaskService
{
    protected TaskRepositoryInterface $repo;

    public function __construct(TaskRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function list(array $filters)
    {
        return $this->repo->allWithFilters($filters);
    }

    public function getWithDependencies(int $taskId)
    {
        return $this->repo->findById($taskId);
    }

    public function create(array $data)
    {
        return $this->repo->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->repo->update($id, $data);
    }

    public function updateStatus(int $id, string $status)
    {
        $task = $this->repo->findById($id);

        if ($status === 'completed' && !$this->repo->dependenciesCompleted($id)) {
            throw ValidationException::withMessages([
                'status' => 'Cannot mark as completed until all dependencies are completed.',
            ]);
        }

        $task = $this->repo->updateStatus($id, $status);

        if ($status === 'completed') {
            event(new TaskCompletedEvent($task));
        }

        return $task;
    }
}
