@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-4">
    <div>
        <h2>Customers</h2>
        <p class="text-muted">Manage registered customers</p>
    </div>

    <div>
        <a href="{{ route('customers.create') }}" class="btn btn-primary">
            + Add Customer
        </a>
    </div>
</div>

<form method="GET" action="{{ route('customers.index') }}"
      class="d-flex gap-2 mb-3">

    <input type="search" name="search" class="form-control"
           placeholder="Search name, email or phone"
           value="{{ request('search') }}">

    <button class="btn btn-primary">Search</button>

    <a href="{{ route('customers.index') }}"
       class="btn btn-secondary">Reset</a>

</form>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($customers as $customer)
                <tr>
                    <td>{{ $customer->id }}</td>
                    <td>{{ $customer->name }}</td>
                    <td>{{ $customer->email }}</td>
                    <td>{{ $customer->phone }}</td>
                    <td>{{ $customer->address }}</td>

                    <td>
                        <a href="{{ route('customers.edit', $customer) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('customers.destroy', $customer) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this customer?')">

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
                    <td colspan="6" class="text-center text-muted">
                        No customers registered.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">
    {{ $customers->links() }}
</div>
    </div>
</div>

@endsection