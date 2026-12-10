@csrf

<div class="mb-3">
    <label>Full Name</label>
    <input type="text" name="name" class="form-control"
           value="{{ old('name', $customer->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Email Address</label>
    <input type="email" name="email" class="form-control"
           value="{{ old('email', $customer->email ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Phone Number</label>
    <input type="text" name="phone" class="form-control"
           value="{{ old('phone', $customer->phone ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Address</label>
    <textarea name="address" class="form-control"
              rows="3" required>{{ old('address', $customer->address ?? '') }}</textarea>
</div>

<button class="btn btn-primary">Save Customer</button>

<a href="{{ route('customers.index') }}"
   class="btn btn-secondary">Cancel</a>