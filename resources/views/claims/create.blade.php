@extends('layouts.app')

@section('content')

<h2>New Warranty Claim</h2>
<p class="text-muted">Register a warranty request</p>

<div class="card p-4">
    <form action="{{ route('claims.store') }}" method="POST">

        @include('claims.form')

    </form>
</div>

@endsection