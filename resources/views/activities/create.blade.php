@extends('layouts.app')

@section('title', 'Schedule Activity')

@section('content')

<div class="container-fluid py-4">

    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6 col-xl-5">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <form
                        method="POST"
                        action="{{ route('activities.store') }}"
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
@if ($selectedLot)

    <input
        type="hidden"
        name="lot_id"
        value="{{ $selectedLot->id }}"
    >

    <input
        type="text"
        class="form-control"
        value="{{ $selectedLot->lot_tag }} - {{ $selectedLot->lot_name }}"
        disabled
    >

@else

    <select
        id="lot_id"
        name="lot_id"
        class="form-select @error('lot_id') is-invalid @enderror"
        required
    >
        <option value="">
            Select Lot
        </option>

        @foreach ($lots as $lot)
            <option
                value="{{ $lot->id }}"
                @selected(old('lot_id') == $lot->id)
            >
                {{ $lot->lot_tag }} - {{ $lot->lot_name }}
            </option>
        @endforeach
    </select>

    @error('lot_id')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

@endif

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
        for="scheduled_date"
        class="form-label"
    >
        Schedule Date
    </label>

    <input
        type="date"
        id="scheduled_date"
        name="scheduled_date"
        value="{{ old('scheduled_date') }}"
        class="form-control @error('scheduled_date') is-invalid @enderror"
        required
    >

    @error('scheduled_date')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

                        <div class="d-flex justify-content-end gap-2">

<a
    href="{{
        request('from') === 'map'
            ? route('map.index', [
                'action' => 'view',
                'lot' => request('lot'),
            ])
            : route('activities.index')
    }}"
    class="btn btn-sm btn-secondary text-white"
>
    Cancel
</a>

                            <button
                                type="submit"
                                class="btn btn-sm btn-primary text-white"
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

@endsection