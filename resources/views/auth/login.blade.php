<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        {{ $portal === 'admin' ? 'Admin Login' : 'Customer Login' }}
        | Warranty Claim
    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">

</head>

<body class="portal-page">

<div class="login-card">

    <a href="{{ route('welcome') }}" class="back-link">
        <i class="bi bi-arrow-left me-1"></i>
        Back to Home
    </a>

    <div class="text-center mt-4 mb-4">

        <div class="portal-icon {{ $portal === 'admin' ? 'admin-icon' : 'customer-icon' }}">

            <i class="bi {{ $portal === 'admin' ? 'bi-shield-lock' : 'bi-person-circle' }}"></i>

        </div>

        <h3 class="fw-bold">

            {{ $portal === 'admin' ? 'Admin Login' : 'Customer Login' }}

        </h3>

        <p class="text-secondary">

            {{ $portal === 'admin'
                ? 'Sign in to manage the warranty system.'
                : 'Sign in to manage your warranty claims.' }}

        </p>

    </div>

    @if($errors->any())

        <div class="alert alert-danger">

            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach

        </div>

    @endif

    <form method="POST"
          action="{{ $portal === 'admin'
                ? route('admin.login.submit')
                : route('customer.login.submit') }}">

        @csrf

        <div class="mb-3">

            <label class="form-label">Email Address</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email') }}"
                   placeholder="Enter your email"
                   autocomplete="username"
                   required>

        </div>

        <div class="mb-4">

            <label class="form-label">Password</label>

            <div class="input-group">

                <input type="password"
                       name="password"
                       id="password"
                       class="form-control"
                       placeholder="Enter your password"
                       autocomplete="current-password"
                       required>

                <button type="button"
                        class="btn btn-outline-secondary"
                        onclick="togglePassword()">

                    <i class="bi bi-eye" id="passwordIcon"></i>

                </button>

            </div>

        </div>

        <button class="portal-btn {{ $portal === 'admin' ? 'admin-btn' : 'customer-btn' }}">

            <i class="bi bi-box-arrow-in-right me-2"></i>

            {{ $portal === 'admin' ? 'Login as Admin' : 'Login as Customer' }}

        </button>

    </form>

    @if($portal === 'customer')

        <p class="text-center mt-4 mb-0">

            New customer?

            <a href="{{ route('register') }}"
               class="text-success text-decoration-none">

                Create an account

            </a>

        </p>

    @else

        <p class="text-center text-secondary small mt-4 mb-0">

            <i class="bi bi-lock me-1"></i>
            Restricted to authorized administrators.

        </p>

    @endif

</div>

<script>
function togglePassword() {

    const password = document.getElementById('password');
    const icon = document.getElementById('passwordIcon');

    if (password.type === 'password') {
        password.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        password.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>

</body>
</html>
