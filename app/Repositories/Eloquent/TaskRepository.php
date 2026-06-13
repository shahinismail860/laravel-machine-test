<?php

namespace App\Repositories\Eloquent;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;

class TaskRepository implements TaskRepositoryInterface
{
    public function all(array $filters = [])
    {
        return Task::query()
            ->with('user')
            ->filter($filters)
            ->orderBy('due_date', 'asc')
            ->paginate(10);
    }

    public function find(int $id)
    {
        return Task::query()
            ->with('user')
            ->findOrFail($id);
    }

    public function create(array $data)
    {
        return Task::create($data);
    }

    public function update(int $id, array $data)
    {
        $task = $this->find($id);
        $task->update($data);
        return $task;
    }

    public function delete(int $id)
    {
        $task = $this->find($id);
        return $task->delete();
    }

    public function getMetrics(array $filters = []): array
    {
        $baseQuery = Task::query()->filter($filters);

        $total = (clone $baseQuery)->count();
        $completed = (clone $baseQuery)->where('status', 'completed')->count();
        $pending = (clone $baseQuery)->where('status', 'pending')->count();
        $highPriority = (clone $baseQuery)->where('priority', 'high')->count();

        // Get monthly completion counts for the last 5 months
        $monthlyCompletion = [];
        for ($i = 4; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthName = $month->format('M');

            $count = (clone $baseQuery)
                ->where('status', 'completed')
                ->whereMonth('updated_at', $month->month)
                ->whereYear('updated_at', $month->year)
                ->count();

            $monthlyCompletion[$monthName] = $count;
        }

        return [
            'total' => $total,
            'completed' => $completed,
            'pending' => $pending,
            'high_priority' => $highPriority,
            'monthly_completion' => $monthlyCompletion,
        ];
    }
}
