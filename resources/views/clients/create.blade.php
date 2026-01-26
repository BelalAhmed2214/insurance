@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="main-card p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="mb-3">
                    <i class="bi bi-person-badge-fill text-primary" style="font-size: 3rem; color: var(--gosi-blue) !important;"></i>
                </div>
                <h2 class="fw-bold text-dark">Client Registration</h2>
                <p class="text-muted small text-uppercase tracking-wider">Official Data Entry Portal</p>
            </div>

            @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm mb-4">
                <ul class="mb-0 small fw-bold">
                    @foreach ($errors->all() as $error)
                    <li><i class="bi bi-exclamation-circle-fill me-2"></i> {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('clients.store') }}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="form-floating mb-3">
                    <input type="text" name="name" class="form-control border-secondary-subtle" id="nameInput" placeholder="Name" required>
                    <label for="nameInput" class="text-muted">Full Name</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" name="ssn" class="form-control border-secondary-subtle" id="ssnInput" placeholder="ID Number" required>
                    <label for="ssnInput" class="text-muted">National ID / SSN</label>
                </div>

                <div class="mb-4">
                    <label for="file_path" class="form-label text-dark small fw-bold text-uppercase">
                        <i class="bi bi-cloud-arrow-up-fill me-1"></i> Supporting Document (PDF Only)
                    </label>
                    <input type="file" name="file_path" class="form-control form-control-lg border-secondary-subtle" id="file_path" required>
                    <div class="form-text mt-2 small text-muted">
                        Ensure the file is clear and legible for verification purposes.
                    </div>
                </div>

                <div class="d-grid gap-3">
                    <button type="submit" class="btn btn-success btn-lg shadow-sm py-3 text-uppercase fw-bold">
                        <i class="bi bi-check-circle-fill me-2"></i> Confirm & Save Record
                    </button>

                    <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary btn-lg py-3 text-uppercase fw-bold small shadow-sm cancel-btn">
                        <i class="bi bi-x-circle me-2"></i> Discard Changes & Return
                    </a>
                </div>
            </form>
        </div>

        <div class="text-center mt-4">
            <p class="text-muted small px-3">
                <i class="bi bi-shield-lock me-1"></i>
                Records are securely stored in compliance with Digital Security Standards.
            </p>
        </div>
    </div>
</div>

<style>
    .form-control:focus {
        border-color: var(--gosi-blue);
        box-shadow: 0 0 0 0.25rem rgba(29, 38, 95, 0.1);
    }

    .form-floating>label {
        font-weight: 600;
        font-size: 0.9rem;
    }

    /* Vivid Hover for Discard Button */
    .cancel-btn {
        border: 2px solid #dee2e6;
        color: #6c757d;
        transition: all 0.3s ease;
    }

    .cancel-btn:hover {
        background-color: #fff5f5 !important;
        border-color: #ffc1c1 !important;
        color: #dc3545 !important;
        box-shadow: 0 4px 10px rgba(220, 53, 69, 0.1) !important;
    }
</style>
@endsection