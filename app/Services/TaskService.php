<?php

namespace App\Services;

use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Jobs\ProcessTaskAISummary;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TaskService
{
    protected TaskRepositoryInterface $repo;
    protected AIService $aiService;

    public function __construct(TaskRepositoryInterface $repo, AIService $aiService)
    {
        $this->repo = $repo;
        $this->aiService = $aiService;
    }

    /**
     * Get all tasks with filters.
     */
    public function listTasks(array $filters = [])
    {
        return $this->repo->all($filters);
    }

    /**
     * Find a task by ID.
     */
    public function findTask(int $id)
    {
        return $this->repo->find($id);
    }

    /**
     * Create a new task.
     */
    public function createTask(array $data)
    {
        return DB::transaction(function () use ($data) {
            $task = $this->repo->create($data);

            // Trigger AI processing (Bonus: Queued AI job)
            if (env('QUEUE_AI_JOBS', true)) {
                ProcessTaskAISummary::dispatch($task);
            } else {
                $aiData = $this->aiService->generateSummary($task);
                $this->repo->update($task->id, $aiData);
            }

            return $task;
        });
    }

    /**
     * Update an existing task.
     */
    public function updateTask(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $task = $this->repo->update($id, $data);

            // Re-trigger AI summary if description or title changed
            if (isset($data['title']) || isset($data['description'])) {
                if (env('QUEUE_AI_JOBS', true)) {
                    ProcessTaskAISummary::dispatch($task);
                } else {
                    $aiData = $this->aiService->generateSummary($task);
                    $this->repo->update($task->id, $aiData);
                }
            }

            return $task;
        });
    }

    /**
     * Delete a task.
     */
    public function deleteTask(int $id)
    {
        return $this->repo->delete($id);
    }

    /**
     * Re-generate AI summary manually.
     */
    public function refreshAISummary(int $id)
    {
        $task = $this->repo->find($id);
        
        if (env('QUEUE_AI_JOBS', true)) {
            ProcessTaskAISummary::dispatch($task);
            return $task; // Controller will handle informing that it's queued
        } else {
            $aiData = $this->aiService->generateSummary($task);
            return $this->repo->update($task->id, $aiData);
        }
    }

    /**
     * Get task analytics metrics.
     */
    public function getMetrics(array $filters = []): array
    {
        return $this->repo->getMetrics($filters);
    }
}
