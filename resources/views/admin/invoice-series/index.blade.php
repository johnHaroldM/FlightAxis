@extends('layouts.app')

@section('content')
<div style="min-height: 100vh; background: linear-gradient(135deg, #eff6ff, #ffffff); font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 2rem 1.5rem;">
        <!-- Header Section -->
        <div style="background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(59, 130, 246, 0.1); border: 1px solid #dbeafe; padding: 2rem; margin-bottom: 2rem;">
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <div style="flex: 1;">
                    <h1 style="font-size: 2rem; font-weight: bold; background: linear-gradient(135deg, #2563eb, #1d4ed8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin: 0; margin-bottom: 0.5rem;">
                        Invoice Series Management
                    </h1>
                    <p style="color: #60a5fa; margin: 0; font-size: 0.95rem;">Manage and configure your invoice numbering series</p>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 1rem; flex-wrap: wrap;">
                    <a href="{{ route('invoice-series.trashed') }}" 
                       style="background: #f3f4f6; color: #374151; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 500; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); cursor: pointer; display: flex; align-items: center; gap: 0.5rem; transition: all 0.2s ease;">
                        <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        View Trash
                    </a>
                    <button onclick="openCreateModal()" 
                            style="background: linear-gradient(135deg, #2563eb, #1d4ed8); color: white; padding: 0.75rem 1.5rem; border-radius: 8px; border: none; font-weight: 500; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3); cursor: pointer; display: flex; align-items: center; gap: 0.5rem; transition: all 0.2s ease;">
                        <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Add New Series
                    </button>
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

        <!-- Current Active Series -->
        <div style="background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(59, 130, 246, 0.1); border: 1px solid #dbeafe; padding: 2rem; margin-bottom: 2rem;">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #3b82f6, #2563eb); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                    <svg style="width: 24px; height: 24px; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                </div>
                <h3 style="font-size: 1.25rem; font-weight: 600; color: #1e3a8a; margin: 0;">Currently Active Series</h3>
            </div>
            
            @php
                $activeSeries = $series->where('is_active', true)->first();
            @endphp
            @if($activeSeries)
                <div style="background: linear-gradient(135deg, #eff6ff, #f0f9ff); border-radius: 12px; padding: 2rem; border: 1px solid #bfdbfe;">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-bottom: 1.5rem;">
                        <div style="text-align: center;">
                            <p style="font-size: 0.75rem; font-weight: 500; color: #2563eb; text-transform: uppercase; letter-spacing: 0.05em; margin: 0 0 0.5rem 0;">Series</p>
                            <p style="font-size: 2rem; font-weight: bold; color: #1e3a8a; margin: 0;">{{ $activeSeries->series }}</p>
                        </div>
                        <div style="text-align: center;">
                            <p style="font-size: 0.75rem; font-weight: 500; color: #2563eb; text-transform: uppercase; letter-spacing: 0.05em; margin: 0 0 0.5rem 0;">Next Number</p>
                            <p style="font-size: 2rem; font-weight: bold; color: #1e3a8a; margin: 0;">{{ str_pad($activeSeries->current_number + 1, 3, '0', STR_PAD_LEFT) }}</p>
                        </div>
                        <div style="text-align: center;">
                            <p style="font-size: 0.75rem; font-weight: 500; color: #2563eb; text-transform: uppercase; letter-spacing: 0.05em; margin: 0 0 0.5rem 0;">Year</p>
                            <p style="font-size: 2rem; font-weight: bold; color: #1e3a8a; margin: 0;">{{ $activeSeries->year }}</p>
                        </div>
                    </div>
                    <div style="border-top: 1px solid #bfdbfe; padding-top: 1rem;">
                        <p style="font-size: 0.875rem; color: #1d4ed8; margin: 0 0 0.5rem 0;">
                            <span style="font-weight: 500;">Next invoice format:</span>
                        </p>
                        <div style="display: inline-block; background: white; padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid #93c5fd; box-shadow: 0 2px 4px rgba(59, 130, 246, 0.1);">
                            <code style="font-size: 1.125rem; font-family: 'Courier New', monospace; font-weight: bold; color: #1e40af;">
                                {{ $activeSeries->series . str_pad($activeSeries->current_number + 1, 3, '0', STR_PAD_LEFT) . $activeSeries->year }}
                            </code>
                        </div>
                    </div>
                </div>
            @else
                <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 12px; padding: 2rem; text-align: center;">
                    <svg style="width: 48px; height: 48px; color: #f87171; margin: 0 auto 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p style="color: #b91c1c; font-weight: 500; margin: 0 0 0.25rem 0;">No active series found</p>
                    <p style="color: #dc2626; font-size: 0.875rem; margin: 0;">Please create and activate an invoice series to continue</p>
                </div>
            @endif
        </div>

        <!-- Series Table -->
        <div style="background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(59, 130, 246, 0.1); border: 1px solid #dbeafe; overflow: hidden;">
            <div style="padding: 1.5rem; background: linear-gradient(135deg, #2563eb, #1d4ed8);">
                <h3 style="font-size: 1.125rem; font-weight: 600; color: white; margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                    <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    All Invoice Series
                </h3>
            </div>
            
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead style="background: #eff6ff;">
                        <tr>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #1e40af; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #dbeafe;">Series</th>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #1e40af; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #dbeafe;">Current Number</th>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #1e40af; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #dbeafe;">Year</th>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #1e40af; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #dbeafe;">Status</th>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #1e40af; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #dbeafe;">Next Invoice</th>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: #1e40af; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #dbeafe;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($series as $item)
                        <tr style="border-bottom: 1px solid #f3f4f6;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='white'">
                            <td style="padding: 1rem 1.5rem; white-space: nowrap;">
                                <div style="font-size: 1.125rem; font-weight: bold; color: #1e3a8a;">{{ $item->series }}</div>
                            </td>
                            <td style="padding: 1rem 1.5rem; white-space: nowrap;">
                                <div style="font-size: 0.875rem; font-weight: 500; color: #374151;">{{ $item->current_number }}</div>
                            </td>
                            <td style="padding: 1rem 1.5rem; white-space: nowrap;">
                                <div style="font-size: 0.875rem; font-weight: 500; color: #374151;">{{ $item->year }}</div>
                            </td>
                            <td style="padding: 1rem 1.5rem; white-space: nowrap;">
                                @if($item->is_active)
                                    <span style="display: inline-flex; align-items: center; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.75rem; font-weight: 600; background: linear-gradient(135deg, #dcfce7, #bbf7d0); color: #166534; border: 1px solid #86efac;">
                                        <svg style="width: 12px; height: 12px; margin-right: 0.25rem;" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                        </svg>
                                        Active
                                    </span>
                                @else
                                    <span style="display: inline-flex; align-items: center; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.75rem; font-weight: 600; background: #f3f4f6; color: #4b5563; border: 1px solid #d1d5db;">
                                        <svg style="width: 12px; height: 12px; margin-right: 0.25rem;" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                        </svg>
                                        Inactive
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 1rem 1.5rem; white-space: nowrap;">
                                <div style="background: #eff6ff; padding: 0.5rem 0.75rem; border-radius: 6px; border: 1px solid #bfdbfe; display: inline-block;">
                                    <code style="font-size: 0.875rem; font-family: 'Courier New', monospace; font-weight: 600; color: #1e40af;">
                                        {{ $item->series . str_pad($item->current_number + 1, 3, '0', STR_PAD_LEFT) . $item->year }}
                                    </code>
                                </div>
                            </td>
                            <td style="padding: 1rem 1.5rem; white-space: nowrap;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                                    @if(!$item->is_active)
                                        <form action="{{ route('invoice-series.set-active', $item) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" 
                                                    style="background: #dbeafe; color: #1d4ed8; padding: 0.375rem 0.75rem; border-radius: 6px; border: none; font-size: 0.875rem; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 0.25rem; transition: background-color 0.15s ease;"
                                                    onmouseover="this.style.backgroundColor='#bfdbfe'" onmouseout="this.style.backgroundColor='#dbeafe'"
                                                    title="Set as Active">
                                                <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                Activate
                                            </button>
                                        </form>
                                    @endif
                                    
                                    <button onclick="resetSeries({{ $item->id }})" 
                                            style="background: #fef3c7; color: #d97706; padding: 0.375rem 0.75rem; border-radius: 6px; border: none; font-size: 0.875rem; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 0.25rem; transition: background-color 0.15s ease;"
                                            onmouseover="this.style.backgroundColor='#fde68a'" onmouseout="this.style.backgroundColor='#fef3c7'"
                                            title="Reset to 0">
                                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                        </svg>
                                        Reset
                                    </button>
                                    
                                    @if(!$item->is_active)
                                        <button onclick="deleteSeries({{ $item->id }}, '{{ $item->series }}')" 
                                                style="background: #fee2e2; color: #b91c1c; padding: 0.375rem 0.75rem; border-radius: 6px; border: none; font-size: 0.875rem; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 0.25rem; transition: background-color 0.15s ease;"
                                                onmouseover="this.style.backgroundColor='#fecaca'" onmouseout="this.style.backgroundColor='#fee2e2'"
                                                title="Move to Trash">
                                            <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                            Delete
                                        </button>
                                    @else
                                        <span style="font-size: 0.75rem; color: #6b7280; font-style: italic;">Active series cannot be deleted</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="padding: 3rem 1.5rem; text-align: center;">
                                <div style="color: #9ca3af;">
                                    <svg style="width: 64px; height: 64px; margin: 0 auto 1rem; color: #d1d5db;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                    <p style="font-size: 1.125rem; font-weight: 500; color: #6b7280; margin: 0 0 0.25rem 0;">No invoice series found</p>
                                    <p style="color: #9ca3af; margin: 0;">Create your first series to get started</p>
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

<!-- Create Series Modal -->
<div id="createModal" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(4px); display: none; align-items: center; justify-content: center; z-index: 1000;">
    <div style="background: white; border-radius: 16px; box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25); max-width: 400px; width: 90%; margin: 1rem; border: 1px solid #dbeafe;">
        <!-- Modal Header -->
        <div style="background: linear-gradient(135deg, #2563eb, #1d4ed8); border-radius: 16px 16px 0 0; padding: 1.5rem;">
            <h3 style="font-size: 1.25rem; font-weight: 600; color: white; margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Create New Invoice Series
            </h3>
        </div>
        
        <!-- Modal Body -->
        <form action="{{ route('invoice-series.store') }}" method="POST" style="padding: 2rem;">
            @csrf
            <div style="margin-bottom: 1.5rem;">
                <label for="series" style="display: block; font-size: 0.875rem; font-weight: 600; color: #1e3a8a; margin-bottom: 0.5rem;">
                    Series Code
                </label>
                <input type="text" name="series" id="series" required maxlength="10" 
                       placeholder="e.g., F, G, A, INV"
                       style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #bfdbfe; border-radius: 8px; font-size: 1rem; transition: all 0.2s ease; box-sizing: border-box;"
                       onfocus="this.style.borderColor='#2563eb'; this.style.boxShadow='0 0 0 3px rgba(37, 99, 235, 0.1)'"
                       onblur="this.style.borderColor='#bfdbfe'; this.style.boxShadow='none'">
                <p style="font-size: 0.75rem; color: #2563eb; margin: 0.25rem 0 0 0;">Enter a unique identifier for this series</p>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label for="year" style="display: block; font-size: 0.875rem; font-weight: 600; color: #1e3a8a; margin-bottom: 0.5rem;">
                    Year
                </label>
                <input type="number" name="year" id="year" value="{{ date('Y') }}" required 
                       min="2020" max="2099"
                       style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #bfdbfe; border-radius: 8px; font-size: 1rem; transition: all 0.2s ease; box-sizing: border-box;"
                       onfocus="this.style.borderColor='#2563eb'; this.style.boxShadow='0 0 0 3px rgba(37, 99, 235, 0.1)'"
                       onblur="this.style.borderColor='#bfdbfe'; this.style.boxShadow='none'">
            </div>
            
            <div style="background: #eff6ff; border-radius: 8px; padding: 1rem; border: 1px solid #bfdbfe; margin-bottom: 2rem;">
                <label style="display: flex; align-items: flex-start; gap: 0.75rem; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" 
                           style="margin-top: 0.25rem; width: 16px; height: 16px; accent-color: #2563eb;">
                    <div>
                        <span style="font-size: 0.875rem; font-weight: 500; color: #1e3a8a;">Set as active series</span>
                        <p style="font-size: 0.75rem; color: #1d4ed8; margin: 0.25rem 0 0 0;">This will deactivate the current active series</p>
                    </div>
                </label>
            </div>
            
            <!-- Modal Footer -->
            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; padding-top: 1.5rem; border-top: 1px solid #dbeafe;">
                <button type="button" onclick="closeCreateModal()" 
                        style="padding: 0.625rem 1.5rem; font-size: 0.875rem; font-weight: 500; color: #1d4ed8; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; cursor: pointer; transition: background-color 0.15s ease;"
                        onmouseover="this.style.backgroundColor='#dbeafe'" onmouseout="this.style.backgroundColor='#eff6ff'">
                    Cancel
                </button>
                <button type="submit" 
                        style="padding: 0.625rem 1.5rem; font-size: 0.875rem; font-weight: 500; color: white; background: linear-gradient(135deg, #2563eb, #1d4ed8); border: none; border-radius: 8px; cursor: pointer; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3); transition: all 0.2s ease;"
                        onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 16px rgba(37, 99, 235, 0.4)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(37, 99, 235, 0.3)'">
                    Create Series
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openCreateModal() {
    const modal = document.getElementById('createModal');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeCreateModal() {
    const modal = document.getElementById('createModal');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

function resetSeries(seriesId) {
    if (confirm('Are you sure you want to reset this series to 0?\n\nThis action cannot be undone and will reset the current number back to 0.')) {
        fetch(`/invoice-series/${seriesId}/reset`, {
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
            showMessage('Error resetting series. Please try again.', 'error');
        });
    }
}

function deleteSeries(seriesId, seriesCode) {
    if (confirm(`Are you sure you want to delete the series "${seriesCode}"?\n\nThis will move it to trash and it can be restored later.`)) {
        fetch(`/invoice-series/${seriesId}/delete`, {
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
            showMessage('Error deleting series. Please try again.', 'error');
        });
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

// Close modal when clicking outside
document.getElementById('createModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeCreateModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeCreateModal();
    }
});

// Add hover effects for the main button
document.querySelector('button[onclick="openCreateModal()"]').addEventListener('mouseover', function() {
    this.style.transform = 'translateY(-2px)';
    this.style.boxShadow = '0 6px 20px rgba(37, 99, 235, 0.4)';
});

document.querySelector('button[onclick="openCreateModal()"]').addEventListener('mouseout', function() {
    this.style.transform = 'translateY(0)';
    this.style.boxShadow = '0 4px 12px rgba(37, 99, 235, 0.3)';
});
</script>
@endsection