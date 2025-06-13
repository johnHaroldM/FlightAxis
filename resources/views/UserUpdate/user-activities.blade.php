@extends('layouts.app')


@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Header Section -->
    <div class="header-section">
        <div class="d-flex justify-content-between align-items-center">
            <div class="user-info">
                <h1 class="page-title">Activity Log</h1>
                <div class="user-details">
                    <div class="user-avatar">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div class="user-text">
                        <h5 class="user-name-activity">{{ $user->name }}</h5>
                        <p class="user-email-activity">{{ $user->email }}</p>
                    </div>
                </div>
            </div>
            <a href="{{ url()->previous() }}" class="back-btn">
                <i class="bi bi-arrow-left"></i>
                Back to Users
            </a>
        </div>
    </div>

    <!-- Search Section -->
    <div class="search-section">
        <form method="GET" action="{{ route('users.activities', $user->id) }}" class="search-form">
            <div class="search-container">
                <div class="search-input-wrapper">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" 
                           name="search" 
                           class="search-input" 
                           placeholder="Search activities..." 
                           value="{{ request('search') }}"
                           id="search-input">
                </div>
                <div class="search-actions">
                    <button type="submit" class="btn-primary">Filter</button>
                    @if(request('search'))
                        <a href="{{ route('users.activities', $user->id) }}" class="btn-clear">Clear</a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Activities Section -->
    <div class="activities-section">
        <div class="activities-header">
            <h3 class="section-title">Recent Activities</h3>
           
        </div>
        
        <div class="activities-container" id="activities-container">
            @include('partial.activity-list', ['activities' => $activities])
        </div>

        <!-- Pagination -->
        @if($activities->hasPages())
            <div class="pagination-section">
                <div class="pagination-info">
                    Page {{ $activities->currentPage() }} of {{ $activities->lastPage() }}
                </div>
                <div class="pagination-links">
                    {{ $activities->withQueryString()->links('pagination::bootstrap-4') }}
                </div>
            </div>
        @endif
    </div>
</div>

<style>
/* Global Styles */
* {
    box-sizing: border-box;
}

body {
    background-color: #f8fafc;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    color: #1e293b;
    line-height: 1.6;
}

.container-fluid {
    max-width: 1200px;
    margin: 0 auto;
}

/* Header Section */
.header-section {
    background: white;
    border-radius: 12px;
    padding: 32px;
    margin-bottom: 24px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    border: 1px solid #e2e8f0;
}

.page-title {
    font-size: 28px;
    font-weight: 700;
    color: #1e40af;
    margin: 0 0 16px 0;
}

.user-details {
    display: flex;
    align-items: center;
    gap: 16px;
}

.user-avatar {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 18px;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.user-name-activity {
    font-size: 18px;
    font-weight: 600;
    color: #1e293b;
    margin: 0;
}

.user-email-activity {
    font-size: 14px;
    color: #64748b;
    margin: 0;
}

.back-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    background: white;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    color: #64748b;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s ease;
}

.back-btn:hover {
    border-color: #3b82f6;
    color: #3b82f6;
    text-decoration: none;
}

/* Search Section */
.search-section {
    background: white;
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    border: 1px solid #e2e8f0;
}

.search-container {
    display: flex;
    gap: 16px;
    align-items: center;
}

.search-input-wrapper {
    position: relative;
    flex: 1;
}

.search-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 16px;
}

.search-input {
    width: 100%;
    height: 48px;
    padding: 0 16px 0 48px;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 16px;
    background: #f8fafc;
    transition: all 0.2s ease;
}

.search-input:focus {
    outline: none;
    border-color: #3b82f6;
    background: white;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.search-actions {
    display: flex;
    gap: 12px;
}

.btn-primary {
    height: 48px;
    padding: 0 24px;
    background: #3b82f6;
    border: none;
    border-radius: 8px;
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-primary:hover {
    background: #2563eb;
    transform: translateY(-1px);
}

.btn-clear {
    height: 48px;
    padding: 0 20px;
    background: white;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    color: #64748b;
    text-decoration: none;
    display: flex;
    align-items: center;
    font-weight: 500;
    transition: all 0.2s ease;
}

.btn-clear:hover {
    border-color: #94a3b8;
    color: #475569;
    text-decoration: none;
}

/* Activities Section */
.activities-section {
    background: white;
    border-radius: 12px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    border: 1px solid #e2e8f0;
    overflow: hidden;
}

.activities-header {
    padding: 24px 32px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    justify-content: between;
    align-items: center;
}

.section-title {
    font-size: 20px;
    font-weight: 600;
    color: #1e40af;
    margin: 0;
}

.activity-count {
    font-size: 14px;
    color: #64748b;
    margin: 0;
}

.activities-container {
    min-height: 200px;
}

/* Activity Timeline Styles */
.activity-timeline {
    position: relative;
    padding: 32px;
}

.activity-timeline::before {
    content: '';
    position: absolute;
    left: 56px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e2e8f0;
}

.activity-item {
    position: relative;
    display: flex;
    gap: 24px;
    padding: 24px 0;
    border-bottom: 1px solid #f8fafc;
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-item:last-child .activity-timeline::before {
    display: none;
}

.activity-marker {
    position: relative;
    flex-shrink: 0;
}

.activity-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    font-weight: 600;
    position: relative;
    z-index: 2;
}

.activity-icon.login { 
    background: #dbeafe; 
    color: #1d4ed8; 
}

.activity-icon.logout { 
    background: #fef3f2; 
    color: #dc2626; 
}

.activity-icon.create { 
    background: #ecfdf5; 
    color: #059669; 
}

.activity-icon.update { 
    background: #fffbeb; 
    color: #d97706; 
}

.activity-icon.delete { 
    background: #fef2f2; 
    color: #dc2626; 
}

.activity-icon.default { 
    background: #f1f5f9; 
    color: #64748b; 
}

.activity-content {
    flex: 1;
    padding-top: 4px;
}

.activity-title {
    font-size: 16px;
    font-weight: 600;
    color: #1e293b;
    margin: 0 0 8px 0;
}

.activity-description {
    font-size: 14px;
    color: #64748b;
    margin: 0 0 12px 0;
    line-height: 1.5;
}

.activity-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    align-items: center;
}

.activity-time {
    font-size: 12px;
    color: #94a3b8;
    font-weight: 500;
}

.metadata-badge {
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 4px 8px;
    font-size: 11px;
    color: #64748b;
    font-weight: 500;
}

/* Pagination */
.pagination-section {
    padding: 24px 32px;
    border-top: 1px solid #f1f5f9;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.pagination-info {
    font-size: 14px;
    color: #64748b;
}

.pagination-links .pagination {
    margin: 0;
}

.pagination-links .page-link {
    border: 1px solid #e2e8f0;
    color: #64748b;
    padding: 8px 12px;
    margin: 0 2px;
    border-radius: 6px;
    text-decoration: none;
}

.pagination-links .page-link:hover {
    background: #f8fafc;
    border-color: #3b82f6;
    color: #3b82f6;
}

.pagination-links .page-item.active .page-link {
    background: #3b82f6;
    border-color: #3b82f6;
    color: white;
}

/* Search Highlighting */
.highlight {
    background: #fef3c7;
    color: #92400e;
    padding: 2px 4px;
    border-radius: 3px;
    font-weight: 500;
}

/* Loading States */
#loading-spinner {
    text-align: center;
    padding: 48px;
    color: #64748b;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 64px 32px;
    color: #64748b;
}

.empty-state i {
    font-size: 48px;
    color: #cbd5e1;
    margin-bottom: 16px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container-fluid {
        padding: 16px;
    }
    
    .header-section {
        padding: 24px;
    }
    
    .header-section .d-flex {
        flex-direction: column;
        gap: 24px;
        align-items: flex-start;
    }
    
    .search-container {
        flex-direction: column;
        align-items: stretch;
    }
    
    .search-actions {
        justify-content: flex-end;
    }
    
    .activities-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    
    .activity-timeline {
        padding: 24px 16px;
    }
    
    .activity-timeline::before {
        left: 36px;
    }
    
    .activity-item {
        gap: 16px;
    }
    
    .pagination-section {
        flex-direction: column;
        gap: 16px;
        align-items: flex-start;
    }
}

/* Smooth Animations */
.activity-item {
    transition: all 0.2s ease;
}

.activity-item:hover {
    background: #f8fafc;
    border-radius: 8px;
    margin: 0 -16px;
    padding: 24px 16px;
}

/* Focus States */
.search-input:focus,
.btn-primary:focus,
.btn-clear:focus,
.back-btn:focus {
    outline: 2px solid #3b82f6;
    outline-offset: 2px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const userId = {{ $user->id }};
    const searchInput = document.getElementById('search-input');
    
    // Real-time search with debounce
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            if (this.value.length >= 2 || this.value.length === 0) {
                performSearch(this.value);
            }
        }, 500);
    });

    function performSearch(query) {
        const url = new URL(window.location.href);
        if (query) {
            url.searchParams.set('search', query);
        } else {
            url.searchParams.delete('search');
        }
        url.searchParams.delete('page');
        
        // Show loading state
        showLoadingState();
        
        fetch(url.toString())
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newActivities = doc.querySelector('#activities-container');
                const newPagination = doc.querySelector('.pagination-section');
                
                if (newActivities) {
                    document.getElementById('activities-container').innerHTML = newActivities.innerHTML;
                }
                
                // Update pagination
                const paginationContainer = document.querySelector('.pagination-section');
                if (newPagination) {
                    if (paginationContainer) {
                        paginationContainer.innerHTML = newPagination.innerHTML;
                    } else {
                        const section = document.createElement('div');
                        section.className = 'pagination-section';
                        section.innerHTML = newPagination.innerHTML;
                        document.querySelector('.activities-section').appendChild(section);
                    }
                } else if (paginationContainer) {
                    paginationContainer.remove();
                }
                
                window.history.pushState({}, '', url.toString());
                applyHighlighting();
            })
            .catch(error => {
                console.error('Search error:', error);
                hideLoadingState();
            });
    }

    function showLoadingState() {
        const container = document.getElementById('activities-container');
        container.innerHTML = `
            <div id="loading-spinner">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3">Searching activities...</p>
            </div>
        `;
    }

    function hideLoadingState() {
        const spinner = document.getElementById('loading-spinner');
        if (spinner) {
            spinner.style.display = 'none';
        }
    }

    // Handle pagination clicks
    document.addEventListener('click', function(e) {
        if (e.target.closest('.pagination a')) {
            e.preventDefault();
            const link = e.target.closest('a');
            const url = new URL(link.href);
            
            showLoadingState();
            
            fetch(url.toString())
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newActivities = doc.querySelector('#activities-container');
                    const newPagination = doc.querySelector('.pagination-section');
                    
                    if (newActivities) {
                        document.getElementById('activities-container').innerHTML = newActivities.innerHTML;
                    }
                    
                    if (newPagination) {
                        document.querySelector('.pagination-section').innerHTML = newPagination.innerHTML;
                    }
                    
                    window.history.pushState({}, '', url.toString());
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    applyHighlighting();
                })
                .catch(error => {
                    console.error('Pagination error:', error);
                    hideLoadingState();
                });
        }
    });

    // Highlight search terms
    function highlightSearchTerms(text, searchTerm) {
        if (!searchTerm) return text;
        const regex = new RegExp(`(${searchTerm})`, 'gi');
        return text.replace(regex, '<span class="highlight">$1</span>');
    }

    function applyHighlighting() {
        const searchTerm = new URLSearchParams(window.location.search).get('search');
        if (searchTerm) {
            const activityItems = document.querySelectorAll('.activity-content');
            activityItems.forEach(item => {
                const textNodes = item.querySelectorAll('.activity-title, .activity-description');
                textNodes.forEach(node => {
                    if (node.textContent.toLowerCase().includes(searchTerm.toLowerCase())) {
                        node.innerHTML = highlightSearchTerms(node.innerHTML, searchTerm);
                    }
                });
            });
        }
    }

    // Apply highlighting on page load
    applyHighlighting();

    // Smooth scroll for better UX
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
});
</script>
@endsection