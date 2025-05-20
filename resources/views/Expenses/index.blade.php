
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h4 class="mb-0 fw-bold text-primary">Finance Dashboard</h4>
                    <a href="{{ route('expenses.create') }}" class="btn btn-primary rounded-pill px-4">
                        <i class="bi bi-plus-circle me-2"></i> Add Expense
                    </a>
                </div>

                <div class="card-body p-4">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Expense Summary Panels -->
                    <div class="row mb-4 g-3">
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm rounded-3 bg-gradient">
                                <div class="card-body text-center p-4">
                                    <div class="d-flex align-items-center justify-content-center mb-2">
                                        <i class="bi bi-cash-stack text-primary fs-1 me-2"></i>
                                    </div>
                                    <h5 class="card-title fw-light text-secondary mb-1">Total Expenses</h5>
                                    <h2 class="text-primary fw-bold">${{ number_format($totalAmount, 2) }}</h2>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-8">
                            <div class="card h-100 border-0 shadow-sm rounded-3">
                                <div class="card-body p-4">
                                    <h5 class="card-title mb-3 fw-bold text-secondary">Filter Options</h5>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('expenses.index') }}" class="btn {{ !request('year') ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill">
                                            <i class="bi bi-calendar-range me-1"></i> All Expenses
                                        </a>
                                        <div class="btn-group">
                                            <button type="button" class="btn {{ request('year') ? 'btn-primary' : 'btn-outline-secondary' }} rounded-start" data-bs-toggle="dropdown">
                                                <i class="bi bi-calendar-date me-1"></i> {{ request('year') ? 'Year: '.request('year') : 'Select Year' }}
                                            </button>
                                            <ul class="dropdown-menu shadow-sm">
                                                @foreach($availableYears as $year)
                                                    <li><a class="dropdown-item {{ (request('year') == $year) ? 'active' : '' }}" href="{{ route('expenses.index', ['year' => $year]) }}">{{ $year }}</a></li>
                                                @endforeach
                                            </ul>
                                        </div>

                                        @if(request('year') && !request('month'))
                                            <div class="ms-auto">
                                                <span class="badge bg-primary rounded-pill px-3 py-2">
                                                    <i class="bi bi-calendar-check me-1"></i> Viewing {{ request('year') }}
                                                </span>
                                            </div>
                                        @endif

                                        @if(request('month') && request('year'))
                                            <div class="ms-auto">
                                                <span class="badge bg-primary rounded-pill px-3 py-2">
                                                    <i class="bi bi-calendar-check me-1"></i> {{ date('F', mktime(0, 0, 0, request('month'), 1)) }} {{ request('year') }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Elegant Breadcrumb Navigation -->
                    <nav aria-label="breadcrumb" class="mb-4">
                        <ol class="breadcrumb bg-light p-3 rounded-3 shadow-sm border border-light">
                            <li class="breadcrumb-item">
                                <a href="{{ route('expenses.index') }}" class="text-decoration-none">
                                    <i class="bi bi-house-door me-1"></i> All Years
                                </a>
                            </li>
                            @if(request('year'))
                                <li class="breadcrumb-item {{ !request('month') ? 'active fw-bold' : '' }}">
                                    @if(request('month'))
                                        <a href="{{ route('expenses.index', ['year' => request('year')])}}" class="text-decoration-none">{{ request('year') }}</a>
                                    @else
                                        <span class="fw-bold">{{ request('year') }}</span>
                                    @endif
                                </li>
                            @endif
                            @if(request('month') && request('year'))
                                <li class="breadcrumb-item active fw-bold">{{ date('F', mktime(0, 0, 0, request('month'), 1)) }}</li>
                            @endif
                        </ol>
                    </nav>

                    @if(!request('year'))
                        <!-- Yearly Summary Table -->
                        <div class="card border-0 shadow-sm rounded-3 mb-4">
                            <div class="card-header bg-light py-3">
                                <h5 class="mb-0 fw-bold text-secondary">
                                    <i class="bi bi-bar-chart-line me-2"></i> Annual Summary
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="px-4 py-3">Year</th>
                                                <th class="px-4 py-3">Expenses</th>
                                                <th class="px-4 py-3">Total Amount</th>
                                                <th class="px-4 py-3 text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($yearlyExpenses as $yearData)
                                                <tr>
                                                    <td class="px-4 py-3 fw-bold">
                                                        <a href="{{ route('expenses.index', ['year' => $yearData->year]) }}" class="text-decoration-none">
                                                            <i class="bi bi-calendar-year me-2"></i>{{ $yearData->year }}
                                                        </a>
                                                    </td>
                                                    <td class="px-4 py-3">
                                                        <span class="badge bg-secondary rounded-pill">{{ $yearData->count }}</span>
                                                    </td>
                                                    <td class="px-4 py-3 fw-bold text-primary">${{ number_format($yearData->total, 2) }}</td>
                                                    <td class="px-4 py-3 text-end">
                                                        <a href="{{ route('expenses.index', ['year' => $yearData->year]) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                            <i class="bi bi-eye me-1"></i> View Details
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @elseif(request('year') && !request('month'))
                        <!-- Monthly Summary for Selected Year -->
                        <div class="card border-0 shadow-sm rounded-3 mb-4">
                            <div class="card-header bg-light py-3">
                                <h5 class="mb-0 fw-bold text-secondary">
                                    <i class="bi bi-calendar-month me-2"></i> Monthly Summary for {{ request('year') }}
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="px-4 py-3">Month</th>
                                                <th class="px-4 py-3">Expenses</th>
                                                <th class="px-4 py-3">Total Amount</th>
                                                <th class="px-4 py-3 text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($monthlyExpenses as $monthData)
                                                <tr>
                                                    <td class="px-4 py-3 fw-bold">
                                                        <a href="{{ route('expenses.index', ['year' => request('year'), 'month' => $monthData->month]) }}" class="text-decoration-none">
                                                            <i class="bi bi-calendar-month me-2"></i>{{ date('F', mktime(0, 0, 0, $monthData->month, 1)) }}
                                                        </a>
                                                    </td>
                                                    <td class="px-4 py-3">
                                                        <span class="badge bg-secondary rounded-pill">{{ $monthData->count }}</span>
                                                    </td>
                                                    <td class="px-4 py-3 fw-bold text-primary">${{ number_format($monthData->total, 2) }}</td>
                                                    <td class="px-4 py-3 text-end">
                                                        <a href="{{ route('expenses.index', ['year' => request('year'), 'month' => $monthData->month]) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                            <i class="bi bi-eye me-1"></i> View Details
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Detailed Expenses for Selected Month -->
                        <div class="card border-0 shadow-sm rounded-3 mb-4">
                            <div class="card-header bg-light py-3">
                                <h5 class="mb-0 fw-bold text-secondary">
                                    <i class="bi bi-receipt me-2"></i> Expenses for {{ date('F', mktime(0, 0, 0, request('month'), 1)) }} {{ request('year') }}
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="px-4 py-3">Date</th>
                                                <th class="px-4 py-3">Description</th>
                                                <th class="px-4 py-3">Category</th>
                                                <th class="px-4 py-3">Amount</th>
                                                <th class="px-4 py-3 text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($monthExpenses as $expense)
                                                <tr>
                                                    <td class="px-4 py-3">{{ date('M d, Y', strtotime($expense->date)) }}</td>
                                                    <td class="px-4 py-3 fw-bold">{{ $expense->description }}</td>
                                                    <td class="px-4 py-3">
                                                        <span class="badge bg-info text-dark rounded-pill px-3">{{ $expense->category }}</span>
                                                    </td>
                                                    <td class="px-4 py-3 fw-bold text-primary">${{ number_format($expense->amount, 2) }}</td>
                                                    <td class="px-4 py-3 text-end">
                                                        <div class="btn-group" role="group">
                                                            <a href="{{ route('expenses.show', $expense) }}" class="btn btn-sm btn-outline-info rounded-start" data-bs-toggle="tooltip" title="View">
                                                                <i class="bi bi-eye"></i>
                                                            </a>
                                                            <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-sm btn-outline-warning" data-bs-toggle="tooltip" title="Edit">
                                                                <i class="bi bi-pencil"></i>
                                                            </a>
                                                            <form action="{{ route('expenses.destroy', $expense) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-end" data-bs-toggle="tooltip" title="Delete" onclick="return confirm('Are you sure you want to delete this expense?')">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center py-4">
                                                        <div class="py-5">
                                                            <i class="bi bi-receipt-cutoff text-secondary" style="font-size: 3rem;"></i>
                                                            <p class="mt-3 mb-1 text-secondary">No expenses found for this period.</p>
                                                            <a href="{{ route('expenses.create') }}" class="btn btn-sm btn-primary mt-2 rounded-pill px-4">
                                                                <i class="bi bi-plus-circle me-2"></i> Add an expense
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
                        
                        <!-- Pagination for detailed expenses -->
                        @if(isset($monthExpenses) && $monthExpenses->count() > 0)
                            <div class="d-flex justify-content-center mt-4">
                                {{ $monthExpenses->appends(['year' => request('year'), 'month' => request('month')])->links() }}
                            </div>
                        @endif
                    @endif

                    <!-- Add script for tooltips -->
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                                return new bootstrap.Tooltip(tooltipTriggerEl)
                            });
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection