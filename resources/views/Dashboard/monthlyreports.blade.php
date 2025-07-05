
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 text-primary fw-bold">
                <i class="fas fa-file-invoice me-2"></i>Invoices for {{ $month }}
            </h5>
            <div>
                <button class="btn btn-outline-primary btn-sm me-2" onclick="exportTableToCSV()">
                    <i class="fas fa-download me-1"></i>Export CSV
                </button>
                <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">
                    <i class="fas fa-print me-1"></i>Print
                </button>
            </div>
        </div>
        
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card border-primary h-100">
                        <div class="card-body text-center">
                            <h6 class="text-primary mb-2">Total Amount</h6>
                            <h4 class="fw-bold" id="cardTotalAmount">$0.00</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-danger h-100">
                        <div class="card-body text-center">
                            <h6 class="text-danger mb-2">Total Expenses</h6>
                            <h4 class="fw-bold" id="cardTotalExpenses">$0.00</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-success h-100">
                        <div class="card-body text-center">
                            <h6 class="text-success mb-2">Net Income</h6>
                            <h4 class="fw-bold" id="cardTotalNet">$0.00</h4>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="invoiceTable">
                    <thead>
                        <tr class="table-light">
                            <th class="ps-3">Invoice No</th>
                            <th>Date Issued</th>
                            <th class="text-end">Amount ($)</th>
                            <th class="text-end">Expenses ($)</th>
                            <th class="text-end pe-3">Net ($)</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoices as $invoice)
                            <tr>
                                <td class="ps-3 fw-medium">
                                    {{ $invoice->invoice_no }}
                                </td>
                                <td>{{ \Carbon\Carbon::parse($invoice->date_issued)->format('M d, Y') }}</td>
                                <td class="text-end amount">${{ number_format($invoice->amount, 2) }}</td>
                                <td class="text-end expenses">${{ number_format($invoice->expenses, 2) }}</td>
                                <td class="text-end pe-3 net">${{ number_format($invoice->amount - $invoice->expenses, 2) }}</td>
                                <td class="text-center">
                                    <a href="{{ route('invoice.view', ['id' => $invoice->id]) }}" 
                                       class="btn btn-sm btn-outline-primary" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-light fw-bold">
                            <td colspan="2" class="ps-3">Total</td>
                            <td class="text-end text-primary" id="totalAmount">$0.00</td>
                            <td class="text-end text-danger" id="totalExpenses">$0.00</td>
                            <td class="text-end pe-3 text-success" id="totalNet">$0.00</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    @media print {
        .btn, .card-header button {
            display: none !important;
        }
        .table {
            border-collapse: collapse !important;
        }
        .table td, .table th {
            background-color: #fff !important;
        }
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.03);
    }
    
    #invoiceTable th, #invoiceTable td {
        vertical-align: middle;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        function parseCurrency(value) {
            return parseFloat(value.replace('$', '').replace(/,/g, '')) || 0;
        }

        let totalAmount = 0, totalExpenses = 0, totalNet = 0;

        document.querySelectorAll('#invoiceTable tbody tr').forEach(row => {
            totalAmount += parseCurrency(row.querySelector('.amount')?.innerText || '0');
            totalExpenses += parseCurrency(row.querySelector('.expenses')?.innerText || '0');
            totalNet += parseCurrency(row.querySelector('.net')?.innerText || '0');
        });

        // Format currency values
        const formatCurrency = (value) => {
            return '$' + value.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        };

        // Update table footer totals
        document.getElementById('totalAmount').innerText = formatCurrency(totalAmount);
        document.getElementById('totalExpenses').innerText = formatCurrency(totalExpenses);
        document.getElementById('totalNet').innerText = formatCurrency(totalNet);
        
        // Update summary cards
        document.getElementById('cardTotalAmount').innerText = formatCurrency(totalAmount);
        document.getElementById('cardTotalExpenses').innerText = formatCurrency(totalExpenses);
        document.getElementById('cardTotalNet').innerText = formatCurrency(totalNet);
    });
    
    function exportTableToCSV() {
        const table = document.getElementById('invoiceTable');
        const rows = table.querySelectorAll('tbody tr, tfoot tr');
        
        let csvContent = 'Invoice No,Date Issued,Amount,Expenses,Net\n';
        
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length > 0) {
                const invoiceNo = cells[0].textContent.trim();
                const dateIssued = cells[1] ? cells[1].textContent.trim() : '';
                const amount = cells[2] ? cells[2].textContent.trim() : '';
                const expenses = cells[3] ? cells[3].textContent.trim() : '';
                const net = cells[4] ? cells[4].textContent.trim() : '';
                
                csvContent += `${invoiceNo},${dateIssued},${amount},${expenses},${net}\n`;
            }
        });
        
        const blob = new Blob([csvContent], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.setAttribute('hidden', '');
        a.setAttribute('href', url);
        a.setAttribute('download', 'invoices-${month}.csv');
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    }
</script>
@endpush
@endsection
