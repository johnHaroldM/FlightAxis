@extends('layouts.app')

@section('content')
    <h4>Invoices for {{ $month }}</h4>

    <div class="table-responsive mt-4">
        <table class="table table-sm table-bordered text-center" id="invoiceTable">
            <thead class="table-light">
                <tr>
                    <th>Invoice No</th>
                    <th>Date Issued</th>
                    <th>Amount (₱)</th>
                    <th>Expenses (₱)</th>
                    <th>Net (₱)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoices as $invoice)
                    <tr>
                        <td>
                            <a href="{{ route('invoice.view', ['id' => $invoice->id]) }}"
                               class="text-decoration-none text-primary">
                                {{ $invoice->invoice_no }}
                            </a>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($invoice->date_issued)->format('M d, Y') }}</td>
                        <td class="amount">₱{{ number_format($invoice->amount, 2) }}</td>
                        <td class="expenses">₱{{ number_format($invoice->expenses, 2) }}</td>
                        <td class="net">₱{{ number_format($invoice->amount - $invoice->expenses, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <th colspan="2">Total</th>
                    <th id="totalAmount" class="text-primary">₱0.00</th>
                    <th id="totalExpenses" class="text-danger">₱0.00</th>
                    <th id="totalNet" class="text-success">₱0.00</th>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="mt-3 text-end">
        <button class="btn btn-outline-primary btn-sm me-2" onclick="exportTableToCSV()">Export CSV</button>
        <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">Print</button>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function parseCurrency(value) {
                return parseFloat(value.replace('₱', '').replace(/,/g, '')) || 0;
            }

            let totalAmount = 0, totalExpenses = 0, totalNet = 0;

            document.querySelectorAll('#invoiceTable tbody tr').forEach(row => {
                totalAmount += parseCurrency(row.querySelector('.amount')?.innerText || '0');
                totalExpenses += parseCurrency(row.querySelector('.expenses')?.innerText || '0');
                totalNet += parseCurrency(row.querySelector('.net')?.innerText || '0');
            });

            document.getElementById('totalAmount').innerText = '₱' + totalAmount.toLocaleString(undefined, { minimumFractionDigits: 2 });
            document.getElementById('totalExpenses').innerText = '₱' + totalExpenses.toLocaleString(undefined, { minimumFractionDigits: 2 });
            document.getElementById('totalNet').innerText = '₱' + totalNet.toLocaleString(undefined, { minimumFractionDigits: 2 });
        });
    </script>
@endsection

