@extends('layouts.app')

@section('title', 'Activity Scheduling')

@section('content')

<div
    id="activities-page"
    class="container-fluid py-4"
>


{{-- Activity Controls --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">

    <div class="card-body p-3">

        <div
            class="d-flex justify-content-between align-items-center gap-3 flex-wrap"
        >

            {{-- Left: Search + Filters + Create --}}
            <div class="d-flex align-items-center gap-2 flex-wrap">

                <input
                    type="search"
                    id="activity-search"
                    class="form-control"
                    style="width: 320px;"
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
                        class="dropdown-menu dropdown-menu-start p-3 shadow"
                        style="width: 320px;"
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

                                    <option value="{{ $lot->id }}">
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

                                    <option value="{{ $type }}">
                                        {{ $type }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <x-date-picker
                            name="activity-date"
                            label="Specific Date"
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
                        <a
                            href="{{ route('activities.create') }}"
                            class="btn btn-success px-3"
                            id="schedule-activity-button"
                        >
                            <span
                                class="material-icons align-middle me-1"
                                style="font-size: 18px;"
                            >
                                event
                            </span>

                            Schedule Activity
                        </a>

                        <a
                            href="{{ route('activities.calendar') }}"
                            class="btn btn-outline-success px-3"
                        >
                            <span
                                class="material-icons align-middle me-1"
                                style="font-size: 18px;"
                            >
                                calendar_month
                            </span>
                            Calendar
                        </a>

            {{-- Right: Status Tabs --}}
            <div
                class="d-flex gap-2 ms-auto"
                id="activity-status-tabs"
            >

<button
    type="button"
    class="btn activity-status-button
        {{ $status === 'Scheduled'
            ? 'btn-secondary'
            : 'btn-outline-secondary' }}"
    data-status="Scheduled"
>
    Scheduled
</button>

<button
    type="button"
    class="btn activity-status-button
        {{ $status === 'Completed'
            ? 'btn-secondary'
            : 'btn-outline-secondary' }}"
    data-status="Completed"
>
    Completed
</button>

<button
    type="button"
    class="btn activity-status-button
        {{ $status === 'Cancelled'
            ? 'btn-secondary'
            : 'btn-outline-secondary' }}"
    data-status="Cancelled"
>
    Cancelled
</button>

            </div>

        </div>

    </div>

</div>


    {{-- Activity List Card --}}
    <div class="card border-0 shadow-sm rounded-4">

        {{-- List Header --}}
        <div class="card-body border-bottom">

    <div class="d-flex justify-content-between align-items-center">

        <h5 class="fw-bold mb-0">
            Activity List
        </h5>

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

            <table class="table table-hover align-middle mb-0">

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
