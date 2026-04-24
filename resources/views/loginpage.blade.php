<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 35px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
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

        .btn-login {
            background: #0f172a;
            color: #fff;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #1e293b;
            color: #fff;
        }
    </style>
</head>
<body>

<div class="login-card">

    <div class="text-center mb-4">
        <h3 class="title">Login</h3>
        <p class="subtitle">Enter your credentials to continue</p>
    </div>

    <!-- 🔴 Validation Errors -->
    @if ($errors->any())
        <div class="alert alert-danger rounded-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 🔴 Success / Error Message -->
    @if (session('error'))
        <div class="alert alert-danger text-center">
            {{ session('error') }}
        </div>
    @endif

    <!-- ✅ Login Form -->
    <form method="POST" action="/login">
        @csrf

        <!-- Email -->
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input 
                type="email" 
                name="email" 
                class="form-control"
                value="{{ old('email') }}"
                required
                placeholder="Enter your email"
            >
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label class="form-label">Password</label>
            <input 
                type="password" 
                name="password" 
                class="form-control"
                required
                placeholder="Enter your password"
            >
        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-login w-100">
            Login
        </button>

    </form>

</div>

</body>
</html>