<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Warranty Claim System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <aside class="sidebar">
        <h4>WarrantyClaim</h4>
        <small>MANAGEMENT SYSTEM</small>
        <hr>

        <a href="{{ route('dashboard') }}"
   class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
    <i class="bi bi-grid"></i> Dashboard
</a>

<a href="{{ route('customers.index') }}"
   class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">
    <i class="bi bi-people"></i> Customers
</a>

       <a href="{{ route('products.index') }}"
   class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
    <i class="bi bi-box-seam"></i> Products
</a>
       <a href="{{ route('claims.index') }}"
   class="{{ request()->routeIs('claims.*') ? 'active' : '' }}">
    <i class="bi bi-file-earmark-text"></i> Warranty Claims
</a>
    </aside>

    <main class="main-content">

        <nav class="topbar">
            <strong>Administration Panel</strong>
            <div class="d-flex align-items-center gap-3">

    <span>
        <i class="bi bi-person-circle"></i>
        {{ Auth::user()->name }}
    </span>

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button class="btn btn-outline-danger btn-sm">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </form>

</div>
        </nav>

       <div class="container-fluid p-4">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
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

</div>

    </main>

</body>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

@stack('scripts')

</html>