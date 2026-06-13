@extends('layouts.app')
@section('title', 'Task List')

@push('styles')
<style>
    .task-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-top: 20px;
    }

    .task-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        border: 1px solid #f3f4f6;
        transition: box-shadow 0.2s, transform 0.15s;
        position: relative;
    }
    .task-card:hover {
        box-shadow: 0 8px 30px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }

    .task-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .task-card-status {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.78rem;
        font-weight: 600;
    }

    .task-card-menu {
        color: #9ca3af;
        font-size: 1.1rem;
        cursor: pointer;
        letter-spacing: 3px;
    }

    .task-card-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #111827;
        line-height: 1.3;
    }

    .task-card-meta {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .task-card-body {
        font-size: 0.82rem;
        color: #6b7280;
        line-height: 1.5;
    }

    .task-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: auto;
        padding-top: 12px;
        border-top: 1px solid #f3f4f6;
    }

    .task-card-info {
        font-size: 0.78rem;
        color: #6b7280;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .task-card-actions {
        display: flex;
        gap: 8px;
    }

    .btn-edit {
        background: #f3f4f6;
        color: #374151;
        border: none;
        border-radius: 8px;
        padding: 7px 16px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.15s;
    }
    .btn-edit:hover { background: #e5e7eb; }

    .btn-view {
        background: #4f7bff;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 7px 16px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.15s;
    }
    .btn-view:hover { background: #3b63e8; }

    .empty-state {
        grid-column: span 2;
        text-align: center;
        padding: 60px 20px;
        color: #9ca3af;
    }
    .empty-state h3 { font-size: 1.2rem; font-weight: 600; margin-bottom: 8px; color: #d1d5db; }
    .empty-state p { font-size: 0.875rem; }

    @media (max-width: 640px) {
        .task-grid { grid-template-columns: 1fr; }
        .empty-state { grid-column: span 1; }
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1 class="page-title">Task List</h1>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('tasks.create') }}" class="btn-primary">+ New Task</a>
    @endif
</div>

<!-- Filter Bar -->
<form method="GET" action="{{ route('tasks.index') }}">
    <div class="filter-bar">
        <input type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="🔍  Search Filter Task"
            id="task-search-input">

        <select name="status" id="task-status-filter">
            <option value="">Status ▾</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
        </select>

        @if(auth()->user()->isAdmin())
        <select name="assigned_to" id="task-member-filter">
            <option value="">All Members ▾</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}" {{ request('assigned_to') == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
        @endif

        <select name="priority" id="task-priority-filter">
            <option value="">Priority ▾</option>
            <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
            <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
            <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
        </select>

        <button type="submit" class="btn-primary" style="padding:10px 20px;">Filter</button>
        @if(request()->hasAny(['search','status','priority','assigned_to']))
            <a href="{{ route('tasks.index') }}" class="btn-secondary">Clear</a>
        @endif
    </div>
    <div class="filter-label">Filter {{ auth()->user()->isAdmin() ? 'All' : 'Your' }} Tasks</div>
</form>

<!-- Task Grid -->
<div class="task-grid">
    @forelse($tasks as $task)
        <div class="task-card">
            <div class="task-card-header">
                <div class="task-card-status">
                    @php
                        $statusVal = $task->status->value;
                        $statusLabel = ucwords(str_replace('_', ' ', $statusVal));
                        $dotClass = str_replace('_', '-', $statusVal);
                    @endphp
                    <span class="status-dot {{ $dotClass }}">{{ $statusLabel }}</span>
                </div>
                <div class="task-card-menu">· · · ·</div>
            </div>

            <div class="task-card-title">{{ $task->title }}</div>

            <div class="task-card-meta">
                <span class="badge badge-{{ str_replace('_','-', $task->status->value) }}">
                    {{ ucwords(str_replace('_',' ', $task->status->value)) }}
                </span>
                <span class="badge badge-{{ $task->priority->value }}">
                    Priority {{ ucfirst($task->priority->value) }}
                </span>
            </div>

            @if($task->description)
                <div class="task-card-body">
                    {{ Str::limit($task->description, 100) }}
                    @if($task->ai_priority)
                        <br><strong>AI Priority:</strong> {{ ucfirst($task->ai_priority->value) }}
                    @endif
                </div>
            @endif

            <div class="task-card-footer">
                <div class="task-card-info">
                    @if($task->user)
                        <span>{{ $task->user->name }}</span>
                    @endif
                    <span>Due: {{ $task->due_date->format('Y-m-d') }}</span>
                    @if($task->ai_summary)
                        <span class="badge badge-low" style="margin-top:4px; width:fit-content;">AI Processed</span>
                    @endif
                </div>
                <div class="task-card-actions">
                    @can('update', $task)
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn-edit">Edit</a>
                    @endcan
                    @can('view', $task)
                        <a href="{{ route('tasks.show', $task->id) }}" class="btn-view">View</a>
                    @endcan
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <h3>No tasks found</h3>
            <p>Try adjusting your filters or create a new task.</p>
            @if(auth()->user()->isAdmin())
                <br><a href="{{ route('tasks.create') }}" class="btn-primary">Create First Task</a>
            @endif
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($tasks->hasPages())
    <div style="margin-top:24px; display:flex; justify-content:center;">
        {{ $tasks->appends(request()->query())->links() }}
    </div>
@endif

@endsection
