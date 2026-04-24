<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Company Dashboard</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #1f1f1f, #2c2c2c);
            color: #fff;
        }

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

        .hero {
            height: 80vh;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            text-align: center;
        }

        .btn-custom {
            background-color: #fff;
            color: #000;
            font-weight: bold;
            padding: 12px 25px;
            border-radius: 30px;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background-color: #ddd;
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
                        <a class="nav-link" href="#">Home</a>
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

    <!-- 🔷 HERO SECTION -->
    <div class="hero">
        <h1 class="mb-4">Welcome to Multi Tanent Management System</h1>
        <p class="mb-4">Manage your companies and tasks efficiently</p>

        <!-- ✅ Button (GET Request) -->
        <a href="/create-company" class="btn btn-custom">
            + Create Company
        </a>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>