@if($activities->count() > 0)
    @if(request('search'))
        <div class="search-results-info">
            <i class="bi bi-search me-2"></i>
            Found {{ $activities->total() }} activities matching "{{ request('search') }}"
        </div>
    @endif
    
    <div class="activity-timeline">
        @foreach($activities as $activity)
            <div class="activity-item">
                <div class="activity-number">
                    {{ $activity->row_number }}
                </div>
                <div class="activity-icon {{ getActivityIconClass($activity->type ?? 'default') }}">
                    <i class="bi bi-{{ getActivityIcon($activity->type ?? 'default') }}"></i>
                </div>
                <div class="activity-content">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                       <h6 class="mb-0">
    {{
        ucwords(
            preg_replace('/[^A-Za-z0-9]+/', ' ', $activity->action ?? $activity->type ?? 'Unknown Activity')
        )
    }}
</h6>

                        <small class="text-muted">{{ \Carbon\Carbon::parse($activity->created_at)->format('M j, Y g:i A') }}</small>
                    </div>
                    @if($activity->description)
                        <p class="mb-1 text-muted">{{ $activity->description }}</p>
                    @endif
                  
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="text-center py-5">
        <i class="bi bi-activity" style="font-size: 3rem; color: #dee2e6;"></i>
        <h5 class="mt-3 text-muted">
            @if(request('search'))
                No activities found matching "{{ request('search') }}"
            @else
                No activities found
            @endif
        </h5>
        <p class="text-muted">
            @if(request('search'))
                Try adjusting your search terms or <a href="{{ route('users.activities', $user->id ?? 0) }}">view all activities</a>
            @else
                This user hasn't performed any activities yet.
            @endif
        </p>
    </div>
@endif

@php
function getActivityIconClass($type) {
    $classes = [
        'login' => 'login',
        'logout' => 'logout',
        'create' => 'create',
        'update' => 'update',
        'delete' => 'delete'
    ];
    return $classes[$type] ?? 'default';
}

function getActivityIcon($type) {
    $icons = [
        'login' => 'box-arrow-in-right',
        'logout' => 'box-arrow-right',
        'create' => 'plus-circle',
        'update' => 'pencil-square',
        'delete' => 'trash'
    ];
    return $icons[$type] ?? 'activity';
}
@endphp