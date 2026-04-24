<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User & Company</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            min-height: 100vh;
            font-family: Arial, sans-serif;
        }

        .main-card {
            background: #ffffff;
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
            overflow: hidden;
        }

        .page-title {
            font-weight: 700;
            color: #0f172a;
        }

        .page-subtitle {
            color: #64748b;
            font-size: 15px;
        }

        .section-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            height: 100%;
        }

        .section-title {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 18px;
        }

        .form-label {
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            padding: 12px 14px;
        }

        .form-control:focus {
            border-color: #0f172a;
            box-shadow: 0 0 0 0.15rem rgba(15, 23, 42, 0.15);
        }

        .btn-submit {
            background: #0f172a;
            color: #fff;
            border: none;
            padding: 12px 28px;
            border-radius: 12px;
            font-weight: 600;
        }

        .btn-submit:hover {
            background: #1e293b;
            color: #fff;
        }

        .optional-text {
            font-size: 13px;
            color: #64748b;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card main-card p-4 p-md-5">
                
                <div class="mb-4 text-center">
                    <h2 class="page-title">Create A Company</h2>
                    <p class="page-subtitle mb-0">Fill in admin information and company details below</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger rounded-4">
                        <strong>Please fix the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/register-company" method="POST">
                    @csrf

                    <div class="row g-4">
                        
                        <!-- User Section -->
                        <div class="col-md-6">
                            <div class="section-box">
                                <h4 class="section-title">Admin Details</h4>

                                <div class="mb-3">
                                    <label for="user_name" class="form-label">Name *</label>
                                    <input 
                                        type="text" 
                                        class="form-control" 
                                        id="user_name" 
                                        name="user_name" 
                                        value="{{ old('user_name') }}"
                                        placeholder="Enter user name"
                                        required
                                    >
                                </div>

                                <div class="mb-3">
                                    <label for="user_email" class="form-label">Email *</label>
                                    <input 
                                        type="email" 
                                        class="form-control" 
                                        id="user_email" 
                                        name="user_email" 
                                        value="{{ old('user_email') }}"
                                        placeholder="Enter user email"
                                        required
                                    >
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Password *</label>
                                    <input 
                                        type="password" 
                                        class="form-control" 
                                        id="password" 
                                        name="password" 
                                        placeholder="Enter password"
                                        required
                                    >
                                </div>
                            </div>
                        </div>

                        <!-- Company Section -->
                        <div class="col-md-6">
                            <div class="section-box">
                                <h4 class="section-title">Company Details</h4>

                                <div class="mb-3">
                                    <label for="company_name" class="form-label">Company Name *</label>
                                    <input 
                                        type="text" 
                                        class="form-control" 
                                        id="company_name" 
                                        name="company_name" 
                                        value="{{ old('company_name') }}"
                                        placeholder="Enter company name"
                                        required
                                    >
                                </div>

                                <div class="mb-3">
                                    <label for="company_email" class="form-label">Company Email</label>
                                    <input 
                                        type="email" 
                                        class="form-control" 
                                        id="company_email" 
                                        name="company_email" 
                                        value="{{ old('company_email') }}"
                                        placeholder="Enter company email"
                                    >
                                </div>

                                <div class="mb-3">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea 
                                        class="form-control" 
                                        id="address" 
                                        name="address" 
                                        rows="4"
                                        placeholder="Enter company address"
                                    >{{ old('address') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-submit">
                            Create Company
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

</body>
</html>