<!-- resources/views/clients/create.blade.php -->
@extends('layouts.app')

@section('content')

<head>
<!-- ✅ Select2 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/css/select2.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .form-container {
            margin-top: 2rem;
            margin-bottom: 2rem;
        }
        .card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #eaeaea;
            padding: 1.5rem;
            border-radius: 0.75rem 0.75rem 0 0 !important;
        }
        .card-body {
            padding: 2rem;
        }
        .form-label {
            font-weight: 500;
            font-size: 0.875rem;
            color: #495057;
        }
        .form-control {
            padding: 0.75rem;
            border-radius: 0.5rem;
            border: 1px solid #ced4da;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
        }
        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 500;
        }
        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
        .section-divider {
            position: relative;
            text-align: left;
            margin: 1.5rem 0;
            padding-bottom: 0.5rem;
            color: #495057;
            font-weight: 600;
            border-bottom: 1px solid #eaeaea;
        }
        .helper-text {
            font-size: 0.75rem;
            color: #6c757d;
            margin-top: 0.25rem;
        }
        .card-header h5 {
            margin-bottom: 0;
            font-weight: 600;
            color: #212529;
        }
        .select2-container .select2-selection--single {
            height: calc(3.5rem + 2px) !important;
            padding: 0.75rem !important;
            border-radius: 0.5rem !important;
            border: 1px solid #ced4da !important;
        }
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            padding-left: 0 !important;
            line-height: 1.5 !important;
        }
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
            height: 100% !important;
        }
        .spinner-border {
            width: 1rem;
            height: 1rem;
        }
    </style>
</head>
<body>
    <div class="container form-container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5><i class="fas fa-user-plus me-2"></i>Add New Client</h5>
                        <a href="{{ route('clients.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back to Clients
                        </a>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('clients.store') }}" method="POST">
                            @csrf
                            
                            <div class="section-divider">
                                <i class="fas fa-user me-2"></i>Client Information
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="client_name" class="form-label">Client Name*</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-building"></i></span>
                                        <input type="text" class="form-control @error('client_name') is-invalid @enderror" 
                                            id="client_name" name="client_name" value="{{ old('client_name') }}" required
                                            placeholder="Enter client name">
                                    </div>
                                    <div class="helper-text">Enter the full legal name of the client</div>
                                    @error('client_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="section-divider">
                                <i class="fas fa-map-marker-alt me-2"></i>Address Information
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="building_no" class="form-label">Building Number</label>
                                    <input type="text" class="form-control @error('building_no') is-invalid @enderror" 
                                        id="building_no" name="building_no" value="{{ old('building_no') }}"
                                        placeholder="Building number">
                                    @error('building_no')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-8">
                                    <label for="street" class="form-label">Street</label>
                                    <input type="text" class="form-control @error('street') is-invalid @enderror" 
                                        id="street" name="street" value="{{ old('street') }}"
                                        placeholder="Street name">
                                    @error('street')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="city" class="form-label">City</label>
                                    <input type="text" class="form-control @error('city') is-invalid @enderror" 
                                        id="city" name="city" value="{{ old('city') }}"
                                        placeholder="City">
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="region" class="form-label">Region/State</label>
                                    <input type="text" class="form-control @error('region') is-invalid @enderror" 
                                        id="region" name="region" value="{{ old('region') }}"
                                        placeholder="Region or state">
                                    @error('region')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="postal_code" class="form-label">Postal Code</label>
                                    <input type="text" class="form-control @error('postal_code') is-invalid @enderror" 
                                        id="postal_code" name="postal_code" value="{{ old('postal_code') }}"
                                        placeholder="Postal code">
                                    @error('postal_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="country" class="form-label">Country</label>
                                    <div class="position-relative" id="country-wrapper">
                                    <select class="form-select country-select @error('country') is-invalid @enderror" 
                                        id="country" name="country">
                                        <option value="" selected disabled>Select country</option>
                                    </select>
                                </div>

                                    <div id="country-loading" class="d-none">
                                        <div class="d-flex align-items-center mt-2">
                                            <span class="spinner-border text-primary me-2" role="status"></span>
                                            <small>Loading countries...</small>
                                        </div>
                                    </div>
                                    @error('country')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between mt-4 pt-2 border-top">
                                <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Save Client
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="text-center mt-3">
                    <small class="text-muted">Fields marked with * are required</small>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
    <!-- jQuery (only once) -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>

    <!-- Select2 JS (after jQuery) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/js/select2.min.js"></script>

    <!-- Custom script -->
 <script>
$(document).ready(function () {
    const countrySelect = $('#country');
    const loadingIndicator = $('#country-loading');

    loadingIndicator.removeClass('d-none');

    // Initialize Select2 dropdown
    countrySelect.select2({
        placeholder: "Select a country",
        allowClear: true,
        dropdownParent: $('#country-wrapper')
    });

    // Fetch country list with only names
// Option 1: Try with different field specification
fetch('https://restcountries.com/v3.1/all?fields=name')
  .then(response => {
    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }
    return response.json();
  })
  .then(data => {
    // Check if data is an array
    if (!Array.isArray(data)) {
      console.error('API returned:', data);
      throw new Error('Invalid response format - not an array');
    }
    
    const countries = data;
    countries.sort((a, b) => a.name.common.localeCompare(b.name.common));
    countries.forEach(country => {
      const option = new Option(country.name.common, country.name.common);
      countrySelect.append(option);
    });
    
    const oldValue = "";
    if (oldValue) {
      countrySelect.val(oldValue).trigger('change');
    }
    loadingIndicator.addClass('d-none');
  })
  .catch(error => {
    console.error('Primary API failed:', error);
    
    // Fallback: Try without fields parameter (older API version)
    fetch('https://restcountries.com/v2/all?fields=name')
      .then(response => response.json())
      .then(countries => {
        if (Array.isArray(countries)) {
          countries.sort((a, b) => a.name.localeCompare(b.name));
          countries.forEach(country => {
            const option = new Option(country.name, country.name);
            countrySelect.append(option);
          });
          loadingIndicator.addClass('d-none');
          return;
        }
        throw new Error('Fallback API also failed');
      })
      .catch(fallbackError => {
        console.error('Fallback API also failed:', fallbackError);
        
        // Final fallback: Use hardcoded list
        const fallbackCountries = [
          "Afghanistan", "Albania", "Algeria", "Argentina", "Australia", "Austria",
          "Bangladesh", "Belgium", "Brazil", "Canada", "Chile", "China", "Colombia",
          "Denmark", "Egypt", "Finland", "France", "Germany", "Ghana", "Greece",
          "India", "Indonesia", "Iran", "Iraq", "Ireland", "Israel", "Italy",
          "Japan", "Jordan", "Kenya", "Malaysia", "Mexico", "Netherlands", "Nigeria",
          "Norway", "Pakistan", "Philippines", "Poland", "Portugal", "Russia",
          "Saudi Arabia", "South Africa", "South Korea", "Spain", "Sweden", "Switzerland",
          "Thailand", "Turkey", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "Vietnam"
        ];
        
        fallbackCountries.forEach(country => {
          const option = new Option(country, country);
          countrySelect.append(option);
        });
        
        countrySelect.after('<div class="text-danger mt-1"><small>Could not load countries from API. Using offline list.</small></div>');
        loadingIndicator.addClass('d-none');
      });
  });
});
</script>

@endpush
@endsection
