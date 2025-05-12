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

    <script>
        initInvoiceModalHandlers();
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