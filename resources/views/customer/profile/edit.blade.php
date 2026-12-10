@extends('layouts.customer')

@section('title', 'My Profile')

@section('content')

<div class="content-card">

    <div class="mb-4">

        <i class="bi bi-person-circle display-4 text-success"></i>

        <h4 class="mt-3">Personal Information</h4>

        <p class="text-secondary">
            Manage your customer account information.
        </p>

    </div>

    <form method="POST"
          action="{{ route('customer.profile.update') }}">

        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-6 mb-3">

                <label class="form-label">Full Name</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $customer->name) }}"
                       required>

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label">Email Address</label>

                <input type="email"
                       class="form-control"
                       value="{{ auth()->user()->email }}"
                       readonly>

                <small class="text-secondary">
                    Email changes require account verification.
                </small>

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label">Phone Number</label>

                <input type="tel"
                       name="phone"
                       class="form-control"
                       value="{{ old('phone', $customer->phone) }}"
                       required>

            </div>

            <div class="col-md-12 mb-4">

                <label class="form-label">Address</label>

                <textarea name="address"
                          class="form-control"
                          rows="4"
                          required>{{ old('address', $customer->address) }}</textarea>

            </div>

        </div>

        <button class="btn btn-teal">

            <i class="bi bi-check-circle me-2"></i>
            Save Changes

        </button>

    </form>

</div>

@endsection
