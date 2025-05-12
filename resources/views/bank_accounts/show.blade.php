@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Bank Account Details</span>
                        <div>
                            <a href="{{ route('bank-accounts.edit', $bankAccount) }}" class="btn btn-primary btn-sm">Edit</a>
                            <a href="{{ route('bank-accounts.index') }}" class="btn btn-secondary btn-sm">Back to List</a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <table class="table">
                        <tbody>
                            <tr>
                                <th style="width: 30%">Bank Name</th>
                                <td>{{ $bankAccount->bank_name }}</td>
                            </tr>
                            <tr>
                                <th>Account Name</th>
                                <td>{{ $bankAccount->account_name }}</td>
                            </tr>
                            <tr>
                                <th>Account Number</th>
                                <td>{{ $bankAccount->account_number }}</td>
                            </tr>
                            <tr>
                                <th>SWIFT Code</th>
                                <td>{{ $bankAccount->swift_code ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Notes</th>
                                <td>{{ $bankAccount->notes ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $bankAccount->created_at->format('F d, Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td>{{ $bankAccount->updated_at->format('F d, Y H:i') }}</td>
                            </tr>
                        </tbody>
                    </table>

                    @if($bankAccount->invoices->count() > 0)
                        <div class="mt-4">
                            <h5>Used in {{ $bankAccount->invoices->count() }} invoice(s)</h5>
                            <ul class="list-group">
                                @foreach($bankAccount->invoices as $invoice)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Invoice #{{ $invoice->invoice_number }}
                                        <span class="badge bg-primary rounded-pill">{{ $invoice->created_at->format('F d, Y') }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mt-4">
                        <form action="{{ route('bank-accounts.destroy', $bankAccount) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this bank account?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete Bank Account</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection