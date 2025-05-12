@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-lg-8 col-md-10 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Edit Company Address</h4>
                        <a href="{{ route('company-addresses.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Back to Addresses
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger mb-4">
                            <strong><i class="fas fa-exclamation-circle me-2"></i>Please correct the following errors:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('company-addresses.update', $companyAddress) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <label class="form-label fw-bold">Address Name <span class="text-muted">(e.g., Head Office, Warehouse)</span></label>
                                <input type="text" name="address_name" class="form-control @error('address_name') is-invalid @enderror" 
                                    value="{{ old('address_name', $companyAddress->address_name) }}" placeholder="Enter a descriptive name for this address">
                                @error('address_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <div class="h-100 d-flex align-items-end">
                                    <div class="form-check mt-2 mb-3">
                                        <input class="form-check-input" type="checkbox" name="is_default" id="is_default" 
                                            value="1" {{ old('is_default', $companyAddress->is_default) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_default">
                                            Set as Default Address
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Building No.</label>
                                <input type="text" name="building_no" class="form-control @error('building_no') is-invalid @enderror" 
                                    value="{{ old('building_no', $companyAddress->building_no) }}" placeholder="Building number">
                                @error('building_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-8">
                                <label class="form-label fw-bold">Street <span class="text-danger">*</span></label>
                                <input type="text" name="street" class="form-control @error('street') is-invalid @enderror" 
                                    value="{{ old('street', $companyAddress->street) }}" required placeholder="Street name">
                                @error('street')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">City <span class="text-danger">*</span></label>
                                <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" 
                                    value="{{ old('city', $companyAddress->city) }}" required placeholder="City">
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Region / State</label>
                                <input type="text" name="region" class="form-control @error('region') is-invalid @enderror" 
                                    value="{{ old('region', $companyAddress->region) }}" placeholder="Region or state">
                                @error('region')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Postal Code</label>
                                <input type="text" name="postal_code" class="form-control @error('postal_code') is-invalid @enderror" 
                                    value="{{ old('postal_code', $companyAddress->postal_code) }}" placeholder="Postal/ZIP code">
                                @error('postal_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Country <span class="text-danger">*</span></label>
                                <input type="text" name="country" class="form-control @error('country') is-invalid @enderror" 
                                    value="{{ old('country', $companyAddress->country ?? 'Philippines') }}" required placeholder="Country">
                                @error('country')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('company-addresses.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Update Address
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection