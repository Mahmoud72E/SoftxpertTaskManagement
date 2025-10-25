<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Requests\UpdateTaskStatusRequest;
use App\Services\TaskService;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    protected TaskService $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['status', 'assignee_id', 'from_date', 'to_date', 'per_page']);
        $tasks = $this->taskService->list($filters);
        return response()->json($tasks);
    }

    public function store(StoreTaskRequest $request)
    {
        $task = $this->taskService->create($request->validated());
        return response()->json($task, 201);
    }

    public function show(Task $task)
    {
        $data = $this->taskService->getWithDependencies($task->id);
        return response()->json($data);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task = $this->taskService->update($task->id, $request->validated());
        return response()->json($task);
    }
}
