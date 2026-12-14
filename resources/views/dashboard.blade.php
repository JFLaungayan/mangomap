@extends('layouts.app')

@section('title', 'Dashboard')

@section('bodyClass', 'dashboard-page')

@section('content')

<div
    class="dashboard-container"
    id="dashboard-page"
    data-url="{{ route('dashboard.data') }}"
>

    {{-- =========================
        HEADER
    ========================= --}}

    <div class="dashboard-header">

        <div>
            <h1 class="dashboard-title">
                Dashboard
            </h1>

            <p class="dashboard-subtitle">
                Overview of mango lots and scheduled activities.
            </p>
        </div>

    </div>


    {{-- =========================
        SUMMARY
    ========================= --}}

    <div class="dashboard-summary-grid">

        <div class="dashboard-stat-card">

            <div class="dashboard-stat-icon">
                <span class="material-icons">
                    park
                </span>
            </div>

            <div class="dashboard-stat-content">

                <span class="dashboard-stat-label">
                    Total Lots
                </span>

                <strong
                    class="dashboard-stat-value"
                    id="dashboard-total-lots"
                >
                    —
                </strong>

                <span class="dashboard-stat-description">
                    Registered lots
                </span>

            </div>

        </div>


        <div class="dashboard-stat-card">

            <div class="dashboard-stat-icon">
                <span class="material-icons">
                    check_circle
                </span>
            </div>

            <div class="dashboard-stat-content">

                <span class="dashboard-stat-label">
                    Active Lots
                </span>

                <strong
                    class="dashboard-stat-value"
                    id="dashboard-active-lots"
                >
                    —
                </strong>

                <span class="dashboard-stat-description">
                    Currently active
                </span>

            </div>

        </div>


        <div class="dashboard-stat-card">

            <div class="dashboard-stat-icon">
                <span class="material-icons">
                    event
                </span>
            </div>

            <div class="dashboard-stat-content">

                <span class="dashboard-stat-label">
                    Scheduled Activities
                </span>

                <strong
                    class="dashboard-stat-value"
                    id="dashboard-scheduled"
                >
                    —
                </strong>

                <span class="dashboard-stat-description">
                    Currently scheduled
                </span>

            </div>

        </div>


        <div class="dashboard-stat-card">

            <div class="dashboard-stat-icon">
                <span class="material-icons">
                    task_alt
                </span>
            </div>

            <div class="dashboard-stat-content">

                <span class="dashboard-stat-label">
                    Completed Activities
                </span>

                <strong
                    class="dashboard-stat-value"
                    id="dashboard-completed"
                >
                    —
                </strong>

                <span class="dashboard-stat-description">
                    Completed activities
                </span>

            </div>

        </div>

    </div>


    {{-- =========================
        UPCOMING ACTIVITIES
    ========================= --}}

    <section class="dashboard-card">

        <div class="dashboard-card-header">

            <div>
                <h2 class="dashboard-card-title">
                    Upcoming Activities
                </h2>

                <span class="dashboard-card-subtitle">
                    Scheduled activities for the selected period
                </span>
            </div>

            <div class="dashboard-card-header-actions">

                <select
                    class="form-select form-select-sm dashboard-filter"
                    id="upcoming-activities-filter"
                >
                    <option value="today">
                        Today
                    </option>

                    <option value="7days" selected>
                        Next 7 Days
                    </option>

                    <option value="month">
                        This Month
                    </option>
                </select>

                <a
                    href="{{ route('activities.index') }}"
                    class="dashboard-card-link"
                >
                    View All
                </a>

            </div>

        </div>


        <div class="dashboard-table-wrapper">

            <table class="dashboard-table">

                <thead>
                    <tr>
                        <th>Activity</th>
                        <th>Lot</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Assigned Staff</th>
                    </tr>
                </thead>

                <tbody id="dashboard-upcoming-body">
                </tbody>

            </table>

        </div>

    </section>


    {{-- =========================
        RECENT + STATISTICS
    ========================= --}}

    <div class="dashboard-two-column">


        {{-- RECENT ACTIVITIES --}}

        <section class="dashboard-card">

            <div class="dashboard-card-header">

                <div>
                    <h2 class="dashboard-card-title">
                        Recent Activities
                    </h2>

                    <span class="dashboard-card-subtitle">
                        Activity records for the selected period
                    </span>
                </div>

                <div class="dashboard-card-header-actions">

                    <select
                        class="form-select form-select-sm dashboard-filter"
                        id="recent-activities-filter"
                    >
                        <option value="today">
                            Today
                        </option>

                        <option value="7days">
                            Last 7 Days
                        </option>

                        <option value="month" selected>
                            This Month
                        </option>
                    </select>

                    <a
                        href="{{ route('activities.index') }}"
                        class="dashboard-card-link"
                    >
                        View All
                    </a>

                </div>

            </div>


            <div
                class="dashboard-activity-list"
                id="dashboard-recent-list"
            >
            </div>

        </section>


        {{-- ACTIVITY STATISTICS --}}

        <section class="dashboard-card">

            <div class="dashboard-card-header">

                <div>
                    <h2 class="dashboard-card-title">
                        Activity Statistics
                    </h2>

                    <span class="dashboard-card-subtitle">
                        Activity status for the selected period
                    </span>
                </div>

                <select
                    class="form-select form-select-sm dashboard-filter"
                    id="activity-statistics-filter"
                >
                    <option value="today">
                        Today
                    </option>

                    <option value="7days">
                        Next 7 Days
                    </option>

                    <option value="month" selected>
                        This Month
                    </option>
                </select>

            </div>


            <div class="dashboard-statistics-content">

                <div class="dashboard-pie-chart">

                    <div class="dashboard-pie-chart-inner">

                        <strong id="dashboard-statistics-total">
                            0
                        </strong>

                        <span>
                            Activities
                        </span>

                    </div>

                </div>


                <div class="dashboard-statistics-legend">

                    <div class="dashboard-legend-item">

                        <span class="dashboard-legend-indicator scheduled"></span>

                        <span class="dashboard-legend-name">
                            Scheduled
                        </span>

                        <strong id="dashboard-statistics-scheduled">
                            0
                        </strong>

                    </div>


                    <div class="dashboard-legend-item">

                        <span class="dashboard-legend-indicator completed"></span>

                        <span class="dashboard-legend-name">
                            Completed
                        </span>

                        <strong id="dashboard-statistics-completed">
                            0
                        </strong>

                    </div>


                    <div class="dashboard-legend-item">

                        <span class="dashboard-legend-indicator cancelled"></span>

                        <span class="dashboard-legend-name">
                            Cancelled
                        </span>

                        <strong id="dashboard-statistics-cancelled">
                            0
                        </strong>

                    </div>

                </div>

            </div>

        </section>

    </div>


    {{-- =========================
        QUICK ACTIONS
    ========================= --}}

    <section class="dashboard-card dashboard-quick-actions-card">

        <div class="dashboard-card-header">

            <div>
                <h2 class="dashboard-card-title">
                    Quick Actions
                </h2>

                <span class="dashboard-card-subtitle">
                    Common lot and activity tasks
                </span>
            </div>

        </div>


        <div class="dashboard-quick-actions">

            <a
                href="{{ route('map.index') }}?action=create"
                class="dashboard-action-button dashboard-action-primary"
            >
                <span class="material-icons">
                    add_location_alt
                </span>

                <span>
                    Add Lot
                </span>
            </a>


            <a
                href="{{ route('activities.create') }}"
                class="dashboard-action-button"
            >
                <span class="material-icons">
                    event_available
                </span>

                <span>
                    Schedule Activity
                </span>
            </a>


            <a
                href="{{ route('lots.index') }}"
                class="dashboard-action-button"
            >
                <span class="material-icons">
                    format_list_bulleted
                </span>

                <span>
                    View Lots
                </span>
            </a>


            <a
                href="{{ route('activities.index') }}"
                class="dashboard-action-button"
            >
                <span class="material-icons">
                    event_note
                </span>

                <span>
                    View Activities
                </span>
            </a>

        </div>

    </section>

</div>

@push('scripts')
    @vite('resources/js/dashboard/index.js')
@endpush

@endsection