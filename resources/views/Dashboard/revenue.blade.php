@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Financial Dashboard</h1>
        <div class="d-flex align-items-center">
            <select id="yearFilter" class="form-select form-select-sm border-0 bg-light shadow-sm me-2" onchange="fetchRevenueData()">
                @for ($i = now()->year; $i >= now()->year - 5; $i--)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
            </select>
            <div class="btn-group shadow-sm">
                <button class="btn btn-sm btn-outline-primary" onclick="exportTableToCSV()">
                    <i class="bi bi-file-earmark-arrow-down me-1"></i>Export
                </button>
                <button class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i>Print
                </button>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-left-primary shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Revenue</div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800" id="total-revenue">$0</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-currency-dollar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-left-danger shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Total Expenses</div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800" id="total-expenses">$0</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-cash-stack fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-left-success shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Net Profit</div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800" id="total-net">$0</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-graph-up-arrow fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">
        <!-- Revenue Chart -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white">
                    <h6 class="m-0 font-weight-bold text-primary">Revenue Overview</h6>
                    <a href="{{ route('revenue.analysis') }}" class="btn btn-sm btn-primary">
                        View Details <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body">
                    <div id="revenue-chart-container" style="height: 350px; width: 100%;">
                        <div class="d-flex justify-content-center align-items-center h-100">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Breakdown Summary -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-primary">Monthly Performance</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center">Month</th>
                                    <th class="text-center">Net</th>
                                    <th class="text-center">Trend</th>
                                </tr>
                            </thead>
                            <tbody id="monthly-summary">
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Loading summary...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Table -->
    <div class="card shadow-sm mb-4">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-primary">Financial Breakdown</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">Month</th>
                            <th class="text-center">Revenue ($)</th>
                            <th class="text-center">Expenses ($)</th>
                            <th class="text-center">Net ($)</th>
                        </tr>
                    </thead>
                    <tbody id="monthly-breakdown">
                        <tr>
                            <td colspan="4" class="text-center text-muted">Loading breakdown...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
 document.addEventListener('DOMContentLoaded', function() {
    fetchRevenueData();
});
function fetchRevenueData() {
    const selectedYear = document.getElementById('yearFilter').value;

    // Show loading indicators
    document.getElementById('revenue-chart-container').innerHTML = `
        <div class="d-flex justify-content-center align-items-center h-100">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;
    
    document.getElementById('monthly-summary').innerHTML = '<tr><td colspan="3" class="text-center text-muted">Loading summary...</td></tr>';
    document.getElementById('monthly-breakdown').innerHTML = '<tr><td colspan="4" class="text-center text-muted">Loading breakdown...</td></tr>';

    fetch(`/dashboard/revenue-data?year=${selectedYear}`)
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! Status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Received data:', data); // Debug: Log the data structure

        // Check if data is in the expected format
        let monthlyData = [];
        let totals = null;

        try {
            if (Array.isArray(data)) {
                // Old format: data is just an array of monthly data
                monthlyData = data;
                console.log('Using old data format (array)');
            } else if (data && data.monthly_data) {
                // New format: structured with monthly_data and totals
                monthlyData = data.monthly_data;
                totals = data.totals;
                console.log('Using new data format (object with monthly_data)');
            } else {
                console.error('Unexpected data format:', data);
                throw new Error('Unexpected data format received');
            }

            // Verify we have data to display
            if (!monthlyData || monthlyData.length === 0) {
                throw new Error('No monthly data available');
            }

            // Get the most recent months of data (up to 6)


            // Render chart and tables
            renderRevenueChart(monthlyData);
            renderMonthlyBreakdown(monthlyData);
            renderMonthlySummary(monthlyData);
            
            // If we have totals, use them; otherwise, calculate from monthly data
            if (totals) {
                renderTotals(totals);
            } else {
                calculateAndRenderTotals(monthlyData);
            }
        } catch (error) {
            // Handle data processing errors
            console.error("Error processing revenue data:", error);
            document.getElementById('revenue-chart-container').innerHTML = 
                '<div class="d-flex justify-content-center align-items-center h-100">' +
                '<p class="text-danger">Error processing data: ' + error.message + '</p>' +
                '</div>';
            
            // Also update tables with error message
            document.getElementById('monthly-summary').innerHTML = 
                '<tr><td colspan="3" class="text-center text-danger">Error loading data</td></tr>';
            document.getElementById('monthly-breakdown').innerHTML = 
                '<tr><td colspan="4" class="text-center text-danger">Error loading data</td></tr>';
        }
    })
    .catch(error => {
        // Handle fetch errors
        console.error("Error loading revenue data:", error);
        document.getElementById('revenue-chart-container').innerHTML = 
            '<div class="d-flex justify-content-center align-items-center h-100">' +
            '<p class="text-danger">Failed to load revenue data: ' + error.message + '</p>' +
            '</div>';
        
        // Also update tables with error message
        document.getElementById('monthly-summary').innerHTML = 
            '<tr><td colspan="3" class="text-center text-danger">Error loading data</td></tr>';
        document.getElementById('monthly-breakdown').innerHTML = 
            '<tr><td colspan="4" class="text-center text-danger">Error loading data</td></tr>';
    });
}

const formatCurrency = value => '$' + (parseFloat(value) || 0).toLocaleString(undefined, { minimumFractionDigits: 2 });


// Function to render the totals when provided directly from the backend
function renderTotals(totals) {
    document.getElementById('total-revenue').textContent = formatCurrency(totals.revenue);
    document.getElementById('total-expenses').textContent = formatCurrency(totals.total_expenses);
    document.getElementById('total-net').textContent = formatCurrency(totals.net);
}


// Function to calculate and render totals from monthly data (for backward compatibility)
function calculateAndRenderTotals(data) {
    const sum = arr => arr.reduce((acc, val) => acc + parseFloat(val || 0), 0);
    
    const revenue = data.map(item => item.revenue);
    const expenses = data.map(item => item.total_expenses);
    const net = data.map(item => item.net);
    
    document.getElementById('total-revenue').textContent = formatCurrency(sum(revenue));
    document.getElementById('total-expenses').textContent = formatCurrency(sum(expenses));
    document.getElementById('total-net').textContent = formatCurrency(sum(net));
}
function renderRevenueChart(data) {
    // Make sure we have the container
    const container = document.getElementById('revenue-chart-container');
    if (!container) {
        console.error("Chart container not found");
        return;
    }

    // Clear the container
    container.innerHTML = '';

    try {
        // Prepare data for the chart
        const months = data.map(item => item.month || '');
        const revenue = data.map(item => parseFloat(item.revenue) || 0);
        const expenses = data.map(item => parseFloat(item.total_expenses) || 0);
        const net = data.map(item => parseFloat(item.net) || 0);

        // Create the chart
        const options = {
            series: [
                { name: 'Revenue', data: revenue },
                { name: 'Expenses', data: expenses },
                { name: 'Net Profit', data: net }
            ],
            chart: {
                height: 350,
                type: 'line',
                toolbar: { show: false },
                fontFamily: "'Nunito', 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif",
                zoom: {
                    enabled: false
                },
                animations: {
                    enabled: true,
                    easing: 'easeinout',
                    speed: 800
                }
            },
            colors: ['#4e73df', '#e74a3b', '#1cc88a'],
            dataLabels: {
                enabled: false
            },
            stroke: {
                curve: 'smooth',
                width: 3
            },
            grid: {
                borderColor: '#f8f9fc',
                row: {
                    colors: ['#f8f9fc', 'transparent'],
                    opacity: 0.5
                }
            },
            markers: {
                size: 5,
                hover: {
                    size: 7
                }
            },
            legend: {
                position: 'top',
                horizontalAlign: 'center',
                fontSize: '14px',
                markers: {
                    width: 12,
                    height: 12,
                    radius: 12
                },
                itemMargin: {
                    horizontal: 10,
                    vertical: 4
                }
            },
            xaxis: {
                categories: months,
                labels: {
                    style: {
                        colors: '#858796',
                        fontSize: '12px',
                        fontFamily: "'Nunito', sans-serif"
                    }
                },
                axisBorder: {
                    show: false
                },
                axisTicks: {
                    show: false
                }
            },
            yaxis: {
                title: {
                    text: 'Amount',
                    style: {
                        fontSize: '12px',
                        fontFamily: "'Nunito', sans-serif"
                    }
                },
                labels: {
                    style: {
                        colors: '#858796',
                        fontSize: '12px',
                        fontFamily: "'Nunito', sans-serif"
                    },
                    formatter: value => '$' + value.toLocaleString()
                }
            },
            tooltip: {
                shared: true,
                theme: 'light',
                style: {
                    fontSize: '12px',
                    fontFamily: "'Nunito', sans-serif"
                },
                y: {
                    formatter: value => '$' + value.toLocaleString(undefined, { minimumFractionDigits: 2 })
                }
            }
        };

        const chart = new ApexCharts(container, options);
        chart.render();
    } catch (error) {
        console.error("Error rendering chart:", error);
        container.innerHTML = '<div class="alert alert-danger">Failed to render chart: ' + error.message + '</div>';
    }
}
function renderMonthlySummary(data) {
    const tbody = document.getElementById('monthly-summary');
    if (!tbody) {
        console.error("Monthly summary table body not found");
        return;
    }

    tbody.innerHTML = ''; // Clear previous rows

    // Get the last 6 months of data (or all if less than 6)
    const recentData = [...data].slice(-6);

    // Reverse the data so most recent month is on top
    recentData.reverse().forEach(item => {
        const netValue = parseFloat(item.net || 0);
        const netClass = netValue > 0 ? 'text-success' : (netValue < 0 ? 'text-danger' : 'text-muted');
        const trendIcon = netValue > 0 ? 'bi-arrow-up' : (netValue < 0 ? 'bi-arrow-down' : 'bi-dash');
        const trendClass = netValue > 0 ? 'text-success' : (netValue < 0 ? 'text-danger' : 'text-muted');

        const tr = document.createElement('tr');

        // Month cell
        const tdMonth = document.createElement('td');
        tdMonth.className = 'text-center';
        tdMonth.textContent = item.month;
        tr.appendChild(tdMonth);

        // Net cell
        const tdNet = document.createElement('td');
        tdNet.className = `${netClass} text-center`;
        tdNet.textContent = formatCurrency(item.net);
        tr.appendChild(tdNet);

        // Trend cell with icon
        const tdTrend = document.createElement('td');
        tdTrend.className = 'text-center';
        
        const icon = document.createElement('i');
        icon.className = `bi ${trendIcon} ${trendClass}`;
        tdTrend.appendChild(icon);
        
        tr.appendChild(tdTrend);

        // Append the row to tbody
        tbody.appendChild(tr);
    });
}
function renderMonthlyBreakdown(data) {
    const tbody = document.getElementById('monthly-breakdown');
    if (!tbody) {
        console.error("Monthly breakdown table body not found");
        return;
    }
    
    tbody.innerHTML = ''; // Clear previous rows

    data.forEach(item => {
        const netValue = parseFloat(item.net || 0);
        const netClass = netValue > 0 ? 'text-success' : (netValue < 0 ? 'text-danger' : 'text-muted');

        // Create row and cells
        const tr = document.createElement('tr');

        // Month cell with link and invoice count badge
        const tdMonth = document.createElement('td');
        tdMonth.className = 'text-center';

        // Create the month link
        const link = document.createElement('a');
        link.href = `/invoices/month/${item.month}`;
        link.className = 'text-decoration-none fw-bold';
        link.textContent = item.month;

        tdMonth.appendChild(link);

        // Check if invoice_count exists and is greater than 0
        if (item.invoice_count !== undefined && item.invoice_count > 0) {
            const badge = document.createElement('span');
            badge.className = 'badge bg-light text-dark ms-2';
            // Use the actual invoice_count value from the data
            const invoiceText = item.invoice_count === 1 ? 'invoice' : 'invoices';
            badge.textContent = `${item.invoice_count} ${invoiceText}`;
            tdMonth.appendChild(badge);
        }

        tr.appendChild(tdMonth);

        // Revenue cell
        const tdRevenue = document.createElement('td');
        tdRevenue.className = 'text-primary text-end';
        tdRevenue.textContent = formatCurrency(item.revenue);
        tr.appendChild(tdRevenue);

        // Total expenses cell
        const tdExpenses = document.createElement('td');
        tdExpenses.className = 'text-danger text-end';
        tdExpenses.textContent = formatCurrency(item.total_expenses);
        tr.appendChild(tdExpenses);

        // Net cell
        const tdNet = document.createElement('td');
        tdNet.className = `${netClass} text-end fw-bold`;
        tdNet.textContent = formatCurrency(item.net);
        tr.appendChild(tdNet);

        // Append the row to tbody
        tbody.appendChild(tr);
    });
}

// Function to export table data to CSV
function exportTableToCSV() {
    const rows = [['Month', 'Revenue ($)', 'Expenses ($)', 'Net ($)']];
    document.querySelectorAll('#monthly-breakdown tr').forEach(tr => {
        const row = Array.from(tr.querySelectorAll('td')).map(td => td.textContent.trim());
        if (row.length) rows.push(row);
    });

    const csv = rows.map(r => r.join(',')).join('\n');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    
    const link = document.createElement('a');
    link.setAttribute('href', url);
    link.setAttribute('download', `financial_report_${document.getElementById('yearFilter').value}.csv`);
    link.style.display = 'none';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
document.addEventListener('DOMContentLoaded', function() {
    fetchRevenueData();
});
</script>
@endpush

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<style>
    /* Custom Styles */
    .border-left-primary {
        border-left: 0.25rem solid #4e73df !important;
    }
    .border-left-success {
        border-left: 0.25rem solid #1cc88a !important;
    }
    .border-left-danger {
        border-left: 0.25rem solid #e74a3b !important;
    }
    .card {
        transition: transform 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    .text-gray-300 {
        color: #dddfeb !important;
    }
    .text-gray-800 {
        color: #5a5c69 !important;
    }
    .table-striped>tbody>tr:nth-of-type(odd) {
        background-color: rgba(0, 0, 0, 0.02);
    }
    .table-hover tbody tr:hover {
        background-color: rgba(78, 115, 223, 0.05);
    }
    /* Print styles */
    @media print {
        .btn-group, .btn {
            display: none !important;
        }
    }
</style>
@endpush
@endsection