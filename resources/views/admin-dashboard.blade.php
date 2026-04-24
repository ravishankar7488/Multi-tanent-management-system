@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('mobile_title', 'Admin Dashboard')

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
    }

    .action-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 24px;
        height: 100%;
        transition: 0.3s ease;
    }

    .action-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 30px rgba(15, 23, 42, 0.10);
    }

    .action-title {
        font-size: 20px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 10px;
    }

    .action-text {
        color: #64748b;
        font-size: 15px;
        margin-bottom: 18px;
    }

    .btn-action {
        background: #0f172a;
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 10px 18px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
    }

    .btn-action:hover {
        background: #1e293b;
        color: #fff;
    }

    .content-wrap {
        padding: 35px;
    }

    @media (max-width: 767.98px) {
        .hero-section,
        .content-wrap {
            padding: 24px;
        }

        .hero-title {
            font-size: 26px;
        }
    }
</style>
@endsection

@section('content')
<div class="dashboard-card page-surface">
    <div class="hero-section">
        <h1 class="hero-title">Welcome, {{ $user->name }}</h1>
        <p class="hero-subtitle">Manage your company, users, and tasks from one place.</p>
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

        <div class="mb-4">
            <h2 class="section-title">Quick Actions</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="action-card">
                    <h3 class="action-title">Create Task</h3>
                    <p class="action-text">Create and assign a new task for employee in your company.</p>
                    <a href="/create-task" class="btn-action">Create Task</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="action-card">
                    <h3 class="action-title">All Tasks</h3>
                    <p class="action-text">View all tasks created under your company and track progress.</p>
                    <a href="/tasks" class="btn-action">View All Tasks</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="action-card">
                    <h3 class="action-title">Company Users</h3>
                    <p class="action-text">See all employee who belong to this company and manage them.</p>
                    <a href="/company-users" class="btn-action">View All Employee</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
