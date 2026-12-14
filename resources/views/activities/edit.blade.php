@extends('layouts.app')

@section('title', 'Edit Activity')

@section('content')

<div class="container-fluid py-4">

    <div
        class="d-flex justify-content-center align-items-center"
        style="min-height: calc(100vh - 120px);"
    >

        <div
            class="w-100"
            style="max-width: 720px;"
        >

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4">

                    <form
                        method="POST"
                        action="{{ route('activities.update', [
                            'activity' => $activity,
                            'from' => request('from'),
                        ]) }}"
                    >
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="updated_at" value="{{ $activity->updated_at->toISOString() }}">

                        @error('conflict')
                            <div class="alert alert-warning" role="alert">{{ $message }}</div>
                        @enderror

                        <div class="row g-4">

                            {{-- Title --}}
                            <div class="col-md-6">

                                <label
                                    for="title"
                                    class="form-label fw-semibold"
                                >
                                    Title
                                </label>

                                <input
                                    type="text"
                                    id="title"
                                    name="title"
                                    class="form-control @error('title') is-invalid @enderror"
                                    value="{{ old('title', $activity->title) }}"
                                    required
                                >

                                @error('title')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Category --}}
                            <div class="col-md-6">

                                <label
                                    for="activity_type"
                                    class="form-label fw-semibold"
                                >
                                    Category
                                </label>

                                <select
                                    id="activity_type"
                                    name="activity_type"
                                    class="form-select @error('activity_type') is-invalid @enderror"
                                    required
                                >
                                    @foreach ([
                                        'Fertilization',
                                        'Irrigation',
                                        'Pruning',
                                        'Pest Control',
                                        'Disease Treatment',
                                        'Weeding',
                                        'Harvesting',
                                        'Inspection',
                                        'Maintenance',
                                        'Other',
                                    ] as $type)

                                        <option
                                            value="{{ $type }}"
                                            @selected(
                                                old(
                                                    'activity_type',
                                                    $activity->activity_type
                                                ) === $type
                                            )
                                        >
                                            {{ $type }}
                                        </option>

                                    @endforeach
                                </select>

                                @error('activity_type')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Lot --}}
                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Lot
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    value="{{ $activity->lot?->lot_tag ?? 'Deleted Lot' }}"
                                    readonly
                                >

                                <input
                                    type="hidden"
                                    name="lot_id"
                                    value="{{ $activity->lot_id }}"
                                >

                            </div>

                            <div class="col-md-6">
                                <label for="assigned_to" class="form-label fw-semibold">
                                    Assign to Staff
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
                                            @selected(old('assigned_to', $activity->assigned_to) == $member->id)
                                        >
                                            {{ $member->username }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('assigned_to')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>


                            {{-- Scheduled Date --}}
                            <div class="col-md-6">

                                <x-date-picker
                                    name="scheduled_date"
                                    label="Scheduled Date"
                                    :value="old(
                                        'scheduled_date',
                                        $activity->scheduled_date->format('Y-m-d')
                                    )"
                                    :required="true"
                                    wrapper-class="mb-0"
                                />

                            </div>

                            <div class="col-md-6">
                                <label for="start_time" class="form-label fw-semibold">
                                    Start Time
                                </label>
                                <input
                                    type="time"
                                    id="start_time"
                                    name="start_time"
                                    value="{{ old('start_time', substr($activity->start_time ?? '', 0, 5)) }}"
                                    class="form-control @error('start_time') is-invalid @enderror"
                                    required
                                >
                                @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="end_time" class="form-label fw-semibold">
                                    End Time
                                </label>
                                <input
                                    type="time"
                                    id="end_time"
                                    name="end_time"
                                    value="{{ old('end_time', substr($activity->end_time ?? '', 0, 5)) }}"
                                    class="form-control @error('end_time') is-invalid @enderror"
                                    required
                                >
                                @error('end_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>


                            {{-- Description --}}
                            <div class="col-12">

                                <label
                                    for="description"
                                    class="form-label fw-semibold"
                                >
                                    Description
                                </label>

                                <textarea
                                    id="description"
                                    name="description"
                                    class="form-control @error('description') is-invalid @enderror"
                                    rows="4"
                                >{{ old('description', $activity->description) }}</textarea>

                                @error('description')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>


                        <div class="d-flex justify-content-end gap-2 mt-4">

<a
    href="{{ route('activities.index') }}"
    class="btn btn-sm btn-secondary text-white"
>
    Cancel
</a>

                            <button
                                type="submit"
                                class="btn btn-sm btn-primary text-white"
                            >
                                Save Changes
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
