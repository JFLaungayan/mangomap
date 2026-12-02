@extends('layouts.app')

@section('title', 'User Management')
@section('content')

<div class="users-page container-fluid py-4">

{{-- Search & Filters --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">

    <div class="card-body p-3">

        <div class="d-flex align-items-center gap-2 flex-wrap">

            {{-- Search --}}
            <input
                type="search"
                id="user-search"
                class="form-control"
                style="width: 320px;"
                placeholder="Search username or email..."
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

                    {{-- Role --}}
                    <div class="mb-3">

                        <label
                            for="user-role"
                            class="form-label small fw-semibold"
                        >
                            Role
                        </label>

                        <select
                            id="user-role"
                            class="form-select"
                        >
                            <option value="">
                                All
                            </option>

                            <option value="Admin">
                                Admin
                            </option>

                            <option value="Staff">
                                Staff
                            </option>
                        </select>

                    </div>


                    {{-- Status --}}
                    <div class="mb-3">

                        <label
                            for="user-status"
                            class="form-label small fw-semibold"
                        >
                            Status
                        </label>

                        <select
                            id="user-status"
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


                    {{-- Actions --}}
                    <div class="d-flex justify-content-end gap-2">

                        <button
                            type="button"
                            id="user-clear-button"
                            class="btn btn-secondary"
                        >
                            Clear
                        </button>

                        <button
                            type="button"
                            id="user-apply-filter"
                            class="btn btn-success"
                        >
                            Apply
                        </button>

                    </div>

                </div>
{{-- Create User --}}
<a
    href="{{ route('users.create') }}"
    class="btn btn-success px-3"
>
    <span
        class="material-icons align-middle me-1"
        style="font-size: 18px;"
    >
        person_add
    </span>

    Create User
</a>
            </div>

        </div>

    </div>

</div>

    {{-- User List Card --}}
    <div class="card border-0 shadow-sm rounded-4">

        {{-- Card Header --}}
        <div class="card-body border-bottom">

<div class="d-flex justify-content-between align-items-center">

    <h5 class="fw-bold mb-0">
        User List
    </h5>

<div id="user-pagination">
    <x-table-pagination
        :paginator="$users"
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
                        <th class="ps-4">ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="text-center text-nowrap">Actions</th>  
                    </tr>

                </thead>
{{-- Loading State --}}
<tbody
    id="user-table-loader"
    class="d-none"
>
    <tr>
        <td
            colspan="6"
            class="text-center py-4"
        >
            <x-loading
                class="justify-content-center"
                text="Loading users..."
            />
        </td>
    </tr>
</tbody>


{{-- User Rows --}}
<tbody
    id="user-table-body"
    data-url="{{ route('users.index') }}"
>
    @include('users.partials.user-rows')
</tbody>

            </table>

        </div>

    </div>

</div>

@push('scripts')
    @vite('resources/js/users/index.js')
@endpush

@endsection
