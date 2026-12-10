<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Customer Registration | Warranty Claim</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">

</head>

<body class="portal-page">

<div class="login-card register-card">

    <a href="{{ route('welcome') }}" class="back-link">
        <i class="bi bi-arrow-left me-1"></i>
        Back to Home
    </a>

    <div class="text-center my-4">

        <div class="portal-icon customer-icon">
            <i class="bi bi-person-plus"></i>
        </div>

        <h3 class="fw-bold">Customer Registration</h3>

        <p class="text-secondary">
            Create your personal warranty account.
        </p>

    </div>

    @if($errors->any())

        <div class="alert alert-danger">

            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach

        </div>

    @endif

    <form method="POST" action="{{ route('register.submit') }}">

        @csrf

        <div class="mb-3">

            <label class="form-label">Full Name</label>

            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name') }}"
                   required>

        </div>

        <div class="mb-3">

            <label class="form-label">Email Address</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email') }}"
                   required>

        </div>

        <div class="mb-3">

            <label class="form-label">Phone Number</label>

            <input type="tel"
                   name="phone"
                   class="form-control"
                   value="{{ old('phone') }}"
                   required>

        </div>

        <div class="mb-3">

            <label class="form-label">Address</label>

            <textarea name="address"
                      class="form-control"
                      rows="2"
                      required>{{ old('address') }}</textarea>

        </div>

        <div class="row">

            <div class="col-md-6 mb-3">

                <label class="form-label">Password</label>

                <input type="password"
                       name="password"
                       class="form-control"
                       minlength="8"
                       autocomplete="new-password"
                       required>

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label">Confirm Password</label>

                <input type="password"
                       name="password_confirmation"
                       class="form-control"
                       autocomplete="new-password"
                       required>

            </div>

        </div>

        <button class="portal-btn customer-btn mt-3">

            <i class="bi bi-person-plus me-2"></i>

            Create Customer Account

        </button>

    </form>

    <p class="text-center mt-4 mb-0">

        Already have an account?

        <a href="{{ route('customer.login') }}"
           class="text-success text-decoration-none">

            Login here

        </a>

    </p>

</div>

</body>
</html>
