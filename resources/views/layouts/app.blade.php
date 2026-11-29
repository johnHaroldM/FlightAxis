<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="base-url" content="{{ url('/') }}">
    <title>Flight Axis</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">
@stack('styles')
    <style>
     /*
 * FlightAxis Dashboard Layout CSS
 * Organized and cleaned version
 */

/* ========== VARIABLES ========== */
/*
 * FlightAxis Dashboard Layout CSS
 * Modified version with blue sidebar
 */

/* ========== VARIABLES ========== */
:root {
    --primary-blue: #0d6efd;
    --secondary-blue: #0a58ca;
    --dark-blue: #003366;
    --sidebar-blue: #1a4b8c; /* New sidebar blue color */
    --sidebar-hover: #2a5fa0; /* Lighter blue for hover states */
    --sidebar-active: #3575b8; /* Even lighter blue for active states */
    --sidebar-text: #e6f2ff; /* Light text for sidebar */
    --white: #ffffff;
    --light-gray: #f8f9fa;
    --border-gray: #dee2e6;
    --text-gray: #6c757d;
    --dark-text: #495057;

    --sidebar-width: 250px;
    --sidebar-collapsed-width: 60px;
    --header-height: 60px;

    --border-radius: 8px;
    --box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    --hover-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    --transition-speed: 0.3s;
}

/* ========== BASE STYLES ========== */
body {
    font-family: 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
    background-color: #f5f8fb;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    margin: 0;
    padding: 0;
}

/* ========== HEADER STYLES ========== */
.main-header {
    height: 90px; /* Increased header height */
    background: white;
    box-shadow: 0 1px 5px rgba(30, 60, 114, 0.2),
            0 3px 10px rgba(42, 82, 152, 0.1);
    padding: 0;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1030;
    display: flex;
    align-items: center;
    justify-content: center;
}

.header-logo {
    height: 75px; /* Increased logo size to fit the larger header */
    width: auto;
    max-width: 250px; /* Optional: adjust max width as needed */
}

.header-brand {
    transition: width var(--transition-speed);
    position: relative;
    overflow: hidden;
    z-index: 1040;
}

.header-brand a {
    color: white;
    text-decoration: none;
    font-weight: 700;
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    white-space: nowrap;
}

.header-brand a i {
    margin-right: 10px;
    font-size: 1.8rem;
}

.header-content {
    flex: 1;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 1.5rem;
}

.header-actions {
    display: flex;
    align-items: center;
}

.user-profile {
    display: flex;
    align-items: center;
    margin-left: 20px;
    cursor: pointer;
    color: white;
}

.user-info {
    margin-left: 10px;
}

/* Header toggle button */
.sidebar-toggle-btn {
    background: transparent;
    border: none;
    color: #2a5298;
    font-size: 1.2rem;
    cursor: pointer;
    height: var(--header-height);
    width: 40px;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background-color var(--transition-speed);
    position: relative;
    z-index: 1050;
    margin-left: 10px;
}

.sidebar-toggle-btn:hover {
    background-color: rgba(255, 255, 255, 0.2);
}

.sidebar-toggle-btn:focus {
    outline: none;
}

/* ========== SIDEBAR STYLES - BLUE THEME ========== */
.sidebar {
    width: var(--sidebar-width);
    background-color: var(--sidebar-blue); /* Blue sidebar background */
    box-shadow: var(--box-shadow);
    position: fixed;
    left: 0;
    bottom: 0;
    z-index: 1040;
    transition: width var(--transition-speed), transform var(--transition-speed);
    overflow-x: hidden;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    height: 100vh;
    color: var(--sidebar-text); /* Light text for sidebar */
}

/* Sidebar user section */
.sidebar-user {
    padding: 15px 15px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1); /* Subtle border */
    display: flex;
    justify-content: flex-start;
    background-color: rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 0;
    z-index: 1025;
}

.sidebar.collapsed .sticky-logout {
    width: var(--sidebar-collapsed-width);
}

.user-details {
    overflow: hidden;
    text-align: left;
    padding-left: 20px;
}

.sidebar-user-icon {
    font-size: 1.5rem;
    color: var(--white);
}

.user-name {
    color: var(--white); /* White text for better contrast */
    font-weight: 600;
    font-size: 16px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-bottom: 2px;
}

.user-email, .user-role {
    color: rgba(255, 255, 255, 0.8); /* Slightly transparent white */
    font-size: 13px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.2;
}

.user-role {
    font-style: italic;
    margin-top: 1px;
}

/* Sidebar navigation */
.sidebar-menu {
    list-style: none;
    margin: 0;
    padding: 0;
    flex: 1;
    overflow-y: auto;
    padding-bottom: 70px; /* Space for sticky logout */
}
/* Hide scrollbar by default */
.sidebar-menu {
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* IE 10+ */
}

/* Hide WebKit scrollbar initially */
.sidebar-menu::-webkit-scrollbar {
    display: none;
}

/* Show and style scrollbar on hover */
.sidebar-menu:hover {
    scrollbar-width: thin;
    scrollbar-color: var(--sidebar-blue) transparent;
}

.sidebar-menu:hover::-webkit-scrollbar {
    display: block;
    width: 8px;
}

.sidebar-menu:hover::-webkit-scrollbar-track {
    background: transparent;
    border-radius: 10px;
}

.sidebar-menu:hover::-webkit-scrollbar-thumb {
    background-color: var(--sidebar-blue);
    border-radius: 10px;
}

.sidebar-menu:hover::-webkit-scrollbar-thumb:hover {
    background-color: rgba(0, 123, 255, 0.8); /* fallback tint if desired */
}

.sidebar-item {
    margin-bottom: 5px;
}

.sidebar-link {
    display: flex;
    align-items: center;
    padding: 0.8rem 1.5rem;
    color: var(--sidebar-text); /* Light text */
    text-decoration: none;
    font-weight: 500;
    transition: all var(--transition-speed);
    border-left: 3px solid transparent;
}

.sidebar-link:hover {
    background-color: var(--sidebar-hover); /* Lighten when hovered */
    color: var(--white);
    border-left-color: var(--white);
}

.sidebar-link.active {
    background-color: var(--sidebar-active); /* Even lighter when active */
    color: var(--white);
    border-left-color: var(--white);
}

.sidebar-link i {
    width: 20px;
    margin-right: 10px;
    font-size: 1.1rem;
}

.sidebar-heading {
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: rgba(255, 255, 255, 0.5); /* Semi-transparent white */
    font-weight: 600;
    padding: 1rem 1.5rem 0.5rem;
}

.sticky-logout {
    position: fixed;
    bottom: 0;
    width: var(--sidebar-width);
    background-color: var(--sidebar-blue); /* Darker than sidebar */
    padding: 10px 0;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    margin-bottom: 0;
    z-index: 1030;
    transition: width var(--transition-speed);
}

/* ========== MAIN CONTENT ========== */
.main-content {
    margin-left: var(--sidebar-width);
    margin-top: var(--header-height);
    padding: 2rem;
    min-height: calc(100vh - var(--header-height));
    transition: margin-left var(--transition-speed);
}

.content-wrapper {
    background-color: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    padding: 2rem;
}

.page-title {
    color: var(--dark-blue);
    font-weight: 700;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid var(--light-blue);
}

/* ========== COLLAPSED SIDEBAR STYLES ========== */
.sidebar.collapsed {
    width: var(--sidebar-collapsed-width);
}

.main-content.expanded {
    margin-left: var(--sidebar-collapsed-width);
}

.sidebar.collapsed .sidebar-item span,
.sidebar.collapsed .sidebar-heading,
.sidebar.collapsed .user-email,
.sidebar.collapsed .user-role {
    display: none;
}

.sidebar.collapsed .user-name {
    width: 100%;
    text-align: center;
    font-size: 0.75rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.sidebar.collapsed .sidebar-link {
    padding: 0.8rem 0;
    display: flex;
    justify-content: center;
}

.sidebar.collapsed .sidebar-link i {
    margin-right: 0;
    font-size: 1.2rem;
}

.sidebar.collapsed .sidebar-user {
    padding: 10px 5px;
}

.sidebar.collapsed .sticky-logout {
    width: var(--sidebar-collapsed-width);
}

.sidebar.collapsed .sidebar-user .user-info {
    display: none;
}

.sidebar.collapsed .sidebar-user .sidebar-user-icon {
    display: block;
}

.sidebar .sidebar-user-icon {
    display: none;
}

/* ========== ALERT STYLES ========== */
.alert {
    border-radius: 6px;
    border-left: 4px solid;
    padding: 1rem 1.5rem;
    margin-bottom: 1rem;
}

.alert-success {
    background-color: #e8f5e9;
    border-left-color: #4caf50;
    color: #2e7d32;
}

.alert-danger {
    background-color: #ffebee;
    border-left-color: #f44336;
    color: #c62828;
}

/* ========== COMPONENT STYLES ========== */
/* Buttons */
.btn-primary {
    background-color: var(--primary-blue);
    border-color: var(--primary-blue);
}

.btn-primary:hover {
    background-color: var(--secondary-blue);
    border-color: var(--secondary-blue);
}

/* Cards */
.card {
    border: none;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    transition: transform var(--transition-speed), box-shadow var(--transition-speed);
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: var(--hover-shadow);
}

.card-header {
    background-color: var(--white);
    border-bottom: 1px solid var(--border-gray);
    padding: 1rem 1.5rem;
    font-weight: 600;
    color: var(--dark-blue);
}

/* Forms */
.form-control, .form-select {
    border-radius: 6px;
    padding: 0.6rem 1rem;
    border: 1px solid var(--border-gray);
}

.form-control:focus, .form-select:focus {
    border-color: var(--primary-blue);
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
}

.form-label {
    font-weight: 500;
    color: var(--dark-blue);
}

/* Tables */
table {
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--box-shadow);
}

thead {
    background-color: var(--light-blue);
}

th {
    color: var(--dark-blue);
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
}

.table-striped tbody tr:nth-of-type(odd) {
    background-color: rgba(0, 123, 255, 0.03);
}

.badge {
    padding: 0.5em 0.8em;
    font-weight: 500;
    letter-spacing: 0.5px;
}

/* Dashboard widgets */
.stats-widget {
    background-color: var(--white);
    border-radius: var(--border-radius);
    padding: 1.5rem;
    box-shadow: var(--box-shadow);
    transition: transform var(--transition-speed);
}

.stats-widget:hover {
    transform: translateY(-5px);
}

.stats-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin-bottom: 1rem;
}

.stats-icon.blue {
    background-color: var(--light-blue);
    color: var(--primary-blue);
}

.stats-amount {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--dark-blue);
}

.stats-label {
    color: var(--text-gray);
    font-size: 0.9rem;
    margin-top: 0.25rem;
}

/* Loading spinner */
.loading-spinner {
    width: 3rem;
    height: 3rem;
}

/* User dropdown */
#userDropdown {
    text-decoration: none;
    color: white;
}

#userDropdown:hover {
    color: #f0f0f0;
}

/* ========== RESPONSIVE STYLES ========== */
@media (max-width: 992px) {
    .sidebar {
        transform: translateX(-100%);
    }

    .sidebar.show {
        transform: translateX(0);
        width: var(--sidebar-width) !important;
    }

    .main-content {
        margin-left: 0;
        padding: 1.5rem;
    }

    .sidebar-toggle {
        display: flex;
    }

    .header-search {
        display: none;
    }

    .sidebar.collapsed {
        transform: translateX(-100%);
    }

    .sidebar-toggle-btn {
        display: flex;
    }

    .sidebar.collapsed .sticky-logout {
        width: var(--sidebar-width);
    }
}

/* Default sidebar state (expanded) */
.sidebar-link span {
    display: inline;
    transition: opacity 0.2s ease;
}

/* Collapsed sidebar hides the text by default */
.sidebar.collapsed .sidebar-link span {
    display: none;
    position: absolute;
    left: 60px; /* adjust depending on sidebar width */
    background-color: var(--sidebar-blue);
    color: white;
    padding: 4px 10px;
    border-radius: 4px;
    white-space: nowrap;
    box-shadow: 0 0 5px rgba(0,0,0,0.2);
    z-index: 999;
}

/* Show span when hovered */
.sidebar.collapsed .sidebar-link.hovered span {
    display: inline-block;
}
.sidebar-tooltip {
    position: absolute;
    background-color: #fff; /* White background */
    color: var(--sidebar-blue); /* Blue text */
    padding: 6px 10px;
    border-radius: 4px;
    font-size: 14px;
    white-space: nowrap;
    z-index: 1060;
    pointer-events: none;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
    transition: opacity 0.2s ease;
    border: 1px solid var(--sidebar-blue); /* Optional: add border for better visibility */
}
.user-info a {
    color: inherit; /* Inherit color from the parent element */
    text-decoration: none; /* Remove underline */
}

.user-info a:hover {
    text-decoration: none; /* Remove underline on hover as well */
}
 .floating-progress {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
            min-width: 320px;
            max-width: 400px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            border: none;
            border-radius: 12px;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            animation: slideInRight 0.3s ease-out;
        }

        .floating-progress .card-header {
            background: rgba(248, 249, 250, 0.8);
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 12px 12px 0 0;
            padding: 12px 16px;
        }

        .floating-progress .card-header h5 {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 600;
            color: #495057;
        }

        .floating-progress .card-body {
            padding: 16px;
        }

        .floating-progress .progress {
            height: 8px;
            border-radius: 4px;
            background-color: rgba(0, 0, 0, 0.1);
            margin-bottom: 12px;
        }

        .floating-progress .progress-bar {
            border-radius: 4px;
            background: linear-gradient(45deg, #007bff, #0056b3);
            transition: width 0.3s ease;
        }

        .floating-progress .badge {
            font-size: 0.75rem;
            font-weight: 500;
        }

        .floating-progress .alert {
            border-radius: 8px;
            border: none;
            box-shadow: none;
        }

        .floating-progress .alert-success {
            background-color: rgba(25, 135, 84, 0.1);
            color: #155724;
        }

        .floating-progress .alert-danger {
            background-color: rgba(220, 53, 69, 0.1);
            color: #721c24;
        }

        .floating-progress .alert-warning {
            background-color: rgba(255, 193, 7, 0.1);
            color: #856404;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @media (max-width: 576px) {
            .floating-progress {
                top: 10px;
                right: 10px;
                left: 10px;
                min-width: auto;
                max-width: none;
            }
        }

        /* Dark mode support */
        @media (prefers-color-scheme: dark) {
            .floating-progress {
                background: rgba(33, 37, 41, 0.95);
                color: #f8f9fa;
            }

            .floating-progress .card-header {
                background: rgba(52, 58, 64, 0.8);
                border-bottom-color: rgba(255, 255, 255, 0.1);
            }

            .floating-progress .card-header h5 {
                color: #f8f9fa;
            }

            .floating-progress .progress {
                background-color: rgba(255, 255, 255, 0.1);
            }
        }


    </style>
    @yield('styles')
    <script>
        // Escape text (client names, item descriptions, …) before putting it into HTML built in JavaScript.
        window.escapeHtml = function (value) {
            return String(value ?? '').replace(/[&<>"']/g, function (ch) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch];
            });
        };
    </script>
</head>
<body>

<!-- Header -->
<header class="main-header">
    <!-- Toggle will be injected here -->
    <div class="header-left d-flex align-items-center position-absolute start-0 top-50 translate-middle-y ms-3">
        <!-- JS inserts the toggle here -->
    </div>

    <!-- Brand centered with logo -->
    <div class="header-brand mx-auto text-center">
        <a href="{{ url('/dashboard') }}" class="d-flex align-items-center justify-content-center gap-2 text-decoration-none">
            <img src="{{ asset('img/FlightAxis11.PNG') }}" alt="Logo" class="header-logo">
            <span class="fw-bold"></span>
        </a>
    </div>
</header>

    <!-- Sidebar -->
    <aside class="sidebar">
        <!-- User info section at the top of sidebar -->
        <div class="sidebar-user">
            <div class="user-details">
                <i class="fas fa-user-circle sidebar-user-icon" data-label="Profile"></i> <!-- Just the icon initially -->
                <div class="user-info">
    <div class="user-name">
        <a href="{{ route('profile.edit') }}" class="user-name-link">{{ Str::title(Auth::user()->name ?? 'John Doe') }}</a>
    </div>
    <div class="user-email">
        <a href="{{ route('profile.edit') }}" class="user-email-link">{{ Auth::user()->email ?? 'user@example.com' }}</a>
    </div>
    @if(Auth::user() && Auth::user()->role)
        <div class="user-role">
            <a href="{{ route('profile.edit') }}" class="user-role-link">{{ Auth::user()->role->name }}</a>
        </div>
    @else
        <div class="user-role">
            <a href="{{ route('profile.edit') }}" class="user-role-link">User</a>
        </div>
    @endif
</div>

            </div>
        </div>

        <ul class="sidebar-menu">
            <li class="sidebar-heading">Invoice Management</li>

            <li class="sidebar-item" >
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt" data-label="Dashboard"></i>
                    <span>Dashboard</span>
                </a>
            </li>

          <li class="sidebar-item">
                <a href="{{ route('invoices.index') }}" class="sidebar-link {{ request()->routeIs('invoices.index') ? 'active' : '' }}">
                    <i class="fas fa-file-invoice" data-label="Invoice"></i>
                    <span>Invoices</span>
                </a>
            </li>
            
            <li class="sidebar-item">
                <a href="{{ url('/import-csv') }}" class="sidebar-link {{ request()->is('import-csv') ? 'active' : '' }}">
                    <i class="fas fa-file-upload" data-label="Upload"></i>
                    <span>Import CSV</span>
                </a>
            </li>

            {{-- Admin-only section --}}
            @if (Auth::user() && Auth::user()->role_id == 1)
            <li class="sidebar-heading">Admin Panel</li>

            @if(userHasPermission('view-clients'))
            <li class="sidebar-item">
                <a href="{{ route('clients.index') }}" class="sidebar-link {{ request()->routeIs('clients.*') ? 'active' : '' }}">
                    <i class="fas fa-users" data-label="Clients"></i>
                    <span>Clients</span>
                </a>
            </li>
            @endif

            @if(userHasPermission('dev_mode'))
            <li class="sidebar-item">
                <a href="{{ url('/admin/permissions') }}" class="sidebar-link {{ request()->is('admin/permissions*') ? 'active' : '' }}">
                    <i class="fas fa-key" data-label="Permissions"></i>
                    <span>Permissions</span>
                </a>
            </li>
            @endif

            @if(userHasPermission('manage_users'))
            <li class="sidebar-item">
                <a href="{{ url('/admin/roles') }}" class="sidebar-link {{ request()->is('admin/roles*') ? 'active' : '' }}">
                    <i class="fas fa-user-tag" data-label="Roles"></i>
                    <span>Roles</span>
                </a>
            </li>
            @endif

            @if(userHasPermission('manage_users'))
            <li class="sidebar-item">
                <a href="{{ url('/tasks/index') }}" class="sidebar-link {{ request()->is('tasks*') ? 'active' : '' }}">
                    <i class="fas fa-tasks" data-label="Tasks"></i>
                    <span>Tasks</span>
                </a>
            </li>
            @endif

            @if(userHasPermission('manage_users'))
            <li class="sidebar-item">
                <a href="{{ route('bank-accounts.index') }}" class="sidebar-link {{ request()->routeIs('bank-accounts.*') ? 'active' : '' }}">
                    <i class="fas fa-university"  data-label="Bank"></i>
                    <span>Bank Accounts</span>
                </a>
            </li>
            @endif
            @if(userHasPermission('manage_users'))
            <li class="sidebar-item">
                <a href="{{ route('company-addresses.index') }}" class="sidebar-link {{ request()->routeIs('company-addresses.*') ? 'active' : '' }}">
                    <i class="fas fa-building"  data-label="Addresses"></i>
                    <span>Company Addresses</span>
                </a>
            </li>
            @endif
            @if(userHasPermission('manage_users'))
                <li class="sidebar-item">
                    <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="fas fa-users-cog" data-label="Manage Users"></i>
                        <span>Manage Users</span>
                    </a>
                </li>
            @endif
            @if(userHasPermission('manage_users'))
            <li class="sidebar-item">
                <a href="{{ route('expenses.index') }}" class="sidebar-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                    <i class="fas fa-money-bill-wave" data-label="Expense"></i>
                    <span>Manage Expenses</span>
                </a>
            </li>
            @endif
                @if(userHasPermission('manage_users'))
                <li class="sidebar-item">
                    <a href="{{ route('invoice-series.index') }}" class="sidebar-link {{ request()->routeIs('invoice-series.*') ? 'active' : '' }}">
                        <i class="fas fa-file-invoice" data-label="Invoice Series"></i>
                        <span>Manage Invoice Series</span>
                    </a>
                </li>
            @endif

            @endif

            <li class="sidebar-item sticky-logout">
                <a href="#" class="sidebar-link {{ request()->is('logout') ? 'active' : '' }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </li>

        </ul>
    </aside>

    <!-- Toggle Button for Mobile -->
    <div class="sidebar-toggle">
        <i class="fas fa-bars"></i>
    </div>

    <!-- Main Content -->
    <div class="main-content">

        <div class="content-wrapper">



            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

@php
    // Keep import ID in session across different routes
    if (session('import_id') && !session('import_complete')) {
        session(['import_id' => session('import_id')]);
    }
@endphp
<div class="card floating-progress" id="import-progress-container" style="display: none;">
        <div class="card-header">
            <h5>Import Progress <span id="import-status-badge" class="badge bg-secondary">Queued</span></h5>
        </div>
        <div class="card-body">
            <div class="progress">
                <div id="import-progress-bar" class="progress-bar" role="progressbar"
                     style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                </div>
            </div>
            <div id="import-progress-text" class="text-muted small">Preparing import...</div>
        </div>
    </div>


            @yield('content')
        </div>
    </div>
<!-- 7. HTML Template for Progress Tracking -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
     function startImportTracking(importId) {
    if (!importId) return;

    const interval = setInterval(() => {
        fetch(`/import/status/${importId}`)
            .then(response => response.json())
            .then(data => {
                // Update progress bar
                console.log(data.status, data.progress_percentage);
                // Stop polling if completed or failed
                if (['completed', 'failed'].includes(data.status)) {
                    clearInterval(interval);
                }
            });
    }, 3000);
}
 class PersistentImportProgressTracker {
    constructor(importId) {
        this.importId = importId;
        this.progressInterval = null;
        this.progressBar = document.getElementById('import-progress-bar');
        this.progressText = document.getElementById('import-progress-text');
        this.progressContainer = document.getElementById('import-progress-container');
        this.resultContainer = document.getElementById('import-result-container');
        this.storageKey = `import_progress_${importId}`;
        this.retryCount = 0;
        this.maxRetries = 3;
        this.isDestroyed = false;
        this.hideTimeout = null;

        // Bind methods to preserve context
        this.checkProgress = this.checkProgress.bind(this);
        this.handleVisibilityChange = this.handleVisibilityChange.bind(this);
        this.handleBeforeUnload = this.handleBeforeUnload.bind(this);

        // Listen for page visibility changes
        document.addEventListener('visibilitychange', this.handleVisibilityChange);
        window.addEventListener('beforeunload', this.handleBeforeUnload);

        // Mark this import as active in storage
        this.markAsActive();

        // Restore previous state if available
        this.restoreState();

        // Start tracking
        this.startTracking();
    }

    // Mark import as active in storage
    markAsActive() {
        try {
            const activeImports = JSON.parse(localStorage.getItem('active_imports') || '[]');
            if (!activeImports.includes(this.importId)) {
                activeImports.push(this.importId);
                localStorage.setItem('active_imports', JSON.stringify(activeImports));
            }
        } catch (error) {
            console.warn('Could not mark import as active:', error);
        }
    }

    // Remove import from active list
    markAsInactive() {
        try {
            const activeImports = JSON.parse(localStorage.getItem('active_imports') || '[]');
            const filteredImports = activeImports.filter(id => id !== this.importId);
            localStorage.setItem('active_imports', JSON.stringify(filteredImports));
        } catch (error) {
            console.warn('Could not mark import as inactive:', error);
        }
    }

    // Save current state to both session and local storage
    saveState(data) {
        try {
            const state = {
                progress_percentage: data.progress_percentage || 0,
                status: data.status,
                current_message: data.current_message,
                success_count: data.success_count || 0,
                error_count: data.error_count || 0,
                timestamp: Date.now(),
                isComplete: data.status === 'completed' || data.status === 'failed',
                filename: data.filename,
                duration: data.duration,
                sheet_results: data.sheet_results,
                errors: data.errors
            };

            // Store in both session and local storage for maximum persistence
            sessionStorage.setItem(this.storageKey, JSON.stringify(state));
            localStorage.setItem(this.storageKey, JSON.stringify(state));

            // Also store in a global variable as backup
            window.importProgressState = window.importProgressState || {};
            window.importProgressState[this.importId] = state;

        } catch (error) {
            console.warn('Could not save progress state:', error);
        }
    }

    // Restore state from storage (try multiple sources)
    restoreState() {
        try {
            let savedState = null;

            // Try to get from sessionStorage first
            const sessionData = sessionStorage.getItem(this.storageKey);
            if (sessionData) {
                savedState = JSON.parse(sessionData);
            }

            // Fallback to localStorage
            if (!savedState) {
                const localData = localStorage.getItem(this.storageKey);
                if (localData) {
                    savedState = JSON.parse(localData);
                }
            }

            // Fallback to global variable
            if (!savedState && window.importProgressState && window.importProgressState[this.importId]) {
                savedState = window.importProgressState[this.importId];
            }

            if (savedState) {
                // Check if state is not too old (max 2 hours for localStorage, 1 hour for others)
                const maxAge = savedState.timestamp && localStorage.getItem(this.storageKey) ?
                    2 * 60 * 60 * 1000 : 60 * 60 * 1000; // 2 hours vs 1 hour

                if (Date.now() - savedState.timestamp < maxAge) {
                    console.log('Restoring import progress state:', savedState);

                    // Restore the UI state
                    this.updateProgressUI(savedState);

                    // If import was already complete, show brief completion message then hide
                    if (savedState.isComplete) {
                        this.showCompletionMessage(savedState);
                        this.scheduleHide(3000); // Hide after 3 seconds
                        return true; // Don't start polling
                    }

                    return false; // Continue polling
                } else {
                    console.log('Saved state is too old, clearing...');
                    this.clearState();
                }
            }
        } catch (error) {
            console.warn('Could not restore progress state:', error);
        }

        return false; // Start fresh
    }

    // Clear saved state from all storage locations
    clearState() {
        try {
            sessionStorage.removeItem(this.storageKey);
            localStorage.removeItem(this.storageKey);
            if (window.importProgressState) {
                delete window.importProgressState[this.importId];
            }
            this.markAsInactive();
        } catch (error) {
            console.warn('Could not clear progress state:', error);
        }
    }

    startTracking() {
        // Show progress container with floating style
        this.progressContainer.style.display = 'block';
        this.progressContainer.style.opacity = '1';
        this.progressContainer.classList.add('floating-progress');

        // Clear any existing interval
        if (this.progressInterval) {
            clearInterval(this.progressInterval);
        }

        // Check if we should restore state instead of starting fresh
        if (this.restoreState()) {
            return; // State was restored and import is complete
        }

        // Start immediate check, then set interval
        this.checkProgress();
        this.progressInterval = setInterval(this.checkProgress, 2000);
    }

    handleVisibilityChange() {
        if (this.isDestroyed) return;

        if (document.hidden) {
            // Page is hidden, reduce frequency to save resources
            if (this.progressInterval) {
                clearInterval(this.progressInterval);
                this.progressInterval = setInterval(this.checkProgress, 5000);
            }
        } else {
            // Page is visible again, resume normal tracking
            if (this.progressInterval) {
                clearInterval(this.progressInterval);
                this.progressInterval = setInterval(this.checkProgress, 2000);
            }
        }
    }

    handleBeforeUnload() {
        // Save current state before page unloads
        if (this.progressBar) {
            const currentProgress = parseInt(this.progressBar.getAttribute('aria-valuenow')) || 0;
            const currentText = this.progressText ? this.progressText.textContent : 'Processing...';

            // Save minimal state
            try {
                const state = {
                    progress_percentage: currentProgress,
                    status: 'processing',
                    current_message: currentText,
                    timestamp: Date.now(),
                    isComplete: false
                };
                localStorage.setItem(this.storageKey, JSON.stringify(state));
            } catch (error) {
                console.warn('Could not save state on page unload:', error);
            }
        }
    }

    async checkProgress() {
        if (this.isDestroyed) return;

        try {
            const response = await fetch(`/import-progress/${this.importId}`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }

            const data = await response.json();

            // Reset retry count on successful request
            this.retryCount = 0;

            // Save state before updating UI
            this.saveState(data);

            // Update progress display
            this.updateProgressUI(data);

            // Check if import is finished
            if (data.status === 'completed' || data.status === 'failed') {
                this.stopTracking();
                this.showCompletionMessage(data);

                // Auto-hide after completion
                const hideDelay = data.status === 'completed' ? 5000 : 8000; // 5s for success, 8s for failure
                this.scheduleHide(hideDelay);
            }

        } catch (error) {
            console.error('Error checking progress:', error);
            this.handleError(error);
        }
    }

    updateProgressUI(data) {
        if (this.isDestroyed) return;

        // Ensure progress never goes backwards
        const currentProgress = parseInt(this.progressBar?.getAttribute('aria-valuenow')) || 0;
        const newProgress = Math.max(currentProgress, data.progress_percentage || 0);

        // Update progress bar with smooth transition
        if (this.progressBar) {
            this.progressBar.style.width = newProgress + '%';
            this.progressBar.setAttribute('aria-valuenow', newProgress);

            // Add smooth transition if not already present
            if (!this.progressBar.style.transition) {
                this.progressBar.style.transition = 'width 0.3s ease';
            }
        }

        // Update progress text
        if (this.progressText) {
            this.progressText.textContent = data.current_message || 'Processing...';
        }

        // Update status badge
        const statusBadge = document.getElementById('import-status-badge');
        if (statusBadge) {
            const statusText = data.status ? data.status.charAt(0).toUpperCase() + data.status.slice(1) : 'Processing';
            statusBadge.textContent = statusText;
            statusBadge.className = `badge ${this.getStatusClass(data.status)}`;
        }
    }

    handleError(error) {
        if (this.isDestroyed) return;

        this.retryCount++;

        if (this.retryCount <= this.maxRetries) {
            console.log(`Retry ${this.retryCount}/${this.maxRetries} in 5 seconds...`);
            setTimeout(() => {
                this.checkProgress();
            }, 5000);
        } else {
            console.error('Max retries reached. Stopping progress tracking.');
            this.stopTracking();
            this.showErrorMessage('Connection lost. The import may still be running.');
            this.scheduleHide(10000); // Hide after 10 seconds
        }
    }

    getStatusClass(status) {
        switch (status) {
            case 'queued': return 'bg-secondary';
            case 'processing': return 'bg-info';
            case 'completed': return 'bg-success';
            case 'failed': return 'bg-danger';
            default: return 'bg-secondary';
        }
    }

    showCompletionMessage(data) {
        if (!this.progressContainer) return;

        const isSuccess = data.status === 'completed';
        const icon = isSuccess ? '✓' : '✗';
        const statusText = isSuccess ? 'Completed' : 'Failed';
        const alertClass = isSuccess ? 'alert-success' : 'alert-danger';

        // Replace progress content with completion message
        const cardBody = this.progressContainer.querySelector('.card-body');
        if (cardBody) {
            cardBody.innerHTML = `
                <div class="alert ${alertClass} mb-0" role="alert">
                    <div class="d-flex align-items-center">
                        <span class="me-2 fs-5">${icon}</span>
                        <div class="flex-grow-1">
                            <strong>Import ${statusText}</strong>
                            <div class="small text-muted">
                                ${data.filename || 'File processed'} •
                                ${data.success_count || 0} success, ${data.error_count || 0} errors
                                ${data.duration ? ` • ${this.formatDuration(data.duration)}` : ''}
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }

        // Update header to show completion
        const cardHeader = this.progressContainer.querySelector('.card-header h5');
        if (cardHeader) {
            cardHeader.innerHTML = `Import ${statusText} <span class="badge ${this.getStatusClass(data.status)}">${statusText}</span>`;
        }
    }

    showErrorMessage(message) {
        const cardBody = this.progressContainer?.querySelector('.card-body');
        if (cardBody) {
            cardBody.innerHTML = `
                <div class="alert alert-warning mb-0" role="alert">
                    <div class="d-flex align-items-center">
                        <span class="me-2 fs-5">⚠</span>
                        <div class="flex-grow-1">
                            <strong>Connection Issue</strong>
                            <div class="small text-muted">${message}</div>
                        </div>
                    </div>
                </div>
            `;
        }
    }

    scheduleHide(delay) {
        if (this.hideTimeout) {
            clearTimeout(this.hideTimeout);
        }

        this.hideTimeout = setTimeout(() => {
            this.hideProgressContainer();
        }, delay);
    }

    hideProgressContainer() {
        if (this.progressContainer) {
            this.progressContainer.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            this.progressContainer.style.opacity = '0';
            this.progressContainer.style.transform = 'translateY(-20px)';

            setTimeout(() => {
                this.progressContainer.style.display = 'none';
                this.progressContainer.style.transform = '';
                this.clearState();
                this.destroy();
            }, 500);
        }
    }

    formatDuration(seconds) {
        if (!seconds) return 'N/A';
        const minutes = Math.floor(seconds / 60);
        const remainingSeconds = Math.floor(seconds % 60);
        return minutes > 0 ? `${minutes}m ${remainingSeconds}s` : `${remainingSeconds}s`;
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    stopTracking() {
        if (this.progressInterval) {
            clearInterval(this.progressInterval);
            this.progressInterval = null;
        }
        if (this.hideTimeout) {
            clearTimeout(this.hideTimeout);
            this.hideTimeout = null;
        }
    }

    // Clean up method
    destroy() {
        this.isDestroyed = true;
        this.stopTracking();
        document.removeEventListener('visibilitychange', this.handleVisibilityChange);
        window.removeEventListener('beforeunload', this.handleBeforeUnload);

        // Clear global reference
        if (globalImportTracker === this) {
            globalImportTracker = null;
        }
    }
}

// Global tracker instance
let globalImportTracker = null;

// Initialize progress tracker when import starts
function startImportTracking(importId) {
    if (!importId || importId === '') return;

    console.log('Starting import tracking for ID:', importId);

    // Clean up existing tracker if any
    if (globalImportTracker) {
        globalImportTracker.destroy();
    }

    // Create new tracker
    globalImportTracker = new PersistentImportProgressTracker(importId);
}

// Check for active imports on page load
function checkForActiveImports() {
    // First check for import ID from session (Laravel session) - only on initial page load
    const sessionImportId = '{{ session("import_id") }}';

    if (sessionImportId && sessionImportId !== '') {
        console.log('Found session import ID:', sessionImportId);
        startImportTracking(sessionImportId);
        return;
    }

    // Always check for active imports in localStorage
    try {
        const activeImports = JSON.parse(localStorage.getItem('active_imports') || '[]');

        if (activeImports.length > 0) {
            // Find the most recent active import that's not complete
            let mostRecentImport = null;
            let mostRecentTime = 0;

            for (const importId of activeImports) {
                const savedState = localStorage.getItem(`import_progress_${importId}`);
                if (savedState) {
                    const state = JSON.parse(savedState);
                    // Only resume if not complete and within reasonable time (2 hours)
                    const maxAge = 2 * 60 * 60 * 1000; // 2 hours
                    if (!state.isComplete &&
                        state.timestamp > mostRecentTime &&
                        (Date.now() - state.timestamp) < maxAge) {
                        mostRecentTime = state.timestamp;
                        mostRecentImport = importId;
                    }
                }
            }

            if (mostRecentImport) {
                console.log('Resuming most recent import:', mostRecentImport);
                startImportTracking(mostRecentImport);
                return;
            }
        }

        // If no active imports found, clean up the list
        if (activeImports.length === 0) {
            localStorage.removeItem('active_imports');
        }
    } catch (error) {
        console.warn('Could not check for active imports:', error);
    }
}

// Clean up old import states (run periodically)
function cleanupOldImportStates() {
    try {
        const maxAge = 24 * 60 * 60 * 1000; // 24 hours
        const now = Date.now();

        // Clean up localStorage
        for (let i = 0; i < localStorage.length; i++) {
            const key = localStorage.key(i);
            if (key && key.startsWith('import_progress_')) {
                const data = localStorage.getItem(key);
                if (data) {
                    const state = JSON.parse(data);
                    if (now - state.timestamp > maxAge) {
                        localStorage.removeItem(key);
                        console.log('Cleaned up old import state:', key);
                    }
                }
            }
        }

        // Clean up active imports list
        const activeImports = JSON.parse(localStorage.getItem('active_imports') || '[]');
        const validImports = activeImports.filter(importId => {
            const savedState = localStorage.getItem(`import_progress_${importId}`);
            return savedState !== null;
        });
        localStorage.setItem('active_imports', JSON.stringify(validImports));

    } catch (error) {
        console.warn('Could not cleanup old import states:', error);
    }
}

// Auto-start tracking on page load
document.addEventListener('DOMContentLoaded', function() {
    checkForActiveImports();
    cleanupOldImportStates();
    setTimeout(checkForActiveImports, 500);
});

// Also check when page becomes visible (handles tab switching)
document.addEventListener('visibilitychange', function() {
    if (!document.hidden && !globalImportTracker) {
        checkForActiveImports();
    }
});

// Check for active imports every 10 seconds if no tracker is running
setInterval(function() {
    if (!globalImportTracker) {
        checkForActiveImports();
    }
}, 10000);

// Periodic cleanup every 5 minutes
setInterval(cleanupOldImportStates, 5 * 60 * 1000);
</script>
    <script>

        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        // Auto-dismiss alerts after 5 seconds
        window.setTimeout(function() {
            $(".alert").fadeTo(500, 0).slideUp(500, function(){
                $(this).remove();
            });
        }, 5000);

        // Toggle sidebar on mobile
        document.querySelector('.sidebar-toggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('show');
        });

        // Handle sidebar dropdown menus
        document.querySelectorAll('.sidebar-dropdown').forEach(function(item) {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const parent = this.parentElement;
                parent.classList.toggle('open');
            });
        });
        // Sidebar toggle functionality for FlightAxis
// Sidebar toggle functionality for FlightAxis
document.addEventListener('DOMContentLoaded', function () {
    // Create toggle button if it doesn't exist
    let toggleButton = document.getElementById('sidebar-toggle');
    if (!toggleButton) {
        toggleButton = document.createElement('button');
        toggleButton.id = 'sidebar-toggle';
        toggleButton.innerHTML = '<i class="fas fa-bars"></i>';
        toggleButton.classList.add('sidebar-toggle-btn');

        // Insert toggle button in the header
        const headerLeft = document.querySelector('.header-left');
        if (headerLeft) {
            headerLeft.appendChild(toggleButton);
        }
    }

    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');
    const toggleIconExpanded = '<i class="fas fa-times"></i>';
    const toggleIconCollapsed = '<i class="fas fa-bars"></i>';

    const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';

    // Function to update UI (without touching the main-header)
    function updateUI(isCollapsed) {
        if (isCollapsed) {
            sidebar.classList.add('collapsed');
            sidebar.classList.remove('show');
            mainContent?.classList.add('expanded');
            toggleButton.innerHTML = toggleIconCollapsed;
        } else {
            sidebar.classList.remove('collapsed');
            if (window.innerWidth <= 992) {
                sidebar.classList.add('show');
            }
            mainContent?.classList.remove('expanded');
            toggleButton.innerHTML = toggleIconExpanded;
        }

        localStorage.setItem('sidebarCollapsed', isCollapsed);
    }

    // Apply initial state
    updateUI(sidebarCollapsed);

    // Toggle sidebar on button click
    toggleButton.addEventListener('click', function () {
        const isCurrentlyCollapsed = sidebar.classList.contains('collapsed');
        updateUI(!isCurrentlyCollapsed);
    });

    // Handle window resize (preserve state without shifting header)
    window.addEventListener('resize', function () {
        const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';

        if (window.innerWidth <= 992) {
            if (!sidebar.classList.contains('show')) {
                sidebar.classList.add('collapsed');
                mainContent?.classList.add('expanded');
            } else {
                sidebar.classList.remove('collapsed');
                mainContent?.classList.remove('expanded');
            }
        }

        updateUI(isCollapsed);
    });
});

/**
 * FlightAxis Header Adjuster
 *
 * This extension ensures the proper alignment of header elements
 * during sidebar collapse/expand transitions.
 */

// Add to your main JavaScript file or include as a separate script
document.addEventListener('DOMContentLoaded', function() {
    // Function to update header layout
    function updateHeaderLayout() {
        const sidebar = document.querySelector('.sidebar');
        const mainHeader = document.querySelector('.main-header');
        const headerBrand = document.querySelector('.header-brand');

        if (!sidebar || !mainHeader || !headerBrand) return;

        // Check if the sidebar is collapsed
        const isCollapsed = sidebar.classList.contains('collapsed');

        // Only make these adjustments on desktop
        if (window.innerWidth > 992) {
            if (isCollapsed) {
                // Make room for the collapsed sidebar in the header
                mainHeader.style.width = `calc(100% - var(--sidebar-collapsed-width))`;
                mainHeader.style.left = 'var(--sidebar-collapsed-width)';
            } else {
                // Make room for the expanded sidebar in the header
                mainHeader.style.width = `calc(100% - var(--sidebar-width))`;
                mainHeader.style.left = 'var(--sidebar-width)';
            }
        } else {
            // On mobile, header takes full width
            mainHeader.style.width = '100%';
            mainHeader.style.left = '0';
        }
    }

    // Run on page load
    updateHeaderLayout();

    // Run on window resize
    window.addEventListener('resize', updateHeaderLayout);

    // Run when sidebar toggle is clicked
    const toggleButton = document.getElementById('sidebar-toggle');
    if (toggleButton) {
        toggleButton.addEventListener('click', function() {
            // Small delay to ensure the sidebar transition has started
            setTimeout(updateHeaderLayout, 50);
        });
    }

    // Add event listener for transitionend on sidebar
    const sidebar = document.querySelector('.sidebar');
    if (sidebar) {
        sidebar.addEventListener('transitionend', function(e) {
            if (e.propertyName === 'width') {
                updateHeaderLayout();
            }
        });
    }
});
document.addEventListener('DOMContentLoaded', function () {
    const icons = document.querySelectorAll('.sidebar.collapsed .sidebar-link i[data-label]');

    icons.forEach(icon => {
        let tooltip;

        icon.addEventListener('mouseenter', () => {
            tooltip = document.createElement('div');
            tooltip.className = 'sidebar-tooltip';
            tooltip.textContent = icon.getAttribute('data-label');
            document.body.appendChild(tooltip);

            const rect = icon.getBoundingClientRect();
            tooltip.style.top = `${rect.top + window.scrollY}px`;
            tooltip.style.left = `${rect.right + 10}px`;
        });

        icon.addEventListener('mouseleave', () => {
            if (tooltip) {
                tooltip.remove();
                tooltip = null;
            }
        });
    });
});

    </script>
    @yield('scripts')
    @stack('scripts')

</body>
</html>
