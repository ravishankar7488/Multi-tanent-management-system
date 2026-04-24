@extends('layouts.app')

@section('title', 'Company Users')
@section('mobile_title', 'Employees')

@section('page_styles')
<style>
    .main-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        overflow: hidden;
    }

    .header {
        background: linear-gradient(135deg, #0f172a, #1e293b);
        color: #fff;
        padding: 25px;
    }

    .table thead {
        background-color: #0f172a;
        color: #fff;
    }
</style>
@endsection

@section('content')
<div class="main-card page-surface">
    <div class="header">
        <h3 class="mb-1">All Employees</h3>
        <p class="mb-0 text-white-50">{{ $company->name }}</p>
    </div>

    <div class="p-4">
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td class="text-capitalize">{{ $user->role }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">No users found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
