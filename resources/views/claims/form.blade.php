@csrf

<div class="mb-3">
    <label>Customer</label>

    <select name="customer_id" class="form-select" required>
        <option value="">Select Customer</option>

        @foreach($customers as $customer)
            <option value="{{ $customer->id }}"
                @selected(old('customer_id', $claim->customer_id ?? '') == $customer->id)>
                {{ $customer->name }}
            </option>
        @endforeach

    </select>
</div>

<div class="mb-3">
    <label>Product</label>

    <select name="product_id" class="form-select" required>
        <option value="">Select Product</option>

        @foreach($products as $product)
            <option value="{{ $product->id }}"
                @selected(old('product_id', $claim->product_id ?? '') == $product->id)>
                {{ $product->name }} - {{ $product->serial_number }}
            </option>
        @endforeach

    </select>
</div>

<div class="mb-3">
    <label>Claim Date</label>

    <input type="date" name="claim_date" class="form-control"
           value="{{ old('claim_date', $claim->claim_date ?? today()->toDateString()) }}"
           max="{{ today()->toDateString() }}" required>
</div>

<div class="mb-3">
    <label>Issue Description</label>

    <textarea name="issue_description" class="form-control"
              rows="4" required>{{ old('issue_description', $claim->issue_description ?? '') }}</textarea>
</div>

@isset($claim)

<div class="mb-3">
    <label>Claim Status</label>

    <select name="status" class="form-select" required>
        @foreach(['Pending', 'Approved', 'Rejected', 'Completed'] as $status)
            <option value="{{ $status }}"
                @selected(old('status', $claim->status) == $status)>
                {{ $status }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Administrator Remarks</label>

    <textarea name="remarks" class="form-control"
              rows="3">{{ old('remarks', $claim->remarks) }}</textarea>
</div>

@endisset

<button class="btn btn-primary">Save Claim</button>

<a href="{{ route('claims.index') }}"
   class="btn btn-secondary">Cancel</a>