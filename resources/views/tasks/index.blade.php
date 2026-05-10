@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <!-- PeakList Header -->
        <div class="card-header text-white" style="background: linear-gradient(135deg, #0d6efd, #6610f2);">
            <h3 class="mb-0">🌟 PeakList</h3>
            <p class="mb-0 opacity-75">Your To-Do Tasks</p>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Statistics -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card text-center bg-light">
                        <div class="card-body">
                            <h5>Total Tasks</h5>
                            <h3>{{ $total ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center bg-warning">
                        <div class="card-body">
                            <h5>Pending</h5>
                            <h3>{{ $pending ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center bg-primary text-white">
                        <div class="card-body">
                            <h5>In Progress</h5>
                            <h3>{{ $inProgress ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center bg-success text-white">
                        <div class="card-body">
                            <h5>Completed</h5>
                            <h3>{{ $completed ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search & Filter -->
            <div class="row mb-3">
                <div class="col-md-8">
                    <form method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control me-2" 
                               placeholder="Search tasks..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary">Search</button>
                    </form>
                </div>
                <div class="col-md-4">
                    <form method="GET">
                        <select name="status" class="form-control" onchange="this.form.submit()">
                            <option value="">All Tasks</option>
                            <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="In Progress" {{ request('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </form>
                </div>
            </div>

            <div class="row">
                <!-- Add New Task -->
                <div class="col-md-4 mb-4">
                    <h5>Add New Task</h5>
                    <form action="{{ route('tasks.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <input type="text" name="title" class="form-control" placeholder="Task Title" required>
                        </div>
                        <div class="mb-3">
                            <textarea name="description" class="form-control" rows="3" placeholder="Description (optional)"></textarea>
                        </div>
                        <div class="mb-3">
                            <input type="date" name="due_date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <select name="priority" class="form-control" required>
                                <option value="Low">Low</option>
                                <option value="Medium" selected>Medium</option>
                                <option value="High">High</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Add Task</button>
                    </form>
                </div>

                <!-- Tasks List -->
                <div class="col-md-8">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Due Date</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tasks as $task)
                            <tr class="{{ $task->due_date < now()->format('Y-m-d') && $task->status != 'Completed' ? 'table-danger' : '' }}">
                                <td><strong>{{ $task->title }}</strong></td>
                                <td>{{ Str::limit($task->description, 60) }}</td>
                                <td>{{ \Carbon\Carbon::parse($task->due_date)->format('d M Y') }}</td>
                                <td>
                                    <span class="badge bg-{{ $task->priority == 'High' ? 'danger' : ($task->priority == 'Medium' ? 'warning' : 'info') }}">
                                        {{ $task->priority }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $task->status == 'Completed' ? 'success' : ($task->status == 'In Progress' ? 'primary' : 'secondary') }}">
                                        {{ $task->status }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-warning mb-1">Edit</a>
                                    
                                    @if($task->status != 'Completed')
                                        <form action="{{ route('tasks.update', $task) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="title" value="{{ $task->title }}">
                                            <input type="hidden" name="description" value="{{ $task->description }}">
                                            <input type="hidden" name="due_date" value="{{ $task->due_date }}">
                                            <input type="hidden" name="priority" value="{{ $task->priority }}">
                                            <input type="hidden" name="status" value="Completed">
                                            <button type="submit" class="btn btn-sm btn-success mb-1"
                                                    onclick="return confirm('Mark as Completed?')">
                                                ✓ Done
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                onclick="return confirm('Delete this task?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">No tasks found. Add a new one!</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection