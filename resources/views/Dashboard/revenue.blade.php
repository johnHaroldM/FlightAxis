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
                            <div class="h4 mb-0 font-weight-bold text-gray-800" id="total-revenue">₱0</div>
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
                            <div class="h4 mb-0 font-weight-bold text-gray-800" id="total-expenses">₱0</div>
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
                            <div class="h4 mb-0 font-weight-bold text-gray-800" id="total-net">₱0</div>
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

        document.getElementById('revenue-chart-container').innerHTML = `
            <div class="d-flex justify-content-center align-items-center h-100">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        `;

        fetch(`/dashboard/revenue-data?year=${selectedYear}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            renderRevenueChart(data);  
            renderMonthlyBreakdown(data); 
            renderMonthlySummary(data);
        })
        .catch(error => {
            document.getElementById('revenue-chart-container').innerHTML = 
                '<div class="d-flex justify-content-center align-items-center h-100">' +
                '<p class="text-muted">Failed to load revenue data: ' + error.message + '</p>' +
                '</div>';
        });
    }

    function renderRevenueChart(data) {
        const months = data.map(item => item.month);
        const revenue = data.map(item => item.revenue);
        const expenses = data.map(item => item.expenses);
        const net = data.map(item => item.net);

        // Calculate totals
        const sum = arr => arr.reduce((acc, val) => acc + val, 0);
        document.getElementById('total-revenue').textContent = '$' + sum(revenue).toLocaleString();
        document.getElementById('total-expenses').textContent = '$' + sum(expenses).toLocaleString();
        document.getElementById('total-net').textContent = '$' + sum(net).toLocaleString();

        document.getElementById('revenue-chart-container').innerHTML = '';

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
                    formatter: value => '₱' + value.toLocaleString()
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
                    formatter: value => '₱' + value.toLocaleString(undefined, { minimumFractionDigits: 2 })
                }
            }
        };

        const chart = new ApexCharts(document.getElementById('revenue-chart-container'), options);
        chart.render();
    }

    function renderMonthlyBreakdown(data) {
        const tbody = document.getElementById('monthly-breakdown');
        tbody.innerHTML = ''; // Clear previous rows

        data.forEach(item => {
            const netClass = item.net > 0 ? 'text-success' : (item.net < 0 ? 'text-danger' : 'text-muted');

            // Create a clickable link for the month
            const monthLink = `<a href="/invoices/month/${item.month}" class="text-decoration-none fw-bold">${item.month}</a>`;

            const row = `
                <tr>
                    <td class="text-center">${monthLink}</td>
                    <td class="text-primary text-end">$${item.revenue.toLocaleString()}</td>
                    <td class="text-danger text-end">$${item.expenses.toLocaleString()}</td>
                    <td class="${netClass} text-end fw-bold">$${item.net.toLocaleString()}</td>
                </tr>
            `;
            tbody.innerHTML += row; // Append the row
        });
    }
    
    function renderMonthlySummary(data) {
        const tbody = document.getElementById('monthly-summary');
        tbody.innerHTML = ''; // Clear previous rows
        
        // Only show the last 6 months or all if less than 6
        const recentMonths = data.slice(-6);
        
        recentMonths.forEach((item, index) => {
            const netClass = item.net > 0 ? 'text-success' : (item.net < 0 ? 'text-danger' : 'text-muted');
            const prevMonth = index > 0 ? recentMonths[index-1].net : 0;
            
            // Create trend indicator
            let trendIcon = '';
            if (index > 0) {
                if (item.net > prevMonth) {
                    trendIcon = '<i class="bi bi-arrow-up-circle-fill text-success"></i>';
                } else if (item.net < prevMonth) {
                    trendIcon = '<i class="bi bi-arrow-down-circle-fill text-danger"></i>';
                } else {
                    trendIcon = '<i class="bi bi-dash-circle-fill text-muted"></i>';
                }
            }
            
            const row = `
                <tr>
                    <td class="text-center fw-bold">
                        <a href="/invoices/month/${item.month}" class="text-decoration-none">${item.month}</a>
                    </td>
                    <td class="${netClass} text-end">$${item.net.toLocaleString()}</td>
                    <td class="text-center">${trendIcon}</td>
                </tr>
            `;
            tbody.innerHTML += row;
        });
    }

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