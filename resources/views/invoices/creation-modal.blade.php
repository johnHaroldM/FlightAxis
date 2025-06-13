@extends('layouts.app')

@section('content')
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            color: #333;
            background-color: #f9f9f9;
            line-height: 1.5;
        }
        
        .invoice-container {
            background-color: #fff;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            padding: 30px;
            border-radius: 8px;
            margin: 30px auto;
            max-width: 1200px;
        }
        
        .company-header {
            border-bottom: 2px solid #335d92;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        
        .company-header h3 {
            color: #335d92;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .company-header h5 {
            margin-bottom: 10px;
            color: #444;
        }
        
        .company-header p {
            color: #555;
            margin-bottom: 0;
        }
        
        .info-section {
            background-color: #f7f9fc;
            border: 1px solid #e1e5eb;
            border-radius: 5px;
            padding: 20px;
            height: 100%;
            margin-bottom: 20px;
        }
        
        .invoice-header {
            background-color: #335d92;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        
        .invoice-details label {
            font-weight: 600;
            color: #444;
            margin-bottom: 5px;
            display: block;
        }
        
        .table-section {
            margin: 30px 0;
        }
        
        table.invoice-items {
            width: 100%;
            border-collapse: collapse;
        }
        
        table.invoice-items th {
            background-color: #335d92;
            color: white;
            font-weight: 600;
            padding: 10px;
            text-align: left;
        }
        
        table.invoice-items td {
            padding: 10px;
            vertical-align: middle;
        }
        
        .bank-details {
            background-color: #f7f9fc;
            border: 1px solid #e1e5eb;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .bank-details h5 {
            color: #335d92;
            font-weight: 600;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        
        .bank-info p {
            margin-bottom: 8px;
            line-height: 1.6;
        }
        
        .footer {
            border-top: 1px solid #ddd;
            padding-top: 15px;
            margin-top: 30px;
            text-align: center;
            color: #666;
        }
        
        .btn-primary {
            background-color: #335d92;
            border-color: #335d92;
            padding: 8px 16px;
        }
        
        .btn-primary:hover {
            background-color: #264673;
            border-color: #264673;
        }
        
        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
            padding: 8px 16px;
            color: white;
            text-decoration: none;
            display: inline-block;
            border-radius: 4px;
        }
        
        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #545b62;
            color: white;
        }
        
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        
        .total-section {
            background-color: #f7f9fc;
            border: 1px solid #e1e5eb;
            border-radius: 5px;
            padding: 20px;
        }
        
        .total-label {
            font-weight: bold;
            color: #335d92;
            font-size: 1.1rem;
        }
        
        .form-control, .form-select {
            padding: 8px 12px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            width: 100%;
        }
        
        .form-label {
            margin-bottom: 5px;
        }
        
        .line-item-row td {
            padding: 5px;
        }
        
        .remove-row {
            padding: 2px 6px;
            line-height: 1;
        }
        
        /* Attachments section styling */
        .media-preview {
            position: relative;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        
        .delete-media {
            width: 24px;
            height: 24px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .invoice-container {
                padding: 15px;
                margin: 15px;
            }
            
            .info-section {
                margin-bottom: 15px;
            }
            
            .table-responsive {
                overflow-x: auto;
            }
        }
        
        /* Select2 styles preserved */
        .select2-container--open .select2-dropdown {
            transform: translateY(100%) !important;
            top: 0 !important;
            bottom: auto !important;
            margin-top: 2px !important;
            position: absolute !important;
        }

        .select2-results {
            display: block;
        }

        .select2-container--open {
            z-index: 9999;
        }
        .client-address-vertical {
    margin-top: 10px;
}

.address-line {
    margin-bottom: 5px;
    display: flex;
}

.address-label {
    font-weight: 600;
    min-width: 100px;
    color: #555;
}

.address-value {
    flex-grow: 1;
}

.no-address {
    color: #888;
    font-style: italic;
}
.company-header {
            border-bottom: 2px solid #335d92;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        
        .company-header h3 {
            color: #335d92;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .company-header h5 {
            margin-bottom: 10px;
            color: #444;
        }
        
        .company-header p {
            color: #555;
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="mt-4">
            <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
              @if(isset($task_id))
<input type="hidden" id="task_id" name="task_id" value="{{ $task_id ?? '' }}">



@endif

                <i class="bi bi-arrow-left me-1"></i> Back to Invoices
            </a>
        </div>
        
        <div class="invoice-container">
            <form id="createReceiptForm" method="POST" enctype="multipart/form-data">
            <div class="row mb-3">
               

              <!-- Company Header - Now Dynamic Based on Selection -->
            <div class="company-header text-center">
                <h3 id="company_name">
                    {{ isset($invoice) && $invoice->companyAddress ? $invoice->companyAddress->address_name : 'FLIGHT AXIS' }}
                </h3>
                <div class="col-12">
                        <label for="company_address_id" class="form-label fw-bold">SELECT COMPANY ADDRESS:</label>
                        <select class="form-select" id="company_address_id" name="company_address_id" required>
                            <option value="">Select a company address</option>
                            @foreach($companyAddresses as $address)
                                <option value="{{ $address->id }}"
                                    data-address-name="{{ $address->address_name }}"
                                    data-full-address="{{ $address->building_no }}, {{ $address->street }}, {{ $address->city }}, {{ $address->region }} {{ $address->postal_code }}, {{ $address->country }}"
                                    {{ (isset($invoice) && $invoice->company_address_id == $address->id) ? 'selected' : '' }}>
                                    {{ $address->address_name }} - 
                                    {{ Str::limit($address->building_no . ', ' . $address->street . ', ' . $address->city . ', ' . $address->region, 50) }}
                                </option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback" id="company_address_id-error"></div>
                    </div>
                </div>
            </div>


                <div class="row">
                    <!-- Client Information - Left Side -->
                    <div class="col-md-6">
                        <div class="info-section">
                            <h6 class="mb-3 fw-bold">BILL TO:</h6>
                            <div class="mb-3">
                                <label for="client_id" class="form-label">Select Client</label>
                                <select class="form-select" id="client_id" name="client_id" required>
                                    <option value="">Select Client</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" 
                                            {{ (isset($receipt) && $receipt->client_id == $client->id) || (isset($invoice) && $invoice->client_id == $client->id) ? 'selected' : '' }}>
                                            {{ $client->client_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback" id="client_id-error"></div>
                            </div>
                            <div id="client_info">
                                <div class="mb-2">
                                    <strong id="client_name">{{ isset($receipt) && $receipt->client ? $receipt->client->client_name : (isset($invoice) && $invoice->client ? $invoice->client->client_name : '') }}</strong>
                                </div>
                                <div id="client_address">
                                @php
                                    $client = $receipt->client ?? $invoice->client ?? null;
                                    $address = $client && $client->address->isNotEmpty() ? $client->address->first() : null;
                                @endphp

                                <div id="client_address" class="client-address-vertical">
                                    @if($address)
                                        <div class="address-line">
                                            <span class="address-label">Building:</span>
                                            <span class="address-value">{{ $address->building_no ?: 'N/A' }}</span>
                                        </div>
                                        <div class="address-line">
                                            <span class="address-label">Street:</span>
                                            <span class="address-value">{{ $address->street ?: 'N/A' }}</span>
                                        </div>
                                        <div class="address-line">
                                            <span class="address-label">City:</span>
                                            <span class="address-value">{{ $address->city ?: 'N/A' }}</span>
                                        </div>
                                        <div class="address-line">
                                            <span class="address-label">Region:</span>
                                            <span class="address-value">{{ $address->region ?: 'N/A' }}</span>
                                        </div>
                                        <div class="address-line">
                                            <span class="address-label">Postal Code:</span>
                                            <span class="address-value">{{ $address->postal_code ?: 'N/A' }}</span>
                                        </div>
                                        <div class="address-line">
                                            <span class="address-label">Country:</span>
                                            <span class="address-value">{{ $address->country ?: 'N/A' }}</span>
                                        </div>
                                    @else
                                        <div class="no-address">No address found.</div>
                                    @endif
                                </div>
                                </div>
                            </div>
                            <!-- Special Mention Input -->
                            <div class="mb-3">
                                <label for="special_mention" class="form-label">Special Mention</label>
                                <input type="text" class="form-control" id="special_mention" name="special_mention"
                                    value="{{ isset($invoice) ? $invoice->special_mention : '' }}"
                                    placeholder="Enter any special notes or mentions">
                            </div>
                        </div>
                    </div>

                    <!-- Invoice Details - Right Side -->
                    <div class="col-md-6">
                        <div class="info-section">
                            <div class="invoice-header">
                                <h5 class="mb-0">INVOICE</h5>
                            </div>
                            <div class="invoice-details">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="invoice_no" class="form-label">INVOICE NO.</label>
                                        <input type="text" class="form-control" id="invoice_no" name="invoice_no" required value="{{ $invoice->invoice_no ?? '' }}">
                                        <div class="invalid-feedback" id="invoice_no-error"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="date_issued" class="form-label">DATE</label>
                                        <input type="date" class="form-control" id="date_issued" name="date_issued" required 
                                            value="{{ isset($receipt) && $receipt->date_issued ? \Carbon\Carbon::parse($receipt->date_issued)->format('Y-m-d') : (isset($invoice) && $invoice->date_issued ? \Carbon\Carbon::parse($invoice->date_issued)->format('Y-m-d') : '') }}">
                                        <div class="invalid-feedback" id="date_issued-error"></div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="trip_reference" class="form-label">TRIP REFERENCE NO.</label>
                                        <input type="text" class="form-control" id="trip_reference" name="trip_reference" value="{{ $receipt->trip_reference ?? '' }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="operator" class="form-label">OPERATOR</label>
                                        <input type="text" class="form-control" id="operator" name="operator" value="{{ $receipt->operator ?? '' }}">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="aircraft_type" class="form-label">AIRCRAFT TYPE</label>
                                        <input type="text" class="form-control" id="aircraft_type" name="aircraft_type" value="{{ $receipt->aircraft_type ?? '' }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="aircraft_registry" class="form-label">AIRCRAFT REGISTRY</label>
                                        <input type="text" class="form-control" id="aircraft_registry" name="aircraft_registry" value="{{ $receipt->aircraft_registry ?? '' }}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <label for="remarks" class="form-label">REMARKS</label>
                                        <textarea class="form-control" id="remarks" name="remarks" rows="2">{{ $receipt->remarks ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Terms and Currency Section -->
                <div class="row mt-4 mb-4">
                    <div class="col-md-6">
                        <label for="payment_terms" class="form-label fw-bold">PAYMENT TERMS:</label>
                        <input type="text" class="form-control" id="payment_terms" name="payment_terms" value="{{ $receipt->payment_terms ?? '' }}">
                    </div>
                    <div class="col-md-6">
                        <label for="currency" class="form-label fw-bold">CURRENCY</label>
                        <select class="form-select" id="currency" name="currency" required>
                            <option value="">Select a currency</option>
                            @if(isset($receipt) && $receipt->currency)
                                <option value="{{ $receipt->currency }}" selected>{{ $receipt->currency }}</option>
                            @elseif(isset($invoice) && $invoice->currency)
                                <option value="{{ $invoice->currency }}" selected>{{ $invoice->currency }}</option>
                            @endif
                        </select>
                        <div class="invalid-feedback" id="currency-error"></div>
                    </div>
                </div>

               <!-- Line Items Table -->
            <div class="table-section">
                <div class="d-flex justify-content-end mb-3">
                    <button type="button" class="btn btn-primary" id="addRowBtn">
                        <i class="bi bi-plus-circle me-1"></i> Add Item
                    </button>
                </div>

   

            <div class="table-responsive">
                <table class="table table-striped table-bordered invoice-items">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="35%">Description</th>
                            <th width="15%">Currency</th>
                            <th width="15%">Unit Price</th>
                            <th width="10%">Unit</th>
                            <th width="15%">Rate</th>
                            <th width="5%">Action</th>
                        </tr>
                    </thead>
                    <tbody id="invoice_items">
                        @php $shown = 0; @endphp
                                @if(isset($receipt) && $receipt->receiptItems && $receipt->receiptItems->count() > 0)
                                    @foreach($receipt->receiptItems as $index => $item)
                                        @if($item->active_flag == 1)
                                            @php $shown++; @endphp
                                            <tr class="line-item-row" id="row_{{ $shown }}">
                                                <td>{{ $shown }}</td>
                                                <td>
                                                    <input type="text" class="form-control form-control-sm" name="descriptions[]" placeholder="Enter description" value="{{ $item->description }}">
                                                </td>
                                                <td>
                                                    <select class="form-select item-currency" name="item_currencies[]" required>
                                                        <option value="{{ $item->currency }}" selected>{{ $item->currency }}</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" class="form-control form-control-sm unit-price" name="unit_prices[]" value="{{ $item->unit_price }}">
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control form-control-sm unit-qty" name="units[]" value="{{ $item->quantity }}">
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" class="form-control form-control-sm rate" name="rates[]" value="{{ $item->rate }}" readonly>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-danger btn-sm remove-row">×</button>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @endif

                                @if($shown == 0)
                                    <!-- Default row if no active items exist -->
                                    <tr class="line-item-row" id="row_1">
                                        <td>1</td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm" name="descriptions[]" placeholder="Enter description">
                                        </td>
                                        <td>
                                            <select class="form-select form-select-sm item-currency" name="item_currencies[]" required>
                                                <option value="">Select a currency</option>
                                            </select>
                                            <div class="invalid-feedback" id="currency-error"></div>
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm unit-price" name="unit_prices[]" value="0.00">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control form-control-sm unit-qty" name="units[]" value="1">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control form-control-sm rate" name="rates[]" value="0.00" readonly>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-row">×</button>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Grand Total Section -->
                <div class="row mb-4">
                    <div class="col-md-6"></div>
                    <div class="col-md-6">
                        <div class="total-section">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="total-label">GRAND TOTAL:</span>
                                <div class="input-group w-50">
                                    <span class="input-group-text" id="total_currency">
                                        {{ isset($receipt) ? $receipt->currency : ($invoice->currency ?? 'USD') }}
                                    </span>
                                    <input type="number" step="0.01" class="form-control" id="grand_total" name="grand_total" 
                                        value="{{ isset($receipt) ? $receipt->amount : ($invoice->amount ?? '0.00') }}" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- File Attachments Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-white">
                                <h5 class="mb-0 fw-bold text-primary">ATTACHMENTS</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="receipt_media" class="form-label fw-semibold">Upload Images/Documents</label>
                                    <input type="file" class="form-control" id="receipt_media" name="receipt_media[]" multiple accept="image/*,.pdf">
                                    <div class="form-text">You can upload multiple images or PDF files. Maximum size: 2MB per file.</div>
                                </div>
                                
                                <div id="file-preview" class="d-flex flex-wrap gap-3 mt-3">
                                    @if(isset($receipt) && $receipt->receiptMedia && count($receipt->receiptMedia) > 0)
                                        @foreach($receipt->receiptMedia as $media)
                                            <div class="media-preview position-relative">
                                                <img src="{{ asset('storage/receipt_media/' . basename($media->file_path)) }}" width="120" height="120" class="img-thumbnail" style="object-fit: cover;">
                                                <input type="hidden" name="existing_media[]" value="{{ $media->id }}">
                                                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 rounded-circle delete-media" data-id="{{ $media->id }}">
                                                    <i class="bi bi-x"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @if(isset($bankAccounts) && count($bankAccounts) > 0)
                    <div class="form-group mb-4">
                        <label for="bank_account_id"><strong>Select Bank Account</strong></label>
                        <select id="bank_account_id" name="bank_account_id" class="form-control" onchange="updateBankDetails(this.value)">
                            <option value="">-- Select Bank Account --</option>
                            @foreach($bankAccounts as $bankAccount)
                                <option value="{{ $bankAccount->id }}" 
                                    data-bank-name="{{ $bankAccount->bank_name }}"
                                    data-account-name="{{ $bankAccount->account_name }}"
                                    data-account-number="{{ $bankAccount->account_number }}"
                                    data-swift-code="{{ $bankAccount->swift_code ?? 'N/A' }}">
                                    {{ $bankAccount->bank_name }} - {{ $bankAccount->account_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <div class="alert alert-warning">No bank accounts available.</div>
                @endif
                <!-- Bank Details Section -->
                <div class="bank-details mb-4">
                    <h5>BANK DETAILS</h5>
                    <div class="bank-info">
                        <p><strong>Bank Name:</strong> ****</p>
                        <p><strong>Account Name:</strong> Flight Axis Document Processing & Air Transport Services</p>
                        <p><strong>Dollar Account No.:</strong> ****</p>
                        <p class="mb-0"><strong>Swift Code:</strong> ****</p>
                    </div>
                </div>
                
                @if(isset($invoice))
                    <input type="hidden" id="invoice_id" name="invoice_id" value="{{ $invoice->id }}">
                @endif
                
                @if(isset($receipt))
                    <input type="hidden" id="receipt_id" name="receipt_id" value="{{ $receipt->id }}">
                @endif

                <div class="row mb-3">
                    <div class="col-12 text-end">
                        <a href="{{ route('invoices.index') }}" class="btn btn-secondary me-2">
                            Cancel
                        </a>
                        <button type="button" id="saveReceiptBtn" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Save Invoice
                        </button>
                    </div>
                </div>

                <!-- Hidden fields for backend compatibility -->
                <input type="hidden" id="amount" name="amount" value="{{ isset($receipt) ? $receipt->amount : ($invoice->amount ?? '') }}">
                <input type="hidden" id="expenses" name="expenses" value="{{ isset($receipt) ? $receipt->expenses : ($invoice->expenses ?? 0) }}">
                <input type="hidden" id="revenue" name="revenue" value="{{ isset($receipt) ? $receipt->revenue : ($invoice->revenue ?? 0) }}">
                <input type="hidden" id="description" name="description" value="{{ isset($receipt) ? $receipt->description : ($invoice->description ?? '') }}">
                
                <div class="footer">
                    <p class="small">Thank you for your business</p>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.2.3/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
     document.addEventListener('DOMContentLoaded', function () {
        const queryString = window.location.search; 
        let taskId = null;
        if (queryString.length > 1) {
            const param = queryString.substring(1); // "8"
            if (!isNaN(param)) {
                taskId = param;
            }
        }

        if (taskId !== null) {
            // Create a hidden input
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'task_id';
            hiddenInput.value = taskId;

            // Append it to the form
            const form = document.getElementById('receiptForm');
            if(form) {
                form.appendChild(hiddenInput);
            }
        }
    });
    function initInvoiceModalHandlers() {
    $(document).ready(function() {
        console.log("Invoice modal handlers initializing");
        
        // Initialize calculations after a short delay to ensure DOM is ready
        setTimeout(function() {
            // Check if we have any rows already
            const existingRows = $('#invoice_items tr.line-item-row').length;
            console.log("Existing rows found:", existingRows);
            
            if (existingRows === 0) {
                // No rows at all, add one
                console.log("No rows found, adding initial row");
                addNewRow();
            } else if (existingRows === 1) {
                // If there's exactly one row but it's not properly formed
                const firstRow = $('#invoice_items tr.line-item-row:first');
                if (firstRow.find('select.item-currency').length === 0 || 
                    firstRow.find('select.item-currency option').length <= 1) {
                    console.log("First row appears incomplete, replacing it");
                    firstRow.remove();
                    addNewRow();
                }
            }
            
            // Initialize calculations for all existing rows
            $('.line-item-row').each(function() {
                calculateRowTotal($(this));
            });
            
            calculateTotal();
        }, 200); // Slightly longer delay to ensure DOM is fully processed
        
        // Initialize select2 for clients if it exists
        if($.fn.select2) {
            $('#client_id').select2({
                width: '100%',
                dropdownParent: $('#createReceiptModal')
            });
            
            // Initialize any existing item-currency select2 instances
            $('.item-currency').each(function() {
                initializeItemCurrencySelect2($(this));
            });
        }
    });
}
        
        // Handle adding new rows to the invoice items table
        $('#addRowBtn').click(function() {
            console.log("Add row button clicked");
            addNewRow();
        });
        
        // Function to add a new row with proper structure
       // Add a flag to prevent multiple executions


function addNewRow() {
    // Prevent multiple simultaneous executions
    if (isAddingRow) {
        console.log("Already adding a row, skipping...");
        return;
    }
    
    isAddingRow = true;
    
    try {
        const rowCount = $('.line-item-row').length + 1;
        const selectedCurrency = $('#currency').val() || '';
        
        // Get values from the previous row if it exists
        let prevDescription = '';
        let prevCurrency = selectedCurrency;
        let prevUnitPrice = '0.00';
        
        // If there are existing rows, get values from the last one
        if (rowCount > 1) {
            const lastRow = $('.line-item-row').last();
            prevDescription = lastRow.find('input[name="descriptions[]"]').val() || '';
            prevCurrency = lastRow.find('.item-currency').val() || selectedCurrency;
            prevUnitPrice = lastRow.find('.unit-price').val() || '0.00';
        }
        
        const newRow = `
            <tr class="line-item-row" id="row_${rowCount}">
                <td>${rowCount}</td>
                <td>
                    <input type="text" class="form-control form-control-sm" name="descriptions[]" placeholder="Enter description" value="${prevDescription}">
                </td>
                <td>
                    <select class="form-select form-select-sm item-currency" id="item_currency_${rowCount}" name="item_currencies[]">
                        <option value="${prevCurrency}">${prevCurrency || 'Select currency'}</option>
                    </select>
                </td>
                <td>
                    <input type="number" step="0.01" class="form-control form-control-sm unit-price" name="unit_prices[]" value="${prevUnitPrice}">
                </td>
                <td>
                    <input type="number" class="form-control form-control-sm unit-qty" name="units[]" value="1">
                </td>
                <td>
                    <input type="number" step="0.01" class="form-control form-control-sm rate" name="rates[]" value="0.00" readonly>
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-row">×</button>
                </td>
            </tr>
        `;
        
        $('#invoice_items').append(newRow);
        
        // Initialize select2 for the new row's currency dropdown
        initializeItemCurrencySelect2($(`#item_currency_${rowCount}`));
        
        // Sync the currency from the main dropdown
        syncItemCurrency($(`#item_currency_${rowCount}`), prevCurrency);
        
        // Initialize calculations for the new row
        calculateRowTotal($(`#row_${rowCount}`));
        
        // Update row numbering
        updateRowNumbers();
        
        console.log("New row added:", rowCount);
    } finally {
        // Reset the flag after a short delay to allow DOM updates
        setTimeout(() => {
            isAddingRow = false;
        }, 100);
    }
}

// Helper function to initialize Select2 for item currency dropdowns
function initializeItemCurrencySelect2(element) {
    if($.fn.select2) {
        element.select2({
            width: '100%',
            dropdownParent: $('#createReceiptModal')
        });
    }
}

// IMPORTANT: Make sure your event binding is done correctly
// Use this pattern to bind the event handler:

$(document).ready(function() {
    // Use event delegation and .off() to prevent multiple bindings
    $(document).off('click', '#add-row-btn').on('click', '#add-row-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        addNewRow();
    });
    
    // Alternative: If you're binding directly to a button
    // $('#add-row-btn').off('click').on('click', function(e) {
    //     e.preventDefault();
    //     e.stopPropagation();
    //     addNewRow();
    // });
});

// If you're initializing the modal/form multiple times, make sure to unbind first:
function initializeReceiptModal() {
    // Unbind existing handlers before binding new ones
    $(document).off('click', '#add-row-btn');
    
    // Then bind the new handler
    $(document).on('click', '#add-row-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        addNewRow();
    });
}
        
        // Helper function to initialize Select2 for item currency dropdowns
        function initializeItemCurrencySelect2(element) {
            if($.fn.select2) {
                element.select2({
                    width: '100%',
                    dropdownParent: $('#createReceiptModal')
                });
            }
        }
        
        // Helper function to sync currency options with the main currency dropdown
        function syncItemCurrency(element, selectedValue) {
            // Get all options from the main currency dropdown
            const currencyOptions = $('#currency option').clone();
            
            // Clear existing options and add the cloned ones
            element.empty().append(currencyOptions);
            
            // Set the selected value
            if (selectedValue) {
                element.val(selectedValue).trigger('change');
            }
        }
        
        // Handle removing rows
        $(document).on('click', '.remove-row', function() {
            // Don't allow removing the last row
            if ($('.line-item-row').length > 1) {
                $(this).closest('tr').remove();
                updateRowNumbers();
                calculateTotal();
                console.log("Row removed, remaining rows:", $('.line-item-row').length);
            } else {
                alert('You cannot remove the last row. At least one item is required.');
            }
        });
        
        // Handle currency change
        $('#currency').change(function() {
            const selectedCurrency = $(this).val();
            console.log("Main currency changed to:", selectedCurrency);
            
            // Update all item currencies to match the main currency
            $('.item-currency').each(function() {
                syncItemCurrency($(this), selectedCurrency);
            });
            
            // Update the currency display in the grand total section
            $('#total_currency').text(selectedCurrency || 'USD');
        });
        
        // Calculate rate when unit price or quantity changes
        $(document).on('input', '.unit-price, .unit-qty', function() {
            const row = $(this).closest('tr');
            calculateRowTotal(row);
            calculateTotal();
        });
        
        // Helper function to calculate a single row's total
        function calculateRowTotal(row) {
            const unitPrice = parseFloat(row.find('.unit-price').val()) || 0;
            const unitQty = parseFloat(row.find('.unit-qty').val()) || 0;
            const rate = unitPrice * unitQty;
            
            row.find('.rate').val(rate.toFixed(2));
        }
        
        // Allow manual editing of grand_total if needed
        $('#grand_total').on('input', function() {
            // When user manually edits the grand total, we don't need to do anything else
            // The new value will be submitted with the form
            
            // Update hidden amount field for backend compatibility
            $('#amount').val($(this).val());
        });
        
        // Calculate the grand total from all rates
        function calculateTotal() {
            let total = 0;
            $('.rate').each(function() {
                total += parseFloat($(this).val()) || 0;
            });
            
            $('#grand_total').val(total.toFixed(2));
            
            // Also update the hidden fields for backend compatibility
            $('#amount').val(total.toFixed(2));
            
            // Build description from all items
            let descriptions = [];
            $('input[name="descriptions[]"]').each(function(index) {
                const desc = $(this).val();
                if(desc) {
                    descriptions.push(desc);
                }
            });
            $('#description').val(descriptions.join(', '));
            
            console.log("Total calculated:", total.toFixed(2));
        }
        
        // Update row numbers when rows are added or removed
        function updateRowNumbers() {
            $('.line-item-row').each(function(index) {
                const rowNum = index + 1;
                $(this).attr('id', 'row_' + rowNum);
                $(this).find('td:first').text(rowNum);
                
                // Update the item currency ID to maintain proper naming
                $(this).find('.item-currency').attr('id', 'item_currency_' + rowNum);
            });
        }
        
        // Handle client selection
        $('#client_id').change(function() {
            const clientId = $(this).val();
            if(clientId) {
                console.log("Client selected:", clientId);
                // Assuming you have an AJAX endpoint to get client details
                $.ajax({
                    url: `/api/clients/${clientId}`,
                    type: 'GET',
                    success: function(response) {
                        $('#client_name').text(response.client_name || '');
                        $('#client_address').html((response.address || '') + 
                                               (response.address && response.country ? '<br>' : '') + 
                                               (response.country || ''));
                    },
                    error: function(xhr) {
                        console.error('Error fetching client details', xhr);
                    }
                });
            } else {
                $('#client_name').text('');
                $('#client_address').html('');
            }
        });
        
        // Save invoice button click handler
        $('#saveInvoiceBtn').click(function() {
            // Perform form validation
            let isValid = true;
            
            // Reset all validation errors
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').hide();
            
            // Check required fields
            $('#createReceiptForm [required]').each(function() {
                if(!$(this).val()) {
                    isValid = false;
                    const fieldId = $(this).attr('id');
                    if (fieldId) {
                        $(`#${fieldId}-error`).text('This field is required').show();
                        $(this).addClass('is-invalid');
                    }
                }
            });
            
            // Check if at least one row exists with a description
            if ($('.line-item-row').length === 0) {
                isValid = false;
                alert('You must add at least one invoice item.');
            } else {
                // Check if any description is empty
                let hasEmptyDescription = false;
                $('input[name="descriptions[]"]').each(function() {
                    if (!$(this).val().trim()) {
                        hasEmptyDescription = true;
                        $(this).addClass('is-invalid');
                    }
                });
                
                if (hasEmptyDescription) {
                    isValid = false;
                    alert('All invoice items must have a description.');
                }
            }
            
            if(isValid) {
                console.log("Form is valid, submitting");
                // Submit form via AJAX
                const formData = $('#createInvoiceForm').serialize();
                
                $.ajax({
                    url: '/invoices',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        // Close modal and refresh page or update UI as needed
                        $('#createInvoiceModal').modal('hide');
                        
                        // Show success message
                        alert('Invoice created successfully!');
                        
                        // Optionally refresh the page or update the invoices table
                        window.location.reload();
                    },
                    error: function(xhr) {
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            const errors = xhr.responseJSON.errors;
                            
                            // Display validation errors
                            for(const field in errors) {
                                const errorMsg = errors[field][0];
                                const fieldId = field.replace(/\./g, '_');
                                $(`#${fieldId}-error`).text(errorMsg).show();
                                $(`#${fieldId}`).addClass('is-invalid');
                            }
                        } else {
                            alert('An error occurred while saving the invoice. Please try again.');
                        }
                    }
                });
            }
        });
        
        // When the modal is shown, ensure the currency is properly set and rows are correct
        $('#createReceiptModal').on('shown.bs.modal', function() {
            console.log("Modal shown");
            
            // Ensure we have a row (backup approach)
            if ($('#invoice_items tr.line-item-row').length === 0) {
                addNewRow();
            }
            
            // Check if any row has incomplete currency setup
            $('.line-item-row').each(function() {
                const currencySelect = $(this).find('.item-currency');
                if (currencySelect.find('option').length <= 1) {
                    // Sync with main currency
                    const selectedCurrency = $('#currency').val();
                    syncItemCurrency(currencySelect, selectedCurrency);
                }
            });
            
            const selectedCurrency = $('#currency').val();
            if (selectedCurrency) {
                $('#total_currency').text(selectedCurrency);
            }
            
            // Recalculate totals
            $('.line-item-row').each(function() {
                calculateRowTotal($(this));
            });
            calculateTotal();
        });
    

    // Fetch currencies from REST Countries API
    fetch('https://restcountries.com/v3.1/all')
        .then(response => response.json())
        .then(data => {
            const currencySelect = $('#currency');
            const currencies = new Set();

            // Extract all available currencies
            data.forEach(country => {
                if (country.currencies) {
                    Object.keys(country.currencies).forEach(code => currencies.add(code));
                }
            });

            const sortedCurrencies = [...currencies].sort();

            // Populate the dropdown with currency options
            sortedCurrencies.forEach(code => {
                const option = new Option(code, code, false, false);
                currencySelect.append(option);
            });

            // Set USD as default if not already set
            if (!currencySelect.val()) {
                currencySelect.val('USD').trigger('change');
            }

            // Initialize select2
            if($.fn.select2) {
                currencySelect.select2({
                    width: '100%',
                    dropdownParent: $('#createReceiptModal')
                });
                
                // Also update all item currencies
                $('.item-currency').each(function() {
                    const selectedValue = $(this).val() || currencySelect.val();
                    syncItemCurrency($(this), selectedValue);
                });
            }
            
            console.log("Currencies loaded successfully");
        })
        .catch(error => {
            console.error("Error loading currencies:", error);
            // Fallback - add some common currencies manually
            const commonCurrencies = ['USD', 'EUR', 'GBP', 'JPY', 'CAD', 'AUD', 'CNY'];
            const currencySelect = $('#currency');
            
            commonCurrencies.forEach(code => {
                const option = new Option(code, code, false, false);
                currencySelect.append(option);
            });
            
            // Set USD as default
            currencySelect.val('USD').trigger('change');
        });
        
    // Helper function to sync item currency with main currency
    function syncItemCurrency(element, selectedValue) {
        // Get all options from the main currency dropdown
        const currencyOptions = $('#currency option').clone();
        
        // Clear existing options and add the cloned ones
        element.empty().append(currencyOptions);
        
        // Set the selected value
        if (selectedValue) {
            element.val(selectedValue).trigger('change');
        }
    }
    
    // Handle file uploads
    $('#receipt_media').on('change', function(e) {
        const filePreview = $('#file-preview');
        const files = e.target.files;
        
        if (files.length > 0) {
            console.log("Files selected:", files.length);
            
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const reader = new FileReader();
                
                // Create a card for each file with description field
                const fileElement = $(`
                    <div class="media-preview position-relative">
                        <div class="card" style="width: 200px;">
                            <div class="position-relative" style="height: 150px;">
                                ${file.type.match('image.*') 
                                    ? '<img class="card-img-top img-preview" style="height: 150px; object-fit: cover;">' 
                                    : '<div class="d-flex justify-content-center align-items-center bg-light" style="height: 150px;"><i class="bi bi-file-earmark-pdf fs-1"></i></div>'}
                            </div>
                            <div class="card-body p-2">
                                <input type="text" class="form-control form-control-sm mb-1" name="new_media_desc[]" placeholder="Add description">
                                <p class="small text-truncate mb-0">${file.name}</p>
                                <input type="hidden" name="file_names[]" value="${file.name}">
                            </div>
                        </div>
                    </div>
                `);
                
                if (file.type.match('image.*')) {
                    reader.onload = function(e) {
                        fileElement.find('.img-preview').attr('src', e.target.result);
                    };
                    reader.readAsDataURL(file);
                }
                
                filePreview.append(fileElement);
            }
        }
    });
   


$(document).on('click', '.edit-btn', function () {
    const invoiceId = $(this).data('id');

    const csrfToken = $('meta[name="csrf-token"]').attr('content');

    $.ajax({
        url: '/load-invoice-modal',
        method: 'GET',
        data: { id: invoiceId },
        success: function(response) {
            $('#pageContainer').html(response);

            // Restore CSRF for AJAX after DOM update
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            // Initialize scripts for the new page
            initInvoiceFormScripts();
        },
        error: function () {
            alert('Failed to load invoice page.');
        }
    });
});

$(document).on('click', '.view-btn', function () {
    const invoiceId = $(this).data('id');
    window.location.href = `/invoices/pdf/${invoiceId}`;
});




// Optional function to fetch and populate invoice data
function fetchInvoiceDetails(id) {
    $.ajax({
        url: `/api/invoices/${id}`, // Adjust based on your endpoint
        method: 'GET',
        success: function(data) {
            // Example: fill fields
            $('#client_id').val(data.client_id).trigger('change');
            $('#currency').val(data.currency).trigger('change');
            $('#grand_total').val(data.total);
            $('#amount').val(data.total);
            
            // Populate line items dynamically (if you return them)
            // You'd clear existing ones and add using addNewRow()
            // This depends on your backend response structure
        },
        error: function () {
            console.log('Could not fetch invoice data.');
        }
    });
}
function initInvoiceAndReceiptHandlers() {
    $(document).ready(function() {
        const hasExistingData = typeof receiptData !== 'undefined' && receiptData;
        // Clean up problematic first row and initialize table structure
        setTimeout(function() {
            // Use specific selectors targeting only the first row
            $('#invoice_items tr.line-item-row:first').remove();
            $('#invoice_items tr:first').remove();
            if (hasExistingData && receiptData.receiptItems && receiptData.receiptItems.length > 0) {
                // If we have existing receipt items, load them
                loadExistingReceiptItems(receiptData.receiptItems);
            } else {
                // Add a fresh row with proper structure for new receipts
                addNewRow();
            }

            
            // Initialize calculations
            calculateTotal();
        }, 100); // Small delay to ensure DOM is fully ready
        
        // Initialize select2 for clients if it exists
        if($.fn.select2) {
            $('#client_id').select2({
                width: '100%',
                dropdownParent: $('#createReceiptModal')
            });
        }
        
        // Handle adding new rows to the invoice items table
        $('#addRowBtn').click(function() {
            addNewRow();
        });
          // Function to load existing receipt items
          function loadExistingReceiptItems(items) {
            // Clear the table first
            $('#invoice_items').empty();
            
            // Add each item from existing data
            items.forEach((item, index) => {
                const rowNum = index + 1;
                const newRow = `
                    <tr class="line-item-row" id="row_${rowNum}">
                        <td>${rowNum}</td>
                        <td>
                            <input type="text" class="form-control form-control-sm" name="descriptions[]" 
                                placeholder="Enter description" value="${item.description || ''}">
                        </td>
                        <td>
                            <select class="form-select form-select-sm item-currency" id="item_currency_${rowNum}" name="item_currencies[]">
                                ${$('#currency').html()}
                            </select>
                        </td>
                        <td>
                            <input type="number" step="0.01" class="form-control form-control-sm unit-price" 
                                name="unit_prices[]" value="${item.unit_price || '0.00'}">
                        </td>
                        <td>
                            <input type="number" class="form-control form-control-sm unit-qty" 
                                name="units[]" value="${item.quantity || '1'}">
                        </td>
                        <td>
                            <input type="number" step="0.01" class="form-control form-control-sm rate" 
                                name="rates[]" value="${item.amount || '0.00'}" readonly>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm remove-row">×</button>
                        </td>
                    </tr>
                `;
                
                $('#invoice_items').append(newRow);
                
                // Set the currency for this item
                $(`#item_currency_${rowNum}`).val(item.currency || $('#currency').val());
                
                // Initialize select2 if available
                if($.fn.select2) {
                    $(`#item_currency_${rowNum}`).select2({
                        width: '100%',
                        dropdownParent: $('#createReceiptModal')
                    });
                }
                
                // Calculate row total
                calculateRowTotal($(`#row_${rowNum}`));
            });
            
            // If no items were loaded (empty array), add a blank row
            if (items.length === 0) {
                addNewRow();
            }
        }
        
        // Function to add a new row with proper structure
        function addNewRow() {
            const rowCount = $('.line-item-row').length + 1;
            const selectedCurrency = $('#currency').val();
            
            // Get values from the previous row if it exists
            let prevDescription = '';
            let prevCurrency = selectedCurrency;
            let prevUnitPrice = '0.00';
            
            // If there are existing rows, get values from the last one
            if (rowCount > 1) {
                const lastRow = $('.line-item-row:last');
                prevDescription = lastRow.find('input[name="descriptions[]"]').val();
                prevCurrency = lastRow.find('.item-currency').val();
                prevUnitPrice = lastRow.find('.unit-price').val();
            }
            
            const newRow = `
                <tr class="line-item-row" id="row_${rowCount}">
                    <td>${rowCount}</td>
                    <td>
                        <input type="text" class="form-control form-control-sm" name="descriptions[]" placeholder="Enter description" value="${prevDescription}">
                    </td>
                    <td>
                        <select class="form-select form-select-sm item-currency" id="item_currency_${rowCount}" name="item_currencies[]">
                            ${$('#currency').html()}
                        </select>
                    </td>
                    <td>
                        <input type="number" step="0.01" class="form-control form-control-sm unit-price" name="unit_prices[]" value="${prevUnitPrice}">
                    </td>
                    <td>
                        <input type="number" class="form-control form-control-sm unit-qty" name="units[]" value="1">
                    </td>
                    <td>
                        <input type="number" step="0.01" class="form-control form-control-sm rate" name="rates[]" value="0.00" readonly>
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm remove-row">×</button>
                    </td>
                </tr>
            `;
            
            $('#invoice_items').append(newRow);
            
            // Set the currency of the new row to match the previous row's currency
            $(`#item_currency_${rowCount}`).val(prevCurrency);
            
            // Initialize select2 for the new row's currency dropdown if select2 is available
            if($.fn.select2) {
                $(`#item_currency_${rowCount}`).select2({
                    width: '100%',
                    dropdownParent: $('#createReceiptModal')
                });
            }
            
            // Initialize calculations for the new row
            calculateRowTotal($(`#row_${rowCount}`));
            
            // Update row numbering
            updateRowNumbers();
        }
        
        // Handle removing rows
        $(document).on('click', '.remove-row', function() {
            // Don't allow removing the last row
            if ($('.line-item-row').length > 1) {
                $(this).closest('tr').remove();
                updateRowNumbers();
                calculateTotal();
            } else {
                alert('You cannot remove the last row. At least one item is required.');
            }
        });
        
        // Handle currency change
        $('#currency').change(function() {
            const selectedCurrency = $(this).val();
            
            // Update all item currencies to match the main currency
            $('.item-currency').val(selectedCurrency).trigger('change');
            
            // Update the currency display in the grand total section
            $('#total_currency').text(selectedCurrency || 'USD');
        });
        
        // Calculate rate when unit price or quantity changes
        $(document).on('input', '.unit-price, .unit-qty', function() {
            const row = $(this).closest('tr');
            calculateRowTotal(row);
            calculateTotal();
        });
        
        // Helper function to calculate a single row's total
        function calculateRowTotal(row) {
            const unitPrice = parseFloat(row.find('.unit-price').val()) || 0;
            const unitQty = parseFloat(row.find('.unit-qty').val()) || 0;
            const rate = unitPrice * unitQty;
            
            row.find('.rate').val(rate.toFixed(2));
        }
        
        // Allow manual editing of grand_total if needed
        $('#grand_total').on('input', function() {
            // When user manually edits the grand total, we don't need to do anything else
            // The new value will be submitted with the form
            
            // Update hidden amount field for backend compatibility
            $('#amount').val($(this).val());
        });
        
        // Calculate the grand total from all rates
        function calculateTotal() {
            let total = 0;
            $('.rate').each(function() {
                total += parseFloat($(this).val()) || 0;
            });
            
            $('#grand_total').val(total.toFixed(2));
            
            // Also update the hidden fields for backend compatibility
            $('#amount').val(total.toFixed(2));
            
            // Build description from all items
            let descriptions = [];
            $('input[name="descriptions[]"]').each(function(index) {
                const desc = $(this).val();
                if(desc) {
                    descriptions.push(desc);
                }
            });
            $('#description').val(descriptions.join(', '));
        }
        
        // Update row numbers when rows are added or removed
        function updateRowNumbers() {
            $('.line-item-row').each(function(index) {
                const rowNum = index + 1;
                $(this).attr('id', 'row_' + rowNum);
                $(this).find('td:first').text(rowNum);
                
                // Update the item currency ID to maintain proper naming
                $(this).find('.item-currency').attr('id', 'item_currency_' + rowNum);
            });
            calculateTotal();
        }
        
        // Handle client selection
        $('#client_id').change(function() {
            const clientId = $(this).val();
            if(clientId) {
                // Assuming you have an AJAX endpoint to get client details
                $.ajax({
                    url: `/api/clients/${clientId}`,
                    type: 'GET',
                    success: function(response) {
                        $('#client_name').text(response.client_name);
                        $('#client_address').html(response.address + '<br>' + response.country);
                    },
                    error: function(xhr) {
                        console.error('Error fetching client details', xhr);
                    }
                });
            } else {
                $('#client_name').text('');
                $('#client_address').html('');
            }
        });
        function updateBankDetails(id) {
            const option = document.querySelector(`#bank_account_id option[value="${id}"]`);
            if (option) {
                document.getElementById('selected-bank-name').textContent = option.dataset.bankName;
                document.getElementById('selected-account-name').textContent = option.dataset.accountName;
                document.getElementById('selected-account-number').textContent = option.dataset.accountNumber;
                document.getElementById('selected-swift-code').textContent = option.dataset.swiftCode;
            }
        }
        $(document).ready(function () {
            $(document).on('click', '#saveReceiptBtn', function (event) {
                event.preventDefault();
                console.log('🔥 SaveReceiptBtn clicked!');
        
                // Form validation (same logic as before)
                let isValid = true;
                const formSelector = '#createReceiptForm';
        
                $(`${formSelector} [required]`).each(function () {
                    if (!$(this).val()) {
                        isValid = false;
                        const fieldId = $(this).attr('id');
                        $(`#${fieldId}-error`).text('This field is required').show();
                        $(this).addClass('is-invalid');
                    } else {
                        const fieldId = $(this).attr('id');
                        $(`#${fieldId}-error`).hide();
                        $(this).removeClass('is-invalid');
                    }
                });
        
                if (isValid) {
                    $('#saveReceiptBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');
        
                    // Create FormData from the form element directly
                    const formData = new FormData(document.getElementById('createReceiptForm'));
                    const queryString = window.location.search; 
                    let taskId = null;
if (queryString.length > 1) {
    const param = queryString.substring(1); // "8"
    if (!isNaN(param)) {
        taskId = param;
    }
}
                    const fileInput = document.getElementById('receipt_media');
                    console.log('Files selected:', fileInput?.files?.length || 0);

                    // Let's also log what's in the FormData
                    for (const pair of formData.entries()) {
                        console.log(pair[0], pair[1]);
                    }
                    const endpoint = '/save-receipt'; // <-- Always use the correct one
        
                    // Add fields that might not be properly captured
                   // Add your existing form data code
                   formData.append('client_id', $('#client_id').val());
formData.append('invoice_id', $('#invoice_id').val());
formData.append('date_issued', $('#date_issued').val());
formData.append('currency', $('#currency').val());
formData.append('grand_total', $('#grand_total').val());
console.log('task_id:', $('#task_id').val());
formData.append('task_id', $('#task_id').val());



                    // Add extra receipt fields
                    if ($('#trip_reference').length) {
                        formData.append('trip_reference', $('#trip_reference').val());
                        formData.append('operator', $('#operator').val());
                        formData.append('aircraft_type', $('#aircraft_type').val());
                        formData.append('aircraft_registry', $('#aircraft_registry').val());
                        formData.append('remarks', $('#remarks').val());
                        formData.append('payment_terms', $('#payment_terms').val());
                        formData.append('special_mention', $('#special_mention').val());
                    }

                    // Add items
                    $('.line-item-row').each(function (index) {
                        formData.append(`descriptions[${index}]`, $(this).find('input[name="descriptions[]"]').val());
                        formData.append(`item_currencies[${index}]`, $(this).find('.item-currency').val());
                        formData.append(`unit_prices[${index}]`, $(this).find('.unit-price').val());
                        formData.append(`units[${index}]`, $(this).find('.unit-qty').val());
                        formData.append(`rates[${index}]`, $(this).find('.rate').val());
                    });

                    // Add existing media with descriptions
                    const existingMedia = [];
                    $('input[name^="existing_media"]').each(function() {
                        const mediaId = parseInt($(this).val(), 10);
                        if (!isNaN(mediaId)) {
                            existingMedia.push(mediaId);
                        }
                    });

                    // Now properly append them as sequential array items
                    existingMedia.forEach((mediaId, index) => {
                        formData.append(`existing_media[${index}]`, mediaId);
                        
                        // Find the corresponding description input
                        const descInput = $(`input[name="existing_media_desc[${mediaId}]"]`);
                        if (descInput.length) {
                            formData.append(`existing_media_desc[${mediaId}]`, descInput.val());
                        }
                    });

                    // Log the form data to verify
                    console.log('Existing media values:');
                    for (const pair of formData.entries()) {
                        if (pair[0].startsWith('existing_media')) {
                            console.log(pair[0], pair[1], typeof pair[1]);
                        }
                    }

                    // Add new media descriptions (for newly uploaded files)
                    $('input[name="new_media_desc[]"]').each(function(index) {
                        formData.append(`new_media_desc[${index}]`, $(this).val());
                    });

                    // Add the files from the file input
                    const receiptMediaInput = document.getElementById('receipt_media');
                    if (receiptMediaInput.files.length > 0) {
                        for (let i = 0; i < receiptMediaInput.files.length; i++) {
                            formData.append('receipt_media[]', receiptMediaInput.files[i]);
                        }
                    }
                    // File uploads are already included in the FormData object when created from the form element
                    // The FormData constructor automatically captures all form fields including file inputs
        
                    console.log('👉 Sending to endpoint:', endpoint);
                    console.log('🔥 Final form submit prevented!');
                    
                    $.ajax({
                        url: endpoint,
                        type: 'POST',
                        data: formData,
                        processData: false,  // Important for FormData
                        contentType: false,  // Important for FormData
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (response) {
                            $('#saveReceiptBtn').prop('disabled', false).html('Save');
                        
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: 'Receipt saved successfully',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                if (response.receipt_id) {
                                    // Open the PDF download in a new tab
                                    window.open(`/generate-pdf/${response.receipt_id}`, '_blank');
                                
                                    // Optionally go to the receipt view too
                                    const invoiceId = $('#invoice_id').val();
                                    window.location.href = `/invoices/pdf/${invoiceId}`;
                                    
                                } else {
                                    window.location.reload();
                                }
                            });
                            
                        },
                        error: function (xhr) {
                            $('#saveReceiptBtn').prop('disabled', false).html('Save');
                            
                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                const errors = xhr.responseJSON.errors;
                                let errorMessages = '';
                    
                                // Loop through the errors and concatenate them into a single string
                                for (const field in errors) {
                                    const errorMsg = errors[field][0];  // Get the first error message for each field
                                    errorMessages += `${errorMsg}\n`;  // Append error message to the string
                                }
                    
                                // Show the error messages using Swal
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Failed',
                                    text: errorMessages,  // Show the concatenated error messages
                                    confirmButtonText: 'OK'
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'An error occurred while saving. Please try again.',
                                    confirmButtonText: 'OK'
                                });
                            }
                        }
                    });
                }
            });
        });
        
        $('#createReceiptForm').on('submit', function(e) {
            e.preventDefault();
            console.log('🚨 SOMETHING ELSE IS TRYING TO SUBMIT THIS FORM!');
        });
        
        // When the modal is shown, ensure the currency is properly set and rows are correct
        $('#createReceiptModal').on('shown.bs.modal', function() {
            // Check if we need to fix rows - this is a backup approach if the document.ready method doesn't work
            if ($('#invoice_items tr.line-item-row').length === 1 && $('#invoice_items tr.line-item-row:first').find('select.item-currency').length === 0) {
                // Remove the problematic row and add a new one
                $('#invoice_items tr.line-item-row:first').remove();
                addNewRow();
            }
            
            const selectedCurrency = $('#currency').val();
            if (selectedCurrency) {
                $('#total_currency').text(selectedCurrency);
            }
        });
        if (hasExistingData) {
            // Set the client
            if (receiptData.client_id) {
                $('#client_id').val(receiptData.client_id).trigger('change');
            }
            
            // Set the currency
            if (receiptData.currency) {
                $('#currency').val(receiptData.currency).trigger('change');
            }
            
            // Additional receipt fields
            if (receiptData.trip_reference) {
                $('#trip_reference').val(receiptData.trip_reference);
            }
            if (receiptData.operator) {
                $('#operator').val(receiptData.operator);
            }
            if (receiptData.aircraft_type) {
                $('#aircraft_type').val(receiptData.aircraft_type);
            }
            if (receiptData.aircraft_registry) {
                $('#aircraft_registry').val(receiptData.aircraft_registry);
            }
            if (receiptData.remarks) {
                $('#remarks').val(receiptData.remarks);
            }
            if (receiptData.payment_terms) {
                $('#payment_terms').val(receiptData.payment_terms);
            }
            
            // Set the total amount
            if (receiptData.amount) {
                $('#grand_total').val(receiptData.amount);
                $('#amount').val(receiptData.amount);
            }
        }
    
    });
  
    
}
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('receipt_media');
    const descriptionContainer = document.getElementById('new-files-description');
    
    fileInput.addEventListener('change', function() {
        // Clear previous entries
        descriptionContainer.innerHTML = '';
        
        if (this.files.length > 0) {
            // Add a heading
            const heading = document.createElement('h6');
            heading.className = 'mb-3';
            heading.textContent = 'Add descriptions for new files:';
            descriptionContainer.appendChild(heading);
            
            // Create description fields for each file
            Array.from(this.files).forEach((file, index) => {
                const fileGroup = document.createElement('div');
                fileGroup.className = 'mb-2 p-2 border rounded';
                
                const nameLabel = document.createElement('p');
                nameLabel.className = 'mb-1 fw-semibold';
                nameLabel.textContent = file.name;
                
                const descInput = document.createElement('input');
                descInput.type = 'text';
                descInput.name = `media_descriptions[]`;
                descInput.className = 'form-control form-control-sm';
                descInput.placeholder = 'Add description for this file';
                
                fileGroup.appendChild(nameLabel);
                fileGroup.appendChild(descInput);
                descriptionContainer.appendChild(fileGroup);
            });
        }
    });
});
// Initialize the combined functionality when document is ready
$(document).ready(function() {
    initInvoiceAndReceiptHandlers();
});
$(document).ready(function() {
    $('#clientFilter').change(function() {
        let clientId = $(this).val();
        
        // If you're also using the search functionality
        let searchTerm = $('#search').val();
        
        $.ajax({
            url: '{{ route("invoices.index") }}',
            type: 'GET',
            data: {
                client_id: clientId,
                search: searchTerm,
                // Include any other filter parameters
            },
            success: function(response) {
                // Update your table with the response
                $('#invoicesTable').html(response);
            }
        });
    });
});

window.addEventListener('submit', function(e) {
    console.log('🔥 SOMETHING submitted the form!');
});
</script>
    <script>
      
        document.addEventListener("DOMContentLoaded", function() {
        const companyAddressSelect = document.getElementById("company_address_id");

        // Check if the invoice already has a selected address to populate the company header
        const selectedOption = companyAddressSelect.querySelector('option:checked');
        if (selectedOption) {
            updateCompanyHeader(selectedOption);
        }

        // Add event listener for when the user selects a new address
        companyAddressSelect.addEventListener("change", function() {
            const selectedOption = companyAddressSelect.options[companyAddressSelect.selectedIndex];
            updateCompanyHeader(selectedOption);
        });

        // Update the company header with the selected address information
        function updateCompanyHeader(option) {
            const addressName = option.getAttribute("data-address-name");
            const fullAddress = option.getAttribute("data-full-address");

            // Set company name
            document.getElementById("company_name").innerText = addressName ? addressName : 'FLIGHT AXIS';

            // Set company description (building number, street, city, region)
            const addressParts = fullAddress.split(',');
            const description = addressParts.slice(0, 4).join(', ') || 'Document Processing and Air Transport Services';
            document.getElementById("company_description").innerText = description;

            // Set full company address
            const fullAddressText = fullAddress || '3F RM 310-A Pair PKGSS Center Ninoy Aquino Ave. NAIA Compound Brg 198, Pasay City 1300 Philippines';
            document.getElementById("company_address").innerText = fullAddressText;
        }
    });
    </script>
    <script>
// Make sure receiptData is properly defined
var receiptData = @json($receipt ?? null);
console.log('Receipt data loaded:', receiptData);
</script>
@if(isset($receipt))
<script>
    // Make receipt data available to JavaScript
    var receiptData = {
        id: {{ $receipt->id }},
        client_id: {{ $receipt->client_id ?? 'null' }},
        currency: "{{ $receipt->currency }}",
        amount: "{{ $receipt->amount }}",
        receiptItems: @json($receipt->receiptItems->where('active_flag', 1))
    };
    console.log('Receipt data initialized:', receiptData);

</script>

@endif
</body>
@endsection