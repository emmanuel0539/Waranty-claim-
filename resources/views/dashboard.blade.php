@extends('layouts.app')

@section('content')

<div class="welcome-banner mb-4">

    <h2>Welcome, {{ Auth::user()->name }}</h2>

    <p class="mb-1">Warranty Claim Management Dashboard</p>

    <small>{{ now()->format('l, d F Y') }}</small>

</div>


<div class="d-flex flex-wrap gap-2 mb-4">

    <a href="{{ route('customers.create') }}"
       class="btn btn-primary">
        <i class="bi bi-person-plus"></i> Add Customer
    </a>

    <a href="{{ route('products.create') }}"
       class="btn btn-success">
        <i class="bi bi-box-seam"></i> Add Product
    </a>

    <a href="{{ route('claims.create') }}"
       class="btn btn-dark">
        <i class="bi bi-file-earmark-plus"></i> New Claim
    </a>

</div>



<div class="row g-3 mb-4">

    @foreach([
        ['Total Claims', $total, 'primary'],
        ['Pending', $pending, 'warning'],
        ['Approved', $approved, 'success'],
        ['Rejected', $rejected, 'danger'],
        ['Completed', $completed, 'info']
    ] as $item)

    <div class="col-md">
        <div class="card stat-card border-{{ $item[2] }}">
            <span class="text-muted">{{ $item[0] }}</span>
            <h2 class="text-{{ $item[2] }}">{{ $item[1] }}</h2>
        </div>
    </div>

    @endforeach

</div>

<div class="row g-3 mb-4">

    <div class="col-md-6">
        <div class="card p-4">
            <h6>Registered Customers</h6>
            <h2>{{ $customers }}</h2>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-4">
            <h6>Registered Products</h6>
            <h2>{{ $products }}</h2>
        </div>
    </div>

</div>

<div class="card p-4">


<div class="row g-3 mb-4">

    <div class="col-lg-5">
        <div class="card p-4">
            <h5>Claim Status Distribution</h5>

            <div style="height: 260px;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card p-4">
            <h5>Monthly Warranty Claims</h5>

            <div style="height: 260px;">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>
    </div>

</div>


    <div class="d-flex justify-content-between mb-3">

    <div class="d-flex justify-content-between mb-3">

    <h5>Recent Warranty Claims</h5>

    <a href="{{ route('claims.index') }}"
       class="btn btn-outline-primary btn-sm">
        View All
    </a>

</div>

    <a href="{{ route('claims.index') }}"
       class="btn btn-outline-primary btn-sm">
        View All
    </a>

</div>


    <div class="table-responsive">
        <table class="table table-hover">

            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Claim Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($claims as $claim)
                <tr>
                    <td>
    <a href="{{ route('claims.show', $claim) }}"
       class="text-decoration-none">

        WC-{{ str_pad($claim->id, 3, '0', STR_PAD_LEFT) }}

    </a>
</td>
                    <td>{{ $claim->customer->name }}</td>
                    <td>{{ $claim->product->name }}</td>
                    <td>{{ $claim->claim_date }}</td>
                    <td>{{ $claim->status }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        No warranty claims yet
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection


@push('scripts')

<script>
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',

        data: {
            labels: ['Pending', 'Approved', 'Rejected', 'Completed'],

            datasets: [{
                data: [{{ $pending }}, {{ $approved }}, {{ $rejected }}, {{ $completed }}],
                backgroundColor: [
                    '#f59e0b',
                    '#16a34a',
                    '#dc2626',
                    '#0891b2'
                ]
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    new Chart(document.getElementById('monthlyChart'), {
        type: 'bar',

        data: {
            labels: @json($months),

            datasets: [{
                label: 'Warranty Claims',
                data: @json($monthlyClaims),
                backgroundColor: '#2563eb',
                borderRadius: 5
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>

@endpush