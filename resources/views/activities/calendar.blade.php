@extends('layouts.app')

@section('title', 'Activity Schedule')

@section('content')

<div class="container-fluid py-4 activity-calendar-page">
    @include('activities.partials.page-header', ['activeView' => 'calendar'])

    <div class="activity-calendar-month-toolbar d-flex justify-content-between align-items-center gap-3 flex-wrap mb-3">
        <div class="activity-calendar-month-label">{{ $monthStart->format('F Y') }}</div>
        <div class="activity-calendar-toolbar d-flex gap-2 flex-wrap">
            <a
                href="{{ route('activities.calendar', [
                    'month' => $monthStart->copy()->subMonth()->format('Y-m'),
                    'status' => $status,
                    'search' => $search,
                    'lot' => $lotId,
                    'activity_type' => $activityType,
                    'date' => $date,
                ]) }}"
                class="btn btn-outline-secondary activity-calendar-nav-button"
                aria-label="Previous month"
            >
                <span class="material-icons align-middle">chevron_left</span>
            </a>

            <a
                href="{{ route('activities.calendar', ['status' => $status, 'search' => $search, 'lot' => $lotId, 'activity_type' => $activityType, 'date' => $date]) }}"
                class="btn btn-outline-secondary activity-calendar-nav-button"
            >
                This Month
            </a>

            <a
                href="{{ route('activities.calendar', [
                    'month' => $monthStart->copy()->addMonth()->format('Y-m'),
                    'status' => $status,
                    'search' => $search,
                    'lot' => $lotId,
                    'activity_type' => $activityType,
                    'date' => $date,
                ]) }}"
                class="btn btn-outline-secondary activity-calendar-nav-button"
                aria-label="Next month"
            >
                <span class="material-icons align-middle">chevron_right</span>
            </a>

        </div>
    </div>

    <form method="GET" action="{{ route('activities.calendar') }}" class="activity-calendar-filters card border-0 shadow-sm mb-3">
        <input type="hidden" name="month" value="{{ $monthStart->format('Y-m') }}">
        <input type="hidden" name="status" value="{{ $status }}">
        <div class="activity-calendar-filter-fields">
            <div class="activity-calendar-filter-search">
                <label for="calendar-search" class="form-label small fw-semibold">Search</label>
                <input id="calendar-search" type="search" name="search" class="form-control" value="{{ $search }}" placeholder="Activity or lot">
            </div>
            <div>
                <label for="calendar-lot" class="form-label small fw-semibold">Lot</label>
                <select id="calendar-lot" name="lot" class="form-select">
                    <option value="">All Lots</option>
                    @foreach ($lots as $lot)
                        <option value="{{ $lot->id }}" @selected((string) $lotId === (string) $lot->id)>{{ $lot->lot_tag }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="calendar-activity-type" class="form-label small fw-semibold">Activity Type</label>
                <select id="calendar-activity-type" name="activity_type" class="form-select">
                    <option value="">All Types</option>
                    @foreach ($activityTypes as $type)
                        <option value="{{ $type }}" @selected($activityType === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="calendar-date" class="form-label small fw-semibold">Specific Date</label>
                <input id="calendar-date" type="date" name="date" class="form-control" value="{{ $date }}">
            </div>
            <div class="activity-calendar-filter-submit">
                <button type="submit" class="btn btn-success">
                    <span class="material-icons align-middle me-1" aria-hidden="true">filter_list</span>
                    Apply Filters
                </button>
            </div>
        </div>
    </form>

    @php
        $monthActivities = $activitiesByDate
            ->filter(fn ($activities, $date) => str_starts_with($date, $monthStart->format('Y-m')))
            ->flatten();
    @endphp

    @if ($monthActivities->isEmpty())
        <div class="alert activity-calendar-empty border d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2" role="status">
            <span>No {{ strtolower($status) }} activities scheduled for {{ $monthStart->format('F Y') }}.</span>
            <a href="{{ route('activities.create') }}" class="btn btn-sm btn-success align-self-start align-self-sm-auto">Schedule an activity</a>
        </div>
    @endif

    <div class="card activity-calendar-card border-0 shadow-sm">
        <div class="card-body activity-calendar-card-body p-2 p-md-3">
            <div class="activity-calendar-scroll">
                <div class="activity-calendar-weekdays" aria-hidden="true">
                    @foreach ($weekdays as $weekday)
                        <div>{{ $weekday }}</div>
                    @endforeach
                </div>

                <div class="activity-calendar-grid">
                    @foreach ($days as $day)
                        @php
                            $dateKey = $day->toDateString();
                            $dayActivities = $activitiesByDate->get($dateKey, collect());
                            $visibleActivities = $dayActivities->take(3);
                            $moreActivities = $dayActivities->slice(3);
                        @endphp

                        <section class="activity-calendar-day
                            {{ $day->month !== $monthStart->month ? 'is-outside-month' : '' }}
                            {{ $day->isToday() ? 'is-today' : '' }}"
                            aria-label="{{ $day->format('l, F j, Y') }}{{ $day->isToday() ? ', today' : '' }}"
                        >
                            <div class="activity-calendar-day-heading">
                                <span><span class="activity-calendar-day-weekday">{{ $day->format('D') }}</span> {{ $day->format('j') }}</span>
                                @if ($day->isToday())
                                    <span class="badge text-bg-success">Today</span>
                                @endif
                            </div>

                            @foreach ($visibleActivities as $activity)
                                @php
                                    $eventClass = match ($activity->status) {
                                        'Completed' => 'is-completed',
                                        'Cancelled' => 'is-cancelled',
                                        default => 'is-scheduled',
                                    };
                                @endphp

                                <a
                                    href="{{ route('activities.show', $activity) }}"
                                    class="activity-calendar-event {{ $eventClass }}"
                                    aria-label="{{ $activity->title }}. {{ $activity->status }}. {{ $activity->start_time && $activity->end_time ? substr($activity->start_time, 0, 5).' to '.substr($activity->end_time, 0, 5) : 'All day' }}. {{ $activity->lot?->lot_tag ?? 'Deleted Lot' }}. {{ $activity->assignee?->username ?? 'Unassigned' }}."
                                >
                                    <span class="activity-calendar-event-time">
                                        @if ($activity->start_time && $activity->end_time)
                                            {{ substr($activity->start_time, 0, 5) }} - {{ substr($activity->end_time, 0, 5) }}
                                        @else
                                            All day
                                        @endif
                                    </span>
                                    <span class="activity-calendar-event-title">{{ $activity->title }}</span>
                                    <span class="activity-calendar-event-status">{{ $activity->status }}</span>
                                    <span class="activity-calendar-event-meta">
                                        {{ $activity->lot?->lot_tag ?? 'Deleted Lot' }}
                                        | {{ $activity->assignee?->username ?? 'Unassigned' }}
                                    </span>
                                </a>
                            @endforeach

                            @if ($moreActivities->isNotEmpty())
                                <details class="activity-calendar-more">
                                    <summary>+{{ $moreActivities->count() }} more</summary>
                                    @foreach ($moreActivities as $activity)
                                        @php
                                            $eventClass = match ($activity->status) {
                                                'Completed' => 'is-completed',
                                                'Cancelled' => 'is-cancelled',
                                                default => 'is-scheduled',
                                            };
                                        @endphp
                                        <a href="{{ route('activities.show', $activity) }}" class="activity-calendar-event {{ $eventClass }}" aria-label="{{ $activity->title }}. {{ $activity->status }}.">
                                            <span class="activity-calendar-event-time">
                                                @if ($activity->start_time && $activity->end_time)
                                                    {{ substr($activity->start_time, 0, 5) }} - {{ substr($activity->end_time, 0, 5) }}
                                                @else
                                                    All day
                                                @endif
                                            </span>
                                            <span class="activity-calendar-event-title">{{ $activity->title }}</span>
                                            <span class="activity-calendar-event-status">{{ $activity->status }}</span>
                                        </a>
                                    @endforeach
                                </details>
                            @endif
                        </section>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
