@extends('layouts.app')
@section('title', 'Task Detail + AI Summary')

@push('styles')
<style>
    .detail-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 32px;
        max-width: 700px;
    }

    .detail-card-menu {
        text-align: right;
        color: #9ca3af;
        font-size: 1.1rem;
        letter-spacing: 3px;
        margin-bottom: 16px;
    }

    .detail-title {
        font-size: 1.6rem;
        font-weight: 800;
        color: #111827;
        margin-bottom: 14px;
        line-height: 1.2;
    }

    .detail-badges {
        display: flex;
        gap: 12px;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .detail-badge-group {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.82rem;
        font-weight: 600;
        color: #374151;
    }

    .detail-info-block {
        background: #f9fafb;
        border-radius: 12px;
        padding: 18px 20px;
        margin-bottom: 16px;
    }

    .detail-info-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
    }

    .detail-section-title {
        font-size: 1rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 8px;
    }

    .detail-description {
        font-size: 0.88rem;
        color: #374151;
        line-height: 1.7;
    }

    .detail-meta {
        font-size: 0.82rem;
        color: #6b7280;
        margin-bottom: 4px;
    }

    .detail-meta strong { color: #111827; }

    /* AI Summary Block */
    .ai-summary-block {
        background: #eff6ff;
        border-radius: 12px;
        padding: 20px;
        border-left: 4px solid #4f7bff;
        margin-bottom: 16px;
    }

    .ai-summary-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #1d4ed8;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .ai-summary-text {
        font-size: 0.88rem;
        color: #1e40af;
        line-height: 1.6;
    }

    .ai-priority-line {
        margin-top: 10px;
        font-size: 0.85rem;
        color: #374151;
    }

    .ai-not-generated {
        background: #fef9c3;
        border-radius: 12px;
        padding: 18px 20px;
        border-left: 4px solid #f59e0b;
        font-size: 0.88rem;
        color: #854d0e;
        margin-bottom: 16px;
    }

    .detail-actions {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 28px;
    }

    .btn-refresh {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        border-radius: 10px;
        padding: 10px 20px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background 0.15s;
    }
    .btn-refresh:hover { background: #dbeafe; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1 class="page-title">Task Detail + AI Summary</h1>
    <a href="{{ route('tasks.create') }}" class="btn-primary">+ New Task</a>
</div>

<!-- Filter Bar (matching mockup) -->
<div class="filter-bar" style="margin-bottom:20px;">
    <input type="text" placeholder="🔍  Search Filter Task" style="pointer-events:none; opacity:0.5;">
    <select style="pointer-events:none; opacity:0.5;"><option>Status ▾</option></select>
    <select style="pointer-events:none; opacity:0.5;"><option>All Members ▾</option></select>
    <select style="pointer-events:none; opacity:0.5;"><option>Priority ▾</option></select>
</div>
<div class="filter-label" style="margin-bottom: 20px;">Filter Tasks</div>

<div class="detail-card">
    <div class="detail-card-menu">· · · ·</div>

    <h2 class="detail-title">{{ $task->title }}</h2>

    <div class="detail-badges">
        <div class="detail-badge-group">
            <span style="font-weight:500; color:#9ca3af;">Status</span>
            <span class="badge badge-{{ str_replace('_','-', $task->status->value) }}">
                {{ ucwords(str_replace('_', ' ', $task->status->value)) }}
            </span>
        </div>
        <div class="detail-badge-group">
            <span style="font-weight:500; color:#9ca3af;">Priority</span>
            <span class="badge badge-{{ $task->priority->value }}">
                {{ ucfirst($task->priority->value) }}
            </span>
        </div>
    </div>

    <!-- Task Info -->
    <div class="detail-info-block">
        <div class="detail-section-title">Description</div>
        <div class="detail-meta">
            <strong>Assigned to:</strong> {{ $task->user?->name ?? 'N/A' }}
        </div>
        <div class="detail-meta" style="margin-bottom: 12px;">
            Due Date: {{ $task->due_date->format('Y-m-d') }} 📅
        </div>
        <div class="detail-description">{{ $task->description }}</div>
    </div>

    <!-- AI Generated Summary -->
    @if($task->ai_summary)
        <div class="ai-summary-block">
            <div class="ai-summary-title">
                🤖 AI-Generated Summary
            </div>
            <div class="ai-summary-text">{{ $task->ai_summary }}</div>
            <div class="ai-priority-line">
                <strong>AI Summary:</strong> {{ $task->ai_summary }}
                <br>
                <strong>AI Priority:</strong>
                <span class="badge badge-{{ $task->ai_priority?->value ?? 'low' }}" style="margin-left:4px;">
                    {{ ucfirst($task->ai_priority?->value ?? 'N/A') }}
                </span>
            </div>
        </div>
    @else
        <div class="ai-not-generated">
            ⏳ AI summary is being processed. It will appear here once complete.
        </div>
    @endif

    <!-- Actions -->
    <div class="detail-actions">
        @can('update', $task)
            <a href="{{ route('tasks.edit', $task->id) }}" class="btn-primary">Edit Task</a>
        @endcan

        <form method="POST" action="{{ route('tasks.refresh-summary', $task->id) }}">
            @csrf
            <button type="submit" class="btn-refresh">
                🔄 Refresh AI Summary
            </button>
        </form>

        <a href="{{ route('tasks.index') }}" class="btn-secondary">← Back</a>
    </div>
</div>
@endsection
