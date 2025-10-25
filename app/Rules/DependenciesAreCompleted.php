<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Models\Task;

class DependenciesAreCompleted implements ValidationRule
{
    protected $taskId;

    public function __construct($taskId)
    {
        $this->taskId = $taskId;
    }

    /**
     * Validate the rule
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value !== 'completed') {
            return; // Only check when status = completed
        }

        $task = Task::with('dependencies')->find($this->taskId);

        if (!$task) {
            $fail('The selected task does not exist.');
            return;
        }

        if(!$task->dependencies()->exists()) {
            return;
        }

        $incompleteDependencies = $task->dependencies()
            ->where('status', '!=', 'completed')
            ->pluck('title')
            ->toArray();

        if (count($incompleteDependencies) > 0) {
            $fail('Cannot complete this task until all dependencies are completed: ' 
                . implode(', ', $incompleteDependencies));
        }
    }
}
