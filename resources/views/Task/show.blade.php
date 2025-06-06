@extends('layouts.app')
@section('content')
<div class="page-container">
    <!-- Breadcrumb -->
    <div class="breadcrumb-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-custom">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}" class="text-decoration-none">
                            <i class="fas fa-home me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('tasks.index') }}" class="text-decoration-none">Tasks</a>
                    </li>
                    <li class="breadcrumb-item active">{{ Str::limit($task->title, 30) }}</li>
                </ol>
            </nav>
            
            <div class="d-flex align-items-center justify-content-between mt-2">
                <div>
                    <h1 class="h4 mb-0 fw-bold text-dark">Task Management</h1>
                    <p class="text-muted mb-0 small">Detailed view and management options</p>
                </div>
                <a href="{{ route('tasks.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i>
                    Back to Tasks
                </a>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Task Header -->
        <div class="task-header-section">
            <div class="task-header-gradient">
                <div class="task-header-content">
                    <h1 class="task-title">{{ $task->title }}</h1>
                    <div class="task-meta">
                        <div class="status-badge-modern 
                            @if($task->status === 'Completed') status-completed
                            @elseif($task->status === 'In Progress') status-progress
                            @elseif($task->status === 'Pending') status-pending
                            @else status-cancelled @endif">
                            <i class="fas fa-circle" style="font-size: 0.5rem;"></i>
                            {{ $task->status }}
                        </div>
                        <div class="task-date">
                            <i class="fas fa-calendar-plus"></i>
                            Created {{ $task->created_at->format('M j, Y') }}
                        </div>
                        @if($task->updated_at->ne($task->created_at))
                        <div class="task-date">
                            <i class="fas fa-clock"></i>
                            Updated {{ $task->updated_at->diffForHumans() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="content-section">
            <!-- Description Card -->
            <div class="card-modern">
                <div class="card-header-modern">
                    <h2 class="card-title-modern">
                        <i class="fas fa-align-left card-icon"></i>
                        Description
                    </h2>
                </div>
                <div class="card-body-modern">
                    @if($task->description)
                        <p class="description-content">{{ $task->description }}</p>
                    @else
                        <div class="no-description">
                            <i class="fas fa-file-alt fa-2x mb-3 text-muted"></i>
                            <p class="mb-0">No description has been added to this task yet.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Task Information Card -->
            <div class="card-modern">
                <div class="card-header-modern">
                    <h2 class="card-title-modern">
                        <i class="fas fa-info-circle card-icon"></i>
                        Task Information
                    </h2>
                </div>
                <div class="card-body-modern">
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-flag"></i>
                                Status
                            </div>
                            <div class="info-value">{{ $task->status }}</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-user-plus"></i>
                                Created By
                            </div>
                            <div class="info-value">{{ $task->creator->name ?? 'System' }}</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-user-check"></i>
                                Assigned To
                            </div>
                            <div class="info-value">
                                @if($task->assigned_to)
                                    {{ $task->assignee->name }}
                                @else
                                    <span class="warning">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        Unassigned
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-calendar-plus"></i>
                                Created
                            </div>
                            <div class="info-value">{{ $task->created_at->format('M j, Y g:i A') }}</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-clock"></i>
                                Last Updated
                            </div>
                            <div class="info-value">{{ $task->updated_at->format('M j, Y g:i A') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Invoices Card -->
            @if($task->invoices && $task->invoices->count() > 0)
            <div class="card-modern">
                <div class="card-header-modern">
                    <h2 class="card-title-modern">
                        <i class="fas fa-file-invoice-dollar card-icon"></i>
                        Related Invoices
                        <span class="badge bg-primary ms-2">{{ $task->invoices->count() }}</span>
                    </h2>
                </div>
                <div class="card-body-modern">
                    <div class="invoice-list">
                        @foreach($task->invoices as $invoice)
                        <div class="invoice-card">
                            <div class="invoice-header">
                                <div>
                                    <h3 class="invoice-title">
                                        <i class="fas fa-receipt text-primary"></i>
                                        Invoice #{{ str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}
                                    </h3>
                                    <div class="invoice-meta">
                                        <i class="fas fa-calendar"></i>
                                        {{ $invoice->created_at->format('M j, Y') }}
                                    </div>
                                </div>
                                <div class="invoice-amount">
                                    ${{ number_format($invoice->amount, 2) }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Actions Card -->
            <div class="action-section">
                <div class="card-modern">
                    <div class="card-header-modern">
                        <h2 class="card-title-modern">
                            <i class="fas fa-cogs card-icon"></i>
                            Quick Actions
                        </h2>
                    </div>
                    <div class="card-body-modern">
                        <div class="action-grid">
                            <a href="{{ route('create.modal.invoice', $task->id) }}" class="btn-modern btn-primary-modern">
                                <i class="fas fa-edit"></i>
                                Edit Task
                            </a>

                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" 
                                  onsubmit="return confirm('⚠️ Are you sure you want to delete this task?\n\nThis action cannot be undone and will permanently remove all task data.')"
                                  class="w-100">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-modern btn-danger-modern w-100">
                                    <i class="fas fa-trash-alt"></i>
                                    Delete Task
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('styles')
<style>
/* Root Variables - Blue & White Theme */
:root {
    --primary-blue: #2563eb;
    --light-blue: #3b82f6;
    --dark-blue: #1d4ed8;
    --accent-blue: #60a5fa;
    --success: #10b981;
    --warning: #f59e0b;
    --danger: #ef4444;
    --white: #ffffff;
    --gray-50: #f8fafc;
    --gray-100: #f1f5f9;
    --gray-200: #e2e8f0;
    --gray-600: #475569;
    --gray-700: #334155;
    --gray-800: #1e293b;
}

/* Page Layout */
.page-container {
    background: linear-gradient(135deg, var(--white) 0%, var(--gray-50) 100%);
    min-height: 100vh;
    padding: 1rem 0;
}

/* Breadcrumb */
.breadcrumb-section {
    background: var(--white);
    border-bottom: 1px solid var(--gray-200);
    padding: 0.75rem 0;
    margin-bottom: 1.5rem;
}

.breadcrumb-custom {
    background: none;
    padding: 0;
    margin: 0;
    font-size: 0.875rem;
}

.breadcrumb-custom .breadcrumb-item {
    color: var(--gray-600);
}

.breadcrumb-custom .breadcrumb-item.active {
    color: var(--primary-blue);
    font-weight: 500;
}

.breadcrumb-custom .breadcrumb-item + .breadcrumb-item::before {
    content: "›";
    color: var(--gray-200);
}

/* Header Section */
.task-header-section {
    background: var(--white);
    border-radius: 12px;
    box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.1);
    margin-bottom: 1.5rem;
    border: 1px solid var(--gray-100);
}

.task-header-gradient {
    background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
    position: relative;
}

.task-header-content {
    padding: 2rem 1.5rem 1.5rem;
}

.task-title {
    font-size: 1.875rem;
    font-weight: 700;
    color: var(--white);
    margin-bottom: 1rem;
    line-height: 1.2;
}

.task-meta {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    flex-wrap: wrap;
}

/* Status Badges */
.status-badge-modern {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    border-radius: 1.5rem;
    font-weight: 600;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.status-completed {
    background: var(--success);
    color: var(--white);
}

.status-progress {
    background: var(--warning);
    color: var(--white);
}

.status-pending {
    background: var(--light-blue);
    color: var(--white);
}

.status-cancelled {
    background: var(--danger);
    color: var(--white);
}

.task-date {
    color: rgba(255, 255, 255, 0.9);
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Content Cards */
.content-section {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

@media (max-width: 992px) {
    .content-section {
        grid-template-columns: 1fr;
    }
}

.card-modern {
    background: var(--white);
    border-radius: 12px;
    box-shadow: 0 2px 4px rgba(37, 99, 235, 0.08);
    border: 1px solid var(--gray-100);
    transition: all 0.3s ease;
}

.card-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(37, 99, 235, 0.15);
}

.card-header-modern {
    background: var(--gray-50);
    border-bottom: 1px solid var(--gray-200);
    padding: 1rem 1.5rem;
}

.card-title-modern {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--gray-800);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.card-icon {
    width: 1.25rem;
    height: 1.25rem;
    color: var(--primary-blue);
}

.card-body-modern {
    padding: 1.5rem;
}

/* Description */
.description-content {
    font-size: 0.9rem;
    line-height: 1.6;
    color: var(--gray-700);
    margin: 0;
}

.no-description {
    color: var(--gray-600);
    font-style: italic;
    text-align: center;
    padding: 1.5rem;
    background: var(--gray-50);
    border-radius: 8px;
    border: 2px dashed var(--gray-200);
}

/* Information Grid */
.info-grid {
    display: grid;
    gap: 1rem;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--gray-100);
}

.info-item:last-child {
    border-bottom: none;
}

.info-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--gray-600);
    font-weight: 500;
}

.info-value {
    font-weight: 600;
    color: var(--gray-800);
}

.info-value.warning {
    color: var(--warning);
}

/* Invoice Cards */
.invoice-list {
    display: grid;
    gap: 0.75rem;
}

.invoice-card {
    background: var(--white);
    border: 1px solid var(--gray-200);
    border-radius: 8px;
    padding: 1rem;
    transition: all 0.3s ease;
}

.invoice-card:hover {
    border-color: var(--primary-blue);
    box-shadow: 0 4px 8px rgba(37, 99, 235, 0.1);
    transform: translateX(2px);
}

.invoice-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 0.5rem;
}

.invoice-title {
    font-weight: 700;
    color: var(--gray-800);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.invoice-amount {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--success);
}

.invoice-meta {
    color: var(--gray-600);
    font-size: 0.8rem;
}

/* Action Buttons */
.action-section {
    grid-column: 1 / -1;
}

.action-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

@media (max-width: 768px) {
    .action-grid {
        grid-template-columns: 1fr;
    }
}

.btn-modern {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
    text-align: center;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-primary-modern {
    background: var(--primary-blue);
    color: var(--white);
    box-shadow: 0 2px 4px rgba(37, 99, 235, 0.2);
}

.btn-primary-modern:hover {
    background: var(--dark-blue);
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(37, 99, 235, 0.3);
    color: var(--white);
}

.btn-danger-modern {
    background: var(--danger);
    color: var(--white);
    box-shadow: 0 2px 4px rgba(239, 68, 68, 0.2);
}

.btn-danger-modern:hover {
    background: #dc2626;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3);
    color: var(--white);
}

.btn-back {
    background: var(--white);
    color: var(--primary-blue);
    border: 2px solid var(--primary-blue);
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
}

.btn-back:hover {
    background: var(--primary-blue);
    color: var(--white);
    transform: translateY(-1px);
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .task-header-content {
        padding: 1.5rem 1rem;
    }
    
    .task-title {
        font-size: 1.5rem;
    }
    
    .card-body-modern {
        padding: 1rem;
    }
    
    .card-header-modern {
        padding: 0.75rem 1rem;
    }
}

/* Focus States */
.btn-modern:focus,
.btn-back:focus {
    outline: 2px solid var(--accent-blue);
    outline-offset: 2px;
}

/* Print Styles */
@media print {
    .btn-modern,
    .btn-back,
    .breadcrumb-section {
        display: none !important;
    }
    
    .card-modern {
        box-shadow: none;
        border: 1px solid var(--gray-200);
    }
    
    .task-header-gradient {
        background: var(--gray-100) !important;
    }
    
    .task-title {
        color: var(--gray-800) !important;
    }
}
</style>
@endsection
@endsection