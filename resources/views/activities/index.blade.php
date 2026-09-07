@extends('layouts.app')

@section('title', 'Activity Scheduling')

@section('content')

<div
    id="activities-page"
    class="container-fluid py-4"
>

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1 class="mb-1">
                Activity Scheduling
            </h1>

            <p class="text-muted mb-0">
                Manage scheduled activities for mango lots.
            </p>
        </div>

        <a
            href="{{ route('map.index') }}?action=schedule-activity"
            class="btn btn-primary"
            id="schedule-activity-button"
        >
            Schedule Activity
        </a>

    </div>


    <div class="card">

        <div class="card-body">

            <div class="row g-3 mb-4">

                <div class="col-md-4">

                    <label
                        for="activity-search"
                        class="form-label"
                    >
                        Search
                    </label>

                    <input
                        type="search"
                        id="activity-search"
                        class="form-control"
                        placeholder="Search activity or lot..."
                    >

                </div>


                <div class="col-md-2">

                    <label
                        for="activity-lot"
                        class="form-label"
                    >
                        Lot
                    </label>

                    <select
                        id="activity-lot"
                        class="form-select"
                    >
                        <option value="">
                            All Lots
                        </option>
                    </select>

                </div>


                <div class="col-md-2">

                    <label
                        for="activity-type"
                        class="form-label"
                    >
                        Activity Type
                    </label>

                    <select
                        id="activity-type"
                        class="form-select"
                    >
                        <option value="">
                            All Types
                        </option>
                    </select>

                </div>


                <div class="col-md-2">

                    <label
                        for="activity-status"
                        class="form-label"
                    >
                        Status
                    </label>

                    <select
                        id="activity-status"
                        class="form-select"
                    >
                        <option value="">
                            All Statuses
                        </option>

                        <option value="Scheduled">
                            Scheduled
                        </option>

                        <option value="Completed">
                            Completed
                        </option>

                        <option value="Cancelled">
                            Cancelled
                        </option>

                    </select>

                </div>


                <div class="col-md-2">

                    <label
                        for="activity-date"
                        class="form-label"
                    >
                        Date
                    </label>

                    <input
                        type="date"
                        id="activity-date"
                        class="form-control"
                    >

                </div>

            </div>


            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="mb-0">
                    Activities
                </h5>

                <span
                    id="activity-count"
                    class="badge text-bg-secondary"
                >
                    {{ $activities->count() }}
                </span>

            </div>


            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>
                            <th>Activity</th>
                            <th>Lot</th>
                            <th>Scheduled At</th>
                            <th>Status</th>
                            <th>Scheduled By</th>
                            <th class="text-end">
                                Actions
                            </th>
                        </tr>

                    </thead>

                    <tbody id="activity-table-body">

                        @forelse ($activities as $activity)

                            <tr>

                                <td>

                                    <div class="fw-semibold">
                                        {{ $activity->title }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $activity->activity_type }}
                                    </small>

                                </td>


                                <td>

                                    <div class="fw-semibold">
                                        {{ $activity->lot->lot_tag }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $activity->lot->lot_name }}
                                    </small>

                                </td>


                                <td>
                                    {{ $activity->scheduled_at->format('M d, Y h:i A') }}
                                </td>


                                <td>
                                    {{ $activity->status }}
                                </td>


                                <td>
                                    {{ $activity->creator?->username ?? 'Deleted User' }}
                                </td>


                                <td class="text-end">

<a
    href="{{ route('activities.show', [
        'activity' => $activity,
        'from' => 'activities',
    ]) }}"
    class="btn btn-sm btn-outline-primary"
>
    View
</a>
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="6"
                                    class="text-center text-muted py-4"
                                >
                                    No activities found.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


</div>

@endsection