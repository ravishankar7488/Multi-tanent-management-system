@extends('layouts.app')

@php
    $role = request()->cookie('role');
    $pageTitle = $role === 'admin' ? 'All Tasks' : 'Assigned Tasks';

    $pendingCount = 0;
    $completedCount = 0;
    $inProgressCount = 0;

    foreach ($tasks as $task) {
        $status = $task->status ?? $task['status'] ?? 'pending';

        if ($status === 'completed') {
            $completedCount++;
        } elseif ($status === 'in_progress') {
            $inProgressCount++;
        } else {
            $pendingCount++;
        }
    }
@endphp

@section('title', $pageTitle)
@section('mobile_title', $pageTitle)

@section('page_styles')
<style>
    .main-card {
        background: #ffffff;
        border-radius: 22px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        overflow: hidden;
    }

    .header {
        background: linear-gradient(135deg, #0f172a, #1e293b);
        color: #fff;
        padding: 30px;
    }

    .table thead {
        background-color: #0f172a;
        color: #fff;
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
    }

    .status-pending {
        background: #facc15;
        color: #000;
    }

    .status-completed {
        background: #22c55e;
        color: #fff;
    }

    .status-inprogress {
        background: #3b82f6;
        color: #fff;
    }

    .task-row {
        cursor: pointer;
        transition: 0.2s ease;
    }

    .task-row:hover {
        background-color: #f8fafc;
    }

    .chart-section {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e5e7eb;
    }

    .chart-title {
        font-size: 20px;
        font-weight: 700;
        color: #0f172a;
        text-align: center;
        margin-bottom: 18px;
    }

    .chart-wrapper {
        width: 220px;
        height: 220px;
        margin: 0 auto;
    }

    .chart-stats {
        display: flex;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 18px;
    }

    .chart-stat-box {
        min-width: 105px;
        border-radius: 12px;
        padding: 10px 14px;
        text-align: center;
        font-size: 14px;
        font-weight: 600;
        box-shadow: 0 8px 18px rgba(0,0,0,0.08);
    }

    .chart-stat-box.pending {
        background: #facc15;
        color: #000;
    }

    .chart-stat-box.completed {
        background: #22c55e;
        color: #fff;
    }

    .chart-stat-box.inprogress {
        background: #3b82f6;
        color: #fff;
    }
</style>
@endsection

@section('content')
<div class="main-card page-surface">
    <div class="header">
        <h1 class="mb-1">{{ $pageTitle }}</h1>
        <p class="mb-0 text-white-50">{{ $company->name }}</p>
    </div>

    <div class="p-4">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tasks as $index => $task)
                        <tr class="task-row" onclick="window.location='/view-task-detail/{{ $task->id ?? $task['id'] }}'">
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $task->title ?? $task['title'] }}</td>
                            <td>{{ $task->description ?? $task['description'] }}</td>
                            <td>{{ $task->due_date ?? $task['due_date'] }}</td>
                            <td>
                                @php
                                    $status = $task->status ?? $task['status'];
                                @endphp

                                @if($status == 'completed')
                                    <span class="status-badge status-completed">Completed</span>
                                @elseif($status == 'in_progress')
                                    <span class="status-badge status-inprogress">In Progress</span>
                                @else
                                    <span class="status-badge status-pending">Pending</span>
                                @endif
                            </td>
                            <td>{{ $task->created_at ?? $task['created_at'] }}</td>
                            <td>{{ $task->updated_at ?? $task['updated_at'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">No tasks found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="chart-section">
            <h2 class="chart-title">Task Status Overview</h2>

            <div class="chart-wrapper">
                <canvas id="taskStatusChart"></canvas>
            </div>

            <div class="chart-stats">
                <div class="chart-stat-box pending">
                    Pending <br> {{ $pendingCount }}
                </div>
                <div class="chart-stat-box completed">
                    Completed <br> {{ $completedCount }}
                </div>
                <div class="chart-stat-box inprogress">
                    In Progress <br> {{ $inProgressCount }}
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('taskStatusChart').getContext('2d');

    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Pending', 'Completed', 'In Progress'],
            datasets: [{
                data: [{{ $pendingCount }}, {{ $completedCount }}, {{ $inProgressCount }}],
                backgroundColor: ['#facc15', '#22c55e', '#3b82f6'],
                borderColor: ['#ffffff', '#ffffff', '#ffffff'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
@endsection