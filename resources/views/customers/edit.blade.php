@extends('layouts.app')

@section('content')

<h2>Edit Customer</h2>
<p class="text-muted">Update customer information</p>

<div class="card p-4">
    <form action="{{ route('customers.update', $customer) }}"
          method="POST">

        @method('PUT')
        @include('customers.form')

    </form>
</div>

@endsection