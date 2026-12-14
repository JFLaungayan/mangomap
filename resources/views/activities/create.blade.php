@extends('layouts.app')

@section('title', 'Schedule Activity')

@section('content')

<div class="container-fluid py-4 activity-form-page">

    <div class="activity-form-heading mb-4">
        <div class="activity-form-heading-icon" aria-hidden="true">
            <span class="material-icons">event_available</span>
        </div>
        <div>
            <h1 class="h3 fw-bold mb-1">Schedule Activity</h1>
            <p class="text-muted mb-0">Plan and assign a mango production activity.</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8 col-xl-7">

            <div class="card activity-form-card border-0 shadow-sm">
                <div class="card-body p-4">

                    <form
                        method="POST"
                        action="{{ route('activities.store') }}"
                        class="activity-form"
                    >
                        @csrf
@if (request('from') === 'map')

    <input
        type="hidden"
        name="from"
        value="map"
    >

    <input
        type="hidden"
        name="return_lot"
        value="{{ request('lot') }}"
    >

@endif
                        <div class="row g-3 activity-form-grid">
                            <div class="col-12">
                                <div class="activity-form-section-heading">
                                    <span class="material-icons" aria-hidden="true">spa</span>
                                    <div>
                                        <h2 class="h6 mb-1">Activity details</h2>
                                        <p class="text-muted small mb-0">Choose the orchard, activity, and staff member.</p>
                                    </div>
                                </div>
                            </div>

@if ($selectedLot)

    <input
        type="hidden"
        name="lot_id"
        value="{{ $selectedLot->id }}"
    >

    <div class="col-md-6">
        <label for="selected_lot_display" class="form-label fw-semibold">Lot</label>
        <input
            type="text"
            id="selected_lot_display"
            class="form-control"
            value="{{ $selectedLot->lot_tag }} - {{ $selectedLot->lot_name }}"
            readonly
        >
        <div class="form-text">This activity will be linked to the selected lot.</div>
    </div>

@else

    <div class="col-md-6">
        <label for="lot_id" class="form-label fw-semibold">Lot</label>
        <select
            id="lot_id"
            name="lot_id"
            class="form-select @error('lot_id') is-invalid @enderror"
            required
        >
            <option value="">Select Lot</option>
            @foreach ($lots as $lot)
                <option value="{{ $lot->id }}" @selected(old('lot_id') == $lot->id)>
                    {{ $lot->lot_tag }} - {{ $lot->lot_name }}
                </option>
            @endforeach
        </select>
        @error('lot_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

@endif

                        <div class="col-md-6">
                            <label for="assigned_to" class="form-label">
                                 Staff
                            </label>

                            <select
                                id="assigned_to"
                                name="assigned_to"
                                class="form-select @error('assigned_to') is-invalid @enderror"
                                required
                            >
                                <option value="">Select active staff</option>
                                @foreach ($staff as $member)
                                    <option
                                        value="{{ $member->id }}"
                                        @selected(old('assigned_to') == $member->id)
                                    >
                                        {{ $member->username }}
                                    </option>
                                @endforeach
                            </select>

                            @error('assigned_to')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label
                                for="activity_type"
                                class="form-label"
                            >
                                Mango Production Activity
                            </label>

                            <select
                                id="activity_type"
                                name="activity_type"
                                class="form-select @error('activity_type') is-invalid @enderror"
                                required
                            >
                                <option value="">
                                    Select Activity Type
                                </option>

                                @foreach ($activityTypeGroups as $group => $types)
                                    <optgroup label="{{ $group }}">
                                        @foreach ($types as $type)
                                            <option value="{{ $type }}" @selected(old('activity_type') === $type)>
                                                {{ $type }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>

                            @error('activity_type')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label
                                for="title"
                                class="form-label"
                            >
                                Title
                            </label>

                            <input
                                type="text"
                                id="title"
                                name="title"
                                value="{{ old('title') }}"
                                class="form-control @error('title') is-invalid @enderror"
                                maxlength="255"
                                required
                            >

                            @error('title')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label
                                for="description"
                                class="form-label"
                            >
                                Description
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                class="form-control @error('description') is-invalid @enderror"
                                rows="4"
                            >{{ old('description') }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                            <div class="col-12">
                                <div class="activity-form-section-heading activity-form-section-heading-spaced">
                                    <span class="material-icons" aria-hidden="true">schedule</span>
                                    <div>
                                        <h2 class="h6 mb-1">Schedule</h2>
                                        <p class="text-muted small mb-0">Set the date and working hours.</p>
                                    </div>
                                </div>
                            </div>

                            <x-date-picker
                                name="scheduled_date"
                                label="Schedule Date"
                                :value="old('scheduled_date')"
                                :required="true"
                                wrapper-class="col-md-6"
                            />

                            <div class="col-md-6">
                                <label for="start_time" class="form-label">Start Time</label>
                                <input
                                    type="time"
                                    id="start_time"
                                    name="start_time"
                                    value="{{ old('start_time') }}"
                                    class="form-control @error('start_time') is-invalid @enderror"
                                    required
                                >
                                @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="end_time" class="form-label">End Time</label>
                                <input
                                    type="time"
                                    id="end_time"
                                    name="end_time"
                                    value="{{ old('end_time') }}"
                                    class="form-control @error('end_time') is-invalid @enderror"
                                    required
                                >
                                @error('end_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="activity-form-actions d-flex justify-content-end gap-2 pt-3 mt-4">

<a
    href="{{
        request('from') === 'map'
            ? route('map.index', [
                'action' => 'view',
                'lot' => request('lot'),
            ])
            : route('activities.index')
    }}"
    class="btn btn-outline-secondary"
>
    Cancel
</a>

                            <button
                                type="submit"
                                class="btn btn-success"
                            >
                                Schedule Activity
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@push('scripts')
    @vite('resources/js/activities/forms.js')
@endpush

@endsection
