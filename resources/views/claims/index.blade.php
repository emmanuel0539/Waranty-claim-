@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-4">
    <div>
        <h2>Warranty Claims</h2>
        <p class="text-muted">Manage warranty requests</p>
    </div>

    <div>
        <a href="{{ route('claims.create') }}"
           class="btn btn-primary">+ New Claim</a>
    </div>
</div>


<div class="card p-3 mb-4">

    <form method="GET" action="{{ route('claims.index') }}"
          class="row g-2 align-items-end">

        <div class="col-md-3">
            <label>Search</label>
            <input type="search" name="search" class="form-control"
                   placeholder="Claim ID, customer, product"
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-2">
            <label>Status</label>

            <select name="status" class="form-select">
                <option value="">All Statuses</option>

                @foreach(['Pending','Approved','Rejected','Completed'] as $status)
                    <option value="{{ $status }}"
                        @selected(request('status') == $status)>
                        {{ $status }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="col-md-2">
            <label>From Date</label>
            <input type="date" name="from" class="form-control"
                   value="{{ request('from') }}">
        </div>

        <div class="col-md-2">
            <label>To Date</label>
            <input type="date" name="to" class="form-control"
                   value="{{ request('to') }}">
        </div>

        <div class="col-md-3">
            <button class="btn btn-primary">Filter</button>

            <a href="{{ route('claims.index') }}"
               class="btn btn-secondary">Reset</a>
        </div>

    </form>

</div>


<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>Claim ID</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Claim Date</th>
                    <th>Issue</th>
                    <th>Eligibility</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($claims as $claim)
                <tr>
                    <td>WC-{{ str_pad($claim->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $claim->customer->name }}</td>
                    <td>{{ $claim->product->name }}</td>
                    <td>{{ $claim->claim_date }}</td>
                    <td>{{ $claim->issue_description }}</td>

                    <td>
                        @if($claim->isEligible())
                            <span class="badge bg-success">Eligible</span>
                        @else
                            <span class="badge bg-danger">Not Eligible</span>
                        @endif
                    </td>

                    <td>
                        @php
                            $colors = [
                                'Pending' => 'warning',
                                'Approved' => 'success',
                                'Rejected' => 'danger',
                                'Completed' => 'info'
                            ];
                        @endphp

                        <span class="badge bg-{{ $colors[$claim->status] }}">
                            {{ $claim->status }}
                        </span>
                    </td>




                    
                    <td>



<a href="{{ route('claims.show', $claim) }}"
   class="btn btn-primary btn-sm">
    View
</a>




                        <a href="{{ route('claims.edit', $claim) }}"
                           class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('claims.destroy', $claim) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this claim?')">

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
                    <td colspan="8" class="text-center text-muted">
                        No warranty claims registered.
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>


<div class="mt-3">
    {{ $claims->links() }}
</div>

    </div>
</div>

@endsection