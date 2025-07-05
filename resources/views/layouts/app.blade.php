<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="base-url" content="{{ url('/') }}">
    <title>Flight Axis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">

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



    </style>
    @yield('styles')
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
                <a href="{{ route('invoices.index') }}" class="sidebar-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                    <i class="fas fa-file-invoice "data-label="Invoice"></i>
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

            @if(userHasPermission('view_permissions'))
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

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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