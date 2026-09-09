@extends('layouts.app')

@section('title', 'Activity Scheduling')

@section('content')

<div
    id="activities-page"
    class="container-fluid py-4"
>

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">
                Activity Scheduling
            </h2>

            <p class="text-muted mb-0">
                Manage scheduled activities for mango lots.
            </p>
        </div>

        <a
            href="{{ route('activities.create') }}"
            class="btn btn-success px-4"
            id="schedule-activity-button"
        >
            <span
                class="material-icons align-middle"
                style="font-size: 18px;"
            >
                event
            </span>

            Schedule Activity
        </a>

    </div>


    {{-- Status Tabs --}}
    <div
    class="d-flex gap-2 mb-4"
    id="activity-status-tabs"
>

    <button
        type="button"
        class="btn activity-status-button
            {{ $status === 'Scheduled'
                ? 'btn-success'
                : 'btn-outline-success' }}"
        data-status="Scheduled"
    >
        Scheduled
    </button>

    <button
        type="button"
        class="btn activity-status-button
            {{ $status === 'Completed'
                ? 'btn-success'
                : 'btn-outline-success' }}"
        data-status="Completed"
    >
        Completed
    </button>

    <button
        type="button"
        class="btn activity-status-button
            {{ $status === 'Cancelled'
                ? 'btn-success'
                : 'btn-outline-success' }}"
        data-status="Cancelled"
    >
        Cancelled
    </button>

</div>  


    {{-- Search & Filters --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-3">

            <div class="row g-3">

                <div class="col-md-4">

                    <label class="form-label small fw-semibold">
                        Search
                    </label>

                    <input
                        type="search"
                        id="activity-search"
                        class="form-control"
                        placeholder="Search activity or lot..."
                        value="{{ $search }}"
                    >

                </div>


                <div class="col-md-2">

                    <label class="form-label small fw-semibold">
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


                <div class="col-md-2">

                    <label class="form-label small fw-semibold">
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


                <div class="col-md-2">

                    <label class="form-label small fw-semibold">
                        Date
                    </label>

                    <input
                        type="date"
                        id="activity-date"
                        class="form-control"
                    >

                </div>


                <div class="col-md-2 d-flex align-items-end">

                    <button
                        type="button"
                        id="activity-clear-button"
                        class="btn btn-secondary w-100"
                    >
                        <span
                            class="material-icons align-middle"
                            style="font-size: 16px;"
                        >
                            clear
                        </span>
                        Clear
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
                    id="activity-table-body"
                    data-url="{{ route('activities.index') }}"
                >
                    @include('activities.partials.rows')
                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection