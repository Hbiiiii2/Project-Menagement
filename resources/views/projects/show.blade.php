@extends('layouts.user_type.auth')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <!-- Project Header -->
                <div class="card mb-4">
                    <div class="card-header pb-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">{{ $project->name }}</h6>
                                <p class="text-sm text-secondary mb-0">{{ $project->code }}</p>
                            </div>
                            <div class="d-flex gap-2">
                                @can('update', $project)
                                    <a href="{{ route('projects.edit', $project) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </a>
                                @endcan
                                <a href="{{ route('projects.board', $project) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-columns me-1"></i> Board
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @if ($project->description)
                            <p class="text-sm">{{ $project->description }}</p>
                        @endif

                        <div class="row mt-3">
                            <div class="col-md-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-user text-primary me-2"></i>
                                    <div>
                                        <p class="text-xs mb-0 text-secondary">Owner</p>
                                        <p class="text-sm font-weight-bold mb-0">{{ $project->owner->name }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-calendar text-info me-2"></i>
                                    <div>
                                        <p class="text-xs mb-0 text-secondary">Start Date</p>
                                        <p class="text-sm font-weight-bold mb-0">
                                            {{ $project->start_date ? $project->start_date->format('M d, Y') : 'Not set' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-flag text-warning me-2"></i>
                                    <div>
                                        <p class="text-xs mb-0 text-secondary">Due Date</p>
                                        <p class="text-sm font-weight-bold mb-0">
                                            {{ $project->due_date ? $project->due_date->format('M d, Y') : 'Not set' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="d-flex align-items-center">
                                    <i
                                        class="fas fa-circle text-{{ $project->status === 'active' ? 'success' : 'secondary' }} me-2"></i>
                                    <div>
                                        <p class="text-xs mb-0 text-secondary">Status</p>
                                        <p class="text-sm font-weight-bold mb-0 text-capitalize">{{ $project->status }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                        <div class="card">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8">
                                        <div class="numbers">
                                            <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Tasks</p>
                                            <h5 class="font-weight-bolder mb-0">
                                                {{ $project->tasks->count() }}
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div
                                            class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                            <i class="fas fa-tasks text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                        <div class="card">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8">
                                        <div class="numbers">
                                            <p class="text-sm mb-0 text-capitalize font-weight-bold">Completed</p>
                                            <h5 class="font-weight-bolder mb-0">
                                                {{ $taskCounts['done'] ?? 0 }}
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div
                                            class="icon icon-shape bg-gradient-success shadow text-center border-radius-md">
                                            <i class="fas fa-check-circle text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                        <div class="card">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8">
                                        <div class="numbers">
                                            <p class="text-sm mb-0 text-capitalize font-weight-bold">In Progress</p>
                                            <h5 class="font-weight-bolder mb-0">
                                                {{ $taskCounts['in_progress'] ?? 0 }}
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div class="icon icon-shape bg-gradient-info shadow text-center border-radius-md">
                                            <i class="fas fa-play-circle text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6">
                        <div class="card">
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-8">
                                        <div class="numbers">
                                            <p class="text-sm mb-0 text-capitalize font-weight-bold">Team Members</p>
                                            <h5 class="font-weight-bolder mb-0">
                                                {{ $project->members->count() }}
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <div
                                            class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">
                                            <i class="fas fa-users text-lg opacity-10" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Recent Tasks -->
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header pb-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6>Recent Tasks</h6>
                                    <a href="{{ route('projects.board', $project) }}"
                                        class="btn btn-outline-primary btn-sm">
                                        View All
                                    </a>
                                </div>
                            </div>
                            <div class="card-body px-0 pt-0 pb-2">
                                @if ($project->tasks->count() > 0)
                                    <div class="table-responsive p-0">
                                        <table class="table align-items-center mb-0">
                                            <thead>
                                                <tr>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                        Task</th>
                                                    <th
                                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                        Assignee</th>
                                                    <th
                                                        class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                        Status</th>
                                                    <th
                                                        class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                        Due Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($project->tasks->take(10) as $task)
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex px-2 py-1">
                                                                <div class="d-flex flex-column justify-content-center">
                                                                    <h6 class="mb-0 text-sm">{{ $task->title }}</h6>
                                                                    @if ($task->description)
                                                                        <p class="text-xs text-secondary mb-0">
                                                                            {{ Str::limit($task->description, 50) }}</p>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                @if ($task->assignee)
                                                                    <div class="avatar avatar-sm me-3">
                                                                        <img src="{{ asset('assets/img/team-2.jpg') }}"
                                                                            alt="avatar" class="rounded-circle">
                                                                    </div>
                                                                    <div class="d-flex flex-column justify-content-center">
                                                                        <h6 class="mb-0 text-sm">
                                                                            {{ $task->assignee->name }}</h6>
                                                                    </div>
                                                                @else
                                                                    <span class="text-xs text-secondary">Unassigned</span>
                                                                @endif
                                                            </div>
                                                        </td>
                                                        <td class="align-middle text-center text-sm">
                                                            <span
                                                                class="badge badge-sm bg-gradient-{{ $task->status === 'done' ? 'success' : ($task->status === 'in_progress' ? 'info' : 'secondary') }}">
                                                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                                            </span>
                                                        </td>
                                                        <td class="align-middle text-center">
                                                            <span class="text-secondary text-xs font-weight-bold">
                                                                {{ $task->due_date ? $task->due_date->format('M d, Y') : 'No due date' }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="fas fa-tasks text-secondary" style="font-size: 3rem; opacity: 0.3;"></i>
                                        <p class="text-secondary mt-2">No tasks yet</p>
                                        <a href="{{ route('projects.board', $project) }}" class="btn btn-primary btn-sm">
                                            Create First Task
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Team Members & Sprints -->
                    <div class="col-lg-4">
                        <!-- Team Members -->
                        <div class="card mb-4">
                            <div class="card-header pb-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6>Team Members</h6>
                                    @can('update', $project)
                                        <button class="btn btn-outline-primary btn-sm" onclick="openAddMemberModal()">
                                            <i class="fas fa-plus me-1"></i> Add
                                        </button>
                                    @endcan
                                </div>
                            </div>
                            <div class="card-body px-0 pt-0 pb-2">
                                @if ($project->members->count() > 0)
                                    @foreach ($project->members as $member)
                                        <div class="d-flex align-items-center px-3 py-2">
                                            <div class="avatar avatar-sm me-3">
                                                <img src="{{ asset('assets/img/team-2.jpg') }}" alt="avatar"
                                                    class="rounded-circle">
                                            </div>
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">{{ $member->name }}</h6>
                                                <p class="text-xs text-secondary mb-0">{{ $member->email }}</p>
                                            </div>
                                            <div class="ms-auto">
                                                @if ($member->id === $project->owner_id)
                                                    <span class="badge badge-sm bg-gradient-primary">Owner</span>
                                                @else
                                                    <span
                                                        class="badge badge-sm bg-gradient-secondary">{{ $member->pivot->role ?? 'Member' }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="text-center py-3">
                                        <i class="fas fa-users text-secondary" style="font-size: 2rem; opacity: 0.3;"></i>
                                        <p class="text-secondary mt-2 text-sm">No team members</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Sprints -->
                        <div class="card">
                            <div class="card-header pb-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6>Sprints</h6>
                                    @can('update', $project)
                                        <button class="btn btn-outline-primary btn-sm" onclick="openAddSprintModal()">
                                            <i class="fas fa-plus me-1"></i> Add
                                        </button>
                                    @endcan
                                </div>
                            </div>
                            <div class="card-body px-0 pt-0 pb-2">
                                @if ($project->sprints->count() > 0)
                                    @foreach ($project->sprints->take(5) as $sprint)
                                        <div class="d-flex align-items-center px-3 py-2">
                                            <div
                                                class="icon icon-shape icon-sm bg-gradient-info shadow text-center border-radius-md me-3">
                                                <i class="fas fa-flag text-white text-sm opacity-10"
                                                    aria-hidden="true"></i>
                                            </div>
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">{{ $sprint->name }}</h6>
                                                <p class="text-xs text-secondary mb-0">
                                                    {{ $sprint->start_date ? $sprint->start_date->format('M d') : 'No start date' }}
                                                    -
                                                    {{ $sprint->end_date ? $sprint->end_date->format('M d') : 'No end date' }}
                                                </p>
                                            </div>
                                            <div class="ms-auto">
                                                <span
                                                    class="badge badge-sm bg-gradient-{{ $sprint->status === 'active' ? 'success' : 'secondary' }}">
                                                    {{ ucfirst($sprint->status) }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="text-center py-3">
                                        <i class="fas fa-flag text-secondary" style="font-size: 2rem; opacity: 0.3;"></i>
                                        <p class="text-secondary mt-2 text-sm">No sprints</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </div>
</div>

<!-- Add Team Member Modal -->
<div class="modal fade" id="addMemberModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Team Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addMemberForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="memberEmail" class="form-control-label">Email Address</label>
                        <input type="email" class="form-control" id="memberEmail" name="email" required>
                        <small class="text-muted">Enter the email address of the user you want to add to this project.</small>
                    </div>
                    <div class="form-group">
                        <label for="memberRole" class="form-control-label">Role</label>
                        <select class="form-control" id="memberRole" name="role" required>
                            <option value="member">Member</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Member</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Sprint Modal -->
<div class="modal fade" id="addSprintModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Sprint</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addSprintForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="sprintName" class="form-control-label">Sprint Name</label>
                        <input type="text" class="form-control" id="sprintName" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="sprintGoal" class="form-control-label">Sprint Goal</label>
                        <textarea class="form-control" id="sprintGoal" name="goal" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="sprintStartDate" class="form-control-label">Start Date</label>
                                <input type="date" class="form-control" id="sprintStartDate" name="start_date" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="sprintEndDate" class="form-control-label">End Date</label>
                                <input type="date" class="form-control" id="sprintEndDate" name="end_date" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Sprint</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('dashboard')
<script>
let currentProject = @json($project);

// Add Team Member functionality
function openAddMemberModal() {
    const modal = new bootstrap.Modal(document.getElementById('addMemberModal'));
    modal.show();
}

// Add Sprint functionality
function openAddSprintModal() {
    const modal = new bootstrap.Modal(document.getElementById('addSprintModal'));
    modal.show();
}

// Handle add member form
document.getElementById('addMemberForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const memberData = {
        email: formData.get('email'),
        role: formData.get('role')
    };
    
    fetch(`/api/projects/${currentProject.id}/members`, {
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        credentials: 'same-origin',
        body: JSON.stringify(memberData)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        bootstrap.Modal.getInstance(document.getElementById('addMemberModal')).hide();
        this.reset();
        // Reload the page to show new member
        location.reload();
    })
    .catch(error => {
        console.error('Error adding member:', error);
        alert('Error adding member. Please try again.');
    });
});

// Handle add sprint form
document.getElementById('addSprintForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const sprintData = {
        project_id: currentProject.id,
        name: formData.get('name'),
        goal: formData.get('goal'),
        start_date: formData.get('start_date'),
        end_date: formData.get('end_date'),
        status: 'planning'
    };
    
    fetch('/api/sprints', {
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        credentials: 'same-origin',
        body: JSON.stringify(sprintData)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        bootstrap.Modal.getInstance(document.getElementById('addSprintModal')).hide();
        this.reset();
        // Reload the page to show new sprint
        location.reload();
    })
    .catch(error => {
        console.error('Error creating sprint:', error);
        alert('Error creating sprint. Please try again.');
    });
});
</script>
@endpush
