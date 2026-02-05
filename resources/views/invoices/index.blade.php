@extends('layouts.app')

@section('content')
<head>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ asset('js/invoices.js') }}"></script> <!-- this should contain the ajax -->

<meta name="csrf-token" content="{{ csrf_token() }}">


<style>
    /* Aggressive overrides for Select2 dropdown positioning */
.select2-container--open .select2-dropdown {
  transform: translateY(100%) !important;
  top: 0 !important;
  bottom: auto !important;
  margin-top: 2px !important;
  position: absolute !important;
}

/* Override Select2's automatic positioning */
.select2-results {
  display: block;
}

/* Fix z-index to ensure dropdown appears above other elements */
.select2-container--open {
  z-index: 9999;
}
 .nav-tabs .nav-link {
        border: none;
        background: transparent;
        color: #333;
        position: relative;
        border-bottom: 3px solid transparent;
    }

    /* Add a blue underline to the active tab */
    .nav-tabs .nav-link.active {
        border-color: transparent; /* Remove default Bootstrap active border */
        color: #0d6efd; /* Optional: Blue text for active tab */
    }

    .nav-tabs .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background-color: #0d6efd;
        border-radius: 2px;
    }

    /* Advanced Filter Styles */
    .filter-section {
        box-shadow: 0 2px 4px rgba(0,0,0,0.08);
    }

    .filter-section .card-header {
        border-bottom: 2px solid #e9ecef;
    }

    .status-filter-group {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        padding: 10px 0;
    }

    .status-filter-group .form-check {
        margin: 0;
    }

    .quick-amount-btn, .quick-filter-btn {
        transition: all 0.2s ease;
    }

    .quick-amount-btn.active, .quick-filter-btn.active {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }

    /* Active filters indicator animation */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: scale(0.8);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    #activeFiltersIndicator {
        animation: slideIn 0.3s ease;
    }

    /* Validation feedback */
    .is-invalid {
        border-color: #dc3545;
    }

    .invalid-feedback {
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 0.25rem;
        display: block;
    }

    /* Filter toggle button */
    #toggleFiltersBtn {
        transition: transform 0.3s ease;
    }

    #toggleFiltersBtn.collapsed {
        transform: rotate(180deg);
    }

    /* Responsive improvements */
    @media (max-width: 768px) {
        .status-filter-group {
            gap: 10px;
        }

        .btn-group.w-100 {
            display: flex;
            flex-wrap: wrap;
        }

        .btn-group.w-100 .btn {
            flex: 1 1 48%;
            min-width: 100px;
        }
    }
</style>
</head>
<div id="pageContainer">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    
                    <h4>Invoices</h4>
                    <a href="{{ route('invoices.createNew') }}" class="btn btn-primary">
                        Create Invoice
                    </a>
                </div>
                <div class="card-body">
                    <!-- Tab Navigation -->
                    <ul class="nav nav-tabs mb-3" id="invoiceTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="active-invoices-tab" data-bs-toggle="tab" 
                                    data-bs-target="#active-invoices" type="button" role="tab" 
                                    aria-controls="active-invoices" aria-selected="true">Active Invoices</button>
                        </li>
                        @if(userHasPermission('delete_invoice'))
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="deleted-invoices-tab" data-bs-toggle="tab" 
                                    data-bs-target="#deleted-invoices" type="button" role="tab" 
                                    aria-controls="deleted-invoices" aria-selected="false">Deleted Invoices</button>
                        </li>
                        @endif
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="invoiceTabsContent">
                        
                        <!-- Active Invoices Tab -->
                        <div class="tab-pane fade show active" id="active-invoices" role="tabpanel" aria-labelledby="active-invoices-tab">
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#invoiceFiltersModal">
                                        <i class="fas fa-filter me-2"></i>Advanced Filters
                                        <span id="activeFiltersIndicator" class="badge bg-primary ms-2" style="display: none;">
                                            <span id="activeFiltersCount">0</span> active
                                        </span>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger ms-2" id="clearFiltersBtn" style="display: none;">
                                        <i class="fas fa-times me-1"></i>Clear All
                                    </button>
                                </div>
                            </div>

                            <div id="invoices-table">
                                @include('invoices.table')
                            </div>
                        </div>

                        <!-- Deleted Invoices Tab -->
                        <div class="tab-pane fade" id="deleted-invoices" role="tabpanel" aria-labelledby="deleted-invoices-tab">
                            <div class="row mb-3">
                                <div class="col-md-8">
                                    <div class="input-group">
                                        <input type="text" id="searchDeleted" class="form-control" placeholder="Search deleted invoices...">
                                        <button class="btn btn-outline-secondary" type="button" id="searchDeletedBtn">Search</button>
                                    </div>
                                </div>
                                <div class="col-md-4 text-end">
                                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#invoiceFiltersModal">
                                        <i class="fas fa-filter me-2"></i>Advanced Filters
                                    </button>
                                </div>
                            </div>

                            <div id="deleted-invoices-table">
                            <!-- AJAX content loads here -->
                        </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Create Invoice Modal -->
<div class="modal fade" id="createInvoiceModal" tabindex="-1" aria-labelledby="createInvoiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="createInvoiceModalLabel">
                    <i class="fas fa-file-invoice me-2"></i>Create New Invoice
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="createInvoiceForm" >
                    <!-- Invoice Details Section -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">Invoice Details</h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                
                                <div class="col-md-6">
                                    <label for="date_issued" class="form-label fw-semibold">Date Issued</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                        <input type="date" class="form-control" id="date_issued" name="date_issued" required>
                                    </div>
                                    <div class="invalid-feedback" id="date_issued-error"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Client & Status Section -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">Client & Status</h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="client_id" class="form-label fw-semibold">Client</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-building"></i></span>
                                        <select class="form-select" id="client_id" name="client_id" required>
                                            <option value="">Select Client</option>
                                            @foreach($clients as $client)
                                                <option value="{{ $client->id }}">{{ $client->client_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="invalid-feedback" id="client_id-error"></div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="status" class="form-label fw-semibold">Status</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-tasks"></i></span>
                                        <select class="form-select" id="status" name="status" required>
                                            <option value="Done">Done</option>
                                            <option value="Offset">Offset</option>
                                            <option value="Revised">Revised</option>
                                            <option value="Billed">Billed</option>
                                            <option value="Cancelled">Cancelled</option>
                                        </select>
                                    </div>
                                    <div class="invalid-feedback" id="status-error"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Financial Details Section -->
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">Financial Details</h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="expenses" class="form-label fw-semibold">Expenses</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                        <input type="number" step="0.01" class="form-control" id="expenses" name="expenses" placeholder="0.00">
                                    </div>
                                    <div class="invalid-feedback" id="expenses-error"></div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="gross_month" class="form-label fw-semibold">Gross Month</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-calendar-check"></i></span>
                                        <input type="month" class="form-control" id="gross_month" name="gross_month" required>
                                    </div>
                                    <div class="invalid-feedback" id="gross_month-error"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Cancel
                </button>
                <button type="button" class="btn btn-primary" id="saveInvoiceBtn">
                    <i class="fas fa-save me-1"></i>Save Invoice
                </button>
            </div>
        </div>
    </div>
</div>


<!-- Edit Invoice Modal -->
<div class="modal fade" id="editInvoiceModal" tabindex="-1" aria-labelledby="editInvoiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editInvoiceModalLabel">Edit Invoice</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editInvoiceForm">
                    <input type="hidden" id="edit_invoice_id" name="invoice_id">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="edit_invoice_no" class="form-label">Invoice Number</label>
                            <input type="text" class="form-control" id="edit_invoice_no" name="invoice_no" required>
                            <div class="invalid-feedback" id="edit_invoice_no-error"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_date_issued" class="form-label">Date Issued</label>
                            <input type="date" class="form-control" id="edit_date_issued" name="date_issued" required>
                            <div class="invalid-feedback" id="edit_date_issued-error"></div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="edit_client_id" class="form-label">Client</label>
                            <select class="form-select" id="edit_client_id" name="client_id" required>
                                <option value="">Select Client</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->client_name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="edit_client_id-error"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_status" class="form-label">Status</label>
                            <select class="form-select" id="edit_status" name="status" required>
                            <option value="Done">Done</option>
                                <option value="Offset">Offset</option>
                                <option value="Revised">Revised</option>
                                <option value="Billed">Billed</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                            <div class="invalid-feedback" id="edit_status-error"></div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="edit_currency" class="form-label">Currency</label>
                            <input type="text" class="form-control" id="edit_currency" name="currency" maxlength="3" required>
                            <div class="invalid-feedback" id="edit_currency-error"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_amount" class="form-label">Amount</label>
                            <input type="number" step="0.01" class="form-control" id="edit_amount" name="amount" required>
                            <div class="invalid-feedback" id="edit_amount-error"></div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="edit_expenses" class="form-label">Expenses</label>
                            <input type="number" step="0.01" class="form-control" id="edit_expenses" name="expenses">
                            <div class="invalid-feedback" id="edit_expenses-error"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_revenue" class="form-label">Revenue</label>
                            <input type="number" step="0.01" class="form-control" id="edit_revenue" name="revenue">
                            <div class="invalid-feedback" id="edit_revenue-error"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
                        <div class="invalid-feedback" id="edit_description-error"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="updateInvoiceBtn">Update Invoice</button>
            </div>
        </div>
    </div>
</div>

<!-- View Invoice Modal -->
<div class="modal fade" id="viewInvoiceModal" tabindex="-1" aria-labelledby="viewInvoiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewInvoiceModalLabel">Invoice Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Invoice Number:</strong> <span id="view_invoice_no"></span>
                    </div>
                    <div class="col-md-6">
                        <strong>Date Issued:</strong> <span id="view_date_issued"></span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Client:</strong> <span id="view_client_name"></span>
                    </div>
                    <div class="col-md-6">
                        <strong>Status:</strong> <span id="view_status"></span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Currency:</strong> <span id="view_currency"></span>
                    </div>
                    <div class="col-md-6">
                        <strong>Amount:</strong> <span id="view_amount"></span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Expenses:</strong> <span id="view_expenses"></span>
                    </div>
                    <div class="col-md-6">
                        <strong>Revenue:</strong> <span id="view_revenue"></span>
                    </div>
                </div>
                <div class="mb-3">
                    <strong>Description:</strong>
                    <p id="view_description"></p>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Created By:</strong> <span id="view_created_by"></span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<div id="invoiceIndex" style="display: none;">
    @yield('creationContent')
</div>
<!-- PDF Viewer Modal -->
<div id="pdfViewerModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Invoice Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="pdfContainer" style="height: 600px;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a id="downloadPdfBtn" href="#" class="btn btn-primary">Download</a>
            </div>
        </div>
    </div>
</div>
<!-- Filters Modal -->
<div class="modal fade" id="invoiceFiltersModal" tabindex="-1" aria-labelledby="invoiceFiltersModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="invoiceFiltersModalLabel">
                    <i class="fas fa-filter me-2"></i>Advanced Filters
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="filterForm" method="GET" action="{{ route('invoices.index') }}">
                    <!-- Row 1: Search & Basic Filters -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Search</label>
                            <input type="text" id="search" name="search" class="form-control" placeholder="Invoice #, description, or client..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Client</label>
                            <select id="clientFilter" name="client_id" class="form-select">
                                <option value="">All Clients</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>
                                        {{ $client->client_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Currency</label>
                            <select id="currencyFilter" name="currency" class="form-select">
                                <option value="">All Currencies</option>
                                <option value="USD" {{ request('currency') == 'USD' ? 'selected' : '' }}>USD</option>
                                <option value="EUR" {{ request('currency') == 'EUR' ? 'selected' : '' }}>EUR</option>
                                <option value="GBP" {{ request('currency') == 'GBP' ? 'selected' : '' }}>GBP</option>
                                <option value="JPY" {{ request('currency') == 'JPY' ? 'selected' : '' }}>JPY</option>
                                <option value="CAD" {{ request('currency') == 'CAD' ? 'selected' : '' }}>CAD</option>
                                <option value="AUD" {{ request('currency') == 'AUD' ? 'selected' : '' }}>AUD</option>
                            </select>
                        </div>
                    </div>

                    <!-- Row 2: Status Filter -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Status (Multiple Selection)</label>
                            <div class="status-filter-group">
                                <div class="form-check form-check-inline">
                                    <input type="checkbox" name="statuses[]" value="Done" class="form-check-input status-checkbox" id="statusDone" {{ in_array('Done', (array) request('statuses')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="statusDone">Done</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input type="checkbox" name="statuses[]" value="Offset" class="form-check-input status-checkbox" id="statusOffset" {{ in_array('Offset', (array) request('statuses')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="statusOffset">Offset</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input type="checkbox" name="statuses[]" value="Revised" class="form-check-input status-checkbox" id="statusRevised" {{ in_array('Revised', (array) request('statuses')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="statusRevised">Revised</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input type="checkbox" name="statuses[]" value="Billed" class="form-check-input status-checkbox" id="statusBilled" {{ in_array('Billed', (array) request('statuses')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="statusBilled">Billed</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input type="checkbox" name="statuses[]" value="Cancelled" class="form-check-input status-checkbox" id="statusCancelled" {{ in_array('Cancelled', (array) request('statuses')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="statusCancelled">Cancelled</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Date Range Filters -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Date Issued From</label>
                            <input type="date" id="dateFrom" name="date_from" class="form-control" value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Date Issued To</label>
                            <input type="date" id="dateTo" name="date_to" class="form-control" value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Gross Month</label>
                            <input type="month" id="grossMonth" name="gross_month" class="form-control" value="{{ request('gross_month') }}">
                        </div>
                    </div>

                    <!-- Row 4: Amount Range Filters -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Amount Range (Min)</label>
                            <input type="number" id="amountMin" name="amount_min" class="form-control" placeholder="0.00" step="0.01" value="{{ request('amount_min') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Amount Range (Max)</label>
                            <input type="number" id="amountMax" name="amount_max" class="form-control" placeholder="999999.99" step="0.01" value="{{ request('amount_max') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">&nbsp;</label>
                            <div class="btn-group w-100" role="group">
                                <button type="button" class="btn btn-sm btn-outline-secondary quick-amount-btn" data-min="0" data-max="1000">Under $1K</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary quick-amount-btn" data-min="1000" data-max="10000">$1K-$10K</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary quick-amount-btn" data-min="10000" data-max="999999">Over $10K</button>
                            </div>
                        </div>
                    </div>

                    <!-- Row 5: Revenue & Expenses Filters -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Expenses Range (Min)</label>
                            <input type="number" id="expensesMin" name="expenses_min" class="form-control" placeholder="0.00" step="0.01" value="{{ request('expenses_min') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Expenses Range (Max)</label>
                            <input type="number" id="expensesMax" name="expenses_max" class="form-control" placeholder="999999.99" step="0.01" value="{{ request('expenses_max') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Revenue Range (Min)</label>
                            <input type="number" id="revenueMin" name="revenue_min" class="form-control" placeholder="0.00" step="0.01" value="{{ request('revenue_min') }}">
                        </div>
                    </div>

                    <!-- Row 6: Quick Date Filters -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Quick Filters</label>
                            <div class="btn-group w-100" role="group">
                                <button type="button" class="btn btn-sm btn-outline-info quick-filter-btn" id="quickFilterToday">Today</button>
                                <button type="button" class="btn btn-sm btn-outline-info quick-filter-btn" id="quickFilterWeek">This Week</button>
                                <button type="button" class="btn btn-sm btn-outline-info quick-filter-btn" id="quickFilterMonth">This Month</button>
                                <button type="button" class="btn btn-sm btn-outline-info quick-filter-btn" id="quickFilterYear">This Year</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" form="filterForm" class="btn btn-primary">
                    <i class="fas fa-search me-1"></i>Apply Filters
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal 
<div class="modal fade" id="deleteInvoiceModal" tabindex="-1" aria-labelledby="deleteInvoiceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteInvoiceModalLabel">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this invoice? This action cannot be undone.</p>
                <input type="hidden" id="delete_invoice_id">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>-->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/invoices.js') }}"></script>



@endsection