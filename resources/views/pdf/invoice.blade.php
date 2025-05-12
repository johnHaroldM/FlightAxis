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
/* Add this to your CSS */
.row {
  display: flex;
  flex-wrap: wrap;
  margin-right: -10px;
  margin-left: -10px;
  width: 100%;
  clear: both;
}

.col-6 {
  width: 50%;
  float: left;
  padding: 0 10px;
  box-sizing: border-box;
}

/* This ensures the row doesn't collapse */
.row::after {
  content: "";
  display: table;
  clear: both;
}

/* Add some margin between sections */
.row + .row {
  margin-top: 15px;
}
.container {
    width: 100%;
    padding: 10px 15px;
    margin-bottom: 60px; /* Space for the footer */
}

.company-header {
    text-align: center;
    margin-bottom: 15px;
    border-bottom: 1px solid #ddd;
    padding-bottom: 5px;
}

.company-header h3 {
    margin: 0;
    font-size: 16pt;
    color: #2b5797;
}

.company-header h5 {
    margin: 2px 0;
    font-size: 10pt;
    color: #333;
}

.company-header p {
    margin: 2px 0;
    font-size: 8pt;
}

.invoice-title {
    background-color: #2b5797;
    color: white;
    padding: 3px 8px;
    font-size: 12pt;
    font-weight: bold;
    text-align: center;
    margin-bottom: 8px;
}




.bill-to {
    padding: 8px;
    border: 1px solid #ddd;
    background-color: #f9f9f9;
    min-height: 90px;
    font-size: 9pt;
}

.bill-to h6 {
    margin: 0 0 5px 0;
    font-size: 10pt;
    color: #2b5797;
    border-bottom: 1px solid #ddd;
    padding-bottom: 3px;
}

.invoice-details {
    padding: 8px;
    border: 1px solid #ddd;
    min-height: 90px;
    font-size: 9pt;
}

.invoice-details .detail-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 3px;
}

.invoice-details .detail-label {
    font-weight: bold;
    color: #2b5797;
}

.table-section {
    margin-bottom: 10px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background-color: #2b5797;
    color: white;
    text-align: left;
    padding: 4px;
    font-size: 9pt;
}

td {
    border: 1px solid #ddd;
    padding: 4px;
    font-size: 8pt;
}

tr:nth-child(even) {
    background-color: #f2f2f2;
}

.total-section {
    margin-top: 10px;
    margin-left: auto;
    text-align: right;
    width: 40%;
}

.total-row {
    display: flex;
    justify-content: space-between;
    padding: 5px 0;
    font-weight: bold;
}

.grand-total {
    background-color: #f9f9f9;
    font-size: 11pt;
    padding: 5px;
    border-top: 2px solid #2b5797;
    border-bottom: 2px solid #2b5797;
}

.bank-details {
    margin-top: 10px;
    border: 1px solid #ddd;
    padding: 8px;
    background-color: #f9f9f9;
    font-size: 8pt;
}

.bank-details h5 {
    margin: 0 0 5px 0;
    color: #2b5797;
    border-bottom: 1px solid #ddd;
    padding-bottom: 3px;
    font-size: 10pt;
}

.bank-info p {
    margin: 2px 0;
}

.footer {
    position: fixed; /* Changed from absolute to fixed */
    bottom: 15px;
    left: 15px;
    right: 15px;
    text-align: center;
    font-size: 8pt;
    color: #777;
    border-top: 1px solid #ddd;
    padding-top: 5px;
    height: 50px; /* Define a fixed height for the footer */
}



.payment-terms {
    margin-bottom: 8px;
    padding: 6px;
    border: 1px solid #ddd;
    background-color: #f9f9f9;
    font-size: 8pt;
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
    line-height: 1.2;
}

.subtle-heading {
    font-weight: bold;
    color: #2b5797;
    font-size: 9pt;
    margin: 0 0 2px 0;
}

/* Page break styling */
.page-break {
    page-break-after: always;
}

/* Attachment page styling */
.attachment-page {
    height: 100%;
    width: 100%;
    position: relative;
    padding: 10px;
    padding-bottom: 60px; /* Same value as container padding-bottom */
}

/* Attachment number styling */
.attachment-number {
    position: absolute;
    top: 15px;
    left: 15px;
    font-size: 10pt;
    font-weight: bold;
    color: #2b5797;
}

/* Page number styling */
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
    width: 480px;  /* Fixed width for consistent size */
    height: 640px; /* Fixed height for consistent size */
    object-fit: contain; /* Maintain aspect ratio */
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

/* Media query for print to ensure consistency */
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
    <div class="company-header">
        <h3>FLIGHT AXIS</h3>
        <h5>Document Processing and Air Transport Services</h5>
        <p>3F RM 310-A Pair PKGSS Center Ninoy Aquino Ave. NAIA Compound Brg 198, Pasay City 1300 Philippines</p>
    </div>
    
    <div class="invoice-title">INVOICE</div>
    
    <div class="row">
        <!-- Client Information - Left Side -->
        <div class="col-6">
            <div class="bill-to">
                <h6>BILL TO:</h6>
                <div class="info-content">
                    <strong>{{ $receipt->invoice->client->client_name }}</strong><br>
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
                    Contact: {{ $receipt->invoice->client->contact_person }}<br>
                    @endif
                    @if($receipt->invoice->client->email)
                    Email: {{ $receipt->invoice->client->email }}<br>
                    @endif
                    @if($receipt->invoice->client->phone)
                    Phone: {{ $receipt->invoice->client->phone }}
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Invoice Details - Right Side -->
        <div class="col-6">
            <div class="invoice-details">
                <div class="detail-row">
                    <span class="detail-label">INVOICE NO.:</span>
                    <span>{{ $receipt->invoice->invoice_no }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">DATE:</span>
                    <span>{{ \Carbon\Carbon::parse($receipt->invoice->date_issued)->format('M d, Y') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">TRIP REF:</span>
                    <span>{{ $receipt->trip_reference ?? 'N/A' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">OPERATOR:</span>
                    <span>{{ $receipt->operator ?? 'N/A' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">AIRCRAFT:</span>
                    <span>{{ $receipt->aircraft_type ?? 'N/A' }} / {{ $receipt->aircraft_registry ?? 'N/A' }}</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Remarks & Payment Terms Section -->
    <div class="row">
        <div class="col-6">
            <div class="payment-terms">
                <div class="subtle-heading">PAYMENT TERMS:</div>
                {{ $receipt->payment_terms ?? 'Due upon receipt' }}
            </div>
        </div>
        <div class="col-6">
            @if($receipt->remarks)
            <div class="payment-terms">
                <div class="subtle-heading">REMARKS:</div>
                {{ $receipt->remarks }}
            </div>
            @endif
        </div>
    </div>
    
    <!-- Line Items Table -->
    <div class="table-section">
        <table>
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="35%">Description</th>
                    <th width="15%">Currency</th>
                    <th width="15%">Unit Price</th>
                    <th width="10%">Unit</th>
                    <th width="15%">Rate</th>
                </tr>
            </thead>
            <tbody>
            @foreach($receipt->receiptItems as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->description }}</td>
                    <td>{{ $item->currency }}</td>
                    <td>{{ number_format($item->unit_price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->rate, 2) }}</td>
                </tr>
            @endforeach
            
            @if(count($receipt->receiptItems) < 1)
                <tr>
                    <td colspan="6" style="text-align: center;">No items found for this invoice</td>
                </tr>
            @endif
            
            <!-- Add empty rows if needed to maintain consistent height -->
            @if(count($receipt->receiptItems) < 5)
                @for($i = 0; $i < (5 - count($receipt->receiptItems)); $i++)
                <tr>
                    <td>&nbsp;</td>
                    <td></td>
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
        <div class="total-row grand-total">
            <span>GRAND TOTAL:</span>
            <span>{{ $receipt->invoice->currency }} {{ number_format($receipt->grand_total ?? $receipt->invoice->amount, 2) }}</span>
        </div>
    </div>
    
    <!-- Bank Details Section -->
    @if($receipt->bankAccount)
    <div class="bank-details">
        <h5>BANK DETAILS</h5>
        <p><strong>Bank Name:</strong> {{ $receipt->bankAccount->bank_name }}</p>
        <p><strong>Account Name:</strong> {{ $receipt->bankAccount->account_name }}</p>
        <p><strong>Dollar Account No.:</strong> {{ $receipt->bankAccount->account_number }}</p>
        <p><strong>Swift Code:</strong> {{ $receipt->bankAccount->swift_code }}</p>
    </div>
@endif



    
    <!-- Footer Section -->
   <!-- Change your footer section to this -->
<div class="footer">
    <p>Thank you for your business! This is a computer-generated document and does not require a signature.</p>
    <p>For any inquiries regarding this invoice, please contact us at support@flightaxis.com</p>
    
    @if($receipt->receiptMedia->count() > 0)
    <p>Attachments: {{ $receipt->receiptMedia->count() }} (see following pages)</p>
    @endif
</div>
</div>

<!-- Numbered attachments with consistent image size -->
@if($receipt->receiptMedia->count() > 0)
    @foreach($receipt->receiptMedia as $index => $media)
        <div style="page-break-before: always;"></div>
        <div style="width: 100%; height: 100%; position: relative;">
            <!-- Attachment number -->
            <div style="position: absolute; top: 20px; left: 20px; font-size: 16px; font-weight: bold; color: #333;">
                Attachment {{ $index + 1 }} of {{ $receipt->receiptMedia->count() }}
            </div>
            
            <!-- Image or document placeholder -->
            @if(Str::endsWith($media->receipt_media, ['.jpg', '.jpeg', '.png', '.gif']))
                @php
                    // Create base64 encoded image for DomPDF
                    $imagePath = storage_path('app/public/' . $media->receipt_media);
                    $imageData = '';
                    if (file_exists($imagePath)) {
                        $imageData = base64_encode(file_get_contents($imagePath));
                        $extension = pathinfo($imagePath, PATHINFO_EXTENSION);
                        $src = 'data:image/' . $extension . ';base64,' . $imageData;
                    }
                @endphp
                @if(!empty($imageData))
                    <div style="display: flex; justify-content: center; align-items: center; height: 80vh; width: 100%;">
                        <img src="{{ $src }}" style="max-width: 80%; max-height: 600px; width: auto; height: auto; object-fit: contain;" alt="Attachment {{ $index + 1 }}">
                    </div>
                @else
                    <div style="display: flex; justify-content: center; align-items: center; height: 80vh; width: 100%; font-size: 18px; color: #999;">
                        Image not available
                    </div>
                @endif
            @else
                <div style="display: flex; justify-content: center; align-items: center; height: 80vh; width: 100%; font-size: 18px; color: #999;">
                    {{ basename($media->receipt_media) }}
                </div>
            @endif
            
            <!-- Page number -->
            <div style="position: absolute; bottom: 20px; right: 20px; font-size: 12px; color: #666;">
                Page {{ $index + 2 }} <!-- +2 because page 1 is the invoice -->
            </div>
        </div>
    @endforeach
@endif
    </div>
</body>
</html>