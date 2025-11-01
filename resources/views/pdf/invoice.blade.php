<!-- resources/views/pdf/invoice.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $receipt->invoice->invoice_no }}</title>
    <style>
@page {
    margin: 15px;
    padding: 0;
}

body {
    font-family: Arial, sans-serif;
    font-size: 9pt;
    line-height: 1.3;
    color: #333;
    margin: 0;
    padding: 0;
    position: relative;
    min-height: 100%;
}

.container {
    width: 95%;
    max-width: 95%;
    padding: 10px 20px;
    margin: 0 auto 60px auto;
}

.company-header {
    text-align: center;
    margin-bottom: 20px;
    border-bottom: 2px solid #2b5797;
    padding-bottom: 10px;
}

.company-header h3 {
    margin: 0;
    font-size: 18pt;
    color: #2b5797;
    font-weight: bold;
}

.company-header h5 {
    margin: 5px 0;
    font-size: 11pt;
    color: #333;
}

.company-header p {
    margin: 3px 0;
    font-size: 9pt;
    color: #666;
}

.invoice-title {
    background-color: #2b5797;
    color: white;
    padding: 10px 0;
    font-size: 14pt;
    font-weight: bold;
    text-align: center;
    margin: 0 25px 15px 25px;
    letter-spacing: 2px;
}

/* Company logo styling */
.company-logo {
    max-height: 60px; /* Adjust height as needed */
    max-width: 300px; /* Adjust width as needed */
    height: auto;
    width: auto;
    margin-bottom: 10px;
}

/* Invoice header section for invoice no and date - ALIGNED WITH TABLE */
.invoice-header-section {
    margin: 0 25px 15px 25px; /* Same margins as table-section */
    text-align: left; /* Changed from right to left to align with containers below */
}

.invoice-basic-info {
    display: inline-block;
    border: 2px solid #2b5797;
    padding: 12px 20px;
    background-color: #ffffff;
    min-width: 250px;
}
.invoice-basic-info .detail-row {
    display: table;
    width: 100%;
    margin-bottom: 5px;
}

.invoice-basic-info .detail-label {
    display: table-cell;
    font-weight: bold;
    color: #2b5797;
    width: 50%;
    font-size: 9pt;
}

.invoice-basic-info .detail-value {
    display: table-cell;
    width: 50%;
    font-size: 9pt;
}

/* Header layout - side by side - ALIGNED WITH TABLE */
.header-section {
    display: table;
    width: 100%;
    margin: 0 25px 20px 25px; /* Same margins as table-section */
}

.bill-to-section {
    display: table-cell;
    width: 55%;
    vertical-align: top;
    padding-right: 48px;
}

.invoice-details-section {
    display: table-cell;
    width: 60%;
    vertical-align: top;
    padding-right: 52px;
}

.bill-to {
    border: 2px solid #2b5797;
    padding: 12px;
    background-color: #f8f9fa;
    min-height: 120px;
}

.bill-to h6 {
    margin: 0 0 8px 0;
    font-size: 11pt;
    color: #2b5797;
    font-weight: bold;
    text-transform: uppercase;
}

.invoice-details {
    border: 2px solid #2b5797;
    padding: 12px;
    min-height: 120px;
    background-color: #ffffff;
}

.invoice-details .detail-row {
    display: table;
    width: 100%;
    margin-bottom: 5px;
}

.invoice-details .detail-label {
    display: table-cell;
    font-weight: bold;
    color: #2b5797;
    width: 40%;
    font-size: 9pt;
}

.invoice-details .detail-value {
    display: table-cell;
    width: 60%;
    font-size: 9pt;
}

/* Middle section */
.middle-section {
    display: table;
    width: 100%;
    margin-bottom: 15px;
}

.trip-ref-section {
    display: table-cell;
    width: 25%;
    padding-right: 10px;
}

.operator-section {
    display: table-cell;
    width: 25%;
    padding: 0 5px;
}

.aircraft-section {
    display: table-cell;
    width: 25%;
    padding: 0 5px;
}

.remarks-section {
    display: table-cell;
    width: 25%;
    padding-left: 10px;
}

.info-box {
    border: 1px solid #ddd;
    padding: 8px;
    background-color: #f9f9f9;
    font-size: 8pt;
    min-height: 25px;
}

.info-box .label {
    font-weight: bold;
    color: #2b5797;
    display: block;
    margin-bottom: 3px;
}

/* Payment terms section - ALIGNED WITH TABLE */
.payment-terms-container {
    margin: 0 25px 15px 25px; /* Same margins as table-section */
}

/* Table styling */
.table-section {
    margin: 0 25px 15px 25px;
}

table {
    width: 100%;
    border-collapse: collapse;
    border: 2px solid #2b5797;
}

th {
    background-color: #2b5797;
    color: white;
    text-align: center;
    padding: 8px 4px;
    font-size: 9pt;
    font-weight: bold;
    border: 1px solid #fff;
}

td {
    border: 1px solid #ddd;
    padding: 6px 4px;
    font-size: 9pt;
    text-align: center;
}

td:nth-child(2) {
    text-align: center;
    padding: 6px 4px;
}

tr:nth-child(even) {
    background-color: #f8f9fa;
}

/* Total section - ALIGNED WITH TABLE */
.total-section {
    margin-top: 15px;
    text-align: right;
    margin: 15px 25px 0 25px; /* Same margins as table-section */
}
.grand-total {
    display: inline-block;
    background-color: #2b5797;
    color: white;
    font-size: 12pt;
    font-weight: bold;
    padding: 10px 20px;
    border: 2px solid #2b5797;
    min-width: 200px;
}

.grand-total .label {
    display: inline-block;
    margin-right: 20px;
}

.grand-total .amount {
    display: inline-block;
}
.total-box {
    display: inline-block;
    background-color: #2b5797;
    color: white;
    font-size: 12pt;
    font-weight: bold;
    padding: 10px 20px;
    border: 2px solid #2b5797;
    min-width: 200px;
    margin-bottom: 10px;
}
.total-box .label {
    display: inline-block;
    margin-right: 20px;
}

.total-box .amount {
    display: inline-block;
}


/* Bank details and payment terms */
.bottom-section {
    margin-top: 20px;
    display: table;
    width: 100%;
    padding: 0 20px;
}

.payment-terms-section {
    display: table-cell;
    width: 50%;
    padding-right: 20px;
    vertical-align: top;
}

.bank-details-section {
    display: table-cell;
    width: 50%;
    padding-left: 20px;
    vertical-align: top;
}

.payment-terms, .bank-details {
    border: 1px solid #ddd;
    padding: 10px;
    background-color: #f9f9f9;
    font-size: 8pt;
    margin: 0 10px;
}

.payment-terms h6, .bank-details h6 {
    margin: 0 0 8px 0;
    color: #2b5797;
    font-size: 10pt;
    font-weight: bold;
}

.bank-details p {
    margin: 3px 0;
    line-height: 1.4;
}

.footer {
    position: fixed;
    bottom: 15px;
    left: 15px;
    right: 15px;
    text-align: center;
    font-size: 8pt;
    color: #777;
    border-top: 1px solid #ddd;
    padding-top: 5px;
    height: 50px;
}

.watermark {
    position: fixed;
    top: 45%;
    left: 25%;
    transform: rotate(-45deg);
    transform-origin: 50% 50%;
    opacity: 0.07;
    font-size: 80pt;
    color: #2b5797;
    z-index: -1000;
}

.info-content {
    line-height: 1.3;
    font-size: 9pt;
}

/* Page break styling */
.page-break {
    page-break-after: always;
}

/* Attachment styling remains the same */
.attachment-page {
    height: 100%;
    width: 100%;
    position: relative;
    padding: 10px;
    padding-bottom: 60px;
}

.attachment-number {
    position: absolute;
    top: 15px;
    left: 15px;
    font-size: 10pt;
    font-weight: bold;
    color: #2b5797;
}

.page-number {
    position: absolute;
    bottom: 15px;
    right: 15px;
    font-size: 8pt;
    color: #777;
}

.attachment-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 90%;
    width: 100%;
}

.image-container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100%;
    width: 100%;
}

.attachment-image {
    width: 480px;
    height: 640px;
    object-fit: contain;
    margin: 0 auto;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.missing-image {
    width: 480px;
    height: 640px;
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #f9f9f9;
    border: 1px dashed #ddd;
    font-size: 14pt;
    color: #999;
}

.document-placeholder {
    width: 480px;
    height: 640px;
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #f9f9f9;
    border: 1px dashed #ddd;
    font-size: 11pt;
    color: #777;
    text-align: center;
    padding: 20px;
}

@media print {
    .attachment-image {
        width: 480px !important;
        height: 640px !important;
    }
}
</style>
</head>
<body>
<div class="container">
    <!-- Watermark for paid status -->
    @if($receipt->invoice->status == 'paid')
    <div class="watermark">PAID</div>
    @endif
    
    <!-- Company Header -->
    <!-- Company Header -->
<div class="company-header">
  @php
    $logoPath = public_path('img/FlightAxis11.PNG');
    $logoData = '';
    if (file_exists($logoPath)) {
        $logoData = base64_encode(file_get_contents($logoPath));
        $extension = pathinfo($logoPath, PATHINFO_EXTENSION);
        $logoSrc = 'data:image/' . $extension . ';base64,' . $logoData;
    }
@endphp

@if(!empty($logoData))
    <img src="{{ $logoSrc }}" alt="Company Logo" class="company-logo">
@else
    <h3>FLIGHT AXIS</h3>
@endif

    
    <h5>Document Processing and Air Transport Services</h5>
<!-- Replace the hardcoded address with this dynamic version -->
@if($receipt->invoice && $receipt->invoice->companyAddress)
    <p>{{ $receipt->invoice->companyAddress->full_address }}</p>
@else
    <p>3F RM 310-A Pair PKGSS Center Ninoy Aquino Ave. NAIA Compound Brg 198, Pasay City 1300 Philippines</p>
@endif

</div>
    
    <div class="invoice-title">INVOICE</div>
    
    <!-- Invoice Number and Date Section -->
    <div class="invoice-header-section">
        <div class="invoice-basic-info">
            <div class="detail-row">
                <span class="detail-label">INVOICE NO.:</span>
                <span class="detail-value">{{ $receipt->invoice->invoice_no }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">DATE:</span>
                <span class="detail-value">{{ \Carbon\Carbon::parse($receipt->invoice->date_issued)->format('d-M-y') }}</span>
            </div>
        </div>
    </div>

    <!-- Header Section with Bill To and Other Details -->
    <div class="header-section">
        <!-- Bill To Section -->
        <div class="bill-to-section">
            <div class="bill-to">
                <h6>To</h6>
                <div class="info-content">
                    <strong>"{{ $receipt->invoice->client->client_name }}"</strong><br><br>
                    @php
                        $address = $receipt->invoice->client->address->first();
                    @endphp

                    @if ($address)
                        {{ $address->building_no }} {{ $address->street }}<br>
                        {{ $address->city }}, {{ $address->region }} {{ $address->postal_code }}<br>
                        {{ $address->country }}
                    @else
                        No address provided
                    @endif

                    @if($receipt->invoice->client->contact_person)
                    <br>Contact: {{ $receipt->invoice->client->contact_person }}
                    @endif
                    @if($receipt->invoice->client->email)
                    <br>Email: {{ $receipt->invoice->client->email }}
                    @endif
                    @if($receipt->invoice->client->phone)
                    <br>Phone: {{ $receipt->invoice->client->phone }}
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Invoice Details Section -->
        <div class="invoice-details-section">
            <div class="invoice-details">
                <div class="detail-row">
                    <span class="detail-label">Trip Reference No.:</span>
                    <span class="detail-value">{{ $receipt->trip_reference ?? '' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Operator:</span>
                    <span class="detail-value">{{ $receipt->operator ?? '' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Aircraft Type:</span>
                    <span class="detail-value">{{ $receipt->aircraft_type ?? '' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Aircraft Registry:</span>
                    <span class="detail-value">{{ $receipt->aircraft_registry ?? '' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Remarks:</span>
                    <span class="detail-value">{{ $receipt->remarks ?? '' }}</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Payment Terms - Updated with better spacing -->
    <div class="payment-terms-container">
        <div class="info-box">
            <span class="label">Payment terms:</span>
            {{ $receipt->payment_terms ?? 'Due upon receipt' }}
        </div>
    </div>
    
    <!-- Line Items Table -->
    <div class="table-section">
        <table>
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="40%">DESCRIPTION</th>
                    <th width="12%">UNIT PRICE</th>
                    <th width="8%">UNIT</th>
                    <th width="15%">RATE</th>
                </tr>
            </thead>
            <tbody>
            @foreach($receipt->receiptItems as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->description }}</td>
                    <td>{{ $item->currency }} {{ number_format($item->unit_price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $item->currency }} {{ number_format($item->rate, 2) }}</td>
                </tr>
            @endforeach
            
            @if(count($receipt->receiptItems) < 1)
                <tr>
                    <td colspan="5" style="text-align: center;">No items found for this invoice</td>
                </tr>
            @endif
            
            <!-- Add empty rows if needed to maintain consistent height -->
            @if(count($receipt->receiptItems) < 8)
                @for($i = 0; $i < (8 - count($receipt->receiptItems)); $i++)
                <tr>
                    <td>&nbsp;</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                @endfor
            @endif
            </tbody>
        </table>
    </div>
    
    <!-- Grand Total Section -->

   <div class="total-section">
    <div class="total-box mb-2">
        <span class="label">Subtotal:</span>
        <span class="amount">{{ $receipt->invoice->currency }} {{ number_format($receipt->subtotal ?? 0, 2) }}</span>
    </div>

    <div class="total-box mb-2">
        <span class="label">VAT (12%):</span>
        <span class="amount">{{ $receipt->invoice->currency }} {{ number_format($receipt->vat_amount ?? 0, 2) }}</span>
    </div>

    <div class="grand-total mt-2">
        <span class="label">GRAND TOTAL</span>
        <span class="amount">{{ $receipt->invoice->currency }} {{ number_format($receipt->grand_total ?? $receipt->invoice->amount, 2) }}</span>
    </div>
</div>

    
    <!-- Bank Details Section -->
    @if($receipt->bankAccount)
    <div style="margin-top: 20px;">
        <div class="bank-details">
            <h6>BANK DETAILS</h6>
            <p><strong>Bank Name:</strong> {{ $receipt->bankAccount->bank_name }}</p>
            <p><strong>Account Name:</strong> {{ $receipt->bankAccount->account_name }}</p>
            <p><strong>Dollar Account No.:</strong> {{ $receipt->bankAccount->account_number }}</p>
            <p><strong>Swift Code:</strong> {{ $receipt->bankAccount->swift_code }}</p>
        </div>
    </div>
    @endif
    
    <!-- Footer Section -->
    <div class="footer">
        <p>Thank you for your business! This is a computer-generated document and does not require a signature.</p>
        <p>For any inquiries regarding this invoice, please contact us at support@flightaxis.com</p>
        
        @if($receipt->receiptMedia->count() > 0)
        <p>Attachments: {{ $receipt->receiptMedia->count() }} (see following pages)</p>
        @endif
    </div>
</div>
<!-- Use pre-processed media data -->
@if(isset($processedMedia) && count($processedMedia) > 0)
    @foreach($processedMedia as $media)
        <div style="page-break-before: always;"></div>
        <div style="width: 100%; height: 100%; position: relative;">
            <!-- Attachment number -->
            <div style="position: absolute; top: 20px; left: 20px; font-size: 16px; font-weight: bold; color: #333; z-index: 10;">
                Attachment {{ $media['index'] + 1 }} of {{ count($processedMedia) }}
            </div>
            
            <!-- Content -->
            <div style="display: flex; flex-direction: column; justify-content: center; align-items: center; height: 80vh; width: 100%;">
                @if($media['is_image'] && $media['exists'])
                    @php
                        // Only process valid images
                        try {
                            $imageContent = file_get_contents($media['full_path']);
                            if ($imageContent !== false && strlen($imageContent) > 0) {
                                $base64Data = base64_encode($imageContent);
                                $mimeType = 'image/' . ($media['extension'] === 'jpg' ? 'jpeg' : $media['extension']);
                                $imageSrc = 'data:' . $mimeType . ';base64,' . $base64Data;
                                $imageValid = true;
                            } else {
                                $imageValid = false;
                            }
                        } catch (Exception $e) {
                            $imageValid = false;
                        }
                    @endphp
                    
                    @if($imageValid ?? false)
                        <!-- Image title/description -->
                        @if(!empty($media['description']))
                            <div style="font-size: 18px; font-weight: bold; color: #333; text-align: center; margin-bottom: 15px; padding: 0 20px;">
                                {{ $media['description'] }}
                            </div>
                        @endif
                        
                        <img src="{{ $imageSrc }}" 
                             style="max-width: 80%; max-height: {{ !empty($media['description']) ? '550px' : '600px' }}; width: auto; height: auto; object-fit: contain; border: 1px solid #ddd;" 
                             alt="Attachment {{ $media['index'] + 1 }}{{ !empty($media['description']) ? ': ' . $media['description'] : '' }}">
                    @else
                        <div style="font-size: 18px; color: #dc3545; text-align: center; padding: 20px;">
                            <div>⚠️ Image could not be processed</div>
                            <div style="font-size: 14px; margin-top: 10px; color: #666;">{{ $media['filename'] }}</div>
                            @if(!empty($media['description']))
                                <div style="font-size: 14px; margin-top: 5px; color: #666; font-style: italic;">{{ $media['description'] }}</div>
                            @endif
                        </div>
                    @endif
                @elseif($media['is_image'] && !$media['exists'])
                    <div style="font-size: 18px; color: #dc3545; text-align: center; padding: 20px;">
                        <div>❌ Image file not found</div>
                        <div style="font-size: 14px; margin-top: 10px; color: #666;">{{ $media['filename'] }}</div>
                        <div style="font-size: 12px; margin-top: 5px; color: #999;">{{ $media['path'] }}</div>
                        @if(!empty($media['description']))
                            <div style="font-size: 14px; margin-top: 5px; color: #666; font-style: italic;">{{ $media['description'] }}</div>
                        @endif
                    </div>
                @else
                    <!-- Non-image file -->
                    <div style="font-size: 18px; color: #666; text-align: center; padding: 20px;">
                        <div style="font-size: 48px; margin-bottom: 15px;">📄</div>
                        <div style="font-weight: bold;">{{ $media['filename'] }}</div>
                        <div style="font-size: 14px; color: #999; margin-top: 5px;">
                            {{ strtoupper($media['extension']) }} Document
                        </div>
                        @if(!empty($media['description']))
                            <div style="font-size: 16px; margin-top: 10px; color: #333; font-style: italic;">
                                {{ $media['description'] }}
                            </div>
                        @endif
                    </div>
                @endif
            </div>
            
            <!-- Page number -->
            <div style="position: absolute; bottom: 20px; right: 20px; font-size: 12px; color: #666;">
                Page {{ $media['index'] + 2 }} <!-- +2 because page 1 is the invoice -->
            </div>
        </div>
    @endforeach
@elseif(isset($receipt) && $receipt->receiptMedia && $receipt->receiptMedia->count() > 0)
    <!-- Fallback to original method if processedMedia not available -->
    <div style="page-break-before: always;"></div>
    <div style="padding: 20px; text-align: center; color: #666;">
        <div style="font-size: 18px; margin-bottom: 10px;">⚠️ Media processing issue detected</div>
        <div style="font-size: 14px;">Found {{ $receipt->receiptMedia->count() }} media files but could not process them properly.</div>
        <div style="font-size: 12px; margin-top: 10px;">Please check the logs for detailed error information.</div>
    </div>
@endif
</body>
</html>