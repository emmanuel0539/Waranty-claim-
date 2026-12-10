@extends('layouts.customer')

@section('title', 'Dashboard')

@section('content')

<div class="welcome-card">

    <h2>Welcome, {{ $customer->name }}!</h2>

    <p class="mb-0">
        Manage your products, warranties and claims.
    </p>

</div>

<div class="row g-3 mb-4">

    @foreach([
        ['My Products', $totalProducts, 'box-seam', 'primary'],
        ['Total Claims', $totalClaims, 'files', 'info'],
        ['Pending Claims', $pendingClaims, 'clock', 'warning'],
        ['Resolved Claims', $resolvedClaims, 'check-circle', 'success']
    ] as $stat)

        <div class="col-md-6 col-xl-3">

            <div class="stat-card">

                <i class="bi bi-{{ $stat[2] }} text-{{ $stat[3] }}"></i>

                <p class="text-secondary mt-3 mb-0">
                    {{ $stat[0] }}
                </p>

                <h2>{{ $stat[1] }}</h2>

            </div>

        </div>

    @endforeach

</div>

<div class="content-card">

    <h5 class="mb-4">Quick Actions</h5>

    <div class="row g-3">

        <div class="col-md-4">

            <a href="{{ route('customer.products.create') }}"
               class="btn btn-teal w-100">

                <i class="bi bi-plus-circle me-2"></i>
                Register Product

            </a>

        </div>

        <div class="col-md-4">

            <a href="{{ route('customer.products.index') }}"
               class="btn btn-outline-primary w-100">

                <i class="bi bi-box-seam me-2"></i>
                View My Products

            </a>

        </div>

        <div class="col-md-4">

            <a href="{{ route('customer.profile.edit') }}"
               class="btn btn-outline-secondary w-100">

                <i class="bi bi-person me-2"></i>
                Update Profile

            </a>

        </div>

    </div>

</div>

@endsection
