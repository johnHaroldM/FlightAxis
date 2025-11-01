@extends('layouts.app')

@section('title', 'Recent Invoices')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">Recent Invoices</h1>
                    <p class="text-muted mb-0">Track and manage your latest invoices</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary" onclick="refreshInvoices()">
                        <i class="fas fa-sync-alt me-2"></i>Refresh
                    </button>
                    <a href="{{ route('invoices.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>New Invoice
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                            <i class="fas fa-file-invoice text-primary"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Total Invoices</h6>
                            <h4 class="mb-0">{{ $totalInvoices ?? 0 }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3">
                            <i class="fas fa-dollar-sign text-success"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Total Amount</h6>
                            <h4 class="mb-0">${{ number_format($totalAmount ?? 0, 2) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-warning bg-opacity-10 p-3 me-3">
                            <i class="fas fa-clock text-warning"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Pending</h6>
                            <h4 class="mb-0">{{ $pendingInvoices ?? 0 }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-danger bg-opacity-10 p-3 me-3">
                            <i class="fas fa-exclamation-triangle text-danger"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Overdue</h6>
                            <h4 class="mb-0">{{ $overdueInvoices ?? 0 }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Recent Invoices List -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-file-invoice me-2 text-primary"></i>
                            Recent Invoices
                            <span class="badge bg-primary ms-2">{{ count($recentInvoices ?? []) }}</span>
                        </div>
                        <div class="d-flex gap-2">
                            <select class="form-select form-select-sm" style="width: auto;" onchange="filterInvoices(this.value)">
                                <option value="all">All Status</option>
                                <option value="done">Paid</option>
                                <option value="pending">Pending</option>
                                <option value="revise">Needs Revision</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if(isset($recentInvoices) && count($recentInvoices) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 ps-4">Invoice ID</th>
                                        <th class="border-0">Client</th>
                                        <th class="border-0">Amount</th>
                                        <th class="border-0">Status</th>
                                        <th class="border-0">Created</th>
                                        <th class="border-0 text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentInvoices as $index => $invoice)
                                        <tr class="invoice-row" data-status="{{ strtolower($invoice['status']) }}">
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    @if($index === 0)
                                                        <div class="spinner-grow spinner-grow-sm text-success me-2" style="width: 8px; height: 8px;"></div>
                                                    @endif
                                                    <span class="fw-medium">{{ $invoice['id'] }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-sm bg-light rounded-circle me-2">
                                                        <i class="fas fa-user text-muted"></i>
                                                    </div>
                                                    <span>{{ $invoice['client'] }}</span>
                                                </div>
                                            </td>
                                            <td class="fw-medium">${{ number_format($invoice['amount'], 2) }}</td>
                                            <td>
                                                @php
                                                    $statusClass = match(strtolower($invoice['status'])) {
                                                        'done' => 'bg-success',
                                                        'pending' => 'bg-warning',
                                                        'revise' => 'bg-danger',
                                                        default => 'bg-secondary'
                                                    };
                                                    $statusText = match(strtolower($invoice['status'])) {
                                                        'done' => 'Paid',
                                                        'pending' => 'Pending',
                                                        'revise' => 'Needs Revision',
                                                        default => ucfirst($invoice['status'])
                                                    };
                                                @endphp
                                                <span class="badge {{ $statusClass }}">{{ $statusText }}</span>
                                            </td>
                                            <td class="text-muted">{{ $invoice['created'] }}</td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('invoices.show', $invoice['id']) }}" 
                                                       class="btn btn-sm btn-outline-primary" 
                                                       title="View Invoice">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('invoices.edit', $invoice['id']) }}" 
                                                       class="btn btn-sm btn-outline-secondary" 
                                                       title="Edit Invoice">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button class="btn btn-sm btn-outline-info" 
                                                            onclick="downloadInvoice('{{ $invoice['id'] }}')" 
                                                            title="Download PDF">
                                                        <i class="fas fa-download"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-file-invoice fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Recent Invoices</h5>
                            <p class="text-muted">You haven't created any invoices yet.</p>
                            <a href="{{ route('invoices.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Create Your First Invoice
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Invoices to Revise -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0">
                        <i class="fas fa-exclamation-triangle me-2 text-warning"></i>
                        Invoices to Revise
                    </h6>
                </div>
                <div class="card-body">
                    @if(isset($overdueInvoices) && count($overdueInvoices) > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Invoice</th>
                                        <th>Client</th>
                                        <th class="text-end">Amount</th>
                                        <th class="text-end">Days</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($overdueInvoices as $invoice)
                                        <tr>
                                            <td class="fw-medium">{{ $invoice['id'] }}</td>
                                            <td class="text-muted">{{ $invoice['client'] }}</td>
                                            <td class="text-end fw-medium">${{ number_format($invoice['amount'], 2) }}</td>
                                            <td class="text-end fw-medium {{ $invoice['daysOverdue'] > 10 ? 'text-danger' : 'text-warning' }}">
                                                {{ $invoice['daysOverdue'] }} days
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-success py-2 mb-0">
                            <i class="fas fa-check-circle me-2"></i>
                            No invoices currently need revision.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0">
                        <i class="fas fa-bolt me-2 text-primary"></i>
                        Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('invoices.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Create New Invoice
                        </a>
                        <a href="{{ route('invoices.templates') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-file-alt me-2"></i>Invoice Templates
                        </a>
                        <a href="{{ route('reports.invoices') }}" class="btn btn-outline-info">
                            <i class="fas fa-chart-bar me-2"></i>View Reports
                        </a>
                        <button class="btn btn-outline-success" onclick="exportInvoices()">
                            <i class="fas fa-file-export me-2"></i>Export Data
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Spinner -->
<div id="loadingSpinner" class="d-none">
    <div class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.5); z-index: 9999;">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Filter invoices by status
    function filterInvoices(status) {
        const rows = document.querySelectorAll('.invoice-row');
        rows.forEach(row => {
            if (status === 'all' || row.dataset.status === status) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    // Refresh invoices
    function refreshInvoices() {
        const spinner = document.getElementById('loadingSpinner');
        spinner.classList.remove('d-none');
        
        // Simulate refresh - in real app, you'd reload the page or make an AJAX call
        setTimeout(() => {
            location.reload();
        }, 1000);
    }

    // Download invoice PDF
    

    // Export invoices data
    function exportInvoices() {
        const spinner = document.getElementById('loadingSpinner');
        spinner.classList.remove('d-none');
        
        // In real app, this would trigger a download
        window.location.href = `{{ route('invoices.export') }}`;
        
        setTimeout(() => {
            spinner.classList.add('d-none');
        }, 2000);
    }

    // Auto-refresh every 5 minutes
    setInterval(() => {
        // In production, you might want to make an AJAX call to check for updates
        // instead of refreshing the entire page
        console.log('Auto-refresh check...');
    }, 300000);

    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endsection

@section('styles')
<style>
    .avatar {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .avatar-sm {
        width: 24px;
        height: 24px;
    }

    .card {
        transition: all 0.2s ease;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }

    .btn-group .btn {
        padding: 0.25rem 0.5rem;
    }

    .spinner-grow {
        animation: spinner-grow 0.75s linear infinite;
    }

    @keyframes spinner-grow {
        0% {
            transform: scale(0);
        }
        50% {
            opacity: 1;
            transform: none;
        }
    }

    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: .5;
        }
    }
</style>
@endsection