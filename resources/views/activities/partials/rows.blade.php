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
            @if ($activity->start_time && $activity->end_time)
                <div class="small text-muted">
                    {{ substr($activity->start_time, 0, 5) }}–{{ substr($activity->end_time, 0, 5) }}
                </div>
            @endif
        </td>

        <td>
            {{ $activity->assignee?->username ?? 'Unassigned' }}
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

  <td class="text-center text-nowrap">

    <div class="dropdown d-inline-block">

        <button
            type="button"
            class="btn btn-sm btn-outline-secondary"
            data-bs-toggle="dropdown"
            aria-expanded="false"
            aria-label="Activity actions"
        >
            <span
                class="material-icons align-middle"
                style="font-size: 20px;"
            >
                more_vert
            </span>
        </button>

        <ul class="dropdown-menu dropdown-menu-end">

            {{-- VIEW --}}
            <li>
                <a
                    href="{{ route('activities.show', [
                        'activity' => $activity,
                        'from' => 'activities',
                    ]) }}"
                    class="dropdown-item"
                >
                    <span
                        class="material-icons align-middle me-2"
                        style="font-size: 18px;"
                    >
                        visibility
                    </span>

                    View
                </a>
            </li>


            {{-- EDIT --}}
            <li>
                <a
                    href="{{ route('activities.edit', [
                        'activity' => $activity,
                        'from' => 'activities',
                    ]) }}"
                    class="dropdown-item"
                >
                    <span
                        class="material-icons align-middle me-2"
                        style="font-size: 18px;"
                    >
                        edit
                    </span>

                    Edit
                </a>
            </li>


            @if ($activity->status === 'Scheduled')

                <li>
                    <hr class="dropdown-divider">
                </li>


                {{-- COMPLETE --}}
                <li>
                    <button
                        type="button"
                        class="dropdown-item text-success activity-complete-button"
                        data-activity-id="{{ $activity->id }}"
                        data-activity-title="{{ $activity->title }}"
                    >
                        <span
                            class="material-icons align-middle me-2"
                            style="font-size: 18px;"
                        >
                            check_circle
                        </span>

                        Complete
                    </button>
                </li>


                {{-- CANCEL --}}
                <li>
                    <form
                        method="POST"
                        action="{{ route('activities.cancel', $activity) }}"
                    >
                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="dropdown-item text-danger activity-cancel-button"
                        >
                            <span
                                class="material-icons align-middle me-2"
                                style="font-size: 18px;"
                            >
                                cancel
                            </span>

                            Cancel
                        </button>
                    </form>
                </li>

            @endif

        </ul>

    </div>

</td>

    </tr>

@empty

    <x-table-empty
    :colspan="8"
        message="No activities found."
    />

@endforelse