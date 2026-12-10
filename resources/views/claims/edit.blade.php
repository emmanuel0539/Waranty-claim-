@extends('layouts.app')

@section('content')

<h2>Edit Warranty Claim</h2>
<p class="text-muted">Update claim details and status</p>

<div class="card p-4">
    <form action="{{ route('claims.update', $claim) }}"
          method="POST">

        @method('PUT')
        @include('claims.form')

    </form>
</div>

@endsection