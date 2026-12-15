@extends('layouts.app')

@section('bodyClass', 'map-page')

@section('content')

<div id="map">

@include('map.partials.create-lot-panel')

{{-- ========================= --}}
{{-- VIEW EXISTING LOT PANEL --}}
{{-- ========================= --}}

@include('map.partials.lot-details-panel')


@include('map.partials.edit-lot-panel')


    {{-- ========================= --}}
    {{-- SEARCH --}}
    {{-- ========================= --}}

    <div class="map-search">

        <input
            type="text"
            id="map-search"
            placeholder="Search..."
        >

        <button
            type="button"
            id="map-search-button"
        >
            <span class="material-icons">
                search
            </span>
        </button>
<div
    id="map-search-results"
    class="map-search-results d-none"
></div>
    </div>


    {{-- ========================= --}}
    {{-- LOT CONTROLS --}}
    {{-- ========================= --}}

    <div class="map-lot-controls">

        <button
            type="button"
            id="create-lot-button"
            class="button-82-pushable"
        >
            <span class="button-82-shadow" aria-hidden="true"></span>
            <span class="button-82-edge" aria-hidden="true"></span>
            <span class="button-82-front">
                <span class="material-icons align-middle">
                    add
                </span>

                Create Lot
            </span>
        </button>

        <div class="map-display-control">
            <button
                type="button"
                id="map-display-toggle"
                class="button-82-pushable map-display-toggle"
                aria-expanded="false"
                aria-controls="map-display-menu"
            >
                <span class="button-82-shadow" aria-hidden="true"></span>
                <span class="button-82-edge" aria-hidden="true"></span>
                <span class="button-82-front">
                    <span class="material-icons" aria-hidden="true">layers</span>
                    Layer
                    <span class="material-icons map-display-chevron" aria-hidden="true">expand_more</span>
                </span>
            </button>

            <div id="map-display-menu" class="map-display-menu" hidden>
                <fieldset class="map-display-section">
                    <legend>Map style</legend>
                    <label class="map-display-option">
                        <input type="radio" name="map-style" value="satellite" checked>
                        <span class="map-display-option-icon material-icons" aria-hidden="true">satellite_alt</span>
                        <span>Satellite</span>
                    </label>
                    <label class="map-display-option">
                        <input type="radio" name="map-style" value="street">
                        <span class="map-display-option-icon material-icons" aria-hidden="true">map</span>
                        <span>Street map</span>
                    </label>
                </fieldset>

                <fieldset class="map-display-section">
                    <legend>Lot layers</legend>
                    <label class="map-display-option">
                        <input type="checkbox" id="toggle-lot-pins" checked>
                        <span class="map-display-option-icon material-icons" aria-hidden="true">location_on</span>
                        <span>Lot pins</span>
                    </label>
                    <label class="map-display-option">
                        <input type="checkbox" id="toggle-lot-boundaries" checked>
                        <span class="map-display-option-icon material-icons" aria-hidden="true">pentagon</span>
                        <span>Boundaries</span>
                    </label>
                </fieldset>
            </div>
        </div>

    </div>


{{-- ========================= --}}
{{-- COORDINATE ENTRY PANEL --}}
{{-- ========================= --}}

<div
    id="lot-coordinate-panel"
    class="lot-details-panel"
    style="display: none;"
>

    <div class="lot-details-header">

        <div>
            <h5 class="mb-1 fw-bold">
                Enter Coordinates
            </h5>

            <small class="text-muted">
                Add at least three points to create the lot boundary
            </small>
        </div>

    </div>

    <div class="lot-details-body">

        <div
            id="lot-coordinate-list"
        ></div>

        <button
            type="button"
            id="add-coordinate-row"
            class="btn btn-outline-success w-100 mt-2"
        >
            <span class="material-icons align-middle">
                add
            </span>

            Add Point
        </button>

    </div>

    <div class="lot-details-footer">

        <button
            type="button"
            id="cancel-coordinate-entry"
            class="btn btn-light"
        >
            Cancel
        </button>

        <button
            type="button"
            id="confirm-coordinate-entry"
            class="btn btn-success"
        >
            Create
        </button>

    </div>

</div>
    {{-- ========================= --}}
    {{-- ZOOM --}}
    {{-- ========================= --}}

    <div class="map-zoom">

        <button
            type="button"
            id="map-zoom-in"
        >
            <span class="material-icons">
                add
            </span>
        </button>

        <button
            type="button"
            id="map-zoom-out"
        >
            <span class="material-icons">
                remove
            </span>
        </button>

    </div>

</div>


    {{-- ========================= --}}
    {{-- DYNAMIC UI TEMPLATES --}}
    {{-- ========================= --}}

    @include('map.partials.lot-coordinate-row')
    @include('map.partials.lot-search-result')
    @include('map.partials.delete-lot-confirmation')

@push('scripts')
    @vite('resources/js/map/index.js')
@endpush

@endsection
