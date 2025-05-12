@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Page Header with Subtle Gradient -->
    <div class="bg-white rounded-3 shadow-sm p-4 mb-4" style="background: linear-gradient(to right, #f8f9fa, #ffffff);">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-1">Company Addresses</h2>
                <p class="text-muted mb-0">Manage locations for your invoices and documents</p>
            </div>
            <a href="{{ route('company-addresses.create') }}" class="btn btn-primary d-flex align-items-center">
                <i class="fas fa-plus-circle me-2"></i> Add New Address
            </a>
        </div>
    </div>

    <!-- Success Alert with Animation -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-start border-success border-4" role="alert">
            <div class="d-flex">
                <div class="me-3">
                    <i class="fas fa-check-circle fa-lg"></i>
                </div>
                <div>
                    <strong>Success!</strong> {{ session('success') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($addresses->count() > 0)
        <div class="row g-4">
            @foreach ($addresses as $address)
                <div class="col-lg-6 mb-2">
                    <div class="card h-100 shadow-sm border-0 hover-shadow" style="transition: all 0.3s ease;">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                <h5 class="mb-0 fw-bold">
                                    {{ $address->address_name ?? 'Unnamed Address' }} 
                                    @if($address->is_default)
                                        <span class="badge bg-success ms-2 rounded-pill"><i class="fas fa-check me-1"></i>Default</span>
                                    @endif
                                </h5>
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary rounded-pill" type="button" id="dropdownMenuButton{{ $address->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" aria-labelledby="dropdownMenuButton{{ $address->id }}">
                                    <li><a class="dropdown-item" href="{{ route('company-addresses.edit', $address) }}">
                                        <i class="fas fa-edit me-2 text-primary"></i> Edit
                                    </a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('company-addresses.destroy', $address) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Are you sure you want to delete this address?')">
                                                <i class="fas fa-trash-alt me-2"></i> Delete
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="card-body bg-light bg-opacity-25">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3 d-none d-sm-block">
                                    <div class="bg-white p-2 rounded-3 shadow-sm text-center" style="width: 50px; height: 50px;">
                                        <i class="fas fa-building text-secondary"></i>
                                    </div>
                                </div>
                                <address class="mb-0 flex-grow-1">
                                    <div class="fs-6">
                                        <span class="fw-medium">{{ $address->building_no ? $address->building_no . ', ' : '' }}</span>
                                        {{ $address->street }},<br>
                                        {{ $address->city }}{{ $address->region ? ', ' . $address->region : '' }},<br>
                                        {{ $address->postal_code ? $address->postal_code . ', ' : '' }}
                                        <span class="fw-medium">{{ $address->country }}</span>
                                    </div>
                                </address>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 d-flex justify-content-end gap-2 py-3">
                            <a href="{{ route('company-addresses.edit', $address) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>
                            <form action="{{ route('company-addresses.destroy', $address) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Are you sure you want to delete this address?')">
                                    <i class="fas fa-trash-alt me-1"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body py-5">
                <div class="text-center py-4">
                    <div class="mb-4">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas fa-map-marker-alt text-secondary fa-2x"></i>
                        </div>
                    </div>
                    <h4 class="text-secondary">No Addresses Found</h4>
                    <p class="text-muted mb-4 col-md-6 mx-auto">You haven't added any company addresses yet. Adding addresses will help you create invoices faster.</p>
                    <a href="{{ route('company-addresses.create') }}" class="btn btn-primary px-4 py-2">
                        <i class="fas fa-plus-circle me-2"></i> Add Your First Address
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
    .hover-shadow:hover {
        transform: translateY(-3px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    .card {
        border-radius: 0.5rem;
    }
    .card-header {
        border-top-left-radius: 0.5rem!important;
        border-top-right-radius: 0.5rem!important;
    }
</style>
@endsection