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


                            {{-- Scheduled Date --}}
                            <div class="col-md-6">

                                <label
                                    for="scheduled_date"
                                    class="form-label fw-semibold"
                                >
                                    Scheduled Date
                                </label>

                                <input
                                    type="date"
                                    id="scheduled_date"
                                    name="scheduled_date"
                                    class="form-control @error('scheduled_date') is-invalid @enderror"
                                    value="{{ old(
                                        'scheduled_date',
                                        $activity->scheduled_date->format('Y-m-d')
                                    ) }}"
                                    required
                                >

                                @error('scheduled_date')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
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

@endsection