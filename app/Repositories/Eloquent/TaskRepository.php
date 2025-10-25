<?php

namespace App\Repositories\Eloquent;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Support\Facades\DB;

class TaskRepository implements TaskRepositoryInterface
{
    public function allWithFilters(array $filters)
    {
        $query = Task::query()->with(['assignee', 'dependencies']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['assignee_id'])) {
            $query->where('assignee_id', $filters['assignee_id']);
        }

        if (!empty($filters['from_date']) && !empty($filters['to_date'])) {
            $query->whereBetween('due_date', [$filters['from_date'], $filters['to_date']]);
        }

        return $query->orderByDesc('id')->paginate($filters['per_page'] ?? 10);
    }

    public function findById(int $id)
    {
        return Task::with(['assignee', 'dependencies', 'dependents'])->findOrFail($id);
    }

    public function create(array $data)
    {
        
        return DB::transaction(function () use ($data) {
            $task = Task::create($data);

            if (!empty($data['dependency_ids'])) {
                $task->dependencies()->sync($data['dependency_ids']);
            }

            return $task->load(['dependencies', 'assignee']);
        });
    }

    public function update(int $id, array $data)
    {
        $task = Task::findOrFail($id);
        $task->update($data);

        if (isset($data['dependency_ids'])) {
            $task->dependencies()->sync($data['dependency_ids']);
        }

        return $task->load(['dependencies', 'assignee']);
    }

    public function updateStatus(int $id, string $status)
    {
        $task = Task::findOrFail($id);
        $task->update(['status' => $status]);
        return $task;
    }

    public function attachDependencies(int $taskId, array $dependencyIds)
    {
        $task = Task::findOrFail($taskId);
        $task->dependencies()->syncWithoutDetaching($dependencyIds);
    }

    public function dependenciesCompleted(int $taskId): bool
    {
        $task = Task::with('dependencies')->findOrFail($taskId);
        return $task->dependencies->every(fn($dep) => $dep->status === 'completed');
    }
}
