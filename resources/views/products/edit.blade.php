@extends('layouts.app')

@section('content')

<h2>Edit Product</h2>
<p class="text-muted">Update product information</p>

<div class="card p-4">
    <form action="{{ route('products.update', $product) }}"
          method="POST">

        @method('PUT')
        @include('products.form')

    </form>
</div>

@endsection