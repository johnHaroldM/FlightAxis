@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary mb-0">Task Management</h2>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle me-2"></i>Add New Task
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3">Title</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Assigned To</th>
                            <th>Invoices</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tasks as $task)
                            <tr>
                                <td class="px-3 fw-medium">{{ $task->title }}</td>
                                <td>{{ Str::limit($task->description, 50) }}</td>
                                <td>
                                    @switch($task->status)
                                        @case('Pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                            @break
                                        @case('In Progress')
                                            <span class="badge bg-info">In Progress</span>
                                            @break
                                        @case('Completed')
                                            <span class="badge bg-success">Completed</span>
                                            @break
                                        @default
                                            <span class="badge bg-secondary">{{ $task->status }}</span>
                                    @endswitch
                                </td>
                                <td>
                                    @if($task->assignee)
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle bg-primary text-white me-2">
                                                {{ substr($task->assignee->name, 0, 1) }}
                                            </div>
                                            {{ $task->assignee->name }}
                                        </div>
                                    @else
                                        <span class="text-muted">Not Assigned</span>
                                    @endif
                                </td>
                                <td>
                                    @forelse ($task->invoices as $invoice)
                                        <a href="{{ route('invoices.show', $invoice->id) }}" class="badge bg-light text-dark text-decoration-none">
                                            #{{ $invoice->invoice_no }}
                                        </a>
                                    @empty
                                        <span class="text-muted">No invoices</span>
                                    @endforelse
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-outline-warning" title="Edit Task">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                    onclick="return confirm('Are you sure you want to delete this task?')" title="Delete Task">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <div>
                                        <i class="fas fa-tasks fa-3x mb-3"></i>
                                        <p>No tasks found. Create your first task to get started!</p>
                                        <a href="{{ route('tasks.create') }}" class="btn btn-sm btn-primary">
                                            Add New Task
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
    
    @if($tasks->count() > 0)
    <div class="d-flex justify-content-end mt-3">
        {{ $tasks->links() }}
    </div>
    @endif
</div>

<style>
.avatar-circle {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}
</style>
@endsection