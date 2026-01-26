@extends('layouts.app')

@section('content')
<style>
    .verify-header {
        background-color: var(--gosi-blue);
        border-bottom: 5px solid var(--gosi-green);
    }

    .status-badge {
        background-color: var(--gosi-green);
        color: white;
        font-weight: 700;
        padding: 8px 20px;
        border-radius: 50px;
        display: inline-block;
        letter-spacing: 1px;
    }

    .info-label {
        color: #6c757d;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 2px;
    }

    .info-value {
        color: var(--gosi-blue);
        font-weight: 700;
        font-size: 1.1rem;
    }
</style>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="main-card overflow-hidden shadow-lg border-0">
            <div class="verify-header py-4 text-center">
                <div class="text-white mb-2">
                    <i class="bi bi-shield-check-fill fs-1"></i>
                </div>
                <h5 class="text-white fw-bold mb-0" style="letter-spacing: 2px;">DOCUMENT VERIFICATION</h5>
            </div>

            <div class="p-4 p-md-5">
                <div class="text-center mb-5">
                    <div class="status-badge mb-3 shadow-sm">
                        <i class="bi bi-patch-check-fill"></i> VALID DOCUMENT
                    </div>
                    <h3 class="fw-bold text-dark">Verified Successfully</h3>
                </div>

                <div class="bg-light rounded-3 p-4 mb-4 border border-opacity-10">
                    <div class="row gy-4">
                        <div class="col-sm-6">
                            <div class="info-label">Full Name</div>
                            <div class="info-value">{{ $client->name }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-label">Identity Number / SSN</div>
                            <div class="info-value">{{ $client->ssn }}</div>
                        </div>
                        <div class="col-12 pt-3 border-top border-secondary border-opacity-10">
                            <div class="info-label">Verification Timestamp</div>
                            <div id="local-time" class="fw-bold text-success">Detecting local time...</div>
                        </div>
                    </div>
                </div>

                <div class="mb-3 d-flex justify-content-between align-items-end">
                    <h6 class="fw-bold m-0 text-dark text-uppercase small">
                        <i class="bi bi-file-earmark-text me-1"></i> Digital Attachment
                    </h6>
                </div>

                <div class="rounded border bg-white overflow-hidden shadow-sm mb-4">
                    <iframe
                        src="{{ asset('storage/' . $client->file_path) }}"
                        style="width: 100%; height: 450px; border: none;"
                        class="d-none d-md-block">
                    </iframe>

                    <div class="p-4 bg-white text-center">
                        <p class="small text-muted mb-3 px-3">To ensure document security, click to view the official PDF file.</p>
                        <a href="{{ asset('storage/' . $client->file_path) }}" target="_blank" class="btn btn-primary w-100 py-3 fw-bold">
                            <i class="bi bi-box-arrow-up-right me-2"></i> OPEN OFFICIAL DOCUMENT
                        </a>
                    </div>
                </div>

            </div>
        </div>


    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const timeElement = document.getElementById('local-time');
        const now = new Date();

        const options = {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        };

        timeElement.innerText = now.toLocaleString(undefined, options);
    });
</script>
@endsection