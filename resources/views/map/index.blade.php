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
            class="btn btn-success"
        >

            <span class="material-icons align-middle">
                add
            </span>

            Create Lot

        </button>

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
{{-- 360 VIEWPOINT MODAL --}}
{{-- ========================= --}}

<div
    id="viewpoint-panorama-modal"
    class="viewpoint-panorama-modal"
    style="display: none;"
>

    <div class="viewpoint-panorama-container">

        <div class="viewpoint-panorama-header">

            <div class="fw-semibold">
                360 Viewpoint
            </div>

            <button
                type="button"
                id="close-viewpoint-panorama"
                class="btn btn-sm btn-light"
                aria-label="Close"
            >
                <span class="material-icons">
                    close
                </span>
            </button>

        </div>

        <div
            id="viewpoint-panorama"
            class="viewpoint-panorama"
        ></div>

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
    @include('map.partials.lot-upcoming-activity')
    @include('map.partials.lot-saved-viewpoint')
    @include('map.partials.delete-lot-confirmation')

@push('scripts')
    @vite('resources/js/map/index.js')
@endpush

@endsection
