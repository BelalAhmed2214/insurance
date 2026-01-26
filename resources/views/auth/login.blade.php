@extends('layouts.app')

@section('content')
<style>
    /* Hide navigation for login page and set background */
    .navbar {
        display: none !important;
    }

    body {
        background: radial-gradient(circle at center, #ffffff 0%, #f4f7fa 100%);
    }

    .login-wrapper {
        min-height: 90vh;
        /* Responsive height */
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .main-card {
        width: 100%;
        max-width: 420px;
        border-top: 6px solid var(--gosi-blue) !important;
        border-radius: 12px;
        box-shadow: 0 15px 35px rgba(29, 38, 95, 0.1) !important;
        background: #ffffff;
    }

    .btn-primary {
        background-color: var(--gosi-blue);
        border: none;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 12px;
    }

    .btn-primary:hover {
        background-color: #151b45;
    }

    .form-control:focus {
        border-color: var(--gosi-blue);
        box-shadow: 0 0 0 0.25rem rgba(29, 38, 95, 0.1);
    }
</style>

<div class="login-wrapper">
    <div class="main-card p-4 p-md-5">
        <div class="text-center mb-4">
            <div class="mb-3">
                <i class="bi bi-shield-lock-fill text-primary" style="font-size: 3.5rem; color: var(--gosi-blue) !important;"></i>
            </div>
            <h3 class="fw-bold text-dark mb-1">Secure Login</h3>
            <p class="text-muted small text-uppercase tracking-wider">Digital Verification System</p>
        </div>

        @if ($errors->any())
        <div class="alert alert-danger py-2 px-3 small border-0 shadow-sm mb-4" style="border-left: 4px solid #dc3545 !important;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-floating mb-3">
                <input type="email" name="email" class="form-control" id="emailInput"
                    placeholder="name@example.com" value="{{ old('email') }}" required autofocus>
                <label for="emailInput" class="text-muted small fw-bold uppercase">Email Address</label>
            </div>

            <div class="form-floating mb-4">
                <input type="password" name="password" class="form-control" id="passInput"
                    placeholder="Password" required>
                <label for="passInput" class="text-muted small fw-bold uppercase">Password</label>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                    Sign In <i class="bi bi-box-arrow-in-right ms-2"></i>
                </button>
            </div>
        </form>

        <div class="text-center mt-5 pt-3 border-top">
            <p class="small text-muted mb-0">
                <i class="bi bi-lock-fill me-1"></i> Authorized Personnel Only
            </p>
        </div>
    </div>
</div>
@endsection