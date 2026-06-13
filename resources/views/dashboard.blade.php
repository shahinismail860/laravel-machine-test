@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <h1 class="page-title">Dashboard</h1>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('tasks.create') }}" class="btn-primary">+ New Task</a>
    @endif
</div>

<!-- Stats Grid -->
<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:16px; margin-bottom:28px;">

    <div class="card" style="text-align:center; padding:24px 16px;">
        <div style="font-size:2.5rem; font-weight:800; color:#4f7bff;">{{ $metrics['total'] }}</div>
        <div style="color:#6b7280; font-size:0.85rem; font-weight:500; margin-top:4px;">Total Tasks</div>
    </div>

    <div class="card" style="text-align:center; padding:24px 16px;">
        <div style="font-size:2.5rem; font-weight:800; color:#10b981;">{{ $metrics['completed'] }}</div>
        <div style="color:#6b7280; font-size:0.85rem; font-weight:500; margin-top:4px;">Completed</div>
    </div>

    <div class="card" style="text-align:center; padding:24px 16px;">
        <div style="font-size:2.5rem; font-weight:800; color:#f59e0b;">{{ $metrics['pending'] }}</div>
        <div style="color:#6b7280; font-size:0.85rem; font-weight:500; margin-top:4px;">Pending</div>
    </div>

    <div class="card" style="text-align:center; padding:24px 16px;">
        <div style="font-size:2.5rem; font-weight:800; color:#ef4444;">{{ $metrics['high_priority'] }}</div>
        <div style="color:#6b7280; font-size:0.85rem; font-weight:500; margin-top:4px;">High Priority</div>
    </div>
</div>

<!-- Monthly Chart -->
<div class="card" style="margin-bottom:24px;">
    <h2 style="font-size:1rem; font-weight:700; color:#111827; margin-bottom:16px;">Monthly Task Completion</h2>
    <canvas id="monthlyChart" height="80"></canvas>
</div>

<div style="text-align:center;">
    <a href="{{ route('tasks.index') }}" class="btn-primary">View All Tasks →</a>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    new Chart(document.getElementById('monthlyChart'), {
        type: 'bar',
        data: {
            labels: @json(array_keys($metrics['monthly_completion'])),
            datasets: [{
                label: 'Completed Tasks',
                data: @json(array_values($metrics['monthly_completion'])),
                backgroundColor: '#4f7bff',
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f3f4f6' }, ticks: { color: '#6b7280' } },
                x: { grid: { display: false }, ticks: { color: '#6b7280' } }
            }
        }
    });
});
</script>
@endpush
@endsection
