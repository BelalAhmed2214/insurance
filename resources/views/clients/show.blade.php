@extends('layouts.app')

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4 d-print-none" role="alert" style="border-left: 5px solid var(--gosi-green) !important;">
    <div class="d-flex align-items-center">
        <i class="bi bi-check-circle-fill me-3 fs-4"></i>
        <div>
            <strong class="d-block">Registration Complete</strong>
            {{ session('success') }}
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="main-card p-5 shadow-sm border-0">
    <nav aria-label="breadcrumb" class="mb-4 d-print-none d-flex justify-content-between align-items-center">
        <a href="{{ route('clients.index') }}" class="text-decoration-none text-muted fw-bold small">
            <i class="bi bi-arrow-left"></i> BACK TO DASHBOARD
        </a>
        <span class="badge rounded-pill bg-success px-3">Official Record</span>
    </nav>

    <div class="row g-5">
        <div class="col-md-7 border-end">
            <div class="d-flex align-items-center mb-4">
                <i class="bi bi-file-earmark-person text-primary fs-2 me-3"></i>
                <h3 class="fw-bold text-dark m-0">Client Information</h3>
            </div>

            <div class="mb-4 p-3 bg-light rounded-2 border-start border-4 border-primary">
                <label class="text-muted small fw-bold text-uppercase d-block mb-1">Full Name</label>
                <p class="fs-4 fw-bold text-dark mb-0">{{ $client->name }}</p>
            </div>

            <div class="mb-4 p-3 bg-light rounded-2 border-start border-4 border-primary">
                <label class="text-muted small fw-bold text-uppercase d-block mb-1">National ID / SSN</label>
                <p class="fs-5 fw-bold text-dark mb-0">{{ $client->ssn }}</p>
            </div>

            <div class="mb-4 d-print-none">
                <label class="text-muted small fw-bold text-uppercase d-block mb-2">Authenticated Document</label>
                <a href="{{ asset('storage/' . $client->file_path) }}" target="_blank" class="btn btn-outline-primary shadow-sm">
                    <i class="bi bi-file-pdf-fill me-1 text-danger"></i> View Original PDF File
                </a>
            </div>
        </div>

        <div class="col-md-5 text-center">
            <div class="p-4 border rounded-3 bg-white shadow-sm">
                <h5 class="fw-bold mb-3 text-primary text-uppercase small tracking-wider">Verification Gateway</h5>

                @php
                $qrCodeSvg = QrCode::size(250)->generate(route('verify', $client->secure_link));
                $qrBase64 = base64_encode($qrCodeSvg);
                @endphp

                <div class="bg-white p-3 d-inline-block rounded border mb-3 shadow-sm">
                    <img src="data:image/svg+xml;base64,{{ $qrBase64 }}" alt="Verification QR" class="img-fluid" style="max-width: 200px;">
                </div>

                <div class="d-print-none d-grid gap-2 px-4 mt-3">
                    <a href="data:image/svg+xml;base64,{{ $qrBase64 }}"
                        download="QR_{{ Str::slug($client->name) }}.svg"
                        class="btn btn-success text-white fw-bold py-2">
                        <i class="bi bi-download me-1"></i> DOWNLOAD QR
                    </a>
                    <button onclick="window.print();" class="btn btn-outline-dark fw-bold py-2">
                        <i class="bi bi-printer me-1"></i> PRINT RECORD
                    </button>
                </div>
            </div>

            <div class="mt-4 d-print-none">
                <div class="alert alert-info border-0 small py-2">
                    <i class="bi bi-info-circle-fill me-1"></i>
                    Right-click the QR code <strong>"Save Image As"</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        body {
            background-color: white !important;
        }

        .main-card {
            box-shadow: none !important;
            border: 1px solid #eee !important;
        }

        .border-start {
            border-color: #1d265f !important;
        }

        .alert {
            display: none !important;
        }
    }
</style>
@endsection