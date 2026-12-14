<div id="activity-calendar-content">
    @php
        $monthActivities = $activitiesByDate
            ->filter(fn ($activities, $dateKey) => str_starts_with($dateKey, $monthStart->format('Y-m')))
            ->flatten();
    @endphp

    @if ($monthActivities->isEmpty())
        <div class="alert activity-calendar-empty border" role="status">
            <span>No {{ strtolower($status) }} activities match these filters in {{ $monthStart->format('F Y') }}.</span>
        </div>
    @endif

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

                <section class="activity-calendar-day {{ $day->month !== $monthStart->month ? 'is-outside-month' : '' }} {{ $day->isToday() ? 'is-today' : '' }}" aria-label="{{ $day->format('l, F j, Y') }}{{ $day->isToday() ? ', today' : '' }}">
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
                        <a href="{{ route('activities.show', $activity) }}" class="activity-calendar-event {{ $eventClass }}" aria-label="{{ $activity->title }}. {{ $activity->status }}. {{ $activity->start_time && $activity->end_time ? substr($activity->start_time, 0, 5).' to '.substr($activity->end_time, 0, 5) : 'All day' }}. {{ $activity->lot?->lot_tag ?? 'Deleted Lot' }}. {{ $activity->assignee?->username ?? 'Unassigned' }}.">
                            <span class="activity-calendar-event-time">
                                @if ($activity->start_time && $activity->end_time)
                                    {{ substr($activity->start_time, 0, 5) }} - {{ substr($activity->end_time, 0, 5) }}
                                @else
                                    All day
                                @endif
                            </span>
                            <span class="activity-calendar-event-title">{{ $activity->title }}</span>
                            <span class="activity-calendar-event-status">{{ $activity->status }}</span>
                            <span class="activity-calendar-event-meta">{{ $activity->lot?->lot_tag ?? 'Deleted Lot' }} | {{ $activity->assignee?->username ?? 'Unassigned' }}</span>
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
                                    <span class="activity-calendar-event-time">{{ $activity->start_time && $activity->end_time ? substr($activity->start_time, 0, 5).' - '.substr($activity->end_time, 0, 5) : 'All day' }}</span>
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
