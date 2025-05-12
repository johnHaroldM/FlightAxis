@extends('layouts.app')

@section('content')
    <h4>Invoices for {{ $month }}</h4>

    <div class="table-responsive mt-4">
        <table class="table table-sm table-bordered text-center">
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
                        <!-- Make the invoice number clickable and redirect to PDF route -->
                        <td><a href="{{ route('invoice.view', ['id' => $invoice->id]) }}" class="text-decoration-none text-primary">{{ $invoice->invoice_no }}</a></td>
                        <td>{{ \Carbon\Carbon::parse($invoice->date_issued)->format('M d, Y') }}</td>
                        <td class="text-primary">₱{{ number_format($invoice->amount, 2) }}</td>
                        <td class="text-danger">₱{{ number_format($invoice->expenses, 2) }}</td>
                        <td class="text-success">₱{{ number_format($invoice->amount - $invoice->expenses, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3 text-end">
        <button class="btn btn-outline-primary btn-sm me-2" onclick="exportTableToCSV()">Export CSV</button>
        <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">Print</button>
    </div>
@endsection

