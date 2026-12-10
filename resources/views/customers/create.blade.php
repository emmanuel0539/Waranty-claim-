@extends('layouts.app')

@section('content')

<h2>Add Customer</h2>
<p class="text-muted">Register a new customer</p>

<div class="card p-4">
    <form action="{{ route('customers.store') }}" method="POST">

        @include('customers.form')

    </form>
</div>

@endsection