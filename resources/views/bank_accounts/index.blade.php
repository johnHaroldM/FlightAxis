@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Bank Accounts</span>
                    <a href="{{ route('bank-accounts.create') }}" class="btn btn-primary btn-sm">Add New Bank Account</a>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if(count($bankAccounts) > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Bank Name</th>
                                        <th>Account Name</th>
                                        <th>Account Number</th>
                                        <th>SWIFT Code</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bankAccounts as $account)
                                        <tr>
                                            <td>{{ $account->bank_name }}</td>
                                            <td>{{ $account->account_name }}</td>
                                            <td>{{ $account->account_number }}</td>
                                            <td>{{ $account->swift_code ?? 'N/A' }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('bank-accounts.show', $account) }}" class="btn btn-info btn-sm">View</a>
                                                    <a href="{{ route('bank-accounts.edit', $account) }}" class="btn btn-primary btn-sm">Edit</a>
                                                    <form action="{{ route('bank-accounts.destroy', $account) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this bank account?');" style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-center mt-4">
                            {{ $bankAccounts->links() }}
                        </div>
                    @else
                        <p class="text-center">No bank accounts found. <a href="{{ route('bank-accounts.create') }}">Create your first bank account</a>.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection