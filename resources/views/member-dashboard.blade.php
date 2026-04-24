@extends('layouts.app')

@php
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

@section('title', 'Member Dashboard')
@section('mobile_title', 'Member Dashboard')

@section('page_styles')
<style>
    .dashboard-card {
        background: #ffffff;
        border: none;
        border-radius: 22px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
        overflow: hidden;
    }

    .hero-section {
        background: linear-gradient(135deg, #0f172a, #1e293b);
        color: #fff;
        padding: 35px;
    }

    .hero-title {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .hero-subtitle {
        color: #cbd5e1;
        margin-bottom: 0;
    }

    .info-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 22px;
        height: 100%;
    }

    .info-label {
        font-size: 14px;
        color: #64748b;
        margin-bottom: 6px;
    }

    .info-value {
        font-size: 20px;
        font-weight: 700;
        color: #0f172a;
        word-break: break-word;
    }

    .section-title {
        font-size: 24px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 20px;
    }

    .content-wrap {
        padding: 35px;
    }

    .chart-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 28px 24px;
    }

    .chart-wrapper {
        width: 240px;
        height: 150px;
        margin: 0 auto;
    }

    .chart-stats {
        display: flex;
        justify-content: center;
        gap: 14px;
        flex-wrap: wrap;
        margin-top: 22px;
    }

    .chart-stat-box {
        min-width: 115px;
        border-radius: 14px;
        padding: 12px 16px;
        text-align: center;
        font-size: 14px;
        font-weight: 700;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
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

    @media (max-width: 767.98px) {
        .hero-section,
        .content-wrap {
            padding: 24px;
        }

        .hero-title {
            font-size: 26px;
        }

        .chart-wrapper {
            width: 200px;
            height: 200px;
        }
    }
</style>
@endsection

@section('content')
<div class="dashboard-card page-surface">
    <div class="hero-section">
        <h1 class="hero-title">Welcome, {{ $user->name }}</h1>
        <p class="hero-subtitle">View your assigned tasks and track its status from your dashboard.</p>
    </div>

    <div class="content-wrap">
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="info-box">
                    <div class="info-label">Company Name</div>
                    <div class="info-value">{{ $company->name }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-box">
                    <div class="info-label">User Name</div>
                    <div class="info-value">{{ $user->name }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-box">
                    <div class="info-label">User Role</div>
                    <div class="info-value text-capitalize">{{ $user->role }}</div>
                </div>
            </div>
        </div>

        <div class="chart-card">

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