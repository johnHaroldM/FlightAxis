@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0 text-primary fw-bold">Bank Accounts</h2>
                <a href="{{ route('bank-accounts.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle me-2"></i>Add New Account
                </a>
            </div>
            
            <!-- Alerts -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Main Card -->
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-0">
                    @if(count($bankAccounts) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="px-4 py-3">Bank Name</th>
                                        <th class="py-3">Account Name</th>
                                        <th class="py-3">Account Number</th>
                                        <th class="py-3">SWIFT Code</th>
                                        <th class="py-3 text-end pe-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bankAccounts as $account)
                                        <tr class="align-middle">
                                            <td class="px-4 py-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded-circle p-2 me-3">
                                                        <i class="fas fa-university text-primary"></i>
                                                    </div>
                                                    <span class="fw-medium">{{ $account->bank_name }}</span>
                                                </div>
                                            </td>
                                            <td class="py-3">{{ $account->account_name }}</td>
                                            <td class="py-3">{{ $account->account_number }}</td>
                                            <td class="py-3">{{ $account->swift_code ?? 'N/A' }}</td>
                                            <td class="py-3 text-end pe-4">
                                                <div class="btn-group">
                                                    <a href="{{ route('bank-accounts.show', $account) }}" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('bank-accounts.edit', $account) }}" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Edit Account">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $account->id }}" data-bs-toggle="tooltip" title="Delete Account">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </div>
                                                
                                                <!-- Delete Modal -->
                                                <div class="modal fade" id="deleteModal{{ $account->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $account->id }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="deleteModalLabel{{ $account->id }}">Confirm Deletion</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body text-start">
                                                                <p>Are you sure you want to delete the bank account <strong>{{ $account->account_name }}</strong> at <strong>{{ $account->bank_name }}</strong>?</p>
                                                                <p class="text-danger mb-0"><small>This action cannot be undone.</small></p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <form action="{{ route('bank-accounts.destroy', $account) }}" method="POST" style="display: inline;">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-danger">Delete Account</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-center border-top pt-4 pb-2">
                            {{ $bankAccounts->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-university fa-3x text-muted"></i>
                            </div>
                            <h5>No Bank Accounts Found</h5>
                            <p class="text-muted">You haven't added any bank accounts yet.</p>
                            <a href="{{ route('bank-accounts.create') }}" class="btn btn-primary mt-2">
                                <i class="fas fa-plus-circle me-2"></i>Create Your First Bank Account
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
        
        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    });
</script>
@endpush
@endsection