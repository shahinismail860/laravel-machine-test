<?php

namespace App\Providers;

use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Repositories\Eloquent\TaskRepository;
use App\Repositories\Cached\CachedTaskRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(TaskRepositoryInterface::class, function ($app) {
            $eloquentRepo = new TaskRepository();

            // Enable caching if specified in .env (defaults to true)
            if (env('REPOSITORY_CACHE_ENABLED', true)) {
                return new CachedTaskRepository($eloquentRepo);
            }

            return $eloquentRepo;
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
