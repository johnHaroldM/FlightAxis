{{-- Reusable table header for invoices --}}
@php
    $includeCheckbox = $includeCheckbox ?? true;
    $isDeleted = $isDeleted ?? false;
@endphp

<thead>
    <tr>
        @if($includeCheckbox)
            <th class="checkbox-cell" style="width: 50px;">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="selectAllCheckbox">
                </div>
            </th>
        @endif
        
        @if(!$isDeleted)
            <th>Gross Month</th>
        @endif
        
        <th>Invoice #</th>
        <th>Client</th>
        <th>Date Issued</th>
        <th>Currency</th>
        <th>Amount</th>
        
        @if(!$isDeleted)
            <th>Expenses</th>
            <th>Revenue</th>
        @endif
        
        <th>Status</th>
        <th>Actions</th>
    </tr>
</thead>
