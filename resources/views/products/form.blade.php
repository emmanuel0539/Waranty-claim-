@csrf

<div class="mb-3">
    <label>Product Name</label>
    <input type="text" name="name" class="form-control"
           value="{{ old('name', $product->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Serial Number</label>
    <input type="text" name="serial_number" class="form-control"
           value="{{ old('serial_number', $product->serial_number ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Purchase Date</label>
    <input type="date" name="purchase_date" class="form-control"
           value="{{ old('purchase_date', $product->purchase_date ?? '') }}"
           max="{{ today()->toDateString() }}" required>
</div>

<div class="mb-3">
    <label>Warranty Expiry Date</label>
    <input type="date" name="warranty_expiry" class="form-control"
           value="{{ old('warranty_expiry', $product->warranty_expiry ?? '') }}" required>
</div>

<button class="btn btn-primary">Save Product</button>

<a href="{{ route('products.index') }}"
   class="btn btn-secondary">Cancel</a>