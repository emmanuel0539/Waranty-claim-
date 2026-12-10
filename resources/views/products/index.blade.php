@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-4">
    <div>
        <h2>Products</h2>
        <p class="text-muted">Manage products and warranties</p>
    </div>

    <div>
        <a href="{{ route('products.create') }}"
           class="btn btn-primary">+ Add Product</a>
    </div>
</div>

<form method="GET" action="{{ route('products.index') }}"
      class="d-flex gap-2 mb-3">

    <input type="search" name="search" class="form-control"
           placeholder="Search product or serial number"
           value="{{ request('search') }}">

    <button class="btn btn-primary">Search</button>

    <a href="{{ route('products.index') }}"
       class="btn btn-secondary">Reset</a>

</form>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Serial Number</th>
                    <th>Purchase Date</th>
                    <th>Warranty Expiry</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->serial_number }}</td>
                    <td>{{ $product->purchase_date }}</td>
                    <td>{{ $product->warranty_expiry }}</td>

                    <td>
                        @if($product->isWarrantyActive())
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Expired</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('products.edit', $product) }}"
                           class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('products.destroy', $product) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this product?')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">
                        No products registered.
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>

<div class="mt-3">
    {{ $products->links() }}
</div>

    </div>
</div>

@endsection