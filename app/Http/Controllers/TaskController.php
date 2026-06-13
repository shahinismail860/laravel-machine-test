<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\User;
use App\Services\TaskService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    use AuthorizesRequests;

    protected TaskService $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', \App\Models\Task::class);

        $filters = $request->only(['search', 'status', 'priority', 'assigned_to']);

        // Non-admins can only see their own assigned tasks
        if (!$request->user()->isAdmin()) {
            $filters['assigned_to'] = $request->user()->id;
        }

        $tasks = $this->taskService->listTasks($filters);

        // Fetch users to populate dropdowns and assignees (Admin only)
        $users = $request->user()->isAdmin()
            ? User::all() // Simple fetch for assignment select options
            : collect([$request->user()]);

        return view('tasks.index', compact('tasks', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', \App\Models\Task::class);

        $users = User::all();

        return view('tasks.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $this->authorize('create', \App\Models\Task::class);

        $this->taskService->createTask($request->validated());

        return redirect()->route('tasks.index')->with('success', 'Task created successfully and AI processing has been triggered.');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $task = $this->taskService->findTask($id);

        $this->authorize('view', $task);

        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $task = $this->taskService->findTask($id);

        $this->authorize('update', $task);

        $users = User::all();

        return view('tasks.edit', compact('task', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, int $id)
    {
        $task = $this->taskService->findTask($id);

        $this->authorize('update', $task);

        $this->taskService->updateTask($id, $request->validated());

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $task = $this->taskService->findTask($id);

        $this->authorize('delete', $task);

        $this->taskService->deleteTask($id);

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }

    /**
     * Force a refresh of the AI summary and priority.
     */
    public function refreshSummary(Request $request, int $id)
    {
        $task = $this->taskService->findTask($id);

        $this->authorize('view', $task);

        $this->taskService->refreshAISummary($id);

        $msg = env('QUEUE_AI_JOBS', true)
            ? 'AI summary update has been queued and will refresh shortly.'
            : 'AI summary refreshed successfully.';

        return redirect()->route('tasks.show', $id)->with('success', $msg);
    }
}
