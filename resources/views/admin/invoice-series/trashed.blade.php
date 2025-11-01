
@extends('layouts.app')

@section('content')
<div style="min-height: 100vh; background: linear-gradient(135deg, #fef2f2, #ffffff); font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 2rem 1.5rem;">
        <!-- Header Section -->
        <div style="background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(239, 68, 68, 0.1); border: 1px solid #fecaca; padding: 2rem; margin-bottom: 2rem;">
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <div style="flex: 1;">
                    <h1 style="font-size: 2rem; font-weight: bold; background: linear-gradient(135deg, #dc2626, #b91c1c); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin: 0; margin-bottom: 0.5rem;">
                        Trashed Invoice Series
                    </h1>
                    <p style="color: #f87171; margin: 0; font-size: 0.95rem;">Manage deleted invoice series - restore or permanently delete</p>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 1rem; flex-wrap: wrap;">
                    <a href="{{ route('invoice-series.index') }}" 
                       style="background: #f3f4f6; color: #374151; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 500; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); cursor: pointer; display: flex; align-items: center; gap: 0.5rem; transition: all 0.2s ease;">
                        <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back to Series
                    </a>
                    @if($trashedSeries->where('current_number', 0)->count() > 0)
                        <button onclick="emptyTrash()" 
                                style="background: linear-gradient(135deg, #dc2626, #b91c1c); color: white; padding: 0.75rem 1.5rem; border-radius: 8px; border: none; font-weight: 500; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3); cursor: pointer; display: flex; align-items: center; gap: 0.5rem; transition: all 0.2s ease;">
                            <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Empty Trash
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div style="background: #dcfce7; border: 1px solid #86efac; border-radius: 8px; padding: 1rem; margin-bottom: 1rem; color: #166534;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 1rem; margin-bottom: 1rem; color: #b91c1c;">
                {{ session('error') }}
            </div>
        @endif

        <!-- Trashed Series Table -->
        <div style="background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(239, 68, 68, 0.1); border: 1px solid #fecaca; overflow: hidden;">
            <div style="padding: 1.5rem; background: linear-gradient(135deg, #dc2626, #b91c1c);">
                <h3 style="font-size: 1.125rem; font-weight: 600; color: white; margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                    <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Deleted Invoice Series
                </h3>
            </div>
            
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead style="background: #fef2f2;">
                        <tr>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #b91c1c; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #fecaca;">Series</th>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #b91c1c; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #fecaca;">Current Number</th>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #b91c1c; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #fecaca;">Year</th>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #b91c1c; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #fecaca;">Deleted At</th>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #b91c1c; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #fecaca;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($trashedSeries as $item)
                        <tr style="border-bottom: 1px solid #f3f4f6;" onmouseover="this.style.backgroundColor='#fef2f2'" onmouseout="this.style.backgroundColor='white'">
                            <td style="padding: 1rem 1.5rem; white-space: nowrap;">
                                <div style="font-size: 1.125rem; font-weight: bold; color: #7f1d1d;">{{ $item->series }}</div>
                            </td>
                            <td style="padding: 1rem 1.5rem; white-space: nowrap;">
                                <div style="font-size: 0.875rem; font-weight: 500; color: #374151;">{{ $item->current_number }}</div>
                            </td>
                            <td style="padding: 1rem 1.5rem; white-space: nowrap;">
                                <div style="font-size: 0.875rem; font-weight: 500; color: #374151;">{{ $item->year }}</div>
                            </td>
                            <td style="padding: 1rem 1.5rem; white-space: nowrap;">
                                <div style="font-size: 0.875rem; color: #6b7280;">
                                    {{ $item->deleted_at->format('M d, Y H:i') }}
                                </div>
                                <div style="font-size: 0.75rem; color: #9ca3af;">
                                    {{ $item->deleted_at->diffForHumans() }}
                                </div>
                            </td>
                            <td style="padding: 1rem 1.5rem; white-space: nowrap;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                                    <button onclick="restoreSeries({{ $item->id }}, '{{ $item->series }}')" 
                                            style="background: #dcfce7; color: #059669; padding: 0.375rem 0.75rem; border-radius: 6px; border: none; font-size: 0.875rem; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 0.25rem; transition: background-color 0.15s ease;"
                                            onmouseover="this.style.backgroundColor='#bbf7d0'" onmouseout="this.style.backgroundColor='#dcfce7'"
                                            title="Restore Series">
                                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                        </svg>
                                        Restore
                                    </button>
                                    
                                    @if($item->current_number == 0)
                                        <button onclick="permanentlyDelete({{ $item->id }}, '{{ $item->series }}')" 
                                                style="background: #fee2e2; color: #dc2626; padding: 0.375rem 0.75rem; border-radius: 6px; border: none; font-size: 0.875rem; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 0.25rem; transition: background-color 0.15s ease;"
                                                onmouseover="this.style.backgroundColor='#fecaca'" onmouseout="this.style.backgroundColor='#fee2e2'"
                                                title="Delete Permanently">
                                            <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            Delete Forever
                                        </button>
                                    @else
                                        <span style="font-size: 0.75rem; color: #6b7280; font-style: italic; padding: 0.375rem 0.75rem;">
                                            Cannot permanently delete used series
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="padding: 3rem 1.5rem; text-align: center;">
                                <div style="color: #9ca3af;">
                                    <svg style="width: 64px; height: 64px; margin: 0 auto 1rem; color: #d1d5db;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    <p style="color: #9ca3af; margin: 0;">No deleted series found</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function restoreSeries(seriesId, seriesCode) {
    if (confirm(`Are you sure you want to restore the series "${seriesCode}"?\n\nThis will make it available again in the main series list.`)) {
        fetch(`/admin/invoice-series/${seriesId}/restore`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showMessage(data.message, 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showMessage(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('Error restoring series. Please try again.', 'error');
        });
    }
}

function permanentlyDelete(seriesId, seriesCode) {
    if (confirm(`⚠️ PERMANENT DELETE WARNING ⚠️\n\nAre you absolutely sure you want to permanently delete the series "${seriesCode}"?\n\nThis action CANNOT be undone and will remove all traces of this series from the system.\n\nType "DELETE" in the next prompt to confirm.`)) {
        const confirmation = prompt('Type "DELETE" to confirm permanent deletion:');
        if (confirmation === 'DELETE') {
            fetch(`/admin/invoice-series/${seriesId}/force-delete`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage(data.message, 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showMessage(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('Error permanently deleting series. Please try again.', 'error');
            });
        } else if (confirmation !== null) {
            showMessage('Deletion cancelled. You must type "DELETE" exactly to confirm.', 'error');
        }
    }
}

function emptyTrash() {
    const unusedCount = {{ $trashedSeries->where('current_number', 0)->count() }};
    
    if (unusedCount === 0) {
        showMessage('No unused series found in trash to delete permanently.', 'error');
        return;
    }
    
    if (confirm(`⚠️ EMPTY TRASH WARNING ⚠️\n\nThis will permanently delete ${unusedCount} unused series from the trash.\n\nThis action CANNOT be undone.\n\nType "EMPTY TRASH" in the next prompt to confirm.`)) {
        const confirmation = prompt('Type "EMPTY TRASH" to confirm:');
        if (confirmation === 'EMPTY TRASH') {
            fetch('/admin/invoice-series/empty-trash', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage(data.message, 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showMessage(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('Error emptying trash. Please try again.', 'error');
            });
        } else if (confirmation !== null) {
            showMessage('Operation cancelled. You must type "EMPTY TRASH" exactly to confirm.', 'error');
        }
    }
}

function showMessage(message, type) {
    const messageDiv = document.createElement('div');
    messageDiv.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        color: white;
        font-weight: 500;
        z-index: 9999;
        max-width: 400px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        animation: slideIn 0.3s ease-out;
        ${type === 'success' ? 
            'background: linear-gradient(135deg, #10b981, #059669);' : 
            'background: linear-gradient(135deg, #ef4444, #dc2626);'
        }
    `;
    
    messageDiv.textContent = message;
    document.body.appendChild(messageDiv);
    
    // Add animation keyframes if not already added
    if (!document.querySelector('#messageAnimation')) {
        const style = document.createElement('style');
        style.id = 'messageAnimation';
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
        `;
        document.head.appendChild(style);
    }
    
    setTimeout(() => {
        messageDiv.style.animation = 'slideIn 0.3s ease-out reverse';
        setTimeout(() => messageDiv.remove(), 300);
    }, 3000);
}

// Add hover effects for buttons
document.addEventListener('DOMContentLoaded', function() {
    const emptyTrashBtn = document.querySelector('button[onclick="emptyTrash()"]');
    if (emptyTrashBtn) {
        emptyTrashBtn.addEventListener('mouseover', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 6px 20px rgba(220, 38, 38, 0.4)';
        });
        
        emptyTrashBtn.addEventListener('mouseout', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 4px 12px rgba(220, 38, 38, 0.3)';
        });
    }
});
</script>
@endsection