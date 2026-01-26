@extends('layouts.app')

@section('content')
<div class="main-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark m-0">Client Management</h2>
            <small class="text-muted text-uppercase tracking-wider">Document Control Records</small>
        </div>
        <a href="{{ route('clients.create') }}" class="btn btn-primary px-4 shadow-sm">
            <i class="bi bi-person-plus-fill"></i> Add New Client
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-left: 5px solid var(--gosi-green) !important;">
        <i class="bi bi-check-circle-fill me-2"></i>
        <strong>Success!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if($clients->isEmpty())
    <div class="text-center py-5 border rounded bg-light">
        <i class="bi bi-folder-x display-1 text-secondary opacity-25"></i>
        <h4 class="text-muted mt-3">No Clients Found</h4>
        <p class="text-secondary">The database is currently empty. Please register a new client.</p>
    </div>
    @else
    <div class="table-responsive">
        <table class="table table-hover align-middle border-top">
            <thead style="background-color: #f8f9fa;">
                <tr>
                    <th class="py-3 text-uppercase small fw-bold text-secondary" style="width: 80px;">ID</th>
                    <th class="py-3 text-uppercase small fw-bold text-secondary">Client Name</th>
                    <th class="py-3 text-uppercase small fw-bold text-secondary">SSN / Identity</th>
                    <th class="py-3 text-uppercase small fw-bold text-secondary">Attachment</th>
                    <th class="py-3 text-uppercase small fw-bold text-secondary text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clients as $client)
                <tr>
                    <td class="fw-bold text-primary">#{{ $client->id }}</td>
                    <td class="fw-semibold text-dark">{{ $client->name }}</td>
                    <td>
                        <span class="badge bg-light text-dark border px-3 py-2">
                            <i class="bi bi-card-text me-1 text-secondary"></i> {{ $client->ssn }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ asset('storage/'.$client->file_path) }}" target="_blank" class="btn btn-sm btn-link text-decoration-none p-0">
                            <i class="bi bi-file-earmark-pdf-fill text-danger"></i> 
                            <span class="fw-semibold">View Document</span>
                        </a>
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('clients.show', $client->id) }}" class="btn btn-sm btn-outline-primary px-3">
                                <i class="bi bi-eye"></i> Show
                            </a>
                            <form action="{{ route('clients.destroy', $client->id) }}" method="POST" onsubmit="return confirm('WARNING: Are you sure you want to delete this client record?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3 text-end">
        <small class="text-muted">Total Records: {{ $clients->count() }}</small>
    </div>
    @endif
</div>
@endsection