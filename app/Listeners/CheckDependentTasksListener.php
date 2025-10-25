<?php

namespace App\Listeners;

use App\Models\Task;
use App\Events\TaskCompletedEvent;

class CheckDependentTasksListener
{
    public function handle(TaskCompletedEvent $event)
    {
        $task = $event->task;

        // Fetch all tasks that depend on this completed task
        $dependents = $task->dependents()->get();

        foreach ($dependents as $dependent) {
            // Check if all dependencies of this dependent task are completed
            $allCompleted = $dependent->dependencies->every(fn($dep) => $dep->status === 'completed');

            if ($allCompleted && $dependent->status === 'pending') {
                $dependent->update(['status' => 'in_progress']);
            }
        }
    }
}
