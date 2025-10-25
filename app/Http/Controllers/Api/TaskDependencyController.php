<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TaskDependencyController extends Controller
{
    /**
     * List all dependencies of a task
     */
    public function index(Task $task)
    {
        $dependencies = $task->dependencies()->with('assignee:id,name')->get();

        return response()->json([
            'task_id' => $task->id,
            'dependencies' => $dependencies,
        ]);
    }

    /**
     * Remove a dependency from a task
     */
    public function destroy(Task $task, Task $dependency)
    {
        $user = Auth::user();

        if ($user->role !== 'manager') {
            return response()->json(['error' => 'Unauthorized'], Response::HTTP_FORBIDDEN);
        }

        $task->dependencies()->detach($dependency->id);

        return response()->json([
            'message' => 'Dependency removed successfully.',
            'task_id' => $task->id,
        ]);
    }
}
