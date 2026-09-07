@extends('layouts.app')

@section('title', 'Schedule Activity')

@section('content')

<div class="container-fluid py-4">

    <div class="mb-4">

        <h1 class="mb-1">
            Schedule Activity
        </h1>

        <p class="text-muted mb-0">
            Create a new scheduled activity for a mango lot.
        </p>

    </div>


    <div class="card">

        <div class="card-body">

            <form
                method="POST"
                action="{{ route('activities.store') }}"
            >

                @csrf


<div class="mb-3">

    <label
        for="lot_id"
        class="form-label"
    >
        Lot
    </label>

    @if ($selectedLot)

        <input
            type="hidden"
            name="lot_id"
            value="{{ $selectedLot->id }}"
        >

        <input
            type="text"
            id="lot_id"
            class="form-control"
            value="{{ $selectedLot->lot_tag }} — {{ $selectedLot->lot_name }}"
            disabled
        >

    @else

        <select
            id="lot_id"
            name="lot_id"
            class="form-select"
            required
        >

            <option value="">
                Select Lot
            </option>

            @foreach ($lots as $lot)

                <option
                    value="{{ $lot->id }}"
                    @selected(
                        old('lot_id') == $lot->id
                    )
                >
                    {{ $lot->lot_tag }}
                    —
                    {{ $lot->lot_name }}
                </option>

            @endforeach

        </select>

    @endif

</div>


                <div class="mb-3">

                    <label
                        for="activity_type"
                        class="form-label"
                    >
                        Activity Type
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
                                    old('activity_type') === $type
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


                <div class="mb-3">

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


                <div class="mb-3">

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


                <div class="mb-4">

                    <label
                        for="scheduled_at"
                        class="form-label"
                    >
                        Schedule
                    </label>

                    <input
                        type="datetime-local"
                        id="scheduled_at"
                        name="scheduled_at"
                        value="{{ old('scheduled_at') }}"
                        class="form-control @error('scheduled_at') is-invalid @enderror"
                        required
                    >

                    @error('scheduled_at')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="d-flex justify-content-end gap-2">

                    <a
                        href="{{ route('activities.index') }}"
                        class="btn btn-secondary"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Schedule Activity
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection