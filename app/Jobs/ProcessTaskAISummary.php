<?php

namespace App\Jobs;

use App\Models\Task;
use App\Services\AIService;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessTaskAISummary implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected Task $task;

    /**
     * Create a new job instance.
     */
    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    /**
     * Execute the job.
     */
    public function handle(AIService $aiService, TaskRepositoryInterface $repo): void
    {
        Log::info("Processing AI summary for Task ID: {$this->task->id}");

        try {
            $aiData = $aiService->generateSummary($this->task);
            $repo->update($this->task->id, $aiData);
            Log::info("Successfully generated AI summary for Task ID: {$this->task->id}");
        } catch (\Exception $e) {
            Log::error("Failed to generate AI summary for Task ID: {$this->task->id}. Error: " . $e->getMessage());
            throw $e;
        }
    }
}
