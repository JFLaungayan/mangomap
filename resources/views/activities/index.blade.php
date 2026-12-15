@extends('layouts.app')

@section('title', 'Activity Scheduling')

@section('content')

<div
    id="activities-page"
    class="container-fluid py-4 activity-index-page"
>

@include('activities.partials.page-header')

{{-- Activity Controls --}}
<div class="card activity-index-controls border-0 shadow-sm rounded-4 mb-4">

    <div class="card-body p-3">

        <div class="activity-index-controls-heading mb-3">
            <span class="activity-index-controls-icon material-icons" aria-hidden="true">manage_search</span>
            <div>
                <h2 class="h6 fw-bold mb-1">Find activities</h2>
                <p class="text-muted small mb-0">Search by activity or lot, or narrow the schedule with filters.</p>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap activity-index-toolbar">

            {{-- Left: Search + Filters + Create --}}
            <div class="d-flex align-items-center gap-2 flex-wrap activity-index-search-tools">

                <input
                    type="search"
                    id="activity-search"
                    class="form-control activity-search-control"
                    aria-label="Search activities"
                    placeholder="Search activity or lot..."
                    value="{{ $search }}"
                >

                <div class="dropdown">

                    <button
                        type="button"
                        class="btn btn-outline-secondary dropdown-toggle px-3"
                        data-bs-toggle="dropdown"
                        data-bs-auto-close="outside"
                        aria-expanded="false"
                    >
                        <span
                            class="material-icons align-middle me-1"
                            style="font-size: 18px;"
                        >
                            filter_list
                        </span>

                        Filters
                    </button>

                    <div
                        class="dropdown-menu dropdown-menu-start p-3 shadow activity-filter-menu"
                    >

                        <div class="mb-3">

                            <label
                                for="activity-lot"
                                class="form-label small fw-semibold"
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

                                @foreach ($lots as $lot)

                                <option value="{{ $lot->id }}" @selected((string) $lotId === (string) $lot->id)>
                                        {{ $lot->lot_tag }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <div class="mb-3">

                            <label
                                for="activity-type"
                                class="form-label small fw-semibold"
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

                                @foreach ($activityTypes as $type)

                                    <option value="{{ $type }}" @selected($activityType === $type)>
                                        {{ $type }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <x-date-picker
                            name="activity-date"
                            label="Specific Date"
                            :value="$date"
                            wrapper-class="mb-3"
                            label-class="form-label small fw-semibold"
                        />


                        <div class="mb-3">

                            <label class="form-label small fw-semibold">
                                Quick Date
                            </label>

                            <div class="d-flex flex-wrap gap-2">

                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-success activity-date-filter"
                                    data-date-filter="today"
                                >
                                    Today
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-success activity-date-filter"
                                    data-date-filter="next7"
                                >
                                    Next 7 Days
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-success activity-date-filter"
                                    data-date-filter="month"
                                >
                                    This Month
                                </button>

                            </div>

                        </div>


                        <div class="d-flex justify-content-end gap-2">

                            <button
                                type="button"
                                id="activity-clear-button"
                                class="btn btn-secondary"
                            >
                                Clear
                            </button>

                            <button
                                type="button"
                                id="activity-apply-filter"
                                class="btn btn-success"
                            >
                                Apply
                            </button>

                        </div>
                    </div>

                </div>

            </div>
        </div>

    </div>

</div>

<div class="activity-calendar-month-toolbar d-flex justify-content-between align-items-center gap-3 flex-wrap mb-3">
    <div class="activity-section-heading">
        <span class="activity-section-heading-icon material-icons" aria-hidden="true">calendar_month</span>
        <div>
            <h2 class="h5 fw-bold mb-0">Calendar</h2>
            <span class="small text-muted">{{ $monthStart->format('F Y') }}</span>
        </div>
    </div>
    <div class="activity-calendar-toolbar d-flex gap-2 flex-wrap">
        <a href="{{ route('activities.index', array_filter(['month' => $monthStart->copy()->subMonth()->format('Y-m'), 'status' => $status, 'search' => $search, 'lot' => $lotId, 'activity_type' => $activityType, 'date' => $date, 'date_filter' => $dateFilter])) }}" class="btn btn-outline-secondary activity-calendar-nav-button" aria-label="Previous month">
            <span class="material-icons align-middle" aria-hidden="true">chevron_left</span>
        </a>
        <a href="{{ route('activities.index', array_filter(['status' => $status, 'search' => $search, 'lot' => $lotId, 'activity_type' => $activityType, 'date' => $date, 'date_filter' => $dateFilter])) }}" class="btn btn-outline-secondary activity-calendar-nav-button">This Month</a>
        <a href="{{ route('activities.index', array_filter(['month' => $monthStart->copy()->addMonth()->format('Y-m'), 'status' => $status, 'search' => $search, 'lot' => $lotId, 'activity_type' => $activityType, 'date' => $date, 'date_filter' => $dateFilter])) }}" class="btn btn-outline-secondary activity-calendar-nav-button" aria-label="Next month">
            <span class="material-icons align-middle" aria-hidden="true">chevron_right</span>
        </a>
    </div>
</div>

<div id="activity-calendar" class="card activity-calendar-card border-0 shadow-sm mb-4" data-month="{{ $monthStart->format('Y-m') }}">
    <div class="card-body activity-calendar-card-body p-2 p-md-3">
        @include('activities.partials.calendar-grid')
    </div>
</div>


    {{-- Activity List Card --}}
    <div class="card activity-index-list-card border-0 shadow-sm rounded-4">

        {{-- List Header --}}
        <div class="card-body activity-index-list-heading border-bottom">

    <div class="d-flex justify-content-between align-items-center">

        <div class="activity-section-heading">
            <span class="activity-section-heading-icon material-icons" aria-hidden="true">view_list</span>
            <div>
                <h2 class="h5 fw-bold mb-0">Activity List</h2>
                <span class="small text-muted">{{ $activities->total() }} matching activities</span>
            </div>
        </div>

<div id="activity-pagination">
    <x-table-pagination
        :paginator="$activities"
        ajax
    />
</div>

    </div>

</div>


        {{-- Table --}}
        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0 activity-index-table">

                <thead class="table-light">

                    <tr>

                        <th class="ps-4">
                            Title
                        </th>

                        <th>
                            Category
                        </th>

                        <th>
                            Lot
                        </th>

                        <th>
                            Date
                        </th>

                        <th>
                            Assigned To
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Scheduled By
                        </th>

                        <th class="text-center">
                            Actions
                        </th>

                    </tr>

                </thead>


<tbody
    id="activity-table-loader"
    class="d-none"
>
    <tr>
        <td
            colspan="8"
            class="text-center py-4"
        >
            <x-loading
                class="justify-content-center"
                text="Loading activities..."
            />
        </td>
    </tr>
</tbody>

<tbody
    id="activity-table-body"
    data-url="{{ route('activities.index') }}"
>
    @include('activities.partials.rows')
</tbody>
            </table>

        </div>

    </div>

</div>

@push('scripts')
    @vite('resources/js/activities/index.js')
@endpush

@endsection
