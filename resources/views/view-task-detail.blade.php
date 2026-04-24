@extends('layouts.app')

@section('title', 'Task Detail')
@section('mobile_title', 'Task Detail')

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

    .content-wrap {
        padding: 32px;
    }

    .detail-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 22px;
        height: 100%;
    }

    .detail-label {
        font-size: 14px;
        color: #64748b;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .detail-value {
        font-size: 18px;
        color: #0f172a;
        font-weight: 700;
        word-break: break-word;
    }

    .detail-description {
        font-size: 16px;
        color: #334155;
        line-height: 1.7;
        white-space: pre-line;
    }

    .status-badge {
        display: inline-block;
        padding: 8px 14px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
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

    .form-label {
        font-size: 14px;
        color: #64748b;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .form-select {
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        padding: 12px 14px;
    }

    .form-select:focus {
        border-color: #0f172a;
        box-shadow: 0 0 0 0.15rem rgba(15, 23, 42, 0.15);
    }

    .btn-update {
        background: #0f172a;
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 12px 22px;
        font-weight: 600;
    }

    .btn-update:hover {
        background: #1e293b;
        color: #fff;
    }
</style>
@endsection

@section('content')
<div class="main-card page-surface">
    <div class="header">
        <h2 class="mb-1">Task Detail</h2>
        <p class="mb-0 text-white-50">{{ $company->name }}</p>
    </div>

    <div class="content-wrap">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="detail-box">
                    <div class="detail-label">Title</div>
                    <div class="detail-value">{{ $task->title }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-box">
                    <div class="detail-label">Due Date</div>
                    <div class="detail-value">{{ $task->due_date }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-box">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        @if($task->status == 'completed')
                            <span class="status-badge status-completed">Completed</span>
                        @elseif($task->status == 'in_progress')
                            <span class="status-badge status-inprogress">In Progress</span>
                        @else
                            <span class="status-badge status-pending">Pending</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-box">
                    <div class="detail-label">Assigned To</div>
                    <div class="detail-value">{{ $user->name }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-box">
                    <div class="detail-label">Created At</div>
                    <div class="detail-value">{{ $task->created_at }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-box">
                    <div class="detail-label">Updated At</div>
                    <div class="detail-value">{{ $task->updated_at }}</div>
                </div>
            </div>

            <div class="col-12">
                <div class="detail-box">
                    <div class="detail-label">Description</div>
                    <div class="detail-description">{{ $task->description }}</div>
                </div>
            </div>

            <div class="col-12">
                <div class="detail-box">
                    <div class="detail-label">Update Status</div>

                    <form action="/update-task-status" method="POST">
                        @csrf
                        <input type="hidden" name="task_id" value="{{ $task->id }}">

                        <div class="row g-3 align-items-end">
                            <div class="col-md-8">
                                <label for="status" class="form-label">Select New Status</label>
                                <select name="status" id="status" class="form-select" required>
                                    <option value="">Choose status</option>
                                    <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <button type="submit" class="btn btn-update w-100">Update Status</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
