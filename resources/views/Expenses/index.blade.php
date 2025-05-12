@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">My Expenses</h4>
                    <a href="{{ route('expenses.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add New Expense
                    </a>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Expense Summary Panel -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Total Expenses</h5>
                                    <h3 class="text-primary">${{ number_format($totalAmount, 2) }}</h3>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-8">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title">Quick Filter</h5>
                                    <form action="{{ route('expenses.index') }}" method="GET" class="row g-3">
                                        <div class="col-md-4">
                                            <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
                                        </div>
                                        <div class="col-md-4">
                                            <button type="submit" class="btn btn-sm btn-secondary w-100">Filter</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Expenses Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th>Category</th>
                                    <th>Amount</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($expenses as $expense)
                                    <tr>
                                        <td>{{ $expense->date->format('M d, Y') }}</td>
                                        <td>{{ $expense->description }}</td>
                                        <td>
                                            <span class="badge bg-info text-dark">{{ $expense->category }}</span>
                                        </td>
                                        <td>${{ number_format($expense->amount, 2) }}</td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('expenses.show', $expense) }}" class="btn btn-info">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-warning">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('expenses.destroy', $expense) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this expense?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No expenses found. <a href="{{ route('expenses.create') }}">Add your first expense.</a></td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $expenses->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection