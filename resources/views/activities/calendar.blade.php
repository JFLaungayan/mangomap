@extends('layouts.app')

@section('title', 'Activity Schedule')

@section('content')

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Activity Schedule</h1>
            <div class="text-muted">{{ $monthStart->format('F Y') }}</div>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a
                href="{{ route('activities.calendar', [
                    'month' => $monthStart->copy()->subMonth()->format('Y-m'),
                    'status' => $status,
                ]) }}"
                class="btn btn-outline-secondary"
                aria-label="Previous month"
            >
                <span class="material-icons align-middle">chevron_left</span>
            </a>

            <a
                href="{{ route('activities.calendar', ['status' => $status]) }}"
                class="btn btn-outline-secondary"
            >
                This Month
            </a>

            <a
                href="{{ route('activities.calendar', [
                    'month' => $monthStart->copy()->addMonth()->format('Y-m'),
                    'status' => $status,
                ]) }}"
                class="btn btn-outline-secondary"
                aria-label="Next month"
            >
                <span class="material-icons align-middle">chevron_right</span>
            </a>

            <a href="{{ route('activities.index') }}" class="btn btn-outline-success">
                List
            </a>

            <a href="{{ route('activities.create') }}" class="btn btn-success">
                <span class="material-icons align-middle me-1">event</span>
                Schedule Activity
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('activities.calendar') }}" class="mb-3">
        <input type="hidden" name="month" value="{{ $monthStart->format('Y-m') }}">
        <label for="activity-calendar-status" class="form-label fw-semibold">
            Show status
        </label>
        <select
            id="activity-calendar-status"
            name="status"
            class="form-select"
            style="max-width: 220px;"
            onchange="this.form.submit()"
        >
            @foreach (['Scheduled', 'Completed', 'Cancelled', 'All'] as $option)
                <option value="{{ $option }}" @selected($status === $option)>
                    {{ $option }}
                </option>
            @endforeach
        </select>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-2 p-md-3">
            <div class="activity-calendar-scroll">
                <div class="activity-calendar-weekdays">
                    @foreach ($weekdays as $weekday)
                        <div>{{ $weekday }}</div>
                    @endforeach
                </div>

                <div class="activity-calendar-grid">
                    @foreach ($days as $day)
                        @php
                            $dateKey = $day->toDateString();
                        @endphp

                        <section class="activity-calendar-day
                            {{ $day->month !== $monthStart->month ? 'is-outside-month' : '' }}
                            {{ $day->isToday() ? 'is-today' : '' }}"
                        >
                            <div class="activity-calendar-day-heading">
                                <span>{{ $day->format('j') }}</span>
                                @if ($day->isToday())
                                    <span class="badge text-bg-success">Today</span>
                                @endif
                            </div>

                            @foreach ($activitiesByDate->get($dateKey, collect()) as $activity)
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
                                    title="{{ $activity->title }} — {{ $activity->lot?->lot_tag ?? 'Deleted Lot' }}"
                                >
                                    <span class="activity-calendar-event-time">
                                        @if ($activity->start_time && $activity->end_time)
                                            {{ substr($activity->start_time, 0, 5) }}–{{ substr($activity->end_time, 0, 5) }}
                                        @else
                                            All day
                                        @endif
                                    </span>
                                    <span class="activity-calendar-event-title">{{ $activity->title }}</span>
                                    <span class="activity-calendar-event-meta">
                                        {{ $activity->lot?->lot_tag ?? 'Deleted Lot' }}
                                        · {{ $activity->assignee?->username ?? 'Unassigned' }}
                                    </span>
                                </a>
                            @endforeach
                        </section>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
