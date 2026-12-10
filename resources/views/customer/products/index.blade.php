@extends('layouts.customer')

@section('title', 'My Products')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h4>Registered Products</h4>

        <p class="text-secondary mb-0">
            View your products and warranty information.
        </p>

    </div>

    <a href="{{ route('customer.products.create') }}"
       class="btn btn-teal">

        <i class="bi bi-plus-circle me-2"></i>
        Register Product

    </a>

</div>

<div class="content-card">

    <div class="table-responsive">

        <table class="table align-middle">

            <thead class="table-light">

                <tr>
                    <th>Product</th>
                    <th>Serial Number</th>
                    <th>Purchase Date</th>
                    <th>Warranty Expiry</th>
                    <th>Warranty</th>
                    <th>Verification</th>
                    <th>Receipt</th>
                </tr>

            </thead>

            <tbody>

            @forelse($products as $purchase)

                @php

                    $product = $purchase->product;

                    $active = now()->startOfDay()->lte(
                        \Carbon\Carbon::parse($product->warranty_expiry)
                    );

                    $statusColor = match($purchase->verification_status) {
                        'Verified' => 'success',
                        'Rejected' => 'danger',
                        default => 'warning',
                    };

                @endphp

                <tr>

                    <td class="fw-semibold">
                        {{ $product->name }}
                    </td>

                    <td>{{ $product->serial_number }}</td>

                    <td>
                        {{ \Carbon\Carbon::parse($product->purchase_date)->format('d M Y') }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($product->warranty_expiry)->format('d M Y') }}
                    </td>

                    <td>

                        <span class="badge text-bg-{{ $active ? 'success' : 'danger' }}">

                            {{ $active ? 'Within Period' : 'Expired' }}

                        </span>

                    </td>

                    <td>

                        <span class="badge text-bg-{{ $statusColor }}">

                            {{ $purchase->verification_status }}

                        </span>

                        @if($purchase->verification_remarks)

                            <small class="d-block text-secondary mt-1">
                                {{ $purchase->verification_remarks }}
                            </small>

                        @endif

                    </td>

                    <td>

                        @if($purchase->receipt_path)

                            <a href="{{ route('customer.products.receipt', $purchase) }}"
                               class="btn btn-sm btn-outline-primary">

                                <i class="bi bi-download"></i>
                                Receipt

                            </a>

                        @endif

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="7" class="text-center py-5">

                        <i class="bi bi-box-seam display-4 text-secondary"></i>

                        <h5 class="mt-3">No products registered</h5>

                        <p class="text-secondary">
                            Register your first product to get started.
                        </p>

                        <a href="{{ route('customer.products.create') }}"
                           class="btn btn-teal">

                            Register Product

                        </a>

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    {{ $products->links() }}

</div>

@endsection
