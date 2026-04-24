@extends('layouts.app')

@section('title', 'Create Task')
@section('mobile_title', 'Create Task')

@section('page_styles')
<style>
    .main-card {
        background: #ffffff;
        border: none;
        border-radius: 22px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
        overflow: hidden;
    }

    .hero-section {
        background: linear-gradient(135deg, #0f172a, #1e293b);
        color: #fff;
        padding: 32px;
    }

    .hero-title {
        font-size: 30px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .hero-subtitle {
        color: #cbd5e1;
        margin-bottom: 0;
        font-size: 15px;
    }

    .content-wrap {
        padding: 35px;
    }

    .company-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 20px;
        margin-bottom: 28px;
    }

    .company-label {
        font-size: 14px;
        color: #64748b;
        margin-bottom: 6px;
    }

    .company-value {
        font-size: 22px;
        font-weight: 700;
        color: #0f172a;
    }

    .form-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 28px;
    }

    .form-label {
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        padding: 12px 14px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #0f172a;
        box-shadow: 0 0 0 0.15rem rgba(15, 23, 42, 0.15);
    }

    textarea.form-control {
        resize: none;
    }

    .btn-submit {
        background: #0f172a;
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 12px 24px;
        font-weight: 600;
    }

    .btn-submit:hover {
        background: #1e293b;
        color: #fff;
    }

    .alert ul {
        margin-bottom: 0;
    }
</style>
@endsection

@section('content')
<div class="main-card page-surface">
    <div class="hero-section">
        <h1 class="hero-title">Create New Task</h1>
        <p class="hero-subtitle">Create and assign a task to a member of your company.</p>
    </div>

    <div class="content-wrap">
        <div class="company-box">
            <div class="company-label">Company Name</div>
            <div class="company-value">{{ $company->name }}</div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger rounded-4 mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success rounded-4 mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="form-box">
            <form action="/create-task" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="title" class="form-label">Task Title</label>
                    <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}" placeholder="Enter task title" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Task Description</label>
                    <textarea id="description" name="description" class="form-control" rows="5" placeholder="Enter task description" required>{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="due_date" class="form-label">Due Date</label>
                    <input type="date" id="due_date" name="due_date" class="form-control" value="{{ old('due_date') }}" required>
                </div>

                <div class="mb-4">
                    <label for="assigned_to" class="form-label">Assign To</label>
                    <select id="assigned_to" name="assigned_to" class="form-select" required>
                        <option value="">Select a user</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-submit">Create Task</button>
            </form>
        </div>
    </div>
</div>
@endsection
