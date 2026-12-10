@extends('layouts.app')

@section('content')

<h2>Add Product</h2>
<p class="text-muted">Register a new product</p>

<div class="card p-4">
    <form action="{{ route('products.store') }}" method="POST">

        @include('products.form')

    </form>
</div>

@endsection