<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard') | Warranty Claim</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/customer.css') }}">

</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <i class="bi bi-shield-check"></i>
        Warranty Claim
    </div>

    <small class="text-secondary mb-3">
        CUSTOMER PORTAL
    </small>

    <a href="{{ route('customer.dashboard') }}"
       class="{{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">

        <i class="bi bi-grid me-2"></i> Dashboard

    </a>

    <a href="{{ route('customer.products.index') }}"
       class="{{ request()->routeIs('customer.products.index') ? 'active' : '' }}">

        <i class="bi bi-box-seam me-2"></i> My Products

    </a>

    <a href="{{ route('customer.products.create') }}"
       class="{{ request()->routeIs('customer.products.create') ? 'active' : '' }}">

        <i class="bi bi-plus-circle me-2"></i> Register Product

    </a>

    <span class="nav-disabled">
        <i class="bi bi-file-plus me-2"></i> Submit Claim
    </span>

    <span class="nav-disabled">
        <i class="bi bi-clipboard-check me-2"></i> My Claims
    </span>

    <a href="{{ route('customer.profile.edit') }}"
       class="{{ request()->routeIs('customer.profile.*') ? 'active' : '' }}">

        <i class="bi bi-person me-2"></i> My Profile

    </a>

    <form action="{{ route('logout') }}"
          method="POST"
          class="mt-auto pt-4">

        @csrf

        <button class="btn btn-outline-light w-100">

            <i class="bi bi-box-arrow-right me-2"></i> Logout

        </button>

    </form>

</aside>

<main class="main-content">

    <header class="topbar">

        <h4>@yield('title', 'Dashboard')</h4>

        <strong>

            <i class="bi bi-person-circle me-2"></i>
            {{ auth()->user()->name }}

        </strong>

    </header>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    @if($errors->any())

        <div class="alert alert-danger">

            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach

        </div>

    @endif

    @yield('content')

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
