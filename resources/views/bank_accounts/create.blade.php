@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0 text-primary fw-bold">Add New Bank Account</h2>
                <a href="{{ route('bank-accounts.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Accounts
                </a>
            </div>
            
            <!-- Main Card -->
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-4">
                    <div class="mb-4 text-center">
                        <div class="bg-light d-inline-flex align-items-center justify-content-center rounded-circle p-3 mb-3">
                            <i class="fas fa-university fa-2x text-primary"></i>
                        </div>
                        <p class="text-muted">Enter your bank account details below</p>
                    </div>
                
                    <form method="POST" action="{{ route('bank-accounts.store') }}">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input id="bank_name" type="text" 
                                        class="form-control @error('bank_name') is-invalid @enderror" 
                                        name="bank_name" value="{{ old('bank_name') }}" 
                                        placeholder="Bank Name" required autofocus>
                                    <label for="bank_name">Bank Name</label>
                                    @error('bank_name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input id="account_name" type="text" 
                                        class="form-control @error('account_name') is-invalid @enderror" 
                                        name="account_name" value="{{ old('account_name') }}" 
                                        placeholder="Account Name" required>
                                    <label for="account_name">Account Name</label>
                                    @error('account_name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input id="account_number" type="text" 
                                        class="form-control @error('account_number') is-invalid @enderror" 
                                        name="account_number" value="{{ old('account_number') }}" 
                                        placeholder="Account Number" required>
                                    <label for="account_number">Account Number</label>
                                    @error('account_number')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input id="swift_code" type="text" 
                                        class="form-control @error('swift_code') is-invalid @enderror" 
                                        name="swift_code" value="{{ old('swift_code') }}" 
                                        placeholder="SWIFT Code">
                                    <label for="swift_code">SWIFT Code</label>
                                    <div class="form-text small text-muted">Optional for domestic accounts</div>
                                    @error('swift_code')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="form-floating">
                                <textarea id="notes" class="form-control @error('notes') is-invalid @enderror" 
                                    name="notes" rows="3" style="height: 100px;" 
                                    placeholder="Notes">{{ old('notes') }}</textarea>
                                <label for="notes">Notes</label>
                                <div class="form-text small text-muted">Add any relevant details about this account</div>
                                @error('notes')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="reset" class="btn btn-light me-md-2">
                                <i class="fas fa-redo me-1"></i>Reset
                            </button>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i>Save Bank Account
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Helpful Tips Card -->
            <div class="card border-0 shadow-sm rounded-3 bg-light mt-4">
                <div class="card-body p-3">
                    <h6 class="card-title mb-3">
                        <i class="fas fa-lightbulb text-warning me-2"></i>Helpful Tips
                    </h6>
                    <ul class="mb-0 ps-3 small">
                        <li class="mb-2">Enter the official name of your bank as it appears on statements.</li>
                        <li class="mb-2">Account name should match exactly as it appears on your bank documents.</li>
                        <li class="mb-2">Double-check your account number to ensure accuracy.</li>
                        <li>SWIFT codes are required for international transfers and typically consist of 8-11 characters.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add input masking/formatting if needed
        // Example: you could use a library like cleave.js for formatting account numbers
        
        // Form validation enhancement
        const form = document.querySelector('form');
        form.addEventListener('submit', function(event) {
            let valid = true;
            
            // Custom validation can be added here
            // For example, validate SWIFT code format if provided
            const swiftCode = document.getElementById('swift_code').value.trim();
            if (swiftCode && !(/^[A-Z]{6}[A-Z0-9]{2}([A-Z0-9]{3})?$/.test(swiftCode))) {
                const swiftInput = document.getElementById('swift_code');
                swiftInput.classList.add('is-invalid');
                
                // Only prevent submission if there's no server-side validation
                // valid = false;
                
                // Create custom feedback if one doesn't exist
                if (!swiftInput.nextElementSibling.classList.contains('invalid-feedback')) {
                    const feedback = document.createElement('div');
                    feedback.classList.add('invalid-feedback');
                    feedback.textContent = 'SWIFT code format appears to be invalid';
                    swiftInput.parentNode.appendChild(feedback);
                }
            }
            
            if (!valid) {
                event.preventDefault();
            }
        });
    });
</script>
@endpush
@endsection