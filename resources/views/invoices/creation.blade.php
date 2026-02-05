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
                <i class="bi bi-arrow-left me-1"></i> Back to Invoices
            </a>
        </div>
        
        <div class="invoice-container">
            <form id="createReceiptForm" method="POST" enctype="multipart/form-data">
            <div class="row mb-3">
               

              <!-- Company Header - Now Dynamic Based on Selection -->
            <div class="company-header text-center">
                <h3 id="company_name">
                    @if (!$isDraft && isset($invoice->companyAddress))
                        {{ $invoice->companyAddress->address_name }}
                    @else
                        FLIGHT AXIS
                    @endif
                </h3>

                <div class="col-12">
                        <label for="company_address_id" class="form-label fw-bold">SELECT COMPANY ADDRESS:</label>
                        <select class="form-select" id="company_address_id" name="company_address_id" required>
                            <option value="">Select a company address</option>
                            @foreach($companyAddresses as $address)
                                <option value="{{ $address->id }}"
                                    data-address-name="{{ $address->address_name }}"
                                    data-full-address="{{ $address->building_no }}, {{ $address->street }}, {{ $address->city }}, {{ $address->region }} {{ $address->postal_code }}, {{ $address->country }}"
                                    {{ (isset($invoice) && isset($invoice->company_address_id) && $invoice->company_address_id == $address->id) ? 'selected' : '' }}>
                                    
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
                                            {{ 
                                                (isset($receipt) && isset($receipt->client_id) && $receipt->client_id == $client->id) ||
                                                (isset($invoice) && isset($invoice->client_id) && $invoice->client_id == $client->id)
                                                    ? 'selected' 
                                                    : '' 
                                            }}>
                                            {{ $client->client_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback" id="client_id-error"></div>
                            </div>
                            <div id="client_info">
                                <div class="mb-2">
                                <strong id="client_name">
                                    @if (isset($receipt) && isset($receipt->client))
                                        {{ $receipt->client->client_name }}
                                    @elseif (isset($invoice))
                                        @if (is_object($invoice) && isset($invoice->client))
                                            {{ is_object($invoice->client) ? $invoice->client->client_name : $invoice->client }}
                                        @elseif (isset($invoice->client_id))
                                            @php
                                                $clientName = \App\Models\Client::find($invoice->client_id)?->client_name;
                                            @endphp
                                            {{ $clientName }}
                                        @endif
                                    @endif
                                </strong>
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
                                  value="{{ optional($invoice)->special_mention }}"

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

                <!-- VAT Checkbox Section -->
                <div class="row mb-3">
                    <div class="col-md-6"></div>
                    <div class="col-md-6">
                        <div class="form-check">
                           <input class="form-check-input" type="checkbox" id="include_vat" name="include_vat" value="1" 
    {{ ($receipt?->include_vat ?? false) || ($invoice?->include_vat ?? false) ? 'checked' : '' }}>

                            <label class="form-check-label fw-bold" for="include_vat">
                                Include VAT (12%)
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Subtotal and VAT Display -->
                <div class="row mb-2">
                    <div class="col-md-6"></div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="subtotal-label">SUBTOTAL:</span>
                            <div class="input-group w-50">
                                <span class="input-group-text" id="subtotal_currency">
                                    {{ isset($receipt) ? $receipt->currency : ($invoice->currency ?? 'USD') }}
                                </span>
                                <input type="number" step="0.01" class="form-control" id="subtotal" name="subtotal" 
                                    value="{{ isset($receipt) ? $receipt->subtotal : ($invoice->subtotal ?? '0.00') }}" readonly>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mb-2" id="vat_display" style="display: none;">
                            <span class="vat-label">VAT (12%):</span>
                            <div class="input-group w-50">
                                <span class="input-group-text" id="vat_currency">
                                    {{ isset($receipt) ? $receipt->currency : ($invoice->currency ?? 'USD') }}
                                </span>
                                <input type="number" step="0.01" class="form-control" id="vat_amount" name="vat_amount" 
                                    value="{{ isset($receipt) ? $receipt->vat_amount : ($invoice->vat_amount ?? '0.00') }}" readonly>
                            </div>
                        </div>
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
                                
                                @php
    $shownMedia = [];
@endphp

<div id="file-preview" class="d-flex flex-wrap gap-3 mt-3">
    @if(isset($receipt) && $receipt->receiptMedia && count($receipt->receiptMedia) > 0)
        @foreach($receipt->receiptMedia as $media)
            @if(!in_array($media->receipt_media, $shownMedia))
                @php
                    $shownMedia[] = $media->receipt_media;
                @endphp
                <div class="media-preview position-relative">
                    <img src="{{ asset('storage/' . $media->receipt_media) }}" width="120" height="120" class="img-thumbnail" style="object-fit: cover;">
                    <input type="hidden" name="existing_media[]" value="{{ $media->id }}">
                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 rounded-circle delete-media" data-id="{{ $media->id }}">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            @endif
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
                @if(isset($task_id))
                    <input type="hidden" id="task_id" name="task_id" value="{{ $task_id }}">
                @endif
                
                <div class="footer">
                    <p class="small">Thank you for your business</p>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/html2pdf.js@0.10.1/dist/html2pdf.bundle.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/invoices.js') }}"></script>

<script>
    /**
 * Invoice and Receipt Management System
 * Refactored for better maintainability and organization with integrated VAT calculation
 */

// Combined Invoice and Receipt Manager with Draft functionality and VAT
class InvoiceManager {
    constructor(options = {}) {
        // Draft functionality properties
        this.draftId = options.draftId || window.draftId || null;
        this.isDraft = options.isDraft || window.isDraft || false;
        this.autoSaveInterval = null;
        this.hasUnsavedChanges = false;
        
        // Receipt functionality properties
        this.isAddingRow = false;
        this.receiptData = window.receiptData || null;
        
        this.init();
    }

    init() {
        this.initializeEventListeners();
        this.loadCurrencies();
        this.setupValidation();
        
        // Initialize draft features if needed
        if (this.isDraft && this.draftId) {
            this.initializeDraftFeatures();
        }
        
        // Initialize on DOM ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.initializeUI());
        } else {
            this.initializeUI();
        }
    }

    // ===== DRAFT FUNCTIONALITY =====
    initializeDraftFeatures() {
        this.startAutoSave();
        this.trackChanges();
        this.handlePageUnload();
        this.setupDraftButtons();
    }
    
    startAutoSave() {
        // Auto-save every 30 seconds
        this.autoSaveInterval = setInterval(() => {
            if (this.hasUnsavedChanges) {
                this.autoSave();
            }
        }, 30000);
    }
    
    trackChanges() {
        // Track form changes
        const form = document.getElementById('invoice-form') || document.getElementById('createReceiptForm');
        if (form) {
            form.addEventListener('input', () => {
                this.hasUnsavedChanges = true;
                this.updateSaveButton();
            });
            
            form.addEventListener('change', () => {
                this.hasUnsavedChanges = true;
                this.updateSaveButton();
            });
        }
    }
    
    handlePageUnload() {
        window.addEventListener('beforeunload', (e) => {
            if (this.hasUnsavedChanges && this.isDraft) {
                e.preventDefault();
                e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
            }
        });
    }
    
    setupDraftButtons() {
        // Save Draft button
        const saveDraftBtn = document.getElementById('save-draft-btn');
        if (saveDraftBtn) {
            saveDraftBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.saveDraft();
            });
        }
        
        // Discard Draft button
        const discardDraftBtn = document.getElementById('discard-draft-btn');
        if (discardDraftBtn) {
            discardDraftBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.discardDraft();
            });
        }
    }
    
    autoSave() {
        const formData = this.getFormData();
        
        fetch(`/invoices/auto-save-draft/${this.draftId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.hasUnsavedChanges = false;
                this.showAutoSaveIndicator();
            }
        })
        .catch(error => {
            console.error('Auto-save failed:', error);
        });
    }
    
    saveDraft() {
        const formData = this.getFormData();
        
        // Show loading state
        this.setButtonLoading('save-draft-btn', true);
        
        fetch(`/invoices/save-draft/${this.draftId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.hasUnsavedChanges = false;
                this.isDraft = false;
                
                // Clear auto-save
                if (this.autoSaveInterval) {
                    clearInterval(this.autoSaveInterval);
                }
                
                // Show success message
                this.showSuccessMessage(data.message);
                
                // Redirect if provided
                if (data.redirect) {
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 1500);
                }
            } else {
                this.showErrorMessage(data.message);
            }
        })
        .catch(error => {
            console.error('Save failed:', error);
            this.showErrorMessage('Error saving invoice');
        })
        .finally(() => {
            this.setButtonLoading('save-draft-btn', false);
        });
    }
    
    discardDraft() {
        if (!confirm('Are you sure you want to discard this draft? This action cannot be undone.')) {
            return;
        }
        
        fetch(`/invoices/discard-draft/${this.draftId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.hasUnsavedChanges = false;
                this.isDraft = false;
                
                // Clear auto-save
                if (this.autoSaveInterval) {
                    clearInterval(this.autoSaveInterval);
                }
                
                // Redirect
                if (data.redirect) {
                    window.location.href = data.redirect;
                }
            } else {
                this.showErrorMessage(data.message);
            }
        })
        .catch(error => {
            console.error('Discard failed:', error);
            this.showErrorMessage('Error discarding draft');
        });
    }

    // ===== UI INITIALIZATION =====
    initializeUI() {
        this.initializeSelect2();
        this.setupInvoiceItems();
        this.populateExistingData();
        this.initializeFileHandling();
        this.initializeVATHandling(); // Add VAT initialization
    }

    initializeEventListeners() {
        $(document).ready(() => {
            // Remove any existing listeners first to prevent duplicates
            $(document).off('click.invoiceManager');
            $(document).off('input.invoiceManager');
            $(document).off('change.invoiceManager');

            // Row management - Use namespaced events to prevent duplicates
            $(document).on('click.invoiceManager', '#addRowBtn, #add-row-btn', (e) => {
                e.preventDefault();
                e.stopPropagation();
                this.addNewRow();
            });

            $(document).on('click.invoiceManager', '.remove-row', (e) => this.removeRow(e));
            
            // Calculations - Updated to include VAT
            $(document).on('input.invoiceManager', '.unit-price, .unit-qty', (e) => {
                const row = $(e.target).closest('tr');
                this.calculateRowTotal(row);
                this.calculateTotalsWithVAT(); // Use new VAT calculation method
                
                // Mark as changed for draft functionality
                if (this.isDraft) {
                    this.hasUnsavedChanges = true;
                    this.updateSaveButton();
                }
            });

            // VAT checkbox handling
            $(document).on('change.invoiceManager', '#include_vat', () => {
                this.calculateTotalsWithVAT();
                if (this.isDraft) {
                    this.hasUnsavedChanges = true;
                    this.updateSaveButton();
                }
            });

            // Currency management
            $('#currency').off('change.invoiceManager').on('change.invoiceManager', (e) => {
                this.handleCurrencyChange(e);
                this.calculateTotalsWithVAT(); // Recalculate with new currency
                if (this.isDraft) {
                    this.hasUnsavedChanges = true;
                    this.updateSaveButton();
                }
            });
            
            // Client selection
            $('#client_id').off('change.invoiceManager').on('change.invoiceManager', (e) => {
                this.handleClientChange(e);
                if (this.isDraft) {
                    this.hasUnsavedChanges = true;
                    this.updateSaveButton();
                }
            });
            
            // Form submission
            $(document).off('click.invoiceManager', '#saveReceiptBtn').on('click.invoiceManager', '#saveReceiptBtn', (e) => this.handleFormSubmit(e));
            
            // Modal events
            $('#createReceiptModal').off('shown.bs.modal.invoiceManager').on('shown.bs.modal.invoiceManager', () => this.onModalShow());
            
            // Company address updates
            $('#company_address_id').off('change.invoiceManager').on('change.invoiceManager', (e) => this.updateCompanyHeader(e));
            
            // Edit/View buttons
            $(document).off('click.invoiceManager', '.edit-btn').on('click.invoiceManager', '.edit-btn', (e) => this.handleEdit(e));
            $(document).off('click.invoiceManager', '.view-btn').on('click.invoiceManager', '.view-btn', (e) => this.handleView(e));
            
            // File management
            $(document).off('click.invoiceManager', '.delete-media').on('click.invoiceManager', '.delete-media', (e) => this.handleDeleteMedia(e));
            
            // Client filtering
            $('#clientFilter').off('change.invoiceManager').on('change.invoiceManager', (e) => this.handleClientFilter(e));
            
            // Prevent form submission
            $('#createReceiptForm, #invoice-form').off('submit.invoiceManager').on('submit.invoiceManager', (e) => {
                e.preventDefault();
                console.log('Form submission prevented - using AJAX instead');
            });
        });
    }

    // ===== VAT FUNCTIONALITY =====
    initializeVATHandling() {
        const includeVatCheckbox = document.getElementById('include_vat');
        const vatDisplay = document.getElementById('vat_display');
        
        if (includeVatCheckbox) {
            // Set initial VAT display state
            if (includeVatCheckbox.checked && vatDisplay) {
                vatDisplay.style.display = 'flex';
            }
            
            // Calculate totals on page load
            this.calculateTotalsWithVAT();
        }
    }

    calculateTotalsWithVAT() {
        let subtotal = 0;
        
        // Calculate subtotal from all line items
        $('.rate').each(function() {
            const rate = parseFloat($(this).val()) || 0;
            subtotal += rate;
        });

        // Update subtotal field
        const subtotalInput = $('#subtotal');
        if (subtotalInput.length) {
            subtotalInput.val(subtotal.toFixed(2));
        }

        // Calculate VAT if checkbox is checked
        const includeVatCheckbox = $('#include_vat');
        const vatDisplay = $('#vat_display');
        const vatAmountInput = $('#vat_amount');
        
        let vatAmount = 0;
        let grandTotal = subtotal;

        if (includeVatCheckbox.length && includeVatCheckbox.is(':checked')) {
            vatAmount = subtotal * 0.12; // 12% VAT
            grandTotal = subtotal + vatAmount;
            
            if (vatDisplay.length) {
                vatDisplay.show();
            }
        } else {
            if (vatDisplay.length) {
                vatDisplay.hide();
            }
        }

        // Update VAT amount field
        if (vatAmountInput.length) {
            vatAmountInput.val(vatAmount.toFixed(2));
        }

        // Update grand total fields
        $('#grand_total').val(grandTotal.toFixed(2));
        $('#amount').val(grandTotal.toFixed(2));

        // Update currency symbols
        const currency = $('#currency').val() || 'USD';
        $('#subtotal_currency').text(currency);
        $('#vat_currency').text(currency);
        $('#total_currency').text(currency);

        // Build description from all items
        const descriptions = [];
        $('input[name="descriptions[]"]').each(function() {
            const desc = $(this).val();
            if (desc && desc.trim()) descriptions.push(desc.trim());
        });
        $('#description').val(descriptions.join(', '));

        console.log('Totals calculated - Subtotal:', subtotal.toFixed(2), 'VAT:', vatAmount.toFixed(2), 'Grand Total:', grandTotal.toFixed(2));
    }

    // ===== ROW MANAGEMENT =====
    addNewRow() {
        if (this.isAddingRow) {
            console.log('Already adding a row, skipping...');
            return;
        }

        this.isAddingRow = true;

        try {
            const rowCount = $('.line-item-row').length + 1;
            const selectedCurrency = $('#currency').val() || 'USD';

            const prevRowData = {
                description: '', // Always empty
                currency: selectedCurrency,
                unitPrice: '0.00'
            };

            const newRow = this.createRowHTML(rowCount, prevRowData);

            $('#invoice_items').append(newRow);

            this.initializeRowCurrency(rowCount, prevRowData.currency);
            this.calculateRowTotal($(`#row_${rowCount}`));
            this.updateRowNumbers();

            if (this.isDraft) {
                this.hasUnsavedChanges = true;
                this.updateSaveButton();
            }

            console.log('New row added:', rowCount);
        } finally {
            setTimeout(() => {
                this.isAddingRow = false;
            }, 100);
        }
    }

    getPreviousRowData(defaultCurrency) {
        const lastRow = $('.line-item-row').last();
        if (lastRow.length === 0) {
            return {
                description: '',
                currency: defaultCurrency,
                unitPrice: '0.00'
            };
        }

        return {
            description: '', // Fixed: Don't copy description
            currency: lastRow.find('.item-currency').val() || defaultCurrency,
            unitPrice: '0.00' // Fixed: Start with 0.00 instead of copying
        };
    }

    createRowHTML(rowCount, data) {
        return `
            <tr class="line-item-row" id="row_${rowCount}">
                <td>${rowCount}</td>
                <td>
                    <input type="text" class="form-control form-control-sm" 
                           name="descriptions[]" placeholder="Enter description" 
                           value="${data.description || ''}">
                </td>
                <td>
                    <select class="form-select form-select-sm item-currency" 
                            id="item_currency_${rowCount}" name="item_currencies[]">
                        <option value="${data.currency}">${data.currency}</option>
                    </select>
                </td>
                <td>
                    <input type="number" step="0.01" class="form-control form-control-sm unit-price" 
                           name="unit_prices[]" value="${data.unitPrice || '0.00'}">
                </td>
                <td>
                    <input type="number" class="form-control form-control-sm unit-qty" 
                           name="units[]" value="1">
                </td>
                <td>
                    <input type="number" step="0.01" class="form-control form-control-sm rate" 
                           name="rates[]" value="0.00" readonly>
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-row">×</button>
                </td>
            </tr>
        `;
    }

    removeRow(e) {
        const rowCount = $('.line-item-row').length;
        if (rowCount > 1) {
            $(e.target).closest('tr').remove();
            this.updateRowNumbers();
            this.calculateTotalsWithVAT(); // Use new VAT calculation method
            
            // Mark as changed for draft functionality
            if (this.isDraft) {
                this.hasUnsavedChanges = true;
                this.updateSaveButton();
            }
            
            console.log('Row removed, remaining rows:', $('.line-item-row').length);
        } else {
            this.showAlert('You cannot remove the last row. At least one item is required.');
        }
    }

    updateRowNumbers() {
        $('.line-item-row').each((index, row) => {
            const rowNum = index + 1;
            $(row).attr('id', `row_${rowNum}`);
            $(row).find('td:first').text(rowNum);
            $(row).find('.item-currency').attr('id', `item_currency_${rowNum}`);
        });
        this.calculateTotalsWithVAT(); // Use new VAT calculation method
    }

    // ===== CALCULATIONS =====
    calculateRowTotal(row) {
        const unitPrice = parseFloat(row.find('.unit-price').val()) || 0;
        const unitQty = parseFloat(row.find('.unit-qty').val()) || 0;
        const rate = unitPrice * unitQty;
        
        row.find('.rate').val(rate.toFixed(2));
    }

    // Legacy method - now redirects to VAT calculation
    calculateGrandTotal() {
        this.calculateTotalsWithVAT();
    }

    // ===== CURRENCY MANAGEMENT =====
    async loadCurrencies() {
        try {
            const response = await fetch('https://restcountries.com/v3.1/all?fields=currencies');
            const data = await response.json();
            
            const currencies = new Set();
            data.forEach(country => {
                if (country.currencies) {
                    Object.keys(country.currencies).forEach(code => currencies.add(code));
                }
            });

            this.populateCurrencySelects([...currencies].sort());
            console.log('Currencies loaded successfully');
        } catch (error) {
            console.error('Error loading currencies:', error);
            this.populateCurrencySelects(['USD', 'EUR', 'GBP', 'JPY', 'CAD', 'AUD', 'CNY']);
        }
    }

    populateCurrencySelects(currencies) {
        const currencySelect = $('#currency');
        
        currencies.forEach(code => {
            currencySelect.append(new Option(code, code, false, false));
        });

        if (!currencySelect.val()) {
            currencySelect.val('USD').trigger('change');
        }

        if ($.fn.select2) {
            currencySelect.select2({
                width: '100%',
                dropdownParent: $('#createReceiptModal')
            });
        }
    }

    handleCurrencyChange(e) {
        const selectedCurrency = $(e.target).val();
        console.log('Main currency changed to:', selectedCurrency);

        $('.item-currency').each((index, element) => {
            this.syncItemCurrency($(element), selectedCurrency);
        });

        $('#total_currency').text(selectedCurrency || 'USD');
        $('#subtotal_currency').text(selectedCurrency || 'USD');
        $('#vat_currency').text(selectedCurrency || 'USD');
    }

    syncItemCurrency(element, selectedValue) {
        const currencyOptions = $('#currency option').clone();
        element.empty().append(currencyOptions);
        
        if (selectedValue) {
            element.val(selectedValue).trigger('change');
        }
    }

    initializeRowCurrency(rowCount, currency) {
        const element = $(`#item_currency_${rowCount}`);
        this.syncItemCurrency(element, currency);
        
        if ($.fn.select2) {
            element.select2({
                width: '100%',
                dropdownParent: $('#createReceiptModal')
            });
        }
    }

    // ===== SELECT2 INITIALIZATION =====
    initializeSelect2() {
        if (!$.fn.select2) return;

        $('#client_id').select2({
            width: '100%',
            dropdownParent: $('#createReceiptModal')
        });

        $('.item-currency').each((index, element) => {
            $(element).select2({
                width: '100%',
                dropdownParent: $('#createReceiptModal')
            });
        });
    }

    setupInvoiceItems() {
        setTimeout(() => {
            this.cleanupProblematicRows();
            
            if (this.receiptData?.receiptItems?.length > 0) {
                this.loadExistingReceiptItems(this.receiptData.receiptItems);
            } else {
                const existingRows = $('#invoice_items tr.line-item-row').length;
                if (existingRows === 0) {
                    this.addNewRow();
                }
            }
            
            this.calculateTotalsWithVAT(); // Use new VAT calculation method
        }, 200);
    }

    cleanupProblematicRows() {
        // Remove incomplete or problematic first rows
        $('#invoice_items tr.line-item-row').each((index, row) => {
            const $row = $(row);
            const currencySelect = $row.find('select.item-currency');
            
            if (currencySelect.length === 0 || currencySelect.find('option').length <= 1) {
                console.log('Removing incomplete row:', index);
                $row.remove();
            }
        });
    }

    loadExistingReceiptItems(items) {
        $('#invoice_items').empty();
        
        items.forEach((item, index) => {
            const rowData = {
                description: item.description || '',
                currency: item.currency || $('#currency').val(),
                unitPrice: item.unit_price || '0.00'
            };
            
            const rowNum = index + 1;
            const newRow = this.createRowHTML(rowNum, rowData);
            $('#invoice_items').append(newRow);
            
            // Set specific values after row is created
            const $row = $(`#row_${rowNum}`);
            $row.find('.unit-qty').val(item.quantity || '1');
            $row.find('.rate').val(item.amount || '0.00');
            
            this.initializeRowCurrency(rowNum, rowData.currency);
            this.calculateRowTotal($row);
        });

        if (items.length === 0) {
            this.addNewRow();
        }
    }

    populateExistingData() {
        if (!this.receiptData) return;

        // Set form fields
        const fieldsToPopulate = [
            'client_id', 'currency', 'trip_reference', 'operator',
            'aircraft_type', 'aircraft_registry', 'remarks', 'payment_terms'
        ];

        fieldsToPopulate.forEach(field => {
            if (this.receiptData[field]) {
                $(`#${field}`).val(this.receiptData[field]).trigger('change');
            }
        });

        if (this.receiptData.amount) {
            $('#grand_total').val(this.receiptData.amount);
            $('#amount').val(this.receiptData.amount);
        }
    }

    // ===== EVENT HANDLERS =====
    handleClientChange(e) {
        const clientId = $(e.target).val();
        if (!clientId) {
            $('#client_name').text('');
            $('#client_address').html('');
            return;
        }

        $.ajax({
            url: `/api/clients/${clientId}`,
            type: 'GET',
            success: (response) => {
                $('#client_name').text(response.client_name || '');
                const address = [response.address, response.country]
                    .filter(Boolean).join('<br>');
                $('#client_address').html(address);
            },
            error: (xhr) => {
                console.error('Error fetching client details', xhr);
            }
        });
    }

    updateCompanyHeader(e) {
        const option = e.target.options[e.target.selectedIndex];
        const addressName = option.getAttribute('data-address-name');
        const fullAddress = option.getAttribute('data-full-address');

        $('#company_name').text(addressName || 'FLIGHT AXIS');

        const addressParts = fullAddress?.split(',') || [];
        const description = addressParts.slice(0, 4).join(', ') || 
                          'Document Processing and Air Transport Services';
        $('#company_description').text(description);

        const fullAddressText = fullAddress || 
                               '3F RM 310-A Pair PKGSS Center Ninoy Aquino Ave. NAIA Compound Brg 198, Pasay City 1300 Philippines';
        $('#company_address').text(fullAddressText);
    }

    onModalShow() {
        console.log('Modal shown');
        
        // Backup check for rows
        if ($('#invoice_items tr.line-item-row').length === 0) {
            this.addNewRow();
        }

        // Fix incomplete currency setups
        $('.line-item-row').each((index, row) => {
            const currencySelect = $(row).find('.item-currency');
            if (currencySelect.find('option').length <= 1) {
                const selectedCurrency = $('#currency').val();
                this.syncItemCurrency(currencySelect, selectedCurrency);
            }
        });

        const selectedCurrency = $('#currency').val();
        if (selectedCurrency) {
            $('#total_currency').text(selectedCurrency);
            $('#subtotal_currency').text(selectedCurrency);
            $('#vat_currency').text(selectedCurrency);
        }

        // Recalculate all totals
        $('.line-item-row').each((index, row) => {
            this.calculateRowTotal($(row));
        });
        this.calculateTotalsWithVAT();
    }

    // ===== FORM SUBMISSION =====
    handleFormSubmit(e) {
        e.preventDefault();
        console.log('SaveReceiptBtn clicked!');

        if (!this.validateForm()) return;

        this.disableSubmitButton();
        
        const formData = this.buildFormData();
        this.submitForm(formData);
    }

    validateForm() {
        let isValid = true;
        
        // Reset validation errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').hide();

        // Check required fields
        $('#createReceiptForm [required], #invoice-form [required]').each(function() {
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

        // Check invoice items
        if ($('.line-item-row').length === 0) {
            isValid = false;
            this.showAlert('You must add at least one invoice item.');
        } else {
            let hasEmptyDescription = false;
            $('input[name="descriptions[]"]').each(function() {
                if (!$(this).val().trim()) {
                    hasEmptyDescription = true;
                    $(this).addClass('is-invalid');
                }
            });

            if (hasEmptyDescription) {
                isValid = false;
                this.showAlert('All invoice items must have a description.');
            }
        }

        return isValid;
    }

    buildFormData() {
    const form = document.getElementById('createReceiptForm') || document.getElementById('invoice-form');
    const formData = new FormData(form);
    
    // Add basic fields
    const basicFields = [
        'client_id', 'invoice_id', 'date_issued', 'currency', 'grand_total',
        'subtotal', 'vat_amount', 'include_vat'
    ];
    
    basicFields.forEach(field => {
        const element = $(`#${field}`);
        if (element.length) {
            if (field === 'include_vat') {
                formData.append(field, element.is(':checked') ? '1' : '0');
            } else {
                formData.append(field, element.val() || '');
            }
        }
    });

    // Validate VAT calculation
    const includeVat = $('#include_vat').is(':checked');
    const subtotal = parseFloat($('#subtotal').val()) || 0;
    const vatAmount = parseFloat($('#vat_amount').val()) || 0;
    const grandTotal = parseFloat($('#grand_total').val()) || 0;
    
    if (includeVat) {
        const expectedTotal = subtotal + vatAmount;
        if (Math.abs(expectedTotal - grandTotal) > 0.01) {
            throw new Error(`VAT calculation error: Expected ${expectedTotal.toFixed(2)}, got ${grandTotal.toFixed(2)}`);
        }
    }

    // Add receipt-specific fields
    const receiptFields = [
        'trip_reference', 'operator', 'aircraft_type', 'aircraft_registry',
        'remarks', 'payment_terms', 'special_mention'
    ];
    
    receiptFields.forEach(field => {
        const element = $(`#${field}`);
        if (element.length) {
            formData.append(field, element.val() || '');
        }
    });

    // Add line items with validation
    let itemCount = 0;
    $('.line-item-row').each((index, row) => {
        const $row = $(row);
        const description = $row.find('input[name="descriptions[]"]').val();
        
        // Only add non-empty line items
        if (description && description.trim() !== '') {
            formData.append(`descriptions[${itemCount}]`, description);
            formData.append(`item_currencies[${itemCount}]`, $row.find('.item-currency').val() || '');
            formData.append(`unit_prices[${itemCount}]`, $row.find('.unit-price').val() || '0');
            formData.append(`units[${itemCount}]`, $row.find('.unit-qty').val() || '1');
            formData.append(`rates[${itemCount}]`, $row.find('.rate').val() || '1');
            itemCount++;
        }
    });

    // Validate that we have at least one line item
    if (itemCount === 0) {
        throw new Error('At least one line item is required');
    }

    // Add existing media data
    this.addExistingMediaToFormData(formData);
    
    // Add new media descriptions
    $('input[name="new_media_desc[]"]').each((index, input) => {
        const value = $(input).val();
        if (value && value.trim() !== '') {
            formData.append(`new_media_desc[${index}]`, value);
        }
    });

    return formData;
}

// Additional helper method for VAT calculations
calculateVAT(subtotal, vatRate) {
    return (subtotal * vatRate) / 100;
}

// Method to update totals when VAT settings change
updateTotalsWithVAT() {
    const includeVat = $('#include_vat').is(':checked');
    const subtotal = parseFloat($('#subtotal').val()) || 0;
    const vatRate = parseFloat($('#vat_rate').val()) || 0; // Assuming you have a VAT rate field
    
    let vatAmount = 0;
    let grandTotal = subtotal;
    
    if (includeVat) {
        vatAmount = this.calculateVAT(subtotal, vatRate);
        grandTotal = subtotal + vatAmount;
    }
    
    $('#vat_amount').val(vatAmount.toFixed(2));
    $('#grand_total').val(grandTotal.toFixed(2));
}

    // ===== DRAFT FORM DATA HANDLING =====
    getFormData() {
        const form = document.getElementById('invoice-form') || document.getElementById('createReceiptForm');
        if (!form) return {};
        
        const formData = new FormData(form);
        const data = {};
        
        for (let [key, value] of formData.entries()) {
            data[key] = value;
        }
        
        // Add VAT data
        const includeVatCheckbox = document.getElementById('include_vat');
        if (includeVatCheckbox) {
            data.include_vat = includeVatCheckbox.checked;
            data.subtotal = document.getElementById('subtotal')?.value || '0.00';
            data.vat_amount = document.getElementById('vat_amount')?.value || '0.00';
        }
        
        // Add line items data
        const lineItems = [];
        $('.line-item-row').each((index, row) => {
            const $row = $(row);
            lineItems.push({
                description: $row.find('input[name="descriptions[]"]').val(),
                currency: $row.find('.item-currency').val(),
                unit_price: $row.find('.unit-price').val(),
                quantity: $row.find('.unit-qty').val(),
                amount: $row.find('.rate').val()
            });
        });
        data.line_items = lineItems;
        
        return data;
    }

    addExistingMediaToFormData(formData) {
        const existingMedia = [];
        $('input[name^="existing_media"]').each(function() {
            const mediaId = parseInt($(this).val(), 10);
            if (!isNaN(mediaId)) {
                existingMedia.push(mediaId);
            }
        });

        existingMedia.forEach((mediaId, index) => {
            formData.append(`existing_media[${index}]`, mediaId);
            
            const descInput = $(`input[name="existing_media_desc[${mediaId}]"]`);
            if (descInput.length) {
                formData.append(`existing_media_desc[${mediaId}]`, descInput.val());
            }
        });
    }

    submitForm(formData) {
        const url = this.isDraft ? `/invoices/save-draft/${this.draftId}` : '/save-receipt';
        
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: (response) => this.handleSubmitSuccess(response),
            error: (xhr) => this.handleSubmitError(xhr)
        });
    }

    handleSubmitSuccess(response) {
        this.enableSubmitButton();
        
        // Clear draft status if applicable
        if (this.isDraft) {
            this.hasUnsavedChanges = false;
            this.isDraft = false;
            
            if (this.autoSaveInterval) {
                clearInterval(this.autoSaveInterval);
            }
        }
        
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: response.message || 'Invoice saved successfully',
            confirmButtonText: 'OK'
        }).then(() => {
            if (response.receipt_id) {
                window.open(`/generate-pdf/${response.receipt_id}`, '_blank');
                const invoiceId = $('#invoice_id').val();
                window.location.href = `/invoices/pdf/${invoiceId}`;
            } else if (response.redirect) {
                window.location.href = response.redirect;
            } else {
                window.location.reload();
            }
        });
    }

    handleSubmitError(xhr) {
        this.enableSubmitButton();
        
        if (xhr.responseJSON?.errors) {
            const errors = xhr.responseJSON.errors;
            const errorMessages = Object.values(errors)
                .map(errorArray => errorArray[0])
                .join('\n');
            
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred while saving. Please try again.',
                confirmButtonText: 'OK'
            });
        }
    }

    // ===== FILE HANDLING =====
    initializeFileHandling() {
        document.addEventListener('DOMContentLoaded', () => {
            const fileInput = document.getElementById('receipt_media');
            const descriptionContainer = document.getElementById('new-files-description');
            
            if (!fileInput || !descriptionContainer) return;
            
            fileInput.addEventListener('change', () => {
                this.handleFileSelection(fileInput, descriptionContainer);
            });
        });
    }

    handleFileSelection(fileInput, descriptionContainer) {
        descriptionContainer.innerHTML = '';
        
        if (fileInput.files.length === 0) return;
        
        const heading = document.createElement('h6');
        heading.className = 'mb-3';
        heading.textContent = 'Add descriptions for new files:';
        descriptionContainer.appendChild(heading);
        
        Array.from(fileInput.files).forEach((file, index) => {
            const fileGroup = this.createFileDescriptionGroup(file);
            descriptionContainer.appendChild(fileGroup);
        });
    }

    createFileDescriptionGroup(file) {
        const fileGroup = document.createElement('div');
        fileGroup.className = 'mb-2 p-2 border rounded';
        
        const nameLabel = document.createElement('p');
        nameLabel.className = 'mb-1 fw-semibold';
        nameLabel.textContent = file.name;
        
        const descInput = document.createElement('input');
        descInput.type = 'text';
        descInput.name = 'media_descriptions[]';
        descInput.className = 'form-control form-control-sm';
        descInput.placeholder = 'Add description for this file';
        
        fileGroup.appendChild(nameLabel);
        fileGroup.appendChild(descInput);
        
        return fileGroup;
    }

    handleDeleteMedia(e) {
        const button = $(e.target);
        const mediaPreview = button.closest('.media-preview');
        const mediaId = button.data('id');
        
        if (mediaId) {
            const deleteInput = `<input type="hidden" name="deleted_media[]" value="${mediaId}">`;
            $('#file-preview').append(deleteInput);
        }
        
        mediaPreview.remove();
        
        // Mark as changed for draft functionality
        if (this.isDraft) {
            this.hasUnsavedChanges = true;
            this.updateSaveButton();
        }
    }

    // ===== OTHER HANDLERS =====
    handleEdit(e) {
        const invoiceId = $(e.target).data('id');
        const csrfToken = $('meta[name="csrf-token"]').attr('content');

        $.ajax({
            url: '/load-invoice-modal',
            method: 'GET',
            data: { id: invoiceId },
            success: (response) => {
                $('#pageContainer').html(response);
                
                $.ajaxSetup({
                    headers: { 'X-CSRF-TOKEN': csrfToken }
                });
                
                // Re-initialize for the new content
                new InvoiceManager();
            },
            error: () => {
                this.showAlert('Failed to load invoice page.');
            }
        });
    }

    handleView(e) {
        const invoiceId = $(e.target).data('id');
        window.location.href = `/invoices/pdf/${invoiceId}`;
    }

    handleClientFilter(e) {
        const clientId = $(e.target).val();
        const searchTerm = $('#search').val();
        
        $.ajax({
            url: window.location.pathname,
            type: 'GET',
            data: {
                client_id: clientId,
                search: searchTerm
            },
            success: (response) => {
                $('#invoicesTable').html(response);
            },
            error: () => {
                console.error('Filter request failed');
            }
        });
    }

    // ===== UTILITY METHODS =====
    setupValidation() {
        // Allow manual editing of grand total
        $('#grand_total').on('input', function() {
            $('#amount').val($(this).val());
        });
    }

    updateSaveButton() {
        const saveDraftBtn = document.getElementById('save-draft-btn');
        if (saveDraftBtn && this.hasUnsavedChanges) {
            saveDraftBtn.classList.add('btn-warning');
            saveDraftBtn.textContent = 'Save Draft *';
        }
    }
    
    setButtonLoading(buttonId, isLoading) {
        const button = document.getElementById(buttonId);
        if (button) {
            if (isLoading) {
                button.disabled = true;
                button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Saving...';
            } else {
                button.disabled = false;
                button.textContent = 'Save Draft';
            }
        }
    }
    
    showAutoSaveIndicator() {
        // Show a brief "Auto-saved" indicator
        const indicator = document.getElementById('auto-save-indicator');
        if (indicator) {
            indicator.style.display = 'block';
            setTimeout(() => {
                indicator.style.display = 'none';
            }, 2000);
        }
    }

    disableSubmitButton() {
        $('#saveReceiptBtn')
            .prop('disabled', true)
            .html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');
    }

    enableSubmitButton() {
        $('#saveReceiptBtn').prop('disabled', false).html('Save');
    }

    showAlert(message) {
        alert(message);
    }

    showSuccessMessage(message) {
        // Implement your success message display logic
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: message,
                confirmButtonText: 'OK'
            });
        } else {
            alert(message);
        }
    }
    
    showErrorMessage(message) {
        // Implement your error message display logic
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: message,
                confirmButtonText: 'OK'
            });
        } else {
            alert(message);
        }
    }

    fetchInvoiceDetails(id) {
        $.ajax({
            url: `/api/invoices/${id}`,
            method: 'GET',
            success: (data) => {
                $('#client_id').val(data.client_id).trigger('change');
                $('#currency').val(data.currency).trigger('change');
                $('#grand_total').val(data.total);
                $('#amount').val(data.total);
                
                // Mark as changed for draft functionality
                if (this.isDraft) {
                    this.hasUnsavedChanges = true;
                    this.updateSaveButton();
                }
            },
            error: () => {
                console.log('Could not fetch invoice data.');
            }
        });
    }
    
    destroy() {
        // Clean up event listeners
        $(document).off('.invoiceManager');
        $('#currency').off('.invoiceManager');
        $('#client_id').off('.invoiceManager');
        $('#company_address_id').off('.invoiceManager');
        $('#clientFilter').off('.invoiceManager');
        $('#createReceiptModal').off('.invoiceManager');
        
        if (this.autoSaveInterval) {
            clearInterval(this.autoSaveInterval);
        }
    }
}

// Initialize the system when DOM is ready
$(document).ready(() => {
    // Prevent multiple initializations
    if (window.invoiceManager) {
        window.invoiceManager.destroy();
    }
    
    // Get configuration from window variables
    const options = {
        draftId: window.draftId || null,
        isDraft: window.isDraft || false
    };
    
    window.invoiceManager = new InvoiceManager(options);
});

// Initialize when page loads (fallback for non-jQuery environments)
document.addEventListener('DOMContentLoaded', function() {
    if (!window.invoiceManager) {
        const options = {
            draftId: window.draftId || null,
            isDraft: window.isDraft || false
        };
        
        window.invoiceManager = new InvoiceManager(options);
    }
});

// Clean up on page unload
window.addEventListener('beforeunload', function() {
    if (window.invoiceManager) {
        window.invoiceManager.destroy();
    }
});

// Legacy function support for existing code
function initInvoiceModalHandlers() {
    console.warn('initInvoiceModalHandlers is deprecated. Use InvoiceManager class instead.');
    if (!window.invoiceManager) {
        window.invoiceManager = new InvoiceManager();
    }
}

function initInvoiceAndReceiptHandlers() {
    console.warn('initInvoiceAndReceiptHandlers is deprecated. Use InvoiceManager class instead.');
    if (!window.invoiceManager) {
        window.invoiceManager = new InvoiceManager();
    }
}

// Company address handler (standalone)
document.addEventListener("DOMContentLoaded", function() {
    const companyAddressSelect = document.getElementById("company_address_id");
    if (!companyAddressSelect) return;

    // Update company header function
    function updateCompanyHeader(option) {
        const addressName = option.getAttribute("data-address-name");
        const fullAddress = option.getAttribute("data-full-address");

        const companyNameEl = document.getElementById("company_name");
        if (companyNameEl) {
            companyNameEl.innerText = addressName || 'FLIGHT AXIS';
        }

        const addressParts = fullAddress?.split(',') || [];
        const description = addressParts.slice(0, 4).join(', ') || 
                          'Document Processing and Air Transport Services';
        
        const companyDescEl = document.getElementById("company_description");
        if (companyDescEl) {
            companyDescEl.innerText = description;
        }

        const fullAddressText = fullAddress || 
                               '3F RM 310-A Pair PKGSS Center Ninoy Aquino Ave. NAIA Compound Brg 198, Pasay City 1300 Philippines';
        
        const companyAddressEl = document.getElementById("company_address");
        if (companyAddressEl) {
            companyAddressEl.innerText = fullAddressText;
        }
    }

    // Check if invoice already has selected address
    const selectedOption = companyAddressSelect.querySelector('option:checked');
    if (selectedOption) {
        updateCompanyHeader(selectedOption);
    }

    // Add event listener for address changes
    companyAddressSelect.addEventListener("change", function() {
        const selectedOption = companyAddressSelect.options[companyAddressSelect.selectedIndex];
        updateCompanyHeader(selectedOption);
        
        // Mark as changed for draft functionality if available
        if (window.invoiceManager && window.invoiceManager.isDraft) {
            window.invoiceManager.hasUnsavedChanges = true;
            window.invoiceManager.updateSaveButton();
        }
    });
});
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