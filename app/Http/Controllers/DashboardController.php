<?php

namespace App\Http\Controllers;

use App\Services\TaskService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected TaskService $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    public function index(Request $request)
    {
        $filters = [];

        // Non-admins see only their own task metrics
        if (!$request->user()->isAdmin()) {
            $filters['assigned_to'] = $request->user()->id;
        }

        $metrics = $this->taskService->getMetrics($filters);

        return view('dashboard', compact('metrics'));
    }
}
