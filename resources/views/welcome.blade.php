<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Warranty Claim System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">

</head>

<body class="portal-page">

<div class="portal-container">

    <header class="portal-header">

        <i class="bi bi-shield-check brand-icon"></i>

        <h1>Warranty Claim System</h1>

        <p>
            Register products, manage warranties and track claims.
        </p>

        <p>Select your portal to continue</p>

    </header>

    @auth

        <div class="text-center mb-4">

            <a class="btn btn-light"
               href="{{ auth()->user()->isAdmin()
                    ? route('dashboard')
                    : route('customer.dashboard') }}">

                Continue to Dashboard

            </a>

        </div>

    @endauth

    <div class="row g-4">

        <div class="col-md-6">

            <div class="portal-card">

                <div class="portal-icon admin-icon">
                    <i class="bi bi-shield-lock"></i>
                </div>

                <h3>Admin Login</h3>

                <p>
                    Manage customer accounts, products,
                    warranty claims and approvals.
                </p>

                <a href="{{ route('admin.login') }}"
                   class="portal-btn admin-btn mt-4">

                    <i class="bi bi-box-arrow-in-right me-2"></i>

                    Login as Admin

                </a>

                <small class="text-secondary d-block mt-3">
                    Authorized personnel only
                </small>

            </div>

        </div>

        <div class="col-md-6">

            <div class="portal-card">

                <div class="portal-icon customer-icon">
                    <i class="bi bi-people"></i>
                </div>

                <h3>Customer Login</h3>

                <p>
                    Register your products, submit warranty
                    claims and track their progress.
                </p>

                <a href="{{ route('customer.login') }}"
                   class="portal-btn customer-btn mt-4">

                    <i class="bi bi-box-arrow-in-right me-2"></i>

                    Login as Customer

                </a>

                <a href="{{ route('register') }}"
                   class="d-block mt-3 text-success text-decoration-none">

                    Create a Customer Account

                </a>

            </div>

        </div>

    </div>

    <footer class="portal-footer">

        &copy; {{ date('Y') }} Warranty Claim System.
        All rights reserved.

    </footer>

</div>

</body>
</html>
