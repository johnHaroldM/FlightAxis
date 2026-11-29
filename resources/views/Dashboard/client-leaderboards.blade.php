@extends('layouts.app')

@section('title', 'Client Leaderboard')

@section('content')
<head>
    <style>
        
    </style>
</head>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-1">Client Leaderboard</h1>
                    <p class="text-muted mb-0">Top performing clients by revenue and activity</p>
                </div>
                <div class="d-flex gap-2">
                    <!-- Period Filter -->
                      <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" id="periodFilter">
                                This Month
                            </button>
                            <ul class="dropdown-menu" id="yearDropdown">
                                <!-- Years will be populated here by JavaScript -->
                            </ul>
                        </div>
                                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" id="statusFilter">
                            Done Invoices
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item status-filter" href="#" data-status="done">Done Invoices</a></li>
                            <li><a class="dropdown-item status-filter" href="#" data-status="billed">Billed Invoices</a></li>
                            <li><a class="dropdown-item status-filter" href="#" data-status="both">Both Statuses</a></li>
                        </ul>
                    </div>
                    <!-- Export Button -->
                    <button class="btn btn-primary" id="exportBtn">
                        <i class="fas fa-download me-2"></i>Export
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Spinner -->
    <div id="loadingSpinner" class="text-center py-5" style="display: none;">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="text-muted mt-2">Loading client data...</p>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4" id="summaryCards">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Total Clients</h6>
                        <h3 class="mb-0" id="totalClients">0</h3>
                    </div>
                    <i class="fas fa-users fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Total Revenue</h6>
                        <h3 class="mb-0" id="totalRevenue">$0</h3>
                    </div>
                    <i class="fas fa-dollar-sign fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Total Invoices</h6>
                        <h3 class="mb-0" id="totalInvoices">0</h3>
                    </div>
                    <i class="fas fa-file-invoice fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Client Leaderboard Table -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Client Rankings</h5>
                        <div class="d-flex gap-2">
                            <!-- Search -->
                            <div class="input-group" style="width: 300px;">
                                <input type="text" class="form-control" placeholder="Search clients..." 
                                       name="search" id="clientSearch">
                                <button class="btn btn-outline-secondary" type="button" id="searchBtn">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            
                            <!-- Sort Options -->
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" id="sortFilter">
                                    Sort by Revenue
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item sort-filter" href="#" data-sort="Revenue">Revenue</a></li>
                                    <li><a class="dropdown-item sort-filter" href="#" data-sort="Invoices">Invoices</a></li>
                                    <li><a class="dropdown-item sort-filter" href="#" data-sort="Client Name">Client Name</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-0" id="tableContainer">
                    <!-- Table content will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>

class ClientLeaderboard {
    constructor() {
        this.currentFilters = {
            period: 'This Month',
            search: '',
            sort: 'Revenue',
             status: 'done', 
            page: 1
        };
        this.generatePeriodOptions();
        this.initializeEventListeners();
        this.loadData();
    }
    
    initializeEventListeners() {
        // Period filter
        document.querySelectorAll('.period-filter').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const period = e.target.dataset.period;
                this.updateFilter('period', period);
                document.getElementById('periodFilter').textContent = period;
            });
        });
        
        // Sort filter
        document.querySelectorAll('.sort-filter').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const sort = e.target.dataset.sort;
                this.updateFilter('sort', sort);
                document.getElementById('sortFilter').textContent = `Sort by ${sort}`;
            });
        });
        document.querySelectorAll('.status-filter').forEach(link => {
    link.addEventListener('click', (e) => {
        e.preventDefault();
        const status = e.target.dataset.status;
        this.updateFilter('status', status);
        
        // Update button text
        const statusText = status === 'done' ? 'Done Invoices' : 
                          status === 'billed' ? 'Billed Invoices' : 'Both Statuses';
        document.getElementById('statusFilter').textContent = statusText;
    });
    
});
        
        // Search functionality
        const searchInput = document.getElementById('clientSearch');
        const searchBtn = document.getElementById('searchBtn');
        
        searchInput.addEventListener('keyup', (e) => {
            if (e.key === 'Enter') {
                this.performSearch();
            }
        });
        
        searchBtn.addEventListener('click', () => {
            this.performSearch();
        });
        
        // Export button
        document.getElementById('exportBtn').addEventListener('click', () => {
            this.exportData();
        });
    }
    
    updateFilter(key, value) {
        this.currentFilters[key] = value;
        this.currentFilters.page = 1; // Reset to first page
        this.loadData();
    }
    
    performSearch() {
        const searchValue = document.getElementById('clientSearch').value;
        this.updateFilter('search', searchValue);
    }
    
    showLoading() {
        document.getElementById('loadingSpinner').style.display = 'block';
        document.getElementById('summaryCards').style.opacity = '0.5';
        document.getElementById('tableContainer').style.opacity = '0.5';
    }
    
    hideLoading() {
        document.getElementById('loadingSpinner').style.display = 'none';
        document.getElementById('summaryCards').style.opacity = '1';
        document.getElementById('tableContainer').style.opacity = '1';
    }
    generatePeriodOptions() {
    const dropdown = document.querySelector('#periodFilter').nextElementSibling;
    dropdown.innerHTML = '';
    
    const currentDate = new Date();
    
    // Add last 12 months
    for (let i = 0; i < 12; i++) {
        const date = new Date(currentDate.getFullYear(), currentDate.getMonth() - i, 1);
        const monthYear = date.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
        
        const li = document.createElement('li');
        li.innerHTML = `<a class="dropdown-item period-filter" href="#" data-period="${monthYear}">${monthYear}</a>`;
        dropdown.appendChild(li);
    }
    
    // Add last 3 years
    for (let i = 0; i < 3; i++) {
        const year = currentDate.getFullYear() - i;
        const li = document.createElement('li');
        li.innerHTML = `<a class="dropdown-item period-filter" href="#" data-period="${year}">${year}</a>`;
        dropdown.appendChild(li);
    }
    
    // Reattach event listeners
    this.initializeEventListeners();
}
    
    loadData() {
        this.showLoading();
        
        // Build query parameters
        const params = new URLSearchParams();
        Object.keys(this.currentFilters).forEach(key => {
            if (this.currentFilters[key]) {
                params.append(key, this.currentFilters[key]);
            }
        });
        
        // Make AJAX request
        fetch(`{{ route('client-leaderboard.data') }}?${params.toString()}`, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            this.updateSummaryCards(data.summary);
            this.updateTable(data.clients);
            this.hideLoading();
        })
        .catch(error => {
            console.error('Error loading data:', error);
            this.hideLoading();
            this.showError('Failed to load data. Please try again.');
        });
    }
    
    updateSummaryCards(summary) {
        document.getElementById('totalClients').textContent = summary.total_clients || 0;
        document.getElementById('totalRevenue').textContent = `$${this.formatNumber(summary.total_revenue || 0)}`;
        document.getElementById('totalInvoices').textContent = summary.total_invoices || 0;
  
    }
    
    updateTable(data) {
        const tableContainer = document.getElementById('tableContainer');
        
        if (!data.data || data.data.length === 0) {
            tableContainer.innerHTML = `
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No clients found</h5>
                    <p class="text-muted">No client data available for the selected period or search criteria.</p>
                </div>
            `;
            return;
        }
        
        let tableHTML = `
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-start ps-4">Rank</th>
                            <th class="text-start">Client</th>
                            <th class="text-end">Revenue</th>
                            <th class="text-end">Invoices</th>
                            <th class="text-end">Avg. Invoice</th>
                            <th class="text-end">Last Invoice</th>
                            
                        </tr>
                    </thead>
                    <tbody>
        `;
        
        data.data.forEach((client, index) => {
            const actualIndex = (data.current_page - 1) * data.per_page + index;
            tableHTML += this.generateTableRow(client, actualIndex);
        });
        
        tableHTML += `
                    </tbody>
                </table>
            </div>
        `;
        
        // Add pagination if needed
        if (data.last_page > 1) {
            tableHTML += this.generatePagination(data);
        }
        
        tableContainer.innerHTML = tableHTML;
        
        // Attach pagination event listeners
        this.attachPaginationListeners();
    }
    
    generateTableRow(client, index) {
        const highlightClass = index < 3 ? 'table-warning bg-opacity-10' : '';
        
        let rankIcon = '';
        if (index === 0) {
            rankIcon = '<i class="fas fa-crown"></i>';
        } else if (index === 1) {
            rankIcon = '<i class="fas fa-medal"></i>';
        } else if (index === 2) {
            rankIcon = '<i class="fas fa-award"></i>';
        } else {
            rankIcon = index + 1;
        }
        
        const rankClass = index < 3 ? 'bg-warning text-white' : 'bg-primary bg-opacity-10 text-primary';
        
        const growthBadge = client.growth !== null ? 
            `<span class="badge ${client.growth >= 0 ? 'bg-success' : 'bg-danger'}">
                ${client.growth >= 0 ? '+' : ''}${client.growth}%
            </span>` : 
            '<span class="text-muted">N/A</span>';
        
        return `
            <tr class="${highlightClass}">
                <td class="align-middle ps-4">
                    <div class="d-flex align-items-center">
                        <div class="d-flex align-items-center justify-content-center rounded-circle ${rankClass} fw-bold me-2" style="width: 40px; height: 40px;">
                            ${rankIcon}
                        </div>
                    </div>
                </td>
                <td class="align-middle">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div class="d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary fw-bold" style="width: 48px; height: 48px;">
                                ${escapeHtml(client.name.substr(0, 2))}
                            </div>
                        </div>
                        <div>
                            <div class="fw-medium">${escapeHtml(client.name)}</div>
                            <small class="text-muted">Client ID: ${client.id}</small>
                        </div>
                    </div>
                </td>
                <td class="align-middle text-end">
                    <span class="fw-bold text-success">$${this.formatNumber(client.revenue)}</span>
                </td>
                <td class="align-middle text-end">
                    <span class="badge bg-primary bg-opacity-10 text-primary">${client.invoices}</span>
                </td>
                <td class="align-middle text-end">
                    <span class="text-muted">$${this.formatNumber(client.avg_invoice)}</span>
                </td>
                <td class="align-middle text-end">
                    <span class="text-muted">${client.last_invoice || 'N/A'}</span>
                </td>
               
               
            </tr>
        `;
    }
    
    generatePagination(data) {
        let paginationHTML = `
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Showing ${data.from} to ${data.to} of ${data.total} clients
                    </div>
                    <nav aria-label="Page navigation">
                        <ul class="pagination mb-0">
        `;
        
        // Previous button
        if (data.current_page > 1) {
            paginationHTML += `
                <li class="page-item">
                    <a class="page-link pagination-link" href="#" data-page="${data.current_page - 1}">Previous</a>
                </li>
            `;
        }
        
        // Page numbers
        for (let i = Math.max(1, data.current_page - 2); i <= Math.min(data.last_page, data.current_page + 2); i++) {
            const activeClass = i === data.current_page ? 'active' : '';
            paginationHTML += `
                <li class="page-item ${activeClass}">
                    <a class="page-link pagination-link" href="#" data-page="${i}">${i}</a>
                </li>
            `;
        }
        
        // Next button
        if (data.current_page < data.last_page) {
            paginationHTML += `
                <li class="page-item">
                    <a class="page-link pagination-link" href="#" data-page="${data.current_page + 1}">Next</a>
                </li>
            `;
        }
        
        paginationHTML += `
                    </ul>
                </nav>
            </div>
        </div>
        `;
        
        return paginationHTML;
    }
    
    attachPaginationListeners() {
        document.querySelectorAll('.pagination-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const page = parseInt(e.target.dataset.page);
                this.updateFilter('page', page);
            });
        });
    }
    
    exportData() {
        const params = new URLSearchParams();
        Object.keys(this.currentFilters).forEach(key => {
            if (this.currentFilters[key] && key !== 'page') {
                params.append(key, this.currentFilters[key]);
            }
        });
        
        window.location.href = `{{ route('client-leaderboard.export') }}?${params.toString()}`;
    }
    
    formatNumber(num) {
        return new Intl.NumberFormat().format(num);
    }
    
    showError(message) {
        const tableContainer = document.getElementById('tableContainer');
        tableContainer.innerHTML = `
            <div class="text-center py-5">
                <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                <h5 class="text-danger">Error</h5>
                <p class="text-muted">${message}</p>
                <button class="btn btn-primary" onclick="leaderboard.loadData()">
                    <i class="fas fa-refresh me-2"></i>Try Again
                </button>
            </div>
        `;
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    window.leaderboard = new ClientLeaderboard();
});

class EnhancedClientLeaderboard {
    constructor() {
        this.currentFilters = {
            period: 'This Month',
            search: '',
            sort: 'Revenue',
            page: 1
        };
        
        this.itemsPerPage = 20; // Match backend pagination
        this.isLoading = false;
        
        this.initializeEventListeners();
        this.loadFiltersFromUrl();
        this.loadData();
    }
    
    initializeEventListeners() {
        // Period filter
        document.querySelectorAll('.period-filter').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const period = e.target.dataset.period;
                this.updateFilter('period', period);
                document.getElementById('periodFilter').textContent = period;
            });
        });
        
        // Sort filter
        document.querySelectorAll('.sort-filter').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const sort = e.target.dataset.sort;
                this.updateFilter('sort', sort);
                document.getElementById('sortFilter').textContent = `Sort by ${sort}`;
            });
        });
        
        // Search functionality with debouncing
        const searchInput = document.getElementById('clientSearch');
        const searchBtn = document.getElementById('searchBtn');
        
        // Debounced search for real-time filtering
        const debouncedSearch = this.debounce(() => {
            this.performSearch();
        }, 300);
        
        searchInput.addEventListener('input', debouncedSearch);
        
        // Immediate search on button click
        searchBtn.addEventListener('click', () => {
            this.performSearch();
        });
        
        // Search on Enter key
        searchInput.addEventListener('keyup', (e) => {
            if (e.key === 'Enter') {
                this.performSearch();
            }
        });
        
        // Export button
        document.getElementById('exportBtn').addEventListener('click', () => {
            this.exportData();
        });
    }
    
    loadFiltersFromUrl() {
        const urlParams = this.getUrlParams();
this.currentFilters = {
    period: urlParams.period || 'This Month',
    search: urlParams.search || '',
    sort: urlParams.sort || 'Revenue',
    status: urlParams.status || 'done', // Add this line
    page: parseInt(urlParams.page) || 1
};
        
        // Update UI to reflect URL params
        document.getElementById('periodFilter').textContent = this.currentFilters.period;
        document.getElementById('sortFilter').textContent = `Sort by ${this.currentFilters.sort}`;
        document.getElementById('clientSearch').value = this.currentFilters.search;
    }
    
    updateFilter(key, value) {
        this.currentFilters[key] = value;
        
        // Reset to first page when changing filters (except for page changes)
        if (key !== 'page') {
            this.currentFilters.page = 1;
        }
        
        // Update URL
        this.updateUrl(this.currentFilters);
        
        this.loadData();
    }
    
    performSearch() {
        const searchValue = document.getElementById('clientSearch').value.trim();
        this.updateFilter('search', searchValue);
    }
    
    showLoading() {
        this.isLoading = true;
        document.getElementById('loadingSpinner').style.display = 'block';
        document.getElementById('summaryCards').style.opacity = '0.5';
        document.getElementById('tableContainer').style.opacity = '0.5';
        
        // Disable pagination buttons during loading
        document.querySelectorAll('.pagination-link').forEach(link => {
            link.classList.add('disabled');
        });
    }
    
    hideLoading() {
        this.isLoading = false;
        document.getElementById('loadingSpinner').style.display = 'none';
        document.getElementById('summaryCards').style.opacity = '1';
        document.getElementById('tableContainer').style.opacity = '1';
    }
    
    async loadData() {
  if (this.isLoading) return;

  this.isLoading = true; // ensure the guard works
  this.showLoading?.();  // optional chaining if method exists

  try {
    // Build query string
    const params = new URLSearchParams();

    for (const [key, value] of Object.entries(this.currentFilters)) {
      // Append only if not null/undefined. Allow empty string if your API expects it.
      if (value !== null && value !== undefined) {
        params.append(key, value);
      }
    }

    const response = await fetch(`/client-leaderboard/data?${params.toString()}`, {
      method: 'GET',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        // Include CSRF only if your backend checks it for GET (rare):
        // 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      }
    });

    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    const data = await response.json();

    if (data.success === false) {
      throw new Error(data.message || 'Request failed');
    }

    // Update UI with server data
    this.updateSummaryCards(data.summary);
    this.updateTable(data.clients);

    // If the server returns validated filters (recommended), merge:
    if (data.filters) {
      this.currentFilters = { ...this.currentFilters, ...data.filters };
    }

  } catch (error) {
    console.error('Error loading data:', error);
    this.showError?.('Failed to load data. Please try again.');
  } finally {
    this.hideLoading?.();
    this.isLoading = false;
  }
}

    
    updateSummaryCards(summary) {
        document.getElementById('totalClients').textContent = summary.total_clients || 0;
        document.getElementById('totalRevenue').textContent = `$${this.formatNumber(summary.total_revenue || 0)}`;
        document.getElementById('totalInvoices').textContent = summary.total_invoices || 0;

    }
    
    updateTable(data) {
        const tableContainer = document.getElementById('tableContainer');
        
        if (!data.data || data.data.length === 0) {
            tableContainer.innerHTML = `
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No clients found</h5>
                    <p class="text-muted">No client data available for the selected period or search criteria.</p>
                </div>
            `;
            return;
        }
        
        let tableHTML = `
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-start ps-4">Rank</th>
                            <th class="text-start">Client</th>
                            <th class="text-end">Revenue</th>
                            <th class="text-end">Invoices</th>
                            <th class="text-end">Avg. Invoice</th>
                            <th class="text-end">Last Invoice</th>
                  
                        </tr>
                    </thead>
                    <tbody>
        `;
        
        data.data.forEach((client, index) => {
            const actualIndex = (data.current_page - 1) * data.per_page + index;
            tableHTML += this.generateTableRow(client, actualIndex);
        });
        
        tableHTML += `
                    </tbody>
                </table>
            </div>
        `;
        
        // Add pagination
        if (data.last_page > 1) {
            tableHTML += this.generatePagination(data);
        }
        
        tableContainer.innerHTML = tableHTML;
        
        // Attach pagination event listeners
        this.attachPaginationListeners();
    }
    
    generateTableRow(client, index) {
        const highlightClass = index < 3 ? 'table-warning bg-opacity-10' : '';
        
        let rankIcon = '';
        if (index === 0) {
            rankIcon = '<i class="fas fa-crown text-warning"></i>';
        } else if (index === 1) {
            rankIcon = '<i class="fas fa-medal text-secondary"></i>';
        } else if (index === 2) {
            rankIcon = '<i class="fas fa-award text-warning"></i>';
        } else {
            rankIcon = index + 1;
        }
        
        const rankClass = index < 3 ? 'bg-warning text-white' : 'bg-primary bg-opacity-10 text-primary';
        
        const growthBadge = client.growth !== null ? 
            `<span class="badge ${client.growth >= 0 ? 'bg-success' : 'bg-danger'}">
                ${client.growth >= 0 ? '+' : ''}${client.growth}%
            </span>` : 
            '<span class="text-muted">N/A</span>';
        
        return `
            <tr class="${highlightClass}">
                <td class="align-middle ps-4">
                    <div class="d-flex align-items-center">
                        <div class="d-flex align-items-center justify-content-center rounded-circle ${rankClass} fw-bold me-2" style="width: 40px; height: 40px;">
                            ${rankIcon}
                        </div>
                    </div>
                </td>
                <td class="align-middle">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div class="d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary fw-bold" style="width: 48px; height: 48px;">
                                ${escapeHtml(client.name.substr(0, 2))}
                            </div>
                        </div>
                        <div>
                            <div class="fw-medium">${escapeHtml(client.name)}</div>
                            <small class="text-muted">Client ID: ${client.id}</small>
                        </div>
                    </div>
                </td>
                <td class="align-middle text-end">
                    <span class="fw-bold text-success">$${this.formatNumber(client.revenue)}</span>
                </td>
                <td class="align-middle text-end">
                    <span class="badge bg-primary bg-opacity-10 text-primary">${client.invoices}</span>
                </td>
                <td class="align-middle text-end">
                    <span class="text-muted">$${this.formatNumber(client.avg_invoice)}</span>
                </td>
                <td class="align-middle text-end">
                    <span class="text-muted">${client.last_invoice || 'N/A'}</span>
                </td>
               
               
            </tr>
        `;
    }
    
    generatePagination(data) {
        const {
            current_page,
            last_page,
            per_page,
            total,
            from,
            to
        } = data;
        
        if (last_page <= 1) return '';
        
        let paginationHTML = `
            <div class="card-footer bg-white border-top">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="text-muted small">
                            Showing <strong>${from}</strong> to <strong>${to}</strong> of <strong>${total}</strong> clients
                        </div>
                    </div>
                    <div class="col-md-6">
                        <nav aria-label="Client pagination">
                            <ul class="pagination justify-content-end mb-0">
        `;
        
        // Previous button
        if (current_page > 1) {
            paginationHTML += `
                <li class="page-item">
                    <a class="page-link pagination-link" href="#" data-page="${current_page - 1}" title="Previous page">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
            `;
        } else {
            paginationHTML += `
                <li class="page-item disabled">
                    <span class="page-link">
                        <i class="fas fa-chevron-left"></i>
                    </span>
                </li>
            `;
        }
        
        // Calculate page range
        const maxVisiblePages = 5;
        let startPage = Math.max(1, current_page - Math.floor(maxVisiblePages / 2));
        let endPage = Math.min(last_page, startPage + maxVisiblePages - 1);
        
        // Adjust if we're near the end
        if (endPage - startPage + 1 < maxVisiblePages) {
            startPage = Math.max(1, endPage - maxVisiblePages + 1);
        }
        
        // First page + ellipsis
        if (startPage > 1) {
            paginationHTML += `
                <li class="page-item">
                    <a class="page-link pagination-link" href="#" data-page="1">1</a>
                </li>
            `;
            if (startPage > 2) {
                paginationHTML += `
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                `;
            }
        }
        
        // Page numbers
        for (let i = startPage; i <= endPage; i++) {
            const activeClass = i === current_page ? 'active' : '';
            paginationHTML += `
                <li class="page-item ${activeClass}">
                    <a class="page-link pagination-link" href="#" data-page="${i}">${i}</a>
                </li>
            `;
        }
        
        // Last page + ellipsis
        if (endPage < last_page) {
            if (endPage < last_page - 1) {
                paginationHTML += `
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                `;
            }
            paginationHTML += `
                <li class="page-item">
                    <a class="page-link pagination-link" href="#" data-page="${last_page}">${last_page}</a>
                </li>
            `;
        }
        
        // Next button
        if (current_page < last_page) {
            paginationHTML += `
                <li class="page-item">
                    <a class="page-link pagination-link" href="#" data-page="${current_page + 1}" title="Next page">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            `;
        } else {
            paginationHTML += `
                <li class="page-item disabled">
                    <span class="page-link">
                        <i class="fas fa-chevron-right"></i>
                    </span>
                </li>
            `;
        }
        
        paginationHTML += `
                        </ul>
                    </nav>
                </div>
            </div>
        `;
        
        return paginationHTML;
    }
    
    attachPaginationListeners() {
        document.querySelectorAll('.pagination-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                
                if (this.isLoading) return; // Prevent clicks during loading
                
                const page = parseInt(e.target.closest('.pagination-link').dataset.page);
                if (page && page !== this.currentFilters.page) {
                    this.updateFilter('page', page);
                    
                    // Smooth scroll to top of table
                    document.getElementById('tableContainer').scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'start' 
                    });
                }
            });
        });
    }
    
    exportData() {
        const params = new URLSearchParams();
        Object.keys(this.currentFilters).forEach(key => {
            if (this.currentFilters[key] && key !== 'page') {
                params.append(key, this.currentFilters[key]);
            }
        });
        
        this.showToast('Export started...', 'info');
        window.location.href = `/client-leaderboard/export?${params.toString()}`;
    }
    
    // Utility methods
    formatNumber(num) {
        return new Intl.NumberFormat().format(num);
    }
    
    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    updateUrl(params) {
        const url = new URL(window.location);
        Object.keys(params).forEach(key => {
            if (params[key] && params[key] !== '' && params[key] !== '1' && key !== 'page') {
                url.searchParams.set(key, params[key]);
            } else if (key === 'page' && params[key] !== 1) {
                url.searchParams.set(key, params[key]);
            } else {
                url.searchParams.delete(key);
            }
        });
        window.history.replaceState({}, '', url);
    }
    
    getUrlParams() {
        const params = {};
        const urlParams = new URLSearchParams(window.location.search);
        for (const [key, value] of urlParams) {
            params[key] = value;
        }
        return params;
    }
    
    showToast(message, type = 'info') {
        // Create toast element
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${type} border-0`;
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('aria-atomic', 'true');
        
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        
        // Add to toast container
        let toastContainer = document.querySelector('.toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
            document.body.appendChild(toastContainer);
        }
        
        toastContainer.appendChild(toast);
        
        // Show toast
        const bsToast = new bootstrap.Toast(toast, {
            autohide: true,
            delay: 5000
        });
        bsToast.show();
        
        // Remove from DOM after hide
        toast.addEventListener('hidden.bs.toast', () => {
            toast.remove();
        });
    }
    
    showError(message) {
        const tableContainer = document.getElementById('tableContainer');
        tableContainer.innerHTML = `
            <div class="text-center py-5">
                <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                <h5 class="text-danger">Error</h5>
                <p class="text-muted">${message}</p>
                <button class="btn btn-primary" onclick="window.leaderboard.loadData()">
                    <i class="fas fa-refresh me-2"></i>Try Again
                </button>
            </div>
        `;
        
        this.showToast(message, 'danger');
    }
    
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    window.leaderboard = new EnhancedClientLeaderboard();
});
const currentYear = new Date().getFullYear();
        const startYear = 2020; // You can change this to your desired first year
        const endYear = currentYear + 2; // Add 2 years ahead (e.g., 2026 if current year is 2024)
        const dropdown = document.getElementById('yearDropdown');
        
        for (let year = startYear; year <= endYear; year++) {
            const li = document.createElement('li');
            li.innerHTML = `<a class="dropdown-item period-filter" href="#" data-period="${year}">${year}</a>`;
            dropdown.appendChild(li);
        }
        
        // Add click event listener to handle selections
        dropdown.addEventListener('click', function(e) {
            if (e.target.classList.contains('period-filter')) {
                e.preventDefault();
                
                // Remove active class from all items
                dropdown.querySelectorAll('.dropdown-item').forEach(item => {
                    item.classList.remove('active');
                });
                
                // Add active class to selected item
                e.target.classList.add('active');
                
                // Update button text
                const button = document.getElementById('periodFilter');
                button.textContent = e.target.textContent;
                
                // Get selected period
                const selectedPeriod = e.target.getAttribute('data-period');
                console.log('Selected period:', selectedPeriod);
                
                // Close dropdown
                const bsDropdown = bootstrap.Dropdown.getInstance(button);
                if (bsDropdown) {
                    bsDropdown.hide();
                }
            }
        });

</script>
@endpush
@endsection