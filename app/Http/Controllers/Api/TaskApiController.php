<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskStatusRequest;
use App\Http\Resources\TaskResource;
use App\Services\TaskService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class TaskApiController extends Controller
{
    use AuthorizesRequests;

    protected TaskService $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    /**
     * GET /api/tasks
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status', 'priority', 'assigned_to']);

        if (!$request->user()->isAdmin()) {
            $filters['assigned_to'] = $request->user()->id;
        }

        $tasks = $this->taskService->listTasks($filters);

        return TaskResource::collection($tasks);
    }

    /**
     * POST /api/tasks
     */
    public function store(StoreTaskRequest $request)
    {
        $task = $this->taskService->createTask($request->validated());

        return (new TaskResource($task))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * PATCH /api/tasks/{id}/status
     */
    public function updateStatus(UpdateTaskStatusRequest $request, int $id)
    {
        $task = $this->taskService->findTask($id);
        $this->authorize('update', $task);

        $updated = $this->taskService->updateTask($id, ['status' => $request->validated()['status']]);

        return new TaskResource($updated);
    }

    /**
     * GET /api/tasks/{id}/ai-summary
     */
    public function aiSummary(int $id)
    {
        $task = $this->taskService->findTask($id);
        $this->authorize('view', $task);

        $updated = $this->taskService->refreshAISummary($id);

        return response()->json([
            'message' => 'AI summary refreshed.',
            'ai_summary' => $updated->ai_summary,
            'ai_priority' => $updated->ai_priority?->value,
        ]);
    }
}
