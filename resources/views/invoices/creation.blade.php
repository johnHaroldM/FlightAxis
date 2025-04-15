<head>
<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
        body {
            font-family: 'Arial', sans-serif;
            color: #333;
            background-color: #f9f9f9;
        }
        
        .invoice-container {
            background-color: #fff;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            padding: 30px;
            border-radius: 5px;
            margin: 20px 0;
        }
        
        .company-header {
            border-bottom: 2px solid #335d92;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        
        .company-header h3 {
            color: #335d92;
            font-weight: 600;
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
        }
        
        .table-section {
            margin: 30px 0;
        }
        
        table.invoice-items th {
            background-color: #335d92;
            color: white;
            font-weight: 600;
        }
        
        .bank-details {
            background-color: #f7f9fc;
            border: 1px solid #e1e5eb;
            border-radius: 5px;
            padding: 15px;
        }
        
        .bank-details h5 {
            color: #335d92;
            font-weight: 600;
            border-bottom: 1px solid #ddd;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        
        .bank-info p {
            margin-bottom: 5px;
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
        }
        
        .btn-primary:hover {
            background-color: #264673;
            border-color: #264673;
        }
        
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        
        .total-section {
            background-color: #f7f9fc;
            border: 1px solid #e1e5eb;
            border-radius: 5px;
            padding: 15px;
        }
        
        .total-label {
            font-weight: bold;
            color: #335d92;
            font-size: 1.1rem;
        }
        
        /* Preserved original Select2 styles */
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
    </style>
</head>
<body>
<a href="{{ route('invoices.index') }}" class="btn btn-secondary me-2">
                        <i class="bi bi-arrow-left me-1"></i> Back
                    </a>
    <div class="container invoice-container">
        
        <form id="createReceiptForm" method="POST" enctype="multipart/form-data">
            <!-- Company Header -->
            <div class="company-header text-center">
                <h3>FLIGHT AXIS</h3>
                <h5>Document Processing and Air Transport Services</h5>
                <p>3F RM 310-A Pair PKGSS Center Ninoy Aquino Ave. NAIA Compound Brg 198, Pasay City 1300 Philippines</p>
            </div>

            <div class="row mb-4">
                <!-- Client Information - Left Side -->
                <div class="col-md-6 mb-3 mb-md-0">
                    <div class="info-section">
                        <h6 class="mb-3 fw-bold">BILL TO:</h6>
                        <div class="mb-3">
                            <label for="client_id" class="form-label">Select Client</label>
                            <select class="form-select" id="client_id" name="client_id" required>
                                <option value="">Select Client</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" 
                                        {{ (isset($invoice) && $invoice->client_id == $client->id) ? 'selected' : '' }}>
                                        {{ $client->client_name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="client_id-error"></div>
                        </div>
                        <div id="client_info">
                            <div class="mb-2">
                                <strong id="client_name"></strong>
                            </div>
                            <div id="client_address"></div>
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
                                <div class="col-6">
                                    <label for="invoice_no" class="form-label">INVOICE NO.</label>
                                    <input type="text" class="form-control" id="invoice_no" name="invoice_no" required value="{{ $invoice->invoice_no ?? '' }}">
                                    <div class="invalid-feedback" id="invoice_no-error"></div>
                                </div>
                                <div class="col-6">
                                    <label for="date_issued" class="form-label">DATE</label>
                                    <input type="date" class="form-control" id="date_issued" name="date_issued" required 
                                        value="{{ isset($invoice) && $invoice->date_issued ? \Carbon\Carbon::parse($invoice->date_issued)->format('Y-m-d') : '' }}">
                                    <div class="invalid-feedback" id="date_issued-error"></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <label for="trip_reference" class="form-label">TRIP REFERENCE NO.</label>
                                    <input type="text" class="form-control" id="trip_reference" name="trip_reference">
                                </div>
                                <div class="col-6">
                                    <label for="operator" class="form-label">OPERATOR</label>
                                    <input type="text" class="form-control" id="operator" name="operator">
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-6">
                                    <label for="aircraft_type" class="form-label">AIRCRAFT TYPE</label>
                                    <input type="text" class="form-control" id="aircraft_type" name="aircraft_type">
                                </div>
                                <div class="col-6">
                                    <label for="aircraft_registry" class="form-label">AIRCRAFT REGISTRY</label>
                                    <input type="text" class="form-control" id="aircraft_registry" name="aircraft_registry">
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <label for="remarks" class="form-label">REMARKS</label>
                                    <textarea class="form-control" id="remarks" name="remarks" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Terms and Currency Section -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="payment_terms" class="form-label fw-bold">PAYMENT TERMS:</label>
                </div>
                <div class="col-md-6">
                    <label for="currency" class="form-label fw-bold">CURRENCY</label>
                    <select class="form-select" id="currency" name="currency" required>
                        <option value="">Select a currency</option>
                        @if(isset($invoice) && $invoice->currency)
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
                            <tr class="line-item-row" id="row_1">
                                <td>1</td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" name="descriptions[]" placeholder="Enter description">
                                </td>
                                <td>
                                    <select class="form-select item-currency" name="item_currencies[]" required>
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
                                    {{ $invoice->currency ?? 'USD' }}
                                </span>
                                <input type="number" step="0.01" class="form-control" id="grand_total" name="grand_total" 
                                    value="{{ $invoice->amount ?? '0.00' }}" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- File Attachments Section -->
        <!-- File Attachments Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5>ATTACHMENTS</h5>
                    <div class="mb-3">
                        <label for="receipt_media" class="form-label">Upload Images/Documents</label>
                        <input type="file" class="form-control" id="receipt_media" name="receipt_media[]" multiple accept="image/*,.pdf">
                        <div class="form-text">You can upload multiple images or PDF files. Maximum size: 2MB per file.</div>
                    </div>
                    <div id="file-preview" class="d-flex flex-wrap gap-2 mt-2"></div>
                </div>
            </div>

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

            <!-- Keep the original fields for backend compatibility -->
            <input type="hidden" id="amount" name="amount" value="{{ $invoice->amount ?? '' }}">
            <input type="hidden" id="expenses" name="expenses" value="{{ $invoice->expenses ?? 0 }}">
            <input type="hidden" id="revenue" name="revenue" value="{{ $invoice->revenue ?? 0 }}">
            <input type="hidden" id="description" name="description" value="{{ $invoice->description ?? '' }}">
            
            <div class="footer">
                <p class="small">Thank you for your business</p>
            </div>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.2.3/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <script>
        initInvoiceModalHandlers();
    </script>