@extends('layouts.app')
@section('title', 'Edit Task')

@push('styles')
<style>
    .form-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 32px;
        max-width: 700px;
    }
    .form-card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
    .form-card-header h2 { font-size: 1.4rem; font-weight: 700; color: #111827; }
    .form-group { margin-bottom: 20px; }
    .form-label { display: block; font-size: 0.82rem; font-weight: 600; color: #374151; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.04em; }
    .form-input, .form-textarea, .form-select { width: 100%; border: 1px solid #e5e7eb; border-radius: 10px; padding: 12px 16px; font-size: 0.9rem; font-family: 'Inter', sans-serif; color: #111827; background: #f9fafb; outline: none; transition: border-color 0.2s, box-shadow 0.2s; }
    .form-input:focus, .form-textarea:focus, .form-select:focus { border-color: #4f7bff; box-shadow: 0 0 0 3px rgba(79,123,255,0.12); background: #fff; }
    .form-textarea { resize: vertical; min-height: 120px; }
    .form-error { color: #dc2626; font-size: 0.78rem; margin-top: 4px; }
    .priority-selector { display: flex; gap: 10px; flex-wrap: wrap; }
    .priority-btn { padding: 10px 20px; border-radius: 10px; border: 2px solid #e5e7eb; background: #f9fafb; font-size: 0.85rem; font-weight: 600; color: #374151; cursor: pointer; transition: all 0.15s; }
    .priority-btn:hover { border-color: #4f7bff; }
    .priority-btn.active-high { border-color: #ef4444; background: #fee2e2; color: #dc2626; }
    .priority-btn.active-medium { border-color: #f97316; background: #fff7ed; color: #ea580c; }
    .priority-btn.active-low { border-color: #6b7280; background: #f3f4f6; color: #6b7280; }
    .form-actions { display: flex; gap: 12px; justify-content: center; margin-top: 32px; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1 class="page-title">Edit Task</h1>
    <a href="{{ route('tasks.index') }}" class="btn-secondary">← Back to Tasks</a>
</div>

<form method="POST" action="{{ route('tasks.update', $task->id) }}">
    @csrf
    @method('PUT')
    <div class="form-card">
        <div class="form-card-header">
            <h2>{{ $task->title }}</h2>
            <span style="color:#9ca3af; font-size:1.1rem; letter-spacing:3px;">· · · ·</span>
        </div>

        @if(auth()->user()->isAdmin())
        <!-- Title -->
        <div class="form-group">
            <label for="title" class="form-label">Task Title</label>
            <input type="text" id="title" name="title" class="form-input"
                placeholder="e.g. Launch New Campaign"
                value="{{ old('title', $task->title) }}">
            @error('title') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <!-- Description -->
        <div class="form-group">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" class="form-textarea"
                placeholder="Describe the task...">{{ old('description', $task->description) }}</textarea>
            @error('description') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <!-- Priority -->
        <div class="form-group">
            <label class="form-label">Priority</label>
            <div class="priority-selector">
                @foreach(['low', 'medium', 'high'] as $level)
                    <button type="button"
                        class="priority-btn {{ old('priority', $task->priority->value) === $level ? 'active-'.$level : '' }}"
                        data-priority="{{ $level }}"
                        onclick="selectPriority('{{ $level }}')">
                        {{ ucfirst($level) }}
                    </button>
                @endforeach
            </div>
            <input type="hidden" id="priority-input" name="priority"
                value="{{ old('priority', $task->priority->value) }}">
            @error('priority') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <!-- Due Date -->
        <div class="form-group">
            <label for="due_date" class="form-label">Due Date 📅</label>
            <input type="date" id="due_date" name="due_date" class="form-input"
                value="{{ old('due_date', $task->due_date->format('Y-m-d')) }}">
            @error('due_date') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <!-- Assign To -->
        <div class="form-group">
            <label for="assigned_to" class="form-label">Assign To</label>
            <select id="assigned_to" name="assigned_to" class="form-select">
                @foreach($users as $user)
                    <option value="{{ $user->id }}"
                        {{ old('assigned_to', $task->assigned_to) == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
            @error('assigned_to') <div class="form-error">{{ $message }}</div> @enderror
        </div>
        @endif

        <!-- Status (all users can update status) -->
        <div class="form-group">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="pending" {{ old('status', $task->status->value) == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="in_progress" {{ old('status', $task->status->value) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="completed" {{ old('status', $task->status->value) == 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
            @error('status') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary" style="min-width: 180px;">Save Changes</button>
            <a href="{{ route('tasks.show', $task->id) }}" class="btn-secondary">View Task</a>
            @can('delete', $task)
                <form method="POST" action="{{ route('tasks.destroy', $task->id) }}" style="display:inline;"
                    onsubmit="return confirm('Are you sure you want to delete this task?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger">Delete</button>
                </form>
            @endcan
        </div>
    </div>
</form>

<script>
function selectPriority(level) {
    document.getElementById('priority-input').value = level;
    document.querySelectorAll('.priority-btn').forEach(btn => {
        btn.className = 'priority-btn';
        if (btn.dataset.priority === level) btn.classList.add('active-' + level);
    });
}
document.addEventListener('DOMContentLoaded', () => {
    const val = document.getElementById('priority-input')?.value;
    if (val) selectPriority(val);
});
</script>
@endsection
