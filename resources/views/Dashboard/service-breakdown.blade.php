@extends('layouts.app')

@section('content')
<head>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ asset('js/invoices.js') }}"></script> <!-- this should contain the ajax -->

<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="container py-4">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-gradient-light d-flex justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-primary">Services Revenue Breakdown</h5>
            <div class="btn-group">
                <button class="btn btn-sm btn-outline-primary active" data-timeframe="year">Year</button>
                <button class="btn btn-sm btn-outline-primary" data-timeframe="month">Month</button>
                <button class="btn btn-sm btn-outline-primary" data-timeframe="week">Week</button>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-5 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header py-3 bg-light">
                            <h6 class="m-0 font-weight-bold text-gray-700">Revenue Distribution</h6>
                        </div>
                        <div class="card-body">
                            <div id="services-chart-container" class="d-flex justify-content-center align-items-center" style="height: 300px;">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-7">
                    <div class="card shadow-sm h-100">
                        <div class="card-header py-3 bg-light d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-gray-700">Services Details</h6>
                            <div class="input-group input-group-sm" style="width: 200px;">
                                <input type="text" id="service-search" class="form-control" placeholder="Search services...">
                                <span class="input-group-text">
                                    <i class="fas fa-search text-gray-400"></i>
                                </span>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div id="services-table-container" style="max-height: 300px; overflow-y: auto;">
                                <div class="d-flex justify-content-center align-items-center p-4">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header py-3 bg-light">
                            <h6 class="m-0 font-weight-bold text-gray-700">Revenue Summary</h6>
                        </div>
                        <div class="card-body">
                            <div class="row" id="summary-stats">
                                <div class="col-md-3 mb-4">
                                    <div class="card border-left-primary shadow h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                        Total Revenue</div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800" id="total-revenue">Loading...</div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="fas fa-calculator fa-2x text-gray-300"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-3 mb-4">
                                    <div class="card border-left-success shadow h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                        Top Service</div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800" id="top-service">Loading...</div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="fas fa-award fa-2x text-gray-300"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-3 mb-4">
                                    <div class="card border-left-info shadow h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                        Service Count</div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800" id="service-count">Loading...</div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="fas fa-list fa-2x text-gray-300"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-3 mb-4">
                                    <div class="card border-left-warning shadow h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                        Average Revenue</div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800" id="average-revenue">Loading...</div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        let currentTimeframe = 'year';
        let serviceData = [];
        let chart = null;
        
        // Initial data load
        loadServicesData(currentTimeframe);
        
        // Timeframe buttons event handlers
        document.querySelectorAll('[data-timeframe]').forEach(button => {
            button.addEventListener('click', (e) => {
                // Update active state
                document.querySelectorAll('[data-timeframe]').forEach(btn => {
                    btn.classList.remove('active');
                });
                e.target.classList.add('active');
                
                // Load data for selected timeframe
                currentTimeframe = e.target.dataset.timeframe;
                loadServicesData(currentTimeframe);
            });
        });
        
        // Search functionality
        document.getElementById('service-search').addEventListener('input', (e) => {
            const searchQuery = e.target.value.toLowerCase();
            filterAndRenderTable(searchQuery);
        });
        
        async function loadServicesData(timeframe) {
            setLoading(true);
            
            try {
                const response = await fetch(`/api/services-breakdown?timeframe=${timeframe}`);
                serviceData = await response.json();
                serviceData.sort((a, b) => b.amount - a.amount); // Sort descending by amount
                
                if (serviceData.length > 0) {
                    renderChart();
                    renderTable();
                    updateSummaryStats();
                } else {
                    showNoDataMessage();
                }
            } catch (error) {
                showErrorMessage(error);
            } finally {
                setLoading(false);
            }
        }
        
        function setLoading(isLoading) {
            if (isLoading) {
                document.getElementById('services-chart-container').innerHTML = `
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                `;
                document.getElementById('services-table-container').innerHTML = `
                    <div class="d-flex justify-content-center align-items-center p-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                `;
                
                document.getElementById('total-revenue').textContent = 'Loading...';
                document.getElementById('top-service').textContent = 'Loading...';
                document.getElementById('service-count').textContent = 'Loading...';
                document.getElementById('average-revenue').textContent = 'Loading...';
            }
        }
        
        function renderChart() {
            const chartContainer = document.getElementById('services-chart-container');
            chartContainer.innerHTML = '';
            
            const canvas = document.createElement('canvas');
            canvas.id = 'servicesChart';
            chartContainer.appendChild(canvas);
            
            const ctx = canvas.getContext('2d');
            
            // Destroy existing chart if it exists
            if (chart) {
                chart.destroy();
            }
            
            // Limit to top 6 services, group others
            let displayData = [...serviceData];
            let otherAmount = 0;
            
            if (displayData.length > 6) {
                const topServices = displayData.slice(0, 5);
                otherAmount = displayData.slice(5).reduce((sum, item) => sum + item.amount, 0);
                
                displayData = [...topServices, { name: 'Other Services', amount: otherAmount }];
            }
            
            // Generate nice color palette
            const colorPalette = [
                '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#6f42c1',
                '#20c9a6', '#5a5c69', '#858796', '#75c9e6'
            ];
            
            chart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: displayData.map(item => item.name),
                    datasets: [{
                        data: displayData.map(item => item.amount),
                        backgroundColor: colorPalette.slice(0, displayData.length),
                        borderWidth: 1,
                        borderColor: '#ffffff',
                        hoverBorderColor: '#ffffff',
                        hoverOffset: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 10,
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0,0,0,0.8)',
                            padding: 10,
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const total = context.chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((value / total) * 100);
                                    return [`${label}: $${value.toLocaleString()}`, `${percentage}% of total`];
                                }
                            }
                        }
                    }
                }
            });
        }
        
        function renderTable() {
            filterAndRenderTable('');
        }
        
        function filterAndRenderTable(searchQuery) {
            const filteredData = searchQuery ? 
                serviceData.filter(item => item.name.toLowerCase().includes(searchQuery)) : 
                serviceData;
            
            const tableContainer = document.getElementById('services-table-container');
            
            if (filteredData.length === 0) {
                tableContainer.innerHTML = `
                    <div class="text-center py-4">
                        <p class="text-muted mb-0">No services match your search.</p>
                    </div>
                `;
                return;
            }
            
            let tableHTML = `
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0">#</th>
                                <th class="border-0">Service Name</th>
                                <th class="border-0 text-end">Revenue</th>
                                <th class="border-0 text-end">% of Total</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            const totalAmount = serviceData.reduce((sum, item) => sum + item.amount, 0);
            
            filteredData.forEach((item, index) => {
                const percentage = ((item.amount / totalAmount) * 100).toFixed(1);
                tableHTML += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle me-2" style="width: 12px; height: 12px; background-color: ${
                                    index < 10 ? 
                                    ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#6f42c1', '#20c9a6', '#5a5c69', '#858796', '#75c9e6'][index] : 
                                    '#858796'
                                }"></div>
                                ${escapeHtml(item.name)}
                            </div>
                        </td>
                        <td class="text-end font-weight-bold">$${item.amount.toLocaleString()}</td>
                        <td class="text-end">${percentage}%</td>
                    </tr>
                `;
            });
            
            tableHTML += `
                        </tbody>
                    </table>
                </div>
            `;
            
            tableContainer.innerHTML = tableHTML;
        }
        
        function updateSummaryStats() {
    if (serviceData.length === 0) {
        document.getElementById('total-revenue').textContent = '$0';
        document.getElementById('top-service').textContent = 'None';
        document.getElementById('service-count').textContent = '0';
        document.getElementById('average-revenue').textContent = '$0';
        return;
    }
    
    // In the updateSummaryStats function
    const totalRevenue = serviceData.reduce((sum, item) => sum + parseFloat(item.amount), 0);
    
    const topService = serviceData[0].name;
    const serviceCount = serviceData.length;
    const averageRevenue = totalRevenue / serviceCount;
    
    document.getElementById('total-revenue').innerHTML = `
        $${totalRevenue.toLocaleString('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        })}
        <small class="d-block text-muted" style="font-size: 0.7rem;">Before deductions</small>
    `;
    document.getElementById('top-service').textContent = topService;
    document.getElementById('service-count').textContent = serviceCount;
    document.getElementById('average-revenue').innerHTML = `
        $${Math.round(averageRevenue).toLocaleString()}
        <small class="d-block text-muted" style="font-size: 0.7rem;">Before deductions</small>
    `;
}
        
        function showNoDataMessage() {
            document.getElementById('services-chart-container').innerHTML = `
                <div class="text-center">
                    <i class="fas fa-database fa-3x text-light mb-3"></i>
                    <p class="text-muted mb-0">No data available for this timeframe.</p>
                </div>
            `;
            
            document.getElementById('services-table-container').innerHTML = `
                <div class="text-center py-4">
                    <p class="text-muted mb-0">No services data available.</p>
                </div>
            `;
            
            document.getElementById('total-revenue').textContent = '$0';
            document.getElementById('top-service').textContent = 'None';
            document.getElementById('service-count').textContent = '0';
            document.getElementById('average-revenue').textContent = '$0';
        }
        
        function showErrorMessage(error) {
            console.error('Error loading services data:', error);
            
            document.getElementById('services-chart-container').innerHTML = `
                <div class="text-center">
                    <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                    <p class="text-danger mb-0">Failed to load chart data. Please try again later.</p>
                </div>
            `;
            
            document.getElementById('services-table-container').innerHTML = `
                <div class="text-center py-4">
                    <p class="text-danger mb-0">Failed to load table data. Please try again later.</p>
                </div>
            `;
        }
    });
</script>
@endpush
@endsection
