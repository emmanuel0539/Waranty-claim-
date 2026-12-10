<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Customer Dashboard | Warranty Claim</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>

        body {
            background: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            position: fixed;
            background: #0f172a;
            color: white;
            padding: 25px;
        }

        .sidebar a, .sidebar span {
            display: block;
            color: #cbd5e1;
            padding: 13px;
            margin-bottom: 8px;
            border-radius: 8px;
            text-decoration: none;
        }

        .sidebar a.active {
            background: #0f766e;
            color: white;
        }

        .sidebar span {
            opacity: .5;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .welcome-card {
            background: linear-gradient(135deg, #0f766e, #115e59);
            color: white;
            padding: 35px;
            border-radius: 18px;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,.04);
        }

        @media(max-width: 768px) {

            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 18px;
            }
        }

    </style>

</head>

<body>

<aside class="sidebar">

    <h4 class="mb-5">
        <i class="bi bi-shield-check text-info"></i>
        Warranty Claim
    </h4>

    <small class="text-secondary">CUSTOMER PORTAL</small>

    <a href="{{ route('customer.dashboard') }}"
       class="active mt-3">

        <i class="bi bi-grid me-2"></i> Dashboard

    </a>

    <span><i class="bi bi-box me-2"></i> My Products</span>

    <span><i class="bi bi-file-plus me-2"></i> Submit Claim</span>

    <span><i class="bi bi-clipboard-check me-2"></i> My Claims</span>

    <span><i class="bi bi-person me-2"></i> My Profile</span>

    <form action="{{ route('logout') }}"
          method="POST"
          class="mt-5">

        @csrf

        <button class="btn btn-outline-light w-100">

            <i class="bi bi-box-arrow-right me-2"></i>

            Logout

        </button>

    </form>

</aside>

<main class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h4>Customer Dashboard</h4>

        <span>
            <i class="bi bi-person-circle me-2"></i>
            {{ $customer->name }}
        </span>

    </div>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    <div class="welcome-card mb-4">

        <h2>Welcome, {{ $customer->name }}!</h2>

        <p class="mb-0">

            Manage your products and track your warranty claims.

        </p>

    </div>

    <div class="row g-3">

        <div class="col-md-6 col-xl-3">

            <div class="stat-card">

                <i class="bi bi-box-seam fs-2 text-primary"></i>

                <p class="text-secondary mt-3">My Products</p>

                <h2>{{ $totalProducts }}</h2>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="stat-card">

                <i class="bi bi-files fs-2 text-info"></i>

                <p class="text-secondary mt-3">Total Claims</p>

                <h2>{{ $totalClaims }}</h2>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="stat-card">

                <i class="bi bi-clock fs-2 text-warning"></i>

                <p class="text-secondary mt-3">Pending Claims</p>

                <h2>{{ $pendingClaims }}</h2>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="stat-card">

                <i class="bi bi-check-circle fs-2 text-success"></i>

                <p class="text-secondary mt-3">Resolved Claims</p>

                <h2>{{ $resolvedClaims }}</h2>

            </div>

        </div>

    </div>

</main>

</body>
</html>
