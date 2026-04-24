<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Companies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
                .navbar {
            background-color: #000;
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.4rem;
            color: #fff !important;
        }

        .nav-link {
            color: #ccc !important;
        }

        .nav-link:hover {
            color: #fff !important;
        }

        body{
            background:#f8f9fa;
        }
        .page-wrapper{
            max-width:1100px;
            margin:40px auto;
        }
        .card{
            border:none;
            border-radius:16px;
            box-shadow:0 8px 24px rgba(0,0,0,0.08);
        }
        .table thead th{
            background:#212529;
            color:white;
            border:none;
        }
    </style>
</head>
<body>
        <!-- 🔷 NAVBAR -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">MyApp</a>

            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                ☰
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    
                    <li class="nav-item">
                        <a class="nav-link" href="/">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/all-companies">Companies</a>
                    </li>

                    <!-- ✅ Create Company Link -->
                    <li class="nav-item">
                        <a class="nav-link" href="/login">Login</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <div class="container page-wrapper">
        <div class="card p-4">
            <h2 class="mb-4 text-center">Registered Companies</h2>

            @if(count($companies) > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Company Name</th>
                                <th>Email</th>
                                <th>Address</th>
                                <th>Created At</th>
                                <th>Employees</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($companies as $company)
                                <tr>
                                    <td>{{ $company->id }}</td>
                                    <td>{{ $company->name }}</td>
                                    <td>{{ $company->email }}</td>
                                    <td>{{ $company->address }}</td>
                                    <td>{{ $company->created_at }}</td>
                                    <td>
                                        {{ $company->employees_count ?? 0 }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-warning mb-0">
                    No companies found.
                </div>
            @endif
        </div>
    </div>

</body>
</html>