{{-- resources/views/invoices/deleted.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="bi bi-trash3"></i> Deleted Invoices
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Table Container for AJAX Updates -->
                    <div id="deleted-invoices-table-container">
                        @include('invoices.deleted-table', ['deletedInvoices' => $deletedInvoices])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/invoices.js') }}"></script>

<script>
$(document).ready(function() {
    console.log('Main deleted invoices page loaded');
    
    // Global function to reload the table (can be called from anywhere)
    window.reloadDeletedInvoicesTable = function() {
        loadDeletedInvoicesTable(window.location.href);
    };
});
</script>
@endsection