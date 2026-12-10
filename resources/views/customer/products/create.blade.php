@extends('layouts.customer')

@section('title', 'Register Product')

@section('content')

<div class="content-card">

    <h4>Product Information</h4>

    <p class="text-secondary mb-4">
        Register your purchased product for warranty verification.
    </p>

    <form method="POST"
          action="{{ route('customer.products.store') }}"
          enctype="multipart/form-data">

        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">

                <label class="form-label">Product Name</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       placeholder="e.g. Samsung Galaxy S24"
                       value="{{ old('name') }}"
                       required>

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label">Serial Number</label>

                <input type="text"
                       name="serial_number"
                       class="form-control"
                       placeholder="Enter product serial number"
                       value="{{ old('serial_number') }}"
                       required>

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label">Purchase Date</label>

                <input type="date"
                       name="purchase_date"
                       class="form-control"
                       value="{{ old('purchase_date') }}"
                       max="{{ now()->toDateString() }}"
                       required>

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label">Warranty Duration</label>

                <select name="warranty_months"
                        class="form-select"
                        required>

                    <option value="">Select warranty duration</option>

                    @foreach([1,3,6,12,24,36,60,120] as $month)

                        <option value="{{ $month }}"
                            @selected(old('warranty_months') == $month)>

                            {{ $month }} Months

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-12 mb-4">

                <label class="form-label">Purchase Receipt</label>

                <input type="file"
                       name="receipt"
                       class="form-control"
                       accept=".pdf,.jpg,.jpeg,.png"
                       required>

                <small class="text-secondary">

                    Accepted formats: PDF, JPG, JPEG and PNG.
                    Maximum size: 5 MB.

                </small>

            </div>

        </div>

        <div class="alert alert-info">

            <i class="bi bi-info-circle me-2"></i>

            Your product and purchase receipt will be reviewed
            by an administrator before verification.

        </div>

        <button class="btn btn-teal">

            <i class="bi bi-plus-circle me-2"></i>
            Register Product

        </button>

        <a href="{{ route('customer.products.index') }}"
           class="btn btn-outline-secondary">

            Cancel

        </a>

    </form>

</div>

@endsection
