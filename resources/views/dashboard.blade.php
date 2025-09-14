@extends('layouts.user_type.auth')

@section('content')

  <div class="row">
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Projects</p>
                <h5 class="font-weight-bolder mb-0">
                  {{ $projectsCount ?? 0 }}
                  <span class="text-success text-sm font-weight-bolder">+{{ $newProjectsThisMonth ?? 0 }}</span>
                </h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                <i class="fas fa-folder-open text-lg opacity-10" aria-hidden="true"></i>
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
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Active Tasks</p>
                <h5 class="font-weight-bolder mb-0">
                  {{ $activeTasksCount ?? 0 }}
                  <span class="text-info text-sm font-weight-bolder">+{{ $completedTasksToday ?? 0 }}</span>
                </h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-success shadow text-center border-radius-md">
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
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Team Members</p>
                <h5 class="font-weight-bolder mb-0">
                  {{ $teamMembersCount ?? 0 }}
                  <span class="text-warning text-sm font-weight-bolder">+{{ $newMembersThisWeek ?? 0 }}</span>
                </h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-info shadow text-center border-radius-md">
                <i class="fas fa-users text-lg opacity-10" aria-hidden="true"></i>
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
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Completed Tasks</p>
                <h5 class="font-weight-bolder mb-0">
                  {{ $completedTasksCount ?? 0 }}
                  <span class="text-success text-sm font-weight-bolder">+{{ $completionRate ?? 0 }}%</span>
                </h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">
                <i class="fas fa-check-circle text-lg opacity-10" aria-hidden="true"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="row mt-4">
    <div class="col-lg-7 mb-lg-0 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-lg-6">
              <div class="d-flex flex-column h-100">
                <p class="mb-1 pt-2 text-bold">Welcome to Project Management</p>
                <h5 class="font-weight-bolder">Manage Your Projects Efficiently</h5>
                <p class="mb-5">Track progress, assign tasks, and collaborate with your team in one centralized platform.</p>
                <a class="text-body text-sm font-weight-bold mb-0 icon-move-right mt-auto" href="{{ route('projects.index') }}">
                  View Projects
                  <i class="fas fa-arrow-right text-sm ms-1" aria-hidden="true"></i>
                </a>
              </div>
            </div>
            <div class="col-lg-5 ms-auto text-center mt-5 mt-lg-0">
              <div class="bg-gradient-primary border-radius-lg h-100">
                <img src="{{ asset('assets/img/shapes/waves-white.svg') }}" class="position-absolute h-100 w-50 top-0 d-lg-block d-none" alt="waves">
                <div class="position-relative d-flex align-items-center justify-content-center h-100">
                  <i class="fas fa-project-diagram text-white" style="font-size: 4rem; opacity: 0.8;"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="card h-100 p-3">
        <div class="overflow-hidden position-relative border-radius-lg bg-cover h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
          <span class="mask bg-gradient-dark"></span>
          <div class="card-body position-relative z-index-1 d-flex flex-column h-100 p-3">
            <h5 class="text-white font-weight-bolder mb-4 pt-2">Quick Actions</h5>
            <div class="d-flex flex-column gap-3">
              <a href="{{ route('projects.create') }}" class="btn btn-white btn-sm">
                <i class="fas fa-plus me-2"></i>Create New Project
              </a>
              <a href="{{ route('tenants.index') }}" class="btn btn-outline-white btn-sm">
                <i class="fas fa-building me-2"></i>Manage Organizations
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="row mt-4">
    <div class="col-lg-8 col-md-6 mb-md-0 mb-4">
      <div class="card">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-lg-6 col-7">
              <h6>Recent Projects</h6>
              <p class="text-sm mb-0">
                <i class="fa fa-check text-info" aria-hidden="true"></i>
                <span class="font-weight-bold ms-1">{{ $recentProjectsCount ?? 0 }} active</span> projects
              </p>
            </div>
            <div class="col-lg-6 col-5 my-auto text-end">
              <a href="{{ route('projects.index') }}" class="btn btn-primary btn-sm">
                View All
              </a>
            </div>
          </div>
        </div>
        <div class="card-body px-0 pb-2">
          <div class="table-responsive">
            <table class="table align-items-center mb-0">
              <thead>
                <tr>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Project</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Progress</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Due Date</th>
                </tr>
              </thead>
              <tbody>
                @forelse($recentProjects ?? [] as $project)
                <tr>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div class="d-flex flex-column justify-content-center">
                        <h6 class="mb-0 text-sm">{{ $project->name }}</h6>
                        <p class="text-xs text-secondary mb-0">{{ Str::limit($project->description, 50) }}</p>
                      </div>
                    </div>
                  </td>
                  <td>
                    <span class="badge badge-sm bg-gradient-{{ $project->status === 'active' ? 'success' : ($project->status === 'completed' ? 'info' : 'warning') }}">
                      {{ ucfirst($project->status) }}
                    </span>
                  </td>
                  <td class="align-middle text-center text-sm">
                    <div class="progress-wrapper w-75 mx-auto">
                      <div class="progress-info">
                        <div class="progress-percentage">
                          <span class="text-xs font-weight-bold">{{ $project->progress ?? 0 }}%</span>
                        </div>
                      </div>
                      <div class="progress">
                        <div class="progress-bar bg-gradient-info" style="width: {{ $project->progress ?? 0 }}%" role="progressbar" aria-valuenow="{{ $project->progress ?? 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
                      </div>
                    </div>
                  </td>
                  <td class="align-middle text-center">
                    <span class="text-secondary text-xs font-weight-bold">
                      {{ $project->due_date ? \Carbon\Carbon::parse($project->due_date)->format('M d, Y') : 'No due date' }}
                    </span>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="4" class="text-center py-4">
                    <p class="text-muted">No projects found. <a href="{{ route('projects.create') }}">Create your first project</a></p>
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-6">
      <div class="card h-100">
        <div class="card-header pb-0">
          <h6>Recent Activity</h6>
          <p class="text-sm">
            <i class="fa fa-clock text-info" aria-hidden="true"></i>
            <span class="font-weight-bold">Latest updates</span>
          </p>
        </div>
        <div class="card-body p-3">
          <div class="timeline timeline-one-side">
            @forelse($recentActivities ?? [] as $activity)
            <div class="timeline-block mb-3">
              <span class="timeline-step">
                <i class="fas fa-{{ $activity->icon ?? 'bell' }} text-{{ $activity->color ?? 'info' }} text-gradient"></i>
              </span>
              <div class="timeline-content">
                <h6 class="text-dark text-sm font-weight-bold mb-0">{{ $activity->title }}</h6>
                <p class="text-secondary font-weight-bold text-xs mt-1 mb-0">{{ $activity->created_at->diffForHumans() }}</p>
              </div>
            </div>
            @empty
            <div class="timeline-block mb-3">
              <span class="timeline-step">
                <i class="fas fa-info-circle text-info text-gradient"></i>
              </span>
              <div class="timeline-content">
                <h6 class="text-dark text-sm font-weight-bold mb-0">Welcome to Project Management</h6>
                <p class="text-secondary font-weight-bold text-xs mt-1 mb-0">Start by creating your first project</p>
              </div>
            </div>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </div>

@endsection

@push('dashboard')
  <script>
    // Dashboard specific JavaScript can be added here
    console.log('Project Management Dashboard loaded');
  </script>
@endpush