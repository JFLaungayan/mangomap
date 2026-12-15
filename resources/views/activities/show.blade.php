@extends('layouts.app')

@section('title', 'Activity Details')

@section('content')
<div class="activity-details-page">
    <header class="activity-details-heading">
        <div class="activity-details-heading-copy">
            <div class="activity-details-icon" aria-hidden="true">
                <span class="material-icons">event_note</span>
            </div>
            <div>
                <p class="activity-details-eyebrow">Activity management</p>
                <h1>{{ $activity->title }}</h1>
                <p class="activity-details-subtitle">Review the schedule, location, and team for this activity.</p>
            </div>
        </div>

        @php
            $statusClass = match (strtolower($activity->status)) {
                'completed' => 'is-completed',
                'cancelled' => 'is-cancelled',
                default => 'is-scheduled',
            };
        @endphp
        <span class="activity-details-status {{ $statusClass }}">
            <span class="activity-details-status-dot" aria-hidden="true"></span>
            {{ $activity->status }}
        </span>
    </header>

    <section class="activity-details-card" aria-labelledby="activity-overview-heading">
        <div class="activity-details-card-heading">
            <div>
                <h2 id="activity-overview-heading">Activity overview</h2>
                <p>Key information about this scheduled work.</p>
            </div>
            <span class="activity-details-category">
                <span class="material-icons" aria-hidden="true">yard</span>
                {{ $activity->activity_type }}
            </span>
        </div>

        <dl class="activity-details-grid">
            <div class="activity-details-item">
                <dt><span class="material-icons" aria-hidden="true">calendar_month</span>Scheduled date</dt>
                <dd>{{ $activity->scheduled_date->format('M d, Y') }}</dd>
            </div>
            <div class="activity-details-item">
                <dt><span class="material-icons" aria-hidden="true">schedule</span>Time</dt>
                <dd>{{ $activity->start_time ? substr($activity->start_time, 0, 5) . ' - ' . substr($activity->end_time, 0, 5) : 'Not specified' }}</dd>
            </div>
            <div class="activity-details-item">
                <dt><span class="material-icons" aria-hidden="true">map</span>Lot</dt>
                <dd>{{ $activity->lot?->lot_tag ?? 'Deleted Lot' }}</dd>
            </div>
            <div class="activity-details-item">
                <dt><span class="material-icons" aria-hidden="true">person</span>Assigned staff</dt>
                <dd>{{ $activity->assignee?->username ?? 'Unassigned' }}</dd>
            </div>
            <div class="activity-details-item">
                <dt><span class="material-icons" aria-hidden="true">account_circle</span>Scheduled by</dt>
                <dd>{{ $activity->creator?->username ?? 'Unknown' }}</dd>
            </div>
        </dl>

        <div class="activity-details-description">
            <h3><span class="material-icons" aria-hidden="true">notes</span>Description</h3>
            <p>{{ $activity->description ?: 'No description has been added.' }}</p>
        </div>
    </section>

    <footer class="activity-details-actions">
        @if (request('from') === 'map')
            <a href="{{ route('map.index', ['action' => 'view', 'lot' => $activity->lot_id]) }}" class="btn btn-outline-secondary">
                <span class="material-icons" aria-hidden="true">arrow_back</span>Back to map
            </a>
        @else
            <a href="{{ route('activities.index') }}" class="btn btn-outline-secondary">
                <span class="material-icons" aria-hidden="true">arrow_back</span>Back to activities
            </a>
        @endif

        <form method="POST" action="{{ route('activities.destroy', $activity) }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <span class="material-icons" aria-hidden="true">delete</span>Delete activity
            </button>
        </form>
    </footer>
</div>
@endsection
