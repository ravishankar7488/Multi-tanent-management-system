@extends('layouts.app')

@section('title', 'Create User')
@section('mobile_title', 'Create User')

@section('page_styles')
<style>
    .card-box {
        background: #ffffff;
        border-radius: 20px;
        padding: 35px;
        width: 100%;
        max-width: 520px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        margin: 0 auto;
    }

    .title {
        font-weight: 700;
        color: #0f172a;
    }

    .subtitle {
        color: #64748b;
        font-size: 14px;
    }

    .form-label {
        font-weight: 600;
        color: #334155;
    }

    .form-control {
        border-radius: 12px;
        padding: 12px;
        border: 1px solid #cbd5e1;
    }

    .form-control:focus {
        border-color: #0f172a;
        box-shadow: 0 0 0 0.15rem rgba(15,23,42,0.15);
    }

    .btn-submit {
        background: #0f172a;
        color: #fff;
        border-radius: 12px;
        padding: 12px;
        font-weight: 600;
    }

    .btn-submit:hover {
        background: #1e293b;
        color: #fff;
    }
</style>
@endsection

@section('content')
<div class="card-box page-surface">
    <div class="text-center mb-4">
        <h3 class="title">Create User</h3>
        <p class="subtitle">Add a new member to your company</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/create-employee">
        @csrf

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Enter user name">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="Enter email">
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required placeholder="Enter password">
        </div>

        <button type="submit" class="btn btn-submit w-100">Create User</button>
    </form>
</div>
@endsection
