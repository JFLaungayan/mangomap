@extends('layouts.app')

@section('title', 'Lot Management')

@section('content')

<div
    id="lots-page"
    class="container-fluid py-4"
    data-url="{{ route('lots.index') }}"
>



{{-- Search & Filters --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">

    <div class="card-body p-3">

        <div class="d-flex align-items-center gap-2 flex-wrap">

            {{-- Search --}}
            <input
                type="search"
                id="lot-search"
                class="form-control"
                style="width: 320px;"
                placeholder="Search lot tag or lot name..."
            >


            {{-- Filter Dropdown --}}
            <div class="dropdown">

                <button
                    type="button"
                    class="btn btn-outline-secondary dropdown-toggle px-3"
                    data-bs-toggle="dropdown"
                    data-bs-auto-close="outside"
                    aria-expanded="false"
                >
                    <span
                        class="material-icons align-middle me-1"
                        style="font-size: 18px;"
                    >
                        filter_list
                    </span>

                    Filters
                </button>


                <div
                    class="dropdown-menu dropdown-menu-start p-3 shadow"
                    style="width: 300px;"
                >

                    <div class="mb-3">

                        <label
                            for="lot-status"
                            class="form-label small fw-semibold"
                        >
                            Status
                        </label>

                        <select
                            id="lot-status"
                            class="form-select"
                        >
                            <option value="">
                                All
                            </option>

                            <option value="Active">
                                Active
                            </option>

                            <option value="Inactive">
                                Inactive
                            </option>
                        </select>

                    </div>


                    <div class="mb-3">

                        <label
                            for="lot-sort"
                            class="form-label small fw-semibold"
                        >
                            Order By
                        </label>

                        <select
                            id="lot-sort"
                            class="form-select"
                        >
                            <option value="">
                                Default (ID)
                            </option>

                            <option value="asc">
                                Lot Tag: A - Z
                            </option>

                            <option value="desc">
                                Lot Tag: Z - A
                            </option>
                        </select>

                    </div>


                    <div class="d-flex justify-content-end gap-2">

                        <button
                            type="button"
                            id="lot-clear-button"
                            class="btn btn-secondary"
                        >
                            Clear
                        </button>

                        <button
                            type="button"
                            id="lot-apply-filter"
                            class="btn btn-success"
                        >
                            Apply
                        </button>

                    </div>

                </div>

            </div>


            {{-- Create Lot --}}
            <a
                href="{{ url('/map') }}?action=create"
                class="button-82-pushable lots-create-button text-decoration-none"
            >
                <span class="button-82-shadow" aria-hidden="true"></span>
                <span class="button-82-edge" aria-hidden="true"></span>
                <span class="button-82-front">
                    <span
                        class="material-icons align-middle"
                        style="font-size: 18px;"
                    >
                        add_location_alt
                    </span>

                    Create Lot
                </span>
            </a>

        </div>

    </div>

</div>


    {{-- ========================= --}}
    {{-- LOT LIST --}}
    {{-- ========================= --}}

    <div
        class="card border-0 shadow-sm rounded-4"
    >
{{-- ========================= --}}
{{-- LOT LIST --}}
{{-- ========================= --}}

<div class="card border-0 shadow-sm rounded-4">

    {{-- List Header --}}
    <div class="card-body border-bottom">

        <div class="d-flex justify-content-between align-items-center">

            <h5 class="fw-bold mb-0">
                Lot List
            </h5>

            <div id="lot-pagination">
                <x-table-pagination
                    :paginator="$lots"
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
                        ID
                    </th>

                    <th>
                        Lot Tag
                    </th>

                    <th>
                        Lot Name
                    </th>

                    <th>
                        Trees
                    </th>

                    <th>
                        Description
                    </th>

                    <th>
                        Status
                    </th>

                    <th class="text-center">
                        Actions
                    </th>

                </tr>

            </thead>


            {{-- Loading State --}}
            <tbody
                id="lot-table-loader"
                class="d-none"
            >

                <tr>

                    <td
                        colspan="7"
                        class="text-center py-4"
                    >
                        <x-loading
                            class="justify-content-center"
                            text="Loading lots..."
                        />
                    </td>

                </tr>

            </tbody>


            {{-- Lot Rows --}}
            <tbody
                id="lot-table-body"
                data-url="{{ route('lots.index') }}"
            >

                @include('lots.partials.rows')

            </tbody>

        </table>

    </div>

</div>

    </div>

</div>

@push('scripts')
    @vite('resources/js/lots/index.js')
@endpush

@endsection
