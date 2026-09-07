@extends('layouts.app')

@section('title', 'Activity Details')

@section('content')
<div class="container-fluid py-4">

    <div
        class="d-flex justify-content-between align-items-center mb-4"
    >

        <div>
            <h2 class="mb-1">
                Activity Details
            </h2>

            <p class="text-muted mb-0">
                View scheduled activity information.
            </p>
        </div>

@if (request('from') === 'map')

    <a
        href="{{ route('map.index', [
            'action' => 'view',
            'lot' => $activity->lot_id,
        ]) }}"
        class="btn btn-outline-secondary"
    >
        Back
    </a>

@else

    <a
        href="{{ route('activities.index') }}"
        class="btn btn-outline-secondary"
    >
        Back
    </a>

@endif

    </div>

    <div class="card">

        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        Activity
                    </label>

                    <div>
                        {{ $activity->title }}
                    </div>

                </div>

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        Status
                    </label>

                    <div>
                        {{ $activity->status }}
                    </div>

                </div>

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        Activity Type
                    </label>

                    <div>
                        {{ $activity->activity_type }}
                    </div>

                </div>

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        Scheduled At
                    </label>

                    <div>
                        {{ $activity->scheduled_at->format('M d, Y g:i A') }}
                    </div>

                </div>

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        Lot
                    </label>

                    <div>
                        {{ $activity->lot->lot_tag }}
                        —
                        {{ $activity->lot->lot_name }}
                    </div>

                </div>

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        Scheduled By
                    </label>

                    <div>
                        {{ $activity->creator?->username ?? 'Unknown' }}
                    </div>

                </div>

                <div class="col-12">

                    <label class="form-label fw-semibold">
                        Description
                    </label>

                    <div>
                        {{ $activity->description ?: 'No description.' }}
                    </div>

                </div>

                <div class="col-12">

                    <label class="form-label fw-semibold">
                        Remarks
                    </label>

                    <div>
                        {{ $activity->remarks ?: 'No remarks.' }}
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection