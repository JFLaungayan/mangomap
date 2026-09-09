@forelse ($activities as $activity)

    <tr>

        <td class="ps-4">
            {{ $activity->title }}
        </td>

        <td>
            {{ $activity->activity_type }}
        </td>

        <td>
            {{ $activity->lot?->lot_tag ?? 'Deleted Lot' }}
        </td>

        <td>
            {{ $activity->scheduled_date->format('M d, Y') }}
        </td>

        <td>
            @php
                $statusClass = match ($activity->status) {
                    'Scheduled' => 'bg-primary',
                    'Completed' => 'bg-success text-white',
                    'Cancelled' => 'bg-secondary text-white',
                    default => 'bg-secondary-subtle text-secondary-emphasis',
                };
            @endphp

            <span class="badge rounded-2 px-2 py-1 {{ $statusClass }}">
                {{ $activity->status }}
            </span>
        </td>

        <td>
            {{ $activity->creator?->username ?? 'Deleted User' }}
        </td>

        <td class="text-center">

            <div class="d-inline-flex gap-2">

                <a
                    href="{{ route('activities.show', [
                        'activity' => $activity,
                        'from' => 'activities',
                    ]) }}"
                    class="btn btn-sm btn-primary text-white"
                >
                    View
                </a>

                <a
                    href="{{ route('activities.edit', [
                        'activity' => $activity,
                        'from' => 'activities',
                    ]) }}"
                    class="btn btn-sm btn-info text-white"
                >
                    Edit
                </a>

                @if ($activity->status === 'Scheduled')

                    <button
                        type="button"
                        class="btn btn-sm btn-success text-white activity-complete-button"
                        data-activity-id="{{ $activity->id }}"
                        data-activity-title="{{ $activity->title }}"
                    >
                        Complete
                    </button>

                    <form
                        method="POST"
                        action="{{ route('activities.cancel', $activity) }}"
                        class="d-inline"
                    >
                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="btn btn-sm btn-secondary text-white"
                        >
                            Cancel
                        </button>
                    </form>

                @endif

            </div>

        </td>

    </tr>

@empty

    <tr>

        <td
            colspan="7"
            class="text-center text-muted py-5"
        >
            No activities found.
        </td>

    </tr>

@endforelse