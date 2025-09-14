@extends('layouts.user_type.auth')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Organizations</h6>
                        <a href="{{ route('tenants.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i> New Organization
                        </a>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Organization</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Plan</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Your Role</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Members</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Joined</th>
                                    <th class="text-secondary opacity-7"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tenants as $tenant)
                                <tr class="{{ $tenant->id === auth()->user()->current_tenant_id ? 'table-active' : '' }}">
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">
                                                    <a href="{{ route('tenants.show', $tenant) }}" class="text-decoration-none">
                                                        {{ $tenant->name }}
                                                    </a>
                                                </h6>
                                                <p class="text-xs text-secondary mb-0">{{ $tenant->slug }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-sm bg-gradient-{{ 
                                            $tenant->plan === 'enterprise' ? 'danger' : 
                                            ($tenant->plan === 'pro' ? 'warning' : 'info')
                                        }}">
                                            {{ ucfirst($tenant->plan) }}
                                        </span>
                                    </td>
                                    <td class="align-middle text-center text-sm">
                                        <span class="badge badge-sm bg-gradient-{{ 
                                            $tenant->pivot->role === 'owner' ? 'danger' : 
                                            ($tenant->pivot->role === 'admin' ? 'warning' : 
                                            ($tenant->pivot->role === 'manager' ? 'info' : 'secondary'))
                                        }}">
                                            {{ ucfirst($tenant->pivot->role) }}
                                        </span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="text-secondary text-xs font-weight-bold">{{ $tenant->users->count() }}</span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="text-secondary text-xs font-weight-bold">{{ $tenant->pivot->created_at->format('M d, Y') }}</span>
                                    </td>
                                    <td class="align-middle">
                                        <div class="d-flex gap-2">
                                            @if($tenant->id !== auth()->user()->current_tenant_id)
                                            <form action="{{ route('tenants.switch', $tenant) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-exchange-alt me-1"></i> Switch
                                                </button>
                                            </form>
                                            @else
                                            <span class="badge badge-sm bg-gradient-success">Current</span>
                                            @endif
                                            
                                            <div class="dropdown">
                                                <button class="btn btn-link text-secondary mb-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fa fa-ellipsis-v text-xs"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="{{ route('tenants.show', $tenant) }}">View Details</a></li>
                                                    @can('update', $tenant)
                                                    <li><a class="dropdown-item" href="{{ route('tenants.edit', $tenant) }}">Edit</a></li>
                                                    @endcan
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="text-center">
                                            <i class="fas fa-building text-muted" style="font-size: 3rem;"></i>
                                            <h6 class="mt-3 text-muted">No organizations yet</h6>
                                            <p class="text-muted">Create or join an organization to start managing projects and collaborating with your team.</p>
                                            <a href="{{ route('tenants.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus me-2"></i>Create Your First Organization
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
