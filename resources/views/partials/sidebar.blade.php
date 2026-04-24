@php
    $role = request()->cookie('role');
    $navItems = $role === 'admin'
        ? [
            ['label' => 'Dashboard', 'href' => '/post-login', 'active' => request()->is('post-login')],
            ['label' => 'Create Task', 'href' => '/create-task', 'active' => request()->is('create-task')],
            ['label' => 'All Tasks', 'href' => '/tasks', 'active' => request()->is('tasks') || request()->is('view-task-detail/*')],
            ['label' => 'Create Employee', 'href' => '/create-employee', 'active' => request()->is('create-employee')],
            ['label' => 'Employees', 'href' => '/company-users', 'active' => request()->is('company-users')],
        ]
        : [
            ['label' => 'Dashboard', 'href' => '/post-login', 'active' => request()->is('post-login')],
            ['label' => 'Assigned Tasks', 'href' => '/assigned-tasks', 'active' => request()->is('assigned-tasks') || request()->is('view-task-detail/*')],
            ['label' => 'Team Members', 'href' => '/company-users', 'active' => request()->is('company-users')],
        ];
@endphp

<style>
    .app-sidebar {
        height: 100%;
        padding: 28px 22px;
        color: #fff;
        display: flex;
        flex-direction: column;
    }

    .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 28px;
    }

    .sidebar-brand-mark {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #38bdf8, #0f172a);
        font-weight: 700;
    }

    .sidebar-brand-title {
        font-size: 20px;
        font-weight: 700;
        line-height: 1.1;
        margin: 0;
    }

    .sidebar-brand-subtitle {
        margin: 4px 0 0;
        color: #94a3b8;
        font-size: 13px;
    }

    .sidebar-role {
        display: inline-flex;
        align-items: center;
        align-self: flex-start;
        padding: 8px 12px;
        border-radius: 999px;
        background: rgba(148, 163, 184, 0.12);
        color: #e2e8f0;
        text-transform: capitalize;
        font-size: 13px;
        margin-bottom: 24px;
    }

    .sidebar-nav {
        display: grid;
        gap: 8px;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 14px;
        color: #cbd5e1;
        text-decoration: none;
        transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }

    .sidebar-link:hover,
    .sidebar-link.is-active {
        color: #fff;
        background: rgba(255, 255, 255, 0.10);
        transform: translateX(2px);
    }

    .sidebar-footer {
        margin-top: auto;
        padding-top: 22px;
    }

    .sidebar-logout {
        display: block;
        width: 100%;
        padding: 12px 14px;
        border-radius: 14px;
        background: rgba(239, 68, 68, 0.14);
        color: #fecaca;
        text-decoration: none;
        font-weight: 600;
    }

    .sidebar-logout:hover {
        background: rgba(239, 68, 68, 0.24);
        color: #fff;
    }

    .sidebar-note {
        color: #94a3b8;
        font-size: 13px;
        margin: 12px 0 0;
    }
</style>

<aside class="sidebar-shell d-none d-lg-block">
    <div class="app-sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-mark">MT</div>
            <div>
                <p class="sidebar-brand-title">Multi Tenant</p>
                <p class="sidebar-brand-subtitle">Management System</p>
            </div>
        </div>

        <div class="sidebar-role">
            {{ $role === 'admin' ? 'Admin Workspace' : 'Member Workspace' }}
        </div>

        <nav class="sidebar-nav">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}" class="sidebar-link {{ $item['active'] ? 'is-active' : '' }}">
                    <span>{{ $item['label'] }}</span>
                    <span>&rsaquo;</span>
                </a>
            @endforeach
        </nav>

        <div class="sidebar-footer">
            <a href="/logout" class="sidebar-logout">Logout</a>
        </div>
    </div>
</aside>

<div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
    <div class="offcanvas-header border-bottom border-secondary">
        <h5 class="offcanvas-title" id="mobileSidebarLabel">Navigation</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <div class="app-sidebar">
            <div class="sidebar-brand">
                <div class="sidebar-brand-mark">MT</div>
                <div>
                    <p class="sidebar-brand-title">Multi Tenant</p>
                    <p class="sidebar-brand-subtitle">Management System</p>
                </div>
            </div>

            <div class="sidebar-role">
                {{ $role === 'admin' ? 'Admin Workspace' : 'Member Workspace' }}
            </div>

            <nav class="sidebar-nav">
                @foreach ($navItems as $item)
                    <a href="{{ $item['href'] }}" class="sidebar-link {{ $item['active'] ? 'is-active' : '' }}">
                        <span>{{ $item['label'] }}</span>
                        <span>&rsaquo;</span>
                    </a>
                @endforeach
            </nav>

            <div class="sidebar-footer">
                <a href="/logout" class="sidebar-logout">Logout</a>
            </div>
        </div>
    </div>
</div>
