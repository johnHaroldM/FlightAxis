@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0 text-primary fw-bold">Edit Bank Account</h2>
                <div>
                    <a href="{{ route('bank-accounts.show', $bankAccount) }}" class="btn btn-outline-info me-2">
                        <i class="fas fa-eye me-1"></i>View Details
                    </a>
                    <a href="{{ route('bank-accounts.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Back to List
                    </a>
                </div>
            </div>

            <!-- Main Card -->
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-4">
                    <div class="mb-4 d-flex align-items-center">
                        <div class="bg-light rounded-circle p-3 me-3">
                            <i class="fas fa-university text-primary"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">{{ $bankAccount->bank_name }}</h5>
                            <p class="text-muted mb-0 small">Account #: {{ substr_replace($bankAccount->account_number, '****', 4, strlen($bankAccount->account_number) - 8) }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('bank-accounts.update', $bankAccount) }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input id="bank_name" type="text"
                                        class="form-control @error('bank_name') is-invalid @enderror"
                                        name="bank_name" value="{{ old('bank_name', $bankAccount->bank_name) }}"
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
                                        name="account_name" value="{{ old('account_name', $bankAccount->account_name) }}"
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
                                        name="account_number" value="{{ old('account_number', $bankAccount->account_number) }}"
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
                                        name="swift_code" value="{{ old('swift_code', $bankAccount->swift_code) }}"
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


                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <textarea id="address"
                                              class="form-control @error('address') is-invalid @enderror"
                                              name="address"
                                              placeholder="Address">{{ old('address', $bankAccount->address) }}</textarea>

                                    <label for="address">Address</label>

                                    @error('address')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>


                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input id="bank_code" type="text"
                                           class="form-control @error('bank_code') is-invalid @enderror"
                                           name="bank_code" value="{{ old('bank_code', $bankAccount->bank_code) }}"
                                           placeholder="SWIFT Code">
                                    <label for="bank_code">Bank Code</label>

                                    @error('bank_code')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('bank-accounts.index') }}" class="btn btn-light">
                                <i class="fas fa-times me-1"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i>Update Account
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Account History Card -->
            <div class="card border-0 shadow-sm rounded-3 mt-4">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-history text-muted me-2"></i>Account History
                    </h5>
                    <span class="badge bg-light text-dark">Last updated: {{ $bankAccount->updated_at->diffForHumans() }}</span>
                </div>
                <div class="card-body p-3">
                    <div class="timeline small">
                        <div class="timeline-item pb-3">
                            <div class="d-flex">
                                <div class="timeline-marker bg-success rounded-circle me-3 mt-1" style="width: 8px; height: 8px;"></div>
                                <div>
                                    <p class="mb-1">Account created</p>
                                    <p class="text-muted mb-0">{{ $bankAccount->created_at->format('F j, Y \a\t g:i A') }}</p>
                                </div>
                            </div>
                        </div>

                        @if($bankAccount->created_at != $bankAccount->updated_at)
                        <div class="timeline-item">
                            <div class="d-flex">
                                <div class="timeline-marker bg-info rounded-circle me-3 mt-1" style="width: 8px; height: 8px;"></div>
                                <div>
                                    <p class="mb-1">Last modified</p>
                                    <p class="text-muted mb-0">{{ $bankAccount->updated_at->format('F j, Y \a\t g:i A') }}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Form validation enhancement
        const form = document.querySelector('form');
        form.addEventListener('submit', function(event) {
            // Custom validation can be added here
            // For example, validate SWIFT code format if provided
            const swiftCode = document.getElementById('swift_code').value.trim();
            if (swiftCode && !(/^[A-Z]{6}[A-Z0-9]{2}([A-Z0-9]{3})?$/.test(swiftCode))) {
                const swiftInput = document.getElementById('swift_code');
                swiftInput.classList.add('is-invalid');

                // Only provide feedback, but allow form submission for server-side validation
                if (!swiftInput.nextElementSibling.classList.contains('invalid-feedback')) {
                    const feedback = document.createElement('div');
                    feedback.classList.add('invalid-feedback');
                    feedback.textContent = 'SWIFT code format appears to be invalid';
                    swiftInput.parentNode.appendChild(feedback);
                }
            }
        });
    });
</script>
@endpush
@endsection
