<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --app-bg: linear-gradient(135deg, #0f172a, #1e293b);
            --shell-bg: rgba(15, 23, 42, 0.92);
            --shell-border: rgba(148, 163, 184, 0.14);
            --content-max: 1320px;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--app-bg);
            font-family: Arial, sans-serif;
            color: #0f172a;
        }

        .dashboard-layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar-shell {
            width: 290px;
            flex: 0 0 290px;
            background: var(--shell-bg);
            border-right: 1px solid var(--shell-border);
            backdrop-filter: blur(14px);
        }

        .content-shell {
            flex: 1;
            min-width: 0;
            padding: 28px;
        }

        .content-inner {
            max-width: var(--content-max);
            margin: 0 auto;
        }

        .mobile-topbar {
            display: none;
            margin-bottom: 18px;
        }

        .mobile-topbar .btn {
            border-radius: 12px;
            padding: 10px 16px;
            font-weight: 600;
        }

        .page-surface {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.25);
            overflow: hidden;
        }

        @media (max-width: 991.98px) {
            .dashboard-layout {
                display: block;
            }

            .sidebar-shell {
                display: none !important;
            }

            .content-shell {
                padding: 18px;
            }

            .mobile-topbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                color: #fff;
            }

            .mobile-topbar-title {
                font-size: 18px;
                font-weight: 700;
                margin: 0;
            }
        }
    </style>

    @yield('page_styles')
</head>
<body>
    <div class="dashboard-layout">
        @include('partials.sidebar')

        <main class="content-shell">
            <div class="content-inner">
                <div class="mobile-topbar">
                    <p class="mobile-topbar-title mb-0">@yield('mobile_title', 'Dashboard')</p>
                    <button class="btn btn-light" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                        Menu
                    </button>
                </div>

                @yield('content')
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('page_scripts')
</body>
</html>