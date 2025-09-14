@extends('layouts.user_type.auth')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <i class="fas fa-building text-primary" style="font-size: 4rem;"></i>
                    </div>
                    <h4 class="mb-3">Welcome to Project Management</h4>
                    <p class="text-muted mb-4">
                        You need to create or join an organization to start managing projects and tasks.
                    </p>
                    <div class="d-flex gap-3 justify-content-center">
                        <a href="{{ route('tenants.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Create Organization
                        </a>
                        <a href="{{ route('tenants.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-list me-2"></i>View Organizations
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
