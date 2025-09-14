@extends('layouts.user_type.auth')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">{{ $project->name }} - Kanban Board</h6>
                            <p class="text-sm text-muted mb-0">{{ $project->code }}</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary btn-sm" onclick="openCreateTaskModal()">
                                <i class="fas fa-plus me-1"></i> Add Task
                            </button>
                            <a href="{{ route('projects.show', $project) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-info-circle me-1"></i> Project Details
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Kanban Board -->
                    <div class="row" id="kanban-board">
                        <!-- To Do Column -->
                        <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                            <div class="card h-100">
                                <div class="card-header bg-gradient-secondary text-white">
                                    <h6 class="mb-0">To Do</h6>
                                    <span class="badge badge-light text-dark" id="todo-count">0</span>
                                </div>
                                <div class="card-body p-2" id="todo-column" data-status="todo">
                                    <!-- Tasks will be loaded here -->
                                </div>
                            </div>
                        </div>

                        <!-- In Progress Column -->
                        <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                            <div class="card h-100">
                                <div class="card-header bg-gradient-info text-white">
                                    <h6 class="mb-0">In Progress</h6>
                                    <span class="badge badge-light text-dark" id="in-progress-count">0</span>
                                </div>
                                <div class="card-body p-2" id="in-progress-column" data-status="in_progress">
                                    <!-- Tasks will be loaded here -->
                                </div>
                            </div>
                        </div>

                        <!-- Blocked Column -->
                        <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                            <div class="card h-100">
                                <div class="card-header bg-gradient-danger text-white">
                                    <h6 class="mb-0">Blocked</h6>
                                    <span class="badge badge-light text-dark" id="blocked-count">0</span>
                                </div>
                                <div class="card-body p-2" id="blocked-column" data-status="blocked">
                                    <!-- Tasks will be loaded here -->
                                </div>
                            </div>
                        </div>

                        <!-- Review Column -->
                        <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                            <div class="card h-100">
                                <div class="card-header bg-gradient-warning text-white">
                                    <h6 class="mb-0">Review</h6>
                                    <span class="badge badge-light text-dark" id="review-count">0</span>
                                </div>
                                <div class="card-body p-2" id="review-column" data-status="review">
                                    <!-- Tasks will be loaded here -->
                                </div>
                            </div>
                        </div>

                        <!-- Done Column -->
                        <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                            <div class="card h-100">
                                <div class="card-header bg-gradient-success text-white">
                                    <h6 class="mb-0">Done</h6>
                                    <span class="badge badge-light text-dark" id="done-count">0</span>
                                </div>
                                <div class="card-body p-2" id="done-column" data-status="done">
                                    <!-- Tasks will be loaded here -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create Task Modal -->
<div class="modal fade" id="createTaskModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createTaskForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="taskTitle" class="form-control-label">Title</label>
                                <input type="text" class="form-control" id="taskTitle" name="title" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="taskPriority" class="form-control-label">Priority</label>
                                <select class="form-control" id="taskPriority" name="priority">
                                    <option value="low">Low</option>
                                    <option value="medium" selected>Medium</option>
                                    <option value="high">High</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="taskDescription" class="form-control-label">Description</label>
                        <textarea class="form-control" id="taskDescription" name="description" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="taskAssignee" class="form-control-label">Assignee</label>
                                <select class="form-control" id="taskAssignee" name="assignee_id">
                                    <option value="">Unassigned</option>
                                    @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="taskDueDate" class="form-control-label">Due Date</label>
                                <input type="date" class="form-control" id="taskDueDate" name="due_date">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Task</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Task Detail Modal -->
<div class="modal fade" id="taskDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="taskDetailTitle">Task Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="taskDetailBody">
                <!-- Task details will be loaded here -->
            </div>
        </div>
    </div>
</div>
@endsection

@push('dashboard')
<script>
let currentProject = @json($project);
let currentUser = @json(auth()->user());

// Initialize Kanban board
document.addEventListener('DOMContentLoaded', function() {
    loadKanbanBoard();
    setupDragAndDrop();
});

function loadKanbanBoard() {
    fetch(`/api/projects/${currentProject.id}/kanban`, {
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        credentials: 'same-origin'
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        updateKanbanColumns(data);
    })
    .catch(error => {
        console.error('Error loading kanban board:', error);
        // Fallback: load tasks from server-side
        loadTasksFromServer();
    });
}

function updateKanbanColumns(data) {
    const statuses = ['todo', 'in_progress', 'blocked', 'review', 'done'];
    
    statuses.forEach(status => {
        const column = document.getElementById(`${status.replace('_', '-')}-column`);
        const countElement = document.getElementById(`${status.replace('_', '-')}-count`);
        
        if (column && countElement) {
            column.innerHTML = '';
            const tasks = data[status] || [];
            countElement.textContent = tasks.length;
            
            tasks.forEach(task => {
                const taskElement = createTaskElement(task);
                column.appendChild(taskElement);
            });
        }
    });
}

function createTaskElement(task) {
    const taskDiv = document.createElement('div');
    taskDiv.className = 'card mb-2 task-card';
    taskDiv.draggable = true;
    taskDiv.dataset.taskId = task.id;
    taskDiv.dataset.status = task.status;
    
    const priorityColors = {
        'low': 'success',
        'medium': 'info',
        'high': 'warning',
        'urgent': 'danger'
    };
    
    taskDiv.innerHTML = `
        <div class="card-body p-2">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h6 class="card-title mb-0 text-sm">${task.title}</h6>
                <span class="badge badge-sm bg-gradient-${priorityColors[task.priority]}">${task.priority}</span>
            </div>
            ${task.description ? `<p class="card-text text-xs text-muted mb-2">${task.description.substring(0, 100)}${task.description.length > 100 ? '...' : ''}</p>` : ''}
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    ${task.assignee ? `<img src="https://ui-avatars.com/api/?name=${task.assignee.name}&background=random" class="avatar avatar-xs me-1" alt="${task.assignee.name}">` : ''}
                    <small class="text-muted">#${task.id}</small>
                </div>
                ${task.due_date ? `<small class="text-muted">${new Date(task.due_date).toLocaleDateString()}</small>` : ''}
            </div>
        </div>
    `;
    
    taskDiv.addEventListener('click', () => showTaskDetail(task.id));
    
    return taskDiv;
}

function setupDragAndDrop() {
    const columns = document.querySelectorAll('[data-status]');
    
    columns.forEach(column => {
        column.addEventListener('dragover', handleDragOver);
        column.addEventListener('drop', handleDrop);
    });
    
    document.addEventListener('dragstart', handleDragStart);
}

function handleDragStart(e) {
    if (e.target.classList.contains('task-card')) {
        e.target.style.opacity = '0.5';
        e.dataTransfer.setData('text/plain', e.target.dataset.taskId);
    }
}

function handleDragOver(e) {
    e.preventDefault();
    e.dataTransfer.dropEffect = 'move';
}

function handleDrop(e) {
    e.preventDefault();
    const taskId = e.dataTransfer.getData('text/plain');
    const newStatus = e.currentTarget.dataset.status;
    
    const taskElement = document.querySelector(`[data-task-id="${taskId}"]`);
    if (taskElement && taskElement.dataset.status !== newStatus) {
        moveTask(taskId, newStatus, e.currentTarget);
    }
    
    // Reset opacity
    document.querySelectorAll('.task-card').forEach(card => {
        card.style.opacity = '1';
    });
}

function moveTask(taskId, newStatus, targetColumn) {
    const order = targetColumn.children.length;
    
    fetch(`/api/tasks/${taskId}/move`, {
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        credentials: 'same-origin',
        body: JSON.stringify({
            status: newStatus,
            order: order
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        loadKanbanBoard(); // Reload the board
    })
    .catch(error => {
        console.error('Error moving task:', error);
        loadKanbanBoard(); // Reload to reset state
    });
}

function openCreateTaskModal() {
    const modal = new bootstrap.Modal(document.getElementById('createTaskModal'));
    modal.show();
}

function showTaskDetail(taskId) {
    fetch(`/api/tasks/${taskId}`, {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        credentials: 'same-origin'
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(task => {
        document.getElementById('taskDetailTitle').textContent = task.title;
        document.getElementById('taskDetailBody').innerHTML = `
            <div class="row">
                <div class="col-md-8">
                    <h6>Description</h6>
                    <p>${task.description || 'No description provided'}</p>
                    
                    <h6>Comments</h6>
                    <div id="comments-list">
                        ${task.comments ? task.comments.map(comment => `
                            <div class="d-flex mb-3">
                                <img src="https://ui-avatars.com/api/?name=${comment.user.name}&background=random" class="avatar avatar-sm me-2" alt="${comment.user.name}">
                                <div>
                                    <h6 class="mb-1">${comment.user.name}</h6>
                                    <p class="mb-0">${comment.body}</p>
                                    <small class="text-muted">${new Date(comment.created_at).toLocaleString()}</small>
                                </div>
                            </div>
                        `).join('') : '<p class="text-muted">No comments yet</p>'}
                    </div>
                </div>
                <div class="col-md-4">
                    <h6>Details</h6>
                    <ul class="list-unstyled">
                        <li><strong>Status:</strong> <span class="badge bg-gradient-info">${task.status}</span></li>
                        <li><strong>Priority:</strong> <span class="badge bg-gradient-warning">${task.priority}</span></li>
                        <li><strong>Assignee:</strong> ${task.assignee ? task.assignee.name : 'Unassigned'}</li>
                        <li><strong>Due Date:</strong> ${task.due_date ? new Date(task.due_date).toLocaleDateString() : 'Not set'}</li>
                    </ul>
                </div>
            </div>
        `;
        
        const modal = new bootstrap.Modal(document.getElementById('taskDetailModal'));
        modal.show();
    })
    .catch(error => {
        console.error('Error loading task details:', error);
    });
}

// Handle create task form
document.getElementById('createTaskForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const taskData = {
        project_id: currentProject.id,
        title: formData.get('title'),
        description: formData.get('description'),
        priority: formData.get('priority'),
        assignee_id: formData.get('assignee_id') || null,
        due_date: formData.get('due_date') || null,
        status: 'todo'
    };
    
    fetch('/api/tasks', {
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        credentials: 'same-origin',
        body: JSON.stringify(taskData)
    })
    .then(response => response.json())
    .then(data => {
        bootstrap.Modal.getInstance(document.getElementById('createTaskModal')).hide();
        this.reset();
        loadKanbanBoard();
    })
    .catch(error => {
        console.error('Error creating task:', error);
    });
});

// Fallback function to load tasks from server-side
function loadTasksFromServer() {
    // This would be a server-side rendered version if API fails
    console.log('Loading tasks from server-side fallback...');
    // For now, just show empty columns
    const statuses = ['todo', 'in_progress', 'blocked', 'review', 'done'];
    statuses.forEach(status => {
        const column = document.getElementById(`${status.replace('_', '-')}-column`);
        const countElement = document.getElementById(`${status.replace('_', '-')}-count`);
        
        if (column && countElement) {
            column.innerHTML = '<p class="text-muted text-center">Unable to load tasks</p>';
            countElement.textContent = '0';
        }
    });
}
</script>
@endpush
