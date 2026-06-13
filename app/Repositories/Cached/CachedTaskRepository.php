<?php

namespace App\Repositories\Cached;

use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Support\Facades\Cache;

class CachedTaskRepository implements TaskRepositoryInterface
{
    protected TaskRepositoryInterface $next;

    public function __construct(TaskRepositoryInterface $next)
    {
        $this->next = $next;
    }

    public function all(array $filters = [])
    {
        $page = request()->get('page', 1);
        // Create a unique key based on filters and current page
        $key = 'tasks.all.' . md5(serialize($filters) . '_page_' . $page);

        return Cache::remember($key, now()->addMinutes(10), function () use ($filters) {
            return $this->next->all($filters);
        });
    }

    public function find(int $id)
    {
        $key = "tasks.find.{$id}";

        return Cache::remember($key, now()->addMinutes(10), function () use ($id) {
            return $this->next->find($id);
        });
    }

    public function create(array $data)
    {
        $task = $this->next->create($data);
        $this->clearCache();
        return $task;
    }

    public function update(int $id, array $data)
    {
        $task = $this->next->update($id, $data);
        $this->clearCache($id);
        return $task;
    }

    public function delete(int $id)
    {
        $result = $this->next->delete($id);
        $this->clearCache($id);
        return $result;
    }

    public function getMetrics(array $filters = []): array
    {
        $key = 'tasks.metrics.' . md5(serialize($filters));

        return Cache::remember($key, now()->addMinutes(10), function () use ($filters) {
            return $this->next->getMetrics($filters);
        });
    }

    /**
     * Clear all cached task data.
     */
    protected function clearCache(?int $id = null): void
    {
        if ($id) {
            Cache::forget("tasks.find.{$id}");
        }

        // We flush the cache since tags are not supported by the default 'file' and 'database' cache drivers.
        Cache::flush();
    }
}
