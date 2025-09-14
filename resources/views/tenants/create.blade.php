@extends('layouts.user_type.auth')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Create New Organization</h6>
                        <a href="{{ route('tenants.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Back to Organizations
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('tenants.store') }}" method="POST">
                        @csrf
                        
                        <div class="form-group">
                            <label for="name" class="form-control-label">Organization Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" required
                                   placeholder="e.g., Acme Corporation">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="slug" class="form-control-label">Organization Slug</label>
                            <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                                   id="slug" name="slug" value="{{ old('slug') }}"
                                   placeholder="e.g., acme-corp">
                            <small class="form-text text-muted">Optional. Used in URLs. If not provided, will be generated from the name.</small>
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="plan" class="form-control-label">Plan</label>
                            <select class="form-control @error('plan') is-invalid @enderror" id="plan" name="plan">
                                <option value="free" {{ old('plan') === 'free' ? 'selected' : '' }}>Free</option>
                                <option value="pro" {{ old('plan') === 'pro' ? 'selected' : '' }}>Pro</option>
                                <option value="enterprise" {{ old('plan') === 'enterprise' ? 'selected' : '' }}>Enterprise</option>
                            </select>
                            @error('plan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info" role="alert">
                            <h6 class="alert-heading">What happens next?</h6>
                            <ul class="mb-0">
                                <li>You'll become the owner of this organization</li>
                                <li>You can invite team members to join</li>
                                <li>You can create and manage projects</li>
                                <li>You can switch between organizations anytime</li>
                            </ul>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('tenants.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i> Create Organization
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-generate slug from name
document.getElementById('name').addEventListener('input', function() {
    const name = this.value;
    const slug = name.toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .trim('-');
    
    const slugField = document.getElementById('slug');
    if (!slugField.value) {
        slugField.value = slug;
    }
});
</script>
@endsection
