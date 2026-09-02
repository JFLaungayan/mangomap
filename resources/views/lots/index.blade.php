@extends('layouts.app')

@section('title', 'Lot Management')

@section('content')

<div
    id="lots-page"
    class="container-fluid py-4"
    data-url="{{ route('lots.index') }}"
>

    {{-- ========================= --}}
    {{-- PAGE HEADER --}}
    {{-- ========================= --}}

    <div
        class="d-flex justify-content-between align-items-center mb-4"
    >

        <div>

            <h2 class="fw-bold mb-1">
                Lot Management
            </h2>

            <p class="text-muted mb-0">
                Manage mango lots and their information.
            </p>

        </div>

        <a
            href="{{ url('/map') }}?action=create"
            class="btn btn-success px-4"
        >

            <span
                class="material-icons align-middle"
                style="font-size: 18px;"
            >
                add_location_alt
            </span>

            Create Lot

        </a>

    </div>


    {{-- ========================= --}}
    {{-- SEARCH & FILTERS --}}
    {{-- ========================= --}}

    <div
        class="card border-0 shadow-sm rounded-4 mb-4"
    >

        <div class="card-body p-3">

            <div class="row g-3">


                {{-- SEARCH --}}

                <div class="col-md-6">

                    <label
                        for="lot-search"
                        class="form-label small fw-semibold"
                    >
                        Search
                    </label>

                    <input
                        type="text"
                        id="lot-search"
                        class="form-control"
                        placeholder="Search lot tag or lot name..."
                    >

                </div>


                {{-- STATUS --}}

                <div class="col-md-2">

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


                {{-- ORDER BY --}}

                <div class="col-md-2">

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


                {{-- CLEAR --}}

                <div
                    class="col-md-2 d-flex align-items-end"
                >

                    <button
                        type="button"
                        id="lot-clear-button"
                        class="btn btn-secondary w-100"
                    >
                        Clear
                    </button>

                </div>

            </div>

        </div>

    </div>


    {{-- ========================= --}}
    {{-- LOT LIST --}}
    {{-- ========================= --}}

    <div
        class="card border-0 shadow-sm rounded-4"
    >

        <div class="card-body border-bottom">

            <h5 class="fw-bold mb-1">
                Lot List
            </h5>

        </div>


        {{-- TABLE --}}

        <div class="table-responsive">

            <table
                class="table table-hover align-middle mb-0 lots-table"
            >

                <colgroup>
                    <col class="lots-column-id">
                    <col class="lots-column-tag">
                    <col class="lots-column-name">
                    <col class="lots-column-description">
                    <col class="lots-column-status">
                    <col class="lots-column-actions">
                </colgroup>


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
                            Description
                        </th>

                        <th>
                            Status
                        </th>

                        <th
                            class="text-center text-nowrap"
                        >
                            Actions
                        </th>

                    </tr>

                </thead>


                {{-- LOADING STATE --}}

                <tbody
                    id="lot-table-loader"
                    class="d-none"
                >

                    <tr>

                        <td
                            colspan="6"
                            class="text-center py-4"
                        >

                            <x-loading
                                class="justify-content-center"
                                text="Loading lots..."
                            />

                        </td>

                    </tr>

                </tbody>


                {{-- LOT ROWS --}}

                <tbody
                    id="lot-table-body"
                    data-url="{{ route('lots.index') }}"
                >

                    @include(
                        'lots.partials.rows'
                    )

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection