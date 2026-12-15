@php
    $activityFilterParams = array_filter([
        'search' => $search ?? request('search'),
        'lot' => $lotId ?? request('lot'),
        'activity_type' => $activityType ?? request('activity_type'),
        'date' => $date ?? request('date'),
        'date_filter' => $dateFilter ?? request('date_filter'),
    ], fn ($value) => $value !== null && $value !== '');
@endphp

<div class="activity-module-header">
    <div class="activity-module-heading">
        <div class="activity-module-heading-icon" aria-hidden="true">
            <span class="material-icons">event_note</span>
        </div>
        <div>
            <h1 class="h3 fw-bold mb-1">Activities</h1>
            <p class="text-muted mb-0">Manage mango production tasks, assignments, and schedules.</p>
        </div>
    </div>

    <a href="{{ route('activities.create') }}" id="schedule-activity-button" class="btn btn-success activity-module-create">
        <span class="material-icons align-middle me-1" aria-hidden="true">add</span>
        Schedule Activity
    </a>
</div>

<nav class="activity-module-status-tabs mb-4" aria-label="Filter activities by status">
    @foreach (['Scheduled', 'Completed', 'Cancelled', 'All'] as $statusOption)
        <a
            href="{{ route('activities.index', array_merge($activityFilterParams, ['status' => $statusOption, 'month' => $monthStart->format('Y-m')])) }}"
            class="btn activity-status-button {{ $status === $statusOption ? 'btn-secondary' : 'btn-outline-secondary' }}"
            data-status="{{ $statusOption }}"
            @if ($status === $statusOption) aria-current="page" @endif
        >
            {{ $statusOption }}
        </a>
    @endforeach
</nav>
